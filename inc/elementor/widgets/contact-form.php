<?php
/**
 * Elementor Widget: Aurora Contact Form.
 *
 * Lets the user select any form created under Aurora Theme -> Forms.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Contact_Form extends Widget_Base {

	public function get_name() {
		return 'aurora_contact_form';
	}

	public function get_title() {
		return esc_html__( 'Aurora Contact Form', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		$forms = get_posts(
			array(
				'post_type'      => 'aurora_form',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
			)
		);

		$options = array( '0' => esc_html__( '— Default Quick Contact Form —', 'aurora-commerce' ) );
		foreach ( $forms as $f ) {
			$options[ (string) $f->ID ] = $f->post_title ? $f->post_title : sprintf( '#%d', $f->ID );
		}

		$this->start_controls_section(
			'section_form',
			array( 'label' => esc_html__( 'Form Selection', 'aurora-commerce' ) )
		);

		$this->add_control(
			'form_id',
			array(
				'label'       => esc_html__( 'Select Form', 'aurora-commerce' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $options,
				'default'     => '0',
				'description' => esc_html__( 'Create and manage forms under Aurora Theme -> Forms.', 'aurora-commerce' ),
			)
		);

		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Button Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-cf-submit' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$form_id  = isset( $settings['form_id'] ) ? absint( $settings['form_id'] ) : 0;
		echo aurora_commerce_render_form_markup( $form_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
