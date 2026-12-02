<?php
/**
 * Single Theme Part Canvas Template (Header & Footer Editing in Elementor)
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="ff-elementor-canvas-wrap ff-theme-part-editor">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();
