<?php 
$child_categories =	get_terms( 'product_cat', array( 'hide_empty' => false,'parent' => $id_taxonomy) );
$category_display = get_option( 'woocommerce_category_archive_display', '' );
$shop_display = get_option( 'woocommerce_shop_page_display', '' );
if(empty($min_price) && empty($max_price)){
	$empty_price = true;
}else if($min_price == $default_min_price && $max_price == $default_max_price){
	$empty_price = true;
}else{
	$empty_price = false;
}	
if($paged > 1 || is_tax('product_brand') || !empty($chosen_att) || ($min_price != $default_min_price) || ($max_price != $default_max_price)){
	remove_filter( 'woocommerce_product_loop_start', 'woocommerce_maybe_show_product_subcategories' );
}else{
	add_filter( 'woocommerce_product_loop_start', 'woocommerce_maybe_show_product_subcategories' );
}
woocommerce_product_loop_start();
?>
<?php if($category_display == 'subcategories' && $child_categories && function_exists('is_product_category') && is_product_category() && !is_tax('product_brand') && empty($chosen_att) && $empty_price){return;} ?>
<?php if($shop_display == 'subcategories' && is_shop() && !is_product_category() && function_exists('is_product_category') && function_exists('is_shop') && !is_tax('product_brand') && empty($chosen_att) && $empty_price){return;} ?>
<?php if($loadmore == 1): ?>
	<?php if ( $wp_query->have_posts() ) : ?>
		<?php while ( $wp_query->have_posts() ) : $wp_query->the_post(); ?>
			<li>
			<?php wc_get_template_part( 'content-'.esc_attr($category_view_mode), 'product' ); ?> 
			</li>
		<?php endwhile; // end of the loop. ?>
	<?php else : ?>
		<?php wc_get_template( 'loop/no-products-found.php' ); ?>
	<?php endif; ?>
<?php else : ?>
	<?php set_query_var( 'layout_shop', $layout_shop ); ?>
	<?php if ( $wp_query->have_posts() ) : ?>
		<?php while ( $wp_query->have_posts() ) : $wp_query->the_post(); ?>
			<li>
			<?php wc_get_template_part( 'content-'.esc_attr($category_view_mode), 'product' ); ?>
			</li>
		<?php endwhile; // end of the loop. ?>
	<?php else : ?>
		<?php wc_get_template( 'loop/no-products-found.php' ); ?>
	<?php endif; ?>
<?php endif; ?>
<?php woocommerce_product_loop_end(); ?>