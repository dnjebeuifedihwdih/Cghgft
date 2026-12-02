<?php
/**
 * Template Name: رزرو آنلاین نوبت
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

$service_titles = function_exists( 'ff_get_available_service_titles' ) ? ff_get_available_service_titles() : array();
$d_defaults     = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$demo_slug      = $d_defaults['demo'] ?? 'beauty';
$is_digital     = ( 'digital' === $demo_slug );
$is_pharmacy    = ( 'pharmacy' === $demo_slug );
?>
<main id="primary" class="ff-container ff-page-wrap ff-narrow">
	<header class="ff-page-header">
		<p class="ff-kicker"><?php echo esc_html( $d_defaults['booking_kicker'] ?? 'پذیرش آنلاین' ); ?></p>
		<h1 class="ff-page-title"><?php echo esc_html( $d_defaults['booking_title'] ?? 'رزرو آنلاین نوبت و مشاوره' ); ?></h1>
		<p class="ff-page-desc"><?php echo esc_html( $d_defaults['booking_desc'] ?? '' ); ?></p>
	</header>

	<div class="ff-card ff-card-pad">
		<div id="ff-page-booking-success" class="ff-booking-success" hidden>
			<div class="ff-alert ff-alert-success">
				<strong>درخواست رزرو شما ثبت شد</strong>
				<p>کد پیگیری: <span id="ff-page-booking-ref" class="tabular-nums"></span></p>
			</div>
			<p class="ff-meta-line ff-mt-sm">
				<?php
				if ( $is_pharmacy ) {
					echo 'دکتر داروساز مقیم داروخانه آرکا در بازه انتخابی برای بررسی نسخه یا آزمایش با شما تماس می‌گیرد.';
				} elseif ( $is_digital ) {
					echo 'مهندسان واحد پشتیبانی آرکا دیجیتال در ساعات کاری جهت هماهنگی نهایی با شما تماس می‌گیرند.';
				} else {
					echo 'همکاران پذیرش مجموعه در ساعات کاری برای تایید نهایی با شما تماس می‌گیرند.';
				}
				?>
			</p>
		</div>

		<form id="ff-page-booking-form" class="ff-form ff-ajax-booking-form" novalidate>
			<div class="ff-form-group">
				<label for="ff-p-book-service">انتخاب خدمت تخصصی</label>
				<select id="ff-p-book-service" name="service">
					<?php foreach ( $service_titles as $srv_title ) : ?>
						<option value="<?php echo esc_attr( $srv_title ); ?>"><?php echo esc_html( $srv_title ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="ff-form-row-2">
				<div class="ff-form-group">
					<label for="ff-p-book-date">روز پیشنهادی</label>
					<select id="ff-p-book-date" name="date">
						<option value="شنبه">شنبه</option>
						<option value="یکشنبه">یکشنبه</option>
						<option value="دوشنبه">دوشنبه</option>
						<option value="سه‌شنبه">سه‌شنبه</option>
						<option value="چهارشنبه">چهارشنبه</option>
						<option value="پنج‌شنبه">پنج‌شنبه</option>
					</select>
				</div>
				<div class="ff-form-group">
					<label for="ff-p-book-time">ساعت مراجعه</label>
					<select id="ff-p-book-time" name="time">
						<option value="۱۰:۰۰">۱۰:۰۰</option>
						<option value="۱۱:۳۰">۱۱:۳۰</option>
						<option value="۱۳:۳۰">۱۳:۳۰</option>
						<option value="۱۵:۳۰">۱۵:۳۰</option>
						<option value="۱۷:۳۰">۱۷:۳۰</option>
					</select>
				</div>
			</div>

			<div class="ff-form-row-2">
				<div class="ff-form-group">
					<label for="ff-p-book-name">نام و نام خانوادگی</label>
					<input type="text" id="ff-p-book-name" name="name" placeholder="<?php echo esc_attr( $is_digital ? 'مثال: امیرحسین رضایی' : 'مثال: سارا محمدی' ); ?>" required>
				</div>
				<div class="ff-form-group">
					<label for="ff-p-book-phone">شماره موبایل</label>
					<input type="tel" id="ff-p-book-phone" name="phone" dir="ltr" placeholder="09123456789" required>
				</div>
			</div>

			<div class="ff-form-group">
				<label for="ff-p-book-notes">توضیحات تکمیلی (اختیاری)</label>
				<textarea id="ff-p-book-notes" name="notes" rows="3" placeholder="<?php echo esc_attr( $is_pharmacy ? 'نام داروهای فعلی، حساسیت دارویی یا شرح مختصر آزمایش...' : ( $is_digital ? 'مدل دستگاه، کاربری مورد نیاز یا محدوده بودجه...' : 'تاریخ مراسم، حساسیت پوستی یا سابقه رنگ مو...' ) ); ?>"></textarea>
			</div>

			<div class="ff-alert ff-alert-error ff-page-booking-error" hidden></div>

			<button type="submit" class="ff-btn ff-btn-primary ff-btn-lg"><?php echo $is_pharmacy ? 'ثبت درخواست مشاوره داروساز' : ( $is_digital ? 'ثبت درخواست مشاوره و سرویس' : 'ثبت درخواست نوبت' ); ?></button>
		</form>
	</div>
</main>
<?php
get_footer();
