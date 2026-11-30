<?php
/**
 * Template Name: Aurora Full Width (No Title)
 * Template Post Type: page
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary-content" class="ac-site-main ac-full-width-main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();
