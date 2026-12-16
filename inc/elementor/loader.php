<?php
/**
 * Optional Elementor Free Widgets & Category Registration.
 *
 * Loaded safely only when Elementor is active.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Aurora Commerce widget category in Elementor.
 *
 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
 * @return void
 */
function aurora_commerce_elementor_register_category( $elements_manager ) {
	$elements_manager->add_category(
		'aurora-commerce',
		array(
			'title' => esc_html__( 'Aurora Commerce', 'aurora-commerce' ),
			'icon'  => 'fa fa-plug',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'aurora_commerce_elementor_register_category' );

/**
 * Register custom Elementor Free widgets.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function aurora_commerce_elementor_register_widgets( $widgets_manager ) {
	if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
		return;
	}

	$widget_files = array(
		'site-logo.php'         => '\Aurora_Commerce\Elementor\Widget_Site_Logo',
		'nav-menu.php'          => '\Aurora_Commerce\Elementor\Widget_Nav_Menu',
		'cart-trigger.php'      => '\Aurora_Commerce\Elementor\Widget_Cart_Trigger',
		'product-grid.php'      => '\Aurora_Commerce\Elementor\Widget_Product_Grid',
		'contact-form.php'      => '\Aurora_Commerce\Elementor\Widget_Contact_Form',
		'masonry-gallery.php'   => '\Aurora_Commerce\Elementor\Widget_Masonry_Gallery',
		'text-marquee.php'      => '\Aurora_Commerce\Elementor\Widget_Text_Marquee',
		'typing-text.php'       => '\Aurora_Commerce\Elementor\Widget_Typing_Text',
		'content-accordion.php' => '\Aurora_Commerce\Elementor\Widget_Content_Accordion',
		'product-search.php'    => '\Aurora_Commerce\Elementor\Widget_Product_Search',
	);

	foreach ( $widget_files as $file => $class_name ) {
		$path = AURORA_COMMERCE_DIR . '/inc/elementor/widgets/' . $file;
		if ( file_exists( $path ) ) {
			require_once $path;
			if ( class_exists( $class_name ) ) {
				$widgets_manager->register( new $class_name() );
			}
		}
	}
}
add_action( 'elementor/widgets/register', 'aurora_commerce_elementor_register_widgets' );
