<?php
/**
 * Sidebar template.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-main' ) ) {
	return;
}
?>
<aside id="secondary" class="ac-sidebar widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'aurora-commerce' ); ?>">
	<?php dynamic_sidebar( 'sidebar-main' ); ?>
</aside>
