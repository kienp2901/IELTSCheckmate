<?php
/**
 * CPT: Teachers
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_content_register_teacher_cpt() {
	register_post_type(
		'cm_teacher',
		array(
			'labels'              => array(
				'name'          => 'Teachers',
				'singular_name' => 'Teacher',
				'add_new_item'  => 'Thêm giảng viên',
				'edit_item'     => 'Sửa giảng viên',
				'menu_name'     => 'Teachers',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'checkmate-content',
			'capability_type'     => 'post',
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
		)
	);
}
add_action( 'init', 'cm_content_register_teacher_cpt' );

function cm_content_teacher_meta_boxes() {
	add_meta_box( 'cm_teacher_details', 'Hồ sơ giảng viên', 'cm_content_teacher_meta_box_render', 'cm_teacher', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'cm_content_teacher_meta_boxes' );

function cm_content_teacher_meta_box_render( $post ) {
	wp_nonce_field( 'cm_teacher_save', 'cm_teacher_nonce' );
	$role    = get_post_meta( $post->ID, '_cm_role', true );
	$score   = get_post_meta( $post->ID, '_cm_score', true );
	$link    = get_post_meta( $post->ID, '_cm_profile_link', true );
	$sections = get_post_meta( $post->ID, '_cm_sections', true );
	if ( ! is_string( $sections ) ) {
		$sections = '';
	}
	?>
	<p><label>Vai trò<br><input class="widefat" name="cm_role" value="<?php echo esc_attr( $role ); ?>" placeholder="Giảng viên IELTS"></label></p>
	<p><label>Điểm IELTS<br><input class="widefat" name="cm_score" value="<?php echo esc_attr( $score ); ?>" placeholder="IELTS 8.5"></label></p>
	<p><label>Link hồ sơ<br><input class="widefat" name="cm_profile_link" value="<?php echo esc_attr( $link ); ?>" placeholder="https://"></label></p>
	<p><label>Các nhóm thông tin trên thẻ giảng viên<br>
		<textarea class="large-text" rows="12" name="cm_sections"><?php echo esc_textarea( $sections ); ?></textarea>
	</label></p>
	<p class="description">Mỗi nhóm bắt đầu bằng một dòng tiêu đề. Các ý bên dưới bắt đầu bằng dấu gạch ngang. Ví dụ:<br>Học thuật<br>- Tốt nghiệp loại giỏi<br>- Chứng chỉ giảng dạy<br>Kinh nghiệm<br>- 6 năm dạy IELTS</p>
	<?php
}

function cm_content_teacher_save_meta( $post_id ) {
	if ( ! isset( $_POST['cm_teacher_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cm_teacher_nonce'] ) ), 'cm_teacher_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'cm_teacher' !== get_post_type( $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_cm_role', sanitize_text_field( wp_unslash( $_POST['cm_role'] ?? '' ) ) );
	update_post_meta( $post_id, '_cm_score', sanitize_text_field( wp_unslash( $_POST['cm_score'] ?? '' ) ) );
	update_post_meta( $post_id, '_cm_profile_link', esc_url_raw( wp_unslash( $_POST['cm_profile_link'] ?? '' ) ) );
	update_post_meta( $post_id, '_cm_sections', sanitize_textarea_field( wp_unslash( $_POST['cm_sections'] ?? '' ) ) );
}
add_action( 'save_post_cm_teacher', 'cm_content_teacher_save_meta' );

/**
 * Parse teacher sections text.
 *
 * @param string $raw Raw sections.
 * @return array[]
 */
function cm_content_parse_teacher_sections( $raw ) {
	$lines    = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$sections = array();
	$current  = null;
	foreach ( $lines as $line ) {
		$trim = trim( $line );
		if ( '' === $trim ) {
			continue;
		}
		if ( 0 === strpos( $trim, '-' ) ) {
			if ( null === $current ) {
				$current = array( 'title' => '', 'items' => array() );
			}
			$current['items'][] = trim( ltrim( $trim, '- ' ) );
			continue;
		}
		if ( null !== $current ) {
			$sections[] = $current;
		}
		$current = array( 'title' => $trim, 'items' => array() );
	}
	if ( null !== $current ) {
		$sections[] = $current;
	}
	return $sections;
}

/**
 * @return array[]
 */
function cm_content_get_teachers() {
	$q = new WP_Query(
		array(
			'post_type'      => 'cm_teacher',
			'post_status'    => 'publish',
			'posts_per_page' => 30,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
	$out = array();
	foreach ( $q->posts as $post ) {
		$thumb = get_the_post_thumbnail_url( $post, 'large' );
		$out[] = array(
			'name'        => get_the_title( $post ),
			'role'        => (string) get_post_meta( $post->ID, '_cm_role', true ),
			'score'       => (string) get_post_meta( $post->ID, '_cm_score', true ),
			'image_url'   => $thumb ? $thumb : '',
			'profileLink' => (string) get_post_meta( $post->ID, '_cm_profile_link', true ),
			'sections'    => cm_content_parse_teacher_sections( get_post_meta( $post->ID, '_cm_sections', true ) ),
		);
	}
	return $out;
}
