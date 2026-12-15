<?php
/**
 * Elementor Widget: Aurora Cart Trigger & Header Icons.
 *
 * Clean ecommerce header icon bar featuring a Cart icon with overlaid count badge,
 * optional Account/User and Heart/Wishlist icons, and unified Style Tab controls.
 *
 * @package Aurora_Commerce
 */

namespace Aurora_Commerce\Elementor;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Widget_Cart_Trigger extends Widget_Base {

	public function get_name() {
		return 'aurora_cart_trigger';
	}

	public function get_title() {
		return esc_html__( 'Aurora Cart & Header Icons', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-cart';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		// Content Tab: Header Icons & Behavior.
		$this->start_controls_section(
			'section_cart',
			array( 'label' => esc_html__( 'Header Icons', 'aurora-commerce' ) )
		);

		$this->add_control(
			'click_action',
			array(
				'label'   => esc_html__( 'Cart Click Action', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'drawer',
				'options' => array(
					'drawer'   => esc_html__( 'Open Side Cart Drawer', 'aurora-commerce' ),
					'checkout' => esc_html__( 'Go Directly to Checkout', 'aurora-commerce' ),
					'cart'     => esc_html__( 'Go to Cart Page', 'aurora-commerce' ),
				),
			)
		);

		$this->add_control(
			'hide_zero_badge',
			array(
				'label'        => esc_html__( 'Hide Badge When Empty', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'aurora-commerce' ),
				'label_off'    => esc_html__( 'No', 'aurora-commerce' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'show_user_icon',
			array(
				'label'        => esc_html__( 'Show User / Account Icon', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'aurora-commerce' ),
				'label_off'    => esc_html__( 'Hide', 'aurora-commerce' ),
				'return_value' => 'yes',
				'default'      => '',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'user_url',
			array(
				'label'       => esc_html__( 'Account Link (Optional)', 'aurora-commerce' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => esc_html__( 'Leave empty for WooCommerce My Account', 'aurora-commerce' ),
				'condition'   => array(
					'show_user_icon' => 'yes',
				),
			)
		);

		$this->add_control(
			'show_wishlist_icon',
			array(
				'label'        => esc_html__( 'Show Heart / Wishlist Icon', 'aurora-commerce' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'aurora-commerce' ),
				'label_off'    => esc_html__( 'Hide', 'aurora-commerce' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'wishlist_url',
			array(
				'label'       => esc_html__( 'Wishlist Page Link', 'aurora-commerce' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => home_url( '/wishlist/' ),
				'condition'   => array(
					'show_wishlist_icon' => 'yes',
				),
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
				'default'   => 'flex-end',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .ac-el-header-icons' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// Style Tab: Unified Icons Design (applies to Cart, User & Wishlist together).
		$this->start_controls_section(
			'section_icon_style',
			array(
				'label' => esc_html__( 'Icons Style (Unified)', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'shape',
			array(
				'label'   => esc_html__( 'Icon Shape', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'icon-only',
				'options' => array(
					'icon-only' => esc_html__( 'Icon Only (Normal)', 'aurora-commerce' ),
					'circle'    => esc_html__( 'Circle', 'aurora-commerce' ),
					'rounded'   => esc_html__( 'Rounded Square', 'aurora-commerce' ),
					'square'    => esc_html__( 'Square', 'aurora-commerce' ),
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 14,
						'max' => 48,
					),
				),
				'default'    => array(
					'size' => 22,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-el-icon-btn svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'box_size',
			array(
				'label'      => esc_html__( 'Container Box Size', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 28,
						'max' => 80,
					),
				),
				'default'    => array(
					'size' => 42,
					'unit' => 'px',
				),
				'condition'  => array(
					'shape!' => 'icon-only',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-el-icon-btn' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'custom_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
				),
				'default'    => array(
					'size' => 10,
					'unit' => 'px',
				),
				'condition'  => array(
					'shape' => 'rounded',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-el-icon-btn' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'icon_gap',
			array(
				'label'      => esc_html__( 'Spacing Between Icons', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 4,
						'max' => 40,
					),
				),
				'default'    => array(
					'size' => 14,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-el-header-icons' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'icon_style_tabs' );

		$this->start_controls_tab(
			'icon_tab_normal',
			array( 'label' => esc_html__( 'Normal', 'aurora-commerce' ) )
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-icon-btn'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .ac-el-icon-btn svg' => 'stroke: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-icon-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'border_width',
			array(
				'label'      => esc_html__( 'Border Width', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 5,
					),
				),
				'condition'  => array(
					'shape!' => 'icon-only',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-el-icon-btn' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
				),
			)
		);

		$this->add_control(
			'border_color',
			array(
				'label'     => esc_html__( 'Border Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => array(
					'shape!' => 'icon-only',
				),
				'selectors' => array(
					'{{WRAPPER}} .ac-el-icon-btn' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'icon_tab_hover',
			array( 'label' => esc_html__( 'Hover', 'aurora-commerce' ) )
		);

		$this->add_control(
			'icon_hover_color',
			array(
				'label'     => esc_html__( 'Icon Hover Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-icon-btn:hover'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .ac-el-icon-btn:hover svg' => 'stroke: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'bg_hover_color',
			array(
				'label'     => esc_html__( 'Background Hover Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-icon-btn:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'border_hover_color',
			array(
				'label'     => esc_html__( 'Border Hover Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => array(
					'shape!' => 'icon-only',
				),
				'selectors' => array(
					'{{WRAPPER}} .ac-el-icon-btn:hover' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		// Style Tab: Overlaid Cart Count Badge.
		$this->start_controls_section(
			'section_badge_style',
			array(
				'label' => esc_html__( 'Cart Count Badge', 'aurora-commerce' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'badge_bg_color',
			array(
				'label'     => esc_html__( 'Badge Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-cart-trigger-count, {{WRAPPER}} .ac-wishlist-trigger-count' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'badge_text_color',
			array(
				'label'     => esc_html__( 'Badge Text Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-cart-trigger-count, {{WRAPPER}} .ac-wishlist-trigger-count' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'badge_size',
			array(
				'label'      => esc_html__( 'Badge Size', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 14,
						'max' => 28,
					),
				),
				'default'    => array(
					'size' => 18,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-cart-trigger-count, {{WRAPPER}} .ac-wishlist-trigger-count' => 'min-width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; font-size: calc({{SIZE}}{{UNIT}} * 0.61);',
				),
			)
		);

		$this->add_control(
			'badge_offset_top',
			array(
				'label'      => esc_html__( 'Badge Vertical Offset (Top)', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => -16,
						'max' => 12,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-cart-trigger-count, {{WRAPPER}} .ac-wishlist-trigger-count' => 'top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'badge_offset_right',
			array(
				'label'      => esc_html__( 'Badge Horizontal Offset (Right)', 'aurora-commerce' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => -16,
						'max' => 12,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ac-cart-trigger-count, {{WRAPPER}} .ac-wishlist-trigger-count' => 'right: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings     = $this->get_settings_for_display();
		$click_action = ! empty( $settings['click_action'] ) ? sanitize_key( (string) $settings['click_action'] ) : 'drawer';
		$shape        = ! empty( $settings['shape'] ) ? sanitize_key( (string) $settings['shape'] ) : 'icon-only';
		if ( ! in_array( $shape, array( 'icon-only', 'circle', 'rounded', 'square' ), true ) ) {
			$shape = 'icon-only';
		}

		$checkout_url = ( function_exists( 'wc_get_checkout_url' ) && wc_get_checkout_url() ) ? wc_get_checkout_url() : home_url( '/checkout/' );
		$cart_url     = ( function_exists( 'wc_get_cart_url' ) && wc_get_cart_url() ) ? wc_get_cart_url() : home_url( '/cart/' );

		$target_url = '';
		if ( 'checkout' === $click_action ) {
			$target_url = $checkout_url;
		} elseif ( 'cart' === $click_action ) {
			$target_url = $cart_url;
		}

		$count = ( aurora_commerce_is_woocommerce_active() && function_exists( 'WC' ) && WC()->cart )
			? (int) WC()->cart->get_cart_contents_count()
			: 0;

		if ( 'drawer' === $click_action && ! aurora_commerce_is_side_cart_enabled() ) {
			$click_action = 'checkout';
			$target_url   = $checkout_url;
		}

		$wrap_classes = array(
			'ac-el-header-icons',
			'ac-el-shape-' . $shape,
		);
		if ( isset( $settings['hide_zero_badge'] ) && 'yes' === $settings['hide_zero_badge'] ) {
			$wrap_classes[] = 'ac-hide-zero-badge';
		}

		$show_user     = isset( $settings['show_user_icon'] ) && 'yes' === $settings['show_user_icon'];
		$show_wishlist = isset( $settings['show_wishlist_icon'] ) && 'yes' === $settings['show_wishlist_icon'];
		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrap_classes ) ); ?>">
			<?php
			if ( $show_user ) :
				$default_account_url = ( function_exists( 'wc_get_page_permalink' ) && wc_get_page_permalink( 'myaccount' ) )
					? wc_get_page_permalink( 'myaccount' )
					: wp_login_url();
				$user_href           = ! empty( $settings['user_url']['url'] ) ? $settings['user_url']['url'] : $default_account_url;
				$user_target         = ! empty( $settings['user_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				?>
				<a
					href="<?php echo esc_url( $user_href ); ?>"
					class="ac-el-icon-btn ac-el-user-btn"
					aria-label="<?php esc_attr_e( 'My Account', 'aurora-commerce' ); ?>"
					<?php echo $user_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<span class="ac-el-btn-icon"><?php echo aurora_commerce_get_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a>
			<?php endif; ?>

			<?php
			if ( $show_wishlist ) :
				$default_wishlist_url = function_exists( 'aurora_commerce_get_wishlist_url' ) ? aurora_commerce_get_wishlist_url() : home_url( '/wishlist/' );
				$wishlist_href        = ! empty( $settings['wishlist_url']['url'] ) ? $settings['wishlist_url']['url'] : $default_wishlist_url;
				$wishlist_target      = ! empty( $settings['wishlist_url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				$wl_count             = function_exists( 'aurora_commerce_get_wishlist_ids' ) ? count( aurora_commerce_get_wishlist_ids() ) : 0;
				?>
				<a
					href="<?php echo esc_url( $wishlist_href ); ?>"
					class="ac-el-icon-btn ac-el-wishlist-btn"
					aria-label="<?php esc_attr_e( 'Wishlist', 'aurora-commerce' ); ?>"
					<?php echo $wishlist_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<span class="ac-el-btn-icon"><?php echo aurora_commerce_get_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="ac-wishlist-trigger-count" data-count="<?php echo esc_attr( (string) $wl_count ); ?>"><?php echo esc_html( (string) $wl_count ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( in_array( $click_action, array( 'checkout', 'cart' ), true ) && $target_url ) : ?>
				<a
					href="<?php echo esc_url( $target_url ); ?>"
					class="ac-el-icon-btn ac-el-cart-trigger ac-open-side-cart"
					data-click-action="<?php echo esc_attr( $click_action ); ?>"
					data-target-url="<?php echo esc_url( $target_url ); ?>"
					data-checkout-url="<?php echo esc_url( $checkout_url ); ?>"
					aria-label="<?php esc_attr_e( 'Go to checkout', 'aurora-commerce' ); ?>"
				>
					<span class="ac-el-btn-icon ac-el-cart-icon"><?php echo aurora_commerce_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="ac-cart-trigger-count" data-count="<?php echo esc_attr( (string) $count ); ?>"><?php echo esc_html( (string) $count ); ?></span>
				</a>
			<?php else : ?>
				<button
					type="button"
					class="ac-el-icon-btn ac-el-cart-trigger ac-open-side-cart"
					data-click-action="<?php echo esc_attr( $click_action ); ?>"
					data-target-url="<?php echo esc_url( $target_url ); ?>"
					data-checkout-url="<?php echo esc_url( $checkout_url ); ?>"
					aria-label="<?php esc_attr_e( 'Open shopping cart', 'aurora-commerce' ); ?>"
					aria-controls="ac-side-cart-drawer"
				>
					<span class="ac-el-btn-icon ac-el-cart-icon"><?php echo aurora_commerce_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="ac-cart-trigger-count" data-count="<?php echo esc_attr( (string) $count ); ?>"><?php echo esc_html( (string) $count ); ?></span>
				</button>
			<?php endif; ?>
		</div>
		<?php
	}
}
