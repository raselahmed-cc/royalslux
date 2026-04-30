<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
global $product, $woocommerce_loop, $post;
$louris_settings = louris_global_settings();
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart');
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
remove_action('woocommerce_after_shop_loop_item', 'louris_quickview', 18 );
remove_action('woocommerce_after_shop_loop_item', 'louris_add_loop_wishlist_link', 20 );
remove_action('woocommerce_after_shop_loop_item', 'louris_add_loop_compare_link', 25 );
remove_action('woocommerce_after_shop_loop_item', 'louris_woocommerce_template_loop_add_to_cart', 15 );
remove_action('woocommerce_after_shop_loop_item_title', 'bwp_display_woocommerce_attribute', 20 );
remove_action('woocommerce_before_shop_loop_item_title', 'louris_add_countdownt_item', 15 );
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
?>
<div class="products-entry content-product6 clearfix product-wapper">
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
	</div>
	<div class="products-content">
		<?php woocommerce_template_loop_rating(); ?>
		<?php louris_woocommerce_template_loop_category(); ?>
		<h3 class="product-title"><a href="<?php echo esc_attr($product->get_permalink()); ?>"><?php echo esc_html($product->get_name()); ?></a></h3>
		<?php do_action( 'woocommerce_after_shop_loop_item_title' ); ?>
	</div>
</div>