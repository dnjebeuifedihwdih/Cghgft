<?php
/**
 * Mobile Navigation Drawer Template Part
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$d_defaults = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
?>
<div id="ff-mobile-drawer" class="ff-drawer-backdrop" hidden>
	<aside class="ff-drawer-panel" aria-label="منوی موبایل">
		<div class="ff-drawer-header">
			<span class="ff-brand-wordmark"><?php echo esc_html( get_bloginfo( 'name' ) ?: ( $d_defaults['brand_name'] ?? 'مجموعه زیبایی آرکا' ) ); ?></span>
			<button type="button" id="ff-mobile-menu-close" class="ff-icon-btn" aria-label="بستن منو">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
			</button>
		</div>

		<nav class="ff-mobile-nav">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'ff-mobile-nav-list',
					'fallback_cb'    => 'ff_fallback_primary_menu',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="ff-drawer-footer">
			<button type="button" class="ff-btn ff-btn-primary ff-btn-full" data-open-booking>
				<?php echo esc_html( $d_defaults['cta_text'] ?? 'رزرو آنلاین نوبت' ); ?>
			</button>
		</div>
	</aside>
</div>
