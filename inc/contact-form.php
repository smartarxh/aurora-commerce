<?php
/**
 * Lightweight Built-in Contact Form Shortcode: [aurora_contact_form]
 *
 * Replaces Contact Form 7 / WPForms for simple contact forms with zero bloat.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the [aurora_contact_form] shortcode.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function aurora_commerce_contact_form_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'to'      => '',
			'subject' => __( 'New Website Inquiry', 'aurora-commerce' ),
			'button'  => __( 'Send Message', 'aurora-commerce' ),
		),
		$atts,
		'aurora_contact_form'
	);

	$form_id = 'ac-cf-' . wp_unique_id();

	ob_start();
	?>
	<form
		id="<?php echo esc_attr( $form_id ); ?>"
		class="ac-contact-form"
		method="post"
		action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
		data-ac-contact-form="1"
	>
		<input type="hidden" name="action" value="aurora_commerce_contact_submit">
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'aurora_commerce_contact_nonce' ) ); ?>">
		<input type="hidden" name="ac_subject" value="<?php echo esc_attr( sanitize_text_field( (string) $atts['subject'] ) ); ?>">
		<?php if ( ! empty( $atts['to'] ) && is_email( $atts['to'] ) ) : ?>
			<input type="hidden" name="ac_to" value="<?php echo esc_attr( sanitize_email( (string) $atts['to'] ) ); ?>">
		<?php endif; ?>

		<!-- Honeypot anti-spam field -->
		<div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
			<label for="<?php echo esc_attr( $form_id ); ?>-hp"><?php esc_html_e( 'Leave this field empty', 'aurora-commerce' ); ?></label>
			<input type="text" id="<?php echo esc_attr( $form_id ); ?>-hp" name="ac_website" tabindex="-1" autocomplete="off">
		</div>

		<div class="ac-cf-field">
			<label for="<?php echo esc_attr( $form_id ); ?>-name"><?php esc_html_e( 'Name', 'aurora-commerce' ); ?> *</label>
			<input type="text" id="<?php echo esc_attr( $form_id ); ?>-name" name="ac_name" required>
		</div>

		<div class="ac-cf-field">
			<label for="<?php echo esc_attr( $form_id ); ?>-email"><?php esc_html_e( 'Email', 'aurora-commerce' ); ?> *</label>
			<input type="email" id="<?php echo esc_attr( $form_id ); ?>-email" name="ac_email" required>
		</div>

		<div class="ac-cf-field">
			<label for="<?php echo esc_attr( $form_id ); ?>-message"><?php esc_html_e( 'Message', 'aurora-commerce' ); ?> *</label>
			<textarea id="<?php echo esc_attr( $form_id ); ?>-message" name="ac_message" rows="4" required></textarea>
		</div>

		<div class="ac-cf-status" role="status" aria-live="polite" hidden></div>

		<button type="submit" class="ac-btn ac-btn-primary ac-cf-submit">
			<?php echo esc_html( (string) $atts['button'] ); ?>
		</button>
	</form>
	<script>
	(function(){
		var f=document.getElementById('<?php echo esc_js( $form_id ); ?>');
		if(!f||f.dataset.bound)return;
		f.dataset.bound='1';
		f.addEventListener('submit',function(e){
			e.preventDefault();
			var st=f.querySelector('.ac-cf-status'),btn=f.querySelector('.ac-cf-submit');
			btn.disabled=true;
			fetch(f.action,{method:'POST',credentials:'same-origin',body:new FormData(f)})
				.then(function(r){return r.json();})
				.then(function(j){
					btn.disabled=false;
					st.hidden=false;
					st.className='ac-cf-status '+(j&&j.success?'is-success':'is-error');
					st.textContent=(j&&j.data&&j.data.message)||'Something went wrong.';
					if(j&&j.success)f.reset();
				})
				.catch(function(){
					btn.disabled=false;
					st.hidden=false;
					st.className='ac-cf-status is-error';
					st.textContent='Unable to send message. Please try again.';
				});
		});
	})();
	</script>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'aurora_contact_form', 'aurora_commerce_contact_form_shortcode' );

/**
 * Handle Ajax submission for [aurora_contact_form].
 *
 * @return void
 */
function aurora_commerce_handle_contact_submit() {
	check_ajax_referer( 'aurora_commerce_contact_nonce', 'nonce' );

	// Honeypot check.
	if ( ! empty( $_POST['ac_website'] ) ) {
		wp_send_json_success( array( 'message' => esc_html__( 'Thank you! Your message has been sent.', 'aurora-commerce' ) ) );
	}

	$name    = isset( $_POST['ac_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ac_name'] ) ) : '';
	$email   = isset( $_POST['ac_email'] ) ? sanitize_email( wp_unslash( $_POST['ac_email'] ) ) : '';
	$message = isset( $_POST['ac_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ac_message'] ) ) : '';
	$subject = isset( $_POST['ac_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['ac_subject'] ) ) : __( 'New Website Inquiry', 'aurora-commerce' );

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Please fill in all required fields with a valid email.', 'aurora-commerce' ) ), 400 );
	}

	$to = get_option( 'admin_email' );
	if ( ! empty( $_POST['ac_to'] ) && is_email( wp_unslash( $_POST['ac_to'] ) ) ) {
		$to = sanitize_email( wp_unslash( $_POST['ac_to'] ) );
	}

	$body    = sprintf( "Name: %s\nEmail: %s\n\nMessage:\n%s", $name, $email, $message );
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = wp_mail( $to, $subject, $body, $headers );
	if ( ! $sent ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Could not send email. Please check your server mail settings.', 'aurora-commerce' ) ), 500 );
	}

	wp_send_json_success( array( 'message' => esc_html__( 'Thank you! Your message has been sent.', 'aurora-commerce' ) ) );
}
add_action( 'wp_ajax_aurora_commerce_contact_submit', 'aurora_commerce_handle_contact_submit' );
add_action( 'wp_ajax_nopriv_aurora_commerce_contact_submit', 'aurora_commerce_handle_contact_submit' );
