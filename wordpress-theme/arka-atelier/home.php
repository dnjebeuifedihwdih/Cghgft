<?php
/**
 * Blog Index Template (Posts Page - مجله زیبایی)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$categories = get_categories( array( 'hide_empty' => true ) );
$d_defaults = function_exists( 'ff_get_demo_theme_defaults' ) ? ff_get_demo_theme_defaults() : array();
$fallback_img = $d_defaults['hero_img'] ?? 'service_skincare_facial.jpg';
?>
<main id="primary" class="ff-container ff-page-wrap">
	<header class="ff-page-header">
		<p class="ff-kicker"><?php echo esc_html( $d_defaults['journal_kicker'] ?? 'مجله تخصصی' ); ?></p>
		<h1 class="ff-page-title">
			<?php echo is_home() && ! is_front_page() ? esc_html( single_post_title( '', false ) ) : esc_html( $d_defaults['blog_title'] ?? 'دانشنامه تخصصی' ); ?>
		</h1>
		<p class="ff-page-desc"><?php echo esc_html( $d_defaults['blog_desc'] ?? '' ); ?></p>
	</header>

	<?php if ( ! empty( $categories ) ) : ?>
		<div class="ff-filter-bar" aria-label="دسته‌بندی مقالات">
			<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>" class="ff-filter-tab is-active">همه مقالات</a>
			<?php foreach ( $categories as $cat ) : ?>
				<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="ff-filter-tab">
					<?php echo esc_html( $cat->name ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="ff-grid-2">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'ff-card' ); ?>>
					<a href="<?php the_permalink(); ?>" class="ff-card-media">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large' ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( ff_asset_image( $fallback_img ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
						<?php endif; ?>
					</a>
					<div class="ff-card-body">
						<p class="ff-meta-line">
							<?php
							$post_cats = get_the_category();
							if ( ! empty( $post_cats ) ) {
								echo esc_html( $post_cats[0]->name ) . ' · ';
							}
							echo esc_html( get_the_date() );
							?>
						</p>
						<h2 class="ff-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="ff-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<div class="ff-card-footer">
							<span class="ff-meta-line">نویسنده: <?php the_author(); ?></span>
							<a href="<?php the_permalink(); ?>" class="ff-link-arrow">ادامه مطلب ←</a>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="ff-pagination"><?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?></div>
	<?php else : ?>
		<div class="ff-empty-box"><p>هنوز مقاله‌ای منتشر نشده است.</p></div>
	<?php endif; ?>
</main>
<?php
get_footer();
