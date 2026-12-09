<?php
/**
 * Seed defaults on activation.
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed all content once.
 */
function cm_content_seed_all() {
	if ( false === get_option( 'checkmate_content_settings', false ) ) {
		update_option( 'checkmate_content_settings', cm_content_settings_defaults() );
	}

	cm_content_seed_schedules();
	cm_content_seed_courses();
	cm_content_seed_faqs();
	cm_content_seed_feedback();
	cm_content_seed_teachers();
}

/**
 * Seed schedule CPT.
 */
function cm_content_seed_schedules() {
	if ( get_option( 'cm_content_schedules_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'cm_schedule', 'posts_per_page' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'cm_content_schedules_seeded', 1 );
		return;
	}

	$rows = array(
		array( 'Foundation', '2.5', 'online', '24/11/2026', 'Thứ 3,7', '2', '20:00 - 22:00', '10' ),
		array( 'IELTS Level 3.5', '3.5', 'online', '5/12/2026', 'Thứ 4,6', '2', '20:00 - 22:00', '10' ),
		array( 'IELTS Level 4.5', '4.5', 'online', '23/11/2026', 'Thứ 3,5', '2', '19:30 - 21:30', '10' ),
		array( 'IELTS Level 5.5', '5.5', 'online', '8/12/2026', 'Thứ 3,5,7', '3', '19:30 - 21:30', '10' ),
		array( 'IELTS Level 6.5+', '6.5+', 'online', '4/11/2025', 'Thứ 2,4,6', '3', '20:00 - 22:00', '10' ),
	);

	foreach ( $rows as $i => $row ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'cm_schedule',
				'post_status' => 'publish',
				'post_title'  => $row[0],
				'menu_order'  => $i,
			)
		);
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}
		update_post_meta( $id, '_cm_level', $row[1] );
		update_post_meta( $id, '_cm_format', $row[2] );
		update_post_meta( $id, '_cm_date', $row[3] );
		update_post_meta( $id, '_cm_days', $row[4] );
		update_post_meta( $id, '_cm_sessions_per_week', $row[5] );
		update_post_meta( $id, '_cm_time', $row[6] );
		update_post_meta( $id, '_cm_size', $row[7] );
	}
	update_option( 'cm_content_schedules_seeded', 1 );
}

/**
 * Seed courses from JSON file.
 */
function cm_content_seed_courses() {
	if ( get_option( 'cm_content_courses_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'cm_course', 'posts_per_page' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'cm_content_courses_seeded', 1 );
		return;
	}

	$file = CM_CONTENT_DIR . 'data/courses.json';
	if ( ! file_exists( $file ) ) {
		return;
	}
	$json = json_decode( (string) file_get_contents( $file ), true );
	$courses = isset( $json['COURSES_DATA'] ) && is_array( $json['COURSES_DATA'] ) ? $json['COURSES_DATA'] : array();

	foreach ( $courses as $i => $course ) {
		if ( empty( $course['id'] ) || empty( $course['name'] ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'cm_course',
				'post_status' => 'publish',
				'post_title'  => $course['name'],
				'menu_order'  => $i,
			)
		);
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}
		update_post_meta( $id, '_cm_course_data', $course );
		update_post_meta( $id, '_cm_course_id', sanitize_title( $course['id'] ) );
	}
	update_option( 'cm_content_courses_seeded', 1 );
}

/**
 * Seed FAQs.
 */
function cm_content_seed_faqs() {
	if ( get_option( 'cm_content_faqs_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'cm_faq', 'posts_per_page' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'cm_content_faqs_seeded', 1 );
		return;
	}

	$faqs = array(
		array( 'Checkmate có phải app tự học không?', 'Không. Checkmate kết hợp lớp IELTS trực tiếp với website học tập và dữ liệu để giảng viên theo sát tiến độ.' ),
		array( 'AI có thay giáo viên không?', 'Không. AI cung cấp dữ liệu và phản hồi; giảng viên vẫn là người đưa ra quyết định dạy học.' ),
		array( 'Tôi không biết band hiện tại thì sao?', 'Bắt đầu bằng bài test đầu vào để xác định trình độ và điểm nghẽn theo từng kỹ năng.' ),
		array( 'Tôi đang band 4.0 thì nên học khóa nào?', 'Khóa phù hợp được xác định từ kết quả test và ngưỡng học thuật, không chỉ dựa trên tự đánh giá.' ),
		array( 'Tôi có thể xem lịch khai giảng trước không?', 'Có. Lịch khai giảng được cập nhật theo trình độ và khung giờ học. Tất cả lớp đều học live qua nền tảng IELTS Checkmate.' ),
		array( 'Cam kết đầu ra hoạt động thế nào?', 'Cam kết có điều kiện và theo chính sách công khai của từng chương trình. Hãy xem chi tiết trước khi đăng ký.' ),
	);

	foreach ( $faqs as $i => $faq ) {
		wp_insert_post(
			array(
				'post_type'    => 'cm_faq',
				'post_status'  => 'publish',
				'post_title'   => $faq[0],
				'post_content' => $faq[1],
				'menu_order'   => $i,
			)
		);
	}
	update_option( 'cm_content_faqs_seeded', 1 );
}

/**
 * Seed feedback (text only; images stay on frontend fallback).
 */
function cm_content_seed_feedback() {
	if ( get_option( 'cm_content_feedback_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'cm_feedback', 'posts_per_page' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'cm_content_feedback_seeded', 1 );
		return;
	}

	$items = array(
		array( 'Minh Khang', 'TP. Hồ Chí Minh', 7.0, 'Phòng luyện Speaking AI thực sự là cứu cánh cho mình. Phản hồi chi tiết về phát âm và ngữ pháp giúp mình tự tin hơn hẳn. Từ 5.5 lên 7.0 chỉ sau 3 tháng!' ),
		array( 'Thanh Mai', 'Hà Nội', 7.5, 'Tính năng chấm Writing AI nhanh và chính xác không ngờ. Mình không còn phải chờ giáo viên hàng tuần khi học trên trung tâm nữa nữa. Các gợi ý từ vựng và cấu trúc câu rất giá trị.' ),
		array( 'Quốc Bảo', 'Đà Nẵng', 6.5, 'Checkmate Pass đúng là khoản đầu tư xứng đáng! Các buổi chữa bài trực tiếp với giáo viên đã giúp mình xác định và sửa triệt để các lỗi sai cố hữu.' ),
		array( 'Ngọc Anh', 'Hải Phòng', 8.0, 'Checkmate Pass đúng là khoản đầu tư xứng đáng! Có tất cả mọi thứ và buổi chữa bài trực tiếp với giáo viên đã giúp mình xác định và sửa triệt để các lỗi sai cố hữu.' ),
		array( 'Văn Hùng', 'Cần Thơ', 6.0, 'Luyện đề Mock Test full 4 kỹ năng trong môi trường mô phỏng thi thật giúp mình quen với áp lực thời gian. Kết quả thi thật rất sát với điểm Mock mình làm trên Checkmate.' ),
		array( 'Mỹ Duyên', 'Bình Dương', 7.0, 'Mình là người đi làm, không có nhiều thời gian. Các bài giảng ngắn gọn, súc tích và AI hỗ trợ hỏi đáp bài học rất phù hợp để mình học tranh thủ.' ),
		array( 'Hoàng Phúc', 'Đồng Nai', 6.5, 'Tính năng Topic Talk vô cùng tiện lợi! Mình có thể luyện nói các chủ đề bất cứ lúc nào, bất cứ nơi đâu mà không sợ ai đánh giá. Phân tích kết quả rất chuyên nghiệp.' ),
		array( 'Trần Thảo', 'Nghệ An', 7.5, 'Các tính năng ở Checkmate được cập nhật liên tục và rất thú vị. Giá thì hạt rẻ nữa' ),
		array( 'Đức Nam', 'Huế', 7.0, 'Bộ đề IELTS được cập nhật liên tục giúp mình chuẩn bị kỹ lưỡng cho phần Speaking Part 2 và Part 3. Mình đã gặp lại chủ đề đã luyện trong phòng thi!' ),
		array( 'Thị Bích', 'Quảng Ninh', 6.0, 'Mình chỉ dùng gói Test Pass để luyện đề, và 10 lượt chấm Speaking/Writing AI giới hạn ban đầu đã đủ để mình hiểu được tiêu chí chấm điểm và tự điều chỉnh. Đạt được band 6.0 sau 4 tháng!' ),
	);

	foreach ( $items as $i => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'cm_feedback',
				'post_status'  => 'publish',
				'post_title'   => $item[0],
				'post_content' => $item[3],
				'menu_order'   => $i,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_cm_location', $item[1] );
			update_post_meta( $id, '_cm_rating', (string) $item[2] );
		}
	}
	update_option( 'cm_content_feedback_seeded', 1 );
}

/**
 * Seed teachers (without images — frontend keeps local assets as fallback by name).
 */
function cm_content_seed_teachers() {
	if ( get_option( 'cm_content_teachers_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'cm_teacher', 'posts_per_page' => 1, 'post_status' => 'any' ) );
	if ( $existing ) {
		update_option( 'cm_content_teachers_seeded', 1 );
		return;
	}

	$teachers = array(
		array(
			'name'  => 'Cô Phạm Ngọc Liên',
			'role'  => 'Cố vấn Học thuật',
			'score' => 'IELTS 8.5',
			'sections' => "🎓 Học thuật\n- Thủ khoa đầu vào ngành Ngôn ngữ Anh – ULIS; tốt nghiệp loại Giỏi\n- Thạc sĩ Ngôn ngữ Anh – Trường Đại học Ngoại ngữ, ĐHQGHN\n💼 Kinh nghiệm & Vai trò\n- Cựu giảng viên Khoa Tiếng Anh – Đại học Mở Hà Nội\n- Phiên dịch viên cho các hội thảo của Chính phủ, NGOs và tập đoàn quốc tế (Google, FPT, …)\n- 10 năm kinh nghiệm giảng dạy IELTS",
		),
		array(
			'name'  => 'Thầy Phan Tất Bách',
			'role'  => 'Cố vấn Học thuật & Nghiên cứu Ngôn ngữ',
			'score' => 'IELTS 8.5',
			'sections' => "🎓 Học thuật & Nghiên cứu\n- Nghiên cứu sinh Tiến sĩ Ngôn ngữ học Tính toán – ĐH Leuven (Học bổng Marie Skłodowska-Curie của EU)\n- Thủ khoa đầu ra Thạc sĩ Ngôn ngữ học – Đại học Stirling\n💼 Kinh nghiệm & Vai trò\n- 7 năm kinh nghiệm giảng dạy & xây dựng khung đánh giá IELTS\n- Chứng chỉ IELTS 8.5 Overall",
		),
		array(
			'name'  => 'Thầy Nguyễn Duy Anh',
			'role'  => 'Giám đốc Học thuật IELTS Checkmate',
			'score' => 'IELTS 8.0',
			'sections' => "🎓 Học thuật\n- Cử nhân Học viện Báo chí & Tuyên truyền – Khoa Quan hệ Quốc tế\n- Chứng chỉ giảng dạy quốc tế TESOL · IELTS 8.0\n💼 Kinh nghiệm & Vai trò\n- 5 năm Quản lý Chất lượng học tập & Sản phẩm – Galaxy Education\n- 4 năm giảng dạy IELTS tại các trung tâm lớn, hỗ trợ 100+ học viên đạt 6.5+",
		),
	);

	foreach ( $teachers as $i => $t ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'cm_teacher',
				'post_status' => 'publish',
				'post_title'  => $t['name'],
				'menu_order'  => $i,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_cm_role', $t['role'] );
			update_post_meta( $id, '_cm_score', $t['score'] );
			update_post_meta( $id, '_cm_sections', $t['sections'] );
		}
	}
	update_option( 'cm_content_teachers_seeded', 1 );
}
