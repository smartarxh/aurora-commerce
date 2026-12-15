<?php
/**
 * Elementor Widget: Aurora Text Marquee Effect.
 *
 * Pure CSS infinite scrolling text marquee with full Elementor Free Content & Style controls
 * (Repeater items, Outline/Highlight text, Separator, Speed, Direction, Tilt Angle, Pause on Hover).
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

class Widget_Text_Marquee extends Widget_Base {

	public function get_name() {
		return 'aurora_text_marquee';
	}

	public function get_title() {
		return esc_html__( 'Aurora Text Marquee', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-animation-text';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		/* =====================================================================
		 * CONTENT TAB: Marquee Items & Behavior
		 * ===================================================================== */
		$this->start_controls_section(
			'section_marquee_items',
			array(
				'label' => esc_html__( 'Marquee Items', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'aurora-commerce' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Fast & Lightweight Theme', 'aurora-commerce' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link (Optional)', 'aurora-commerce' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://example.com',
			)
		);

		$repeater->add_control(
			'is_outline',
			array(
				'label'        => esc_html__( 'Outline / Hollow Text Style', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Text Items', 'aurora-commerce' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array( 'text' => esc_html__( 'BUILT ON INTEGRITY', 'aurora-commerce' ), 'is_outline' => '' ),
					array( 'text' => esc_html__( 'QUALITY CRAFTSMANSHIP', 'aurora-commerce' ), 'is_outline' => 'yes' ),
					array( 'text' => esc_html__( 'MODERN DESIGN', 'aurora-commerce' ), 'is_outline' => '' ),
					array( 'text' => esc_html__( 'LIGHTNING FAST', 'aurora-commerce' ), 'is_outline' => 'yes' ),
				),
				'title_field' => '{{{ text }}}',
			)
		);

		$this->add_control(
			'separator',
			array(
				'label'       => esc_html__( 'Separator Symbol', 'aurora-commerce' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '✦',
				'description' => esc_html__( 'Leave empty for no separator (e.g. ✦, •, /, —).', 'aurora-commerce' ),
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'   => esc_html__( 'Scroll Direction', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => array(
					'left'  => esc_html__( 'Right to Left (Standard)', 'aurora-commerce' ),
					'right' => esc_html__( 'Left to Right (Reverse)', 'aurora-commerce' ),
				),
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'     => esc_html__( 'Duration / Speed (seconds)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 6, 'max' => 60 ) ),
				'default'   => array( 'size' => 22 ),
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-track' => 'animation-duration: {{SIZE}}s;',
				),
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'        => esc_html__( 'Pause on Hover', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'tilt_angle',
			array(
				'label'     => esc_html__( 'Ribbon Tilt Angle (deg)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => -10, 'max' => 10 ) ),
				'default'   => array( 'size' => 0 ),
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-wrap' => 'transform: rotate({{SIZE}}deg);',
				),
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB: Strip Container
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_strip',
			array(
				'label' => esc_html__( 'Marquee Strip', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'strip_bg',
			array(
				'label'     => esc_html__( 'Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0f172a',
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'strip_padding',
			array(
				'label'      => esc_html__( 'Padding', 'aurora-commerce' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'default'    => array( 'top' => '18', 'right' => '0', 'bottom' => '18', 'left' => '0', 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-marquee-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'strip_border_color',
			array(
				'label'     => esc_html__( 'Top & Bottom Border Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-wrap' => 'border-top: 1px solid {{VALUE}}; border-bottom: 1px solid {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'     => esc_html__( 'Space Between Items (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 8, 'max' => 120 ) ),
				'default'   => array( 'size' => 36, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-group' => 'gap: {{SIZE}}{{UNIT}}; padding-inline-end: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB: Text & Separator
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text & Separator', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} .ac-marquee-item',
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-item, {{WRAPPER}} .ac-marquee-item a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'text_hover_color',
			array(
				'label'     => esc_html__( 'Text Hover Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-item:hover, {{WRAPPER}} .ac-marquee-item a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'outline_stroke_color',
			array(
				'label'     => esc_html__( 'Outline Text Stroke Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-item.is-outline, {{WRAPPER}} .ac-marquee-item.is-outline a' => '-webkit-text-stroke-color: {{VALUE}}; color: transparent;',
				),
			)
		);

		$this->add_control(
			'outline_stroke_width',
			array(
				'label'     => esc_html__( 'Outline Stroke Width (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 1, 'max' => 4 ) ),
				'default'   => array( 'size' => 1.5, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-item.is-outline, {{WRAPPER}} .ac-marquee-item.is-outline a' => '-webkit-text-stroke-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'sep_color',
			array(
				'label'     => esc_html__( 'Separator Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#f59e0b',
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-sep' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'sep_size',
			array(
				'label'     => esc_html__( 'Separator Size (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 10, 'max' => 64 ) ),
				'default'   => array( 'size' => 20, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-marquee-sep' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? $settings['items'] : array();

		if ( empty( $items ) ) {
			return;
		}

		$sep       = isset( $settings['separator'] ) ? (string) $settings['separator'] : '';
		$direction = ( isset( $settings['direction'] ) && 'right' === $settings['direction'] ) ? 'right' : 'left';
		$pause     = ( isset( $settings['pause_on_hover'] ) && 'yes' === $settings['pause_on_hover'] );

		$classes = array(
			'ac-marquee-wrap',
			'ac-marquee-dir-' . $direction,
		);
		if ( $pause ) {
			$classes[] = 'ac-marquee-pause';
		}

		ob_start();
		foreach ( $items as $item ) {
			$text       = isset( $item['text'] ) ? (string) $item['text'] : '';
			$is_outline = ( isset( $item['is_outline'] ) && 'yes' === $item['is_outline'] );
			$url        = ! empty( $item['link']['url'] ) ? $item['link']['url'] : '';
			if ( '' === trim( $text ) ) {
				continue;
			}
			$item_class = 'ac-marquee-item' . ( $is_outline ? ' is-outline' : '' );
			echo '<span class="' . esc_attr( $item_class ) . '">';
			if ( $url ) {
				$target = ! empty( $item['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				echo '<a href="' . esc_url( $url ) . '"' . $target . '>' . esc_html( $text ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				echo esc_html( $text );
			}
			echo '</span>';
			if ( '' !== trim( $sep ) ) {
				echo '<span class="ac-marquee-sep" aria-hidden="true">' . esc_html( $sep ) . '</span>';
			}
		}
		$group_html = (string) ob_get_clean();
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" aria-label="<?php esc_attr_e( 'Scrolling marquee', 'aurora-commerce' ); ?>">
			<div class="ac-marquee-track">
				<div class="ac-marquee-group"><?php echo $group_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<div class="ac-marquee-group" aria-hidden="true"><?php echo $group_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>
		</div>
		<?php
	}
}
