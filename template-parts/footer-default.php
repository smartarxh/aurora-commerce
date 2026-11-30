<?php
/**
 * Native default footer template part.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_layout  = sanitize_key( (string) aurora_commerce_get_option( 'footer_layout', '3-columns' ) );
$footer_menu_id = absint( aurora_commerce_get_option( 'footer_menu', 0 ) );
$show_social    = (bool) aurora_commerce_get_option( 'footer_show_social', true );
$copyright_raw  = (string) aurora_commerce_get_option( 'footer_copyright', '© {year} {site_title}. All rights reserved.' );

$copyright_text = str_replace(
	array( '{year}', '{site_title}' ),
	array( gmdate( 'Y' ), get_bloginfo( 'name' ) ),
	$copyright_raw
);

$col_count = 3;
if ( '4-columns' === $footer_layout ) {
	$col_count = 4;
} elseif ( '2-columns' === $footer_layout ) {
	$col_count = 2;
} elseif ( 'minimal' === $footer_layout ) {
	$col_count = 0;
}

$has_any_widget = false;
for ( $i = 1; $i <= $col_count; $i++ ) {
	if ( is_active_sidebar( 'footer-' . $i ) ) {
		$has_any_widget = true;
		break;
	}
}

$menu_args = array(
	'theme_location' => 'footer',
	'container'      => false,
	'menu_class'     => 'ac-footer-menu',
	'fallback_cb'    => false,
	'depth'          => 1,
	'echo'           => false,
);
if ( $footer_menu_id > 0 ) {
	$menu_args['menu'] = $footer_menu_id;
}
$footer_nav_html = wp_nav_menu( $menu_args );

$social_links = array(
	'Facebook'  => (string) aurora_commerce_get_option( 'social_facebook', '' ),
	'Instagram' => (string) aurora_commerce_get_option( 'social_instagram', '' ),
	'X'         => (string) aurora_commerce_get_option( 'social_twitter', '' ),
	'LinkedIn'  => (string) aurora_commerce_get_option( 'social_linkedin', '' ),
);
$social_links = array_filter( $social_links );
?>
<footer id="colophon" class="ac-site-footer ac-footer-layout-<?php echo esc_attr( $footer_layout ); ?>">
	<div class="ac-container">
		<?php if ( $col_count > 0 && $has_any_widget ) : ?>
			<div class="ac-footer-widgets ac-footer-cols-<?php echo esc_attr( (string) $col_count ); ?>">
				<?php for ( $i = 1; $i <= $col_count; $i++ ) : ?>
					<div class="ac-footer-col">
						<?php
						if ( is_active_sidebar( 'footer-' . $i ) ) {
							dynamic_sidebar( 'footer-' . $i );
						}
						?>
					</div>
				<?php endfor; ?>
			</div>
		<?php endif; ?>

		<div class="ac-footer-bottom">
			<p class="ac-footer-copyright"><?php echo wp_kses_post( $copyright_text ); ?></p>

			<div class="ac-footer-meta">
				<?php if ( $footer_nav_html ) : ?>
					<nav class="ac-footer-nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'aurora-commerce' ); ?>">
						<?php echo $footer_nav_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</nav>
				<?php endif; ?>

				<?php if ( $show_social && ! empty( $social_links ) ) : ?>
					<ul class="ac-social-links" aria-label="<?php esc_attr_e( 'Social links', 'aurora-commerce' ); ?>">
						<?php foreach ( $social_links as $label => $url ) : ?>
							<li>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $label ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</footer>
