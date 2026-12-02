<?php
/**
 * Standard Page Template (Supports Elementor, WooCommerce Cart, Checkout, and My Account)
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
else :
	$is_wc_flow = class_exists( 'WooCommerce' ) && ( is_cart() || is_checkout() || is_account_page() );
	?>
	<main id="primary" class="ff-container ff-page-wrap <?php echo $is_wc_flow ? 'ff-wc-flow-page' : ''; ?>">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ff-single-page' ); ?>>
				<header class="ff-page-header">
					<h1 class="ff-page-title"><?php the_title(); ?></h1>
				</header>
				<div class="ff-entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</main>
	<?php
endif;

get_footer();
