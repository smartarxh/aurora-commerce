<?php
/**
 * Elementor Widget: Aurora Product Grid.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Product_Grid extends Widget_Base {

	public function get_name() {
		return 'aurora_product_grid';
	}

	public function get_title() {
		return esc_html__( 'Aurora Product Grid', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-products';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_products',
			array( 'label' => esc_html__( 'Product Query', 'aurora-commerce' ) )
		);

		$this->add_control(
			'limit',
			array(
				'label'   => esc_html__( 'Number of Products', 'aurora-commerce' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 24,
				'default' => 4,
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'   => esc_html__( 'Columns', 'aurora-commerce' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 6,
				'default' => 4,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => esc_html__( 'Order By', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'       => esc_html__( 'Latest', 'aurora-commerce' ),
					'popularity' => esc_html__( 'Popularity', 'aurora-commerce' ),
					'rating'     => esc_html__( 'Rating', 'aurora-commerce' ),
					'price'      => esc_html__( 'Price', 'aurora-commerce' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		if ( ! aurora_commerce_is_woocommerce_active() ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p>' . esc_html__( 'Activate WooCommerce to display products in Aurora Product Grid.', 'aurora-commerce' ) . '</p>';
			}
			return;
		}

		$settings = $this->get_settings_for_display();
		$limit    = max( 1, min( 24, absint( $settings['limit'] ) ) );
		$columns  = max( 1, min( 6, absint( $settings['columns'] ) ) );
		$orderby  = sanitize_key( (string) $settings['orderby'] );

		echo do_shortcode(
			sprintf(
				'[products limit="%d" columns="%d" orderby="%s"]',
				$limit,
				$columns,
				esc_attr( $orderby )
			)
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
