<?php
/**
 * CPT: Courses
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_content_register_course_cpt() {
	register_post_type(
		'cm_course',
		array(
			'labels'              => array(
				'name'          => 'Courses',
				'singular_name' => 'Course',
				'add_new_item'  => 'Thêm khóa học',
				'edit_item'     => 'Sửa khóa học',
				'menu_name'     => 'Courses',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'checkmate-content',
			'capability_type'     => 'post',
			'supports'            => array( 'title', 'page-attributes' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
		)
	);
}
add_action( 'init', 'cm_content_register_course_cpt' );

function cm_content_course_meta_boxes() {
	add_meta_box( 'cm_course_basics', 'Thông tin cơ bản', 'cm_content_course_basics_render', 'cm_course', 'normal', 'high' );
	add_meta_box( 'cm_course_curriculum', 'Lộ trình học (Curriculum)', 'cm_content_course_curriculum_render', 'cm_course', 'normal', 'default' );
	add_meta_box( 'cm_course_schedules', 'Lịch khai giảng khóa học', 'cm_content_course_schedules_render', 'cm_course', 'normal', 'default' );
	add_meta_box( 'cm_course_skills', 'Skill outcomes (khi outcomeType = skills)', 'cm_content_course_skills_render', 'cm_course', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'cm_content_course_meta_boxes' );

/**
 * Admin CSS/JS for repeater rows on course edit screen.
 *
 * @param string $hook Hook.
 */
function cm_content_course_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'cm_course' !== $screen->post_type ) {
		return;
	}

	wp_add_inline_style(
		'wp-admin',
		'.cm-repeater{margin:0 0 16px}.cm-repeater-item{border:1px solid #c3c4c7;background:#fff;border-radius:4px;padding:12px 14px;margin:0 0 12px;position:relative}
		.cm-repeater-item h4{margin:0 0 10px;padding-right:90px}
		.cm-repeater-item .cm-remove-row{position:absolute;top:10px;right:10px}
		.cm-repeater-item .form-table{margin:0}
		.cm-repeater-item .form-table th{width:140px;padding:8px 10px 8px 0}
		.cm-repeater-item .form-table td{padding:8px 0}
		.cm-repeater-actions{margin:8px 0 0}'
	);

	wp_add_inline_script(
		'jquery',
		"(function($){
			function reindex(list, prefix){
				list.children('.cm-repeater-item').each(function(i){
					$(this).attr('data-index', i);
					$(this).find('h4 .cm-index').text(i+1);
					$(this).find('[name]').each(function(){
						var name = $(this).attr('name');
						if(!name) return;
						$(this).attr('name', name.replace(new RegExp('^'+prefix+'\\\\[\\\\d+\\\\]'), prefix+'['+i+']'));
					});
				});
			}
			$(document).on('click', '.cm-add-row', function(e){
				e.preventDefault();
				var target = $($(this).data('target'));
				var tmpl = $($(this).data('template')).html();
				var index = target.children('.cm-repeater-item').length;
				tmpl = tmpl.replace(/__INDEX__/g, index).replace(/__N__/g, index+1);
				target.append(tmpl);
			});
			$(document).on('click', '.cm-remove-row', function(e){
				e.preventDefault();
				var item = $(this).closest('.cm-repeater-item');
				var list = item.parent();
				var prefix = list.data('prefix');
				item.remove();
				reindex(list, prefix);
			});
		})(jQuery);"
	);
}
add_action( 'admin_enqueue_scripts', 'cm_content_course_admin_assets' );

function cm_content_course_basics_render( $post ) {
	wp_nonce_field( 'cm_course_save', 'cm_course_nonce' );
	$data = cm_content_get_course_meta( $post->ID );
	$fields = array(
		'id'              => 'Course ID (slug)',
		'group'           => 'Group (ielts|core)',
		'groupLabel'      => 'Group label',
		'shortName'       => 'Short name (hiện ở hàng tag)',
		'bandRange'       => 'Band range',
		'inputBand'       => 'Input band',
		'outputBand'      => 'Output band',
		'rating'          => 'Rating',
		'reviewCount'     => 'Review count',
		'duration'        => 'Duration',
		'scheduleDetail'  => 'Schedule detail',
		'classSize'       => 'Class size',
		'format'          => 'Format',
		'originalPrice'   => 'Original price',
		'promoPrice'      => 'Promo price',
		'shortPromoPrice' => 'Short promo price',
		'comboSavings'    => 'Combo savings',
		'nextCourseId'    => 'Next course ID',
		'tagline'         => 'Tagline',
		'targetAudience'  => 'Target audience',
		'outcomeType'     => 'Outcome type (list|skills)',
		'outcomeIntro'    => 'Outcome intro',
		'pillLabel'       => 'Pill label',
	);
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $label ) {
		$val = isset( $data[ $key ] ) ? $data[ $key ] : '';
		if ( is_array( $val ) || is_bool( $val ) ) {
			continue;
		}
		printf(
			'<tr><th>%s</th><td><input class="large-text" name="cm_course[%s]" value="%s"></td></tr>',
			esc_html( $label ),
			esc_attr( $key ),
			esc_attr( (string) $val )
		);
	}
	$best = ! empty( $data['isBestSeller'] );
	echo '<tr><th>Best seller</th><td><label><input type="checkbox" name="cm_course[isBestSeller]" value="1" ' . checked( $best, true, false ) . '> Có</label></td></tr>';
	echo '</tbody></table>';
	$signs = isset( $data['signsToJoin'] ) && is_array( $data['signsToJoin'] ) ? implode( "\n", $data['signsToJoin'] ) : '';
	$highlights = isset( $data['cardHighlights'] ) && is_array( $data['cardHighlights'] ) ? implode( "\n", $data['cardHighlights'] ) : '';
	$outcomes = isset( $data['outcomes'] ) && is_array( $data['outcomes'] ) ? implode( "\n", $data['outcomes'] ) : '';
	?>
	<p><label>Signs to join (mỗi dòng 1 mục)<br><textarea class="large-text" rows="4" name="cm_course_signs"><?php echo esc_textarea( $signs ); ?></textarea></label></p>
	<p><label>Card highlights (mỗi dòng)<br><textarea class="large-text" rows="3" name="cm_course_highlights"><?php echo esc_textarea( $highlights ); ?></textarea></label></p>
	<p><label>Outcomes list (mỗi dòng, dùng khi outcomeType=list)<br><textarea class="large-text" rows="4" name="cm_course_outcomes"><?php echo esc_textarea( $outcomes ); ?></textarea></label></p>
	<?php
}

/**
 * Curriculum repeater.
 *
 * @param WP_Post $post Post.
 */
function cm_content_course_curriculum_render( $post ) {
	$data = cm_content_get_course_meta( $post->ID );
	$rows = isset( $data['curriculum'] ) && is_array( $data['curriculum'] ) ? $data['curriculum'] : array();
	if ( ! $rows ) {
		$rows = array(
			array(
				'phase'       => '',
				'sessions'    => '',
				'focus'       => array(),
				'icpActivity' => '',
				'assessment'  => '',
			),
		);
	}
	?>
	<p class="description">Mỗi khối = 1 giai đoạn. Focus: mỗi dòng 1 ý.</p>
	<div class="cm-repeater" id="cm-curriculum-list" data-prefix="cm_curriculum">
		<?php foreach ( $rows as $i => $row ) : ?>
			<?php cm_content_course_curriculum_row( $i, $row ); ?>
		<?php endforeach; ?>
	</div>
	<p class="cm-repeater-actions">
		<button type="button" class="button cm-add-row" data-target="#cm-curriculum-list" data-template="#cm-curriculum-tmpl">+ Thêm giai đoạn</button>
	</p>
	<script type="text/template" id="cm-curriculum-tmpl">
		<?php
		ob_start();
		cm_content_course_curriculum_row( '__INDEX__', array(
			'phase'       => '',
			'sessions'    => '',
			'focus'       => array(),
			'icpActivity' => '',
			'assessment'  => '',
		), true );
		echo ob_get_clean(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</script>
	<?php
}

/**
 * @param int|string $i Index.
 * @param array      $row Row.
 * @param bool       $tmpl Template mode.
 */
function cm_content_course_curriculum_row( $i, $row, $tmpl = false ) {
	$n     = $tmpl ? '__N__' : ( (int) $i + 1 );
	$phase = (string) ( $row['phase'] ?? '' );
	$sess  = (string) ( $row['sessions'] ?? '' );
	$focus = isset( $row['focus'] ) && is_array( $row['focus'] ) ? implode( "\n", $row['focus'] ) : '';
	$icp   = (string) ( $row['icpActivity'] ?? '' );
	$assess = (string) ( $row['assessment'] ?? '' );
	?>
	<div class="cm-repeater-item" data-index="<?php echo esc_attr( (string) $i ); ?>">
		<h4>Giai đoạn <span class="cm-index"><?php echo esc_html( (string) $n ); ?></span></h4>
		<button type="button" class="button-link-delete cm-remove-row">Xóa</button>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th>Tên giai đoạn</th>
				<td><input class="large-text" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][phase]" value="<?php echo esc_attr( $phase ); ?>" placeholder="Giai đoạn 1: ..."></td>
			</tr>
			<tr>
				<th>Số buổi</th>
				<td><input class="regular-text" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][sessions]" value="<?php echo esc_attr( $sess ); ?>" placeholder="8 buổi"></td>
			</tr>
			<tr>
				<th>Focus (mỗi dòng)</th>
				<td><textarea class="large-text" rows="4" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][focus]"><?php echo esc_textarea( $focus ); ?></textarea></td>
			</tr>
			<tr>
				<th>ICP Activity</th>
				<td><textarea class="large-text" rows="2" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][icpActivity]"><?php echo esc_textarea( $icp ); ?></textarea></td>
			</tr>
			<tr>
				<th>Assessment</th>
				<td><textarea class="large-text" rows="2" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][assessment]"><?php echo esc_textarea( $assess ); ?></textarea></td>
			</tr>
		</tbody></table>
	</div>
	<?php
}

/**
 * Schedules repeater.
 *
 * @param WP_Post $post Post.
 */
function cm_content_course_schedules_render( $post ) {
	$data = cm_content_get_course_meta( $post->ID );
	$rows = isset( $data['schedules'] ) && is_array( $data['schedules'] ) ? $data['schedules'] : array();
	if ( ! $rows ) {
		$rows = array(
			array(
				'code'      => '',
				'days'      => '',
				'time'      => '',
				'startDate' => '',
				'seats'     => '',
				'status'    => 'open',
			),
		);
	}
	?>
	<p class="description">Status gợi ý: <code>open</code>, <code>soon</code>, <code>full</code>.</p>
	<div class="cm-repeater" id="cm-schedules-list" data-prefix="cm_schedules">
		<?php foreach ( $rows as $i => $row ) : ?>
			<?php cm_content_course_schedule_row( $i, $row ); ?>
		<?php endforeach; ?>
	</div>
	<p class="cm-repeater-actions">
		<button type="button" class="button cm-add-row" data-target="#cm-schedules-list" data-template="#cm-schedules-tmpl">+ Thêm lịch</button>
	</p>
	<script type="text/template" id="cm-schedules-tmpl">
		<?php
		ob_start();
		cm_content_course_schedule_row( '__INDEX__', array(
			'code'      => '',
			'days'      => '',
			'time'      => '',
			'startDate' => '',
			'seats'     => '',
			'status'    => 'open',
		), true );
		echo ob_get_clean(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</script>
	<?php
}

/**
 * @param int|string $i Index.
 * @param array      $row Row.
 * @param bool       $tmpl Template.
 */
function cm_content_course_schedule_row( $i, $row, $tmpl = false ) {
	$n = $tmpl ? '__N__' : ( (int) $i + 1 );
	?>
	<div class="cm-repeater-item" data-index="<?php echo esc_attr( (string) $i ); ?>">
		<h4>Lịch <span class="cm-index"><?php echo esc_html( (string) $n ); ?></span></h4>
		<button type="button" class="button-link-delete cm-remove-row">Xóa</button>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th>Mã lớp</th>
				<td><input class="regular-text" name="cm_schedules[<?php echo esc_attr( (string) $i ); ?>][code]" value="<?php echo esc_attr( (string) ( $row['code'] ?? '' ) ); ?>" placeholder="FD-2612A"></td>
			</tr>
			<tr>
				<th>Ngày học</th>
				<td><input class="large-text" name="cm_schedules[<?php echo esc_attr( (string) $i ); ?>][days]" value="<?php echo esc_attr( (string) ( $row['days'] ?? '' ) ); ?>" placeholder="Thứ 2 – Thứ 4 – Thứ 6"></td>
			</tr>
			<tr>
				<th>Giờ học</th>
				<td><input class="regular-text" name="cm_schedules[<?php echo esc_attr( (string) $i ); ?>][time]" value="<?php echo esc_attr( (string) ( $row['time'] ?? '' ) ); ?>" placeholder="19:30 – 21:00"></td>
			</tr>
			<tr>
				<th>Ngày khai giảng</th>
				<td><input class="regular-text" name="cm_schedules[<?php echo esc_attr( (string) $i ); ?>][startDate]" value="<?php echo esc_attr( (string) ( $row['startDate'] ?? '' ) ); ?>" placeholder="14/12/2026"></td>
			</tr>
			<tr>
				<th>Chỗ trống</th>
				<td><input class="regular-text" name="cm_schedules[<?php echo esc_attr( (string) $i ); ?>][seats]" value="<?php echo esc_attr( (string) ( $row['seats'] ?? '' ) ); ?>" placeholder="Còn 3 chỗ"></td>
			</tr>
			<tr>
				<th>Status</th>
				<td>
					<select name="cm_schedules[<?php echo esc_attr( (string) $i ); ?>][status]">
						<?php
						$status = (string) ( $row['status'] ?? 'open' );
						foreach ( array( 'open', 'soon', 'full' ) as $opt ) {
							printf( '<option value="%1$s" %2$s>%1$s</option>', esc_attr( $opt ), selected( $status, $opt, false ) );
						}
						?>
					</select>
				</td>
			</tr>
		</tbody></table>
	</div>
	<?php
}

/**
 * Skill outcomes repeater.
 *
 * @param WP_Post $post Post.
 */
function cm_content_course_skills_render( $post ) {
	$data = cm_content_get_course_meta( $post->ID );
	$rows = isset( $data['skillOutcomes'] ) && is_array( $data['skillOutcomes'] ) ? $data['skillOutcomes'] : array();
	?>
	<p class="description">Chỉ dùng khi Outcome type = <code>skills</code>. Color gợi ý: <code>emerald</code>, <code>forest</code>, <code>coral</code>, <code>teal</code>. Points: mỗi dòng 1 ý.</p>
	<div class="cm-repeater" id="cm-skills-list" data-prefix="cm_skills">
		<?php foreach ( $rows as $i => $row ) : ?>
			<?php cm_content_course_skill_row( $i, $row ); ?>
		<?php endforeach; ?>
	</div>
	<p class="cm-repeater-actions">
		<button type="button" class="button cm-add-row" data-target="#cm-skills-list" data-template="#cm-skills-tmpl">+ Thêm skill</button>
	</p>
	<script type="text/template" id="cm-skills-tmpl">
		<?php
		ob_start();
		cm_content_course_skill_row( '__INDEX__', array(
			'skill'  => '',
			'badge'  => '',
			'color'  => 'teal',
			'points' => array(),
		), true );
		echo ob_get_clean(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</script>
	<?php
}

/**
 * @param int|string $i Index.
 * @param array      $row Row.
 * @param bool       $tmpl Template.
 */
function cm_content_course_skill_row( $i, $row, $tmpl = false ) {
	$n      = $tmpl ? '__N__' : ( (int) $i + 1 );
	$points = isset( $row['points'] ) && is_array( $row['points'] ) ? implode( "\n", $row['points'] ) : '';
	?>
	<div class="cm-repeater-item" data-index="<?php echo esc_attr( (string) $i ); ?>">
		<h4>Skill <span class="cm-index"><?php echo esc_html( (string) $n ); ?></span></h4>
		<button type="button" class="button-link-delete cm-remove-row">Xóa</button>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th>Skill</th>
				<td><input class="regular-text" name="cm_skills[<?php echo esc_attr( (string) $i ); ?>][skill]" value="<?php echo esc_attr( (string) ( $row['skill'] ?? '' ) ); ?>" placeholder="Listening"></td>
			</tr>
			<tr>
				<th>Badge</th>
				<td><input class="regular-text" name="cm_skills[<?php echo esc_attr( (string) $i ); ?>][badge]" value="<?php echo esc_attr( (string) ( $row['badge'] ?? '' ) ); ?>" placeholder="6.5+"></td>
			</tr>
			<tr>
				<th>Color</th>
				<td><input class="regular-text" name="cm_skills[<?php echo esc_attr( (string) $i ); ?>][color]" value="<?php echo esc_attr( (string) ( $row['color'] ?? 'teal' ) ); ?>" placeholder="teal"></td>
			</tr>
			<tr>
				<th>Points (mỗi dòng)</th>
				<td><textarea class="large-text" rows="4" name="cm_skills[<?php echo esc_attr( (string) $i ); ?>][points]"><?php echo esc_textarea( $points ); ?></textarea></td>
			</tr>
		</tbody></table>
	</div>
	<?php
}

/**
 * @param int $post_id Post ID.
 * @return array
 */
function cm_content_get_course_meta( $post_id ) {
	$raw = get_post_meta( $post_id, '_cm_course_data', true );
	if ( is_array( $raw ) ) {
		return $raw;
	}
	if ( is_string( $raw ) && $raw ) {
		$decoded = json_decode( $raw, true );
		return is_array( $decoded ) ? $decoded : array();
	}
	return array();
}

/**
 * Split textarea lines to array.
 *
 * @param string $raw Raw.
 * @return string[]
 */
function cm_content_lines_to_array( $raw ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $raw ) ) ) );
}

function cm_content_course_save_meta( $post_id ) {
	if ( ! isset( $_POST['cm_course_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cm_course_nonce'] ) ), 'cm_course_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'cm_course' !== get_post_type( $post_id ) ) {
		return;
	}

	$existing = cm_content_get_course_meta( $post_id );
	$in       = isset( $_POST['cm_course'] ) && is_array( $_POST['cm_course'] ) ? wp_unslash( $_POST['cm_course'] ) : array();

	foreach ( $in as $key => $val ) {
		if ( 'isBestSeller' === $key ) {
			continue;
		}
		$key = sanitize_key( $key );
		if ( in_array( $key, array( 'tagline', 'targetAudience', 'outcomeIntro', 'comboSavings', 'scheduleDetail', 'format' ), true ) ) {
			$existing[ $key ] = sanitize_textarea_field( $val );
		} else {
			$existing[ $key ] = sanitize_text_field( $val );
		}
	}
	$existing['name']         = get_the_title( $post_id );
	$existing['isBestSeller'] = ! empty( $in['isBestSeller'] );
	$existing['reviewCount']  = isset( $existing['reviewCount'] ) ? (int) $existing['reviewCount'] : 0;

	$existing['signsToJoin']    = cm_content_lines_to_array( wp_unslash( $_POST['cm_course_signs'] ?? '' ) );
	$existing['cardHighlights'] = cm_content_lines_to_array( wp_unslash( $_POST['cm_course_highlights'] ?? '' ) );
	$existing['outcomes']       = cm_content_lines_to_array( wp_unslash( $_POST['cm_course_outcomes'] ?? '' ) );

	$curriculum_in = isset( $_POST['cm_curriculum'] ) && is_array( $_POST['cm_curriculum'] ) ? wp_unslash( $_POST['cm_curriculum'] ) : array();
	$curriculum    = array();
	foreach ( $curriculum_in as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$phase = sanitize_text_field( $row['phase'] ?? '' );
		if ( '' === $phase && '' === trim( (string) ( $row['sessions'] ?? '' ) ) ) {
			continue;
		}
		$curriculum[] = array(
			'phase'       => $phase,
			'sessions'    => sanitize_text_field( $row['sessions'] ?? '' ),
			'focus'       => cm_content_lines_to_array( $row['focus'] ?? '' ),
			'icpActivity' => sanitize_textarea_field( $row['icpActivity'] ?? '' ),
			'assessment'  => sanitize_textarea_field( $row['assessment'] ?? '' ),
		);
	}
	$existing['curriculum'] = $curriculum;

	$schedules_in = isset( $_POST['cm_schedules'] ) && is_array( $_POST['cm_schedules'] ) ? wp_unslash( $_POST['cm_schedules'] ) : array();
	$schedules    = array();
	foreach ( $schedules_in as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$code = sanitize_text_field( $row['code'] ?? '' );
		$days = sanitize_text_field( $row['days'] ?? '' );
		if ( '' === $code && '' === $days ) {
			continue;
		}
		$status = sanitize_key( $row['status'] ?? 'open' );
		if ( ! in_array( $status, array( 'open', 'soon', 'full' ), true ) ) {
			$status = 'open';
		}
		$schedules[] = array(
			'code'      => $code,
			'days'      => $days,
			'time'      => sanitize_text_field( $row['time'] ?? '' ),
			'startDate' => sanitize_text_field( $row['startDate'] ?? '' ),
			'seats'     => sanitize_text_field( $row['seats'] ?? '' ),
			'status'    => $status,
		);
	}
	$existing['schedules'] = $schedules;

	$skills_in = isset( $_POST['cm_skills'] ) && is_array( $_POST['cm_skills'] ) ? wp_unslash( $_POST['cm_skills'] ) : array();
	$skills    = array();
	foreach ( $skills_in as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$skill = sanitize_text_field( $row['skill'] ?? '' );
		if ( '' === $skill ) {
			continue;
		}
		$skills[] = array(
			'skill'  => $skill,
			'badge'  => sanitize_text_field( $row['badge'] ?? '' ),
			'color'  => sanitize_key( $row['color'] ?? 'teal' ),
			'points' => cm_content_lines_to_array( $row['points'] ?? '' ),
		);
	}
	$existing['skillOutcomes'] = $skills;

	update_post_meta( $post_id, '_cm_course_data', $existing );
	if ( ! empty( $existing['id'] ) ) {
		update_post_meta( $post_id, '_cm_course_id', sanitize_title( $existing['id'] ) );
	}
}
add_action( 'save_post_cm_course', 'cm_content_course_save_meta' );

/**
 * @return array[]
 */
function cm_content_get_courses() {
	$q = new WP_Query(
		array(
			'post_type'      => 'cm_course',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
	$out = array();
	foreach ( $q->posts as $post ) {
		$data = cm_content_get_course_meta( $post->ID );
		if ( empty( $data['id'] ) ) {
			$data['id'] = (string) get_post_meta( $post->ID, '_cm_course_id', true );
		}
		if ( empty( $data['name'] ) ) {
			$data['name'] = get_the_title( $post );
		}
		if ( ! empty( $data['id'] ) ) {
			$out[] = $data;
		}
	}
	return $out;
}
