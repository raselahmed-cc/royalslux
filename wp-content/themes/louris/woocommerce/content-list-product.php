<?php 
global $product, $woocommerce_loop, $post;
$louris_settings = louris_global_settings();
add_action('woocommerce_after_shop_loop_item', 'louris_woocommerce_template_loop_add_to_cart', 15 );
remove_action('woocommerce_after_shop_loop_item_title', 'bwp_display_woocommerce_attribute', 20 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 10 );
$show_tooltip = louris_get_config('product-tooltip');
$product_attribute	 = louris_get_config('product-attribute',false);
?>
<div class="products-entry clearfix product-wapper">
	<div class="row">
		<div class="col-sm-4">
			<div class="products-thumb">
				<?php
					/**
					 * woocommerce_before_shop_loop_item_title hook
					 *
					 * @hooked woocommerce_show_product_loop_sale_flash - 10
					 * @hooked woocommerce_template_loop_product_thumbnail - 10
					 */
					do_action( 'woocommerce_before_shop_loop_item_title' );
				?>
				<?php if($product_attribute){bwp_display_woocommerce_attribute();}?>
			</div>
		</div>
		<div class="col-sm-8">
			<div class="products-content">
				<?php louris_woocommerce_template_loop_category(); ?>
				<h3 class="product-title">
					<a href="<?php echo esc_url( get_permalink() ); ?>">
						<?php echo esc_html( get_the_title() ); ?>
					</a>
				</h3>
				<div class="product-price">
					<?php do_action( 'woocommerce_after_shop_loop_item_title' ); ?>
				</div>
				<div class="product-button<?php echo esc_attr( $show_tooltip ? ' tooltip' : '' ); ?>">
					<?php do_action('woocommerce_after_shop_loop_item'); ?>
				</div>
				<?php louris_add_excerpt_in_product_archives(); ?>
			</div>
		</div>
	</div>
</div>