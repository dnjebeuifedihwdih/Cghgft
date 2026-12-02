<?php
/**
 * Modern Empty Cart Page Template
 *
 * @package Arka_Atelier
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_cart_is_empty' );
$d_defaults = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$is_digital = ( 'digital' === ( $d_defaults['demo'] ?? 'beauty' ) );
?>
<div class="ff-empty-cart-box">
	<div class="ff-empty-icon" aria-hidden="true">
		<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
	</div>
	<h2>سبد خرید شما در حال حاضر خالی است</h2>
	<p>
		<?php
		echo $is_digital
			? 'برای انتخاب لپ‌تاپ‌ها، هدفون‌های استودیویی و تجهیزات هوشمند فروشگاه دیجیتال آرکا از فروشگاه بازدید نمایید.'
			: 'برای انتخاب سرم‌ها، ماسک‌های مو و محصولات مراقبتی تخصصی مجموعه زیبایی آرکا از فروشگاه بازدید نمایید.';
		?>
	</p>
	<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
		<a class="ff-btn ff-btn-primary ff-btn-lg" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
			بازگشت به فروشگاه محصولات
		</a>
	<?php endif; ?>
</div>
