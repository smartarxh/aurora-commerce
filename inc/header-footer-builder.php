<?php
/**
 * Built-in Header & Footer Builder (Native + Optional Elementor Free Support).
 *
 * @package Aurora_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Header & Footer Template custom post type.
 *
 * @return void
 */
function aurora_commerce_register_hf_post_type() {
	$labels = array(
		'name'               => esc_html__( 'Headers & Footers', 'aurora-commerce' ),
		'singular_name'      => esc_html__( 'Header / Footer Layout', 'aurora-commerce' ),
		'add_new'            => esc_html__( 'Add New Layout', 'aurora-commerce' ),
		'add_new_item'       => esc_html__( 'Add New Header / Footer', 'aurora-commerce' ),
		'edit_item'          => esc_html__( 'Edit Header / Footer', 'aurora-commerce' ),
		'new_item'           => esc_html__( 'New Header / Footer', 'aurora-commerce' ),
		'view_item'          => esc_html__( 'View Layout', 'aurora-commerce' ),
		'search_items'       => esc_html__( 'Search Layouts', 'aurora-commerce' ),
		'not_found'          => esc_html__( 'No header or footer layouts found.', 'aurora-commerce' ),
		'not_found_in_trash' => esc_html__( 'No layouts found in Trash.', 'aurora-commerce' ),
		'menu_name'          => esc_html__( 'Header & Footer', 'aurora-commerce' ),
	);

	$args = array(
		'labels'              => $labels,
		'public'              => true,
		'publicly_queryable'  => is_user_logged_in(),
		'show_ui'             => true,
		'show_in_menu'        => 'aurora-commerce-settings',
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'has_archive'         => false,
		'rewrite'             => false,
		'capability_type'     => 'page',
		'map_meta_cap'        => true,
		'supports'            => array( 'title', 'editor', 'revisions', 'elementor' ),
	);

	register_post_type( 'aurora_hf_template', $args );
}
add_action( 'init', 'aurora_commerce_register_hf_post_type' );

/**
 * Ensure Elementor Free recognizes aurora_hf_template when Elementor is active.
 *
 * @return void
 */
function aurora_commerce_hf_elementor_support() {
	if ( aurora_commerce_is_elementor_active() ) {
		add_post_type_support( 'aurora_hf_template', 'elementor' );
	}
}
add_action( 'elementor/init', 'aurora_commerce_hf_elementor_support' );

/**
 * Register meta boxes for Header/Footer layout settings and per-page overrides.
 *
 * @return void
 */
function aurora_commerce_hf_add_meta_boxes() {
	add_meta_box(
		'ac_hf_settings_box',
		esc_html__( 'Header & Footer Layout Settings', 'aurora-commerce' ),
		'aurora_commerce_hf_settings_metabox_html',
		'aurora_hf_template',
		'side',
		'high'
	);

	$override_post_types = get_post_types( array( 'public' => true ), 'names' );
	unset( $override_post_types['aurora_hf_template'], $override_post_types['attachment'] );

	foreach ( $override_post_types as $post_type ) {
		add_meta_box(
			'ac_page_hf_override_box',
			esc_html__( 'Aurora Header & Footer Override', 'aurora-commerce' ),
			'aurora_commerce_page_override_metabox_html',
			$post_type,
			'side',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'aurora_commerce_hf_add_meta_boxes' );

/**
 * Render the Header/Footer template settings metabox.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function aurora_commerce_hf_settings_metabox_html( $post ) {
	wp_nonce_field( 'aurora_commerce_hf_save_meta', 'aurora_commerce_hf_nonce' );

	$type       = get_post_meta( $post->ID, '_ac_hf_type', true ) ?: 'header';
	$enabled    = get_post_meta( $post->ID, '_ac_hf_enabled', true );
	$enabled    = ( '' === $enabled ) ? '1' : $enabled;
	$is_default = get_post_meta( $post->ID, '_ac_hf_is_default', true ) ?: '0';
	$condition  = get_post_meta( $post->ID, '_ac_hf_condition', true ) ?: 'entire_site';
	$target_ids = get_post_meta( $post->ID, '_ac_hf_target_ids', true ) ?: '';
	$sticky     = get_post_meta( $post->ID, '_ac_hf_sticky', true ) ?: '0';
	$bg_color   = get_post_meta( $post->ID, '_ac_hf_bg_color', true ) ?: '';
	$text_color = get_post_meta( $post->ID, '_ac_hf_text_color', true ) ?: '';
	?>
	<div class="ac-metabox-fields">
		<p>
			<label for="ac_hf_type"><strong><?php esc_html_e( 'Layout Type', 'aurora-commerce' ); ?></strong></label><br>
			<select name="ac_hf_type" id="ac_hf_type" class="widefat">
				<option value="header" <?php selected( $type, 'header' ); ?>><?php esc_html_e( 'Header', 'aurora-commerce' ); ?></option>
				<option value="footer" <?php selected( $type, 'footer' ); ?>><?php esc_html_e( 'Footer', 'aurora-commerce' ); ?></option>
				<option value="section" <?php selected( $type, 'section' ); ?>><?php esc_html_e( 'Reusable Section (Shortcode)', 'aurora-commerce' ); ?></option>
			</select>
		</p>

		<p>
			<label>
				<input type="checkbox" name="ac_hf_enabled" value="1" <?php checked( $enabled, '1' ); ?>>
				<strong><?php esc_html_e( 'Enable this layout', 'aurora-commerce' ); ?></strong>
			</label>
		</p>

		<p>
			<label>
				<input type="checkbox" name="ac_hf_is_default" value="1" <?php checked( $is_default, '1' ); ?>>
				<?php esc_html_e( 'Set as default for its type', 'aurora-commerce' ); ?>
			</label>
		</p>

		<p>
			<label for="ac_hf_condition"><strong><?php esc_html_e( 'Display Condition', 'aurora-commerce' ); ?></strong></label><br>
			<select name="ac_hf_condition" id="ac_hf_condition" class="widefat">
				<option value="entire_site" <?php selected( $condition, 'entire_site' ); ?>><?php esc_html_e( 'Entire Website', 'aurora-commerce' ); ?></option>
				<option value="front_page" <?php selected( $condition, 'front_page' ); ?>><?php esc_html_e( 'Front Page Only', 'aurora-commerce' ); ?></option>
				<option value="blog_archive" <?php selected( $condition, 'blog_archive' ); ?>><?php esc_html_e( 'Blog & Archives', 'aurora-commerce' ); ?></option>
				<option value="single_post" <?php selected( $condition, 'single_post' ); ?>><?php esc_html_e( 'Single Posts', 'aurora-commerce' ); ?></option>
				<option value="pages" <?php selected( $condition, 'pages' ); ?>><?php esc_html_e( 'All Pages', 'aurora-commerce' ); ?></option>
				<option value="woocommerce_shop" <?php selected( $condition, 'woocommerce_shop' ); ?>><?php esc_html_e( 'WooCommerce Shop & Archives', 'aurora-commerce' ); ?></option>
				<option value="woocommerce_product" <?php selected( $condition, 'woocommerce_product' ); ?>><?php esc_html_e( 'WooCommerce Single Products', 'aurora-commerce' ); ?></option>
				<option value="specific_pages" <?php selected( $condition, 'specific_pages' ); ?>><?php esc_html_e( 'Specific Page / Post IDs', 'aurora-commerce' ); ?></option>
			</select>
		</p>

		<p>
			<label for="ac_hf_target_ids"><strong><?php esc_html_e( 'Target IDs (comma-separated)', 'aurora-commerce' ); ?></strong></label><br>
			<input type="text" name="ac_hf_target_ids" id="ac_hf_target_ids" class="widefat" value="<?php echo esc_attr( $target_ids ); ?>" placeholder="e.g. 12, 45">
			<span class="description"><?php esc_html_e( 'Used when Display Condition is "Specific Page / Post IDs".', 'aurora-commerce' ); ?></span>
		</p>

		<p>
			<label>
				<input type="checkbox" name="ac_hf_sticky" value="1" <?php checked( $sticky, '1' ); ?>>
				<?php esc_html_e( 'Sticky Header (if Header)', 'aurora-commerce' ); ?>
			</label>
		</p>

		<p>
			<label for="ac_hf_bg_color"><strong><?php esc_html_e( 'Background Color (Optional)', 'aurora-commerce' ); ?></strong></label><br>
			<input type="text" name="ac_hf_bg_color" id="ac_hf_bg_color" class="ac-color-picker" value="<?php echo esc_attr( $bg_color ); ?>">
		</p>

		<p>
			<label for="ac_hf_text_color"><strong><?php esc_html_e( 'Text Color (Optional)', 'aurora-commerce' ); ?></strong></label><br>
			<input type="text" name="ac_hf_text_color" id="ac_hf_text_color" class="ac-color-picker" value="<?php echo esc_attr( $text_color ); ?>">
		</p>

		<?php if ( aurora_commerce_is_elementor_active() ) : ?>
			<p class="description">
				<?php esc_html_e( 'Elementor is active: you may edit this layout with the Block Editor or click "Edit with Elementor".', 'aurora-commerce' ); ?>
			</p>
		<?php else : ?>
			<p class="description">
				<?php esc_html_e( 'Build this layout using the native WordPress Block Editor. If you install Elementor later, it is also supported.', 'aurora-commerce' ); ?>
			</p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render the per-page Header & Footer override metabox.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function aurora_commerce_page_override_metabox_html( $post ) {
	wp_nonce_field( 'aurora_commerce_page_hf_save_meta', 'aurora_commerce_page_hf_nonce' );

	$header_override = get_post_meta( $post->ID, '_ac_page_header_id', true ) ?: 'default';
	$footer_override = get_post_meta( $post->ID, '_ac_page_footer_id', true ) ?: 'default';
	$hide_title      = get_post_meta( $post->ID, '_ac_hide_page_title', true ) ?: '0';
	$trans_header    = get_post_meta( $post->ID, '_ac_page_transparent_header', true );
	$trans_header    = ( '' === $trans_header ) ? 'default' : $trans_header;

	$headers = aurora_commerce_get_hf_templates_by_type( 'header', false );
	$footers = aurora_commerce_get_hf_templates_by_type( 'footer', false );
	?>
	<p>
		<label for="ac_page_header_id"><strong><?php esc_html_e( 'Header Layout', 'aurora-commerce' ); ?></strong></label><br>
		<select name="ac_page_header_id" id="ac_page_header_id" class="widefat">
			<option value="default" <?php selected( $header_override, 'default' ); ?>><?php esc_html_e( 'Use Display Condition / Default', 'aurora-commerce' ); ?></option>
			<option value="disabled" <?php selected( $header_override, 'disabled' ); ?>><?php esc_html_e( 'Disable Header on this page', 'aurora-commerce' ); ?></option>
			<?php foreach ( $headers as $tpl ) : ?>
				<option value="<?php echo esc_attr( (string) $tpl->ID ); ?>" <?php selected( (string) $header_override, (string) $tpl->ID ); ?>>
					<?php echo esc_html( $tpl->post_title ? $tpl->post_title : sprintf( '#%d', $tpl->ID ) ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>

	<p>
		<label for="ac_page_footer_id"><strong><?php esc_html_e( 'Footer Layout', 'aurora-commerce' ); ?></strong></label><br>
		<select name="ac_page_footer_id" id="ac_page_footer_id" class="widefat">
			<option value="default" <?php selected( $footer_override, 'default' ); ?>><?php esc_html_e( 'Use Display Condition / Default', 'aurora-commerce' ); ?></option>
			<option value="disabled" <?php selected( $footer_override, 'disabled' ); ?>><?php esc_html_e( 'Disable Footer on this page', 'aurora-commerce' ); ?></option>
			<?php foreach ( $footers as $tpl ) : ?>
				<option value="<?php echo esc_attr( (string) $tpl->ID ); ?>" <?php selected( (string) $footer_override, (string) $tpl->ID ); ?>>
					<?php echo esc_html( $tpl->post_title ? $tpl->post_title : sprintf( '#%d', $tpl->ID ) ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>

	<p>
		<label for="ac_page_transparent_header"><strong><?php esc_html_e( 'Transparent Header', 'aurora-commerce' ); ?></strong></label><br>
		<select name="ac_page_transparent_header" id="ac_page_transparent_header" class="widefat">
			<option value="default" <?php selected( $trans_header, 'default' ); ?>><?php esc_html_e( 'Use Theme Setting', 'aurora-commerce' ); ?></option>
			<option value="1" <?php selected( $trans_header, '1' ); ?>><?php esc_html_e( 'Enable on this page', 'aurora-commerce' ); ?></option>
			<option value="0" <?php selected( $trans_header, '0' ); ?>><?php esc_html_e( 'Disable on this page', 'aurora-commerce' ); ?></option>
		</select>
	</p>

	<p>
		<label>
			<input type="checkbox" name="ac_hide_page_title" value="1" <?php checked( $hide_title, '1' ); ?>>
			<?php esc_html_e( 'Hide default page title', 'aurora-commerce' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Save Header/Footer template meta and per-page override meta.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function aurora_commerce_save_hf_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	// Save Header/Footer template settings.
	if ( isset( $_POST['aurora_commerce_hf_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aurora_commerce_hf_nonce'] ) ), 'aurora_commerce_hf_save_meta' ) ) {
		if ( current_user_can( 'edit_post', $post_id ) ) {
			$allowed_types = array( 'header', 'footer', 'section' );
			$type          = isset( $_POST['ac_hf_type'] ) ? sanitize_key( wp_unslash( $_POST['ac_hf_type'] ) ) : 'header';
			$type          = in_array( $type, $allowed_types, true ) ? $type : 'header';

			$enabled    = isset( $_POST['ac_hf_enabled'] ) ? '1' : '0';
			$is_default = isset( $_POST['ac_hf_is_default'] ) ? '1' : '0';
			$sticky     = isset( $_POST['ac_hf_sticky'] ) ? '1' : '0';

			$allowed_conditions = array(
				'entire_site',
				'front_page',
				'blog_archive',
				'single_post',
				'pages',
				'woocommerce_shop',
				'woocommerce_product',
				'specific_pages',
			);
			$condition = isset( $_POST['ac_hf_condition'] ) ? sanitize_key( wp_unslash( $_POST['ac_hf_condition'] ) ) : 'entire_site';
			$condition = in_array( $condition, $allowed_conditions, true ) ? $condition : 'entire_site';

			$target_ids = isset( $_POST['ac_hf_target_ids'] ) ? implode( ', ', aurora_commerce_parse_id_list( sanitize_text_field( wp_unslash( $_POST['ac_hf_target_ids'] ) ) ) ) : '';
			$bg_color   = isset( $_POST['ac_hf_bg_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['ac_hf_bg_color'] ) ) : '';
			$text_color = isset( $_POST['ac_hf_text_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['ac_hf_text_color'] ) ) : '';

			update_post_meta( $post_id, '_ac_hf_type', $type );
			update_post_meta( $post_id, '_ac_hf_enabled', $enabled );
			update_post_meta( $post_id, '_ac_hf_condition', $condition );
			update_post_meta( $post_id, '_ac_hf_target_ids', $target_ids );
			update_post_meta( $post_id, '_ac_hf_sticky', $sticky );
			update_post_meta( $post_id, '_ac_hf_bg_color', $bg_color ? $bg_color : '' );
			update_post_meta( $post_id, '_ac_hf_text_color', $text_color ? $text_color : '' );

			// If marked default, clear default flag from other templates of the same type.
			if ( '1' === $is_default ) {
				$others = aurora_commerce_get_hf_templates_by_type( $type, false );
				foreach ( $others as $other ) {
					if ( (int) $other->ID !== (int) $post_id ) {
						update_post_meta( $other->ID, '_ac_hf_is_default', '0' );
					}
				}
			}
			update_post_meta( $post_id, '_ac_hf_is_default', $is_default );
		}
	}

	// Save per-page Header/Footer override.
	if ( isset( $_POST['aurora_commerce_page_hf_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aurora_commerce_page_hf_nonce'] ) ), 'aurora_commerce_page_hf_save_meta' ) ) {
		if ( current_user_can( 'edit_post', $post_id ) ) {
			if ( isset( $_POST['ac_page_header_id'] ) ) {
				$val = sanitize_key( wp_unslash( $_POST['ac_page_header_id'] ) );
				if ( is_numeric( $_POST['ac_page_header_id'] ) ) {
					$val = (string) absint( $_POST['ac_page_header_id'] );
				}
				update_post_meta( $post_id, '_ac_page_header_id', $val );
			}
			if ( isset( $_POST['ac_page_footer_id'] ) ) {
				$val = sanitize_key( wp_unslash( $_POST['ac_page_footer_id'] ) );
				if ( is_numeric( $_POST['ac_page_footer_id'] ) ) {
					$val = (string) absint( $_POST['ac_page_footer_id'] );
				}
				update_post_meta( $post_id, '_ac_page_footer_id', $val );
			}
			if ( isset( $_POST['ac_page_transparent_header'] ) ) {
				$tval = sanitize_key( wp_unslash( $_POST['ac_page_transparent_header'] ) );
				$tval = in_array( $tval, array( 'default', '1', '0' ), true ) ? $tval : 'default';
				update_post_meta( $post_id, '_ac_page_transparent_header', $tval );
			}
			update_post_meta( $post_id, '_ac_hide_page_title', isset( $_POST['ac_hide_page_title'] ) ? '1' : '0' );
		}
	}
}
add_action( 'save_post', 'aurora_commerce_save_hf_meta' );

/**
 * Add custom columns to the Header & Footer admin list table.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function aurora_commerce_hf_admin_columns( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;
		if ( 'title' === $key ) {
			$new_columns['ac_hf_type']      = esc_html__( 'Type', 'aurora-commerce' );
			$new_columns['ac_hf_shortcode'] = esc_html__( 'Shortcode', 'aurora-commerce' );
			$new_columns['ac_hf_status']    = esc_html__( 'Status', 'aurora-commerce' );
			$new_columns['ac_hf_condition'] = esc_html__( 'Display Condition', 'aurora-commerce' );
			$new_columns['ac_hf_default']   = esc_html__( 'Default', 'aurora-commerce' );
		}
	}
	return $new_columns;
}
add_filter( 'manage_aurora_hf_template_posts_columns', 'aurora_commerce_hf_admin_columns' );

/**
 * Render custom column values in the Header & Footer admin list table.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function aurora_commerce_hf_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'ac_hf_type':
			$type = get_post_meta( $post_id, '_ac_hf_type', true ) ?: 'header';
			echo '<strong>' . esc_html( ucfirst( $type ) ) . '</strong>';
			break;
		case 'ac_hf_shortcode':
			echo '<code>[aurora_template id="' . esc_html( (string) $post_id ) . '"]</code>';
			break;
		case 'ac_hf_status':
			$enabled = get_post_meta( $post_id, '_ac_hf_enabled', true );
			$is_on   = ( '' === $enabled || '1' === $enabled );
			echo $is_on
				? '<span class="ac-badge ac-badge-on">' . esc_html__( 'Enabled', 'aurora-commerce' ) . '</span>'
				: '<span class="ac-badge ac-badge-off">' . esc_html__( 'Disabled', 'aurora-commerce' ) . '</span>';
			break;
		case 'ac_hf_condition':
			$cond = get_post_meta( $post_id, '_ac_hf_condition', true ) ?: 'entire_site';
			echo esc_html( ucwords( str_replace( '_', ' ', $cond ) ) );
			break;
		case 'ac_hf_default':
			$is_default = get_post_meta( $post_id, '_ac_hf_is_default', true );
			echo ( '1' === $is_default ) ? '★ ' . esc_html__( 'Default', 'aurora-commerce' ) : '—';
			break;
	}
}
add_action( 'manage_aurora_hf_template_posts_custom_column', 'aurora_commerce_hf_admin_column_content', 10, 2 );

/**
 * Fetch Header or Footer templates by type.
 *
 * @param string $type         'header' or 'footer'.
 * @param bool   $only_enabled Whether to return only enabled layouts.
 * @return WP_Post[]
 */
function aurora_commerce_get_hf_templates_by_type( $type, $only_enabled = true ) {
	$meta_query = array(
		array(
			'key'   => '_ac_hf_type',
			'value' => $type,
		),
	);

	if ( $only_enabled ) {
		$meta_query[] = array(
			'relation' => 'OR',
			array(
				'key'   => '_ac_hf_enabled',
				'value' => '1',
			),
			array(
				'key'     => '_ac_hf_enabled',
				'compare' => 'NOT EXISTS',
			),
		);
	}

	return get_posts(
		array(
			'post_type'      => 'aurora_hf_template',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => $meta_query,
		)
	);
}

/**
 * Evaluate whether a template's display condition matches the current request.
 *
 * @param int $template_id Template post ID.
 * @return bool
 */
function aurora_commerce_hf_matches_condition( $template_id ) {
	$condition = get_post_meta( $template_id, '_ac_hf_condition', true ) ?: 'entire_site';

	switch ( $condition ) {
		case 'entire_site':
			return true;
		case 'front_page':
			return is_front_page();
		case 'blog_archive':
			return is_home() || is_archive() || is_search();
		case 'single_post':
			return is_singular( 'post' );
		case 'pages':
			return is_page();
		case 'woocommerce_shop':
			return aurora_commerce_is_woocommerce_active() && ( ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) );
		case 'woocommerce_product':
			return aurora_commerce_is_woocommerce_active() && function_exists( 'is_product' ) && is_product();
		case 'specific_pages':
			$target_ids = aurora_commerce_parse_id_list( (string) get_post_meta( $template_id, '_ac_hf_target_ids', true ) );
			if ( empty( $target_ids ) ) {
				return false;
			}
			$current_id = get_queried_object_id();
			return in_array( (int) $current_id, $target_ids, true );
		default:
			return false;
	}
}

/**
 * Resolve which custom template ID (or 'disabled' or 0 for native fallback) applies.
 *
 * @param string $type 'header' or 'footer'.
 * @return int|string Template ID, 'disabled', or 0.
 */
function aurora_commerce_resolve_hf_template( $type ) {
	// 1. Check per-page override.
	if ( is_singular() ) {
		$meta_key = ( 'header' === $type ) ? '_ac_page_header_id' : '_ac_page_footer_id';
		$override = get_post_meta( get_queried_object_id(), $meta_key, true );
		if ( 'disabled' === $override ) {
			return 'disabled';
		}
		if ( is_numeric( $override ) && (int) $override > 0 ) {
			$tpl_post = get_post( (int) $override );
			if ( $tpl_post && 'publish' === $tpl_post->post_status && 'aurora_hf_template' === $tpl_post->post_type ) {
				return (int) $override;
			}
		}
	}

	// 2. Check enabled templates matching specific conditions first (non-entire_site).
	$templates = aurora_commerce_get_hf_templates_by_type( $type, true );
	$default_id = 0;

	foreach ( $templates as $tpl ) {
		$cond = get_post_meta( $tpl->ID, '_ac_hf_condition', true ) ?: 'entire_site';
		if ( '1' === get_post_meta( $tpl->ID, '_ac_hf_is_default', true ) ) {
			$default_id = (int) $tpl->ID;
		}
		if ( 'entire_site' !== $cond && aurora_commerce_hf_matches_condition( $tpl->ID ) ) {
			return (int) $tpl->ID;
		}
	}

	// 3. Check default template if it matches.
	if ( $default_id > 0 && aurora_commerce_hf_matches_condition( $default_id ) ) {
		return $default_id;
	}

	// 4. Check any entire_site template.
	foreach ( $templates as $tpl ) {
		if ( aurora_commerce_hf_matches_condition( $tpl->ID ) ) {
			return (int) $tpl->ID;
		}
	}

	return 0;
}

/**
 * Render a custom Header or Footer template safely (supports Block Editor and Elementor Free).
 *
 * @param int    $template_id Template post ID.
 * @param string $type        'header' or 'footer'.
 * @return void
 */
function aurora_commerce_render_custom_hf_template( $template_id, $type ) {
	$post = get_post( $template_id );
	if ( ! $post || 'publish' !== $post->post_status ) {
		return;
	}

	$bg_color   = get_post_meta( $template_id, '_ac_hf_bg_color', true );
	$text_color = get_post_meta( $template_id, '_ac_hf_text_color', true );
	$sticky     = get_post_meta( $template_id, '_ac_hf_sticky', true );

	$style_parts = array();
	if ( $bg_color ) {
		$style_parts[] = 'background-color:' . esc_attr( $bg_color );
	}
	if ( $text_color ) {
		$style_parts[] = 'color:' . esc_attr( $text_color );
	}
	$inline_style = ! empty( $style_parts ) ? ' style="' . implode( ';', $style_parts ) . '"' : '';

	$classes = array( 'ac-custom-' . $type );
	if ( 'header' === $type && '1' === $sticky ) {
		$classes[] = 'is-sticky';
	}

	$tag = ( 'header' === $type ) ? 'header' : 'footer';

	// Render with Elementor Free if active and this template was built in Elementor.
	$is_elementor_doc = 'builder' === get_post_meta( $template_id, '_elementor_edit_mode', true );
	if ( $is_elementor_doc && aurora_commerce_is_elementor_active() && class_exists( '\Elementor\Plugin' ) ) {
		$content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id );
	} else {
		$content = apply_filters( 'the_content', $post->post_content );
	}

	printf(
		'<%1$s class="%2$s"%3$s>%4$s</%1$s>',
		esc_html( $tag ),
		esc_attr( implode( ' ', $classes ) ),
		$inline_style, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		$content // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * Render the active site header.
 *
 * @return void
 */
function aurora_commerce_render_header() {
	$resolved = aurora_commerce_resolve_hf_template( 'header' );
	if ( 'disabled' === $resolved ) {
		return;
	}
	if ( is_int( $resolved ) && $resolved > 0 ) {
		aurora_commerce_render_custom_hf_template( $resolved, 'header' );
		return;
	}
	get_template_part( 'template-parts/header', 'default' );
}

/**
 * Render the active site footer.
 *
 * @return void
 */
function aurora_commerce_render_footer() {
	$resolved = aurora_commerce_resolve_hf_template( 'footer' );
	if ( 'disabled' === $resolved ) {
		return;
	}
	if ( is_int( $resolved ) && $resolved > 0 ) {
		aurora_commerce_render_custom_hf_template( $resolved, 'footer' );
		return;
	}
	get_template_part( 'template-parts/footer', 'default' );
}

/**
 * Render one-click Header & Footer starter presets bar on the CPT list screen.
 *
 * @return void
 */
function aurora_commerce_hf_presets_notice() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-aurora_hf_template' !== $screen->id || ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$presets = array(
		'elementor-header-cta'    => __( 'Elementor Header (Logo | Menu | CTA)', 'aurora-commerce' ),
		'elementor-footer-modern' => __( 'Elementor Footer (4-Column Modern)', 'aurora-commerce' ),
		'storefront-header'       => __( 'Block Storefront Header', 'aurora-commerce' ),
		'centered-header'         => __( 'Block Centered Header', 'aurora-commerce' ),
		'ecommerce-footer'        => __( 'Block 4-Column Footer', 'aurora-commerce' ),
	);
	?>
	<div class="notice notice-info" style="padding: 12px 16px; display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
		<strong><?php esc_html_e( 'Quick Start Presets:', 'aurora-commerce' ); ?></strong>
		<?php foreach ( $presets as $slug => $label ) : ?>
			<?php
			$url = wp_nonce_url(
				admin_url( 'admin-post.php?action=aurora_commerce_create_hf_preset&preset=' . $slug ),
				'aurora_commerce_hf_preset_' . $slug
			);
			?>
			<a class="button button-secondary" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</div>
	<?php
}
add_action( 'admin_notices', 'aurora_commerce_hf_presets_notice' );

/**
 * Handle one-click creation of a Header/Footer layout from a starter preset.
 *
 * @return void
 */
function aurora_commerce_handle_hf_preset_creation() {
	$preset = isset( $_GET['preset'] ) ? sanitize_key( wp_unslash( $_GET['preset'] ) ) : '';
	if ( ! $preset || ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'Unauthorized request.', 'aurora-commerce' ) );
	}
	check_admin_referer( 'aurora_commerce_hf_preset_' . $preset );

	$presets = array(
		'elementor-header-cta'    => array(
			'title'          => __( 'Elementor Header (Logo | Menu | CTA)', 'aurora-commerce' ),
			'type'           => 'header',
			'sticky'         => '1',
			'elementor_data' => aurora_commerce_get_elementor_header_cta_preset(),
			'content'        => '<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} --><div class="wp-block-group"><!-- wp:site-title /--><!-- wp:navigation /--><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Get Started</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group --></div><!-- /wp:group -->',
		),
		'elementor-footer-modern' => array(
			'title'          => __( 'Elementor Footer (4-Column Modern)', 'aurora-commerce' ),
			'type'           => 'footer',
			'sticky'         => '0',
			'elementor_data' => aurora_commerce_get_elementor_footer_modern_preset(),
			'content'        => '<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">© ' . gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) . '. All rights reserved.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
		),
		'storefront-header' => array(
			'title'   => __( 'Storefront Header Preset', 'aurora-commerce' ),
			'type'    => 'header',
			'sticky'  => '1',
			'content' => '<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} --><div class="wp-block-group"><!-- wp:site-title /--><!-- wp:navigation /--><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"ac-open-side-cart"} --><div class="wp-block-button ac-open-side-cart"><a class="wp-block-button__link wp-element-button" href="#open-cart">Cart</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group --></div><!-- /wp:group -->',
		),
		'centered-header'   => array(
			'title'   => __( 'Centered Minimal Header Preset', 'aurora-commerce' ),
			'type'    => 'header',
			'sticky'  => '0',
			'content' => '<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:site-title {"textAlign":"center"} /--><!-- wp:navigation {"layout":{"type":"flex","justifyContent":"center"}} /--></div><!-- /wp:group -->',
		),
		'ecommerce-footer'  => array(
			'title'   => __( '4-Column Shop Footer Preset', 'aurora-commerce' ),
			'type'    => 'footer',
			'sticky'  => '0',
			'content' => '<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":4} --><h4 class="wp-block-heading">About Us</h4><!-- /wp:heading --><!-- wp:paragraph --><p>Modern storefront powered by Aurora Commerce.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Shop</h4><!-- /wp:heading --><!-- wp:paragraph --><p>Browse our latest collections.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Support</h4><!-- /wp:heading --><!-- wp:paragraph --><p>Shipping, returns &amp; FAQ.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":4} --><h4 class="wp-block-heading">Contact</h4><!-- /wp:heading --><!-- wp:paragraph --><p>hello@example.com</p><!-- /wp:paragraph --></div><!-- /wp:column --></div><!-- /wp:columns --></div><!-- /wp:group -->',
		),
	);

	if ( ! isset( $presets[ $preset ] ) ) {
		wp_die( esc_html__( 'Unknown preset.', 'aurora-commerce' ) );
	}

	$data    = $presets[ $preset ];
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'aurora_hf_template',
			'post_status'  => 'draft',
			'post_title'   => $data['title'],
			'post_content' => $data['content'],
		)
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_die( esc_html__( 'Could not create preset layout.', 'aurora-commerce' ) );
	}

	update_post_meta( $post_id, '_ac_hf_type', $data['type'] );
	update_post_meta( $post_id, '_ac_hf_enabled', '1' );
	update_post_meta( $post_id, '_ac_hf_condition', 'entire_site' );
	update_post_meta( $post_id, '_ac_hf_sticky', $data['sticky'] );

	if ( ! empty( $data['elementor_data'] ) ) {
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data['elementor_data'] ) ) );
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', 'wp-post' );

		if ( aurora_commerce_is_elementor_active() ) {
			if ( class_exists( '\Elementor\Plugin' ) ) {
				\Elementor\Plugin::$instance->files_manager->clear_cache();
			}
			wp_safe_redirect( admin_url( 'post.php?post=' . $post_id . '&action=elementor' ) );
			exit;
		}
	}

	wp_safe_redirect( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) );
	exit;
}
add_action( 'admin_post_aurora_commerce_create_hf_preset', 'aurora_commerce_handle_hf_preset_creation' );

/**
 * Return Elementor Free Flexbox JSON for Header Preset (20% Logo | 60% Center Menu | 20% Right CTA).
 *
 * @return array<int, array<string, mixed>>
 */
function aurora_commerce_get_elementor_header_cta_preset() {
	return array(
		array(
			'id'       => 'ac_hdr_root',
			'elType'   => 'container',
			'settings' => array(
				'content_width'       => 'boxed',
				'flex_direction'      => 'row',
				'flex_direction_mobile' => 'row',
				'flex_align_items'    => 'center',
				'flex_justify_content'=> 'space-between',
				'flex_wrap'           => 'nowrap',
				'background_background' => 'classic',
				'background_color'    => '#ffffff',
				'border_border'       => 'solid',
				'border_width'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '1', 'left' => '0', 'isLinked' => false ),
				'border_color'        => '#e2e8f0',
				'padding'             => array( 'unit' => 'px', 'top' => '14', 'right' => '20', 'bottom' => '14', 'left' => '20', 'isLinked' => false ),
			),
			'elements' => array(
				// Left: Logo (20% width)
				array(
					'id'       => 'ac_hdr_logo_col',
					'elType'   => 'container',
					'settings' => array(
						'content_width'  => 'full',
						'width'          => array( 'unit' => '%', 'size' => 20 ),
						'width_tablet'   => array( 'unit' => '%', 'size' => 30 ),
						'width_mobile'   => array( 'unit' => '%', 'size' => 45 ),
						'flex_align_items' => 'flex-start',
						'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
					),
					'elements' => array(
						array(
							'id'         => 'ac_hdr_logo_w',
							'elType'     => 'widget',
							'widgetType' => 'aurora_site_logo',
							'settings'   => array(
								'show_title' => 'yes',
								'max_width'  => array( 'unit' => 'px', 'size' => 150 ),
							),
						),
					),
				),
				// Center: Menu (60% width — opens as Side Modal Drawer on mobile)
				array(
					'id'       => 'ac_hdr_menu_col',
					'elType'   => 'container',
					'settings' => array(
						'content_width'  => 'full',
						'width'          => array( 'unit' => '%', 'size' => 60 ),
						'width_tablet'   => array( 'unit' => '%', 'size' => 40 ),
						'width_mobile'   => array( 'unit' => '%', 'size' => 20 ),
						'flex_align_items' => 'center',
						'flex_justify_content' => 'center',
						'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
					),
					'elements' => array(
						array(
							'id'         => 'ac_hdr_menu_w',
							'elType'     => 'widget',
							'widgetType' => 'aurora_nav_menu',
							'settings'   => array(
								'alignment'       => 'center',
								'drawer_position' => 'left',
							),
						),
					),
				),
				// Right: CTA Button (20% width)
				array(
					'id'       => 'ac_hdr_cta_col',
					'elType'   => 'container',
					'settings' => array(
						'content_width'  => 'full',
						'width'          => array( 'unit' => '%', 'size' => 20 ),
						'width_tablet'   => array( 'unit' => '%', 'size' => 30 ),
						'width_mobile'   => array( 'unit' => '%', 'size' => 35 ),
						'flex_align_items' => 'flex-end',
						'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
					),
					'elements' => array(
						array(
							'id'         => 'ac_hdr_cta_w',
							'elType'     => 'widget',
							'widgetType' => 'button',
							'settings'   => array(
								'text'             => __( 'Get Started', 'aurora-commerce' ),
								'link'             => array( 'url' => '#contact' ),
								'align'            => 'right',
								'background_color' => '#1d4ed8',
								'border_radius'    => array( 'unit' => 'px', 'top' => '8', 'right' => '8', 'bottom' => '8', 'left' => '8', 'isLinked' => true ),
							),
						),
					),
				),
			),
		),
	);
}

/**
 * Return Elementor Free Flexbox JSON for Modern 4-Column Responsive Footer Preset.
 *
 * @return array<int, array<string, mixed>>
 */
function aurora_commerce_get_elementor_footer_modern_preset() {
	return array(
		array(
			'id'       => 'ac_ftr_root',
			'elType'   => 'container',
			'settings' => array(
				'content_width'         => 'boxed',
				'flex_direction'        => 'column',
				'background_background' => 'classic',
				'background_color'      => '#0f172a',
				'padding'               => array( 'unit' => 'px', 'top' => '56', 'right' => '24', 'bottom' => '28', 'left' => '24', 'isLinked' => false ),
			),
			'elements' => array(
				array(
					'id'       => 'ac_ftr_cols',
					'elType'   => 'container',
					'settings' => array(
						'content_width'  => 'full',
						'flex_direction' => 'row',
						'flex_wrap'      => 'wrap',
						'flex_gap'       => array( 'column' => '32', 'row' => '32', 'unit' => 'px' ),
						'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '36', 'left' => '0', 'isLinked' => false ),
					),
					'elements' => array(
						// Col 1: Brand
						array(
							'id'       => 'ac_ftr_c1',
							'elType'   => 'container',
							'settings' => array(
								'content_width' => 'full',
								'width'         => array( 'unit' => '%', 'size' => 30 ),
								'width_mobile'  => array( 'unit' => '%', 'size' => 100 ),
							),
							'elements' => array(
								array(
									'id'         => 'ac_ftr_logo',
									'elType'     => 'widget',
									'widgetType' => 'aurora_site_logo',
									'settings'   => array( 'show_title' => 'yes', 'max_width' => array( 'unit' => 'px', 'size' => 150 ) ),
								),
								array(
									'id'         => 'ac_ftr_about',
									'elType'     => 'widget',
									'widgetType' => 'text-editor',
									'settings'   => array(
										'editor'     => '<p>Modern, fast, and customizable website built with Aurora Commerce &amp; Elementor Free.</p>',
										'text_color' => '#cbd5e1',
									),
								),
							),
						),
						// Col 2: Quick Links
						array(
							'id'       => 'ac_ftr_c2',
							'elType'   => 'container',
							'settings' => array(
								'content_width' => 'full',
								'width'         => array( 'unit' => '%', 'size' => 20 ),
								'width_mobile'  => array( 'unit' => '%', 'size' => 100 ),
							),
							'elements' => array(
								array(
									'id'         => 'ac_ftr_h2',
									'elType'     => 'widget',
									'widgetType' => 'heading',
									'settings'   => array( 'title' => 'Quick Links', 'header_size' => 'h4', 'title_color' => '#ffffff' ),
								),
								array(
									'id'         => 'ac_ftr_l2',
									'elType'     => 'widget',
									'widgetType' => 'text-editor',
									'settings'   => array(
										'editor'     => '<p><a href="/">Home</a><br><a href="/about">About Us</a><br><a href="/shop">Shop</a><br><a href="/contact">Contact</a></p>',
										'text_color' => '#cbd5e1',
									),
								),
							),
						),
						// Col 3: Support
						array(
							'id'       => 'ac_ftr_c3',
							'elType'   => 'container',
							'settings' => array(
								'content_width' => 'full',
								'width'         => array( 'unit' => '%', 'size' => 20 ),
								'width_mobile'  => array( 'unit' => '%', 'size' => 100 ),
							),
							'elements' => array(
								array(
									'id'         => 'ac_ftr_h3',
									'elType'     => 'widget',
									'widgetType' => 'heading',
									'settings'   => array( 'title' => 'Support', 'header_size' => 'h4', 'title_color' => '#ffffff' ),
								),
								array(
									'id'         => 'ac_ftr_l3',
									'elType'     => 'widget',
									'widgetType' => 'text-editor',
									'settings'   => array(
										'editor'     => '<p><a href="/privacy-policy">Privacy Policy</a><br><a href="/terms">Terms &amp; Conditions</a><br><a href="/faq">FAQ</a></p>',
										'text_color' => '#cbd5e1',
									),
								),
							),
						),
						// Col 4: Contact & CTA
						array(
							'id'       => 'ac_ftr_c4',
							'elType'   => 'container',
							'settings' => array(
								'content_width' => 'full',
								'width'         => array( 'unit' => '%', 'size' => 22 ),
								'width_mobile'  => array( 'unit' => '%', 'size' => 100 ),
							),
							'elements' => array(
								array(
									'id'         => 'ac_ftr_h4',
									'elType'     => 'widget',
									'widgetType' => 'heading',
									'settings'   => array( 'title' => 'Contact Us', 'header_size' => 'h4', 'title_color' => '#ffffff' ),
								),
								array(
									'id'         => 'ac_ftr_l4',
									'elType'     => 'widget',
									'widgetType' => 'text-editor',
									'settings'   => array(
										'editor'     => '<p>Email: hello@example.com<br>Phone: +1 234 567 8900</p>',
										'text_color' => '#cbd5e1',
									),
								),
								array(
									'id'         => 'ac_ftr_cta',
									'elType'     => 'widget',
									'widgetType' => 'button',
									'settings'   => array(
										'text'             => __( 'Contact Now', 'aurora-commerce' ),
										'link'             => array( 'url' => '/contact' ),
										'background_color' => '#1d4ed8',
									),
								),
							),
						),
					),
				),
				// Bottom Copyright Row
				array(
					'id'       => 'ac_ftr_bottom',
					'elType'   => 'container',
					'settings' => array(
						'content_width' => 'full',
						'border_border' => 'solid',
						'border_width'  => array( 'unit' => 'px', 'top' => '1', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
						'border_color'  => 'rgba(255,255,255,0.14)',
						'padding'       => array( 'unit' => 'px', 'top' => '20', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
					),
					'elements' => array(
						array(
							'id'         => 'ac_ftr_copy',
							'elType'     => 'widget',
							'widgetType' => 'text-editor',
							'settings'   => array(
								'editor'     => '<p style="text-align:center;">© ' . gmdate( 'Y' ) . ' ' . esc_html( get_bloginfo( 'name' ) ) . '. All rights reserved.</p>',
								'text_color' => '#94a3b8',
							),
						),
					),
				),
			),
		),
	);
}

/**
 * Reusable Section Shortcode: [aurora_template id="123"]
 *
 * Embeds any published aurora_hf_template (Elementor Free or Block Editor) anywhere.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function aurora_commerce_template_shortcode( $atts ) {
	static $rendering = array();

	$atts = shortcode_atts( array( 'id' => 0 ), $atts, 'aurora_template' );
	$id   = absint( $atts['id'] );

	if ( ! $id || isset( $rendering[ $id ] ) ) {
		return '';
	}

	$post = get_post( $id );
	if ( ! $post || 'publish' !== $post->post_status || 'aurora_hf_template' !== $post->post_type ) {
		return '';
	}

	$rendering[ $id ] = true;

	$is_elementor_doc = 'builder' === get_post_meta( $id, '_elementor_edit_mode', true );
	if ( $is_elementor_doc && aurora_commerce_is_elementor_active() && class_exists( '\Elementor\Plugin' ) ) {
		$output = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id );
	} else {
		$output = apply_filters( 'the_content', $post->post_content );
	}

	unset( $rendering[ $id ] );

	return '<div class="ac-reusable-template ac-reusable-template-' . esc_attr( (string) $id ) . '">' . $output . '</div>';
}
add_shortcode( 'aurora_template', 'aurora_commerce_template_shortcode' );
