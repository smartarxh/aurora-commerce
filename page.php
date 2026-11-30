<?php
/**
 * Page template.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$is_elementor = aurora_commerce_is_elementor_page( get_queried_object_id() );
$hide_title   = $is_elementor || ( '1' === get_post_meta( get_queried_object_id(), '_ac_hide_page_title', true ) );
?>
<main id="primary-content" class="ac-site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( $is_elementor ) :
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ac-page-article ac-elementor-article' ); ?>>
				<div class="ac-entry-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		else :
			?>
			<div class="ac-container">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'ac-page-article' ); ?>>
					<?php if ( ! is_front_page() && ! $hide_title ) : ?>
						<header class="ac-entry-header">
							<?php the_title( '<h1 class="ac-entry-title">', '</h1>' ); ?>
						</header>
					<?php endif; ?>

					<div class="ac-entry-content">
						<?php
						the_content();
						wp_link_pages(
							array(
								'before' => '<div class="ac-page-links">' . esc_html__( 'Pages:', 'aurora-commerce' ),
								'after'  => '</div>',
							)
						);
						?>
					</div>
				</article>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
			<?php
		endif;
	endwhile;
	?>
</main>
<?php
get_footer();
