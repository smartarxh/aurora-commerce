<?php
/**
 * Helper functions and default settings schema.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return default theme settings.
 *
 * @return array<string, mixed>
 */
function aurora_commerce_get_default_settings() {
	return array(
		// General.
		'custom_logo_id'            => 0,
		'site_width'                => 'full',
		'container_width'           => 1240,
		'default_spacing'           => 24,
		'button_style'              => 'solid',
		'global_border_radius'      => 8,
		'back_to_top'               => true,

		// Header.
		'header_layout'             => 'left-logo',
		'header_alignment'          => 'space-between',
		'logo_width'                => 160,
		'logo_height'               => 48,
		'show_site_title'           => true,
		'show_tagline'              => false,
		'header_menu'               => 0,
		'header_bg_color'           => '#ffffff',
		'header_text_color'         => '#111827',
		'header_sticky'             => true,
		'header_transparent'        => false,
		'header_padding_y'          => 16,
		'header_cta_text'           => '',
		'header_cta_url'            => '',
		'header_mobile_breakpoint'  => 960,

		// Footer.
		'footer_layout'             => '3-columns',
		'footer_bg_color'           => '#0f172a',
		'footer_text_color'         => '#e2e8f0',
		'footer_copyright'          => '© {year} {site_title}. All rights reserved.',
		'footer_menu'               => 0,
		'footer_show_social'        => true,
		'social_facebook'           => '',
		'social_instagram'          => '',
		'social_twitter'            => '',
		'social_linkedin'           => '',
		'footer_padding_y'          => 48,

		// Colors & Typography.
		'color_primary'             => '#1d4ed8',
		'color_secondary'           => '#0f172a',
		'color_accent'              => '#f59e0b',
		'color_body_text'           => '#334155',
		'color_heading'             => '#0f172a',
		'color_background'          => '#ffffff',
		'color_link'                => '#1d4ed8',
		'color_btn_bg'              => '#1d4ed8',
		'color_btn_text'            => '#ffffff',
		'color_btn_hover_bg'        => '#0f172a',
		'color_btn_hover_text'      => '#ffffff',
		'font_family_global'        => 'system',
		'font_family_heading'       => 'inherit',
		'font_family_body'          => 'inherit',
		'font_size_body'            => 16,
		'line_height_body'          => 1.6,
		'font_size_h1'              => 40,
		'line_height_heading'       => 1.25,

		// Layout.
		'blog_sidebar_position'     => 'right',
		'archive_layout'            => 'grid',
		'single_show_meta'          => true,
		'single_show_featured'      => true,

		// WooCommerce.
		'wc_enhancements_enabled'   => true,
		'wc_shop_layout'            => 'grid',
		'wc_grid_columns'           => 4,
		'wc_image_ratio'            => '1-1',
		'wc_card_style'             => 'elevated',
		'wc_atc_style'              => 'solid',
		'wc_product_spacing'        => 24,
		'wc_shop_sidebar'           => 'none',
		'wc_product_layout'         => 'standard',
		'wc_show_related'           => true,
		'wc_cart_drawer_enabled'    => true,
		'wc_buy_now_enabled'        => false,
		'wc_buy_now_label'          => 'Buy Now',
		'wc_distraction_free_co'    => false,
		'wc_sale_countdown'         => false,
		'wc_trust_badges_enabled'   => false,
		'wc_trust_badges_text'      => 'Cash on Delivery | Fast Shipping | Easy 7-Day Returns',
		'wc_sticky_atc_enabled'     => true,

		// Single Product Colors.
		'sp_heading_color'         => '#0f172a',
		'sp_price_color'           => '#1d4ed8',
		'sp_sale_price_old_color'  => '#94a3b8',
		'sp_body_color'            => '#334155',
		'sp_btn_bg_color'          => '#1d4ed8',
		'sp_btn_text_color'        => '#ffffff',
		'sp_btn_hover_bg_color'    => '#1e40af',
		'sp_buy_now_bg_color'      => '#0f172a',
		'sp_buy_now_text_color'    => '#ffffff',
		'sp_variant_label_color'   => '#0f172a',
		'sp_dropdown_bg_color'     => '#ffffff',
		'sp_dropdown_text_color'   => '#0f172a',
		'sp_dropdown_border_color' => '#cbd5e1',
		'sp_variant_active_bg'     => '#1d4ed8',
		'sp_variant_active_text'   => '#ffffff',
		'sp_sale_badge_bg'         => '#f59e0b',
		'sp_sale_badge_text'       => '#ffffff',
		'sp_tab_active_color'      => '#1d4ed8',

		// Side Cart.
		'side_cart_position'        => 'right',
		'side_cart_width'           => 420,
		'side_cart_bg_color'        => '#ffffff',
		'side_cart_heading_color'   => '#0f172a',
		'side_cart_text_color'      => '#334155',
		'side_cart_price_color'     => '#0f172a',
		'side_cart_btn_bg'          => '#1d4ed8',
		'side_cart_btn_text'        => '#ffffff',
		'side_cart_overlay_color'   => '#0f172a',
		'side_cart_overlay_opacity' => 55,
		'side_cart_border_color'    => '#e2e8f0',
		'side_cart_anim_speed'      => 280,
		'side_cart_btn_radius'      => 8,
		'side_cart_show_view_cart'  => true,
		'side_cart_show_checkout'   => true,
		'side_cart_auto_open'       => true,
		'side_cart_close_overlay'   => true,
		'side_cart_shipping_note'         => 'Shipping and taxes calculated at checkout.',
		'side_cart_disabled_pages'        => '',
		'side_cart_free_shipping_enabled' => false,
		'side_cart_free_shipping_amount'  => 100,
		'side_cart_free_shipping_msg'     => 'Add {remaining} more to unlock Free Shipping!',
		'side_cart_free_shipping_done'    => 'Congratulations! You unlocked Free Shipping!',

		// Floating Cart.
		'floating_cart_enabled'          => true,
		'floating_cart_click_action'     => 'drawer',
		'floating_cart_top_offset'       => 96,
		'floating_cart_align'            => 'right',
		'floating_cart_h_offset'         => 20,
		'floating_cart_desktop_pos'      => 'top-right',
		'floating_cart_desktop_v_offset' => 96,
		'floating_cart_desktop_h_offset' => 20,
		'floating_cart_mobile_pos'       => 'bottom-right',
		'floating_cart_mobile_v_offset'  => 24,
		'floating_cart_mobile_h_offset'  => 16,
		'floating_cart_z_index'          => 99990,
		'floating_cart_icon_color'       => '#ffffff',
		'floating_cart_bg_color'         => '#1d4ed8',
		'floating_cart_hover_bg'         => '#1e40af',
		'floating_cart_badge_bg'         => '#ef4444',
		'floating_cart_badge_text'       => '#ffffff',
		'floating_cart_icon_size'        => 22,
		'floating_cart_btn_size'         => 52,
		'floating_cart_radius'           => 50,
		'floating_cart_shadow'           => 'medium',
		'floating_cart_hover'            => 'lift',
		'floating_cart_disabled_pages'   => '',

		// Performance / Advanced & Modules.
		'smooth_scroll'             => true,
		'smooth_scroll_speed'       => 750,
		'smooth_scroll_offset'      => 84,
		'scroll_reveal_enabled'     => true,
		'scroll_reveal_style'       => 'fade-up',
		'elementor_sync_tokens'     => true,
		'custom_404_page_id'        => 0,
		'enable_duplicator'         => true,
		'enable_login_branding'     => true,
		'custom_font_name'          => '',
		'custom_font_url'           => '',
		'cookie_banner_enabled'     => false,
		'cookie_banner_text'        => 'We use cookies to improve your browsing experience.',
		'cookie_banner_btn_text'    => 'Accept',
		'cookie_banner_policy_url'  => '',
		'maintenance_mode_enabled'  => false,
		'maintenance_page_id'       => 0,
		'maintenance_title'         => 'We’ll Be Back Soon',
		'maintenance_message'       => 'Our website is currently undergoing scheduled maintenance. Please check back shortly.',
		'header_scripts'            => '',
		'footer_scripts'            => '',
		'github_updater_enabled'    => true,
		'github_repo_slug'          => 'smartarxh/aurora-commerce',
		'custom_css'                => '',
	);
}

/**
 * Get all theme settings merged with defaults.
 *
 * @return array<string, mixed>
 */
function aurora_commerce_get_settings() {
	static $cached = null;

	if ( null !== $cached ) {
		return $cached;
	}

	$saved    = get_option( 'aurora_commerce_settings', array() );
	$defaults = aurora_commerce_get_default_settings();
	$cached   = wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );

	return $cached;
}

/**
 * Clear the cached settings array after updates.
 *
 * @return void
 */
function aurora_commerce_flush_settings_cache() {
	// Reset by reading fresh option when needed; using a filter/hook-safe approach.
	wp_cache_delete( 'aurora_commerce_settings', 'options' );
}

/**
 * Get a single theme setting value.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function aurora_commerce_get_option( $key, $default = null ) {
	$saved    = get_option( 'aurora_commerce_settings', array() );
	$defaults = aurora_commerce_get_default_settings();

	if ( is_array( $saved ) && array_key_exists( $key, $saved ) ) {
		return $saved[ $key ];
	}

	if ( array_key_exists( $key, $defaults ) ) {
		return $defaults[ $key ];
	}

	return $default;
}

/**
 * Check if WooCommerce is active.
 *
 * @return bool
 */
function aurora_commerce_is_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Check if theme WooCommerce enhancements are active.
 *
 * @return bool
 */
function aurora_commerce_is_wc_enhancements_enabled() {
	return aurora_commerce_is_woocommerce_active() && (bool) aurora_commerce_get_option( 'wc_enhancements_enabled', true );
}

/**
 * Parse comma-separated page IDs from a setting.
 *
 * @param string $raw Comma-separated IDs.
 * @return int[]
 */
function aurora_commerce_parse_id_list( $raw ) {
	if ( empty( $raw ) || ! is_string( $raw ) ) {
		return array();
	}
	$parts = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
	return array_values( array_unique( $parts ) );
}

/**
 * Check if the current page is in a disabled page list.
 *
 * @param string $option_key Option key holding comma-separated page IDs.
 * @return bool
 */
function aurora_commerce_is_disabled_on_current_page( $option_key ) {
	if ( ! is_singular() && ! ( function_exists( 'is_shop' ) && is_shop() ) ) {
		return false;
	}
	$disabled_ids = aurora_commerce_parse_id_list( (string) aurora_commerce_get_option( $option_key, '' ) );
	if ( empty( $disabled_ids ) ) {
		return false;
	}
	$current_id = get_queried_object_id();
	if ( function_exists( 'is_shop' ) && is_shop() && function_exists( 'wc_get_page_id' ) ) {
		$current_id = wc_get_page_id( 'shop' );
	}
	return in_array( (int) $current_id, $disabled_ids, true );
}

/**
 * Check if the Ajax Side Cart should be active on the current request.
 *
 * @return bool
 */
function aurora_commerce_is_side_cart_enabled() {
	if ( ! aurora_commerce_is_wc_enhancements_enabled() ) {
		return false;
	}
	if ( ! (bool) aurora_commerce_get_option( 'wc_cart_drawer_enabled', true ) ) {
		return false;
	}
	if ( ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) ) {
		return false;
	}
	if ( aurora_commerce_is_disabled_on_current_page( 'side_cart_disabled_pages' ) ) {
		return false;
	}
	return true;
}

/**
 * Check if the Sticky Floating Cart should be active on the current request.
 *
 * @return bool
 */
function aurora_commerce_is_floating_cart_enabled() {
	if ( ! aurora_commerce_is_side_cart_enabled() ) {
		return false;
	}
	if ( ! (bool) aurora_commerce_get_option( 'floating_cart_enabled', true ) ) {
		return false;
	}
	if ( aurora_commerce_is_disabled_on_current_page( 'floating_cart_disabled_pages' ) ) {
		return false;
	}
	return true;
}

/**
 * Check if Elementor (free or pro) is active.
 *
 * @return bool
 */
function aurora_commerce_is_elementor_active() {
	return did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' );
}

/**
 * Check if a post/page is built with Elementor.
 *
 * @param int $post_id Post ID. Defaults to current queried object.
 * @return bool
 */
function aurora_commerce_is_elementor_page( $post_id = 0 ) {
	if ( ! aurora_commerce_is_elementor_active() ) {
		return false;
	}
	$post_id = $post_id ? absint( $post_id ) : ( function_exists( 'get_queried_object_id' ) ? absint( get_queried_object_id() ) : 0 );
	if ( ! $post_id || ! function_exists( 'get_post_meta' ) ) {
		return false;
	}
	return 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * Check if transparent header is active for the current page.
 *
 * @return bool
 */
function aurora_commerce_is_transparent_header() {
	if ( is_singular() && function_exists( 'get_post_meta' ) ) {
		$per_page = get_post_meta( get_queried_object_id(), '_ac_page_transparent_header', true );
		if ( '1' === $per_page ) {
			return true;
		}
		if ( '0' === $per_page ) {
			return false;
		}
	}
	return (bool) aurora_commerce_get_option( 'header_transparent', false ) && ( function_exists( 'is_front_page' ) && is_front_page() );
}

/**
 * Catalog of popular Google Fonts supported directly in Colors & Typography.
 *
 * @return array<string, array<string, string>>
 */
function aurora_commerce_get_google_font_catalog() {
	return array(
		'inter' => array(
			'label'  => __( 'Inter (Clean Modern Sans)', 'aurora-commerce' ),
			'stack'  => '"Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Inter:wght@400;500;600;700;800',
		),
		'cormorant-garamond' => array(
			'label'  => __( 'Cormorant Garamond (Luxury Serif)', 'aurora-commerce' ),
			'stack'  => '"Cormorant Garamond", Georgia, "Times New Roman", serif',
			'google' => 'Cormorant+Garamond:wght@400;500;600;700',
		),
		'poppins' => array(
			'label'  => __( 'Poppins (Geometric Sans)', 'aurora-commerce' ),
			'stack'  => '"Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Poppins:wght@400;500;600;700',
		),
		'plus-jakarta-sans' => array(
			'label'  => __( 'Plus Jakarta Sans (Agency Sans)', 'aurora-commerce' ),
			'stack'  => '"Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Plus+Jakarta+Sans:wght@400;500;600;700;800',
		),
		'montserrat' => array(
			'label'  => __( 'Montserrat (Modern Bold Sans)', 'aurora-commerce' ),
			'stack'  => '"Montserrat", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Montserrat:wght@400;500;600;700;800',
		),
		'dm-sans' => array(
			'label'  => __( 'DM Sans (Minimal Sans)', 'aurora-commerce' ),
			'stack'  => '"DM Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'DM+Sans:wght@400;500;700',
		),
		'outfit' => array(
			'label'  => __( 'Outfit (Modern Tech Sans)', 'aurora-commerce' ),
			'stack'  => '"Outfit", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Outfit:wght@400;500;600;700',
		),
		'manrope' => array(
			'label'  => __( 'Manrope (Startup Sans)', 'aurora-commerce' ),
			'stack'  => '"Manrope", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Manrope:wght@400;500;600;700;800',
		),
		'open-sans' => array(
			'label'  => __( 'Open Sans (Classic Sans)', 'aurora-commerce' ),
			'stack'  => '"Open Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Open+Sans:wght@400;500;600;700',
		),
		'roboto' => array(
			'label'  => __( 'Roboto (Standard Sans)', 'aurora-commerce' ),
			'stack'  => '"Roboto", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Roboto:wght@400;500;700',
		),
		'lato' => array(
			'label'  => __( 'Lato (Corporate Sans)', 'aurora-commerce' ),
			'stack'  => '"Lato", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
			'google' => 'Lato:wght@400;700',
		),
		'playfair-display' => array(
			'label'  => __( 'Playfair Display (Editorial Serif)', 'aurora-commerce' ),
			'stack'  => '"Playfair Display", Georgia, "Times New Roman", serif',
			'google' => 'Playfair+Display:wght@400;500;600;700',
		),
		'lora' => array(
			'label'  => __( 'Lora (Elegant Serif)', 'aurora-commerce' ),
			'stack'  => '"Lora", Georgia, "Times New Roman", serif',
			'google' => 'Lora:wght@400;500;600;700',
		),
		'merriweather' => array(
			'label'  => __( 'Merriweather (Book Serif)', 'aurora-commerce' ),
			'stack'  => '"Merriweather", Georgia, "Times New Roman", serif',
			'google' => 'Merriweather:wght@400;700',
		),
	);
}

/**
 * Map font key to CSS font-family stack.
 *
 * @param string $font_key Font setting key.
 * @return string
 */
function aurora_commerce_get_font_stack( $font_key ) {
	if ( 'serif' === $font_key ) {
		$font_key = 'playfair-display';
	}

	$catalog = aurora_commerce_get_google_font_catalog();
	if ( isset( $catalog[ $font_key ]['stack'] ) ) {
		return $catalog[ $font_key ]['stack'];
	}

	$stacks = array(
		'inherit'  => 'inherit',
		'system'   => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif',
		'georgia'  => 'Georgia, Cambria, "Times New Roman", Times, serif',
		'mono'     => 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace',
	);

	if ( 'custom' === $font_key ) {
		$custom_name = trim( (string) aurora_commerce_get_option( 'custom_font_name', '' ) );
		if ( $custom_name ) {
			return '"' . sanitize_text_field( $custom_name ) . '", ' . $stacks['system'];
		}
		return $stacks['system'];
	}

	return isset( $stacks[ $font_key ] ) ? $stacks[ $font_key ] : $stacks['system'];
}

/**
 * Return an inline SVG icon by name.
 *
 * @param string $name Icon identifier.
 * @return string
 */
function aurora_commerce_get_icon( $name ) {
	$icons = array(
		'cart'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>',
		'close' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
		'menu'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
		'trash' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>',
		'up'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"/></svg>',
		'search'=> '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
		'user'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
		'heart' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
		'eye'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
		'grid'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
		'list'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}
