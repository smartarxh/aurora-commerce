<?php
/**
 * Aurora Commerce functions and definitions.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AURORA_COMMERCE_VERSION', '2.1.7' );
define( 'AURORA_COMMERCE_DIR', get_template_directory() );
define( 'AURORA_COMMERCE_URI', get_template_directory_uri() );

require_once AURORA_COMMERCE_DIR . '/inc/helpers.php';
require_once AURORA_COMMERCE_DIR . '/inc/setup.php';
require_once AURORA_COMMERCE_DIR . '/inc/assets.php';
require_once AURORA_COMMERCE_DIR . '/inc/theme-settings.php';
require_once AURORA_COMMERCE_DIR . '/inc/dynamic-css.php';
require_once AURORA_COMMERCE_DIR . '/inc/header-footer-builder.php';
require_once AURORA_COMMERCE_DIR . '/inc/woocommerce.php';
require_once AURORA_COMMERCE_DIR . '/inc/side-cart.php';
require_once AURORA_COMMERCE_DIR . '/inc/wishlist.php';
require_once AURORA_COMMERCE_DIR . '/inc/modules.php';
require_once AURORA_COMMERCE_DIR . '/inc/github-updater.php';
require_once AURORA_COMMERCE_DIR . '/inc/contact-form.php';
require_once AURORA_COMMERCE_DIR . '/inc/starter-templates.php';
require_once AURORA_COMMERCE_DIR . '/inc/elementor/loader.php';
