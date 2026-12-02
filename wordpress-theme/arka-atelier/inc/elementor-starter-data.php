<?php
/**
 * Seed Pre-Populated, Atomic & Fully Customizable Elementor Flexbox Container Layouts
 *
 * Every section uses real nested Elementor Flexbox Containers (elType: 'container')
 * with atomic native Elementor widgets (heading, text-editor, button, image, accordion, divider)
 * alongside modular dynamic loop widgets so users can drag, drop, add buttons, reorder,
 * and customize every single part inside Elementor.
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deterministic short Elementor element ID generator
 */
function ff_el_id( $seed ) {
	return 'ff' . substr( md5( (string) $seed ), 0, 7 );
}

/**
 * Create a modern Elementor Flexbox Container node
 */
function ff_el_container( $seed, $elements, $settings = array(), $is_inner = false ) {
	$defaults = $is_inner
		? array( 'content_width' => 'full' )
		: array(
			'content_width' => 'boxed',
			'boxed_width'   => array( 'unit' => 'px', 'size' => 1280 ),
		);

	return array(
		'id'       => ff_el_id( 'con_' . $seed ),
		'elType'   => 'container',
		'isInner'  => (bool) $is_inner,
		'settings' => array_merge( $defaults, $settings ),
		'elements' => $elements,
	);
}

/**
 * Create an Elementor Widget node
 */
function ff_el_widget( $seed, $widget_type, $settings = array() ) {
	return array(
		'id'         => ff_el_id( 'wid_' . $seed ),
		'elType'     => 'widget',
		'widgetType' => $widget_type,
		'settings'   => $settings,
		'elements'   => array(),
	);
}

/**
 * Helper: Standard Primary Button Widget
 */
function ff_el_btn_primary( $seed, $text, $url = '#booking' ) {
	return ff_el_widget(
		$seed,
		'button',
		array(
			'text'              => $text,
			'link'              => array( 'url' => $url, 'is_external' => '', 'nofollow' => '' ),
			'background_color'  => '#9A3B52',
			'button_text_color' => '#FFFFFF',
			'border_border'     => 'solid',
			'border_width'      => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
			'border_color'      => '#9A3B52',
			'border_radius'     => array( 'unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true ),
			'text_padding'      => array( 'unit' => 'px', 'top' => '12', 'right' => '22', 'bottom' => '12', 'left' => '22', 'isLinked' => false ),
		)
	);
}

/**
 * Helper: Standard Outline Button Widget
 */
function ff_el_btn_outline( $seed, $text, $url = '/services/' ) {
	return ff_el_widget(
		$seed,
		'button',
		array(
			'text'              => $text,
			'link'              => array( 'url' => $url, 'is_external' => '', 'nofollow' => '' ),
			'background_color'  => 'rgba(0,0,0,0)',
			'button_text_color' => '#1D1B1A',
			'border_border'     => 'solid',
			'border_width'      => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
			'border_color'      => '#E6DFD5',
			'border_radius'     => array( 'unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true ),
			'text_padding'      => array( 'unit' => 'px', 'top' => '12', 'right' => '22', 'bottom' => '12', 'left' => '22', 'isLinked' => false ),
			'_css_classes'      => 'ff-el-outline-btn',
		)
	);
}

/**
 * Fallback converter if site explicitly disabled Elementor Flexbox Containers
 */
function ff_el_flatten_widgets( $node ) {
	if ( empty( $node['elType'] ) ) {
		return array();
	}
	if ( 'widget' === $node['elType'] ) {
		return array( $node );
	}
	$out = array();
	if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) ) {
		foreach ( $node['elements'] as $child ) {
			$out = array_merge( $out, ff_el_flatten_widgets( $child ) );
		}
	}
	return $out;
}

function ff_el_prepare_elements( $containers ) {
	if ( function_exists( 'ff_elementor_uses_containers' ) && ff_elementor_uses_containers() ) {
		return $containers;
	}
	$sections = array();
	foreach ( $containers as $idx => $con ) {
		$sections[] = array(
			'id'       => ff_el_id( 'leg_sec_' . $idx ),
			'elType'   => 'section',
			'settings' => array( 'layout' => 'boxed', 'content_width' => array( 'unit' => 'px', 'size' => 1280 ) ),
			'elements' => array(
				array(
					'id'       => ff_el_id( 'leg_col_' . $idx ),
					'elType'   => 'column',
					'settings' => array( '_column_size' => 100 ),
					'elements' => ff_el_flatten_widgets( $con ),
				),
			),
		);
	}
	return $sections;
}

/**
 * Seed _elementor_data on a post only if empty (unless forced)
 */
function ff_seed_elementor_post_data( $post_id, $containers, $template_type = 'wp-page', $force = false ) {
	if ( ! $post_id || is_wp_error( $post_id ) ) {
		return;
	}
	if ( ! $force ) {
		$existing_data = get_post_meta( $post_id, '_elementor_data', true );
		if ( ! empty( $existing_data ) && '[]' !== trim( (string) $existing_data ) ) {
			return;
		}
	}

	$elements = ff_el_prepare_elements( $containers );
	$json     = wp_json_encode( $elements, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	if ( ! $json ) {
		return;
	}

	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', $template_type );
	update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.20.0' );
	update_post_meta( $post_id, '_elementor_data', wp_slash( $json ) );

	if ( function_exists( 'ff_clear_elementor_caches' ) ) {
		ff_clear_elementor_caches( $post_id );
	} else {
		delete_post_meta( $post_id, '_elementor_css' );
		delete_post_meta( $post_id, '_elementor_element_cache' );
		clean_post_cache( $post_id );
	}
}

/**
 * 1. Site Header (Nested Flex Container + Logo + Menu + Actions + Native Editable Button)
 */
function ff_get_default_header_elements() {
	$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults( 'beauty' ) : array();
	return array(
		ff_el_container(
			'hdr_bar',
			array(
				ff_el_container(
					'hdr_col_logo',
					array(
						ff_el_widget(
							'hdr_logo',
							'ff_site_logo',
							array(
								'logo_type'  => 'text',
								'brand_text' => $d['brand_name'] ?? 'مجموعه زیبایی آرکا',
							)
						),
					),
					array(
						'_css_classes'    => 'ff-el-hdr-logo-col',
						'content_width'   => 'full',
						'flex_direction'  => 'row',
						'flex_wrap'       => 'nowrap',
						'align_items'     => 'center',
						'justify_content' => 'flex-start',
						'padding'         => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
					),
					true
				),
				ff_el_container(
					'hdr_col_nav',
					array(
						ff_el_widget(
							'hdr_nav',
							'ff_nav_menu',
							array(
								'layout' => 'horizontal',
								'align'  => 'center',
							)
						),
					),
					array(
						'_css_classes'    => 'ff-el-hdr-nav-col',
						'content_width'   => 'full',
						'hide_tablet'     => 'hidden-tablet',
						'hide_mobile'     => 'hidden-mobile',
						'flex_direction'  => 'row',
						'flex_wrap'       => 'nowrap',
						'align_items'     => 'center',
						'justify_content' => 'center',
						'padding'         => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
					),
					true
				),
				ff_el_container(
					'hdr_col_actions',
					array(
						ff_el_widget(
							'hdr_actions',
							'ff_header_actions',
							array(
								'show_search'       => 'yes',
								'show_theme_toggle' => 'yes',
								'show_cart'         => 'yes',
								'show_cta'          => '',
								'show_mobile_menu'  => 'yes',
							)
						),
						ff_el_widget(
							'hdr_cta_btn',
							'button',
							array(
								'text'              => $d['cta_text'] ?? 'رزرو نوبت',
								'link'              => array( 'url' => '#booking', 'is_external' => '', 'nofollow' => '' ),
								'background_color'  => '#9A3B52',
								'button_text_color' => '#FFFFFF',
								'border_radius'     => array( 'unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true ),
								'text_padding'      => array( 'unit' => 'px', 'top' => '9', 'right' => '18', 'bottom' => '9', 'left' => '18', 'isLinked' => false ),
								'hide_mobile'       => 'hidden-mobile',
								'_css_classes'      => 'ff-el-hdr-cta ff-el-primary-btn',
							)
						),
					),
					array(
						'_css_classes'    => 'ff-el-hdr-actions-col',
						'content_width'   => 'full',
						'flex_direction'  => 'row',
						'flex_wrap'       => 'nowrap',
						'align_items'     => 'center',
						'justify_content' => 'flex-end',
						'flex_gap'        => array( 'column' => '8', 'row' => '8', 'isLinked' => true, 'unit' => 'px' ),
						'padding'         => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
					),
					true
				),
			),
			array(
				'_css_classes'    => 'ff-el-header-bar',
				'flex_direction'  => 'row',
				'flex_wrap'       => 'nowrap',
				'align_items'     => 'center',
				'justify_content' => 'space-between',
				'flex_gap'        => array( 'column' => '16', 'row' => '12', 'isLinked' => false, 'unit' => 'px' ),
				'min_height'      => array( 'unit' => 'px', 'size' => 64 ),
				'padding'         => array( 'unit' => 'px', 'top' => '6', 'right' => '20', 'bottom' => '6', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 2. Site Footer (Nested Flex Containers + Native Editable Headings, Text & Button)
 */
function ff_get_default_footer_elements() {
	$d       = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults( 'beauty' ) : array();
	$address = $d['address'] ?? 'تهران، الهیه، خیابان فرشته، پلاک ۴۲، طبقه دوم، واحد ۵';
	$phone   = $d['phone'] ?? '۰۲۱-۲۲۶۴۸۹۱۰';
	$email   = $d['email'] ?? 'info@arkabeauty.ir';
	$hours   = $d['hours'] ?? 'شنبه تا پنج‌شنبه: ۱۰:۰۰ تا ۲۰:۰۰ (جمعه‌ها با رزرو اختصاصی عروس)';
	$insta   = $d['insta'] ?? '@arka.beauty.atelier';

	$services_url  = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'services', '/services/' ) : home_url( '/services/' );
	$portfolio_url = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'portfolio', '/portfolio/' ) : home_url( '/portfolio/' );
	$about_p       = get_page_by_path( 'about' );
	$contact_p     = get_page_by_path( 'contact' );
	$faq_p         = get_page_by_path( 'faq' );
	$privacy_p     = get_page_by_path( 'privacy-policy' );

	$col2_links = '<ul class="ff-footer-links">'
		. '<li><a href="' . esc_url( $services_url ) . '">همه خدمات تخصصی</a></li>'
		. '<li><a href="' . esc_url( $portfolio_url ) . '">نمونه‌کارها</a></li>'
		. ( class_exists( 'WooCommerce' ) ? '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">فروشگاه محصولات</a></li>' : '' )
		. '</ul>';

	$col3_links = '<ul class="ff-footer-links">'
		. ( $about_p ? '<li><a href="' . esc_url( get_permalink( $about_p ) ) . '">درباره مجموعه</a></li>' : '' )
		. ( $contact_p ? '<li><a href="' . esc_url( get_permalink( $contact_p ) ) . '">تماس و ارتباط با ما</a></li>' : '' )
		. ( $faq_p ? '<li><a href="' . esc_url( get_permalink( $faq_p ) ) . '">پرسش‌های متداول</a></li>' : '' )
		. ( $privacy_p ? '<li><a href="' . esc_url( get_permalink( $privacy_p ) ) . '">قوانین و حریم خصوصی</a></li>' : '' )
		. '</ul>';

	return array(
		ff_el_container(
			'ftr_outer',
			array(
				ff_el_container(
					'ftr_grid',
					array(
						ff_el_container(
							'ftr_c1',
							array(
								ff_el_widget( 'ftr_c1_h', 'heading', array( 'title' => get_bloginfo( 'name' ) ?: 'مجموعه زیبایی آرکا', 'header_size' => 'h3' ) ),
								ff_el_widget( 'ftr_c1_p', 'text-editor', array( 'editor' => '<p>آتلیه تخصصی میکاپ عروس، رنگ و احیای مو و مراقبت بالینی پوست. تمرکز ما بر زیبایی اصیل و حفظ سلامت پوست و مو است.</p><p>' . esc_html( $address ) . '<br>' . esc_html( $phone ) . '<br>' . esc_html( $email ) . '</p>' ) ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 33 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 48 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'flex_gap'     => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
						ff_el_container(
							'ftr_c2',
							array(
								ff_el_widget( 'ftr_c2_h', 'heading', array( 'title' => 'خدمات آتلیه', 'header_size' => 'h4' ) ),
								ff_el_widget( 'ftr_c2_l', 'text-editor', array( 'editor' => $col2_links ) ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 18 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 48 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'flex_gap'     => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
						ff_el_container(
							'ftr_c3',
							array(
								ff_el_widget( 'ftr_c3_h', 'heading', array( 'title' => 'دسترسی سریع', 'header_size' => 'h4' ) ),
								ff_el_widget( 'ftr_c3_l', 'text-editor', array( 'editor' => $col3_links ) ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 18 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 48 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'flex_gap'     => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
						ff_el_container(
							'ftr_c4',
							array(
								ff_el_widget( 'ftr_c4_h', 'heading', array( 'title' => 'ساعات پذیرش', 'header_size' => 'h4' ) ),
								ff_el_widget( 'ftr_c4_p', 'text-editor', array( 'editor' => '<p>' . esc_html( $hours ) . '</p><p dir="ltr" style="text-align:right;">' . esc_html( $insta ) . '</p>' ) ),
								ff_el_btn_primary( 'ftr_c4_btn', 'رزرو وقت مشاوره', '#booking' ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 24 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 48 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'flex_gap'     => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
					),
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'justify_content' => 'space-between',
						'flex_gap'        => array( 'column' => '24', 'row' => '24', 'isLinked' => true, 'unit' => 'px' ),
						'padding'         => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '24', 'left' => '0', 'isLinked' => false ),
					),
					true
				),
				ff_el_widget( 'ftr_div', 'divider', array() ),
				ff_el_widget(
					'ftr_copy',
					'text-editor',
					array(
						'editor' => '<p style="font-size:12px;opacity:0.75;">© ' . esc_html( ff_to_persian_digits( date_i18n( 'Y' ) ) ) . ' مجموعه زیبایی آرکا. تمامی حقوق محفوظ است.</p>',
					)
				),
			),
			array(
				'_css_classes' => 'ff-el-subtle',
				'padding'      => array( 'unit' => 'px', 'top' => '48', 'right' => '20', 'bottom' => '28', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * Helper: Build Default Elementor Repeater Items for Services Widget
 */
function ff_el_starter_services_repeater() {
	$defaults = function_exists( 'ff_get_default_services_data' ) ? ff_get_default_services_data( 'beauty' ) : array();
	$items    = array();
	foreach ( $defaults as $i => $d ) {
		$items[] = array(
			'_id'         => ff_el_id( 'srv_item_' . $i ),
			'img'         => array( 'url' => $d['img'], 'id' => '' ),
			'title'       => $d['title'],
			'meta'        => $d['meta'],
			'desc'        => $d['desc'],
			'price'       => $d['price'],
			'specialist'  => $d['specialist'],
			'price_range' => $d['price_range'],
			'full_desc'   => $d['full_desc'],
			'highlights'  => $d['highlights'],
			'btn_text'    => $d['btn_text'],
			'url'         => array( 'url' => '', 'is_external' => '', 'nofollow' => '' ),
		);
	}
	return $items;
}

/**
 * Helper: Build Default Elementor Repeater Items for Portfolio Widget
 */
function ff_el_starter_portfolio_repeater() {
	$defaults = function_exists( 'ff_get_default_portfolio_data' ) ? ff_get_default_portfolio_data( 'beauty' ) : array();
	$items    = array();
	foreach ( $defaults as $i => $d ) {
		$items[] = array(
			'_id'       => ff_el_id( 'prt_item_' . $i ),
			'img'       => array( 'url' => $d['img'], 'id' => '' ),
			'meta'      => $d['meta'],
			'title'     => $d['title'],
			'duration'  => $d['duration'],
			'desc'      => $d['desc'],
			'outcome'   => $d['outcome'],
			'challenge' => $d['challenge'],
			'technique' => $d['technique'],
			'quote'     => $d['quote'],
			'url'       => array( 'url' => '', 'is_external' => '', 'nofollow' => '' ),
		);
	}
	return $items;
}

/**
 * 3. Homepage (100% Atomic Nested Flex Containers + 100% Elementor Services & Portfolio Sliders)
 */
function ff_get_default_homepage_elements() {
	$services_url = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'services', '/services/' ) : home_url( '/services/' );
	$shop_url     = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : '/shop/';
	$blog_url     = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/?post_type=post' );

	$metrics = array(
		array( '۱۲+ سال', 'سابقه تخصصی آتلیه زیبایی' ),
		array( '۴٬۸۰۰+', 'عروس و مراجعه‌کننده راضی' ),
		array( '۹۸٪', 'نرخ بازگشت و رضایت مراجعان' ),
		array( '۱۰۰٪', 'متریال اورجینال و استریل' ),
	);
	$metric_containers = array();
	foreach ( $metrics as $idx => $m ) {
		$metric_containers[] = ff_el_container(
			'hm_m_' . $idx,
			array(
				ff_el_widget(
					'hm_mv_' . $idx,
					'heading',
					array(
						'title'                  => $m[0],
						'header_size'            => 'h3',
						'typography_typography'  => 'custom',
						'typography_font_size'   => array( 'unit' => 'px', 'size' => 28 ),
						'typography_font_weight' => '700',
					)
				),
				ff_el_widget(
					'hm_ml_' . $idx,
					'text-editor',
					array( 'editor' => '<p style="margin:0;font-size:13px;">' . esc_html( $m[1] ) . '</p>' )
				),
			),
			array(
				'width'         => array( 'unit' => '%', 'size' => 24 ),
				'width_tablet'  => array( 'unit' => '%', 'size' => 48 ),
				'width_mobile'  => array( 'unit' => '%', 'size' => 48 ),
				'_css_classes'  => 'ff-el-metric-cell',
				'flex_gap'      => array( 'column' => '4', 'row' => '4', 'isLinked' => true, 'unit' => 'px' ),
				'padding'       => array( 'unit' => 'px', 'top' => '20', 'right' => '20', 'bottom' => '20', 'left' => '20', 'isLinked' => true ),
			),
			true
		);
	}

	$standards = array(
		array( 'تست سلامت پیش از اجرا', 'آنالیز دیجیتال پوست و تست کشسانی تار مو پیش از هرگونه رنگ، دکلره یا پروتکل درمانی.' ),
		array( 'استاندارد استریل پزشکی', 'استفاده از اتوکلاو کلاس B برای ابزارهای ناخن و پوست و پک‌های یک‌بارمصرف شخصی.' ),
		array( 'متریال اورجینال تضمینی', 'بهره‌گیری انحصاری از برندهای معتبر جهانی بدون ترکیبات حساسیت‌زا و فرمالدئید.' ),
		array( 'سوئیت خصوصی عروس', 'فضای مجزا، آرام و نورپردازی‌شده اختصاصی برای آماده‌سازی عروس در روز مراسم.' ),
	);
	$std_containers = array();
	foreach ( $standards as $idx => $st ) {
		$std_containers[] = ff_el_container(
			'hm_st_' . $idx,
			array(
				ff_el_widget(
					'hm_sth_' . $idx,
					'heading',
					array(
						'title'                  => $st[0],
						'header_size'            => 'h3',
						'typography_typography'  => 'custom',
						'typography_font_size'   => array( 'unit' => 'px', 'size' => 15 ),
						'typography_font_weight' => '700',
					)
				),
				ff_el_widget(
					'hm_stp_' . $idx,
					'text-editor',
					array( 'editor' => '<p style="margin:0;font-size:13px;">' . esc_html( $st[1] ) . '</p>' )
				),
			),
			array(
				'width'         => array( 'unit' => '%', 'size' => 48 ),
				'width_tablet'  => array( 'unit' => '%', 'size' => 48 ),
				'width_mobile'  => array( 'unit' => '%', 'size' => 100 ),
				'_css_classes'  => 'ff-el-surface',
				'border_radius' => array( 'unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true ),
				'flex_gap'      => array( 'column' => '6', 'row' => '6', 'isLinked' => true, 'unit' => 'px' ),
				'padding'       => array( 'unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true ),
			),
			true
		);
	}

	return array(
		// SECTION 1: Hero + 4-Column Metrics (Each Text, Button, Image & Metric is an Editable Container/Widget)
		ff_el_container(
			'hm_hero_sec',
			array(
				ff_el_container(
					'hm_hero_row',
					array(
						ff_el_container(
							'hm_hero_copy',
							array(
								ff_el_container(
									'hm_hero_top_text',
									array(
										ff_el_widget(
											'hm_hero_kicker',
											'heading',
											array(
												'title'        => 'آتلیه زیبایی الهیه · تهران',
												'header_size'  => 'p',
												'title_color'  => '#B08B4F',
												'_css_classes' => 'ff-kicker',
											)
										),
										ff_el_widget(
											'hm_hero_title',
											'heading',
											array(
												'title'                  => 'زیبایی اصیل، با ظرافت و دانش روز',
												'header_size'            => 'h1',
												'typography_typography'  => 'custom',
												'typography_font_size'   => array( 'unit' => 'px', 'size' => 44 ),
												'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 30 ),
												'typography_font_weight' => '700',
												'typography_line_height' => array( 'unit' => 'em', 'size' => 1.3 ),
											)
										),
										ff_el_widget(
											'hm_hero_lead',
											'text-editor',
											array(
												'editor' => '<p>در مجموعه زیبایی آرکا، هر خدمت از میکاپ عروس و بالیاژ مو تا فیشیال بالینی پوست بر پایه آنالیز دقیق چهره و سلامت طولانی‌مدت پوست و مو طراحی می‌شود.</p>',
											)
										),
										// Buttons Row Container (User can add/duplicate buttons freely inside!)
										ff_el_container(
											'hm_hero_btns',
											array(
												ff_el_btn_primary( 'hm_hero_b1', 'رزرو مشاوره و نوبت', '#booking' ),
												ff_el_btn_outline( 'hm_hero_b2', 'مشاهده خدمات و تعرفه‌ها', $services_url ),
											),
											array(
												'flex_direction' => 'row',
												'flex_wrap'      => 'wrap',
												'flex_gap'       => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
												'padding'        => array( 'unit' => 'px', 'top' => '6', 'right' => '0', 'bottom' => '6', 'left' => '0', 'isLinked' => false ),
											),
											true
										),
									),
									array(
										'flex_gap' => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ),
										'padding'  => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
									),
									true
								),
								ff_el_widget(
									'hm_hero_trust',
									'text-editor',
									array(
										'editor' => '<p style="font-size:12px;opacity:0.75;border-top:1px solid var(--border-hairline);padding-top:16px;margin:16px 0 0;">متریال ۱۰۰٪ اورجینال اروپایی · پروتکل استریل اتوکلاو · پذیرش با وقت قبلی</p>',
									)
								),
							),
							array(
								'width'           => array( 'unit' => '%', 'size' => 42 ),
								'width_tablet'    => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile'    => array( 'unit' => '%', 'size' => 100 ),
								'justify_content' => 'space-between',
								'padding'         => array( 'unit' => 'px', 'top' => '10', 'right' => '0', 'bottom' => '10', 'left' => '0', 'isLinked' => false ),
							),
							true
						),
						ff_el_container(
							'hm_hero_media',
							array(
								ff_el_widget(
									'hm_hero_img',
									'image',
									array(
										'image'               => array( 'url' => ff_asset_image( 'hero_salon_atelier.jpg' ), 'id' => '' ),
										'image_size'          => 'full',
										'image_border_radius' => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
									)
								),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 54 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'padding'      => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
							),
							true
						),
					),
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'justify_content' => 'space-between',
						'align_items'     => 'stretch',
						'flex_gap'        => array( 'column' => '32', 'row' => '32', 'isLinked' => true, 'unit' => 'px' ),
					),
					true
				),
				ff_el_container(
					'hm_metrics_row',
					$metric_containers,
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'justify_content' => 'space-between',
						'_css_classes'    => 'ff-el-surface',
						'border_radius'   => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
						'margin'          => array( 'unit' => 'px', 'top' => '36', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
						'padding'         => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
					),
					true
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '36', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 2: Services Section (Each Card is an Atomic Editable Container + Native Image, Headings, Text & Button)
		ff_el_container(
			'hm_srv_sec',
			array(
				ff_el_container(
					'hm_srv_head',
					array(
						ff_el_container(
							'hm_srv_hl',
							array(
								ff_el_widget( 'hm_srv_k', 'heading', array( 'title' => 'دپارتمان‌های تخصصی', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'hm_srv_t', 'heading', array( 'title' => 'خدمات زیبایی با امضای آرکا', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 30 ), 'typography_font_weight' => '700' ) ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 70 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'flex_gap'     => array( 'column' => '6', 'row' => '6', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
						ff_el_container(
							'hm_srv_hr',
							array(
								ff_el_btn_outline( 'hm_srv_all', 'همه خدمات آتلیه ←', $services_url ),
							),
							array(
								'width'           => array( 'unit' => '%', 'size' => 26 ),
								'width_mobile'    => array( 'unit' => '%', 'size' => 100 ),
								'align_items'     => 'flex-end',
								'justify_content' => 'flex-end',
							),
							true
						),
					),
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'align_items'     => 'flex-end',
						'justify_content' => 'space-between',
						'margin'          => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '24', 'left' => '0', 'isLinked' => false ),
					),
					true
				),
				ff_el_widget(
					'hm_srv_slider',
					'ff_services_grid',
					array(
						'show_header'       => '',
						'layout_mode'       => 'carousel',
						'slides_desktop'    => '3',
						'slides_tablet'     => '2',
						'slides_mobile'     => '1',
						'autoplay'          => 'yes',
						'autoplay_speed'    => 4500,
						'show_arrows'       => 'yes',
						'show_dots'         => 'yes',
						'card_btn_action'   => 'both',
						'detail_btn_text'   => 'جزئیات',
						'card_btn_text'     => 'رزرو نوبت',
						'fallback_services' => ff_el_starter_services_repeater(),
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '24', 'right' => '20', 'bottom' => '64', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 3: Founder & 4 Standards Cards (100% Native Atomic Containers)
		ff_el_container(
			'hm_fnd_band',
			array(
				ff_el_container(
					'hm_fnd_row',
					array(
						ff_el_container(
							'hm_fnd_img_c',
							array(
								ff_el_widget(
									'hm_fnd_img',
									'image',
									array(
										'image'               => array( 'url' => ff_asset_image( 'founder_atelier_portrait.jpg' ), 'id' => '' ),
										'image_size'          => 'full',
										'image_border_radius' => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
									)
								),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 38 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
							),
							true
						),
						ff_el_container(
							'hm_fnd_txt_c',
							array(
								ff_el_widget( 'hm_fnd_k', 'heading', array( 'title' => 'فلسفه مجموعه زیبایی آرکا', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'hm_fnd_t', 'heading', array( 'title' => 'زیبایی ماندگار از احترام به ساختار طبیعی پوست و مو آغاز می‌شود', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 30 ), 'typography_font_weight' => '700', 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.35 ) ) ),
								ff_el_widget( 'hm_fnd_p', 'text-editor', array( 'editor' => '<p>ما در این آتلیه به‌جای پیروی از مدهای گذرا و سنگین، بر طراحی اختصاصی متناسب با شخصیت، سبک زندگی و سلامت بافت مو و پوست هر مراجعه‌کننده تمرکز داریم.</p>' ) ),
								ff_el_container(
									'hm_fnd_stds',
									$std_containers,
									array(
										'flex_direction'  => 'row',
										'flex_wrap'       => 'wrap',
										'justify_content' => 'space-between',
										'flex_gap'        => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ),
										'margin'          => array( 'unit' => 'px', 'top' => '12', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
									),
									true
								),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 56 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'flex_gap'     => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
					),
					array(
						'content_width'   => 'boxed',
						'boxed_width'     => array( 'unit' => 'px', 'size' => 1280 ),
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'align_items'     => 'center',
						'justify_content' => 'space-between',
						'flex_gap'        => array( 'column' => '40', 'row' => '40', 'isLinked' => true, 'unit' => 'px' ),
					),
					true
				),
			),
			array(
				'content_width' => 'full',
				'_css_classes'  => 'ff-el-subtle',
				'padding'       => array( 'unit' => 'px', 'top' => '64', 'right' => '20', 'bottom' => '64', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 3.5: Portfolio Showcase (Individual Atomic Editable Portfolio Card Containers)
		ff_el_container(
			'hm_prt_sec',
			array(
				ff_el_container(
					'hm_prt_head',
					array(
						ff_el_container(
							'hm_prt_hl',
							array(
								ff_el_widget( 'hm_prt_k', 'heading', array( 'title' => 'گالری واقعی آتلیه', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'hm_prt_t', 'heading', array( 'title' => 'نمونه‌کارها و نتایج مستند مراجعان', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 30 ), 'typography_font_weight' => '700' ) ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 70 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'flex_gap'     => array( 'column' => '6', 'row' => '6', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
						ff_el_container(
							'hm_prt_hr',
							array(
								ff_el_btn_outline( 'hm_prt_all', 'همه نمونه‌کارها ←', function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'portfolio', '/portfolio/' ) : home_url( '/portfolio/' ) ),
							),
							array(
								'width'           => array( 'unit' => '%', 'size' => 26 ),
								'width_mobile'    => array( 'unit' => '%', 'size' => 100 ),
								'align_items'     => 'flex-end',
								'justify_content' => 'flex-end',
							),
							true
						),
					),
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'align_items'     => 'flex-end',
						'justify_content' => 'space-between',
						'margin'          => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '24', 'left' => '0', 'isLinked' => false ),
					),
					true
				),
				ff_el_widget(
					'hm_prt_slider',
					'ff_portfolio_grid',
					array(
						'show_header'      => '',
						'layout_mode'      => 'carousel',
						'slides_desktop'   => '3',
						'slides_tablet'    => '2',
						'slides_mobile'    => '1',
						'autoplay'         => 'yes',
						'autoplay_speed'   => 4800,
						'show_arrows'      => 'yes',
						'show_dots'        => 'yes',
						'card_btn_text'    => 'جزئیات ←',
						'custom_portfolio' => ff_el_starter_portfolio_repeater(),
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '64', 'right' => '20', 'bottom' => '16', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 4: WooCommerce Products Showcase
		ff_el_container(
			'hm_wc_sec',
			array(
				ff_el_container(
					'hm_wc_head',
					array(
						ff_el_container(
							'hm_wc_hl',
							array(
								ff_el_widget( 'hm_wc_k', 'heading', array( 'title' => 'فروشگاه ووکامرس آتلیه', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'hm_wc_t', 'heading', array( 'title' => 'محصولات مراقبتی منتخب برای خانه', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 30 ), 'typography_font_weight' => '700' ) ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 70 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
							),
							true
						),
						ff_el_container(
							'hm_wc_hr',
							array(
								ff_el_btn_outline( 'hm_wc_all', 'مشاهده همه محصولات ←', $shop_url ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 26 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'align_items'  => 'flex-end',
							),
							true
						),
					),
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'align_items'     => 'flex-end',
						'justify_content' => 'space-between',
						'margin'          => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '24', 'left' => '0', 'isLinked' => false ),
					),
					true
				),
				ff_el_widget(
					'hm_wc_grid',
					'ff_wc_products_grid',
					array(
						'show_header'    => '',
						'limit'          => 8,
						'orderby'        => 'date',
						'layout_mode'    => 'carousel',
						'slides_desktop' => '3',
						'slides_tablet'  => '2',
						'slides_mobile'  => '1',
						'autoplay'       => 'yes',
						'autoplay_speed' => 5000,
						'show_arrows'    => 'yes',
						'show_dots'      => 'yes',
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '64', 'right' => '20', 'bottom' => '64', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 5: Journal Posts + Native Elementor Accordion FAQ
		ff_el_container(
			'hm_jrn_faq_sec',
			array(
				ff_el_container(
					'hm_jrn_col',
					array(
						ff_el_container(
							'hm_jrn_head',
							array(
								ff_el_widget( 'hm_jrn_k', 'heading', array( 'title' => 'مجله تخصصی', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'hm_jrn_t', 'heading', array( 'title' => 'تازه‌ترین نوشتارهای زیبایی', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 22 ), 'typography_font_weight' => '700' ) ),
							),
							array( 'flex_gap' => array( 'column' => '4', 'row' => '4', 'isLinked' => true, 'unit' => 'px' ) ),
							true
						),
						ff_el_widget( 'hm_jrn_w', 'ff_journal_list', array( 'show_header' => '', 'limit' => 3 ) ),
						ff_el_btn_outline( 'hm_jrn_btn', 'آرشیو مقالات ←', $blog_url ),
					),
					array(
						'width'        => array( 'unit' => '%', 'size' => 48 ),
						'width_tablet' => array( 'unit' => '%', 'size' => 100 ),
						'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
						'flex_gap'     => array( 'column' => '16', 'row' => '16', 'isLinked' => true, 'unit' => 'px' ),
					),
					true
				),
				ff_el_container(
					'hm_faq_col',
					array(
						ff_el_widget( 'hm_faq_k', 'heading', array( 'title' => 'پاسخ به سوالات رایج', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
						ff_el_widget( 'hm_faq_t', 'heading', array( 'title' => 'پرسش‌های متداول مراجعان', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 22 ), 'typography_font_weight' => '700' ) ),
						ff_el_widget(
							'hm_faq_acc',
							'accordion',
							array(
								'tabs' => array(
									array( '_id' => 'fq1', 'tab_title' => 'از چه زمانی قبل باید برای پکیج عروس نوبت رزرو کنیم؟', 'tab_content' => '<p>برای تاریخ‌های پرتقاضا توصیه می‌شود حداقل ۲ تا ۳ ماه قبل جهت مشاوره حضوری و فیکس تاریخ اقدام فرمایید.</p>' ),
									array( '_id' => 'fq2', 'tab_title' => 'آیا تمام مواد رنگ مو و میکاپ در مجموعه اورجینال هستند؟', 'tab_content' => '<p>بله؛ تمامی متریال میکاپ، رنگ مو، پلکس‌ها و کوکتل‌های پوستی مستقیماً از برندهای معتبر اروپایی تهیه می‌شوند.</p>' ),
									array( '_id' => 'fq3', 'tab_title' => 'روند استریل ابزارهای ناخن و پوست به چه صورت است؟', 'tab_content' => '<p>تمامی ابزارهای فلزی در پک‌های مجزا با دستگاه اتوکلاو کلاس B استریل شده و پک بسته در حضور مراجعه‌کننده باز می‌شود.</p>' ),
									array( '_id' => 'fq4', 'tab_title' => 'ارسال محصولات فروشگاه ووکامرس چقدر زمان می‌برد؟', 'tab_content' => '<p>سفارش‌های تهران طی ۱ تا ۲ روز کاری و سفارش‌های سایر شهرها طی ۲ تا ۴ روز کاری ارسال می‌گردند.</p>' ),
								),
							)
						),
					),
					array(
						'width'        => array( 'unit' => '%', 'size' => 48 ),
						'width_tablet' => array( 'unit' => '%', 'size' => 100 ),
						'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
						'flex_gap'     => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ),
					),
					true
				),
			),
			array(
				'flex_direction'  => 'row',
				'flex_wrap'       => 'wrap',
				'justify_content' => 'space-between',
				'flex_gap'        => array( 'column' => '32', 'row' => '32', 'isLinked' => true, 'unit' => 'px' ),
				'padding'         => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '64', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 6: Final CTA Banner Container (100% Native Atomic Widgets)
		ff_el_container(
			'hm_cta_sec',
			array(
				ff_el_container(
					'hm_cta_box',
					array(
						ff_el_container(
							'hm_cta_txt',
							array(
								ff_el_widget( 'hm_cta_k', 'heading', array( 'title' => 'مشاوره تخصصی پیش از انتخاب خدمت', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'hm_cta_t', 'heading', array( 'title' => 'آماده برنامه‌ریزی وقت اختصاصی خود در مجموعه زیبایی آرکا هستید؟', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 28 ), 'typography_font_weight' => '700' ) ),
								ff_el_widget( 'hm_cta_p', 'text-editor', array( 'editor' => '<p style="margin:0;">برای دریافت وقت میکاپ عروس، مشاوره رنگ مو یا رزرو فیشیال بالینی، زمان دلخواه خود را ثبت کنید.</p>' ) ),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 62 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
								'flex_gap'     => array( 'column' => '8', 'row' => '8', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
						ff_el_container(
							'hm_cta_btns',
							array(
								ff_el_btn_primary( 'hm_cta_b1', 'رزرو آنلاین نوبت', '#booking' ),
								ff_el_btn_outline( 'hm_cta_b2', 'فروشگاه محصولات', $shop_url ),
							),
							array(
								'width'           => array( 'unit' => '%', 'size' => 34 ),
								'width_tablet'    => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile'    => array( 'unit' => '%', 'size' => 100 ),
								'flex_direction'  => 'row',
								'flex_wrap'       => 'wrap',
								'justify_content' => 'flex-end',
								'flex_gap'        => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
							),
							true
						),
					),
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'align_items'     => 'center',
						'justify_content' => 'space-between',
						'_css_classes'    => 'ff-el-subtle',
						'border_radius'   => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
						'padding'         => array( 'unit' => 'px', 'top' => '40', 'right' => '36', 'bottom' => '40', 'left' => '36', 'isLinked' => false ),
					),
					true
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '48', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 4. About Page (Atomic Containers)
 */
function ff_get_default_about_elements() {
	$services_url = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'services', '/services/' ) : home_url( '/services/' );
	return array(
		ff_el_container(
			'ab_hero',
			array(
				ff_el_container(
					'ab_hero_row',
					array(
						ff_el_container(
							'ab_hero_c1',
							array(
								ff_el_widget( 'ab_k', 'heading', array( 'title' => 'درباره مجموعه زیبایی آرکا', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'ab_h1', 'heading', array( 'title' => 'آتلیه‌ای بناشده بر آرامش، اصالت و دانش زیبایی‌شناسی معاصر', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 40 ), 'typography_font_weight' => '700' ) ),
								ff_el_widget( 'ab_p', 'text-editor', array( 'editor' => '<p>مجموعه زیبایی آرکا از سال ۱۳۹۳ با هدف ارتقای استاندارد خدمات میکاپ عروس، رنگ و احیای مو و مراقبت‌های علمی پوست در تهران شکل گرفت. باور اصلی ما این است که مراجعه به سالن زیبایی باید تجربه‌ای آرام، شفاف و کاملاً ایمن باشد.</p>' ) ),
								ff_el_container(
									'ab_btns',
									array(
										ff_el_btn_primary( 'ab_b1', 'رزرو مشاوره حضوری', '#booking' ),
										ff_el_btn_outline( 'ab_b2', 'مشاهده خدمات', $services_url ),
									),
									array( 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'flex_gap' => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ) ),
									true
								),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 44 ), 'width_tablet' => array( 'unit' => '%', 'size' => 100 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ), 'flex_gap' => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ) ),
							true
						),
						ff_el_container(
							'ab_hero_c2',
							array(
								ff_el_widget( 'ab_img', 'image', array( 'image' => array( 'url' => ff_asset_image( 'hero_salon_atelier.jpg' ), 'id' => '' ), 'image_border_radius' => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ) ) ),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 52 ), 'width_tablet' => array( 'unit' => '%', 'size' => 100 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ) ),
							true
						),
					),
					array( 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'align_items' => 'center', 'justify_content' => 'space-between', 'flex_gap' => array( 'column' => '32', 'row' => '32', 'isLinked' => true, 'unit' => 'px' ) ),
					true
				),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '48', 'left' => '20', 'isLinked' => false ) ),
			false
		),
		ff_el_container(
			'ab_team_sec',
			array(
				ff_el_widget( 'ab_team_w', 'ff_team_grid', array() ),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '24', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}

/**
 * 5. Contact Page (Atomic Containers)
 */
function ff_get_default_contact_elements() {
	return array(
		ff_el_container(
			'ct_sec',
			array(
				ff_el_widget( 'ct_k', 'heading', array( 'title' => 'ارتباط با آتلیه', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'ct_h1', 'heading', array( 'title' => 'تماس با مجموعه زیبایی آرکا', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'ct_p', 'text-editor', array( 'editor' => '<p>برای هماهنگی مشاوره حضوری، دریافت راهنمایی پیش از انتخاب خدمت یا پیگیری سفارش محصولات ووکامرس با ما در ارتباط باشید.</p>' ) ),
				ff_el_widget( 'ct_box', 'ff_contact_box', array() ),
			),
			array(
				'flex_gap' => array( 'column' => '16', 'row' => '16', 'isLinked' => true, 'unit' => 'px' ),
				'padding'  => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 6. FAQ Page (Atomic Containers + Native Accordion + Native CTA)
 */
function ff_get_default_faq_elements() {
	return array(
		ff_el_container(
			'fq_sec',
			array(
				ff_el_widget( 'fq_k', 'heading', array( 'title' => 'راهنمای مراجعان', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'fq_h1', 'heading', array( 'title' => 'پرسش‌های متداول', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'fq_p', 'text-editor', array( 'editor' => '<p>پاسخ دقیق به سوالات پرتکرار درباره رزرو وقت، استانداردهای بهداشتی، خدمات عروس و خرید محصولات.</p>' ) ),
				ff_el_widget(
					'fq_acc',
					'accordion',
					array(
						'tabs' => array(
							array( '_id' => 'fp1', 'tab_title' => 'از چه زمانی قبل باید برای پکیج عروس نوبت رزرو کنیم؟', 'tab_content' => '<p>برای تاریخ‌های پرتقاضا توصیه می‌شود حداقل ۲ تا ۳ ماه قبل جهت مشاوره حضوری و فیکس تاریخ اقدام فرمایید.</p>' ),
							array( '_id' => 'fp2', 'tab_title' => 'در صورت تغییر برنامه امکان جابه‌جایی نوبت وجود دارد؟', 'tab_content' => '<p>بله؛ با اطلاع‌رسانی حداقل ۲۴ ساعت پیش از زمان نوبت، همکاران پذیرش نزدیک‌ترین زمان جایگزین را برای شما هماهنگ خواهند کرد.</p>' ),
							array( '_id' => 'fp3', 'tab_title' => 'آیا تمام مواد رنگ مو و میکاپ در مجموعه اورجینال هستند؟', 'tab_content' => '<p>بله؛ تمامی متریال میکاپ، رنگ مو، پلکس‌ها و کوکتل‌های پوستی مستقیماً از برندهای معتبر اروپایی تهیه می‌شوند.</p>' ),
							array( '_id' => 'fp4', 'tab_title' => 'روند استریل ابزارهای ناخن و پوست به چه صورت است؟', 'tab_content' => '<p>تمامی ابزارهای فلزی در پک‌های مجزا با دستگاه اتوکلاو کلاس B استریل شده و پک بسته در حضور مراجعه‌کننده باز می‌شود.</p>' ),
							array( '_id' => 'fp5', 'tab_title' => 'سفارش‌ها از چه مبلغی شامل ارسال رایگان می‌شوند؟', 'tab_content' => '<p>تمامی سفارش‌های بالای ۴٬۵۰۰٬۰۰۰ تومان در فروشگاه مجموعه زیبایی آرکا با ارسال رایگان ارسال می‌شوند.</p>' ),
						),
					)
				),
				ff_el_container(
					'fq_cta_box',
					array(
						ff_el_widget( 'fq_cta_h', 'heading', array( 'title' => 'پاسخ سوال خود را پیدا نکردید؟', 'header_size' => 'h2' ) ),
						ff_el_widget( 'fq_cta_p', 'text-editor', array( 'editor' => '<p>همکاران پذیرش مجموعه پاسخگوی سوالات تخصصی شما هستند.</p>' ) ),
						ff_el_btn_primary( 'fq_cta_b', 'رزرو مشاوره و نوبت', '#booking' ),
					),
					array(
						'_css_classes'  => 'ff-el-subtle',
						'border_radius' => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
						'flex_gap'      => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ),
						'padding'       => array( 'unit' => 'px', 'top' => '32', 'right' => '32', 'bottom' => '32', 'left' => '32', 'isLinked' => true ),
						'margin'        => array( 'unit' => 'px', 'top' => '24', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
					),
					true
				),
			),
			array(
				'boxed_width' => array( 'unit' => 'px', 'size' => 880 ),
				'flex_gap'    => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ),
				'padding'     => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 7. Booking Page (Atomic Containers)
 */
function ff_get_default_booking_elements() {
	return array(
		ff_el_container(
			'bk_sec',
			array(
				ff_el_widget( 'bk_k', 'heading', array( 'title' => 'پذیرش آنلاین', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'bk_h1', 'heading', array( 'title' => 'رزرو آنلاین نوبت و مشاوره', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'bk_p', 'text-editor', array( 'editor' => '<p>زمان و خدمت مورد نظر خود را انتخاب کنید تا همکاران پذیرش برای هماهنگی نهایی با شما تماس بگیرند.</p>' ) ),
				ff_el_widget( 'bk_form', 'ff_booking_form', array() ),
			),
			array(
				'boxed_width' => array( 'unit' => 'px', 'size' => 860 ),
				'flex_gap'    => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ),
				'padding'     => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 8. Services Showcase Page (100% Editable in Elementor)
 */
function ff_get_default_services_page_elements() {
	return array(
		ff_el_container(
			'srv_pg_head',
			array(
				ff_el_widget( 'srv_pg_k', 'heading', array( 'title' => 'منوی کامل خدمات تخصصی', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'srv_pg_h1', 'heading', array( 'title' => 'خدمات زیبایی مجموعه آرکا', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 38 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'srv_pg_p', 'text-editor', array( 'editor' => '<p>تمامی کارت‌های خدمات زیبایی، تعرفه‌ها، تصاویر و دکمه‌های رزرو این صفحه به‌صورت کامل داخل المنتور قابل ویرایش، افزودن و حذف هستند.</p>' ) ),
			),
			array(
				'flex_gap' => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ),
				'padding'  => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '20', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
		ff_el_container(
			'srv_pg_grid_sec',
			array(
				ff_el_widget(
					'srv_pg_widget',
					'ff_services_grid',
					array(
						'show_header'       => '',
						'layout_mode'       => 'grid',
						'slides_desktop'    => '3',
						'slides_tablet'     => '2',
						'slides_mobile'     => '1',
						'card_btn_action'   => 'both',
						'detail_btn_text'   => 'جزئیات',
						'card_btn_text'     => 'رزرو نوبت',
						'fallback_services' => ff_el_starter_services_repeater(),
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '12', 'right' => '20', 'bottom' => '48', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
		ff_el_container(
			'srv_pg_cta',
			array(
				ff_el_container(
					'srv_pg_cta_box',
					array(
						ff_el_widget( 'srv_pg_cta_h', 'heading', array( 'title' => 'نیاز به مشاوره تخصصی پیش از انتخاب خدمت دارید؟', 'header_size' => 'h2' ) ),
						ff_el_widget( 'srv_pg_cta_p', 'text-editor', array( 'editor' => '<p>پیشنهاد دقیق متناسب با جنس مو، پوست و فرم چهره شما توسط متخصص ارشد آتلیه ارائه می‌شود.</p>' ) ),
						ff_el_btn_primary( 'srv_pg_cta_btn', 'رزرو وقت مشاوره حضوری', '#booking' ),
					),
					array(
						'_css_classes'  => 'ff-el-subtle',
						'border_radius' => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
						'flex_gap'      => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
						'padding'       => array( 'unit' => 'px', 'top' => '32', 'right' => '32', 'bottom' => '32', 'left' => '32', 'isLinked' => true ),
					),
					true
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 9. Portfolio Gallery Page (100% Editable in Elementor)
 */
function ff_get_default_portfolio_page_elements() {
	return array(
		ff_el_container(
			'prt_pg_head',
			array(
				ff_el_widget( 'prt_pg_k', 'heading', array( 'title' => 'گالری واقعی آتلیه', 'header_size' => 'p', 'title_color' => '#B08B4F', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'prt_pg_h1', 'heading', array( 'title' => 'نمونه‌کارها و نتایج مستند مراجعان', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 38 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'prt_pg_p', 'text-editor', array( 'editor' => '<p>تمامی نمونه‌کارها، تصاویر، متن نتایج و صفحه جزئیات هر پروژه به‌صورت کامل در ویرایشگر المنتور قابل ویرایش، افزودن و حذف است.</p>' ) ),
			),
			array(
				'flex_gap' => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ),
				'padding'  => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '20', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
		ff_el_container(
			'prt_pg_grid_sec',
			array(
				ff_el_widget(
					'prt_pg_widget',
					'ff_portfolio_grid',
					array(
						'show_header'      => '',
						'layout_mode'      => 'grid',
						'slides_desktop'   => '3',
						'slides_tablet'    => '2',
						'slides_mobile'    => '1',
						'card_btn_text'    => 'جزئیات ←',
						'custom_portfolio' => ff_el_starter_portfolio_repeater(),
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '12', 'right' => '20', 'bottom' => '48', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
		ff_el_container(
			'prt_pg_cta',
			array(
				ff_el_container(
					'prt_pg_cta_box',
					array(
						ff_el_widget( 'prt_pg_cta_h', 'heading', array( 'title' => 'سبک دلخواه خود را برای مراسم یا تغییر استایل پیدا کردید؟', 'header_size' => 'h2' ) ),
						ff_el_widget( 'prt_pg_cta_p', 'text-editor', array( 'editor' => '<p>نوبت خود را با متخصص مربوطه در مجموعه زیبایی آرکا رزرو کنید.</p>' ) ),
						ff_el_btn_primary( 'prt_pg_cta_btn', 'رزرو آنلاین نوبت', '#booking' ),
					),
					array(
						'_css_classes'  => 'ff-el-subtle',
						'border_radius' => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
						'flex_gap'      => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
						'padding'       => array( 'unit' => 'px', 'top' => '32', 'right' => '32', 'bottom' => '32', 'left' => '32', 'isLinked' => true ),
					),
					true
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 10. Service Details Page (100% Editable in Elementor + Dynamic Binding + Related Slider)
 */
function ff_get_default_service_detail_elements() {
	return array(
		ff_el_container(
			'srv_dtl_main',
			array(
				ff_el_widget( 'srv_dtl_w', 'ff_service_detail', array() ),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '32', 'right' => '20', 'bottom' => '32', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
		ff_el_container(
			'srv_dtl_std_sec',
			array(
				ff_el_container(
					'srv_dtl_std_box',
					array(
						ff_el_widget( 'srv_dtl_std_h', 'heading', array( 'title' => 'روند پذیرش و آماده‌سازی در آتلیه', 'header_size' => 'h2' ) ),
						ff_el_widget( 'srv_dtl_std_p', 'text-editor', array( 'editor' => '<p>پس از ثبت درخواست رزرو، همکاران پذیرش جهت هماهنگی دقیق زمان جلسه، بررسی نکات مراقبتی پیش از مراجعه و اختصاص سوئیت یا متخصص ارشد با شما تماس می‌گیرند. این بخش را نیز می‌توانید آزادانه در المنتور ویرایش، تکثیر یا حذف کنید.</p>' ) ),
						ff_el_btn_primary( 'srv_dtl_std_b', 'رزرو آنلاین وقت مشاوره', '#booking' ),
					),
					array(
						'_css_classes'  => 'ff-el-subtle',
						'border_radius' => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
						'flex_gap'      => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ),
						'padding'       => array( 'unit' => 'px', 'top' => '28', 'right' => '28', 'bottom' => '28', 'left' => '28', 'isLinked' => true ),
					),
					true
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '36', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
		ff_el_container(
			'srv_dtl_rel',
			array(
				ff_el_widget(
					'srv_dtl_rel_w',
					'ff_services_grid',
					array(
						'show_header'       => 'yes',
						'kicker'            => 'سایر دپارتمان‌ها',
						'heading'           => 'خدمات مشابه آتلیه',
						'link_text'         => 'همه خدمات ←',
						'layout_mode'       => 'carousel',
						'slides_desktop'    => '3',
						'slides_tablet'     => '2',
						'slides_mobile'     => '1',
						'autoplay'          => '',
						'fallback_services' => ff_el_starter_services_repeater(),
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 11. Portfolio Details Page (100% Editable in Elementor + Dynamic Binding + Related Slider)
 */
function ff_get_default_portfolio_detail_elements() {
	return array(
		ff_el_container(
			'prt_dtl_main',
			array(
				ff_el_widget( 'prt_dtl_w', 'ff_portfolio_detail', array() ),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '32', 'right' => '20', 'bottom' => '32', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
		ff_el_container(
			'prt_dtl_rel',
			array(
				ff_el_widget(
					'prt_dtl_rel_w',
					'ff_portfolio_grid',
					array(
						'show_header'      => 'yes',
						'kicker'           => 'گالری آتلیه',
						'heading'          => 'سایر نمونه‌کارهای مستند',
						'link_text'        => 'همه نمونه‌کارها ←',
						'layout_mode'      => 'carousel',
						'slides_desktop'   => '3',
						'slides_tablet'    => '2',
						'slides_mobile'    => '1',
						'autoplay'         => '',
						'custom_portfolio' => ff_el_starter_portfolio_repeater(),
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * Seed Header, Footer & All Standard Pages with Atomic Editable Elementor Content
 * Supports both 'beauty' (مجموعه زیبایی آرکا) and 'digital' (فروشگاه دیجیتال آرکا - Liquid Glass)
 */
function ff_atelier_seed_elementor_defaults( $force = false, $demo = null ) {
	$demo          = $demo ?: ( function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty' );
	$is_digital    = ( 'digital' === $demo && function_exists( 'ff_get_digital_homepage_elements' ) );
	$is_pharmacy   = ( 'pharmacy' === $demo && function_exists( 'ff_get_pharmacy_homepage_elements' ) );
	$has_elementor = did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' );

	// If Elementor is not active during a forced demo switch, purge stale Elementor meta & flags so
	// PHP templates render cleanly now and Elementor re-seeds the active demo upon activation.
	if ( ! $has_elementor ) {
		if ( $force ) {
			delete_option( 'ff_elementor_defaults_seeded_v7' );
			delete_option( 'ff_elementor_kit_synced_v2' );

			$all_slugs = array( 'home', 'services', 'portfolio', 'service-details', 'portfolio-details', 'about', 'contact', 'faq', 'booking', 'privacy-policy', 'blog' );
			foreach ( $all_slugs as $sl ) {
				$p = get_page_by_path( $sl, OBJECT, 'page' );
				if ( $p ) {
					delete_post_meta( $p->ID, '_elementor_data' );
					delete_post_meta( $p->ID, '_elementor_edit_mode' );
					delete_post_meta( $p->ID, '_elementor_css' );
					delete_post_meta( $p->ID, '_elementor_element_cache' );
					clean_post_cache( $p->ID );
				}
			}
			$parts = get_posts( array( 'post_type' => 'ff_theme_part', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids' ) );
			foreach ( $parts as $pid ) {
				delete_post_meta( (int) $pid, '_elementor_data' );
				delete_post_meta( (int) $pid, '_elementor_css' );
				delete_post_meta( (int) $pid, '_elementor_element_cache' );
				update_post_meta( (int) $pid, '_ff_part_active', 'no' );
			}
			if ( function_exists( 'ff_clear_elementor_caches' ) ) {
				ff_clear_elementor_caches( 0 );
			}
		}
		return;
	}

	if ( ! $force && get_option( 'ff_elementor_defaults_seeded_v7' ) ) {
		return;
	}

	if ( ! post_type_exists( 'ff_theme_part' ) && function_exists( 'ff_register_theme_part_cpt' ) ) {
		ff_register_theme_part_cpt();
	}
	if ( function_exists( 'ff_atelier_create_starter_pages' ) ) {
		ff_atelier_create_starter_pages( $force, $demo );
	}

	if ( function_exists( 'ff_ensure_elementor_cpt_support' ) ) {
		ff_ensure_elementor_cpt_support();
	}
	if ( function_exists( 'ff_sync_elementor_global_kit' ) ) {
		ff_sync_elementor_global_kit( $force, $demo );
	}

	$header_title = $is_pharmacy
		? 'هدر کلینیکی داروخانه آرکا'
		: ( $is_digital ? 'هدر لیکویید گلس فروشگاه دیجیتال آرکا' : 'هدر اصلی مجموعه زیبایی آرکا' );
	$footer_title = $is_pharmacy
		? 'فوتر کلینیکی داروخانه آرکا'
		: ( $is_digital ? 'فوتر لیکویید گلس فروشگاه دیجیتال آرکا' : 'فوتر اصلی مجموعه زیبایی آرکا' );

	// Helper: Enforce strictly ONE active published theme part per location ('header' or 'footer')
	$upsert_theme_part = function ( $location, $slug, $title, $elements ) use ( $force ) {
		$all_parts = get_posts(
			array(
				'post_type'      => 'ff_theme_part',
				'post_status'    => array( 'publish', 'draft', 'pending' ),
				'posts_per_page' => -1,
				'meta_key'       => '_ff_part_location',
				'meta_value'     => $location,
				'orderby'        => 'ID',
				'order'          => 'ASC',
			)
		);

		$canonical = get_page_by_path( $slug, OBJECT, 'ff_theme_part' );
		$part_id   = 0;
		if ( $canonical && 'trash' !== $canonical->post_status ) {
			$part_id = (int) $canonical->ID;
		} elseif ( ! empty( $all_parts ) ) {
			$part_id = (int) $all_parts[0]->ID;
		} else {
			$created = wp_insert_post(
				array(
					'post_title'  => $title,
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'ff_theme_part',
				)
			);
			if ( $created && ! is_wp_error( $created ) ) {
				$part_id = (int) $created;
			}
		}

		if ( $part_id ) {
			if ( $force ) {
				wp_update_post(
					array(
						'ID'          => $part_id,
						'post_title'  => $title,
						'post_name'   => $slug,
						'post_status' => 'publish',
					)
				);
				update_post_meta( $part_id, '_ff_part_active', 'yes' );

				// Deactivate any duplicate theme parts at the same location so headers/footers never mix
				foreach ( $all_parts as $other_part ) {
					if ( (int) $other_part->ID !== $part_id ) {
						update_post_meta( (int) $other_part->ID, '_ff_part_active', 'no' );
						wp_update_post( array( 'ID' => (int) $other_part->ID, 'post_status' => 'draft' ) );
					}
				}
			} else {
				if ( '' === get_post_meta( $part_id, '_ff_part_active', true ) ) {
					update_post_meta( $part_id, '_ff_part_active', 'yes' );
				}
			}

			update_post_meta( $part_id, '_ff_part_location', $location );
			ff_seed_elementor_post_data( $part_id, $elements, 'wp-post', $force );
		}
	};

	// 1. Canonical Header Theme Part
	$header_elements = $is_pharmacy
		? ff_get_pharmacy_header_elements()
		: ( $is_digital ? ff_get_digital_header_elements() : ff_get_default_header_elements() );
	$upsert_theme_part( 'header', 'ff-default-header', $header_title, $header_elements );

	// 2. Canonical Footer Theme Part
	$footer_elements = $is_pharmacy
		? ff_get_pharmacy_footer_elements()
		: ( $is_digital ? ff_get_digital_footer_elements() : ff_get_default_footer_elements() );
	$upsert_theme_part( 'footer', 'ff-default-footer', $footer_title, $footer_elements );

	// 3. Starter Standard Pages
	$front_id = (int) get_option( 'page_on_front' );
	if ( ! $front_id ) {
		$home_p   = get_page_by_path( 'home' );
		$front_id = $home_p ? (int) $home_p->ID : 0;
	}
	if ( $front_id ) {
		$home_elements = $is_pharmacy
			? ff_get_pharmacy_homepage_elements()
			: ( $is_digital ? ff_get_digital_homepage_elements() : ff_get_default_homepage_elements() );
		ff_seed_elementor_post_data( $front_id, $home_elements, 'wp-page', $force );
	}

	if ( $is_pharmacy ) {
		$pages_map = array(
			'services'          => 'ff_get_pharmacy_services_page_elements',
			'portfolio'         => 'ff_get_pharmacy_portfolio_page_elements',
			'service-details'   => 'ff_get_pharmacy_service_detail_elements',
			'portfolio-details' => 'ff_get_pharmacy_portfolio_detail_elements',
			'about'             => 'ff_get_pharmacy_about_elements',
			'contact'           => 'ff_get_pharmacy_contact_elements',
			'faq'               => 'ff_get_pharmacy_faq_elements',
			'booking'           => 'ff_get_pharmacy_booking_elements',
		);
	} elseif ( $is_digital ) {
		$pages_map = array(
			'services'          => 'ff_get_digital_services_page_elements',
			'portfolio'         => 'ff_get_digital_portfolio_page_elements',
			'service-details'   => 'ff_get_digital_service_detail_elements',
			'portfolio-details' => 'ff_get_digital_portfolio_detail_elements',
			'about'             => 'ff_get_digital_about_elements',
			'contact'           => 'ff_get_digital_contact_elements',
			'faq'               => 'ff_get_digital_faq_elements',
			'booking'           => 'ff_get_digital_booking_elements',
		);
	} else {
		$pages_map = array(
			'services'          => 'ff_get_default_services_page_elements',
			'portfolio'         => 'ff_get_default_portfolio_page_elements',
			'service-details'   => 'ff_get_default_service_detail_elements',
			'portfolio-details' => 'ff_get_default_portfolio_detail_elements',
			'about'             => 'ff_get_default_about_elements',
			'contact'           => 'ff_get_default_contact_elements',
			'faq'               => 'ff_get_default_faq_elements',
			'booking'           => 'ff_get_default_booking_elements',
		);
	}

	foreach ( $pages_map as $slug => $builder_cb ) {
		$page_obj = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page_obj && function_exists( $builder_cb ) ) {
			ff_seed_elementor_post_data( $page_obj->ID, call_user_func( $builder_cb ), 'wp-page', $force );
		}
	}

	if ( function_exists( 'ff_clear_elementor_caches' ) ) {
		ff_clear_elementor_caches( 0 );
	}

	flush_rewrite_rules();
	update_option( 'ff_elementor_defaults_seeded_v7', 1 );
}

add_action( 'admin_init', 'ff_atelier_seed_elementor_defaults', 20 );
add_action( 'after_switch_theme', 'ff_atelier_seed_elementor_defaults', 25 );

/**
 * One-click admin action on "هدر و فوتر" screen to rebuild starter Elementor layouts
 */
add_action(
	'admin_notices',
	function () {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'edit-ff_theme_part' !== $screen->id || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( isset( $_GET['ff_reseeded'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>تمام چیدمان‌های المنتوری هدر، فوتر، صفحه اصلی، خدمات، نمونه‌کارها و صفحات جزئیات مطابق دموی فعال بازسازی شدند.</p></div>';
		}

		$url        = wp_nonce_url( admin_url( 'edit.php?post_type=ff_theme_part&ff_reseed_elementor=1' ), 'ff_reseed_el' );
		$demos_url  = admin_url( 'admin.php?page=arka-demo-importer' );
		$demo_slug  = function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty';
		$active     = 'pharmacy' === $demo_slug
			? 'داروخانه آنلاین و کلینیکی آرکا'
			: ( 'digital' === $demo_slug ? 'فروشگاه دیجیتال آرکا (Liquid Glass)' : 'مجموعه زیبایی آرکا' );
		echo '<div class="notice notice-info"><p><strong>دموی فعال کنونی: ' . esc_html( $active ) . '</strong> — تمام کارت‌ها و صفحات به‌طور کامل درون المنتور قابل ویرایش هستند. برای بازنشانی ساختار کانتینرها روی <a href="' . esc_url( $url ) . '" class="button button-secondary" style="margin-right:8px;">بارگذاری مجدد چیدمان کانتینری المنتور</a> کلیک کنید یا از بخش <a href="' . esc_url( $demos_url ) . '">دموهای آرکا</a> دموی سایت را تغییر دهید.</p></div>';
	}
);

add_action(
	'admin_init',
	function () {
		if ( ! isset( $_GET['ff_reseed_elementor'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		check_admin_referer( 'ff_reseed_el' );
		$demo = function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty';
		if ( function_exists( 'ff_atelier_create_starter_pages' ) ) {
			ff_atelier_create_starter_pages( true, $demo );
		}
		ff_atelier_seed_elementor_defaults( true, $demo );
		wp_safe_redirect( admin_url( 'edit.php?post_type=ff_theme_part&ff_reseeded=1' ) );
		exit;
	},
	15
);
