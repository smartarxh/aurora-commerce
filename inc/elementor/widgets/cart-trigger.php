<?php
/**
 * Elementor Widget: Aurora Cart Trigger.
 *
 * Opens the built-in Ajax Side Cart Drawer on click and displays live count.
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
		return esc_html__( 'Aurora Cart Trigger', 'aurora-commerce' );
	}

	public function get_icon() {
		return 'eicon-cart';
	}

	public function get_categories() {
		return array( 'aurora-commerce' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_cart',
			array( 'label' => esc_html__( 'Cart Button', 'aurora-commerce' ) )
		);

		$this->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label (Optional)', 'aurora-commerce' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Cart', 'aurora-commerce' ),
			)
		);

		$this->add_control(
			'click_action',
			array(
				'label'   => esc_html__( 'Click Action', 'aurora-commerce' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'checkout',
				'options' => array(
					'checkout' => esc_html__( 'Go Directly to Checkout', 'aurora-commerce' ),
					'drawer'   => esc_html__( 'Open Side Cart Drawer', 'aurora-commerce' ),
					'cart'     => esc_html__( 'Go to Cart Page', 'aurora-commerce' ),
				),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Text & Icon Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-cart-trigger' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'aurora-commerce' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ac-el-cart-trigger' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings     = $this->get_settings_for_display();
		$click_action = isset( $settings['click_action'] ) ? sanitize_key( (string) $settings['click_action'] ) : 'checkout';
		$target_url   = '';
		if ( 'checkout' === $click_action && function_exists( 'wc_get_checkout_url' ) ) {
			$target_url = wc_get_checkout_url();
		} elseif ( 'cart' === $click_action && function_exists( 'wc_get_cart_url' ) ) {
			$target_url = wc_get_cart_url();
		}
		$count = ( aurora_commerce_is_woocommerce_active() && function_exists( 'WC' ) && WC()->cart )
			? (int) WC()->cart->get_cart_contents_count()
			: 0;
		?>
		<button
			type="button"
			class="ac-el-cart-trigger ac-open-side-cart"
			data-click-action="<?php echo esc_attr( $click_action ); ?>"
			data-target-url="<?php echo esc_url( $target_url ); ?>"
			aria-label="<?php esc_attr_e( 'Open shopping cart', 'aurora-commerce' ); ?>"
			aria-controls="ac-side-cart-drawer"
		>
			<span class="ac-el-cart-icon"><?php echo aurora_commerce_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php if ( ! empty( $settings['label'] ) ) : ?>
				<span class="ac-el-cart-label"><?php echo esc_html( $settings['label'] ); ?></span>
			<?php endif; ?>
			<span class="ac-cart-trigger-count"><?php echo esc_html( (string) $count ); ?></span>
		</button>
		<?php
	}
}
