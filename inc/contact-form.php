<?php
/**
 * Built-in Contact Form Manager (CF7-style Forms + Mail Settings).
 *
 * Shortcodes:
 * - [aurora_form id="123"]  (renders a form created under Aurora Theme -> Forms)
 * - [aurora_contact_form]   (renders default Name/Email/Message form for backward compatibility)
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the aurora_form custom post type under Aurora Theme menu.
 *
 * @return void
 */
function aurora_commerce_register_form_post_type() {
	$labels = array(
		'name'               => esc_html__( 'Forms', 'aurora-commerce' ),
		'singular_name'      => esc_html__( 'Form', 'aurora-commerce' ),
		'add_new'            => esc_html__( 'Add New Form', 'aurora-commerce' ),
		'add_new_item'       => esc_html__( 'Add New Form', 'aurora-commerce' ),
		'edit_item'          => esc_html__( 'Edit Form', 'aurora-commerce' ),
		'new_item'           => esc_html__( 'New Form', 'aurora-commerce' ),
		'search_items'       => esc_html__( 'Search Forms', 'aurora-commerce' ),
		'not_found'          => esc_html__( 'No forms found. Click "Add New Form" to create one.', 'aurora-commerce' ),
		'not_found_in_trash' => esc_html__( 'No forms found in Trash.', 'aurora-commerce' ),
		'menu_name'          => esc_html__( 'Forms', 'aurora-commerce' ),
	);

	register_post_type(
		'aurora_form',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'aurora-commerce-settings',
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'capability_type'     => 'page',
			'map_meta_cap'        => true,
			'supports'            => array( 'title' ),
		)
	);
}
add_action( 'init', 'aurora_commerce_register_form_post_type' );

/**
 * Return default fields for a new form.
 *
 * @return array<int, array<string, mixed>>
 */
function aurora_commerce_get_default_form_fields() {
	return array(
		array(
			'label'       => 'Name',
			'name'        => 'name',
			'type'        => 'text',
			'placeholder' => 'Your full name',
			'options'     => '',
			'required'    => 1,
		),
		array(
			'label'       => 'Email',
			'name'        => 'email',
			'type'        => 'email',
			'placeholder' => 'you@example.com',
			'options'     => '',
			'required'    => 1,
		),
		array(
			'label'       => 'Phone',
			'name'        => 'phone',
			'type'        => 'tel',
			'placeholder' => '+1 234 567 8900',
			'options'     => '',
			'required'    => 0,
		),
		array(
			'label'       => 'Message',
			'name'        => 'message',
			'type'        => 'textarea',
			'placeholder' => 'How can we help you?',
			'options'     => '',
			'required'    => 1,
		),
	);
}

/**
 * Return default mail & message settings for a new form.
 *
 * @return array<string, mixed>
 */
function aurora_commerce_get_default_form_mail_settings() {
	return array(
		'to'                 => get_option( 'admin_email' ),
		'from_name'          => get_bloginfo( 'name' ),
		'from_email'         => get_option( 'admin_email' ),
		'subject'            => 'New Inquiry from {site_title} — {name}',
		'body'               => "You received a new form submission:\n\n{all_fields}",
		'auto_reply_enabled' => 0,
		'auto_reply_subject' => 'Thank you for contacting {site_title}',
		'auto_reply_body'    => "Hi {name},\n\nThank you for reaching out. We have received your message and will reply shortly.\n\nBest regards,\n{site_title}",
		'submit_label'       => 'Send Message',
		'success_message'    => 'Thank you! Your message has been sent successfully.',
		'error_message'      => 'Unable to send message. Please check your details and try again.',
	);
}

/**
 * Register meta boxes for Form Fields, Mail Settings, and Shortcode Info.
 *
 * @return void
 */
function aurora_commerce_form_add_meta_boxes() {
	add_meta_box(
		'ac_form_fields_box',
		esc_html__( 'Form Fields Builder', 'aurora-commerce' ),
		'aurora_commerce_form_fields_metabox_html',
		'aurora_form',
		'normal',
		'high'
	);

	add_meta_box(
		'ac_form_mail_box',
		esc_html__( 'Mail & Messages Settings (CF7-Style)', 'aurora-commerce' ),
		'aurora_commerce_form_mail_metabox_html',
		'aurora_form',
		'normal',
		'default'
	);

	add_meta_box(
		'ac_form_shortcode_box',
		esc_html__( 'Form Shortcode', 'aurora-commerce' ),
		'aurora_commerce_form_shortcode_metabox_html',
		'aurora_form',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'aurora_commerce_form_add_meta_boxes' );

/**
 * Render Shortcode side metabox.
 *
 * @param WP_Post $post Current form post.
 * @return void
 */
function aurora_commerce_form_shortcode_metabox_html( $post ) {
	?>
	<p><?php esc_html_e( 'Copy and paste this shortcode into any Page, Post, Elementor Shortcode widget, or Header/Footer:', 'aurora-commerce' ); ?></p>
	<p>
		<input type="text" class="widefat code" readonly value='[aurora_form id="<?php echo esc_attr( (string) $post->ID ); ?>"]' onclick="this.select();">
	</p>
	<p class="description">
		<?php esc_html_e( 'Or use the "Aurora Contact Form" widget directly inside Elementor Free.', 'aurora-commerce' ); ?>
	</p>
	<?php
}

/**
 * Render Form Fields Builder metabox.
 *
 * @param WP_Post $post Current form post.
 * @return void
 */
function aurora_commerce_form_fields_metabox_html( $post ) {
	wp_nonce_field( 'aurora_commerce_save_form', 'aurora_commerce_form_nonce' );

	$fields = get_post_meta( $post->ID, '_ac_form_fields', true );
	if ( ! is_array( $fields ) || empty( $fields ) ) {
		$fields = aurora_commerce_get_default_form_fields();
	}

	$field_types = array(
		'text'     => __( 'Text', 'aurora-commerce' ),
		'email'    => __( 'Email', 'aurora-commerce' ),
		'tel'      => __( 'Phone', 'aurora-commerce' ),
		'number'   => __( 'Number', 'aurora-commerce' ),
		'select'   => __( 'Dropdown (Select)', 'aurora-commerce' ),
		'textarea' => __( 'Textarea (Message)', 'aurora-commerce' ),
	);
	?>
	<p class="description">
		<?php esc_html_e( 'Add, edit, or remove fields below. Use {field_name} (e.g. {name}, {email}) in your Mail Settings below.', 'aurora-commerce' ); ?>
	</p>
	<table class="widefat striped ac-form-builder-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Label', 'aurora-commerce' ); ?></th>
				<th><?php esc_html_e( 'Field Key', 'aurora-commerce' ); ?></th>
				<th><?php esc_html_e( 'Type', 'aurora-commerce' ); ?></th>
				<th><?php esc_html_e( 'Placeholder / Options (comma-separated for Select)', 'aurora-commerce' ); ?></th>
				<th style="width:70px;"><?php esc_html_e( 'Required', 'aurora-commerce' ); ?></th>
				<th style="width:70px;"><?php esc_html_e( 'Action', 'aurora-commerce' ); ?></th>
			</tr>
		</thead>
		<tbody id="ac-form-fields-rows">
			<?php foreach ( $fields as $idx => $f ) : ?>
				<tr class="ac-form-field-row">
					<td><input type="text" name="ac_fields[<?php echo esc_attr( (string) $idx ); ?>][label]" value="<?php echo esc_attr( (string) ( $f['label'] ?? '' ) ); ?>" class="widefat" required></td>
					<td><input type="text" name="ac_fields[<?php echo esc_attr( (string) $idx ); ?>][name]" value="<?php echo esc_attr( (string) ( $f['name'] ?? '' ) ); ?>" class="widefat code" placeholder="e.g. name" required></td>
					<td>
						<select name="ac_fields[<?php echo esc_attr( (string) $idx ); ?>][type]" class="widefat">
							<?php foreach ( $field_types as $t_key => $t_label ) : ?>
								<option value="<?php echo esc_attr( $t_key ); ?>" <?php selected( (string) ( $f['type'] ?? 'text' ), $t_key ); ?>><?php echo esc_html( $t_label ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
					<td>
						<input type="text" name="ac_fields[<?php echo esc_attr( (string) $idx ); ?>][placeholder]" value="<?php echo esc_attr( (string) ( $f['placeholder'] ?? '' ) ); ?>" class="widefat" placeholder="Placeholder or Option 1, Option 2">
					</td>
					<td style="text-align:center;">
						<input type="checkbox" name="ac_fields[<?php echo esc_attr( (string) $idx ); ?>][required]" value="1" <?php checked( ! empty( $f['required'] ) ); ?>>
					</td>
					<td>
						<button type="button" class="button ac-remove-field-row"><?php esc_html_e( 'Remove', 'aurora-commerce' ); ?></button>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p style="margin-top:12px;">
		<button type="button" class="button button-secondary" id="ac-add-field-row">+ <?php esc_html_e( 'Add Field', 'aurora-commerce' ); ?></button>
	</p>
	<?php
}

/**
 * Render Mail & Messages Settings metabox (CF7-style).
 *
 * @param WP_Post $post Current form post.
 * @return void
 */
function aurora_commerce_form_mail_metabox_html( $post ) {
	$saved = get_post_meta( $post->ID, '_ac_form_mail', true );
	$mail  = wp_parse_args( is_array( $saved ) ? $saved : array(), aurora_commerce_get_default_form_mail_settings() );
	?>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><label for="ac_mail_to"><?php esc_html_e( 'To (Recipient Email)', 'aurora-commerce' ); ?></label></th>
				<td>
					<input type="text" id="ac_mail_to" name="ac_mail[to]" value="<?php echo esc_attr( (string) $mail['to'] ); ?>" class="regular-text">
					<p class="description"><?php esc_html_e( 'Comma-separated emails allowed (e.g. sales@site.com, admin@site.com).', 'aurora-commerce' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_from_name"><?php esc_html_e( 'From Name', 'aurora-commerce' ); ?></label></th>
				<td><input type="text" id="ac_mail_from_name" name="ac_mail[from_name]" value="<?php echo esc_attr( (string) $mail['from_name'] ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_from_email"><?php esc_html_e( 'From Email', 'aurora-commerce' ); ?></label></th>
				<td>
					<input type="email" id="ac_mail_from_email" name="ac_mail[from_email]" value="<?php echo esc_attr( (string) $mail['from_email'] ); ?>" class="regular-text">
					<p class="description"><?php esc_html_e( 'Use an email on your site domain for best deliverability. Reply-To automatically uses the sender email field.', 'aurora-commerce' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_subject"><?php esc_html_e( 'Email Subject', 'aurora-commerce' ); ?></label></th>
				<td><input type="text" id="ac_mail_subject" name="ac_mail[subject]" value="<?php echo esc_attr( (string) $mail['subject'] ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_body"><?php esc_html_e( 'Message Body', 'aurora-commerce' ); ?></label></th>
				<td>
					<textarea id="ac_mail_body" name="ac_mail[body]" rows="6" class="large-text code"><?php echo esc_textarea( (string) $mail['body'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Use {all_fields}, {site_title}, or any field key like {name}, {email}, {phone}, {message}.', 'aurora-commerce' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Auto-Reply to Sender', 'aurora-commerce' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="ac_mail[auto_reply_enabled]" value="1" <?php checked( ! empty( $mail['auto_reply_enabled'] ) ); ?>>
						<?php esc_html_e( 'Send automatic confirmation email to the user who submits the form', 'aurora-commerce' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_ar_subject"><?php esc_html_e( 'Auto-Reply Subject', 'aurora-commerce' ); ?></label></th>
				<td><input type="text" id="ac_mail_ar_subject" name="ac_mail[auto_reply_subject]" value="<?php echo esc_attr( (string) $mail['auto_reply_subject'] ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_ar_body"><?php esc_html_e( 'Auto-Reply Message', 'aurora-commerce' ); ?></label></th>
				<td><textarea id="ac_mail_ar_body" name="ac_mail[auto_reply_body]" rows="4" class="large-text"><?php echo esc_textarea( (string) $mail['auto_reply_body'] ); ?></textarea></td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_submit_label"><?php esc_html_e( 'Submit Button Text', 'aurora-commerce' ); ?></label></th>
				<td><input type="text" id="ac_mail_submit_label" name="ac_mail[submit_label]" value="<?php echo esc_attr( (string) $mail['submit_label'] ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_success"><?php esc_html_e( 'Success Message', 'aurora-commerce' ); ?></label></th>
				<td><input type="text" id="ac_mail_success" name="ac_mail[success_message]" value="<?php echo esc_attr( (string) $mail['success_message'] ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ac_mail_error"><?php esc_html_e( 'Error Message', 'aurora-commerce' ); ?></label></th>
				<td><input type="text" id="ac_mail_error" name="ac_mail[error_message]" value="<?php echo esc_attr( (string) $mail['error_message'] ); ?>" class="large-text"></td>
			</tr>
		</tbody>
	</table>
	<?php
}

/**
 * Save Form Fields and Mail Settings meta.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function aurora_commerce_save_form_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['aurora_commerce_form_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aurora_commerce_form_nonce'] ) ), 'aurora_commerce_save_form' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Sanitize fields.
	$allowed_types = array( 'text', 'email', 'tel', 'number', 'select', 'textarea' );
	$raw_fields    = isset( $_POST['ac_fields'] ) && is_array( $_POST['ac_fields'] ) ? wp_unslash( $_POST['ac_fields'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$clean_fields  = array();

	foreach ( $raw_fields as $f ) {
		if ( ! is_array( $f ) ) {
			continue;
		}
		$label = sanitize_text_field( (string) ( $f['label'] ?? '' ) );
		$name  = sanitize_key( (string) ( $f['name'] ?? '' ) );
		if ( ! $label && ! $name ) {
			continue;
		}
		if ( ! $name ) {
			$name = sanitize_key( str_replace( ' ', '_', strtolower( $label ) ) );
		}
		$type = sanitize_key( (string) ( $f['type'] ?? 'text' ) );
		$type = in_array( $type, $allowed_types, true ) ? $type : 'text';

		$clean_fields[] = array(
			'label'       => $label ? $label : ucfirst( $name ),
			'name'        => $name,
			'type'        => $type,
			'placeholder' => sanitize_text_field( (string) ( $f['placeholder'] ?? '' ) ),
			'required'    => ! empty( $f['required'] ) ? 1 : 0,
		);
	}

	update_post_meta( $post_id, '_ac_form_fields', $clean_fields );

	// Sanitize mail settings.
	$raw_mail = isset( $_POST['ac_mail'] ) && is_array( $_POST['ac_mail'] ) ? wp_unslash( $_POST['ac_mail'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$defaults = aurora_commerce_get_default_form_mail_settings();

	$clean_mail = array(
		'to'                 => sanitize_text_field( (string) ( $raw_mail['to'] ?? $defaults['to'] ) ),
		'from_name'          => sanitize_text_field( (string) ( $raw_mail['from_name'] ?? $defaults['from_name'] ) ),
		'from_email'         => sanitize_email( (string) ( $raw_mail['from_email'] ?? $defaults['from_email'] ) ),
		'subject'            => sanitize_text_field( (string) ( $raw_mail['subject'] ?? $defaults['subject'] ) ),
		'body'               => sanitize_textarea_field( (string) ( $raw_mail['body'] ?? $defaults['body'] ) ),
		'auto_reply_enabled' => ! empty( $raw_mail['auto_reply_enabled'] ) ? 1 : 0,
		'auto_reply_subject' => sanitize_text_field( (string) ( $raw_mail['auto_reply_subject'] ?? $defaults['auto_reply_subject'] ) ),
		'auto_reply_body'    => sanitize_textarea_field( (string) ( $raw_mail['auto_reply_body'] ?? $defaults['auto_reply_body'] ) ),
		'submit_label'       => sanitize_text_field( (string) ( $raw_mail['submit_label'] ?? $defaults['submit_label'] ) ),
		'success_message'    => sanitize_text_field( (string) ( $raw_mail['success_message'] ?? $defaults['success_message'] ) ),
		'error_message'      => sanitize_text_field( (string) ( $raw_mail['error_message'] ?? $defaults['error_message'] ) ),
	);

	update_post_meta( $post_id, '_ac_form_mail', $clean_mail );
}
add_action( 'save_post_aurora_form', 'aurora_commerce_save_form_meta' );

/**
 * Add Shortcode & Recipient columns to the Forms list table.
 *
 * @param array<string, string> $columns Columns.
 * @return array<string, string>
 */
function aurora_commerce_form_admin_columns( $columns ) {
	$new = array();
	foreach ( $columns as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['ac_form_shortcode'] = esc_html__( 'Shortcode', 'aurora-commerce' );
			$new['ac_form_to']        = esc_html__( 'Recipient Email', 'aurora-commerce' );
		}
	}
	return $new;
}
add_filter( 'manage_aurora_form_posts_columns', 'aurora_commerce_form_admin_columns' );

/**
 * Render custom column content for Forms list table.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function aurora_commerce_form_admin_column_content( $column, $post_id ) {
	if ( 'ac_form_shortcode' === $column ) {
		echo '<code>[aurora_form id="' . esc_html( (string) $post_id ) . '"]</code>';
	} elseif ( 'ac_form_to' === $column ) {
		$mail = get_post_meta( $post_id, '_ac_form_mail', true );
		$to   = is_array( $mail ) && ! empty( $mail['to'] ) ? $mail['to'] : get_option( 'admin_email' );
		echo esc_html( (string) $to );
	}
}
add_action( 'manage_aurora_form_posts_custom_column', 'aurora_commerce_form_admin_column_content', 10, 2 );

/**
 * Render a form by ID (or default fields when ID is 0).
 *
 * @param int                  $form_id Form post ID.
 * @param array<string, mixed> $overrides Optional overrides (to, subject, button).
 * @return string
 */
function aurora_commerce_render_form_markup( $form_id = 0, $overrides = array() ) {
	$form_id = absint( $form_id );
	$fields  = array();
	$mail    = aurora_commerce_get_default_form_mail_settings();

	if ( $form_id > 0 ) {
		$post = get_post( $form_id );
		if ( ! $post || 'aurora_form' !== $post->post_type || 'publish' !== $post->post_status ) {
			return '';
		}
		$saved_fields = get_post_meta( $form_id, '_ac_form_fields', true );
		$saved_mail   = get_post_meta( $form_id, '_ac_form_mail', true );
		$fields       = ( is_array( $saved_fields ) && ! empty( $saved_fields ) ) ? $saved_fields : aurora_commerce_get_default_form_fields();
		$mail         = wp_parse_args( is_array( $saved_mail ) ? $saved_mail : array(), $mail );
	} else {
		$fields = array(
			array( 'label' => __( 'Name', 'aurora-commerce' ), 'name' => 'name', 'type' => 'text', 'placeholder' => '', 'required' => 1 ),
			array( 'label' => __( 'Email', 'aurora-commerce' ), 'name' => 'email', 'type' => 'email', 'placeholder' => '', 'required' => 1 ),
			array( 'label' => __( 'Message', 'aurora-commerce' ), 'name' => 'message', 'type' => 'textarea', 'placeholder' => '', 'required' => 1 ),
		);
	}

	$submit_label = ! empty( $overrides['button'] ) ? (string) $overrides['button'] : (string) $mail['submit_label'];
	$dom_id       = 'ac-cf-' . wp_unique_id();

	ob_start();
	?>
	<form
		id="<?php echo esc_attr( $dom_id ); ?>"
		class="ac-contact-form"
		method="post"
		action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
		data-ac-contact-form="1"
	>
		<input type="hidden" name="action" value="aurora_commerce_contact_submit">
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'aurora_commerce_contact_nonce' ) ); ?>">
		<input type="hidden" name="ac_form_id" value="<?php echo esc_attr( (string) $form_id ); ?>">
		<?php if ( ! empty( $overrides['subject'] ) ) : ?>
			<input type="hidden" name="ac_subject" value="<?php echo esc_attr( sanitize_text_field( (string) $overrides['subject'] ) ); ?>">
		<?php endif; ?>
		<?php if ( ! empty( $overrides['to'] ) && is_email( $overrides['to'] ) ) : ?>
			<input type="hidden" name="ac_to" value="<?php echo esc_attr( sanitize_email( (string) $overrides['to'] ) ); ?>">
		<?php endif; ?>

		<!-- Honeypot anti-spam -->
		<div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
			<label for="<?php echo esc_attr( $dom_id ); ?>-hp"><?php esc_html_e( 'Leave empty', 'aurora-commerce' ); ?></label>
			<input type="text" id="<?php echo esc_attr( $dom_id ); ?>-hp" name="ac_website" tabindex="-1" autocomplete="off">
		</div>

		<?php foreach ( $fields as $f ) : ?>
			<?php
			$fname = sanitize_key( (string) ( $f['name'] ?? 'field' ) );
			$ftype = sanitize_key( (string) ( $f['type'] ?? 'text' ) );
			$flab  = (string) ( $f['label'] ?? ucfirst( $fname ) );
			$fph   = (string) ( $f['placeholder'] ?? '' );
			$freq  = ! empty( $f['required'] );
			$fid   = $dom_id . '-' . $fname;
			?>
			<div class="ac-cf-field">
				<label for="<?php echo esc_attr( $fid ); ?>">
					<?php echo esc_html( $flab ); ?><?php echo $freq ? ' <span aria-hidden="true">*</span>' : ''; ?>
				</label>
				<?php if ( 'textarea' === $ftype ) : ?>
					<textarea
						id="<?php echo esc_attr( $fid ); ?>"
						name="ac_field[<?php echo esc_attr( $fname ); ?>]"
						rows="4"
						placeholder="<?php echo esc_attr( $fph ); ?>"
						<?php echo $freq ? 'required' : ''; ?>
					></textarea>
				<?php elseif ( 'select' === $ftype ) : ?>
					<?php $opts = array_filter( array_map( 'trim', explode( ',', $fph ) ) ); ?>
					<select
						id="<?php echo esc_attr( $fid ); ?>"
						name="ac_field[<?php echo esc_attr( $fname ); ?>]"
						<?php echo $freq ? 'required' : ''; ?>
					>
						<option value=""><?php esc_html_e( '— Select —', 'aurora-commerce' ); ?></option>
						<?php foreach ( $opts as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input
						type="<?php echo esc_attr( $ftype ); ?>"
						id="<?php echo esc_attr( $fid ); ?>"
						name="ac_field[<?php echo esc_attr( $fname ); ?>]"
						placeholder="<?php echo esc_attr( $fph ); ?>"
						<?php echo $freq ? 'required' : ''; ?>
					>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<div class="ac-cf-status" role="status" aria-live="polite" hidden></div>

		<button type="submit" class="ac-btn ac-btn-primary ac-cf-submit">
			<?php echo esc_html( $submit_label ? $submit_label : __( 'Send Message', 'aurora-commerce' ) ); ?>
		</button>
	</form>
	<script>
	(function(){
		var f=document.getElementById('<?php echo esc_js( $dom_id ); ?>');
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

/**
 * Shortcode: [aurora_form id="123"]
 *
 * @param array<string, mixed> $atts Attributes.
 * @return string
 */
function aurora_commerce_form_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'id' => 0 ), $atts, 'aurora_form' );
	return aurora_commerce_render_form_markup( absint( $atts['id'] ) );
}
add_shortcode( 'aurora_form', 'aurora_commerce_form_shortcode' );

/**
 * Shortcode: [aurora_contact_form] (default quick contact form).
 *
 * @param array<string, mixed> $atts Attributes.
 * @return string
 */
function aurora_commerce_contact_form_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'      => 0,
			'to'      => '',
			'subject' => '',
			'button'  => '',
		),
		$atts,
		'aurora_contact_form'
	);

	return aurora_commerce_render_form_markup( absint( $atts['id'] ), $atts );
}
add_shortcode( 'aurora_contact_form', 'aurora_commerce_contact_form_shortcode' );

/**
 * Handle Ajax submission for both [aurora_form] and [aurora_contact_form].
 *
 * @return void
 */
function aurora_commerce_handle_contact_submit() {
	check_ajax_referer( 'aurora_commerce_contact_nonce', 'nonce' );

	$form_id = isset( $_POST['ac_form_id'] ) ? absint( $_POST['ac_form_id'] ) : 0;
	$mail    = aurora_commerce_get_default_form_mail_settings();
	$fields  = array(
		array( 'label' => 'Name', 'name' => 'name', 'type' => 'text', 'required' => 1 ),
		array( 'label' => 'Email', 'name' => 'email', 'type' => 'email', 'required' => 1 ),
		array( 'label' => 'Message', 'name' => 'message', 'type' => 'textarea', 'required' => 1 ),
	);

	if ( $form_id > 0 ) {
		$saved_fields = get_post_meta( $form_id, '_ac_form_fields', true );
		$saved_mail   = get_post_meta( $form_id, '_ac_form_mail', true );
		if ( is_array( $saved_fields ) && ! empty( $saved_fields ) ) {
			$fields = $saved_fields;
		}
		if ( is_array( $saved_mail ) ) {
			$mail = wp_parse_args( $saved_mail, $mail );
		}
	}

	// Honeypot check.
	if ( ! empty( $_POST['ac_website'] ) ) {
		wp_send_json_success( array( 'message' => (string) $mail['success_message'] ) );
	}

	$submitted    = isset( $_POST['ac_field'] ) && is_array( $_POST['ac_field'] ) ? wp_unslash( $_POST['ac_field'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$clean_values = array();
	$all_lines    = array();
	$sender_email = '';
	$sender_name  = '';

	foreach ( $fields as $f ) {
		$fname = sanitize_key( (string) ( $f['name'] ?? '' ) );
		$ftype = sanitize_key( (string) ( $f['type'] ?? 'text' ) );
		$flab  = (string) ( $f['label'] ?? ucfirst( $fname ) );
		$freq  = ! empty( $f['required'] );
		$raw   = isset( $submitted[ $fname ] ) ? (string) $submitted[ $fname ] : '';

		if ( 'email' === $ftype ) {
			$val = sanitize_email( $raw );
			if ( $freq && ! is_email( $val ) ) {
				wp_send_json_error( array( 'message' => sprintf( __( 'Please enter a valid %s.', 'aurora-commerce' ), $flab ) ), 400 );
			}
			if ( ! $sender_email && is_email( $val ) ) {
				$sender_email = $val;
			}
		} elseif ( 'textarea' === $ftype ) {
			$val = sanitize_textarea_field( $raw );
		} else {
			$val = sanitize_text_field( $raw );
		}

		if ( $freq && '' === trim( $val ) ) {
			wp_send_json_error( array( 'message' => sprintf( __( '%s is required.', 'aurora-commerce' ), $flab ) ), 400 );
		}

		if ( ! $sender_name && 'name' === $fname ) {
			$sender_name = $val;
		}

		$clean_values[ '{' . $fname . '}' ] = $val;
		$all_lines[]                        = $flab . ': ' . $val;
	}

	$clean_values['{all_fields}'] = implode( "\n", $all_lines );
	$clean_values['{site_title}'] = get_bloginfo( 'name' );

	// Resolve recipient emails.
	$to_raw = ! empty( $_POST['ac_to'] ) ? sanitize_text_field( wp_unslash( $_POST['ac_to'] ) ) : (string) $mail['to'];
	$to_arr = array_filter( array_map( 'sanitize_email', array_map( 'trim', explode( ',', $to_raw ) ) ), 'is_email' );
	if ( empty( $to_arr ) ) {
		$to_arr = array( get_option( 'admin_email' ) );
	}

	$subject_tpl = ! empty( $_POST['ac_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['ac_subject'] ) ) : (string) $mail['subject'];
	$subject     = strtr( $subject_tpl, $clean_values );
	$body        = strtr( (string) $mail['body'], $clean_values );

	$headers = array();
	if ( ! empty( $mail['from_email'] ) && is_email( $mail['from_email'] ) ) {
		$from_name = ! empty( $mail['from_name'] ) ? $mail['from_name'] : get_bloginfo( 'name' );
		$headers[] = 'From: ' . $from_name . ' <' . $mail['from_email'] . '>';
	}
	if ( $sender_email ) {
		$headers[] = 'Reply-To: ' . ( $sender_name ? $sender_name . ' <' . $sender_email . '>' : $sender_email );
	}

	$sent = wp_mail( $to_arr, $subject, $body, $headers );
	if ( ! $sent ) {
		wp_send_json_error( array( 'message' => (string) $mail['error_message'] ), 500 );
	}

	// Optional Auto-Reply to sender.
	if ( ! empty( $mail['auto_reply_enabled'] ) && $sender_email ) {
		$ar_subject = strtr( (string) $mail['auto_reply_subject'], $clean_values );
		$ar_body    = strtr( (string) $mail['auto_reply_body'], $clean_values );
		wp_mail( $sender_email, $ar_subject, $ar_body, $headers );
	}

	wp_send_json_success( array( 'message' => (string) $mail['success_message'] ) );
}
add_action( 'wp_ajax_aurora_commerce_contact_submit', 'aurora_commerce_handle_contact_submit' );
add_action( 'wp_ajax_nopriv_aurora_commerce_contact_submit', 'aurora_commerce_handle_contact_submit' );
