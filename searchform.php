<?php
/**
 * Custom search form template.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="ac-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="ac-search-field-<?php echo esc_attr( wp_unique_id() ); ?>">
		<?php esc_html_e( 'Search for:', 'aurora-commerce' ); ?>
	</label>
	<input
		type="search"
		id="ac-search-field-<?php echo esc_attr( wp_unique_id() ); ?>"
		class="ac-search-field"
		placeholder="<?php esc_attr_e( 'Search…', 'aurora-commerce' ); ?>"
		value="<?php echo get_search_query(); ?>"
		name="s"
	/>
	<button type="submit" class="ac-search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'aurora-commerce' ); ?>">
		<?php echo aurora_commerce_get_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
</form>
