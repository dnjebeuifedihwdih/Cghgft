<?php
/**
 * Template Name: درباره مجموعه
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ff_is_elementor_page() ) :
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

if ( have_posts() && '' !== trim( (string) get_post_field( 'post_content', get_queried_object_id() ) ) ) :
	?>
	<main id="primary" class="ff-container ff-page-wrap">
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="ff-page-header"><h1 class="ff-page-title"><?php the_title(); ?></h1></header>
			<div class="ff-entry-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</main>
	<?php
	get_footer();
	return;
endif;

$d_defaults = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$team       = ! empty( $d_defaults['team'] ) ? $d_defaults['team'] : array();
$metrics    = ! empty( $d_defaults['metrics'] ) ? $d_defaults['metrics'] : array();
$standards  = ! empty( $d_defaults['standards'] ) ? $d_defaults['standards'] : array();
?>
<main id="primary" class="ff-container ff-page-wrap ff-main-stack">
	<section class="ff-hero-grid">
		<div class="ff-hero-copy">
			<div>
				<p class="ff-kicker"><?php echo esc_html( $d_defaults['about_kicker'] ?? 'درباره مجموعه آرکا' ); ?></p>
				<h1 class="ff-hero-title text-balance"><?php echo esc_html( $d_defaults['about_title'] ?? '' ); ?></h1>
				<p class="ff-hero-lead"><?php echo esc_html( $d_defaults['about_desc'] ?? '' ); ?></p>
				<div class="ff-hero-cta-row">
					<button type="button" class="ff-btn ff-btn-primary ff-btn-lg" data-open-booking><?php echo esc_html( $d_defaults['hero_btn_pri'] ?? 'رزرو مشاوره حضوری' ); ?></button>
					<a href="<?php echo esc_url( ff_get_page_url_by_slug( 'services', '/services/' ) ); ?>" class="ff-btn ff-btn-outline ff-btn-lg">مشاهده خدمات</a>
				</div>
			</div>
		</div>
		<div class="ff-hero-media">
			<img src="<?php echo esc_url( ff_asset_image( $d_defaults['hero_img'] ?? 'hero_salon_atelier.jpg' ) ); ?>" alt="<?php echo esc_attr( $d_defaults['brand_name'] ?? 'مجموعه آرکا' ); ?>">
		</div>
	</section>

	<section class="ff-metrics-strip">
		<?php foreach ( $metrics as $m_item ) : ?>
			<div class="ff-metric-cell"><strong class="tabular-nums"><?php echo esc_html( $m_item[0] ); ?></strong><span><?php echo esc_html( $m_item[1] ); ?></span></div>
		<?php endforeach; ?>
	</section>

	<section class="ff-standards-grid ff-standards-4">
		<?php foreach ( $standards as $st_item ) : ?>
			<div class="ff-standard-item"><h3><?php echo esc_html( $st_item[0] ); ?></h3><p><?php echo esc_html( $st_item[1] ); ?></p></div>
		<?php endforeach; ?>
	</section>

	<section>
		<div class="ff-section-head">
			<div>
				<p class="ff-kicker">مدیران دپارتمان‌ها</p>
				<h2 class="ff-section-title"><?php echo esc_html( $d_defaults['team_heading'] ?? 'تیم متخصصان مجموعه آرکا' ); ?></h2>
			</div>
		</div>
		<div class="ff-grid-2">
			<?php foreach ( $team as $member ) : ?>
				<div class="ff-card ff-card-pad ff-team-card">
					<?php if ( $member['img'] ) : ?>
						<img src="<?php echo esc_url( $member['img'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" class="ff-team-avatar">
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
	</section>

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<?php if ( trim( get_the_content() ) ) : ?>
			<div class="ff-entry-content"><?php the_content(); ?></div>
		<?php endif; ?>
	<?php endwhile; endif; ?>
</main>
<?php
get_footer();
