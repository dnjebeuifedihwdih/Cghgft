<?php
/**
 * Author Archive Template
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$author_id = get_queried_object_id();
?>
<main id="primary" class="ff-container ff-page-wrap">
	<header class="ff-card ff-card-pad ff-author-header">
		<div class="ff-author-row">
			<div class="ff-author-avatar">
				<?php echo get_avatar( $author_id, 84 ); ?>
			</div>
			<div>
				<p class="ff-kicker">نویسنده و متخصص آتلیه</p>
				<h1 class="ff-page-title"><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></h1>
				<?php if ( get_the_author_meta( 'description', $author_id ) ) : ?>
					<p class="ff-page-desc"><?php echo esc_html( get_the_author_meta( 'description', $author_id ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="ff-grid-2 ff-mt-lg">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'ff-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="ff-card-media"><?php the_post_thumbnail( 'medium_large' ); ?></a>
					<?php endif; ?>
					<div class="ff-card-body">
						<p class="ff-meta-line"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="ff-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="ff-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<div class="ff-card-footer">
							<a href="<?php the_permalink(); ?>" class="ff-link-arrow">مطالعه مقاله ←</a>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="ff-pagination"><?php the_posts_pagination(); ?></div>
	<?php endif; ?>
</main>
<?php
get_footer();
