<?php
/**
 * Export / Import Checkmate content only (settings + CPT + media).
 * Does not touch users, siteurl, or unrelated wp_options.
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CPT types included in export/import.
 *
 * @return string[]
 */
function cm_content_portable_post_types() {
	return array( 'cm_course', 'cm_schedule', 'cm_teacher', 'cm_feedback', 'cm_faq' );
}

/**
 * Meta keys to export per CPT (empty = all public _cm_* via get_post_meta).
 *
 * @return array<string,string[]>
 */
function cm_content_portable_meta_keys() {
	return array(
		'cm_course'   => array( '_cm_course_data', '_cm_course_id' ),
		'cm_schedule' => array( '_cm_level', '_cm_format', '_cm_date', '_cm_days', '_cm_sessions_per_week', '_cm_time', '_cm_size', '_cm_course_ids', '_cm_code', '_cm_seats', '_cm_status' ),
		'cm_teacher'  => array( '_cm_role', '_cm_score', '_cm_profile_link', '_cm_sections' ),
		'cm_feedback' => array( '_cm_location', '_cm_rating' ),
		'cm_faq'      => array(),
	);
}

/**
 * Register admin page.
 */
function cm_content_export_import_menu() {
	add_submenu_page(
		'checkmate-content',
		'Export / Import',
		'Export / Import',
		'manage_options',
		'cm-export-import',
		'cm_content_render_export_import_page'
	);
}
add_action( 'admin_menu', 'cm_content_export_import_menu', 100 );

/**
 * Handle export download + import upload.
 */
function cm_content_handle_export_import() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['cm_export_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cm_export_nonce'] ) ), 'cm_content_export' ) ) {
		cm_content_run_export();
		return;
	}

	if ( isset( $_POST['cm_import_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cm_import_nonce'] ) ), 'cm_content_import' ) ) {
		$overwrite = ! empty( $_POST['cm_import_overwrite'] );
		$result    = cm_content_run_import( $overwrite );
		$args      = array( 'page' => 'cm-export-import' );
		if ( is_wp_error( $result ) ) {
			$args['cm_import_error'] = rawurlencode( $result->get_error_message() );
		} else {
			$args['cm_imported'] = '1';
			$args['cm_counts']   = rawurlencode( wp_json_encode( $result ) );
		}
		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
	}
}
add_action( 'admin_init', 'cm_content_handle_export_import' );

/**
 * Collect attachment IDs referenced by settings (keys ending with _id).
 *
 * @param mixed $data Settings tree.
 * @return int[]
 */
function cm_content_collect_settings_media_ids( $data ) {
	$ids = array();
	if ( ! is_array( $data ) ) {
		return $ids;
	}
	foreach ( $data as $key => $value ) {
		if ( is_array( $value ) ) {
			$ids = array_merge( $ids, cm_content_collect_settings_media_ids( $value ) );
			continue;
		}
		if ( is_string( $key ) && false !== strpos( $key, '_id' ) ) {
			$id = absint( $value );
			if ( $id > 0 && wp_attachment_is_image( $id ) ) {
				$ids[] = $id;
			}
		}
	}
	return array_values( array_unique( $ids ) );
}

/**
 * Remap settings media IDs after import.
 *
 * @param mixed              $data Settings.
 * @param array<string,int>  $map  Export key => new attachment ID.
 * @return mixed
 */
function cm_content_remap_settings_media_ids( $data, $map ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	$out = array();
	foreach ( $data as $key => $value ) {
		if ( is_array( $value ) ) {
			$out[ $key ] = cm_content_remap_settings_media_ids( $value, $map );
			continue;
		}
		if ( is_string( $key ) && false !== strpos( $key, '_id' ) ) {
			$old = absint( $value );
			$ek  = $old > 0 ? 'att_' . $old : '';
			$out[ $key ] = ( $ek && isset( $map[ $ek ] ) ) ? (string) $map[ $ek ] : (string) $value;
			continue;
		}
		$out[ $key ] = $value;
	}
	return $out;
}

/**
 * Build export payload + media file map.
 *
 * @return array{payload:array,files:array<string,string>}
 */
function cm_content_build_export_bundle() {
	$media_ids = cm_content_collect_settings_media_ids( cm_content_get_settings() );
	$posts_out = array();
	$meta_map  = cm_content_portable_meta_keys();

	foreach ( cm_content_portable_post_types() as $post_type ) {
		$q = new WP_Query(
			array(
				'post_type'      => $post_type,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => -1,
				'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
				'no_found_rows'  => true,
			)
		);
		$items = array();
		foreach ( $q->posts as $post ) {
			$meta = array();
			$keys = $meta_map[ $post_type ] ?? array();
			foreach ( $keys as $mk ) {
				$meta[ $mk ] = get_post_meta( $post->ID, $mk, true );
			}

			$thumb_key = '';
			$thumb_id  = (int) get_post_thumbnail_id( $post );
			if ( $thumb_id > 0 ) {
				$media_ids[] = $thumb_id;
				$thumb_key   = 'att_' . $thumb_id;
			}

			$items[] = array(
				'title'      => get_the_title( $post ),
				'status'     => $post->post_status,
				'content'    => $post->post_content,
				'menu_order' => (int) $post->menu_order,
				'meta'       => $meta,
				'thumbnail'  => $thumb_key,
			);
		}
		$posts_out[ $post_type ] = $items;
	}

	$media_ids = array_values( array_unique( array_filter( array_map( 'absint', $media_ids ) ) ) );
	$media     = array();
	$files     = array();

	foreach ( $media_ids as $id ) {
		$path = get_attached_file( $id );
		if ( ! $path || ! file_exists( $path ) ) {
			continue;
		}
		$key      = 'att_' . $id;
		$filename = wp_basename( $path );
		$media[ $key ] = array(
			'filename' => $filename,
			'mime'     => (string) get_post_mime_type( $id ),
			'title'    => get_the_title( $id ),
			'alt'      => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
		);
		$files[ $key ] = $path;
	}

	$payload = array(
		'format'      => 'checkmate-content',
		'version'     => 1,
		'exported_at' => gmdate( 'c' ),
		'source_url'  => home_url( '/' ),
		'settings'    => cm_content_get_settings(),
		'posts'       => $posts_out,
		'media'       => $media,
	);

	return array(
		'payload' => $payload,
		'files'   => $files,
	);
}

/**
 * Stream ZIP download to browser.
 */
function cm_content_run_export() {
	if ( ! class_exists( 'ZipArchive' ) ) {
		wp_die( 'PHP ZipArchive không khả dụng trên server. Cần extension zip để export kèm media.' );
	}

	@set_time_limit( 300 );
	$bundle  = cm_content_build_export_bundle();
	$payload = $bundle['payload'];
	$files   = $bundle['files'];

	$tmp = wp_tempnam( 'checkmate-content-export' );
	if ( ! $tmp ) {
		wp_die( 'Không tạo được file tạm.' );
	}
	$zip_path = $tmp . '.zip';
	@unlink( $tmp );

	$zip = new ZipArchive();
	if ( true !== $zip->open( $zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		wp_die( 'Không mở được ZIP.' );
	}

	$zip->addFromString( 'content.json', wp_json_encode( $payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) );
	foreach ( $files as $key => $path ) {
		$filename = $payload['media'][ $key ]['filename'] ?? wp_basename( $path );
		$zip->addFile( $path, 'media/' . $key . '__' . $filename );
	}
	$zip->close();

	$download = 'checkmate-content-' . gmdate( 'Ymd-His' ) . '.zip';
	nocache_headers();
	header( 'Content-Type: application/zip' );
	header( 'Content-Disposition: attachment; filename="' . $download . '"' );
	header( 'Content-Length: ' . (string) filesize( $zip_path ) );
	readfile( $zip_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
	@unlink( $zip_path );
	exit;
}

/**
 * Delete all portable CPT posts (force).
 */
function cm_content_delete_portable_posts() {
	foreach ( cm_content_portable_post_types() as $post_type ) {
		$ids = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
	}
}

/**
 * Import media from extracted folder; return map export_key => new attachment ID.
 *
 * @param string $media_dir Path to media/.
 * @param array  $media_meta Manifest media entries.
 * @return array<string,int>|WP_Error
 */
function cm_content_import_media_files( $media_dir, $media_meta ) {
	if ( ! is_array( $media_meta ) ) {
		$media_meta = array();
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$map    = array();
	$by_key = array();
	if ( is_dir( $media_dir ) ) {
		$entries = scandir( $media_dir );
		if ( is_array( $entries ) ) {
			foreach ( $entries as $base ) {
				if ( '.' === $base || '..' === $base ) {
					continue;
				}
				$path = trailingslashit( $media_dir ) . $base;
				if ( ! is_file( $path ) ) {
					continue;
				}
				if ( preg_match( '/^(att_\d+)__/', $base, $m ) ) {
					$by_key[ $m[1] ] = $path;
				}
			}
		}
	}

	foreach ( $media_meta as $key => $info ) {
		$path = $by_key[ $key ] ?? '';
		if ( ! $path || ! file_exists( $path ) ) {
			continue;
		}

		$filename = ! empty( $info['filename'] ) ? sanitize_file_name( $info['filename'] ) : wp_basename( $path );
		$tmp      = wp_tempnam( $filename );
		if ( ! $tmp || ! copy( $path, $tmp ) ) {
			continue;
		}

		$file_array = array(
			'name'     => $filename,
			'tmp_name' => $tmp,
			'type'     => ! empty( $info['mime'] ) ? $info['mime'] : mime_content_type( $tmp ),
			'error'    => 0,
			'size'     => filesize( $tmp ),
		);

		$id = media_handle_sideload( $file_array, 0, ! empty( $info['title'] ) ? $info['title'] : null );
		if ( is_wp_error( $id ) ) {
			@unlink( $tmp );
			continue;
		}
		if ( ! empty( $info['alt'] ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $info['alt'] ) );
		}
		$map[ $key ] = (int) $id;
	}

	return $map;
}

/**
 * Mark seed flags so activation seed won't re-insert.
 */
function cm_content_mark_seeded_after_import() {
	update_option( 'cm_content_schedules_seeded', 1 );
	update_option( 'cm_content_courses_seeded', 1 );
	update_option( 'cm_content_faqs_seeded', 1 );
	update_option( 'cm_content_feedback_seeded', 1 );
	update_option( 'cm_content_teachers_seeded', 1 );
}

/**
 * Run import from uploaded ZIP.
 *
 * @param bool $overwrite Replace existing Checkmate CPT posts.
 * @return array|WP_Error Counts on success.
 */
function cm_content_run_import( $overwrite ) {
	if ( empty( $_FILES['cm_import_file']['tmp_name'] ) ) {
		return new WP_Error( 'no_file', 'Chưa chọn file ZIP.' );
	}
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'no_zip', 'PHP ZipArchive không khả dụng.' );
	}

	@set_time_limit( 300 );

	$file = $_FILES['cm_import_file']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$name = isset( $file['name'] ) ? (string) $file['name'] : '';
	if ( ! preg_match( '/\.zip$/i', $name ) ) {
		return new WP_Error( 'bad_type', 'File phải là .zip (export từ Checkmate Content).' );
	}

	// Bypass finicky zip mime checks; we already validated .zip extension.
	$overrides = array(
		'test_form' => false,
		'test_type' => false,
	);
	$upload = wp_handle_upload( $file, $overrides );
	if ( isset( $upload['error'] ) ) {
		return new WP_Error( 'upload', $upload['error'] );
	}

	$zip_path = $upload['file'];
	$extract  = trailingslashit( get_temp_dir() ) . 'cm-import-' . wp_generate_password( 8, false );
	if ( ! wp_mkdir_p( $extract ) ) {
		@unlink( $zip_path );
		return new WP_Error( 'tmpdir', 'Không tạo được thư mục giải nén.' );
	}

	$zip = new ZipArchive();
	if ( true !== $zip->open( $zip_path ) ) {
		@unlink( $zip_path );
		cm_content_rrmdir( $extract );
		return new WP_Error( 'zip_open', 'Không mở được file ZIP.' );
	}
	$zip->extractTo( $extract );
	$zip->close();
	@unlink( $zip_path );

	$json_path = trailingslashit( $extract ) . 'content.json';
	if ( ! file_exists( $json_path ) ) {
		cm_content_rrmdir( $extract );
		return new WP_Error( 'no_json', 'ZIP thiếu content.json.' );
	}

	$payload = json_decode( (string) file_get_contents( $json_path ), true );
	if ( ! is_array( $payload ) || ( $payload['format'] ?? '' ) !== 'checkmate-content' ) {
		cm_content_rrmdir( $extract );
		return new WP_Error( 'bad_json', 'Nội dung export không hợp lệ.' );
	}

	$media_map = cm_content_import_media_files(
		trailingslashit( $extract ) . 'media',
		$payload['media'] ?? array()
	);

	if ( $overwrite ) {
		cm_content_delete_portable_posts();
	}

	$settings = isset( $payload['settings'] ) && is_array( $payload['settings'] )
		? $payload['settings']
		: array();
	$settings = cm_content_remap_settings_media_ids( $settings, $media_map );
	$defaults = cm_content_settings_defaults();
	$merged   = array();
	foreach ( $defaults as $section => $fields ) {
		$merged[ $section ] = isset( $settings[ $section ] ) && is_array( $settings[ $section ] )
			? array_merge( $fields, $settings[ $section ] )
			: $fields;
	}
	update_option( 'checkmate_content_settings', $merged );

	$counts = array(
		'media'    => count( $media_map ),
		'settings' => 1,
	);
	$posts  = isset( $payload['posts'] ) && is_array( $payload['posts'] ) ? $payload['posts'] : array();

	foreach ( cm_content_portable_post_types() as $post_type ) {
		$items = isset( $posts[ $post_type ] ) && is_array( $posts[ $post_type ] ) ? $posts[ $post_type ] : array();
		$n     = 0;
		foreach ( $items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => $post_type,
					'post_status'  => ! empty( $item['status'] ) ? sanitize_key( $item['status'] ) : 'publish',
					'post_title'   => sanitize_text_field( $item['title'] ?? '' ),
					'post_content' => wp_kses_post( $item['content'] ?? '' ),
					'menu_order'   => isset( $item['menu_order'] ) ? (int) $item['menu_order'] : 0,
				),
				true
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			if ( ! empty( $item['meta'] ) && is_array( $item['meta'] ) ) {
				foreach ( $item['meta'] as $mk => $mv ) {
					update_post_meta( $id, sanitize_key( $mk ), $mv );
				}
			}
			$thumb_key = isset( $item['thumbnail'] ) ? (string) $item['thumbnail'] : '';
			if ( $thumb_key && isset( $media_map[ $thumb_key ] ) ) {
				set_post_thumbnail( $id, $media_map[ $thumb_key ] );
			}
			++$n;
		}
		$counts[ $post_type ] = $n;
	}

	cm_content_mark_seeded_after_import();
	delete_option( 'cm_content_shared_schedules' );
	cm_content_migrate_shared_schedules();
	update_option( 'cm_content_shared_schedules', '1' );
	cm_content_rrmdir( $extract );

	return $counts;
}

/**
 * Recursively remove a directory.
 *
 * @param string $dir Directory.
 */
function cm_content_rrmdir( $dir ) {
	if ( ! is_dir( $dir ) ) {
		return;
	}
	$items = scandir( $dir );
	if ( ! $items ) {
		return;
	}
	foreach ( $items as $item ) {
		if ( '.' === $item || '..' === $item ) {
			continue;
		}
		$path = $dir . DIRECTORY_SEPARATOR . $item;
		if ( is_dir( $path ) ) {
			cm_content_rrmdir( $path );
		} else {
			@unlink( $path );
		}
	}
	@rmdir( $dir );
}

/**
 * Admin UI.
 */
function cm_content_render_export_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$counts = array();
	foreach ( cm_content_portable_post_types() as $pt ) {
		$c = wp_count_posts( $pt );
		$counts[ $pt ] = isset( $c->publish ) ? (int) $c->publish : 0;
	}
	$has_settings = false !== get_option( 'checkmate_content_settings', false );
	?>
	<div class="wrap">
		<h1>Export / Import Checkmate Content</h1>
		<p>Chỉ mang <strong>settings + CPT + ảnh</strong> của Checkmate. <strong>Không</strong> đụng user admin, <code>siteurl</code>, hay options khác của site.</p>

		<?php if ( ! empty( $_GET['cm_imported'] ) ) : ?>
			<?php
			$raw = isset( $_GET['cm_counts'] ) ? json_decode( rawurldecode( wp_unslash( $_GET['cm_counts'] ) ), true ) : array(); // phpcs:ignore
			?>
			<div class="notice notice-success is-dismissible">
				<p><strong>Import thành công.</strong>
					<?php if ( is_array( $raw ) ) : ?>
						Media: <?php echo (int) ( $raw['media'] ?? 0 ); ?>,
						Courses: <?php echo (int) ( $raw['cm_course'] ?? 0 ); ?>,
						Schedules: <?php echo (int) ( $raw['cm_schedule'] ?? 0 ); ?>,
						Teachers: <?php echo (int) ( $raw['cm_teacher'] ?? 0 ); ?>,
						Feedback: <?php echo (int) ( $raw['cm_feedback'] ?? 0 ); ?>,
						FAQ: <?php echo (int) ( $raw['cm_faq'] ?? 0 ); ?>.
					<?php endif; ?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $_GET['cm_import_error'] ) ) : ?>
			<div class="notice notice-error">
				<p><?php echo esc_html( rawurldecode( wp_unslash( $_GET['cm_import_error'] ) ) ); ?></p>
			</div>
		<?php endif; ?>

		<div class="card" style="max-width:720px;padding:16px 20px;margin-top:16px;">
			<h2 style="margin-top:0;">Export (staging)</h2>
			<p>Hiện có:
				Settings <?php echo $has_settings ? '✓' : '—'; ?>,
				Courses <?php echo (int) $counts['cm_course']; ?>,
				Schedules <?php echo (int) $counts['cm_schedule']; ?>,
				Teachers <?php echo (int) $counts['cm_teacher']; ?>,
				Feedback <?php echo (int) $counts['cm_feedback']; ?>,
				FAQ <?php echo (int) $counts['cm_faq']; ?>.
			</p>
			<form method="post">
				<?php wp_nonce_field( 'cm_content_export', 'cm_export_nonce' ); ?>
				<button type="submit" class="button button-primary">Tải file ZIP</button>
			</form>
		</div>

		<div class="card" style="max-width:720px;padding:16px 20px;margin-top:20px;">
			<h2 style="margin-top:0;">Import (prod)</h2>
			<p class="description">Upload ZIP đã export từ staging. Nên bật overwrite để thay toàn bộ content Checkmate hiện có.</p>
			<form method="post" enctype="multipart/form-data">
				<?php wp_nonce_field( 'cm_content_import', 'cm_import_nonce' ); ?>
				<p>
					<input type="file" name="cm_import_file" accept=".zip,application/zip" required>
				</p>
				<p>
					<label>
						<input type="checkbox" name="cm_import_overwrite" value="1" checked>
						Xóa toàn bộ Courses / Schedules / Teachers / Feedback / FAQ hiện có rồi import
					</label>
				</p>
				<p>
					<button type="submit" class="button button-primary" onclick="return confirm('Import sẽ ghi đè settings Checkmate<?php echo esc_attr( ' và CPT nếu đã tick overwrite' ); ?>. Tiếp tục?');">
						Import ZIP
					</button>
				</p>
			</form>
		</div>
	</div>
	<?php
}
