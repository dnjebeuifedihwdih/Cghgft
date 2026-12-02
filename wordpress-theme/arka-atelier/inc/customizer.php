<?php
/**
 * WordPress Theme Customizer Settings (Demo-Aware: Arka Beauty Atelier & Arka Digital)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ff_customize_register( $wp_customize ) {
	$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();

	$wp_customize->add_panel(
		'ff_atelier_panel',
		array(
			'title'       => 'تنظیمات مجموعه آرکا (زیبایی و دیجیتال)',
			'description' => 'ویرایش مستقیم بخش‌های پیش‌فرض هدر، صفحه نخست، آمارها، فوتر و اطلاعات تماس.',
			'priority'    => 25,
		)
	);

	// 1. Header Settings
	$wp_customize->add_section(
		'ff_header_settings',
		array(
			'title'    => 'هدر و دکمه‌های نوار بالا',
			'panel'    => 'ff_atelier_panel',
			'priority' => 10,
		)
	);

	$wp_customize->add_setting( 'ff_header_cta_text', array( 'default' => $d['cta_text'] ?? 'رزرو نوبت', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ff_header_cta_text', array( 'label' => 'متن دکمه رزرو هدر', 'section' => 'ff_header_settings', 'type' => 'text' ) );

	$toggles = array(
		'ff_header_show_search' => array( true, 'نمایش آیکون جستجو در هدر' ),
		'ff_header_show_theme'  => array( true, 'نمایش دکمه تغییر تم روشن/تیره' ),
		'ff_header_show_cart'   => array( true, 'نمایش آیکون سبد خرید ووکامرس' ),
	);
	foreach ( $toggles as $key => $cfg ) {
		$wp_customize->add_setting( $key, array( 'default' => $cfg[0], 'sanitize_callback' => 'wp_validate_boolean' ) );
		$wp_customize->add_control( $key, array( 'label' => $cfg[1], 'section' => 'ff_header_settings', 'type' => 'checkbox' ) );
	}

	// 2. Homepage Hero & Metrics
	$wp_customize->add_section(
		'ff_homepage_hero',
		array(
			'title'    => 'صفحه نخست: هیرو و نوار آمار',
			'panel'    => 'ff_atelier_panel',
			'priority' => 20,
		)
	);

	$hero_fields = array(
		'ff_hero_kicker'        => array( $d['hero_kicker'] ?? 'آتلیه زیبایی الهیه · تهران', 'برچسب بالای عنوان اصلی', 'text' ),
		'ff_hero_title'         => array( $d['hero_title'] ?? 'زیبایی اصیل، با ظرافت و دانش روز', 'عنوان اصلی صفحه نخست', 'text' ),
		'ff_hero_subtitle'      => array( $d['hero_subtitle'] ?? 'در مجموعه زیبایی آرکا، هر خدمت با آنالیز دقیق و متریال اصیل طراحی می‌شود.', 'توضیح زیر عنوان اصلی', 'textarea' ),
		'ff_hero_btn_primary'   => array( $d['hero_btn_pri'] ?? 'رزرو مشاوره و نوبت', 'متن دکمه اصلی هیرو', 'text' ),
		'ff_hero_btn_secondary' => array( $d['hero_btn_sec'] ?? 'مشاهده خدمات و تعرفه‌ها', 'متن دکمه دوم هیرو', 'text' ),
	);
	foreach ( $hero_fields as $key => $cfg ) {
		$wp_customize->add_setting( $key, array( 'default' => $cfg[0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $key, array( 'label' => $cfg[1], 'section' => 'ff_homepage_hero', 'type' => $cfg[2] ) );
	}

	$wp_customize->add_setting( 'ff_hero_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'ff_hero_image',
			array( 'label' => 'تصویر اصلی بخش هیرو', 'section' => 'ff_homepage_hero' )
		)
	);

	$default_metrics = $d['metrics'] ?? array(
		array( '۱۲+ سال', 'سابقه تخصصی آتلیه زیبایی' ),
		array( '۴٬۸۰۰+', 'عروس و مراجعه‌کننده راضی' ),
		array( '۹۸٪', 'نرخ بازگشت و رضایت مراجعان' ),
		array( '۱۰۰٪', 'متریال اورجینال و استریل' ),
	);
	foreach ( $default_metrics as $idx => $m ) {
		$i = $idx + 1;
		$wp_customize->add_setting( "ff_metric_{$i}_val", array( 'default' => $m[0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "ff_metric_{$i}_val", array( 'label' => "عدد آمار {$i}", 'section' => 'ff_homepage_hero', 'type' => 'text' ) );
		$wp_customize->add_setting( "ff_metric_{$i}_lbl", array( 'default' => $m[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "ff_metric_{$i}_lbl", array( 'label' => "عنوان آمار {$i}", 'section' => 'ff_homepage_hero', 'type' => 'text' ) );
	}

	// 3. Founder / Standards Section
	$wp_customize->add_section(
		'ff_homepage_founder',
		array(
			'title'    => 'صفحه نخست: فلسفه و استانداردها',
			'panel'    => 'ff_atelier_panel',
			'priority' => 30,
		)
	);
	$founder_fields = array(
		'ff_founder_kicker' => array( $d['founder_kicker'] ?? 'فلسفه مجموعه زیبایی آرکا', 'زیرعنوان بخش استانداردها', 'text' ),
		'ff_founder_title'  => array( $d['founder_title'] ?? 'زیبایی ماندگار از احترام به ساختار طبیعی پوست و مو آغاز می‌شود', 'تیتر بخش استانداردها', 'text' ),
		'ff_founder_desc'   => array( $d['founder_desc'] ?? '', 'متن معرفی بخش استانداردها', 'textarea' ),
	);
	foreach ( $founder_fields as $key => $cfg ) {
		$wp_customize->add_setting( $key, array( 'default' => $cfg[0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $key, array( 'label' => $cfg[1], 'section' => 'ff_homepage_founder', 'type' => $cfg[2] ) );
	}
	$wp_customize->add_setting( 'ff_founder_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'ff_founder_image',
			array( 'label' => 'تصویر بخش فلسفه و استانداردها', 'section' => 'ff_homepage_founder' )
		)
	);

	// 4. Identity, Contact & Footer
	$wp_customize->add_section(
		'ff_salon_identity',
		array(
			'title'    => 'اطلاعات تماس و فوتر',
			'panel'    => 'ff_atelier_panel',
			'priority' => 40,
		)
	);

	$settings = array(
		'ff_salon_address'    => array( $d['address'] ?? 'تهران، الهیه، خیابان فرشته، پلاک ۴۲، طبقه دوم، واحد ۵', 'نشانی', 'text' ),
		'ff_salon_phone'      => array( $d['phone'] ?? '۰۲۱-۲۲۶۴۸۹۱۰', 'تلفن ثابت', 'text' ),
		'ff_salon_mobile'     => array( $d['mobile'] ?? '۰۹۱۲-۴۸۵۳۲۱۰', 'شماره همراه', 'text' ),
		'ff_salon_email'      => array( $d['email'] ?? 'info@arkabeauty.ir', 'ایمیل رسمی', 'text' ),
		'ff_salon_hours'      => array( $d['hours'] ?? 'شنبه تا پنج‌شنبه: ۱۰:۰۰ تا ۲۰:۰۰', 'ساعات کاری', 'text' ),
		'ff_salon_insta'      => array( $d['insta'] ?? '@arka.beauty.atelier', 'شناسه اینستاگرام', 'text' ),
		'ff_footer_bio'       => array( $d['footer_bio'] ?? '', 'متن معرفی فوتر', 'textarea' ),
		'ff_footer_copyright' => array( $d['copyright'] ?? '© ۱۴۰۵ مجموعه زیبایی آرکا. تمامی حقوق محفوظ است.', 'متن کپی‌رایت فوتر', 'text' ),
	);

	foreach ( $settings as $key => $config ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $config[0],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $config[1],
				'section' => 'ff_salon_identity',
				'type'    => $config[2],
			)
		);
	}
}
add_action( 'customize_register', 'ff_customize_register' );
