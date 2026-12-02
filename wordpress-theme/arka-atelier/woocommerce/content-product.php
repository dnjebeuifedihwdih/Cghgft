<?php
/**
 * WooCommerce Product Card Template (content-product.php)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$is_dig    = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();
$cats      = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
$cat_label = ! is_wp_error( $cats ) && ! empty( $cats ) ? $cats[0] : ( $is_dig ? 'تجهیزات دیجیتال' : 'مراقبت تخصصی' );
?>
<li <?php wc_product_class( 'ff-card ff-product-card', $product ); ?>>
	<a href="<?php the_permalink(); ?>" class="ff-card-media">
		<?php
		if ( has_post_thumbnail() ) {
			echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			echo '<img src="' . esc_url( ff_asset_image( $is_dig ? 'digital_laptop_pro.jpg' : 'product_luxury_elixir.jpg' ) ) . '" alt="' . esc_attr( get_the_title() ) . '" loading="lazy">';
		}
		?>
	</a>

	<div class="ff-card-body">
		<p class="ff-meta-line">
			<span><?php echo esc_html( $cat_label ); ?></span>
			<span aria-hidden="true">·</span>
			<span><?php echo $product->is_in_stock() ? 'موجود' : 'ناموجود'; ?></span>
		</p>

		<h2 class="ff-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<div class="ff-card-footer">
			<span class="ff-price-text tabular-nums">
				<?php echo wp_kses_post( $product->get_price_html() ); ?>
			</span>
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</div>
</li>
