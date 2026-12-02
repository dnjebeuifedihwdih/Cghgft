<?php
/**
 * Template Name: پرسش‌های متداول
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ff_is_elementor_page() ) :
	?>
	<main id="primary" class="ff-elementor-canvas-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
	<?php
	get_footer();
	return;
endif;

if ( have_posts() && '' !== trim( (string) get_post_field( 'post_content', get_queried_object_id() ) ) ) :
	?>
	<main id="primary" class="ff-container ff-page-wrap ff-narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="ff-page-header"><h1 class="ff-page-title"><?php the_title(); ?></h1></header>
			<div class="ff-entry-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</main>
	<?php
	get_footer();
	return;
endif;

$d_defaults  = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$demo_slug   = $d_defaults['demo'] ?? 'beauty';
$is_digital  = ( 'digital' === $demo_slug );
$is_pharmacy = ( 'pharmacy' === $demo_slug );

if ( $is_pharmacy && ! empty( $d_defaults['faqs'] ) ) {
	$faq_groups = array(
		'اصالت لیبل تی‌تک (TTAC) و زنجیره سرد' => array(
			$d_defaults['faqs'][0],
			$d_defaults['faqs'][1],
		),
		'مشاوره داروساز و داروهای ترکیبی' => array(
			$d_defaults['faqs'][2],
			$d_defaults['faqs'][3],
		),
	);
} elseif ( $is_digital && ! empty( $d_defaults['faqs'] ) ) {
	$faq_groups = array(
		'اصالت کالا و گارانتی تعویض' => array(
			$d_defaults['faqs'][0],
			$d_defaults['faqs'][2],
		),
		'مشاوره مهندسی و ارسال اکسپرس' => array(
			$d_defaults['faqs'][1],
			$d_defaults['faqs'][3],
		),
	);
} else {
	$faq_groups = array(
		'رزرو و نوبت‌دهی' => array(
			array(
				'q' => 'از چه زمانی قبل باید برای پکیج عروس نوبت رزرو کنیم؟',
				'a' => 'برای تاریخ‌های پرتقاضا (به‌ویژه بهار و پاییز) توصیه می‌شود حداقل ۲ تا ۳ ماه قبل جهت مشاوره حضوری و فیکس تاریخ اقدام فرمایید.',
			),
			array(
				'q' => 'در صورت تغییر برنامه امکان جابه‌جایی نوبت وجود دارد؟',
				'a' => 'بله؛ با اطلاع‌رسانی حداقل ۲۴ ساعت پیش از زمان نوبت، همکاران پذیرش نزدیک‌ترین زمان جایگزین را برای شما هماهنگ خواهند کرد.',
			),
		),
		'خدمات، متریال و بهداشت' => array(
			array(
				'q' => 'آیا تمام مواد رنگ مو و میکاپ در مجموعه اورجینال هستند؟',
				'a' => 'بله؛ تمامی متریال میکاپ، رنگ مو، پلکس‌ها و کوکتل‌های پوستی مستقیماً از برندهای معتبر اروپایی و دارای تاییدیه اصالت تهیه می‌شوند.',
			),
			array(
				'q' => 'روند استریل ابزارهای ناخن و پوست به چه صورت است؟',
				'a' => 'تمامی ابزارهای فلزی پس از شستشوی آنزیمی در پک‌های مجزا با دستگاه اتوکلاو کلاس B استریل شده و پک بسته در حضور مراجعه‌کننده باز می‌شود.',
			),
		),
		'فروشگاه و ارسال سفارش‌ها' => array(
			array(
				'q' => 'ارسال محصولات مراقبتی به تهران و سایر شهرها چقدر زمان می‌برد؟',
				'a' => 'سفارش‌های تهران طی ۱ تا ۲ روز کاری با پیک اختصاصی و سفارش‌های سایر شهرها طی ۲ تا ۴ روز کاری با بسته‌بندی ایمن ارسال می‌گردند.',
			),
			array(
				'q' => 'سفارش‌ها از چه مبلغی شامل ارسال رایگان می‌شوند؟',
				'a' => 'تمامی سفارش‌های بالای ۴٬۵۰۰٬۰۰۰ تومان در فروشگاه مجموعه زیبایی آرکا با ارسال رایگان ارسال می‌شوند.',
			),
		),
	);
}
?>
<main id="primary" class="ff-container ff-page-wrap ff-narrow ff-main-stack">
	<header class="ff-page-header">
		<p class="ff-kicker">راهنمای مراجعان</p>
		<h1 class="ff-page-title">پرسش‌های متداول</h1>
		<p class="ff-page-desc">پاسخ دقیق به سوالات پرتکرار درباره رزرو وقت، استانداردهای بهداشتی، خدمات عروس و خرید محصولات.</p>
	</header>

	<?php foreach ( $faq_groups as $group_title => $items ) : ?>
		<section>
			<h2 class="ff-section-subtitle ff-mb-sm"><?php echo esc_html( $group_title ); ?></h2>
			<div class="ff-faq-box">
				<?php foreach ( $items as $idx => $faq ) : ?>
					<div class="ff-faq-item <?php echo 0 === $idx ? 'is-open' : ''; ?>">
						<button type="button" class="ff-faq-trigger" aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
							<span><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="ff-faq-chevron" aria-hidden="true">⌄</span>
						</button>
						<div class="ff-faq-answer"><p><?php echo esc_html( $faq['a'] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>

	<section class="ff-cta-banner">
		<div>
			<h2 class="ff-section-subtitle">پاسخ سوال خود را پیدا نکردید؟</h2>
			<p class="ff-card-excerpt">همکاران پذیرش مجموعه پاسخگوی سوالات تخصصی شما هستند.</p>
		</div>
		<div class="ff-cta-actions">
			<button type="button" class="ff-btn ff-btn-primary" data-open-booking>رزرو مشاوره</button>
		</div>
	</section>
</main>
<?php
get_footer();
