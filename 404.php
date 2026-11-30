<?php
/**
 * 404 Not Found template (supports Custom 404 Page Selector).
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$custom_404_id   = absint( aurora_commerce_get_option( 'custom_404_page_id', 0 ) );
$custom_404_post = $custom_404_id ? get_post( $custom_404_id ) : null;

if ( $custom_404_post && 'publish' === $custom_404_post->post_status ) :
	$is_elementor_404 = aurora_commerce_is_elementor_page( $custom_404_id );
	?>
	<main id="primary-content" class="ac-site-main ac-custom-404">
		<?php
		if ( $is_elementor_404 && class_exists( '\Elementor\Plugin' ) ) {
			echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $custom_404_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			echo '<div class="ac-container ac-entry-content">';
			echo apply_filters( 'the_content', $custom_404_post->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</div>';
		}
		?>
	</main>
<?php else : ?>
	<main id="primary-content" class="ac-site-main ac-error-404">
		<div class="ac-container ac-error-404-inner">
			<p class="ac-error-code" aria-hidden="true">404</p>
			<h1 class="ac-entry-title"><?php esc_html_e( 'Page not found', 'aurora-commerce' ); ?></h1>
			<p class="ac-error-description">
				<?php esc_html_e( 'The page you are looking for may have been moved or no longer exists.', 'aurora-commerce' ); ?>
			</p>
			<div class="ac-error-actions">
				<?php get_search_form(); ?>
				<a class="ac-btn ac-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Home', 'aurora-commerce' ); ?>
				</a>
			</div>
		</div>
	</main>
<?php endif; ?>
<?php
get_footer();
