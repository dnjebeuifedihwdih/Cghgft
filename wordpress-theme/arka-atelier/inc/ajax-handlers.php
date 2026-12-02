<?php
/**
 * AJAX Handlers for Online Booking & Contact Form
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle Online Booking Submission via admin-ajax.php
 */
function ff_ajax_submit_booking() {
	check_ajax_referer( 'ff_atelier_nonce', 'nonce' );

	$service_title = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$booking_date  = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';
	$booking_time  = isset( $_POST['time'] ) ? sanitize_text_field( wp_unslash( $_POST['time'] ) ) : '';
	$customer_name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone_raw     = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$notes         = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';

	// Normalize Persian/Arabic digits to English for validation
	$phone_clean = strtr(
		$phone_raw,
		array(
			'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
			'۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
			'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
			'٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
			' ' => '', '-' => '',
		)
	);

	if ( mb_strlen( $customer_name ) < 3 ) {
		wp_send_json_error( array( 'message' => 'لطفاً نام و نام خانوادگی خود را به‌صورت کامل وارد نمایید.' ) );
	}

	if ( ! preg_match( '/^09\d{9}$/', $phone_clean ) ) {
		wp_send_json_error( array( 'message' => 'شماره موبایل معتبر ۱۱ رقمی با پیش‌شماره ۰۹ وارد کنید.' ) );
	}

	$ref_code = 'ARKA-' . ff_to_persian_digits( wp_rand( 100000, 999999 ) );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'ff_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s | %s (%s)', $customer_name, $service_title, $ref_code ),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'message' => 'خطایی در ثبت اطلاعات رخ داد. لطفاً مجدداً تلاش کنید.' ) );
	}

	update_post_meta( $post_id, '_ff_booking_ref', $ref_code );
	update_post_meta( $post_id, '_ff_booking_service', $service_title );
	update_post_meta( $post_id, '_ff_booking_date', $booking_date );
	update_post_meta( $post_id, '_ff_booking_time', $booking_time );
	update_post_meta( $post_id, '_ff_booking_phone', $phone_clean );
	update_post_meta( $post_id, '_ff_booking_notes', $notes );

	// Notify Admin Email
	$admin_email = get_option( 'admin_email' );
	$brand_label = ( function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo() ) ? 'فروشگاه دیجیتال آرکا' : 'مجموعه زیبایی آرکا';
	if ( is_email( $admin_email ) ) {
		$body = sprintf(
			"درخواست نوبت/مشاوره جدید ثبت شد:\nکد پیگیری: %s\nنام مراجعه‌کننده: %s\nشماره تماس: %s\nخدمت: %s\nتاریخ و ساعت: %s - %s\nتوضیحات: %s",
			$ref_code,
			$customer_name,
			$phone_clean,
			$service_title,
			$booking_date,
			$booking_time,
			$notes
		);
		wp_mail( $admin_email, 'درخواست رزرو جدید - ' . $brand_label, $body );
	}

	wp_send_json_success(
		array(
			'referenceCode' => $ref_code,
			'service'       => $service_title,
			'date'          => $booking_date,
			'time'          => $booking_time,
			'phone'         => ff_to_persian_digits( $phone_clean ),
		)
	);
}
add_action( 'wp_ajax_ff_submit_booking', 'ff_ajax_submit_booking' );
add_action( 'wp_ajax_nopriv_ff_submit_booking', 'ff_ajax_submit_booking' );
