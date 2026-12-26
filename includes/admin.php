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
		'cm-settings-header'        => array( 'Đầu trang', 'header' ),
		'cm-settings-hero'          => array( 'Banner chính', 'hero' ),
		'cm-settings-pain'          => array( 'Vấn đề học viên', 'pain' ),
		'cm-settings-positioning'   => array( 'Định vị', 'positioning' ),
		'cm-settings-system'        => array( 'Hệ thống học', 'system' ),
		'cm-settings-aidemo'        => array( 'Minh họa AI', 'aidemo' ),
		'cm-settings-platform'      => array( 'Nền tảng', 'platform' ),
		'cm-settings-proof'         => array( 'Bằng chứng tiến bộ', 'proof' ),
		'cm-settings-commitment'    => array( 'Cam kết', 'commitment' ),
		'cm-settings-final-cta'     => array( 'Kêu gọi cuối trang', 'final_cta' ),
		'cm-settings-contact'       => array( 'Form tư vấn', 'contact' ),
		'cm-settings-footer'        => array( 'Chân trang', 'footer' ),
		'cm-settings-courses-ui'    => array( 'Khối khóa học', 'courses_ui' ),
		'cm-settings-teachers-ui'   => array( 'Khối giảng viên', 'teachers' ),
		'cm-settings-feedback-ui'   => array( 'Khối phản hồi', 'feedback' ),
		'cm-settings-faq-ui'        => array( 'Khối câu hỏi', 'faq' ),
		'cm-settings-schedule-ui'   => array( 'Khối lịch khai giảng', 'schedule' ),
		'cm-settings-course-detail' => array( 'Trang chi tiết khóa', 'course_detail' ),
		'cm-settings-consult'       => array( 'Hộp thoại tư vấn', 'consult' ),
		'cm-settings-terms'         => array( 'Điều khoản', 'terms' ),
		'cm-settings-privacy'       => array( 'Chính sách bảo mật', 'privacy' ),
	);

	foreach ( $pages as $slug => $meta ) {
		add_submenu_page(
			'checkmate-content',
			$meta[0],
			$meta[0],
			'edit_posts',
			$slug,
			function () use ( $meta ) {
				cm_content_render_section_page( $meta[1], $meta[0] );
			}
		);
	}
}
add_action( 'admin_menu', 'cm_content_settings_admin_menu', 99 );

/**
 * Settings page slug for a section.
 *
 * @param string $section Section.
 * @return string
 */
function cm_content_settings_page_slug( $section ) {
	$map = array(
		'header'        => 'cm-settings-header',
		'hero'          => 'cm-settings-hero',
		'pain'          => 'cm-settings-pain',
		'positioning'   => 'cm-settings-positioning',
		'system'        => 'cm-settings-system',
		'aidemo'        => 'cm-settings-aidemo',
		'platform'      => 'cm-settings-platform',
		'proof'         => 'cm-settings-proof',
		'commitment'    => 'cm-settings-commitment',
		'final_cta'     => 'cm-settings-final-cta',
		'contact'       => 'cm-settings-contact',
		'footer'        => 'cm-settings-footer',
		'courses_ui'    => 'cm-settings-courses-ui',
		'teachers'      => 'cm-settings-teachers-ui',
		'feedback'      => 'cm-settings-feedback-ui',
		'faq'           => 'cm-settings-faq-ui',
		'schedule'      => 'cm-settings-schedule-ui',
		'course_detail' => 'cm-settings-course-detail',
		'consult'       => 'cm-settings-consult',
		'terms'         => 'cm-settings-terms',
		'privacy'       => 'cm-settings-privacy',
	);
	return $map[ $section ] ?? 'checkmate-content';
}

/**
 * Save handler. Structured editors are converted back to the stored string format.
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

	$section  = isset( $_POST['cm_settings_section'] ) ? sanitize_key( wp_unslash( $_POST['cm_settings_section'] ) ) : '';
	$defaults = cm_content_settings_defaults();
	if ( ! $section || ! isset( $defaults[ $section ] ) ) {
		return;
	}

	$current = cm_content_get_settings();
	$posted  = isset( $_POST['cm_fields'] ) && is_array( $_POST['cm_fields'] ) ? wp_unslash( $_POST['cm_fields'] ) : array();
	$ui      = isset( $_POST['cm_ui'] ) && is_array( $_POST['cm_ui'] ) ? wp_unslash( $_POST['cm_ui'] ) : array();
	$clean   = array();

	foreach ( $defaults[ $section ] as $key => $default_val ) {
		$previous   = $current[ $section ][ $key ] ?? $default_val;
		$structured = cm_content_structured_posted_value( $section, $key, $ui, $previous );
		if ( null !== $structured ) {
			$clean[ $key ] = $structured;
			continue;
		}

		$raw = isset( $posted[ $key ] ) ? $posted[ $key ] : $previous;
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

	wp_safe_redirect( add_query_arg( array( 'page' => cm_content_settings_page_slug( $section ), 'updated' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_init', 'cm_content_handle_settings_save' );

/**
 * Admin assets for settings screens.
 *
 * @param string $hook Hook.
 */
function cm_content_admin_assets( $hook ) {
	if ( false === strpos( (string) $hook, 'cm-settings' ) ) {
		return;
	}
	wp_enqueue_media();
	wp_register_style( 'cm-content-admin', false, array(), CM_CONTENT_VERSION );
	wp_enqueue_style( 'cm-content-admin' );
	wp_add_inline_style( 'cm-content-admin', cm_content_admin_css() );
	wp_add_inline_script( 'jquery', cm_content_admin_js() );
}
add_action( 'admin_enqueue_scripts', 'cm_content_admin_assets' );

/**
 * Settings screen styles.
 *
 * @return string
 */
function cm_content_admin_css() {
	return '
		.cm-admin-intro{max-width:860px;color:#50575e}
		.cm-field{margin:0 0 18px;padding:14px 16px;background:#fff;border:1px solid #dcdcde;border-radius:6px}
		.cm-field > label,.cm-field-label{display:block;font-weight:600;margin:0 0 6px}
		.cm-help{margin:6px 0 0;color:#646970}
		.cm-cards{display:flex;flex-direction:column;gap:10px}
		.cm-card{border:1px solid #dcdcde;border-radius:6px;padding:12px;background:#f6f7f7}
		.cm-card-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
		.cm-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px}
		.cm-grid label{display:block;font-weight:600;margin-bottom:4px}
		.cm-grid .cm-span{grid-column:1 / -1}
		.cm-tone{display:flex;align-items:center;gap:8px}
		.cm-swatch{width:16px;height:16px;border-radius:50%;border:1px solid rgba(0,0,0,.15);flex:0 0 auto}
		.cm-title-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
		.cm-dest-custom{margin-top:6px}
		@media (max-width:782px){.cm-title-grid{grid-template-columns:1fr}}
	';
}

/**
 * Settings screen script: media picker, add/remove cards, color swatch, custom links.
 *
 * @return string
 */
function cm_content_admin_js() {
	return "(function($){
		function reindex(\$list){
			\$list.children('.cm-card').each(function(i){
				var \$card = $(this);
				\$card.find('[name]').each(function(){
					this.name = this.name.replace(/\\[rows\\]\\[[^\\]]+\\]/, '[rows]['+i+']');
				});
				\$card.find('.cm-card-index').text(i+1);
			});
		}
		function paintTone(select){
			var \$select = $(select);
			var color = \$select.find('option:selected').data('color') || '#cbd5e1';
			\$select.closest('.cm-tone').find('.cm-swatch').css('background', color);
		}
		function toggleCustom(select){
			var \$select = $(select);
			var \$custom = \$select.closest('.cm-dest').find('.cm-dest-custom');
			\$custom.toggle(\$select.val() === '__custom__');
		}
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
		$(document).on('click', '.cm-add-card', function(e){
			e.preventDefault();
			var \$list = $($(this).data('target'));
			var html = $($(this).data('template')).html().replace(/__INDEX__/g, String(\$list.children('.cm-card').length));
			\$list.append(html);
			reindex(\$list);
			\$list.children('.cm-card').last().find('select.cm-tone-select').each(function(){ paintTone(this); });
			\$list.children('.cm-card').last().find('select.cm-dest-select').each(function(){ toggleCustom(this); });
		});
		$(document).on('click', '.cm-remove-card', function(e){
			e.preventDefault();
			var \$list = $(this).closest('.cm-cards');
			$(this).closest('.cm-card').remove();
			reindex(\$list);
		});
		$(document).on('change', 'select.cm-tone-select', function(){ paintTone(this); });
		$(document).on('change', 'select.cm-dest-select', function(){ toggleCustom(this); });
		$('select.cm-tone-select').each(function(){ paintTone(this); });
		$('select.cm-dest-select').each(function(){ toggleCustom(this); });
	})(jQuery);";
}

/**
 * Render a tone dropdown with a color dot.
 *
 * @param string $name Input name.
 * @param string $value Current value.
 * @param string $set Option set.
 */
function cm_content_render_tone_select( $name, $value, $set ) {
	$options = cm_content_tone_options( $set );
	if ( '' !== (string) $value && ! isset( $options[ $value ] ) ) {
		$options[ $value ] = array(
			'label' => (string) $value,
			'color' => '#cbd5e1',
		);
	}
	echo '<div class="cm-tone"><span class="cm-swatch" aria-hidden="true"></span>';
	echo '<select class="cm-tone-select" name="' . esc_attr( $name ) . '">';
	foreach ( $options as $opt => $meta ) {
		printf(
			'<option value="%1$s" data-color="%2$s" %3$s>%4$s</option>',
			esc_attr( $opt ),
			esc_attr( $meta['color'] ),
			selected( (string) $value, (string) $opt, false ),
			esc_html( $meta['label'] )
		);
	}
	echo '</select></div>';
}

/**
 * Render one structured column control.
 *
 * @param string $name Input name.
 * @param array  $col Column def.
 * @param string $value Current value.
 */
function cm_content_render_column( $name, $col, $value ) {
	$type = $col['type'] ?? 'text';
	echo '<label>' . esc_html( $col['label'] ) . '</label>';
	if ( 'textarea' === $type ) {
		printf(
			'<textarea class="large-text" rows="3" name="%s">%s</textarea>',
			esc_attr( $name ),
			esc_textarea( (string) $value )
		);
	} elseif ( 'tone' === $type ) {
		cm_content_render_tone_select( $name, (string) $value, $col['set'] );
	} elseif ( 'check' === $type ) {
		printf(
			'<label><input type="checkbox" name="%s" value="1" %s> Có</label>',
			esc_attr( $name ),
			checked( (string) $value, '1', false )
		);
	} elseif ( 'choice' === $type ) {
		$options = cm_content_choice_options( $col['options'] );
		if ( '' !== (string) $value && ! isset( $options[ $value ] ) ) {
			$options[ $value ] = (string) $value;
		}
		echo '<select name="' . esc_attr( $name ) . '">';
		foreach ( $options as $opt => $label ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $opt ), selected( (string) $value, (string) $opt, false ), esc_html( $label ) );
		}
		echo '</select>';
	} elseif ( 'dest' === $type ) {
		$options = cm_content_choice_options( $col['options'] );
		$known   = isset( $options[ $value ] );
		echo '<div class="cm-dest">';
		echo '<select class="cm-dest-select" name="' . esc_attr( $name ) . '">';
		foreach ( $options as $opt => $label ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $opt ), selected( $known ? (string) $value : '__custom__', (string) $opt, false ), esc_html( $label ) );
		}
		printf( '<option value="__custom__" %s>Liên kết khác</option>', selected( $known ? '' : '__custom__', '__custom__', false ) );
		echo '</select>';
		printf(
			'<input class="regular-text cm-dest-custom" type="text" name="%s" value="%s" placeholder="https://... hoặc /duong-dan">',
			esc_attr( preg_replace( '/\[([^\]]+)\]$/', '[$1_custom]', $name ) ),
			esc_attr( $known ? '' : (string) $value )
		);
		echo '</div>';
	} else {
		printf(
			'<input class="regular-text" type="text" name="%s" value="%s" placeholder="%s">',
			esc_attr( $name ),
			esc_attr( (string) $value ),
			esc_attr( $col['placeholder'] ?? '' )
		);
	}
	if ( ! empty( $col['help'] ) ) {
		echo '<p class="cm-help">' . esc_html( $col['help'] ) . '</p>';
	}
}

/**
 * Render one repeater card.
 *
 * @param string $field Field key.
 * @param int|string $index Index or __INDEX__.
 * @param array $columns Columns.
 * @param array $row Values.
 */
function cm_content_render_card( $field, $index, $columns, $row ) {
	echo '<div class="cm-card">';
	echo '<div class="cm-card-head"><strong>Mục <span class="cm-card-index">' . esc_html( is_numeric( $index ) ? (string) ( (int) $index + 1 ) : '' ) . '</span></strong>';
	echo '<button type="button" class="button-link-delete cm-remove-card">Xóa</button></div>';
	echo '<div class="cm-grid">';
	foreach ( $columns as $col ) {
		$span = in_array( $col['type'] ?? 'text', array( 'textarea', 'dest' ), true ) ? ' cm-span' : '';
		echo '<div class="' . esc_attr( trim( $span ) ) . '">';
		$name = 'cm_ui[' . $field . '][rows][' . $index . '][' . $col['key'] . ']';
		cm_content_render_column( $name, $col, $row[ $col['key'] ] ?? '' );
		echo '</div>';
	}
	echo '</div></div>';
}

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
	$defs   = cm_content_structured_fields();
	?>
	<div class="wrap">
		<h1><?php echo esc_html( $title ); ?></h1>
		<p class="cm-admin-intro">Mỗi ô bên dưới là một phần nội dung trên website. Các danh sách được tách thành từng mục riêng, không cần gõ ký hiệu đặc biệt.</p>
		<?php if ( ! empty( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Đã lưu.</p></div>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'cm_content_settings_save', 'cm_settings_nonce' ); ?>
			<input type="hidden" name="cm_settings_section" value="<?php echo esc_attr( $section ); ?>">
			<?php foreach ( $fields as $key => $value ) : ?>
				<?php
				$meta = cm_content_field_meta( $section, $key );
				$def  = $defs[ $section . '.' . $key ] ?? null;
				?>
				<div class="cm-field">
					<div class="cm-field-label"><?php echo esc_html( $meta['label'] ); ?></div>
					<?php if ( $def && 'repeater' === $def['kind'] ) : ?>
						<?php
						$rows = cm_content_rows_from_pipes( $value, $def['columns'] );
						if ( ! $rows ) {
							$rows = array( array() );
						}
						$list_id = 'cm-list-' . $key;
						?>
						<div class="cm-cards" id="<?php echo esc_attr( $list_id ); ?>">
							<?php foreach ( $rows as $i => $row ) : ?>
								<?php cm_content_render_card( $key, $i, $def['columns'], $row ); ?>
							<?php endforeach; ?>
						</div>
						<p><button type="button" class="button cm-add-card" data-target="#<?php echo esc_attr( $list_id ); ?>" data-template="#cm-tmpl-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $def['add'] ); ?></button></p>
						<script type="text/template" id="cm-tmpl-<?php echo esc_attr( $key ); ?>">
							<?php cm_content_render_card( $key, '__INDEX__', $def['columns'], array() ); ?>
						</script>
					<?php elseif ( $def && 'row' === $def['kind'] ) : ?>
						<?php $row = cm_content_rows_from_pipes( $value, $def['columns'] ); $row = $row[0] ?? array(); ?>
						<div class="cm-grid">
							<?php foreach ( $def['columns'] as $col ) : ?>
								<div>
									<?php cm_content_render_column( 'cm_ui[' . $key . '][' . $col['key'] . ']', $col, $row[ $col['key'] ] ?? '' ); ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php elseif ( $def && 'title' === $def['kind'] ) : ?>
						<?php $parts = cm_content_title_parts( $value ); ?>
						<div class="cm-title-grid">
							<div><label>Chữ phía trước</label><input class="regular-text" type="text" name="cm_ui[<?php echo esc_attr( $key ); ?>][before]" value="<?php echo esc_attr( $parts['before'] ); ?>"></div>
							<div><label>Chữ được tô màu</label><input class="regular-text" type="text" name="cm_ui[<?php echo esc_attr( $key ); ?>][mark]" value="<?php echo esc_attr( $parts['mark'] ); ?>"></div>
							<div><label>Chữ phía sau</label><input class="regular-text" type="text" name="cm_ui[<?php echo esc_attr( $key ); ?>][after]" value="<?php echo esc_attr( $parts['after'] ); ?>"></div>
						</div>
					<?php elseif ( $def && 'faqs' === $def['kind'] ) : ?>
						<?php
						$rows = cm_content_faq_rows( $value );
						if ( ! $rows ) {
							$rows = array( array( 'q' => '', 'a' => '' ) );
						}
						$list_id = 'cm-list-' . $key;
						?>
						<div class="cm-cards" id="<?php echo esc_attr( $list_id ); ?>">
							<?php foreach ( $rows as $i => $row ) : ?>
								<div class="cm-card">
									<div class="cm-card-head"><strong>Câu <span class="cm-card-index"><?php echo esc_html( (string) ( $i + 1 ) ); ?></span></strong><button type="button" class="button-link-delete cm-remove-card">Xóa</button></div>
									<p><label>Câu hỏi</label><input class="large-text" type="text" name="cm_ui[<?php echo esc_attr( $key ); ?>][rows][<?php echo (int) $i; ?>][q]" value="<?php echo esc_attr( $row['q'] ); ?>"></p>
									<p><label>Câu trả lời</label><textarea class="large-text" rows="4" name="cm_ui[<?php echo esc_attr( $key ); ?>][rows][<?php echo (int) $i; ?>][a]"><?php echo esc_textarea( $row['a'] ); ?></textarea></p>
								</div>
							<?php endforeach; ?>
						</div>
						<p><button type="button" class="button cm-add-card" data-target="#<?php echo esc_attr( $list_id ); ?>" data-template="#cm-tmpl-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $def['add'] ); ?></button></p>
						<script type="text/template" id="cm-tmpl-<?php echo esc_attr( $key ); ?>">
							<div class="cm-card">
								<div class="cm-card-head"><strong>Câu <span class="cm-card-index"></span></strong><button type="button" class="button-link-delete cm-remove-card">Xóa</button></div>
								<p><label>Câu hỏi</label><input class="large-text" type="text" name="cm_ui[<?php echo esc_attr( $key ); ?>][rows][__INDEX__][q]" value=""></p>
								<p><label>Câu trả lời</label><textarea class="large-text" rows="4" name="cm_ui[<?php echo esc_attr( $key ); ?>][rows][__INDEX__][a]"></textarea></p>
							</div>
						</script>
					<?php elseif ( $def && 'tone' === $def['kind'] ) : ?>
						<?php cm_content_render_tone_select( 'cm_ui[' . $key . ']', (string) $value, $def['set'] ); ?>
					<?php elseif ( 'media' === $meta['type'] ) : ?>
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
					<?php elseif ( 'html' === $meta['type'] ) : ?>
						<textarea class="large-text" rows="18" name="cm_fields[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( (string) $value ); ?></textarea>
					<?php elseif ( 'lines' === $meta['type'] || 'textarea' === $meta['type'] || ( 'auto' === $meta['type'] && is_string( $value ) && ( false !== strpos( $value, "\n" ) || strlen( $value ) > 120 ) ) ) : ?>
						<textarea class="large-text" rows="<?php echo 'lines' === $meta['type'] ? '5' : '4'; ?>" name="cm_fields[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( (string) $value ); ?></textarea>
					<?php else : ?>
						<input class="large-text" type="text" name="cm_fields[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $value ); ?>">
					<?php endif; ?>
					<?php if ( $meta['help'] ) : ?>
						<p class="cm-help"><?php echo esc_html( $meta['help'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<?php submit_button( 'Lưu' ); ?>
		</form>
	</div>
	<?php
}
