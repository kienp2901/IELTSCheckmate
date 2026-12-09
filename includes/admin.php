<?php
/**
 * Admin settings pages.
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register settings submenus.
 */
function cm_content_settings_admin_menu() {
	$pages = array(
		'cm-settings-header'      => array( 'Header', 'cm_content_render_section_page', 'header' ),
		'cm-settings-hero'        => array( 'Hero', 'cm_content_render_section_page', 'hero' ),
		'cm-settings-pain'        => array( 'Pain', 'cm_content_render_section_page', 'pain' ),
		'cm-settings-positioning' => array( 'Positioning', 'cm_content_render_section_page', 'positioning' ),
		'cm-settings-system'      => array( 'System', 'cm_content_render_section_page', 'system' ),
		'cm-settings-aidemo'      => array( 'AI Demo', 'cm_content_render_section_page', 'aidemo' ),
		'cm-settings-platform'    => array( 'Platform', 'cm_content_render_section_page', 'platform' ),
		'cm-settings-proof'       => array( 'Proof', 'cm_content_render_section_page', 'proof' ),
		'cm-settings-commitment'  => array( 'Commitment', 'cm_content_render_section_page', 'commitment' ),
		'cm-settings-final-cta'   => array( 'Final CTA', 'cm_content_render_section_page', 'final_cta' ),
		'cm-settings-contact'     => array( 'Contact', 'cm_content_render_section_page', 'contact' ),
		'cm-settings-footer'      => array( 'Footer & Float', 'cm_content_render_section_page', 'footer' ),
		'cm-settings-courses-ui'  => array( 'Courses UI', 'cm_content_render_section_page', 'courses_ui' ),
		'cm-settings-teachers-ui' => array( 'Teachers UI', 'cm_content_render_section_page', 'teachers' ),
		'cm-settings-feedback-ui' => array( 'Feedback UI', 'cm_content_render_section_page', 'feedback' ),
		'cm-settings-faq-ui'      => array( 'FAQ UI', 'cm_content_render_section_page', 'faq' ),
		'cm-settings-schedule-ui' => array( 'Schedule UI', 'cm_content_render_section_page', 'schedule' ),
		'cm-settings-course-detail' => array( 'Course Detail', 'cm_content_render_section_page', 'course_detail' ),
		'cm-settings-consult'      => array( 'Consult Dialog', 'cm_content_render_section_page', 'consult' ),
		'cm-settings-terms'        => array( 'Terms', 'cm_content_render_section_page', 'terms' ),
		'cm-settings-privacy'      => array( 'Privacy', 'cm_content_render_section_page', 'privacy' ),
	);

	foreach ( $pages as $slug => $meta ) {
		add_submenu_page(
			'checkmate-content',
			$meta[0],
			$meta[0],
			'edit_posts',
			$slug,
			function () use ( $meta ) {
				cm_content_render_section_page( $meta[2], $meta[0] );
			}
		);
	}
}
add_action( 'admin_menu', 'cm_content_settings_admin_menu', 99 );

/**
 * Save handler.
 */
function cm_content_handle_settings_save() {
	if ( ! isset( $_POST['cm_settings_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cm_settings_nonce'] ) ), 'cm_content_settings_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$section = isset( $_POST['cm_settings_section'] ) ? sanitize_key( wp_unslash( $_POST['cm_settings_section'] ) ) : '';
	$defaults = cm_content_settings_defaults();
	if ( ! $section || ! isset( $defaults[ $section ] ) ) {
		return;
	}

	$current = cm_content_get_settings();
	$posted  = isset( $_POST['cm_fields'] ) && is_array( $_POST['cm_fields'] ) ? wp_unslash( $_POST['cm_fields'] ) : array();
	$clean   = array();

	foreach ( $defaults[ $section ] as $key => $default_val ) {
		$raw = isset( $posted[ $key ] ) ? $posted[ $key ] : $default_val;
		if ( 'body_html' === $key ) {
			$clean[ $key ] = wp_kses_post( (string) $raw );
			continue;
		}
		if ( false !== strpos( $key, 'url' ) || false !== strpos( $key, 'href' ) ) {
			$clean[ $key ] = esc_url_raw( (string) $raw );
			if ( '' === $clean[ $key ] && is_string( $raw ) && 0 === strpos( $raw, '#' ) ) {
				$clean[ $key ] = sanitize_text_field( $raw );
			}
			if ( '' === $clean[ $key ] && is_string( $raw ) && ( 0 === strpos( $raw, '/' ) || 'dialog' === $raw ) ) {
				$clean[ $key ] = sanitize_text_field( $raw );
			}
			continue;
		}
		if ( false !== strpos( $key, '_id' ) ) {
			$clean[ $key ] = (string) absint( $raw );
			continue;
		}
		if ( is_string( $raw ) && ( false !== strpos( $raw, "\n" ) || strlen( $raw ) > 200 ) ) {
			$clean[ $key ] = sanitize_textarea_field( $raw );
			continue;
		}
		$clean[ $key ] = sanitize_text_field( (string) $raw );
	}

	$current[ $section ] = $clean;
	update_option( 'checkmate_content_settings', $current );

	$page_map = array(
		'header'      => 'cm-settings-header',
		'hero'        => 'cm-settings-hero',
		'pain'        => 'cm-settings-pain',
		'positioning' => 'cm-settings-positioning',
		'system'      => 'cm-settings-system',
		'aidemo'      => 'cm-settings-aidemo',
		'platform'    => 'cm-settings-platform',
		'proof'       => 'cm-settings-proof',
		'commitment'  => 'cm-settings-commitment',
		'final_cta'   => 'cm-settings-final-cta',
		'contact'     => 'cm-settings-contact',
		'footer'      => 'cm-settings-footer',
		'courses_ui'  => 'cm-settings-courses-ui',
		'teachers'    => 'cm-settings-teachers-ui',
		'feedback'    => 'cm-settings-feedback-ui',
		'faq'         => 'cm-settings-faq-ui',
		'schedule'    => 'cm-settings-schedule-ui',
		'course_detail' => 'cm-settings-course-detail',
		'consult'     => 'cm-settings-consult',
		'terms'       => 'cm-settings-terms',
		'privacy'     => 'cm-settings-privacy',
	);
	$redirect = $page_map[ $section ] ?? 'checkmate-content';
	wp_safe_redirect( add_query_arg( array( 'page' => $redirect, 'updated' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_init', 'cm_content_handle_settings_save' );

/**
 * Media picker for logo fields.
 *
 * @param string $hook Hook.
 */
function cm_content_admin_assets( $hook ) {
	if ( false === strpos( (string) $hook, 'cm-settings' ) ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script(
		'jquery',
		"(function($){
			$(document).on('click', '.cm-media-upload', function(e){
				e.preventDefault();
				var btn = $(this);
				var input = $(btn.data('target'));
				var preview = $(btn.data('preview'));
				var frame = wp.media({ title: 'Chọn ảnh', button: { text: 'Dùng ảnh này' }, multiple: false });
				frame.on('select', function(){
					var att = frame.state().get('selection').first().toJSON();
					input.val(att.id);
					var url = (att.sizes && att.sizes.medium) ? att.sizes.medium.url : att.url;
					preview.html('<img src=\"'+url+'\" style=\"max-height:64px;max-width:200px;\" alt=\"\">');
				});
				frame.open();
			});
			$(document).on('click', '.cm-media-remove', function(e){
				e.preventDefault();
				$($(this).data('target')).val('0');
				$($(this).data('preview')).empty();
			});
		})(jQuery);"
	);
}
add_action( 'admin_enqueue_scripts', 'cm_content_admin_assets' );

/**
 * Render a settings section page.
 *
 * @param string $section Section key.
 * @param string $title Page title.
 */
function cm_content_render_section_page( $section, $title ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$s      = cm_content_get_settings();
	$fields = $s[ $section ] ?? array();
	?>
	<div class="wrap">
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( ! empty( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Đã lưu.</p></div>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'cm_content_settings_save', 'cm_settings_nonce' ); ?>
			<input type="hidden" name="cm_settings_section" value="<?php echo esc_attr( $section ); ?>">
			<table class="form-table" role="presentation">
				<?php foreach ( $fields as $key => $value ) : ?>
					<tr>
						<th scope="row"><label for="cm_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $key ); ?></label></th>
						<td>
							<?php if ( 'logo_id' === $key ) : ?>
								<?php
								$id  = absint( $value );
								$url = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
								?>
								<input type="hidden" name="cm_fields[<?php echo esc_attr( $key ); ?>]" id="cm_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( (string) $id ); ?>">
								<div id="cm_preview_<?php echo esc_attr( $key ); ?>" style="margin-bottom:8px;">
									<?php if ( $url ) : ?>
										<img src="<?php echo esc_url( $url ); ?>" style="max-height:64px;max-width:200px;" alt="">
									<?php endif; ?>
								</div>
								<button type="button" class="button cm-media-upload" data-target="#cm_<?php echo esc_attr( $key ); ?>" data-preview="#cm_preview_<?php echo esc_attr( $key ); ?>">Chọn ảnh</button>
								<button type="button" class="button cm-media-remove" data-target="#cm_<?php echo esc_attr( $key ); ?>" data-preview="#cm_preview_<?php echo esc_attr( $key ); ?>">Xóa</button>
							<?php elseif ( is_string( $value ) && ( false !== strpos( $value, "\n" ) || strlen( $value ) > 120 ) ) : ?>
								<textarea class="large-text" rows="<?php echo 'body_html' === $key ? '20' : '6'; ?>" id="cm_<?php echo esc_attr( $key ); ?>" name="cm_fields[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
							<?php else : ?>
								<input class="large-text" type="text" id="cm_<?php echo esc_attr( $key ); ?>" name="cm_fields[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $value ); ?>">
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'Lưu' ); ?>
		</form>
	</div>
	<?php
}
