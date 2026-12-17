<?php
/**
 * GitHub Release & Branch Auto-Updater + Global Admin Update Banner for Aurora Commerce.
 *
 * Automatically checks GitHub Releases and main branch style.css for newer versions,
 * integrates directly with WordPress native 1-click Theme Updates, displays a banner
 * when an update is available, and clears all update notices immediately after upgrading.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extract theme Version: X.Y.Z from raw style.css content.
 *
 * @param string $css_text Raw style.css file contents.
 * @return string
 */
function aurora_commerce_parse_style_css_version( $css_text ) {
	if ( preg_match( '/^\s*Version:\s*([0-9]+(?:\.[0-9]+){1,3})/mi', (string) $css_text, $matches ) ) {
		return sanitize_text_field( trim( $matches[1] ) );
	}
	return '';
}

/**
 * Return the live installed version by reading style.css on disk (immune to PHP OPcache).
 *
 * @return string
 */
function aurora_commerce_get_installed_version() {
	$const_ver = defined( 'AURORA_COMMERCE_VERSION' ) ? (string) AURORA_COMMERCE_VERSION : '0.0.0';
	$style_css = AURORA_COMMERCE_DIR . '/style.css';
	$disk_ver  = '';

	if ( file_exists( $style_css ) ) {
		if ( function_exists( 'get_file_data' ) ) {
			$headers  = get_file_data( $style_css, array( 'Version' => 'Version' ) );
			$disk_ver = ! empty( $headers['Version'] ) ? sanitize_text_field( trim( (string) $headers['Version'] ) ) : '';
		}
		if ( '' === $disk_ver ) {
			$raw      = @file_get_contents( $style_css, false, null, 0, 2048 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$disk_ver = aurora_commerce_parse_style_css_version( (string) $raw );
		}
	}

	if ( $disk_ver && version_compare( $disk_ver, $const_ver, '>' ) ) {
		return $disk_ver;
	}

	return $disk_ver ? $disk_ver : $const_ver;
}

/**
 * Return sanitized GitHub repository slug (owner/repo) if valid.
 *
 * @return string
 */
function aurora_commerce_get_github_repo_slug() {
	$repo = trim( (string) aurora_commerce_get_option( 'github_repo_slug', 'smartarxh/aurora-commerce' ) );
	$repo = preg_replace( '/[^a-zA-Z0-9_\-\.\/]/', '', $repo );
	if ( ! preg_match( '/^[a-zA-Z0-9_\-\.]+\/[a-zA-Z0-9_\-\.]+$/', $repo ) ) {
		return '';
	}
	return $repo;
}

/**
 * Clear cached GitHub update transient.
 *
 * @return void
 */
function aurora_commerce_clear_github_update_cache() {
	if ( ! function_exists( 'delete_transient' ) ) {
		return;
	}
	$repo = aurora_commerce_get_github_repo_slug();
	if ( $repo ) {
		delete_transient( 'aurora_commerce_gh_release_v2_' . md5( $repo ) );
		delete_transient( 'aurora_commerce_gh_release_v1_' . md5( $repo ) );
	}
}

/**
 * Fetch latest version & download package from GitHub Releases or main branch style.css.
 *
 * @param bool $force Bypass transient cache when true.
 * @return array<string, string>|null
 */
function aurora_commerce_get_github_release_info( $force = false ) {
	if ( ! (bool) aurora_commerce_get_option( 'github_updater_enabled', true ) ) {
		return null;
	}

	$repo = aurora_commerce_get_github_repo_slug();
	if ( '' === $repo ) {
		return null;
	}

	$transient_key = 'aurora_commerce_gh_release_v2_' . md5( $repo );
	if ( ! $force && function_exists( 'get_transient' ) ) {
		$cached = get_transient( $transient_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		if ( 'none' === $cached ) {
			return null;
		}
	}

	// Never block public frontend traffic with external HTTP checks.
	$can_fetch_remotely = $force
		|| ( function_exists( 'is_admin' ) && is_admin() )
		|| ( defined( 'DOING_CRON' ) && DOING_CRON );

	if ( ! $can_fetch_remotely || ! function_exists( 'wp_remote_get' ) ) {
		return null;
	}

	$installed = aurora_commerce_get_installed_version();
	$headers   = array(
		'Accept'     => 'application/vnd.github+json',
		'User-Agent' => 'Aurora-Commerce-WordPress-Theme/' . $installed,
	);

	$best = null;

	// 1. Check latest GitHub Release.
	$rel_resp = wp_remote_get(
		'https://api.github.com/repos/' . $repo . '/releases/latest',
		array(
			'timeout' => 6,
			'headers' => $headers,
		)
	);

	if ( ! is_wp_error( $rel_resp ) && 200 === (int) wp_remote_retrieve_response_code( $rel_resp ) ) {
		$data = json_decode( (string) wp_remote_retrieve_body( $rel_resp ), true );
		if ( is_array( $data ) && ! empty( $data['tag_name'] ) ) {
			$version = sanitize_text_field( ltrim( (string) $data['tag_name'], 'vV' ) );
			$package = ! empty( $data['zipball_url'] ) ? (string) $data['zipball_url'] : '';

			if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
				foreach ( $data['assets'] as $asset ) {
					if ( empty( $asset['browser_download_url'] ) || empty( $asset['name'] ) ) {
						continue;
					}
					$name = strtolower( (string) $asset['name'] );
					if ( '.zip' === substr( $name, -4 ) ) {
						$package = (string) $asset['browser_download_url'];
						if ( false !== strpos( $name, 'aurora-commerce' ) ) {
							break;
						}
					}
				}
			}

			if ( $version && $package ) {
				$best = array(
					'version' => $version,
					'package' => esc_url_raw( $package ),
					'url'     => ! empty( $data['html_url'] ) ? esc_url_raw( (string) $data['html_url'] ) : 'https://github.com/' . $repo,
					'source'  => 'release',
				);
			}
		}
	}

	// 2. Also check main branch style.css so commits pushed directly without a tag/release still trigger updates.
	$style_candidates = array(
		'https://raw.githubusercontent.com/' . $repo . '/main/aurora-commerce/style.css',
		'https://raw.githubusercontent.com/' . $repo . '/main/style.css',
	);

	foreach ( $style_candidates as $raw_url ) {
		$css_resp = wp_remote_get(
			$raw_url,
			array(
				'timeout' => 5,
				'headers' => array(
					'User-Agent' => 'Aurora-Commerce-WordPress-Theme/' . $installed,
				),
			)
		);
		if ( ! is_wp_error( $css_resp ) && 200 === (int) wp_remote_retrieve_response_code( $css_resp ) ) {
			$branch_ver = aurora_commerce_parse_style_css_version( (string) wp_remote_retrieve_body( $css_resp ) );
			if ( $branch_ver && ( null === $best || version_compare( $branch_ver, $best['version'], '>' ) ) ) {
				$best = array(
					'version' => $branch_ver,
					'package' => esc_url_raw( 'https://github.com/' . $repo . '/archive/refs/heads/main.zip' ),
					'url'     => esc_url_raw( 'https://github.com/' . $repo ),
					'source'  => 'branch',
				);
			}
			break;
		}
	}

	if ( function_exists( 'set_transient' ) ) {
		if ( is_array( $best ) ) {
			set_transient( $transient_key, $best, 6 * HOUR_IN_SECONDS );
		} else {
			set_transient( $transient_key, 'none', HOUR_IN_SECONDS );
		}
	}

	return $best;
}

/**
 * Return update payload if a newer version exists on GitHub, otherwise null.
 *
 * @return array<string, string>|null
 */
function aurora_commerce_has_github_update() {
	$release = aurora_commerce_get_github_release_info();
	if ( ! is_array( $release ) || empty( $release['version'] ) || empty( $release['package'] ) ) {
		return null;
	}

	$installed     = aurora_commerce_get_installed_version();
	$last_upgraded = function_exists( 'get_option' ) ? (string) get_option( 'aurora_commerce_last_upgraded_gh_ver', '' ) : '';
	$effective_ver = ( $last_upgraded && version_compare( $last_upgraded, $installed, '>' ) ) ? $last_upgraded : $installed;

	if ( version_compare( $release['version'], $effective_ver, '<=' ) ) {
		return null;
	}

	return $release;
}

/**
 * Inject GitHub update info into WordPress update_themes transient (or remove stale entry when updated).
 *
 * @param object|false $transient WordPress theme update transient.
 * @return object|false
 */
function aurora_commerce_check_github_updates( $transient ) {
	if ( ! is_object( $transient ) ) {
		return $transient;
	}

	$theme_slug = function_exists( 'get_template' ) ? get_template() : 'aurora-commerce';
	$release    = aurora_commerce_has_github_update();

	if ( ! is_array( $release ) ) {
		if ( isset( $transient->response ) && is_array( $transient->response ) ) {
			unset( $transient->response[ $theme_slug ], $transient->response['aurora-commerce'] );
		}
		return $transient;
	}

	if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
		$transient->response = array();
	}

	$transient->response[ $theme_slug ] = array(
		'theme'       => $theme_slug,
		'new_version' => $release['version'],
		'url'         => $release['url'],
		'package'     => $release['package'],
	);

	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'aurora_commerce_check_github_updates' );
add_filter( 'site_transient_update_themes', 'aurora_commerce_check_github_updates' );

/**
 * Normalize extracted GitHub archive folder structure (handles both root style.css & nested aurora-commerce/).
 *
 * @param string               $source        File source path.
 * @param string               $remote_source Remote unpack root path.
 * @param WP_Upgrader          $upgrader      Upgrader instance.
 * @param array<string, mixed> $hook_extra    Extra hook args.
 * @return string|WP_Error
 */
function aurora_commerce_github_fix_folder_name( $source, $remote_source, $upgrader, $hook_extra ) {
	global $wp_filesystem;

	$theme_slug = function_exists( 'get_template' ) ? get_template() : 'aurora-commerce';
	if (
		! is_array( $hook_extra )
		|| empty( $hook_extra['theme'] )
		|| ( $theme_slug !== $hook_extra['theme'] && 'aurora-commerce' !== $hook_extra['theme'] )
	) {
		return $source;
	}

	if ( ! $wp_filesystem ) {
		return $source;
	}

	$expected_dir = trailingslashit( $remote_source ) . $theme_slug . '/';

	// Case A: Repository zip wraps theme inside a nested aurora-commerce/ subfolder.
	$nested_dir = trailingslashit( $source ) . 'aurora-commerce/';
	if ( $wp_filesystem->exists( $nested_dir . 'style.css' ) ) {
		if ( $wp_filesystem->move( $nested_dir, $expected_dir, true ) ) {
			$wp_filesystem->delete( $source, true );
			return $expected_dir;
		}
	}

	// Case B: Already exact target folder name.
	if ( trailingslashit( $source ) === $expected_dir ) {
		return $source;
	}

	// Case C: GitHub wrapper folder (e.g. aurora-commerce-main/) with style.css at root.
	if ( $wp_filesystem->move( $source, $expected_dir, true ) ) {
		return $expected_dir;
	}

	return $source;
}
add_filter( 'upgrader_source_selection', 'aurora_commerce_github_fix_folder_name', 10, 4 );

/**
 * Clear stale GitHub update banner immediately after Aurora Commerce is upgraded from any WordPress screen.
 *
 * @param WP_Upgrader          $upgrader Upgrader instance.
 * @param array<string, mixed> $options  Upgrade options.
 * @return void
 */
function aurora_commerce_on_theme_upgraded( $upgrader, $options ) {
	if ( ! is_array( $options ) || empty( $options['type'] ) || 'theme' !== $options['type'] ) {
		return;
	}
	if ( empty( $options['action'] ) || ! in_array( $options['action'], array( 'update', 'install' ), true ) ) {
		return;
	}

	$theme_slug = function_exists( 'get_template' ) ? get_template() : 'aurora-commerce';
	$matched    = false;

	if ( ! empty( $options['themes'] ) && is_array( $options['themes'] ) ) {
		$matched = in_array( $theme_slug, $options['themes'], true ) || in_array( 'aurora-commerce', $options['themes'], true );
	} elseif ( ! empty( $options['theme'] ) ) {
		$matched = ( $theme_slug === $options['theme'] || 'aurora-commerce' === $options['theme'] );
	}

	if ( ! $matched ) {
		return;
	}

	$cached_rel = aurora_commerce_get_github_release_info( false );

	if ( function_exists( 'opcache_invalidate' ) ) {
		@opcache_invalidate( AURORA_COMMERCE_DIR . '/functions.php', true ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		@opcache_invalidate( AURORA_COMMERCE_DIR . '/inc/github-updater.php', true ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	aurora_commerce_clear_github_update_cache();

	if ( function_exists( 'delete_site_transient' ) ) {
		delete_site_transient( 'update_themes' );
	}
	if ( function_exists( 'wp_clean_themes_cache' ) ) {
		wp_clean_themes_cache( true );
	}

	$new_disk_ver = aurora_commerce_get_installed_version();
	$recorded_ver = ( is_array( $cached_rel ) && ! empty( $cached_rel['version'] ) && version_compare( $cached_rel['version'], $new_disk_ver, '>' ) )
		? $cached_rel['version']
		: $new_disk_ver;

	if ( function_exists( 'update_option' ) ) {
		update_option( 'aurora_commerce_last_upgraded_gh_ver', sanitize_text_field( $recorded_ver ), false );
	}
	if ( function_exists( 'set_transient' ) ) {
		set_transient( 'aurora_commerce_just_updated_notice', sanitize_text_field( $new_disk_ver ), 60 );
	}
}
add_action( 'upgrader_process_complete', 'aurora_commerce_on_theme_upgraded', 10, 2 );

/**
 * Show a prominent Global Admin Update Banner across all wp-admin pages when GitHub has a newer version.
 *
 * @return void
 */
function aurora_commerce_render_update_banner() {
	if ( ! is_admin() || ! function_exists( 'current_user_can' ) || ! current_user_can( 'update_themes' ) ) {
		return;
	}

	global $pagenow;
	if ( isset( $pagenow ) && 'update.php' === $pagenow ) {
		return;
	}

	// Don't interrupt active theme upgrade screen.
	if ( isset( $_GET['action'] ) && 'upgrade-theme' === sanitize_key( wp_unslash( (string) $_GET['action'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	// Show clean confirmation once right after upgrade, never the old update banner.
	if ( function_exists( 'get_transient' ) ) {
		$just_updated_ver = get_transient( 'aurora_commerce_just_updated_notice' );
		if ( is_string( $just_updated_ver ) && '' !== $just_updated_ver ) {
			if ( function_exists( 'delete_transient' ) ) {
				delete_transient( 'aurora_commerce_just_updated_notice' );
			}
			?>
			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					printf(
						/* translators: %s: updated theme version */
						esc_html__( 'Aurora Commerce has been updated successfully to v%s!', 'aurora-commerce' ),
						esc_html( $just_updated_ver )
					);
					?>
				</p>
			</div>
			<?php
			return;
		}
	}

	$installed_ver = aurora_commerce_get_installed_version();

	if ( isset( $_GET['ac_update_checked'] ) && ! aurora_commerce_has_github_update() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="notice notice-success is-dismissible">
			<p>
				<?php
				printf(
					/* translators: %s: current theme version */
					esc_html__( 'Aurora Commerce v%s is up to date with GitHub.', 'aurora-commerce' ),
					esc_html( $installed_ver )
				);
				?>
			</p>
		</div>
		<?php
		return;
	}

	$release = aurora_commerce_has_github_update();
	if ( ! is_array( $release ) ) {
		return;
	}

	if ( function_exists( 'get_current_user_id' ) && function_exists( 'get_user_meta' ) ) {
		$dismissed_ver = (string) get_user_meta( get_current_user_id(), '_ac_dismissed_update_ver', true );
		if ( $dismissed_ver === $release['version'] ) {
			return;
		}
	}

	$theme_slug  = function_exists( 'get_template' ) ? get_template() : 'aurora-commerce';
	$upgrade_url = wp_nonce_url(
		self_admin_url( 'update.php?action=upgrade-theme&theme=' . rawurlencode( $theme_slug ) ),
		'upgrade-theme_' . $theme_slug
	);
	$dismiss_url = wp_nonce_url(
		add_query_arg(
			array(
				'ac_dismiss_update_banner' => '1',
				'ver'                      => $release['version'],
			)
		),
		'aurora_commerce_dismiss_update'
	);
	?>
	<div class="notice notice-info ac-update-banner" style="border-left:4px solid #1d4ed8;padding:12px 16px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
		<div>
			<strong style="font-size:14px;color:#0f172a;">
				<?php
				printf(
					/* translators: %s: new theme version */
					esc_html__( 'Aurora Commerce Update Available — v%s', 'aurora-commerce' ),
					esc_html( $release['version'] )
				);
				?>
			</strong>
			<p style="margin:4px 0 0;color:#334155;">
				<?php
				printf(
					/* translators: 1: current version, 2: new version */
					esc_html__( 'You are currently running v%1$s. A new version (v%2$s) is available on GitHub.', 'aurora-commerce' ),
					esc_html( $installed_ver ),
					esc_html( $release['version'] )
				);
				?>
			</p>
		</div>
		<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
			<a href="<?php echo esc_url( $upgrade_url ); ?>" class="button button-primary">
				<?php esc_html_e( 'Update Now', 'aurora-commerce' ); ?>
			</a>
			<a href="<?php echo esc_url( $release['url'] ); ?>" class="button button-secondary" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'View on GitHub', 'aurora-commerce' ); ?>
			</a>
			<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button-link" style="margin-left:4px;color:#64748b;">
				<?php esc_html_e( 'Dismiss', 'aurora-commerce' ); ?>
			</a>
		</div>
	</div>
	<?php
}
add_action( 'admin_notices', 'aurora_commerce_render_update_banner' );

/**
 * Handle manual "Check for Updates" and "Dismiss Update Banner" admin actions.
 *
 * @return void
 */
function aurora_commerce_handle_updater_actions() {
	if ( ! is_admin() ) {
		return;
	}

	if ( isset( $_GET['ac_check_github_update'] ) && '1' === $_GET['ac_check_github_update'] ) {
		if ( ! function_exists( 'current_user_can' ) || ! current_user_can( 'update_themes' ) ) {
			return;
		}
		check_admin_referer( 'aurora_commerce_check_update' );

		$installed     = aurora_commerce_get_installed_version();
		$last_upgraded = function_exists( 'get_option' ) ? (string) get_option( 'aurora_commerce_last_upgraded_gh_ver', '' ) : '';
		if ( $last_upgraded && version_compare( $installed, $last_upgraded, '<' ) && function_exists( 'delete_option' ) ) {
			delete_option( 'aurora_commerce_last_upgraded_gh_ver' );
		}

		aurora_commerce_clear_github_update_cache();
		if ( function_exists( 'delete_site_transient' ) ) {
			delete_site_transient( 'update_themes' );
		}
		aurora_commerce_get_github_release_info( true );

		wp_safe_redirect(
			add_query_arg(
				'ac_update_checked',
				'1',
				remove_query_arg( array( 'ac_check_github_update', '_wpnonce' ) )
			)
		);
		exit;
	}

	if ( isset( $_GET['ac_dismiss_update_banner'] ) && '1' === $_GET['ac_dismiss_update_banner'] ) {
		if ( ! function_exists( 'current_user_can' ) || ! current_user_can( 'update_themes' ) ) {
			return;
		}
		check_admin_referer( 'aurora_commerce_dismiss_update' );

		$ver = isset( $_GET['ver'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['ver'] ) ) : '';
		if ( $ver && function_exists( 'get_current_user_id' ) && function_exists( 'update_user_meta' ) ) {
			update_user_meta( get_current_user_id(), '_ac_dismissed_update_ver', $ver );
		}

		wp_safe_redirect( remove_query_arg( array( 'ac_dismiss_update_banner', 'ver', '_wpnonce' ) ) );
		exit;
	}
}
add_action( 'admin_init', 'aurora_commerce_handle_updater_actions' );

/**
 * Clear cached GitHub release transient when user forces an update check on Dashboard -> Updates.
 *
 * @return void
 */
function aurora_commerce_force_refresh_on_update_core() {
	if ( isset( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		aurora_commerce_clear_github_update_cache();
	}
}
add_action( 'load-update-core.php', 'aurora_commerce_force_refresh_on_update_core' );
