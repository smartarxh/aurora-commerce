<?php
/**
 * The footer for Aurora Commerce.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</div><!-- #page -->
<?php
/**
 * Render active custom footer from the built-in Header & Footer Builder,
 * or fall back to the native default footer.
 */
aurora_commerce_render_footer();

if ( (bool) aurora_commerce_get_option( 'back_to_top', true ) ) :
	?>
	<button
		type="button"
		id="ac-back-to-top"
		class="ac-back-to-top"
		aria-label="<?php esc_attr_e( 'Back to top', 'aurora-commerce' ); ?>"
		hidden
	>
		<?php echo aurora_commerce_get_icon( 'up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
