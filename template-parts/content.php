<?php
/**
 * Default post card template part.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ac-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="ac-post-card-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'medium_large' ); ?>
		</a>
	<?php endif; ?>

	<div class="ac-post-card-body">
		<header class="ac-post-card-header">
			<?php the_title( '<h2 class="ac-post-card-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
			<div class="ac-entry-meta">
				<span><?php echo esc_html( get_the_date() ); ?></span>
			</div>
		</header>
		<div class="ac-post-card-excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
