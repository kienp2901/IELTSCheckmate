<?php
/**
 * CPT: Schedule rows. One source for the dashboard and each course page.
 *
 * @package Checkmate_Content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_content_register_schedule_cpt() {
	register_post_type(
		'cm_schedule',
		array(
			'labels'              => array(
				'name'          => 'Lịch khai giảng',
				'singular_name' => 'Lịch khai giảng',
				'add_new_item'  => 'Thêm lịch khai giảng',
				'edit_item'     => 'Sửa lịch',
				'menu_name'     => 'Lịch khai giảng',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'checkmate-content',
			'capability_type'     => 'post',
			'supports'            => array( 'title', 'page-attributes' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'show_in_rest'        => false,
		)
	);
}
add_action( 'init', 'cm_content_register_schedule_cpt' );

/**
 * Course ids linked to a schedule.
 *
 * @param int $post_id Schedule ID.
 * @return string[]
 */
function cm_content_schedule_course_ids( $post_id ) {
	$raw = get_post_meta( $post_id, '_cm_course_ids', true );
	if ( is_array( $raw ) ) {
		$ids = $raw;
	} else {
		$ids = preg_split( '/\s*,\s*/', (string) $raw );
	}
	$out = array();
	foreach ( (array) $ids as $id ) {
		$id = sanitize_title( (string) $id );
		if ( '' !== $id ) {
			$out[] = $id;
		}
	}
	return array_values( array_unique( $out ) );
}

/**
 * @param string[] $ids Course ids.
 * @return string
 */
function cm_content_schedule_course_ids_string( $ids ) {
	$out = array();
	foreach ( (array) $ids as $id ) {
		$id = sanitize_title( (string) $id );
		if ( '' !== $id ) {
			$out[] = $id;
		}
	}
	return implode( ',', array_values( array_unique( $out ) ) );
}

/**
 * Published courses for the schedule form.
 *
 * @return array<int,array{id:string,name:string,level:string,size:string}>
 */
function cm_content_schedule_course_choices() {
	$posts = get_posts(
		array(
			'post_type'      => 'cm_course',
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'posts_per_page' => 50,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
	$out = array();
	foreach ( $posts as $post ) {
		$data = function_exists( 'cm_content_get_course_meta' ) ? cm_content_get_course_meta( $post->ID ) : array();
		$id   = (string) ( $data['id'] ?? get_post_meta( $post->ID, '_cm_course_id', true ) );
		if ( '' === $id ) {
			continue;
		}
		$out[] = array(
			'id'    => $id,
			'name'  => get_the_title( $post ),
			'level' => cm_content_course_schedule_level( $id, (string) ( $data['outputBand'] ?? '' ) ),
			'size'  => (string) ( $data['classSize'] ?? '' ),
		);
	}
	return $out;
}

/**
 * Band used by the dashboard filter.
 *
 * @param string $course_id Course id.
 * @param string $output_band Course output band.
 * @return string
 */
function cm_content_course_schedule_level( $course_id, $output_band = '' ) {
	$map = array(
		'ielts-foundation' => '2.5',
		'ielts-sprint'     => '3.5',
		'ielts-bloom'      => '4.5',
		'ielts-intensive'  => '5.5',
		'ielts-checkmate'  => '6.5+',
		'core-grammar'     => '2.0',
		'core-pronunciation' => '2.0',
	);
	if ( isset( $map[ $course_id ] ) ) {
		return $map[ $course_id ];
	}
	if ( preg_match( '/(\d+(?:\.\d+)?\+?)/', (string) $output_band, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * Count weekly sessions from a days string.
 *
 * @param string $days Days.
 * @return int
 */
function cm_content_schedule_sessions_from_days( $days ) {
	$days = (string) $days;
	$count = preg_match_all( '/Thứ\s*[2-7]/u', $days );
	if ( preg_match( '/Chủ\s*Nhật/iu', $days ) ) {
		++$count;
	}
	return (int) $count;
}

/**
 * Normalize d/m/Y so 19/1/2027 and 19/01/2027 match.
 *
 * @param string $date Date.
 * @return string
 */
function cm_content_normalize_schedule_date( $date ) {
	$date = trim( (string) $date );
	if ( preg_match( '/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $date, $m ) ) {
		return sprintf( '%02d/%02d/%s', (int) $m[1], (int) $m[2], $m[3] );
	}
	return $date;
}

/**
 * @param string $time Time.
 * @return string
 */
function cm_content_normalize_schedule_time( $time ) {
	$time = str_replace( array( '–', '—' ), '-', (string) $time );
	return preg_replace( '/\s+/', '', $time );
}

function cm_content_schedule_meta_boxes() {
	add_meta_box( 'cm_schedule_details', 'Chi tiết lịch', 'cm_content_schedule_meta_box_render', 'cm_schedule', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'cm_content_schedule_meta_boxes' );

function cm_content_schedule_meta_box_render( $post ) {
	wp_nonce_field( 'cm_schedule_save', 'cm_schedule_nonce' );
	$selected = cm_content_schedule_course_ids( $post->ID );
	if ( ! $selected && isset( $_GET['cm_course'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$prefill = sanitize_title( wp_unslash( $_GET['cm_course'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( $prefill ) {
			$selected = array( $prefill );
		}
	}
	$fields = array(
		'code'              => get_post_meta( $post->ID, '_cm_code', true ),
		'level'             => get_post_meta( $post->ID, '_cm_level', true ),
		'format'            => get_post_meta( $post->ID, '_cm_format', true ) ?: 'online',
		'date'              => get_post_meta( $post->ID, '_cm_date', true ),
		'days'              => get_post_meta( $post->ID, '_cm_days', true ),
		'sessions_per_week' => get_post_meta( $post->ID, '_cm_sessions_per_week', true ),
		'time'              => get_post_meta( $post->ID, '_cm_time', true ),
		'size'              => get_post_meta( $post->ID, '_cm_size', true ),
		'seats'             => get_post_meta( $post->ID, '_cm_seats', true ),
		'status'            => get_post_meta( $post->ID, '_cm_status', true ) ?: 'open',
	);
	$choices = cm_content_schedule_course_choices();
	?>
	<p class="description">Một lịch dùng chung: trang chủ hiện mọi lớp đã đăng, trang khóa chỉ hiện lớp đã gắn với khóa đó.</p>
	<p><strong>Khóa học</strong></p>
	<?php if ( ! $choices ) : ?>
		<p class="description">Chưa có khóa học. Tạo khóa trước rồi gắn lịch vào khóa.</p>
	<?php else : ?>
		<?php foreach ( $choices as $choice ) : ?>
			<label style="display:inline-block;margin:0 16px 8px 0;">
				<input type="checkbox" name="cm_course_ids[]" value="<?php echo esc_attr( $choice['id'] ); ?>" <?php checked( in_array( $choice['id'], $selected, true ) ); ?>>
				<?php echo esc_html( $choice['name'] ); ?>
			</label>
		<?php endforeach; ?>
		<p class="description">Chọn một khóa, hoặc nhiều khóa nếu lớp dùng chung. Không chọn thì lịch chỉ hiện trên trang chủ.</p>
	<?php endif; ?>
	<p><label>Mã lớp<br><input class="widefat" name="cm_code" value="<?php echo esc_attr( $fields['code'] ); ?>" placeholder="FD-2612A"><span class="description">Hiện trên trang khóa học. Nếu để trống, trang khóa dùng tên lớp.</span></label></p>
	<p><label>Band để lọc<br><input class="widefat" name="cm_level" value="<?php echo esc_attr( $fields['level'] ); ?>" placeholder="2.5 / 3.5 / 6.5+"><span class="description">Phải khớp nút lọc trên trang chủ, ví dụ 6.5+. Để trống thì lấy theo khóa đã chọn.</span></label></p>
	<p><label>Hình thức học<br>
		<select class="widefat" name="cm_format">
			<option value="online" <?php selected( $fields['format'], 'online' ); ?>>Online</option>
			<option value="offline" <?php selected( $fields['format'], 'offline' ); ?>>Offline</option>
		</select>
		<span class="description">Chọn online để nút lọc “Học Online” nhận đúng.</span>
	</label></p>
	<p><label>Ngày khai giảng<br><input class="widefat" name="cm_date" value="<?php echo esc_attr( $fields['date'] ); ?>" placeholder="24/11/2026"></label></p>
	<p><label>Ngày học trong tuần<br><input class="widefat" name="cm_days" value="<?php echo esc_attr( $fields['days'] ); ?>" placeholder="Thứ 3, 7"></label></p>
	<p><label>Số buổi mỗi tuần<br><input class="widefat" name="cm_sessions_per_week" value="<?php echo esc_attr( $fields['sessions_per_week'] ); ?>" placeholder="2"><span class="description">Để trống thì hệ thống đếm từ ngày học trong tuần.</span></label></p>
	<p><label>Ca học<br><input class="widefat" name="cm_time" value="<?php echo esc_attr( $fields['time'] ); ?>" placeholder="20:00 - 22:00"></label></p>
	<p><label>Sĩ số lớp<br><input class="widefat" name="cm_size" value="<?php echo esc_attr( $fields['size'] ); ?>" placeholder="10"><span class="description">Hiện ở cột Size lớp trên trang chủ.</span></label></p>
	<p><label>Chỗ trống<br><input class="widefat" name="cm_seats" value="<?php echo esc_attr( $fields['seats'] ); ?>" placeholder="Còn 3 chỗ"><span class="description">Hiện ở cột Tình trạng trên trang khóa học.</span></label></p>
	<p><label>Trạng thái trên trang khóa<br>
		<select class="widefat" name="cm_status">
			<?php
			$labels = array(
				'open' => 'Đang mở',
				'soon' => 'Sắp mở',
				'hot'  => 'Sắp hết chỗ',
				'full' => 'Đã đủ chỗ',
			);
			foreach ( $labels as $opt => $label ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $opt ), selected( $fields['status'], $opt, false ), esc_html( $label ) );
			}
			?>
		</select>
	</label></p>
	<p class="description">Tiêu đề phía trên là tên lớp hiện trên lịch trang chủ, ví dụ Foundation hoặc IELTS Level 3.5.</p>
	<?php
}

function cm_content_schedule_save_meta( $post_id ) {
	if ( ! isset( $_POST['cm_schedule_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cm_schedule_nonce'] ) ), 'cm_schedule_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'cm_schedule' !== get_post_type( $post_id ) ) {
		return;
	}

	$course_ids = array();
	if ( isset( $_POST['cm_course_ids'] ) && is_array( $_POST['cm_course_ids'] ) ) {
		foreach ( wp_unslash( $_POST['cm_course_ids'] ) as $course_id ) {
			$course_ids[] = sanitize_title( $course_id );
		}
	}
	update_post_meta( $post_id, '_cm_course_ids', cm_content_schedule_course_ids_string( $course_ids ) );

	$map = array(
		'cm_code'              => '_cm_code',
		'cm_level'             => '_cm_level',
		'cm_format'            => '_cm_format',
		'cm_date'              => '_cm_date',
		'cm_days'              => '_cm_days',
		'cm_sessions_per_week' => '_cm_sessions_per_week',
		'cm_time'              => '_cm_time',
		'cm_size'              => '_cm_size',
		'cm_seats'             => '_cm_seats',
	);
	foreach ( $map as $post_key => $meta_key ) {
		$val = isset( $_POST[ $post_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) : '';
		update_post_meta( $post_id, $meta_key, $val );
	}

	$status = isset( $_POST['cm_status'] ) ? sanitize_key( wp_unslash( $_POST['cm_status'] ) ) : 'open';
	if ( ! in_array( $status, array( 'open', 'soon', 'hot', 'full' ), true ) ) {
		$status = 'open';
	}
	update_post_meta( $post_id, '_cm_status', $status );

	$level = (string) get_post_meta( $post_id, '_cm_level', true );
	if ( '' === $level && $course_ids ) {
		update_post_meta( $post_id, '_cm_level', cm_content_course_schedule_level( $course_ids[0] ) );
	}
	$sessions = (string) get_post_meta( $post_id, '_cm_sessions_per_week', true );
	if ( '' === $sessions ) {
		$counted = cm_content_schedule_sessions_from_days( (string) get_post_meta( $post_id, '_cm_days', true ) );
		if ( $counted > 0 ) {
			update_post_meta( $post_id, '_cm_sessions_per_week', (string) $counted );
		}
	}
	if ( '' === (string) get_post_meta( $post_id, '_cm_format', true ) ) {
		update_post_meta( $post_id, '_cm_format', 'online' );
	}
}
add_action( 'save_post_cm_schedule', 'cm_content_schedule_save_meta' );

/**
 * @param string[] $columns Columns.
 * @return string[]
 */
function cm_content_schedule_columns( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			$out['cm_course'] = 'Khóa học';
			$out['cm_date']   = 'Khai giảng';
			$out['cm_code']   = 'Mã lớp';
		}
	}
	return $out;
}
add_filter( 'manage_cm_schedule_posts_columns', 'cm_content_schedule_columns' );

/**
 * @param string $column Column.
 * @param int    $post_id Post ID.
 */
function cm_content_schedule_column_content( $column, $post_id ) {
	if ( 'cm_course' === $column ) {
		$ids = cm_content_schedule_course_ids( $post_id );
		echo $ids ? esc_html( implode( ', ', $ids ) ) : '—';
	} elseif ( 'cm_date' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_cm_date', true ) );
	} elseif ( 'cm_code' === $column ) {
		$code = (string) get_post_meta( $post_id, '_cm_code', true );
		echo $code ? esc_html( $code ) : '—';
	}
}
add_action( 'manage_cm_schedule_posts_custom_column', 'cm_content_schedule_column_content', 10, 2 );

/**
 * Published schedule posts.
 *
 * @return WP_Post[]
 */
function cm_content_query_schedules() {
	$q = new WP_Query(
		array(
			'post_type'      => 'cm_schedule',
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
	return $q->posts;
}

/**
 * Seat text shown on the course page.
 *
 * @param int $post_id Schedule ID.
 * @return string
 */
function cm_content_schedule_seats_label( $post_id ) {
	$seats = (string) get_post_meta( $post_id, '_cm_seats', true );
	if ( '' !== $seats ) {
		return $seats;
	}
	$status = (string) get_post_meta( $post_id, '_cm_status', true );
	$labels = array(
		'open' => 'Đang mở',
		'soon' => 'Sắp mở',
		'hot'  => 'Sắp hết chỗ',
		'full' => 'Đã đủ chỗ',
	);
	return $labels[ $status ] ?? 'Đang mở';
}

/**
 * Course-page shape for one schedule.
 *
 * @param WP_Post $post Schedule.
 * @return array{code:string,days:string,time:string,startDate:string,seats:string,status:string}
 */
function cm_content_schedule_course_row( $post ) {
	$code   = (string) get_post_meta( $post->ID, '_cm_code', true );
	$status = (string) get_post_meta( $post->ID, '_cm_status', true );
	if ( ! in_array( $status, array( 'open', 'soon', 'hot', 'full' ), true ) ) {
		$status = 'open';
	}
	return array(
		'code'      => '' !== $code ? $code : get_the_title( $post ),
		'days'      => (string) get_post_meta( $post->ID, '_cm_days', true ),
		'time'      => (string) get_post_meta( $post->ID, '_cm_time', true ),
		'startDate' => (string) get_post_meta( $post->ID, '_cm_date', true ),
		'seats'     => cm_content_schedule_seats_label( $post->ID ),
		'status'    => $status,
	);
}

/**
 * Dashboard rows. Every published class.
 *
 * @return array[]
 */
function cm_content_get_schedules() {
	$out = array();
	foreach ( cm_content_query_schedules() as $post ) {
		$sessions = (int) get_post_meta( $post->ID, '_cm_sessions_per_week', true );
		if ( $sessions <= 0 ) {
			$sessions = cm_content_schedule_sessions_from_days( (string) get_post_meta( $post->ID, '_cm_days', true ) );
		}
		$out[] = array(
			'level'           => (string) get_post_meta( $post->ID, '_cm_level', true ),
			'format'          => (string) get_post_meta( $post->ID, '_cm_format', true ) ?: 'online',
			'name'            => get_the_title( $post ),
			'date'            => (string) get_post_meta( $post->ID, '_cm_date', true ),
			'days'            => (string) get_post_meta( $post->ID, '_cm_days', true ),
			'sessionsPerWeek' => $sessions,
			'time'            => (string) get_post_meta( $post->ID, '_cm_time', true ),
			'size'            => (string) get_post_meta( $post->ID, '_cm_size', true ),
		);
	}
	return $out;
}

/**
 * Published classes attached to one course.
 *
 * @param string $course_id Course id.
 * @return array[]
 */
function cm_content_get_course_schedules( $course_id ) {
	$course_id = sanitize_title( (string) $course_id );
	$out       = array();
	if ( '' === $course_id ) {
		return $out;
	}
	foreach ( cm_content_query_schedules() as $post ) {
		if ( in_array( $course_id, cm_content_schedule_course_ids( $post->ID ), true ) ) {
			$out[] = cm_content_schedule_course_row( $post );
		}
	}
	return $out;
}

/**
 * Link existing dashboard rows and import class rows stored inside courses.
 * Safe to run more than once: existing class codes are not duplicated.
 */
function cm_content_migrate_shared_schedules() {
	$level_courses = array(
		'2.5'  => array( 'ielts-foundation' ),
		'3.5'  => array( 'ielts-sprint' ),
		'4.5'  => array( 'ielts-bloom' ),
		'5.5'  => array( 'ielts-intensive' ),
		'6.5'  => array( 'ielts-checkmate' ),
		'6.5+' => array( 'ielts-checkmate' ),
	);

	$schedules = get_posts(
		array(
			'post_type'      => 'cm_schedule',
			'post_status'    => 'any',
			'posts_per_page' => -1,
		)
	);

	foreach ( $schedules as $post ) {
		if ( cm_content_schedule_course_ids( $post->ID ) ) {
			continue;
		}
		$level = (string) get_post_meta( $post->ID, '_cm_level', true );
		$title = function_exists( 'mb_strtolower' ) ? mb_strtolower( $post->post_title ) : strtolower( $post->post_title );
		$ids   = array();
		if ( isset( $level_courses[ $level ] ) ) {
			$ids = $level_courses[ $level ];
		} elseif ( false !== strpos( $title, 'foundation' ) ) {
			$ids = array( 'ielts-foundation' );
		}
		$has_grammar = false !== strpos( $title, 'grammar' );
		$has_pron    = false !== strpos( $title, 'pronunciation' ) || false !== strpos( $title, 'phát âm' );
		if ( $has_grammar && $has_pron ) {
			$ids = array( 'core-grammar', 'core-pronunciation' );
		} elseif ( $has_grammar ) {
			$ids = array( 'core-grammar' );
		} elseif ( $has_pron ) {
			$ids = array( 'core-pronunciation' );
		}
		if ( $ids ) {
			update_post_meta( $post->ID, '_cm_course_ids', cm_content_schedule_course_ids_string( $ids ) );
		}
	}

	foreach ( get_posts( array( 'post_type' => 'cm_schedule', 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $post ) {
		if ( '' !== (string) get_post_meta( $post->ID, '_cm_code', true ) ) {
			continue;
		}
		$ids = cm_content_schedule_course_ids( $post->ID );
		if ( ! $ids ) {
			continue;
		}
		$prefix = array(
			'ielts-foundation'     => 'FD',
			'ielts-sprint'         => 'SP',
			'ielts-bloom'          => 'BL',
			'ielts-intensive'      => 'IN',
			'ielts-checkmate'      => 'CM',
			'core-grammar'         => 'CG',
			'core-pronunciation'   => 'CP',
		);
		$code_prefix = count( $ids ) > 1 ? 'GP' : ( $prefix[ $ids[0] ] ?? 'CL' );
		$date        = cm_content_normalize_schedule_date( (string) get_post_meta( $post->ID, '_cm_date', true ) );
		$stamp       = '0000';
		if ( preg_match( '/^\d{2}\/(\d{2})\/(\d{4})$/', $date, $m ) ) {
			$stamp = substr( $m[2], -2 ) . $m[1];
		}
		update_post_meta( $post->ID, '_cm_code', $code_prefix . '-' . $stamp . 'A' );
		if ( '' === (string) get_post_meta( $post->ID, '_cm_status', true ) ) {
			update_post_meta( $post->ID, '_cm_status', 'open' );
		}
	}

	$courses = get_posts(
		array(
			'post_type'      => 'cm_course',
			'post_status'    => 'any',
			'posts_per_page' => -1,
		)
	);

	foreach ( $courses as $course_post ) {
		$data = function_exists( 'cm_content_get_course_meta' ) ? cm_content_get_course_meta( $course_post->ID ) : array();
		$course_id = (string) ( $data['id'] ?? get_post_meta( $course_post->ID, '_cm_course_id', true ) );
		$rows      = isset( $data['schedules'] ) && is_array( $data['schedules'] ) ? $data['schedules'] : array();
		if ( '' === $course_id || ! $rows ) {
			continue;
		}
		$level = cm_content_course_schedule_level( $course_id, (string) ( $data['outputBand'] ?? '' ) );
		$name  = get_the_title( $course_post );

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$code = sanitize_text_field( $row['code'] ?? '' );
			$date = sanitize_text_field( $row['startDate'] ?? '' );
			$time = sanitize_text_field( $row['time'] ?? '' );
			if ( '' === $code && '' === $date ) {
				continue;
			}

			$match_id = 0;
			if ( '' !== $code ) {
				$by_code = get_posts(
					array(
						'post_type'      => 'cm_schedule',
						'post_status'    => 'any',
						'posts_per_page' => 1,
						'meta_key'       => '_cm_code',
						'meta_value'     => $code,
						'fields'         => 'ids',
					)
				);
				if ( $by_code ) {
					$match_id = (int) $by_code[0];
				}
			}

			if ( ! $match_id ) {
				$candidates = array();
				foreach ( get_posts( array( 'post_type' => 'cm_schedule', 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $existing ) {
					if ( ! in_array( $course_id, cm_content_schedule_course_ids( $existing->ID ), true ) ) {
						continue;
					}
					if ( cm_content_normalize_schedule_date( (string) get_post_meta( $existing->ID, '_cm_date', true ) ) !== cm_content_normalize_schedule_date( $date ) ) {
						continue;
					}
					$candidates[] = $existing;
				}
				if ( 1 === count( $candidates ) ) {
					$match_id = (int) $candidates[0]->ID;
				} elseif ( count( $candidates ) > 1 ) {
					foreach ( $candidates as $existing ) {
						if ( cm_content_normalize_schedule_time( (string) get_post_meta( $existing->ID, '_cm_time', true ) ) === cm_content_normalize_schedule_time( $time ) ) {
							$match_id = (int) $existing->ID;
							break;
						}
					}
				}
			}

			if ( $match_id ) {
				$ids = cm_content_schedule_course_ids( $match_id );
				if ( ! in_array( $course_id, $ids, true ) ) {
					$ids[] = $course_id;
					update_post_meta( $match_id, '_cm_course_ids', cm_content_schedule_course_ids_string( $ids ) );
				}
				if ( '' !== $code && '' === (string) get_post_meta( $match_id, '_cm_code', true ) ) {
					update_post_meta( $match_id, '_cm_code', $code );
				}
				if ( '' === (string) get_post_meta( $match_id, '_cm_seats', true ) && ! empty( $row['seats'] ) ) {
					update_post_meta( $match_id, '_cm_seats', sanitize_text_field( $row['seats'] ) );
				}
				if ( '' === (string) get_post_meta( $match_id, '_cm_status', true ) && ! empty( $row['status'] ) ) {
					$status = sanitize_key( $row['status'] );
					update_post_meta( $match_id, '_cm_status', in_array( $status, array( 'open', 'soon', 'hot', 'full' ), true ) ? $status : 'open' );
				}
				continue;
			}

			$days     = sanitize_text_field( $row['days'] ?? '' );
			$sessions = cm_content_schedule_sessions_from_days( $days );
			$status   = sanitize_key( $row['status'] ?? 'open' );
			if ( ! in_array( $status, array( 'open', 'soon', 'hot', 'full' ), true ) ) {
				$status = 'open';
			}
			$id = wp_insert_post(
				array(
					'post_type'   => 'cm_schedule',
					'post_status' => 'publish',
					'post_title'  => $name,
					'menu_order'  => 20,
				),
				true
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			update_post_meta( $id, '_cm_course_ids', $course_id );
			update_post_meta( $id, '_cm_code', $code );
			update_post_meta( $id, '_cm_level', $level );
			update_post_meta( $id, '_cm_format', 'online' );
			update_post_meta( $id, '_cm_date', $date );
			update_post_meta( $id, '_cm_days', $days );
			update_post_meta( $id, '_cm_sessions_per_week', $sessions > 0 ? (string) $sessions : '' );
			update_post_meta( $id, '_cm_time', $time );
			update_post_meta( $id, '_cm_size', '10' );
			update_post_meta( $id, '_cm_seats', sanitize_text_field( $row['seats'] ?? '' ) );
			update_post_meta( $id, '_cm_status', $status );
		}
	}
}

/**
 * Run the one-time share, and again after an older export is imported.
 */
function cm_content_maybe_migrate_shared_schedules() {
	if ( '1' === (string) get_option( 'cm_content_shared_schedules' ) ) {
		return;
	}
	if ( ! post_type_exists( 'cm_schedule' ) || ! post_type_exists( 'cm_course' ) ) {
		return;
	}
	cm_content_migrate_shared_schedules();
	update_option( 'cm_content_shared_schedules', '1' );
}
add_action( 'init', 'cm_content_maybe_migrate_shared_schedules', 30 );
