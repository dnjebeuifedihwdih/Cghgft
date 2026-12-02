<?php
/**
 * Homepage Template (Fully Editable with Elementor + Luxury Fallback)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// 1. Elementor Editor / Built with Elementor
if ( have_posts() && ff_is_elementor_page() ) :
	?>
	<main id="primary" class="ff-elementor-canvas-wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
	<?php
	get_footer();
	return;
endif;

// 2. Standard WordPress Block Editor (Gutenberg) custom content
$front_post_id = get_queried_object_id();
if ( have_posts() && $front_post_id && '' !== trim( (string) get_post_field( 'post_content', $front_post_id ) ) ) :
	?>
	<main id="primary" class="ff-container ff-page-wrap">
		<?php while ( have_posts() ) : the_post(); ?>
			<div class="ff-entry-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</main>
	<?php
	get_footer();
	return;
endif;

// 3. Built-in Customizer-Driven Dual-Demo Fallback
$d_defaults    = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$hero_kicker   = get_theme_mod( 'ff_hero_kicker', $d_defaults['hero_kicker'] ?? 'آتلیه زیبایی الهیه · تهران' );
$hero_title    = get_theme_mod( 'ff_hero_title', $d_defaults['hero_title'] ?? 'زیبایی اصیل، با ظرافت و دانش روز' );
$hero_subtitle = get_theme_mod( 'ff_hero_subtitle', $d_defaults['hero_subtitle'] ?? 'در مجموعه زیبایی آرکا، هر خدمت بر پایه آنالیز دقیق و استاندارد حرفه‌ای طراحی می‌شود.' );
$hero_btn_pri  = get_theme_mod( 'ff_hero_btn_primary', $d_defaults['hero_btn_pri'] ?? 'رزرو مشاوره و نوبت' );
$hero_btn_sec  = get_theme_mod( 'ff_hero_btn_secondary', $d_defaults['hero_btn_sec'] ?? 'مشاهده خدمات و تعرفه‌ها' );
$hero_img_url  = get_theme_mod( 'ff_hero_image', '' ) ?: ff_asset_image( $d_defaults['hero_img'] ?? 'hero_salon_atelier.jpg' );
$hero_trust    = ! empty( $d_defaults['hero_trust'] ) ? $d_defaults['hero_trust'] : array( 'متریال ۱۰۰٪ اورجینال اروپایی', 'پروتکل استریل اتوکلاو', 'پذیرش با وقت قبلی' );
$metrics       = ! empty( $d_defaults['metrics'] ) ? $d_defaults['metrics'] : array(
	array( '۱۲+ سال', 'سابقه تخصصی آتلیه زیبایی' ),
	array( '۴٬۸۰۰+', 'عروس و مراجعه‌کننده راضی' ),
	array( '۹۸٪', 'نرخ بازگشت و رضایت مراجعان' ),
	array( '۱۰۰٪', 'متریال اورجینال و استریل' ),
);
$active_demo_slug = $d_defaults['demo'] ?? 'beauty';
$sec_btn_url      = ( ( 'digital' === $active_demo_slug || 'pharmacy' === $active_demo_slug ) && class_exists( 'WooCommerce' ) )
	? wc_get_page_permalink( 'shop' )
	: ff_get_page_url_by_slug( 'services', '/services/' );
$is_digital_demo  = ( 'digital' === $active_demo_slug );
$is_pharmacy_demo = ( 'pharmacy' === $active_demo_slug );
?>

<main id="primary" class="ff-main-stack">
	<?php if ( $is_pharmacy_demo ) : ?>
		<!-- Pharmacy Command Hero: Split 60/37 Search Panel + Hero Photo & Attached 2x2 Clinical Metrics -->
		<section class="ff-container" style="padding-top:1.75rem;">
			<div class="ff-grid-2" style="grid-template-columns:1.45fr 1fr;align-items:stretch;">
				<div class="ff-card ff-card-pad" style="justify-content:space-between;gap:1.1rem;">
					<div>
						<p class="ff-kicker"><?php echo esc_html( $hero_kicker ); ?></p>
						<h1 class="ff-hero-title text-balance"><?php echo esc_html( $hero_title ); ?></h1>
						<p class="ff-hero-lead"><?php echo esc_html( $hero_subtitle ); ?></p>
					</div>

					<form role="search" method="get" action="<?php echo esc_url( class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>" class="ff-rx-search-form">
						<input type="search" name="s" class="ff-rx-search-input" placeholder="جستجوی نام دارو، سرم پوست، ضدآفتاب، ویتامین یا فشارسنج..." aria-label="جستجو در داروخانه">
						<?php if ( class_exists( 'WooCommerce' ) ) : ?>
							<input type="hidden" name="post_type" value="product">
						<?php endif; ?>
						<button type="submit" class="ff-btn ff-btn-primary">جستجو</button>
					</form>

					<div>
						<div class="ff-hero-cta-row">
							<button type="button" class="ff-btn ff-btn-primary ff-btn-lg" data-open-booking><?php echo esc_html( $hero_btn_pri ); ?></button>
							<a href="<?php echo esc_url( $sec_btn_url ); ?>" class="ff-btn ff-btn-outline ff-btn-lg"><?php echo esc_html( $hero_btn_sec ); ?></a>
						</div>
						<div class="ff-hero-trust" style="margin-top:1rem;">
							<?php foreach ( $hero_trust as $t_idx => $t_item ) : ?>
								<?php if ( $t_idx > 0 ) : ?><span aria-hidden="true">·</span><?php endif; ?>
								<span><?php echo esc_html( $t_item ); ?></span>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<div style="display:flex;flex-direction:column;gap:0.85rem;">
					<div class="ff-hero-media" style="aspect-ratio:16/10;">
						<img src="<?php echo esc_url( $hero_img_url ); ?>" alt="<?php echo esc_attr( $d_defaults['brand_name'] ?? 'داروخانه آرکا' ); ?>" loading="eager">
					</div>
					<div class="ff-grid-2" style="gap:0.75rem;">
						<?php foreach ( $metrics as $m_idx => $m_item ) : ?>
							<?php $num = $m_idx + 1; ?>
							<div class="ff-card ff-card-pad" style="padding:0.9rem 1rem;">
								<strong class="tabular-nums" style="display:block;font-size:1.25rem;font-weight:700;color:var(--accent-primary);"><?php echo esc_html( get_theme_mod( "ff_metric_{$num}_val", $m_item[0] ) ); ?></strong>
								<span style="font-size:0.78rem;color:var(--text-secondary);"><?php echo esc_html( get_theme_mod( "ff_metric_{$num}_lbl", $m_item[1] ) ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

		<?php
		$stories_data = function_exists( 'ff_get_pharmacy_stories_data' ) ? ff_get_pharmacy_stories_data() : array();
		$story_json   = array();
		foreach ( $stories_data as $st ) {
			$story_json[] = array(
				'shortLabel' => $st['short_label'],
				'title'      => $st['title'],
				'category'   => $st['category'],
				'duration'   => $st['duration'],
				'metric'     => $st['metric'],
				'caption'    => $st['caption'],
				'ctaText'    => $st['cta_text'],
				'ctaUrl'     => $st['cta_url'],
				'img'        => $st['img'],
			);
		}
		?>
		<?php if ( ! empty( $story_json ) ) : ?>
		<section class="ff-container">
			<div class="ff-stories-card ff-el-surface" id="ff-stories-pharmacy-fallback" data-ff-stories="<?php echo esc_attr( wp_json_encode( $story_json ) ); ?>">
				<div class="ff-stories-head">
					<div>
						<h2 class="ff-stories-title">توصیه‌های روزانه دکتر داروساز و داروخانه آرکا</h2>
						<p class="ff-stories-subtitle">نکات تداخل دارویی، استانداردهای زنجیره سرد و معرفی فرآورده‌های کلینیکی</p>
					</div>
					<button type="button" class="ff-stories-replay" data-story-open="0">مشاهده همه استوری‌ها</button>
				</div>
				<div class="ff-stories-strip" role="list">
					<?php foreach ( $story_json as $s_idx => $st_item ) : ?>
						<button type="button" class="ff-story-trigger" data-story-open="<?php echo (int) $s_idx; ?>" role="listitem" aria-label="<?php echo esc_attr( $st_item['title'] ); ?>">
							<span class="ff-story-ring">
								<span class="ff-story-ring-inner">
									<img src="<?php echo esc_url( $st_item['img'] ); ?>" alt="<?php echo esc_attr( $st_item['shortLabel'] ); ?>" loading="lazy">
								</span>
							</span>
							<span class="ff-story-label"><?php echo esc_html( $st_item['shortLabel'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<!-- Pharmacy Quick Department Filter Tiles -->
		<section class="ff-container">
			<div class="ff-grid-4">
				<?php
				$rx_depts = array(
					array( 'مراقبت پوست و ضدآفتاب', 'ضدآفتاب مینرال، کرم سرامید و شوینده ملایم', 'ضدآفتاب' ),
					array( 'سرم و درمان تخصصی', 'نیاسینامید ۱۰٪، ویتامین C و هیالورونیک', 'سرم' ),
					array( 'ویتامین و مکمل', 'امگا ۳ خالص، منیزیم بیس‌گلیسینات و D3K2', 'مکمل' ),
					array( 'تجهیزات پزشکی خانگی', 'فشارسنج بازویی و تب‌سنج مادون قرمز', 'فشارسنج' ),
				);
				foreach ( $rx_depts as $dp ) :
					$dp_url = add_query_arg( array( 's' => $dp[2], 'post_type' => 'product' ), home_url( '/' ) );
					?>
					<a href="<?php echo esc_url( $dp_url ); ?>" class="ff-rx-dept-tile">
						<h3 style="font-size:1rem;font-weight:700;margin-bottom:0.35rem;"><?php echo esc_html( $dp[0] ); ?></h3>
						<p style="font-size:0.8125rem;color:var(--text-secondary);margin-bottom:0.6rem;"><?php echo esc_html( $dp[1] ); ?></p>
						<span class="ff-link-arrow" style="font-size:0.8rem;">مشاهده فرآورده‌ها ←</span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php elseif ( $is_digital_demo ) : ?>
		<?php
		$stories_data = function_exists( 'ff_get_digital_stories_data' ) ? ff_get_digital_stories_data() : array();
		$story_json   = array();
		foreach ( $stories_data as $st ) {
			$story_json[] = array(
				'shortLabel' => $st['short_label'],
				'title'      => $st['title'],
				'category'   => $st['category'],
				'duration'   => $st['duration'],
				'metric'     => $st['metric'],
				'caption'    => $st['caption'],
				'ctaText'    => $st['cta_text'],
				'ctaUrl'     => $st['cta_url'],
				'img'        => $st['img'],
			);
		}
		?>
		<?php if ( ! empty( $story_json ) ) : ?>
		<section class="ff-container" style="padding-top:1.5rem;">
			<div class="ff-stories-card ff-el-surface" id="ff-stories-fallback" data-ff-stories="<?php echo esc_attr( wp_json_encode( $story_json ) ); ?>">
				<div class="ff-stories-head">
					<div>
						<h2 class="ff-stories-title">استوری‌های جدید آرکا دیجیتال</h2>
						<p class="ff-stories-subtitle">آنباکسینگ، تست بنچمارک و پیش‌نمایش محصولات منتخب</p>
					</div>
					<button type="button" class="ff-stories-replay" data-story-open="0">پخش از ابتدا</button>
				</div>
				<div class="ff-stories-strip" role="list">
					<?php foreach ( $story_json as $s_idx => $st_item ) : ?>
						<button type="button" class="ff-story-trigger" data-story-open="<?php echo (int) $s_idx; ?>" role="listitem" aria-label="<?php echo esc_attr( $st_item['title'] ); ?>">
							<span class="ff-story-ring">
								<span class="ff-story-ring-inner">
									<img src="<?php echo esc_url( $st_item['img'] ); ?>" alt="<?php echo esc_attr( $st_item['shortLabel'] ); ?>" loading="lazy">
								</span>
							</span>
							<span class="ff-story-label"><?php echo esc_html( $st_item['shortLabel'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<!-- Digital Centered Hero + 8/4 Telemetry Split -->
		<section class="ff-container">
			<div style="text-align:center;max-width:780px;margin:0 auto 2rem;">
				<p class="ff-kicker"><?php echo esc_html( $hero_kicker ); ?></p>
				<h1 class="ff-hero-title text-balance"><?php echo esc_html( $hero_title ); ?></h1>
				<p class="ff-hero-lead"><?php echo esc_html( $hero_subtitle ); ?></p>
				<div class="ff-hero-cta-row ff-center">
					<button type="button" class="ff-btn ff-btn-primary ff-btn-lg" data-open-booking><?php echo esc_html( $hero_btn_pri ); ?></button>
					<a href="<?php echo esc_url( $sec_btn_url ); ?>" class="ff-btn ff-btn-outline ff-btn-lg"><?php echo esc_html( $hero_btn_sec ); ?></a>
				</div>
				<div class="ff-hero-trust" style="justify-content:center;border-top:0;margin-top:1rem;padding-top:0.5rem;">
					<?php foreach ( $hero_trust as $t_idx => $t_item ) : ?>
						<?php if ( $t_idx > 0 ) : ?><span aria-hidden="true">·</span><?php endif; ?>
						<span><?php echo esc_html( $t_item ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="ff-grid-2" style="grid-template-columns:2fr 1fr;align-items:stretch;">
				<div class="ff-hero-media" style="aspect-ratio:16/9;">
					<img src="<?php echo esc_url( $hero_img_url ); ?>" alt="<?php echo esc_attr( $d_defaults['brand_name'] ?? 'فروشگاه دیجیتال آرکا' ); ?>" loading="eager">
				</div>
				<div class="ff-card ff-card-pad" style="justify-content:space-between;">
					<p class="ff-kicker" style="margin-bottom:0.25rem;">تضمین فنی و آمار عملکرد</p>
					<?php foreach ( $metrics as $m_idx => $m_item ) : ?>
						<?php $num = $m_idx + 1; ?>
						<div style="padding-block:0.75rem;border-bottom:1px solid var(--border-hairline);">
							<strong class="tabular-nums" style="display:block;font-size:1.35rem;font-weight:700;"><?php echo esc_html( get_theme_mod( "ff_metric_{$num}_val", $m_item[0] ) ); ?></strong>
							<span style="font-size:0.8125rem;color:var(--text-secondary);"><?php echo esc_html( get_theme_mod( "ff_metric_{$num}_lbl", $m_item[1] ) ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php else : ?>
	<!-- 1. Hero Section + 4-Column Metrics Strip (Beauty) -->
	<section class="ff-container ff-section-hero">
		<div class="ff-hero-grid">
			<div class="ff-hero-copy">
				<div>
					<p class="ff-kicker"><?php echo esc_html( $hero_kicker ); ?></p>
					<h1 class="ff-hero-title text-balance"><?php echo esc_html( $hero_title ); ?></h1>
					<p class="ff-hero-lead"><?php echo esc_html( $hero_subtitle ); ?></p>
					<div class="ff-hero-cta-row">
						<button type="button" class="ff-btn ff-btn-primary ff-btn-lg" data-open-booking>
							<?php echo esc_html( $hero_btn_pri ); ?>
						</button>
						<a href="<?php echo esc_url( $sec_btn_url ); ?>" class="ff-btn ff-btn-outline ff-btn-lg">
							<?php echo esc_html( $hero_btn_sec ); ?>
						</a>
					</div>
				</div>
				<div class="ff-hero-trust">
					<?php foreach ( $hero_trust as $t_idx => $t_item ) : ?>
						<?php if ( $t_idx > 0 ) : ?><span aria-hidden="true">·</span><?php endif; ?>
						<span><?php echo esc_html( $t_item ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ff-hero-media">
				<img src="<?php echo esc_url( $hero_img_url ); ?>" alt="<?php echo esc_attr( $d_defaults['brand_name'] ?? 'مجموعه آرکا' ); ?>" loading="eager">
			</div>
		</div>

		<div class="ff-metrics-strip">
			<?php foreach ( $metrics as $m_idx => $m_item ) : ?>
				<?php $num = $m_idx + 1; ?>
				<div class="ff-metric-cell">
					<strong class="tabular-nums"><?php echo esc_html( get_theme_mod( "ff_metric_{$num}_val", $m_item[0] ) ); ?></strong>
					<span><?php echo esc_html( get_theme_mod( "ff_metric_{$num}_lbl", $m_item[1] ) ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- 2. Services Carousel Showcase -->
	<section class="ff-container">
		<div class="ff-section-head">
			<div>
				<p class="ff-kicker"><?php echo esc_html( $d_defaults['services_kicker'] ?? 'دپارتمان‌های تخصصی' ); ?></p>
				<h2 class="ff-section-title"><?php echo esc_html( $d_defaults['services_title'] ?? 'خدمات تخصصی آرکا' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( ff_get_page_url_by_slug( 'services', '/services/' ) ); ?>" class="ff-link-arrow"><?php echo esc_html( $d_defaults['services_link'] ?? 'همه خدمات ←' ); ?></a>
		</div>

		<?php
		$default_services = function_exists( 'ff_get_default_services_data' ) ? ff_get_default_services_data() : array();
		$service_dtl_url  = ff_get_page_url_by_slug( 'service-details', '/service-details/' );
		?>

		<div class="ff-slider" data-ff-slider data-autoplay="yes" data-autoplay-speed="4500" style="--ff-cols-desktop:3;--ff-cols-tablet:2;--ff-cols-mobile:1;">
			<div class="ff-slider-viewport">
				<div class="ff-slider-track">
					<?php foreach ( $default_services as $srv ) : ?>
						<div class="ff-slider-slide">
							<article class="ff-card">
								<a href="<?php echo esc_url( $service_dtl_url ); ?>" class="ff-card-media">
									<img src="<?php echo esc_url( $srv['img'] ); ?>" alt="<?php echo esc_attr( $srv['title'] ); ?>" loading="lazy">
								</a>
								<div class="ff-card-body">
									<p class="ff-meta-line tabular-nums"><?php echo esc_html( $srv['meta'] ); ?></p>
									<h3 class="ff-card-title"><a href="<?php echo esc_url( $service_dtl_url ); ?>"><?php echo esc_html( $srv['title'] ); ?></a></h3>
									<p class="ff-card-excerpt"><?php echo esc_html( $srv['desc'] ); ?></p>
									<div class="ff-card-footer">
										<span class="ff-price-text tabular-nums"><?php echo esc_html( $srv['price'] ); ?></span>
										<div class="ff-card-actions-inline">
											<a href="<?php echo esc_url( $service_dtl_url ); ?>" class="ff-link-arrow">جزئیات</a>
											<button type="button" class="ff-link-arrow ff-link-btn" data-open-booking data-service="<?php echo esc_attr( $srv['title'] ); ?>">رزرو ←</button>
										</div>
									</div>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="ff-slider-controls">
				<div class="ff-slider-arrows">
					<button type="button" class="ff-slider-btn ff-slider-prev" aria-label="اسلاید قبلی" title="قبلی">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
					</button>
					<button type="button" class="ff-slider-btn ff-slider-next" aria-label="اسلاید بعدی" title="بعدی">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
					</button>
				</div>
				<div class="ff-slider-dots" role="tablist" aria-label="صفحات اسلایدر خدمات"></div>
			</div>
		</div>
	</section>

	<!-- 3. Founder / Standards Band -->
	<?php
	$founder_img    = get_theme_mod( 'ff_founder_image', '' ) ?: ff_asset_image( $d_defaults['founder_img'] ?? 'founder_atelier_portrait.jpg' );
	$founder_kicker = get_theme_mod( 'ff_founder_kicker', $d_defaults['founder_kicker'] ?? 'فلسفه مجموعه زیبایی آرکا' );
	$founder_title  = get_theme_mod( 'ff_founder_title', $d_defaults['founder_title'] ?? '' );
	$founder_desc   = get_theme_mod( 'ff_founder_desc', $d_defaults['founder_desc'] ?? '' );
	$standards      = ! empty( $d_defaults['standards'] ) ? $d_defaults['standards'] : array();
	?>
	<section class="ff-band-subtle">
		<div class="ff-container ff-founder-grid">
			<div class="ff-founder-media">
				<img src="<?php echo esc_url( $founder_img ); ?>" alt="<?php echo esc_attr( $founder_kicker ); ?>" loading="lazy">
			</div>
			<div class="ff-founder-content">
				<p class="ff-kicker"><?php echo esc_html( $founder_kicker ); ?></p>
				<h2 class="ff-section-title text-balance"><?php echo esc_html( $founder_title ); ?></h2>
				<p class="ff-body-lead"><?php echo esc_html( $founder_desc ); ?></p>
				<div class="ff-standards-grid">
					<?php foreach ( $standards as $st_item ) : ?>
						<div class="ff-standard-item">
							<h3><?php echo esc_html( $st_item[0] ); ?></h3>
							<p><?php echo esc_html( $st_item[1] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- 3.5 Portfolio Carousel Showcase -->
	<section class="ff-container">
		<div class="ff-section-head">
			<div>
				<p class="ff-kicker"><?php echo esc_html( $d_defaults['portfolio_kicker'] ?? 'گالری واقعی آتلیه' ); ?></p>
				<h2 class="ff-section-title"><?php echo esc_html( $d_defaults['portfolio_title'] ?? 'نمونه‌کارها و نتایج مستند' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( ff_get_page_url_by_slug( 'portfolio', '/portfolio/' ) ); ?>" class="ff-link-arrow"><?php echo esc_html( $d_defaults['portfolio_link'] ?? 'مشاهده همه نمونه‌کارها ←' ); ?></a>
		</div>

		<?php
		$default_portfolio = function_exists( 'ff_get_default_portfolio_data' ) ? ff_get_default_portfolio_data() : array();
		$portfolio_dtl_url = ff_get_page_url_by_slug( 'portfolio-details', '/portfolio-details/' );
		?>

		<div class="ff-slider" data-ff-slider data-autoplay="yes" data-autoplay-speed="4800" style="--ff-cols-desktop:3;--ff-cols-tablet:2;--ff-cols-mobile:1;">
			<div class="ff-slider-viewport">
				<div class="ff-slider-track">
					<?php foreach ( $default_portfolio as $prt ) : ?>
						<div class="ff-slider-slide">
							<article class="ff-card">
								<a href="<?php echo esc_url( $portfolio_dtl_url ); ?>" class="ff-card-media">
									<img src="<?php echo esc_url( $prt['img'] ); ?>" alt="<?php echo esc_attr( $prt['title'] ); ?>" loading="lazy">
								</a>
								<div class="ff-card-body">
									<p class="ff-meta-line"><?php echo esc_html( $prt['meta'] ); ?></p>
									<h3 class="ff-card-title"><a href="<?php echo esc_url( $portfolio_dtl_url ); ?>"><?php echo esc_html( $prt['title'] ); ?></a></h3>
									<p class="ff-card-excerpt"><?php echo esc_html( $prt['desc'] ); ?></p>
									<div class="ff-card-footer">
										<span class="ff-gold-text"><?php echo esc_html( $prt['outcome'] ); ?></span>
										<a href="<?php echo esc_url( $portfolio_dtl_url ); ?>" class="ff-link-arrow">جزئیات ←</a>
									</div>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="ff-slider-controls">
				<div class="ff-slider-arrows">
					<button type="button" class="ff-slider-btn ff-slider-prev" aria-label="اسلاید قبلی" title="قبلی">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
					</button>
					<button type="button" class="ff-slider-btn ff-slider-next" aria-label="اسلاید بعدی" title="بعدی">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
					</button>
				</div>
				<div class="ff-slider-dots" role="tablist" aria-label="صفحات اسلایدر نمونه‌کارها"></div>
			</div>
		</div>
	</section>

	<!-- 4. WooCommerce Featured Products Carousel -->
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
	<section class="ff-container">
		<div class="ff-section-head">
			<div>
				<p class="ff-kicker"><?php echo esc_html( $d_defaults['wc_kicker'] ?? 'فروشگاه ووکامرس' ); ?></p>
				<h2 class="ff-section-title"><?php echo esc_html( $d_defaults['wc_title'] ?? 'محصولات منتخب فروشگاه' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ff-link-arrow">مشاهده همه محصولات ←</a>
		</div>

		<?php
		$wc_products = wc_get_products(
			array(
				'status' => 'publish',
				'limit'  => 8,
			)
		);
		if ( ! empty( $wc_products ) ) :
			$wc_slide_cb = function ( $classes ) {
				$classes[] = 'ff-slider-slide';
				return $classes;
			};
			add_filter( 'woocommerce_post_class', $wc_slide_cb, 99 );
			?>
			<div class="woocommerce ff-slider" data-ff-slider data-autoplay="yes" data-autoplay-speed="5000" style="--ff-cols-desktop:3;--ff-cols-tablet:2;--ff-cols-mobile:1;">
				<div class="ff-slider-viewport">
					<ul class="products columns-3 ff-slider-track">
						<?php
						foreach ( $wc_products as $product_obj ) {
							$post_object = get_post( $product_obj->get_id() );
							setup_postdata( $GLOBALS['post'] =& $post_object );
							wc_get_template_part( 'content', 'product' );
						}
						wp_reset_postdata();
						remove_filter( 'woocommerce_post_class', $wc_slide_cb, 99 );
						?>
					</ul>
				</div>
				<div class="ff-slider-controls">
					<div class="ff-slider-arrows">
						<button type="button" class="ff-slider-btn ff-slider-prev" aria-label="اسلاید قبلی" title="قبلی">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
						</button>
						<button type="button" class="ff-slider-btn ff-slider-next" aria-label="اسلاید بعدی" title="بعدی">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
						</button>
					</div>
					<div class="ff-slider-dots" role="tablist" aria-label="صفحات اسلایدر محصولات"></div>
				</div>
			</div>
			<?php
		else :
			?>
			<div class="ff-empty-box">
				<p>محصولات مراقبتی ووکامرس پس از افزودن در پیشخوان به‌صورت خودکار در این بخش نمایش داده می‌شوند.</p>
				<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=product' ) ); ?>" class="ff-btn ff-btn-outline">افزودن اولین محصول در ووکامرس</a>
			</div>
		<?php endif; ?>
	</section>
	<?php endif; ?>

	<!-- 5. Latest Journal Posts & FAQ -->
	<section class="ff-container ff-split-2">
		<div>
			<div class="ff-section-head-compact">
				<div>
					<p class="ff-kicker"><?php echo esc_html( $d_defaults['journal_kicker'] ?? 'مجله تخصصی' ); ?></p>
					<h2 class="ff-section-subtitle"><?php echo esc_html( $d_defaults['journal_title'] ?? 'تازه‌ترین نوشتارهای تخصصی' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/?post_type=post' ) ); ?>" class="ff-link-arrow">آرشیو مقالات</a>
			</div>
			<div class="ff-list-box">
				<?php
				$blog_query = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 3,
						'post_status'    => 'publish',
					)
				);
				if ( $blog_query->have_posts() ) :
					while ( $blog_query->have_posts() ) :
						$blog_query->the_post();
						?>
						<article class="ff-list-row">
							<p class="ff-meta-line"><?php echo esc_html( get_the_date() ); ?></p>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="ff-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				elseif ( ! empty( $d_defaults['blog_posts'] ) ) :
					$first_post = $d_defaults['blog_posts'][0];
					?>
					<div class="ff-list-row">
						<p class="ff-meta-line"><?php echo esc_html( $first_post['cat'] ); ?> · ۵ دقیقه مطالعه</p>
						<h3><?php echo esc_html( $first_post['title'] ); ?></h3>
						<p class="ff-card-excerpt"><?php echo esc_html( $first_post['excerpt'] ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div>
			<div class="ff-section-head-compact">
				<div>
					<p class="ff-kicker"><?php echo esc_html( $d_defaults['faq_kicker'] ?? 'پاسخ به سوالات رایج' ); ?></p>
					<h2 class="ff-section-subtitle"><?php echo esc_html( $d_defaults['faq_title'] ?? 'پرسش‌های متداول' ); ?></h2>
				</div>
			</div>
			<div class="ff-faq-box">
				<?php
				$faqs = ! empty( $d_defaults['faqs'] ) ? $d_defaults['faqs'] : array();
				foreach ( $faqs as $idx => $faq ) :
					?>
					<div class="ff-faq-item <?php echo 0 === $idx ? 'is-open' : ''; ?>">
						<button type="button" class="ff-faq-trigger" aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
							<span><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="ff-faq-chevron" aria-hidden="true">⌄</span>
						</button>
						<div class="ff-faq-answer">
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 6. Final CTA -->
	<section class="ff-container">
		<div class="ff-cta-banner">
			<div>
				<p class="ff-kicker"><?php echo esc_html( $d_defaults['cta_kicker'] ?? 'مشاوره تخصصی' ); ?></p>
				<h2 class="ff-section-title"><?php echo esc_html( $d_defaults['cta_title'] ?? 'آماده برنامه‌ریزی وقت اختصاصی خود در مجموعه آرکا هستید؟' ); ?></h2>
				<p class="ff-card-excerpt"><?php echo esc_html( $d_defaults['cta_desc'] ?? '' ); ?></p>
			</div>
			<div class="ff-cta-actions">
				<button type="button" class="ff-btn ff-btn-primary ff-btn-lg" data-open-booking><?php echo esc_html( $d_defaults['cta_btn_pri'] ?? 'رزرو آنلاین نوبت' ); ?></button>
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="ff-btn ff-btn-outline ff-btn-lg"><?php echo esc_html( $d_defaults['cta_btn_sec'] ?? 'فروشگاه محصولات' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
