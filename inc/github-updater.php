<?php
/**
 * GitHub Release & Branch Auto-Updater + Global Admin Update Banner for Aurora Commerce.
 *
 * Automatically checks GitHub Releases and main branch style.css for newer versions,
 * integrates directly with WordPress native 1-click Theme Updates, and displays a
 * clear admin banner across all WordPress dashboard screens when an update is ready.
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

	$headers = array(
		'Accept'     => 'application/vnd.github+json',
		'User-Agent' => 'Aurora-Commerce-WordPress-Theme/' . AURORA_COMMERCE_VERSION,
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
					'User-Agent' => 'Aurora-Commerce-WordPress-Theme/' . AURORA_COMMERCE_VERSION,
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
	if ( version_compare( $release['version'], AURORA_COMMERCE_VERSION, '>' ) ) {
		return $release;
	}
	return null;
}

/**
 * Inject GitHub update info into WordPress update_themes transient.
 *
 * @param object|false $transient WordPress theme update transient.
 * @return object|false
 */
function aurora_commerce_check_github_updates( $transient ) {
	if ( ! is_object( $transient ) ) {
		return $transient;
	}

	$release = aurora_commerce_has_github_update();
	if ( ! is_array( $release ) ) {
		return $transient;
	}

	$theme_slug = function_exists( 'get_template' ) ? get_template() : 'aurora-commerce';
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
 * Show a prominent Global Admin Update Banner across all wp-admin pages when GitHub has a newer version.
 *
 * @return void
 */
function aurora_commerce_render_update_banner() {
	if ( ! is_admin() || ! function_exists( 'current_user_can' ) || ! current_user_can( 'update_themes' ) ) {
		return;
	}

	// Don't interrupt active theme upgrade screen.
	if ( isset( $_GET['action'] ) && 'upgrade-theme' === sanitize_key( wp_unslash( (string) $_GET['action'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	if ( isset( $_GET['ac_update_checked'] ) && ! aurora_commerce_has_github_update() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="notice notice-success is-dismissible">
			<p>
				<?php
				printf(
					/* translators: %s: current theme version */
					esc_html__( 'Aurora Commerce v%s is up to date with GitHub.', 'aurora-commerce' ),
					esc_html( AURORA_COMMERCE_VERSION )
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
					esc_html( AURORA_COMMERCE_VERSION ),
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
