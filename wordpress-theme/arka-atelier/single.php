<?php
/**
 * Single Blog Post Template
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="ff-container ff-page-wrap ff-narrow">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$blog_url  = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' );
		$is_dig    = function_exists( 'ff_get_active_demo' ) && 'digital' === ff_get_active_demo();
		$back_text = $is_dig ? '← بازگشت به مجله فناوری' : '← بازگشت به مجله زیبایی';
		?>
		<a href="<?php echo esc_url( $blog_url ); ?>" class="ff-back-link"><?php echo esc_html( $back_text ); ?></a>

		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="ff-page-header">
				<p class="ff-meta-line">
					<?php echo esc_html( get_the_date() ); ?> · نویسنده:
					<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a>
					<?php if ( has_category() ) : ?>
						· <?php the_category( '، ' ); ?>
					<?php endif; ?>
				</p>
				<h1 class="ff-page-title text-balance"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="ff-article-cover">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>

			<div class="ff-entry-content">
				<?php the_content(); ?>
				<?php
				wp_link_pages(
					array(
						'before' => '<div class="ff-pagination ff-mt-sm">',
						'after'  => '</div>',
					)
				);
				?>
			</div>
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
