<?php
/**
 * Front page template.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$is_elementor = aurora_commerce_is_elementor_page( get_queried_object_id() );
?>
<main id="primary-content" class="ac-site-main ac-front-page">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ac-page-article' ); ?>>
				<div class="<?php echo $is_elementor ? 'ac-entry-content' : 'ac-container ac-entry-content'; ?>">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
	else :
		get_template_part( 'template-parts/content', 'none' );
	endif;
	?>
</main>
<?php
get_footer();
