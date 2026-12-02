<?php
/**
 * One-Click WordPress Demo Selector & Importer (Arka Beauty Atelier vs Arka Digital Liquid Glass)
 *
 * Allows site administrators to pick between:
 *  1) مجموعه زیبایی آرکا (دموی اصلی پیش‌فرض)
 *  2) فروشگاه کالای دیجیتال آرکا (لیکویید گلس)
 * and automatically installs pages, Elementor layouts, Header/Footer, menu, customizer theme_mods,
 * starter journal articles, and WooCommerce sample products with real images.
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Top-Level Admin Menu & Appearance Submenu for Demo Selection
 */
add_action(
	'admin_menu',
	function () {
		add_menu_page(
			'نصب دموهای آرکا',
			'دموهای آرکا',
			'manage_options',
			'arka-demo-importer',
			'ff_render_demo_importer_page',
			'dashicons-images-alt2',
			26
		);

		add_theme_page(
			'انتخاب و نصب دموی آرکا',
			'نصب دموهای آرکا',
			'manage_options',
			'arka-demo-importer',
			'ff_render_demo_importer_page'
		);
	}
);

/**
 * Set Flag on Theme Switch to Show Welcome Onboarding Notice
 */
add_action(
	'after_switch_theme',
	function () {
		update_option( 'ff_show_demo_welcome_notice', 1 );
	}
);

/**
 * Dismissible Admin Onboarding Notice Linking to Demo Selector
 */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && false !== strpos( (string) $screen->id, 'arka-demo-importer' ) ) {
			return;
		}

		if ( isset( $_GET['arka_dismiss_welcome'] ) ) {
			check_admin_referer( 'arka_dismiss_notice' );
			delete_option( 'ff_show_demo_welcome_notice' );
			return;
		}

		if ( ! get_option( 'ff_show_demo_welcome_notice' ) ) {
			return;
		}

		$demo_url    = admin_url( 'admin.php?page=arka-demo-importer' );
		$dismiss_url = wp_nonce_url( add_query_arg( 'arka_dismiss_welcome', '1' ), 'arka_dismiss_notice' );
		?>
		<div class="notice notice-info" style="padding:14px 18px;border-right:4px solid #0F766E;">
			<p style="font-size:14px;margin:0 0 8px;">
				<strong>به قالب سه‌دمویی آرکا خوش آمدید!</strong>
				این قالب دارای ۳ دموی کامل و مجزا است: <strong>مجموعه زیبایی آرکا</strong>، <strong>فروشگاه کالای دیجیتال (لیکویید گلس)</strong> و <strong>داروخانه آنلاین و کلینیکی آرکا</strong>.
			</p>
			<p style="margin:0;">
				<a href="<?php echo esc_url( $demo_url ); ?>" class="button button-primary">انتخاب و نصب دمو با یک کلیک</a>
				<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button button-secondary" style="margin-right:6px;">بستن پیام</a>
			</p>
		</div>
		<?php
	}
);

/**
 * Sideload a Theme Asset Image into WP Media Library Once (Cached by _arka_asset_file)
 */
function ff_sideload_theme_asset_attachment( $filename ) {
	$filename = sanitize_file_name( basename( (string) $filename ) );
	if ( ! $filename ) {
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => '_arka_asset_file',
			'meta_value'     => $filename,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$source_path = FF_THEME_DIR . '/assets/images/' . $filename;
	if ( ! file_exists( $source_path ) ) {
		return 0;
	}

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) ) {
		return 0;
	}

	$dest_name = wp_unique_filename( $upload_dir['path'], $filename );
	$dest_path = trailingslashit( $upload_dir['path'] ) . $dest_name;

	if ( ! @copy( $source_path, $dest_path ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $dest_path );
	$attach_id = wp_insert_attachment(
		array(
			'guid'           => trailingslashit( $upload_dir['url'] ) . $dest_name,
			'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
			'post_title'     => sanitize_text_field( pathinfo( $filename, PATHINFO_FILENAME ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$dest_path
	);

	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$attach_data = wp_generate_attachment_metadata( $attach_id, $dest_path );
	if ( ! empty( $attach_data ) ) {
		wp_update_attachment_metadata( $attach_id, $attach_data );
	}
	update_post_meta( $attach_id, '_arka_asset_file', $filename );

	return (int) $attach_id;
}

/**
 * Synchronize WooCommerce Product & Category Visibility for Active Demo
 */
function ff_sync_demo_woocommerce_visibility( $demo ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$all_demos   = array( 'beauty', 'digital', 'pharmacy' );
	$demo        = in_array( $demo, $all_demos, true ) ? $demo : 'beauty';
	$other_demos = array_values( array_diff( $all_demos, array( $demo ) ) );

	// 1. Draft products belonging to BOTH inactive demos
	$other_ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => array( 'publish', 'pending', 'private' ),
			'posts_per_page' => -1,
			'meta_key'       => '_arka_demo_group',
			'meta_value'     => $other_demos,
			'meta_compare'   => 'IN',
			'fields'         => 'ids',
		)
	);
	foreach ( $other_ids as $oid ) {
		wp_update_post(
			array(
				'ID'          => (int) $oid,
				'post_status' => 'draft',
			)
		);
	}

	// 2. Re-publish existing products belonging to the active demo
	$active_ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => array( 'draft', 'pending' ),
			'posts_per_page' => -1,
			'meta_key'       => '_arka_demo_group',
			'meta_value'     => $demo,
			'fields'         => 'ids',
		)
	);
	foreach ( $active_ids as $aid ) {
		wp_update_post(
			array(
				'ID'          => (int) $aid,
				'post_status' => 'publish',
			)
		);
	}

	// 3. Recount product_cat taxonomy & purge WC caches so inactive demo categories disappear
	$cat_tids = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'fields'     => 'tt_ids',
		)
	);
	if ( ! is_wp_error( $cat_tids ) && ! empty( $cat_tids ) ) {
		wp_update_term_count_now( array_map( 'intval', $cat_tids ), 'product_cat' );
	}
	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}
	if ( class_exists( 'WC_Cache_Helper' ) ) {
		WC_Cache_Helper::invalidate_cache_group( 'products' );
	}
}

/**
 * Install / Switch Sample WooCommerce Products for Selected Demo Without Duplicates
 */
function ff_import_demo_woocommerce_products( $demo ) {
	if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) {
		return 0;
	}

	$imported = 0;
	ff_sync_demo_woocommerce_visibility( $demo );

	$data = ff_get_demo_theme_defaults( $demo );
	if ( empty( $data['products'] ) || ! is_array( $data['products'] ) ) {
		return 0;
	}

	foreach ( $data['products'] as $p ) {
		$sku        = sanitize_text_field( $p['sku'] );
		$existing   = wc_get_product_id_by_sku( $sku );
		$product    = $existing ? wc_get_product( $existing ) : new WC_Product_Simple();
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			$product = new WC_Product_Simple();
		}

		$product->set_name( sanitize_text_field( $p['title'] ) );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_sku( $sku );
		$product->set_regular_price( (string) $p['price'] );
		$product->set_price( (string) $p['price'] );
		$product->set_short_description( wp_kses_post( $p['short'] ) );
		$product->set_description( wp_kses_post( $p['desc'] ) );
		$product->set_stock_status( 'instock' );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( 18 );

		$cat_name = sanitize_text_field( $p['cat'] );
		if ( $cat_name ) {
			$term = term_exists( $cat_name, 'product_cat' );
			if ( ! $term ) {
				$term = wp_insert_term( $cat_name, 'product_cat' );
			}
			if ( ! is_wp_error( $term ) && ! empty( $term['term_id'] ) ) {
				$product->set_category_ids( array( (int) $term['term_id'] ) );
			}
		}

		$attach_id = ff_sideload_theme_asset_attachment( $p['img'] );
		if ( $attach_id ) {
			$product->set_image_id( $attach_id );
		}

		$product_id = $product->save();
		if ( $product_id ) {
			update_post_meta( $product_id, '_arka_demo_group', $demo );
			$imported++;
		}
	}

	ff_sync_demo_woocommerce_visibility( $demo );
	return $imported;
}

/**
 * Install Starter Blog Articles for the Chosen Demo with Strict Demo Isolation
 */
function ff_import_demo_blog_posts( $demo ) {
	$all_demos   = array( 'beauty', 'digital', 'pharmacy' );
	$demo        = in_array( $demo, $all_demos, true ) ? $demo : 'beauty';
	$other_demos = array_values( array_diff( $all_demos, array( $demo ) ) );

	// 1. Draft blog posts belonging to BOTH inactive demos so journal articles never mix
	$other_posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => array( 'publish', 'pending', 'private' ),
			'posts_per_page' => -1,
			'meta_key'       => '_arka_demo_group',
			'meta_value'     => $other_demos,
			'meta_compare'   => 'IN',
			'fields'         => 'ids',
		)
	);
	foreach ( $other_posts as $opid ) {
		wp_update_post( array( 'ID' => (int) $opid, 'post_status' => 'draft' ) );
	}

	// Draft default WP "Hello World / سلام دنیا!" sample post if still published
	$default_hello = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'name'           => 'hello-world',
			'posts_per_page' => 2,
			'fields'         => 'ids',
		)
	);
	foreach ( $default_hello as $hid ) {
		if ( ! get_post_meta( (int) $hid, '_arka_demo_group', true ) ) {
			wp_update_post( array( 'ID' => (int) $hid, 'post_status' => 'draft' ) );
		}
	}

	// Tag and draft any previously imported untagged posts belonging to other demos
	foreach ( $other_demos as $od ) {
		$other_data = ff_get_demo_theme_defaults( $od );
		if ( ! empty( $other_data['blog_posts'] ) ) {
			foreach ( $other_data['blog_posts'] as $obp ) {
				$matched = get_posts(
					array(
						'post_type'      => 'post',
						'post_status'    => array( 'publish', 'pending' ),
						'title'          => $obp['title'],
						'posts_per_page' => -1,
						'fields'         => 'ids',
					)
				);
				foreach ( $matched as $mid ) {
					update_post_meta( (int) $mid, '_arka_demo_group', $od );
					wp_update_post( array( 'ID' => (int) $mid, 'post_status' => 'draft' ) );
				}
			}
		}
	}

	// 2. Import or re-publish starter articles for the active demo with matching featured image
	$d = ff_get_demo_theme_defaults( $demo );
	if ( ! empty( $d['blog_posts'] ) ) {
		if ( 'pharmacy' === $demo ) {
			$thumb_files = array( 'pharmacy-supplements-jar.jpg', 'pharmacy-serum-vitamin.jpg', 'pharmacy-hero-interior.jpg' );
		} elseif ( 'digital' === $demo ) {
			$thumb_files = array( 'digital_laptop_pro.jpg', 'digital_studio_setup.jpg' );
		} else {
			$thumb_files = array( 'service_skincare_facial.jpg', 'service_hair_coloring.jpg' );
		}

		foreach ( $d['blog_posts'] as $idx => $bp ) {
			$existing = get_posts(
				array(
					'post_type'      => 'post',
					'post_status'    => array( 'publish', 'draft', 'pending' ),
					'title'          => $bp['title'],
					'posts_per_page' => 1,
					'fields'         => 'ids',
				)
			);

			if ( ! empty( $existing ) ) {
				$post_id = (int) $existing[0];
				wp_update_post( array( 'ID' => $post_id, 'post_status' => 'publish' ) );
			} else {
				$cat_id = 0;
				$term   = term_exists( $bp['cat'], 'category' );
				if ( ! $term ) {
					$term = wp_insert_term( $bp['cat'], 'category' );
				}
				if ( ! is_wp_error( $term ) && ! empty( $term['term_id'] ) ) {
					$cat_id = (int) $term['term_id'];
				}
				$post_id = wp_insert_post(
					array(
						'post_title'    => $bp['title'],
						'post_excerpt'  => $bp['excerpt'],
						'post_content'  => '<p>' . esc_html( $bp['excerpt'] ) . '</p><p>این مقاله راهنمای رسمی ' . esc_html( $d['brand_name'] ) . ' برای آشنایی با استانداردهای تخصصی، انتخاب آگاهانه و نگهداری اصولی است.</p>',
						'post_status'   => 'publish',
						'post_type'     => 'post',
						'post_category' => $cat_id ? array( $cat_id ) : array(),
					)
				);
			}

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, '_arka_demo_group', $demo );
				$thumb_file = $thumb_files[ $idx % count( $thumb_files ) ];
				$thumb_id   = ff_sideload_theme_asset_attachment( $thumb_file );
				if ( $thumb_id && ! has_post_thumbnail( $post_id ) ) {
					set_post_thumbnail( $post_id, $thumb_id );
				}
			}
		}
	}

	// 3. Recount categories so inactive demo categories disappear cleanly
	$cat_tids = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => false,
			'fields'     => 'tt_ids',
		)
	);
	if ( ! is_wp_error( $cat_tids ) && ! empty( $cat_tids ) ) {
		wp_update_term_count_now( array_map( 'intval', $cat_tids ), 'category' );
	}
}

/**
 * Handle Form Submission: One-Click Install / Switch Demo
 */
add_action(
	'admin_post_ff_install_demo',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'دسترسی غیرمجاز' );
		}
		check_admin_referer( 'ff_install_demo_action', 'ff_demo_nonce' );

		$raw_demo        = isset( $_POST['demo_id'] ) ? sanitize_key( wp_unslash( $_POST['demo_id'] ) ) : 'beauty';
		$demo            = in_array( $raw_demo, array( 'beauty', 'digital', 'pharmacy' ), true ) ? $raw_demo : 'beauty';
		$import_products = ! empty( $_POST['import_wc_products'] );

		update_option( 'ff_active_demo', $demo );
		delete_option( 'ff_show_demo_welcome_notice' );

		$d = ff_get_demo_theme_defaults( $demo );

		// 1. Update Site Identity & Theme Customizer Mods
		update_option( 'blogname', $d['brand_name'] );
		update_option( 'blogdescription', $d['tagline'] );

		set_theme_mod( 'ff_header_cta_text', $d['cta_text'] );
		set_theme_mod( 'ff_salon_address', $d['address'] );
		set_theme_mod( 'ff_salon_phone', $d['phone'] );
		set_theme_mod( 'ff_salon_mobile', $d['mobile'] );
		set_theme_mod( 'ff_salon_email', $d['email'] );
		set_theme_mod( 'ff_salon_hours', $d['hours'] );
		set_theme_mod( 'ff_salon_insta', $d['insta'] );
		set_theme_mod( 'ff_footer_bio', $d['footer_bio'] );
		set_theme_mod( 'ff_footer_copyright', $d['copyright'] );

		set_theme_mod( 'ff_hero_kicker', $d['hero_kicker'] );
		set_theme_mod( 'ff_hero_title', $d['hero_title'] );
		set_theme_mod( 'ff_hero_subtitle', $d['hero_subtitle'] );
		set_theme_mod( 'ff_hero_btn_primary', $d['hero_btn_pri'] );
		set_theme_mod( 'ff_hero_btn_secondary', $d['hero_btn_sec'] );
		set_theme_mod( 'ff_hero_image', ff_asset_image( $d['hero_img'] ) );

		foreach ( $d['metrics'] as $idx => $metric ) {
			$i = $idx + 1;
			set_theme_mod( "ff_metric_{$i}_val", $metric[0] );
			set_theme_mod( "ff_metric_{$i}_lbl", $metric[1] );
		}

		set_theme_mod( 'ff_founder_kicker', $d['founder_kicker'] );
		set_theme_mod( 'ff_founder_title', $d['founder_title'] );
		set_theme_mod( 'ff_founder_desc', $d['founder_desc'] );
		set_theme_mod( 'ff_founder_image', ff_asset_image( $d['founder_img'] ) );

		// 2. Rebuild Starter Pages & Navigation Menu
		if ( function_exists( 'ff_atelier_create_starter_pages' ) ) {
			ff_atelier_create_starter_pages( true, $demo );
		}

		// 3. Sync Elementor Global Kit + Rebuild All Elementor Pages & Header/Footer
		if ( function_exists( 'ff_ensure_elementor_cpt_support' ) ) {
			ff_ensure_elementor_cpt_support();
		}
		if ( function_exists( 'ff_sync_elementor_global_kit' ) ) {
			ff_sync_elementor_global_kit( true, $demo );
		}
		if ( function_exists( 'ff_atelier_seed_elementor_defaults' ) ) {
			ff_atelier_seed_elementor_defaults( true, $demo );
		}

		// 4. WooCommerce Sample Products & Strict Visibility Sync + Blog Posts Isolation
		$wc_count = 0;
		if ( class_exists( 'WooCommerce' ) ) {
			if ( $import_products ) {
				$wc_count = ff_import_demo_woocommerce_products( $demo );
			} else {
				ff_sync_demo_woocommerce_visibility( $demo );
			}
		}
		ff_import_demo_blog_posts( $demo );

		// 5. Flush Elementor disk CSS, WP object cache & rewrite rules
		if ( function_exists( 'ff_clear_elementor_caches' ) ) {
			ff_clear_elementor_caches( 0 );
		}
		wp_cache_flush();
		flush_rewrite_rules();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'arka-demo-importer',
					'arka_imported' => $demo,
					'wc_count'      => $wc_count,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}
);

/**
 * Render the Admin Demo Selector & Importer Screen
 */
function ff_render_demo_importer_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$active_demo    = ff_get_active_demo();
	$has_elementor  = did_action( 'elementor/loaded' );
	$has_wc         = class_exists( 'WooCommerce' );
	$imported_demo  = isset( $_GET['arka_imported'] ) ? sanitize_key( $_GET['arka_imported'] ) : '';
	$wc_count       = isset( $_GET['wc_count'] ) ? absint( $_GET['wc_count'] ) : 0;
	?>
	<div class="wrap" style="max-width:1160px;margin-top:20px;">
		<h1 style="font-size:24px;font-weight:700;margin-bottom:6px;">انتخاب و نصب دموهای آرکا</h1>
		<p style="color:#475569;margin-top:0;margin-bottom:20px;">
			هنگام راه‌اندازی سایت، دموی مورد نظر خود را انتخاب کنید. تمامی برگه‌ها، هدر و فوتر المنتوری، منوها، رنگ‌بندی سراسری و محصولات ووکامرس متناسب با دموی انتخابی تنظیم می‌شوند.
		</p>

		<?php if ( $imported_demo ) : ?>
			<div class="notice notice-success is-dismissible" style="padding:12px 16px;">
				<p style="margin:0;font-size:14px;">
					<strong>نصب موفقیت‌آمیز:</strong>
					<?php
					if ( 'pharmacy' === $imported_demo ) {
						echo 'دموی «داروخانه آنلاین و کلینیکی آرکا» با موفقیت فعال شد.';
					} elseif ( 'digital' === $imported_demo ) {
						echo 'دموی «فروشگاه کالای دیجیتال آرکا (لیکویید گلس)» با موفقیت فعال شد.';
					} else {
						echo 'دموی اصلی «مجموعه زیبایی آرکا» با موفقیت فعال شد.';
					}
					if ( $wc_count > 0 ) {
						echo ' (' . esc_html( ff_to_persian_digits( $wc_count ) ) . ' محصول ووکامرس نصب و فعال شد)';
					}
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button button-secondary" style="margin-right:10px;">مشاهده سایت</a>
				</p>
			</div>
		<?php endif; ?>

		<!-- Plugin Readiness Check (WP Admin Only) -->
		<div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:24px;padding:14px 18px;background:#fff;border:1px solid #dcdcde;border-radius:10px;align-items:center;">
			<strong style="margin-left:8px;">وضعیت افزونه‌های هماهنگ:</strong>
			<span style="padding:4px 10px;border-radius:6px;font-size:12px;background:<?php echo $has_elementor ? '#dcfce7;color:#166534;' : '#fef3c7;color:#92400e;'; ?>">
				Elementor: <?php echo $has_elementor ? 'فعال و آماده' : 'نصب نشده (نصب از افزودن افزونه توصیه می‌شود)'; ?>
			</span>
			<span style="padding:4px 10px;border-radius:6px;font-size:12px;background:<?php echo $has_wc ? '#dcfce7;color:#166534;' : '#fef3c7;color:#92400e;'; ?>">
				WooCommerce: <?php echo $has_wc ? 'فعال و آماده' : 'نصب نشده (برای فروشگاه فعال نمایید)'; ?>
			</span>
		</div>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(310px,1fr));gap:22px;">
			<!-- Demo 1: Beauty Atelier (Primary Default) -->
			<div style="background:#fff;border:2px solid <?php echo 'beauty' === $active_demo ? '#7a2e3a' : '#dcdcde'; ?>;border-radius:14px;overflow:hidden;box-shadow:0 10px 26px -14px rgba(0,0,0,0.12);display:flex;flex-direction:column;">
				<div style="aspect-ratio:16/9;overflow:hidden;background:#f2efe9;position:relative;">
					<img src="<?php echo esc_url( ff_asset_image( 'hero_salon_atelier.jpg' ) ); ?>" alt="مجموعه زیبایی آرکا" style="width:100%;height:100%;object-fit:cover;display:block;">
					<?php if ( 'beauty' === $active_demo ) : ?>
						<span style="position:absolute;top:12px;right:12px;background:#7a2e3a;color:#fff;padding:4px 12px;border-radius:8px;font-size:12px;font-weight:600;">دموی فعال فعلی</span>
					<?php else : ?>
						<span style="position:absolute;top:12px;right:12px;background:#1e293b;color:#fff;padding:4px 12px;border-radius:8px;font-size:12px;font-weight:600;">دموی اصلی</span>
					<?php endif; ?>
				</div>
				<div style="padding:20px;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:16px;">
					<div>
						<h2 style="margin:0 0 8px;font-size:18px;font-weight:700;">مجموعه زیبایی آرکا (دموی اصلی)</h2>
						<p style="color:#475569;font-size:13px;line-height:1.7;margin:0 0 12px;">
							طراحی لوکس ادیتوریال عاجی و رز شرابی ویژه آتلیه‌های زیبایی، خدمات تخصصی عروس، بالیاژ و مراقبت پوست با رزرواسیون آنلاین، گالری نمونه‌کارها، المنتور ۱۰۰٪ قابل ویرایش و فروشگاه مراقبتی ووکامرس.
						</p>
						<ul style="margin:0;padding-right:18px;color:#334155;font-size:12.5px;line-height:1.9;">
							<li>پالت رنگی عاجی و رز شرابی با پشتیبانی کامل تم روشن و تیره</li>
							<li>۶ خدمت تخصصی زیبایی + ۴ پروژه نمونه‌کار + ۴ محصول مراقبتی ووکامرس</li>
							<li>هدر، فوتر و تمامی برگه‌ها به‌صورت کانتینری در المنتور</li>
						</ul>
					</div>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="ff_install_demo">
						<input type="hidden" name="demo_id" value="beauty">
						<?php wp_nonce_field( 'ff_install_demo_action', 'ff_demo_nonce' ); ?>
						<?php if ( $has_wc ) : ?>
							<label style="display:flex;align-items:center;gap:8px;margin-bottom:12px;font-size:13px;">
								<input type="checkbox" name="import_wc_products" value="1" checked>
								افزودن خودکار ۴ محصول مراقبتی نمونه در ووکامرس
							</label>
						<?php endif; ?>
						<button type="submit" class="button button-primary button-hero" style="width:100%;text-align:center;background:#7a2e3a;border-color:#7a2e3a;">
							<?php echo 'beauty' === $active_demo ? 'بازسازی و نصب مجدد دموی مجموعه زیبایی آرکا' : 'انتخاب و نصب دموی مجموعه زیبایی آرکا'; ?>
						</button>
					</form>
				</div>
			</div>

			<!-- Demo 2: Digital Storefront (Liquid Glass) -->
			<div style="background:#fff;border:2px solid <?php echo 'digital' === $active_demo ? '#0A66FF' : '#dcdcde'; ?>;border-radius:14px;overflow:hidden;box-shadow:0 10px 26px -14px rgba(10,102,255,0.18);display:flex;flex-direction:column;">
				<div style="aspect-ratio:16/9;overflow:hidden;background:#eef3fb;position:relative;">
					<img src="<?php echo esc_url( ff_asset_image( 'digital_hero_workspace.jpg' ) ); ?>" alt="فروشگاه کالای دیجیتال آرکا" style="width:100%;height:100%;object-fit:cover;display:block;">
					<?php if ( 'digital' === $active_demo ) : ?>
						<span style="position:absolute;top:12px;right:12px;background:#0A66FF;color:#fff;padding:4px 12px;border-radius:8px;font-size:12px;font-weight:600;">دموی فعال فعلی</span>
					<?php else : ?>
						<span style="position:absolute;top:12px;right:12px;background:#0284C7;color:#fff;padding:4px 12px;border-radius:8px;font-size:12px;font-weight:600;">طراحی لیکویید گلس</span>
					<?php endif; ?>
				</div>
				<div style="padding:20px;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:16px;">
					<div>
						<h2 style="margin:0 0 8px;font-size:18px;font-weight:700;">فروشگاه کالای دیجیتال آرکا (لیکویید گلس)</h2>
						<p style="color:#475569;font-size:13px;line-height:1.7;margin:0 0 12px;">
							دموی مدرن فروشگاهی و فناوری با طراحی Apple Liquid Glass (شیشه شفاف، بازتاب نور آبی کوبالت و استوری دایره‌ای تمام‌کادر) با هماهنگی ۱۰۰٪ با المنتور، ووکامرس، سبد خرید کارتی و مشاوره فنی.
						</p>
						<ul style="margin:0;padding-right:18px;color:#334155;font-size:12.5px;line-height:1.9;">
							<li>طراحی شیشه‌ای لیکویید گلس + نوار استوری محصولات و آنباکسینگ</li>
							<li>۶ محصول دیجیتال آماده ووکامرس + ۶ سرویس مهندسی + ۴ پروژه ست‌آپ</li>
							<li>کاملاً قابل ویرایش در المنتور با تغییر رنگ سراسری به آبی کوبالت</li>
						</ul>
					</div>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="ff_install_demo">
						<input type="hidden" name="demo_id" value="digital">
						<?php wp_nonce_field( 'ff_install_demo_action', 'ff_demo_nonce' ); ?>
						<?php if ( $has_wc ) : ?>
							<label style="display:flex;align-items:center;gap:8px;margin-bottom:12px;font-size:13px;">
								<input type="checkbox" name="import_wc_products" value="1" checked>
								افزودن خودکار ۶ محصول کالای دیجیتال در ووکامرس
							</label>
						<?php endif; ?>
						<button type="submit" class="button button-primary button-hero" style="width:100%;text-align:center;background:#0A66FF;border-color:#0A66FF;">
							<?php echo 'digital' === $active_demo ? 'بازسازی و نصب مجدد دموی کالای دیجیتال آرکا' : 'انتخاب و نصب دموی کالای دیجیتال آرکا'; ?>
						</button>
					</form>
				</div>
			</div>

			<!-- Demo 3: Clinical Online Pharmacy (Swiss Clinical Botanical Emerald) -->
			<div style="background:#fff;border:2px solid <?php echo 'pharmacy' === $active_demo ? '#0F766E' : '#dcdcde'; ?>;border-radius:14px;overflow:hidden;box-shadow:0 10px 26px -14px rgba(15,118,110,0.2);display:flex;flex-direction:column;">
				<div style="aspect-ratio:16/9;overflow:hidden;background:#e9f1ed;position:relative;">
					<img src="<?php echo esc_url( ff_asset_image( 'pharmacy-hero-interior.jpg' ) ); ?>" alt="داروخانه آنلاین و کلینیکی آرکا" style="width:100%;height:100%;object-fit:cover;display:block;">
					<?php if ( 'pharmacy' === $active_demo ) : ?>
						<span style="position:absolute;top:12px;right:12px;background:#0F766E;color:#fff;padding:4px 12px;border-radius:8px;font-size:12px;font-weight:600;">دموی فعال فعلی</span>
					<?php else : ?>
						<span style="position:absolute;top:12px;right:12px;background:#0F766E;color:#fff;padding:4px 12px;border-radius:8px;font-size:12px;font-weight:600;">داروخانه بالینی جدید</span>
					<?php endif; ?>
				</div>
				<div style="padding:20px;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:16px;">
					<div>
						<h2 style="margin:0 0 8px;font-size:18px;font-weight:700;">داروخانه آنلاین و کلینیکی آرکا (TTAC)</h2>
						<p style="color:#475569;font-size:13px;line-height:1.7;margin:0 0 12px;">
							دموی کاملاً متمایز با معماری کلینیکی سبز زمردی و برنجی، هیرو جستجوی سریع دارو و مکمل، کاشی‌های دپارتمان درموکازمتیک، استوری توصیه‌های دکتر داروساز و استاندارد ارسال زنجیره سرد ۲ تا ۸ درجه.
						</p>
						<ul style="margin:0;padding-right:18px;color:#334155;font-size:12.5px;line-height:1.9;">
							<li>چیدمان فرمان جستجو + نوار استوری داروساز با حلقه زمردی تمام‌کادر</li>
							<li>۶ فرآورده درموکازمتیک، مکمل و فشارسنج + ۶ خدمت بالینی + ۴ پرونده درمان</li>
							<li>جداسازی کامل محصولات و مقالات با تغییر رنگ سراسری المنتور به زمردی</li>
						</ul>
					</div>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="ff_install_demo">
						<input type="hidden" name="demo_id" value="pharmacy">
						<?php wp_nonce_field( 'ff_install_demo_action', 'ff_demo_nonce' ); ?>
						<?php if ( $has_wc ) : ?>
							<label style="display:flex;align-items:center;gap:8px;margin-bottom:12px;font-size:13px;">
								<input type="checkbox" name="import_wc_products" value="1" checked>
								افزودن خودکار ۶ فرآورده داروخانه و درموکازمتیک در ووکامرس
							</label>
						<?php endif; ?>
						<button type="submit" class="button button-primary button-hero" style="width:100%;text-align:center;background:#0F766E;border-color:#0F766E;">
							<?php echo 'pharmacy' === $active_demo ? 'بازسازی و نصب مجدد دموی داروخانه آرکا' : 'انتخاب و نصب دموی داروخانه آرکا'; ?>
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>
	<?php
}
