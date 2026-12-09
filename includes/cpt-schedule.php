<?php
/**
 * CPT: Schedule rows.
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_content_register_schedule_cpt() {
	register_post_type(
		'cm_schedule',
		array(
			'labels'              => array(
				'name'          => 'Schedules',
				'singular_name' => 'Schedule',
				'add_new_item'  => 'Thêm lịch khai giảng',
				'edit_item'     => 'Sửa lịch',
				'menu_name'     => 'Schedules',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'checkmate-content',
			'capability_type'     => 'post',
			'supports'            => array( 'title', 'page-attributes' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'show_in_rest'        => false,
		)
	);
}
add_action( 'init', 'cm_content_register_schedule_cpt' );

function cm_content_schedule_meta_boxes() {
	add_meta_box( 'cm_schedule_details', 'Chi tiết lịch', 'cm_content_schedule_meta_box_render', 'cm_schedule', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'cm_content_schedule_meta_boxes' );

function cm_content_schedule_meta_box_render( $post ) {
	wp_nonce_field( 'cm_schedule_save', 'cm_schedule_nonce' );
	$fields = array(
		'level'            => get_post_meta( $post->ID, '_cm_level', true ),
		'format'           => get_post_meta( $post->ID, '_cm_format', true ) ?: 'online',
		'date'             => get_post_meta( $post->ID, '_cm_date', true ),
		'days'             => get_post_meta( $post->ID, '_cm_days', true ),
		'sessions_per_week'=> get_post_meta( $post->ID, '_cm_sessions_per_week', true ),
		'time'             => get_post_meta( $post->ID, '_cm_time', true ),
		'size'             => get_post_meta( $post->ID, '_cm_size', true ),
	);
	?>
	<p><label>Level (filter)<br><input class="widefat" name="cm_level" value="<?php echo esc_attr( $fields['level'] ); ?>" placeholder="2.5 / 3.5 / 6.5+"></label></p>
	<p><label>Format<br><input class="widefat" name="cm_format" value="<?php echo esc_attr( $fields['format'] ); ?>" placeholder="online"></label></p>
	<p><label>Ngày khai giảng<br><input class="widefat" name="cm_date" value="<?php echo esc_attr( $fields['date'] ); ?>" placeholder="24/11/2026"></label></p>
	<p><label>Ngày học trong tuần<br><input class="widefat" name="cm_days" value="<?php echo esc_attr( $fields['days'] ); ?>" placeholder="Thứ 3,7"></label></p>
	<p><label>Số buổi / tuần<br><input class="widefat" name="cm_sessions_per_week" value="<?php echo esc_attr( $fields['sessions_per_week'] ); ?>" placeholder="2"></label></p>
	<p><label>Ca học<br><input class="widefat" name="cm_time" value="<?php echo esc_attr( $fields['time'] ); ?>" placeholder="20:00 - 22:00"></label></p>
	<p><label>Size lớp<br><input class="widefat" name="cm_size" value="<?php echo esc_attr( $fields['size'] ); ?>" placeholder="10"></label></p>
	<p class="description">Tiêu đề post = tên khóa (Foundation, IELTS Level 3.5…).</p>
	<?php
}

function cm_content_schedule_save_meta( $post_id ) {
	if ( ! isset( $_POST['cm_schedule_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cm_schedule_nonce'] ) ), 'cm_schedule_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'cm_schedule' !== get_post_type( $post_id ) ) {
		return;
	}
	$map = array(
		'cm_level'             => '_cm_level',
		'cm_format'            => '_cm_format',
		'cm_date'              => '_cm_date',
		'cm_days'              => '_cm_days',
		'cm_sessions_per_week' => '_cm_sessions_per_week',
		'cm_time'              => '_cm_time',
		'cm_size'              => '_cm_size',
	);
	foreach ( $map as $post_key => $meta_key ) {
		$val = isset( $_POST[ $post_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) : '';
		update_post_meta( $post_id, $meta_key, $val );
	}
}
add_action( 'save_post_cm_schedule', 'cm_content_schedule_save_meta' );

/**
 * @return array[]
 */
function cm_content_get_schedules() {
	$q = new WP_Query(
		array(
			'post_type'      => 'cm_schedule',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
	$out = array();
	foreach ( $q->posts as $post ) {
		$out[] = array(
			'level'           => (string) get_post_meta( $post->ID, '_cm_level', true ),
			'format'          => (string) get_post_meta( $post->ID, '_cm_format', true ) ?: 'online',
			'name'            => get_the_title( $post ),
			'date'            => (string) get_post_meta( $post->ID, '_cm_date', true ),
			'days'            => (string) get_post_meta( $post->ID, '_cm_days', true ),
			'sessionsPerWeek' => (int) get_post_meta( $post->ID, '_cm_sessions_per_week', true ),
			'time'            => (string) get_post_meta( $post->ID, '_cm_time', true ),
			'size'            => (string) get_post_meta( $post->ID, '_cm_size', true ),
		);
	}
	return $out;
}
