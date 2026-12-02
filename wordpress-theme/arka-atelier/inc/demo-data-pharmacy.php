<?php
/**
 * 3rd Demo Dataset & Clinical Pharmacy Elementor Layouts
 * «داروخانه آنلاین و کلینیکی آرکا» (Swiss Clinical Botanical Emerald)
 *
 * Completely distinct visual identity, metrics, WooCommerce catalog,
 * stories, clinical pharmacy services, and architectural section flow.
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pharmacy Services Data (6 Clinical & Tele-Pharmacy Services)
 */
function ff_get_pharmacy_services_data() {
	return array(
		array(
			'title'       => 'پایش کامل تداخلات دارویی و تنظیم زمان‌بندی مصرف',
			'meta'        => '۰۱ · مشاوره دارویی · ۳۰ دقیقه',
			'desc'        => 'بررسی علمی نسخه‌های چنددارویی، حذف تداخل جذب میان مکمل‌ها و تدوین جدول ساعتی مصرف دارو.',
			'full_desc'   => 'در بیماران دارای بیش از سه قلم دارو یا مکمل، تداخل‌های جذبی می‌تواند اثربخشی درمان را تا ۵۰٪ کاهش دهد. دکتر داروساز بالینی داروخانه آرکا جدول اختصاصی مصرف ۲۴ ساعته برای شما تدوین می‌کند.',
			'price'       => 'از ۴۵۰٬۰۰۰ تومان',
			'price_range' => '۴۵۰٬۰۰۰ تا ۹۵۰٬۰۰۰ تومان',
			'specialist'  => 'دکتر سحر فرهادی',
			'highlights'  => "ارزیابی جامع داروهای نسخه‌ای، OTC و مکمل‌های گیاهی\nارائه جدول زمان‌بندی صبح، ظهر و شب\nکنترل تداخل در دوران بارداری، شیردهی و بیماران قلبی\nپیگیری رایگان مجدد پس از ۱۴ روز از شروع مصرف",
			'btn_text'    => 'مشاوره داروساز',
			'img'         => ff_asset_image( 'pharmacy-pharmacist-consult.jpg' ),
		),
		array(
			'title'       => 'آنالیز نوع پوست و طراحی روتین درموکازمتیک دارویی',
			'meta'        => '۰۲ · درموکازمتیک · ۴۰ دقیقه',
			'desc'        => 'انتخاب دقیق پاک‌کننده، سرم نیاسینامید/ویتامین C، رتینوئید و ضدآفتاب مطابق با سد دفاعی پوست.',
			'full_desc'   => 'پس از اسکن دیجیتال رطوبت و سبوم پوست، پروتکل ۴ مرحله‌ای صبح و شب با دوز ایمن مواد فعال بدون تحریک پوستی تنظیم می‌شود.',
			'price'       => 'از ۶۵۰٬۰۰۰ تومان',
			'price_range' => '۶۵۰٬۰۰۰ تا ۱٬۴۰۰٬۰۰۰ تومان',
			'specialist'  => 'دکتر پارسا کیانی',
			'highlights'  => "سنجش میزان چربی، هیدراتاسیون و حساسیت سد پوستی\nتنظیم غلظت ایمن ویتامین C، آزلائیک اسید و نیاسینامید\nپیشگیری از خشکی و پوسته‌ریزی در شروع درمان ضدلک\nتضمین اصالت تمامی برندهای درموکازمتیک",
			'btn_text'    => 'مشاوره داروساز',
			'img'         => ff_asset_image( 'pharmacy-serum-vitamin.jpg' ),
		),
		array(
			'title'       => 'ساخت داروهای ترکیبی و کرم‌های دست‌ساز درماتولوژی',
			'meta'        => '۰۳ · آزمایشگاه ترکیبی · ۴۵ دقیقه',
			'desc'        => 'تولید دقیق فرمولاسیون‌های دست‌ساز پزشکان متخصص پوست با ترازو و هموژنایزر آزمایشگاهی.',
			'full_desc'   => 'ساخت کرم‌ها و محلول‌های ترکیبی ریزش مو و کرم‌های روشن‌کننده بدون هیدروکینون پرعارضه با پایدارکننده‌های استاندارد و تاریخ مصرف دقیق آزمایشگاهی.',
			'price'       => 'از ۷۸۰٬۰۰۰ تومان',
			'price_range' => '۷۸۰٬۰۰۰ تا ۲٬۲۰۰٬۰۰۰ تومان',
			'specialist'  => 'دکتر مینا شریعتی',
			'highlights'  => "استفاده انحصاری از مواد موثره دارویی USP و EP اروپایی\nبسته‌بندی در ظروف ایرلس ضدنور با لیبل ترکیبات\nکنترل دقیق pH نهایی برای جلوگیری از سوزش\nساخت بر اساس نسخه اختصاصی متخصص پوست",
			'btn_text'    => 'مشاوره داروساز',
			'img'         => ff_asset_image( 'pharmacy-dermocosmetic-sunscreen.jpg' ),
		),
		array(
			'title'       => 'تحلیل کمبودهای آزمایش خون و پروتکل مکمل‌درمانی',
			'meta'        => '۰۴ · تغذیه و مکمل · ۳۵ دقیقه',
			'desc'        => 'تعیین دوز دقیق ویتامین D3، آهن بیس‌گلیسینات، B12، زینک و امگا ۳ بر اساس برگه آزمایش.',
			'full_desc'   => 'انتخاب فرم‌های کلاته و زیستی‌دسترس متناسب با سطح فریتین و آزمایش خون شما تا بدون عارضه گوارشی کمبودهای تغذیه‌ای جبران شوند.',
			'price'       => 'از ۵۵۰٬۰۰۰ تومان',
			'price_range' => '۵۵۰٬۰۰۰ تا ۱٬۳۵۰٬۰۰۰ تومان',
			'specialist'  => 'دکتر سحر فرهادی',
			'highlights'  => "بررسی شاخص‌های فریتین، TSH، ویتامین D و B12\nجایگزینی نمک‌های پربازده بدون یبوست گوارشی\nتنظیم دوره جبرانی و دوز نگهداری روزانه\nبرنامه اختصاصی بانوان و ورزشکاران",
			'btn_text'    => 'مشاوره داروساز',
			'img'         => ff_asset_image( 'pharmacy-supplements-jar.jpg' ),
		),
		array(
			'title'       => 'تامین و ارسال زنجیره سرد یخچالی (۲ تا ۸ درجه)',
			'meta'        => '۰۵ · ارسال یخچالی · تحویل زیر ۱۲۰ دقیقه',
			'desc'        => 'تحویل اکسپرس داروهای یخچالی، قلم‌های انسولین، پروبیوتیک‌ها و واکسن‌ها با باکس عایق کالیبره.',
			'full_desc'   => 'ناوگان ارسال سرد داروخانه آرکا مجهز به باکس‌های ایزوترم چندلایه و دیتالاگر دماست تا اقلام حساس در دمای ۲ تا ۸ درجه به منزل شما برسند.',
			'price'       => 'از ۱۸۰٬۰۰۰ تومان',
			'price_range' => '۱۸۰٬۰۰۰ تا ۴۸۰٬۰۰۰ تومان',
			'specialist'  => 'واحد کنترل کیفیت داروخانه آرکا',
			'highlights'  => "بسته‌بندی در باکس ایزوترم با آیس‌پک استاندارد\nنشانگر دمایی تغییررنگ‌پذیر در لحظه تحویل\nآموزش کامل نگهداری یخچالی در منزل\nاعزام فوری در تمام مناطق ۲۲ گانه تهران",
			'btn_text'    => 'مشاوره داروساز',
			'img'         => ff_asset_image( 'pharmacy-hero-interior.jpg' ),
		),
		array(
			'title'       => 'تنظیم، کالیبراسیون و آموزش تجهیزات پزشکی خانگی',
			'meta'        => '۰۶ · تجهیزات پزشکی · ۲۵ دقیقه',
			'desc'        => 'تست دقت فشارسنج بازویی، دستگاه تست قند خون، تب‌سنج مادون قرمز و نبولایزر در کلینیک آرکا.',
			'full_desc'   => 'مقایسه عددی فشارسنج خانگی شما با مانومتر مرجع بیمارستانی، بررسی نشتی کاف و آموزش اصول صحیح ثبت میانگین فشار خون.',
			'price'       => 'از ۳۹۰٬۰۰۰ تومان',
			'price_range' => '۳۹۰٬۰۰۰ تا ۸۹۰٬۰۰۰ تومان',
			'specialist'  => 'مهندس آرش مرادی',
			'highlights'  => "کالیبراسیون هم‌زمان با مانومتر مرجع بیمارستانی\nتست سلامت باتری، شیلنگ سیلیکونی و چسب کاف\nآموزش عملی بیمار و همراه برای ثبت صحیح اعداد\nتامین نوار گلوکومتر، کاف XL و فیلتر نبولایزر",
			'btn_text'    => 'مشاوره داروساز',
			'img'         => ff_asset_image( 'pharmacy-blood-pressure-device.jpg' ),
		),
	);
}

/**
 * Pharmacy Documented Clinical Cases Data (4 Protocols)
 */
function ff_get_pharmacy_portfolio_data() {
	return array(
		array(
			'title'     => 'پروتکل ۸ هفته‌ای کنترل ملاسما و بازسازی سد دفاعی پوست',
			'meta'      => 'دکتر پارسا کیانی · روتین درموکازمتیک',
			'duration'  => '۸ هفته پایش داروساز',
			'desc'      => 'تغییر روتین تحریک‌کننده حاوی اسیدهای قوی به ترکیب متعادل نیاسینامید، ویتامین C پایدار و ضدآفتاب فیزیکی سرامیددار.',
			'outcome'   => 'کاهش ۶۸٪ شدت لک و رفع کامل التهاب در هفته هشتم',
			'challenge' => 'پوسته‌ریزی، قرمزی و برگشت سریع لک‌های گونه به‌دلیل مصرف خودسرانه کرم‌های لایه‌بردار بدون ترمیم‌کننده.',
			'technique' => 'تعلیق کامل لایه‌بردارها به مدت ۲ هفته با کرم سرامید B5 و سپس افزودن پلکانی ویتامین C ۱۵٪ در صبح و آزلائیک اسید شبانه.',
			'quote'     => 'فکر می‌کردم لک‌های صورتم فقط با کرم‌های خیلی قوی می‌روند، اما با روتین دقیق دکتر کیانی پوستم آرام و یکدست شد.',
			'img'       => ff_asset_image( 'pharmacy-serum-vitamin.jpg' ),
		),
		array(
			'title'     => 'اصلاح فریتین پایین، خستگی مزمن و کمبود ویتامین D در ۱۰ هفته',
			'meta'      => 'دکتر سحر فرهادی · کمبود ریزمغذی',
			'duration'  => '۱۰ هفته مصرف هدفمند',
			'desc'      => 'بررسی آزمایش خون، حذف تداخل کلسیم و چای با قرص آهن و جایگزینی با آهن بیس‌گلیسینات + امگا ۳ و منیزیم.',
			'outcome'   => 'رشد فریتین از ۱۱ به ۴۸ ng/mL و بهبود کیفیت خواب',
			'challenge' => 'عدم افزایش سطح فریتین پس از ۶ ماه مصرف قرص‌های معمولی و بروز دل‌درد شدید گوارشی.',
			'technique' => 'تغییر زمان مصرف مکمل به میان‌وعده همراه با ۱۰۰mg ویتامین C و استفاده از فرم کلاته فاقد تحریک معده.',
			'quote'     => 'فقط تغییر زمان مصرف و نوع مکمل توسط داروساز کافی بود تا بدون هیچ معده‌دردی آزمایش بعدیم کاملاً نرمال شود.',
			'img'       => ff_asset_image( 'pharmacy-supplements-jar.jpg' ),
		),
		array(
			'title'     => 'تنظیم پایش فشار خون خانگی و تداخل‌زدایی ۵ داروی سالمندان',
			'meta'      => 'دکتر فرهادی و مهندس مرادی · سالمندان و قلب',
			'duration'  => '۴ هفته کنترل مستمر',
			'desc'      => 'کالیبراسیون دستگاه فشارسنج منزل، تعویض کاف نامناسب به سایز بزرگ و اصلاح تداخل داروی فشار و تیروئید.',
			'outcome'   => 'حذف نوسان کاذب + ثبات فشار سیستولیک در محدوده هدف',
			'challenge' => 'نوسان ظاهری اعداد فشارسنج قدیمی و تداخل مصرف قرص لووتیروکسین صبحگاهی با مولتی‌ویتامین دارای آهن.',
			'technique' => 'ثبت دفترچه دیجیتال ۷ روزه، تطابق سنسور با مانومتر مرجع و تفکیک ۴ ساعته مصرف داروهای تداخلی.',
			'quote'     => 'آموزش عملی بستن کاف و جدول ساعتی داروها آرامش خیلی بزرگی برای مراقبت از پدرم به خانه آورد.',
			'img'       => ff_asset_image( 'pharmacy-blood-pressure-device.jpg' ),
		),
		array(
			'title'     => 'مراقبت دارویی تخصصی و ترمیم سد پوستی پس از لیزر فرکشنال',
			'meta'      => 'دکتر مینا شریعتی · روتین درموکازمتیک',
			'duration'  => '۲۱ روز نقاهت کنترل‌شده',
			'desc'      => 'پکیج استریل پانسمان، کرم سرامید B5 بدون اسانس و ضدآفتاب فیزیکی ایمن جهت پیشگیری از لک التهابی پس از لیزر.',
			'outcome'   => 'ترمیم کامل اپیدرم در ۶ روز بدون لک التهابی',
			'challenge' => 'نگرانی از تیره شدن پوست (PIH) و سوزش شدید هنگام شست‌وشوی صورت پس از جلسه لیزر درمانی.',
			'technique' => 'استفاده از شوینده غیرصابونی pH ۵.۵، کرم بازسازی‌کننده سرامید هر ۴ ساعت و تمدید منظم ضدآفتاب مینرال.',
			'quote'     => 'برخلاف تجربه قبلی‌ام، این بار اصلاً التهاب طولانی و تیرگی بعد از لیزر نداشتم.',
			'img'       => ff_asset_image( 'pharmacy-dermocosmetic-sunscreen.jpg' ),
		),
	);
}

/**
 * Pharmacy Theme Defaults Array (Matched to ff_get_demo_theme_defaults signature)
 */
function ff_get_pharmacy_theme_defaults() {
	return array(
		'demo'               => 'pharmacy',
		'brand_name'         => 'داروخانه آرکا',
		'tagline'            => 'داروخانه آنلاین، درموکازمتیک و مرکز مشاوره داروسازی بالینی آرکا',
		'cta_text'           => 'مشاوره داروساز',
		'address'            => 'تهران، بلوار نلسون ماندلا (جردن)، نبش کوچه آرش، پلاک ۱۲۸، داروخانه شبانه‌روزی آرکا',
		'phone'              => '۰۲۱-۲۶۲۰۹۴۰۰',
		'mobile'             => '۰۹۱۲-۸۴۶۲۱۰۰',
		'email'              => 'care@arkapharmacy.ir',
		'hours'              => 'شبانه‌روزی (۲۴ ساعته در تمام روزهای هفته) · پاسخگویی آنلاین دکتر داروساز',
		'insta'              => '@arka.clinical.pharmacy',
		'footer_bio'         => 'مرکز جامع داروخانه آنلاین، درموکازمتیک و مشاوره داروسازی بالینی آرکا با مجوز رسمی سازمان غذا و دارو، ارسال زنجیره سرد ۲ ساعته و استعلام اصالت TTAC.',
		'copyright'          => '© ۱۴۰۵ داروخانه آنلاین و کلینیکی آرکا. دارای مجوز رسمی سازمان غذا و دارو.',
		'shipping_threshold' => 2500000,
		'hero_kicker'        => 'داروخانه شبانه‌روزی و مرکز درموکازمتیک آرکا · تاییدیه TTAC',
		'hero_title'         => 'سلامت و مراقبت دارویی، با نظارت مستقیم دکتر داروساز',
		'hero_subtitle'      => 'از تامین فرآورده‌های تخصصی پوست و مو و مکمل‌های تغذیه‌ای تا ساخت داروهای ترکیبی و ارسال زنجیره سرد دو ساعته در تهران با کد اصالت سامانه تی‌تک.',
		'hero_btn_pri'       => 'مشاوره رایگان با داروساز',
		'hero_btn_sec'       => 'ورود به داروخانه آنلاین',
		'hero_trust'         => array( 'کد اصالت سازمان غذا و دارو (TTAC)', 'ارسال یخچالی و زنجیره سرد ۲ ساعته', 'پاسخگویی شبانه‌روزی دکتر داروساز' ),
		'hero_img'           => 'pharmacy-hero-interior.jpg',
		'metrics'            => array(
			array( '۲۴ ساعته', 'پاسخگویی و پذیرش نسخه شبانه‌روزی' ),
			array( '۱۸٬۵۰۰+', 'پرونده مشاوره دارویی و روتین پوست' ),
			array( '۱۰۰٪', 'اصالت لیبل سلامت و زنجیره سرد' ),
			array( '۱۲۰ دقیقه', 'تحویل اکسپرس یخچالی در تهران' ),
		),
		'services_kicker'    => 'دپارتمان کلینیکی و مراقبت دارویی',
		'services_title'     => 'خدمات تخصصی داروخانه آرکا با نظارت دکتر داروساز',
		'services_link'      => 'مشاهده همه خدمات داروسازی ←',
		'founder_img'        => 'pharmacy-pharmacist-consult.jpg',
		'founder_kicker'     => 'پروتکل‌های ایمنی و زنجیره سرد آرکا',
		'founder_title'      => 'تفاوت یک داروخانه کلینیکی معتبر در اصالت دارو و دقت مشاوره است',
		'founder_desc'       => 'در داروخانه آرکا هر سفارش پیش از ارسال توسط دکتر داروساز از نظر تداخل احتمالی با داروهای مصرفی، تاریخ انقضا، شرایط دمایی نگهداری و دوز مناسب سن شما کنترل می‌شود.',
		'standards'          => array(
			array( 'کنترل دمای زنجیره سرد ۲ تا ۸ درجه', 'انسولین‌ها، پروبیوتیک‌ها و آمپول‌های تخصصی در باکس‌های عایق با دیتالاگر دما ارسال می‌شوند.' ),
			array( 'پایش رایگان تداخلات دارویی و مکمل', 'بررسی دقیق هم‌مصرفی مکمل‌های آهن، منیزیم، زینک و داروهای تیروئید یا فشار خون پیش از ارسال.' ),
			array( 'استعلام مستقیم بارکد تی‌تک (TTAC)', 'کلیه فرآورده‌های وارداتی و تولید داخل با برچسب اصالت قابل استعلام پیامکی عرضه می‌گردند.' ),
			array( 'ساخت فرمولاسیون ترکیبی درماتولوژی', 'ساخت دقیق کرم‌ها و محلول‌های دست‌ساز پزشکان متخصص پوست با ترازوهای دیجیتال آزمایشگاهی.' ),
		),
		'portfolio_kicker'   => 'پرونده‌ها و پروتکل‌های موفق بالینی',
		'portfolio_title'    => 'نتایج مستند مشاوره‌های درموکازمتیک و مکمل‌درمانی',
		'portfolio_link'     => 'مشاهده همه پرونده‌های درمانی ←',
		'wc_kicker'          => 'داروخانه آنلاین · ارسال اکسپرس',
		'wc_title'           => 'فرآورده‌های منتخب درموکازمتیک، مکمل و تجهیزات پزشکی',
		'journal_kicker'     => 'دانشنامه داروسازی و سلامت مبتنی بر شواهد',
		'journal_title'      => 'مقالات علمی تداخلات دارویی، ویتامین‌ها و مراقبت پوست',
		'faq_kicker'         => 'پاسخ دکتر داروساز به سوالات پرتکرار',
		'faq_title'          => 'پرسش‌های متداول داروخانه آنلاین و ارسال سرد',
		'faqs'               => array(
			array( 'q' => 'آیا تمامی محصولات و مکمل‌های داروخانه آرکا دارای برچسب اصالت تی‌تک (TTAC) هستند؟', 'a' => 'بله. داروخانه شبانه‌روزی آرکا دارای مجوز رسمی از سازمان غذا و دارو است و کلیه مکمل‌ها و محصولات درموکازمتیک با کد ردیابی قابل استعلام TTAC و تاریخ انقضای بلندمدت عرضه می‌شوند.' ),
			array( 'q' => 'ارسال داروهای یخچالی و اقلام حساس در تهران چگونه انجام می‌شود؟', 'a' => 'اقلام حساس به دما در باکس‌های ایزوترم چندلایه به همراه آیس‌پک استاندارد قرار گرفته و توسط ناوگان اختصاصی داروخانه ظرف ۹۰ تا ۱۲۰ دقیقه درب منزل تحویل داده می‌شوند.' ),
			array( 'q' => 'چگونه پیش از خرید با دکتر داروساز مشورت کنم؟', 'a' => 'از طریق دکمه «مشاوره داروساز» در نوار بالا یا فرم مشاوره صفحه، نام داروهای مصرفی یا نیاز پوستی خود را ثبت کنید تا دکتر داروساز به‌صورت رایگان راهنمایی کامل ارائه دهد.' ),
			array( 'q' => 'آیا امکان ارسال تصویر نسخه کرم دست‌ساز پزشک وجود دارد؟', 'a' => 'بله، نسخه‌های ترکیبی متخصصان پوست پس از بررسی فرمولاسیون توسط دکتر مینا شریعتی در آزمایشگاه داروخانه با ترازوی دیجیتال ساخته و با لیبل ترکیبات ارسال می‌شوند.' ),
		),
		'cta_kicker'         => 'میز مشاوره ۲۴ ساعته داروسازی آرکا',
		'cta_title'          => 'پیش از خرید مکمل یا تنظیم روتین پوست، با دکتر داروساز مشورت کنید',
		'cta_desc'           => 'داروهای مصرفی، نتیجه آزمایش یا نوع پوست خود را ثبت کنید تا دکتر داروساز برنامه دقیق تداخل‌زدایی، زمان‌بندی مصرف و فرآورده مناسب را برایتان ارسال کند.',
		'cta_btn_pri'        => 'درخواست مشاوره داروساز',
		'cta_btn_sec'        => 'ورود به داروخانه آنلاین',
		'about_kicker'       => 'درباره داروخانه شبانه‌روزی و کلینیکی آرکا',
		'about_title'        => 'پیوند دانش داروسازی بالینی با تجربه مدرن داروخانه آنلاین',
		'about_desc'         => 'داروخانه شبانه‌روزی آرکا با هدف ارتقای دسترسی بیماران و خانواده‌ها به فرآورده‌های اصیل دارویی، مکمل‌های تاییدشده و محصولات درموکازمتیک زیر نظر دکترهای داروساز مقیم تاسیس شده است.',
		'team_heading'       => 'متخصصان داروسازی بالینی، پوست و تجهیزات آرکا',
		'team'               => array(
			array( 'name' => 'دکتر سحر فرهادی', 'exp' => '۱۱ سال سابقه', 'role' => 'دکترای تخصصی داروسازی بالینی و موسس داروخانه آرکا', 'spec' => 'پایش تداخلات دارویی، تغذیه بالینی و نسخه‌های چنددارویی', 'bio' => 'فارغ‌التحصیل دانشگاه علوم پزشکی تهران با ۱۱ سال سابقه داروسازی بیمارستانی و مدیریت کلینیک مشاوره دارویی.', 'img' => ff_asset_image( 'pharmacy-pharmacist-consult.jpg' ) ),
			array( 'name' => 'دکتر پارسا کیانی', 'exp' => '۸ سال سابقه', 'role' => 'دکترای داروسازی و سرپرست بخش درموکازمتیک', 'spec' => 'تنظیم روتین پوستی، درمان آکنه، ملاسما و فرمولاسیون سرم‌ها', 'bio' => 'پژوهشگر حوزه ترکیبات فعال پوستی و مشاور رسمی تنظیم پروتکل‌های مراقبت پس از لیزر و مزوتراپی.', 'img' => ff_asset_image( 'pharmacy-serum-vitamin.jpg' ) ),
			array( 'name' => 'دکتر مینا شریعتی', 'exp' => '۹ سال سابقه', 'role' => 'داروساز مسئول آزمایشگاه ساخت و کنترل زنجیره سرد', 'spec' => 'داروهای ترکیبی درماتولوژی و عملیات کنترل دمای یخچالی', 'bio' => 'ناظر کیفی تهیه فرمولاسیون‌های دست‌ساز پوست و مو با استانداردهای پایداری آزمایشگاهی.', 'img' => ff_asset_image( 'pharmacy-hero-interior.jpg' ) ),
			array( 'name' => 'مهندس آرش مرادی', 'exp' => '۷ سال سابقه', 'role' => 'کارشناس ارشد تجهیزات پزشکی و کالیبراسیون', 'spec' => 'تست دقت فشارسنج، گلوکومتر و تجهیزات تنفسی خانگی', 'bio' => 'مسئول کنترل سلامت فنی تجهیزات تشخیصی خانگی و آموزش عملی بیماران.', 'img' => ff_asset_image( 'pharmacy-blood-pressure-device.jpg' ) ),
		),
		'contact_title'      => 'ارتباط مستقیم با میز داروساز و پیگیری سفارش‌های داروخانه آرکا',
		'contact_desc'       => 'برای استعلام موجودی داروهای کمیاب، دریافت مشاوره تداخل دارویی یا پیگیری ارسال سرد یخچالی با ما در ارتباط باشید.',
		'contact_subjects'   => array( 'استعلام موجودی دارو و نسخه', 'مشاوره رایگان دکتر داروساز و تداخلات', 'تنظیم روتین پوست و درموکازمتیک', 'پیگیری سفارش ارسال سرد یخچالی', 'کالیبراسیون و گارانتی تجهیزات پزشکی' ),
		'blog_title'         => 'دانشنامه داروسازی بالینی، ویتامین‌ها و مراقبت پوست',
		'blog_desc'          => 'نگارش و بازبینی‌شده توسط هیئت علمی و دکترهای داروساز داروخانه آرکا بدون تبلیغات تجاری.',
		'booking_kicker'     => 'میز مشاوره شبانه‌روزی دکتر داروساز',
		'booking_title'      => 'رزرو مشاوره تخصصی با دکتر داروساز آرکا',
		'booking_desc'       => 'دپارتمان مشاوره و ساعت مناسب را انتخاب کنید؛ دکتر داروساز در بازه انتخابی برای بررسی آزمایش یا نسخه با شما تماس می‌گیرد.',
		'products'           => array(
			array( 'sku' => 'ARKA-PHM-01', 'title' => 'پکیج سرم کلینیکی نیاسینامید ۱۰٪ + زینک و ویتامین C ۱۵٪ آرکا فارما', 'price' => 2150000, 'cat' => 'سرم و درمان تخصصی', 'img' => 'pharmacy-serum-vitamin.jpg', 'short' => 'دوقلوی درمانی استاندارد درماتولوژی با پایداری بالا برای رفع لک‌های جای جوش و تنظیم چربی پوست.', 'desc' => 'ست دوعددی شامل سرم ویتامین C ۱۵٪ برای روتین صبح و سرم نیاسینامید ۱۰٪ + زینک PCA برای کنترل چربی و کوچک کردن ظاهر منافذ در شب.' ),
			array( 'sku' => 'ARKA-PHM-02', 'title' => 'کپسول سافت‌ژل امگا ۳ خالص تریپل استرنج (EPA 600 / DHA 400)', 'price' => 1480000, 'cat' => 'ویتامین و مکمل', 'img' => 'pharmacy-supplements-jar.jpg', 'short' => 'مکمل امگا ۳ تصفیه‌شده مولکولی فاقد جیوه با پوشش انتریک بدون طعم و بوی ماهی.', 'desc' => 'فرآوری‌شده از ماهی‌های آب‌های سرد با تاییدیه خلوص IFOS برای سلامت قلب، مفاصل، تمرکز ذهنی و شفافیت پوست.' ),
			array( 'sku' => 'ARKA-PHM-03', 'title' => 'کرم ضدآفتاب مینرال + ترمیم‌کننده سد دفاعی سرامید (SPF50+ PA++++)', 'price' => 1620000, 'cat' => 'مراقبت پوست و ضدآفتاب', 'img' => 'pharmacy-dermocosmetic-sunscreen.jpg', 'short' => 'ست محافظت روزانه زینک‌اکساید غیرنانو و ترمیم شبانه سد پوست با سرامید ۳+۶ و پانتنول ۵٪.', 'desc' => 'مناسب پوست‌های حساس، دارای روزاسه یا پس از لیزر؛ فاقد الکل، اسانس و پارابن بدون برجای گذاشتن رد سفیدی.' ),
			array( 'sku' => 'ARKA-PHM-04', 'title' => 'فشارسنج دیجیتال بازویی کلینیکی + تب‌سنج غیرتماسی مادون قرمز', 'price' => 4950000, 'cat' => 'تجهیزات پزشکی خانگی', 'img' => 'pharmacy-blood-pressure-device.jpg', 'short' => 'پایش دقیق فشار خون با تاییدیه ESH اروپا، تشخیص آریتمی و تب‌سنج ۱ ثانیه‌ای بدون تماس.', 'desc' => 'دارای کاف استاندارد ۲۲ تا ۴۲ سانتی‌متر، حافظه ۱۲۰ رکورد برای دو کاربر و ۳ سال گارانتی تعویض داروخانه آرکا.' ),
			array( 'sku' => 'ARKA-PHM-05', 'title' => 'مکمل منیزیم بیس‌گلیسینات + ویتامین D3 و K2-MK7 کلاته', 'price' => 1180000, 'cat' => 'ویتامین و مکمل', 'img' => 'pharmacy-supplements-jar.jpg', 'short' => 'جذب گوارشی حداکثری بدون دل‌پیچه؛ فرمول آرام‌بخش عضلانی، بهبود خواب و استحکام استخوان.', 'desc' => 'ترکیب کلاته بیس‌گلیسینات همراه با D3 و K2-MK7 برای رفع اسپاسم عضلانی، خستگی و تنظیم جذب کلسیم.' ),
			array( 'sku' => 'ARKA-PHM-06', 'title' => 'آمپول‌های استریل آبرسان هیالورونیک تریپل‌مولکولر + پپتید (۱۰ عددی)', 'price' => 1890000, 'cat' => 'سرم و درمان تخصصی', 'img' => 'pharmacy-serum-vitamin.jpg', 'short' => 'ویال‌های شیشه‌ای تک‌دوز فاقد نگهدارنده برای احیای فوری رطوبت پوست خشک و دهیدراته.', 'desc' => 'حاوی ۳ وزن مولکولی هیالورونیک اسید همراه با ماتریکسیل پپتید برای هموارسازی خطوط ناشی از کم‌آبی در ۱۰ روز.' ),
		),
		'blog_posts'         => array(
			array( 'title' => 'راهنمای جامع داروساز: کدام ویتامین‌ها و داروها را نباید هم‌زمان خورد؟', 'cat' => 'داروسازی بالینی', 'excerpt' => 'آهن و کلسیم، زینک و مس، تیروئید و قهوه؛ جدول علمی بهترین زمان مصرف مکمل‌ها برای جلوگیری از تداخل و افزایش جذب.' ),
			array( 'title' => 'چگونه سرم ویتامین C، نیاسینامید و ضدآفتاب را بدون آسیب به پوست ترکیب کنیم؟', 'cat' => 'درموکازمتیک', 'excerpt' => 'بررسی علمی لایه‌بندی ایمن سرم‌های فعال برای پوست‌های حساس، جلوگیری از تحریک سد دفاعی و انتخاب ضدآفتاب مینرال.' ),
			array( 'title' => 'زنجیره سرد چیست و چگونه اصالت دارو و مکمل را با سامانه تی‌تک استعلام بگیریم؟', 'cat' => 'ایمنی دارو', 'excerpt' => 'چهار روش سریع تشخیص مکمل اورجینال از نمونه قاچاق و اهمیت نگهداری ۲ تا ۸ درجه‌ای داروهای زیستی و پروبیوتیک.' ),
		),
	);
}

/**
 * Helper: Pharmacy Primary Button Widget (Clinical Botanical Emerald Accent)
 */
function ff_el_btn_pharmacy_primary( $seed, $text, $url = '#booking' ) {
	return ff_el_widget(
		$seed,
		'button',
		array(
			'text'              => $text,
			'link'              => array( 'url' => $url, 'is_external' => '', 'nofollow' => '' ),
			'background_color'  => '#0F766E',
			'button_text_color' => '#FFFFFF',
			'border_border'     => 'solid',
			'border_width'      => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
			'border_color'      => '#0F766E',
			'border_radius'     => array( 'unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true ),
			'text_padding'      => array( 'unit' => 'px', 'top' => '12', 'right' => '22', 'bottom' => '12', 'left' => '22', 'isLinked' => false ),
			'_css_classes'      => 'ff-el-primary-btn',
		)
	);
}

/**
 * Helper: Pharmacy Elementor Repeaters (Services, Portfolio, Stories)
 */
function ff_el_pharmacy_services_repeater() {
	$items = array();
	foreach ( ff_get_pharmacy_services_data() as $i => $d ) {
		$items[] = array(
			'_id'         => ff_el_id( 'phm_srv_' . $i ),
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

function ff_el_pharmacy_portfolio_repeater() {
	$items = array();
	foreach ( ff_get_pharmacy_portfolio_data() as $i => $d ) {
		$items[] = array(
			'_id'       => ff_el_id( 'phm_prt_' . $i ),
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
 * Helper: Pharmacy Hero Campaign Slides Repeater (Used by FF_Elementor_Pharmacy_Hero_Slider_Widget)
 */
function ff_el_pharmacy_hero_slides_repeater() {
	$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$srv_url  = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'services', '/services/' ) : home_url( '/services/' );
	return array(
		array(
			'_id'           => ff_el_id( 'phm_hero_sl_0' ),
			'kicker'        => 'کمپین سلامت فصلی داروخانه آرکا',
			'discount_note' => 'تا ۲۵٪ تخفیف پکیج‌های منتخب',
			'title'         => 'خونه یا محل کار، ایمن در برابر سرماخوردگی بمانید',
			'subtitle'      => 'مکمل‌های تقویت سیستم ایمنی، ویتامین D3، زینک و پروبیوتیک‌های زنجیره سرد با تاییدیه اصالت TTAC.',
			'image'         => array( 'url' => ff_asset_image( 'pharmacy-hero-interior.jpg' ), 'id' => '' ),
			'cta_text'      => 'مشاهده پیشنهادها',
			'cta_url'       => array( 'url' => $shop_url, 'is_external' => '', 'nofollow' => '' ),
			'sec_btn_text'  => 'مشاوره داروساز',
			'sec_btn_url'   => array( 'url' => '#booking', 'is_external' => '', 'nofollow' => '' ),
			'tint'          => 'emerald',
		),
		array(
			'_id'           => ff_el_id( 'phm_hero_sl_1' ),
			'kicker'        => 'دپارتمان تخصصی درموکازمتیک',
			'discount_note' => 'روتین پوست تاییدشده داروساز',
			'title'         => 'سرم‌های ویتامین C، نیاسینامید و ضدآفتاب‌های مینرال فاقد اسانس',
			'subtitle'      => 'فرمولاسیون تخصصی پوست‌های حساس و لک‌دار با تضمین تاریخ انقضای بلندمدت.',
			'image'         => array( 'url' => ff_asset_image( 'pharmacy-serum-vitamin.jpg' ), 'id' => '' ),
			'cta_text'      => 'خرید روتین پوست',
			'cta_url'       => array( 'url' => $shop_url, 'is_external' => '', 'nofollow' => '' ),
			'sec_btn_text'  => 'آنالیز رایگان پوست',
			'sec_btn_url'   => array( 'url' => '#booking', 'is_external' => '', 'nofollow' => '' ),
			'tint'          => 'cyan',
		),
		array(
			'_id'           => ff_el_id( 'phm_hero_sl_2' ),
			'kicker'        => 'تجهیزات خانگی و ارسال سرد ۲ ساعته',
			'discount_note' => 'کالیبراسیون مرجع پیش از ارسال',
			'title'         => 'پایش دقیق فشار خون و تحویل یخچالی دارو در ۱۲۰ دقیقه',
			'subtitle'      => 'فشارسنج‌های بازویی کالیبره‌شده و باکس ایزوترم استاندارد ۲ تا ۸ درجه در تمام مناطق تهران.',
			'image'         => array( 'url' => ff_asset_image( 'pharmacy-blood-pressure-device.jpg' ), 'id' => '' ),
			'cta_text'      => 'جزئیات ارسال سرد',
			'cta_url'       => array( 'url' => $srv_url, 'is_external' => '', 'nofollow' => '' ),
			'sec_btn_text'  => 'خرید تجهیزات پزشکی',
			'sec_btn_url'   => array( 'url' => $shop_url, 'is_external' => '', 'nofollow' => '' ),
			'tint'          => 'amber',
		),
	);
}

/**
 * Pharmacy Interactive Stories Data (6 Full-Bleed Circular Stories)
 */
function ff_get_pharmacy_stories_data() {
	$shop_url     = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$services_url = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'services', '/services/' ) : home_url( '/services/' );

	return array(
		array(
			'short_label' => 'روتین سرم C',
			'title'       => 'نبایدهای ترکیب ویتامین C و نیاسینامید در روتین صبحگاهی',
			'category'    => 'درموکازمتیک بالینی',
			'duration'    => '۴۵ ثانیه',
			'metric'      => 'پایش pH پوست: ۳.۵ تا ۵.۵',
			'caption'     => 'استفاده هم‌زمان سرم ال-اسکوربیک اسید پایدار با ضدآفتاب مینرال اثربخشی آنتی‌اکسیدانی در برابر اشعه UVA را تا ۴ برابر افزایش می‌دهد.',
			'cta_text'    => 'مشاهده سرم ویتامین C و نیاسینامید',
			'cta_url'     => $shop_url,
			'img'         => ff_asset_image( 'pharmacy-serum-vitamin.jpg' ),
		),
		array(
			'short_label' => 'زنجیره سرد',
			'title'       => 'ارسال ایمن پروبیوتیک‌ها و داروهای دمای ۲ تا ۸ درجه',
			'category'    => 'استاندارد داروخانه',
			'duration'    => '۳۰ ثانیه',
			'metric'      => 'دیتالاگر کالیبره ۲ تا ۸°C',
			'caption'     => 'تمام اقلام حساس به حرارت در باکس عایق پلمپ‌شده با ژل‌یخ فاز-تغییر ارسال می‌شوند تا فعالیت زیستی باکتری‌های مفید حفظ گردد.',
			'cta_text'    => 'خدمات پایش نسخه و ارسال سرد',
			'cta_url'     => $services_url,
			'img'         => ff_asset_image( 'pharmacy-hero-interior.jpg' ),
		),
		array(
			'short_label' => 'زمان مکمل‌ها',
			'title'       => 'زمان طلایی مصرف امگا ۳، منیزیم گلیسینات و ویتامین D3',
			'category'    => 'تغذیه بالینی',
			'duration'    => '۵۰ ثانیه',
			'metric'      => 'افزایش ۶۲٪ فراهمی زیستی',
			'caption'     => 'مصرف امگا ۳ و ویتامین D3 همراه وعده ناهار چرب و منیزیم گلیسینات یک ساعت پیش از خواب، عوارض گوارشی را به صفر می‌رساند.',
			'cta_text'    => 'خرید کمپلکس امگا ۳ و منیزیم',
			'cta_url'     => $shop_url,
			'img'         => ff_asset_image( 'pharmacy-supplements-jar.jpg' ),
		),
		array(
			'short_label' => 'ضدآفتاب مینرال',
			'title'       => 'فیلترهای فیزیکی بدون رد سفیدی برای پوست‌های حساس و پس از لیزر',
			'category'    => 'محافظت پوست',
			'duration'    => '۳۸ ثانیه',
			'metric'      => 'SPF50+ · PA++++ با سرامید ۳',
			'caption'     => 'فلوئید زینک‌اکساید غیرنانو به همراه سرامید ۳ و پانتنول التهاب پوست‌های مستعد روزاسه را هم‌زمان تسکین می‌دهد.',
			'cta_text'    => 'مشاهده ضدآفتاب و کرم سرامید',
			'cta_url'     => $shop_url,
			'img'         => ff_asset_image( 'pharmacy-dermocosmetic-sunscreen.jpg' ),
		),
		array(
			'short_label' => 'تست فشارسنج',
			'title'       => 'اصول علمی اندازه‌گیری فشار خون در منزل بدون خطای کاف',
			'category'    => 'تجهیزات خانگی',
			'duration'    => '۴۰ ثانیه',
			'metric'      => 'دقت بالینی ±۳ mmHg',
			'caption'     => '۵ دقیقه استراحت پیش از سنجش، هم‌سطح بودن بازو با قلب و کالیبراسیون سالانه کاف در داروخانه آرکا خطای کاذب را حذف می‌کند.',
			'cta_text'    => 'مشاهده فشارسنج و تب‌سنج کلینیکی',
			'cta_url'     => $shop_url,
			'img'         => ff_asset_image( 'pharmacy-blood-pressure-device.jpg' ),
		),
		array(
			'short_label' => 'میز داروساز',
			'title'       => 'آنالیز رایگان پوست و بررسی تداخل داروهای مصرفی',
			'category'    => 'تله‌فارماسی ۲۴ ساعته',
			'duration'    => '۳۵ ثانیه',
			'metric'      => 'مشاوره رایگان دکتر داروساز',
			'caption'     => 'لیست داروها یا عکس آزمایش خون خود را ارسال کنید تا تداخل‌های پنهان مثل مصرف هم‌زمان کلسیم و آهن پیش از خرید اصلاح شوند.',
			'cta_text'    => 'رزرو گفتگوی مستقیم با داروساز',
			'cta_url'     => $services_url,
			'img'         => ff_asset_image( 'pharmacy-pharmacist-consult.jpg' ),
		),
	);
}

function ff_el_pharmacy_stories_repeater() {
	$items = array();
	foreach ( ff_get_pharmacy_stories_data() as $i => $st ) {
		$items[] = array(
			'_id'         => ff_el_id( 'phm_st_' . $i ),
			'img'         => array( 'url' => $st['img'], 'id' => '' ),
			'short_label' => $st['short_label'],
			'title'       => $st['title'],
			'category'    => $st['category'],
			'duration'    => $st['duration'],
			'metric'      => $st['metric'],
			'caption'     => $st['caption'],
			'cta_text'    => $st['cta_text'],
			'cta_url'     => array( 'url' => $st['cta_url'], 'is_external' => '', 'nofollow' => '' ),
		);
	}
	return $items;
}

/**
 * 1. Pharmacy Header Elementor Layout
 */
function ff_get_pharmacy_header_elements() {
	$d = ff_get_pharmacy_theme_defaults();
	return array(
		ff_el_container(
			'phm_hdr_bar',
			array(
				ff_el_container(
					'phm_hdr_col_logo',
					array(
						ff_el_widget(
							'phm_hdr_logo',
							'ff_site_logo',
							array(
								'logo_type'  => 'text',
								'brand_text' => $d['brand_name'] ?? 'داروخانه آرکا',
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
					'phm_hdr_col_nav',
					array(
						ff_el_widget(
							'phm_hdr_nav',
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
					'phm_hdr_col_actions',
					array(
						ff_el_widget(
							'phm_hdr_actions',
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
							'phm_hdr_cta_btn',
							'button',
							array(
								'text'              => $d['cta_text'] ?? 'مشاوره داروساز',
								'link'              => array( 'url' => '#booking', 'is_external' => '', 'nofollow' => '' ),
								'background_color'  => '#0F766E',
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
 * 2. Pharmacy Footer Elementor Layout
 */
function ff_get_pharmacy_footer_elements() {
	$d = ff_get_pharmacy_theme_defaults();

	$services_url  = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'services', '/services/' ) : home_url( '/services/' );
	$portfolio_url = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'portfolio', '/portfolio/' ) : home_url( '/portfolio/' );
	$about_p       = get_page_by_path( 'about' );
	$contact_p     = get_page_by_path( 'contact' );
	$faq_p         = get_page_by_path( 'faq' );
	$privacy_p     = get_page_by_path( 'privacy-policy' );

	$col2_links = '<ul class="ff-footer-links">'
		. ( class_exists( 'WooCommerce' ) ? '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">داروخانه آنلاین</a></li>' : '' )
		. '<li><a href="' . esc_url( $services_url ) . '">خدمات داروسازی و مشاوره</a></li>'
		. '<li><a href="' . esc_url( $portfolio_url ) . '">پروتکل‌های موفق درمان</a></li>'
		. '</ul>';

	$col3_links = '<ul class="ff-footer-links">'
		. ( $about_p ? '<li><a href="' . esc_url( get_permalink( $about_p ) ) . '">درباره داروخانه آرکا</a></li>' : '' )
		. ( $contact_p ? '<li><a href="' . esc_url( get_permalink( $contact_p ) ) . '">میز داروساز شبانه‌روزی</a></li>' : '' )
		. ( $faq_p ? '<li><a href="' . esc_url( get_permalink( $faq_p ) ) . '">پرسش‌های متداول</a></li>' : '' )
		. ( $privacy_p ? '<li><a href="' . esc_url( get_permalink( $privacy_p ) ) . '">ضوابط داروخانه و TTAC</a></li>' : '' )
		. '</ul>';

	return array(
		ff_el_container(
			'phm_ftr_outer',
			array(
				ff_el_container(
					'phm_ftr_grid',
					array(
						ff_el_container(
							'phm_ftr_c1',
							array(
								ff_el_widget( 'phm_ftr_c1_h', 'heading', array( 'title' => $d['brand_name'], 'header_size' => 'h3' ) ),
								ff_el_widget( 'phm_ftr_c1_p', 'text-editor', array( 'editor' => '<p>' . esc_html( $d['footer_bio'] ) . '</p><p>' . esc_html( $d['address'] ) . '<br>' . esc_html( $d['phone'] ) . '<br>' . esc_html( $d['email'] ) . '</p>' ) ),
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
							'phm_ftr_c2',
							array(
								ff_el_widget( 'phm_ftr_c2_h', 'heading', array( 'title' => 'بخش‌های داروخانه', 'header_size' => 'h4' ) ),
								ff_el_widget( 'phm_ftr_c2_l', 'text-editor', array( 'editor' => $col2_links ) ),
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
							'phm_ftr_c3',
							array(
								ff_el_widget( 'phm_ftr_c3_h', 'heading', array( 'title' => 'اطلاعات و اصالت', 'header_size' => 'h4' ) ),
								ff_el_widget( 'phm_ftr_c3_l', 'text-editor', array( 'editor' => $col3_links ) ),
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
							'phm_ftr_c4',
							array(
								ff_el_widget( 'phm_ftr_c4_h', 'heading', array( 'title' => 'پاسخگویی شبانه‌روزی', 'header_size' => 'h4' ) ),
								ff_el_widget( 'phm_ftr_c4_p', 'text-editor', array( 'editor' => '<p>' . esc_html( $d['hours'] ) . '</p><p dir="ltr" style="text-align:right;">' . esc_html( $d['insta'] ) . '</p>' ) ),
								ff_el_btn_pharmacy_primary( 'phm_ftr_c4_btn', 'درخواست مشاوره داروساز', '#booking' ),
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
				ff_el_widget( 'phm_ftr_div', 'divider', array() ),
				ff_el_widget(
					'phm_ftr_copy',
					'text-editor',
					array(
						'editor' => '<p style="font-size:12px;opacity:0.8;">' . esc_html( $d['copyright'] ) . '</p>',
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
 * 3. Modern E-Commerce Pharmacy Homepage Elementor Layout
 *   - Section 1: Announcement Strip + Command Search & Department Chips + 3-Slide Hero Slider
 *   - Section 2: Interactive Full-Bleed Circular Pharmacy Stories Strip
 *   - Section 3: Clinical Ruby Flash Deals Band with Live Countdown + 4 WooCommerce Product Cards
 *   - Section 4: 4 Photographic Promo Category Cards + Warm Savings Bundle Bar
 *   - Section 5: Category Shelf 1 (Dermocosmetic Spotlight Card + WooCommerce Products Grid) + 6 Mini Department Tiles
 *   - Section 6: Category Shelf 2 (Supplements Emerald Spotlight Card + WooCommerce Products Grid)
 *   - Section 7: Dual Wide Editorial Feature Banners + 6 Clinical Partner Brands Row
 *   - Section 8: Tele-Pharmacy Services + Collapsible Info / FAQ Split + 4 Trust Guarantees Bar
 */
function ff_get_pharmacy_homepage_elements() {
	$d             = ff_get_pharmacy_theme_defaults();
	$services_url  = function_exists( 'ff_get_page_url_by_slug' ) ? ff_get_page_url_by_slug( 'services', '/services/' ) : home_url( '/services/' );
	$shop_url      = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$blog_url      = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/?post_type=post' );
	$search_action = class_exists( 'WooCommerce' ) ? $shop_url : home_url( '/' );

	// 1. Slim Emerald Announcement Strip
	$announcement_html = '<div class="ff-phm-announcement">'
		. '<div class="ff-phm-announcement-inner">'
		. '<span>مشاوره رایگان دکتر داروساز · ارسال اکسپرس زنجیره سرد ۱۲۰ دقیقه‌ای و ارسال رایگان سفارش‌های بالای ۲٬۵۰۰٬۰۰۰ تومان</span>'
		. '<a href="#booking" class="ff-open-booking">گفتگو با دکتر داروساز ←</a>'
		. '</div></div>';

	// 2. Storefront Command Search + Department Chips
	$chip_defs = array(
		array( 'label' => 'ضدآفتاب و پوست', 'q' => 'ضدآفتاب' ),
		array( 'label' => 'سرم نیاسینامید', 'q' => 'سرم' ),
		array( 'label' => 'ویتامین و مکمل', 'q' => 'مکمل' ),
		array( 'label' => 'تجهیزات پزشکی', 'q' => 'فشارسنج' ),
	);
	$chips_html = '';
	foreach ( $chip_defs as $cp ) {
		$c_url       = add_query_arg( array( 's' => $cp['q'], 'post_type' => 'product' ), home_url( '/' ) );
		$chips_html .= '<a href="' . esc_url( $c_url ) . '" class="ff-phm-chip">' . esc_html( $cp['label'] ) . '</a>';
	}
	$chips_html .= '<a href="#booking" class="ff-phm-chip ff-phm-chip-accent ff-open-booking">مشاوره رایگان</a>';

	$search_bar_html = '<div class="ff-phm-searchbar">'
		. '<form role="search" method="get" action="' . esc_url( $search_action ) . '" class="ff-rx-search-form">'
		. '<input type="search" name="s" class="ff-rx-search-input" placeholder="جستجوی نام دارو، سرم نیاسینامید، ضدآفتاب مینرال، امگا ۳ یا فشارسنج..." aria-label="جستجوی داروخانه">'
		. ( class_exists( 'WooCommerce' ) ? '<input type="hidden" name="post_type" value="product">' : '' )
		. '<button type="submit" class="ff-btn ff-btn-primary">جستجو</button>'
		. '</form>'
		. '<div class="ff-phm-chips">' . $chips_html . '</div>'
		. '</div>';

	// 3. 4 Photographic Promo Category Cards
	$promo_cards = array(
		array( 'tag' => 'محافظت UVA / UVB', 'title' => 'ضدآفتاب و روتین روزانه پوست', 'sub' => 'فلوئیدهای مینرال و بدون رد سفیدی', 'img' => ff_asset_image( 'pharmacy-dermocosmetic-sunscreen.jpg' ), 'q' => 'ضدآفتاب' ),
		array( 'tag' => 'پشتیبانی علمی روزانه', 'title' => 'مکمل‌ها و ویتامین‌های تاییدشده', 'sub' => 'امگا ۳، منیزیم کلاته و D3K2', 'img' => ff_asset_image( 'pharmacy-supplements-jar.jpg' ), 'q' => 'مکمل' ),
		array( 'tag' => 'غلظت ایمن دارویی', 'title' => 'سرم‌های درمانی و روشن‌کننده', 'sub' => 'ویتامین C، نیاسینامید و هیالورونیک', 'img' => ff_asset_image( 'pharmacy-serum-vitamin.jpg' ), 'q' => 'سرم' ),
		array( 'tag' => 'کالیبراسیون و گارانتی', 'title' => 'تجهیزات پایش سلامت خانگی', 'sub' => 'فشارسنج دیجیتال و تب‌سنج غیرتماسی', 'img' => ff_asset_image( 'pharmacy-blood-pressure-device.jpg' ), 'q' => 'فشارسنج' ),
	);
	$promo_html = '<div class="ff-phm-promo-grid">';
	foreach ( $promo_cards as $pc ) {
		$pc_url      = add_query_arg( array( 's' => $pc['q'], 'post_type' => 'product' ), home_url( '/' ) );
		$promo_html .= '<a href="' . esc_url( $pc_url ) . '" class="ff-phm-promo-card">'
			. '<img src="' . esc_url( $pc['img'] ) . '" alt="' . esc_attr( $pc['title'] ) . '" loading="lazy">'
			. '<span class="ff-phm-promo-scrim"></span>'
			. '<span class="ff-phm-promo-body">'
			. '<span class="ff-phm-promo-tag">' . esc_html( $pc['tag'] ) . '</span>'
			. '<strong class="ff-phm-promo-title">' . esc_html( $pc['title'] ) . '</strong>'
			. '<span class="ff-phm-promo-sub">' . esc_html( $pc['sub'] ) . '</span>'
			. '</span></a>';
	}
	$promo_html .= '</div>';

	// 4. Warm Quick-Pick Savings Bundle Bar
	$savings_thumbs = array(
		ff_asset_image( 'pharmacy-serum-vitamin.jpg' ),
		ff_asset_image( 'pharmacy-supplements-jar.jpg' ),
		ff_asset_image( 'pharmacy-dermocosmetic-sunscreen.jpg' ),
		ff_asset_image( 'pharmacy-blood-pressure-device.jpg' ),
	);
	$thumbs_markup = '';
	foreach ( $savings_thumbs as $st_img ) {
		$thumbs_markup .= '<span class="ff-phm-sav-thumb"><img src="' . esc_url( $st_img ) . '" alt="محصول داروخانه آرکا" loading="lazy"></span>';
	}
	$savings_html = '<div class="ff-phm-savings-bar">'
		. '<div class="ff-phm-sav-copy">'
		. '<p class="ff-phm-sav-kicker">تخفیف‌های سبد اقتصادی داروخانه</p>'
		. '<p class="ff-phm-sav-title">پکیج‌های منتخب سرم، ضدآفتاب و مکمل با ارسال رایگان بالای ۲٬۵۰۰٬۰۰۰ تومان</p>'
		. '</div>'
		. '<div class="ff-phm-sav-side">'
		. '<div class="ff-phm-sav-thumbs">' . $thumbs_markup . '</div>'
		. '<a href="' . esc_url( $shop_url ) . '" class="ff-phm-sav-btn">مشاهده پکیج‌ها ←</a>'
		. '</div></div>';

	// 5. 6 Quick Department Mini-Tiles
	$mini_depts = array(
		array( 'title' => 'مراقبت پوست', 'count' => '۱۴۰+ فرآورده', 'q' => 'ضدآفتاب' ),
		array( 'title' => 'سرم درمانی', 'count' => '۸۵+ محصول', 'q' => 'سرم' ),
		array( 'title' => 'ویتامین و مکمل', 'count' => '۲۱۰+ مکمل', 'q' => 'مکمل' ),
		array( 'title' => 'تجهیزات خانگی', 'count' => '۴۵+ دستگاه', 'q' => 'فشارسنج' ),
		array( 'title' => 'نسخه‌های ترکیبی', 'count' => 'ساخت آزمایشگاهی', 'href' => $services_url ),
		array( 'title' => 'مشاوره داروساز', 'count' => 'پاسخگویی ۲۴/۷', 'href' => '#booking' ),
	);
	$mini_html = '<div class="ff-phm-mini-depts">';
	foreach ( $mini_depts as $md ) {
		$m_href     = ! empty( $md['href'] ) ? $md['href'] : add_query_arg( array( 's' => $md['q'], 'post_type' => 'product' ), home_url( '/' ) );
		$cls        = ( '#booking' === $m_href ) ? 'ff-phm-mini-tile ff-open-booking' : 'ff-phm-mini-tile';
		$mini_html .= '<a href="' . esc_url( $m_href ) . '" class="' . esc_attr( $cls ) . '">'
			. '<strong>' . esc_html( $md['title'] ) . '</strong>'
			. '<span>' . esc_html( $md['count'] ) . '</span>'
			. '</a>';
	}
	$mini_html .= '</div>';

	// 6. Dual Wide Editorial Feature Banners
	$dual_html = '<div class="ff-phm-dual-banners">'
		. '<a href="#booking" class="ff-phm-dual-card ff-open-booking">'
		. '<img src="' . esc_url( ff_asset_image( 'pharmacy-pharmacist-consult.jpg' ) ) . '" alt="مشاوره داروساز" loading="lazy">'
		. '<span class="ff-phm-dual-scrim"></span>'
		. '<span class="ff-phm-dual-body">'
		. '<span class="ff-phm-dual-kicker">میز تله‌فارماسی شبانه‌روزی</span>'
		. '<strong>بررسی رایگان تداخل داروها و مکمل‌ها با دکتر داروساز</strong>'
		. '<span class="ff-phm-dual-sub">جدول دقیق مصرف صبح و شب پیش از ارسال برای شما تنظیم می‌شود.</span>'
		. '<span class="ff-phm-dual-cta">گفتگو با دکتر داروساز ←</span>'
		. '</span></a>'
		. '<a href="' . esc_url( $services_url ) . '" class="ff-phm-dual-card">'
		. '<img src="' . esc_url( ff_asset_image( 'pharmacy-hero-interior.jpg' ) ) . '" alt="زنجیره سرد" loading="lazy">'
		. '<span class="ff-phm-dual-scrim"></span>'
		. '<span class="ff-phm-dual-body">'
		. '<span class="ff-phm-dual-kicker">زنجیره سرد کالیبره ۲ تا ۸ درجه</span>'
		. '<strong>تحویل یخچالی ۱۲۰ دقیقه‌ای در باکس عایق ایزوترم</strong>'
		. '<span class="ff-phm-dual-sub">انسولین‌ها و پروبیوتیک‌های حساس با نشانگر دمایی ارسال می‌شوند.</span>'
		. '<span class="ff-phm-dual-cta">خدمات ارسال سرد آرکا ←</span>'
		. '</span></a>'
		. '</div>';

	// 7. Partner Clinical Brands Card
	$brands = array(
		array( 'en' => 'ArkaPharma Lab', 'fa' => 'فرمولاسیون بالینی' ),
		array( 'en' => 'La Roche-Posay', 'fa' => 'درموکازمتیک فرانسه' ),
		array( 'en' => 'Bioderma', 'fa' => 'مراقبت سد پوستی' ),
		array( 'en' => 'Solgar & Nature', 'fa' => 'مکمل تغذیه‌ای' ),
		array( 'en' => 'Omron Medical', 'fa' => 'تجهیزات پایش سلامت' ),
		array( 'en' => 'CeraVe Clinical', 'fa' => 'سرامیدهای ترمیمی' ),
	);
	$brands_items = '';
	foreach ( $brands as $br ) {
		$brands_items .= '<div class="ff-phm-brand-pill"><strong dir="ltr">' . esc_html( $br['en'] ) . '</strong><span>' . esc_html( $br['fa'] ) . '</span></div>';
	}
	$brands_html = '<div class="ff-phm-brands-card">'
		. '<p class="ff-phm-brands-head">تامین رسمی از لابراتوارها و برندهای معتبر درموکازمتیک و تجهیزات پزشکی</p>'
		. '<div class="ff-phm-brands-grid">' . $brands_items . '</div>'
		. '</div>';

	// 8. 4 Trust Guarantees Bar above Footer
	$guarantees = array(
		array( 'title' => 'ارسال سرد ۱۲۰ دقیقه‌ای', 'desc' => 'تحویل اکسپرس یخچالی ۲ تا ۸ درجه در تهران' ),
		array( 'title' => 'تاییدیه اصالت TTAC', 'desc' => 'برچسب ردیابی رسمی سازمان غذا و دارو' ),
		array( 'title' => 'مشاوره رایگان داروساز', 'desc' => 'پاسخگویی شبانه‌روزی دکتر داروساز مقیم' ),
		array( 'title' => 'دقت آزمایشگاهی نسخه‌ها', 'desc' => 'کالیبراسیون تجهیزات و ساخت ترکیبی استاندارد' ),
	);
	$g_items = '';
	foreach ( $guarantees as $gi => $gr ) {
		$num      = '۰' . ( $gi + 1 );
		$g_items .= '<div class="ff-phm-guarantee-item"><span class="ff-phm-guarantee-badge">' . esc_html( $num ) . '</span><div><strong>' . esc_html( $gr['title'] ) . '</strong><span>' . esc_html( $gr['desc'] ) . '</span></div></div>';
	}
	$guarantees_html = '<div class="ff-phm-guarantees">' . $g_items . '</div>';

	$faq_tabs = array();
	foreach ( $d['faqs'] as $fi => $fq ) {
		$faq_tabs[] = array(
			'_id'         => 'pfq_' . $fi,
			'tab_title'   => $fq['q'],
			'tab_content' => '<p>' . esc_html( $fq['a'] ) . '</p>',
		);
	}

	return array(
		// SECTION 1: Announcement Ribbon + Storefront Command Search + 3-Slide Campaign Hero Slider
		ff_el_container(
			'phm_hm_ann_sec',
			array(
				ff_el_widget( 'phm_hm_ann_w', 'text-editor', array( 'editor' => $announcement_html ) ),
			),
			array(
				'content_width' => 'full',
				'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			),
			false
		),
		ff_el_container(
			'phm_hm_top_sec',
			array(
				ff_el_widget( 'phm_hm_search_w', 'text-editor', array( 'editor' => $search_bar_html ) ),
				ff_el_widget(
					'phm_hm_hero_slider',
					'ff_pharmacy_hero_slider',
					array(
						'autoplay'       => 'yes',
						'autoplay_speed' => 6000,
						'slides'         => ff_el_pharmacy_hero_slides_repeater(),
					)
				),
			),
			array(
				'flex_gap' => array( 'column' => '16', 'row' => '16', 'isLinked' => true, 'unit' => 'px' ),
				'padding'  => array( 'unit' => 'px', 'top' => '18', 'right' => '20', 'bottom' => '12', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 2: Full-Bleed Circular Stories Bar beneath Hero
		ff_el_container(
			'phm_hm_stories_sec',
			array(
				ff_el_widget(
					'phm_hm_stories_w',
					'ff_tech_stories',
					array(
						'title'       => 'استوری‌های تخصصی داروساز و منتخب‌های روز',
						'subtitle'    => 'نکات تداخل دارویی، استانداردهای زنجیره سرد و معرفی فرآورده‌های کلینیکی',
						'replay_text' => 'مشاهده همه استوری‌ها',
						'stories'     => ff_el_pharmacy_stories_repeater(),
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '8', 'right' => '20', 'bottom' => '16', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 3: Modernized Ruby Flash Deals Band with Live Countdown + 4 WooCommerce Products
		ff_el_container(
			'phm_hm_deals_sec',
			array(
				ff_el_widget(
					'phm_hm_deals_w',
					'ff_pharmacy_flash_deals',
					array(
						'kicker'            => 'پیشنهاد محدود داروخانه آرکا',
						'heading'           => 'به وقت تخفیف داروخانه',
						'subtitle'          => 'تامین مستقیم با تاریخ انقضای بلندمدت و تاییدیه اصالت TTAC',
						'show_timer'        => 'yes',
						'countdown_seconds' => 20539,
						'cta_text'          => 'مشاهده همه تخفیف‌ها',
						'limit'             => 4,
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '10', 'right' => '20', 'bottom' => '18', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 4: 4 Photographic Promo Category Cards + Warm Bundle Savings Bar
		ff_el_container(
			'phm_hm_promo_sec',
			array(
				ff_el_widget( 'phm_hm_promo_w', 'text-editor', array( 'editor' => $promo_html ) ),
				ff_el_widget( 'phm_hm_sav_w', 'text-editor', array( 'editor' => $savings_html ) ),
			),
			array(
				'flex_gap' => array( 'column' => '16', 'row' => '16', 'isLinked' => true, 'unit' => 'px' ),
				'padding'  => array( 'unit' => 'px', 'top' => '10', 'right' => '20', 'bottom' => '24', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 5: Category Product Shelf 1 (Dermocosmetic Spotlight Card + WooCommerce Products Grid) + 6 Mini Tiles
		ff_el_container(
			'phm_hm_shelf1_sec',
			array(
				ff_el_container(
					'phm_hm_wc1_head',
					array(
						ff_el_container(
							'phm_hm_wc1_hl',
							array(
								ff_el_widget( 'phm_hm_wc1_k', 'heading', array( 'title' => 'پیشنهاد متخصصان پوست داروخانه آرکا', 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'phm_hm_wc1_t', 'heading', array( 'title' => 'محبوب‌ترین‌های درموکازمتیک، سرم و ضدآفتاب', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 24 ), 'typography_font_weight' => '700' ) ),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 70 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ) ),
							true
						),
						ff_el_container(
							'phm_hm_wc1_hr',
							array(
								ff_el_btn_outline( 'phm_hm_wc1_all', 'مشاهده همه ←', $shop_url ),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 26 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ), 'align_items' => 'flex-end' ),
							true
						),
					),
					array( 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'align_items' => 'flex-end', 'justify_content' => 'space-between', 'margin' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '18', 'left' => '0', 'isLinked' => false ) ),
					true
				),
				ff_el_container(
					'phm_hm_shelf1_row',
					array(
						ff_el_container(
							'phm_hm_spot1',
							array(
								ff_el_widget( 'phm_hm_spot1_k', 'heading', array( 'title' => 'روتین تخصصی', 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'phm_hm_spot1_t', 'heading', array( 'title' => 'مراقبت علمی پوست با فرمولاسیون فاقد اسانس', 'header_size' => 'h3', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 18 ), 'typography_font_weight' => '700' ) ),
								ff_el_widget( 'phm_hm_spot1_p', 'text-editor', array( 'editor' => '<p style="margin:0;font-size:13px;">سرم نیاسینامید، ویتامین C پایدار و ضدآفتاب مینرال تاییدشده توسط دکتر داروساز.</p>' ) ),
								ff_el_widget( 'phm_hm_spot1_i', 'image', array( 'image' => array( 'url' => ff_asset_image( 'pharmacy-serum-vitamin.jpg' ), 'id' => '' ), 'image_border_radius' => array( 'unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true ) ) ),
								ff_el_btn_pharmacy_primary( 'phm_hm_spot1_b', 'دریافت روتین پوست رایگان', '#booking' ),
							),
							array(
								'width'         => array( 'unit' => '%', 'size' => 24 ),
								'width_tablet'  => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile'  => array( 'unit' => '%', 'size' => 100 ),
								'_css_classes'  => 'ff-phm-spotlight',
								'border_radius' => array( 'unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true ),
								'flex_gap'      => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
								'padding'       => array( 'unit' => 'px', 'top' => '20', 'right' => '18', 'bottom' => '20', 'left' => '18', 'isLinked' => false ),
							),
							true
						),
						ff_el_container(
							'phm_hm_shelf1_grid_col',
							array(
								ff_el_widget(
									'phm_hm_wc1_grid',
									'ff_wc_products_grid',
									array(
										'show_header'    => '',
										'limit'          => 3,
										'orderby'        => 'date',
										'layout_mode'    => 'grid',
										'slides_desktop' => '3',
										'slides_tablet'  => '2',
										'slides_mobile'  => '1',
									)
								),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 74 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
							),
							true
						),
					),
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'align_items'     => 'stretch',
						'justify_content' => 'space-between',
						'flex_gap'        => array( 'column' => '18', 'row' => '18', 'isLinked' => true, 'unit' => 'px' ),
					),
					true
				),
				ff_el_widget( 'phm_hm_mini_w', 'text-editor', array( 'editor' => $mini_html ) ),
			),
			array(
				'flex_gap' => array( 'column' => '22', 'row' => '22', 'isLinked' => true, 'unit' => 'px' ),
				'padding'  => array( 'unit' => 'px', 'top' => '12', 'right' => '20', 'bottom' => '24', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 6: Category Product Shelf 2 (Supplements & Medical Devices Emerald Spotlight + WooCommerce Grid)
		ff_el_container(
			'phm_hm_shelf2_sec',
			array(
				ff_el_container(
					'phm_hm_wc2_head',
					array(
						ff_el_container(
							'phm_hm_wc2_hl',
							array(
								ff_el_widget( 'phm_hm_wc2_k', 'heading', array( 'title' => 'ویتامین‌ها، مکمل‌های تغذیه‌ای و تجهیزات کلینیکی', 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'phm_hm_wc2_t', 'heading', array( 'title' => 'پرفروش‌ترین مکمل‌ها و تجهیزات پایش سلامت', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 24 ), 'typography_font_weight' => '700' ) ),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 70 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ) ),
							true
						),
						ff_el_container(
							'phm_hm_wc2_hr',
							array(
								ff_el_btn_outline( 'phm_hm_wc2_all', 'همه مکمل‌ها ←', $shop_url ),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 26 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ), 'align_items' => 'flex-end' ),
							true
						),
					),
					array( 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'align_items' => 'flex-end', 'justify_content' => 'space-between', 'margin' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '18', 'left' => '0', 'isLinked' => false ) ),
					true
				),
				ff_el_container(
					'phm_hm_shelf2_row',
					array(
						ff_el_container(
							'phm_hm_spot2',
							array(
								ff_el_widget( 'phm_hm_spot2_k', 'heading', array( 'title' => 'اصالت لیبل سلامت TTAC', 'header_size' => 'p', 'title_color' => '#A7F3D0', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'phm_hm_spot2_t', 'heading', array( 'title' => 'مکمل‌های خالص و تجهیزات کالیبره‌شده منزل', 'header_size' => 'h3', 'title_color' => '#FFFFFF', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 18 ), 'typography_font_weight' => '700' ) ),
								ff_el_widget( 'phm_hm_spot2_p', 'text-editor', array( 'editor' => '<p style="margin:0;font-size:13px;color:rgba(255,255,255,0.88);">انبار کنترل‌دمای ۲۴ ساعته و بررسی تداخل دارویی پیش از ارسال توسط داروساز.</p>' ) ),
								ff_el_widget( 'phm_hm_spot2_i', 'image', array( 'image' => array( 'url' => ff_asset_image( 'pharmacy-supplements-jar.jpg' ), 'id' => '' ), 'image_border_radius' => array( 'unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true ) ) ),
								ff_el_btn_outline( 'phm_hm_spot2_b', 'تنظیم مکمل بر اساس آزمایش', '#booking' ),
							),
							array(
								'width'         => array( 'unit' => '%', 'size' => 24 ),
								'width_tablet'  => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile'  => array( 'unit' => '%', 'size' => 100 ),
								'_css_classes'  => 'ff-phm-spotlight ff-phm-spotlight-emerald',
								'border_radius' => array( 'unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true ),
								'flex_gap'      => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
								'padding'       => array( 'unit' => 'px', 'top' => '20', 'right' => '18', 'bottom' => '20', 'left' => '18', 'isLinked' => false ),
							),
							true
						),
						ff_el_container(
							'phm_hm_shelf2_grid_col',
							array(
								ff_el_widget(
									'phm_hm_wc2_grid',
									'ff_wc_products_grid',
									array(
										'show_header'    => '',
										'limit'          => 3,
										'orderby'        => 'popularity',
										'layout_mode'    => 'grid',
										'slides_desktop' => '3',
										'slides_tablet'  => '2',
										'slides_mobile'  => '1',
									)
								),
							),
							array(
								'width'        => array( 'unit' => '%', 'size' => 74 ),
								'width_tablet' => array( 'unit' => '%', 'size' => 100 ),
								'width_mobile' => array( 'unit' => '%', 'size' => 100 ),
							),
							true
						),
					),
					array(
						'flex_direction'  => 'row',
						'flex_wrap'       => 'wrap',
						'align_items'     => 'stretch',
						'justify_content' => 'space-between',
						'flex_gap'        => array( 'column' => '18', 'row' => '18', 'isLinked' => true, 'unit' => 'px' ),
					),
					true
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '12', 'right' => '20', 'bottom' => '24', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 7: Dual Wide Editorial Feature Banners + 6 Clinical Partner Brands Card
		ff_el_container(
			'phm_hm_banners_brands_sec',
			array(
				ff_el_widget( 'phm_hm_dual_w', 'text-editor', array( 'editor' => $dual_html ) ),
				ff_el_widget( 'phm_hm_brands_w', 'text-editor', array( 'editor' => $brands_html ) ),
			),
			array(
				'flex_gap' => array( 'column' => '20', 'row' => '20', 'isLinked' => true, 'unit' => 'px' ),
				'padding'  => array( 'unit' => 'px', 'top' => '8', 'right' => '20', 'bottom' => '28', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 8: Clinical Services Cards + Health Journal / FAQ Split + 4 Trust Guarantees Strip
		ff_el_container(
			'phm_hm_srv_sec',
			array(
				ff_el_container(
					'phm_hm_srv_head',
					array(
						ff_el_container(
							'phm_hm_srv_hl',
							array(
								ff_el_widget( 'phm_hm_srv_k', 'heading', array( 'title' => $d['services_kicker'], 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'phm_hm_srv_t', 'heading', array( 'title' => $d['services_title'], 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 24 ), 'typography_font_weight' => '700' ) ),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 70 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ) ),
							true
						),
						ff_el_container(
							'phm_hm_srv_hr',
							array(
								ff_el_btn_outline( 'phm_hm_srv_all', $d['services_link'], $services_url ),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 26 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ), 'align_items' => 'flex-end' ),
							true
						),
					),
					array( 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'align_items' => 'flex-end', 'justify_content' => 'space-between', 'margin' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '18', 'left' => '0', 'isLinked' => false ) ),
					true
				),
				ff_el_widget(
					'phm_hm_srv_grid',
					'ff_services_grid',
					array(
						'show_header'       => '',
						'layout_mode'       => 'grid',
						'slides_desktop'    => '3',
						'slides_tablet'     => '2',
						'slides_mobile'     => '1',
						'card_btn_action'   => 'both',
						'detail_btn_text'   => 'جزئیات',
						'card_btn_text'     => 'مشاوره داروساز',
						'fallback_services' => ff_el_pharmacy_services_repeater(),
					)
				),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '8', 'right' => '20', 'bottom' => '28', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		ff_el_container(
			'phm_hm_faq_info_sec',
			array(
				ff_el_container(
					'phm_hm_info_col',
					array(
						ff_el_widget( 'phm_hm_info_t', 'heading', array( 'title' => 'داروخانه آنلاین و شبانه‌روزی آرکا', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 20 ), 'typography_font_weight' => '700' ) ),
						ff_el_widget( 'phm_hm_info_p', 'text-editor', array( 'editor' => '<p style="margin:0;font-size:13.5px;line-height:1.85;">' . esc_html( $d['about_desc'] ) . ' تمامی اقلام دارای کد اصالت TTAC سازمان غذا و دارو بوده و در باکس‌های عایق کالیبره ارسال می‌شوند.</p>' ) ),
						ff_el_widget(
							'phm_hm_jrn_w',
							'ff_journal_list',
							array(
								'show_header' => '',
								'limit'       => 2,
								'card_layout' => 'list',
							)
						),
						ff_el_btn_outline( 'phm_hm_jrn_btn', 'ورود به دانشنامه سلامت ←', $blog_url ),
					),
					array(
						'width'         => array( 'unit' => '%', 'size' => 48 ),
						'width_tablet'  => array( 'unit' => '%', 'size' => 100 ),
						'width_mobile'  => array( 'unit' => '%', 'size' => 100 ),
						'_css_classes'  => 'ff-el-surface',
						'border_radius' => array( 'unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true ),
						'flex_gap'      => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ),
						'padding'       => array( 'unit' => 'px', 'top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'isLinked' => true ),
					),
					true
				),
				ff_el_container(
					'phm_hm_faq_col',
					array(
						ff_el_widget( 'phm_hm_faq_k', 'heading', array( 'title' => $d['faq_kicker'], 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
						ff_el_widget( 'phm_hm_faq_t', 'heading', array( 'title' => $d['faq_title'], 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 22 ), 'typography_font_weight' => '700' ) ),
						ff_el_widget( 'phm_hm_faq_acc', 'accordion', array( 'tabs' => $faq_tabs ) ),
					),
					array( 'width' => array( 'unit' => '%', 'size' => 49 ), 'width_tablet' => array( 'unit' => '%', 'size' => 100 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ), 'flex_gap' => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ) ),
					true
				),
			),
			array(
				'flex_direction'  => 'row',
				'flex_wrap'       => 'wrap',
				'align_items'     => 'flex-start',
				'justify_content' => 'space-between',
				'flex_gap'        => array( 'column' => '24', 'row' => '24', 'isLinked' => true, 'unit' => 'px' ),
				'padding'         => array( 'unit' => 'px', 'top' => '8', 'right' => '20', 'bottom' => '28', 'left' => '20', 'isLinked' => false ),
			),
			false
		),

		// SECTION 9: 4 Storefront Trust Guarantees Bar above Footer
		ff_el_container(
			'phm_hm_guarantees_sec',
			array(
				ff_el_widget( 'phm_hm_guar_w', 'text-editor', array( 'editor' => $guarantees_html ) ),
			),
			array(
				'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '48', 'left' => '20', 'isLinked' => false ),
			),
			false
		),
	);
}

/**
 * 4. Pharmacy Services Page (Elementor)
 */
function ff_get_pharmacy_services_page_elements() {
	return array(
		ff_el_container(
			'phm_srv_pg_head',
			array(
				ff_el_widget( 'phm_srv_pg_k', 'heading', array( 'title' => 'کلینیک داروسازی و مشاوره تخصصی', 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'phm_srv_pg_h1', 'heading', array( 'title' => 'خدمات بالینی، ساخت نسخه ترکیبی و تله‌فارماسی آرکا', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'phm_srv_pg_p', 'text-editor', array( 'editor' => '<p>تمامی خدمات مشاوره تداخل دارویی، تنظیم روتین درموکازمتیک، ارسال زنجیره سرد و کالیبراسیون تجهیزات پزشکی به‌طور کامل در المنتور قابل ویرایش هستند.</p>' ) ),
			),
			array( 'flex_gap' => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ), 'padding' => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '20', 'left' => '20', 'isLinked' => false ) ),
			false
		),
		ff_el_container(
			'phm_srv_pg_grid',
			array(
				ff_el_widget(
					'phm_srv_pg_w',
					'ff_services_grid',
					array(
						'show_header'       => '',
						'layout_mode'       => 'grid',
						'slides_desktop'    => '3',
						'slides_tablet'     => '2',
						'slides_mobile'     => '1',
						'card_btn_action'   => 'both',
						'detail_btn_text'   => 'جزئیات',
						'card_btn_text'     => 'مشاوره داروساز',
						'fallback_services' => ff_el_pharmacy_services_repeater(),
					)
				),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '12', 'right' => '20', 'bottom' => '48', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}

/**
 * 5. Pharmacy Clinical Regimens / Portfolio Page (Elementor)
 */
function ff_get_pharmacy_portfolio_page_elements() {
	return array(
		ff_el_container(
			'phm_prt_pg_head',
			array(
				ff_el_widget( 'phm_prt_pg_k', 'heading', array( 'title' => 'گزارش‌های پایش بالینی داروخانه آرکا', 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'phm_prt_pg_h1', 'heading', array( 'title' => 'پروتکل‌های موفق مراقبت پوست، مو و تنظیم ریزمغذی‌ها', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'phm_prt_pg_p', 'text-editor', array( 'editor' => '<p>مروری مستند بر پرونده‌های مراجعه‌کنندگان داروخانه آرکا که با اصلاح زمان مصرف دارو و روتین درموکازمتیک به نتیجه علمی رسیده‌اند.</p>' ) ),
			),
			array( 'flex_gap' => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ), 'padding' => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '20', 'left' => '20', 'isLinked' => false ) ),
			false
		),
		ff_el_container(
			'phm_prt_pg_grid',
			array(
				ff_el_widget(
					'phm_prt_pg_w',
					'ff_portfolio_grid',
					array(
						'show_header'      => '',
						'layout_mode'      => 'grid',
						'slides_desktop'   => '2',
						'slides_tablet'    => '2',
						'slides_mobile'    => '1',
						'card_btn_text'    => 'جزئیات ←',
						'custom_portfolio' => ff_el_pharmacy_portfolio_repeater(),
					)
				),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '12', 'right' => '20', 'bottom' => '48', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}

/**
 * 6. Pharmacy About Page (Elementor)
 */
function ff_get_pharmacy_about_elements() {
	$d        = ff_get_pharmacy_theme_defaults();
	$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

	$members = array();
	foreach ( $d['team'] as $idx => $m ) {
		$members[] = array(
			'_id'    => 'p_mem_' . $idx,
			'name'   => $m['name'],
			'exp'    => $m['exp'],
			'role'   => $m['role'],
			'spec'   => $m['spec'],
			'bio'    => $m['bio'],
			'avatar' => array( 'url' => $m['img'] ),
		);
	}

	return array(
		ff_el_container(
			'phm_ab_hero',
			array(
				ff_el_container(
					'phm_ab_hero_row',
					array(
						ff_el_container(
							'phm_ab_c1',
							array(
								ff_el_widget( 'phm_ab_k', 'heading', array( 'title' => $d['about_kicker'], 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
								ff_el_widget( 'phm_ab_h1', 'heading', array( 'title' => $d['about_title'], 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 38 ), 'typography_font_weight' => '700' ) ),
								ff_el_widget( 'phm_ab_p', 'text-editor', array( 'editor' => '<p>' . esc_html( $d['about_desc'] ) . '</p>' ) ),
								ff_el_container(
									'phm_ab_btns',
									array(
										ff_el_btn_pharmacy_primary( 'phm_ab_b1', 'مشاوره داروساز', '#booking' ),
										ff_el_btn_outline( 'phm_ab_b2', 'ورود به داروخانه آنلاین', $shop_url ),
									),
									array( 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'flex_gap' => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px' ) ),
									true
								),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 46 ), 'width_tablet' => array( 'unit' => '%', 'size' => 100 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ), 'flex_gap' => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ) ),
							true
						),
						ff_el_container(
							'phm_ab_c2',
							array(
								ff_el_widget( 'phm_ab_img', 'image', array( 'image' => array( 'url' => ff_asset_image( 'pharmacy-hero-interior.jpg' ), 'id' => '' ), 'image_border_radius' => array( 'unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true ) ) ),
							),
							array( 'width' => array( 'unit' => '%', 'size' => 50 ), 'width_tablet' => array( 'unit' => '%', 'size' => 100 ), 'width_mobile' => array( 'unit' => '%', 'size' => 100 ) ),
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
			'phm_ab_team_sec',
			array(
				ff_el_widget(
					'phm_ab_team_w',
					'ff_team_grid',
					array(
						'kicker'  => 'هیئت داروسازان و مشاوران علمی',
						'heading' => $d['team_heading'],
						'members' => $members,
					)
				),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '24', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}

/**
 * 7. Pharmacy Contact Page (Elementor)
 */
function ff_get_pharmacy_contact_elements() {
	$d = ff_get_pharmacy_theme_defaults();
	return array(
		ff_el_container(
			'phm_ct_sec',
			array(
				ff_el_widget( 'phm_ct_k', 'heading', array( 'title' => 'ارتباط با میز داروساز شبانه‌روزی آرکا', 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'phm_ct_h1', 'heading', array( 'title' => $d['contact_title'], 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'phm_ct_p', 'text-editor', array( 'editor' => '<p>' . esc_html( $d['contact_desc'] ) . '</p>' ) ),
				ff_el_widget(
					'phm_ct_box',
					'ff_contact_box',
					array(
						'address'           => $d['address'],
						'phone'             => $d['phone'],
						'mobile'            => $d['mobile'],
						'email'             => $d['email'],
						'hours'             => $d['hours'],
						'booking_box_title' => 'نیاز به تنظیم روتین یا بررسی تداخل دارویی دارید؟',
						'booking_box_desc'  => 'زمان مکالمه رایگان با دکتر داروساز را انتخاب کنید تا نسخه مکمل یا روتین شما بررسی شود.',
						'booking_btn_text'  => 'رزرو مشاوره داروساز',
					)
				),
			),
			array( 'flex_gap' => array( 'column' => '16', 'row' => '16', 'isLinked' => true, 'unit' => 'px' ), 'padding' => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}

/**
 * 8. Pharmacy FAQ Page (Elementor)
 */
function ff_get_pharmacy_faq_elements() {
	$d        = ff_get_pharmacy_theme_defaults();
	$faq_tabs = array();
	foreach ( $d['faqs'] as $fi => $fq ) {
		$faq_tabs[] = array(
			'_id'         => 'pfp_' . $fi,
			'tab_title'   => $fq['q'],
			'tab_content' => '<p>' . esc_html( $fq['a'] ) . '</p>',
		);
	}

	return array(
		ff_el_container(
			'phm_fq_sec',
			array(
				ff_el_widget( 'phm_fq_k', 'heading', array( 'title' => 'راهنمای بیماران و ارسال زنجیره سرد', 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'phm_fq_h1', 'heading', array( 'title' => 'پرسش‌های متداول داروخانه آنلاین آرکا', 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'phm_fq_p', 'text-editor', array( 'editor' => '<p>پاسخ دکترهای داروساز به سوالات رایج درباره اصالت لیبل تی‌تک (TTAC)، ارسال یخچالی و نسخه‌های ترکیبی.</p>' ) ),
				ff_el_widget( 'phm_fq_acc', 'accordion', array( 'tabs' => $faq_tabs ) ),
				ff_el_container(
					'phm_fq_cta_box',
					array(
						ff_el_widget( 'phm_fq_cta_h', 'heading', array( 'title' => 'سوالی درباره تداخل دارو یا مکمل دارید؟', 'header_size' => 'h2' ) ),
						ff_el_widget( 'phm_fq_cta_p', 'text-editor', array( 'editor' => '<p>دکترهای داروساز داروخانه آرکا به‌صورت شبانه‌روزی آماده پاسخگویی به شما هستند.</p>' ) ),
						ff_el_btn_pharmacy_primary( 'phm_fq_cta_b', 'درخواست مشاوره داروساز', '#booking' ),
					),
					array(
						'_css_classes'  => 'ff-el-surface',
						'border_radius' => array( 'unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true ),
						'flex_gap'      => array( 'column' => '10', 'row' => '10', 'isLinked' => true, 'unit' => 'px' ),
						'padding'       => array( 'unit' => 'px', 'top' => '28', 'right' => '28', 'bottom' => '28', 'left' => '28', 'isLinked' => true ),
						'margin'        => array( 'unit' => 'px', 'top' => '24', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
					),
					true
				),
			),
			array( 'boxed_width' => array( 'unit' => 'px', 'size' => 880 ), 'flex_gap' => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ), 'padding' => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}

/**
 * 9. Pharmacy Consultation / Booking Page (Elementor)
 */
function ff_get_pharmacy_booking_elements() {
	$d = ff_get_pharmacy_theme_defaults();
	return array(
		ff_el_container(
			'phm_bk_sec',
			array(
				ff_el_widget( 'phm_bk_k', 'heading', array( 'title' => $d['booking_kicker'], 'header_size' => 'p', 'title_color' => '#0F766E', '_css_classes' => 'ff-kicker' ) ),
				ff_el_widget( 'phm_bk_h1', 'heading', array( 'title' => $d['booking_title'], 'header_size' => 'h1', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 36 ), 'typography_font_weight' => '700' ) ),
				ff_el_widget( 'phm_bk_p', 'text-editor', array( 'editor' => '<p>' . esc_html( $d['booking_desc'] ) . '</p>' ) ),
				ff_el_widget(
					'phm_bk_form',
					'ff_booking_form',
					array(
						'submit_text'  => 'ثبت درخواست مشاوره داروساز',
						'success_note' => 'دکتر داروساز مقیم داروخانه آرکا در بازه انتخابی برای بررسی نسخه یا آزمایش با شما تماس می‌گیرد.',
					)
				),
			),
			array( 'boxed_width' => array( 'unit' => 'px', 'size' => 860 ), 'flex_gap' => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px' ), 'padding' => array( 'unit' => 'px', 'top' => '40', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}

/**
 * 10. Pharmacy Service Details Page (Elementor)
 */
function ff_get_pharmacy_service_detail_elements() {
	$first = ff_get_pharmacy_services_data()[0];
	return array(
		ff_el_container(
			'phm_srv_dtl_main',
			array(
				ff_el_widget(
					'phm_srv_dtl_w',
					'ff_service_detail',
					array(
						'back_text'        => '→ بازگشت به خدمات داروسازی',
						'kicker'           => 'جزئیات خدمت بالینی داروخانه',
						'title'            => $first['title'],
						'full_desc'        => $first['full_desc'],
						'image'            => array( 'url' => $first['img'] ),
						'duration'         => $first['meta'],
						'specialist'       => $first['specialist'],
						'price_range'      => $first['price_range'],
						'booking_btn_text' => 'رزرو آنلاین مشاوره داروساز',
						'highlights_title' => 'مزایا و پروتکل ایمنی این خدمت',
						'highlights'       => $first['highlights'],
					)
				),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '32', 'right' => '20', 'bottom' => '32', 'left' => '20', 'isLinked' => false ) ),
			false
		),
		ff_el_container(
			'phm_srv_dtl_rel',
			array(
				ff_el_widget(
					'phm_srv_dtl_rel_w',
					'ff_services_grid',
					array(
						'show_header'       => 'yes',
						'kicker'            => 'سایر دپارتمان‌های بالینی',
						'heading'           => 'خدمات تخصصی داروخانه آرکا',
						'link_text'         => 'همه خدمات داروسازی ←',
						'layout_mode'       => 'carousel',
						'slides_desktop'    => '3',
						'slides_tablet'     => '2',
						'slides_mobile'     => '1',
						'autoplay'          => '',
						'card_btn_text'     => 'مشاوره داروساز',
						'fallback_services' => ff_el_pharmacy_services_repeater(),
					)
				),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}

/**
 * 11. Pharmacy Portfolio Details Page (Elementor)
 */
function ff_get_pharmacy_portfolio_detail_elements() {
	$first = ff_get_pharmacy_portfolio_data()[0];
	return array(
		ff_el_container(
			'phm_prt_dtl_main',
			array(
				ff_el_widget(
					'phm_prt_dtl_w',
					'ff_portfolio_detail',
					array(
						'back_text'        => '→ بازگشت به پروتکل‌های درمان',
						'kicker'           => 'پرونده بالینی مستند داروخانه آرکا',
						'title'            => $first['title'],
						'summary'          => $first['desc'],
						'image'            => array( 'url' => $first['img'] ),
						'artist'           => $first['meta'],
						'duration'         => $first['duration'],
						'outcome'          => $first['outcome'],
						'booking_btn_text' => 'درخواست تنظیم پروتکل مشابه',
						'challenge_title'  => 'شرح وضعیت و چالش دارویی',
						'challenge'        => $first['challenge'],
						'technique_title'  => 'پروتکل داروسازی و درموکازمتیک اجراشده',
						'technique'        => $first['technique'],
						'quote'            => $first['quote'],
					)
				),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '32', 'right' => '20', 'bottom' => '32', 'left' => '20', 'isLinked' => false ) ),
			false
		),
		ff_el_container(
			'phm_prt_dtl_rel',
			array(
				ff_el_widget(
					'phm_prt_dtl_rel_w',
					'ff_portfolio_grid',
					array(
						'show_header'      => 'yes',
						'kicker'           => 'سایر پرونده‌های بالینی',
						'heading'          => 'پروتکل‌های موفق داروخانه آرکا',
						'link_text'        => 'همه پرونده‌ها ←',
						'layout_mode'      => 'carousel',
						'slides_desktop'   => '3',
						'slides_tablet'    => '2',
						'slides_mobile'    => '1',
						'autoplay'         => '',
						'custom_portfolio' => ff_el_pharmacy_portfolio_repeater(),
					)
				),
			),
			array( 'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ) ),
			false
		),
	);
}
