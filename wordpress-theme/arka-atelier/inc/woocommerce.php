<?php
/**
 * WooCommerce Integration & RTL/Toman Luxury Enhancements
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare WooCommerce HPOS & Cart/Checkout Compatibility
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

/**
 * Remove WooCommerce's outdated default layout/smallscreen CSS so our custom luxury CSS controls everything cleanly
 */
add_filter(
	'woocommerce_enqueue_styles',
	function ( $enqueue_styles ) {
		unset( $enqueue_styles['woocommerce-layout'] );
		unset( $enqueue_styles['woocommerce-smallscreen'] );
		return $enqueue_styles;
	}
);

/**
 * Replace default WooCommerce wrappers with clean theme containers
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action(
	'woocommerce_before_main_content',
	function () {
		echo '<main id="primary" class="ff-container ff-page-wrap ff-wc-main">';
	},
	10
);

add_action(
	'woocommerce_after_main_content',
	function () {
		echo '</main>';
	},
	10
);

/**
 * Persianize WooCommerce Breadcrumb Home Label
 */
add_filter(
	'woocommerce_breadcrumb_defaults',
	function ( $defaults ) {
		$defaults['home']      = 'صفحه اصلی';
		$defaults['delimiter'] = '<span class="ff-crumb-sep" aria-hidden="true"> / </span>';
		return $defaults;
	}
);

/**
 * Live AJAX Cart Count & Slide-Over Mini-Cart Fragment
 */
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

		ob_start();
		?>
		<span class="ff-cart-count" data-count="<?php echo esc_attr( $count ); ?>">
			<?php echo $count > 0 ? esc_html( ff_to_persian_digits( $count ) ) : ''; ?>
		</span>
		<?php
		$fragments['span.ff-cart-count'] = ob_get_clean();

		ob_start();
		ff_render_mini_cart_inner();
		$fragments['div.ff-mini-cart-inner'] = ob_get_clean();

		return $fragments;
	}
);

/**
 * Render Slide-Over Mini-Cart Inner Markup
 */
function ff_render_mini_cart_inner() {
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		return;
	}
	$items       = WC()->cart->get_cart();
	$d_defaults  = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
	$demo_slug   = $d_defaults['demo'] ?? 'beauty';
	$is_digital  = ( 'digital' === $demo_slug );
	$is_pharmacy = ( 'pharmacy' === $demo_slug );
	$threshold   = ! empty( $d_defaults['shipping_threshold'] ) ? (int) $d_defaults['shipping_threshold'] : 4500000;
	$subtotal    = (float) WC()->cart->get_subtotal();
	$remaining   = max( 0, $threshold - $subtotal );
	$percent     = $threshold > 0 ? min( 100, round( ( $subtotal / $threshold ) * 100 ) ) : 100;
	?>
	<div class="ff-mini-cart-inner">
		<?php if ( empty( $items ) ) : ?>
			<div class="ff-mini-cart-empty">
				<div class="ff-empty-icon" aria-hidden="true">
					<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
				</div>
				<h3>سبد خرید شما خالی است</h3>
				<p>
					<?php
					if ( $is_pharmacy ) {
						echo 'محصولات درموکازمتیک، مکمل‌های تغذیه‌ای و تجهیزات پزشکی را از داروخانه آنلاین آرکا انتخاب نمایید.';
					} elseif ( $is_digital ) {
						echo 'لپ‌تاپ‌ها، هدفون‌های استودیویی و تجهیزات دیجیتال را از فروشگاه آرکا انتخاب نمایید.';
					} else {
						echo 'محصولات مراقبت از پوست و مو را از فروشگاه مجموعه زیبایی آرکا انتخاب نمایید.';
					}
					?>
				</p>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ff-btn ff-btn-primary">مشاهده فروشگاه</a>
			</div>
		<?php else : ?>
			<div class="ff-shipping-meter">
				<p>
					<?php
					if ( $remaining <= 0 ) {
						echo 'سفارش شما مشمول ارسال رایگان اختصاصی شد.';
					} else {
						echo 'تنها ' . esc_html( ff_format_toman( $remaining ) ) . ' تا ارسال رایگان باقی است.';
					}
					?>
				</p>
				<div class="ff-progress-track"><div class="ff-progress-fill" style="width: <?php echo esc_attr( $percent ); ?>%;"></div></div>
			</div>

			<ul class="ff-mini-cart-items">
				<?php foreach ( $items as $cart_item_key => $cart_item ) : ?>
					<?php
					$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) {
						continue;
					}
					$product_permalink = $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '';
					?>
					<li class="ff-mini-cart-item">
						<div class="ff-mini-cart-thumb">
							<?php echo $_product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<div class="ff-mini-cart-info">
							<a href="<?php echo esc_url( $product_permalink ?: '#' ); ?>" class="ff-mini-cart-title">
								<?php echo wp_kses_post( $_product->get_name() ); ?>
							</a>
							<div class="ff-mini-cart-meta tabular-nums">
								<span>تعداد: <?php echo esc_html( ff_to_persian_digits( $cart_item['quantity'] ) ); ?></span>
								<span>·</span>
								<strong><?php echo wp_kses_post( WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ) ); ?></strong>
							</div>
						</div>
						<a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" class="ff-mini-cart-remove remove_from_cart_button" aria-label="حذف محصول" data-product_id="<?php echo esc_attr( $_product->get_id() ); ?>" data-cart_item_key="<?php echo esc_attr( $cart_item_key ); ?>">×</a>
					</li>
				<?php endforeach; ?>
			</ul>

			<div class="ff-mini-cart-footer">
				<div class="ff-mini-cart-subtotal">
					<span>جمع جزء</span>
					<strong class="tabular-nums"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></strong>
				</div>
				<div class="ff-mini-cart-actions">
					<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="ff-btn ff-btn-outline">مشاهده سبد خرید</a>
					<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="ff-btn ff-btn-primary">تسویه حساب</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Add Luxury Quantity Stepper Buttons (+/-) Around WooCommerce Quantity Inputs
 */
add_action(
	'woocommerce_before_quantity_input_field',
	function () {
		echo '<button type="button" class="ff-qty-btn ff-qty-plus" aria-label="افزایش تعداد">+</button>';
	}
);

add_action(
	'woocommerce_after_quantity_input_field',
	function () {
		echo '<button type="button" class="ff-qty-btn ff-qty-minus" aria-label="کاهش تعداد">−</button>';
	}
);

/**
 * Persianize Product Tabs & Checkout Fields
 */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		if ( isset( $tabs['description'] ) ) {
			$tabs['description']['title'] = 'توضیحات تکمیلی';
		}
		if ( isset( $tabs['additional_information'] ) ) {
			$tabs['additional_information']['title'] = 'مشخصات محصول';
		}
		if ( isset( $tabs['reviews'] ) ) {
			$tabs['reviews']['title'] = 'دیدگاه خریداران';
		}
		return $tabs;
	}
);

add_filter(
	'woocommerce_checkout_fields',
	function ( $fields ) {
		if ( isset( $fields['billing']['billing_first_name'] ) ) {
			$fields['billing']['billing_first_name']['label'] = 'نام';
		}
		if ( isset( $fields['billing']['billing_last_name'] ) ) {
			$fields['billing']['billing_last_name']['label'] = 'نام خانوادگی';
		}
		if ( isset( $fields['billing']['billing_phone'] ) ) {
			$fields['billing']['billing_phone']['label']       = 'شماره موبایل';
			$fields['billing']['billing_phone']['placeholder'] = '09123456789';
		}
		if ( isset( $fields['billing']['billing_postcode'] ) ) {
			$fields['billing']['billing_postcode']['label']       = 'کد پستی ۱۰ رقمی';
			$fields['billing']['billing_postcode']['placeholder'] = '1965432100';
		}
		if ( isset( $fields['order']['order_comments'] ) ) {
			$fields['order']['order_comments']['label']       = 'توضیحات سفارش یا هماهنگی ارسال (اختیاری)';
			$fields['order']['order_comments']['placeholder'] = 'در صورت نیاز به بسته‌بندی هدیه یا ساعت تحویل بنویسید...';
		}
		return $fields;
	}
);

/**
 * Format WooCommerce Prices with Persian Numerals
 */
add_filter(
	'wc_price',
	function ( $return ) {
		return ff_to_persian_digits( $return );
	}
);

add_filter(
	'loop_shop_columns',
	function () {
		return 3;
	}
);

/**
 * Customize Single Product Category Label Above Title
 */
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		if ( ! $product ) {
			return;
		}
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			echo '<p class="ff-kicker ff-product-kicker">' . esc_html( $terms[0]->name ) . '</p>';
		}
	},
	3
);
