<?php
/**
 * Arka Beauty Atelier & Arka Digital Liquid Glass - Theme Functions
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FF_THEME_VERSION', '2.0.0' );
define( 'FF_THEME_DIR', get_template_directory() );
define( 'FF_THEME_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function ff_atelier_setup() {
	load_theme_textdomain( 'arka-atelier', FF_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	// WooCommerce Theme Support
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'         => __( 'منوی اصلی هدر', 'arka-atelier' ),
			'footer_services' => __( 'منوی خدمات فوتر', 'arka-atelier' ),
			'footer_quick'    => __( 'دسترسی سریع فوتر', 'arka-atelier' ),
		)
	);
}
add_action( 'after_setup_theme', 'ff_atelier_setup' );

/**
 * Add Active Demo Class to <body>
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$demo = function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty';
		if ( 'pharmacy' === $demo ) {
			$classes[] = 'ff-demo-pharmacy';
		} elseif ( 'digital' === $demo ) {
			$classes[] = 'ff-demo-digital';
		} else {
			$classes[] = 'ff-demo-beauty';
		}
		return $classes;
	}
);

/**
 * Register Sidebar Widget Area
 */
function ff_atelier_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'نوار کناری مجله و آرشیو', 'arka-atelier' ),
			'id'            => 'ff-main-sidebar',
			'description'   => __( 'ابزارک‌های نمایش داده‌شده در ستون کناری وبلاگ و آرشیوها.', 'arka-atelier' ),
			'before_widget' => '<section id="%1$s" class="ff-card ff-card-pad ff-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="ff-widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'ff_atelier_widgets_init' );

/**
 * Enqueue Styles & Scripts
 */
function ff_atelier_enqueue_assets() {
	wp_enqueue_style(
		'ff-persian-fonts',
		'https://fonts.googleapis.com/css2?family=Markazi+Text:wght@500;600;700&family=Vazirmatn:wght@300;400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'ff-theme-style',
		get_stylesheet_uri(),
		array( 'ff-persian-fonts' ),
		FF_THEME_VERSION
	);

	wp_enqueue_style(
		'ff-layout-css',
		FF_THEME_URI . '/assets/css/theme.css',
		array( 'ff-theme-style' ),
		FF_THEME_VERSION
	);

	$lg_deps = array( 'ff-layout-css' );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style(
			'ff-woocommerce-css',
			FF_THEME_URI . '/assets/css/woocommerce-custom.css',
			array( 'ff-layout-css' ),
			FF_THEME_VERSION
		);
		$lg_deps[] = 'ff-woocommerce-css';
	}

	if ( did_action( 'elementor/loaded' ) ) {
		wp_enqueue_style(
			'ff-elementor-sync',
			FF_THEME_URI . '/assets/css/elementor-sync.css',
			array( 'ff-layout-css' ),
			FF_THEME_VERSION
		);
		$lg_deps[] = 'ff-elementor-sync';
	}

	if ( function_exists( 'ff_get_active_demo' ) ) {
		$active_demo = ff_get_active_demo();
		if ( 'digital' === $active_demo ) {
			wp_enqueue_style(
				'ff-liquid-glass-digital',
				FF_THEME_URI . '/assets/css/liquid-glass-digital.css',
				$lg_deps,
				FF_THEME_VERSION
			);
		} elseif ( 'pharmacy' === $active_demo ) {
			wp_enqueue_style(
				'ff-clinical-pharmacy',
				FF_THEME_URI . '/assets/css/clinical-pharmacy.css',
				$lg_deps,
				FF_THEME_VERSION
			);
		}
	}

	wp_enqueue_script(
		'ff-theme-js',
		FF_THEME_URI . '/assets/js/theme.js',
		array(),
		FF_THEME_VERSION,
		true
	);

	wp_localize_script(
		'ff-theme-js',
		'ffAtelierData',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'ff_atelier_nonce' ),
			'cartUrl'    => class_exists( 'WooCommerce' ) ? wc_get_cart_url() : home_url( '/' ),
			'activeDemo' => function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ff_atelier_enqueue_assets' );

/**
 * Convert Latin Digits to Persian Digits
 */
function ff_to_persian_digits( $input ) {
	$latin   = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	return str_replace( $latin, $persian, (string) $input );
}

/**
 * Format Toman Currency String
 */
function ff_format_toman( $amount ) {
	$formatted = number_format( (float) $amount, 0, '.', '٬' );
	return ff_to_persian_digits( $formatted ) . ' تومان';
}

/**
 * Get Theme Asset Image URL helper
 */
function ff_asset_image( $filename ) {
	return esc_url( FF_THEME_URI . '/assets/images/' . ltrim( $filename, '/' ) );
}

/**
 * Resolve Standard WordPress Page Permalink by Slug with Graceful Fallback
 */
function ff_get_page_url_by_slug( $slug, $fallback = '/' ) {
	$page = get_page_by_path( sanitize_title( $slug ), OBJECT, 'page' );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( $fallback );
}

/**
 * Default Starter Services Data (Demo-Aware: Arka Beauty Atelier or Arka Digital Liquid Glass)
 */
function ff_get_default_services_data( $demo = null ) {
	$demo = $demo ?: ( function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty' );
	if ( 'pharmacy' === $demo && function_exists( 'ff_get_pharmacy_services_data' ) ) {
		return ff_get_pharmacy_services_data();
	}
	if ( 'digital' === $demo && function_exists( 'ff_get_digital_services_data' ) ) {
		return ff_get_digital_services_data();
	}

	return array(
		array(
			'title'       => 'میکاپ تخصصی عروس و محفلی',
			'meta'        => '۰۱ · میکاپ و عروس · ۱۲۰ تا ۱۸۰ دقیقه',
			'desc'        => 'اجرای میکاپ لایت و کلاسیک با بافت پوست ابریشمی، ماندگاری ۲۴ ساعته و هماهنگ با آناتومی چهره.',
			'full_desc'   => 'پکیج اختصاصی میکاپ عروس مجموعه زیبایی آرکا با تمرکز بر طبیعی‌ترین جلوه پوست، کانتورینگ متناسب با زوایای صورت و استفاده از برندهای لوکس اروپایی در سوئیت خصوصی عروس اجرا می‌شود.',
			'price'       => 'از ۱۴٬۵۰۰٬۰۰۰ تومان',
			'price_range' => '۱۴٬۵۰۰٬۰۰۰ تا ۲۴٬۰۰۰٬۰۰۰ تومان',
			'specialist'  => 'آتنا رستگار',
			'highlights'  => "مشاوره و تست گریم پیش از مراسم\nآماده‌سازی تخصصی پوست و پرایمرهای آبرسان\nپذیرش در سوئیت اختصاصی عروس\nاستفاده از برندهای لوکس و ضدحساسیت اروپایی",
			'btn_text'    => 'رزرو نوبت',
			'img'         => ff_asset_image( 'service_bridal_makeup.jpg' ),
		),
		array(
			'title'       => 'رنگ، بالیاژ و آمبره تخصصی',
			'meta'        => '۰۲ · مو و کراتین · ۱۸۰ تا ۲۷۰ دقیقه',
			'desc'        => 'طراحی طیف‌های طبیعی کاراملی، دودی و شنی با محافظ‌های پلکس و بدون آسیب به ساختار کوتیکول مو.',
			'full_desc'   => 'پیش از هرگونه دکلره و رنگساژ، تست کشسانی تار مو و بررسی پایه رنگ انجام می‌شود تا با استفاده از اولاپلکس و مواد فاقد آمونیاک، درخشش و سلامت مو در بالاترین سطح حفظ گردد.',
			'price'       => 'از ۶٬۸۰۰٬۰۰۰ تومان',
			'price_range' => '۶٬۸۰۰٬۰۰۰ تا ۱۳٬۵۰۰٬۰۰۰ تومان',
			'specialist'  => 'ملیکا امیری',
			'highlights'  => "آنالیز تار مو و تست سلامت قبل از شروع\nاستفاده از پلکس‌های محافظ اورجینال\nترکیب رنگ اختصاصی متناسب با تناژ پوست\nرشد محو و بدون مرز ریشه",
			'btn_text'    => 'رزرو نوبت',
			'img'         => ff_asset_image( 'service_hair_coloring.jpg' ),
		),
		array(
			'title'       => 'فیشیال بالینی و جوانسازی پوست',
			'meta'        => '۰۳ · پوست و فیشیال · ۷۵ تا ۱۰۰ دقیقه',
			'desc'        => 'پروتکل‌های پاکسازی عمقی، هیدرودرمی، اکسیژن‌تراپی و لیفت عضلانی صورت با سرم‌های درمانی.',
			'full_desc'   => 'درمان تخصصی پوست با دستگاه‌های کلینیکی استاندارد و سرم‌های هیالورونیک اسید، مناسب برای آبرسانی عمیق، رفع کدری، بستن منافذ و آماده‌سازی کامل پوست پیش از مراسم.',
			'price'       => 'از ۲٬۹۰۰٬۰۰۰ تومان',
			'price_range' => '۲٬۹۰۰٬۰۰۰ تا ۴٬۸۰۰٬۰۰۰ تومان',
			'specialist'  => 'دکتر سارا نادری',
			'highlights'  => "پاکسازی اولتراسونیک بدون التهاب\nاکسیژن‌تراپی و ماساژ لیفتینگ صورت\nتنظیم روتین مراقبت در منزل",
			'btn_text'    => 'رزرو نوبت',
			'img'         => ff_asset_image( 'service_skincare_facial.jpg' ),
		),
		array(
			'title'       => 'پروتئین‌تراپی و کراتین احیایی مو',
			'meta'        => '۰۴ · احیای مو · ۱۵۰ تا ۲۱۰ دقیقه',
			'desc'        => 'بازسازی ساقه موهای خشک و آسیب‌دیده با کوکتل‌های آمینواسید و پروتئین بدون فرمالدئید.',
			'full_desc'   => 'پروتکل احیا و صافی طبیعی برای بازگرداندن لطافت، ابریشمی‌شدن و کنترل وزی موها در محیطی دارای تهویه استاندارد و متریال ۱۰۰٪ بدون گاز و فرمالدئید.',
			'price'       => 'از ۵٬۴۰۰٬۰۰۰ تومان',
			'price_range' => '۵٬۴۰۰٬۰۰۰ تا ۱۰٬۲۰۰٬۰۰۰ تومان',
			'specialist'  => 'ملیکا امیری',
			'highlights'  => "مواد ۱۰۰٪ فاقد فرمالدئید\nتغذیه عمقی کوتیکول مو\nماندگاری ۶ تا ۸ ماهه با شامپو بدون سولفات",
			'btn_text'    => 'رزرو نوبت',
			'img'         => ff_asset_image( 'product_luxury_elixir.jpg' ),
		),
		array(
			'title'       => 'مانیکور روسی و طراحی ظریف ناخن',
			'meta'        => '۰۵ · ناخن و زیبایی · ۷۰ تا ۹۰ دقیقه',
			'desc'        => 'اجرای دقیق مانیکور کمبی، لمینت ناخن طبیعی و طراحی مینیمال با ابزارهای استریل‌شده اتوکلاو.',
			'full_desc'   => 'تمرکز دپارتمان ناخن بر ظرافت کوتیکول‌گیری، استحکام‌سازی ناخن طبیعی بدون ضخامت غیرطبیعی و رعایت سخت‌گیرانه پروتکل استریل پزشکی در پک‌های یک‌بارمصرف شخصی است.',
			'price'       => 'از ۱٬۴۵۰٬۰۰۰ تومان',
			'price_range' => '۱٬۴۵۰٬۰۰۰ تا ۲٬۶۰۰٬۰۰۰ تومان',
			'specialist'  => 'نگار کریمی',
			'highlights'  => "پک ابزار استریل‌شده اتوکلاو کلاس B\nمواد ژل و لمینت ضدحساسیت\nطراحی فرنچ و مینیمال آتلیه‌ای",
			'btn_text'    => 'رزرو نوبت',
			'img'         => ff_asset_image( 'hero_salon_atelier.jpg' ),
		),
		array(
			'title'       => 'لیفت و لمینت تخصصی مژه و ابرو',
			'meta'        => '۰۶ · مژه و ابرو · ۶۰ دقیقه',
			'desc'        => 'حالت‌دهی طبیعی، تقویت و تغذیه کراتینی مژه‌ها و ابروها با ماندگاری ۶ تا ۸ هفته‌ای.',
			'full_desc'   => 'بدون نیاز به کاشت مصنوعی، با فرم‌دهی اصولی و تغذیه با سرم کراتین مایع، جلوه‌ای باز، مرتب و جوان به چشم‌ها و ابروها ببخشید.',
			'price'       => 'از ۱٬۶۵۰٬۰۰۰ تومان',
			'price_range' => '۱٬۶۵۰٬۰۰۰ تا ۲٬۵۰۰٬۰۰۰ تومان',
			'specialist'  => 'سمانه بهرامی',
			'highlights'  => "مواد بوتاکس و کراتین مژه ایتالیایی\nعدم ریزش و تقویت رشد تار ابرو\nجلوه طبیعی و بدون چسبندگی",
			'btn_text'    => 'رزرو نوبت',
			'img'         => ff_asset_image( 'founder_atelier_portrait.jpg' ),
		),
	);
}

/**
 * Default Starter Portfolio Data (Demo-Aware)
 */
function ff_get_default_portfolio_data( $demo = null ) {
	$demo = $demo ?: ( function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty' );
	if ( 'pharmacy' === $demo && function_exists( 'ff_get_pharmacy_portfolio_data' ) ) {
		return ff_get_pharmacy_portfolio_data();
	}
	if ( 'digital' === $demo && function_exists( 'ff_get_digital_portfolio_data' ) ) {
		return ff_get_digital_portfolio_data();
	}

	return array(
		array(
			'title'     => 'پروژه میکاپ و شینیون کلاسیک عروس — الهیه',
			'meta'      => 'آتنا رستگار · میکاپ عروس',
			'duration'  => '۱۶۵ دقیقه',
			'desc'      => 'طراحی میکاپ لایت با پوست ابریشمی، کانتورینگ ظریف و شینیون اروپایی برای عروس پاییزی.',
			'outcome'   => 'ماندگاری ۱۶ ساعته در عکس‌های کلوزآپ',
			'challenge' => 'پوست مختلط با کم‌آبی خفیف در ناحیه گونه و حساسیت چشمی نسبت به مژه‌های سنگین.',
			'technique' => 'آبرسانی دو مرحله‌ای پیش از میکاپ، استفاده از کرم‌پودر سرمی سبک و مژه‌گذاری تار به تار با چسب ضدحساسیت.',
			'quote'     => 'در تمام طول شب حس می‌کردم پوست خودم است؛ سبک، درخشان و دقیقاً همان‌طور که می‌خواستم.',
			'img'       => ff_asset_image( 'service_bridal_makeup.jpg' ),
		),
		array(
			'title'     => 'بالیاژ کاراملی گرم و احیای همزمان پلکس',
			'meta'      => 'ملیکا امیری · رنگ و بالیاژ',
			'duration'  => '۲۴۰ دقیقه',
			'desc'      => 'اصلاح تناژ دکلره قبلی و خلق طیف یکدست کاراملی-عسلی با تقویت پیوندهای تار مو.',
			'outcome'   => 'افزایش ۶۵٪ درخشش و رشد بدون مرز ریشه',
			'challenge' => 'وجود سابقه رنگ تیره و خشکی ساقه در ۱۰ سانتی‌متر انتهایی مو.',
			'technique' => 'تکنیک AirTouch ترکیبی همراه با کراتین‌پلکس شماره ۱ و ۲ و رنگساژ فاقد آمونیاک.',
			'quote'     => 'موهایم بعد از رنگ حتی نرم‌تر و سالم‌تر از قبل شدند و نیازی به ریشه‌گیری ماهانه ندارم.',
			'img'       => ff_asset_image( 'service_hair_coloring.jpg' ),
		),
		array(
			'title'     => 'پروتکل ۴ جلسه‌ای فیشیال شفاف‌سازی پوست عروس',
			'meta'      => 'دکتر سارا نادری · مراقبت پوست',
			'duration'  => '۴ جلسه ۸۰ دقیقه‌ای',
			'desc'      => 'برنامه ۱ ماهه احیای سد دفاعی پوست و روشن‌سازی ملایم پیش از روز مراسم.',
			'outcome'   => 'شفافیت چشمگیر پوست و ماندگاری میکاپ',
			'challenge' => 'کدری پوست، جای جوش سطحی و التهاب ناشی از لایه‌بردارهای خانگی نامناسب.',
			'technique' => 'هیدرودرمی کنترل‌شده، ال‌ای‌دی تراپی ضدالتهاب و کوکتل آبرسان هیالورونیک.',
			'quote'     => 'از جلسه دوم به بعد دیگر حتی برای بیرون رفتن نیازی به کانسیلر نداشتم.',
			'img'       => ff_asset_image( 'service_skincare_facial.jpg' ),
		),
		array(
			'title'     => 'احیای ابریشمی و لمینت ناخن طبیعی مینیمال',
			'meta'      => 'نگار کریمی و سمانه بهرامی · طراحی و استایل',
			'duration'  => '۱۲۰ دقیقه',
			'desc'      => 'ست کامل آماده‌سازی استایل روزانه شامل لمینت ناخن نود صدفی و لیفت کراتینی ابرو و مژه.',
			'outcome'   => 'ماندگاری ۴ هفته‌ای و جلوه کاملاً طبیعی',
			'challenge' => 'شکنندگی صفحه ناخن و افتادگی مژه‌های طبیعی.',
			'technique' => 'رابر بیس تقویت‌کننده ظریف با فرنچ میکرو و لیفت بوتاکس مژه ایتالیایی.',
			'quote'     => 'ظرافت مانیکور روسی و طبیعی‌بودن لیفت مژه‌ها فوق‌العاده حرفه‌ای بود.',
			'img'       => ff_asset_image( 'founder_atelier_portrait.jpg' ),
		),
	);
}

/**
 * Extract Live Service Titles from Elementor Homepage / Services Page (with Graceful Default Fallback)
 */
function ff_get_available_service_titles() {
	$titles   = array();
	$page_ids = array();

	$front_id = (int) get_option( 'page_on_front' );
	if ( $front_id ) {
		$page_ids[] = $front_id;
	}
	$srv_page = get_page_by_path( 'services', OBJECT, 'page' );
	if ( $srv_page ) {
		$page_ids[] = (int) $srv_page->ID;
	}

	foreach ( array_unique( $page_ids ) as $pid ) {
		$raw = get_post_meta( $pid, '_elementor_data', true );
		if ( ! $raw || ! is_string( $raw ) ) {
			continue;
		}
		$elements = json_decode( $raw, true );
		if ( ! is_array( $elements ) ) {
			continue;
		}
		$walker = function ( $nodes ) use ( &$walker, &$titles ) {
			foreach ( $nodes as $node ) {
				if ( isset( $node['widgetType'] ) && 'ff_services_grid' === $node['widgetType'] && ! empty( $node['settings']['fallback_services'] ) && is_array( $node['settings']['fallback_services'] ) ) {
					foreach ( $node['settings']['fallback_services'] as $item ) {
						if ( ! empty( $item['title'] ) ) {
							$titles[] = trim( (string) $item['title'] );
						}
					}
				}
				if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) ) {
					$walker( $node['elements'] );
				}
			}
		};
		$walker( $elements );
		if ( ! empty( $titles ) ) {
			break;
		}
	}

	if ( empty( $titles ) ) {
		foreach ( ff_get_default_services_data() as $srv ) {
			$titles[] = $srv['title'];
		}
	}

	return array_values( array_unique( array_filter( $titles ) ) );
}

/**
 * Fallback Primary Menu when Admin Menu is Not Yet Assigned
 */
function ff_fallback_primary_menu() {
	$about_page   = get_page_by_path( 'about' );
	$contact_page = get_page_by_path( 'contact' );
	$demo         = function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty';
	$is_digital   = ( 'digital' === $demo );
	$is_pharmacy  = ( 'pharmacy' === $demo );

	echo '<ul class="ff-nav-list">';
	if ( ( $is_digital || $is_pharmacy ) && class_exists( 'WooCommerce' ) ) {
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . ( $is_pharmacy ? 'داروخانه آنلاین' : 'فروشگاه دیجیتال' ) . '</a></li>';
	}
	$srv_label = $is_pharmacy ? 'خدمات داروسازی' : ( $is_digital ? 'خدمات فنی' : 'خدمات' );
	echo '<li><a href="' . esc_url( ff_get_page_url_by_slug( 'services', '/services/' ) ) . '">' . esc_html( $srv_label ) . '</a></li>';
	if ( ! $is_digital && ! $is_pharmacy && class_exists( 'WooCommerce' ) ) {
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">فروشگاه</a></li>';
	}
	$prt_label = $is_pharmacy ? 'پروتکل‌های درمان' : ( $is_digital ? 'پروژه‌ها' : 'نمونه‌کارها' );
	$jrn_label = $is_pharmacy ? 'دانشنامه سلامت' : ( $is_digital ? 'مجله فناوری' : 'مجله زیبایی' );
	echo '<li><a href="' . esc_url( ff_get_page_url_by_slug( 'portfolio', '/portfolio/' ) ) . '">' . esc_html( $prt_label ) . '</a></li>';
	echo '<li><a href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/?post_type=post' ) ) . '">' . esc_html( $jrn_label ) . '</a></li>';
	if ( $about_page ) {
		echo '<li><a href="' . esc_url( get_permalink( $about_page ) ) . '">درباره ما</a></li>';
	}
	if ( $contact_page ) {
		echo '<li><a href="' . esc_url( get_permalink( $contact_page ) ) . '">تماس با ما</a></li>';
	}
	echo '</ul>';
}

/**
 * Include Modular Features
 */
require_once FF_THEME_DIR . '/inc/demo-data-digital.php';
require_once FF_THEME_DIR . '/inc/demo-data-pharmacy.php';
require_once FF_THEME_DIR . '/inc/post-types.php';
require_once FF_THEME_DIR . '/inc/customizer.php';
require_once FF_THEME_DIR . '/inc/ajax-handlers.php';
require_once FF_THEME_DIR . '/inc/header-footer-builder.php';
require_once FF_THEME_DIR . '/inc/elementor.php';
require_once FF_THEME_DIR . '/inc/theme-setup-pages.php';
require_once FF_THEME_DIR . '/inc/elementor-starter-data.php';
require_once FF_THEME_DIR . '/inc/demo-importer.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once FF_THEME_DIR . '/inc/woocommerce.php';
}

/**
 * Flush Rewrite Rules & Create Starter Pages / Elementor Layouts on Theme Activation
 */
function ff_atelier_activate() {
	ff_register_custom_post_types();
	ff_register_theme_part_cpt();
	ff_atelier_create_starter_pages( false, ff_get_active_demo() );
	ff_ensure_elementor_cpt_support();
	ff_atelier_seed_elementor_defaults( false, ff_get_active_demo() );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ff_atelier_activate' );

