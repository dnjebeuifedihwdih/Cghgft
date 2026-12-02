<?php
/**
 * Free Elementor Header & Footer Builder (ff_theme_part CPT)
 *
 * Allows editing Header and Footer directly in Elementor (Free or Pro)
 * while seamlessly falling back to the Customizer-driven theme header/footer.
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Header & Footer Theme Part CPT
 */
function ff_register_theme_part_cpt() {
	register_post_type(
		'ff_theme_part',
		array(
			'labels'              => array(
				'name'               => 'هدر و فوتر (المنتور)',
				'singular_name'      => 'بخش قالب',
				'add_new'            => 'افزودن بخش جدید',
				'add_new_item'       => 'افزودن هدر یا فوتر جدید',
				'edit_item'          => 'ویرایش بخش قالب',
				'all_items'          => 'همه هدرها و فوترها',
				'menu_name'          => 'هدر و فوتر',
			),
			'public'              => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
			'show_in_nav_menus'   => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 25,
			'menu_icon'           => 'dashicons-layout',
			'supports'            => array( 'title', 'editor', 'elementor' ),
			'show_in_rest'        => true,
			'rewrite'             => array( 'slug' => 'theme-part' ),
		)
	);
}
add_action( 'init', 'ff_register_theme_part_cpt' );

/**
 * Meta Box for Selecting Part Location (Header / Footer) & Active Status
 */
add_action(
	'add_meta_boxes',
	function () {
		add_meta_box(
			'ff_theme_part_settings',
			'تنظیمات جایگاه نمایش',
			'ff_render_theme_part_metabox',
			'ff_theme_part',
			'side',
			'high'
		);
	}
);

function ff_render_theme_part_metabox( $post ) {
	wp_nonce_field( 'ff_save_theme_part', 'ff_theme_part_nonce' );
	$location = get_post_meta( $post->ID, '_ff_part_location', true ) ?: 'header';
	$active   = get_post_meta( $post->ID, '_ff_part_active', true );
	if ( '' === $active ) {
		$active = 'yes';
	}
	?>
	<p>
		<label for="ff_part_location"><strong>جایگاه در سایت:</strong></label><br>
		<select id="ff_part_location" name="ff_part_location" style="width:100%;margin-top:6px;">
			<option value="header" <?php selected( $location, 'header' ); ?>>هدر (سربرگ سایت)</option>
			<option value="footer" <?php selected( $location, 'footer' ); ?>>فوتر (پاورقی سایت)</option>
		</select>
	</p>
	<p>
		<label>
			<input type="checkbox" name="ff_part_active" value="yes" <?php checked( $active, 'yes' ); ?>>
			فعال بودن این بخش در سایت
		</label>
	</p>
	<p class="description">پس از ذخیره، دکمه «ویرایش با المنتور» را بزنید تا تمام بخش‌ها را آزادانه تغییر دهید.</p>
	<?php
}

add_action(
	'save_post_ff_theme_part',
	function ( $post_id ) {
		if ( ! isset( $_POST['ff_theme_part_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ff_theme_part_nonce'] ) ), 'ff_save_theme_part' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$location = isset( $_POST['ff_part_location'] ) ? sanitize_key( $_POST['ff_part_location'] ) : 'header';
		if ( ! in_array( $location, array( 'header', 'footer' ), true ) ) {
			$location = 'header';
		}
		update_post_meta( $post_id, '_ff_part_location', $location );

		$active = isset( $_POST['ff_part_active'] ) ? 'yes' : 'no';
		update_post_meta( $post_id, '_ff_part_active', $active );
	}
);

/**
 * Show Location Column in Admin List for ff_theme_part
 */
add_filter(
	'manage_ff_theme_part_posts_columns',
	function ( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['ff_location'] = 'جایگاه';
				$new['ff_status']   = 'وضعیت';
			}
		}
		return $new;
	}
);

add_action(
	'manage_ff_theme_part_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'ff_location' === $column ) {
			$loc = get_post_meta( $post_id, '_ff_part_location', true );
			echo 'footer' === $loc ? 'فوتر سایت' : 'هدر سایت';
		} elseif ( 'ff_status' === $column ) {
			$act = get_post_meta( $post_id, '_ff_part_active', true );
			echo 'no' === $act ? 'غیرفعال' : 'فعال';
		}
	},
	10,
	2
);

/**
 * Get Active Theme Part ID for Location ('header' or 'footer')
 */
function ff_get_active_theme_part_id( $location ) {
	$location = ( 'footer' === $location ) ? 'footer' : 'header';

	// Prevent recursion while editing/previewing the exact theme part itself
	if ( is_singular( 'ff_theme_part' ) ) {
		$current_id  = get_queried_object_id();
		$current_loc = get_post_meta( $current_id, '_ff_part_location', true );
		if ( $current_loc === $location ) {
			return 0;
		}
	}

	$canonical_slug = 'footer' === $location ? 'ff-default-footer' : 'ff-default-header';
	$canonical      = get_page_by_path( $canonical_slug, OBJECT, 'ff_theme_part' );
	if ( $canonical && 'publish' === $canonical->post_status ) {
		$canonical_active = get_post_meta( $canonical->ID, '_ff_part_active', true );
		$canonical_loc    = get_post_meta( $canonical->ID, '_ff_part_location', true );
		if ( $canonical_loc === $location && 'no' !== $canonical_active ) {
			return (int) $canonical->ID;
		}
	}

	$parts = get_posts(
		array(
			'post_type'      => 'ff_theme_part',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => 'modified',
			'order'          => 'DESC',
			'fields'         => 'ids',
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'   => '_ff_part_location',
					'value' => $location,
				),
				array(
					'relation' => 'OR',
					array(
						'key'   => '_ff_part_active',
						'value' => 'yes',
					),
					array(
						'key'     => '_ff_part_active',
						'compare' => 'NOT EXISTS',
					),
				),
			),
		)
	);

	return ! empty( $parts ) ? (int) $parts[0] : 0;
}

/**
 * Render Active Elementor Theme Part for Header or Footer
 *
 * @return bool True if rendered via Elementor, false to use theme default.
 */
function ff_render_elementor_theme_part( $location ) {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}

	$part_id = ff_get_active_theme_part_id( $location );
	if ( ! $part_id || ! ff_is_elementor_page( $part_id ) ) {
		return false;
	}

	$content = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $part_id );
	if ( '' === trim( (string) $content ) ) {
		return false;
	}

	if ( 'header' === $location ) {
		echo '<header class="ff-header ff-header-elementor" id="ff-site-header">';
		echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</header>';
	} else {
		echo '<footer class="ff-footer ff-footer-elementor" id="ff-site-footer">';
		echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</footer>';
	}

	return true;
}

/**
 * Add Quick Admin Bar Shortcuts to Edit Header / Footer with Elementor
 */
add_action(
	'admin_bar_menu',
	function ( $wp_admin_bar ) {
		if ( ! current_user_can( 'edit_theme_options' ) || is_admin() ) {
			return;
		}
		if ( ! did_action( 'elementor/loaded' ) ) {
			return;
		}

		$header_id = ff_get_active_theme_part_id( 'header' );
		if ( $header_id ) {
			$wp_admin_bar->add_node(
				array(
					'id'    => 'ff-edit-header-elementor',
					'title' => 'ویرایش هدر با المنتور',
					'href'  => admin_url( 'post.php?post=' . $header_id . '&action=elementor' ),
				)
			);
		}

		$footer_id = ff_get_active_theme_part_id( 'footer' );
		if ( $footer_id ) {
			$wp_admin_bar->add_node(
				array(
					'id'    => 'ff-edit-footer-elementor',
					'title' => 'ویرایش فوتر با المنتور',
					'href'  => admin_url( 'post.php?post=' . $footer_id . '&action=elementor' ),
				)
			);
		}
	},
	95
);
