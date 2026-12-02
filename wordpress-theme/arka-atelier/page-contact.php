<?php
/**
 * Template Name: تماس با ما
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
	<main id="primary" class="ff-container ff-page-wrap">
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="ff-page-header"><h1 class="ff-page-title"><?php the_title(); ?></h1></header>
			<div class="ff-entry-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</main>
	<?php
	get_footer();
	return;
endif;

$contact_success = false;
$contact_ref     = '';
$contact_error   = '';

if ( isset( $_POST['ff_contact_submit'] ) ) {
	if ( ! isset( $_POST['ff_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ff_contact_nonce'] ) ), 'ff_contact_form' ) ) {
		$contact_error = 'خطای امنیتی رخ داد. لطفاً صفحه را تازه‌سازی کنید.';
	} else {
		$name    = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
		$phone   = isset( $_POST['contact_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_phone'] ) ) : '';
		$email   = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
		$subject = isset( $_POST['contact_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_subject'] ) ) : 'مشاوره';
		$message = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

		$phone_clean = strtr(
			$phone,
			array(
				'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
				'۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
				' ' => '', '-' => '',
			)
		);

		if ( mb_strlen( $name ) < 3 ) {
			$contact_error = 'لطفاً نام و نام خانوادگی خود را وارد کنید.';
		} elseif ( ! preg_match( '/^09\d{9}$/', $phone_clean ) ) {
			$contact_error = 'شماره موبایل معتبر ۱۱ رقمی با پیش‌شماره ۰۹ وارد نمایید.';
		} elseif ( ! empty( $_POST['contact_email'] ) && ! is_email( $email ) ) {
			$contact_error = 'فرمت ایمیل وارد شده معتبر نیست.';
		} elseif ( mb_strlen( $message ) < 10 ) {
			$contact_error = 'متن پیام باید حداقل ۱۰ کاراکتر باشد.';
		} else {
			$contact_ref = 'MSG-' . ff_to_persian_digits( wp_rand( 100000, 999999 ) );
			$admin_email = get_option( 'admin_email' );
			if ( is_email( $admin_email ) ) {
				wp_mail(
					$admin_email,
					sprintf( '[%s] پیام جدید از صفحه تماس - %s', $contact_ref, $subject ),
					sprintf(
						"کد پیگیری: %s\nنام: %s\nموبایل: %s\nایمیل: %s\nموضوع: %s\n\nمتن پیام:\n%s",
						$contact_ref,
						$name,
						$phone_clean,
						$email ?: '-',
						$subject,
						$message
					)
				);
			}
			$contact_success = true;
		}
	}
}

$d_defaults = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$is_digital = ( 'digital' === ( $d_defaults['demo'] ?? 'beauty' ) );
$address    = get_theme_mod( 'ff_salon_address', $d_defaults['address'] ?? 'تهران، الهیه، خیابان فرشته، پلاک ۴۲' );
$phone      = get_theme_mod( 'ff_salon_phone', $d_defaults['phone'] ?? '۰۲۱-۲۲۶۴۸۹۱۰' );
$mobile     = get_theme_mod( 'ff_salon_mobile', $d_defaults['mobile'] ?? '۰۹۱۲-۴۸۵۳۲۱۰' );
$email      = get_theme_mod( 'ff_salon_email', $d_defaults['email'] ?? 'info@arkabeauty.ir' );
$hours      = get_theme_mod( 'ff_salon_hours', $d_defaults['hours'] ?? '' );
$subjects   = ! empty( $d_defaults['contact_subjects'] ) ? $d_defaults['contact_subjects'] : array( 'مشاوره خدمات', 'پیگیری سفارش محصولات', 'سایر موارد' );
?>
<main id="primary" class="ff-container ff-page-wrap">
	<header class="ff-page-header">
		<p class="ff-kicker"><?php echo $is_digital ? 'ارتباط با تیم فنی آرکا' : 'ارتباط با آتلیه'; ?></p>
		<h1 class="ff-page-title"><?php echo esc_html( $d_defaults['contact_title'] ?? 'تماس با مجموعه آرکا' ); ?></h1>
		<p class="ff-page-desc"><?php echo esc_html( $d_defaults['contact_desc'] ?? '' ); ?></p>
	</header>

	<div class="ff-contact-grid">
		<div class="ff-contact-info-col">
			<div class="ff-card ff-card-pad ff-info-list">
				<div class="ff-info-row">
					<div>
						<h2><?php echo $is_digital ? 'نشانی شوروم و دفتر مرکزی' : 'نشانی آتلیه'; ?></h2>
						<p><?php echo esc_html( $address ); ?></p>
					</div>
					<button type="button" class="ff-btn ff-btn-outline ff-copy-btn" data-copy="<?php echo esc_attr( $address ); ?>">کپی</button>
				</div>
				<div class="ff-info-row">
					<div>
						<h2>تلفن پذیرش</h2>
						<p class="tabular-nums" dir="ltr" style="text-align:right;"><?php echo esc_html( $phone . ' · ' . $mobile ); ?></p>
					</div>
					<button type="button" class="ff-btn ff-btn-outline ff-copy-btn" data-copy="<?php echo esc_attr( $phone ); ?>">کپی</button>
				</div>
				<div class="ff-info-row">
					<div>
						<h2>ایمیل رسمی</h2>
						<p><?php echo esc_html( $email ); ?></p>
					</div>
				</div>
				<div class="ff-info-row">
					<div>
						<h2>ساعات کاری</h2>
						<p><?php echo esc_html( $hours ); ?></p>
					</div>
				</div>
			</div>

			<div class="ff-card ff-card-pad ff-card-subtle">
				<h2>نیاز به رزرو سریع وقت دارید؟</h2>
				<p class="ff-card-excerpt">می‌توانید مستقیماً از فرم رزرو آنلاین برای انتخاب خدمت و ساعت پیشنهادی استفاده کنید.</p>
				<button type="button" class="ff-btn ff-btn-primary" data-open-booking>باز کردن فرم رزرو نوبت</button>
			</div>
		</div>

		<div class="ff-card ff-card-pad">
			<?php if ( $contact_success ) : ?>
				<div class="ff-alert ff-alert-success">
					<strong>پیام شما با موفقیت ثبت شد</strong>
					<p>کد پیگیری پیام: <span class="tabular-nums"><?php echo esc_html( $contact_ref ); ?></span>. همکاران پذیرش در ساعات کاری با شما تماس خواهند گرفت.</p>
				</div>
				<p class="ff-mt-sm">
					<a href="<?php echo esc_url( get_permalink() ); ?>" class="ff-btn ff-btn-outline">ارسال پیام جدید</a>
				</p>
			<?php else : ?>
				<h2 class="ff-section-subtitle">ارسال پیام و درخواست مشاوره</h2>
				<?php if ( $contact_error ) : ?>
					<div class="ff-alert ff-alert-error ff-mt-sm"><?php echo esc_html( $contact_error ); ?></div>
				<?php endif; ?>
				<form method="post" class="ff-form ff-mt-sm" novalidate>
					<?php wp_nonce_field( 'ff_contact_form', 'ff_contact_nonce' ); ?>
					<div class="ff-form-row-2">
						<div class="ff-form-group">
							<label for="contact_name">نام و نام خانوادگی</label>
							<input type="text" id="contact_name" name="contact_name" placeholder="نام کامل" required value="<?php echo isset( $_POST['contact_name'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) ) : ''; ?>">
						</div>
						<div class="ff-form-group">
							<label for="contact_phone">شماره موبایل</label>
							<input type="tel" id="contact_phone" name="contact_phone" dir="ltr" placeholder="09123456789" required value="<?php echo isset( $_POST['contact_phone'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['contact_phone'] ) ) ) : ''; ?>">
						</div>
					</div>
					<div class="ff-form-row-2">
						<div class="ff-form-group">
							<label for="contact_email">ایمیل (اختیاری)</label>
							<input type="email" id="contact_email" name="contact_email" dir="ltr" placeholder="name@example.com">
						</div>
						<div class="ff-form-group">
							<label for="contact_subject">موضوع پیام</label>
							<select id="contact_subject" name="contact_subject">
								<?php foreach ( $subjects as $subj ) : ?>
									<option value="<?php echo esc_attr( $subj ); ?>"><?php echo esc_html( $subj ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="ff-form-group">
						<label for="contact_message">متن پیام</label>
						<textarea id="contact_message" name="contact_message" rows="4" placeholder="سوال یا توضیحات خود را بنویسید..." required><?php echo isset( $_POST['contact_message'] ) ? esc_textarea( wp_unslash( $_POST['contact_message'] ) ) : ''; ?></textarea>
					</div>
					<button type="submit" name="ff_contact_submit" value="1" class="ff-btn ff-btn-primary ff-btn-lg">ارسال پیام</button>
				</form>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php
get_footer();
