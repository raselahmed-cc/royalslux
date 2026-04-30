<?php
$show_recent_view = louris_get_config('recent-view',false);
$breakpoints = [
	'lg' => ['col' => louris_get_config('products_col_large', 4), 'space' => 30],
	'md' => ['col' => louris_get_config('products_col_medium', 3), 'space' => 15],
	'sm' => ['col' => louris_get_config('products_col_sm', 3), 'space' => 15],
	'xs' => ['col' => louris_get_config('products_col_xs', 2), 'space' => 15],
];
$autoplay_enabled = louris_get_config('show-autoplay-products', 'hide') === 'show';
$loop_enabled = louris_get_config('show-loop-products', 'hide') === 'show';
$data_attributes = [];
foreach ($breakpoints as $key => $config) {
	$data_attributes[] = sprintf(
		'data-slides-per-view-%s="%s" data-slides-space-%s="%s"',
		$key,
		esc_attr($config['col']),
		$key,
		esc_attr($config['space'])
	);
}
if ($autoplay_enabled) {
	$data_attributes[] = 'data-autoplay="true"';
	$data_attributes[] = 'data-autoplay-delay="3000"';
}
if ($loop_enabled) {
	$data_attributes[] = 'data-loop="true"';
}
$data_attributes = implode(' ', $data_attributes);
if( $show_recent_view ) :
	global $woocommerce;
	$viewed_products = ! empty( $_COOKIE['wpbingo_recently_viewed'] ) ? (array) explode( '|', wp_unslash( $_COOKIE['wpbingo_recently_viewed'] ) ) : array();
	$viewed_products = array_reverse( array_filter( array_map( 'absint', $viewed_products ) ) );
	$limit =  louris_get_config('product-count-settings',5);
	$query_args = array(
		'posts_per_page' => $limit,
		'no_found_rows'  => 1,
		'post_status'    => 'publish',
		'post_type'      => 'product',
		'post__in'       => $viewed_products,
		'orderby'        => 'post__in',
	);

	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => 'outofstock',
				'operator' => 'NOT IN',
			),
		);
	}
	$products = new WP_Query( apply_filters( 'woocommerce_recently_viewed_products_widget_query_args', $query_args ) );
	if ( $products->have_posts() ) : ?>
		<div class="recent-view">
			<div class="title-block"><h2><?php echo esc_html__( 'Recently Viewed Products', 'louris' ); ?></h2></div>
			<div class="content-product-list bwp-swiper-slider swiper" <?php echo wp_kses_post($data_attributes); ?>>
				<div class="products-list grid swiper-wrapper">
					<?php while ( $products->have_posts()) { ?>
						<?php
						$products->the_post();
						global $product;
						?>
						<div class="swiper-slide">
							<?php wc_get_template_part( 'content-grid', 'product' ); ?>
						</div>
					<?php } ?>
				</div>
				<?php echo get_swiper_navigation(); ?>
				<?php echo get_swiper_pagination(); ?>
			</div>	
		</div>
	<?php endif;
endif;