<?php
/**
 * Starter Templates Library & Automatic Elementor JSON Cleaner.
 *
 * Auto-discovers Elementor .json files in /templates/starter-kits/
 * and allows 1-click import (new page or existing page) or direct JSON upload
 * with automatic cleanup of third-party plugin widgets and shortcodes.
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Starter Templates submenu under Aurora Theme.
 *
 * @return void
 */
function aurora_commerce_register_starter_templates_menu() {
	add_submenu_page(
		'aurora-commerce-settings',
		esc_html__( 'Starter Templates', 'aurora-commerce' ),
		esc_html__( 'Starter Templates', 'aurora-commerce' ),
		'edit_pages',
		'aurora-commerce-starter-templates',
		'aurora_commerce_render_starter_templates_page'
	);
}
add_action( 'admin_menu', 'aurora_commerce_register_starter_templates_menu', 20 );

/**
 * Discover all .json starter template files in /templates/starter-kits/.
 *
 * @return array<string, array<string, mixed>>
 */
function aurora_commerce_get_starter_templates() {
	$dirs = array( AURORA_COMMERCE_DIR . '/templates/starter-kits' );
	if ( function_exists( 'get_stylesheet_directory' ) && get_stylesheet_directory() !== AURORA_COMMERCE_DIR ) {
		$dirs[] = get_stylesheet_directory() . '/templates/starter-kits';
	}

	$templates = array();

	foreach ( $dirs as $dir ) {
		if ( ! is_dir( $dir ) ) {
			continue;
		}
		$files = glob( $dir . '/*.json' );
		if ( ! is_array( $files ) ) {
			continue;
		}
		foreach ( $files as $file ) {
			$slug = sanitize_file_name( basename( $file, '.json' ) );
			$raw  = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$data = json_decode( (string) $raw, true );
			if ( ! is_array( $data ) || empty( $data['content'] ) || ! is_array( $data['content'] ) ) {
				continue;
			}
			$templates[ $slug ] = array(
				'slug'   => $slug,
				'file'   => $file,
				'title'  => ! empty( $data['title'] ) ? (string) $data['title'] : ucwords( str_replace( array( '-', '_' ), ' ', $slug ) ),
				'type'   => ! empty( $data['type'] ) ? (string) $data['type'] : 'page',
				'data'   => $data,
			);
		}
	}

	return $templates;
}

/**
 * Recursively clean Elementor elements so templates import cleanly without paid plugins.
 *
 * - Converts [contact-form-7 ...] shortcodes to [aurora_contact_form]
 * - Maps common Ultimate Addons / HFE / Elementor Pro widgets to native Elementor Free or Aurora widgets
 * - Removes unsupported third-party plugin widgets gracefully
 *
 * @param array<int, mixed>    $elements Elementor element nodes.
 * @param array<string, mixed> $report   Cleaning report passed by reference.
 * @return array<int, mixed>
 */
function aurora_commerce_clean_elementor_elements( $elements, &$report = array() ) {
	if ( ! is_array( $elements ) ) {
		return array();
	}

	if ( ! isset( $report['converted'] ) ) {
		$report['converted'] = array();
	}
	if ( ! isset( $report['removed'] ) ) {
		$report['removed'] = array();
	}
	if ( ! isset( $report['shortcodes_replaced'] ) ) {
		$report['shortcodes_replaced'] = 0;
	}

	$widget_map = array(
		'uael-heading'            => 'heading',
		'uael-fancy-heading'      => 'heading',
		'uael-dual-color-heading' => 'heading',
		'uael-buttons'            => 'button',
		'uael-marketing-button'   => 'button',
		'uael-infobox'            => 'icon-box',
		'uael-nav-menu'           => 'aurora_nav_menu',
		'hfe-nav-menu'            => 'aurora_nav_menu',
		'nav-menu'                => 'aurora_nav_menu',
		'hfe-site-logo'           => 'aurora_site_logo',
		'theme-site-logo'         => 'aurora_site_logo',
		'hfe-cart'                => 'aurora_cart_trigger',
		'woocommerce-menu-cart'   => 'aurora_cart_trigger',
		'uael-woo-products'       => 'aurora_product_grid',
		'woocommerce-products'    => 'aurora_product_grid',
	);

	$form_widgets = array( 'uael-cf7-styler', 'uael-wpf-styler', 'uael-gf-styler', 'form' );
	$third_party_prefixes = array( 'uael-', 'hfe-', 'eael-', 'pp-', 'jet-', 'happy-' );

	$cleaned = array();

	foreach ( $elements as $node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}

		// Process child elements recursively.
		if ( isset( $node['elements'] ) && is_array( $node['elements'] ) ) {
			$node['elements'] = aurora_commerce_clean_elementor_elements( $node['elements'], $report );
		}

		if ( isset( $node['elType'] ) && 'widget' === $node['elType'] && ! empty( $node['widgetType'] ) ) {
			$wtype = (string) $node['widgetType'];

			// 0. Strip inline style="..." from heading titles to prevent ModSecurity 403 on Elementor Update.
			if ( 'heading' === $wtype && ! empty( $node['settings']['title'] ) && is_string( $node['settings']['title'] ) ) {
				$node['settings']['title'] = preg_replace( '/\s+style="[^"]*"/i', '', $node['settings']['title'] );
			}

			// 1. Replace Contact Form 7 shortcodes inside shortcode widgets.
			if ( 'shortcode' === $wtype && ! empty( $node['settings']['shortcode'] ) && is_string( $node['settings']['shortcode'] ) ) {
				if ( preg_match( '/\[contact-form-7[^\]]*\]/i', $node['settings']['shortcode'] ) ) {
					$node['settings']['shortcode'] = preg_replace( '/\[contact-form-7[^\]]*\]/i', '[aurora_contact_form]', $node['settings']['shortcode'] );
					$report['shortcodes_replaced']++;
				}
			}

			// 2. Convert third-party form widgets to built-in [aurora_contact_form] shortcode.
			if ( in_array( $wtype, $form_widgets, true ) ) {
				$node['widgetType'] = 'shortcode';
				$node['settings']   = array( 'shortcode' => '[aurora_contact_form]' );
				$report['converted'][] = $wtype . ' -> shortcode ([aurora_contact_form])';
			} elseif ( isset( $widget_map[ $wtype ] ) ) {
				// 3. Map known Ultimate Addons / HFE / Pro widgets to native Elementor Free / Aurora widgets.
				$target             = $widget_map[ $wtype ];
				$node['widgetType'] = $target;
				$report['converted'][] = $wtype . ' -> ' . $target;
			} else {
				// 4. Strip unknown third-party plugin widgets so import never breaks.
				$is_third_party = false;
				foreach ( $third_party_prefixes as $prefix ) {
					if ( 0 === strpos( $wtype, $prefix ) ) {
						$is_third_party = true;
						break;
					}
				}
				if ( $is_third_party ) {
					$report['removed'][] = $wtype;
					continue;
				}
			}
		}

		$cleaned[] = $node;
	}

	return $cleaned;
}

/**
 * Apply a cleaned Elementor JSON template to a new or existing page.
 *
 * @param array<string, mixed> $template_data Decoded Elementor JSON array.
 * @param int                  $target_page_id Existing page ID or 0 to create a new page.
 * @param string               $custom_title   Optional title for new page.
 * @return int|WP_Error Page ID on success.
 */
function aurora_commerce_apply_elementor_template( $template_data, $target_page_id = 0, $custom_title = '' ) {
	if ( empty( $template_data['content'] ) || ! is_array( $template_data['content'] ) ) {
		return new WP_Error( 'invalid_template', __( 'Invalid Elementor template JSON: missing content array.', 'aurora-commerce' ) );
	}

	$report          = array();
	$cleaned_content = aurora_commerce_clean_elementor_elements( $template_data['content'], $report );
	$encoded_data    = wp_json_encode( $cleaned_content );

	if ( ! $encoded_data ) {
		return new WP_Error( 'encode_failed', __( 'Could not encode cleaned Elementor data.', 'aurora-commerce' ) );
	}

	if ( $target_page_id > 0 ) {
		$page = get_post( $target_page_id );
		if ( ! $page || ! current_user_can( 'edit_post', $target_page_id ) ) {
			return new WP_Error( 'unauthorized', __( 'Cannot edit the selected page.', 'aurora-commerce' ) );
		}
		$page_id = $target_page_id;
	} else {
		$title = $custom_title ? $custom_title : ( ! empty( $template_data['title'] ) ? (string) $template_data['title'] : __( 'Aurora Starter Page', 'aurora-commerce' ) );
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => sanitize_text_field( $title ),
				'post_content' => '',
			)
		);
		if ( is_wp_error( $page_id ) || ! $page_id ) {
			return new WP_Error( 'insert_failed', __( 'Could not create new page.', 'aurora-commerce' ) );
		}
	}

	update_post_meta( $page_id, '_elementor_data', wp_slash( $encoded_data ) );
	update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $page_id, '_wp_page_template', 'templates/template-full-width.php' );

	// Clear Elementor CSS cache for this post if Elementor is active.
	if ( aurora_commerce_is_elementor_active() && class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	return (int) $page_id;
}

/**
 * Handle Starter Template import & direct JSON upload actions.
 *
 * @return void
 */
function aurora_commerce_handle_starter_template_actions() {
	if ( ! is_admin() || ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	// 1. Import from /templates/starter-kits/ folder.
	if ( isset( $_POST['ac_import_starter_kit'] ) && check_admin_referer( 'aurora_commerce_import_kit', 'aurora_commerce_kit_nonce' ) ) {
		$slug      = isset( $_POST['ac_kit_slug'] ) ? sanitize_file_name( wp_unslash( $_POST['ac_kit_slug'] ) ) : '';
		$target_id = isset( $_POST['ac_target_page_id'] ) ? absint( $_POST['ac_target_page_id'] ) : 0;
		$kits      = aurora_commerce_get_starter_templates();

		if ( ! isset( $kits[ $slug ] ) ) {
			add_settings_error( 'aurora_starter_kits', 'kit_missing', __( 'Starter template not found.', 'aurora-commerce' ), 'error' );
			return;
		}

		$result = aurora_commerce_apply_elementor_template( $kits[ $slug ]['data'], $target_id, $kits[ $slug ]['title'] );
		if ( is_wp_error( $result ) ) {
			add_settings_error( 'aurora_starter_kits', 'kit_error', $result->get_error_message(), 'error' );
			return;
		}

		$edit_url = aurora_commerce_is_elementor_active()
			? admin_url( 'post.php?post=' . $result . '&action=elementor' )
			: admin_url( 'post.php?post=' . $result . '&action=edit' );

		wp_safe_redirect( $edit_url );
		exit;
	}

	// 2. Upload & Clean custom Elementor .json file.
	if ( isset( $_POST['ac_upload_json_kit'] ) && check_admin_referer( 'aurora_commerce_upload_kit', 'aurora_commerce_upload_kit_nonce' ) ) {
		if ( empty( $_FILES['ac_json_file']['tmp_name'] ) || ! is_uploaded_file( $_FILES['ac_json_file']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			add_settings_error( 'aurora_starter_kits', 'no_file', __( 'Please select an Elementor .json template file.', 'aurora-commerce' ), 'error' );
			return;
		}

		$raw  = file_get_contents( $_FILES['ac_json_file']['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$data = json_decode( (string) $raw, true );

		if ( ! is_array( $data ) || empty( $data['content'] ) ) {
			add_settings_error( 'aurora_starter_kits', 'bad_json', __( 'Invalid Elementor JSON file.', 'aurora-commerce' ), 'error' );
			return;
		}

		$target_id = isset( $_POST['ac_upload_target_page_id'] ) ? absint( $_POST['ac_upload_target_page_id'] ) : 0;
		$result    = aurora_commerce_apply_elementor_template( $data, $target_id );

		if ( is_wp_error( $result ) ) {
			add_settings_error( 'aurora_starter_kits', 'upload_error', $result->get_error_message(), 'error' );
			return;
		}

		$edit_url = aurora_commerce_is_elementor_active()
			? admin_url( 'post.php?post=' . $result . '&action=elementor' )
			: admin_url( 'post.php?post=' . $result . '&action=edit' );

		wp_safe_redirect( $edit_url );
		exit;
	}
}
add_action( 'admin_init', 'aurora_commerce_handle_starter_template_actions' );

/**
 * Render the Aurora Theme -> Starter Templates admin page.
 *
 * @return void
 */
function aurora_commerce_render_starter_templates_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$kits  = aurora_commerce_get_starter_templates();
	$pages = get_pages( array( 'post_status' => array( 'publish', 'draft' ) ) );
	?>
	<div class="wrap ac-admin-wrap">
		<div class="ac-admin-header">
			<div>
				<h1><?php esc_html_e( 'Aurora Starter Templates (Elementor Free Ready)', 'aurora-commerce' ); ?></h1>
				<p><?php esc_html_e( 'Drop any Elementor .json template into aurora-commerce/templates/starter-kits/ or upload one below. Third-party widgets & Contact Form 7 shortcodes are automatically cleaned on import.', 'aurora-commerce' ); ?></p>
			</div>
		</div>

		<?php settings_errors( 'aurora_starter_kits' ); ?>

		<div class="ac-settings-card" style="margin-bottom: 20px;">
			<h2><?php esc_html_e( 'Upload & Auto-Clean Elementor .json Template', 'aurora-commerce' ); ?></h2>
			<form method="post" enctype="multipart/form-data">
				<?php wp_nonce_field( 'aurora_commerce_upload_kit', 'aurora_commerce_upload_kit_nonce' ); ?>
				<p>
					<input type="file" name="ac_json_file" accept=".json,application/json" required>
					<select name="ac_upload_target_page_id">
						<option value="0"><?php esc_html_e( '— Create New Page —', 'aurora-commerce' ); ?></option>
						<?php foreach ( $pages as $p ) : ?>
							<option value="<?php echo esc_attr( (string) $p->ID ); ?>">
								<?php echo esc_html( sprintf( __( 'Apply to: %s', 'aurora-commerce' ), $p->post_title ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<button type="submit" name="ac_upload_json_kit" class="button button-primary">
						<?php esc_html_e( 'Clean & Import Template', 'aurora-commerce' ); ?>
					</button>
				</p>
			</form>
		</div>

		<div class="ac-settings-card">
			<h2><?php esc_html_e( 'Bundled Starter Templates (/templates/starter-kits/)', 'aurora-commerce' ); ?></h2>

			<?php if ( empty( $kits ) ) : ?>
				<p><?php esc_html_e( 'No .json starter templates found in /templates/starter-kits/ yet.', 'aurora-commerce' ); ?></p>
			<?php else : ?>
				<div class="ac-tools-grid">
					<?php foreach ( $kits as $kit ) : ?>
						<div class="ac-tool-box">
							<h3 style="margin-top:0;"><?php echo esc_html( $kit['title'] ); ?></h3>
							<p class="description">
								<?php echo esc_html( sprintf( __( 'File: %s.json | Type: %s', 'aurora-commerce' ), $kit['slug'], $kit['type'] ) ); ?>
							</p>
							<form method="post">
								<?php wp_nonce_field( 'aurora_commerce_import_kit', 'aurora_commerce_kit_nonce' ); ?>
								<input type="hidden" name="ac_kit_slug" value="<?php echo esc_attr( $kit['slug'] ); ?>">
								<p>
									<select name="ac_target_page_id" class="widefat">
										<option value="0"><?php esc_html_e( 'Create New Page', 'aurora-commerce' ); ?></option>
										<?php foreach ( $pages as $p ) : ?>
											<option value="<?php echo esc_attr( (string) $p->ID ); ?>">
												<?php echo esc_html( sprintf( __( 'Apply to: %s', 'aurora-commerce' ), $p->post_title ) ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</p>
								<button type="submit" name="ac_import_starter_kit" class="button button-primary">
									<?php esc_html_e( 'Import & Open in Elementor', 'aurora-commerce' ); ?>
								</button>
							</form>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
