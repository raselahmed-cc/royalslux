<?php
/**
 * Single Product Up-Sells
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/up-sells.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you (the theme louriser).
 * will need to copy the new files to your theme to maintain compatibility. We try to do this.
 * as little as possible, but it does happen. When this occurs the version of the template file will.
 * be bumped and the readme will list any important changes.
 *
 * @see 	    http://docs.woothemes.com/document/template-structure/
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     9.6.0
 */
$show_product_upsell = louris_get_config('product-upsell',true);
$limit =  louris_get_config('product-count-settings',5);
$breakpoints = [
	'lg' => ['col' => louris_get_config('products_col_large', 4), 'space' => 30],
	'md' => ['col' => louris_get_config('products_col_medium', 4), 'space' => 15],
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
if( $show_product_upsell ):	
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly
	}
	global $product;
	if ( $upsells ) : ?>
		<div class="upsells">
			<div class="title-block"><h2><?php echo esc_html__( 'You may also like&hellip;', 'louris' ); ?></h2></div>
			<div class="content-product-list">
				<div class="products-list grid bwp-swiper-slider swiper" <?php echo wp_kses_post($data_attributes); ?>>
					<div class="swiper-wrapper">
						<?php foreach ( $upsells as $key => $upsell ) : ?>
							<?php
								if (($key + 1) <= $limit) {
									$post_object = get_post($upsell->get_id());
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
				</div>
			</div>	
		</div>
	<?php endif;
	wp_reset_postdata();
endif;