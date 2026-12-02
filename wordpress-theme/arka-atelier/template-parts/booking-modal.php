<?php
/**
 * Online Booking Modal Template Part
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$service_titles = function_exists( 'ff_get_available_service_titles' ) ? ff_get_available_service_titles() : array();
$d_defaults     = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$is_digital     = ( 'digital' === ( $d_defaults['demo'] ?? 'beauty' ) );
?>
<div id="ff-booking-modal" class="ff-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="ff-booking-title" hidden>
	<div class="ff-modal-card">
		<div class="ff-modal-header">
			<div>
				<h2 id="ff-booking-title"><?php echo esc_html( $d_defaults['booking_title'] ?? 'رزرو آنلاین نوبت و مشاوره' ); ?></h2>
				<p>
					<?php
					echo $is_digital
						? 'انتخاب سرویس فنی یا مشاوره خرید و بازه زمانی پیشنهادی در فروشگاه دیجیتال آرکا'
						: 'انتخاب خدمت و بازه زمانی پیشنهادی در مجموعه زیبایی آرکا';
					?>
				</p>
			</div>
			<button type="button" class="ff-icon-btn" id="ff-booking-close" aria-label="بستن">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
			</button>
		</div>

		<div id="ff-booking-success" class="ff-booking-success" hidden>
			<div class="ff-alert ff-alert-success">
				<strong>درخواست رزرو شما ثبت شد</strong>
				<p>کد پیگیری: <span id="ff-booking-ref" class="tabular-nums"></span></p>
			</div>
			<p class="ff-muted-note">
				<?php
				echo $is_digital
					? 'مهندسان واحد پشتیبانی آرکا دیجیتال در ساعات کاری جهت هماهنگی نهایی با شما تماس می‌گیرند.'
					: 'همکاران پذیرش مجموعه پس از بررسی تقویم متخصص برای تایید نهایی با شما تماس می‌گیرند.';
				?>
			</p>
			<button type="button" class="ff-btn ff-btn-primary ff-btn-full" id="ff-booking-done">بستن پنجره</button>
		</div>

		<form id="ff-booking-form" class="ff-form" novalidate>
			<div class="ff-form-group">
				<label for="ff-book-service">انتخاب خدمت تخصصی</label>
				<select id="ff-book-service" name="service">
					<?php foreach ( $service_titles as $srv_title ) : ?>
						<option value="<?php echo esc_attr( $srv_title ); ?>"><?php echo esc_html( $srv_title ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="ff-form-row-2">
				<div class="ff-form-group">
					<label for="ff-book-date">روز پیشنهادی</label>
					<select id="ff-book-date" name="date">
						<option value="شنبه">شنبه</option>
						<option value="یکشنبه">یکشنبه</option>
						<option value="دوشنبه">دوشنبه</option>
						<option value="سه‌شنبه">سه‌شنبه</option>
						<option value="چهارشنبه">چهارشنبه</option>
						<option value="پنج‌شنبه">پنج‌شنبه</option>
					</select>
				</div>
				<div class="ff-form-group">
					<label for="ff-book-time">ساعت مراجعه</label>
					<select id="ff-book-time" name="time">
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
					<label for="ff-book-name">نام و نام خانوادگی</label>
					<input type="text" id="ff-book-name" name="name" placeholder="<?php echo esc_attr( $is_digital ? 'مثال: امیرحسین رضایی' : 'مثال: سارا محمدی' ); ?>" required>
				</div>
				<div class="ff-form-group">
					<label for="ff-book-phone">شماره موبایل</label>
					<input type="tel" id="ff-book-phone" name="phone" dir="ltr" placeholder="09123456789" required>
				</div>
			</div>

			<div class="ff-form-group">
				<label for="ff-book-notes">توضیحات تکمیلی (اختیاری)</label>
				<textarea id="ff-book-notes" name="notes" rows="2" placeholder="<?php echo esc_attr( $is_digital ? 'مدل دستگاه، کاربری مورد نیاز یا محدوده بودجه...' : 'تاریخ مراسم یا توضیحات پوست و مو...' ); ?>"></textarea>
			</div>

			<div id="ff-booking-error" class="ff-alert ff-alert-error" hidden></div>

			<button type="submit" class="ff-btn ff-btn-primary ff-btn-full" id="ff-booking-submit">
				<?php echo $is_digital ? 'ثبت درخواست مشاوره' : 'ثبت درخواست نوبت'; ?>
			</button>
		</form>
	</div>
</div>
