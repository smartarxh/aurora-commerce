<?php
/**
 * Elementor Widget: Aurora Navigation Menu.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Nav_Menu extends Widget_Base {

	public function get_name() {
		return 'aurora_nav_menu';
	}

	public function get_title() {
		return esc_html__( 'Aurora Nav Menu', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-nav-menu';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		$menus   = wp_get_nav_menus();
		$options = array( '' => esc_html__( 'Primary Theme Location', 'aurora-commerce' ) );
		foreach ( $menus as $menu ) {
			$options[ (string) $menu->term_id ] = $menu->name;
		}

		$this->start_controls_section(
			'section_menu',
			array( 'label' => esc_html__( 'Menu', 'aurora-commerce' ) )
		);

		$this->add_control(
			'menu_id',
			array(
				'label'   => esc_html__( 'Select Menu', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $options,
				'default' => '',
			)
		);

		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( 'Link Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-menu a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args     = array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'ac-nav-menu',
			'fallback_cb'    => false,
		);
		if ( ! empty( $settings['menu_id'] ) ) {
			$args['menu'] = absint( $settings['menu_id'] );
		}
		?>
		<nav class="ac-el-nav" aria-label="<?php esc_attr_e( 'Navigation menu', 'aurora-commerce' ); ?>">
			<?php wp_nav_menu( $args ); ?>
		</nav>
		<?php
	}
}
