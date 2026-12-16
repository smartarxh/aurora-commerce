<?php
/**
 * Ajax Side Cart Drawer and Sticky Floating Cart Indicator.
 *
 * Uses WooCommerce native cart APIs and fragments.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * One-time migration for 2.1.1 so existing sites using old 'checkout' default switch to modal drawer.
 *
 * @return void
 */
function aurora_commerce_maybe_migrate_cart_settings() {
	if ( ! function_exists( 'get_option' ) || ! function_exists( 'update_option' ) ) {
		return;
	}
	$db_ver = (string) get_option( 'aurora_commerce_db_version', '0.0.0' );
	if ( version_compare( $db_ver, '2.1.1', '<' ) ) {
		$saved = get_option( 'aurora_commerce_settings', array() );
		if ( is_array( $saved ) && isset( $saved['floating_cart_click_action'] ) && 'checkout' === $saved['floating_cart_click_action'] ) {
			$saved['floating_cart_click_action'] = 'drawer';
			update_option( 'aurora_commerce_settings', $saved );
		}
		update_option( 'aurora_commerce_db_version', '2.1.1', false );
	}
}
add_action( 'init', 'aurora_commerce_maybe_migrate_cart_settings', 20 );

/**
 * Ensure WooCommerce cart object is initialized on frontend and Ajax requests.
 *
 * @return void
 */
function aurora_commerce_ensure_wc_cart() {
	if (
		aurora_commerce_is_woocommerce_active()
		&& function_exists( 'WC' )
		&& null === WC()->cart
		&& function_exists( 'wc_load_cart' )
		&& ( ! is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) )
	) {
		wc_load_cart();
	}
}

/**
 * Render the Side Cart inner HTML (used on initial render and Ajax fragments).
 *
 * @return string
 */
function aurora_commerce_get_side_cart_inner_html() {
	if ( ! aurora_commerce_is_woocommerce_active() ) {
		return '';
	}

	aurora_commerce_ensure_wc_cart();

	$cart          = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart : null;
	$cart_items    = $cart ? $cart->get_cart() : array();
	$item_count    = $cart ? (int) $cart->get_cart_contents_count() : 0;
	$subtotal      = $cart ? $cart->get_cart_subtotal() : '';
	$show_view     = (bool) aurora_commerce_get_option( 'side_cart_show_view_cart', true );
	$show_checkout = (bool) aurora_commerce_get_option( 'side_cart_show_checkout', true );
	$shipping_note = trim( (string) aurora_commerce_get_option( 'side_cart_shipping_note', '' ) );
	$shop_url      = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	$checkout_url  = ( function_exists( 'wc_get_checkout_url' ) && wc_get_checkout_url() ) ? wc_get_checkout_url() : home_url( '/checkout/' );
	$cart_url      = ( function_exists( 'wc_get_cart_url' ) && wc_get_cart_url() ) ? wc_get_cart_url() : home_url( '/cart/' );

	ob_start();
	?>
	<div class="ac-side-cart-inner" data-cart-count="<?php echo esc_attr( (string) $item_count ); ?>">
		<div class="ac-side-cart-header">
			<h2 id="ac-side-cart-title" class="ac-side-cart-title">
				<?php esc_html_e( 'Your Cart', 'aurora-commerce' ); ?>
				<span class="ac-side-cart-count">(<?php echo esc_html( (string) $item_count ); ?>)</span>
			</h2>
			<button
				type="button"
				class="ac-side-cart-close"
				aria-label="<?php esc_attr_e( 'Close cart drawer', 'aurora-commerce' ); ?>"
			>
				<?php echo aurora_commerce_get_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<?php
		if ( (bool) aurora_commerce_get_option( 'side_cart_free_shipping_enabled', false ) && ! empty( $cart_items ) && $cart ) :
			$fs_threshold = max( 1, (float) aurora_commerce_get_option( 'side_cart_free_shipping_amount', 100 ) );
			$fs_subtotal  = method_exists( $cart, 'get_subtotal' ) ? (float) $cart->get_subtotal() : 0.0;
			$fs_remaining = max( 0.0, $fs_threshold - $fs_subtotal );
			$fs_percent   = (int) min( 100, round( ( $fs_subtotal / $fs_threshold ) * 100 ) );
			$fs_unlocked  = ( $fs_remaining <= 0 );
			if ( $fs_unlocked ) {
				$fs_text_html = esc_html( (string) aurora_commerce_get_option( 'side_cart_free_shipping_done', __( 'Congratulations! You unlocked Free Shipping!', 'aurora-commerce' ) ) );
			} else {
				$rem_html     = function_exists( 'wc_price' ) ? wc_price( $fs_remaining ) : esc_html( number_format( $fs_remaining, 2 ) );
				$msg_tpl      = esc_html( (string) aurora_commerce_get_option( 'side_cart_free_shipping_msg', __( 'Add {remaining} more to unlock Free Shipping!', 'aurora-commerce' ) ) );
				$fs_text_html = str_replace( '{remaining}', $rem_html, $msg_tpl );
			}
			?>
			<div class="ac-free-shipping-bar <?php echo $fs_unlocked ? 'is-unlocked' : ''; ?>" data-progress="<?php echo esc_attr( (string) $fs_percent ); ?>">
				<p class="ac-fs-text"><?php echo wp_kses_post( $fs_text_html ); ?></p>
				<div class="ac-fs-track" role="progressbar" aria-valuenow="<?php echo esc_attr( (string) $fs_percent ); ?>" aria-valuemin="0" aria-valuemax="100">
					<div class="ac-fs-fill" style="width: <?php echo esc_attr( (string) $fs_percent ); ?>%;"></div>
				</div>
			</div>
		<?php endif; ?>

		<div class="ac-side-cart-notice" role="status" aria-live="polite" hidden></div>

		<?php if ( empty( $cart_items ) ) : ?>
			<div class="ac-side-cart-empty">
				<div class="ac-side-cart-empty-icon" aria-hidden="true">
					<?php echo aurora_commerce_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<p class="ac-side-cart-empty-text"><?php esc_html_e( 'Your cart is currently empty.', 'aurora-commerce' ); ?></p>
				<a class="ac-side-cart-btn ac-side-cart-continue" href="<?php echo esc_url( $shop_url ); ?>">
					<?php esc_html_e( 'Continue Shopping', 'aurora-commerce' ); ?>
				</a>
			</div>
		<?php else : ?>
			<div class="ac-side-cart-items">
				<?php
				foreach ( $cart_items as $cart_item_key => $cart_item ) :
					$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) {
						continue;
					}

					$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
					$product_permalink = $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '';
					$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );
					$product_price     = apply_filters( 'woocommerce_cart_item_price', $cart->get_product_price( $_product ), $cart_item, $cart_item_key );
					$variation_data    = function_exists( 'wc_get_formatted_cart_item_data' ) ? wc_get_formatted_cart_item_data( $cart_item ) : '';
					$max_qty           = $_product->get_max_purchase_quantity();
					?>
					<div class="ac-side-cart-item" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>">
						<div class="ac-side-cart-thumb">
							<?php if ( $product_permalink ) : ?>
								<a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							<?php else : ?>
								<?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
						</div>

						<div class="ac-side-cart-details">
							<div class="ac-side-cart-item-top">
								<div class="ac-side-cart-item-title">
									<?php if ( $product_permalink ) : ?>
										<a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $product_name ); ?></a>
									<?php else : ?>
										<?php echo wp_kses_post( $product_name ); ?>
									<?php endif; ?>
								</div>
								<button
									type="button"
									class="ac-side-cart-remove"
									data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"
									aria-label="<?php echo esc_attr( sprintf( __( 'Remove %s from cart', 'aurora-commerce' ), wp_strip_all_tags( $product_name ) ) ); ?>"
								>
									<?php echo aurora_commerce_get_icon( 'trash' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>

							<?php if ( $variation_data ) : ?>
								<div class="ac-side-cart-variations">
									<?php echo wp_kses_post( $variation_data ); ?>
								</div>
							<?php endif; ?>

							<div class="ac-side-cart-item-bottom">
								<div class="ac-qty-control" role="group" aria-label="<?php esc_attr_e( 'Quantity', 'aurora-commerce' ); ?>">
									<button
										type="button"
										class="ac-qty-btn ac-qty-minus"
										data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"
										aria-label="<?php esc_attr_e( 'Decrease quantity', 'aurora-commerce' ); ?>"
									>−</button>
									<input
										type="number"
										class="ac-qty-input"
										value="<?php echo esc_attr( (string) $cart_item['quantity'] ); ?>"
										min="0"
										<?php echo ( $max_qty > 0 ) ? 'max="' . esc_attr( (string) $max_qty ) . '"' : ''; ?>
										data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"
										aria-label="<?php esc_attr_e( 'Item quantity', 'aurora-commerce' ); ?>"
									>
									<button
										type="button"
										class="ac-qty-btn ac-qty-plus"
										data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"
										aria-label="<?php esc_attr_e( 'Increase quantity', 'aurora-commerce' ); ?>"
									>+</button>
								</div>

								<div class="ac-side-cart-item-price">
									<?php echo wp_kses_post( $product_price ); ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="ac-side-cart-footer">
				<div class="ac-side-cart-subtotal-row">
					<span><?php esc_html_e( 'Subtotal', 'aurora-commerce' ); ?></span>
					<strong class="ac-side-cart-subtotal"><?php echo wp_kses_post( $subtotal ); ?></strong>
				</div>

				<?php if ( $shipping_note ) : ?>
					<p class="ac-side-cart-note"><?php echo esc_html( $shipping_note ); ?></p>
				<?php endif; ?>

				<div class="ac-side-cart-actions">
					<?php if ( $show_checkout ) : ?>
						<a class="ac-side-cart-btn ac-side-cart-btn-primary" href="<?php echo esc_url( $checkout_url ); ?>">
							<?php esc_html_e( 'Proceed to Checkout', 'aurora-commerce' ); ?>
						</a>
					<?php endif; ?>

					<?php if ( $show_view ) : ?>
						<a class="ac-side-cart-btn ac-side-cart-btn-secondary" href="<?php echo esc_url( $cart_url ); ?>">
							<?php esc_html_e( 'View Cart', 'aurora-commerce' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Render the Sticky Floating Cart Indicator HTML.
 *
 * Completely hidden when cart is empty.
 *
 * @return string
 */
function aurora_commerce_get_floating_cart_html() {
	aurora_commerce_ensure_wc_cart();

	if ( ! aurora_commerce_is_floating_cart_enabled() ) {
		return '';
	}

	$count        = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	$click_action = sanitize_key( (string) aurora_commerce_get_option( 'floating_cart_click_action', 'drawer' ) );
	if ( ! in_array( $click_action, array( 'drawer', 'checkout', 'cart' ), true ) ) {
		$click_action = 'drawer';
	}
	$desktop_pos  = sanitize_key( (string) aurora_commerce_get_option( 'floating_cart_desktop_pos', 'top-right' ) );
	$mobile_pos   = sanitize_key( (string) aurora_commerce_get_option( 'floating_cart_mobile_pos', 'bottom-right' ) );
	$shadow       = sanitize_key( (string) aurora_commerce_get_option( 'floating_cart_shadow', 'medium' ) );
	$hover        = sanitize_key( (string) aurora_commerce_get_option( 'floating_cart_hover', 'lift' ) );
	$is_empty     = ( $count <= 0 );
	$checkout_url = ( function_exists( 'wc_get_checkout_url' ) && wc_get_checkout_url() ) ? wc_get_checkout_url() : home_url( '/checkout/' );
	$cart_url     = ( function_exists( 'wc_get_cart_url' ) && wc_get_cart_url() ) ? wc_get_cart_url() : home_url( '/cart/' );

	$target_url = '';
	if ( 'checkout' === $click_action ) {
		$target_url = $checkout_url;
	} elseif ( 'cart' === $click_action ) {
		$target_url = $cart_url;
	}

	$classes = array(
		'ac-floating-cart',
		'ac-fc-desktop-' . $desktop_pos,
		'ac-fc-mobile-' . $mobile_pos,
		'ac-fc-shadow-' . $shadow,
		'ac-fc-hover-' . $hover,
	);
	if ( $is_empty ) {
		$classes[] = 'is-empty';
	}

	$aria_label = ( 'checkout' === $click_action )
		? sprintf( __( 'Proceed to checkout (%d items)', 'aurora-commerce' ), $count )
		: sprintf( __( 'Open shopping cart (%d items)', 'aurora-commerce' ), $count );

	ob_start();
	?>
	<button
		type="button"
		id="ac-floating-cart"
		class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
		data-click-action="<?php echo esc_attr( $click_action ); ?>"
		data-target-url="<?php echo esc_url( $target_url ); ?>"
		data-checkout-url="<?php echo esc_url( $checkout_url ); ?>"
		aria-label="<?php echo esc_attr( $aria_label ); ?>"
		aria-controls="ac-side-cart-drawer"
		aria-expanded="false"
		<?php echo $is_empty ? 'hidden aria-hidden="true"' : ''; ?>
	>
		<span class="ac-fc-icon">
			<?php echo aurora_commerce_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</span>
		<span class="ac-fc-badge" aria-hidden="true"><?php echo esc_html( (string) $count ); ?></span>
	</button>
	<?php
	return (string) ob_get_clean();
}

/**
 * Output the Side Cart Drawer and Floating Cart Indicator in wp_footer.
 *
 * @return void
 */
function aurora_commerce_render_side_cart_markup() {
	if ( ! aurora_commerce_is_side_cart_enabled() ) {
		return;
	}

	$position = sanitize_key( (string) aurora_commerce_get_option( 'side_cart_position', 'right' ) );
	$position = in_array( $position, array( 'left', 'right' ), true ) ? $position : 'right';
	?>
	<div id="ac-side-cart-overlay" class="ac-side-cart-overlay" aria-hidden="true"></div>
	<aside
		id="ac-side-cart-drawer"
		class="ac-side-cart-drawer ac-drawer-<?php echo esc_attr( $position ); ?>"
		role="dialog"
		aria-modal="true"
		aria-labelledby="ac-side-cart-title"
		aria-hidden="true"
		tabindex="-1"
	>
		<?php echo aurora_commerce_get_side_cart_inner_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</aside>
	<?php
	if ( aurora_commerce_is_floating_cart_enabled() ) {
		echo aurora_commerce_get_floating_cart_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_footer', 'aurora_commerce_render_side_cart_markup', 5 );

/**
 * Register WooCommerce cart fragments for automatic native Ajax add-to-cart updates.
 *
 * @param array<string, string> $fragments Cart fragments.
 * @return array<string, string>
 */
function aurora_commerce_cart_fragments( $fragments ) {
	if ( ! aurora_commerce_is_side_cart_enabled() ) {
		return $fragments;
	}

	aurora_commerce_ensure_wc_cart();
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;

	$fragments['div.ac-side-cart-inner']     = aurora_commerce_get_side_cart_inner_html();
	$fragments['span.ac-cart-trigger-count'] = '<span class="ac-cart-trigger-count" data-count="' . esc_attr( (string) $count ) . '">' . esc_html( (string) $count ) . '</span>';

	if ( aurora_commerce_is_floating_cart_enabled() ) {
		$fragments['button#ac-floating-cart'] = aurora_commerce_get_floating_cart_html();
	}

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'aurora_commerce_cart_fragments' );

/**
 * Build standardized JSON payload for Ajax cart endpoints.
 *
 * @param string $message Status message.
 * @return array<string, mixed>
 */
function aurora_commerce_build_cart_ajax_response( $message = '' ) {
	aurora_commerce_ensure_wc_cart();
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;

	$fragments = array(
		'div.ac-side-cart-inner'     => aurora_commerce_get_side_cart_inner_html(),
		'span.ac-cart-trigger-count' => '<span class="ac-cart-trigger-count" data-count="' . esc_attr( (string) $count ) . '">' . esc_html( (string) $count ) . '</span>',
	);
	if ( aurora_commerce_is_floating_cart_enabled() ) {
		$fragments['button#ac-floating-cart'] = aurora_commerce_get_floating_cart_html();
	}

	return array(
		'fragments' => $fragments,
		'count'     => $count,
		'message'   => $message,
	);
}

/**
 * Ajax: Read-only cart fragment refresh for cached pages and drawer opens.
 *
 * @return void
 */
function aurora_commerce_ajax_refresh_cart() {
	aurora_commerce_ensure_wc_cart();

	if ( ! aurora_commerce_is_woocommerce_active() || ! function_exists( 'WC' ) || null === WC()->cart ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Cart is unavailable.', 'aurora-commerce' ) ), 400 );
	}

	if ( ! WC()->cart->is_empty() ) {
		WC()->cart->calculate_totals();
	}

	wp_send_json_success( aurora_commerce_build_cart_ajax_response() );
}
add_action( 'wp_ajax_aurora_commerce_cart_refresh', 'aurora_commerce_ajax_refresh_cart' );
add_action( 'wp_ajax_nopriv_aurora_commerce_cart_refresh', 'aurora_commerce_ajax_refresh_cart' );

/**
 * Ajax: Update item quantity in WooCommerce cart.
 *
 * @return void
 */
function aurora_commerce_ajax_update_qty() {
	check_ajax_referer( 'aurora_commerce_cart_nonce', 'nonce' );

	if ( ! aurora_commerce_is_woocommerce_active() || ! function_exists( 'WC' ) || null === WC()->cart ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Cart is unavailable.', 'aurora-commerce' ) ), 400 );
	}

	$cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
	$quantity      = isset( $_POST['quantity'] ) ? max( 0, absint( $_POST['quantity'] ) ) : 0;

	$cart_item = WC()->cart->get_cart_item( $cart_item_key );
	if ( empty( $cart_item ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Cart item not found.', 'aurora-commerce' ) ), 404 );
	}

	$_product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
	if ( $quantity > 0 && $_product && $_product->managing_stock() && ! $_product->backorders_allowed() ) {
		$stock_qty = $_product->get_stock_quantity();
		if ( null !== $stock_qty && $quantity > $stock_qty ) {
			wp_send_json_error(
				array(
					'message' => sprintf(
						/* translators: %d: available stock quantity */
						esc_html__( 'Only %d left in stock.', 'aurora-commerce' ),
						(int) $stock_qty
					),
				),
				400
			);
		}
	}

	WC()->cart->set_quantity( $cart_item_key, $quantity, true );
	WC()->cart->calculate_totals();

	$msg = ( 0 === $quantity )
		? esc_html__( 'Item removed from cart.', 'aurora-commerce' )
		: esc_html__( 'Cart updated.', 'aurora-commerce' );

	wp_send_json_success( aurora_commerce_build_cart_ajax_response( $msg ) );
}
add_action( 'wp_ajax_aurora_commerce_cart_update_qty', 'aurora_commerce_ajax_update_qty' );
add_action( 'wp_ajax_nopriv_aurora_commerce_cart_update_qty', 'aurora_commerce_ajax_update_qty' );

/**
 * Ajax: Remove an item from WooCommerce cart.
 *
 * @return void
 */
function aurora_commerce_ajax_remove_item() {
	check_ajax_referer( 'aurora_commerce_cart_nonce', 'nonce' );

	if ( ! aurora_commerce_is_woocommerce_active() || ! function_exists( 'WC' ) || null === WC()->cart ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Cart is unavailable.', 'aurora-commerce' ) ), 400 );
	}

	$cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
	if ( ! $cart_item_key || ! WC()->cart->remove_cart_item( $cart_item_key ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Unable to remove item.', 'aurora-commerce' ) ), 400 );
	}

	WC()->cart->calculate_totals();
	wp_send_json_success( aurora_commerce_build_cart_ajax_response( esc_html__( 'Item removed from cart.', 'aurora-commerce' ) ) );
}
add_action( 'wp_ajax_aurora_commerce_cart_remove_item', 'aurora_commerce_ajax_remove_item' );
add_action( 'wp_ajax_nopriv_aurora_commerce_cart_remove_item', 'aurora_commerce_ajax_remove_item' );

/**
 * Ajax: Add simple or variable product to WooCommerce cart from single product page.
 *
 * @return void
 */
function aurora_commerce_ajax_add_single() {
	check_ajax_referer( 'aurora_commerce_cart_nonce', 'nonce' );

	if ( ! aurora_commerce_is_woocommerce_active() || ! function_exists( 'WC' ) || null === WC()->cart ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Cart is unavailable.', 'aurora-commerce' ) ), 400 );
	}

	$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$quantity     = isset( $_POST['quantity'] ) ? max( 1, absint( $_POST['quantity'] ) ) : 1;
	$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
	$variations   = array();

	foreach ( $_POST as $key => $val ) {
		if ( 0 === strpos( (string) $key, 'attribute_' ) ) {
			$variations[ sanitize_text_field( (string) $key ) ] = sanitize_text_field( wp_unslash( (string) $val ) );
		}
	}

	$passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variations );
	if ( ! $passed_validation ) {
		$notices = function_exists( 'wc_get_notices' ) ? wc_get_notices( 'error' ) : array();
		if ( function_exists( 'wc_clear_notices' ) ) {
			wc_clear_notices();
		}
		$msg = ! empty( $notices[0]['notice'] ) ? wp_strip_all_tags( $notices[0]['notice'] ) : esc_html__( 'Product cannot be added to cart.', 'aurora-commerce' );
		wp_send_json_error( array( 'message' => $msg ), 400 );
	}

	$added = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variations );
	if ( ! $added ) {
		$notices = function_exists( 'wc_get_notices' ) ? wc_get_notices( 'error' ) : array();
		if ( function_exists( 'wc_clear_notices' ) ) {
			wc_clear_notices();
		}
		$msg = ! empty( $notices[0]['notice'] ) ? wp_strip_all_tags( $notices[0]['notice'] ) : esc_html__( 'This product is out of stock or unavailable.', 'aurora-commerce' );
		wp_send_json_error( array( 'message' => $msg ), 400 );
	}

	do_action( 'woocommerce_ajax_added_to_cart', $product_id );
	WC()->cart->calculate_totals();

	wp_send_json_success( aurora_commerce_build_cart_ajax_response( esc_html__( 'Product added to cart.', 'aurora-commerce' ) ) );
}
add_action( 'wp_ajax_aurora_commerce_cart_add_single', 'aurora_commerce_ajax_add_single' );
add_action( 'wp_ajax_nopriv_aurora_commerce_cart_add_single', 'aurora_commerce_ajax_add_single' );
