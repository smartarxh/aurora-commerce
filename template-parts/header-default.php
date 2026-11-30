<?php
/**
 * Native default header template part.
 *
 * Used when no custom Header & Footer Builder layout matches,
 * or when Elementor is not installed/active.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout          = sanitize_key( (string) aurora_commerce_get_option( 'header_layout', 'left-logo' ) );
$show_title      = (bool) aurora_commerce_get_option( 'show_site_title', true );
$show_tagline    = (bool) aurora_commerce_get_option( 'show_tagline', false );
$header_menu_id  = absint( aurora_commerce_get_option( 'header_menu', 0 ) );
$cta_text        = trim( (string) aurora_commerce_get_option( 'header_cta_text', '' ) );
$cta_url         = trim( (string) aurora_commerce_get_option( 'header_cta_url', '' ) );
$custom_logo_id  = absint( aurora_commerce_get_option( 'custom_logo_id', 0 ) );

$menu_args = array(
	'theme_location' => 'primary',
	'container'      => false,
	'menu_class'     => 'ac-nav-menu',
	'fallback_cb'    => false,
	'echo'           => false,
);
if ( $header_menu_id > 0 ) {
	$menu_args['menu'] = $header_menu_id;
}
$nav_html = wp_nav_menu( $menu_args );

$header_classes = array(
	'ac-site-header',
	'ac-header-layout-' . $layout,
);
if ( (bool) aurora_commerce_get_option( 'header_sticky', true ) ) {
	$header_classes[] = 'is-sticky';
}
if ( aurora_commerce_is_transparent_header() ) {
	$header_classes[] = 'is-transparent';
}
?>
<header id="masthead" class="<?php echo esc_attr( implode( ' ', $header_classes ) ); ?>">
	<div class="ac-container ac-header-inner">
		<div class="ac-site-branding">
			<?php
			if ( $custom_logo_id > 0 ) {
				?>
				<a class="ac-custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php echo wp_get_attachment_image( $custom_logo_id, 'full', false, array( 'class' => 'ac-custom-logo', 'alt' => get_bloginfo( 'name' ) ) ); ?>
				</a>
				<?php
			} elseif ( has_custom_logo() ) {
				the_custom_logo();
			}

			if ( $show_title && get_bloginfo( 'name' ) ) :
				?>
				<div class="ac-site-title-wrap">
					<a class="ac-site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php bloginfo( 'name' ); ?>
					</a>
					<?php if ( $show_tagline && get_bloginfo( 'description', 'display' ) ) : ?>
						<p class="ac-site-tagline"><?php echo esc_html( get_bloginfo( 'description', 'display' ) ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="ac-header-nav-wrap">
			<?php if ( $nav_html || ( $cta_text && $cta_url ) ) : ?>
				<button
					type="button"
					class="ac-mobile-toggle"
					aria-controls="ac-primary-nav"
					aria-expanded="false"
					aria-label="<?php esc_attr_e( 'Open menu', 'aurora-commerce' ); ?>"
				>
					<?php echo aurora_commerce_get_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>

				<nav id="ac-primary-nav" class="ac-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'aurora-commerce' ); ?>">
					<?php
					if ( $nav_html ) {
						// Escaped by WordPress wp_nav_menu().
						echo $nav_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					if ( $cta_text && $cta_url ) :
						?>
						<a class="ac-btn ac-btn-primary ac-header-cta" href="<?php echo esc_url( $cta_url ); ?>">
							<?php echo esc_html( $cta_text ); ?>
						</a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</header>
