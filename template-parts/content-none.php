<?php
/**
 * Empty state template part.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="ac-no-results">
	<h2><?php esc_html_e( 'Nothing Found', 'aurora-commerce' ); ?></h2>
	<p><?php esc_html_e( 'It seems we cannot find what you are looking for. Try searching below.', 'aurora-commerce' ); ?></p>
	<?php get_search_form(); ?>
</section>
