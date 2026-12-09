<?php
/**
 * CPT: FAQ
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_content_register_faq_cpt() {
	register_post_type(
		'cm_faq',
		array(
			'labels'              => array(
				'name'          => 'FAQ',
				'singular_name' => 'FAQ',
				'add_new_item'  => 'Thêm FAQ',
				'edit_item'     => 'Sửa FAQ',
				'menu_name'     => 'FAQ',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'checkmate-content',
			'capability_type'     => 'post',
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
		)
	);
}
add_action( 'init', 'cm_content_register_faq_cpt' );

/**
 * @return array[]
 */
function cm_content_get_faqs() {
	$q = new WP_Query(
		array(
			'post_type'      => 'cm_faq',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
	$out = array();
	foreach ( $q->posts as $post ) {
		$out[] = array(
			'q' => get_the_title( $post ),
			'a' => wp_strip_all_tags( $post->post_content ),
		);
	}
	return $out;
}
