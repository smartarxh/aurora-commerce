<?php
/**
 * Archive template.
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
			<header class="ac-archive-header">
				<?php the_archive_title( '<h1 class="ac-archive-title">', '</h1>' ); ?>
				<?php the_archive_description( '<div class="ac-archive-description">', '</div>' ); ?>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="ac-posts-list ac-archive-<?php echo esc_attr( sanitize_key( (string) aurora_commerce_get_option( 'archive_layout', 'grid' ) ) ); ?>">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					?>
				</div>
				<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
		<?php if ( $has_sidebar ) : ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
