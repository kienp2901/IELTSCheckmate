<?php
/**
 * Admin field labels, help text, and structured editors.
 * Stored values stay in the same string format the REST API already reads.
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Color / tone choices shown as Vietnamese dropdowns.
 *
 * @param string $set Option set.
 * @return array<string,array{label:string,color:string}>
 */
function cm_content_tone_options( $set ) {
	$sets = array(
		'benefit'    => array(
			'mint'   => array( 'label' => 'Xanh bạc hà', 'color' => '#7dcea0' ),
			'coral'  => array( 'label' => 'Cam', 'color' => '#ff5a36' ),
			'forest' => array( 'label' => 'Xanh đậm', 'color' => '#0e412f' ),
		),
		'pain'       => array(
			'orange' => array( 'label' => 'Cam', 'color' => '#ff5a36' ),
			'teal'   => array( 'label' => 'Xanh ngọc', 'color' => '#0d9488' ),
			'sun'    => array( 'label' => 'Vàng', 'color' => '#e0a106' ),
		),
		'position'   => array(
			't'  => array( 'label' => 'Cam', 'color' => '#ff5a36' ),
			'ai' => array( 'label' => 'Xanh ngọc', 'color' => '#0d9488' ),
			'b'  => array( 'label' => 'Xanh đậm', 'color' => '#0e412f' ),
		),
		'feature'    => array(
			'teal'   => array( 'label' => 'Xanh ngọc', 'color' => '#0d9488' ),
			'orange' => array( 'label' => 'Cam', 'color' => '#ff5a36' ),
			'sun'    => array( 'label' => 'Vàng', 'color' => '#e0a106' ),
		),
		'trend'      => array(
			'up'   => array( 'label' => 'Đang tăng', 'color' => '#0d9488' ),
			'flat' => array( 'label' => 'Đi ngang', 'color' => '#94a3b8' ),
			'down' => array( 'label' => 'Đang giảm', 'color' => '#ff5a36' ),
		),
		'proof_step' => array(
			'jade'  => array( 'label' => 'Xanh ngọc', 'color' => '#0d9488' ),
			'coral' => array( 'label' => 'Cam, bước kết quả', 'color' => '#ff5a36' ),
		),
		'proof_bar'  => array(
			'muted' => array( 'label' => 'Xám', 'color' => '#94a3b8' ),
			'jade'  => array( 'label' => 'Xanh ngọc', 'color' => '#0d9488' ),
			'dark'  => array( 'label' => 'Xanh đậm', 'color' => '#0e412f' ),
		),
		'stat'       => array(
			''      => array( 'label' => 'Màu chữ thường', 'color' => '#334155' ),
			'coral' => array( 'label' => 'Cam', 'color' => '#ff5a36' ),
		),
		'student'    => array(
			'sun'  => array( 'label' => 'Vàng', 'color' => '#e0a106' ),
			'jade' => array( 'label' => 'Xanh ngọc', 'color' => '#0d9488' ),
		),
		'skill'      => array(
			'emerald' => array( 'label' => 'Xanh lá', 'color' => '#0d9468' ),
			'forest'  => array( 'label' => 'Xanh đậm', 'color' => '#0e412f' ),
			'coral'   => array( 'label' => 'Cam', 'color' => '#ff5a36' ),
			'teal'    => array( 'label' => 'Xanh ngọc', 'color' => '#0d9488' ),
		),
	);
	return $sets[ $set ] ?? array();
}

/**
 * Landing page destinations.
 *
 * @return array<string,string>
 */
function cm_content_landing_destinations() {
	return array(
		'#system'   => 'Hệ thống Checkmate',
		'#schedule' => 'Lịch khai giảng',
		'#courses'  => 'Khóa học',
		'#platform' => 'Nền tảng',
		'#teachers' => 'Giảng viên',
		'#feedback' => 'Học viên',
		'#test'     => 'Bài test đầu vào',
		'#tu-van'   => 'Khối tư vấn cuối trang',
	);
}

/**
 * Footer link destinations, including dialog and legal pages.
 *
 * @return array<string,string>
 */
function cm_content_footer_destinations() {
	return array_merge(
		cm_content_landing_destinations(),
		array(
			'dialog'   => 'Mở form tư vấn',
			'/terms'   => 'Trang Điều khoản',
			'/privacy' => 'Trang Chính sách bảo mật',
		)
	);
}

/**
 * Course detail jump targets. IDs match sections on the course page.
 *
 * @return array<string,string>
 */
function cm_content_course_anchor_targets() {
	return array(
		'detail-audience'   => 'Đối tượng',
		'detail-outcomes'   => 'Mục tiêu đầu ra',
		'detail-curriculum' => 'Lộ trình học',
		'detail-benefits'   => 'Quyền lợi & ICP',
		'detail-schedule'   => 'Lịch khai giảng',
		'detail-tuition'    => 'Học phí',
		'detail-faq'        => 'Câu hỏi thường gặp',
	);
}

/**
 * Course fields the summary table can show.
 *
 * @return array<string,string>
 */
function cm_content_summary_sources() {
	return array(
		'inputBand'      => 'Trình độ đầu vào của khóa',
		'outputBand'     => 'Mục tiêu đầu ra của khóa',
		'duration'       => 'Thời lượng của khóa',
		'scheduleDetail' => 'Lịch và giờ học của khóa',
		'format'         => 'Hình thức học của khóa',
		'classSize'      => 'Sĩ số lớp của khóa',
	);
}

/**
 * Schedule filter values understood by the landing page.
 *
 * @return array<string,string>
 */
function cm_content_schedule_filter_values() {
	return array(
		'all'    => 'Hiện tất cả lớp',
		'2.5'    => 'Lớp band 2.5',
		'3.5'    => 'Lớp band 3.5',
		'4.5'    => 'Lớp band 4.5',
		'5.5'    => 'Lớp band 5.5',
		'6.5+'   => 'Lớp band 6.5+',
		'online' => 'Lớp học online',
	);
}

/**
 * Structured field definitions. Key is "section.field".
 *
 * @return array<string,array>
 */
function cm_content_structured_fields() {
	$link_cols = array(
		array( 'key' => 'label', 'label' => 'Chữ hiện trên menu', 'type' => 'text' ),
		array( 'key' => 'href', 'label' => 'Bấm vào thì đi tới', 'type' => 'dest', 'options' => 'landing' ),
	);
	$footer_cols = array(
		array( 'key' => 'label', 'label' => 'Chữ hiện ở chân trang', 'type' => 'text' ),
		array( 'key' => 'href', 'label' => 'Bấm vào thì đi tới', 'type' => 'dest', 'options' => 'footer' ),
	);

	return array(
		'header.menu_items' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm mục menu',
			'columns' => $link_cols,
		),
		'hero.skills' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm kỹ năng',
			'columns' => array(
				array( 'key' => 'label', 'label' => 'Tên kỹ năng', 'type' => 'text' ),
				array( 'key' => 'value', 'label' => 'Điểm và mũi tên', 'type' => 'text', 'placeholder' => '6.5 ↗' ),
				array( 'key' => 'tone', 'label' => 'Xu hướng', 'type' => 'tone', 'set' => 'trend' ),
				array( 'key' => 'width', 'label' => 'Độ dài thanh', 'type' => 'text', 'placeholder' => '78%' ),
			),
		),
		'pain.cards' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm thẻ',
			'columns' => array(
				array( 'key' => 'icon', 'label' => 'Biểu tượng', 'type' => 'text', 'placeholder' => '🧭 hoặc emoji' ),
				array( 'key' => 'tone', 'label' => 'Màu nền biểu tượng', 'type' => 'tone', 'set' => 'pain' ),
				array( 'key' => 'title', 'label' => 'Tiêu đề', 'type' => 'text' ),
				array( 'key' => 'body', 'label' => 'Mô tả', 'type' => 'textarea' ),
			),
		),
		'positioning.cards' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm thẻ',
			'columns' => array(
				array( 'key' => 'badge', 'label' => 'Chữ trong ô màu', 'type' => 'text', 'placeholder' => 'T' ),
				array( 'key' => 'tone', 'label' => 'Màu ô', 'type' => 'tone', 'set' => 'position' ),
				array( 'key' => 'title', 'label' => 'Tiêu đề', 'type' => 'text' ),
				array( 'key' => 'strong', 'label' => 'Câu nhấn mạnh', 'type' => 'text' ),
				array( 'key' => 'body', 'label' => 'Mô tả', 'type' => 'textarea' ),
			),
		),
		'system.steps' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm bước',
			'columns' => array(
				array( 'key' => 'letter', 'label' => 'Chữ cái', 'type' => 'text', 'placeholder' => 'C' ),
				array( 'key' => 'title', 'label' => 'Tên bước', 'type' => 'text' ),
				array( 'key' => 'body', 'label' => 'Mô tả', 'type' => 'textarea' ),
			),
		),
		'schedule.filters' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm nút lọc',
			'columns' => array(
				array( 'key' => 'label', 'label' => 'Chữ trên nút', 'type' => 'text' ),
				array( 'key' => 'value', 'label' => 'Lọc theo', 'type' => 'choice', 'options' => 'schedule_filter' ),
			),
		),
		'platform.features' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm mục',
			'columns' => array(
				array( 'key' => 'title', 'label' => 'Tiêu đề', 'type' => 'text', 'help' => 'Giữ đúng tên hiện tại nếu muốn giữ biểu tượng: Live Class, AI Practice, Skill Tracking, Progress Evaluation.' ),
				array( 'key' => 'tone', 'label' => 'Màu biểu tượng', 'type' => 'tone', 'set' => 'feature' ),
				array( 'key' => 'description', 'label' => 'Mô tả', 'type' => 'textarea' ),
			),
		),
		'aidemo.skill_writing_meta'   => cm_content_aidemo_meta_schema(),
		'aidemo.skill_speaking_meta'  => cm_content_aidemo_meta_schema(),
		'aidemo.skill_listening_meta' => cm_content_aidemo_meta_schema(),
		'aidemo.skill_reading_meta'   => cm_content_aidemo_meta_schema(),
		'proof.steps' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm bước',
			'columns' => array(
				array( 'key' => 'title', 'label' => 'Tên bước', 'type' => 'text' ),
				array( 'key' => 'desc', 'label' => 'Mô tả ngắn', 'type' => 'text' ),
				array( 'key' => 'tone', 'label' => 'Màu', 'type' => 'tone', 'set' => 'proof_step' ),
			),
		),
		'proof.chart_bars' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm cột',
			'columns' => array(
				array( 'key' => 'label', 'label' => 'Nhãn dưới cột', 'type' => 'text' ),
				array( 'key' => 'score', 'label' => 'Điểm', 'type' => 'text', 'placeholder' => '4.5' ),
				array( 'key' => 'height', 'label' => 'Chiều cao cột', 'type' => 'text', 'placeholder' => '40%' ),
				array( 'key' => 'tone', 'label' => 'Màu cột', 'type' => 'tone', 'set' => 'proof_bar' ),
			),
		),
		'proof.criteria' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm tiêu chí',
			'columns' => array(
				array( 'key' => 'code', 'label' => 'Mã tiêu chí', 'type' => 'text', 'placeholder' => 'TR' ),
				array( 'key' => 'score', 'label' => 'Điểm', 'type' => 'text', 'placeholder' => '6.5' ),
				array( 'key' => 'highlight', 'label' => 'Tô nổi điểm này', 'type' => 'check' ),
			),
		),
		'proof.stats' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm số liệu',
			'columns' => array(
				array( 'key' => 'value', 'label' => 'Số hoặc chữ lớn', 'type' => 'text' ),
				array( 'key' => 'label', 'label' => 'Chú thích', 'type' => 'text' ),
				array( 'key' => 'color', 'label' => 'Màu', 'type' => 'tone', 'set' => 'stat' ),
			),
		),
		'contact.current_band_opts' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm lựa chọn',
			'columns' => array(
				array( 'key' => 'value', 'label' => 'Giá trị gửi đi', 'type' => 'text', 'help' => 'Hệ thống dùng giá trị này khi học viên gửi form. Nên giữ nguyên nếu form đang chạy.' ),
				array( 'key' => 'label', 'label' => 'Chữ học viên nhìn thấy', 'type' => 'text' ),
			),
		),
		'contact.target_opts' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm lựa chọn',
			'columns' => array(
				array( 'key' => 'value', 'label' => 'Giá trị gửi đi', 'type' => 'text', 'help' => 'Hệ thống dùng giá trị này khi học viên gửi form. Nên giữ nguyên nếu form đang chạy.' ),
				array( 'key' => 'label', 'label' => 'Chữ học viên nhìn thấy', 'type' => 'text' ),
			),
		),
		'footer.col_product' => array( 'kind' => 'repeater', 'add' => 'Thêm liên kết', 'columns' => $footer_cols ),
		'footer.col_support' => array( 'kind' => 'repeater', 'add' => 'Thêm liên kết', 'columns' => $footer_cols ),
		'footer.col_brand'   => array( 'kind' => 'repeater', 'add' => 'Thêm liên kết', 'columns' => $footer_cols ),
		'course_detail.anchors' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm mục trên thanh nhảy',
			'columns' => array(
				array( 'key' => 'label', 'label' => 'Chữ hiện trên thanh', 'type' => 'text' ),
				array( 'key' => 'id', 'label' => 'Bấm vào thì cuộn tới', 'type' => 'choice', 'options' => 'course_anchor' ),
			),
		),
		'course_detail.sidebar_hotlines' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm số điện thoại',
			'columns' => array(
				array( 'key' => 'label', 'label' => 'Tên người hoặc bộ phận', 'type' => 'text' ),
				array( 'key' => 'phone', 'label' => 'Số điện thoại', 'type' => 'text' ),
			),
		),
		'course_detail.summary_rows' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm dòng',
			'columns' => array(
				array( 'key' => 'key', 'label' => 'Lấy số liệu từ', 'type' => 'choice', 'options' => 'summary' ),
				array( 'key' => 'label', 'label' => 'Nhãn hiện bên trái', 'type' => 'text' ),
			),
		),
		'course_detail.benefits_cards' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm thẻ quyền lợi',
			'columns' => array(
				array( 'key' => 'badge', 'label' => 'Chữ trong huy hiệu', 'type' => 'text', 'placeholder' => '8.0+' ),
				array( 'key' => 'tone', 'label' => 'Màu huy hiệu', 'type' => 'tone', 'set' => 'benefit' ),
				array( 'key' => 'title', 'label' => 'Tiêu đề', 'type' => 'text' ),
				array( 'key' => 'desc', 'label' => 'Mô tả', 'type' => 'textarea' ),
			),
		),
		'course_detail.info_table_rows' => array(
			'kind'    => 'repeater',
			'add'     => 'Thêm dòng',
			'columns' => array(
				array( 'key' => 'label', 'label' => 'Nhãn', 'type' => 'text' ),
				array( 'key' => 'value', 'label' => 'Nội dung', 'type' => 'text', 'help' => 'Có thể dùng {format} hoặc {classSize} để website tự điền thông tin khóa đang xem.' ),
			),
		),
		'course_detail.audience_title'   => array( 'kind' => 'title' ),
		'course_detail.outcomes_title'   => array( 'kind' => 'title' ),
		'course_detail.curriculum_title' => array( 'kind' => 'title' ),
		'course_detail.benefits_title'   => array( 'kind' => 'title' ),
		'course_detail.schedule_title'   => array( 'kind' => 'title' ),
		'course_detail.tuition_title'    => array( 'kind' => 'title' ),
		'course_detail.faqs'             => array( 'kind' => 'faqs', 'add' => 'Thêm câu hỏi' ),
		'platform.student_a_tag_class'   => array( 'kind' => 'tone', 'set' => 'student' ),
		'platform.student_b_tag_class'   => array( 'kind' => 'tone', 'set' => 'student' ),
	);
}

/**
 * AI demo skill snapshot fields.
 *
 * @return array
 */
function cm_content_aidemo_meta_schema() {
	return array(
		'kind'    => 'row',
		'columns' => array(
			array( 'key' => 'label', 'label' => 'Tên kỹ năng', 'type' => 'text' ),
			array( 'key' => 'score', 'label' => 'Điểm và mũi tên', 'type' => 'text', 'placeholder' => '5.0 ↓' ),
			array( 'key' => 'tone', 'label' => 'Xu hướng', 'type' => 'tone', 'set' => 'trend' ),
			array( 'key' => 'week', 'label' => 'Dòng phụ', 'type' => 'text', 'placeholder' => 'Dữ liệu tuần 5' ),
			array( 'key' => 'focus', 'label' => 'Điểm nghẽn đang xem', 'type' => 'text' ),
			array( 'key' => 'target', 'label' => 'Mục tiêu', 'type' => 'text', 'placeholder' => '5.0 → 6.0' ),
			array( 'key' => 'progress', 'label' => 'Phần trăm thanh tiến độ', 'type' => 'text', 'placeholder' => '62' ),
		),
	);
}

/**
 * Vietnamese label and help for a settings field.
 *
 * @param string $section Section.
 * @param string $key Field key.
 * @return array{label:string,help:string,type:string}
 */
function cm_content_field_meta( $section, $key ) {
	$catalog = cm_content_field_catalog();
	$id      = $section . '.' . $key;
	$meta    = $catalog[ $id ] ?? array();
	$struct  = cm_content_structured_fields();

	$label = $meta['label'] ?? cm_content_guess_label( $key );
	$help  = $meta['help'] ?? '';
	$type  = $meta['type'] ?? 'auto';

	if ( isset( $struct[ $id ] ) ) {
		$type = $struct[ $id ]['kind'];
	} elseif ( 'logo_id' === $key ) {
		$type = 'media';
	} elseif ( 'body_html' === $key ) {
		$type = 'html';
	} elseif ( false !== strpos( $key, 'href' ) || false !== strpos( $key, 'url' ) ) {
		$type = 'text';
		if ( '' === $help ) {
			$help = 'Liên kết. Có thể dán địa chỉ đầy đủ, hoặc dùng #schedule, #courses, #test, #tu-van để cuộn tới mục trên trang.';
		}
	}

	return array(
		'label' => $label,
		'help'  => $help,
		'type'  => $type,
	);
}

/**
 * Fallback label when a field is not in the catalog.
 *
 * @param string $key Field key.
 * @return string
 */
function cm_content_guess_label( $key ) {
	return ucfirst( str_replace( '_', ' ', $key ) );
}

/**
 * Choice lists used by structured columns.
 *
 * @param string $name List name.
 * @return array<string,string>
 */
function cm_content_choice_options( $name ) {
	if ( 'course_anchor' === $name ) {
		return cm_content_course_anchor_targets();
	}
	if ( 'summary' === $name ) {
		return cm_content_summary_sources();
	}
	if ( 'schedule_filter' === $name ) {
		return cm_content_schedule_filter_values();
	}
	if ( 'footer' === $name ) {
		return cm_content_footer_destinations();
	}
	return cm_content_landing_destinations();
}

/**
 * Strip pipe characters so a cell cannot break the stored line format.
 *
 * @param string $value Raw cell.
 * @return string
 */
function cm_content_clean_cell( $value ) {
	$value = sanitize_text_field( (string) $value );
	return str_replace( '|', '/', $value );
}

/**
 * Parse stored pipe lines into associative rows. Incomplete rows are kept so they can be fixed.
 *
 * @param string $raw Stored value.
 * @param array  $columns Column defs.
 * @return array<int,array<string,string>>
 */
function cm_content_rows_from_pipes( $raw, $columns ) {
	$rows  = array();
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	foreach ( $lines as $line ) {
		if ( '' === trim( $line ) ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		$row   = array();
		foreach ( $columns as $i => $col ) {
			$row[ $col['key'] ] = $parts[ $i ] ?? '';
		}
		$rows[] = $row;
	}
	return $rows;
}

/**
 * Serialize associative rows back to pipe lines.
 *
 * @param array $rows Rows.
 * @param array $columns Column defs.
 * @return string
 */
function cm_content_pipes_from_rows( $rows, $columns ) {
	$lines = array();
	if ( ! is_array( $rows ) ) {
		return '';
	}
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$parts = array();
		$empty = true;
		foreach ( $columns as $col ) {
			$key = $col['key'];
			if ( 'check' === ( $col['type'] ?? '' ) ) {
				$val = ! empty( $row[ $key ] ) ? '1' : '0';
			} elseif ( 'dest' === ( $col['type'] ?? '' ) ) {
				$choice = isset( $row[ $key ] ) ? (string) $row[ $key ] : '';
				$custom = isset( $row[ $key . '_custom' ] ) ? (string) $row[ $key . '_custom' ] : '';
				$val    = ( '__custom__' === $choice ) ? $custom : $choice;
				$val    = cm_content_clean_cell( $val );
			} else {
				$raw = isset( $row[ $key ] ) ? (string) $row[ $key ] : '';
				$val = ( 'textarea' === ( $col['type'] ?? '' ) ) ? str_replace( array( "\r", "\n", '|' ), array( ' ', ' ', '/' ), sanitize_textarea_field( $raw ) ) : cm_content_clean_cell( $raw );
			}
			if ( '' !== $val && ! ( 'check' === ( $col['type'] ?? '' ) && '0' === $val ) ) {
				$empty = false;
			}
			$parts[] = $val;
		}
		if ( $empty ) {
			continue;
		}
		$lines[] = implode( '|', $parts );
	}
	return implode( "\n", $lines );
}

/**
 * Parse a marked title "before|mark|after".
 *
 * @param string $raw Stored value.
 * @return array{before:string,mark:string,after:string}
 */
function cm_content_title_parts( $raw ) {
	$parts = explode( '|', (string) $raw );
	return array(
		'before' => $parts[0] ?? '',
		'mark'   => $parts[1] ?? '',
		'after'  => $parts[2] ?? '',
	);
}

/**
 * Parse course-detail FAQ blocks.
 *
 * @param string $raw Stored value.
 * @return array<int,array{q:string,a:string}>
 */
function cm_content_faq_rows( $raw ) {
	$rows = array();
	foreach ( preg_split( '/\s*===\s*/', trim( (string) $raw ) ) as $block ) {
		$block = trim( $block );
		if ( '' === $block ) {
			continue;
		}
		$parts  = preg_split( '/\s*---\s*/', $block, 2 );
		$rows[] = array(
			'q' => trim( $parts[0] ?? '' ),
			'a' => trim( $parts[1] ?? '' ),
		);
	}
	return $rows;
}

/**
 * Serialize FAQ rows to the stored block format.
 *
 * @param array $rows Rows.
 * @return string
 */
function cm_content_faqs_from_rows( $rows ) {
	$blocks = array();
	if ( ! is_array( $rows ) ) {
		return '';
	}
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$q = sanitize_textarea_field( (string) ( $row['q'] ?? '' ) );
		$a = sanitize_textarea_field( (string) ( $row['a'] ?? '' ) );
		if ( '' === $q && '' === $a ) {
			continue;
		}
		$blocks[] = $q . "\n---\n" . $a;
	}
	return implode( "\n===\n", $blocks );
}

/**
 * Read a structured field from the posted form and return the stored string.
 *
 * @param string $section Section.
 * @param string $key Field.
 * @param array  $ui Posted cm_ui.
 * @param string $fallback Previous value if the field was not posted.
 * @return string|null Null means this field is not structured.
 */
function cm_content_structured_posted_value( $section, $key, $ui, $fallback ) {
	$defs = cm_content_structured_fields();
	$id   = $section . '.' . $key;
	if ( ! isset( $defs[ $id ] ) ) {
		return null;
	}
	$def = $defs[ $id ];
	if ( ! isset( $ui[ $key ] ) ) {
		return (string) $fallback;
	}
	$posted = $ui[ $key ];

	if ( 'repeater' === $def['kind'] ) {
		$rows = isset( $posted['rows'] ) && is_array( $posted['rows'] ) ? $posted['rows'] : array();
		return cm_content_pipes_from_rows( $rows, $def['columns'] );
	}
	if ( 'row' === $def['kind'] ) {
		$row = is_array( $posted ) ? $posted : array();
		return cm_content_pipes_from_rows( array( $row ), $def['columns'] );
	}
	if ( 'title' === $def['kind'] ) {
		// Keep surrounding spaces: the site joins these three parts as typed.
		$clean_part = static function ( $value ) {
			$value = preg_replace( '/<[^>]*>/', '', (string) $value );
			$value = str_replace( array( "\r", "\n", '|' ), array( '', '', '/' ), $value );
			return $value;
		};
		return $clean_part( $posted['before'] ?? '' ) . '|' . $clean_part( $posted['mark'] ?? '' ) . '|' . $clean_part( $posted['after'] ?? '' );
	}
	if ( 'faqs' === $def['kind'] ) {
		$rows = isset( $posted['rows'] ) && is_array( $posted['rows'] ) ? $posted['rows'] : array();
		return cm_content_faqs_from_rows( $rows );
	}
	if ( 'tone' === $def['kind'] ) {
		return sanitize_key( (string) $posted );
	}
	return (string) $fallback;
}

/**
 * Catalog of Vietnamese labels. Structured types are applied separately.
 *
 * @return array<string,array{label:string,help?:string,type?:string}>
 */
function cm_content_field_catalog() {
	$line = 'Mỗi dòng là một mục.';
	$ph   = 'Chỗ {shortName}, {name}, {duration}, {classSize}, {promoPrice}, {count} sẽ được website tự điền theo khóa đang xem.';

	return array(
		'header.logo_id'        => array( 'label' => 'Logo', 'help' => 'Ảnh logo trên thanh đầu trang.' ),
		'header.cta_outline'    => array( 'label' => 'Nút Liên hệ tư vấn' ),
		'header.cta_login'      => array( 'label' => 'Nút Đăng nhập' ),
		'header.cta_dashboard'  => array( 'label' => 'Nút Vào học' ),
		'header.menu_items'     => array( 'label' => 'Menu đầu trang', 'help' => 'Mỗi mục gồm chữ hiển thị và nơi cuộn tới khi bấm.' ),

		'hero.eyebrow'          => array( 'label' => 'Dòng nhỏ phía trên tiêu đề' ),
		'hero.title_prefix'     => array( 'label' => 'Tiêu đề, phần đầu' ),
		'hero.title_mark'       => array( 'label' => 'Tiêu đề, phần được tô màu' ),
		'hero.title_suffix'     => array( 'label' => 'Tiêu đề, phần cuối' ),
		'hero.description'      => array( 'label' => 'Đoạn mô tả', 'type' => 'textarea' ),
		'hero.cta_primary'      => array( 'label' => 'Nút chính' ),
		'hero.cta_primary_href' => array( 'label' => 'Nút chính dẫn tới' ),
		'hero.cta_ghost'        => array( 'label' => 'Nút phụ' ),
		'hero.cta_ghost_href'   => array( 'label' => 'Nút phụ dẫn tới' ),
		'hero.strips'           => array( 'label' => 'Ba ý ngắn dưới nút', 'help' => $line, 'type' => 'lines' ),
		'hero.skills'           => array( 'label' => 'Bảng điểm 4 kỹ năng', 'help' => 'Khối minh họa bên phải banner. Độ dài thanh là phần trăm, ví dụ 78%.' ),
		'hero.board_small'      => array( 'label' => 'Dòng nhỏ trên bảng lộ trình' ),
		'hero.board_title'      => array( 'label' => 'Tên lộ trình trên bảng' ),
		'hero.board_goal_label' => array( 'label' => 'Nhãn mục tiêu' ),
		'hero.board_goal'       => array( 'label' => 'Mục tiêu' ),
		'hero.insight_label'    => array( 'label' => 'Nhãn điểm nghẽn' ),
		'hero.insight_title'    => array( 'label' => 'Tiêu đề điểm nghẽn' ),
		'hero.insight_body'     => array( 'label' => 'Mô tả điểm nghẽn', 'type' => 'textarea' ),
		'hero.action_label'     => array( 'label' => 'Nhãn việc giảng viên làm' ),
		'hero.action_title'     => array( 'label' => 'Tiêu đề việc giảng viên làm' ),
		'hero.action_body'      => array( 'label' => 'Mô tả việc giảng viên làm', 'type' => 'textarea' ),

		'pain.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'pain.title_line1' => array( 'label' => 'Tiêu đề dòng 1' ),
		'pain.title_mark'  => array( 'label' => 'Tiêu đề, phần tô màu' ),
		'pain.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'pain.cta_label'   => array( 'label' => 'Chữ trên nút' ),
		'pain.cta_href'    => array( 'label' => 'Nút dẫn tới' ),
		'pain.cards'       => array( 'label' => 'Ba thẻ vấn đề', 'help' => 'Biểu tượng có thể là emoji.' ),

		'positioning.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'positioning.title_line1' => array( 'label' => 'Tiêu đề dòng 1' ),
		'positioning.title_line2' => array( 'label' => 'Tiêu đề dòng 2' ),
		'positioning.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'positioning.cards'       => array( 'label' => 'Ba thẻ định vị' ),

		'system.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'system.title_line1' => array( 'label' => 'Tiêu đề dòng 1' ),
		'system.title_line2' => array( 'label' => 'Tiêu đề dòng 2' ),
		'system.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'system.footer'      => array( 'label' => 'Câu kết khối', 'type' => 'textarea' ),
		'system.steps'       => array( 'label' => 'Các bước CHECKMATE' ),

		'aidemo.kicker'                  => array( 'label' => 'Dòng nhỏ' ),
		'aidemo.title_line1'             => array( 'label' => 'Tiêu đề dòng 1' ),
		'aidemo.title_mark'              => array( 'label' => 'Tiêu đề, phần tô màu' ),
		'aidemo.description'             => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'aidemo.cta_label'               => array( 'label' => 'Chữ trên nút' ),
		'aidemo.cta_href'                => array( 'label' => 'Nút dẫn tới' ),
		'aidemo.panel_skills_title'      => array( 'label' => 'Tiêu đề cột kỹ năng' ),
		'aidemo.panel_skills_hint'       => array( 'label' => 'Gợi ý chọn kỹ năng' ),
		'aidemo.panel_bottleneck_title'  => array( 'label' => 'Tiêu đề điểm nghẽn' ),
		'aidemo.panel_teacher_title'     => array( 'label' => 'Tiêu đề phần giảng viên' ),
		'aidemo.panel_teacher_sub'       => array( 'label' => 'Mô tả phần giảng viên' ),
		'aidemo.panel_actions_label'     => array( 'label' => 'Nhãn danh sách việc làm' ),
		'aidemo.panel_task_label'        => array( 'label' => 'Nhãn nhiệm vụ ICP' ),
		'aidemo.panel_footer'            => array( 'label' => 'Câu cuối khối' ),
		'aidemo.skill_writing_meta'      => array( 'label' => 'Writing: số liệu minh họa' ),
		'aidemo.skill_writing_bottlenecks' => array( 'label' => 'Writing: điểm nghẽn', 'help' => $line, 'type' => 'lines' ),
		'aidemo.skill_writing_actions'   => array( 'label' => 'Writing: việc giảng viên làm', 'help' => $line, 'type' => 'lines' ),
		'aidemo.skill_writing_task'      => array( 'label' => 'Writing: nhiệm vụ ICP' ),
		'aidemo.skill_speaking_meta'     => array( 'label' => 'Speaking: số liệu minh họa' ),
		'aidemo.skill_speaking_bottlenecks' => array( 'label' => 'Speaking: điểm nghẽn', 'help' => $line, 'type' => 'lines' ),
		'aidemo.skill_speaking_actions'  => array( 'label' => 'Speaking: việc giảng viên làm', 'help' => $line, 'type' => 'lines' ),
		'aidemo.skill_speaking_task'     => array( 'label' => 'Speaking: nhiệm vụ ICP' ),
		'aidemo.skill_listening_meta'    => array( 'label' => 'Listening: số liệu minh họa' ),
		'aidemo.skill_listening_bottlenecks' => array( 'label' => 'Listening: điểm nghẽn', 'help' => $line, 'type' => 'lines' ),
		'aidemo.skill_listening_actions' => array( 'label' => 'Listening: việc giảng viên làm', 'help' => $line, 'type' => 'lines' ),
		'aidemo.skill_listening_task'    => array( 'label' => 'Listening: nhiệm vụ ICP' ),
		'aidemo.skill_reading_meta'      => array( 'label' => 'Reading: số liệu minh họa' ),
		'aidemo.skill_reading_bottlenecks' => array( 'label' => 'Reading: điểm nghẽn', 'help' => $line, 'type' => 'lines' ),
		'aidemo.skill_reading_actions'   => array( 'label' => 'Reading: việc giảng viên làm', 'help' => $line, 'type' => 'lines' ),
		'aidemo.skill_reading_task'      => array( 'label' => 'Reading: nhiệm vụ ICP' ),

		'schedule.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'schedule.title'       => array( 'label' => 'Tiêu đề' ),
		'schedule.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'schedule.filters'     => array( 'label' => 'Nút lọc lịch', 'help' => 'Chữ trên nút là phần học viên nhìn thấy. Mục “Lọc theo” quyết định nút đó hiện lớp nào.' ),

		'platform.kicker'                   => array( 'label' => 'Dòng nhỏ' ),
		'platform.title'                    => array( 'label' => 'Tiêu đề' ),
		'platform.description'              => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'platform.features'                 => array( 'label' => 'Bốn trải nghiệm học tập' ),
		'platform.personalized_kicker'      => array( 'label' => 'Dòng nhỏ khối cá nhân hóa' ),
		'platform.personalized_title_line1' => array( 'label' => 'Tiêu đề dòng 1' ),
		'platform.personalized_title_line2' => array( 'label' => 'Tiêu đề dòng 2' ),
		'platform.personalized_description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'platform.student_a_name'           => array( 'label' => 'Học viên A: tên' ),
		'platform.student_a_tag'            => array( 'label' => 'Học viên A: nhãn ưu tiên' ),
		'platform.student_a_tag_class'      => array( 'label' => 'Học viên A: màu nhãn' ),
		'platform.student_a_metric'         => array( 'label' => 'Học viên A: chỉ số' ),
		'platform.student_a_metric_value'   => array( 'label' => 'Học viên A: giá trị chỉ số' ),
		'platform.student_a_progress'       => array( 'label' => 'Học viên A: phần trăm thanh', 'help' => 'Chỉ nhập số, ví dụ 55.' ),
		'platform.student_a_items'          => array( 'label' => 'Học viên A: việc đang làm', 'help' => $line, 'type' => 'lines' ),
		'platform.student_b_name'           => array( 'label' => 'Học viên B: tên' ),
		'platform.student_b_tag'            => array( 'label' => 'Học viên B: nhãn ưu tiên' ),
		'platform.student_b_tag_class'      => array( 'label' => 'Học viên B: màu nhãn' ),
		'platform.student_b_metric'         => array( 'label' => 'Học viên B: chỉ số' ),
		'platform.student_b_metric_value'   => array( 'label' => 'Học viên B: giá trị chỉ số' ),
		'platform.student_b_progress'       => array( 'label' => 'Học viên B: phần trăm thanh', 'help' => 'Chỉ nhập số, ví dụ 72.' ),
		'platform.student_b_items'          => array( 'label' => 'Học viên B: việc đang làm', 'help' => $line, 'type' => 'lines' ),

		'proof.kicker'        => array( 'label' => 'Dòng nhỏ' ),
		'proof.title'         => array( 'label' => 'Tiêu đề' ),
		'proof.description'   => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'proof.steps'         => array( 'label' => 'Các bước theo dõi tiến bộ' ),
		'proof.chart_title'   => array( 'label' => 'Tiêu đề biểu đồ' ),
		'proof.chart_sub'     => array( 'label' => 'Dòng phụ biểu đồ' ),
		'proof.chart_badge'   => array( 'label' => 'Huy hiệu biểu đồ' ),
		'proof.chart_bars'    => array( 'label' => 'Các cột biểu đồ', 'help' => 'Chiều cao là phần trăm, ví dụ 40%.' ),
		'proof.chart_in'      => array( 'label' => 'Điểm đầu vào trên biểu đồ' ),
		'proof.chart_out'     => array( 'label' => 'Điểm đầu ra trên biểu đồ' ),
		'proof.sample_title'  => array( 'label' => 'Tiêu đề mẫu chấm bài' ),
		'proof.sample_sub'    => array( 'label' => 'Dòng phụ mẫu chấm bài' ),
		'proof.sample_badge'  => array( 'label' => 'Huy hiệu mẫu chấm bài' ),
		'proof.sample_label'  => array( 'label' => 'Nhãn câu mẫu' ),
		'proof.sample_prefix' => array( 'label' => 'Câu mẫu: đoạn đầu' ),
		'proof.sample_del_1'  => array( 'label' => 'Câu mẫu: cụm bị gạch 1' ),
		'proof.sample_ins_1'  => array( 'label' => 'Câu mẫu: cụm sửa 1' ),
		'proof.sample_mid'    => array( 'label' => 'Câu mẫu: đoạn giữa' ),
		'proof.sample_del_2'  => array( 'label' => 'Câu mẫu: cụm bị gạch 2' ),
		'proof.sample_ins_2'  => array( 'label' => 'Câu mẫu: cụm sửa 2' ),
		'proof.sample_suffix' => array( 'label' => 'Câu mẫu: đoạn cuối' ),
		'proof.sample_note'   => array( 'label' => 'Nhận xét giảng viên', 'type' => 'textarea' ),
		'proof.criteria'      => array( 'label' => 'Điểm 4 tiêu chí Writing', 'help' => 'Tick “Tô nổi” nếu muốn điểm đó được nhấn mạnh.' ),
		'proof.stats'         => array( 'label' => 'Ba số liệu cuối khối' ),

		'teachers.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'teachers.title'       => array( 'label' => 'Tiêu đề' ),
		'teachers.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),

		'feedback.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'feedback.title'       => array( 'label' => 'Tiêu đề' ),
		'feedback.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),

		'commitment.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'commitment.title'       => array( 'label' => 'Tiêu đề' ),
		'commitment.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'commitment.items'       => array( 'label' => 'Các điều kiện cam kết', 'help' => $line . ' Bọc chữ bằng **hai dấu sao** để in đậm.', 'type' => 'lines' ),
		'commitment.cta_label'   => array( 'label' => 'Chữ trên nút' ),
		'commitment.cta_href'    => array( 'label' => 'Nút dẫn tới' ),

		'final_cta.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'final_cta.title_line1' => array( 'label' => 'Tiêu đề dòng 1' ),
		'final_cta.title_line2' => array( 'label' => 'Tiêu đề dòng 2' ),
		'final_cta.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'final_cta.pills'       => array( 'label' => 'Các ý ngắn', 'help' => $line, 'type' => 'lines' ),
		'final_cta.cta_label'   => array( 'label' => 'Chữ trên nút' ),

		'contact.kicker'            => array( 'label' => 'Dòng nhỏ' ),
		'contact.title'             => array( 'label' => 'Tiêu đề' ),
		'contact.description'       => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'contact.current_band_opts' => array( 'label' => 'Lựa chọn band hiện tại' ),
		'contact.target_opts'       => array( 'label' => 'Lựa chọn band mục tiêu' ),
		'contact.pain_opts'         => array( 'label' => 'Lựa chọn vấn đề đang gặp', 'help' => $line, 'type' => 'lines' ),
		'contact.submit_label'      => array( 'label' => 'Chữ trên nút gửi' ),

		'faq.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'faq.title'       => array( 'label' => 'Tiêu đề' ),
		'faq.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),

		'footer.logo_id'           => array( 'label' => 'Logo chân trang' ),
		'footer.tagline_1'         => array( 'label' => 'Khẩu hiệu dòng 1' ),
		'footer.tagline_2'         => array( 'label' => 'Khẩu hiệu dòng 2' ),
		'footer.company'           => array( 'label' => 'Tên công ty' ),
		'footer.license'           => array( 'label' => 'Giấy chứng nhận' ),
		'footer.col_product_title' => array( 'label' => 'Tiêu đề cột Sản phẩm' ),
		'footer.col_product'       => array( 'label' => 'Liên kết cột Sản phẩm' ),
		'footer.col_support_title' => array( 'label' => 'Tiêu đề cột Hỗ trợ' ),
		'footer.col_support'       => array( 'label' => 'Liên kết cột Hỗ trợ' ),
		'footer.col_brand_title'   => array( 'label' => 'Tiêu đề cột thương hiệu' ),
		'footer.col_brand'         => array( 'label' => 'Liên kết cột thương hiệu' ),
		'footer.copyright'         => array( 'label' => 'Dòng bản quyền' ),
		'footer.bottom_left'       => array( 'label' => 'Chữ cuối trang bên trái' ),
		'footer.bottom_right'      => array( 'label' => 'Chữ cuối trang bên phải' ),
		'footer.zalo_url'          => array( 'label' => 'Link Zalo' ),
		'footer.messenger_url'     => array( 'label' => 'Link Messenger' ),
		'footer.chat_bubble'       => array( 'label' => 'Chữ bong bóng chat' ),

		'courses_ui.kicker'      => array( 'label' => 'Dòng nhỏ' ),
		'courses_ui.title'       => array( 'label' => 'Tiêu đề' ),
		'courses_ui.description' => array( 'label' => 'Mô tả', 'type' => 'textarea' ),

		'course_detail.core_benefits'         => array( 'label' => 'Bốn quyền lợi ngắn dưới tiêu đề khóa', 'help' => $line, 'type' => 'lines' ),
		'course_detail.anchors'               => array( 'label' => 'Thanh nhảy tới từng mục', 'help' => 'Chỉ sửa chữ học viên nhìn thấy. Mục cuộn tới chọn trong danh sách, không cần nhớ mã.' ),
		'course_detail.promo_label'           => array( 'label' => 'Nhãn ưu đãi' ),
		'course_detail.promo_listed_prefix'   => array( 'label' => 'Chữ trước giá niêm yết' ),
		'course_detail.promo_save_label'      => array( 'label' => 'Chữ “tiết kiệm”' ),
		'course_detail.promo_cta_label'       => array( 'label' => 'Nút giữ suất ưu đãi' ),
		'course_detail.sidebar_hotline_title' => array( 'label' => 'Tiêu đề khối hotline' ),
		'course_detail.sidebar_hotlines'      => array( 'label' => 'Danh sách hotline' ),
		'course_detail.sidebar_promise_title' => array( 'label' => 'Tiêu đề khối cam kết' ),
		'course_detail.sidebar_promise_items' => array( 'label' => 'Các ý cam kết bên cột phải', 'help' => $line, 'type' => 'lines' ),
		'course_detail.missing_message'       => array( 'label' => 'Thông báo khi không thấy khóa' ),
		'course_detail.missing_back'          => array( 'label' => 'Link quay lại khi không thấy khóa' ),
		'course_detail.breadcrumb_home'       => array( 'label' => 'Breadcrumb: Trang chủ' ),
		'course_detail.breadcrumb_courses'    => array( 'label' => 'Breadcrumb: Khóa học' ),
		'course_detail.breadcrumb_back'       => array( 'label' => 'Link quay lại trang chủ' ),
		'course_detail.hero_course_prefix'    => array( 'label' => 'Chữ trước tên khóa' ),
		'course_detail.hero_best_seller'      => array( 'label' => 'Huy hiệu Best Seller' ),
		'course_detail.hero_review_suffix'    => array( 'label' => 'Chữ sau số học viên' ),
		'course_detail.hero_cta_consult'      => array( 'label' => 'Nút đăng ký tư vấn' ),
		'course_detail.hero_cta_placement'    => array( 'label' => 'Nút làm bài test' ),
		'course_detail.summary_title'         => array( 'label' => 'Tiêu đề bảng tóm tắt' ),
		'course_detail.summary_rows'          => array( 'label' => 'Các dòng bảng tóm tắt', 'help' => 'Giá trị được lấy từ thông tin của từng khóa. Ở đây chỉ sửa nhãn và chọn số liệu nào hiện ra.' ),
		'course_detail.audience_title'        => array( 'label' => 'Tiêu đề mục Đối tượng', 'help' => 'Phần giữa được tô màu. ' . $ph ),
		'course_detail.outcomes_title'        => array( 'label' => 'Tiêu đề mục Mục tiêu đầu ra', 'help' => 'Phần giữa được tô màu. ' . $ph ),
		'course_detail.curriculum_title'      => array( 'label' => 'Tiêu đề mục Chương trình học', 'help' => 'Phần giữa được tô màu. ' . $ph ),
		'course_detail.benefits_title'        => array( 'label' => 'Tiêu đề mục Quyền lợi', 'help' => 'Phần giữa được tô màu. ' . $ph ),
		'course_detail.schedule_title'        => array( 'label' => 'Tiêu đề mục Lịch khai giảng', 'help' => 'Phần giữa được tô màu. ' . $ph ),
		'course_detail.tuition_title'         => array( 'label' => 'Tiêu đề mục Học phí', 'help' => 'Phần giữa được tô màu. ' . $ph ),
		'course_detail.io_input_label'        => array( 'label' => 'Nhãn trình độ đầu vào' ),
		'course_detail.io_output_label'       => array( 'label' => 'Nhãn mục tiêu đầu ra' ),
		'course_detail.signs_intro'           => array( 'label' => 'Câu dẫn các dấu hiệu nên đăng ký', 'help' => $ph ),
		'course_detail.curriculum_lead'       => array( 'label' => 'Đoạn dẫn chương trình học', 'help' => $ph ),
		'course_detail.curriculum_objectives_label' => array( 'label' => 'Nhãn Mục tiêu' ),
		'course_detail.curriculum_content_label'    => array( 'label' => 'Nhãn Nội dung khóa học' ),
		'course_detail.materials_title'       => array( 'label' => 'Tiêu đề khối tài liệu' ),
		'course_detail.materials_items'       => array( 'label' => 'Danh sách tài liệu', 'help' => $line, 'type' => 'lines' ),
		'course_detail.benefits_cards'        => array( 'label' => 'Các thẻ quyền lợi', 'help' => 'Mỗi thẻ gồm chữ trên huy hiệu, màu huy hiệu, tiêu đề và mô tả.' ),
		'course_detail.info_table_title'      => array( 'label' => 'Tiêu đề bảng thông tin lớp' ),
		'course_detail.info_table_rows'       => array( 'label' => 'Các dòng bảng thông tin lớp' ),
		'course_detail.schedule_chip'         => array( 'label' => 'Nhãn tháng của lịch' ),
		'course_detail.schedule_register_cta' => array( 'label' => 'Nút đăng ký lớp' ),
		'course_detail.tuition_standard_pack' => array( 'label' => 'Tên gói tiêu chuẩn' ),
		'course_detail.tuition_standard_per'  => array( 'label' => 'Chữ cạnh giá gói tiêu chuẩn', 'help' => $ph ),
		'course_detail.tuition_standard_items'=> array( 'label' => 'Quyền lợi gói tiêu chuẩn', 'help' => $line . ' ' . $ph, 'type' => 'lines' ),
		'course_detail.tuition_standard_cta'  => array( 'label' => 'Nút gói tiêu chuẩn' ),
		'course_detail.tuition_standard_select' => array( 'label' => 'Tên gói tiêu chuẩn khi đã chọn', 'help' => $ph ),
		'course_detail.tuition_combo_ribbon'  => array( 'label' => 'Ruy băng gói combo' ),
		'course_detail.tuition_combo_pack'    => array( 'label' => 'Tên gói combo' ),
		'course_detail.tuition_combo_title'   => array( 'label' => 'Tiêu đề gói combo', 'help' => $ph ),
		'course_detail.tuition_combo_hint'    => array( 'label' => 'Gợi ý gói combo' ),
		'course_detail.tuition_combo_discount'=> array( 'label' => 'Mức giảm combo' ),
		'course_detail.tuition_combo_items'   => array( 'label' => 'Quyền lợi gói combo', 'help' => $line . ' Có thể dùng {comboSavings}.', 'type' => 'lines' ),
		'course_detail.tuition_combo_cta'     => array( 'label' => 'Nút gói combo' ),
		'course_detail.tuition_combo_select'  => array( 'label' => 'Tên gói combo khi đã chọn', 'help' => $ph ),
		'course_detail.tuition_next_fallback' => array( 'label' => 'Chữ thay tên khóa tiếp theo' ),
		'course_detail.form_kicker'           => array( 'label' => 'Form chính: dòng nhỏ' ),
		'course_detail.form_title'            => array( 'label' => 'Form chính: tiêu đề', 'help' => $ph ),
		'course_detail.form_description'      => array( 'label' => 'Form chính: mô tả', 'help' => $ph, 'type' => 'textarea' ),
		'course_detail.form_success_title'    => array( 'label' => 'Form chính: tiêu đề khi gửi xong' ),
		'course_detail.form_success_body'     => array( 'label' => 'Form chính: nội dung khi gửi xong', 'type' => 'textarea' ),
		'course_detail.form_label_name'       => array( 'label' => 'Form chính: nhãn họ tên' ),
		'course_detail.form_placeholder_name' => array( 'label' => 'Form chính: gợi ý ô họ tên' ),
		'course_detail.form_label_phone'      => array( 'label' => 'Form chính: nhãn số điện thoại' ),
		'course_detail.form_placeholder_phone'=> array( 'label' => 'Form chính: gợi ý ô điện thoại' ),
		'course_detail.form_label_course'     => array( 'label' => 'Form chính: nhãn khóa đang chọn' ),
		'course_detail.form_label_class'      => array( 'label' => 'Form chính: nhãn mã lớp' ),
		'course_detail.form_placeholder_class'=> array( 'label' => 'Form chính: gợi ý ô mã lớp', 'help' => $ph ),
		'course_detail.form_label_note'       => array( 'label' => 'Form chính: nhãn ghi chú' ),
		'course_detail.form_placeholder_note' => array( 'label' => 'Form chính: gợi ý ô ghi chú' ),
		'course_detail.form_submit'           => array( 'label' => 'Form chính: nút gửi' ),
		'course_detail.form_submitting'       => array( 'label' => 'Form chính: chữ khi đang gửi' ),
		'course_detail.form_validation'       => array( 'label' => 'Form chính: báo thiếu thông tin' ),
		'course_detail.form_toast_success'    => array( 'label' => 'Thông báo gửi thành công', 'help' => 'Có thể dùng {person}, {name}, {phone}.' ),
		'course_detail.form_toast_error'      => array( 'label' => 'Thông báo gửi lỗi' ),
		'course_detail.toast_class_selected'  => array( 'label' => 'Thông báo khi chọn mã lớp', 'help' => 'Có thể dùng {code}.' ),
		'course_detail.toast_package_selected'=> array( 'label' => 'Thông báo khi chọn gói', 'help' => 'Có thể dùng {label}.' ),
		'course_detail.sidebar_title'         => array( 'label' => 'Form cột phải: tiêu đề' ),
		'course_detail.sidebar_badge'         => array( 'label' => 'Form cột phải: huy hiệu' ),
		'course_detail.sidebar_course_prefix' => array( 'label' => 'Form cột phải: chữ trước tên khóa' ),
		'course_detail.sidebar_placeholder_name'  => array( 'label' => 'Form cột phải: gợi ý họ tên' ),
		'course_detail.sidebar_placeholder_phone' => array( 'label' => 'Form cột phải: gợi ý điện thoại' ),
		'course_detail.sidebar_placeholder_note'  => array( 'label' => 'Form cột phải: gợi ý ghi chú' ),
		'course_detail.sidebar_submit'        => array( 'label' => 'Form cột phải: nút gửi' ),
		'course_detail.sidebar_submitting'    => array( 'label' => 'Form cột phải: chữ khi đang gửi' ),
		'course_detail.sidebar_placement_cta' => array( 'label' => 'Nút kiểm tra trình độ' ),
		'course_detail.sidebar_success_title' => array( 'label' => 'Form cột phải: tiêu đề khi gửi xong' ),
		'course_detail.sidebar_success_body'  => array( 'label' => 'Form cột phải: nội dung khi gửi xong' ),
		'course_detail.faq_title'             => array( 'label' => 'Tiêu đề khối câu hỏi' ),
		'course_detail.related_kicker'        => array( 'label' => 'Khóa liên quan: dòng nhỏ' ),
		'course_detail.related_title'         => array( 'label' => 'Khóa liên quan: tiêu đề' ),
		'course_detail.related_view_all'      => array( 'label' => 'Khóa liên quan: link xem tất cả', 'help' => 'Có thể dùng {count}.' ),
		'course_detail.related_next_badge'    => array( 'label' => 'Huy hiệu chặng tiếp theo' ),
		'course_detail.related_detail_cta'    => array( 'label' => 'Nút xem chi tiết khóa liên quan' ),
		'course_detail.faqs'                  => array( 'label' => 'Câu hỏi thường gặp trên trang khóa', 'help' => 'Mỗi thẻ là một câu hỏi và câu trả lời.' ),

		'consult.mini_label'          => array( 'label' => 'Dòng nhỏ' ),
		'consult.title_line1'         => array( 'label' => 'Tiêu đề dòng 1' ),
		'consult.title_line2'         => array( 'label' => 'Tiêu đề dòng 2' ),
		'consult.description'         => array( 'label' => 'Mô tả', 'type' => 'textarea' ),
		'consult.badges'              => array( 'label' => 'Các ý ngắn', 'help' => $line, 'type' => 'lines' ),
		'consult.submit_label'        => array( 'label' => 'Nút gửi' ),
		'consult.submitting_label'    => array( 'label' => 'Chữ khi đang gửi' ),
		'consult.note'                => array( 'label' => 'Ghi chú bảo mật', 'type' => 'textarea' ),
		'consult.time_slots'          => array( 'label' => 'Khung giờ liên hệ', 'help' => $line, 'type' => 'lines' ),
		'consult.placeholder_name'    => array( 'label' => 'Gợi ý ô họ tên' ),
		'consult.placeholder_phone'   => array( 'label' => 'Gợi ý ô điện thoại' ),
		'consult.placeholder_email'   => array( 'label' => 'Gợi ý ô email' ),
		'consult.placeholder_message' => array( 'label' => 'Gợi ý ô câu hỏi', 'type' => 'textarea' ),

		'terms.title'          => array( 'label' => 'Tiêu đề trang' ),
		'terms.updated_prefix' => array( 'label' => 'Chữ trước ngày cập nhật' ),
		'terms.updated_date'   => array( 'label' => 'Ngày cập nhật' ),
		'terms.intro'          => array( 'label' => 'Đoạn mở đầu', 'type' => 'textarea' ),
		'terms.body_html'      => array( 'label' => 'Nội dung điều khoản', 'help' => 'Có thể dùng thẻ HTML như tiêu đề, đoạn văn và danh sách.' ),

		'privacy.title'          => array( 'label' => 'Tiêu đề trang' ),
		'privacy.updated_prefix' => array( 'label' => 'Chữ trước ngày cập nhật' ),
		'privacy.updated_date'   => array( 'label' => 'Ngày cập nhật' ),
		'privacy.intro'          => array( 'label' => 'Đoạn mở đầu', 'type' => 'textarea' ),
		'privacy.body_html'      => array( 'label' => 'Nội dung chính sách', 'help' => 'Có thể dùng thẻ HTML như tiêu đề, đoạn văn và danh sách.' ),
	);
}
