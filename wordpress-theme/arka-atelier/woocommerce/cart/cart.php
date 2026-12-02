<?php
/**
 * Modern Luxury WooCommerce Cart Page Template
 *
 * @package Arka_Atelier
 * @version 9.0.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );

$d_defaults = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$brand_name = $d_defaults['brand_name'] ?? 'مجموعه آرکا';
$threshold  = ! empty( $d_defaults['shipping_threshold'] ) ? (int) $d_defaults['shipping_threshold'] : 4500000;
$subtotal   = WC()->cart ? (float) WC()->cart->get_subtotal() : 0;
$remaining  = max( 0, $threshold - $subtotal );
$percent    = $threshold > 0 ? min( 100, round( ( $subtotal / $threshold ) * 100 ) ) : 100;
?>

<div class="ff-cart-layout">
	<form class="woocommerce-cart-form ff-cart-items-col" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
		<?php do_action( 'woocommerce_before_cart_table' ); ?>

		<div class="ff-shipping-meter ff-card-surface">
			<p>
				<?php
				if ( $remaining <= 0 ) {
					echo 'سفارش شما مشمول ارسال رایگان اختصاصی ' . esc_html( $brand_name ) . ' شد.';
				} else {
					echo 'تنها ' . esc_html( ff_format_toman( $remaining ) ) . ' دیگر تا ارسال رایگان باقی مانده است.';
				}
				?>
			</p>
			<div class="ff-progress-track"><div class="ff-progress-fill" style="width: <?php echo esc_attr( $percent ); ?>%;"></div></div>
		</div>

		<div class="shop_table shop_table_responsive cart woocommerce-cart-form__contents ff-cart-cards-list">
			<?php do_action( 'woocommerce_before_cart_contents' ); ?>

			<?php
			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
				$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
				$product_name = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );

				if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
					$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					?>
					<div class="woocommerce-cart-form__cart-item ff-cart-item-card <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
						<div class="ff-cart-item-thumb">
							<?php
							$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );
							if ( ! $product_permalink ) {
								echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							} else {
								printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
						</div>

						<div class="ff-cart-item-main">
							<div class="ff-cart-item-top">
								<div>
									<h3 class="ff-cart-item-title">
										<?php
										if ( ! $product_permalink ) {
											echo wp_kses_post( $product_name );
										} else {
											echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
										}
										?>
									</h3>
									<div class="ff-cart-item-meta">
										<?php
										do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );
										echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
											echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">پیش‌سفارش</p>', $product_id ) );
										}
										?>
										<span class="ff-unit-price tabular-nums">
											قیمت واحد: <?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</span>
									</div>
								</div>

								<div class="ff-cart-item-remove">
									<?php
									echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										'woocommerce_cart_item_remove_link',
										sprintf(
											'<a href="%s" class="remove ff-remove-btn" aria-label="%s" data-product_id="%s" data-product_sku="%s">×</a>',
											esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
											esc_attr( sprintf( 'حذف %s از سبد خرید', wp_strip_all_tags( $product_name ) ) ),
											esc_attr( $product_id ),
											esc_attr( $_product->get_sku() )
										),
										$cart_item_key
									);
									?>
								</div>
							</div>

							<div class="ff-cart-item-bottom">
								<div class="product-quantity" data-title="تعداد">
									<?php
									if ( $_product->is_sold_individually() ) {
										$min_quantity = 1;
										$max_quantity = 1;
									} else {
										$min_quantity = 0;
										$max_quantity = $_product->get_max_purchase_quantity();
									}

									$product_quantity = woocommerce_quantity_input(
										array(
											'input_name'   => "cart[{$cart_item_key}][qty]",
											'input_value'  => $cart_item['quantity'],
											'max_value'    => $max_quantity,
											'min_value'    => $min_quantity,
											'product_name' => $product_name,
										),
										$_product,
										false
									);
									echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									?>
								</div>

								<div class="product-subtotal ff-cart-item-subtotal tabular-nums" data-title="جمع">
									<?php
									echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									?>
								</div>
							</div>
						</div>
					</div>
					<?php
				}
			}
			?>

			<?php do_action( 'woocommerce_cart_contents' ); ?>
		</div>

		<div class="ff-cart-actions-bar">
			<?php if ( wc_coupons_enabled() ) : ?>
				<div class="coupon ff-coupon-box">
					<label for="coupon_code" class="screen-reader-text">کد تخفیف:</label>
					<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="کد تخفیف دارید؟ وارد کنید" />
					<button type="submit" class="ff-btn ff-btn-outline" name="apply_coupon" value="اعمال کد تخفیف">اعمال کد</button>
					<?php do_action( 'woocommerce_cart_coupon' ); ?>
				</div>
			<?php endif; ?>

			<button type="submit" class="ff-btn ff-btn-outline" name="update_cart" value="بروزرسانی سبد خرید">بروزرسانی سبد خرید</button>
			<?php do_action( 'woocommerce_cart_actions' ); ?>
			<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
		</div>

		<?php do_action( 'woocommerce_after_cart_contents' ); ?>
		<?php do_action( 'woocommerce_after_cart_table' ); ?>
	</form>

	<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

	<aside class="cart-collaterals ff-cart-summary-col">
		<div class="ff-cart-summary-card">
			<?php do_action( 'woocommerce_cart_collaterals' ); ?>
		</div>
	</aside>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
