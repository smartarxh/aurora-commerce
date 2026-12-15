<?php
/**
 * Elementor Widget: Aurora Futuristic Typing Text Effect.
 *
 * Lightweight Vanilla JS typing/deleting headline effect with optional futuristic glow,
 * highlight background, cursor customization, and full Elementor Style controls.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Typing_Text extends Widget_Base {

	public function get_name() {
		return 'aurora_typing_text';
	}

	public function get_title() {
		return esc_html__( 'Aurora Futuristic Typing Text', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-animated-headline';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		/* =====================================================================
		 * CONTENT TAB: Text & Typing Behavior
		 * ===================================================================== */
		$this->start_controls_section(
			'section_typing_content',
			array(
				'label' => esc_html__( 'Typing Text & Settings', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'prefix_text',
			array(
				'label'       => esc_html__( 'Prefix Text (Before)', 'aurora-commerce' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'We Build ', 'aurora-commerce' ),
				'label_block' => true,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'phrase',
			array(
				'label'       => esc_html__( 'Typed Phrase', 'aurora-commerce' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Future-Ready Websites', 'aurora-commerce' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'phrases',
			array(
				'label'       => esc_html__( 'Rotating Typed Phrases', 'aurora-commerce' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array( 'phrase' => esc_html__( 'Future-Ready Websites', 'aurora-commerce' ) ),
					array( 'phrase' => esc_html__( 'Fast Online Stores', 'aurora-commerce' ) ),
					array( 'phrase' => esc_html__( 'Digital Experiences', 'aurora-commerce' ) ),
				),
				'title_field' => '{{{ phrase }}}',
			)
		);

		$this->add_control(
			'suffix_text',
			array(
				'label'       => esc_html__( 'Suffix Text (After)', 'aurora-commerce' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);

		$this->add_control(
			'html_tag',
			array(
				'label'   => esc_html__( 'HTML Tag', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'p'   => 'p',
					'div' => 'div',
				),
			)
		);

		$this->add_responsive_control(
			'alignment',
			array(
				'label'     => esc_html__( 'Alignment', 'aurora-commerce' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array( 'title' => esc_html__( 'Left', 'aurora-commerce' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Center', 'aurora-commerce' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => esc_html__( 'Right', 'aurora-commerce' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .ac-typing-heading' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'type_speed',
			array(
				'label'   => esc_html__( 'Typing Speed (ms)', 'aurora-commerce' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 20,
				'max'     => 300,
				'default' => 75,
			)
		);

		$this->add_control(
			'delete_speed',
			array(
				'label'   => esc_html__( 'Delete Speed (ms)', 'aurora-commerce' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 15,
				'max'     => 250,
				'default' => 45,
			)
		);

		$this->add_control(
			'pause_delay',
			array(
				'label'   => esc_html__( 'Pause Before Delete (ms)', 'aurora-commerce' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 300,
				'max'     => 6000,
				'default' => 1600,
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Loop Forever', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'cursor_char',
			array(
				'label'   => esc_html__( 'Cursor Character', 'aurora-commerce' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '|',
			)
		);

		$this->add_control(
			'glow_effect',
			array(
				'label'        => esc_html__( 'Futuristic Neon Glow', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB: Prefix & Suffix
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_static',
			array(
				'label' => esc_html__( 'Prefix & Suffix Text', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'static_typography',
				'selector' => '{{WRAPPER}} .ac-typing-heading',
			)
		);

		$this->add_control(
			'static_color',
			array(
				'label'     => esc_html__( 'Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0f172a',
				'selectors' => array(
					'{{WRAPPER}} .ac-typing-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB: Typed Text & Cursor
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_typed',
			array(
				'label' => esc_html__( 'Typed Text & Cursor', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'typed_typography',
				'selector' => '{{WRAPPER}} .ac-typing-dynamic',
			)
		);

		$this->add_control(
			'typed_color',
			array(
				'label'     => esc_html__( 'Typed Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1d4ed8',
				'selectors' => array(
					'{{WRAPPER}} .ac-typing-dynamic' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'typed_bg',
			array(
				'label'     => esc_html__( 'Typed Text Highlight Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-typing-dynamic' => 'background-color: {{VALUE}}; padding: 2px 10px; border-radius: 6px;',
				),
			)
		);

		$this->add_control(
			'glow_color',
			array(
				'label'     => esc_html__( 'Futuristic Glow Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(59, 130, 246, 0.55)',
				'condition' => array( 'glow_effect' => 'yes' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-typing-glow .ac-typing-dynamic, {{WRAPPER}} .ac-typing-glow .ac-typing-cursor' => 'text-shadow: 0 0 14px {{VALUE}}, 0 0 28px {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'cursor_color',
			array(
				'label'     => esc_html__( 'Cursor Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1d4ed8',
				'selectors' => array(
					'{{WRAPPER}} .ac-typing-cursor' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$phrases  = array();
		if ( ! empty( $settings['phrases'] ) && is_array( $settings['phrases'] ) ) {
			foreach ( $settings['phrases'] as $item ) {
				if ( ! empty( $item['phrase'] ) ) {
					$phrases[] = (string) $item['phrase'];
				}
			}
		}
		if ( empty( $phrases ) ) {
			$phrases[] = 'Future-Ready Websites';
		}

		$allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'p', 'div' );
		$tag          = in_array( $settings['html_tag'], $allowed_tags, true ) ? $settings['html_tag'] : 'h2';
		$glow_class   = ( isset( $settings['glow_effect'] ) && 'yes' === $settings['glow_effect'] ) ? ' ac-typing-glow' : '';
		$cursor       = isset( $settings['cursor_char'] ) ? (string) $settings['cursor_char'] : '|';
		$type_speed   = max( 20, absint( $settings['type_speed'] ?? 75 ) );
		$delete_speed = max( 15, absint( $settings['delete_speed'] ?? 45 ) );
		$pause_delay  = max( 300, absint( $settings['pause_delay'] ?? 1600 ) );
		$loop         = ( isset( $settings['loop'] ) && 'yes' === $settings['loop'] ) ? '1' : '0';

		printf(
			'<%1$s class="ac-typing-heading%2$s" data-ac-typing="1" data-phrases="%3$s" data-type-speed="%4$d" data-delete-speed="%5$d" data-pause="%6$d" data-loop="%7$s">',
			esc_html( $tag ),
			esc_attr( $glow_class ),
			esc_attr( wp_json_encode( $phrases ) ),
			(int) $type_speed,
			(int) $delete_speed,
			(int) $pause_delay,
			esc_attr( $loop )
		);
		if ( ! empty( $settings['prefix_text'] ) ) {
			echo '<span class="ac-typing-prefix">' . esc_html( (string) $settings['prefix_text'] ) . '</span>';
		}
		echo '<span class="ac-typing-dynamic">' . esc_html( $phrases[0] ) . '</span>';
		if ( '' !== $cursor ) {
			echo '<span class="ac-typing-cursor" aria-hidden="true">' . esc_html( $cursor ) . '</span>';
		}
		if ( ! empty( $settings['suffix_text'] ) ) {
			echo '<span class="ac-typing-suffix">' . esc_html( (string) $settings['suffix_text'] ) . '</span>';
		}
		echo '</' . esc_html( $tag ) . '>';
	}
}
