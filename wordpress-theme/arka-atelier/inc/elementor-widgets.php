<?php
/**
 * Custom Editable Native Elementor Widgets for Arka Beauty & Digital Atelier
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
	return;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

/**
 * Helper: Build Default Elementor Services Repeater Rows
 */
function ff_el_default_services_repeater() {
	$rows = array();
	foreach ( ff_get_default_services_data() as $srv ) {
		$rows[] = array(
			'title'       => $srv['title'],
			'meta'        => $srv['meta'],
			'desc'        => $srv['desc'],
			'full_desc'   => $srv['full_desc'],
			'price'       => $srv['price'],
			'price_range' => $srv['price_range'],
			'specialist'  => $srv['specialist'],
			'highlights'  => $srv['highlights'],
			'btn_text'    => $srv['btn_text'],
			'img'         => array( 'url' => $srv['img'] ),
		);
	}
	return $rows;
}

/**
 * Helper: Build Default Elementor Portfolio Repeater Rows
 */
function ff_el_default_portfolio_repeater() {
	$rows = array();
	foreach ( ff_get_default_portfolio_data() as $prt ) {
		$rows[] = array(
			'title'     => $prt['title'],
			'meta'      => $prt['meta'],
			'duration'  => $prt['duration'],
			'desc'      => $prt['desc'],
			'outcome'   => $prt['outcome'],
			'challenge' => $prt['challenge'],
			'technique' => $prt['technique'],
			'quote'     => $prt['quote'],
			'img'       => array( 'url' => $prt['img'] ),
		);
	}
	return $rows;
}

/**
 * Helper: Register Carousel / Slider & Grid Layout Controls
 */
function ff_el_register_slider_controls( $widget, $default_mode = 'carousel' ) {
	$widget->start_controls_section( 'section_slider_layout', array( 'label' => 'چیدمان و تنظیمات اسلایدر' ) );
	$widget->add_control(
		'layout_mode',
		array(
			'label'   => 'نوع نمایش',
			'type'    => Controls_Manager::SELECT,
			'default' => $default_mode,
			'options' => array(
				'carousel' => 'اسلایدر کشویی (Carousel)',
				'grid'     => 'شبکه ستونی (Grid)',
			),
		)
	);
	$widget->add_control(
		'slides_desktop',
		array(
			'label'   => 'تعداد کارت در دسکتاپ',
			'type'    => Controls_Manager::SELECT,
			'default' => '3',
			'options' => array( '1' => '۱ ستون', '2' => '۲ ستون', '3' => '۳ ستون', '4' => '۴ ستون' ),
		)
	);
	$widget->add_control(
		'slides_tablet',
		array(
			'label'   => 'تعداد کارت در تبلت',
			'type'    => Controls_Manager::SELECT,
			'default' => '2',
			'options' => array( '1' => '۱ ستون', '2' => '۲ ستون', '3' => '۳ ستون' ),
		)
	);
	$widget->add_control(
		'slides_mobile',
		array(
			'label'   => 'تعداد کارت در موبایل',
			'type'    => Controls_Manager::SELECT,
			'default' => '1',
			'options' => array( '1' => '۱ کارت', '2' => '۲ کارت' ),
		)
	);
	$widget->add_control(
		'autoplay',
		array(
			'label'        => 'حرکت خودکار اسلایدر',
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
			'condition'    => array( 'layout_mode' => 'carousel' ),
		)
	);
	$widget->add_control(
		'autoplay_speed',
		array(
			'label'     => 'زمان مکث هر اسلاید (میلی‌ثانیه)',
			'type'      => Controls_Manager::NUMBER,
			'default'   => 4500,
			'min'       => 1500,
			'max'       => 12000,
			'step'      => 500,
			'condition' => array( 'layout_mode' => 'carousel', 'autoplay' => 'yes' ),
		)
	);
	$widget->add_control(
		'show_arrows',
		array(
			'label'        => 'نمایش دکمه‌های قبلی و بعدی',
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
			'condition'    => array( 'layout_mode' => 'carousel' ),
		)
	);
	$widget->add_control(
		'show_dots',
		array(
			'label'        => 'نمایش نقطه‌های نشانگر اسلاید',
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
			'condition'    => array( 'layout_mode' => 'carousel' ),
		)
	);
	$widget->end_controls_section();
}

/**
 * Helper: Register Card & Typography Style Controls
 */
function ff_el_register_card_style_controls( $widget ) {
	$widget->start_controls_section(
		'section_card_style',
		array(
			'label' => 'استایل کارت‌ها و رنگ‌بندی',
			'tab'   => Controls_Manager::TAB_STYLE,
		)
	);
	$widget->add_control(
		'card_bg',
		array(
			'label'     => 'رنگ پس‌زمینه کارت',
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} .ff-card' => 'background-color: {{VALUE}};' ),
		)
	);
	$widget->add_control(
		'card_border_color',
		array(
			'label'     => 'رنگ حاشیه کارت',
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} .ff-card' => 'border-color: {{VALUE}};' ),
		)
	);
	$widget->add_control(
		'card_radius',
		array(
			'label'     => 'انحنای گوشه کارت (px)',
			'type'      => Controls_Manager::SLIDER,
			'range'     => array( 'px' => array( 'min' => 0, 'max' => 36 ) ),
			'selectors' => array( '{{WRAPPER}} .ff-card' => 'border-radius: {{SIZE}}{{UNIT}};' ),
		)
	);
	$widget->add_control(
		'image_ratio',
		array(
			'label'     => 'نسبت تصویر کارت',
			'type'      => Controls_Manager::SELECT,
			'default'   => '4 / 3',
			'options'   => array(
				'4 / 3'   => 'استاندارد (۴:۳)',
				'16 / 10' => 'عریض (۱۶:۱۰)',
				'1 / 1'   => 'مربع (۱:۱)',
				'3 / 4'   => 'عمودی پرتره (۳:۴)',
			),
			'selectors' => array( '{{WRAPPER}} .ff-card-media' => 'aspect-ratio: {{VALUE}};' ),
		)
	);
	$widget->add_control(
		'card_title_color',
		array(
			'label'     => 'رنگ عنوان کارت',
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} .ff-card-title, {{WRAPPER}} .ff-card-title a' => 'color: {{VALUE}};' ),
		)
	);
	$widget->add_group_control(
		Group_Control_Typography::get_type(),
		array(
			'name'     => 'card_title_typography',
			'selector' => '{{WRAPPER}} .ff-card-title',
		)
	);
	$widget->add_control(
		'card_accent_color',
		array(
			'label'     => 'رنگ قیمت / دستاورد و دکمه',
			'type'      => Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .ff-price-text, {{WRAPPER}} .ff-gold-text, {{WRAPPER}} .ff-link-arrow' => 'color: {{VALUE}};',
			),
		)
	);
	$widget->end_controls_section();
}

/**
 * Helper: Render Carousel Navigation Controls Bar (RTL-aware icons)
 */
function ff_el_render_slider_nav( $show_arrows = 'yes', $show_dots = 'yes' ) {
	if ( 'yes' !== $show_arrows && 'yes' !== $show_dots ) {
		return;
	}
	?>
	<div class="ff-slider-controls">
		<?php if ( 'yes' === $show_arrows ) : ?>
			<div class="ff-slider-arrows">
				<button type="button" class="ff-slider-btn ff-slider-prev" aria-label="اسلاید قبلی" title="قبلی">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
				</button>
				<button type="button" class="ff-slider-btn ff-slider-next" aria-label="اسلاید بعدی" title="بعدی">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
				</button>
			</div>
		<?php else : ?>
			<div></div>
		<?php endif; ?>
		<?php if ( 'yes' === $show_dots ) : ?>
			<div class="ff-slider-dots" role="tablist" aria-label="صفحات اسلایدر"></div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Helper: Add slider slide class to WooCommerce product loop items temporarily
 */
function ff_el_wc_slider_post_class( $classes ) {
	$classes[] = 'ff-slider-slide';
	return $classes;
}

/**
 * 1. Site Logo / Brand Wordmark Widget (Header & Footer)
 */
class FF_Elementor_Site_Logo_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_site_logo';
	}
	public function get_title() {
		return 'لوگو و نام مجموعه (هدر)';
	}
	public function get_icon() {
		return 'eicon-site-logo';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array( 'brand_name' => 'مجموعه زیبایی آرکا' );
		$this->start_controls_section( 'section_logo', array( 'label' => 'تنظیمات لوگو و نام برند' ) );
		$this->add_control(
			'logo_type',
			array(
				'label'   => 'نوع نمایش',
				'type'    => Controls_Manager::SELECT,
				'default' => 'text',
				'options' => array(
					'text'       => 'متن عنوان برند',
					'image'      => 'تصویر لوگو',
					'site_logo'  => 'لوگوی پیش‌فرض وردپرس',
				),
			)
		);
		$this->add_control(
			'brand_text',
			array(
				'label'     => 'نام نمایشی برند',
				'type'      => Controls_Manager::TEXT,
				'default'   => get_bloginfo( 'name' ) ?: $d['brand_name'],
				'condition' => array( 'logo_type' => 'text' ),
			)
		);
		$this->add_control(
			'logo_image',
			array(
				'label'     => 'انتخاب تصویر لوگو',
				'type'      => Controls_Manager::MEDIA,
				'condition' => array( 'logo_type' => 'image' ),
			)
		);
		$this->add_control(
			'logo_max_height',
			array(
				'label'     => 'حداکثر ارتفاع لوگو (پیکسل)',
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 24, 'max' => 120 ) ),
				'default'   => array( 'size' => 44, 'unit' => 'px' ),
				'selectors' => array( '{{WRAPPER}} .ff-el-logo img' => 'max-height: {{SIZE}}{{UNIT}}; width: auto;' ),
			)
		);
		$this->add_control(
			'custom_link',
			array(
				'label'   => 'لینک لوگو',
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => home_url( '/' ) ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_logo_style',
			array(
				'label' => 'استایل و رنگ',
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'text_color',
			array(
				'label'     => 'رنگ عنوان',
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ff-brand-wordmark' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'logo_typography',
				'selector' => '{{WRAPPER}} .ff-brand-wordmark',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$url = ! empty( $s['custom_link']['url'] ) ? $s['custom_link']['url'] : home_url( '/' );
		?>
		<a href="<?php echo esc_url( $url ); ?>" class="ff-brand-wordmark ff-el-logo">
			<?php if ( 'image' === $s['logo_type'] && ! empty( $s['logo_image']['url'] ) ) : ?>
				<img src="<?php echo esc_url( $s['logo_image']['url'] ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php elseif ( 'site_logo' === $s['logo_type'] && has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium' ); ?>
			<?php else : ?>
				<?php
				$fallback_brand = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults()['brand_name'] : 'مجموعه زیبایی آرکا';
				echo esc_html( $s['brand_text'] ?: ( get_bloginfo( 'name' ) ?: $fallback_brand ) );
				?>
			<?php endif; ?>
		</a>
		<?php
	}
}

/**
 * 2. WordPress Navigation Menu Widget (Header & Footer)
 */
class FF_Elementor_Nav_Menu_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_nav_menu';
	}
	public function get_title() {
		return 'منوی ناوبری سایت (هدر و فوتر)';
	}
	public function get_icon() {
		return 'eicon-nav-menu';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$menu_options = array( '' => 'منوی پیش‌فرض هدر (Primary)' );
		$menus        = wp_get_nav_menus();
		if ( ! is_wp_error( $menus ) && ! empty( $menus ) ) {
			foreach ( $menus as $m ) {
				$menu_options[ $m->term_id ] = $m->name;
			}
		}

		$this->start_controls_section( 'section_menu', array( 'label' => 'تنظیمات منو' ) );
		$this->add_control(
			'menu_id',
			array(
				'label'   => 'انتخاب فهرست (منو)',
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => $menu_options,
			)
		);
		$this->add_control(
			'layout',
			array(
				'label'   => 'چیدمان منو',
				'type'    => Controls_Manager::SELECT,
				'default' => 'horizontal',
				'options' => array(
					'horizontal' => 'افقی (مناسب هدر)',
					'vertical'   => 'عمودی (مناسب فوتر)',
				),
			)
		);
		$this->add_control(
			'align',
			array(
				'label'   => 'تراز افقی',
				'type'    => Controls_Manager::CHOOSE,
				'default' => 'center',
				'options' => array(
					'flex-start' => array( 'title' => 'راست', 'icon' => 'eicon-text-align-right' ),
					'center'     => array( 'title' => 'وسط', 'icon' => 'eicon-text-align-center' ),
					'flex-end'   => array( 'title' => 'چپ', 'icon' => 'eicon-text-align-left' ),
				),
				'selectors' => array( '{{WRAPPER}} .ff-el-nav-list' => 'justify-content: {{VALUE}};' ),
				'condition' => array( 'layout' => 'horizontal' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_menu_style',
			array(
				'label' => 'استایل و رنگ لینک‌ها',
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'link_color',
			array(
				'label'     => 'رنگ لینک‌ها',
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ff-el-nav-list a' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'link_hover_color',
			array(
				'label'     => 'رنگ هاور و فعال',
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ff-el-nav-list a:hover, {{WRAPPER}} .ff-el-nav-list .current-menu-item > a' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'menu_typography',
				'selector' => '{{WRAPPER}} .ff-el-nav-list a',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$is_vert   = ( 'vertical' === $s['layout'] );
		$list_cls  = $is_vert ? 'ff-footer-links ff-el-nav-list' : 'ff-nav-list ff-el-nav-list';
		$wrap_cls  = $is_vert ? 'ff-el-nav-vertical' : 'ff-desktop-nav ff-el-nav-horizontal';
		$menu_args = array(
			'container'  => false,
			'menu_class' => $list_cls,
			'depth'      => $is_vert ? 1 : 2,
		);
		if ( ! empty( $s['menu_id'] ) ) {
			$menu_args['menu'] = absint( $s['menu_id'] );
		} else {
			$menu_args['theme_location'] = 'primary';
			$menu_args['fallback_cb']    = 'ff_fallback_primary_menu';
		}
		?>
		<nav class="<?php echo esc_attr( $wrap_cls ); ?>" aria-label="منوی سایت">
			<?php wp_nav_menu( $menu_args ); ?>
		</nav>
		<?php
	}
}

/**
 * 3. Header Functional Actions Widget (Search, Theme Toggle, Mini-Cart, CTA, Mobile Drawer)
 */
class FF_Elementor_Header_Actions_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_header_actions';
	}
	public function get_title() {
		return 'ابزارهای هدر و دکمه رزرو';
	}
	public function get_icon() {
		return 'eicon-header';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_actions', array( 'label' => 'کنترل ابزارهای هدر' ) );
		$this->add_control(
			'show_search',
			array( 'label' => 'نمایش آیکون جستجو', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' )
		);
		$this->add_control(
			'show_theme_toggle',
			array( 'label' => 'نمایش دکمه تم روشن/تیره', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' )
		);
		$this->add_control(
			'show_cart',
			array( 'label' => 'نمایش آیکون سبد خرید', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' )
		);
		$this->add_control(
			'show_cta',
			array( 'label' => 'نمایش دکمه رزرو', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' )
		);
		$d_cta = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults()['cta_text'] : 'رزرو نوبت';
		$this->add_control(
			'cta_text',
			array( 'label' => 'متن دکمه رزرو', 'type' => Controls_Manager::TEXT, 'default' => $d_cta, 'condition' => array( 'show_cta' => 'yes' ) )
		);
		$this->add_control(
			'cta_action',
			array(
				'label'     => 'عملکرد دکمه',
				'type'      => Controls_Manager::SELECT,
				'default'   => 'modal',
				'options'   => array(
					'modal' => 'باز کردن فرم رزرو فوری (Modal)',
					'link'  => 'لینک دلخواه',
				),
				'condition' => array( 'show_cta' => 'yes' ),
			)
		);
		$this->add_control(
			'cta_url',
			array(
				'label'     => 'لینک دکمه',
				'type'      => Controls_Manager::URL,
				'default'   => array( 'url' => '/booking/' ),
				'condition' => array( 'show_cta' => 'yes', 'cta_action' => 'link' ),
			)
		);
		$this->add_control(
			'show_mobile_menu',
			array( 'label' => 'نمایش دکمه منوی موبایل', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' )
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<div class="ff-header-actions ff-el-actions">
			<?php if ( 'yes' === $s['show_search'] ) : ?>
				<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="ff-icon-btn" aria-label="جستجو" title="جستجو">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
				</a>
			<?php endif; ?>

			<?php if ( 'yes' === $s['show_theme_toggle'] ) : ?>
				<button type="button" id="ff-theme-toggle" class="ff-icon-btn" aria-label="تغییر تم روشن و تیره" title="تغییر تم">
					<svg class="ff-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
					<svg class="ff-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
				</button>
			<?php endif; ?>

			<?php if ( 'yes' === $s['show_cart'] && class_exists( 'WooCommerce' ) ) : ?>
				<?php $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
				<button type="button" id="ff-open-mini-cart" class="ff-icon-btn ff-cart-link" aria-label="سبد خرید" title="سبد خرید">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
					<span class="ff-cart-count" data-count="<?php echo esc_attr( $cart_count ); ?>">
						<?php echo $cart_count > 0 ? esc_html( ff_to_persian_digits( $cart_count ) ) : ''; ?>
					</span>
				</button>
			<?php endif; ?>

			<?php if ( 'yes' === $s['show_cta'] ) : ?>
				<?php if ( 'link' === $s['cta_action'] && ! empty( $s['cta_url']['url'] ) ) : ?>
					<a href="<?php echo esc_url( $s['cta_url']['url'] ); ?>" class="ff-btn ff-btn-primary ff-hide-mobile">
						<?php echo esc_html( $s['cta_text'] ); ?>
					</a>
				<?php else : ?>
					<button type="button" class="ff-btn ff-btn-primary ff-hide-mobile" data-open-booking>
						<?php echo esc_html( $s['cta_text'] ); ?>
					</button>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( 'yes' === $s['show_mobile_menu'] ) : ?>
				<button type="button" id="ff-mobile-menu-open" class="ff-icon-btn ff-show-mobile" aria-label="باز کردن منو">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
				</button>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 4. Hero & Editable Metrics Strip Widget
 */
class FF_Elementor_Hero_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_hero_atelier';
	}
	public function get_title() {
		return 'هیرو و آمار مجموعه';
	}
	public function get_icon() {
		return 'eicon-banner';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$default_metrics = array();
		if ( ! empty( $d['metrics'] ) ) {
			foreach ( $d['metrics'] as $m ) {
				$default_metrics[] = array( 'value' => $m[0], 'label' => $m[1] );
			}
		}

		$this->start_controls_section(
			'section_content',
			array( 'label' => 'متن، تصویر و دکمه‌های هیرو' )
		);
		$this->add_control(
			'kicker',
			array( 'label' => 'برچسب بالای تیتر', 'type' => Controls_Manager::TEXT, 'default' => $d['hero_kicker'] ?? 'آتلیه زیبایی الهیه · تهران' )
		);
		$this->add_control(
			'title',
			array( 'label' => 'تیتر اصلی', 'type' => Controls_Manager::TEXTAREA, 'default' => $d['hero_title'] ?? 'زیبایی اصیل، با ظرافت و دانش روز' )
		);
		$this->add_control(
			'lead',
			array(
				'label'   => 'توضیحات',
				'type'    => Controls_Manager::TEXTAREA,
				'default' => $d['hero_subtitle'] ?? 'در مجموعه زیبایی آرکا، هر خدمت بر پایه آنالیز دقیق و کیفیت تخصصی طراحی می‌شود.',
			)
		);
		$this->add_control(
			'primary_btn_text',
			array( 'label' => 'متن دکمه اصلی', 'type' => Controls_Manager::TEXT, 'default' => $d['hero_btn_pri'] ?? 'رزرو مشاوره و نوبت' )
		);
		$this->add_control(
			'primary_btn_url',
			array( 'label' => 'لینک دکمه اصلی (خالی = باز کردن مودال رزرو)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ) )
		);
		$this->add_control(
			'secondary_btn_text',
			array( 'label' => 'متن دکمه دوم', 'type' => Controls_Manager::TEXT, 'default' => $d['hero_btn_sec'] ?? 'مشاهده خدمات و تعرفه‌ها' )
		);
		$this->add_control(
			'secondary_btn_url',
			array( 'label' => 'لینک دکمه دوم', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '/services/' ) )
		);
		$this->add_control(
			'hero_image',
			array(
				'label'   => 'تصویر اصلی',
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => ff_asset_image( $d['hero_img'] ?? 'hero_salon_atelier.jpg' ) ),
			)
		);
		$this->add_control(
			'trust_badges_text',
			array(
				'label'   => 'خط اعتماد پایین هیرو (جدا شده با |)',
				'type'    => Controls_Manager::TEXT,
				'default' => ! empty( $d['hero_trust'] ) ? implode( ' | ', $d['hero_trust'] ) : 'متریال ۱۰۰٪ اورجینال اروپایی | پروتکل استریل اتوکلاو | پذیرش با وقت قبلی',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_metrics',
			array( 'label' => 'نوار آمار ۴ ستونه (قابل ویرایش)' )
		);
		$this->add_control(
			'show_metrics',
			array( 'label' => 'نمایش نوار آمار', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' )
		);
		$metric_rep = new Repeater();
		$metric_rep->add_control( 'value', array( 'label' => 'عدد یا شاخص', 'type' => Controls_Manager::TEXT, 'default' => '۱۲+ سال' ) );
		$metric_rep->add_control( 'label', array( 'label' => 'عنوان زیر شاخص', 'type' => Controls_Manager::TEXT, 'default' => 'سابقه تخصصی' ) );
		$this->add_control(
			'metrics',
			array(
				'label'       => 'آیتم‌های آمار',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $metric_rep->get_controls(),
				'title_field' => '{{{ value }}} — {{{ label }}}',
				'default'     => $default_metrics,
				'condition'   => array( 'show_metrics' => 'yes' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_hero_style',
			array( 'label' => 'تایپوگرافی و رنگ', 'tab' => Controls_Manager::TAB_STYLE )
		);
		$this->add_control(
			'title_color',
			array( 'label' => 'رنگ تیتر اصلی', 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ff-hero-title' => 'color: {{VALUE}};' ) )
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array( 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .ff-hero-title' )
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$d       = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$img_url = ! empty( $s['hero_image']['url'] ) ? $s['hero_image']['url'] : ff_asset_image( $d['hero_img'] ?? 'hero_salon_atelier.jpg' );
		$pri_url = ! empty( $s['primary_btn_url']['url'] ) ? $s['primary_btn_url']['url'] : '';
		$sec_url = ! empty( $s['secondary_btn_url']['url'] ) ? $s['secondary_btn_url']['url'] : ff_get_page_url_by_slug( 'services', '/services/' );
		$badges  = array_filter( array_map( 'trim', explode( '|', (string) $s['trust_badges_text'] ) ) );

		$this->add_inline_editing_attributes( 'kicker', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'lead', 'basic' );
		$this->add_render_attribute( 'kicker', 'class', 'ff-kicker' );
		$this->add_render_attribute( 'title', 'class', 'ff-hero-title text-balance' );
		$this->add_render_attribute( 'lead', 'class', 'ff-hero-lead' );
		?>
		<section class="ff-container ff-section-hero">
			<div class="ff-hero-grid">
				<div class="ff-hero-copy">
					<div>
						<p <?php echo $this->get_render_attribute_string( 'kicker' ); ?>><?php echo esc_html( $s['kicker'] ); ?></p>
						<h1 <?php echo $this->get_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></h1>
						<p <?php echo $this->get_render_attribute_string( 'lead' ); ?>><?php echo esc_html( $s['lead'] ); ?></p>
						<div class="ff-hero-cta-row">
							<?php if ( $pri_url ) : ?>
								<a href="<?php echo esc_url( $pri_url ); ?>" class="ff-btn ff-btn-primary ff-btn-lg">
									<?php echo esc_html( $s['primary_btn_text'] ); ?>
								</a>
							<?php else : ?>
								<button type="button" class="ff-btn ff-btn-primary ff-btn-lg" data-open-booking>
									<?php echo esc_html( $s['primary_btn_text'] ); ?>
								</button>
							<?php endif; ?>

							<?php if ( ! empty( $s['secondary_btn_text'] ) ) : ?>
								<a href="<?php echo esc_url( $sec_url ); ?>" class="ff-btn ff-btn-outline ff-btn-lg">
									<?php echo esc_html( $s['secondary_btn_text'] ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( ! empty( $badges ) ) : ?>
						<div class="ff-hero-trust">
							<?php foreach ( $badges as $i => $badge ) : ?>
								<?php if ( $i > 0 ) : ?><span aria-hidden="true">·</span><?php endif; ?>
								<span><?php echo esc_html( $badge ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="ff-hero-media">
					<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>">
				</div>
			</div>

			<?php if ( 'yes' === $s['show_metrics'] && ! empty( $s['metrics'] ) ) : ?>
			<div class="ff-metrics-strip">
				<?php foreach ( $s['metrics'] as $metric ) : ?>
					<div class="ff-metric-cell">
						<strong class="tabular-nums"><?php echo esc_html( $metric['value'] ); ?></strong>
						<span><?php echo esc_html( $metric['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</section>
		<?php
	}
}

/**
 * 5. Services Grid Widget
 */
class FF_Elementor_Services_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_services_grid';
	}
	public function get_title() {
		return 'خدمات تخصصی (اسلایدر و شبکه)';
	}
	public function get_icon() {
		return 'eicon-slides';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$srvs = ff_get_default_services_data();
		$first = $srvs[0];

		$this->start_controls_section( 'section_services', array( 'label' => 'مدیریت کامل خدمات (المنتور)' ) );
		$this->add_control( 'show_header', array( 'label' => 'نمایش عنوان بالای بخش', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'kicker', array( 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => $d['services_kicker'] ?? 'دپارتمان‌های تخصصی', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'heading', array( 'label' => 'عنوان بخش', 'type' => Controls_Manager::TEXT, 'default' => $d['services_title'] ?? 'خدمات زیبایی با امضای آرکا', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'link_text', array( 'label' => 'متن لینک آرشیو', 'type' => Controls_Manager::TEXT, 'default' => $d['services_link'] ?? 'همه خدمات آتلیه ←', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'archive_url', array( 'label' => 'لینک دکمه همه خدمات (خالی = صفحه خدمات)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ), 'condition' => array( 'show_header' => 'yes' ) ) );

		$this->add_control( 'show_duration', array( 'label' => 'نمایش مدت زمان روی کارت', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'show_excerpt', array( 'label' => 'نمایش توضیح کوتاه روی کارت', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'show_price', array( 'label' => 'نمایش تعرفه روی کارت', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control(
			'card_btn_action',
			array(
				'label'   => 'دکمه‌های کارت خدمت',
				'type'    => Controls_Manager::SELECT,
				'default' => 'both',
				'options' => array(
					'both'    => 'دکمه جزئیات + دکمه رزرو فوری',
					'link'    => 'فقط ورود به صفحه جزئیات',
					'booking' => 'فقط باز کردن فرم رزرو فوری',
				),
			)
		);
		$this->add_control( 'detail_btn_text', array( 'label' => 'متن دکمه جزئیات', 'type' => Controls_Manager::TEXT, 'default' => 'جزئیات' ) );
		$this->add_control( 'card_btn_text', array( 'label' => 'متن دکمه رزرو پیش‌فرض', 'type' => Controls_Manager::TEXT, 'default' => $d['cta_text'] ?? 'رزرو نوبت' ) );

		$rep = new Repeater();
		$rep->add_control( 'img', array( 'label' => 'تصویر خدمت', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => $first['img'] ) ) );
		$rep->add_control( 'title', array( 'label' => 'عنوان خدمت', 'type' => Controls_Manager::TEXT, 'default' => 'خدمت تخصصی جدید' ) );
		$rep->add_control( 'meta', array( 'label' => 'دسته‌بندی و مدت زمان', 'type' => Controls_Manager::TEXT, 'default' => $first['meta'] ) );
		$rep->add_control( 'desc', array( 'label' => 'توضیح کوتاه روی کارت', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['desc'] ) );
		$rep->add_control( 'price', array( 'label' => 'متن تعرفه روی کارت', 'type' => Controls_Manager::TEXT, 'default' => $first['price'] ) );
		$rep->add_control( 'specialist', array( 'label' => 'متخصص ارشد (صفحه جزئیات)', 'type' => Controls_Manager::TEXT, 'default' => $first['specialist'] ) );
		$rep->add_control( 'price_range', array( 'label' => 'بازه کامل تعرفه (صفحه جزئیات)', 'type' => Controls_Manager::TEXT, 'default' => $first['price_range'] ) );
		$rep->add_control( 'full_desc', array( 'label' => 'توضیحات کامل در صفحه جزئیات', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['full_desc'] ) );
		$rep->add_control( 'highlights', array( 'label' => 'مزایا و استانداردها (هر مورد در یک خط)', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['highlights'] ) );
		$rep->add_control( 'btn_text', array( 'label' => 'متن دکمه رزرو (اختیاری)', 'type' => Controls_Manager::TEXT, 'default' => $first['btn_text'] ) );
		$rep->add_control( 'url', array( 'label' => 'لینک صفحه جزئیات اختصاصی (خالی = صفحه جزئیات خودکار المنتور)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );

		$this->add_control(
			'fallback_services',
			array(
				'label'       => 'لیست خدمات زیبایی (ویرایش، افزودن و حذف)',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => ff_el_default_services_repeater(),
			)
		);
		$this->end_controls_section();

		ff_el_register_slider_controls( $this, 'carousel' );
		ff_el_register_card_style_controls( $this );
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$is_slider = empty( $s['layout_mode'] ) || 'carousel' === $s['layout_mode'];
		$cols_d    = absint( $s['slides_desktop'] ?: 3 );
		$cols_t    = absint( $s['slides_tablet'] ?: 2 );
		$cols_m    = absint( $s['slides_mobile'] ?: 1 );
		$items     = ! empty( $s['fallback_services'] ) ? $s['fallback_services'] : ff_el_default_services_repeater();

		$archive_href     = ! empty( $s['archive_url']['url'] ) ? $s['archive_url']['url'] : ff_get_page_url_by_slug( 'services', '/services/' );
		$detail_base_url  = ff_get_page_url_by_slug( 'service-details', '/service-details/' );
		$source_post_id   = get_the_ID();
		$widget_id        = $this->get_id();
		$action_mode      = ! empty( $s['card_btn_action'] ) ? $s['card_btn_action'] : 'both';
		$detail_lbl       = ! empty( $s['detail_btn_text'] ) ? $s['detail_btn_text'] : 'جزئیات';
		$d_cta            = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults()['cta_text'] : 'رزرو نوبت';
		$default_book_lbl = ! empty( $s['card_btn_text'] ) ? $s['card_btn_text'] : $d_cta;

		$this->add_inline_editing_attributes( 'kicker', 'none' );
		$this->add_inline_editing_attributes( 'heading', 'none' );
		$this->add_render_attribute( 'kicker', 'class', 'ff-kicker' );
		$this->add_render_attribute( 'heading', 'class', 'ff-section-title' );

		$style_vars = sprintf( '--ff-cols-desktop:%d;--ff-cols-tablet:%d;--ff-cols-mobile:%d;', $cols_d, $cols_t, $cols_m );
		?>
		<div class="ff-el-services-wrap">
			<?php if ( 'yes' === $s['show_header'] ) : ?>
			<div class="ff-section-head">
				<div>
					<p <?php echo $this->get_render_attribute_string( 'kicker' ); ?>><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 <?php echo $this->get_render_attribute_string( 'heading' ); ?>><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<?php if ( ! empty( $s['link_text'] ) ) : ?>
					<a href="<?php echo esc_url( $archive_href ); ?>" class="ff-link-arrow"><?php echo esc_html( $s['link_text'] ); ?></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<?php if ( empty( $items ) ) : ?>
				<div class="ff-empty-box"><p>از پنل المنتور ← «لیست خدمات زیبایی» خدمات جدید اضافه کنید.</p></div>
			<?php else : ?>
				<div class="<?php echo $is_slider ? 'ff-slider' : ''; ?>" <?php echo $is_slider ? 'data-ff-slider data-autoplay="' . esc_attr( 'yes' === $s['autoplay'] ? 'yes' : 'no' ) . '" data-autoplay-speed="' . esc_attr( absint( $s['autoplay_speed'] ?: 4500 ) ) . '"' : ''; ?> style="<?php echo esc_attr( $style_vars ); ?>">
					<?php if ( $is_slider ) : ?><div class="ff-slider-viewport"><?php endif; ?>
					<div class="<?php echo $is_slider ? 'ff-slider-track' : 'ff-grid-3'; ?>">
						<?php foreach ( $items as $idx => $d ) : ?>
							<?php
							$fallback_srv_img = ( function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo() ) ? 'digital_studio_setup.jpg' : 'service_bridal_makeup.jpg';
							$img              = ! empty( $d['img']['url'] ) ? $d['img']['url'] : ff_asset_image( $fallback_srv_img );
							$custom_u = ! empty( $d['url']['url'] ) ? $d['url']['url'] : '';
							$item_url = $custom_u ?: add_query_arg(
								array(
									'ff_src' => $source_post_id,
									'ff_w'   => $widget_id,
									'ff_idx' => (int) $idx,
								),
								$detail_base_url
							);
							$book_lbl = ! empty( $d['btn_text'] ) ? str_replace( '←', '', $d['btn_text'] ) : $default_book_lbl;
							?>
							<div class="<?php echo $is_slider ? 'ff-slider-slide' : ''; ?>">
								<article class="ff-card">
									<a href="<?php echo esc_url( $item_url ); ?>" class="ff-card-media">
										<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $d['title'] ?? '' ); ?>" loading="lazy">
									</a>
									<div class="ff-card-body">
										<?php if ( 'yes' === $s['show_duration'] && ! empty( $d['meta'] ) ) : ?>
											<p class="ff-meta-line tabular-nums"><?php echo esc_html( $d['meta'] ); ?></p>
										<?php endif; ?>
										<h3 class="ff-card-title"><a href="<?php echo esc_url( $item_url ); ?>"><?php echo esc_html( $d['title'] ?? '' ); ?></a></h3>
										<?php if ( 'yes' === $s['show_excerpt'] && ! empty( $d['desc'] ) ) : ?>
											<p class="ff-card-excerpt"><?php echo esc_html( $d['desc'] ); ?></p>
										<?php endif; ?>
										<div class="ff-card-footer">
											<?php if ( 'yes' === $s['show_price'] && ! empty( $d['price'] ) ) : ?>
												<span class="ff-price-text tabular-nums"><?php echo esc_html( $d['price'] ); ?></span>
											<?php endif; ?>
											<div class="ff-card-actions-inline">
												<?php if ( 'booking' === $action_mode ) : ?>
													<button type="button" class="ff-link-arrow ff-link-btn" data-open-booking data-service="<?php echo esc_attr( $d['title'] ?? '' ); ?>"><?php echo esc_html( trim( $book_lbl ) ); ?> ←</button>
												<?php elseif ( 'link' === $action_mode ) : ?>
													<a href="<?php echo esc_url( $item_url ); ?>" class="ff-link-arrow"><?php echo esc_html( $detail_lbl ); ?> ←</a>
												<?php else : ?>
													<a href="<?php echo esc_url( $item_url ); ?>" class="ff-link-arrow"><?php echo esc_html( $detail_lbl ); ?></a>
													<button type="button" class="ff-btn ff-btn-primary" style="padding:0.35rem 0.75rem;font-size:0.75rem;" data-open-booking data-service="<?php echo esc_attr( $d['title'] ?? '' ); ?>"><?php echo esc_html( trim( $book_lbl ) ); ?></button>
												<?php endif; ?>
											</div>
										</div>
									</div>
								</article>
							</div>
						<?php endforeach; ?>
					</div>
					<?php if ( $is_slider ) : ?>
						</div>
						<?php ff_el_render_slider_nav( $s['show_arrows'] ?? 'yes', $s['show_dots'] ?? 'yes' ); ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 6. Founder & Editable Standards Grid Widget
 */
class FF_Elementor_Founder_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_founder_standards';
	}
	public function get_title() {
		return 'معرفی مؤسس و استانداردها';
	}
	public function get_icon() {
		return 'eicon-person';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$default_standards = array();
		if ( ! empty( $d['standards'] ) ) {
			foreach ( $d['standards'] as $st ) {
				$default_standards[] = array( 'std_title' => $st[0], 'std_desc' => $st[1] );
			}
		}

		$this->start_controls_section( 'section_founder', array( 'label' => 'محتوای فلسفه و استاندارد مجموعه' ) );
		$this->add_control(
			'portrait',
			array(
				'label'   => 'تصویر شاخص بخش',
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => ff_asset_image( $d['founder_img'] ?? 'founder_atelier_portrait.jpg' ) ),
			)
		);
		$this->add_control( 'kicker', array( 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => $d['founder_kicker'] ?? 'فلسفه مجموعه زیبایی آرکا' ) );
		$this->add_control( 'title', array( 'label' => 'عنوان اصلی', 'type' => Controls_Manager::TEXTAREA, 'default' => $d['founder_title'] ?? 'زیبایی ماندگار از احترام به ساختار طبیعی پوست و مو آغاز می‌شود' ) );
		$this->add_control( 'description', array( 'label' => 'متن معرفی', 'type' => Controls_Manager::TEXTAREA, 'default' => $d['founder_desc'] ?? 'ما در آتلیه زیبایی آرکا بر طراحی اختصاصی و سلامت بلندمدت تمرکز داریم.' ) );

		$std_rep = new Repeater();
		$std_rep->add_control( 'std_title', array( 'label' => 'عنوان استاندارد', 'type' => Controls_Manager::TEXT, 'default' => 'استاندارد مجموعه' ) );
		$std_rep->add_control( 'std_desc', array( 'label' => 'توضیح استاندارد', 'type' => Controls_Manager::TEXTAREA, 'default' => 'شرح کوتاه استاندارد...' ) );
		$this->add_control(
			'standards',
			array(
				'label'       => 'کارت‌های استاندارد (قابل ویرایش)',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $std_rep->get_controls(),
				'title_field' => '{{{ std_title }}}',
				'default'     => $default_standards,
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$d   = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$img = ! empty( $s['portrait']['url'] ) ? $s['portrait']['url'] : ff_asset_image( $d['founder_img'] ?? 'founder_atelier_portrait.jpg' );

		$this->add_inline_editing_attributes( 'kicker', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'description', 'basic' );
		$this->add_render_attribute( 'kicker', 'class', 'ff-kicker' );
		$this->add_render_attribute( 'title', 'class', 'ff-section-title text-balance' );
		$this->add_render_attribute( 'description', 'class', 'ff-body-lead' );
		?>
		<section class="ff-band-subtle">
			<div class="ff-container ff-founder-grid">
				<div class="ff-founder-media">
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $s['kicker'] ); ?>">
				</div>
				<div class="ff-founder-content">
					<p <?php echo $this->get_render_attribute_string( 'kicker' ); ?>><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 <?php echo $this->get_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></h2>
					<p <?php echo $this->get_render_attribute_string( 'description' ); ?>><?php echo esc_html( $s['description'] ); ?></p>
					<?php if ( ! empty( $s['standards'] ) ) : ?>
						<div class="ff-standards-grid">
							<?php foreach ( $s['standards'] as $item ) : ?>
								<div class="ff-standard-item">
									<h3><?php echo esc_html( $item['std_title'] ); ?></h3>
									<p><?php echo esc_html( $item['std_desc'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}

/**
 * 7. WooCommerce Luxury Products Grid Widget
 */
class FF_Elementor_Products_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_wc_products_grid';
	}
	public function get_title() {
		return 'فروشگاه محصولات ووکامرس';
	}
	public function get_icon() {
		return 'eicon-products';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$this->start_controls_section( 'section_wc', array( 'label' => 'تنظیمات محصولات ووکامرس' ) );
		$this->add_control( 'show_header', array( 'label' => 'نمایش عنوان بالای فروشگاه', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'kicker', array( 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => $d['wc_kicker'] ?? 'فروشگاه ووکامرس آتلیه', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'heading', array( 'label' => 'عنوان بخش', 'type' => Controls_Manager::TEXT, 'default' => $d['wc_title'] ?? 'محصولات منتخب برای خانه', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'link_text', array( 'label' => 'متن لینک فروشگاه', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده همه محصولات ←', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'limit', array( 'label' => 'تعداد محصولات', 'type' => Controls_Manager::NUMBER, 'default' => 6, 'min' => 1, 'max' => 24 ) );
		$this->add_control(
			'orderby',
			array(
				'label'   => 'مرتب‌سازی بر اساس',
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array( 'date' => 'جدیدترین‌ها', 'popularity' => 'پرفروش‌ترین‌ها', 'price' => 'قیمت' ),
			)
		);
		$this->end_controls_section();

		ff_el_register_slider_controls( $this, 'carousel' );
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$is_slider = empty( $s['layout_mode'] ) || 'carousel' === $s['layout_mode'];
		$cols_d    = absint( $s['slides_desktop'] ?: 3 );
		$cols_t    = absint( $s['slides_tablet'] ?: 2 );
		$cols_m    = absint( $s['slides_mobile'] ?: 1 );
		$style_var = sprintf( '--ff-cols-desktop:%d;--ff-cols-tablet:%d;--ff-cols-mobile:%d;', $cols_d, $cols_t, $cols_m );

		$this->add_inline_editing_attributes( 'kicker', 'none' );
		$this->add_inline_editing_attributes( 'heading', 'none' );
		$this->add_render_attribute( 'kicker', 'class', 'ff-kicker' );
		$this->add_render_attribute( 'heading', 'class', 'ff-section-title' );

		if ( ! class_exists( 'WooCommerce' ) ) {
			echo '<div class="ff-empty-box"><p>برای نمایش محصولات، افزونه WooCommerce را فعال نمایید.</p></div>';
			return;
		}
		$products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => absint( $s['limit'] ?: 6 ),
				'orderby' => sanitize_key( $s['orderby'] ?: 'date' ),
			)
		);
		?>
		<div class="ff-el-products-wrap">
			<?php if ( 'yes' === $s['show_header'] ) : ?>
			<div class="ff-section-head">
				<div>
					<p <?php echo $this->get_render_attribute_string( 'kicker' ); ?>><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 <?php echo $this->get_render_attribute_string( 'heading' ); ?>><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<?php if ( ! empty( $s['link_text'] ) ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ff-link-arrow"><?php echo esc_html( $s['link_text'] ); ?></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
			<?php if ( ! empty( $products ) ) : ?>
				<div class="woocommerce <?php echo $is_slider ? 'ff-slider' : ''; ?>" <?php echo $is_slider ? 'data-ff-slider data-autoplay="' . esc_attr( 'yes' === ( $s['autoplay'] ?? 'yes' ) ? 'yes' : 'no' ) . '" data-autoplay-speed="' . esc_attr( absint( $s['autoplay_speed'] ?: 4500 ) ) . '"' : ''; ?> style="<?php echo esc_attr( $style_var ); ?>">
					<?php if ( $is_slider ) : ?><div class="ff-slider-viewport"><?php endif; ?>
					<ul class="products columns-3 <?php echo $is_slider ? 'ff-slider-track' : 'ff-wc-grid'; ?>">
						<?php
						if ( $is_slider ) {
							add_filter( 'woocommerce_post_class', 'ff_el_wc_slider_post_class', 99 );
						}
						foreach ( $products as $product_obj ) {
							$post_object = get_post( $product_obj->get_id() );
							setup_postdata( $GLOBALS['post'] =& $post_object );
							wc_get_template_part( 'content', 'product' );
						}
						if ( $is_slider ) {
							remove_filter( 'woocommerce_post_class', 'ff_el_wc_slider_post_class', 99 );
						}
						wp_reset_postdata();
						?>
					</ul>
					<?php if ( $is_slider ) : ?>
						</div>
						<?php ff_el_render_slider_nav( $s['show_arrows'] ?? 'yes', $s['show_dots'] ?? 'yes' ); ?>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div class="ff-empty-box"><p>محصولی در ووکامرس ثبت نشده است. از بخش محصولات ← افزودن محصول جدید کالا اضافه کنید.</p></div>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 8. Portfolio Showcase Widget (Carousel / Slider + Dashboard Live Sync)
 */
class FF_Elementor_Portfolio_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_portfolio_grid';
	}
	public function get_title() {
		return 'نمونه‌کارها (اسلایدر و شبکه)';
	}
	public function get_icon() {
		return 'eicon-photo-library';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$prts = ff_get_default_portfolio_data();
		$first = $prts[0];

		$this->start_controls_section( 'section_port', array( 'label' => 'مدیریت کامل نمونه‌کارها (المنتور)' ) );
		$this->add_control( 'show_header', array( 'label' => 'نمایش عنوان بالای گالری', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'kicker', array( 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => $d['portfolio_kicker'] ?? 'گالری واقعی آتلیه', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'heading', array( 'label' => 'عنوان بخش', 'type' => Controls_Manager::TEXT, 'default' => $d['portfolio_title'] ?? 'نمونه‌کارها و نتایج مستند', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'link_text', array( 'label' => 'متن لینک آرشیو', 'type' => Controls_Manager::TEXT, 'default' => $d['portfolio_link'] ?? 'مشاهده همه نمونه‌کارها ←', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'archive_url', array( 'label' => 'لینک دکمه همه نمونه‌کارها (خالی = صفحه نمونه‌کارها)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ), 'condition' => array( 'show_header' => 'yes' ) ) );

		$this->add_control( 'show_artist', array( 'label' => 'نمایش نام متخصص و دسته', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'show_excerpt', array( 'label' => 'نمایش توضیح کوتاه', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'show_outcome', array( 'label' => 'نمایش دستاورد مستند', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'card_btn_text', array( 'label' => 'متن دکمه کارت', 'type' => Controls_Manager::TEXT, 'default' => 'جزئیات ←' ) );

		$rep = new Repeater();
		$rep->add_control( 'img', array( 'label' => 'تصویر نمونه‌کار', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => $first['img'] ) ) );
		$rep->add_control( 'meta', array( 'label' => 'متخصص و دسته‌بندی', 'type' => Controls_Manager::TEXT, 'default' => $first['meta'] ) );
		$rep->add_control( 'title', array( 'label' => 'عنوان پروژه', 'type' => Controls_Manager::TEXT, 'default' => $first['title'] ) );
		$rep->add_control( 'duration', array( 'label' => 'زمان اجرا (صفحه جزئیات)', 'type' => Controls_Manager::TEXT, 'default' => $first['duration'] ) );
		$rep->add_control( 'desc', array( 'label' => 'توضیح کوتاه', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['desc'] ) );
		$rep->add_control( 'outcome', array( 'label' => 'نتیجه مستند', 'type' => Controls_Manager::TEXT, 'default' => $first['outcome'] ) );
		$rep->add_control( 'challenge', array( 'label' => 'وضعیت اولیه و چالش (صفحه جزئیات)', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['challenge'] ) );
		$rep->add_control( 'technique', array( 'label' => 'تکنیک اجراشده (صفحه جزئیات)', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['technique'] ) );
		$rep->add_control( 'quote', array( 'label' => 'نظر مراجعه‌کننده (صفحه جزئیات)', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['quote'] ) );
		$rep->add_control( 'url', array( 'label' => 'لینک صفحه جزئیات اختصاصی (خالی = صفحه جزئیات خودکار المنتور)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );

		$this->add_control(
			'custom_portfolio',
			array(
				'label'       => 'لیست نمونه‌کارها (ویرایش، افزودن و حذف)',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => ff_el_default_portfolio_repeater(),
			)
		);
		$this->end_controls_section();

		ff_el_register_slider_controls( $this, 'carousel' );
		ff_el_register_card_style_controls( $this );
	}

	protected function render() {
		$s               = $this->get_settings_for_display();
		$is_slider       = empty( $s['layout_mode'] ) || 'carousel' === $s['layout_mode'];
		$cols_d          = absint( $s['slides_desktop'] ?: 3 );
		$cols_t          = absint( $s['slides_tablet'] ?: 2 );
		$cols_m          = absint( $s['slides_mobile'] ?: 1 );
		$btn_label       = ! empty( $s['card_btn_text'] ) ? $s['card_btn_text'] : 'جزئیات ←';
		$items           = ! empty( $s['custom_portfolio'] ) ? $s['custom_portfolio'] : ff_el_default_portfolio_repeater();
		$archive_href    = ! empty( $s['archive_url']['url'] ) ? $s['archive_url']['url'] : ff_get_page_url_by_slug( 'portfolio', '/portfolio/' );
		$detail_base_url = ff_get_page_url_by_slug( 'portfolio-details', '/portfolio-details/' );
		$source_post_id  = get_the_ID();
		$widget_id       = $this->get_id();

		$this->add_inline_editing_attributes( 'kicker', 'none' );
		$this->add_inline_editing_attributes( 'heading', 'none' );
		$this->add_render_attribute( 'kicker', 'class', 'ff-kicker' );
		$this->add_render_attribute( 'heading', 'class', 'ff-section-title' );

		$style_vars = sprintf( '--ff-cols-desktop:%d;--ff-cols-tablet:%d;--ff-cols-mobile:%d;', $cols_d, $cols_t, $cols_m );
		?>
		<div class="ff-el-portfolio-wrap">
			<?php if ( 'yes' === $s['show_header'] ) : ?>
			<div class="ff-section-head">
				<div>
					<p <?php echo $this->get_render_attribute_string( 'kicker' ); ?>><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 <?php echo $this->get_render_attribute_string( 'heading' ); ?>><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<?php if ( ! empty( $s['link_text'] ) ) : ?>
					<a href="<?php echo esc_url( $archive_href ); ?>" class="ff-link-arrow"><?php echo esc_html( $s['link_text'] ); ?></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<?php if ( empty( $items ) ) : ?>
				<div class="ff-empty-box"><p>از پنل المنتور ← «لیست نمونه‌کارها» پروژه جدید اضافه کنید.</p></div>
			<?php else : ?>
				<div class="<?php echo $is_slider ? 'ff-slider' : ''; ?>" <?php echo $is_slider ? 'data-ff-slider data-autoplay="' . esc_attr( 'yes' === $s['autoplay'] ? 'yes' : 'no' ) . '" data-autoplay-speed="' . esc_attr( absint( $s['autoplay_speed'] ?: 4500 ) ) . '"' : ''; ?> style="<?php echo esc_attr( $style_vars ); ?>">
					<?php if ( $is_slider ) : ?><div class="ff-slider-viewport"><?php endif; ?>
					<div class="<?php echo $is_slider ? 'ff-slider-track' : 'ff-grid-3'; ?>">
						<?php foreach ( $items as $idx => $d ) : ?>
							<?php
							$fallback_prt_img = ( function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo() ) ? 'digital_hero_workspace.jpg' : 'service_hair_coloring.jpg';
							$img              = ! empty( $d['img']['url'] ) ? $d['img']['url'] : ff_asset_image( $fallback_prt_img );
							$custom_u = ! empty( $d['url']['url'] ) ? $d['url']['url'] : '';
							$item_url = $custom_u ?: add_query_arg(
								array(
									'ff_src' => $source_post_id,
									'ff_w'   => $widget_id,
									'ff_idx' => (int) $idx,
								),
								$detail_base_url
							);
							?>
							<div class="<?php echo $is_slider ? 'ff-slider-slide' : ''; ?>">
								<article class="ff-card">
									<a href="<?php echo esc_url( $item_url ); ?>" class="ff-card-media"><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $d['title'] ?? '' ); ?>" loading="lazy"></a>
									<div class="ff-card-body">
										<?php if ( 'yes' === $s['show_artist'] && ! empty( $d['meta'] ) ) : ?><p class="ff-meta-line"><?php echo esc_html( $d['meta'] ); ?></p><?php endif; ?>
										<h3 class="ff-card-title"><a href="<?php echo esc_url( $item_url ); ?>"><?php echo esc_html( $d['title'] ?? '' ); ?></a></h3>
										<?php if ( 'yes' === $s['show_excerpt'] && ! empty( $d['desc'] ) ) : ?><p class="ff-card-excerpt"><?php echo esc_html( $d['desc'] ); ?></p><?php endif; ?>
										<div class="ff-card-footer">
											<?php if ( 'yes' === $s['show_outcome'] && ! empty( $d['outcome'] ) ) : ?><span class="ff-gold-text"><?php echo esc_html( $d['outcome'] ); ?></span><?php endif; ?>
											<a href="<?php echo esc_url( $item_url ); ?>" class="ff-link-arrow"><?php echo esc_html( $btn_label ); ?></a>
										</div>
									</div>
								</article>
							</div>
						<?php endforeach; ?>
					</div>
					<?php if ( $is_slider ) : ?>
						</div>
						<?php ff_el_render_slider_nav( $s['show_arrows'] ?? 'yes', $s['show_dots'] ?? 'yes' ); ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 9. Latest Journal Articles Widget
 */
class FF_Elementor_Journal_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_journal_list';
	}
	public function get_title() {
		return 'تازه‌ترین مقالات مجله تخصصی';
	}
	public function get_icon() {
		return 'eicon-posts-grid';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$this->start_controls_section( 'section_journal', array( 'label' => 'تنظیمات مقالات' ) );
		$this->add_control( 'show_header', array( 'label' => 'نمایش عنوان بالای لیست', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'kicker', array( 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => $d['journal_kicker'] ?? 'مجله تخصصی', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'heading', array( 'label' => 'عنوان بخش', 'type' => Controls_Manager::TEXT, 'default' => $d['journal_title'] ?? 'تازه‌ترین نوشتارهای تخصصی', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'link_text', array( 'label' => 'متن لینک آرشیو', 'type' => Controls_Manager::TEXT, 'default' => 'آرشیو مقالات', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'limit', array( 'label' => 'تعداد مقالات', 'type' => Controls_Manager::NUMBER, 'default' => 3, 'min' => 1, 'max' => 9 ) );
		$this->add_control(
			'card_layout',
			array(
				'label'   => 'چیدمان نمایش مقالات',
				'type'    => Controls_Manager::SELECT,
				'default' => 'list',
				'options' => array(
					'list'  => 'لیست متنی فشرده (سبک مجله)',
					'cards' => 'کارت‌های سه‌ستونه با تصویر',
				),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s           = $this->get_settings_for_display();
		$blog_url    = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/?post_type=post' );
		$card_layout = ! empty( $s['card_layout'] ) ? $s['card_layout'] : 'list';
		$is_dig      = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();
		$fallback_im = ff_asset_image( $is_dig ? 'digital_hero_workspace.jpg' : 'service_facial_care.jpg' );
		$query       = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => absint( $s['limit'] ?: 3 ),
				'post_status'    => 'publish',
			)
		);
		$this->add_inline_editing_attributes( 'kicker', 'none' );
		$this->add_inline_editing_attributes( 'heading', 'none' );
		$this->add_render_attribute( 'kicker', 'class', 'ff-kicker' );
		$this->add_render_attribute( 'heading', 'class', 'ff-section-subtitle' );
		?>
		<div>
			<?php if ( 'yes' === $s['show_header'] ) : ?>
			<div class="ff-section-head-compact">
				<div>
					<p <?php echo $this->get_render_attribute_string( 'kicker' ); ?>><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 <?php echo $this->get_render_attribute_string( 'heading' ); ?>><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<?php if ( ! empty( $s['link_text'] ) ) : ?>
					<a href="<?php echo esc_url( $blog_url ); ?>" class="ff-link-arrow"><?php echo esc_html( $s['link_text'] ); ?></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<?php if ( 'cards' === $card_layout ) : ?>
				<div class="ff-grid-3 ff-journal-grid">
					<?php if ( $query->have_posts() ) : ?>
						<?php while ( $query->have_posts() ) : $query->the_post(); ?>
							<?php $thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) ?: $fallback_im; ?>
							<article class="ff-card ff-journal-card">
								<a href="<?php the_permalink(); ?>" class="ff-card-media ff-journal-media">
									<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
								</a>
								<div class="ff-card-body">
									<p class="ff-meta-line"><?php echo esc_html( get_the_date() ); ?></p>
									<h3 class="ff-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p class="ff-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
									<div class="ff-card-footer">
										<a href="<?php the_permalink(); ?>" class="ff-link-arrow">مطالعه بررسی کامل ←</a>
									</div>
								</div>
							</article>
						<?php endwhile; wp_reset_postdata(); ?>
					<?php else : ?>
						<?php
						$d_blog_def = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
						$posts_arr  = ! empty( $d_blog_def['blog_posts'] ) ? $d_blog_def['blog_posts'] : array(
							array( 'cat' => 'راهنمای خرید', 'title' => 'راهنمای انتخاب لپ‌تاپ مهندسی و تدوین در سال ۱۴۰۵', 'excerpt' => 'بررسی دقیق تفاوت پردازنده‌ها، ظرفیت رم مورد نیاز و معیارهای واقعی نمایشگر برای طراحان.' ),
						);
						foreach ( array_slice( $posts_arr, 0, absint( $s['limit'] ?: 3 ) ) as $fp ) :
							?>
							<article class="ff-card ff-journal-card">
								<div class="ff-card-media ff-journal-media">
									<img src="<?php echo esc_url( $fallback_im ); ?>" alt="<?php echo esc_attr( $fp['title'] ); ?>" loading="lazy">
								</div>
								<div class="ff-card-body">
									<p class="ff-meta-line"><?php echo esc_html( $fp['cat'] ); ?> · ۵ دقیقه مطالعه</p>
									<h3 class="ff-card-title"><?php echo esc_html( $fp['title'] ); ?></h3>
									<p class="ff-card-excerpt"><?php echo esc_html( $fp['excerpt'] ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div class="ff-list-box">
					<?php if ( $query->have_posts() ) : ?>
						<?php while ( $query->have_posts() ) : $query->the_post(); ?>
							<article class="ff-list-row">
								<p class="ff-meta-line"><?php echo esc_html( get_the_date() ); ?></p>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="ff-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
							</article>
						<?php endwhile; wp_reset_postdata(); ?>
					<?php else : ?>
						<?php
						$d_blog_def = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
						$fp         = ! empty( $d_blog_def['blog_posts'][0] ) ? $d_blog_def['blog_posts'][0] : array(
							'cat'     => 'مراقبت پوست',
							'title'   => 'تقویم طلایی آماده‌سازی پوست عروس از ۳ ماه قبل تا روز مراسم',
							'excerpt' => 'چگونه بدون ریسک التهاب و با برنامه‌ریزی علمی، پوستی شفاف و آماده برای میکاپ روز عروسی بسازید.',
						);
						?>
						<div class="ff-list-row">
							<p class="ff-meta-line"><?php echo esc_html( $fp['cat'] ); ?> · ۵ دقیقه مطالعه</p>
							<h3><?php echo esc_html( $fp['title'] ); ?></h3>
							<p class="ff-card-excerpt"><?php echo esc_html( $fp['excerpt'] ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 10. FAQ + Booking CTA Widget (Fully Editable)
 */
class FF_Elementor_FAQ_CTA_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_faq_cta';
	}
	public function get_title() {
		return 'پرسش‌های متداول و باکس رزرو';
	}
	public function get_icon() {
		return 'eicon-accordion';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$default_faqs = array();
		if ( ! empty( $d['faqs'] ) ) {
			foreach ( $d['faqs'] as $fq ) {
				$default_faqs[] = array( 'question' => $fq['q'], 'answer' => $fq['a'] );
			}
		}

		$this->start_controls_section( 'section_faqs', array( 'label' => 'پرسش‌های متداول' ) );
		$this->add_control( 'faq_kicker', array( 'label' => 'زیرعنوان پرسش‌ها', 'type' => Controls_Manager::TEXT, 'default' => $d['faq_kicker'] ?? 'پاسخ به سوالات رایج' ) );
		$this->add_control( 'faq_heading', array( 'label' => 'عنوان بخش پرسش‌ها', 'type' => Controls_Manager::TEXT, 'default' => $d['faq_title'] ?? 'پرسش‌های متداول' ) );

		$repeater = new Repeater();
		$repeater->add_control( 'question', array( 'label' => 'سوال', 'type' => Controls_Manager::TEXT, 'default' => 'سوال متداول' ) );
		$repeater->add_control( 'answer', array( 'label' => 'پاسخ', 'type' => Controls_Manager::TEXTAREA, 'default' => 'پاسخ کامل...' ) );

		$this->add_control(
			'faq_list',
			array(
				'label'       => 'لیست سوالات',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $default_faqs,
				'title_field' => '{{{ question }}}',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_cta_box', array( 'label' => 'باکس رزرو پایانی' ) );
		$this->add_control( 'show_cta', array( 'label' => 'نمایش باکس رزرو پایانی', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'cta_kicker', array( 'label' => 'زیرعنوان باکس رزرو', 'type' => Controls_Manager::TEXT, 'default' => $d['cta_kicker'] ?? 'مشاوره تخصصی', 'condition' => array( 'show_cta' => 'yes' ) ) );
		$this->add_control( 'cta_title', array( 'label' => 'تیتر باکس رزرو', 'type' => Controls_Manager::TEXT, 'default' => $d['cta_title'] ?? 'آماده برنامه‌ریزی وقت اختصاصی خود در مجموعه آرکا هستید؟', 'condition' => array( 'show_cta' => 'yes' ) ) );
		$this->add_control( 'cta_desc', array( 'label' => 'توضیح کوتاه', 'type' => Controls_Manager::TEXTAREA, 'default' => $d['cta_desc'] ?? 'برای دریافت مشاوره تخصصی زمان دلخواه خود را ثبت کنید.', 'condition' => array( 'show_cta' => 'yes' ) ) );
		$this->add_control( 'cta_btn', array( 'label' => 'متن دکمه رزرو', 'type' => Controls_Manager::TEXT, 'default' => $d['cta_btn_pri'] ?? 'رزرو آنلاین', 'condition' => array( 'show_cta' => 'yes' ) ) );
		$this->add_control( 'cta_sec_btn', array( 'label' => 'متن دکمه دوم (اختیاری)', 'type' => Controls_Manager::TEXT, 'default' => $d['cta_btn_sec'] ?? 'فروشگاه محصولات', 'condition' => array( 'show_cta' => 'yes' ) ) );
		$this->add_control( 'cta_sec_url', array( 'label' => 'لینک دکمه دوم', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '/shop/' ), 'condition' => array( 'show_cta' => 'yes' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->add_inline_editing_attributes( 'faq_heading', 'none' );
		$this->add_inline_editing_attributes( 'cta_title', 'none' );
		$this->add_render_attribute( 'faq_heading', 'class', 'ff-section-subtitle' );
		$this->add_render_attribute( 'cta_title', 'class', 'ff-section-title' );
		?>
		<div>
			<?php if ( ! empty( $s['faq_heading'] ) ) : ?>
				<div class="ff-section-head-compact">
					<div>
						<p class="ff-kicker"><?php echo esc_html( $s['faq_kicker'] ); ?></p>
						<h2 <?php echo $this->get_render_attribute_string( 'faq_heading' ); ?>><?php echo esc_html( $s['faq_heading'] ); ?></h2>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $s['faq_list'] ) ) : ?>
			<div class="ff-faq-box">
				<?php foreach ( $s['faq_list'] as $idx => $faq ) : ?>
					<div class="ff-faq-item <?php echo 0 === $idx ? 'is-open' : ''; ?>">
						<button type="button" class="ff-faq-trigger" aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
							<span><?php echo esc_html( $faq['question'] ); ?></span>
							<span class="ff-faq-chevron" aria-hidden="true">⌄</span>
						</button>
						<div class="ff-faq-answer"><p><?php echo esc_html( $faq['answer'] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<?php if ( 'yes' === $s['show_cta'] ) : ?>
				<div class="ff-cta-banner ff-mt-lg">
					<div>
						<p class="ff-kicker"><?php echo esc_html( $s['cta_kicker'] ); ?></p>
						<h2 <?php echo $this->get_render_attribute_string( 'cta_title' ); ?>><?php echo esc_html( $s['cta_title'] ); ?></h2>
						<?php if ( ! empty( $s['cta_desc'] ) ) : ?>
							<p class="ff-card-excerpt"><?php echo esc_html( $s['cta_desc'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="ff-cta-actions">
						<button type="button" class="ff-btn ff-btn-primary ff-btn-lg" data-open-booking>
							<?php echo esc_html( $s['cta_btn'] ); ?>
						</button>
						<?php if ( ! empty( $s['cta_sec_btn'] ) ) : ?>
							<?php $sec_href = ! empty( $s['cta_sec_url']['url'] ) ? $s['cta_sec_url']['url'] : ( class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>
							<a href="<?php echo esc_url( $sec_href ); ?>" class="ff-btn ff-btn-outline ff-btn-lg"><?php echo esc_html( $s['cta_sec_btn'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 11. Team Members Grid Widget (About Page)
 */
class FF_Elementor_Team_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_team_grid';
	}
	public function get_title() {
		return 'تیم متخصصان مجموعه';
	}
	public function get_icon() {
		return 'eicon-user-circle-o';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$default_members = array();
		if ( ! empty( $d['team'] ) ) {
			foreach ( $d['team'] as $tm ) {
				$row = array(
					'name' => $tm['name'],
					'exp'  => $tm['exp'],
					'role' => $tm['role'],
					'spec' => $tm['spec'],
					'bio'  => $tm['bio'],
				);
				if ( ! empty( $tm['img'] ) ) {
					$row['avatar'] = array( 'url' => $tm['img'] );
				}
				$default_members[] = $row;
			}
		}

		$this->start_controls_section( 'section_team', array( 'label' => 'معرفی تیم' ) );
		$this->add_control( 'show_header', array( 'label' => 'نمایش عنوان بالای تیم', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'kicker', array( 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => 'مدیران دپارتمان‌ها', 'condition' => array( 'show_header' => 'yes' ) ) );
		$this->add_control( 'heading', array( 'label' => 'عنوان بخش', 'type' => Controls_Manager::TEXT, 'default' => $d['team_heading'] ?? 'تیم متخصصان مجموعه زیبایی آرکا', 'condition' => array( 'show_header' => 'yes' ) ) );

		$rep = new Repeater();
		$rep->add_control( 'name', array( 'label' => 'نام و نام خانوادگی', 'type' => Controls_Manager::TEXT, 'default' => 'آتنا رستگار' ) );
		$rep->add_control( 'exp', array( 'label' => 'سابقه کاری', 'type' => Controls_Manager::TEXT, 'default' => '۱۲ سال سابقه' ) );
		$rep->add_control( 'role', array( 'label' => 'سمت تخصصی', 'type' => Controls_Manager::TEXT, 'default' => 'مدیر تخصصی دپارتمان' ) );
		$rep->add_control( 'spec', array( 'label' => 'تخصص‌ها', 'type' => Controls_Manager::TEXT, 'default' => 'تخصص‌های مرتبط' ) );
		$rep->add_control( 'bio', array( 'label' => 'معرفی کوتاه', 'type' => Controls_Manager::TEXTAREA, 'default' => 'توضیحات سابقه و مدارک...' ) );
		$rep->add_control( 'avatar', array( 'label' => 'تصویر پرتره (اختیاری)', 'type' => Controls_Manager::MEDIA ) );

		$this->add_control(
			'members',
			array(
				'label'       => 'اعضای تیم',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ name }}} — {{{ role }}}',
				'default'     => $default_members,
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->add_inline_editing_attributes( 'heading', 'none' );
		$this->add_render_attribute( 'heading', 'class', 'ff-section-title' );
		?>
		<div>
			<?php if ( 'yes' === $s['show_header'] ) : ?>
			<div class="ff-section-head">
				<div>
					<p class="ff-kicker"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 <?php echo $this->get_render_attribute_string( 'heading' ); ?>><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
			</div>
			<?php endif; ?>
			<div class="ff-grid-2">
				<?php foreach ( $s['members'] as $member ) : ?>
					<div class="ff-card ff-card-pad ff-team-card">
						<?php if ( ! empty( $member['avatar']['url'] ) ) : ?>
							<img src="<?php echo esc_url( $member['avatar']['url'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" class="ff-team-avatar">
						<?php else : ?>
							<div class="ff-team-monogram" aria-hidden="true"><?php echo esc_html( mb_substr( $member['name'], 0, 1 ) ); ?></div>
						<?php endif; ?>
						<div>
							<div class="ff-team-top">
								<h3><?php echo esc_html( $member['name'] ); ?></h3>
								<span class="ff-gold-text tabular-nums">· <?php echo esc_html( $member['exp'] ); ?></span>
							</div>
							<p class="ff-team-role"><?php echo esc_html( $member['role'] ); ?></p>
							<p class="ff-meta-line">تخصص: <?php echo esc_html( $member['spec'] ); ?></p>
							<p class="ff-card-excerpt"><?php echo esc_html( $member['bio'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}

/**
 * 12. Editable Contact Information + Interactive Contact Form Widget
 */
class FF_Elementor_Contact_Box_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_contact_box';
	}
	public function get_title() {
		return 'اطلاعات تماس و فرم ارتباط با ما';
	}
	public function get_icon() {
		return 'eicon-form-horizontal';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$d = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
		$this->start_controls_section( 'section_contact_info', array( 'label' => 'اطلاعات تماس مجموعه' ) );
		$this->add_control( 'address', array( 'label' => 'نشانی', 'type' => Controls_Manager::TEXTAREA, 'default' => get_theme_mod( 'ff_salon_address', $d['address'] ?? '' ) ) );
		$this->add_control( 'phone', array( 'label' => 'تلفن ثابت', 'type' => Controls_Manager::TEXT, 'default' => get_theme_mod( 'ff_salon_phone', $d['phone'] ?? '' ) ) );
		$this->add_control( 'mobile', array( 'label' => 'شماره همراه', 'type' => Controls_Manager::TEXT, 'default' => get_theme_mod( 'ff_salon_mobile', $d['mobile'] ?? '' ) ) );
		$this->add_control( 'email', array( 'label' => 'ایمیل رسمی', 'type' => Controls_Manager::TEXT, 'default' => get_theme_mod( 'ff_salon_email', $d['email'] ?? 'info@arkabeauty.ir' ) ) );
		$this->add_control( 'hours', array( 'label' => 'ساعات کاری', 'type' => Controls_Manager::TEXT, 'default' => get_theme_mod( 'ff_salon_hours', $d['hours'] ?? '' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_contact_form', array( 'label' => 'تنظیمات فرم پیام' ) );
		$this->add_control( 'form_heading', array( 'label' => 'عنوان فرم', 'type' => Controls_Manager::TEXT, 'default' => 'ارسال پیام و درخواست مشاوره' ) );
		$this->add_control( 'submit_text', array( 'label' => 'متن دکمه ارسال', 'type' => Controls_Manager::TEXT, 'default' => 'ارسال پیام' ) );
		$this->add_control( 'booking_box_title', array( 'label' => 'عنوان باکس رزرو سریع', 'type' => Controls_Manager::TEXT, 'default' => 'نیاز به رزرو سریع وقت دارید؟' ) );
		$this->add_control( 'booking_box_desc', array( 'label' => 'توضیح باکس رزرو سریع', 'type' => Controls_Manager::TEXTAREA, 'default' => 'می‌توانید مستقیماً از فرم رزرو آنلاین برای انتخاب خدمت و ساعت پیشنهادی استفاده کنید.' ) );
		$this->add_control( 'booking_btn_text', array( 'label' => 'متن دکمه رزرو سریع', 'type' => Controls_Manager::TEXT, 'default' => $d['cta_text'] ?? 'باز کردن فرم رزرو' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s               = $this->get_settings_for_display();
		$contact_success = false;
		$contact_ref     = '';
		$contact_error   = '';

		if ( isset( $_POST['ff_el_contact_submit'] ) ) {
			if ( ! isset( $_POST['ff_el_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ff_el_contact_nonce'] ) ), 'ff_el_contact_form' ) ) {
				$contact_error = 'خطای امنیتی رخ داد. لطفاً صفحه را تازه‌سازی کنید.';
			} else {
				$name    = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
				$phone   = isset( $_POST['contact_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_phone'] ) ) : '';
				$email   = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
				$subject = isset( $_POST['contact_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_subject'] ) ) : 'مشاوره';
				$message = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

				$phone_clean = strtr( $phone, array( '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9', ' ' => '', '-' => '' ) );

				if ( mb_strlen( $name ) < 3 ) {
					$contact_error = 'لطفاً نام و نام خانوادگی خود را وارد کنید.';
				} elseif ( ! preg_match( '/^09\d{9}$/', $phone_clean ) ) {
					$contact_error = 'شماره موبایل معتبر ۱۱ رقمی با پیش‌شماره ۰۹ وارد نمایید.';
				} elseif ( mb_strlen( $message ) < 10 ) {
					$contact_error = 'متن پیام باید حداقل ۱۰ کاراکتر باشد.';
				} else {
					$contact_ref = 'MSG-' . ff_to_persian_digits( wp_rand( 100000, 999999 ) );
					$admin_email = get_option( 'admin_email' );
					if ( is_email( $admin_email ) ) {
						wp_mail( $admin_email, sprintf( '[%s] پیام جدید - %s', $contact_ref, $subject ), sprintf( "کد پیگیری: %s\nنام: %s\nموبایل: %s\nایمیل: %s\n\n%s", $contact_ref, $name, $phone_clean, $email ?: '-', $message ) );
					}
					$contact_success = true;
				}
			}
		}
		?>
		<div class="ff-contact-grid">
			<div class="ff-contact-info-col">
				<div class="ff-card ff-card-pad ff-info-list">
					<div class="ff-info-row">
						<div>
							<h2>نشانی آتلیه</h2>
							<p><?php echo esc_html( $s['address'] ); ?></p>
						</div>
						<button type="button" class="ff-btn ff-btn-outline ff-copy-btn" data-copy="<?php echo esc_attr( $s['address'] ); ?>">کپی</button>
					</div>
					<div class="ff-info-row">
						<div>
							<h2>تلفن پذیرش</h2>
							<p class="tabular-nums" dir="ltr" style="text-align:right;"><?php echo esc_html( $s['phone'] . ' · ' . $s['mobile'] ); ?></p>
						</div>
						<button type="button" class="ff-btn ff-btn-outline ff-copy-btn" data-copy="<?php echo esc_attr( $s['phone'] ); ?>">کپی</button>
					</div>
					<div class="ff-info-row">
						<div>
							<h2>ایمیل رسمی</h2>
							<p><?php echo esc_html( $s['email'] ); ?></p>
						</div>
					</div>
					<div class="ff-info-row">
						<div>
							<h2>ساعات کاری</h2>
							<p><?php echo esc_html( $s['hours'] ); ?></p>
						</div>
					</div>
				</div>

				<div class="ff-card ff-card-pad ff-card-subtle">
					<h2><?php echo esc_html( $s['booking_box_title'] ); ?></h2>
					<p class="ff-card-excerpt"><?php echo esc_html( $s['booking_box_desc'] ); ?></p>
					<button type="button" class="ff-btn ff-btn-primary" data-open-booking><?php echo esc_html( $s['booking_btn_text'] ); ?></button>
				</div>
			</div>

			<div class="ff-card ff-card-pad">
				<?php if ( $contact_success ) : ?>
					<div class="ff-alert ff-alert-success">
						<strong>پیام شما با موفقیت ثبت شد</strong>
						<p>کد پیگیری پیام: <span class="tabular-nums"><?php echo esc_html( $contact_ref ); ?></span>. همکاران پذیرش در ساعات کاری با شما تماس خواهند گرفت.</p>
					</div>
				<?php else : ?>
					<h2 class="ff-section-subtitle"><?php echo esc_html( $s['form_heading'] ); ?></h2>
					<?php if ( $contact_error ) : ?>
						<div class="ff-alert ff-alert-error ff-mt-sm"><?php echo esc_html( $contact_error ); ?></div>
					<?php endif; ?>
					<form method="post" class="ff-form ff-mt-sm" novalidate>
						<?php wp_nonce_field( 'ff_el_contact_form', 'ff_el_contact_nonce' ); ?>
						<div class="ff-form-row-2">
							<div class="ff-form-group">
								<label for="el_c_name">نام و نام خانوادگی</label>
								<input type="text" id="el_c_name" name="contact_name" placeholder="نام کامل" required>
							</div>
							<div class="ff-form-group">
								<label for="el_c_phone">شماره موبایل</label>
								<input type="tel" id="el_c_phone" name="contact_phone" dir="ltr" placeholder="09123456789" required>
							</div>
						</div>
						<div class="ff-form-row-2">
							<div class="ff-form-group">
								<label for="el_c_email">ایمیل (اختیاری)</label>
								<input type="email" id="el_c_email" name="contact_email" dir="ltr" placeholder="name@example.com">
							</div>
							<div class="ff-form-group">
								<label for="el_c_subject">موضوع پیام</label>
								<select id="el_c_subject" name="contact_subject">
									<?php
									$d_sub    = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
									$subjects = ! empty( $d_sub['contact_subjects'] ) ? $d_sub['contact_subjects'] : array( 'مشاوره خدمات', 'پیگیری سفارش محصولات', 'سایر موارد' );
									foreach ( $subjects as $subj ) :
									?>
										<option value="<?php echo esc_attr( $subj ); ?>"><?php echo esc_html( $subj ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="ff-form-group">
							<label for="el_c_msg">متن پیام</label>
							<textarea id="el_c_msg" name="contact_message" rows="4" placeholder="سوال یا توضیحات خود را بنویسید..." required></textarea>
						</div>
						<button type="submit" name="ff_el_contact_submit" value="1" class="ff-btn ff-btn-primary ff-btn-lg"><?php echo esc_html( $s['submit_text'] ); ?></button>
					</form>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}

/**
 * 13. Standalone Online Booking Form Widget
 */
class FF_Elementor_Booking_Form_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_booking_form';
	}
	public function get_title() {
		return 'فرم آنلاین رزرو نوبت';
	}
	public function get_icon() {
		return 'eicon-calendar';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$is_dig = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();
		$this->start_controls_section( 'section_booking', array( 'label' => 'تنظیمات فرم رزرو' ) );
		$this->add_control( 'submit_text', array( 'label' => 'متن دکمه ثبت', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? 'ثبت درخواست مشاوره و سرویس' : 'ثبت درخواست نوبت' ) );
		$this->add_control( 'success_note', array( 'label' => 'متن راهنما پس از ثبت', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? 'مهندسان واحد پشتیبانی آرکا دیجیتال در ساعات کاری جهت هماهنگی نهایی با شما تماس می‌گیرند.' : 'همکاران پذیرش مجموعه در ساعات کاری برای تایید نهایی با شما تماس می‌گیرند.' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$services = ff_get_available_service_titles();
		$is_dig   = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();
		?>
		<div class="ff-card ff-card-pad">
			<div id="ff-page-booking-success" class="ff-booking-success" hidden>
				<div class="ff-alert ff-alert-success">
					<strong>درخواست رزرو شما ثبت شد</strong>
					<p>کد پیگیری: <span id="ff-page-booking-ref" class="tabular-nums"></span></p>
				</div>
				<p class="ff-meta-line ff-mt-sm"><?php echo esc_html( $s['success_note'] ); ?></p>
			</div>

			<form id="ff-page-booking-form" class="ff-form ff-ajax-booking-form" novalidate>
				<div class="ff-form-group">
					<label for="ff-el-b-service">انتخاب خدمت تخصصی</label>
					<select id="ff-el-b-service" name="service">
						<?php foreach ( $services as $srv_title ) : ?>
							<option value="<?php echo esc_attr( $srv_title ); ?>"><?php echo esc_html( $srv_title ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="ff-form-row-2">
					<div class="ff-form-group">
						<label for="ff-el-b-date">روز پیشنهادی</label>
						<select id="ff-el-b-date" name="date">
							<option value="شنبه">شنبه</option>
							<option value="یکشنبه">یکشنبه</option>
							<option value="دوشنبه">دوشنبه</option>
							<option value="سه‌شنبه">سه‌شنبه</option>
							<option value="چهارشنبه">چهارشنبه</option>
							<option value="پنج‌شنبه">پنج‌شنبه</option>
						</select>
					</div>
					<div class="ff-form-group">
						<label for="ff-el-b-time">ساعت مراجعه</label>
						<select id="ff-el-b-time" name="time">
							<option value="۱۰:۰۰">۱۰:۰۰</option>
							<option value="۱۱:۳۰">۱۱:۳۰</option>
							<option value="۱۳:۳۰">۱۳:۳۰</option>
							<option value="۱۵:۳۰">۱۵:۳۰</option>
							<option value="۱۷:۳۰">۱۷:۳۰</option>
						</select>
					</div>
				</div>
				<div class="ff-form-row-2">
					<div class="ff-form-group">
						<label for="ff-el-b-name">نام و نام خانوادگی</label>
						<input type="text" id="ff-el-b-name" name="name" placeholder="<?php echo esc_attr( $is_dig ? 'مثال: امیرحسین رضایی' : 'مثال: سارا محمدی' ); ?>" required>
					</div>
					<div class="ff-form-group">
						<label for="ff-el-b-phone">شماره موبایل</label>
						<input type="tel" id="ff-el-b-phone" name="phone" dir="ltr" placeholder="09123456789" required>
					</div>
				</div>
				<div class="ff-form-group">
					<label for="ff-el-b-notes">توضیحات تکمیلی (اختیاری)</label>
					<textarea id="ff-el-b-notes" name="notes" rows="3" placeholder="<?php echo esc_attr( $is_dig ? 'مدل دستگاه، کاربری مورد نیاز یا محدوده بودجه...' : 'تاریخ مراسم، حساسیت پوستی یا سابقه رنگ مو...' ); ?>"></textarea>
				</div>
				<div class="ff-alert ff-alert-error ff-page-booking-error" hidden></div>
				<button type="submit" class="ff-btn ff-btn-primary ff-btn-lg"><?php echo esc_html( $s['submit_text'] ); ?></button>
			</form>
		</div>
		<?php
	}
}

/**
 * 14. Single Editable Beauty Service Card Widget
 */
class FF_Elementor_Service_Card_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_service_card';
	}
	public function get_title() {
		return 'کارت تکی خدمت تخصصی';
	}
	public function get_icon() {
		return 'eicon-info-box';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$srvs  = ff_get_default_services_data();
		$first = $srvs[0];
		$this->start_controls_section( 'section_card', array( 'label' => 'محتوای کارت خدمت' ) );
		$this->add_control(
			'card_image',
			array(
				'label'   => 'تصویر خدمت',
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => $first['img'] ),
			)
		);
		$this->add_control( 'meta', array( 'label' => 'مدت زمان / دسته‌بندی', 'type' => Controls_Manager::TEXT, 'default' => $first['meta'] ) );
		$this->add_control( 'title', array( 'label' => 'عنوان خدمت', 'type' => Controls_Manager::TEXT, 'default' => $first['title'] ) );
		$this->add_control( 'desc', array( 'label' => 'توضیح کوتاه', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['desc'] ) );
		$this->add_control( 'price', array( 'label' => 'تعرفه', 'type' => Controls_Manager::TEXT, 'default' => $first['price'] ) );
		$this->add_control( 'btn_text', array( 'label' => 'متن دکمه', 'type' => Controls_Manager::TEXT, 'default' => $first['btn_text'] . ' ←' ) );
		$this->add_control( 'btn_url', array( 'label' => 'لینک دکمه (خالی = مودال رزرو فوری)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$is_dig  = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();
		$img     = ! empty( $s['card_image']['url'] ) ? $s['card_image']['url'] : ff_asset_image( $is_dig ? 'digital_studio_setup.jpg' : 'service_bridal_makeup.jpg' );
		$btn_url = ! empty( $s['btn_url']['url'] ) ? $s['btn_url']['url'] : '';

		$this->add_inline_editing_attributes( 'meta', 'none' );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'desc', 'basic' );
		$this->add_inline_editing_attributes( 'price', 'none' );
		$this->add_render_attribute( 'meta', 'class', 'ff-meta-line tabular-nums' );
		$this->add_render_attribute( 'title', 'class', 'ff-card-title' );
		$this->add_render_attribute( 'desc', 'class', 'ff-card-excerpt' );
		$this->add_render_attribute( 'price', 'class', 'ff-price-text tabular-nums' );
		?>
		<article class="ff-card">
			<div class="ff-card-media">
				<?php if ( $btn_url ) : ?><a href="<?php echo esc_url( $btn_url ); ?>"><?php endif; ?>
				<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $s['title'] ); ?>">
				<?php if ( $btn_url ) : ?></a><?php endif; ?>
			</div>
			<div class="ff-card-body">
				<p <?php echo $this->get_render_attribute_string( 'meta' ); ?>><?php echo esc_html( $s['meta'] ); ?></p>
				<h3 <?php echo $this->get_render_attribute_string( 'title' ); ?>><?php echo esc_html( $s['title'] ); ?></h3>
				<p <?php echo $this->get_render_attribute_string( 'desc' ); ?>><?php echo esc_html( $s['desc'] ); ?></p>
				<div class="ff-card-footer">
					<span <?php echo $this->get_render_attribute_string( 'price' ); ?>><?php echo esc_html( $s['price'] ); ?></span>
					<?php if ( $btn_url ) : ?>
						<a href="<?php echo esc_url( $btn_url ); ?>" class="ff-link-arrow"><?php echo esc_html( $s['btn_text'] ); ?></a>
					<?php else : ?>
						<button type="button" class="ff-link-arrow ff-link-btn" data-open-booking data-service="<?php echo esc_attr( $s['title'] ); ?>"><?php echo esc_html( $s['btn_text'] ); ?></button>
					<?php endif; ?>
				</div>
			</div>
		</article>
		<?php
	}
}

/**
 * 15. Service Detail Page Widget (100% Editable in Elementor + Dynamic URL Binding)
 */
class FF_Elementor_Service_Detail_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_service_detail';
	}
	public function get_title() {
		return 'جزئیات کامل خدمت زیبایی';
	}
	public function get_icon() {
		return 'eicon-single-product';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$defaults = ff_get_default_services_data();
		$first    = $defaults[0];
		$is_dig   = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();

		$this->start_controls_section( 'section_srv_detail', array( 'label' => 'محتوای صفحه جزئیات خدمت' ) );
		$this->add_control(
			'dynamic_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:12px;line-height:1.6;">وقتی کاربر روی هر کارت خدمت در صفحه اصلی یا خدمات کلیک کند، اطلاعات همان خدمت به‌صورت خودکار در این چیدمان المنتوری نمایش داده می‌شود. همچنین می‌توانید تمام متون، تصویر، دکمه‌ها و باکس‌های اضافی پایین آن را مستقیماً در المنتور ویرایش، اضافه یا حذف کنید.</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);
		$this->add_control( 'show_back_link', array( 'label' => 'نمایش لینک بازگشت', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'back_text', array( 'label' => 'متن لینک بازگشت', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? '→ بازگشت به خدمات فنی' : '→ بازگشت به خدمات تخصصی', 'condition' => array( 'show_back_link' => 'yes' ) ) );
		$this->add_control( 'back_url', array( 'label' => 'لینک بازگشت (خالی = صفحه خدمات)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ), 'condition' => array( 'show_back_link' => 'yes' ) ) );

		$this->add_control( 'kicker', array( 'label' => 'زیرعنوان بالای تیتر', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? 'جزئیات سرویس مهندسی' : 'جزئیات خدمت تخصصی' ) );
		$this->add_control( 'title', array( 'label' => 'عنوان پیش‌فرض خدمت', 'type' => Controls_Manager::TEXT, 'default' => $first['title'] ) );
		$this->add_control( 'full_desc', array( 'label' => 'توضیحات کامل پیش‌فرض', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['full_desc'] ) );
		$this->add_control( 'image', array( 'label' => 'تصویر پیش‌فرض', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => $first['img'] ) ) );

		$this->add_control( 'show_specs_box', array( 'label' => 'نمایش کارت مشخصات و تعرفه', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'duration', array( 'label' => 'مدت زمان پیش‌فرض', 'type' => Controls_Manager::TEXT, 'default' => $first['meta'], 'condition' => array( 'show_specs_box' => 'yes' ) ) );
		$this->add_control( 'specialist', array( 'label' => 'متخصص ارشد پیش‌فرض', 'type' => Controls_Manager::TEXT, 'default' => $first['specialist'], 'condition' => array( 'show_specs_box' => 'yes' ) ) );
		$this->add_control( 'price_range', array( 'label' => 'بازه تعرفه پیش‌فرض', 'type' => Controls_Manager::TEXT, 'default' => $first['price_range'], 'condition' => array( 'show_specs_box' => 'yes' ) ) );
		$this->add_control( 'booking_btn_text', array( 'label' => 'متن دکمه رزرو', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? 'رزرو آنلاین همین سرویس' : 'رزرو آنلاین همین خدمت', 'condition' => array( 'show_specs_box' => 'yes' ) ) );

		$this->add_control( 'show_highlights', array( 'label' => 'نمایش باکس مزایا و استانداردها', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'highlights_title', array( 'label' => 'تیتر باکس مزایا', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? 'مزایا و استانداردهای این سرویس فنی' : 'مزایا و استانداردهای این خدمت', 'condition' => array( 'show_highlights' => 'yes' ) ) );
		$this->add_control( 'highlights', array( 'label' => 'لیست مزایا (هر مورد در یک خط)', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['highlights'], 'condition' => array( 'show_highlights' => 'yes' ) ) );

		$extra_rep = new Repeater();
		$extra_rep->add_control( 'block_title', array( 'label' => 'عنوان بخش تکمیلی', 'type' => Controls_Manager::TEXT, 'default' => 'نکات پیش و پس از انجام خدمت' ) );
		$extra_rep->add_control( 'block_desc', array( 'label' => 'متن توضیح', 'type' => Controls_Manager::TEXTAREA, 'default' => 'جزئیات آماده سازی و مراقبت‌های بعد از جلسه برای ماندگاری بیشتر.' ) );
		$this->add_control(
			'extra_blocks',
			array(
				'label'       => 'باکس‌های اطلاعات تکمیلی (افزودن / ویرایش / حذف)',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $extra_rep->get_controls(),
				'title_field' => '{{{ block_title }}}',
				'default'     => array(),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_srv_detail_style',
			array(
				'label' => 'استایل و رنگ‌بندی صفحه جزئیات',
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control( 'title_color', array( 'label' => 'رنگ عنوان اصلی', 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ff-page-title' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .ff-page-title' ) );
		$this->add_control( 'card_bg', array( 'label' => 'پس‌زمینه کارت مشخصات', 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ff-card' => 'background-color: {{VALUE}};' ) ) );
		$this->add_control( 'img_radius', array( 'label' => 'انحنای گوشه تصویر (px)', 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ), 'selectors' => array( '{{WRAPPER}} .ff-hero-media' => 'border-radius: {{SIZE}}{{UNIT}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$title       = $s['title'];
		$full_desc   = $s['full_desc'];
		$is_dig      = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();
		$img         = ! empty( $s['image']['url'] ) ? $s['image']['url'] : ff_asset_image( $is_dig ? 'digital_studio_setup.jpg' : 'service_bridal_makeup.jpg' );
		$duration    = $s['duration'];
		$specialist  = $s['specialist'];
		$price_range = $s['price_range'];
		$highlights  = $s['highlights'];

		// Dynamic URL override when user clicks any Service Card in Slider/Grid
		if ( isset( $_GET['ff_src'], $_GET['ff_w'], $_GET['ff_idx'] ) && function_exists( 'ff_el_find_widget_item' ) ) {
			$item = ff_el_find_widget_item(
				absint( $_GET['ff_src'] ),
				sanitize_text_field( wp_unslash( $_GET['ff_w'] ) ),
				absint( $_GET['ff_idx'] ),
				'fallback_services'
			);
			if ( is_array( $item ) ) {
				$title       = ! empty( $item['title'] ) ? $item['title'] : $title;
				$full_desc   = ! empty( $item['full_desc'] ) ? $item['full_desc'] : ( ! empty( $item['desc'] ) ? $item['desc'] : $full_desc );
				$img         = ! empty( $item['img']['url'] ) ? $item['img']['url'] : $img;
				$duration    = ! empty( $item['meta'] ) ? $item['meta'] : $duration;
				$specialist  = ! empty( $item['specialist'] ) ? $item['specialist'] : $specialist;
				$price_range = ! empty( $item['price_range'] ) ? $item['price_range'] : ( ! empty( $item['price'] ) ? $item['price'] : $price_range );
				$highlights  = ! empty( $item['highlights'] ) ? $item['highlights'] : $highlights;
			}
		}

		$back_href = ! empty( $s['back_url']['url'] ) ? $s['back_url']['url'] : ff_get_page_url_by_slug( 'services', '/services/' );
		?>
		<div class="ff-el-detail-wrap">
			<?php if ( 'yes' === $s['show_back_link'] ) : ?>
				<a href="<?php echo esc_url( $back_href ); ?>" class="ff-back-link"><?php echo esc_html( $s['back_text'] ); ?></a>
			<?php endif; ?>

			<div class="ff-hero-grid ff-single-split">
				<div class="ff-hero-copy">
					<div>
						<?php if ( ! empty( $s['kicker'] ) ) : ?><p class="ff-kicker"><?php echo esc_html( $s['kicker'] ); ?></p><?php endif; ?>
						<h1 class="ff-page-title"><?php echo esc_html( $title ); ?></h1>
						<div class="ff-entry-content"><p><?php echo nl2br( esc_html( $full_desc ) ); ?></p></div>
					</div>

					<?php if ( 'yes' === $s['show_specs_box'] ) : ?>
					<div class="ff-card ff-card-pad">
						<div class="ff-meta-grid">
							<?php if ( $duration ) : ?><div><span>مدت زمان</span><strong class="tabular-nums"><?php echo esc_html( $duration ); ?></strong></div><?php endif; ?>
							<?php if ( $specialist ) : ?><div><span>متخصص ارشد</span><strong><?php echo esc_html( $specialist ); ?></strong></div><?php endif; ?>
							<?php if ( $price_range ) : ?><div><span>تعرفه</span><strong class="tabular-nums"><?php echo esc_html( $price_range ); ?></strong></div><?php endif; ?>
						</div>
						<button type="button" class="ff-btn ff-btn-primary ff-btn-full" data-open-booking data-service="<?php echo esc_attr( $title ); ?>">
							<?php echo esc_html( $s['booking_btn_text'] ); ?>
						</button>
					</div>
					<?php endif; ?>
				</div>

				<div class="ff-hero-media">
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>">
				</div>
			</div>

			<?php if ( 'yes' === $s['show_highlights'] && trim( (string) $highlights ) ) : ?>
				<section class="ff-card ff-card-pad ff-mt-lg">
					<h2><?php echo esc_html( $s['highlights_title'] ); ?></h2>
					<ul class="ff-check-list">
						<?php foreach ( explode( "\n", (string) $highlights ) as $line ) : ?>
							<?php if ( trim( $line ) ) : ?>
								<li><?php echo esc_html( trim( $line ) ); ?></li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $s['extra_blocks'] ) ) : ?>
				<div class="ff-split-2 ff-mt-lg">
					<?php foreach ( $s['extra_blocks'] as $blk ) : ?>
						<div class="ff-card ff-card-pad">
							<h2><?php echo esc_html( $blk['block_title'] ); ?></h2>
							<p class="ff-card-excerpt" style="margin-bottom:0;"><?php echo nl2br( esc_html( $blk['block_desc'] ) ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 16. Portfolio Detail Case Study Widget (100% Editable in Elementor + Dynamic URL Binding)
 */
class FF_Elementor_Portfolio_Detail_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_portfolio_detail';
	}
	public function get_title() {
		return 'جزئیات کامل نمونه‌کار';
	}
	public function get_icon() {
		return 'eicon-gallery-justified';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$defaults = ff_get_default_portfolio_data();
		$first    = $defaults[0];
		$is_dig   = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();

		$this->start_controls_section( 'section_prt_detail', array( 'label' => 'محتوای صفحه جزئیات نمونه‌کار' ) );
		$this->add_control(
			'dynamic_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:12px;line-height:1.6;">با کلیک بر روی هر نمونه‌کار در صفحه اصلی یا گالری، اطلاعات همان پروژه در این ساختار المنتوری نمایش داده می‌شود و تمام بخش‌ها در المنتور قابل ویرایش، افزودن و حذف هستند.</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);
		$this->add_control( 'show_back_link', array( 'label' => 'نمایش لینک بازگشت', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'back_text', array( 'label' => 'متن لینک بازگشت', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? '→ بازگشت به پروژه‌ها' : '→ بازگشت به نمونه‌کارها', 'condition' => array( 'show_back_link' => 'yes' ) ) );
		$this->add_control( 'back_url', array( 'label' => 'لینک بازگشت (خالی = صفحه نمونه‌کارها)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ), 'condition' => array( 'show_back_link' => 'yes' ) ) );

		$this->add_control( 'kicker', array( 'label' => 'زیرعنوان بالای تیتر', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? 'پروژه مهندسی اجراشده آرکا دیجیتال' : 'پرونده واقعی آتلیه' ) );
		$this->add_control( 'title', array( 'label' => 'عنوان پروژه پیش‌فرض', 'type' => Controls_Manager::TEXT, 'default' => $first['title'] ) );
		$this->add_control( 'summary', array( 'label' => 'شرح کلی پروژه', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['desc'] ) );
		$this->add_control( 'image', array( 'label' => 'تصویر پروژه', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => $first['img'] ) ) );

		$this->add_control( 'artist', array( 'label' => 'متخصص و دسته‌بندی', 'type' => Controls_Manager::TEXT, 'default' => $first['meta'] ) );
		$this->add_control( 'duration', array( 'label' => 'زمان جلسه', 'type' => Controls_Manager::TEXT, 'default' => $first['duration'] ) );
		$this->add_control( 'outcome', array( 'label' => 'دستاورد مستند', 'type' => Controls_Manager::TEXT, 'default' => $first['outcome'] ) );
		$this->add_control( 'booking_btn_text', array( 'label' => 'متن دکمه رزرو', 'type' => Controls_Manager::TEXT, 'default' => $is_dig ? 'سفارش ست‌آپ مشابه' : 'رزرو سبک مشابه' ) );

		$this->add_control( 'show_case_cards', array( 'label' => 'نمایش باکس‌های چالش و تکنیک', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'challenge_title', array( 'label' => 'عنوان باکس چالش', 'type' => Controls_Manager::TEXT, 'default' => 'وضعیت اولیه و چالش', 'condition' => array( 'show_case_cards' => 'yes' ) ) );
		$this->add_control( 'challenge', array( 'label' => 'متن وضعیت اولیه و چالش', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['challenge'], 'condition' => array( 'show_case_cards' => 'yes' ) ) );
		$this->add_control( 'technique_title', array( 'label' => 'عنوان باکس تکنیک', 'type' => Controls_Manager::TEXT, 'default' => 'تکنیک اجراشده', 'condition' => array( 'show_case_cards' => 'yes' ) ) );
		$this->add_control( 'technique', array( 'label' => 'متن تکنیک اجراشده', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['technique'], 'condition' => array( 'show_case_cards' => 'yes' ) ) );

		$this->add_control( 'show_quote', array( 'label' => 'نمایش نظر مراجعه‌کننده', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'quote', array( 'label' => 'متن نظر مراجعه‌کننده', 'type' => Controls_Manager::TEXTAREA, 'default' => $first['quote'], 'condition' => array( 'show_quote' => 'yes' ) ) );
		$this->end_controls_section();

		$this->start_controls_section(
			'section_prt_detail_style',
			array(
				'label' => 'استایل صفحه جزئیات نمونه‌کار',
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control( 'title_color', array( 'label' => 'رنگ عنوان', 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ff-page-title' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .ff-page-title' ) );
		$this->add_control( 'quote_bg', array( 'label' => 'پس‌زمینه باکس نظر مراجعه‌کننده', 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ff-quote-box' => 'background-color: {{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$title     = $s['title'];
		$summary   = $s['summary'];
		$is_dig    = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();
		$img       = ! empty( $s['image']['url'] ) ? $s['image']['url'] : ff_asset_image( $is_dig ? 'digital_hero_workspace.jpg' : 'service_hair_coloring.jpg' );
		$artist    = $s['artist'];
		$duration  = $s['duration'];
		$outcome   = $s['outcome'];
		$challenge = $s['challenge'];
		$technique = $s['technique'];
		$quote     = $s['quote'];

		// Dynamic URL override when user clicks any Portfolio Card
		if ( isset( $_GET['ff_src'], $_GET['ff_w'], $_GET['ff_idx'] ) && function_exists( 'ff_el_find_widget_item' ) ) {
			$item = ff_el_find_widget_item(
				absint( $_GET['ff_src'] ),
				sanitize_text_field( wp_unslash( $_GET['ff_w'] ) ),
				absint( $_GET['ff_idx'] ),
				'custom_portfolio'
			);
			if ( is_array( $item ) ) {
				$title     = ! empty( $item['title'] ) ? $item['title'] : $title;
				$summary   = ! empty( $item['desc'] ) ? $item['desc'] : $summary;
				$img       = ! empty( $item['img']['url'] ) ? $item['img']['url'] : $img;
				$artist    = ! empty( $item['meta'] ) ? $item['meta'] : $artist;
				$duration  = ! empty( $item['duration'] ) ? $item['duration'] : $duration;
				$outcome   = ! empty( $item['outcome'] ) ? $item['outcome'] : $outcome;
				$challenge = ! empty( $item['challenge'] ) ? $item['challenge'] : $challenge;
				$technique = ! empty( $item['technique'] ) ? $item['technique'] : $technique;
				$quote     = ! empty( $item['quote'] ) ? $item['quote'] : $quote;
			}
		}

		$back_href = ! empty( $s['back_url']['url'] ) ? $s['back_url']['url'] : ff_get_page_url_by_slug( 'portfolio', '/portfolio/' );
		?>
		<div class="ff-el-detail-wrap">
			<?php if ( 'yes' === $s['show_back_link'] ) : ?>
				<a href="<?php echo esc_url( $back_href ); ?>" class="ff-back-link"><?php echo esc_html( $s['back_text'] ); ?></a>
			<?php endif; ?>

			<div class="ff-hero-grid ff-single-split">
				<div class="ff-hero-copy">
					<div>
						<?php if ( ! empty( $s['kicker'] ) ) : ?><p class="ff-kicker"><?php echo esc_html( $s['kicker'] ); ?></p><?php endif; ?>
						<h1 class="ff-page-title"><?php echo esc_html( $title ); ?></h1>
						<div class="ff-entry-content"><p><?php echo nl2br( esc_html( $summary ) ); ?></p></div>
					</div>
					<div class="ff-card ff-card-pad">
						<div class="ff-meta-grid">
							<?php if ( $artist ) : ?><div><span>متخصص</span><strong><?php echo esc_html( $artist ); ?></strong></div><?php endif; ?>
							<?php if ( $duration ) : ?><div><span>زمان جلسه</span><strong class="tabular-nums"><?php echo esc_html( $duration ); ?></strong></div><?php endif; ?>
							<?php if ( $outcome ) : ?><div><span>نتیجه</span><strong><?php echo esc_html( $outcome ); ?></strong></div><?php endif; ?>
						</div>
						<button type="button" class="ff-btn ff-btn-primary ff-btn-full" data-open-booking><?php echo esc_html( $s['booking_btn_text'] ); ?></button>
					</div>
				</div>
				<div class="ff-hero-media">
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>">
				</div>
			</div>

			<?php if ( 'yes' === $s['show_case_cards'] && ( $challenge || $technique ) ) : ?>
				<div class="ff-split-2 ff-mt-lg">
					<?php if ( $challenge ) : ?>
						<div class="ff-card ff-card-pad"><h2><?php echo esc_html( $s['challenge_title'] ); ?></h2><p class="ff-card-excerpt" style="margin-bottom:0;"><?php echo nl2br( esc_html( $challenge ) ); ?></p></div>
					<?php endif; ?>
					<?php if ( $technique ) : ?>
						<div class="ff-card ff-card-pad"><h2><?php echo esc_html( $s['technique_title'] ); ?></h2><p class="ff-card-excerpt" style="margin-bottom:0;"><?php echo nl2br( esc_html( $technique ) ); ?></p></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( 'yes' === $s['show_quote'] && trim( (string) $quote ) ) : ?>
				<blockquote class="ff-quote-box ff-mt-lg">«<?php echo esc_html( $quote ); ?>»</blockquote>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 17. Interactive Product & Tech Stories Widget (Digital Storefront)
 */
class FF_Elementor_Stories_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_tech_stories';
	}
	public function get_title() {
		return 'استوری‌های تعاملی محصولات و فناوری';
	}
	public function get_icon() {
		return 'eicon-play-o';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$default_stories = function_exists( 'ff_el_digital_stories_repeater' ) ? ff_el_digital_stories_repeater() : array();

		$this->start_controls_section( 'section_stories', array( 'label' => 'محتوای استوری‌ها' ) );
		$this->add_control( 'title', array( 'label' => 'عنوان نوار استوری', 'type' => Controls_Manager::TEXT, 'default' => 'استوری‌های جدید آرکا دیجیتال' ) );
		$this->add_control( 'subtitle', array( 'label' => 'توضیح کوتاه زیر عنوان', 'type' => Controls_Manager::TEXT, 'default' => 'آنباکسینگ، تست بنچمارک و پیش‌نمایش محصولات منتخب' ) );
		$this->add_control( 'replay_text', array( 'label' => 'متن دکمه پخش از ابتدا', 'type' => Controls_Manager::TEXT, 'default' => 'پخش از ابتدا' ) );

		$rep = new Repeater();
		$rep->add_control( 'img', array( 'label' => 'تصویر استوری', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => ff_asset_image( 'digital_laptop_pro.jpg' ) ) ) );
		$rep->add_control( 'short_label', array( 'label' => 'برچسب کوتاه زیر حلقه', 'type' => Controls_Manager::TEXT, 'default' => 'محصول جدید' ) );
		$rep->add_control( 'title', array( 'label' => 'عنوان کامل استوری', 'type' => Controls_Manager::TEXT, 'default' => 'بررسی سریع محصول' ) );
		$rep->add_control( 'category', array( 'label' => 'دسته یا بخش', 'type' => Controls_Manager::TEXT, 'default' => 'آنباکسینگ' ) );
		$rep->add_control( 'duration', array( 'label' => 'زمان نمایش متنی', 'type' => Controls_Manager::TEXT, 'default' => '۳۵ ثانیه' ) );
		$rep->add_control( 'metric', array( 'label' => 'متریک یا مشخصه برجسته', 'type' => Controls_Manager::TEXT, 'default' => 'گارانتی تعویض ۷ روزه آرکا' ) );
		$rep->add_control( 'caption', array( 'label' => 'متن توضیح روی استوری', 'type' => Controls_Manager::TEXTAREA, 'default' => 'معرفی کوتاه سخت‌افزار و تست عملکرد در آزمایشگاه آرکا دیجیتال.' ) );
		$rep->add_control( 'cta_text', array( 'label' => 'متن دکمه اقدام', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده محصول' ) );
		$rep->add_control( 'cta_url', array( 'label' => 'لینک دکمه', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '/shop/' ) ) );

		$this->add_control(
			'stories',
			array(
				'label'       => 'آیتم‌های استوری',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ short_label }}}',
				'default'     => $default_stories,
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$stories = ! empty( $s['stories'] ) ? $s['stories'] : ( function_exists( 'ff_el_digital_stories_repeater' ) ? ff_el_digital_stories_repeater() : array() );
		if ( empty( $stories ) ) {
			return;
		}
		$widget_uid = 'ff-stories-' . esc_attr( $this->get_id() );
		$payload    = array();
		$shop_url   = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

		foreach ( $stories as $st ) {
			$img = ! empty( $st['img']['url'] ) ? $st['img']['url'] : ff_asset_image( 'digital_laptop_pro.jpg' );
			$url = ! empty( $st['cta_url']['url'] ) ? $st['cta_url']['url'] : $shop_url;
			$payload[] = array(
				'shortLabel' => (string) ( $st['short_label'] ?? '' ),
				'title'      => (string) ( $st['title'] ?? '' ),
				'category'   => (string) ( $st['category'] ?? '' ),
				'duration'   => (string) ( $st['duration'] ?? '' ),
				'metric'     => (string) ( $st['metric'] ?? '' ),
				'caption'    => (string) ( $st['caption'] ?? '' ),
				'ctaText'    => (string) ( $st['cta_text'] ?? 'مشاهده جزئیات' ),
				'ctaUrl'     => esc_url_raw( $url ),
				'img'        => esc_url_raw( $img ),
			);
		}
		?>
		<div class="ff-stories-card ff-el-surface" id="<?php echo $widget_uid; ?>" data-ff-stories="<?php echo esc_attr( wp_json_encode( $payload ) ); ?>">
			<div class="ff-stories-head">
				<div>
					<?php if ( ! empty( $s['title'] ) ) : ?>
						<h2 class="ff-stories-title"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $s['subtitle'] ) ) : ?>
						<p class="ff-stories-subtitle"><?php echo esc_html( $s['subtitle'] ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $s['replay_text'] ) ) : ?>
					<button type="button" class="ff-stories-replay" data-story-open="0">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 3 20 12 6 21 6 3"></polygon></svg>
						<span><?php echo esc_html( $s['replay_text'] ); ?></span>
					</button>
				<?php endif; ?>
			</div>

			<div class="ff-stories-strip" role="list">
				<?php foreach ( $payload as $idx => $item ) : ?>
					<button type="button" class="ff-story-trigger" data-story-open="<?php echo (int) $idx; ?>" role="listitem" aria-label="<?php echo esc_attr( $item['title'] ); ?>">
						<span class="ff-story-ring">
							<span class="ff-story-ring-inner">
								<img src="<?php echo esc_url( $item['img'] ); ?>" alt="<?php echo esc_attr( $item['shortLabel'] ); ?>" loading="lazy">
							</span>
						</span>
						<span class="ff-story-label"><?php echo esc_html( $item['shortLabel'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}

/**
 * 18. Modern Pharmacy Hero Campaign Slider Widget (Elementor Editable)
 */
class FF_Elementor_Pharmacy_Hero_Slider_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_pharmacy_hero_slider';
	}
	public function get_title() {
		return 'اسلایدر بنر مدرن داروخانه';
	}
	public function get_icon() {
		return 'eicon-media-carousel';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}

	protected function register_controls() {
		$defaults = function_exists( 'ff_el_pharmacy_hero_slides_repeater' ) ? ff_el_pharmacy_hero_slides_repeater() : array();

		$this->start_controls_section( 'section_phm_hero', array( 'label' => 'اسلایدهای کمپین داروخانه' ) );
		$this->add_control( 'autoplay', array( 'label' => 'پخش خودکار اسلایدر', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'autoplay_speed', array( 'label' => 'زمان تغییر اسلاید (میلی‌ثانیه)', 'type' => Controls_Manager::NUMBER, 'default' => 6000, 'min' => 2500, 'max' => 15000 ) );

		$rep = new Repeater();
		$rep->add_control( 'kicker', array( 'label' => 'زیرعنوان بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'کمپین سلامت فصلی داروخانه آرکا' ) );
		$rep->add_control( 'discount_note', array( 'label' => 'توضیح تخفیف / مزیت', 'type' => Controls_Manager::TEXT, 'default' => 'تا ۲۵٪ تخفیف پکیج‌های منتخب' ) );
		$rep->add_control( 'title', array( 'label' => 'عنوان اصلی اسلاید', 'type' => Controls_Manager::TEXTAREA, 'default' => 'محافظت ایمن در برابر سرماخوردگی و تقویت سیستم ایمنی' ) );
		$rep->add_control( 'subtitle', array( 'label' => 'متن توضیح کوتاه', 'type' => Controls_Manager::TEXTAREA, 'default' => 'ویتامین D3، زینک، پروبیوتیک‌های زنجیره سرد و مکمل‌های اصیل با برچسب تی‌تک.' ) );
		$rep->add_control( 'image', array( 'label' => 'تصویر شاخص اسلاید', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => ff_asset_image( 'pharmacy-hero-interior.jpg' ) ) ) );
		$rep->add_control( 'cta_text', array( 'label' => 'متن دکمه اصلی', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده پیشنهادها' ) );
		$rep->add_control( 'cta_url', array( 'label' => 'لینک دکمه اصلی', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '/shop/' ) ) );
		$rep->add_control( 'sec_btn_text', array( 'label' => 'متن دکمه دوم', 'type' => Controls_Manager::TEXT, 'default' => 'مشاوره داروساز' ) );
		$rep->add_control( 'sec_btn_url', array( 'label' => 'لینک دکمه دوم', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '#booking' ) ) );
		$rep->add_control(
			'tint',
			array(
				'label'   => 'تم رنگی پس‌زمینه اسلاید',
				'type'    => Controls_Manager::SELECT,
				'default' => 'emerald',
				'options' => array(
					'emerald' => 'زمردی ملایم کلینیکی',
					'cyan'    => 'آبی آسمانی درموکازمتیک',
					'amber'   => 'گرم ویتامینی و تجهیزات',
				),
			)
		);

		$this->add_control(
			'slides',
			array(
				'label'       => 'لیست اسلایدهای بنر',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ kicker }}}',
				'default'     => $defaults,
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$slides = ! empty( $s['slides'] ) ? $s['slides'] : ( function_exists( 'ff_el_pharmacy_hero_slides_repeater' ) ? ff_el_pharmacy_hero_slides_repeater() : array() );
		if ( empty( $slides ) ) {
			return;
		}
		$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
		?>
		<div class="ff-phm-hero-slider" data-ff-phm-hero data-autoplay="<?php echo esc_attr( 'yes' === ( $s['autoplay'] ?? 'yes' ) ? 'yes' : 'no' ); ?>" data-speed="<?php echo esc_attr( absint( $s['autoplay_speed'] ?: 6000 ) ); ?>">
			<div class="ff-phm-hero-stage">
				<?php foreach ( $slides as $idx => $sl ) : ?>
					<?php
					$img      = ! empty( $sl['image']['url'] ) ? $sl['image']['url'] : ff_asset_image( 'pharmacy-hero-interior.jpg' );
					$cta_href = ! empty( $sl['cta_url']['url'] ) ? $sl['cta_url']['url'] : $shop_url;
					$sec_href = ! empty( $sl['sec_btn_url']['url'] ) ? $sl['sec_btn_url']['url'] : '#booking';
					$tint     = sanitize_key( $sl['tint'] ?? 'emerald' );
					?>
					<div class="ff-phm-hero-slide ff-phm-tint-<?php echo esc_attr( $tint ); ?><?php echo 0 === $idx ? ' is-active' : ''; ?>" data-phm-slide="<?php echo (int) $idx; ?>">
						<div class="ff-phm-hero-grid">
							<div class="ff-phm-hero-copy">
								<div class="ff-phm-hero-meta">
									<span class="ff-phm-hero-kicker"><?php echo esc_html( $sl['kicker'] ?? '' ); ?></span>
									<?php if ( ! empty( $sl['discount_note'] ) ) : ?>
										<span aria-hidden="true">·</span>
										<span class="ff-phm-hero-discount"><?php echo esc_html( $sl['discount_note'] ); ?></span>
									<?php endif; ?>
								</div>
								<h1 class="ff-phm-hero-title"><?php echo esc_html( $sl['title'] ?? '' ); ?></h1>
								<?php if ( ! empty( $sl['subtitle'] ) ) : ?>
									<p class="ff-phm-hero-subtitle"><?php echo esc_html( $sl['subtitle'] ); ?></p>
								<?php endif; ?>
								<div class="ff-phm-hero-actions">
									<a href="<?php echo esc_url( $cta_href ); ?>" class="ff-btn ff-btn-primary">
										<span><?php echo esc_html( $sl['cta_text'] ?: 'مشاهده پیشنهادها' ); ?></span>
										<span aria-hidden="true">←</span>
									</a>
									<?php if ( ! empty( $sl['sec_btn_text'] ) ) : ?>
										<a href="<?php echo esc_url( $sec_href ); ?>" class="ff-btn ff-btn-outline"><?php echo esc_html( $sl['sec_btn_text'] ); ?></a>
									<?php endif; ?>
								</div>
							</div>
							<div class="ff-phm-hero-media">
								<div class="ff-phm-hero-imgwrap">
									<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $sl['title'] ?? '' ); ?>">
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( count( $slides ) > 1 ) : ?>
			<div class="ff-phm-hero-controls">
				<div class="ff-phm-hero-dots">
					<?php foreach ( $slides as $idx => $sl ) : ?>
						<button type="button" class="ff-phm-hero-dot<?php echo 0 === $idx ? ' is-active' : ''; ?>" data-phm-dot="<?php echo (int) $idx; ?>" aria-label="اسلاید <?php echo (int) ( $idx + 1 ); ?>"></button>
					<?php endforeach; ?>
				</div>
				<div class="ff-phm-hero-arrows">
					<button type="button" class="ff-phm-hero-arrow" data-phm-prev aria-label="اسلاید قبلی">&#8250;</button>
					<button type="button" class="ff-phm-hero-arrow" data-phm-next aria-label="اسلاید بعدی">&#8249;</button>
				</div>
			</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * 19. Modern Pharmacy Flash Deals & Live Countdown Band (WooCommerce Connected)
 */
class FF_Elementor_Pharmacy_Flash_Deals_Widget extends Widget_Base {
	public function get_name() {
		return 'ff_pharmacy_flash_deals';
	}
	public function get_title() {
		return 'باکس تخفیف ویژه و تایمر داروخانه';
	}
	public function get_icon() {
		return 'eicon-countdown';
	}
	public function get_categories() {
		return array( 'ff-atelier' );
	}
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_phm_deals', array( 'label' => 'تنظیمات تخفیف ویژه و شمارشگر' ) );
		$this->add_control( 'kicker', array( 'label' => 'برچسب بالای عنوان', 'type' => Controls_Manager::TEXT, 'default' => 'پیشنهاد محدود داروخانه آرکا' ) );
		$this->add_control( 'heading', array( 'label' => 'عنوان باکس تخفیف', 'type' => Controls_Manager::TEXT, 'default' => 'به وقت تخفیف داروخانه' ) );
		$this->add_control( 'subtitle', array( 'label' => 'توضیح کوتاه', 'type' => Controls_Manager::TEXTAREA, 'default' => 'تامین مستقیم با تاریخ انقضای بلندمدت و تاییدیه اصالت TTAC' ) );
		$this->add_control( 'show_timer', array( 'label' => 'نمایش تایمر شمارش معکوس', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'countdown_seconds', array( 'label' => 'زمان باقی‌مانده (ثانیه)', 'type' => Controls_Manager::NUMBER, 'default' => 20539, 'min' => 300, 'max' => 86400 ) );
		$this->add_control( 'cta_text', array( 'label' => 'متن دکمه مشاهده همه', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده همه تخفیف‌ها' ) );
		$this->add_control( 'limit', array( 'label' => 'تعداد کارت محصول', 'type' => Controls_Manager::NUMBER, 'default' => 4, 'min' => 2, 'max' => 8 ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
		$limit    = max( 2, min( 8, absint( $s['limit'] ?: 4 ) ) );
		$seconds  = absint( $s['countdown_seconds'] ?: 20539 );
		$products = class_exists( 'WooCommerce' )
			? wc_get_products(
				array(
					'status'  => 'publish',
					'limit'   => $limit,
					'orderby' => 'date',
				)
			)
			: array();

		$discount_pcts = array( '۲۰٪ تخفیف', '۱۸٪ تخفیف', '۱۵٪ تخفیف', '۱۲٪ تخفیف' );
		?>
		<section class="ff-phm-deals-band">
			<div class="ff-phm-deals-grid">
				<div class="ff-phm-deals-aside">
					<div class="ff-phm-deals-copy">
						<?php if ( ! empty( $s['kicker'] ) ) : ?>
							<p class="ff-phm-deals-kicker"><?php echo esc_html( $s['kicker'] ); ?></p>
						<?php endif; ?>
						<h2 class="ff-phm-deals-title"><?php echo esc_html( $s['heading'] ?: 'به وقت تخفیف داروخانه' ); ?></h2>
						<?php if ( ! empty( $s['subtitle'] ) ) : ?>
							<p class="ff-phm-deals-sub"><?php echo esc_html( $s['subtitle'] ); ?></p>
						<?php endif; ?>
					</div>

					<div class="ff-phm-deals-timer-wrap">
						<?php if ( 'yes' === ( $s['show_timer'] ?? 'yes' ) ) : ?>
						<div class="ff-phm-countdown" dir="ltr" data-ff-countdown="<?php echo (int) $seconds; ?>">
							<div class="ff-phm-timer-box">
								<strong data-cd-hours>۰۵</strong>
								<span>ساعت</span>
							</div>
							<span class="ff-phm-timer-sep">:</span>
							<div class="ff-phm-timer-box">
								<strong data-cd-mins>۴۲</strong>
								<span>دقیقه</span>
							</div>
							<span class="ff-phm-timer-sep">:</span>
							<div class="ff-phm-timer-box">
								<strong data-cd-secs>۱۹</strong>
								<span>ثانیه</span>
							</div>
						</div>
						<?php endif; ?>

						<a href="<?php echo esc_url( $shop_url ); ?>" class="ff-phm-deals-btn">
							<span><?php echo esc_html( $s['cta_text'] ?: 'مشاهده همه تخفیف‌ها' ); ?></span>
							<span aria-hidden="true">←</span>
						</a>
					</div>
				</div>

				<div class="ff-phm-deals-cards">
					<?php if ( ! empty( $products ) ) : ?>
						<?php foreach ( $products as $idx => $product ) : ?>
							<?php
							$pid       = $product->get_id();
							$permalink = get_permalink( $pid );
							$img_id    = $product->get_image_id();
							$img_url   = $img_id ? wp_get_attachment_image_url( $img_id, 'medium_large' ) : ff_asset_image( 'pharmacy-serum-vitamin.jpg' );
							$cats      = wp_get_post_terms( $pid, 'product_cat', array( 'fields' => 'names' ) );
							$cat_name  = ( ! is_wp_error( $cats ) && ! empty( $cats ) ) ? $cats[0] : 'داروخانه آرکا';
							$pct_badge = $discount_pcts[ $idx % count( $discount_pcts ) ];
							if ( $product->is_on_sale() && (float) $product->get_regular_price() > 0 && (float) $product->get_sale_price() > 0 ) {
								$pct       = round( ( 1 - ( (float) $product->get_sale_price() / (float) $product->get_regular_price() ) ) * 100 );
								$pct_badge = $pct . '٪ تخفیف';
							}
							?>
							<article class="ff-phm-deal-card">
								<a href="<?php echo esc_url( $permalink ); ?>" class="ff-phm-deal-thumb">
									<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy">
								</a>
								<div class="ff-phm-deal-body">
									<div class="ff-phm-deal-meta">
										<span class="ff-phm-deal-cat"><?php echo esc_html( $cat_name ); ?></span>
										<span class="ff-phm-deal-off"><?php echo esc_html( $pct_badge ); ?></span>
									</div>
									<h3 class="ff-phm-deal-name">
										<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
									</h3>
									<div class="ff-phm-deal-foot">
										<div class="ff-phm-deal-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
										<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
											<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
											   data-quantity="1"
											   data-product_id="<?php echo (int) $pid; ?>"
											   data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
											   class="ff-phm-deal-add button product_type_<?php echo esc_attr( $product->get_type() ); ?> add_to_cart_button ajax_add_to_cart"
											   aria-label="<?php echo esc_attr( 'افزودن ' . $product->get_name() . ' به سبد خرید' ); ?>">+</a>
										<?php endif; ?>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					<?php else : ?>
						<div class="ff-empty-box"><p>برای نمایش پیشنهادهای ویژه داروخانه، ووکامرس و دموی داروخانه را فعال کنید.</p></div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}



