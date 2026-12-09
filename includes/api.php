<?php
/**
 * REST API for landing content.
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_content_register_rest_routes() {
	register_rest_route(
		'checkmate-content/v1',
		'/landing',
		array(
			'methods'             => 'GET',
			'callback'            => 'cm_content_rest_landing',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'cm_content_register_rest_routes' );

/**
 * Build public landing payload.
 *
 * @return WP_REST_Response
 */
function cm_content_rest_landing() {
	$s = cm_content_get_settings();

	$header_menu = array();
	foreach ( cm_content_parse_pipe_lines( $s['header']['menu_items'], 2 ) as $row ) {
		$header_menu[] = array( 'label' => $row[0], 'href' => $row[1] );
	}

	$hero_skills = array();
	foreach ( cm_content_parse_pipe_lines( $s['hero']['skills'], 4 ) as $row ) {
		$hero_skills[] = array(
			'label' => $row[0],
			'value' => $row[1],
			'tone'  => $row[2],
			'width' => $row[3],
		);
	}

	$pain_cards = array();
	foreach ( cm_content_parse_pipe_lines( $s['pain']['cards'], 4 ) as $row ) {
		$pain_cards[] = array(
			'icon'  => $row[0],
			'tone'  => $row[1],
			'title' => $row[2],
			'body'  => $row[3],
		);
	}

	$pos_cards = array();
	foreach ( cm_content_parse_pipe_lines( $s['positioning']['cards'], 5 ) as $row ) {
		$pos_cards[] = array(
			'badge' => $row[0],
			'tone'  => $row[1],
			'title' => $row[2],
			'strong'=> $row[3],
			'body'  => $row[4],
		);
	}

	$system_steps = array();
	foreach ( cm_content_parse_pipe_lines( $s['system']['steps'], 3 ) as $row ) {
		$system_steps[] = array(
			'letter' => $row[0],
			'title'  => $row[1],
			'body'   => $row[2],
		);
	}

	$schedule_filters = array();
	foreach ( cm_content_parse_pipe_lines( $s['schedule']['filters'], 2 ) as $row ) {
		$schedule_filters[] = array( 'label' => $row[0], 'value' => $row[1] );
	}

	$platform_features = array();
	foreach ( cm_content_parse_pipe_lines( $s['platform']['features'], 3 ) as $row ) {
		$platform_features[] = array(
			'title'       => $row[0],
			'tone'        => $row[1],
			'description' => $row[2],
		);
	}
	$line_list = function ( $raw ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $raw ) ) ) );
	};

	$aidemo_skills = array();
	foreach ( array( 'writing', 'speaking', 'listening', 'reading' ) as $skill_key ) {
		$meta = cm_content_parse_pipe_lines( $s['aidemo'][ 'skill_' . $skill_key . '_meta' ], 7 );
		$row  = $meta[0] ?? array( '', '', 'flat', '', '', '', '0' );
		$aidemo_skills[ $skill_key ] = array(
			'label'       => $row[0],
			'score'       => $row[1],
			'tone'        => $row[2],
			'week'        => $row[3],
			'focus'       => $row[4],
			'target'      => $row[5],
			'progress'    => absint( $row[6] ),
			'bottlenecks' => $line_list( $s['aidemo'][ 'skill_' . $skill_key . '_bottlenecks' ] ),
			'actions'     => $line_list( $s['aidemo'][ 'skill_' . $skill_key . '_actions' ] ),
			'task'        => $s['aidemo'][ 'skill_' . $skill_key . '_task' ],
		);
	}

	$platform_students = array();
	foreach ( array( 'a', 'b' ) as $student_key ) {
		$prefix = 'student_' . $student_key . '_';
		$platform_students[] = array(
			'name'         => $s['platform'][ $prefix . 'name' ],
			'tag'          => $s['platform'][ $prefix . 'tag' ],
			'tag_class'    => $s['platform'][ $prefix . 'tag_class' ],
			'metric'       => $s['platform'][ $prefix . 'metric' ],
			'metric_value' => $s['platform'][ $prefix . 'metric_value' ],
			'progress'     => absint( $s['platform'][ $prefix . 'progress' ] ),
			'items'        => $line_list( $s['platform'][ $prefix . 'items' ] ),
		);
	}

	$course_anchors = array();
	foreach ( cm_content_parse_pipe_lines( $s['course_detail']['anchors'], 2 ) as $row ) {
		$course_anchors[] = array( 'label' => $row[0], 'id' => $row[1] );
	}
	$course_faqs = array();
	foreach ( preg_split( '/\s*===\s*/', trim( (string) $s['course_detail']['faqs'] ) ) as $block ) {
		$parts = preg_split( '/\s*---\s*/', trim( $block ), 2 );
		if ( 2 === count( $parts ) && '' !== trim( $parts[0] ) && '' !== trim( $parts[1] ) ) {
			$course_faqs[] = array( 'q' => trim( $parts[0] ), 'a' => trim( $parts[1] ) );
		}
	}

	$proof_steps = array();
	foreach ( cm_content_parse_pipe_lines( $s['proof']['steps'], 3 ) as $row ) {
		$proof_steps[] = array( 'title' => $row[0], 'desc' => $row[1], 'tone' => $row[2] );
	}
	$proof_bars = array();
	foreach ( cm_content_parse_pipe_lines( $s['proof']['chart_bars'], 4 ) as $row ) {
		$proof_bars[] = array( 'label' => $row[0], 'score' => $row[1], 'height' => $row[2], 'tone' => $row[3] );
	}
	$proof_criteria = array();
	foreach ( cm_content_parse_pipe_lines( $s['proof']['criteria'], 3 ) as $row ) {
		$proof_criteria[] = array( 'code' => $row[0], 'score' => $row[1], 'highlight' => '1' === $row[2] );
	}
	$proof_stats = array();
	foreach ( cm_content_parse_pipe_lines( $s['proof']['stats'], 2 ) as $row ) {
		$proof_stats[] = array(
			'value' => $row[0],
			'label' => $row[1],
			'color' => $row[2] ?? '',
		);
	}

	$commitment_items = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $s['commitment']['items'] ) ) ) );

	$contact_current = array();
	foreach ( cm_content_parse_pipe_lines( $s['contact']['current_band_opts'], 2 ) as $row ) {
		$contact_current[] = array( 'value' => $row[0], 'label' => $row[1] );
	}
	$contact_target = array();
	foreach ( cm_content_parse_pipe_lines( $s['contact']['target_opts'], 2 ) as $row ) {
		$contact_target[] = array( 'value' => $row[0], 'label' => $row[1] );
	}
	$contact_pains = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $s['contact']['pain_opts'] ) ) ) );

	$parse_links = function ( $raw ) {
		$links = array();
		foreach ( cm_content_parse_pipe_lines( $raw, 2 ) as $row ) {
			$links[] = array( 'label' => $row[0], 'href' => $row[1] );
		}
		return $links;
	};

	$payload = array(
		'meta'        => array(
			'version' => CM_CONTENT_VERSION,
		),
		'header'      => array(
			'logo_url'       => cm_content_media_url( $s['header']['logo_id'] ),
			'cta_outline'    => $s['header']['cta_outline'],
			'cta_login'      => $s['header']['cta_login'],
			'cta_dashboard'  => $s['header']['cta_dashboard'],
			'menu_items'     => $header_menu,
		),
		'hero'        => array(
			'eyebrow'          => $s['hero']['eyebrow'],
			'title_prefix'     => $s['hero']['title_prefix'],
			'title_mark'       => $s['hero']['title_mark'],
			'title_suffix'     => $s['hero']['title_suffix'],
			'description'      => $s['hero']['description'],
			'cta_primary'      => $s['hero']['cta_primary'],
			'cta_primary_href' => $s['hero']['cta_primary_href'],
			'cta_ghost'        => $s['hero']['cta_ghost'],
			'cta_ghost_href'   => $s['hero']['cta_ghost_href'],
			'strips'           => array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $s['hero']['strips'] ) ) ) ),
			'skills'           => $hero_skills,
			'board_small'      => $s['hero']['board_small'],
			'board_title'      => $s['hero']['board_title'],
			'board_goal_label' => $s['hero']['board_goal_label'],
			'board_goal'       => $s['hero']['board_goal'],
			'insight_label'    => $s['hero']['insight_label'],
			'insight_title'    => $s['hero']['insight_title'],
			'insight_body'     => $s['hero']['insight_body'],
			'action_label'     => $s['hero']['action_label'],
			'action_title'     => $s['hero']['action_title'],
			'action_body'      => $s['hero']['action_body'],
		),
		'pain'        => array(
			'kicker'      => $s['pain']['kicker'],
			'title_line1' => $s['pain']['title_line1'],
			'title_mark'  => $s['pain']['title_mark'],
			'description' => $s['pain']['description'],
			'cta_label'   => $s['pain']['cta_label'],
			'cta_href'    => $s['pain']['cta_href'],
			'cards'       => $pain_cards,
		),
		'positioning' => array(
			'kicker'      => $s['positioning']['kicker'],
			'title_line1' => $s['positioning']['title_line1'],
			'title_line2' => $s['positioning']['title_line2'],
			'description' => $s['positioning']['description'],
			'cards'       => $pos_cards,
		),
		'system'      => array(
			'kicker'      => $s['system']['kicker'],
			'title_line1' => $s['system']['title_line1'],
			'title_line2' => $s['system']['title_line2'],
			'description' => $s['system']['description'],
			'footer'      => $s['system']['footer'],
			'steps'       => $system_steps,
		),
		'aidemo'      => array(
			'kicker'      => $s['aidemo']['kicker'],
			'title_line1' => $s['aidemo']['title_line1'],
			'title_mark'  => $s['aidemo']['title_mark'],
			'description' => $s['aidemo']['description'],
			'cta_label'   => $s['aidemo']['cta_label'],
			'cta_href'    => $s['aidemo']['cta_href'],
			'panel_skills_title'     => $s['aidemo']['panel_skills_title'],
			'panel_skills_hint'      => $s['aidemo']['panel_skills_hint'],
			'panel_bottleneck_title' => $s['aidemo']['panel_bottleneck_title'],
			'panel_teacher_title'    => $s['aidemo']['panel_teacher_title'],
			'panel_teacher_sub'      => $s['aidemo']['panel_teacher_sub'],
			'panel_actions_label'    => $s['aidemo']['panel_actions_label'],
			'panel_task_label'       => $s['aidemo']['panel_task_label'],
			'panel_footer'           => $s['aidemo']['panel_footer'],
			'skills'                 => $aidemo_skills,
		),
		'schedule'    => array(
			'kicker'      => $s['schedule']['kicker'],
			'title'       => $s['schedule']['title'],
			'description' => $s['schedule']['description'],
			'filters'     => $schedule_filters,
			'rows'        => cm_content_get_schedules(),
		),
		'courses_ui'  => $s['courses_ui'],
		'courses'     => cm_content_get_courses(),
		'platform'    => array(
			'kicker'                     => $s['platform']['kicker'],
			'title'                      => $s['platform']['title'],
			'description'                => $s['platform']['description'],
			'features'                   => $platform_features,
			'personalized_kicker'        => $s['platform']['personalized_kicker'],
			'personalized_title_line1'   => $s['platform']['personalized_title_line1'],
			'personalized_title_line2'   => $s['platform']['personalized_title_line2'],
			'personalized_description'   => $s['platform']['personalized_description'],
			'students'                   => $platform_students,
		),
		'proof'       => array(
			'kicker'       => $s['proof']['kicker'],
			'title'        => $s['proof']['title'],
			'description'  => $s['proof']['description'],
			'steps'        => $proof_steps,
			'chart_title'  => $s['proof']['chart_title'],
			'chart_sub'    => $s['proof']['chart_sub'],
			'chart_badge'  => $s['proof']['chart_badge'],
			'chart_bars'   => $proof_bars,
			'chart_in'     => $s['proof']['chart_in'],
			'chart_out'    => $s['proof']['chart_out'],
			'sample_title' => $s['proof']['sample_title'],
			'sample_sub'   => $s['proof']['sample_sub'],
			'sample_badge' => $s['proof']['sample_badge'],
			'sample_label' => $s['proof']['sample_label'],
			'sample_prefix'=> $s['proof']['sample_prefix'],
			'sample_del_1' => $s['proof']['sample_del_1'],
			'sample_ins_1' => $s['proof']['sample_ins_1'],
			'sample_mid'   => $s['proof']['sample_mid'],
			'sample_del_2' => $s['proof']['sample_del_2'],
			'sample_ins_2' => $s['proof']['sample_ins_2'],
			'sample_suffix'=> $s['proof']['sample_suffix'],
			'sample_note'  => $s['proof']['sample_note'],
			'criteria'     => $proof_criteria,
			'stats'        => $proof_stats,
		),
		'feedback'    => array(
			'kicker'      => $s['feedback']['kicker'],
			'title'       => $s['feedback']['title'],
			'description' => $s['feedback']['description'],
			'items'       => cm_content_get_feedback(),
		),
		'teachers'    => array(
			'kicker'      => $s['teachers']['kicker'],
			'title'       => $s['teachers']['title'],
			'description' => $s['teachers']['description'],
			'items'       => cm_content_get_teachers(),
		),
		'commitment'  => array(
			'kicker'      => $s['commitment']['kicker'],
			'title'       => $s['commitment']['title'],
			'description' => $s['commitment']['description'],
			'items'       => $commitment_items,
			'cta_label'   => $s['commitment']['cta_label'],
			'cta_href'    => $s['commitment']['cta_href'],
		),
		'final_cta'   => array(
			'kicker'      => $s['final_cta']['kicker'],
			'title_line1' => $s['final_cta']['title_line1'],
			'title_line2' => $s['final_cta']['title_line2'],
			'description' => $s['final_cta']['description'],
			'pills'       => array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $s['final_cta']['pills'] ) ) ) ),
			'cta_label'   => $s['final_cta']['cta_label'],
		),
		'contact'     => array(
			'kicker'            => $s['contact']['kicker'],
			'title'             => $s['contact']['title'],
			'description'       => $s['contact']['description'],
			'current_band_opts' => $contact_current,
			'target_opts'       => $contact_target,
			'pain_opts'         => $contact_pains,
			'submit_label'      => $s['contact']['submit_label'],
		),
		'faq'         => array(
			'kicker'      => $s['faq']['kicker'],
			'title'       => $s['faq']['title'],
			'description' => $s['faq']['description'],
			'items'       => cm_content_get_faqs(),
		),
		'course_detail' => array(
			'core_benefits'       => $line_list( $s['course_detail']['core_benefits'] ),
			'anchors'             => $course_anchors,
			'promo_label'         => $s['course_detail']['promo_label'],
			'promo_listed_prefix' => $s['course_detail']['promo_listed_prefix'],
			'promo_save_label'    => $s['course_detail']['promo_save_label'],
			'promo_cta_label'     => $s['course_detail']['promo_cta_label'],
			'faqs'                => $course_faqs,
		),
		'consult'      => array(
			'mini_label'          => $s['consult']['mini_label'],
			'title_line1'         => $s['consult']['title_line1'],
			'title_line2'         => $s['consult']['title_line2'],
			'description'         => $s['consult']['description'],
			'badges'              => $line_list( $s['consult']['badges'] ),
			'submit_label'        => $s['consult']['submit_label'],
			'submitting_label'    => $s['consult']['submitting_label'],
			'note'                => $s['consult']['note'],
			'time_slots'          => $line_list( $s['consult']['time_slots'] ),
			'placeholder_name'    => $s['consult']['placeholder_name'],
			'placeholder_phone'   => $s['consult']['placeholder_phone'],
			'placeholder_email'   => $s['consult']['placeholder_email'],
			'placeholder_message' => $s['consult']['placeholder_message'],
		),
		'terms'        => $s['terms'],
		'privacy'      => $s['privacy'],
		'footer'      => array(
			'logo_url'           => cm_content_media_url( $s['footer']['logo_id'] ),
			'tagline_1'          => $s['footer']['tagline_1'],
			'tagline_2'          => $s['footer']['tagline_2'],
			'company'            => $s['footer']['company'],
			'license'            => $s['footer']['license'],
			'col_product_title'  => $s['footer']['col_product_title'],
			'col_product'        => $parse_links( $s['footer']['col_product'] ),
			'col_support_title'  => $s['footer']['col_support_title'],
			'col_support'        => $parse_links( $s['footer']['col_support'] ),
			'col_brand_title'    => $s['footer']['col_brand_title'],
			'col_brand'          => $parse_links( $s['footer']['col_brand'] ),
			'copyright'          => $s['footer']['copyright'],
			'bottom_left'        => $s['footer']['bottom_left'],
			'bottom_right'       => $s['footer']['bottom_right'],
			'zalo_url'           => $s['footer']['zalo_url'],
			'messenger_url'      => $s['footer']['messenger_url'],
			'chat_bubble'        => $s['footer']['chat_bubble'],
		),
	);

	$response = rest_ensure_response( $payload );
	// Always serve fresh CMS content after admin edits (no browser/proxy cache).
	$response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
	$response->header( 'Pragma', 'no-cache' );
	$response->header( 'Expires', '0' );
	return $response;
}
