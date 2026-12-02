<?php
/**
 * Main Fallback Loop Template
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="ff-container ff-page-wrap">
	<header class="ff-page-header">
		<h1 class="ff-page-title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				echo 'مجله تخصصی زیبایی';
			}
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="ff-grid-2">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'ff-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="ff-card-media">
							<?php the_post_thumbnail( 'medium_large' ); ?>
						</a>
					<?php endif; ?>
					<div class="ff-card-body">
						<p class="ff-meta-line"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="ff-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="ff-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<div class="ff-card-footer">
							<span class="ff-meta-line"><?php the_author(); ?></span>
							<a href="<?php the_permalink(); ?>" class="ff-link-arrow">ادامه مطلب ←</a>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="ff-pagination">
			<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
		</div>
	<?php else : ?>
		<div class="ff-empty-box">
			<p>محتوایی برای نمایش یافت نشد.</p>
		</div>
	<?php endif; ?>
</main>
<?php
get_footer();
