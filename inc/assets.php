<?php
/**
 * Conditional script and stylesheet loading.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue frontend stylesheets and scripts only where needed.
 *
 * @return void
 */
function aurora_commerce_enqueue_assets() {
	wp_enqueue_style(
		'aurora-commerce-main',
		AURORA_COMMERCE_URI . '/assets/css/main.css',
		array(),
		AURORA_COMMERCE_VERSION
	);

	wp_style_add_data( 'aurora-commerce-main', 'rtl', 'replace' );

	wp_enqueue_script(
		'aurora-commerce-navigation',
		AURORA_COMMERCE_URI . '/assets/js/navigation.js',
		array(),
		AURORA_COMMERCE_VERSION,
		true
	);

	wp_localize_script(
		'aurora-commerce-navigation',
		'auroraCommerceNav',
		array(
			'breakpoint'    => (int) aurora_commerce_get_option( 'header_mobile_breakpoint', 960 ),
			'smoothScroll'  => (bool) aurora_commerce_get_option( 'smooth_scroll', true ),
			'scrollSpeed'   => max( 200, min( 1800, absint( aurora_commerce_get_option( 'smooth_scroll_speed', 750 ) ) ) ),
			'scrollOffset'  => absint( aurora_commerce_get_option( 'smooth_scroll_offset', 84 ) ),
			'scrollReveal'  => (bool) aurora_commerce_get_option( 'scroll_reveal_enabled', true ),
			'revealStyle'   => sanitize_key( (string) aurora_commerce_get_option( 'scroll_reveal_style', 'fade-up' ) ),
			'openLabel'     => esc_html__( 'Open menu', 'aurora-commerce' ),
			'closeLabel'    => esc_html__( 'Close menu', 'aurora-commerce' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Load WooCommerce styles only when WooCommerce is active and enhancements are enabled.
	if ( aurora_commerce_is_wc_enhancements_enabled() ) {
		wp_enqueue_style(
			'aurora-commerce-woocommerce',
			AURORA_COMMERCE_URI . '/assets/css/woocommerce.css',
			array( 'aurora-commerce-main' ),
			AURORA_COMMERCE_VERSION
		);
	}

	// Load Side Cart & Floating Cart assets only when enabled on the current page.
	if ( aurora_commerce_is_side_cart_enabled() ) {
		wp_enqueue_style(
			'aurora-commerce-side-cart',
			AURORA_COMMERCE_URI . '/assets/css/side-cart.css',
			array( 'aurora-commerce-main' ),
			AURORA_COMMERCE_VERSION
		);

		wp_enqueue_script(
			'aurora-commerce-side-cart',
			AURORA_COMMERCE_URI . '/assets/js/side-cart.js',
			array(),
			AURORA_COMMERCE_VERSION,
			true
		);

		wp_localize_script(
			'aurora-commerce-side-cart',
			'auroraCommerceCart',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'aurora_commerce_cart_nonce' ),
				'autoOpen'     => (bool) aurora_commerce_get_option( 'side_cart_auto_open', true ),
				'closeOverlay' => (bool) aurora_commerce_get_option( 'side_cart_close_overlay', true ),
				'i18n'         => array(
					'added'       => esc_html__( 'Product added to cart.', 'aurora-commerce' ),
					'updated'     => esc_html__( 'Cart updated.', 'aurora-commerce' ),
					'removed'     => esc_html__( 'Item removed from cart.', 'aurora-commerce' ),
					'error'       => esc_html__( 'Unable to update cart. Please try again.', 'aurora-commerce' ),
					'outOfStock'  => esc_html__( 'This product is out of stock or unavailable.', 'aurora-commerce' ),
				),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aurora_commerce_enqueue_assets' );

/**
 * Enqueue admin scripts and styles for Theme Settings and Header/Footer Builder.
 *
 * @param string $hook Current admin page hook.
 * @return void
 */
function aurora_commerce_admin_assets( $hook ) {
	$screen = get_current_screen();
	$is_theme_page = false;

	if ( false !== strpos( $hook, 'aurora-commerce' ) ) {
		$is_theme_page = true;
	}
	if ( $screen && in_array( $screen->post_type, array( 'aurora_hf_template', 'aurora_form' ), true ) ) {
		$is_theme_page = true;
	}

	if ( ! $is_theme_page ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );

	wp_enqueue_style(
		'aurora-commerce-admin',
		AURORA_COMMERCE_URI . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		AURORA_COMMERCE_VERSION
	);

	wp_enqueue_script(
		'aurora-commerce-admin',
		AURORA_COMMERCE_URI . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		AURORA_COMMERCE_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aurora_commerce_admin_assets' );
