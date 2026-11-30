<?php
/**
 * Clean blank canvas template for editing/previewing aurora_hf_template
 * (Headers, Footers, and Reusable Sections) in Elementor or Block Editor.
 *
 * Removes site header, footer, post title, post meta, sidebar widgets, and comments
 * so only the Header/Footer/Section layout itself is displayed.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ac-hf-editor-canvas' ); ?>>
<?php wp_body_open(); ?>
<main id="primary-content" class="ac-hf-canvas-main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php wp_footer(); ?>
</body>
</html>
