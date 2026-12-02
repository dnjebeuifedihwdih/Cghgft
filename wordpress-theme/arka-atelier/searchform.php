<?php
/**
 * Custom Persian Search Form Template
 *
 * @package Arka_Atelier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="ff-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="ff-s-input">جستجو در سایت</label>
	<input type="search" id="ff-s-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="نام خدمت، محصول یا مقاله...">
	<button type="submit" class="ff-btn ff-btn-primary">جستجو</button>
</form>
