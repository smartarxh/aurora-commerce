<?php
/**
 * Native Wishlist System, [aurora_wishlist] Shortcode & Automatic /wishlist/ Route.
 *
 * Eliminates 404 errors on /wishlist/, requires zero external plugins, and inherits
 * all design tokens directly from Colors & Typography theme settings.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a list of product IDs from an array or comma-separated string.
 *
 * @param mixed $raw Raw input (array or comma-separated string).
 * @return int[]
 */
function aurora_commerce_sanitize_wishlist_ids( $raw ) {
	if ( is_string( $raw ) ) {
		$raw = explode( ',', $raw );
	}
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$ids = array();
	foreach ( $raw as $item ) {
		$id = absint( $item );
		if ( $id > 0 && ! in_array( $id, $ids, true ) ) {
			$ids[] = $id;
			if ( count( $ids ) >= 100 ) {
				break;
			}
		}
	}

	return $ids;
}

/**
 * Get current visitor/user wishlist product IDs from cookie and user meta.
 *
 * @return int[]
 */
function aurora_commerce_get_wishlist_ids() {
	$cookie_ids = array();
	if ( isset( $_COOKIE['ac_wishlist_ids'] ) ) {
		$cookie_ids = aurora_commerce_sanitize_wishlist_ids( sanitize_text_field( wp_unslash( (string) $_COOKIE['ac_wishlist_ids'] ) ) );
	}

	$user_ids = array();
	if ( function_exists( 'is_user_logged_in' ) && is_user_logged_in() && function_exists( 'get_user_meta' ) && function_exists( 'get_current_user_id' ) ) {
		$saved    = get_user_meta( get_current_user_id(), '_ac_wishlist_ids', true );
		$user_ids = aurora_commerce_sanitize_wishlist_ids( $saved );
	}

	return aurora_commerce_sanitize_wishlist_ids( array_merge( $user_ids, $cookie_ids ) );
}

/**
 * Resolve the published Wishlist WordPress Page ID if one exists.
 *
 * @return int
 */
function aurora_commerce_get_wishlist_page_id() {
	$stored_id = function_exists( 'get_option' ) ? absint( get_option( 'aurora_commerce_wishlist_page_id', 0 ) ) : 0;
	if ( $stored_id && function_exists( 'get_post_status' ) && 'publish' === get_post_status( $stored_id ) ) {
		return $stored_id;
	}

	if ( function_exists( 'get_page_by_path' ) ) {
		$page = get_page_by_path( 'wishlist', OBJECT, 'page' );
		if ( $page && isset( $page->ID ) && function_exists( 'get_post_status' ) && 'publish' === get_post_status( $page->ID ) ) {
			return absint( $page->ID );
		}
	}

	return 0;
}

/**
 * Return the public Wishlist page URL.
 *
 * @return string
 */
function aurora_commerce_get_wishlist_url() {
	$page_id = aurora_commerce_get_wishlist_page_id();
	if ( $page_id && function_exists( 'get_permalink' ) ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}

	return home_url( '/wishlist/' );
}

/**
 * Determine whether the current request is targeting the Wishlist route.
 *
 * @return bool
 */
function aurora_commerce_is_wishlist_request() {
	if ( ! empty( $GLOBALS['ac_is_virtual_wishlist'] ) ) {
		return true;
	}

	$page_id = aurora_commerce_get_wishlist_page_id();
	if ( $page_id && function_exists( 'is_page' ) && is_page( $page_id ) ) {
		return true;
	}
	if ( function_exists( 'is_page' ) && is_page( 'wishlist' ) ) {
		return true;
	}

	if ( isset( $_SERVER['REQUEST_URI'] ) ) {
		$req_path  = (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
		$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$rel_path  = trim( substr( $req_path, strlen( rtrim( $home_path, '/' ) ) ), '/' );
		if ( 'wishlist' === $rel_path ) {
			return true;
		}
	}

	return false;
}

/**
 * Auto-create the published Wishlist page once so /wishlist/ works immediately.
 *
 * @return void
 */
function aurora_commerce_ensure_wishlist_page() {
	if (
		! function_exists( 'get_option' )
		|| ! function_exists( 'update_option' )
		|| ! function_exists( 'get_page_by_path' )
		|| ! function_exists( 'wp_insert_post' )
		|| ! function_exists( 'get_post_status' )
	) {
		return;
	}

	$ver = (string) get_option( 'aurora_commerce_wishlist_page_ver', '0.0.0' );
	if ( version_compare( $ver, '2.1.3', '>=' ) ) {
		return;
	}

	$existing = aurora_commerce_get_wishlist_page_id();
	if ( $existing ) {
		update_option( 'aurora_commerce_wishlist_page_id', $existing, false );
		update_option( 'aurora_commerce_wishlist_page_ver', '2.1.3', false );
		return;
	}

	$page_obj = get_page_by_path( 'wishlist', OBJECT, 'page' );
	if ( $page_obj && isset( $page_obj->ID ) && 'trash' !== get_post_status( $page_obj->ID ) ) {
		update_option( 'aurora_commerce_wishlist_page_id', absint( $page_obj->ID ), false );
		update_option( 'aurora_commerce_wishlist_page_ver', '2.1.3', false );
		return;
	}

	$new_id = wp_insert_post(
		array(
			'post_title'   => esc_html__( 'Wishlist', 'aurora-commerce' ),
			'post_name'    => 'wishlist',
			'post_content' => '[aurora_wishlist]',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		)
	);

	if ( ! is_wp_error( $new_id ) && $new_id > 0 ) {
		update_option( 'aurora_commerce_wishlist_page_id', absint( $new_id ), false );
	}
	update_option( 'aurora_commerce_wishlist_page_ver', '2.1.3', false );
}
add_action( 'after_switch_theme', 'aurora_commerce_ensure_wishlist_page' );
add_action( 'init', 'aurora_commerce_ensure_wishlist_page', 25 );

/**
 * Filter document title on virtual wishlist fallback route.
 *
 * @param array<string, string> $parts Document title parts.
 * @return array<string, string>
 */
function aurora_commerce_wishlist_document_title( $parts ) {
	$parts['title'] = esc_html__( 'Wishlist', 'aurora-commerce' );
	return $parts;
}

/**
 * Virtual /wishlist/ route fallback so /wishlist/ NEVER returns a 404 error.
 *
 * @return void
 */
function aurora_commerce_wishlist_virtual_fallback() {
	if ( ! function_exists( 'is_404' ) || ! is_404() ) {
		return;
	}
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$req_path  = (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
	$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$rel_path  = trim( substr( $req_path, strlen( rtrim( $home_path, '/' ) ) ), '/' );

	if ( 'wishlist' !== $rel_path ) {
		return;
	}

	global $wp_query;
	if ( $wp_query ) {
		$wp_query->is_404  = false;
		$wp_query->is_page = true;
	}
	$GLOBALS['ac_is_virtual_wishlist'] = true;

	status_header( 200 );
	add_filter( 'document_title_parts', 'aurora_commerce_wishlist_document_title' );

	get_header();
	echo '<main id="primary-content" class="ac-site-main ac-wishlist-page-main">';
	echo '<div class="ac-container">';
	echo aurora_commerce_render_wishlist_shortcode(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';
	echo '</main>';
	get_footer();
	exit;
}
add_action( 'template_redirect', 'aurora_commerce_wishlist_virtual_fallback', 1 );

/**
 * Build the Wishlist UI inner HTML for a given set of product IDs.
 *
 * @param int[]|null $ids Optional product ID list.
 * @return string
 */
function aurora_commerce_get_wishlist_markup( $ids = null ) {
	$ids      = ( null === $ids ) ? aurora_commerce_get_wishlist_ids() : aurora_commerce_sanitize_wishlist_ids( $ids );
	$wc_ready = aurora_commerce_is_woocommerce_active() && function_exists( 'wc_get_product' );
	$products = array();

	if ( $wc_ready && ! empty( $ids ) ) {
		foreach ( $ids as $product_id ) {
			$product = wc_get_product( $product_id );
			if ( $product && 'publish' === get_post_status( $product->get_id() ) ) {
				$products[] = $product;
			}
		}
	}

	$count        = count( $products );
	$shop_url     = ( $wc_ready && function_exists( 'wc_get_page_permalink' ) && wc_get_page_permalink( 'shop' ) )
		? wc_get_page_permalink( 'shop' )
		: home_url( '/' );
	$has_simple   = false;
	foreach ( $products as $p ) {
		if ( $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock() ) {
			$has_simple = true;
			break;
		}
	}

	ob_start();
	?>
	<div class="ac-wishlist-header">
		<div class="ac-wishlist-heading-group">
			<span class="ac-wishlist-kicker"><?php esc_html_e( 'Saved Items', 'aurora-commerce' ); ?></span>
			<div class="ac-wishlist-title-row">
				<h1 class="ac-wishlist-title"><?php esc_html_e( 'My Wishlist', 'aurora-commerce' ); ?></h1>
				<span class="ac-wishlist-count-pill" aria-live="polite"><?php echo esc_html( (string) $count ); ?></span>
			</div>
		</div>

		<?php if ( $count > 0 ) : ?>
			<div class="ac-wishlist-header-actions">
				<div class="ac-wl-view-switcher" role="group" aria-label="<?php esc_attr_e( 'Wishlist layout', 'aurora-commerce' ); ?>">
					<button
						type="button"
						class="ac-wl-view-btn is-active"
						data-ac-wl-view="list"
						aria-label="<?php esc_attr_e( 'List view', 'aurora-commerce' ); ?>"
						aria-pressed="true"
					>
						<?php echo aurora_commerce_get_icon( 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
					<button
						type="button"
						class="ac-wl-view-btn"
						data-ac-wl-view="grid"
						aria-label="<?php esc_attr_e( 'Grid view', 'aurora-commerce' ); ?>"
						aria-pressed="false"
					>
						<?php echo aurora_commerce_get_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
				<?php if ( $has_simple ) : ?>
					<button type="button" class="ac-wishlist-btn ac-wishlist-btn-primary ac-wishlist-add-all-btn">
						<?php esc_html_e( 'Add All to Cart', 'aurora-commerce' ); ?>
					</button>
				<?php endif; ?>
				<button type="button" class="ac-wishlist-btn ac-wishlist-btn-outline ac-wishlist-clear-btn">
					<?php esc_html_e( 'Clear Wishlist', 'aurora-commerce' ); ?>
				</button>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( 0 === $count ) : ?>
		<div class="ac-wishlist-empty">
			<div class="ac-wishlist-empty-icon" aria-hidden="true">
				<?php echo aurora_commerce_get_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<h2 class="ac-wishlist-empty-title"><?php esc_html_e( 'Your wishlist is empty', 'aurora-commerce' ); ?></h2>
			<p class="ac-wishlist-empty-desc">
				<?php
				echo $wc_ready
					? esc_html__( 'Tap the heart icon on any product to save your favorites here and add them to your cart anytime.', 'aurora-commerce' )
					: esc_html__( 'Save your favorite items here once your store catalog is active.', 'aurora-commerce' );
				?>
			</p>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="ac-wishlist-btn ac-wishlist-btn-primary">
				<?php echo $wc_ready ? esc_html__( 'Browse Shop', 'aurora-commerce' ) : esc_html__( 'Back to Home', 'aurora-commerce' ); ?>
			</a>
		</div>
	<?php else : ?>
		<div class="ac-wishlist-items ac-wl-view-list">
			<?php
			foreach ( $products as $product ) :
				$pid         = $product->get_id();
				$permalink   = $product->get_permalink();
				$name        = $product->get_name();
				$price_html  = $product->get_price_html();
				$is_on_sale  = $product->is_on_sale();
				$in_stock    = $product->is_in_stock();
				$is_simple   = $product->is_type( 'simple' ) && $product->is_purchasable() && $in_stock;
				$image_html  = $product->get_image( 'woocommerce_thumbnail' );
				$cat_names   = function_exists( 'wc_get_product_category_list' ) ? wp_strip_all_tags( (string) wc_get_product_category_list( $pid, ', ' ) ) : '';
				?>
				<article class="ac-wishlist-card" data-product-id="<?php echo esc_attr( (string) $pid ); ?>">
					<button
						type="button"
						class="ac-wishlist-remove-card"
						data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
						aria-label="<?php echo esc_attr( sprintf( __( 'Remove %s from wishlist', 'aurora-commerce' ), $name ) ); ?>"
						title="<?php esc_attr_e( 'Remove from wishlist', 'aurora-commerce' ); ?>"
					>
						<?php echo aurora_commerce_get_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>

					<div class="ac-wishlist-media">
						<a href="<?php echo esc_url( $permalink ); ?>" class="ac-wishlist-thumb">
							<?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>

						<?php if ( $is_on_sale ) : ?>
							<span class="ac-wishlist-sale-badge"><?php esc_html_e( 'Sale', 'aurora-commerce' ); ?></span>
						<?php endif; ?>
					</div>

					<div class="ac-wishlist-card-body">
						<?php if ( $cat_names ) : ?>
							<span class="ac-wishlist-cat"><?php echo esc_html( $cat_names ); ?></span>
						<?php endif; ?>

						<h2 class="ac-wishlist-product-title">
							<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $name ); ?></a>
						</h2>

						<?php if ( $price_html ) : ?>
							<div class="ac-wishlist-price"><?php echo wp_kses_post( $price_html ); ?></div>
						<?php endif; ?>

						<div class="ac-wishlist-stock <?php echo $in_stock ? 'is-in-stock' : 'is-out-of-stock'; ?>">
							<?php echo $in_stock ? esc_html__( 'In Stock', 'aurora-commerce' ) : esc_html__( 'Out of Stock', 'aurora-commerce' ); ?>
						</div>
					</div>

					<div class="ac-wishlist-card-actions">
						<?php if ( $is_simple ) : ?>
							<button
								type="button"
								class="ac-wishlist-btn ac-wishlist-btn-primary ac-wishlist-atc-btn"
								data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
								data-product-url="<?php echo esc_url( $permalink ); ?>"
							>
								<?php esc_html_e( 'Add to Cart', 'aurora-commerce' ); ?>
							</button>
						<?php else : ?>
							<a href="<?php echo esc_url( $permalink ); ?>" class="ac-wishlist-btn ac-wishlist-btn-outline">
								<?php echo $in_stock ? esc_html__( 'Select Options', 'aurora-commerce' ) : esc_html__( 'View Product', 'aurora-commerce' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="ac-wishlist-footer-bar">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="ac-wishlist-continue-link">
				<?php esc_html_e( '← Continue Shopping', 'aurora-commerce' ); ?>
			</a>
		</div>
	<?php endif; ?>
	<?php
	return (string) ob_get_clean();
}

/**
 * Render [aurora_wishlist] shortcode container.
 *
 * @return string
 */
function aurora_commerce_render_wishlist_shortcode() {
	return '<section class="ac-wishlist-section" data-ac-wishlist-root="1">' . aurora_commerce_get_wishlist_markup() . '</section>';
}
add_shortcode( 'aurora_wishlist', 'aurora_commerce_render_wishlist_shortcode' );

/**
 * Register Single Product wishlist button when WooCommerce enhancements are active.
 * (Shop loop cards render their unified Wishlist heart button in inc/woocommerce.php.)
 *
 * @return void
 */
function aurora_commerce_init_wishlist_hooks() {
	if ( ! aurora_commerce_is_wc_enhancements_enabled() ) {
		return;
	}

	add_action( 'woocommerce_after_add_to_cart_button', 'aurora_commerce_render_single_wishlist_btn', 20 );
}
add_action( 'init', 'aurora_commerce_init_wishlist_hooks', 20 );

/**
 * Render Save to Wishlist button next to Add to Cart on single product pages.
 *
 * @return void
 */
function aurora_commerce_render_single_wishlist_btn() {
	global $product;
	if ( ! $product || ! is_object( $product ) ) {
		return;
	}
	$pid       = absint( $product->get_id() );
	$saved_ids = aurora_commerce_get_wishlist_ids();
	$is_active = in_array( $pid, $saved_ids, true );
	?>
	<button
		type="button"
		class="ac-wishlist-toggle ac-wishlist-single-btn <?php echo $is_active ? 'is-active' : ''; ?>"
		data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
		aria-pressed="<?php echo $is_active ? 'true' : 'false'; ?>"
	>
		<span class="ac-wishlist-single-icon"><?php echo aurora_commerce_get_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<span class="ac-wishlist-single-label"><?php echo $is_active ? esc_html__( 'Saved in Wishlist', 'aurora-commerce' ) : esc_html__( 'Save to Wishlist', 'aurora-commerce' ); ?></span>
	</button>
	<?php
}

/**
 * Ajax: Persist sanitized wishlist IDs for logged-in users.
 *
 * @return void
 */
function aurora_commerce_ajax_wishlist_sync() {
	check_ajax_referer( 'aurora_commerce_wishlist_nonce', 'nonce' );

	$raw_ids = isset( $_POST['ids'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['ids'] ) ) : '';
	$ids     = aurora_commerce_sanitize_wishlist_ids( $raw_ids );

	if ( function_exists( 'is_user_logged_in' ) && is_user_logged_in() && function_exists( 'update_user_meta' ) && function_exists( 'get_current_user_id' ) ) {
		update_user_meta( get_current_user_id(), '_ac_wishlist_ids', $ids );
	}

	wp_send_json_success(
		array(
			'ids'   => $ids,
			'count' => count( $ids ),
		)
	);
}
add_action( 'wp_ajax_aurora_commerce_wishlist_sync', 'aurora_commerce_ajax_wishlist_sync' );
add_action( 'wp_ajax_nopriv_aurora_commerce_wishlist_sync', 'aurora_commerce_ajax_wishlist_sync' );

/**
 * Ajax: Read-only fragment renderer so cached /wishlist/ pages sync immediately with localStorage.
 *
 * @return void
 */
function aurora_commerce_ajax_wishlist_render() {
	$raw_ids = isset( $_POST['ids'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['ids'] ) ) : '';
	$ids     = aurora_commerce_sanitize_wishlist_ids( $raw_ids );

	wp_send_json_success(
		array(
			'html'  => aurora_commerce_get_wishlist_markup( $ids ),
			'count' => count( $ids ),
		)
	);
}
add_action( 'wp_ajax_aurora_commerce_wishlist_render', 'aurora_commerce_ajax_wishlist_render' );
add_action( 'wp_ajax_nopriv_aurora_commerce_wishlist_render', 'aurora_commerce_ajax_wishlist_render' );
