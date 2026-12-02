<?php
/**
 * Elementor & Elementor Pro Full Compatibility + Global Kit Sync
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper: Check if a post/page is built with Elementor or currently open in Elementor Editor Preview
 */
function ff_is_elementor_page( $post_id = null ) {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$post_id = $post_id ?: get_the_ID();
	if ( ! $post_id ) {
		return false;
	}

	if ( isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode( $post_id ) ) {
		return true;
	}

	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $document && $document->is_built_with_elementor();
}

/**
 * Check if Elementor Flexbox Containers are active
 */
function ff_elementor_uses_containers() {
	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->experiments ) ) {
		return \Elementor\Plugin::$instance->experiments->is_feature_active( 'container' );
	}
	return 'inactive' !== get_option( 'elementor_experiment-container', 'active' );
}

/**
 * Helper: Securely fetch a specific repeater item from any published Elementor page widget
 * Used by Service Details and Portfolio Details Elementor pages so adding/editing cards
 * inside Elementor automatically powers their dedicated Elementor detail page.
 */
function ff_el_find_widget_item( $post_id, $widget_id, $index, $repeater_key ) {
	$post_id   = absint( $post_id );
	$widget_id = sanitize_text_field( (string) $widget_id );
	$index     = absint( $index );

	if ( ! $post_id || '' === $widget_id || 'publish' !== get_post_status( $post_id ) ) {
		return null;
	}

	$raw = get_post_meta( $post_id, '_elementor_data', true );
	if ( ! $raw || ! is_string( $raw ) ) {
		return null;
	}

	$elements = json_decode( $raw, true );
	if ( ! is_array( $elements ) ) {
		return null;
	}

	$found_item = null;
	$walker     = function ( $nodes ) use ( &$walker, &$found_item, $widget_id, $index, $repeater_key ) {
		foreach ( $nodes as $node ) {
			if ( null !== $found_item ) {
				return;
			}
			if ( isset( $node['id'] ) && $node['id'] === $widget_id ) {
				if ( ! empty( $node['settings'][ $repeater_key ] ) && isset( $node['settings'][ $repeater_key ][ $index ] ) ) {
					$found_item = $node['settings'][ $repeater_key ][ $index ];
				}
				return;
			}
			if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) ) {
				$walker( $node['elements'] );
			}
		}
	};

	$walker( $elements );
	return is_array( $found_item ) ? $found_item : null;
}

/**
 * Register Elementor Pro Theme Locations (Header, Footer, Single, Archive)
 */
add_action(
	'elementor/theme/register_locations',
	function ( $elementor_theme_manager ) {
		$elementor_theme_manager->register_all_core_location();
	}
);

/**
 * Ensure Elementor CPT Support, Flexbox Containers, and Global Kit Palette/Fonts are configured
 */
function ff_ensure_elementor_cpt_support() {
	$cpt_support = get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
	if ( ! is_array( $cpt_support ) ) {
		$cpt_support = array( 'page', 'post' );
	}
	$required = array( 'page', 'post', 'ff_theme_part', 'product' );
	$changed  = false;
	foreach ( $required as $pt ) {
		if ( ! in_array( $pt, $cpt_support, true ) ) {
			$cpt_support[] = $pt;
			$changed       = true;
		}
	}
	if ( $changed ) {
		update_option( 'elementor_cpt_support', $cpt_support );
	}

	if ( 'active' !== get_option( 'elementor_experiment-container' ) ) {
		update_option( 'elementor_experiment-container', 'active' );
	}

	if ( false === get_option( 'elementor_disable_color_schemes' ) ) {
		update_option( 'elementor_disable_color_schemes', 'yes' );
	}
	if ( false === get_option( 'elementor_disable_typography_schemes' ) ) {
		update_option( 'elementor_disable_typography_schemes', 'yes' );
	}
}
add_action( 'after_switch_theme', 'ff_ensure_elementor_cpt_support' );
add_action( 'elementor/init', 'ff_ensure_elementor_cpt_support' );

/**
 * Thoroughly clear Elementor element cache, compiled post CSS meta, and generated CSS files
 */
function ff_clear_elementor_caches( $post_id = 0 ) {
	global $wpdb;

	$post_id = absint( $post_id );
	if ( $post_id > 0 ) {
		delete_post_meta( $post_id, '_elementor_css' );
		delete_post_meta( $post_id, '_elementor_element_cache' );
		clean_post_cache( $post_id );
	} elseif ( isset( $wpdb ) ) {
		$wpdb->delete( $wpdb->postmeta, array( 'meta_key' => '_elementor_css' ) );
		$wpdb->delete( $wpdb->postmeta, array( 'meta_key' => '_elementor_element_cache' ) );
	}

	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	} else {
		$upload_dir = wp_upload_dir();
		if ( empty( $upload_dir['error'] ) && ! empty( $upload_dir['basedir'] ) ) {
			$css_dir = trailingslashit( $upload_dir['basedir'] ) . 'elementor/css/';
			if ( is_dir( $css_dir ) ) {
				foreach ( (array) glob( $css_dir . '*.css' ) as $css_file ) {
					if ( is_string( $css_file ) && is_file( $css_file ) ) {
						@unlink( $css_file );
					}
				}
			}
		}
	}
}

/**
 * Sync Theme Brand Colors, Typography (Vazirmatn), & Container Width to Elementor Site Settings (Kit)
 */
function ff_sync_elementor_global_kit( $force = false, $demo = null ) {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	if ( ! $force && get_option( 'ff_elementor_kit_synced_v2' ) ) {
		return;
	}

	$demo        = $demo ?: ( function_exists( 'ff_get_active_demo' ) ? ff_get_active_demo() : 'beauty' );
	$is_digital  = ( 'digital' === $demo );
	$is_pharmacy = ( 'pharmacy' === $demo );

	$kit_id = (int) get_option( 'elementor_active_kit' );
	if ( ! $kit_id && isset( \Elementor\Plugin::$instance->kits_manager ) ) {
		$kit_id = (int) \Elementor\Plugin::$instance->kits_manager->get_active_id();
	}
	if ( ! $kit_id ) {
		return;
	}

	$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
	if ( ! is_array( $settings ) ) {
		$settings = array();
	}

	$settings['container_width'] = array( 'unit' => 'px', 'size' => 1280 );
	if ( $is_pharmacy ) {
		$settings['system_colors'] = array(
			array( '_id' => 'primary', 'title' => 'رنگ اصلی برند (سبز زمردی بالینی)', 'color' => '#0F766E' ),
			array( '_id' => 'secondary', 'title' => 'رنگ ثانویه (برنجی عطاری)', 'color' => '#9A6B2F' ),
			array( '_id' => 'text', 'title' => 'متن اصلی', 'color' => '#0F1F1A' ),
			array( '_id' => 'accent', 'title' => 'تاکید', 'color' => '#0F766E' ),
		);
		$settings['custom_colors'] = array(
			array( '_id' => 'ff_bg_canvas', 'title' => 'پس‌زمینه روشن داروخانه', 'color' => '#F4F7F5' ),
			array( '_id' => 'ff_bg_subtle', 'title' => 'سطح ثانویه ملایم', 'color' => '#E9F1ED' ),
			array( '_id' => 'ff_border', 'title' => 'خط حاشیه بالینی', 'color' => '#D3E2DB' ),
			array( '_id' => 'ff_text_muted', 'title' => 'متن توضیحی', 'color' => '#5A7068' ),
		);
	} elseif ( $is_digital ) {
		$settings['system_colors'] = array(
			array( '_id' => 'primary', 'title' => 'رنگ اصلی برند (آبی کوبالت)', 'color' => '#0A66FF' ),
			array( '_id' => 'secondary', 'title' => 'رنگ ثانویه (فیروزه‌ای شیشه‌ای)', 'color' => '#0284C7' ),
			array( '_id' => 'text', 'title' => 'متن اصلی', 'color' => '#0F172A' ),
			array( '_id' => 'accent', 'title' => 'تاکید', 'color' => '#0A66FF' ),
		);
		$settings['custom_colors'] = array(
			array( '_id' => 'ff_bg_canvas', 'title' => 'پس‌زمینه لیکویید گلس', 'color' => '#EEF3FB' ),
			array( '_id' => 'ff_bg_subtle', 'title' => 'کارت شیشه‌ای شفاف', 'color' => '#FFFFFF' ),
			array( '_id' => 'ff_border', 'title' => 'خط حاشیه شیشه‌ای', 'color' => '#94A3B8' ),
			array( '_id' => 'ff_text_muted', 'title' => 'متن توضیحی', 'color' => '#475569' ),
		);
	} else {
		$settings['system_colors'] = array(
			array( '_id' => 'primary', 'title' => 'رنگ اصلی برند (رز شرابی)', 'color' => '#9A3B52' ),
			array( '_id' => 'secondary', 'title' => 'رنگ ثانویه (طلایی شامپاینی)', 'color' => '#B08B4F' ),
			array( '_id' => 'text', 'title' => 'متن اصلی', 'color' => '#1D1B1A' ),
			array( '_id' => 'accent', 'title' => 'تاکید', 'color' => '#9A3B52' ),
		);
		$settings['custom_colors'] = array(
			array( '_id' => 'ff_bg_canvas', 'title' => 'پس‌زمینه عاجی سایت', 'color' => '#FAF9F7' ),
			array( '_id' => 'ff_bg_subtle', 'title' => 'پس‌زمینه کارت لطیف', 'color' => '#F4F1EC' ),
			array( '_id' => 'ff_border', 'title' => 'خط حاشیه ظریف', 'color' => '#E6DFD5' ),
			array( '_id' => 'ff_text_muted', 'title' => 'متن توضیحی', 'color' => '#5C5552' ),
		);
	}

	$settings['system_typography'] = array(
		array(
			'_id'                    => 'primary',
			'title'                  => 'تیترهای اصلی',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Vazirmatn',
			'typography_font_weight' => '700',
		),
		array(
			'_id'                    => 'secondary',
			'title'                  => 'زیرعنوان‌ها',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Vazirmatn',
			'typography_font_weight' => '600',
		),
		array(
			'_id'                    => 'text',
			'title'                  => 'متن بدنه',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Vazirmatn',
			'typography_font_weight' => '400',
		),
		array(
			'_id'                    => 'accent',
			'title'                  => 'دکمه‌ها و برچسب‌ها',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Vazirmatn',
			'typography_font_weight' => '500',
		),
	);

	update_post_meta( $kit_id, '_elementor_page_settings', $settings );
	ff_clear_elementor_caches( $kit_id );
	ff_clear_elementor_caches( 0 );
	update_option( 'ff_elementor_kit_synced_v2', 1 );
}
add_action( 'admin_init', 'ff_sync_elementor_global_kit', 18 );

/**
 * Register Custom Elementor Widget Category
 */
add_action(
	'elementor/elements/categories_registered',
	function ( $elements_manager ) {
		$elements_manager->add_category(
			'ff-atelier',
			array(
				'title' => 'قالب سه‌دمویی آرکا (زیبایی، دیجیتال و داروخانه)',
				'icon'  => 'eicon-sparkles',
			)
		);
	}
);

/**
 * Register Custom Elementor Widgets (16 Full-Control Widgets)
 */
add_action(
	'elementor/widgets/register',
	function ( $widgets_manager ) {
		$widgets_file = FF_THEME_DIR . '/inc/elementor-widgets.php';
		if ( file_exists( $widgets_file ) ) {
			require_once $widgets_file;
			$widgets_manager->register( new \FF_Elementor_Site_Logo_Widget() );
			$widgets_manager->register( new \FF_Elementor_Nav_Menu_Widget() );
			$widgets_manager->register( new \FF_Elementor_Header_Actions_Widget() );
			$widgets_manager->register( new \FF_Elementor_Hero_Widget() );
			$widgets_manager->register( new \FF_Elementor_Services_Widget() );
			$widgets_manager->register( new \FF_Elementor_Founder_Widget() );
			$widgets_manager->register( new \FF_Elementor_Products_Widget() );
			$widgets_manager->register( new \FF_Elementor_Portfolio_Widget() );
			$widgets_manager->register( new \FF_Elementor_Journal_Widget() );
			$widgets_manager->register( new \FF_Elementor_FAQ_CTA_Widget() );
			$widgets_manager->register( new \FF_Elementor_Team_Widget() );
			$widgets_manager->register( new \FF_Elementor_Contact_Box_Widget() );
			$widgets_manager->register( new \FF_Elementor_Booking_Form_Widget() );
			$widgets_manager->register( new \FF_Elementor_Service_Card_Widget() );
			$widgets_manager->register( new \FF_Elementor_Service_Detail_Widget() );
			$widgets_manager->register( new \FF_Elementor_Portfolio_Detail_Widget() );
			$widgets_manager->register( new \FF_Elementor_Stories_Widget() );
			$widgets_manager->register( new \FF_Elementor_Pharmacy_Hero_Slider_Widget() );
			$widgets_manager->register( new \FF_Elementor_Pharmacy_Flash_Deals_Widget() );
		}
	}
);

/**
 * Enqueue Theme Styles inside Elementor Editor Preview & Frontend
 */
add_action(
	'elementor/frontend/after_enqueue_styles',
	function () {
		wp_enqueue_style(
			'ff-elementor-sync',
			FF_THEME_URI . '/assets/css/elementor-sync.css',
			array( 'ff-layout-css' ),
			FF_THEME_VERSION
		);
		if ( function_exists( 'ff_get_active_demo' ) ) {
			$active_demo = ff_get_active_demo();
			if ( 'digital' === $active_demo ) {
				wp_enqueue_style(
					'ff-liquid-glass-digital',
					FF_THEME_URI . '/assets/css/liquid-glass-digital.css',
					array( 'ff-layout-css', 'ff-elementor-sync' ),
					FF_THEME_VERSION
				);
			} elseif ( 'pharmacy' === $active_demo ) {
				wp_enqueue_style(
					'ff-clinical-pharmacy',
					FF_THEME_URI . '/assets/css/clinical-pharmacy.css',
					array( 'ff-layout-css', 'ff-elementor-sync' ),
					FF_THEME_VERSION
				);
			}
		}
	}
);
