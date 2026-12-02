<?php
/**
 * Theme Footer (Elementor Pro, Free Elementor Footer Builder, and Customizer Fallback)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$editing_footer_part = is_singular( 'ff_theme_part' ) && 'footer' === get_post_meta( get_queried_object_id(), '_ff_part_location', true );

if ( ! $editing_footer_part ) :
	$rendered_pro     = function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' );
	$rendered_free_el = ! $rendered_pro && function_exists( 'ff_render_elementor_theme_part' ) && ff_render_elementor_theme_part( 'footer' );

	if ( ! $rendered_pro && ! $rendered_free_el ) :
		$d_defaults = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$is_digital = ( 'digital' === ( $d_defaults['demo'] ?? 'beauty' ) );
		$address    = get_theme_mod( 'ff_salon_address', $d_defaults['address'] ?? 'تهران، الهیه، خیابان فرشته، پلاک ۴۲' );
		$phone      = get_theme_mod( 'ff_salon_phone', $d_defaults['phone'] ?? '۰۲۱-۲۲۶۴۸۹۱۰' );
		$email      = get_theme_mod( 'ff_salon_email', $d_defaults['email'] ?? 'info@arkabeauty.ir' );
		$hours      = get_theme_mod( 'ff_salon_hours', $d_defaults['hours'] ?? '' );
		$insta      = get_theme_mod( 'ff_salon_insta', $d_defaults['insta'] ?? '@arka.beauty.atelier' );
		$bio        = get_theme_mod( 'ff_footer_bio', $d_defaults['footer_bio'] ?? '' );
		$copyright  = get_theme_mod( 'ff_footer_copyright', $d_defaults['copyright'] ?? '© ۱۴۰۵ مجموعه آرکا. تمامی حقوق محفوظ است.' );
		?>
		<footer class="ff-footer" id="ff-site-footer">
			<div class="ff-container ff-footer-inner">
				<div class="ff-footer-grid">
					<div class="ff-footer-brand">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ff-brand-wordmark">
							<?php echo esc_html( get_bloginfo( 'name' ) ?: ( $d_defaults['brand_name'] ?? 'مجموعه زیبایی آرکا' ) ); ?>
						</a>
						<p class="ff-footer-desc"><?php echo esc_html( $bio ); ?></p>
						<div class="ff-footer-contact-list">
							<p><?php echo esc_html( $address ); ?></p>
							<p dir="ltr" style="text-align:right;"><?php echo esc_html( $phone ); ?></p>
							<p><?php echo esc_html( $email ); ?></p>
						</div>
					</div>

					<div class="ff-footer-col">
						<h3><?php echo $is_digital ? 'خدمات و فروشگاه' : 'خدمات آتلیه'; ?></h3>
						<?php
						if ( has_nav_menu( 'footer_services' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'footer_services',
									'container'      => false,
									'menu_class'     => 'ff-footer-links',
									'depth'          => 1,
								)
							);
						} else {
							echo '<ul class="ff-footer-links">';
							echo '<li><a href="' . esc_url( ff_get_page_url_by_slug( 'services', '/services/' ) ) . '">همه خدمات تخصصی</a></li>';
							echo '<li><a href="' . esc_url( ff_get_page_url_by_slug( 'portfolio', '/portfolio/' ) ) . '">نمونه‌کارها</a></li>';
							if ( class_exists( 'WooCommerce' ) ) {
								echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">فروشگاه محصولات</a></li>';
							}
							echo '</ul>';
						}
						?>
					</div>

					<div class="ff-footer-col">
						<h3>دسترسی سریع</h3>
						<?php
						if ( has_nav_menu( 'footer_quick' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'footer_quick',
									'container'      => false,
									'menu_class'     => 'ff-footer-links',
									'depth'          => 1,
								)
							);
						} else {
							$about_p   = get_page_by_path( 'about' );
							$contact_p = get_page_by_path( 'contact' );
							$booking_p = get_page_by_path( 'booking' );
							$faq_p     = get_page_by_path( 'faq' );
							$privacy_p = get_page_by_path( 'privacy-policy' );

							echo '<ul class="ff-footer-links">';
							if ( $about_p ) {
								echo '<li><a href="' . esc_url( get_permalink( $about_p ) ) . '">درباره مجموعه</a></li>';
							}
							if ( $contact_p ) {
								echo '<li><a href="' . esc_url( get_permalink( $contact_p ) ) . '">تماس و ارتباط با ما</a></li>';
							}
							if ( $booking_p ) {
								echo '<li><a href="' . esc_url( get_permalink( $booking_p ) ) . '">رزرو آنلاین نوبت</a></li>';
							}
							if ( $faq_p ) {
								echo '<li><a href="' . esc_url( get_permalink( $faq_p ) ) . '">پرسش‌های متداول</a></li>';
							}
							if ( $privacy_p ) {
								echo '<li><a href="' . esc_url( get_permalink( $privacy_p ) ) . '">قوانین و حریم خصوصی</a></li>';
							}
							echo '<li><a href="' . esc_url( home_url( '/?s=' ) ) . '">جستجو در سایت</a></li>';
							if ( class_exists( 'WooCommerce' ) ) {
								echo '<li><a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">حساب کاربری</a></li>';
							}
							echo '</ul>';
						}
						?>
					</div>

					<div class="ff-footer-col">
						<h3><?php echo $is_digital ? 'ساعات پشتیبانی' : 'ساعات پذیرش'; ?></h3>
						<p class="ff-footer-hours"><?php echo esc_html( $hours ); ?></p>
						<div class="ff-footer-actions">
							<button type="button" class="ff-btn ff-btn-primary" data-open-booking><?php echo esc_html( $d_defaults['cta_text'] ?? 'رزرو وقت مشاوره' ); ?></button>
						</div>
						<p class="ff-footer-insta" dir="ltr" style="text-align:right;"><?php echo esc_html( $insta ); ?></p>
					</div>
				</div>

				<div class="ff-footer-bottom">
					<p><?php echo esc_html( $copyright ); ?></p>
					<p>طراحی اختصاصی و هماهنگ با وردپرس، المنتور و ووکامرس</p>
				</div>
			</div>
		</footer>
		<?php
	endif;
endif;
?>

<?php get_template_part( 'template-parts/mobile-drawer' ); ?>
<?php get_template_part( 'template-parts/booking-modal' ); ?>
<?php
if ( class_exists( 'WooCommerce' ) ) {
	get_template_part( 'template-parts/mini-cart-drawer' );
}
?>

<button type="button" id="ff-back-to-top" class="ff-back-to-top" aria-label="بازگشت به بالای صفحه" title="بازگشت به بالا">
	<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
