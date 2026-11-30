<?php
/**
 * Comments template.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="ac-comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="ac-comments-title">
			<?php
			$comment_count = get_comments_number();
			printf(
				/* translators: 1: comment count, 2: post title */
				esc_html( _n( '%1$s Comment', '%1$s Comments', $comment_count, 'aurora-commerce' ) ),
				esc_html( number_format_i18n( $comment_count ) )
			);
			?>
		</h2>

		<ol class="ac-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="ac-no-comments"><?php esc_html_e( 'Comments are closed.', 'aurora-commerce' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
