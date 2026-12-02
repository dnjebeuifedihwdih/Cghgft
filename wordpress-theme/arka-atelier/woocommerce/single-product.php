<?php
/**
 * WooCommerce Single Product Template (Elementor Pro & Luxury Layout Compatible)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
	get_footer();
	return;
}
?>
<main id="primary" class="ff-container ff-page-wrap ff-wc-main ff-wc-single-wrap">
	<div class="ff-wc-breadcrumbs">
		<?php
		if ( function_exists( 'woocommerce_breadcrumb' ) ) {
			woocommerce_breadcrumb();
		}
		?>
	</div>

	<?php while ( have_posts() ) : the_post(); ?>
		<?php wc_get_template_part( 'content', 'single-product' ); ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
