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

	// Boutique Shop Toolbar (Result Count + Grid/List Toggle + Ordering).
	add_action( 'woocommerce_before_shop_loop', 'aurora_commerce_wc_toolbar_start', 15 );
	add_action( 'woocommerce_before_shop_loop', 'aurora_commerce_wc_toolbar_mid', 25 );
	add_action( 'woocommerce_before_shop_loop', 'aurora_commerce_wc_toolbar_end', 35 );

	// Boutique Product Card Structure: Hover Image Swap + Vertical Circular Hover Actions.
	remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
	remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );

	add_action( 'woocommerce_before_shop_loop_item', 'aurora_commerce_wc_card_thumb_start', 5 );
	add_action( 'woocommerce_before_shop_loop_item_title', 'aurora_commerce_wc_card_hover_image', 12 );
	add_action( 'woocommerce_before_shop_loop_item_title', 'aurora_commerce_wc_card_thumb_end', 18 );
	add_action( 'woocommerce_shop_loop_item_title', 'aurora_commerce_wc_card_title', 10 );
	add_action( 'woocommerce_after_shop_loop_item_title', 'aurora_commerce_wc_card_list_excerpt', 15 );
	add_action( 'woocommerce_after_shop_loop_item', 'aurora_commerce_wc_card_info_end', 25 );

	// Quick View Modal shell in footer.
	add_action( 'wp_footer', 'aurora_commerce_render_quickview_modal', 8 );

	// Conversion Booster 4: Sticky Single Product Add-to-Cart Bar.
	add_action( 'wp_footer', 'aurora_commerce_render_sticky_atc_bar', 12 );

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

/**
 * Open Boutique Shop Toolbar wrapper before result count & ordering.
 *
 * @return void
 */
function aurora_commerce_wc_toolbar_start() {
	if ( function_exists( 'woocommerce_products_will_display' ) && ! woocommerce_products_will_display() ) {
		return;
	}
	$GLOBALS['ac_wc_toolbar_open'] = true;
	echo '<div class="ac-shop-toolbar"><div class="ac-shop-toolbar-left">';
}

/**
 * Insert Grid/List View Switcher between result count and sort dropdown.
 *
 * @return void
 */
function aurora_commerce_wc_toolbar_mid() {
	if ( empty( $GLOBALS['ac_wc_toolbar_open'] ) ) {
		return;
	}
	?>
	</div>
	<div class="ac-shop-toolbar-right">
		<div class="ac-view-switcher" role="group" aria-label="<?php esc_attr_e( 'Shop view layout', 'aurora-commerce' ); ?>">
			<button
				type="button"
				class="ac-view-btn is-active"
				data-ac-shop-view="grid"
				aria-label="<?php esc_attr_e( 'Grid view', 'aurora-commerce' ); ?>"
				aria-pressed="true"
			>
				<?php echo aurora_commerce_get_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<button
				type="button"
				class="ac-view-btn"
				data-ac-shop-view="list"
				aria-label="<?php esc_attr_e( 'List view', 'aurora-commerce' ); ?>"
				aria-pressed="false"
			>
				<?php echo aurora_commerce_get_icon( 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	<?php
}

/**
 * Close Boutique Shop Toolbar wrapper after ordering dropdown.
 *
 * @return void
 */
function aurora_commerce_wc_toolbar_end() {
	if ( empty( $GLOBALS['ac_wc_toolbar_open'] ) ) {
		return;
	}
	$GLOBALS['ac_wc_toolbar_open'] = false;
	echo '</div></div>';
}

/**
 * Open Boutique Product Card media wrapper and image link.
 *
 * @return void
 */
function aurora_commerce_wc_card_thumb_start() {
	global $product;
	$permalink = $product ? $product->get_permalink() : get_permalink();
	echo '<div class="ac-product-thumb-wrap">';
	echo '<a href="' . esc_url( $permalink ) . '" class="ac-product-thumb-link">';
}

/**
 * Render first gallery image for smooth secondary hover cross-fade.
 *
 * @return void
 */
function aurora_commerce_wc_card_hover_image() {
	global $product;
	if ( ! $product || ! method_exists( $product, 'get_gallery_image_ids' ) ) {
		return;
	}
	$gallery_ids = $product->get_gallery_image_ids();
	if ( empty( $gallery_ids ) ) {
		return;
	}
	echo wp_get_attachment_image(
		absint( $gallery_ids[0] ),
		'woocommerce_thumbnail',
		false,
		array(
			'class'       => 'ac-hover-img',
			'alt'         => '',
			'aria-hidden' => 'true',
			'loading'     => 'lazy',
		)
	);
}

/**
 * Close media link, output Boutique Hover Action Stack (Cart, Wishlist, Quick View), and open card info.
 *
 * @return void
 */
function aurora_commerce_wc_card_thumb_end() {
	global $product;
	echo '</a>';

	if ( $product ) {
		$pid        = absint( $product->get_id() );
		$permalink  = $product->get_permalink();
		$is_simple  = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
		$saved_ids  = function_exists( 'aurora_commerce_get_wishlist_ids' ) ? aurora_commerce_get_wishlist_ids() : array();
		$wl_active  = in_array( $pid, $saved_ids, true );
		$atc_url    = $is_simple ? $product->add_to_cart_url() : $permalink;
		$atc_label  = $product->add_to_cart_text();
		$atc_class  = 'ac-hover-action-btn ac-hover-atc-btn';
		if ( $is_simple ) {
			$atc_class .= ' add_to_cart_button ajax_add_to_cart';
		}
		?>
		<div class="ac-card-hover-actions" aria-label="<?php esc_attr_e( 'Quick actions', 'aurora-commerce' ); ?>">
			<a
				href="<?php echo esc_url( $atc_url ); ?>"
				class="<?php echo esc_attr( $atc_class ); ?>"
				data-quantity="1"
				data-product_id="<?php echo esc_attr( (string) $pid ); ?>"
				data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
				data-tooltip="<?php echo esc_attr( $atc_label ); ?>"
				aria-label="<?php echo esc_attr( $atc_label ); ?>"
				rel="nofollow"
			>
				<?php echo aurora_commerce_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>

			<button
				type="button"
				class="ac-hover-action-btn ac-wishlist-toggle <?php echo $wl_active ? 'is-active' : ''; ?>"
				data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
				data-tooltip="<?php echo $wl_active ? esc_attr__( 'Saved in Wishlist', 'aurora-commerce' ) : esc_attr__( 'Add to Wishlist', 'aurora-commerce' ); ?>"
				aria-pressed="<?php echo $wl_active ? 'true' : 'false'; ?>"
				aria-label="<?php echo $wl_active ? esc_attr__( 'Remove from wishlist', 'aurora-commerce' ) : esc_attr__( 'Add to wishlist', 'aurora-commerce' ); ?>"
			>
				<?php echo aurora_commerce_get_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<button
				type="button"
				class="ac-hover-action-btn ac-quickview-trigger"
				data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
				data-tooltip="<?php esc_attr_e( 'Quick View', 'aurora-commerce' ); ?>"
				aria-label="<?php echo esc_attr( sprintf( __( 'Quick view %s', 'aurora-commerce' ), $product->get_name() ) ); ?>"
			>
				<?php echo aurora_commerce_get_icon( 'eye' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<?php
	}

	echo '</div>';
	echo '<div class="ac-product-card-info">';
}

/**
 * Render clickable Boutique Product Card Title.
 *
 * @return void
 */
function aurora_commerce_wc_card_title() {
	global $product;
	$permalink = $product ? $product->get_permalink() : get_permalink();
	echo '<h2 class="' . esc_attr( apply_filters( 'woocommerce_product_loop_title_classes', 'woocommerce-loop-product__title' ) ) . '">';
	echo '<a href="' . esc_url( $permalink ) . '">' . esc_html( get_the_title() ) . '</a>';
	echo '</h2>';
}

/**
 * Render short product description excerpt (hidden in Grid view, visible in List view).
 *
 * @return void
 */
function aurora_commerce_wc_card_list_excerpt() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$raw = $product->get_short_description();
	if ( ! $raw ) {
		$raw = $product->get_description();
	}
	if ( ! $raw ) {
		return;
	}
	echo '<div class="ac-product-list-excerpt">' . esc_html( wp_trim_words( wp_strip_all_tags( $raw ), 24, '…' ) ) . '</div>';
}

/**
 * Close Boutique Product Card info container.
 *
 * @return void
 */
function aurora_commerce_wc_card_info_end() {
	echo '</div>';
}

/**
 * Output accessible Quick View Modal container in wp_footer.
 *
 * @return void
 */
function aurora_commerce_render_quickview_modal() {
	if ( ! aurora_commerce_is_wc_enhancements_enabled() ) {
		return;
	}
	?>
	<div
		id="ac-quickview-modal"
		class="ac-qv-modal"
		role="dialog"
		aria-modal="true"
		aria-hidden="true"
		aria-labelledby="ac-qv-title"
	>
		<div class="ac-qv-backdrop" data-ac-qv-close="1"></div>
		<div class="ac-qv-dialog" tabindex="-1">
			<button
				type="button"
				class="ac-qv-close"
				data-ac-qv-close="1"
				aria-label="<?php esc_attr_e( 'Close quick view', 'aurora-commerce' ); ?>"
			>
				<?php echo aurora_commerce_get_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<div class="ac-qv-body"></div>
		</div>
	</div>
	<?php
}

/**
 * Ajax: Return clean Quick View HTML for a published WooCommerce product.
 *
 * @return void
 */
function aurora_commerce_ajax_quickview() {
	if ( ! aurora_commerce_is_woocommerce_active() || ! function_exists( 'wc_get_product' ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Storefront unavailable.', 'aurora-commerce' ) ), 400 );
	}

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$product    = $product_id ? wc_get_product( $product_id ) : null;

	if ( ! $product || 'publish' !== get_post_status( $product->get_id() ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Product not found.', 'aurora-commerce' ) ), 404 );
	}

	$pid         = $product->get_id();
	$permalink   = $product->get_permalink();
	$name        = $product->get_name();
	$price_html  = $product->get_price_html();
	$is_on_sale  = $product->is_on_sale();
	$in_stock    = $product->is_in_stock();
	$is_simple   = $product->is_type( 'simple' ) && $product->is_purchasable() && $in_stock;
	$image_html  = $product->get_image( 'woocommerce_single' );
	$cat_names   = function_exists( 'wc_get_product_category_list' ) ? wp_strip_all_tags( (string) wc_get_product_category_list( $pid, ', ' ) ) : '';
	$rating_html = ( function_exists( 'wc_get_rating_html' ) && $product->get_average_rating() > 0 ) ? wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ) : '';
	$short_desc  = $product->get_short_description();
	$saved_ids   = function_exists( 'aurora_commerce_get_wishlist_ids' ) ? aurora_commerce_get_wishlist_ids() : array();
	$wl_active   = in_array( $pid, $saved_ids, true );
	$max_qty     = $product->get_max_purchase_quantity();

	ob_start();
	?>
	<div class="ac-qv-grid">
		<div class="ac-qv-media">
			<?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $is_on_sale ) : ?>
				<span class="onsale"><?php esc_html_e( 'Sale!', 'aurora-commerce' ); ?></span>
			<?php endif; ?>
		</div>

		<div class="ac-qv-info">
			<?php if ( $cat_names ) : ?>
				<span class="ac-qv-cats"><?php echo esc_html( $cat_names ); ?></span>
			<?php endif; ?>

			<h2 id="ac-qv-title" class="ac-qv-title"><?php echo esc_html( $name ); ?></h2>

			<?php if ( $rating_html ) : ?>
				<div class="ac-qv-rating"><?php echo wp_kses_post( $rating_html ); ?></div>
			<?php endif; ?>

			<?php if ( $price_html ) : ?>
				<div class="ac-qv-price"><?php echo wp_kses_post( $price_html ); ?></div>
			<?php endif; ?>

			<div class="ac-qv-stock <?php echo $in_stock ? 'is-in-stock' : 'is-out-of-stock'; ?>">
				<?php echo $in_stock ? esc_html__( 'In Stock', 'aurora-commerce' ) : esc_html__( 'Out of Stock', 'aurora-commerce' ); ?>
			</div>

			<?php if ( $short_desc ) : ?>
				<div class="ac-qv-desc"><?php echo wp_kses_post( wpautop( $short_desc ) ); ?></div>
			<?php endif; ?>

			<div class="ac-qv-actions">
				<?php if ( $is_simple ) : ?>
					<div class="ac-qv-qty-wrap">
						<button type="button" class="ac-qv-qty-btn ac-qv-qty-minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'aurora-commerce' ); ?>">−</button>
						<input
							type="number"
							class="ac-qv-qty-input"
							value="1"
							min="1"
							<?php echo ( $max_qty > 0 ) ? 'max="' . esc_attr( (string) $max_qty ) . '"' : ''; ?>
							aria-label="<?php esc_attr_e( 'Quantity', 'aurora-commerce' ); ?>"
						>
						<button type="button" class="ac-qv-qty-btn ac-qv-qty-plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'aurora-commerce' ); ?>">+</button>
					</div>

					<button
						type="button"
						class="ac-qv-atc-btn"
						data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
					>
						<?php esc_html_e( 'Add to Cart', 'aurora-commerce' ); ?>
					</button>
				<?php else : ?>
					<a href="<?php echo esc_url( $permalink ); ?>" class="ac-qv-atc-btn ac-qv-select-link">
						<?php echo $in_stock ? esc_html__( 'Select Options', 'aurora-commerce' ) : esc_html__( 'View Product', 'aurora-commerce' ); ?>
					</a>
				<?php endif; ?>

				<button
					type="button"
					class="ac-wishlist-toggle ac-qv-wl-btn <?php echo $wl_active ? 'is-active' : ''; ?>"
					data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
					aria-pressed="<?php echo $wl_active ? 'true' : 'false'; ?>"
					aria-label="<?php echo $wl_active ? esc_attr__( 'Remove from wishlist', 'aurora-commerce' ) : esc_attr__( 'Save to wishlist', 'aurora-commerce' ); ?>"
				>
					<?php echo aurora_commerce_get_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>

			<a href="<?php echo esc_url( $permalink ); ?>" class="ac-qv-details-link">
				<?php esc_html_e( 'View Full Product Details →', 'aurora-commerce' ); ?>
			</a>
		</div>
	</div>
	<?php
	wp_send_json_success( array( 'html' => (string) ob_get_clean() ) );
}
add_action( 'wp_ajax_aurora_commerce_quickview', 'aurora_commerce_ajax_quickview' );
add_action( 'wp_ajax_nopriv_aurora_commerce_quickview', 'aurora_commerce_ajax_quickview' );

/**
 * Output Sticky Single Product Add-to-Cart Bar in wp_footer.
 *
 * @return void
 */
function aurora_commerce_render_sticky_atc_bar() {
	if (
		! aurora_commerce_is_wc_enhancements_enabled()
		|| ! (bool) aurora_commerce_get_option( 'wc_sticky_atc_enabled', true )
		|| ! function_exists( 'is_product' )
		|| ! is_product()
	) {
		return;
	}

	global $product;
	if ( ! $product && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product || ! is_object( $product ) ) {
		return;
	}

	$is_simple_ready = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	$mode            = $is_simple_ready ? 'simple' : 'scroll';
	$btn_label       = $is_simple_ready ? __( 'Add to Cart', 'aurora-commerce' ) : __( 'Select Options', 'aurora-commerce' );
	?>
	<div id="ac-sticky-atc-bar" class="ac-sticky-atc-bar" aria-hidden="true">
		<div class="ac-container ac-sticky-atc-inner">
			<div class="ac-sticky-atc-product">
				<div class="ac-sticky-atc-thumb">
					<?php echo $product->get_image( 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<div class="ac-sticky-atc-meta">
					<strong class="ac-sticky-atc-title"><?php echo esc_html( $product->get_name() ); ?></strong>
					<span class="ac-sticky-atc-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				</div>
			</div>

			<button type="button" class="ac-sticky-atc-btn" data-mode="<?php echo esc_attr( $mode ); ?>">
				<?php echo esc_html( $btn_label ); ?>
			</button>
		</div>
	</div>
	<?php
}

/**
 * Render [aurora_product_search] Live Ajax Search Bar shortcode.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function aurora_commerce_render_product_search_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'placeholder' => __( 'Search products…', 'aurora-commerce' ),
			'limit'       => 6,
		),
		$atts,
		'aurora_product_search'
	);

	$placeholder = sanitize_text_field( (string) $atts['placeholder'] );
	$limit       = max( 1, min( 12, absint( $atts['limit'] ) ) );
	$is_wc       = aurora_commerce_is_woocommerce_active();

	ob_start();
	?>
	<div class="ac-ajax-search" data-limit="<?php echo esc_attr( (string) $limit ); ?>">
		<form role="search" method="get" class="ac-ajax-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input
				type="search"
				name="s"
				class="ac-ajax-search-input"
				placeholder="<?php echo esc_attr( $placeholder ); ?>"
				autocomplete="off"
				aria-label="<?php echo esc_attr( $placeholder ); ?>"
			>
			<?php if ( $is_wc ) : ?>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<button type="submit" class="ac-ajax-search-btn" aria-label="<?php esc_attr_e( 'Search', 'aurora-commerce' ); ?>">
				<?php echo aurora_commerce_get_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</form>
		<div class="ac-ajax-search-results" role="region" aria-live="polite" hidden></div>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'aurora_product_search', 'aurora_commerce_render_product_search_shortcode' );

/**
 * Ajax: Return live product search dropdown HTML.
 *
 * @return void
 */
function aurora_commerce_ajax_product_search() {
	$q     = isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$limit = isset( $_POST['limit'] ) ? max( 1, min( 12, absint( $_POST['limit'] ) ) ) : 6; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( strlen( trim( $q ) ) < 2 ) {
		wp_send_json_success( array( 'html' => '', 'count' => 0 ) );
	}

	$is_wc = aurora_commerce_is_woocommerce_active();
	$query = new WP_Query(
		array(
			'post_type'      => $is_wc ? 'product' : array( 'post', 'page' ),
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			's'              => $q,
			'no_found_rows'  => true,
		)
	);

	ob_start();
	if ( $query->have_posts() ) :
		?>
		<ul class="ac-search-list">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$pid     = get_the_ID();
				$link    = get_permalink( $pid );
				$title   = get_the_title( $pid );
				$product = ( $is_wc && function_exists( 'wc_get_product' ) ) ? wc_get_product( $pid ) : null;
				$thumb   = $product ? $product->get_image( 'thumbnail' ) : get_the_post_thumbnail( $pid, 'thumbnail' );
				$price   = $product ? $product->get_price_html() : '';
				?>
				<li>
					<a href="<?php echo esc_url( $link ); ?>" class="ac-search-item">
						<?php if ( $thumb ) : ?>
							<span class="ac-search-thumb"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php endif; ?>
						<span class="ac-search-item-meta">
							<span class="ac-search-item-title"><?php echo esc_html( $title ); ?></span>
							<?php if ( $price ) : ?>
								<span class="ac-search-price"><?php echo wp_kses_post( $price ); ?></span>
							<?php endif; ?>
						</span>
					</a>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php
		$all_url = $is_wc
			? add_query_arg( array( 's' => $q, 'post_type' => 'product' ), home_url( '/' ) )
			: add_query_arg( array( 's' => $q ), home_url( '/' ) );
		?>
		<a href="<?php echo esc_url( $all_url ); ?>" class="ac-search-all-link">
			<?php esc_html_e( 'View all results →', 'aurora-commerce' ); ?>
		</a>
		<?php
		wp_reset_postdata();
	else :
		?>
		<p class="ac-search-empty">
			<?php echo $is_wc ? esc_html__( 'No matching products found.', 'aurora-commerce' ) : esc_html__( 'No matching results found.', 'aurora-commerce' ); ?>
		</p>
		<?php
	endif;

	wp_send_json_success(
		array(
			'html'  => (string) ob_get_clean(),
			'count' => (int) $query->post_count,
		)
	);
}
add_action( 'wp_ajax_aurora_commerce_product_search', 'aurora_commerce_ajax_product_search' );
add_action( 'wp_ajax_nopriv_aurora_commerce_product_search', 'aurora_commerce_ajax_product_search' );
