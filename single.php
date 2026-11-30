<?php
/**
 * Single post template.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$sidebar_pos = sanitize_key( (string) aurora_commerce_get_option( 'blog_sidebar_position', 'right' ) );
$has_sidebar = ( 'none' !== $sidebar_pos ) && is_active_sidebar( 'sidebar-main' );
?>
<main id="primary-content" class="ac-site-main">
	<div class="ac-container ac-layout-grid <?php echo $has_sidebar ? 'ac-has-sidebar ac-sidebar-' . esc_attr( $sidebar_pos ) : 'ac-no-sidebar'; ?>">
		<div class="ac-main-column">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'ac-single-article' ); ?>>
					<header class="ac-entry-header">
						<?php the_title( '<h1 class="ac-entry-title">', '</h1>' ); ?>
						<?php if ( (bool) aurora_commerce_get_option( 'single_show_meta', true ) ) : ?>
							<div class="ac-entry-meta">
								<span><?php echo esc_html( get_the_date() ); ?></span>
								<span aria-hidden="true">·</span>
								<span><?php echo esc_html( get_the_author() ); ?></span>
							</div>
						<?php endif; ?>
					</header>

					<?php if ( (bool) aurora_commerce_get_option( 'single_show_featured', true ) && has_post_thumbnail() ) : ?>
						<div class="ac-featured-image">
							<?php the_post_thumbnail( 'large' ); ?>
						</div>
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
			endwhile;
			?>
		</div>
		<?php if ( $has_sidebar ) : ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
