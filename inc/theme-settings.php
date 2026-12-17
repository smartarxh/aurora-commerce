<?php
/**
 * Central Theme Settings Panel.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Aurora Theme admin menu.
 *
 * @return void
 */
function aurora_commerce_register_admin_menu() {
	add_menu_page(
		esc_html__( 'Aurora Theme', 'aurora-commerce' ),
		esc_html__( 'Aurora Theme', 'aurora-commerce' ),
		'manage_options',
		'aurora-commerce-settings',
		'aurora_commerce_render_settings_page',
		'dashicons-art',
		58
	);

	add_submenu_page(
		'aurora-commerce-settings',
		esc_html__( 'Theme Settings', 'aurora-commerce' ),
		esc_html__( 'Theme Settings', 'aurora-commerce' ),
		'manage_options',
		'aurora-commerce-settings',
		'aurora_commerce_render_settings_page'
	);
}
add_action( 'admin_menu', 'aurora_commerce_register_admin_menu' );

/**
 * Show an admin notice if WooCommerce enhancements are enabled while WooCommerce is not installed.
 *
 * @return void
 */
function aurora_commerce_wc_missing_notice() {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	$saved = get_option( 'aurora_commerce_settings', array() );
	// Only warn if user explicitly saved wc_enhancements_enabled = true and WC is not active.
	if ( ! aurora_commerce_is_woocommerce_active() && is_array( $saved ) && ! empty( $saved['wc_enhancements_enabled'] ) ) {
		$screen = get_current_screen();
		if ( $screen && false === strpos( $screen->id, 'aurora-commerce' ) ) {
			return;
		}
		$install_url = admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' );
		?>
		<div class="notice notice-info is-dismissible">
			<p>
				<?php esc_html_e( 'Aurora Commerce WooCommerce enhancements are enabled, but WooCommerce is not currently active.', 'aurora-commerce' ); ?>
				<a href="<?php echo esc_url( $install_url ); ?>">
					<?php esc_html_e( 'Install or activate WooCommerce', 'aurora-commerce' ); ?>
				</a>
			</p>
		</div>
		<?php
	}
}
add_action( 'admin_notices', 'aurora_commerce_wc_missing_notice' );

/**
 * Return the tabbed settings schema.
 *
 * @return array<string, array<string, mixed>>
 */
function aurora_commerce_get_settings_schema() {
	$menus = wp_get_nav_menus();
	$menu_choices = array( 0 => esc_html__( '— Theme Location Default —', 'aurora-commerce' ) );
	foreach ( $menus as $menu ) {
		$menu_choices[ $menu->term_id ] = $menu->name;
	}

	$font_choices = array(
		'system' => esc_html__( 'System UI (Fastest)', 'aurora-commerce' ),
	);
	if ( function_exists( 'aurora_commerce_get_google_font_catalog' ) ) {
		foreach ( aurora_commerce_get_google_font_catalog() as $f_key => $f_meta ) {
			$font_choices[ $f_key ] = $f_meta['label'];
		}
	}
	$font_choices['georgia'] = esc_html__( 'Georgia (Classic Web Safe Serif)', 'aurora-commerce' );
	$font_choices['mono']    = esc_html__( 'Monospace', 'aurora-commerce' );
	$font_choices['custom']  = esc_html__( 'Custom Uploaded Font (WOFF2)', 'aurora-commerce' );

	$pages              = function_exists( 'get_pages' ) ? get_pages( array( 'post_status' => 'publish' ) ) : array();
	$page_choices       = array( 0 => esc_html__( '— Theme Default 404 —', 'aurora-commerce' ) );
	$maint_page_choices = array( 0 => esc_html__( '— Built-in Branded Maintenance Screen —', 'aurora-commerce' ) );
	if ( is_array( $pages ) ) {
		foreach ( $pages as $p ) {
			$label                        = $p->post_title ? $p->post_title : sprintf( '#%d', $p->ID );
			$page_choices[ $p->ID ]       = $label;
			$maint_page_choices[ $p->ID ] = $label;
		}
	}

	return array(
		'general' => array(
			'label'  => esc_html__( 'General', 'aurora-commerce' ),
			'fields' => array(
				'custom_logo_id'       => array( 'label' => __( 'Logo Upload', 'aurora-commerce' ), 'type' => 'media' ),
				'site_width'           => array( 'label' => __( 'Site Width', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'full' => __( 'Full Width', 'aurora-commerce' ), 'boxed' => __( 'Boxed', 'aurora-commerce' ) ) ),
				'container_width'      => array( 'label' => __( 'Container Width (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 800, 'max' => 1600 ),
				'default_spacing'      => array( 'label' => __( 'Default Grid Spacing (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 8, 'max' => 64 ),
				'button_style'         => array( 'label' => __( 'Button Style', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'solid' => __( 'Solid', 'aurora-commerce' ), 'outline' => __( 'Outline', 'aurora-commerce' ), 'pill' => __( 'Pill', 'aurora-commerce' ) ) ),
				'global_border_radius' => array( 'label' => __( 'Global Border Radius (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 32 ),
				'back_to_top'          => array( 'label' => __( 'Back-to-Top Button', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Show floating back-to-top button on scroll.', 'aurora-commerce' ) ),
			),
		),
		'header' => array(
			'label'  => esc_html__( 'Header', 'aurora-commerce' ),
			'fields' => array(
				'header_layout'            => array( 'label' => __( 'Header Layout', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'left-logo' => __( 'Logo Left / Menu Right', 'aurora-commerce' ), 'centered' => __( 'Centered Logo & Menu', 'aurora-commerce' ) ) ),
				'logo_width'               => array( 'label' => __( 'Logo Max Width (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 40, 'max' => 400 ),
				'logo_height'              => array( 'label' => __( 'Logo Max Height (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 20, 'max' => 200 ),
				'show_site_title'          => array( 'label' => __( 'Show Site Title', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'show_tagline'             => array( 'label' => __( 'Show Tagline', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'header_menu'              => array( 'label' => __( 'Main Navigation Menu', 'aurora-commerce' ), 'type' => 'select', 'options' => $menu_choices ),
				'header_bg_color'          => array( 'label' => __( 'Header Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'header_text_color'        => array( 'label' => __( 'Header Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'header_sticky'            => array( 'label' => __( 'Sticky Header', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'header_transparent'       => array( 'label' => __( 'Transparent Header (Front Page)', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'header_padding_y'         => array( 'label' => __( 'Header Vertical Padding (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 4, 'max' => 60 ),
				'header_cta_text'          => array( 'label' => __( 'Action Button Text', 'aurora-commerce' ), 'type' => 'text' ),
				'header_cta_url'           => array( 'label' => __( 'Action Button URL', 'aurora-commerce' ), 'type' => 'url' ),
				'header_mobile_breakpoint' => array( 'label' => __( 'Mobile Menu Breakpoint (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 480, 'max' => 1280 ),
			),
		),
		'footer' => array(
			'label'  => esc_html__( 'Footer', 'aurora-commerce' ),
			'fields' => array(
				'footer_layout'      => array( 'label' => __( 'Footer Layout', 'aurora-commerce' ), 'type' => 'select', 'options' => array( '4-columns' => __( '4 Widget Columns', 'aurora-commerce' ), '3-columns' => __( '3 Widget Columns', 'aurora-commerce' ), '2-columns' => __( '2 Widget Columns', 'aurora-commerce' ), 'minimal' => __( 'Minimal (Bottom Bar Only)', 'aurora-commerce' ) ) ),
				'footer_bg_color'    => array( 'label' => __( 'Footer Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'footer_text_color'  => array( 'label' => __( 'Footer Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'footer_copyright'   => array( 'label' => __( 'Copyright Text', 'aurora-commerce' ), 'type' => 'text', 'desc' => __( 'Supports {year} and {site_title} placeholders.', 'aurora-commerce' ) ),
				'footer_menu'        => array( 'label' => __( 'Footer Menu', 'aurora-commerce' ), 'type' => 'select', 'options' => $menu_choices ),
				'footer_show_social' => array( 'label' => __( 'Show Social Links', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'social_facebook'    => array( 'label' => __( 'Facebook URL', 'aurora-commerce' ), 'type' => 'url' ),
				'social_instagram'   => array( 'label' => __( 'Instagram URL', 'aurora-commerce' ), 'type' => 'url' ),
				'social_twitter'     => array( 'label' => __( 'X / Twitter URL', 'aurora-commerce' ), 'type' => 'url' ),
				'social_linkedin'    => array( 'label' => __( 'LinkedIn URL', 'aurora-commerce' ), 'type' => 'url' ),
				'footer_padding_y'   => array( 'label' => __( 'Footer Vertical Padding (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 12, 'max' => 120 ),
			),
		),
		'typography' => array(
			'label'  => esc_html__( 'Colors & Typography', 'aurora-commerce' ),
			'fields' => array(
				'color_primary'       => array( 'label' => __( 'Primary Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_secondary'     => array( 'label' => __( 'Secondary Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_accent'        => array( 'label' => __( 'Accent Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_body_text'     => array( 'label' => __( 'Body Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_heading'       => array( 'label' => __( 'Heading Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_background'    => array( 'label' => __( 'Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_link'           => array( 'label' => __( 'Link Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_btn_bg'         => array( 'label' => __( 'Button Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_btn_text'       => array( 'label' => __( 'Button Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_btn_hover_bg'   => array( 'label' => __( 'Button Hover Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'color_btn_hover_text' => array( 'label' => __( 'Button Hover Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'font_family_global'   => array( 'label' => __( 'Global Font Family', 'aurora-commerce' ), 'type' => 'select', 'options' => $font_choices ),
				'font_family_heading'  => array( 'label' => __( 'Heading Font Family', 'aurora-commerce' ), 'type' => 'select', 'options' => array_merge( array( 'inherit' => __( 'Inherit Global', 'aurora-commerce' ) ), $font_choices ), 'desc' => __( 'Applied to H1–H6 headings and Universal Templates.', 'aurora-commerce' ) ),
				'font_family_body'     => array( 'label' => __( 'Body Font Family', 'aurora-commerce' ), 'type' => 'select', 'options' => array_merge( array( 'inherit' => __( 'Inherit Global', 'aurora-commerce' ) ), $font_choices ), 'desc' => __( 'Applied to body paragraphs and general text.', 'aurora-commerce' ) ),
				'font_size_body'      => array( 'label' => __( 'Body Font Size (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 12, 'max' => 24 ),
				'line_height_body'    => array( 'label' => __( 'Body Line Height', 'aurora-commerce' ), 'type' => 'number', 'step' => '0.05', 'min' => 1.1, 'max' => 2.2 ),
				'font_size_h1'        => array( 'label' => __( 'H1 Font Size (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 24, 'max' => 72 ),
				'line_height_heading' => array( 'label' => __( 'Heading Line Height', 'aurora-commerce' ), 'type' => 'number', 'step' => '0.05', 'min' => 1.0, 'max' => 1.8 ),
				'custom_font_name'    => array( 'label' => __( 'Custom Font Family Name', 'aurora-commerce' ), 'type' => 'text', 'desc' => __( 'Example: Poppins, Plus Jakarta Sans. Then select "Custom Uploaded Font (WOFF2)" above.', 'aurora-commerce' ) ),
				'custom_font_url'     => array( 'label' => __( 'Custom Font File (.woff2)', 'aurora-commerce' ), 'type' => 'font_file', 'desc' => __( 'Upload a .woff2 font file to host fonts locally with zero external requests.', 'aurora-commerce' ) ),
			),
		),
		'layout' => array(
			'label'  => esc_html__( 'Layout', 'aurora-commerce' ),
			'fields' => array(
				'blog_sidebar_position' => array( 'label' => __( 'Blog Sidebar Position', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'right' => __( 'Right', 'aurora-commerce' ), 'left' => __( 'Left', 'aurora-commerce' ), 'none' => __( 'No Sidebar', 'aurora-commerce' ) ) ),
				'archive_layout'        => array( 'label' => __( 'Archive Layout', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'grid' => __( 'Grid', 'aurora-commerce' ), 'list' => __( 'List', 'aurora-commerce' ) ) ),
				'single_show_meta'      => array( 'label' => __( 'Show Post Meta', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'single_show_featured'  => array( 'label' => __( 'Show Featured Image on Single Post', 'aurora-commerce' ), 'type' => 'checkbox' ),
			),
		),
		'woocommerce' => array(
			'label'  => esc_html__( 'WooCommerce', 'aurora-commerce' ),
			'fields' => array(
				'wc_enhancements_enabled' => array( 'label' => __( 'Enable Theme WooCommerce Enhancements', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Applies custom shop layouts, product card styles, and cart drawer when WooCommerce is active.', 'aurora-commerce' ) ),
				'wc_shop_layout'          => array( 'label' => __( 'Shop Layout', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'grid' => __( 'Grid', 'aurora-commerce' ), 'boxed' => __( 'Boxed Cards', 'aurora-commerce' ) ) ),
				'wc_grid_columns'         => array( 'label' => __( 'Product Grid Columns', 'aurora-commerce' ), 'type' => 'number', 'min' => 2, 'max' => 6 ),
				'wc_image_ratio'          => array( 'label' => __( 'Product Image Ratio', 'aurora-commerce' ), 'type' => 'select', 'options' => array( '1-1' => '1:1 (Square)', '4-5' => '4:5 (Portrait)', '16-9' => '16:9 (Wide)', 'auto' => __( 'Natural', 'aurora-commerce' ) ) ),
				'wc_card_style'           => array( 'label' => __( 'Product Card Style', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'elevated' => __( 'Elevated Shadow', 'aurora-commerce' ), 'bordered' => __( 'Bordered', 'aurora-commerce' ), 'minimal' => __( 'Minimal', 'aurora-commerce' ) ) ),
				'wc_atc_style'            => array( 'label' => __( 'Add-to-Cart Button Style', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'solid' => __( 'Solid', 'aurora-commerce' ), 'outline' => __( 'Outline', 'aurora-commerce' ), 'full' => __( 'Full Width', 'aurora-commerce' ) ) ),
				'wc_product_spacing'      => array( 'label' => __( 'Product Grid Spacing (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 8, 'max' => 48 ),
				'wc_shop_sidebar'         => array( 'label' => __( 'Shop Sidebar Visibility', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'none' => __( 'Hidden (Full Width)', 'aurora-commerce' ), 'left' => __( 'Left Sidebar', 'aurora-commerce' ), 'right' => __( 'Right Sidebar', 'aurora-commerce' ) ) ),
				'wc_product_layout'       => array( 'label' => __( 'Single Product Layout', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'standard' => __( 'Standard (50/50)', 'aurora-commerce' ), 'wide-gallery' => __( 'Wide Gallery', 'aurora-commerce' ) ) ),
				'wc_show_related'         => array( 'label' => __( 'Show Related Products', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'wc_cart_drawer_enabled'  => array( 'label' => __( 'Enable Ajax Side Cart Drawer', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'wc_buy_now_enabled'      => array( 'label' => __( 'Enable "Buy Now" Direct Checkout Button', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Adds a direct checkout button next to Add to Cart on single product pages.', 'aurora-commerce' ) ),
				'wc_buy_now_label'        => array( 'label' => __( 'Buy Now Button Text', 'aurora-commerce' ), 'type' => 'text' ),
				'wc_distraction_free_co'  => array( 'label' => __( 'Distraction-Free Checkout', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Hides header navigation and footer widgets on the Checkout page for higher conversion.', 'aurora-commerce' ) ),
				'wc_sale_countdown'       => array( 'label' => __( 'Native Sale Countdown Timer', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Automatically shows a countdown timer on products that have a scheduled WooCommerce sale end date.', 'aurora-commerce' ) ),
				'wc_trust_badges_enabled' => array( 'label' => __( 'Show Product Trust Badges', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Displays lightweight trust badges below the Add to Cart button.', 'aurora-commerce' ) ),
				'wc_trust_badges_text'    => array( 'label' => __( 'Trust Badges Items (separated by |)', 'aurora-commerce' ), 'type' => 'text', 'desc' => __( 'Example: Cash on Delivery | Fast Shipping | Easy 7-Day Returns', 'aurora-commerce' ) ),
				'wc_sticky_atc_enabled'   => array( 'label' => __( 'Sticky Add-to-Cart Bar (Single Product)', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Shows a floating Add to Cart bar at the bottom when visitors scroll past the main product form.', 'aurora-commerce' ) ),
			),
		),
		'single_product' => array(
			'label'  => esc_html__( 'Single Product', 'aurora-commerce' ),
			'fields' => array(
				'sp_heading_color'         => array( 'label' => __( 'Product Title & Heading Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_price_color'           => array( 'label' => __( 'Price Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_sale_price_old_color'  => array( 'label' => __( 'Old / Strikethrough Price Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_body_color'            => array( 'label' => __( 'Description & Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_btn_bg_color'          => array( 'label' => __( 'Add to Cart Button Background', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_btn_text_color'        => array( 'label' => __( 'Add to Cart Button Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_btn_hover_bg_color'    => array( 'label' => __( 'Add to Cart Button Hover Background', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_buy_now_bg_color'      => array( 'label' => __( 'Buy Now Button Background', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_buy_now_text_color'    => array( 'label' => __( 'Buy Now Button Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_variant_label_color'   => array( 'label' => __( 'Variant Label Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_dropdown_bg_color'     => array( 'label' => __( 'Variant Dropdown & Pill Background', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_dropdown_text_color'   => array( 'label' => __( 'Variant Dropdown & Pill Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_dropdown_border_color' => array( 'label' => __( 'Variant Dropdown, Pill & Quantity Border', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_variant_active_bg'     => array( 'label' => __( 'Active / Selected Variant Background', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_variant_active_text'   => array( 'label' => __( 'Active / Selected Variant Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_sale_badge_bg'         => array( 'label' => __( 'Sale Badge Background', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_sale_badge_text'       => array( 'label' => __( 'Sale Badge Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'sp_tab_active_color'      => array( 'label' => __( 'Active Tab & Gallery Highlight Color', 'aurora-commerce' ), 'type' => 'color' ),
			),
		),
		'side_cart' => array(
			'label'  => esc_html__( 'Side Cart', 'aurora-commerce' ),
			'fields' => array(
				'side_cart_position'        => array( 'label' => __( 'Drawer Position', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'right' => __( 'Right', 'aurora-commerce' ), 'left' => __( 'Left', 'aurora-commerce' ) ) ),
				'side_cart_width'           => array( 'label' => __( 'Drawer Width (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 280, 'max' => 640 ),
				'side_cart_bg_color'        => array( 'label' => __( 'Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'side_cart_heading_color'   => array( 'label' => __( 'Heading Color', 'aurora-commerce' ), 'type' => 'color' ),
				'side_cart_text_color'      => array( 'label' => __( 'Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'side_cart_price_color'     => array( 'label' => __( 'Price Color', 'aurora-commerce' ), 'type' => 'color' ),
				'side_cart_btn_bg'          => array( 'label' => __( 'Button Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'side_cart_btn_text'        => array( 'label' => __( 'Button Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'side_cart_overlay_color'   => array( 'label' => __( 'Overlay Color', 'aurora-commerce' ), 'type' => 'color' ),
				'side_cart_overlay_opacity' => array( 'label' => __( 'Overlay Opacity (%)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 95 ),
				'side_cart_border_color'    => array( 'label' => __( 'Border Color', 'aurora-commerce' ), 'type' => 'color' ),
				'side_cart_anim_speed'      => array( 'label' => __( 'Animation Speed (ms)', 'aurora-commerce' ), 'type' => 'number', 'min' => 100, 'max' => 1000 ),
				'side_cart_btn_radius'      => array( 'label' => __( 'Button Border Radius (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 32 ),
				'side_cart_show_view_cart'  => array( 'label' => __( 'Show View Cart Button', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'side_cart_show_checkout'   => array( 'label' => __( 'Show Checkout Button', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'side_cart_auto_open'       => array( 'label' => __( 'Auto-Open After Add to Cart', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'side_cart_close_overlay'   => array( 'label' => __( 'Close on Overlay Click', 'aurora-commerce' ), 'type' => 'checkbox' ),
				'side_cart_shipping_note'         => array( 'label' => __( 'Shipping / Tax Note', 'aurora-commerce' ), 'type' => 'text' ),
				'side_cart_disabled_pages'        => array( 'label' => __( 'Disable on Page IDs', 'aurora-commerce' ), 'type' => 'text', 'desc' => __( 'Comma-separated page IDs where the side cart should not load.', 'aurora-commerce' ) ),
				'side_cart_free_shipping_enabled' => array( 'label' => __( 'Enable Free Shipping Progress Bar', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Displays a dynamic goal bar inside the Side Cart encouraging customers to reach free shipping.', 'aurora-commerce' ) ),
				'side_cart_free_shipping_amount'  => array( 'label' => __( 'Free Shipping Target Amount', 'aurora-commerce' ), 'type' => 'number', 'min' => 1, 'max' => 100000 ),
				'side_cart_free_shipping_msg'     => array( 'label' => __( 'Progress Message', 'aurora-commerce' ), 'type' => 'text', 'desc' => __( 'Supports {remaining} placeholder.', 'aurora-commerce' ) ),
				'side_cart_free_shipping_done'    => array( 'label' => __( 'Unlocked Message', 'aurora-commerce' ), 'type' => 'text' ),
			),
		),
		'floating_cart' => array(
			'label'  => esc_html__( 'Floating Cart', 'aurora-commerce' ),
			'fields' => array(
				'floating_cart_enabled'          => array( 'label' => __( 'Enable Floating Cart Indicator', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Automatically hides when cart is empty.', 'aurora-commerce' ) ),
				'floating_cart_click_action'     => array( 'label' => __( 'Cart Icon Click Action', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'drawer' => __( 'Open Side Cart Modal / Drawer (Recommended)', 'aurora-commerce' ), 'checkout' => __( 'Go Directly to Checkout Page', 'aurora-commerce' ), 'cart' => __( 'Go to Cart Page', 'aurora-commerce' ) ), 'desc' => __( 'Opens the Side Cart modal (with direct Proceed to Checkout button) or navigates directly on click.', 'aurora-commerce' ) ),
				'floating_cart_desktop_pos'      => array( 'label' => __( 'Desktop Position', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'top-right' => __( 'Top Right', 'aurora-commerce' ), 'top-left' => __( 'Top Left', 'aurora-commerce' ), 'middle-right' => __( 'Middle Right', 'aurora-commerce' ), 'middle-left' => __( 'Middle Left', 'aurora-commerce' ), 'bottom-right' => __( 'Bottom Right', 'aurora-commerce' ), 'bottom-left' => __( 'Bottom Left', 'aurora-commerce' ) ) ),
				'floating_cart_desktop_v_offset' => array( 'label' => __( 'Desktop Vertical Offset (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 600, 'desc' => __( 'Distance from Top (for Top positions) or Bottom (for Bottom positions) on Desktop.', 'aurora-commerce' ) ),
				'floating_cart_desktop_h_offset' => array( 'label' => __( 'Desktop Horizontal Offset (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 300, 'desc' => __( 'Distance from Left or Right edge on Desktop.', 'aurora-commerce' ) ),
				'floating_cart_mobile_pos'       => array( 'label' => __( 'Mobile Position', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'top-right' => __( 'Top Right', 'aurora-commerce' ), 'top-left' => __( 'Top Left', 'aurora-commerce' ), 'middle-right' => __( 'Middle Right', 'aurora-commerce' ), 'middle-left' => __( 'Middle Left', 'aurora-commerce' ), 'bottom-right' => __( 'Bottom Right', 'aurora-commerce' ), 'bottom-left' => __( 'Bottom Left', 'aurora-commerce' ) ) ),
				'floating_cart_mobile_v_offset'  => array( 'label' => __( 'Mobile Vertical Offset (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 500, 'desc' => __( 'Distance from Top (for Top positions) or Bottom (for Bottom positions) on Mobile.', 'aurora-commerce' ) ),
				'floating_cart_mobile_h_offset'  => array( 'label' => __( 'Mobile Horizontal Offset (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 200, 'desc' => __( 'Distance from Left or Right edge on Mobile.', 'aurora-commerce' ) ),
				'floating_cart_z_index'          => array( 'label' => __( 'Z-Index', 'aurora-commerce' ), 'type' => 'number', 'min' => 100, 'max' => 99999 ),
				'floating_cart_icon_color'       => array( 'label' => __( 'Cart Icon Color', 'aurora-commerce' ), 'type' => 'color' ),
				'floating_cart_bg_color'         => array( 'label' => __( 'Button Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'floating_cart_hover_bg'         => array( 'label' => __( 'Button Hover Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'floating_cart_badge_bg'         => array( 'label' => __( 'Badge Background Color', 'aurora-commerce' ), 'type' => 'color' ),
				'floating_cart_badge_text'       => array( 'label' => __( 'Badge Text Color', 'aurora-commerce' ), 'type' => 'color' ),
				'floating_cart_icon_size'        => array( 'label' => __( 'Icon Size (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 14, 'max' => 40 ),
				'floating_cart_btn_size'         => array( 'label' => __( 'Button Size (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 36, 'max' => 88 ),
				'floating_cart_radius'           => array( 'label' => __( 'Border Radius (%)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 50 ),
				'floating_cart_shadow'           => array( 'label' => __( 'Shadow', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'none' => __( 'None', 'aurora-commerce' ), 'soft' => __( 'Soft', 'aurora-commerce' ), 'medium' => __( 'Medium', 'aurora-commerce' ), 'strong' => __( 'Strong', 'aurora-commerce' ) ) ),
				'floating_cart_hover'            => array( 'label' => __( 'Hover Effect', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'lift' => __( 'Lift', 'aurora-commerce' ), 'scale' => __( 'Scale', 'aurora-commerce' ), 'none' => __( 'None', 'aurora-commerce' ) ) ),
				'floating_cart_disabled_pages'   => array( 'label' => __( 'Disable on Page IDs', 'aurora-commerce' ), 'type' => 'text', 'desc' => __( 'Comma-separated page IDs where the floating cart should be hidden.', 'aurora-commerce' ) ),
			),
		),
		'modules' => array(
			'label'  => esc_html__( 'Modules & Tools', 'aurora-commerce' ),
			'fields' => array(
				'custom_404_page_id'       => array( 'label' => __( 'Custom 404 Page', 'aurora-commerce' ), 'type' => 'select', 'options' => $page_choices, 'desc' => __( 'Select any Elementor or Block Editor page to replace the default 404 page.', 'aurora-commerce' ) ),
				'enable_duplicator'        => array( 'label' => __( '1-Click Page / Post / Layout Duplicator', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Adds a Duplicate link to Pages, Posts, Products, and Header & Footer Layouts.', 'aurora-commerce' ) ),
				'enable_login_branding'    => array( 'label' => __( 'Custom WordPress Login Page Branding', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Styles /wp-login.php with your theme logo and primary color.', 'aurora-commerce' ) ),
				'cookie_banner_enabled'    => array( 'label' => __( 'Lightweight Cookie Consent Banner', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Displays a minimal bottom cookie banner (0 KB loaded when disabled).', 'aurora-commerce' ) ),
				'cookie_banner_text'       => array( 'label' => __( 'Cookie Banner Message', 'aurora-commerce' ), 'type' => 'text' ),
				'cookie_banner_btn_text'   => array( 'label' => __( 'Cookie Accept Button Text', 'aurora-commerce' ), 'type' => 'text' ),
				'cookie_banner_policy_url' => array( 'label' => __( 'Privacy Policy URL (Optional)', 'aurora-commerce' ), 'type' => 'url' ),
				'maintenance_mode_enabled' => array( 'label' => __( '1-Click Maintenance / Coming Soon Mode', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Shows a 503 Maintenance screen to visitors while logged-in admins/editors can still browse and edit normally.', 'aurora-commerce' ) ),
				'maintenance_page_id'      => array( 'label' => __( 'Custom Maintenance Page (Optional)', 'aurora-commerce' ), 'type' => 'select', 'options' => $maint_page_choices, 'desc' => __( 'Choose an Elementor or Block page, or use the built-in branded Maintenance screen.', 'aurora-commerce' ) ),
				'maintenance_title'        => array( 'label' => __( 'Maintenance Heading', 'aurora-commerce' ), 'type' => 'text' ),
				'maintenance_message'      => array( 'label' => __( 'Maintenance Message', 'aurora-commerce' ), 'type' => 'text' ),
				'header_scripts'           => array( 'label' => __( 'Header Scripts (<head>)', 'aurora-commerce' ), 'type' => 'raw_code', 'desc' => __( 'Insert Google Analytics, Meta Pixel, or verification tags inside <head>.', 'aurora-commerce' ) ),
				'footer_scripts'           => array( 'label' => __( 'Footer Scripts (before </body>)', 'aurora-commerce' ), 'type' => 'raw_code', 'desc' => __( 'Insert live chat widgets or tracking pixels before </body>.', 'aurora-commerce' ) ),
			),
		),
		'advanced' => array(
			'label'  => esc_html__( 'Performance / Advanced', 'aurora-commerce' ),
			'fields' => array(
				'smooth_scroll'          => array( 'label' => __( 'Smooth Anchor Scroll (#contact, #services, etc.)', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Smoothly glides to anchor sections instead of jumping abruptly.', 'aurora-commerce' ) ),
				'smooth_scroll_speed'    => array( 'label' => __( 'Smooth Scroll Speed (ms)', 'aurora-commerce' ), 'type' => 'number', 'min' => 200, 'max' => 1800, 'desc' => __( 'Duration of the smooth scroll glide animation (default: 750ms).', 'aurora-commerce' ) ),
				'smooth_scroll_offset'   => array( 'label' => __( 'Sticky Header Scroll Offset (px)', 'aurora-commerce' ), 'type' => 'number', 'min' => 0, 'max' => 240, 'desc' => __( 'Extra top offset so anchor sections do not land behind sticky headers.', 'aurora-commerce' ) ),
				'scroll_reveal_enabled'  => array( 'label' => __( 'Enable Scroll Reveal Animations', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Smoothly reveals sections and .ac-reveal elements as you scroll (respects reduced motion).', 'aurora-commerce' ) ),
				'scroll_reveal_style'    => array( 'label' => __( 'Default Scroll Reveal Style', 'aurora-commerce' ), 'type' => 'select', 'options' => array( 'fade-up' => __( 'Fade Up (Smooth)', 'aurora-commerce' ), 'fade-in' => __( 'Fade In (Subtle)', 'aurora-commerce' ), 'slide-left' => __( 'Slide from Left', 'aurora-commerce' ), 'zoom-in' => __( 'Soft Zoom In', 'aurora-commerce' ) ) ),
				'elementor_sync_tokens'  => array( 'label' => __( 'Sync Colors & Fonts with Elementor', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Maps Aurora theme colors and fonts to Elementor global CSS variables.', 'aurora-commerce' ) ),
				'github_updater_enabled' => array( 'label' => __( 'Enable GitHub Release Auto-Updater', 'aurora-commerce' ), 'type' => 'checkbox', 'desc' => __( 'Checks your GitHub repository releases for 1-click theme updates in Dashboard -> Updates.', 'aurora-commerce' ) ),
				'github_repo_slug'       => array( 'label' => __( 'GitHub Repository (owner/repo)', 'aurora-commerce' ), 'type' => 'text', 'desc' => __( 'Example: smartarxh/aurora-commerce', 'aurora-commerce' ) ),
				'custom_css'             => array( 'label' => __( 'Additional Custom CSS', 'aurora-commerce' ), 'type' => 'textarea' ),
			),
		),
	);
}

/**
 * Sanitize and save settings submitted from the current tab.
 *
 * @return void
 */
function aurora_commerce_handle_settings_actions() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Save tab settings.
	if ( isset( $_POST['aurora_commerce_save_settings'] ) && check_admin_referer( 'aurora_commerce_settings_nonce', 'aurora_commerce_nonce' ) ) {
		$tab    = isset( $_POST['ac_current_tab'] ) ? sanitize_key( wp_unslash( $_POST['ac_current_tab'] ) ) : 'general';
		$schema = aurora_commerce_get_settings_schema();
		if ( ! isset( $schema[ $tab ] ) ) {
			return;
		}

		$current  = aurora_commerce_get_settings();
		$defaults = aurora_commerce_get_default_settings();
		$input    = isset( $_POST['ac_settings'] ) && is_array( $_POST['ac_settings'] ) ? wp_unslash( $_POST['ac_settings'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		foreach ( $schema[ $tab ]['fields'] as $key => $field ) {
			$type = $field['type'];
			if ( 'checkbox' === $type ) {
				$current[ $key ] = ! empty( $input[ $key ] );
			} elseif ( 'number' === $type ) {
				$val = isset( $input[ $key ] ) ? floatval( $input[ $key ] ) : $defaults[ $key ];
				if ( isset( $field['min'] ) ) {
					$val = max( (float) $field['min'], $val );
				}
				if ( isset( $field['max'] ) ) {
					$val = min( (float) $field['max'], $val );
				}
				$current[ $key ] = ( isset( $field['step'] ) ) ? $val : (int) round( $val );
			} elseif ( 'color' === $type ) {
				$hex             = isset( $input[ $key ] ) ? sanitize_hex_color( (string) $input[ $key ] ) : '';
				$current[ $key ] = $hex ? $hex : $defaults[ $key ];
			} elseif ( 'url' === $type || 'font_file' === $type ) {
				$current[ $key ] = isset( $input[ $key ] ) ? esc_url_raw( (string) $input[ $key ] ) : '';
			} elseif ( 'select' === $type ) {
				$val             = isset( $input[ $key ] ) ? sanitize_text_field( (string) $input[ $key ] ) : $defaults[ $key ];
				$current[ $key ] = array_key_exists( $val, $field['options'] ) || array_key_exists( (int) $val, $field['options'] ) ? $val : $defaults[ $key ];
			} elseif ( 'media' === $type ) {
				$current[ $key ] = isset( $input[ $key ] ) ? absint( $input[ $key ] ) : 0;
			} elseif ( 'raw_code' === $type ) {
				$raw_code        = isset( $input[ $key ] ) ? (string) $input[ $key ] : '';
				$current[ $key ] = current_user_can( 'unfiltered_html' ) ? $raw_code : wp_kses_post( $raw_code );
			} elseif ( 'textarea' === $type ) {
				$current[ $key ] = isset( $input[ $key ] ) ? wp_strip_all_tags( (string) $input[ $key ] ) : '';
			} else {
				$current[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( (string) $input[ $key ] ) : '';
			}
		}

		update_option( 'aurora_commerce_settings', $current );
		add_settings_error( 'aurora_commerce', 'settings_saved', esc_html__( 'Settings saved successfully.', 'aurora-commerce' ), 'updated' );
	}

	// Import JSON settings.
	if ( isset( $_POST['aurora_commerce_import_settings'] ) && check_admin_referer( 'aurora_commerce_import_nonce', 'aurora_commerce_import_nonce_field' ) ) {
		$raw_json = isset( $_POST['ac_import_json'] ) ? wp_unslash( (string) $_POST['ac_import_json'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$decoded  = json_decode( $raw_json, true );
		if ( is_array( $decoded ) ) {
			$merged = wp_parse_args( $decoded, aurora_commerce_get_default_settings() );
			update_option( 'aurora_commerce_settings', $merged );
			add_settings_error( 'aurora_commerce', 'settings_imported', esc_html__( 'Settings imported successfully.', 'aurora-commerce' ), 'updated' );
		} else {
			add_settings_error( 'aurora_commerce', 'import_error', esc_html__( 'Invalid JSON provided.', 'aurora-commerce' ), 'error' );
		}
	}

	// Reset to defaults.
	if ( isset( $_POST['aurora_commerce_reset_settings'] ) && check_admin_referer( 'aurora_commerce_import_nonce', 'aurora_commerce_import_nonce_field' ) ) {
		update_option( 'aurora_commerce_settings', aurora_commerce_get_default_settings() );
		add_settings_error( 'aurora_commerce', 'settings_reset', esc_html__( 'Settings reset to defaults.', 'aurora-commerce' ), 'updated' );
	}
}
add_action( 'admin_init', 'aurora_commerce_handle_settings_actions' );

/**
 * Render a single field row in the Theme Settings table.
 *
 * @param string               $key   Setting key.
 * @param array<string, mixed> $field Field definition.
 * @param mixed                $value Current value.
 * @return void
 */
function aurora_commerce_render_setting_field( $key, $field, $value ) {
	$name = 'ac_settings[' . $key . ']';
	$id   = 'ac_field_' . $key;
	$type = $field['type'];

	echo '<tr>';
	echo '<th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th>';
	echo '<td>';

	switch ( $type ) {
		case 'checkbox':
			echo '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1" ' . checked( (bool) $value, true, false ) . '>';
			break;
		case 'number':
			$step = isset( $field['step'] ) ? $field['step'] : '1';
			$min  = isset( $field['min'] ) ? ' min="' . esc_attr( (string) $field['min'] ) . '"' : '';
			$max  = isset( $field['max'] ) ? ' max="' . esc_attr( (string) $field['max'] ) . '"' : '';
			echo '<input type="number" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" step="' . esc_attr( (string) $step ) . '"' . $min . $max . ' class="small-text">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			break;
		case 'color':
			echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" class="ac-color-picker">';
			break;
		case 'select':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( $field['options'] as $opt_val => $opt_label ) {
				echo '<option value="' . esc_attr( (string) $opt_val ) . '" ' . selected( (string) $value, (string) $opt_val, false ) . '>' . esc_html( $opt_label ) . '</option>';
			}
			echo '</select>';
			break;
		case 'textarea':
		case 'raw_code':
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="6" class="large-text code">' . esc_textarea( (string) $value ) . '</textarea>';
			break;
		case 'font_file':
			echo '<div class="ac-font-field">';
			echo '<input type="url" class="regular-text ac-font-url-input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" placeholder="https://example.com/wp-content/uploads/font.woff2"> ';
			echo '<button type="button" class="button ac-font-upload-btn">' . esc_html__( 'Upload WOFF2', 'aurora-commerce' ) . '</button>';
			echo '</div>';
			break;
		case 'media':
			$img_url = $value ? wp_get_attachment_image_url( absint( $value ), 'medium' ) : '';
			echo '<div class="ac-media-field">';
			echo '<div class="ac-media-preview">' . ( $img_url ? '<img src="' . esc_url( $img_url ) . '" alt="">' : '' ) . '</div>';
			echo '<input type="hidden" class="ac-media-id-input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) absint( $value ) ) . '">';
			echo '<button type="button" class="button ac-media-upload-btn">' . esc_html__( 'Select Logo', 'aurora-commerce' ) . '</button> ';
			echo '<button type="button" class="button ac-media-remove-btn">' . esc_html__( 'Remove', 'aurora-commerce' ) . '</button>';
			echo '</div>';
			break;
		default:
			$input_type = ( 'url' === $type ) ? 'url' : 'text';
			echo '<input type="' . esc_attr( $input_type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" class="regular-text">';
			break;
	}

	if ( ! empty( $field['desc'] ) ) {
		echo '<p class="description">' . esc_html( $field['desc'] ) . '</p>';
	}

	echo '</td>';
	echo '</tr>';
}

/**
 * Render the Central Theme Settings admin page.
 *
 * @return void
 */
function aurora_commerce_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$schema      = aurora_commerce_get_settings_schema();
	$current_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! isset( $schema[ $current_tab ] ) ) {
		$current_tab = 'general';
	}
	$settings = aurora_commerce_get_settings();
	?>
	<div class="wrap ac-admin-wrap">
		<div class="ac-admin-header">
			<div>
				<h1><?php esc_html_e( 'Aurora Commerce Settings', 'aurora-commerce' ); ?></h1>
				<p><?php esc_html_e( 'Configure global design tokens, Header & Footer defaults, optional WooCommerce features, and the Ajax Side Cart.', 'aurora-commerce' ); ?></p>
			</div>
			<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'edit.php?post_type=aurora_hf_template' ) ); ?>">
				<?php esc_html_e( 'Manage Header & Footer Layouts', 'aurora-commerce' ); ?>
			</a>
		</div>

		<?php settings_errors( 'aurora_commerce' ); ?>

		<nav class="ac-tabs-nav" aria-label="<?php esc_attr_e( 'Theme Settings Sections', 'aurora-commerce' ); ?>">
			<?php foreach ( $schema as $tab_key => $tab_data ) : ?>
				<a
					class="ac-tab-link <?php echo ( $tab_key === $current_tab ) ? 'is-active' : ''; ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=aurora-commerce-settings&tab=' . $tab_key ) ); ?>"
				>
					<?php echo esc_html( $tab_data['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div class="ac-settings-card">
			<form method="post" action="">
				<?php wp_nonce_field( 'aurora_commerce_settings_nonce', 'aurora_commerce_nonce' ); ?>
				<input type="hidden" name="ac_current_tab" value="<?php echo esc_attr( $current_tab ); ?>">

				<table class="form-table" role="presentation">
					<tbody>
						<?php
						foreach ( $schema[ $current_tab ]['fields'] as $key => $field ) {
							$val = isset( $settings[ $key ] ) ? $settings[ $key ] : '';
							aurora_commerce_render_setting_field( $key, $field, $val );
						}
						?>
					</tbody>
				</table>

				<?php submit_button( esc_html__( 'Save Settings', 'aurora-commerce' ), 'primary', 'aurora_commerce_save_settings' ); ?>
			</form>

			<?php if ( 'advanced' === $current_tab ) : ?>
				<div class="ac-tools-grid">
					<div class="ac-tool-box">
						<h3><?php esc_html_e( 'Theme Updates (GitHub)', 'aurora-commerce' ); ?></h3>
						<?php
						$gh_update     = function_exists( 'aurora_commerce_has_github_update' ) ? aurora_commerce_has_github_update() : null;
						$installed_ver = function_exists( 'aurora_commerce_get_installed_version' ) ? aurora_commerce_get_installed_version() : AURORA_COMMERCE_VERSION;
						$theme_slug    = function_exists( 'get_template' ) ? get_template() : 'aurora-commerce';
						$check_url     = wp_nonce_url(
							admin_url( 'admin.php?page=aurora-commerce-settings&tab=advanced&ac_check_github_update=1' ),
							'aurora_commerce_check_update'
						);
						?>
						<p>
							<?php
							printf(
								/* translators: %s: current theme version */
								esc_html__( 'Installed Version: v%s', 'aurora-commerce' ),
								esc_html( $installed_ver )
							);
							?>
						</p>
						<?php if ( is_array( $gh_update ) && ! empty( $gh_update['version'] ) ) : ?>
							<p style="color:#1d4ed8;font-weight:600;">
								<?php
								printf(
									/* translators: %s: new GitHub version */
									esc_html__( 'New GitHub Version Available: v%s', 'aurora-commerce' ),
									esc_html( $gh_update['version'] )
								);
								?>
							</p>
							<p>
								<a href="<?php echo esc_url( wp_nonce_url( self_admin_url( 'update.php?action=upgrade-theme&theme=' . rawurlencode( $theme_slug ) ), 'upgrade-theme_' . $theme_slug ) ); ?>" class="button button-primary">
									<?php esc_html_e( 'Update Now', 'aurora-commerce' ); ?>
								</a>
								<a href="<?php echo esc_url( $check_url ); ?>" class="button button-secondary">
									<?php esc_html_e( 'Check Again', 'aurora-commerce' ); ?>
								</a>
							</p>
						<?php else : ?>
							<p>
								<a href="<?php echo esc_url( $check_url ); ?>" class="button button-secondary">
									<?php esc_html_e( 'Check for Updates Now', 'aurora-commerce' ); ?>
								</a>
							</p>
						<?php endif; ?>
					</div>

					<?php if ( function_exists( 'aurora_commerce_get_support_info' ) ) : $support = aurora_commerce_get_support_info(); ?>
					<div class="ac-tool-box">
						<h3><?php esc_html_e( '☕ Support Developer (Buy Me a Coffee)', 'aurora-commerce' ); ?></h3>
						<div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
							<img src="<?php echo esc_url( $support['qr_url'] ); ?>" alt="<?php esc_attr_e( 'USDT TRC20 QR Code', 'aurora-commerce' ); ?>" style="width:92px;height:92px;border:1px solid #cbd5e1;border-radius:8px;padding:4px;background:#fff;">
							<div style="flex:1;min-width:180px;">
								<p style="margin:0 0 6px;font-weight:600;"><?php echo esc_html( $support['network'] ); ?></p>
								<code style="display:inline-block;padding:5px 8px;background:#fff;border:1px solid #cbd5e1;border-radius:6px;margin-bottom:8px;word-break:break-all;"><?php echo esc_html( $support['address'] ); ?></code>
								<div>
									<button type="button" class="button button-secondary ac-support-copy-btn" data-address="<?php echo esc_attr( $support['address'] ); ?>">
										<?php esc_html_e( 'Copy Address', 'aurora-commerce' ); ?>
									</button>
								</div>
							</div>
						</div>
					</div>
					<?php if ( function_exists( 'aurora_commerce_print_support_script' ) ) { aurora_commerce_print_support_script(); } ?>
					<?php endif; ?>

					<div class="ac-tool-box">
						<h3><?php esc_html_e( 'Export Settings (JSON)', 'aurora-commerce' ); ?></h3>
						<textarea rows="5" class="large-text code" readonly><?php echo esc_textarea( wp_json_encode( $settings, JSON_PRETTY_PRINT ) ); ?></textarea>
					</div>

					<div class="ac-tool-box">
						<h3><?php esc_html_e( 'Import or Reset Settings', 'aurora-commerce' ); ?></h3>
						<form method="post" action="">
							<?php wp_nonce_field( 'aurora_commerce_import_nonce', 'aurora_commerce_import_nonce_field' ); ?>
							<textarea name="ac_import_json" rows="4" class="large-text code" placeholder="<?php esc_attr_e( 'Paste exported JSON here…', 'aurora-commerce' ); ?>"></textarea>
							<p>
								<button type="submit" name="aurora_commerce_import_settings" class="button button-secondary">
									<?php esc_html_e( 'Import JSON', 'aurora-commerce' ); ?>
								</button>
								<button type="submit" name="aurora_commerce_reset_settings" class="button button-link-delete" onclick="return confirm('Reset all Aurora Commerce settings to defaults?');">
									<?php esc_html_e( 'Reset to Defaults', 'aurora-commerce' ); ?>
								</button>
							</p>
						</form>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
