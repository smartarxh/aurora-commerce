<?php
/**
 * Optional WooCommerce Integration.
 *
 * All hooks are gated behind WooCommerce availability and the theme's
 * WooCommerce enhancements toggle.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register basic WooCommerce theme support when WooCommerce is active.
 *
 * @return void
 */
function aurora_commerce_woocommerce_setup() {
	if ( ! aurora_commerce_is_woocommerce_active() ) {
		return;
	}

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'aurora_commerce_woocommerce_setup' );

/**
 * Register WooCommerce enhancement hooks only when enabled.
 *
 * @return void
 */
function aurora_commerce_init_woocommerce_enhancements() {
	if ( ! aurora_commerce_is_wc_enhancements_enabled() ) {
		return;
	}

	// Replace default WooCommerce content wrappers with theme container.
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	add_action( 'woocommerce_before_main_content', 'aurora_commerce_wc_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'aurora_commerce_wc_wrapper_end', 10 );

	// Product grid columns.
	add_filter( 'loop_shop_columns', 'aurora_commerce_wc_loop_columns', 20 );

	// Shop sidebar visibility.
	add_action( 'wp', 'aurora_commerce_wc_configure_sidebar' );

	// Related products visibility.
	if ( ! (bool) aurora_commerce_get_option( 'wc_show_related', true ) ) {
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	}

	// Body classes for shop & single product layout.
	add_filter( 'body_class', 'aurora_commerce_wc_body_classes' );

	// Conversion Booster 1: "Buy Now" Direct Checkout button.
	if ( (bool) aurora_commerce_get_option( 'wc_buy_now_enabled', false ) ) {
		add_action( 'woocommerce_after_add_to_cart_button', 'aurora_commerce_wc_buy_now_button' );
		add_filter( 'woocommerce_add_to_cart_redirect', 'aurora_commerce_wc_buy_now_redirect' );
	}

	// Conversion Booster 2: Native Sale Countdown Timer.
	if ( (bool) aurora_commerce_get_option( 'wc_sale_countdown', false ) ) {
		add_action( 'woocommerce_single_product_summary', 'aurora_commerce_wc_sale_countdown', 15 );
	}

	// Conversion Booster 3: Product Trust Badges.
	if ( (bool) aurora_commerce_get_option( 'wc_trust_badges_enabled', false ) ) {
		add_action( 'woocommerce_after_add_to_cart_form', 'aurora_commerce_wc_trust_badges', 15 );
	}
}
add_action( 'init', 'aurora_commerce_init_woocommerce_enhancements' );

/**
 * Open theme main wrapper for WooCommerce pages.
 *
 * @return void
 */
function aurora_commerce_wc_wrapper_start() {
	$shop_sidebar = sanitize_key( (string) aurora_commerce_get_option( 'wc_shop_sidebar', 'none' ) );
	$is_shop_view = ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() );
	$has_sidebar  = $is_shop_view && ( 'none' !== $shop_sidebar ) && is_active_sidebar( 'sidebar-main' );

	echo '<main id="primary-content" class="ac-site-main ac-wc-main">';
	echo '<div class="ac-container ac-layout-grid ' . ( $has_sidebar ? 'ac-has-sidebar ac-sidebar-' . esc_attr( $shop_sidebar ) : 'ac-no-sidebar' ) . '">';
	echo '<div class="ac-main-column">';
}

/**
 * Close theme main wrapper for WooCommerce pages.
 *
 * @return void
 */
function aurora_commerce_wc_wrapper_end() {
	echo '</div>';
	$shop_sidebar = sanitize_key( (string) aurora_commerce_get_option( 'wc_shop_sidebar', 'none' ) );
	$is_shop_view = ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() );
	if ( $is_shop_view && ( 'none' !== $shop_sidebar ) && is_active_sidebar( 'sidebar-main' ) ) {
		get_sidebar();
	}
	echo '</div>';
	echo '</main>';
}

/**
 * Filter shop product grid columns.
 *
 * @return int
 */
function aurora_commerce_wc_loop_columns() {
	return max( 2, min( 6, absint( aurora_commerce_get_option( 'wc_grid_columns', 4 ) ) ) );
}

/**
 * Remove default WooCommerce sidebar action (theme wrapper handles sidebar placement).
 *
 * @return void
 */
function aurora_commerce_wc_configure_sidebar() {
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	}
}

/**
 * Add WooCommerce layout classes to body.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function aurora_commerce_wc_body_classes( $classes ) {
	$classes[] = 'ac-wc-shop-' . sanitize_key( (string) aurora_commerce_get_option( 'wc_shop_layout', 'grid' ) );
	$classes[] = 'ac-wc-product-' . sanitize_key( (string) aurora_commerce_get_option( 'wc_product_layout', 'standard' ) );

	if ( (bool) aurora_commerce_get_option( 'wc_distraction_free_co', false ) && function_exists( 'is_checkout' ) && is_checkout() ) {
		$classes[] = 'ac-distraction-free-checkout';
	}

	return $classes;
}

/**
 * Render the "Buy Now" Direct Checkout button inside single product form.
 *
 * @return void
 */
function aurora_commerce_wc_buy_now_button() {
	global $product;
	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() || $product->is_type( 'external' ) || $product->is_type( 'grouped' ) ) {
		return;
	}
	$label = trim( (string) aurora_commerce_get_option( 'wc_buy_now_label', 'Buy Now' ) );
	?>
	<button
		type="submit"
		name="ac_buy_now"
		value="1"
		class="button ac-buy-now-btn"
	>
		<?php echo esc_html( $label ? $label : __( 'Buy Now', 'aurora-commerce' ) ); ?>
	</button>
	<?php
}

/**
 * Redirect straight to Checkout when "Buy Now" button was clicked.
 *
 * @param string $url Default redirect URL.
 * @return string
 */
function aurora_commerce_wc_buy_now_redirect( $url ) {
	if ( ! empty( $_REQUEST['ac_buy_now'] ) && function_exists( 'wc_get_checkout_url' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return wc_get_checkout_url();
	}
	return $url;
}

/**
 * Render native WooCommerce Sale Countdown Timer when product has a sale end date.
 *
 * @return void
 */
function aurora_commerce_wc_sale_countdown() {
	global $product;
	if ( ! $product || ! $product->is_on_sale() ) {
		return;
	}
	$end_date = $product->get_date_on_sale_to();
	if ( ! $end_date ) {
		return;
	}
	$end_ts = $end_date->getTimestamp();
	if ( $end_ts <= time() ) {
		return;
	}
	?>
	<div class="ac-sale-countdown" data-end-ts="<?php echo esc_attr( (string) $end_ts ); ?>" aria-live="off">
		<span class="ac-sale-countdown-label"><?php esc_html_e( 'Sale ends in:', 'aurora-commerce' ); ?></span>
		<strong class="ac-sale-countdown-timer">--d --h --m --s</strong>
	</div>
	<script>
	(function(){
		var box=document.querySelector('.ac-sale-countdown[data-end-ts]');
		if(!box)return;
		var end=parseInt(box.getAttribute('data-end-ts'),10)*1000,out=box.querySelector('.ac-sale-countdown-timer');
		function tick(){
			var diff=end-Date.now();
			if(diff<=0){box.style.display='none';return;}
			var d=Math.floor(diff/86400000),h=Math.floor((diff%86400000)/3600000),m=Math.floor((diff%3600000)/60000),s=Math.floor((diff%60000)/1000);
			out.textContent=d+'d '+h+'h '+m+'m '+s+'s';
		}
		tick();setInterval(tick,1000);
	})();
	</script>
	<?php
}

/**
 * Render lightweight Product Trust Badges below Add to Cart form.
 *
 * @return void
 */
function aurora_commerce_wc_trust_badges() {
	$raw   = trim( (string) aurora_commerce_get_option( 'wc_trust_badges_text', '' ) );
	$items = array_filter( array_map( 'trim', explode( '|', $raw ) ) );
	if ( empty( $items ) ) {
		return;
	}
	?>
	<ul class="ac-trust-badges" aria-label="<?php esc_attr_e( 'Store guarantees', 'aurora-commerce' ); ?>">
		<?php foreach ( $items as $item ) : ?>
			<li class="ac-trust-badge-item">
				<span class="ac-trust-check" aria-hidden="true">✓</span>
				<span><?php echo esc_html( $item ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}
