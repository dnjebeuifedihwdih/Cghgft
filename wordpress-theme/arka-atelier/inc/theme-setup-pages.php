<?php
/**
 * Automatic Starter Elementor Pages & Navigation Menu Setup
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create standard WordPress starter pages (including Services, Portfolio & Detail Pages)
 * and assign the default navigation menu idempotently or update on demo switch.
 */
function ff_atelier_create_starter_pages( $force_demo_titles = false, $demo = null ) {
	$demo        = $demo ?: ( function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty' );
	$is_digital  = ( 'digital' === $demo );
	$is_pharmacy = ( 'pharmacy' === $demo );

	$pages = array(
		'home'              => array(
			'title'    => 'صفحه اصلی',
			'template' => '',
			'content'  => '',
		),
		'services'          => array(
			'title'    => $is_pharmacy ? 'خدمات داروسازی و مشاوره' : ( $is_digital ? 'خدمات فنی و مهندسی' : 'خدمات زیبایی' ),
			'template' => 'page-elementor.php',
			'content'  => '',
		),
		'portfolio'         => array(
			'title'    => $is_pharmacy ? 'پروتکل‌های موفق درمان' : ( $is_digital ? 'پروژه‌ها و ست‌آپ‌ها' : 'نمونه‌کارها' ),
			'template' => 'page-elementor.php',
			'content'  => '',
		),
		'service-details'   => array(
			'title'    => $is_pharmacy ? 'جزئیات خدمت بالینی' : ( $is_digital ? 'جزئیات سرویس فنی' : 'جزئیات خدمت زیبایی' ),
			'template' => 'page-elementor.php',
			'content'  => '',
		),
		'portfolio-details' => array(
			'title'    => $is_pharmacy ? 'جزئیات پرونده بالینی' : ( $is_digital ? 'جزئیات پروژه تجهیز' : 'جزئیات نمونه‌کار' ),
			'template' => 'page-elementor.php',
			'content'  => '',
		),
		'about'             => array(
			'title'    => 'درباره ما',
			'template' => 'page-about.php',
			'content'  => '',
		),
		'contact'           => array(
			'title'    => 'تماس با ما',
			'template' => 'page-contact.php',
			'content'  => '',
		),
		'blog'              => array(
			'title'    => $is_pharmacy ? 'دانشنامه سلامت آرکا' : ( $is_digital ? 'مجله فناوری آرکا' : 'مجله زیبایی' ),
			'template' => '',
			'content'  => '',
		),
		'booking'           => array(
			'title'    => $is_pharmacy ? 'رزرو مشاوره دکتر داروساز' : ( $is_digital ? 'رزرو مشاوره و اسمبل' : 'رزرو آنلاین نوبت' ),
			'template' => 'page-booking.php',
			'content'  => '',
		),
		'faq'               => array(
			'title'    => 'پرسش‌های متداول',
			'template' => 'page-faq.php',
			'content'  => '',
		),
		'privacy-policy'    => array(
			'title'    => 'قوانین و حریم خصوصی',
			'template' => 'page-privacy.php',
			'content'  => '',
		),
	);

	$created_ids = array();

	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $existing && 'trash' !== $existing->post_status ) {
			$page_id = $existing->ID;
			if ( $force_demo_titles ) {
				wp_update_post(
					array(
						'ID'           => $page_id,
						'post_title'   => $data['title'],
						'post_content' => $data['content'],
						'post_status'  => 'publish',
					)
				);
			}
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_content' => $data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				)
			);
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$created_ids[ $slug ] = (int) $page_id;
			$current_tpl          = get_post_meta( $page_id, '_wp_page_template', true );
			if ( $force_demo_titles ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] ?: 'default' );
			} elseif ( ! empty( $data['template'] ) && in_array( $current_tpl, array( '', 'default' ), true ) ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
			}

			if ( $force_demo_titles && in_array( $slug, array( 'privacy-policy', 'blog' ), true ) ) {
				delete_post_meta( $page_id, '_elementor_data' );
				delete_post_meta( $page_id, '_elementor_edit_mode' );
				delete_post_meta( $page_id, '_elementor_css' );
				delete_post_meta( $page_id, '_elementor_element_cache' );
				clean_post_cache( $page_id );
			}
		}
	}

	// Assign Front Page & Blog Page when switching demo or if still posts
	if ( $force_demo_titles || 'posts' === get_option( 'show_on_front' ) ) {
		if ( ! empty( $created_ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $created_ids['home'] );
		}
		if ( ! empty( $created_ids['blog'] ) ) {
			update_option( 'page_for_posts', $created_ids['blog'] );
		}
	}

	// Assign or Rebuild Primary Navigation Menu
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}
	if ( $force_demo_titles || empty( $locations['primary'] ) ) {
		$menu_name = $is_pharmacy
			? 'منوی اصلی داروخانه آنلاین آرکا'
			: ( $is_digital ? 'منوی اصلی فروشگاه دیجیتال آرکا' : 'منوی اصلی مجموعه زیبایی آرکا' );
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu_obj ? $menu_obj->term_id : wp_create_nav_menu( $menu_name );

		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			$existing_items = wp_get_nav_menu_items( $menu_id );
			if ( $force_demo_titles && ! empty( $existing_items ) ) {
				foreach ( $existing_items as $old_item ) {
					wp_delete_post( $old_item->ID, true );
				}
				$existing_items = array();
			}

			if ( empty( $existing_items ) ) {
				$add_page_item = function ( $title, $page_id ) use ( $menu_id ) {
					if ( ! $page_id ) {
						return;
					}
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => $title,
							'menu-item-object-id' => $page_id,
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
					);
				};

				if ( ( $is_digital || $is_pharmacy ) && class_exists( 'WooCommerce' ) ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'  => $is_pharmacy ? 'داروخانه آنلاین' : 'فروشگاه دیجیتال',
							'menu-item-url'    => wc_get_page_permalink( 'shop' ),
							'menu-item-status' => 'publish',
						)
					);
				}

				$add_page_item( $is_pharmacy ? 'خدمات داروسازی' : ( $is_digital ? 'خدمات فنی' : 'خدمات' ), $created_ids['services'] ?? 0 );

				if ( ! $is_digital && ! $is_pharmacy && class_exists( 'WooCommerce' ) ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'  => 'فروشگاه',
							'menu-item-url'    => wc_get_page_permalink( 'shop' ),
							'menu-item-status' => 'publish',
						)
					);
				}

				$add_page_item( $is_pharmacy ? 'پروتکل‌های درمان' : ( $is_digital ? 'پروژه‌ها' : 'نمونه‌کارها' ), $created_ids['portfolio'] ?? 0 );
				$add_page_item( $is_pharmacy ? 'دانشنامه سلامت' : ( $is_digital ? 'مجله فناوری' : 'مجله زیبایی' ), $created_ids['blog'] ?? 0 );
				$add_page_item( 'درباره ما', $created_ids['about'] ?? 0 );
				$add_page_item( 'تماس با ما', $created_ids['contact'] ?? 0 );
			}

			$locations['primary'] = (int) $menu_id;
			if ( $force_demo_titles ) {
				unset( $locations['footer_services'], $locations['footer_quick'] );
			}
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}
}
