<?php
/**
 * Slide-Over WooCommerce Mini-Cart Drawer
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="ff-mini-cart-drawer" class="ff-drawer-backdrop ff-drawer-left" hidden>
	<aside class="ff-drawer-panel ff-mini-cart-panel" aria-label="سبد خرید">
		<div class="ff-drawer-header">
			<span class="ff-brand-wordmark"><?php echo ( function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo() ) ? 'سبد خرید آرکا دیجیتال' : 'سبد خرید آتلیه'; ?></span>
			<button type="button" id="ff-mini-cart-close" class="ff-icon-btn" aria-label="بستن سبد خرید">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
			</button>
		</div>

		<div class="ff-mini-cart-body">
			<?php ff_render_mini_cart_inner(); ?>
		</div>
	</aside>
</div>
