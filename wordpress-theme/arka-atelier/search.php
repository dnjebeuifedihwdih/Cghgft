<?php
/**
 * Unified Search Results Template (Posts, Services, Portfolio, WooCommerce Products)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="ff-container ff-page-wrap ff-narrow">
	<header class="ff-page-header">
		<p class="ff-kicker">جستجوی یکپارچه</p>
		<h1 class="ff-page-title">
			<?php
			if ( get_search_query() ) {
				printf( 'نتایج جستجو برای: «%s»', esc_html( get_search_query() ) );
			} else {
				echo 'جستجو در خدمات، محصولات و مقالات';
			}
			?>
		</h1>
		<form role="search" method="get" class="ff-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="عبارت مورد نظر را بنویسید...">
			<button type="submit" class="ff-btn ff-btn-primary">جستجو</button>
		</form>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="ff-list-box">
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="ff-list-row">
					<p class="ff-meta-line"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? '' ); ?></p>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="ff-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="ff-pagination"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<div class="ff-empty-box">
			<p>موردی مطابق جستجوی شما یافت نشد. لطفاً عبارت دیگری امتحان کنید.</p>
		</div>
	<?php endif; ?>
</main>
<?php
get_footer();
