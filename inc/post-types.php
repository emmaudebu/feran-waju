<?php
/**
 * Developments (portfolio) and form Submissions.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

function fw_register_post_types() {
	register_post_type(
		'fw_development',
		array(
			'labels'       => array(
				'name'          => __( 'Developments', 'feran-waju' ),
				'singular_name' => __( 'Development', 'feran-waju' ),
				'add_new_item'  => __( 'Add New Development', 'feran-waju' ),
				'edit_item'     => __( 'Edit Development', 'feran-waju' ),
				'all_items'     => __( 'All Developments', 'feran-waju' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => 'dashicons-building',
			'menu_position' => 21,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'development' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);

	register_post_type(
		'fw_submission',
		array(
			'labels'          => array(
				'name'          => __( 'Submissions', 'feran-waju' ),
				'singular_name' => __( 'Submission', 'feran-waju' ),
				'edit_item'     => __( 'View Submission', 'feran-waju' ),
				'all_items'     => __( 'All Submissions', 'feran-waju' ),
				'not_found'     => __( 'No submissions yet.', 'feran-waju' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 22,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fw_register_post_types' );

function fw_flush_rewrites() {
	fw_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fw_flush_rewrites' );

/* ---------- Development details ---------- */

function fw_development_fields() {
	return array(
		'fw_location' => __( 'Location (e.g. Oak Cliff, Dallas)', 'feran-waju' ),
		'fw_type'     => __( 'Project type (e.g. Townhomes)', 'feran-waju' ),
	);
}

/**
 * Project statuses, grouped into the portfolio's filter stages.
 */
function fw_development_statuses() {
	return array(
		'Concept'            => 'planning',
		'In Planning'        => 'planning',
		'Pre-Development'    => 'planning',
		'Under Construction' => 'construction',
		'Completed'          => 'completed',
	);
}

function fw_development_stages() {
	return array(
		'planning'     => __( 'Concept & Planning', 'feran-waju' ),
		'construction' => __( 'Under Construction', 'feran-waju' ),
		'completed'    => __( 'Completed', 'feran-waju' ),
	);
}

/**
 * Filter stage for a development; anything not yet built counts as planning.
 */
function fw_development_stage( $post_id ) {
	$statuses = fw_development_statuses();
	$status   = get_post_meta( $post_id, 'fw_status', true );
	return isset( $statuses[ $status ] ) ? $statuses[ $status ] : 'planning';
}

function fw_development_meta_box() {
	add_meta_box( 'fw_development_details', __( 'Project Details', 'feran-waju' ), 'fw_development_meta_box_html', 'fw_development', 'side' );
}
add_action( 'add_meta_boxes', 'fw_development_meta_box' );

function fw_development_meta_box_html( $post ) {
	wp_nonce_field( 'fw_development_save', 'fw_development_nonce' );
	foreach ( fw_development_fields() as $key => $label ) {
		printf(
			'<p><label for="%1$s" style="display:block;margin-bottom:4px">%2$s</label><input type="text" class="widefat" id="%1$s" name="%1$s" value="%3$s"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( get_post_meta( $post->ID, $key, true ) )
		);
	}
	$current = get_post_meta( $post->ID, 'fw_status', true );
	echo '<p><label for="fw_status" style="display:block;margin-bottom:4px">' . esc_html__( 'Status', 'feran-waju' ) . '</label><select class="widefat" id="fw_status" name="fw_status">';
	foreach ( array_keys( fw_development_statuses() ) as $status ) {
		printf( '<option value="%1$s" %2$s>%1$s</option>', esc_attr( $status ), selected( $current, $status, false ) );
	}
	echo '</select></p>';
	echo '<p class="description">' . esc_html__( 'Only choose Completed for projects the company has actually finished, with real photos.', 'feran-waju' ) . '</p>';
	printf(
		'<p><label><input type="checkbox" name="fw_illustrative" value="1" %1$s> %2$s</label></p>',
		// New projects start marked illustrative until real photos are added.
		checked( 'auto-draft' === $post->post_status || get_post_meta( $post->ID, 'fw_illustrative', true ), true, false ),
		esc_html__( 'Images are illustrative or concept renderings (not photos of the actual project)', 'feran-waju' )
	);
}

function fw_development_save( $post_id ) {
	if ( ! isset( $_POST['fw_development_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fw_development_nonce'] ) ), 'fw_development_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( fw_development_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['fw_status'] ) && isset( fw_development_statuses()[ wp_unslash( $_POST['fw_status'] ) ] ) ) {
		update_post_meta( $post_id, 'fw_status', sanitize_text_field( wp_unslash( $_POST['fw_status'] ) ) );
	}
	update_post_meta( $post_id, 'fw_illustrative', empty( $_POST['fw_illustrative'] ) ? '' : '1' );

	if ( isset( $_POST['fw_gallery'] ) ) {
		$ids = array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['fw_gallery'] ) ) ) ) );
		update_post_meta( $post_id, 'fw_gallery', implode( ',', $ids ) );
	}
}
add_action( 'save_post_fw_development', 'fw_development_save' );

/* ---------- Development gallery ---------- */

/**
 * Attachment IDs in the development's gallery, in display order.
 */
function fw_gallery_ids( $post_id ) {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, 'fw_gallery', true ) ) ) );
	return array_values( array_filter( $ids, 'wp_attachment_is_image' ) );
}

function fw_gallery_meta_box() {
	add_meta_box( 'fw_development_gallery', __( 'Project Gallery', 'feran-waju' ), 'fw_gallery_meta_box_html', 'fw_development', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fw_gallery_meta_box' );

function fw_gallery_meta_box_html( $post ) {
	$ids = fw_gallery_ids( $post->ID );
	?>
	<div class="fw-gallery-admin">
		<input type="hidden" name="fw_gallery" class="fw-gallery-admin__input" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
		<ul class="fw-gallery-admin__list">
			<?php foreach ( $ids as $id ) : ?>
				<li data-id="<?php echo esc_attr( $id ); ?>">
					<?php echo wp_get_attachment_image( $id, 'thumbnail' ); ?>
					<button type="button" class="fw-gallery-admin__remove" aria-label="<?php esc_attr_e( 'Remove image', 'feran-waju' ); ?>">&times;</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<p>
			<button type="button" class="button button-primary fw-gallery-admin__add"><?php esc_html_e( 'Add / Edit Gallery Images', 'feran-waju' ); ?></button>
			<span class="description"><?php esc_html_e( 'Drag thumbnails to reorder. The image "Alt Text" is used as the caption.', 'feran-waju' ); ?></span>
		</p>
	</div>
	<?php
}

function fw_gallery_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'fw_development' !== get_current_screen()->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'fw-admin-gallery', FW_URI . '/assets/js/admin-gallery.js', array( 'jquery', 'jquery-ui-sortable' ), fw_asset_version( 'assets/js/admin-gallery.js' ), true );
	wp_add_inline_style(
		'wp-admin',
		'.fw-gallery-admin__list{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 12px}
		.fw-gallery-admin__list li{position:relative;width:110px;height:110px;margin:0;cursor:move;border:1px solid #dcdcde;background:#f6f7f7}
		.fw-gallery-admin__list img{width:100%;height:100%;object-fit:cover;display:block}
		.fw-gallery-admin__remove{position:absolute;top:4px;right:4px;width:24px;height:24px;border:0;border-radius:50%;background:rgba(0,0,0,.7);color:#fff;font-size:16px;line-height:1;cursor:pointer}
		.fw-gallery-admin__list .ui-sortable-placeholder{visibility:visible!important;border:1px dashed #c9a45c;background:#fbf6ea}'
	);
}
add_action( 'admin_enqueue_scripts', 'fw_gallery_admin_assets' );

/* ---------- Submissions admin ---------- */

function fw_submission_meta_box() {
	add_meta_box( 'fw_submission_details', __( 'Submission Details', 'feran-waju' ), 'fw_submission_meta_box_html', 'fw_submission', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fw_submission_meta_box' );

function fw_submission_meta_box_html( $post ) {
	$fields = get_post_meta( $post->ID, 'fw_fields', true );
	if ( ! is_array( $fields ) || ! $fields ) {
		echo '<p>' . esc_html__( 'No details recorded.', 'feran-waju' ) . '</p>';
		return;
	}
	echo '<table class="widefat striped"><tbody>';
	foreach ( $fields as $label => $value ) {
		printf( '<tr><th style="width:220px">%1$s</th><td>%2$s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ) ) );
	}
	printf(
		'<tr><th>%1$s</th><td>%2$s</td></tr>',
		esc_html__( 'Received', 'feran-waju' ),
		esc_html( get_the_date( 'F j, Y g:i a', $post ) )
	);
	printf(
		'<tr><th>%1$s</th><td>%2$s</td></tr>',
		esc_html__( 'Email notification', 'feran-waju' ),
		esc_html( fw_mail_result_text( get_post_meta( $post->ID, 'fw_mail', true ) ) )
	);
	echo '</tbody></table>';
	$email = get_post_meta( $post->ID, 'fw_email', true );
	if ( $email ) {
		printf( '<p><a class="button button-primary" href="mailto:%1$s">%2$s</a></p>', esc_attr( $email ), esc_html__( 'Reply by email', 'feran-waju' ) );
	}
}

function fw_submission_columns( $columns ) {
	return array(
		'cb'       => $columns['cb'],
		'title'    => __( 'Submission', 'feran-waju' ),
		'fw_type'  => __( 'Form', 'feran-waju' ),
		'fw_email' => __( 'Email', 'feran-waju' ),
		'date'     => $columns['date'],
	);
}
add_filter( 'manage_fw_submission_posts_columns', 'fw_submission_columns' );

function fw_submission_column_content( $column, $post_id ) {
	if ( 'fw_type' === $column ) {
		$forms = fw_forms();
		$type  = get_post_meta( $post_id, 'fw_type', true );
		echo esc_html( isset( $forms[ $type ] ) ? $forms[ $type ]['label'] : $type );
	}
	if ( 'fw_email' === $column ) {
		echo esc_html( get_post_meta( $post_id, 'fw_email', true ) );
	}
}
add_action( 'manage_fw_submission_posts_custom_column', 'fw_submission_column_content', 10, 2 );
