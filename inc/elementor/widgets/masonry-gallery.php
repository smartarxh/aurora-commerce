<?php
/**
 * Elementor Widget: Aurora Masonry Gallery (with Built-in Lightbox).
 *
 * Full Content & Style controls inside Elementor Free.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Masonry_Gallery extends Widget_Base {

	public function get_name() {
		return 'aurora_masonry_gallery';
	}

	public function get_title() {
		return esc_html__( 'Aurora Masonry Gallery', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-gallery-masonry';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		/* =====================================================================
		 * CONTENT TAB
		 * ===================================================================== */
		$this->start_controls_section(
			'section_gallery',
			array(
				'label' => esc_html__( 'Gallery Images & Layout', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'gallery',
			array(
				'label'   => esc_html__( 'Add Images', 'aurora-commerce' ),
				'type'    => Controls_Manager::GALLERY,
				'default' => array(),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'aurora-commerce' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				),
				'selectors'      => array(
					'{{WRAPPER}} .ac-masonry-grid' => 'column-count: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'image_size',
			array(
				'label'   => esc_html__( 'Image Resolution', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => array(
					'medium'       => esc_html__( 'Medium', 'aurora-commerce' ),
					'medium_large' => esc_html__( 'Medium Large', 'aurora-commerce' ),
					'large'        => esc_html__( 'Large', 'aurora-commerce' ),
					'full'         => esc_html__( 'Full Size', 'aurora-commerce' ),
				),
			)
		);

		$this->add_control(
			'caption_mode',
			array(
				'label'   => esc_html__( 'Caption Display', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'hover',
				'options' => array(
					'none'  => esc_html__( 'None', 'aurora-commerce' ),
					'below' => esc_html__( 'Below Image', 'aurora-commerce' ),
					'hover' => esc_html__( 'Hover Overlay', 'aurora-commerce' ),
				),
			)
		);

		$this->add_control(
			'link_action',
			array(
				'label'   => esc_html__( 'Click Action', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'lightbox',
				'options' => array(
					'lightbox' => esc_html__( 'Open Lightbox Popup', 'aurora-commerce' ),
					'file'     => esc_html__( 'Open Image File', 'aurora-commerce' ),
					'none'     => esc_html__( 'None', 'aurora-commerce' ),
				),
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB: Images & Grid
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_images',
			array(
				'label' => esc_html__( 'Images & Spacing', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'     => esc_html__( 'Gap / Spacing (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 48 ) ),
				'default'   => array( 'size' => 16, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-masonry-grid' => 'column-gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ac-masonry-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'border_radius',
			array(
				'label'     => esc_html__( 'Border Radius (px)', 'aurora-commerce' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'   => array( 'size' => 12, 'unit' => 'px' ),
				'selectors' => array(
					'{{WRAPPER}} .ac-masonry-item' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'hover_effect',
			array(
				'label'   => esc_html__( 'Hover Effect', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'zoom',
				'options' => array(
					'none'     => esc_html__( 'None', 'aurora-commerce' ),
					'zoom'     => esc_html__( 'Smooth Zoom In', 'aurora-commerce' ),
					'lift'     => esc_html__( 'Card Lift', 'aurora-commerce' ),
					'brighten' => esc_html__( 'Brighten', 'aurora-commerce' ),
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'item_border',
				'selector' => '{{WRAPPER}} .ac-masonry-item',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'item_shadow',
				'selector' => '{{WRAPPER}} .ac-masonry-item',
			)
		);

		$this->end_controls_section();

		/* =====================================================================
		 * STYLE TAB: Overlay & Caption
		 * ===================================================================== */
		$this->start_controls_section(
			'section_style_caption',
			array(
				'label' => esc_html__( 'Overlay & Caption', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_typography',
				'selector' => '{{WRAPPER}} .ac-masonry-caption',
			)
		);

		$this->add_control(
			'caption_color',
			array(
				'label'     => esc_html__( 'Caption Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-masonry-caption' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'caption_bg',
			array(
				'label'     => esc_html__( 'Caption / Overlay Background', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-masonry-caption' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'caption_padding',
			array(
				'label'      => esc_html__( 'Caption Padding', 'aurora-commerce' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ac-masonry-caption' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$images   = ! empty( $settings['gallery'] ) && is_array( $settings['gallery'] ) ? $settings['gallery'] : array();

		if ( empty( $images ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="ac-masonry-placeholder">' . esc_html__( 'Select images in the left panel to build your Aurora Masonry Gallery.', 'aurora-commerce' ) . '</div>';
			}
			return;
		}

		$size         = sanitize_key( (string) ( $settings['image_size'] ?? 'large' ) );
		$caption_mode = sanitize_key( (string) ( $settings['caption_mode'] ?? 'hover' ) );
		$link_action  = sanitize_key( (string) ( $settings['link_action'] ?? 'lightbox' ) );
		$hover_effect = sanitize_key( (string) ( $settings['hover_effect'] ?? 'zoom' ) );
		$gallery_uid  = 'ac-gal-' . esc_attr( $this->get_id() );
		?>
		<div class="ac-masonry-grid ac-masonry-hover-<?php echo esc_attr( $hover_effect ); ?> ac-masonry-cap-<?php echo esc_attr( $caption_mode ); ?>" data-gallery-id="<?php echo esc_attr( $gallery_uid ); ?>">
			<?php foreach ( $images as $img ) : ?>
				<?php
				$img_id   = isset( $img['id'] ) ? absint( $img['id'] ) : 0;
				$full_url = $img_id ? wp_get_attachment_image_url( $img_id, 'full' ) : ( $img['url'] ?? '' );
				if ( ! $full_url ) {
					continue;
				}
				$caption = $img_id ? wp_get_attachment_caption( $img_id ) : '';
				$alt     = $img_id ? get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : '';
				$alt     = $alt ? $alt : $caption;
				?>
				<figure class="ac-masonry-item">
					<?php if ( 'none' !== $link_action ) : ?>
						<a
							href="<?php echo esc_url( $full_url ); ?>"
							class="ac-masonry-link <?php echo ( 'lightbox' === $link_action ) ? 'ac-lightbox-trigger' : ''; ?>"
							<?php echo ( 'lightbox' === $link_action ) ? 'data-ac-lightbox="' . esc_attr( $gallery_uid ) . '" data-ac-caption="' . esc_attr( (string) $caption ) . '"' : 'target="_blank" rel="noopener"'; ?>
						>
					<?php endif; ?>

					<?php
					if ( $img_id ) {
						echo wp_get_attachment_image( $img_id, $size, false, array( 'class' => 'ac-masonry-img', 'loading' => 'lazy' ) );
					} else {
						echo '<img class="ac-masonry-img" src="' . esc_url( $full_url ) . '" alt="' . esc_attr( (string) $alt ) . '" loading="lazy">';
					}
					?>

					<?php if ( 'none' !== $caption_mode && $caption ) : ?>
						<figcaption class="ac-masonry-caption"><?php echo esc_html( $caption ); ?></figcaption>
					<?php endif; ?>

					<?php if ( 'none' !== $link_action ) : ?>
						</a>
					<?php endif; ?>
				</figure>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
