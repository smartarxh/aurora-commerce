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
 * Conditionally enqueue only the selected Google Fonts for Headings & Body.
 *
 * @return void
 */
function aurora_commerce_enqueue_google_fonts() {
	if ( ! function_exists( 'aurora_commerce_get_google_font_catalog' ) ) {
		return;
	}

	$catalog = aurora_commerce_get_google_font_catalog();
	$keys    = array(
		(string) aurora_commerce_get_option( 'font_family_global', 'system' ),
		(string) aurora_commerce_get_option( 'font_family_heading', 'inherit' ),
		(string) aurora_commerce_get_option( 'font_family_body', 'inherit' ),
	);

	$families = array();
	foreach ( $keys as $key ) {
		if ( 'serif' === $key ) {
			$key = 'playfair-display';
		}
		if ( isset( $catalog[ $key ]['google'] ) ) {
			$families[ $key ] = $catalog[ $key ]['google'];
		}
	}

	if ( empty( $families ) ) {
		return;
	}

	$url = 'https://fonts.googleapis.com/css2?family=' . implode( '&family=', array_values( $families ) ) . '&display=swap';
	wp_enqueue_style(
		'aurora-commerce-google-fonts',
		esc_url_raw( $url ),
		array(),
		AURORA_COMMERCE_VERSION
	);
}

/**
 * Enqueue frontend stylesheets and scripts only where needed.
 *
 * @return void
 */
function aurora_commerce_enqueue_assets() {
	aurora_commerce_enqueue_google_fonts();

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
			'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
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

		if ( function_exists( 'is_product' ) && is_product() ) {
			wp_enqueue_script(
				'aurora-commerce-single-product',
				AURORA_COMMERCE_URI . '/assets/js/single-product.js',
				array(),
				AURORA_COMMERCE_VERSION,
				true
			);
		}

		wp_enqueue_script(
			'aurora-commerce-shop-ux',
			AURORA_COMMERCE_URI . '/assets/js/shop-ux.js',
			array(),
			AURORA_COMMERCE_VERSION,
			true
		);

		wp_localize_script(
			'aurora-commerce-shop-ux',
			'auroraCommerceShop',
			array(
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'cartNonce' => wp_create_nonce( 'aurora_commerce_cart_nonce' ),
				'i18n'      => array(
					'loading' => esc_html__( 'Loading product…', 'aurora-commerce' ),
					'error'   => esc_html__( 'Unable to load product preview.', 'aurora-commerce' ),
					'added'   => esc_html__( 'Added to cart.', 'aurora-commerce' ),
				),
			)
		);
	}

	// Load Side Cart & Floating Cart assets only when enabled on the current page.
	if ( aurora_commerce_is_side_cart_enabled() ) {
		if ( wp_script_is( 'wc-cart-fragments', 'registered' ) ) {
			wp_enqueue_script( 'wc-cart-fragments' );
		}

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

		$checkout_url = ( function_exists( 'wc_get_checkout_url' ) && wc_get_checkout_url() ) ? wc_get_checkout_url() : home_url( '/checkout/' );
		$cart_url     = ( function_exists( 'wc_get_cart_url' ) && wc_get_cart_url() ) ? wc_get_cart_url() : home_url( '/cart/' );

		wp_localize_script(
			'aurora-commerce-side-cart',
			'auroraCommerceCart',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'aurora_commerce_cart_nonce' ),
				'checkoutUrl'  => esc_url_raw( $checkout_url ),
				'cartUrl'      => esc_url_raw( $cart_url ),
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

	// Load Native Wishlist styles and script on WooCommerce sites and the Wishlist page.
	if ( aurora_commerce_is_wc_enhancements_enabled() || ( function_exists( 'aurora_commerce_is_wishlist_request' ) && aurora_commerce_is_wishlist_request() ) ) {
		wp_enqueue_style(
			'aurora-commerce-wishlist',
			AURORA_COMMERCE_URI . '/assets/css/wishlist.css',
			array( 'aurora-commerce-main' ),
			AURORA_COMMERCE_VERSION
		);

		wp_enqueue_script(
			'aurora-commerce-wishlist',
			AURORA_COMMERCE_URI . '/assets/js/wishlist.js',
			array(),
			AURORA_COMMERCE_VERSION,
			true
		);

		$wishlist_url = function_exists( 'aurora_commerce_get_wishlist_url' ) ? aurora_commerce_get_wishlist_url() : home_url( '/wishlist/' );
		$wishlist_ids = function_exists( 'aurora_commerce_get_wishlist_ids' ) ? aurora_commerce_get_wishlist_ids() : array();

		wp_localize_script(
			'aurora-commerce-wishlist',
			'auroraCommerceWishlist',
			array(
				'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
				'nonce'       => wp_create_nonce( 'aurora_commerce_wishlist_nonce' ),
				'cartNonce'   => wp_create_nonce( 'aurora_commerce_cart_nonce' ),
				'wishlistUrl' => esc_url_raw( $wishlist_url ),
				'isLoggedIn'  => is_user_logged_in(),
				'items'       => array_values( array_map( 'absint', $wishlist_ids ) ),
				'i18n'        => array(
					'added'        => esc_html__( 'Saved to your wishlist.', 'aurora-commerce' ),
					'removed'      => esc_html__( 'Removed from your wishlist.', 'aurora-commerce' ),
					'viewWishlist' => esc_html__( 'View Wishlist', 'aurora-commerce' ),
					'saveLabel'    => esc_html__( 'Save to Wishlist', 'aurora-commerce' ),
					'savedLabel'   => esc_html__( 'Saved in Wishlist', 'aurora-commerce' ),
					'addedToCart'  => esc_html__( 'Added to Cart!', 'aurora-commerce' ),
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
