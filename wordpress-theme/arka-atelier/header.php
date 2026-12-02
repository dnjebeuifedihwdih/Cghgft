<?php
/**
 * Theme Header (Elementor Pro, Free Elementor Header Builder, and Customizer Fallback)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script>
		(function() {
			try {
				if (localStorage.getItem('ff_salon_theme') === 'dark') {
					document.documentElement.classList.add('dark');
				}
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ff-body' ); ?>>
<?php wp_body_open(); ?>

<?php
$editing_header_part = is_singular( 'ff_theme_part' ) && 'header' === get_post_meta( get_queried_object_id(), '_ff_part_location', true );

if ( ! $editing_header_part ) :
	$rendered_pro      = function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' );
	$rendered_free_el  = ! $rendered_pro && function_exists( 'ff_render_elementor_theme_part' ) && ff_render_elementor_theme_part( 'header' );

	if ( ! $rendered_pro && ! $rendered_free_el ) :
		$d_defaults  = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$show_search = get_theme_mod( 'ff_header_show_search', true );
		$show_theme  = get_theme_mod( 'ff_header_show_theme', true );
		$show_cart   = get_theme_mod( 'ff_header_show_cart', true );
		$cta_label   = get_theme_mod( 'ff_header_cta_text', $d_defaults['cta_text'] ?? 'رزرو نوبت' );
		?>
		<header class="ff-header" id="ff-site-header">
			<div class="ff-container ff-header-inner">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ff-brand-wordmark">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} else {
						echo esc_html( get_bloginfo( 'name' ) ?: ( $d_defaults['brand_name'] ?? 'مجموعه زیبایی آرکا' ) );
					}
					?>
				</a>

				<nav class="ff-desktop-nav" aria-label="منوی اصلی">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'ff-nav-list',
							'fallback_cb'    => 'ff_fallback_primary_menu',
							'depth'          => 2,
						)
					);
					?>
				</nav>

				<div class="ff-header-actions">
					<?php if ( $show_search ) : ?>
						<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="ff-icon-btn" aria-label="جستجو" title="جستجو">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
						</a>
					<?php endif; ?>

					<?php if ( $show_theme ) : ?>
						<button type="button" id="ff-theme-toggle" class="ff-icon-btn" aria-label="تغییر تم روشن و تیره" title="تغییر تم">
							<svg class="ff-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
							<svg class="ff-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
						</button>
					<?php endif; ?>

					<?php if ( $show_cart && class_exists( 'WooCommerce' ) ) : ?>
						<?php $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
						<button type="button" id="ff-open-mini-cart" class="ff-icon-btn ff-cart-link" aria-label="سبد خرید" title="سبد خرید">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
							<span class="ff-cart-count" data-count="<?php echo esc_attr( $cart_count ); ?>">
								<?php echo $cart_count > 0 ? esc_html( ff_to_persian_digits( $cart_count ) ) : ''; ?>
							</span>
						</button>
					<?php endif; ?>

					<?php if ( $cta_label ) : ?>
						<button type="button" class="ff-btn ff-btn-primary ff-hide-mobile" data-open-booking>
							<?php echo esc_html( $cta_label ); ?>
						</button>
					<?php endif; ?>

					<button type="button" id="ff-mobile-menu-open" class="ff-icon-btn ff-show-mobile" aria-label="باز کردن منو">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
					</button>
				</div>
			</div>
		</header>
		<?php
	endif;
endif;
