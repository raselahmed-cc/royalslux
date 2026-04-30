<?php
/**
 * Related Products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/related.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme louriser) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see 	    https://docs.woocommerce.com/document/template-structure/
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     10.3.0
 */
$show_product_related = louris_get_config('product-related',true);
$limit =  louris_get_config('product-count-settings',5);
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
if( $show_product_related ) :
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly
	}
	global $product;
	if ( empty( $product ) || ! $product->exists() ) {
		return;
	}
	if ( $related_products ) : ?>
		<div class="related">
			<div class="title-block"><h2><?php echo esc_html__( 'Related Products', 'louris' ); ?></h2></div>
			<div class="content-product-list bwp-swiper-slider swiper" <?php echo wp_kses_post($data_attributes); ?>>
				<div class="products-list grid swiper-wrapper">
					<?php foreach ( $related_products as $key => $related_product ) : ?>
						<?php
							if (($key + 1) <= $limit) {
								$post_object = get_post($related_product->get_id());
								setup_postdata( $GLOBALS['post'] =& $post_object );
								?>
								<div class="swiper-slide">
									<?php wc_get_template_part('content-grid', 'product'); ?>
								</div>
								<?php
							}
						?>
					<?php endforeach; ?>
				</div>
				<?php echo get_swiper_navigation(); ?>
				<?php echo get_swiper_pagination(); ?>
			</div>	
		</div>
	<?php endif;
	wp_reset_postdata();
endif;