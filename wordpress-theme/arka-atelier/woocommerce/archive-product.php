<?php
/**
 * WooCommerce Shop Archive Template
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<?php $d_wc_defaults = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array(); ?>
<main id="primary" class="ff-container ff-page-wrap ff-wc-main">
	<header class="ff-page-header">
		<p class="ff-kicker"><?php echo esc_html( $d_wc_defaults['wc_kicker'] ?? 'فروشگاه تخصصی آتلیه' ); ?></p>
		<h1 class="ff-page-title"><?php woocommerce_page_title(); ?></h1>
		<?php do_action( 'woocommerce_archive_description' ); ?>
	</header>

	<?php
	$product_cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
		)
	);
	if ( ! is_wp_error( $product_cats ) && ! empty( $product_cats ) ) :
		?>
		<div class="ff-filter-bar" aria-label="دسته‌بندی محصولات">
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ff-filter-tab <?php echo is_shop() && ! is_product_category() ? 'is-active' : ''; ?>">همه محصولات</a>
			<?php foreach ( $product_cats as $cat ) : ?>
				<?php if ( 'uncategorized' === $cat->slug ) continue; ?>
				<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="ff-filter-tab <?php echo is_product_category( $cat->slug ) ? 'is-active' : ''; ?>">
					<?php echo esc_html( $cat->name ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( woocommerce_product_loop() ) : ?>
		<div class="ff-wc-toolbar">
			<?php do_action( 'woocommerce_before_shop_loop' ); ?>
		</div>

		<?php woocommerce_product_loop_start(); ?>
		<?php
		if ( wc_get_loop_prop( 'total' ) ) {
			while ( have_posts() ) {
				the_post();
				do_action( 'woocommerce_shop_loop' );
				wc_get_template_part( 'content', 'product' );
			}
		}
		?>
		<?php woocommerce_product_loop_end(); ?>

		<div class="ff-pagination">
			<?php do_action( 'woocommerce_after_shop_loop' ); ?>
		</div>
	<?php else : ?>
		<?php do_action( 'woocommerce_no_products_found' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
