<?php
/**
 * 404 Error Page Template
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="ff-container ff-page-wrap ff-404">
	<div class="ff-404-arch" aria-hidden="true">
		<svg viewBox="0 0 200 200" width="160" height="160">
			<path d="M 55 170 L 55 85 A 45 45 0 0 1 145 85 L 145 170" fill="none" stroke="var(--accent-gold)" stroke-width="1.5"/>
			<text x="100" y="112" text-anchor="middle" fill="var(--accent-primary)" font-size="36" font-weight="700">۴۰۴</text>
		</svg>
	</div>
	<h1 class="ff-page-title">صفحه مورد نظر در دسترس نیست</h1>
	<p class="ff-page-desc">نشانی وارد شده تغییر کرده یا وجود ندارد. می‌توانید به صفحه اصلی بازگردید یا در سایت جستجو کنید.</p>
	<div class="ff-hero-cta-row ff-center">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ff-btn ff-btn-primary">بازگشت به صفحه اصلی</a>
		<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="ff-btn ff-btn-outline">جستجو در سایت</a>
	</div>
</main>
<?php
get_footer();
