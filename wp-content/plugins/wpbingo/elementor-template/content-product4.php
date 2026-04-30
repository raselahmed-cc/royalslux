<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
global $product, $woocommerce_loop;
$louris_settings = louris_global_settings();
$show_tooltip = louris_get_config('product-tooltip');
if($product -> is_on_backorder( 1 ) ){ 
	$stock = 'pre-order' ;			
}else{ 
	$stock = ( $product->is_in_stock() )? 'in-stock' : 'out-stock' ;			
}
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart');
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
add_action('woocommerce_after_shop_loop_item', 'louris_quickview', 18 );
add_action('woocommerce_after_shop_loop_item', 'louris_woocommerce_template_loop_add_to_cart', 15 );
remove_action('woocommerce_after_shop_loop_item', 'louris_add_loop_wishlist_link', 20 );
?>
<div class="products-entry content-product4 clearfix product-wapper">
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
		<div class="product-button<?php echo esc_attr( $show_tooltip ? ' tooltip' : '' ); ?>">
			<?php do_action('woocommerce_after_shop_loop_item'); ?>
		</div>
		<?php if($stock == "out-stock"): ?>
			<div class="product-stock">    
				<span class="stock"><?php echo esc_html__( 'Sold Out', 'louris' ); ?></span>
			</div>
		<?php elseif($stock == "pre-order"): ?>
			<div class="product-stock pre-order">    
				<span class="stock"><?php echo esc_html__( 'Pre Order', 'louris' ); ?></span>
			</div>
		<?php endif; ?>
		<div class="product-button-mobile">
			<?php if(isset($louris_settings['product-wishlist']) && $louris_settings['product-wishlist'] && class_exists( 'WPCleverWoosw' ) ){
				louris_add_loop_wishlist_link();;
			} ?>
			<?php louris_quickview(); ?>
		</div>
	</div>
	<div class="products-content">
		<div class="contents">
			<?php if(isset($louris_settings['product-wishlist']) && $louris_settings['product-wishlist'] && class_exists('WPCleverWoosw')): ?>
				<div class="wishlish-product<?php echo esc_attr( $show_tooltip ? ' tooltip' : '' ); ?>">
					<?php louris_add_loop_wishlist_link(); ?>
				</div>
			<?php endif; ?>
			<?php woocommerce_template_loop_rating(); ?>
			<?php louris_woocommerce_template_loop_category(); ?>
			<h3 class="product-title"><a href="<?php echo esc_attr($product->get_permalink()); ?>"><?php echo esc_html($product->get_name()); ?></a></h3>
			<?php do_action( 'woocommerce_after_shop_loop_item_title' ); ?>
		</div>
	</div>
</div>