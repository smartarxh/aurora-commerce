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
