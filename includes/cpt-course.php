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
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
		)
	);
}
add_action( 'init', 'cm_content_register_course_cpt' );

/**
 * Label featured image as course cover.
 */
function cm_content_course_thumbnail_labels( $labels ) {
	$labels->featured_image        = 'Ảnh cover khóa học';
	$labels->set_featured_image    = 'Chọn ảnh cover';
	$labels->remove_featured_image = 'Xóa ảnh cover';
	$labels->use_featured_image    = 'Dùng làm ảnh cover';
	return $labels;
}
add_filter( 'post_type_labels_cm_course', 'cm_content_course_thumbnail_labels' );

function cm_content_course_meta_boxes() {
	add_meta_box( 'cm_course_basics', 'Thông tin cơ bản', 'cm_content_course_basics_render', 'cm_course', 'normal', 'high' );
	add_meta_box( 'cm_course_curriculum', 'Nội dung chương trình học', 'cm_content_course_curriculum_render', 'cm_course', 'normal', 'default' );
	add_meta_box( 'cm_course_schedules', 'Lịch khai giảng khóa học', 'cm_content_course_schedules_render', 'cm_course', 'normal', 'default' );
	add_meta_box( 'cm_course_skills', 'Mục tiêu theo từng kỹ năng', 'cm_content_course_skills_render', 'cm_course', 'normal', 'default' );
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

	wp_enqueue_editor();

	wp_add_inline_style(
		'wp-admin',
		'.cm-repeater{margin:0 0 16px}.cm-repeater-item{border:1px solid #c3c4c7;background:#fff;border-radius:4px;padding:12px 14px;margin:0 0 12px;position:relative}
		.cm-repeater-item h4{margin:0 0 10px;padding-right:90px}
		.cm-repeater-item .cm-remove-row{position:absolute;top:10px;right:10px}
		.cm-repeater-item .form-table{margin:0}
		.cm-repeater-item .form-table th{width:140px;padding:8px 10px 8px 0}
		.cm-repeater-item .form-table td{padding:8px 0}
		.cm-repeater-actions{margin:8px 0 0}
		.cm-sections-list{margin:8px 0 0;padding:10px;background:#f6f7f7;border:1px solid #dcdcde;border-radius:4px}
		.cm-section-item{background:#fff;border:1px solid #c3c4c7;border-radius:4px;padding:10px 12px;margin:0 0 10px;position:relative}
		.cm-section-item h5{margin:0 0 8px;padding-right:70px;font-size:13px}
		.cm-section-item .cm-remove-section{position:absolute;top:8px;right:8px}
		.cm-rich-wrap{max-width:100%}.cm-rich-wrap .wp-editor-wrap{margin-top:4px}'
	);

	wp_add_inline_script(
		'jquery',
		'(function($){
			function uid(prefix){
				return (prefix||"cm-rich")+"-"+Date.now().toString(36)+"-"+Math.random().toString(36).slice(2,7);
			}
			function destroyRich(root){
				root.find("textarea.cm-rich-editor").each(function(){
					if(!this.id||!window.wp||!wp.editor) return;
					try{ wp.editor.remove(this.id); }catch(e){}
				});
			}
			function initRich(root){
				if(!window.wp||!wp.editor) return;
				root.find("textarea.cm-rich-editor").each(function(){
					if(!this.id){ this.id = uid(); }
					if(window.tinymce && tinymce.get(this.id)) return;
					wp.editor.initialize(this.id, {
						tinymce: {
							wpautop: true,
							plugins: "lists link paste",
							toolbar1: "bold italic bullist numlist link unlink undo redo",
							toolbar2: "",
							height: 160
						},
						quicktags: true,
						mediaButtons: false
					});
				});
			}
			function reindex(list, prefix){
				list.children(".cm-repeater-item").each(function(i){
					$(this).attr("data-index", i);
					$(this).find("> h4 .cm-index").text(i+1);
					$(this).find("[name]").each(function(){
						var name = $(this).attr("name");
						if(!name) return;
						$(this).attr("name", name.replace(new RegExp("^"+prefix+"\\\\[\\\\d+\\\\]"), prefix+"["+i+"]"));
					});
				});
			}
			function renumberCurriculum(){
				$("#cm-curriculum-list > .cm-repeater-item").each(function(i){
					$(this).find("> h4 .cm-index").text(i+1);
					$(this).find(".cm-sections-list > .cm-section-item").each(function(si){
						$(this).find("h5 .cm-sindex").text(si+1);
					});
				});
			}
			function nextIndex(list){
				var max = -1;
				list.children(".cm-repeater-item").each(function(){
					var i = parseInt($(this).attr("data-index"), 10);
					if(!isNaN(i) && i > max) max = i;
				});
				return max + 1;
			}
			$(function(){ initRich($(document)); });
			$(document).on("click", ".cm-add-row", function(e){
				e.preventDefault();
				var target = $($(this).data("target"));
				var tmpl = $($(this).data("template")).html();
				var index = target.is("#cm-curriculum-list") ? nextIndex(target) : target.children(".cm-repeater-item").length;
				tmpl = tmpl.replace(/__INDEX__/g, index).replace(/__N__/g, index+1)
					.replace(/__SINDEX__/g, "0").replace(/__SN__/g, "1")
					.replace(/__EDITOR_ID__/g, function(){ return uid(); });
				var row = $(tmpl);
				target.append(row);
				initRich(row);
			});
			$(document).on("click", ".cm-add-section", function(e){
				e.preventDefault();
				var item = $(this).closest(".cm-curriculum-item");
				var list = item.find(".cm-sections-list");
				var modIndex = item.attr("data-index");
				var max = -1;
				list.children(".cm-section-item").each(function(){
					var name = $(this).find("[name]").first().attr("name") || "";
					var m = name.match(/\[sections\]\[(\d+)\]/);
					if(m){ max = Math.max(max, parseInt(m[1], 10)); }
				});
				var sIndex = max + 1;
				var tmpl = $("#cm-curriculum-section-tmpl").html()
					.replace(/__INDEX__/g, modIndex)
					.replace(/__SINDEX__/g, sIndex)
					.replace(/__SN__/g, sIndex+1)
					.replace(/__EDITOR_ID__/g, function(){ return uid(); });
				var sec = $(tmpl);
				list.append(sec);
				initRich(sec);
			});
			$(document).on("click", ".cm-remove-section", function(e){
				e.preventDefault();
				var sec = $(this).closest(".cm-section-item");
				destroyRich(sec);
				sec.remove();
			});
			$(document).on("click", ".cm-remove-row", function(e){
				e.preventDefault();
				var item = $(this).closest(".cm-repeater-item");
				var list = item.parent();
				var prefix = list.data("prefix");
				destroyRich(item);
				item.remove();
				if(list.is("#cm-curriculum-list")){
					renumberCurriculum();
					return;
				}
				if(prefix){ reindex(list, prefix); }
			});
			$("#post").on("submit", function(){
				if(window.tinymce){ tinymce.triggerSave(); }
			});
		})(jQuery);'
	);
}
add_action( 'admin_enqueue_scripts', 'cm_content_course_admin_assets' );

function cm_content_course_basics_render( $post ) {
	wp_nonce_field( 'cm_course_save', 'cm_course_nonce' );
	$data = cm_content_get_course_meta( $post->ID );
	$fields = array(
		'id'              => array( 'Mã khóa', 'Dùng trong đường dẫn trang khóa. Chỉ đổi khi thật sự cần.' ),
		'groupLabel'      => array( 'Tên nhóm hiện trên thẻ', '' ),
		'shortName'       => array( 'Tên ngắn', 'Hiện ở hàng nhãn và trong một số tiêu đề.' ),
		'bandRange'       => array( 'Khoảng band', '' ),
		'inputBand'       => array( 'Trình độ đầu vào', '' ),
		'outputBand'      => array( 'Mục tiêu đầu ra', '' ),
		'rating'          => array( 'Điểm đánh giá', '' ),
		'reviewCount'     => array( 'Số học viên đã học', '' ),
		'duration'        => array( 'Thời lượng', '' ),
		'scheduleDetail'  => array( 'Lịch và giờ học', '' ),
		'classSize'       => array( 'Sĩ số lớp', '' ),
		'format'          => array( 'Hình thức học', '' ),
		'originalPrice'   => array( 'Học phí gốc', '' ),
		'promoPrice'      => array( 'Học phí ưu đãi', '' ),
		'promoLabel'      => array( 'Nhãn ưu đãi', 'Ví dụ: Học phí ưu đãi tháng 12' ),
		'shortPromoPrice' => array( 'Học phí ưu đãi dạng ngắn', 'Ví dụ: 3.29tr' ),
		'comboSavings'    => array( 'Ưu đãi khi học combo', '' ),
		'tagline'         => array( 'Câu giới thiệu ngắn', '' ),
		'targetAudience'  => array( 'Đối tượng phù hợp', '' ),
		'outcomeIntro'    => array( 'Đoạn mở đầu mục tiêu đầu ra', '' ),
		'pillLabel'       => array( 'Nhãn nhỏ trên thẻ khóa', '' ),
	);

	$group = (string) ( $data['group'] ?? 'ielts' );
	$next  = (string) ( $data['nextCourseId'] ?? '' );
	echo '<table class="form-table"><tbody>';
	echo '<tr><th>Nhóm khóa</th><td><select name="cm_course[group]">';
	foreach ( array( 'ielts' => 'Luyện thi IELTS', 'core' => 'Khóa nền tảng' ) as $opt => $label ) {
		printf( '<option value="%s" %s>%s</option>', esc_attr( $opt ), selected( $group, $opt, false ), esc_html( $label ) );
	}
	if ( '' !== $group && ! in_array( $group, array( 'ielts', 'core' ), true ) ) {
		printf( '<option value="%s" selected>%s</option>', esc_attr( $group ), esc_html( $group ) );
	}
	echo '</select></td></tr>';

	foreach ( $fields as $key => $meta ) {
		$val = isset( $data[ $key ] ) ? $data[ $key ] : '';
		if ( is_array( $val ) || is_bool( $val ) ) {
			continue;
		}
		$long = in_array( $key, array( 'tagline', 'targetAudience', 'outcomeIntro', 'scheduleDetail', 'format', 'comboSavings' ), true );
		echo '<tr><th>' . esc_html( $meta[0] ) . '</th><td>';
		if ( $long ) {
			printf( '<textarea class="large-text" rows="3" name="cm_course[%s]">%s</textarea>', esc_attr( $key ), esc_textarea( (string) $val ) );
		} else {
			printf( '<input class="large-text" name="cm_course[%s]" value="%s">', esc_attr( $key ), esc_attr( (string) $val ) );
		}
		if ( $meta[1] ) {
			echo '<p class="description">' . esc_html( $meta[1] ) . '</p>';
		}
		echo '</td></tr>';
	}

	echo '<tr><th>Khóa học tiếp theo</th><td><select name="cm_course[nextCourseId]"><option value="">Không có</option>';
	$found_next = '' === $next;
	foreach ( get_posts( array( 'post_type' => 'cm_course', 'post_status' => 'any', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $other ) {
		if ( (int) $other->ID === (int) $post->ID ) {
			continue;
		}
		$oid = (string) get_post_meta( $other->ID, '_cm_course_id', true );
		if ( '' === $oid ) {
			continue;
		}
		if ( $oid === $next ) {
			$found_next = true;
		}
		printf( '<option value="%s" %s>%s</option>', esc_attr( $oid ), selected( $next, $oid, false ), esc_html( get_the_title( $other ) ) );
	}
	if ( ! $found_next ) {
		printf( '<option value="%s" selected>%s</option>', esc_attr( $next ), esc_html( $next ) );
	}
	echo '</select><p class="description">Khóa được gợi ý ở cuối trang chi tiết.</p></td></tr>';

	$best = ! empty( $data['isBestSeller'] );
	echo '<tr><th>Khóa nổi bật</th><td><label><input type="checkbox" name="cm_course[isBestSeller]" value="1" ' . checked( $best, true, false ) . '> Hiện huy hiệu Best Seller</label></td></tr>';
	echo '</tbody></table>';
	if ( ! empty( $data['outcomeType'] ) ) {
		printf( '<input type="hidden" name="cm_course[outcomeType]" value="%s">', esc_attr( (string) $data['outcomeType'] ) );
	}
	$signs = isset( $data['signsToJoin'] ) && is_array( $data['signsToJoin'] ) ? implode( "\n", $data['signsToJoin'] ) : '';
	$highlights = isset( $data['cardHighlights'] ) && is_array( $data['cardHighlights'] ) ? implode( "\n", $data['cardHighlights'] ) : '';
	$outcomes = isset( $data['outcomes'] ) && is_array( $data['outcomes'] ) ? implode( "\n", $data['outcomes'] ) : '';
	?>
	<p><label>Dấu hiệu nên đăng ký<br><span class="description">Mỗi dòng một ý.</span><br><textarea class="large-text" rows="4" name="cm_course_signs"><?php echo esc_textarea( $signs ); ?></textarea></label></p>
	<p><label>Điểm nổi bật trên thẻ khóa<br><span class="description">Mỗi dòng một ý.</span><br><textarea class="large-text" rows="3" name="cm_course_highlights"><?php echo esc_textarea( $highlights ); ?></textarea></label></p>
	<p><label>Danh sách mục tiêu đầu ra<br><span class="description">Mỗi dòng một ý. Nếu khóa cũng có mục tiêu theo kỹ năng, trang sẽ hiện cả hai.</span><br><textarea class="large-text" rows="4" name="cm_course_outcomes"><?php echo esc_textarea( $outcomes ); ?></textarea></label></p>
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
				'phase'           => '',
				'sessions'        => '',
				'objectivesHtml'  => '',
				'sections'        => array(
					array(
						'title'    => '',
						'bodyHtml' => '',
					),
				),
			),
		);
	}
	?>
	<p class="description">Mỗi khối = 1 module (vd. IELTS Listening). Dùng editor để bôi đậm / in nghiêng / danh sách lồng nhau — không bắt buộc mỗi dòng là 1 gạch đầu dòng.</p>
	<div class="cm-repeater" id="cm-curriculum-list" data-prefix="cm_curriculum">
		<?php foreach ( $rows as $i => $row ) : ?>
			<?php cm_content_course_curriculum_row( $i, cm_content_normalize_curriculum_module( $row ) ); ?>
		<?php endforeach; ?>
	</div>
	<p class="cm-repeater-actions">
		<button type="button" class="button cm-add-row" data-target="#cm-curriculum-list" data-template="#cm-curriculum-tmpl">+ Thêm module</button>
	</p>
	<script type="text/template" id="cm-curriculum-tmpl">
		<?php
		ob_start();
		cm_content_course_curriculum_row(
			'__INDEX__',
			array(
				'phase'          => '',
				'sessions'       => '',
				'objectivesHtml' => '',
				'sections'       => array(
					array(
						'title'    => '',
						'bodyHtml' => '',
					),
				),
			),
			true
		);
		echo ob_get_clean(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</script>
	<script type="text/template" id="cm-curriculum-section-tmpl">
		<?php
		ob_start();
		cm_content_course_curriculum_section_row( '__INDEX__', '__SINDEX__', array( 'title' => '', 'bodyHtml' => '' ), true );
		echo ob_get_clean(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	</script>
	<?php
}

/**
 * @param int|string $i Index.
 * @param array      $row Row (normalized).
 * @param bool       $tmpl Template mode.
 */
function cm_content_course_curriculum_row( $i, $row, $tmpl = false ) {
	$n       = $tmpl ? '__N__' : ( (int) $i + 1 );
	$phase   = (string) ( $row['phase'] ?? '' );
	$sess    = (string) ( $row['sessions'] ?? '' );
	$obj     = (string) ( $row['objectivesHtml'] ?? '' );
	$sections = isset( $row['sections'] ) && is_array( $row['sections'] ) ? $row['sections'] : array();
	if ( ! $sections ) {
		$sections = array(
			array(
				'title'    => '',
				'bodyHtml' => '',
			),
		);
	}
	$obj_id = $tmpl ? '__EDITOR_ID__' : ( 'cm-obj-' . $i . '-' . wp_unique_id() );
	?>
	<div class="cm-repeater-item cm-curriculum-item" data-index="<?php echo esc_attr( (string) $i ); ?>">
		<h4>Module <span class="cm-index"><?php echo esc_html( (string) $n ); ?></span></h4>
		<button type="button" class="button-link-delete cm-remove-row">Xóa</button>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th>Tên module</th>
				<td><input class="large-text" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][phase]" value="<?php echo esc_attr( $phase ); ?>" placeholder="IELTS Listening"></td>
			</tr>
			<tr>
				<th>Số buổi</th>
				<td><input class="regular-text" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][sessions]" value="<?php echo esc_attr( $sess ); ?>" placeholder="5 buổi"></td>
			</tr>
			<tr>
				<th>Mục tiêu</th>
				<td class="cm-rich-wrap">
					<textarea id="<?php echo esc_attr( $obj_id ); ?>" class="cm-rich-editor large-text" rows="5" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][objectivesHtml]"><?php echo esc_textarea( $obj ); ?></textarea>
				</td>
			</tr>
		</tbody></table>
		<p><strong>Nội dung khóa học</strong> (accordion con)</p>
		<div class="cm-sections-list">
			<?php foreach ( $sections as $si => $sec ) : ?>
				<?php cm_content_course_curriculum_section_row( $i, $tmpl ? '__SINDEX__' : $si, $sec, $tmpl && 0 === (int) $si ); ?>
			<?php endforeach; ?>
		</div>
		<p class="cm-repeater-actions">
			<button type="button" class="button cm-add-section">+ Thêm mục nội dung</button>
		</p>
	</div>
	<?php
}

/**
 * @param int|string $i Module index.
 * @param int|string $si Section index.
 * @param array      $sec Section.
 * @param bool       $tmpl Template mode.
 */
function cm_content_course_curriculum_section_row( $i, $si, $sec, $tmpl = false ) {
	$sn    = $tmpl ? '__SN__' : ( (int) $si + 1 );
	$title = (string) ( $sec['title'] ?? '' );
	$body  = (string) ( $sec['bodyHtml'] ?? '' );
	$ed_id = $tmpl ? '__EDITOR_ID__' : ( 'cm-sec-' . $i . '-' . $si . '-' . wp_unique_id() );
	?>
	<div class="cm-section-item">
		<h5>Mục <span class="cm-sindex"><?php echo esc_html( (string) $sn ); ?></span></h5>
		<button type="button" class="button-link-delete cm-remove-section">Xóa</button>
		<p>
			<label>Tiêu đề<br>
				<input class="large-text" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][sections][<?php echo esc_attr( (string) $si ); ?>][title]" value="<?php echo esc_attr( $title ); ?>" placeholder="Kỹ năng nghe hiểu">
			</label>
		</p>
		<p class="cm-rich-wrap">
			<label>Nội dung<br>
				<textarea id="<?php echo esc_attr( $ed_id ); ?>" class="cm-rich-editor large-text" rows="5" name="cm_curriculum[<?php echo esc_attr( (string) $i ); ?>][sections][<?php echo esc_attr( (string) $si ); ?>][bodyHtml]"><?php echo esc_textarea( $body ); ?></textarea>
			</label>
		</p>
	</div>
	<?php
}

/**
 * Course schedule list. Classes are edited in the shared schedule list.
 *
 * @param WP_Post $post Post.
 */
function cm_content_course_schedules_render( $post ) {
	$data      = cm_content_get_course_meta( $post->ID );
	$course_id = (string) ( $data['id'] ?? get_post_meta( $post->ID, '_cm_course_id', true ) );
	$rows      = array();
	if ( $course_id ) {
		foreach ( get_posts( array( 'post_type' => 'cm_schedule', 'post_status' => array( 'publish', 'draft', 'private', 'pending' ), 'posts_per_page' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC' ) ) ) as $schedule_post ) {
			if ( ! in_array( $course_id, cm_content_schedule_course_ids( $schedule_post->ID ), true ) ) {
				continue;
			}
			$row           = cm_content_schedule_course_row( $schedule_post );
			$row['edit']   = get_edit_post_link( $schedule_post->ID, 'raw' );
			$row['status_label'] = 'publish' === $schedule_post->post_status ? '' : $schedule_post->post_status;
			$rows[]        = $row;
		}
	}
	$add_url   = admin_url( 'post-new.php?post_type=cm_schedule' . ( $course_id ? '&cm_course=' . rawurlencode( $course_id ) : '' ) );
	$list_url  = admin_url( 'edit.php?post_type=cm_schedule' );
	?>
	<p class="description">Lịch này lấy từ mục Lịch khai giảng. Trang chủ hiện tất cả lớp đã đăng. Trang khóa này chỉ hiện các lớp đã gắn với khóa.</p>
	<?php if ( ! $rows ) : ?>
		<p>Khóa này chưa có lịch khai giảng.</p>
	<?php else : ?>
		<table class="widefat striped">
			<thead>
				<tr>
					<th>Mã lớp</th>
					<th>Lịch học</th>
					<th>Giờ học</th>
					<th>Khai giảng</th>
					<th>Tình trạng</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row['code'] ); ?></td>
						<td><?php echo esc_html( $row['days'] ); ?></td>
						<td><?php echo esc_html( $row['time'] ); ?></td>
						<td><?php echo esc_html( $row['startDate'] ); ?></td>
						<td>
							<?php echo esc_html( $row['seats'] ); ?>
							<?php if ( ! empty( $row['status_label'] ) ) : ?>
								<br><span class="description"><?php echo esc_html( $row['status_label'] ); ?> — chưa hiện trên website</span>
							<?php endif; ?>
						</td>
						<td><?php if ( ! empty( $row['edit'] ) ) : ?><a href="<?php echo esc_url( $row['edit'] ); ?>">Sửa</a><?php endif; ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<p>
		<a class="button button-primary" href="<?php echo esc_url( $add_url ); ?>">Thêm lịch cho khóa này</a>
		<a class="button" href="<?php echo esc_url( $list_url ); ?>">Mở danh sách lịch khai giảng</a>
	</p>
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
	<p class="description">Mỗi thẻ là một kỹ năng. Nếu khóa cũng có danh sách mục tiêu đầu ra, trang sẽ hiện cả hai phần.</p>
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
				<th>Kỹ năng</th>
				<td><input class="regular-text" name="cm_skills[<?php echo esc_attr( (string) $i ); ?>][skill]" value="<?php echo esc_attr( (string) ( $row['skill'] ?? '' ) ); ?>" placeholder="Listening"></td>
			</tr>
			<tr>
				<th>Huy hiệu</th>
				<td><input class="regular-text" name="cm_skills[<?php echo esc_attr( (string) $i ); ?>][badge]" value="<?php echo esc_attr( (string) ( $row['badge'] ?? '' ) ); ?>" placeholder="Tối thiểu 18/40 câu"></td>
			</tr>
			<tr>
				<th>Màu thẻ</th>
				<td>
					<select name="cm_skills[<?php echo esc_attr( (string) $i ); ?>][color]">
						<?php
						$color  = (string) ( $row['color'] ?? 'teal' );
						$tones  = function_exists( 'cm_content_tone_options' ) ? cm_content_tone_options( 'skill' ) : array();
						if ( $color && ! isset( $tones[ $color ] ) ) {
							$tones[ $color ] = array( 'label' => $color );
						}
						foreach ( $tones as $opt => $meta ) {
							printf( '<option value="%s" %s>%s</option>', esc_attr( $opt ), selected( $color, $opt, false ), esc_html( $meta['label'] ) );
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<th>Các ý, mỗi dòng một ý</th>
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

/**
 * Normalize curriculum module: migrate legacy focus/icp/assessment → rich HTML.
 *
 * @param array $row Raw module.
 * @return array{phase:string,sessions:string,objectivesHtml:string,sections:array<int,array{title:string,bodyHtml:string}>}
 */
function cm_content_normalize_curriculum_module( $row ) {
	if ( ! is_array( $row ) ) {
		return array(
			'phase'          => '',
			'sessions'       => '',
			'objectivesHtml' => '',
			'sections'       => array(),
		);
	}

	$phase    = (string) ( $row['phase'] ?? '' );
	$sessions = (string) ( $row['sessions'] ?? '' );
	$objectives = (string) ( $row['objectivesHtml'] ?? '' );

	if ( '' === trim( wp_strip_all_tags( $objectives ) ) && ! empty( $row['focus'] ) && is_array( $row['focus'] ) ) {
		$items = array();
		foreach ( $row['focus'] as $focus_item ) {
			$focus_item = trim( (string) $focus_item );
			if ( '' !== $focus_item ) {
				$items[] = '<li>' . esc_html( $focus_item ) . '</li>';
			}
		}
		if ( $items ) {
			$objectives = '<ul>' . implode( '', $items ) . '</ul>';
		}
	}

	$sections = array();
	if ( ! empty( $row['sections'] ) && is_array( $row['sections'] ) ) {
		foreach ( $row['sections'] as $sec ) {
			if ( ! is_array( $sec ) ) {
				continue;
			}
			$title = sanitize_text_field( (string) ( $sec['title'] ?? '' ) );
			$body  = (string) ( $sec['bodyHtml'] ?? '' );
			if ( '' === $title && '' === trim( wp_strip_all_tags( $body ) ) ) {
				continue;
			}
			$sections[] = array(
				'title'    => $title,
				'bodyHtml' => $body,
			);
		}
	}

	if ( ! $sections ) {
		if ( ! empty( $row['icpActivity'] ) ) {
			$sections[] = array(
				'title'    => 'Hoạt động trên nền tảng ICP',
				'bodyHtml' => '<p>' . nl2br( esc_html( (string) $row['icpActivity'] ) ) . '</p>',
			);
		}
		if ( ! empty( $row['assessment'] ) ) {
			$sections[] = array(
				'title'    => 'Bài đánh giá giai đoạn',
				'bodyHtml' => '<p>' . nl2br( esc_html( (string) $row['assessment'] ) ) . '</p>',
			);
		}
	}

	return array(
		'phase'          => $phase,
		'sessions'       => $sessions,
		'objectivesHtml' => $objectives,
		'sections'       => $sections,
	);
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

	// Keys are camelCase: do not use sanitize_key() here, it lowercases them.
	$allowed = array(
		'id', 'group', 'groupLabel', 'shortName', 'bandRange', 'inputBand', 'outputBand', 'rating', 'reviewCount',
		'duration', 'scheduleDetail', 'classSize', 'format', 'originalPrice', 'promoPrice', 'promoLabel',
		'shortPromoPrice', 'comboSavings', 'nextCourseId', 'tagline', 'targetAudience', 'outcomeType',
		'outcomeIntro', 'pillLabel',
	);
	foreach ( $allowed as $key ) {
		if ( ! isset( $in[ $key ] ) || ! is_scalar( $in[ $key ] ) ) {
			continue;
		}
		$val   = (string) $in[ $key ];
		$lower = strtolower( $key );
		if ( $lower !== $key ) {
			// Drop the stray lowercase copy written by the old save handler.
			unset( $existing[ $lower ] );
		}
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
		$sess  = sanitize_text_field( $row['sessions'] ?? '' );
		$obj   = isset( $row['objectivesHtml'] ) ? wp_kses_post( (string) $row['objectivesHtml'] ) : '';
		$sections_in = isset( $row['sections'] ) && is_array( $row['sections'] ) ? $row['sections'] : array();
		$sections    = array();
		foreach ( $sections_in as $sec ) {
			if ( ! is_array( $sec ) ) {
				continue;
			}
			$title = sanitize_text_field( (string) ( $sec['title'] ?? '' ) );
			$body  = isset( $sec['bodyHtml'] ) ? wp_kses_post( (string) $sec['bodyHtml'] ) : '';
			if ( '' === $title && '' === trim( wp_strip_all_tags( $body ) ) ) {
				continue;
			}
			$sections[] = array(
				'title'    => $title,
				'bodyHtml' => $body,
			);
		}
		if ( '' === $phase && '' === $sess && '' === trim( wp_strip_all_tags( $obj ) ) && ! $sections ) {
			continue;
		}
		$curriculum[] = array(
			'phase'          => $phase,
			'sessions'       => $sess,
			'objectivesHtml' => $obj,
			'sections'       => $sections,
		);
	}
	$existing['curriculum'] = $curriculum;

	// Schedules live on cm_schedule. Keep any previously stored course rows untouched.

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
		$cover = get_the_post_thumbnail_url( $post, 'large' );
		$data['coverUrl'] = $cover ? $cover : '';
		if ( ! empty( $data['curriculum'] ) && is_array( $data['curriculum'] ) ) {
			$data['curriculum'] = array_map( 'cm_content_normalize_curriculum_module', $data['curriculum'] );
		}
		if ( ! empty( $data['id'] ) ) {
			$data['schedules'] = cm_content_get_course_schedules( $data['id'] );
			$out[]             = $data;
		}
	}
	return $out;
}
