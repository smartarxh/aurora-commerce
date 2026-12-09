<?php
/**
 * Elementor Widget: Aurora Navigation Menu
 *
 * Full Elementor Free controls for Desktop Menu, Mobile Toggle Button,
 * Mobile Side Modal Drawer (with Logo control), Typography, Colors & Backgrounds.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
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

		/* =====================================================================
		 * CONTENT TAB: Menu & Mobile Drawer Settings
		 * ===================================================================== */
		$this->start_controls_section(
			'section_menu',
			array(
				'label' => esc_html__( 'Menu & Layout', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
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

		$this->add_responsive_control(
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

		$this->end_controls_section();

		/* CONTENT TAB: Mobile Drawer Logo / Header */
		$this->start_controls_section(
			'section_drawer_header',
			array(
				'label' => esc_html__( 'Mobile Drawer Logo', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'drawer_brand_type',
			array(
				'label'   => esc_html__( 'Drawer Top Brand', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'site_logo',
				'options' => array(
					'site_logo'   => esc_html__( 'Site Logo (Auto)', 'aurora-commerce' ),
					'custom_logo' => esc_html__( 'Custom Logo Image', 'aurora-commerce' ),
					'site_title'  => esc_html__( 'Site Title Text', 'aurora-commerce' ),
					'none'        => esc_html__( 'Hide Brand', 'aurora-commerce' ),
				),
			)
		);

		$this->add_control(
			'drawer_custom_logo',
			array(
				'label'     => esc_html__( 'Choose Drawer Logo', 'aurora-commerce' ),
				'type'      => Controls_Manager::MEDIA,
				'condition' => array(
					'drawer_brand_type' => 'custom_logo',
				),
			)
		);

		$this->add_control(
			'drawer_logo_width',
			array(
				'label'     => esc_html__( 'Logo Max Width (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 40, 'max' => 260 ) ),
				'default'   => array( 'size' => 130, 'unit' => 'px' ),
				'condition' => array(
					'drawer_brand_type' => array( 'site_logo', 'custom_logo' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-logo img' => 'max-width: {{SIZE}}{{UNIT}}; height: auto;',
				),
			)
		);

		$this->add_control(
			'drawer_logo_height',
			array(
				'label'     => esc_html__( 'Logo Max Height (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 20, 'max' => 120 ) ),
				'default'   => array( 'size' => 42, 'unit' => 'px' ),
				'condition' => array(
					'drawer_brand_type' => array( 'site_logo', 'custom_logo' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-logo img' => 'max-height: {{SIZE}}{{UNIT}}; width: auto;',
				),
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB 1: Desktop Menu
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_desktop',
			array(
				'label' => esc_html__( 'Desktop Menu', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'desktop_typography',
				'selector' => '{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu a',
			)
		);

		$this->add_responsive_control(
			'desktop_item_gap',
			array(
				'label'     => esc_html__( 'Space Between Items (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 64 ) ),
				'default'   => array( 'size' => 24, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( 'Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'link_hover_color',
			array(
				'label'     => esc_html__( 'Hover / Active Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu a:hover, {{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu .current-menu-item > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'desktop_item_bg',
			array(
				'label'     => esc_html__( 'Item Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu > li > a' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'desktop_item_hover_bg',
			array(
				'label'     => esc_html__( 'Item Hover / Active Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu > li > a:hover, {{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu > .current-menu-item > a' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'desktop_item_padding',
			array(
				'label'      => esc_html__( 'Item Padding', 'aurora-commerce' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu > li > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'desktop_item_radius',
			array(
				'label'     => esc_html__( 'Item Border Radius (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu > li > a' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'submenu_bg_color',
			array(
				'label'     => esc_html__( 'Dropdown Sub-Menu Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu .sub-menu' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'submenu_text_color',
			array(
				'label'     => esc_html__( 'Dropdown Sub-Menu Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-nav-desktop .ac-nav-menu .sub-menu a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB 2: Mobile Toggle Button
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_toggle',
			array(
				'label' => esc_html__( 'Mobile Toggle Button', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'toggle_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-drawer-toggle'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .ac-el-drawer-toggle svg' => 'stroke: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'toggle_bg',
			array(
				'label'     => esc_html__( 'Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-drawer-toggle' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'toggle_border_color',
			array(
				'label'     => esc_html__( 'Border Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-drawer-toggle' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'toggle_icon_size',
			array(
				'label'     => esc_html__( 'Icon Size (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 16, 'max' => 40 ) ),
				'default'   => array( 'size' => 22, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-el-drawer-toggle svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'toggle_radius',
			array(
				'label'     => esc_html__( 'Border Radius (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 50 ) ),
				'selectors' => array(
					'{{WRAPPER}} .ac-el-drawer-toggle' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB 3: Mobile Side Modal Drawer
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_drawer',
			array(
				'label' => esc_html__( 'Mobile Side Drawer', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'drawer_width',
			array(
				'label'     => esc_html__( 'Drawer Width (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 240, 'max' => 460 ) ),
				'default'   => array( 'size' => 320, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer' => 'width: min({{SIZE}}{{UNIT}}, 88vw);',
				),
			)
		);

		$this->add_control(
			'drawer_bg',
			array(
				'label'     => esc_html__( 'Drawer Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'drawer_header_bg',
			array(
				'label'     => esc_html__( 'Drawer Top Bar Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-header' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'drawer_overlay_bg',
			array(
				'label'     => esc_html__( 'Backdrop Overlay Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-overlay' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'drawer_close_color',
			array(
				'label'     => esc_html__( 'Close Button Icon Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-close'     => 'color: {{VALUE}}; border-color: {{VALUE}};',
					'{{WRAPPER}} .ac-nav-drawer-close svg' => 'stroke: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'drawer_close_bg',
			array(
				'label'     => esc_html__( 'Close Button Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-close' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'mobile_typography',
				'label'    => esc_html__( 'Mobile Menu Typography', 'aurora-commerce' ),
				'selector' => '{{WRAPPER}} .ac-nav-drawer-body .ac-nav-menu a',
			)
		);

		$this->add_control(
			'mobile_link_color',
			array(
				'label'     => esc_html__( 'Mobile Link Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-body .ac-nav-menu a' => 'color: {{VALUE}};',
					'{{WRAPPER}} .ac-nav-drawer-title'               => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'mobile_link_hover_color',
			array(
				'label'     => esc_html__( 'Mobile Link Hover / Active Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-body .ac-nav-menu a:hover, {{WRAPPER}} .ac-nav-drawer-body .ac-nav-menu .current-menu-item > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'mobile_link_bg',
			array(
				'label'     => esc_html__( 'Mobile Link Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-body .ac-nav-menu a' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'mobile_divider_color',
			array(
				'label'     => esc_html__( 'Mobile Item Divider Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-nav-drawer-body .ac-nav-menu li' => 'border-bottom-color: {{VALUE}};',
					'{{WRAPPER}} .ac-nav-drawer-header'               => 'border-bottom-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'mobile_link_padding',
			array(
				'label'      => esc_html__( 'Mobile Link Padding', 'aurora-commerce' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-nav-drawer-body .ac-nav-menu a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render the brand (logo or title) inside the mobile drawer header.
	 *
	 * @param array<string, mixed> $settings Widget settings.
	 * @return void
	 */
	protected function render_drawer_brand( $settings ) {
		$brand_type = isset( $settings['drawer_brand_type'] ) ? sanitize_key( (string) $settings['drawer_brand_type'] ) : 'site_logo';

		if ( 'none' === $brand_type ) {
			return;
		}

		if ( 'custom_logo' === $brand_type && ! empty( $settings['drawer_custom_logo']['url'] ) ) {
			?>
			<a class="ac-nav-drawer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<img src="<?php echo esc_url( $settings['drawer_custom_logo']['url'] ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			</a>
			<?php
			return;
		}

		if ( 'site_logo' === $brand_type ) {
			$custom_logo_id = absint( aurora_commerce_get_option( 'custom_logo_id', 0 ) );
			if ( $custom_logo_id > 0 ) {
				?>
				<a class="ac-nav-drawer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php echo wp_get_attachment_image( $custom_logo_id, 'medium', false, array( 'alt' => get_bloginfo( 'name' ) ) ); ?>
				</a>
				<?php
				return;
			}
			if ( has_custom_logo() ) {
				echo '<div class="ac-nav-drawer-logo">';
				the_custom_logo();
				echo '</div>';
				return;
			}
		}

		// Fallback to site title if selected or no logo uploaded.
		?>
		<a class="ac-nav-drawer-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php bloginfo( 'name' ); ?>
		</a>
		<?php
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
				<div class="ac-nav-drawer-brand">
					<?php $this->render_drawer_brand( $settings ); ?>
				</div>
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
