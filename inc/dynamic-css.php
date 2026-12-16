<?php
/**
 * Generate dynamic CSS variables from Theme Settings.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build CSS custom properties string from saved settings.
 *
 * @return string
 */
function aurora_commerce_build_dynamic_css() {
	$s = aurora_commerce_get_settings();

	$container_width = ( 'boxed' === $s['site_width'] ) ? min( absint( $s['container_width'] ), 1280 ) : absint( $s['container_width'] );
	if ( $container_width < 600 ) {
		$container_width = 1240;
	}

	$font_global  = aurora_commerce_get_font_stack( (string) $s['font_family_global'] );
	$font_heading = ( 'inherit' === $s['font_family_heading'] ) ? $font_global : aurora_commerce_get_font_stack( (string) $s['font_family_heading'] );
	$font_body    = ( 'inherit' === $s['font_family_body'] ) ? $font_global : aurora_commerce_get_font_stack( (string) $s['font_family_body'] );

	$overlay_hex     = sanitize_hex_color( (string) $s['side_cart_overlay_color'] ) ?: '#0f172a';
	$overlay_opacity = max( 0, min( 100, absint( $s['side_cart_overlay_opacity'] ) ) ) / 100;
	list( $r, $g, $b ) = sscanf( $overlay_hex, '#%02x%02x%02x' );

	$css = '';

	$custom_font_name = trim( (string) $s['custom_font_name'] );
	$custom_font_url  = esc_url( (string) $s['custom_font_url'] );
	if ( $custom_font_name && $custom_font_url ) {
		$css .= '@font-face{'
			. 'font-family:"' . esc_attr( $custom_font_name ) . '";'
			. 'src:url("' . $custom_font_url . '") format("woff2");'
			. 'font-weight:100 900;'
			. 'font-style:normal;'
			. 'font-display:swap;'
			. "}\n";
	}

	$css .= ':root{'
		. '--ac-color-primary:' . esc_attr( $s['color_primary'] ) . ';'
		. '--ac-color-secondary:' . esc_attr( $s['color_secondary'] ) . ';'
		. '--ac-color-accent:' . esc_attr( $s['color_accent'] ) . ';'
		. '--ac-color-body:' . esc_attr( $s['color_body_text'] ) . ';'
		. '--ac-color-heading:' . esc_attr( $s['color_heading'] ) . ';'
		. '--ac-color-bg:' . esc_attr( $s['color_background'] ) . ';'
		. '--ac-color-link:' . esc_attr( $s['color_link'] ) . ';'
		. '--ac-btn-bg:' . esc_attr( $s['color_btn_bg'] ) . ';'
		. '--ac-btn-text:' . esc_attr( $s['color_btn_text'] ) . ';'
		. '--ac-btn-hover-bg:' . esc_attr( $s['color_btn_hover_bg'] ) . ';'
		. '--ac-btn-hover-text:' . esc_attr( $s['color_btn_hover_text'] ) . ';'
		. '--ac-font-global:' . $font_global . ';'
		. '--ac-font-heading:' . $font_heading . ';'
		. '--ac-font-body:' . $font_body . ';'
		. '--ac-font-size-body:' . absint( $s['font_size_body'] ) . 'px;'
		. '--ac-line-height-body:' . floatval( $s['line_height_body'] ) . ';'
		. '--ac-font-size-h1:' . absint( $s['font_size_h1'] ) . 'px;'
		. '--ac-line-height-heading:' . floatval( $s['line_height_heading'] ) . ';'
		. '--ac-container-width:' . $container_width . 'px;'
		. '--ac-spacing:' . absint( $s['default_spacing'] ) . 'px;'
		. '--ac-radius:' . absint( $s['global_border_radius'] ) . 'px;'
		. '--ac-header-bg:' . esc_attr( $s['header_bg_color'] ) . ';'
		. '--ac-header-text:' . esc_attr( $s['header_text_color'] ) . ';'
		. '--ac-header-padding-y:' . absint( $s['header_padding_y'] ) . 'px;'
		. '--ac-logo-width:' . absint( $s['logo_width'] ) . 'px;'
		. '--ac-logo-height:' . absint( $s['logo_height'] ) . 'px;'
		. '--ac-footer-bg:' . esc_attr( $s['footer_bg_color'] ) . ';'
		. '--ac-footer-text:' . esc_attr( $s['footer_text_color'] ) . ';'
		. '--ac-footer-padding-y:' . absint( $s['footer_padding_y'] ) . 'px;'
		. '--ac-wc-columns:' . max( 2, min( 6, absint( $s['wc_grid_columns'] ) ) ) . ';'
		. '--ac-wc-gap:' . absint( $s['wc_product_spacing'] ) . 'px;'
		. '--ac-sp-heading:' . esc_attr( $s['sp_heading_color'] ) . ';'
		. '--ac-sp-price:' . esc_attr( $s['sp_price_color'] ) . ';'
		. '--ac-sp-price-old:' . esc_attr( $s['sp_sale_price_old_color'] ) . ';'
		. '--ac-sp-body:' . esc_attr( $s['sp_body_color'] ) . ';'
		. '--ac-sp-btn-bg:' . esc_attr( $s['sp_btn_bg_color'] ) . ';'
		. '--ac-sp-btn-text:' . esc_attr( $s['sp_btn_text_color'] ) . ';'
		. '--ac-sp-btn-hover-bg:' . esc_attr( $s['sp_btn_hover_bg_color'] ) . ';'
		. '--ac-sp-buy-bg:' . esc_attr( $s['sp_buy_now_bg_color'] ) . ';'
		. '--ac-sp-buy-text:' . esc_attr( $s['sp_buy_now_text_color'] ) . ';'
		. '--ac-sp-var-label:' . esc_attr( $s['sp_variant_label_color'] ) . ';'
		. '--ac-sp-var-bg:' . esc_attr( $s['sp_dropdown_bg_color'] ) . ';'
		. '--ac-sp-var-text:' . esc_attr( $s['sp_dropdown_text_color'] ) . ';'
		. '--ac-sp-var-border:' . esc_attr( $s['sp_dropdown_border_color'] ) . ';'
		. '--ac-sp-var-active-bg:' . esc_attr( $s['sp_variant_active_bg'] ) . ';'
		. '--ac-sp-var-active-text:' . esc_attr( $s['sp_variant_active_text'] ) . ';'
		. '--ac-sp-badge-bg:' . esc_attr( $s['sp_sale_badge_bg'] ) . ';'
		. '--ac-sp-badge-text:' . esc_attr( $s['sp_sale_badge_text'] ) . ';'
		. '--ac-sp-tab-active:' . esc_attr( $s['sp_tab_active_color'] ) . ';'
		. '--ac-sc-width:' . max( 280, min( 640, absint( $s['side_cart_width'] ) ) ) . 'px;'
		. '--ac-sc-bg:' . esc_attr( $s['side_cart_bg_color'] ) . ';'
		. '--ac-sc-heading:' . esc_attr( $s['side_cart_heading_color'] ) . ';'
		. '--ac-sc-text:' . esc_attr( $s['side_cart_text_color'] ) . ';'
		. '--ac-sc-price:' . esc_attr( $s['side_cart_price_color'] ) . ';'
		. '--ac-sc-btn-bg:' . esc_attr( $s['side_cart_btn_bg'] ) . ';'
		. '--ac-sc-btn-text:' . esc_attr( $s['side_cart_btn_text'] ) . ';'
		. '--ac-sc-border:' . esc_attr( $s['side_cart_border_color'] ) . ';'
		. '--ac-sc-overlay:rgba(' . (int) $r . ',' . (int) $g . ',' . (int) $b . ',' . $overlay_opacity . ');'
		. '--ac-sc-speed:' . max( 100, min( 1000, absint( $s['side_cart_anim_speed'] ) ) ) . 'ms;'
		. '--ac-sc-btn-radius:' . absint( $s['side_cart_btn_radius'] ) . 'px;'
		. '--ac-fc-desktop-v:' . absint( $s['floating_cart_desktop_v_offset'] ) . 'px;'
		. '--ac-fc-desktop-h:' . absint( $s['floating_cart_desktop_h_offset'] ) . 'px;'
		. '--ac-fc-mobile-v:' . absint( $s['floating_cart_mobile_v_offset'] ) . 'px;'
		. '--ac-fc-mobile-h:' . absint( $s['floating_cart_mobile_h_offset'] ) . 'px;'
		. '--ac-fc-z:' . absint( $s['floating_cart_z_index'] ) . ';'
		. '--ac-fc-icon:' . esc_attr( $s['floating_cart_icon_color'] ) . ';'
		. '--ac-fc-bg:' . esc_attr( $s['floating_cart_bg_color'] ) . ';'
		. '--ac-fc-hover-bg:' . esc_attr( $s['floating_cart_hover_bg'] ) . ';'
		. '--ac-fc-badge-bg:' . esc_attr( $s['floating_cart_badge_bg'] ) . ';'
		. '--ac-fc-badge-text:' . esc_attr( $s['floating_cart_badge_text'] ) . ';'
		. '--ac-fc-icon-size:' . max( 14, min( 40, absint( $s['floating_cart_icon_size'] ) ) ) . 'px;'
		. '--ac-fc-btn-size:' . max( 36, min( 88, absint( $s['floating_cart_btn_size'] ) ) ) . 'px;'
		. '--ac-fc-radius:' . absint( $s['floating_cart_radius'] ) . '%;'
	. '}';

	if ( ! empty( $s['elementor_sync_tokens'] ) && aurora_commerce_is_elementor_active() ) {
		$css .= "\n.elementor-kit-0,body.elementor-page{"
			. '--e-global-color-primary:' . esc_attr( $s['color_primary'] ) . ';'
			. '--e-global-color-secondary:' . esc_attr( $s['color_secondary'] ) . ';'
			. '--e-global-color-text:' . esc_attr( $s['color_body_text'] ) . ';'
			. '--e-global-color-accent:' . esc_attr( $s['color_accent'] ) . ';'
			. '--e-global-typography-primary-font-family:' . $font_heading . ';'
			. '--e-global-typography-text-font-family:' . $font_body . ';'
			. '}';
	}

	if ( ! empty( $s['custom_css'] ) ) {
		$css .= "\n" . wp_strip_all_tags( (string) $s['custom_css'] );
	}

	return $css;
}

/**
 * Attach dynamic CSS to main theme stylesheet.
 *
 * @return void
 */
function aurora_commerce_enqueue_dynamic_css() {
	$css = aurora_commerce_build_dynamic_css();
	if ( $css ) {
		wp_add_inline_style( 'aurora-commerce-main', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'aurora_commerce_enqueue_dynamic_css', 20 );
