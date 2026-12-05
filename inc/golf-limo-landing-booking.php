<?php
/**
 * Form đặt xe golf limo (AJAX).
 *
 * @package GeneratePress_Child
 */

defined( 'ABSPATH' ) || exit;

const ANNAM_GOLF_LIMO_RATE_MAX     = 8;
const ANNAM_GOLF_LIMO_RATE_MINUTES = 10;

/**
 * @return string[]
 */
function annam_golf_limo_get_lead_recipient_emails() {
	return function_exists( 'annam_lead_get_recipient_emails' )
		? annam_lead_get_recipient_emails()
		: array( get_option( 'admin_email' ) );
}

/**
 * @param array<string,mixed> $input Raw POST.
 * @return array{success:bool,message:string,code?:string}
 */
function annam_golf_limo_process_booking( array $input ) {
	$fail = static function ( $message, $code = 'error' ) {
		return array(
			'success' => false,
			'message' => $message,
			'code'    => $code,
		);
	};

	if ( empty( $input['annam_golf_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( (string) $input['annam_golf_nonce'] ), 'annam_golf_limo_booking' ) ) {
		return $fail( __( 'Phiên không hợp lệ. Vui lòng tải lại trang và thử lại.', 'generatepress_child' ), 'nonce' );
	}

	if ( ! empty( $input['annam_golf_website'] ) ) {
		return $fail( __( 'Không gửi được yêu cầu.', 'generatepress_child' ), 'spam' );
	}

	$ts = isset( $input['annam_golf_ts'] ) ? absint( $input['annam_golf_ts'] ) : 0;
	if ( ! $ts || ( time() - $ts ) < 3 || ( time() - $ts ) > 7200 ) {
		return $fail( __( 'Yêu cầu không hợp lệ. Vui lòng thử lại.', 'generatepress_child' ), 'ts' );
	}

	if ( function_exists( 'annam_check_rate_limit' ) && ! annam_check_rate_limit( 'annam_golf_limo_booking', ANNAM_GOLF_LIMO_RATE_MAX, ANNAM_GOLF_LIMO_RATE_MINUTES ) ) {
		return $fail( __( 'Bạn đã gửi quá nhiều yêu cầu. Vui lòng gọi hotline hoặc nhắn Zalo.', 'generatepress_child' ), 'rate' );
	}

	$name    = isset( $input['annam_golf_name'] ) ? sanitize_text_field( (string) $input['annam_golf_name'] ) : '';
	$phone   = isset( $input['annam_golf_phone'] ) ? sanitize_text_field( (string) $input['annam_golf_phone'] ) : '';
	$bags    = isset( $input['annam_golf_bags'] ) ? sanitize_text_field( (string) $input['annam_golf_bags'] ) : '';
	$summary = isset( $input['annam_golf_summary'] ) ? sanitize_text_field( (string) $input['annam_golf_summary'] ) : '';
	$course  = isset( $input['annam_golf_course'] ) ? sanitize_text_field( (string) $input['annam_golf_course'] ) : '';
	$pkg     = isset( $input['annam_golf_pkg'] ) ? sanitize_key( (string) $input['annam_golf_pkg'] ) : '';
	$price   = isset( $input['annam_golf_price'] ) ? sanitize_text_field( (string) $input['annam_golf_price'] ) : '';
	$page_url = isset( $input['annam_golf_page_url'] ) ? esc_url_raw( (string) $input['annam_golf_page_url'] ) : '';

	if ( '' === trim( $phone ) ) {
		return $fail( __( 'Vui lòng nhập số điện thoại hoặc Zalo.', 'generatepress_child' ), 'phone' );
	}

	if ( ! function_exists( 'annam_contact_validate_phone' ) || ! annam_contact_validate_phone( $phone ) ) {
		return $fail( __( 'Số điện thoại không hợp lệ.', 'generatepress_child' ), 'phone' );
	}

	$pkg_labels = array(
		'day1' => __( 'Trong ngày', 'generatepress_child' ),
		'day2' => __( '2 ngày 1 đêm', 'generatepress_child' ),
		'day3' => __( '3 ngày 2 đêm', 'generatepress_child' ),
	);
	$pkg_label = $pkg_labels[ $pkg ] ?? $pkg;

	$body_lines = array(
		__( 'Họ tên / nhóm:', 'generatepress_child' ) . ' ' . ( '' !== trim( $name ) ? $name : '—' ),
		__( 'Số điện thoại / Zalo:', 'generatepress_child' ) . ' ' . $phone,
		__( 'Số khách & bộ gậy:', 'generatepress_child' ) . ' ' . ( '' !== trim( $bags ) ? $bags : '—' ),
		__( 'Tuyến đã chọn:', 'generatepress_child' ) . ' ' . ( '' !== trim( $summary ) ? $summary : '—' ),
	);

	if ( '' !== trim( $course ) ) {
		$body_lines[] = __( 'Sân golf:', 'generatepress_child' ) . ' ' . $course;
	}
	if ( '' !== $pkg_label ) {
		$body_lines[] = __( 'Gói:', 'generatepress_child' ) . ' ' . $pkg_label;
	}
	if ( '' !== trim( $price ) ) {
		$body_lines[] = __( 'Giá ước tính:', 'generatepress_child' ) . ' ' . $price;
	}
	if ( '' !== $page_url ) {
		$body_lines[] = __( 'Trang nguồn:', 'generatepress_child' ) . ' ' . $page_url;
	}

	$subject = sprintf(
		'[GOLF LIMO] Đặt xe — %s — %s',
		'' !== trim( $course ) ? $course : ( '' !== trim( $summary ) ? $summary : 'Golf 11 chỗ' ),
		$phone
	);

	$sent = annam_lead_send_notification( annam_golf_limo_get_lead_recipient_emails(), $subject, $body_lines );

	if ( function_exists( 'annam_rate_limit_increment' ) ) {
		annam_rate_limit_increment( 'annam_golf_limo_booking', ANNAM_GOLF_LIMO_RATE_MINUTES );
	}

	if ( ! $sent ) {
		return $fail( __( 'Không gửi được email. Vui lòng gọi hotline hoặc nhắn Zalo.', 'generatepress_child' ), 'mail' );
	}

	$config = function_exists( 'annam_golf_limo_get_landing_config' ) ? annam_golf_limo_get_landing_config() : array();
	$msg    = isset( $config['form']['success_message'] ) ? $config['form']['success_message'] : __( 'Cảm ơn quý khách. Chúng tôi sẽ liên hệ sớm.', 'generatepress_child' );

	return array(
		'success' => true,
		'message' => $msg,
	);
}

/**
 * AJAX handler.
 */
function annam_golf_limo_ajax_booking() {
	$result = annam_golf_limo_process_booking( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( ! empty( $result['success'] ) ) {
		wp_send_json_success( array( 'message' => $result['message'] ) );
	}

	wp_send_json_error(
		array(
			'message' => isset( $result['message'] ) ? $result['message'] : __( 'Có lỗi xảy ra.', 'generatepress_child' ),
			'code'    => isset( $result['code'] ) ? $result['code'] : 'error',
		),
		400
	);
}
add_action( 'wp_ajax_annam_golf_limo_booking', 'annam_golf_limo_ajax_booking' );
add_action( 'wp_ajax_nopriv_annam_golf_limo_booking', 'annam_golf_limo_ajax_booking' );
