<?php
/**
 * Elementor Widget: Aurora Navigation Menu (with Responsive Side Modal Drawer).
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
			array( 'label' => esc_html__( 'Menu & Mobile Drawer', 'aurora-commerce' ) )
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
			'alignment',
			array(
				'label'     => esc_html__( 'Alignment', 'aurora-commerce' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'aurora-commerce' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'aurora-commerce' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'aurora-commerce' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu' => 'justify-content: {{VALUE}};',
					'{{WRAPPER}} .ac-el-nav-wrap'                 => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'drawer_position',
			array(
				'label'   => esc_html__( 'Mobile Side Drawer Position', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => array(
					'left'  => esc_html__( 'Slide from Left', 'aurora-commerce' ),
					'right' => esc_html__( 'Slide from Right', 'aurora-commerce' ),
				),
			)
		);

		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( 'Link Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-menu a'        => 'color: {{VALUE}};',
					'{{WRAPPER}} .ac-el-drawer-toggle'  => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'link_hover_color',
			array(
				'label'     => esc_html__( 'Link Hover Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-menu a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings   = $this->get_settings_for_display();
		$drawer_pos = ( isset( $settings['drawer_position'] ) && 'right' === $settings['drawer_position'] ) ? 'right' : 'left';
		$drawer_id  = 'ac-menu-drawer-' . esc_attr( $this->get_id() );

		$args = array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'ac-nav-menu',
			'fallback_cb'    => false,
			'echo'           => false,
		);
		if ( ! empty( $settings['menu_id'] ) ) {
			$args['menu'] = absint( $settings['menu_id'] );
		}
		$menu_html = wp_nav_menu( $args );
		?>
		<div class="ac-el-nav-wrap">
			<nav class="ac-el-nav ac-el-nav-desktop" aria-label="<?php esc_attr_e( 'Primary navigation', 'aurora-commerce' ); ?>">
				<?php echo $menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</nav>

			<button
				type="button"
				class="ac-el-drawer-toggle"
				data-ac-drawer-open="<?php echo esc_attr( $drawer_id ); ?>"
				aria-controls="<?php echo esc_attr( $drawer_id ); ?>"
				aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Open navigation menu', 'aurora-commerce' ); ?>"
			>
				<?php echo aurora_commerce_get_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<div class="ac-nav-drawer-overlay" data-ac-drawer-overlay="<?php echo esc_attr( $drawer_id ); ?>" aria-hidden="true"></div>
		<aside
			id="<?php echo esc_attr( $drawer_id ); ?>"
			class="ac-nav-drawer ac-nav-drawer-<?php echo esc_attr( $drawer_pos ); ?>"
			role="dialog"
			aria-modal="true"
			aria-label="<?php esc_attr_e( 'Mobile Navigation', 'aurora-commerce' ); ?>"
			aria-hidden="true"
			tabindex="-1"
		>
			<div class="ac-nav-drawer-header">
				<span class="ac-nav-drawer-title"><?php bloginfo( 'name' ); ?></span>
				<button
					type="button"
					class="ac-nav-drawer-close"
					data-ac-drawer-close="<?php echo esc_attr( $drawer_id ); ?>"
					aria-label="<?php esc_attr_e( 'Close navigation menu', 'aurora-commerce' ); ?>"
				>
					<?php echo aurora_commerce_get_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
			<nav class="ac-nav-drawer-body" aria-label="<?php esc_attr_e( 'Mobile menu', 'aurora-commerce' ); ?>">
				<?php echo $menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</nav>
		</aside>
		<?php
	}
}
