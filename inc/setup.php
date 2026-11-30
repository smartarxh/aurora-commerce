<?php
/**
 * Theme setup, supports, menus, and widget areas.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Set up theme defaults and register WordPress features.
 *
 * @return void
 */
function aurora_commerce_setup() {
	load_theme_textdomain( 'aurora-commerce', AURORA_COMMERCE_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 'aurora-commerce' ),
			'footer'  => esc_html__( 'Footer Navigation', 'aurora-commerce' ),
		)
	);

	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = (int) aurora_commerce_get_option( 'container_width', 1240 );
	}
}
add_action( 'after_setup_theme', 'aurora_commerce_setup' );

/**
 * Register widget areas for blog sidebar and footer columns.
 *
 * @return void
 */
function aurora_commerce_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Main Sidebar', 'aurora-commerce' ),
			'id'            => 'sidebar-main',
			'description'   => esc_html__( 'Displayed on blog posts and archives when sidebar is enabled.', 'aurora-commerce' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf(
					/* translators: %d: footer column number */
					esc_html__( 'Footer Column %d', 'aurora-commerce' ),
					$i
				),
				'id'            => 'footer-' . $i,
				'description'   => esc_html__( 'Widgets added here appear in the theme footer.', 'aurora-commerce' ),
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4 class="footer-widget-title">',
				'after_title'   => '</h4>',
			)
		);
	}
}
add_action( 'widgets_init', 'aurora_commerce_widgets_init' );

/**
 * Add body classes for layout, header behavior, and optional features.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function aurora_commerce_body_classes( $classes ) {
	if ( (bool) aurora_commerce_get_option( 'header_sticky', true ) ) {
		$classes[] = 'ac-has-sticky-header';
	}

	if ( aurora_commerce_is_transparent_header() ) {
		$classes[] = 'ac-has-transparent-header';
	}

	if ( aurora_commerce_is_elementor_page() ) {
		$classes[] = 'ac-elementor-page';
	}

	$btn_style = sanitize_key( (string) aurora_commerce_get_option( 'button_style', 'solid' ) );
	$classes[] = 'ac-btn-style-' . $btn_style;

	if ( aurora_commerce_is_wc_enhancements_enabled() ) {
		$classes[] = 'ac-wc-enhanced';
		$classes[] = 'ac-wc-card-' . sanitize_key( (string) aurora_commerce_get_option( 'wc_card_style', 'elevated' ) );
		$classes[] = 'ac-wc-atc-' . sanitize_key( (string) aurora_commerce_get_option( 'wc_atc_style', 'solid' ) );
		$classes[] = 'ac-wc-ratio-' . sanitize_key( (string) aurora_commerce_get_option( 'wc_image_ratio', '1-1' ) );
	}

	return $classes;
}
add_filter( 'body_class', 'aurora_commerce_body_classes' );

/**
 * Allow WOFF2 font uploads for administrators only.
 *
 * @param array<string, string> $mimes Allowed MIME types.
 * @return array<string, string>
 */
function aurora_commerce_allow_woff2_upload( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['woff2'] = 'font/woff2';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'aurora_commerce_allow_woff2_upload' );
