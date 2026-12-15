<?php
/**
 * Elementor Widget: Aurora Content Accordion.
 *
 * Clean, modern Content Accordion (Title + Rich WYSIWYG Text) with full Elementor Free
 * Content & Style controls, smooth open/close, Plus/Minus or Chevron icons, and optional FAQ Schema.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Content_Accordion extends Widget_Base {

	public function get_name() {
		return 'aurora_content_accordion';
	}

	public function get_title() {
		return esc_html__( 'Aurora Content Accordion', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		/* =====================================================================
		 * CONTENT TAB: Accordion Items & Behavior
		 * ===================================================================== */
		$this->start_controls_section(
			'section_accordion_items',
			array(
				'label' => esc_html__( 'Accordion Items', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'aurora-commerce' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Accordion Title', 'aurora-commerce' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'content',
			array(
				'label'   => esc_html__( 'Content', 'aurora-commerce' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Add your detailed answer or content here. Supports rich text, lists, and links.', 'aurora-commerce' ),
			)
		);

		$repeater->add_control(
			'default_open',
			array(
				'label'        => esc_html__( 'Open by Default', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Items', 'aurora-commerce' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'title'        => esc_html__( 'How does Aurora Commerce improve website speed?', 'aurora-commerce' ),
						'content'      => esc_html__( 'Aurora Commerce uses pure PHP, Vanilla JavaScript, and modular CSS so only the features you enable are loaded.', 'aurora-commerce' ),
						'default_open' => 'yes',
					),
					array(
						'title'        => esc_html__( 'Can I customize every color and font in Elementor Free?', 'aurora-commerce' ),
						'content'      => esc_html__( 'Yes! Every Aurora widget includes full Elementor Style Tab controls for typography, colors, backgrounds, borders, and spacing.', 'aurora-commerce' ),
						'default_open' => '',
					),
				),
				'title_field' => '{{{ title }}}',
			)
		);

		$this->add_control(
			'allow_multiple',
			array(
				'label'        => esc_html__( 'Allow Multiple Items Open', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'icon_style',
			array(
				'label'   => esc_html__( 'Toggle Icon Style', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'plus',
				'options' => array(
					'plus'    => esc_html__( 'Plus / Minus (+ / −)', 'aurora-commerce' ),
					'chevron' => esc_html__( 'Chevron Arrow (⌄)', 'aurora-commerce' ),
				),
			)
		);

		$this->add_control(
			'faq_schema',
			array(
				'label'        => esc_html__( 'Output Google FAQ Schema (SEO)', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB 1: Accordion Cards
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_items',
			array(
				'label' => esc_html__( 'Accordion Items', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'     => esc_html__( 'Space Between Items (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'   => array( 'size' => 12, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-accordion' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'item_radius',
			array(
				'label'     => esc_html__( 'Border Radius (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
				'default'   => array( 'size' => 10, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-item' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'item_bg',
			array(
				'label'     => esc_html__( 'Item Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-item' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'item_active_border',
			array(
				'label'     => esc_html__( 'Active Item Border Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-item.is-open' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'item_border',
				'selector' => '{{WRAPPER}} .ac-acc-item',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'item_shadow',
				'selector' => '{{WRAPPER}} .ac-acc-item',
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB 2: Title & Icon
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_title',
			array(
				'label' => esc_html__( 'Title & Toggle Icon', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .ac-acc-trigger',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0f172a',
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-trigger' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_active_color',
			array(
				'label'     => esc_html__( 'Active Title Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1d4ed8',
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-item.is-open .ac-acc-trigger' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_bg',
			array(
				'label'     => esc_html__( 'Title Bar Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-trigger' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_active_bg',
			array(
				'label'     => esc_html__( 'Active Title Bar Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-item.is-open .ac-acc-trigger' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'title_padding',
			array(
				'label'      => esc_html__( 'Title Padding', 'aurora-commerce' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-acc-trigger' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-icon' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'icon_active_color',
			array(
				'label'     => esc_html__( 'Active Icon Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-item.is-open .ac-acc-icon' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB 3: Content Body
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_content',
			array(
				'label' => esc_html__( 'Content Body', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'content_typography',
				'selector' => '{{WRAPPER}} .ac-acc-panel-inner',
			)
		);

		$this->add_control(
			'content_color',
			array(
				'label'     => esc_html__( 'Content Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#334155',
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-panel-inner' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'content_bg',
			array(
				'label'     => esc_html__( 'Content Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-acc-panel' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_padding',
			array(
				'label'      => esc_html__( 'Content Padding', 'aurora-commerce' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-acc-panel-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

		$allow_multiple = ( isset( $settings['allow_multiple'] ) && 'yes' === $settings['allow_multiple'] ) ? '1' : '0';
		$icon_style     = ( isset( $settings['icon_style'] ) && 'chevron' === $settings['icon_style'] ) ? 'chevron' : 'plus';
		$uid            = 'ac-acc-' . esc_attr( $this->get_id() );
		$schema_entries = array();
		?>
		<div class="ac-accordion ac-acc-icon-<?php echo esc_attr( $icon_style ); ?>" data-ac-accordion="1" data-allow-multiple="<?php echo esc_attr( $allow_multiple ); ?>">
			<?php foreach ( $items as $index => $item ) : ?>
				<?php
				$title   = isset( $item['title'] ) ? (string) $item['title'] : '';
				$content = isset( $item['content'] ) ? (string) $item['content'] : '';
				$is_open = ( isset( $item['default_open'] ) && 'yes' === $item['default_open'] );
				$pid     = $uid . '-panel-' . $index;

				if ( $title && $content ) {
					$schema_entries[] = array(
						'@type'          => 'Question',
						'name'           => wp_strip_all_tags( $title ),
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => wp_strip_all_tags( $content ),
						),
					);
				}
				?>
				<div class="ac-acc-item <?php echo $is_open ? 'is-open' : ''; ?>">
					<button
						type="button"
						class="ac-acc-trigger"
						aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $pid ); ?>"
					>
						<span class="ac-acc-title-text"><?php echo esc_html( $title ); ?></span>
						<span class="ac-acc-icon" aria-hidden="true"></span>
					</button>
					<div id="<?php echo esc_attr( $pid ); ?>" class="ac-acc-panel" <?php echo $is_open ? '' : 'hidden'; ?>>
						<div class="ac-acc-panel-inner">
							<?php echo wp_kses_post( $content ); ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		if ( isset( $settings['faq_schema'] ) && 'yes' === $settings['faq_schema'] && ! empty( $schema_entries ) ) {
			$schema = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $schema_entries,
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
		}
	}
}
