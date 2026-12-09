<?php
/**
 * CPT: Feedback / testimonials
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_content_register_feedback_cpt() {
	register_post_type(
		'cm_feedback',
		array(
			'labels'              => array(
				'name'          => 'Feedback',
				'singular_name' => 'Feedback',
				'add_new_item'  => 'Thêm feedback',
				'edit_item'     => 'Sửa feedback',
				'menu_name'     => 'Feedback',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'checkmate-content',
			'capability_type'     => 'post',
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
		)
	);
}
add_action( 'init', 'cm_content_register_feedback_cpt' );

function cm_content_feedback_meta_boxes() {
	add_meta_box( 'cm_feedback_details', 'Chi tiết', 'cm_content_feedback_meta_box_render', 'cm_feedback', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'cm_content_feedback_meta_boxes' );

function cm_content_feedback_meta_box_render( $post ) {
	wp_nonce_field( 'cm_feedback_save', 'cm_feedback_nonce' );
	$location = get_post_meta( $post->ID, '_cm_location', true );
	$rating   = get_post_meta( $post->ID, '_cm_rating', true );
	?>
	<p><label>Địa điểm<br><input class="widefat" name="cm_location" value="<?php echo esc_attr( $location ); ?>"></label></p>
	<p><label>Band / rating (số)<br><input class="widefat" name="cm_rating" value="<?php echo esc_attr( $rating ); ?>" placeholder="7.0"></label></p>
	<p class="description">Tiêu đề = tên học viên. Nội dung editor = lời feedback. Ảnh đại diện = avatar.</p>
	<?php
}

function cm_content_feedback_save_meta( $post_id ) {
	if ( ! isset( $_POST['cm_feedback_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cm_feedback_nonce'] ) ), 'cm_feedback_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'cm_feedback' !== get_post_type( $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_cm_location', sanitize_text_field( wp_unslash( $_POST['cm_location'] ?? '' ) ) );
	update_post_meta( $post_id, '_cm_rating', sanitize_text_field( wp_unslash( $_POST['cm_rating'] ?? '' ) ) );
}
add_action( 'save_post_cm_feedback', 'cm_content_feedback_save_meta' );

/**
 * @return array[]
 */
function cm_content_get_feedback() {
	$q = new WP_Query(
		array(
			'post_type'      => 'cm_feedback',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
	$out = array();
	foreach ( $q->posts as $post ) {
		$thumb = get_the_post_thumbnail_url( $post, 'medium' );
		$out[] = array(
			'name'      => get_the_title( $post ),
			'location'  => (string) get_post_meta( $post->ID, '_cm_location', true ),
			'content'   => wp_strip_all_tags( $post->post_content ),
			'rating'    => (float) get_post_meta( $post->ID, '_cm_rating', true ),
			'image_url' => $thumb ? $thumb : '',
		);
	}
	return $out;
}
