<?php
/**
 * Elementor Widget: Aurora Live Ajax Product Search.
 *
 * Instant dropdown search with product thumbnails and prices without third-party plugins.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Product_Search extends Widget_Base {

	public function get_name() {
		return 'aurora_product_search';
	}

	public function get_title() {
		return esc_html__( 'Aurora Ajax Product Search', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		// Content Tab.
		$this->start_controls_section(
			'section_search',
			array( 'label' => esc_html__( 'Live Search Settings', 'aurora-commerce' ) )
		);

		$this->add_control(
			'placeholder',
			array(
				'label'   => esc_html__( 'Placeholder Text', 'aurora-commerce' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Search products…', 'aurora-commerce' ),
			)
		);

		$this->add_control(
			'results_limit',
			array(
				'label'   => esc_html__( 'Max Results in Dropdown', 'aurora-commerce' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 2,
				'max'     => 12,
				'default' => 6,
			)
		);

		$this->add_responsive_control(
			'search_width',
			array(
				'label'      => esc_html__( 'Search Bar Max Width', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 180, 'max' => 900 ),
					'%'  => array( 'min' => 20, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-ajax-search' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// Style Tab.
		$this->start_controls_section(
			'section_search_style',
			array(
				'label' => esc_html__( 'Search Bar & Dropdown Style', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'input_height',
			array(
				'label'      => esc_html__( 'Height (px)', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 36, 'max' => 68 ) ),
				'default'    => array( 'size' => 44, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-ajax-search-input, {{WRAPPER}} .ac-ajax-search-btn' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-ajax-search-form' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'input_bg',
			array(
				'label'     => esc_html__( 'Input Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-ajax-search-form' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'input_text_color',
			array(
				'label'     => esc_html__( 'Input Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-ajax-search-input' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'border_color',
			array(
				'label'     => esc_html__( 'Border Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-ajax-search-form' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'focus_border_color',
			array(
				'label'     => esc_html__( 'Focus Border Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-ajax-search-form:focus-within' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_bg',
			array(
				'label'     => esc_html__( 'Button Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-ajax-search-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_color',
			array(
				'label'     => esc_html__( 'Button Icon Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-ajax-search-btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dropdown_bg',
			array(
				'label'     => esc_html__( 'Results Dropdown Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-ajax-search-results' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings    = $this->get_settings_for_display();
		$placeholder = ! empty( $settings['placeholder'] ) ? $settings['placeholder'] : __( 'Search products…', 'aurora-commerce' );
		$limit       = isset( $settings['results_limit'] ) ? absint( $settings['results_limit'] ) : 6;

		if ( function_exists( 'aurora_commerce_render_product_search_shortcode' ) ) {
			echo aurora_commerce_render_product_search_shortcode( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				array(
					'placeholder' => $placeholder,
					'limit'       => $limit,
				)
			);
		}
	}
}
