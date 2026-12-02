<?php
/**
 * Bookings Inbox Custom Post Type (Services & Portfolio are 100% managed in Elementor Pages)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ff_register_custom_post_types() {
	// Online Booking Requests Inbox (submitted via booking modal / page form)
	register_post_type(
		'ff_booking',
		array(
			'labels'          => array(
				'name'          => 'رزروهای نوبت',
				'singular_name' => 'نوبت رزرو شده',
				'all_items'     => 'لیست نوبت‌ها',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 23,
			'capability_type' => 'post',
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'ff_register_custom_post_types' );

/**
 * Dashboard Columns for Bookings Inbox
 */
add_filter(
	'manage_ff_booking_posts_columns',
	function ( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['ff_bk_phone'] = 'شماره تماس';
				$new['ff_bk_when']  = 'روز و ساعت';
			}
		}
		return $new;
	}
);

add_action(
	'manage_ff_booking_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'ff_bk_phone' === $column ) {
			$phone = get_post_meta( $post_id, '_ff_booking_phone', true );
			echo $phone ? '<span dir="ltr">' . esc_html( function_exists( 'ff_to_persian_digits' ) ? ff_to_persian_digits( $phone ) : $phone ) . '</span>' : '—';
		} elseif ( 'ff_bk_when' === $column ) {
			$d = get_post_meta( $post_id, '_ff_booking_date', true );
			$t = get_post_meta( $post_id, '_ff_booking_time', true );
			echo esc_html( trim( $d . ' — ' . $t, ' —' ) ?: '—' );
		}
	},
	10,
	2
);
