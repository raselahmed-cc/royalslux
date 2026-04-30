<?php
if ( $wp_query->max_num_pages <= 1 ) {
	return;
}
$child_categories =	get_terms( 'product_cat', array( 'hide_empty' => false,'parent' => $id_taxonomy) );
$category_display = get_option( 'woocommerce_category_archive_display', '' );
$shop_display = get_option( 'woocommerce_shop_page_display', '' );
$paged    = max( 1, $wp_query->get( 'paged' ) );
$per_page = $wp_query->get( 'posts_per_page' );
$total    = $wp_query->found_posts;
$first    = ( $per_page * $paged ) - $per_page + 1;
$last     = min( $total, $wp_query->get( 'posts_per_page' ) * $paged );
$percent= ( $last / $total) * 100;
if(empty($min_price) && empty($max_price)){
	$empty_price = true;
}else if($min_price == $default_min_price && $max_price == $default_max_price){
	$empty_price = true;
}else{
	$empty_price = false;
}
?>
<?php if($category_display == 'subcategories' && $child_categories && function_exists('is_product_category') && is_product_category() && !is_tax('product_brand') && empty($chosen_att) && $empty_price){return;} ?>
<?php if($shop_display == 'subcategories' && is_shop() && !is_product_category() && function_exists('is_product_category') && function_exists('is_shop') && !is_tax('product_brand') && empty($chosen_att) && $empty_price){return;} ?>
<?php if( $shop_paging == "shop-loadmore" ): ?>
<?php if ( $last < $total ) : ?>	
	<nav class="woocommerce-pagination <?php echo esc_attr($shop_paging); ?>">
		<div class="woocommerce-product-count">	
			<?php
			if ( 1 === $total ) {
				_e( 'Showing the single result', 'wpbingo' );
			} elseif ( $total <= $per_page || -1 === $per_page ) {
				printf( __( 'Showing all %d results', 'wpbingo' ), $total );
			} else {
				printf( _x( 'Showing %1$d&ndash;%2$d of %3$d item(s)', '%1$d = first, %2$d = last, %3$d = total', 'wpbingo' ), $first, $last, $total );
			}
			?>
		</div>
		<div class="percent-content"><div class="percent" style="width:<?php echo esc_attr("$percent") ?>%;"></div></div>
		<div class="loadmore">
			<button type="button" class="woocommerce-load-more" data-paged="<?php echo esc_attr($paged); ?>">
				<span class="loader"></span>
				<span class="loadmore-button-text"><?php echo esc_html__('Load more', 'wpbingo'); ?></span>
			</button>
		</div>
	</nav>
<?php endif; ?>
<?php elseif ($shop_paging == "shop-infinity"): ?>
<nav class="woocommerce-pagination <?php echo esc_attr($shop_paging); ?>">
	<div class="woocommerce-load-more" data-paged="<?php echo esc_attr($paged); ?>">
		<div class="loading-filter"></div>
	</div>
</nav>
<?php else: ?>
<nav class="woocommerce-pagination">
	<?php
		echo paginate_links( apply_filters( 'woocommerce_pagination_args', array(
			'base'         => esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) ),
			'format'       => '',
			'add_args'     => false,
			'current'      => max( 1, get_query_var( 'paged' ) ),
			'total'        => $wp_query->max_num_pages,
			'prev_text'    => esc_html__('Previous','wpbingo'),
			'next_text'    => esc_html__('Next','wpbingo'),
			'type'         => 'list',
			'end_size'     => 3,
			'mid_size'     => 3
		) ) );
	?>
</nav>
<?php endif; ?>