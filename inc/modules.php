<?php
/**
 * Modular Lightweight Tools:
 * - 1-Click Page / Post / Layout Duplicator
 * - Custom WordPress Login Page Branding
 * - Lightweight Cookie Consent Banner
 *
 * Each feature is gated by its Theme Settings toggle (zero load when disabled).
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================================
 * 1. 1-Click Page / Post / Layout Duplicator
 * ========================================================================= */

/**
 * Add "Duplicate" row action to supported post types.
 *
 * @param array<string, string> $actions Existing row actions.
 * @param WP_Post               $post    Post object.
 * @return array<string, string>
 */
function aurora_commerce_duplicator_row_action( $actions, $post ) {
	if ( ! (bool) aurora_commerce_get_option( 'enable_duplicator', true ) ) {
		return $actions;
	}

	$allowed_types = array( 'post', 'page', 'product', 'aurora_hf_template', 'aurora_form' );
	if ( ! in_array( $post->post_type, $allowed_types, true ) || ! current_user_can( 'edit_post', $post->ID ) ) {
		return $actions;
	}

	$url = wp_nonce_url(
		admin_url( 'admin-post.php?action=aurora_commerce_duplicate_post&post_id=' . absint( $post->ID ) ),
		'aurora_commerce_duplicate_' . absint( $post->ID )
	);

	$actions['ac_duplicate'] = sprintf(
		'<a href="%s" aria-label="%s">%s</a>',
		esc_url( $url ),
		esc_attr( sprintf( __( 'Duplicate "%s"', 'aurora-commerce' ), $post->post_title ) ),
		esc_html__( 'Duplicate', 'aurora-commerce' )
	);

	return $actions;
}
add_filter( 'post_row_actions', 'aurora_commerce_duplicator_row_action', 10, 2 );
add_filter( 'page_row_actions', 'aurora_commerce_duplicator_row_action', 10, 2 );

/**
 * Handle 1-click post duplication including Elementor & custom meta.
 *
 * @return void
 */
function aurora_commerce_handle_duplicate_post() {
	if ( ! (bool) aurora_commerce_get_option( 'enable_duplicator', true ) ) {
		wp_die( esc_html__( 'Duplicator module is disabled.', 'aurora-commerce' ) );
	}

	$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( esc_html__( 'You do not have permission to duplicate this item.', 'aurora-commerce' ) );
	}

	check_admin_referer( 'aurora_commerce_duplicate_' . $post_id );

	$source = get_post( $post_id );
	if ( ! $source ) {
		wp_die( esc_html__( 'Source item not found.', 'aurora-commerce' ) );
	}

	$new_post_id = wp_insert_post(
		array(
			'post_author'    => get_current_user_id(),
			'post_content'   => wp_slash( $source->post_content ),
			'post_excerpt'   => wp_slash( $source->post_excerpt ),
			'post_title'     => $source->post_title . ' ' . esc_html__( '(Copy)', 'aurora-commerce' ),
			'post_status'    => 'draft',
			'post_type'      => $source->post_type,
			'post_parent'    => $source->post_parent,
			'menu_order'     => $source->menu_order,
			'comment_status' => $source->comment_status,
			'ping_status'    => $source->ping_status,
		)
	);

	if ( is_wp_error( $new_post_id ) || ! $new_post_id ) {
		wp_die( esc_html__( 'Could not duplicate item.', 'aurora-commerce' ) );
	}

	// Copy taxonomies.
	$taxonomies = get_object_taxonomies( $source->post_type );
	foreach ( $taxonomies as $taxonomy ) {
		$terms = wp_get_object_terms( $post_id, $taxonomy, array( 'fields' => 'slugs' ) );
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			wp_set_object_terms( $new_post_id, $terms, $taxonomy, false );
		}
	}

	// Copy post meta (preserving Elementor JSON data safely).
	$skip_keys = array( '_edit_lock', '_edit_last', '_wp_old_slug' );
	$all_meta  = get_post_meta( $post_id );
	foreach ( $all_meta as $meta_key => $values ) {
		if ( in_array( $meta_key, $skip_keys, true ) ) {
			continue;
		}
		foreach ( $values as $meta_val ) {
			$val = maybe_unserialize( $meta_val );
			add_post_meta( $new_post_id, $meta_key, is_string( $val ) ? wp_slash( $val ) : $val );
		}
	}

	wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $new_post_id ) );
	exit;
}
add_action( 'admin_post_aurora_commerce_duplicate_post', 'aurora_commerce_handle_duplicate_post' );

/* =========================================================================
 * 2. Custom WordPress Login Page Branding
 * ========================================================================= */

/**
 * Output lightweight branded CSS on /wp-login.php.
 *
 * @return void
 */
function aurora_commerce_login_branding_styles() {
	if ( ! (bool) aurora_commerce_get_option( 'enable_login_branding', true ) ) {
		return;
	}

	$primary   = sanitize_hex_color( (string) aurora_commerce_get_option( 'color_primary', '#1d4ed8' ) ) ?: '#1d4ed8';
	$logo_id   = absint( aurora_commerce_get_option( 'custom_logo_id', 0 ) );
	if ( ! $logo_id && function_exists( 'get_theme_mod' ) ) {
		$logo_id = absint( get_theme_mod( 'custom_logo', 0 ) );
	}
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
	?>
	<style>
		body.login {
			background: #f8fafc;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
		}
		body.login #login form {
			border-radius: 12px;
			border: 1px solid #e2e8f0;
			box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
		}
		body.login .button-primary {
			background: <?php echo esc_attr( $primary ); ?>;
			border-color: <?php echo esc_attr( $primary ); ?>;
			border-radius: 8px;
			text-shadow: none;
			box-shadow: none;
		}
		body.login .button-primary:hover,
		body.login .button-primary:focus {
			opacity: 0.92;
			background: <?php echo esc_attr( $primary ); ?>;
			border-color: <?php echo esc_attr( $primary ); ?>;
		}
		body.login a:hover {
			color: <?php echo esc_attr( $primary ); ?>;
		}
		<?php if ( $logo_url ) : ?>
		body.login h1 a {
			background-image: url('<?php echo esc_url( $logo_url ); ?>');
			background-size: contain;
			background-position: center;
			width: 220px;
			height: 64px;
		}
		<?php endif; ?>
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'aurora_commerce_login_branding_styles' );

/**
 * Point login logo link to site home URL when login branding is enabled.
 *
 * @param string $url Default login URL.
 * @return string
 */
function aurora_commerce_login_header_url( $url ) {
	return (bool) aurora_commerce_get_option( 'enable_login_branding', true ) ? home_url( '/' ) : $url;
}
add_filter( 'login_headerurl', 'aurora_commerce_login_header_url' );

/**
 * Set login logo title to site name when login branding is enabled.
 *
 * @param string $text Default header text.
 * @return string
 */
function aurora_commerce_login_header_text( $text ) {
	return (bool) aurora_commerce_get_option( 'enable_login_branding', true ) ? get_bloginfo( 'name' ) : $text;
}
add_filter( 'login_headertext', 'aurora_commerce_login_header_text' );

/* =========================================================================
 * 3. Lightweight Cookie Consent Banner
 * ========================================================================= */

/**
 * Render minimal Cookie Consent Banner only when enabled in Theme Settings.
 *
 * @return void
 */
function aurora_commerce_render_cookie_banner() {
	if ( ! (bool) aurora_commerce_get_option( 'cookie_banner_enabled', false ) ) {
		return;
	}

	$text       = trim( (string) aurora_commerce_get_option( 'cookie_banner_text', 'We use cookies to improve your browsing experience.' ) );
	$btn_text   = trim( (string) aurora_commerce_get_option( 'cookie_banner_btn_text', 'Accept' ) );
	$policy_url = trim( (string) aurora_commerce_get_option( 'cookie_banner_policy_url', '' ) );
	?>
	<div
		id="ac-cookie-banner"
		class="ac-cookie-banner"
		role="region"
		aria-label="<?php esc_attr_e( 'Cookie consent', 'aurora-commerce' ); ?>"
		hidden
	>
		<div class="ac-cookie-banner-inner">
			<p class="ac-cookie-banner-text">
				<?php echo esc_html( $text ); ?>
				<?php if ( $policy_url ) : ?>
					<a href="<?php echo esc_url( $policy_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Privacy Policy', 'aurora-commerce' ); ?>
					</a>
				<?php endif; ?>
			</p>
			<button type="button" id="ac-cookie-accept" class="ac-btn ac-btn-primary ac-cookie-accept">
				<?php echo esc_html( $btn_text ? $btn_text : __( 'Accept', 'aurora-commerce' ) ); ?>
			</button>
		</div>
	</div>
	<script>
	(function(){
		var key='ac_cookie_consent_v1',el=document.getElementById('ac-cookie-banner'),btn=document.getElementById('ac-cookie-accept');
		if(!el||!btn)return;
		try{if(localStorage.getItem(key)==='accepted')return;}catch(e){}
		el.removeAttribute('hidden');
		btn.addEventListener('click',function(){
			try{localStorage.setItem(key,'accepted');}catch(e){}
			el.setAttribute('hidden','hidden');
		});
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'aurora_commerce_render_cookie_banner', 40 );

/* =========================================================================
 * 4. Header & Footer Scripts Manager
 * ========================================================================= */

/**
 * Output custom scripts inside <head>.
 *
 * @return void
 */
function aurora_commerce_output_header_scripts() {
	if ( is_admin() ) {
		return;
	}
	$code = (string) aurora_commerce_get_option( 'header_scripts', '' );
	if ( '' !== trim( $code ) ) {
		echo "\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_head', 'aurora_commerce_output_header_scripts', 99 );

/**
 * Output custom scripts right before </body>.
 *
 * @return void
 */
function aurora_commerce_output_footer_scripts() {
	if ( is_admin() ) {
		return;
	}
	$code = (string) aurora_commerce_get_option( 'footer_scripts', '' );
	if ( '' !== trim( $code ) ) {
		echo "\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_footer', 'aurora_commerce_output_footer_scripts', 99 );

/* =========================================================================
 * 5. 1-Click Maintenance / Coming Soon Mode
 * ========================================================================= */

/**
 * Render 503 Maintenance screen for non-privileged visitors when enabled.
 *
 * @return void
 */
function aurora_commerce_maintenance_mode_redirect() {
	if ( ! (bool) aurora_commerce_get_option( 'maintenance_mode_enabled', false ) ) {
		return;
	}
	if (
		is_admin()
		|| ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() )
		|| ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() )
		|| ( defined( 'REST_REQUEST' ) && REST_REQUEST )
		|| ( defined( 'WP_CLI' ) && WP_CLI )
		|| ( function_exists( 'current_user_can' ) && current_user_can( 'edit_pages' ) )
	) {
		return;
	}

	if ( isset( $_SERVER['REQUEST_URI'] ) && false !== strpos( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), 'wp-login.php' ) ) {
		return;
	}

	if ( function_exists( 'status_header' ) ) {
		status_header( 503 );
	}
	if ( ! headers_sent() ) {
		header( 'Retry-After: 3600' );
	}
	if ( function_exists( 'nocache_headers' ) ) {
		nocache_headers();
	}

	$page_id = absint( aurora_commerce_get_option( 'maintenance_page_id', 0 ) );
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		$maint_post = get_post( $page_id );
		if ( $maint_post ) {
			global $post;
			$post = $maint_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $post );
			get_header();
			echo '<main id="primary-content" class="ac-site-main ac-maintenance-page"><div class="ac-container">';
			echo apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</div></main>';
			get_footer();
			wp_reset_postdata();
			exit;
		}
	}

	$primary   = sanitize_hex_color( (string) aurora_commerce_get_option( 'color_primary', '#1d4ed8' ) ) ?: '#1d4ed8';
	$secondary = sanitize_hex_color( (string) aurora_commerce_get_option( 'color_secondary', '#0f172a' ) ) ?: '#0f172a';
	$heading   = sanitize_hex_color( (string) aurora_commerce_get_option( 'color_heading', '#0f172a' ) ) ?: '#0f172a';
	$body_clr  = sanitize_hex_color( (string) aurora_commerce_get_option( 'color_body_text', '#334155' ) ) ?: '#334155';
	$title     = trim( (string) aurora_commerce_get_option( 'maintenance_title', __( 'We’ll Be Back Soon', 'aurora-commerce' ) ) );
	$message   = trim( (string) aurora_commerce_get_option( 'maintenance_message', __( 'Our website is currently undergoing scheduled maintenance. Please check back shortly.', 'aurora-commerce' ) ) );

	$logo_id = absint( aurora_commerce_get_option( 'custom_logo_id', 0 ) );
	if ( ! $logo_id && function_exists( 'get_theme_mod' ) ) {
		$logo_id = absint( get_theme_mod( 'custom_logo', 0 ) );
	}
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
	?>
	<!doctype html>
	<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="robots" content="noindex, nofollow">
		<title><?php echo esc_html( get_bloginfo( 'name' ) . ' — ' . $title ); ?></title>
		<style>
			*,*::before,*::after{box-sizing:border-box}
			body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:linear-gradient(135deg,#f8fafc 0%,#eef2ff 100%);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:<?php echo esc_attr( $body_clr ); ?>}
			.ac-maint-card{max-width:560px;width:100%;background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:clamp(32px,5vw,52px) 32px;text-align:center;box-shadow:0 20px 50px rgba(15,23,42,.08)}
			.ac-maint-logo{max-height:56px;width:auto;margin-bottom:24px}
			.ac-maint-badge{display:inline-block;padding:5px 14px;border-radius:999px;background:<?php echo esc_attr( $primary ); ?>1a;color:<?php echo esc_attr( $primary ); ?>;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:14px}
			.ac-maint-title{margin:0 0 12px;font-size:clamp(1.6rem,3vw,2.2rem);line-height:1.2;color:<?php echo esc_attr( $heading ); ?>}
			.ac-maint-msg{margin:0 0 24px;font-size:1rem;line-height:1.65}
			.ac-maint-site{font-size:.85rem;font-weight:600;color:<?php echo esc_attr( $secondary ); ?>;opacity:.7}
		</style>
	</head>
	<body>
		<main class="ac-maint-card">
			<?php if ( $logo_url ) : ?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="ac-maint-logo">
			<?php endif; ?>
			<div><span class="ac-maint-badge"><?php esc_html_e( 'Maintenance Mode', 'aurora-commerce' ); ?></span></div>
			<h1 class="ac-maint-title"><?php echo esc_html( $title ); ?></h1>
			<p class="ac-maint-msg"><?php echo esc_html( $message ); ?></p>
			<div class="ac-maint-site"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></div>
		</main>
	</body>
	</html>
	<?php
	exit;
}
add_action( 'template_redirect', 'aurora_commerce_maintenance_mode_redirect', 0 );

/**
 * Show an Admin Bar warning badge while Maintenance Mode is active.
 *
 * @param WP_Admin_Bar $wp_admin_bar WordPress Admin Bar instance.
 * @return void
 */
function aurora_commerce_maintenance_admin_bar( $wp_admin_bar ) {
	if ( ! (bool) aurora_commerce_get_option( 'maintenance_mode_enabled', false ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) || ! is_object( $wp_admin_bar ) ) {
		return;
	}

	$wp_admin_bar->add_node(
		array(
			'id'    => 'ac-maintenance-active',
			'title' => '<span style="background:#dc2626;color:#fff;padding:2px 8px;border-radius:4px;font-weight:600;">' . esc_html__( 'Maintenance Mode ON', 'aurora-commerce' ) . '</span>',
			'href'  => admin_url( 'admin.php?page=aurora-commerce-settings&tab=modules' ),
		)
	);
}
add_action( 'admin_bar_menu', 'aurora_commerce_maintenance_admin_bar', 100 );

/* =========================================================================
 * 6. Support Developer (Buy Me a Coffee — Binance USDT TRC20)
 * ========================================================================= */

/**
 * Return Binance USDT (TRC20) donation details for Aurora Commerce developer support.
 *
 * @return array<string, string>
 */
function aurora_commerce_get_support_info() {
	return array(
		'network' => 'TRX — Tron (TRC20)',
		'address' => 'TVsYT3CmnzsBoVtFYHe8PbKMv7JWkAXhFX',
		'qr_url'  => AURORA_COMMERCE_URI . '/assets/images/support-usdt-qr.png',
	);
}

/**
 * Handle snooze / dismiss actions on the Support Developer admin banner.
 *
 * @return void
 */
function aurora_commerce_handle_support_banner_actions() {
	if ( ! is_admin() || ! isset( $_GET['ac_support_banner_action'] ) ) {
		return;
	}
	if ( ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	check_admin_referer( 'aurora_commerce_support_action' );

	$action = sanitize_key( wp_unslash( (string) $_GET['ac_support_banner_action'] ) );
	$uid    = function_exists( 'get_current_user_id' ) ? get_current_user_id() : 0;

	if ( $uid && function_exists( 'update_user_meta' ) ) {
		if ( 'snooze' === $action ) {
			update_user_meta( $uid, '_ac_support_banner_snooze', time() + ( 7 * DAY_IN_SECONDS ) );
		} elseif ( 'dismiss' === $action ) {
			update_user_meta( $uid, '_ac_support_banner_dismissed', '1' );
		}
	}

	wp_safe_redirect( remove_query_arg( array( 'ac_support_banner_action', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'aurora_commerce_handle_support_banner_actions' );

/**
 * Render friendly periodic / random "Support Developer — Buy Me a Coffee" admin notice + QR modal.
 *
 * @return void
 */
function aurora_commerce_render_support_banner() {
	if ( ! is_admin() || ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $pagenow;
	if ( isset( $pagenow ) && 'update.php' === $pagenow ) {
		return;
	}

	// Don't stack with GitHub update notice.
	if ( function_exists( 'aurora_commerce_has_github_update' ) && aurora_commerce_has_github_update() ) {
		return;
	}

	$uid = function_exists( 'get_current_user_id' ) ? get_current_user_id() : 0;
	if ( $uid && function_exists( 'get_user_meta' ) ) {
		if ( '1' === (string) get_user_meta( $uid, '_ac_support_banner_dismissed', true ) ) {
			return;
		}
		$snooze_until = (int) get_user_meta( $uid, '_ac_support_banner_snooze', true );
		if ( $snooze_until > time() ) {
			return;
		}
	}

	$is_aurora_screen = isset( $_GET['page'] ) && false !== strpos( sanitize_key( wp_unslash( (string) $_GET['page'] ) ), 'aurora-commerce' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$random_hit       = function_exists( 'wp_rand' ) ? ( 1 === wp_rand( 1, 4 ) ) : true;
	if ( ! $is_aurora_screen && ! $random_hit ) {
		return;
	}

	$support     = aurora_commerce_get_support_info();
	$snooze_url  = wp_nonce_url( add_query_arg( 'ac_support_banner_action', 'snooze' ), 'aurora_commerce_support_action' );
	$dismiss_url = wp_nonce_url( add_query_arg( 'ac_support_banner_action', 'dismiss' ), 'aurora_commerce_support_action' );
	?>
	<div class="notice notice-info ac-support-banner" style="border-left:4px solid #f59e0b;padding:14px 18px;">
		<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
			<div>
				<strong style="font-size:14px;color:#0f172a;">
					<?php esc_html_e( '☕ Enjoying Aurora Commerce? Support the Developer (Buy Me a Coffee)', 'aurora-commerce' ); ?>
				</strong>
				<p style="margin:4px 0 0;color:#334155;">
					<?php esc_html_e( 'Aurora Commerce is 100% free & open-source — built to save you paid plugins. If it helps your business, consider buying the developer a coffee via Binance USDT (TRC20)!', 'aurora-commerce' ); ?>
				</p>
			</div>
			<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
				<button type="button" class="button button-primary ac-support-toggle-btn" data-target="ac-support-qr-panel" style="background:#f59e0b;border-color:#d97706;color:#0f172a;font-weight:700;">
					<?php esc_html_e( 'Buy Me a Coffee (USDT QR & Address)', 'aurora-commerce' ); ?>
				</button>
				<a href="<?php echo esc_url( $snooze_url ); ?>" class="button button-secondary">
					<?php esc_html_e( 'Maybe Later (7 Days)', 'aurora-commerce' ); ?>
				</a>
				<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button-link" style="color:#64748b;margin-left:4px;">
					<?php esc_html_e( 'Dismiss', 'aurora-commerce' ); ?>
				</a>
			</div>
		</div>

		<div id="ac-support-qr-panel" hidden style="margin-top:14px;padding:16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;display:flex;flex-wrap:wrap;align-items:center;gap:20px;">
			<img src="<?php echo esc_url( $support['qr_url'] ); ?>" alt="<?php esc_attr_e( 'Binance USDT TRC20 QR Code', 'aurora-commerce' ); ?>" style="width:148px;height:148px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;padding:6px;">
			<div style="min-width:240px;flex:1;">
				<div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b;margin-bottom:4px;">
					<?php echo esc_html__( 'Deposit USDT to Binance • Network: ', 'aurora-commerce' ) . esc_html( $support['network'] ); ?>
				</div>
				<div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin:8px 0;">
					<code style="font-size:13px;padding:7px 10px;background:#fff;border:1px solid #cbd5e1;border-radius:6px;user-select:all;"><?php echo esc_html( $support['address'] ); ?></code>
					<button type="button" class="button button-secondary ac-support-copy-btn" data-address="<?php echo esc_attr( $support['address'] ); ?>">
						<?php esc_html_e( 'Copy Address', 'aurora-commerce' ); ?>
					</button>
				</div>
				<p style="margin:4px 0 0;font-size:12px;color:#64748b;">
					<?php esc_html_e( 'Please send USDT on the Tron (TRC20) network only. Thank you for supporting open-source!', 'aurora-commerce' ); ?>
				</p>
			</div>
		</div>
	</div>
	<?php
	aurora_commerce_print_support_script();
}
add_action( 'admin_notices', 'aurora_commerce_render_support_banner', 20 );

/**
 * Output idempotent inline JS for toggling the Support QR panel and copying the USDT address.
 *
 * @return void
 */
function aurora_commerce_print_support_script() {
	?>
	<script>
	(function(){
		if(window.__acSupportBound)return;
		window.__acSupportBound=true;
		document.addEventListener('click',function(e){
			var toggle=e.target.closest('.ac-support-toggle-btn');
			if(toggle){
				var panel=document.getElementById(toggle.getAttribute('data-target'));
				if(panel){
					if(panel.hasAttribute('hidden')){panel.removeAttribute('hidden');panel.style.display='flex';}
					else{panel.setAttribute('hidden','hidden');panel.style.display='none';}
				}
				return;
			}
			var copyBtn=e.target.closest('.ac-support-copy-btn');
			if(copyBtn){
				var addr=copyBtn.getAttribute('data-address')||'';
				if(!addr)return;
				var done=function(){var orig=copyBtn.textContent;copyBtn.textContent='Copied!';setTimeout(function(){copyBtn.textContent=orig;},1800);};
				if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(addr).then(done);}
				else{var ta=document.createElement('textarea');ta.value=addr;document.body.appendChild(ta);ta.select();try{document.execCommand('copy');}catch(err){}document.body.removeChild(ta);done();}
			}
		});
	})();
	</script>
	<?php
}
