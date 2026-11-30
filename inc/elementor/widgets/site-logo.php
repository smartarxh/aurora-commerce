<?php
/**
 * Elementor Widget: Aurora Site Logo.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Site_Logo extends Widget_Base {

	public function get_name() {
		return 'aurora_site_logo';
	}

	public function get_title() {
		return esc_html__( 'Aurora Site Logo', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-site-logo';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_logo',
			array( 'label' => esc_html__( 'Logo & Title', 'aurora-commerce' ) )
		);

		$this->add_control(
			'show_title',
			array(
				'label'        => esc_html__( 'Show Site Title Fallback', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_responsive_control(
			'max_width',
			array(
				'label'      => esc_html__( 'Max Width (px)', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array( 'px' => array( 'min' => 40, 'max' => 400 ) ),
				'default'    => array( 'size' => 160, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-el-logo img' => 'max-width: {{SIZE}}{{UNIT}}; height: auto;',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings       = $this->get_settings_for_display();
		$custom_logo_id = absint( aurora_commerce_get_option( 'custom_logo_id', 0 ) );
		?>
		<div class="ac-el-logo">
			<?php if ( $custom_logo_id > 0 ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php echo wp_get_attachment_image( $custom_logo_id, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) ); ?>
				</a>
			<?php elseif ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php elseif ( 'yes' === $settings['show_title'] ) : ?>
				<a class="ac-site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<?php
	}
}
