<?php
/**
 * Plugin Name: Checkmate Content
 * Description: CMS nội dung landing IELTS Checkmate (settings + CPT + REST API).
 * Version: 1.3.0
 * Author: IELTS Checkmate
 * Text Domain: checkmate-content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_CONTENT_VERSION', '1.3.0' );
define( 'CM_CONTENT_FILE', __FILE__ );
define( 'CM_CONTENT_DIR', plugin_dir_path( __FILE__ ) );
define( 'CM_CONTENT_URL', plugin_dir_url( __FILE__ ) );

require_once CM_CONTENT_DIR . 'includes/settings.php';
require_once CM_CONTENT_DIR . 'includes/cpt-schedule.php';
require_once CM_CONTENT_DIR . 'includes/cpt-course.php';
require_once CM_CONTENT_DIR . 'includes/cpt-feedback.php';
require_once CM_CONTENT_DIR . 'includes/cpt-teacher.php';
require_once CM_CONTENT_DIR . 'includes/cpt-faq.php';
require_once CM_CONTENT_DIR . 'includes/api.php';
require_once CM_CONTENT_DIR . 'includes/admin-fields.php';
require_once CM_CONTENT_DIR . 'includes/admin.php';
require_once CM_CONTENT_DIR . 'includes/seed.php';
require_once CM_CONTENT_DIR . 'includes/export-import.php';

/**
 * Root admin menu.
 */
function cm_content_admin_menu() {
	add_menu_page(
		'Checkmate Content',
		'Checkmate Content',
		'edit_posts',
		'checkmate-content',
		'cm_content_admin_home',
		'dashicons-welcome-learn-more',
		26
	);

	add_submenu_page(
		'checkmate-content',
		'Tổng quan',
		'Tổng quan',
		'edit_posts',
		'checkmate-content',
		'cm_content_admin_home'
	);
}
add_action( 'admin_menu', 'cm_content_admin_menu' );

/**
 * Overview page.
 */
function cm_content_admin_home() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>Checkmate Content</h1>
		<p>Chọn một mục bên dưới để sửa nội dung website. Mỗi phần đã được tách thành ô riêng, không cần gõ ký hiệu đặc biệt.</p>
		<ul style="list-style:disc;margin-left:1.25em;">
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-header' ) ); ?>">Đầu trang</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-hero' ) ); ?>">Banner chính</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-pain' ) ); ?>">Vấn đề học viên</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-positioning' ) ); ?>">Định vị</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-system' ) ); ?>">Hệ thống học</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-aidemo' ) ); ?>">Minh họa AI</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=cm_schedule' ) ); ?>">Lịch khai giảng</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=cm_course' ) ); ?>">Khóa học</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-platform' ) ); ?>">Nền tảng</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-proof' ) ); ?>">Bằng chứng tiến bộ</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-course-detail' ) ); ?>">Trang chi tiết khóa</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-consult' ) ); ?>">Hộp thoại tư vấn</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=cm_feedback' ) ); ?>">Phản hồi học viên</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=cm_teacher' ) ); ?>">Giảng viên</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-commitment' ) ); ?>">Cam kết</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-final-cta' ) ); ?>">Kêu gọi cuối trang</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-contact' ) ); ?>">Form tư vấn</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=cm_faq' ) ); ?>">Câu hỏi thường gặp</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-footer' ) ); ?>">Chân trang</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-terms' ) ); ?>">Điều khoản</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-settings-privacy' ) ); ?>">Chính sách bảo mật</a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-export-import' ) ); ?>"><strong>Export / Import</strong></a> — mang content staging → prod (không đụng user / options site)</li>
		</ul>
	</div>
	<?php
}

register_activation_hook( __FILE__, 'cm_content_activate' );

/**
 * Activation: CPT rewrite + seed.
 */
function cm_content_activate() {
	cm_content_register_schedule_cpt();
	cm_content_register_course_cpt();
	cm_content_register_feedback_cpt();
	cm_content_register_teacher_cpt();
	cm_content_register_faq_cpt();
	flush_rewrite_rules();
	cm_content_seed_all();
}
