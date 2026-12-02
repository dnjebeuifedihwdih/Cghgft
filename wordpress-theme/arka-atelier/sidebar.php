<?php
/**
 * Sidebar Template
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside id="secondary" class="ff-sidebar" aria-label="ستون کناری">
	<?php if ( is_active_sidebar( 'ff-main-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'ff-main-sidebar' ); ?>
	<?php else : ?>
		<div class="ff-card ff-card-pad">
			<h3>جستجو در سایت</h3>
			<?php get_search_form(); ?>
		</div>
		<div class="ff-card ff-card-pad">
			<h3>رزرو مشاوره و نوبت</h3>
			<p class="ff-card-excerpt">برای انتخاب خدمات عروس، رنگ مو یا فیشیال بالینی نوبت خود را ثبت کنید.</p>
			<button type="button" class="ff-btn ff-btn-primary ff-btn-full" data-open-booking>رزرو آنلاین نوبت</button>
		</div>
	<?php endif; ?>
</aside>
