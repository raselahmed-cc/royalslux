<?php
/**
 * Single Product Price
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/price.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme louriser) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

global $post, $woocommerce, $product;
$louris_settings = louris_global_settings();

?>
<div class="discount-price">
	<div class="price-single">
		<div class="<?php echo esc_attr( apply_filters( 'woocommerce_product_price_class', 'price' ) ); ?>"><?php echo wp_kses($product->get_price_html(),'social'); ?></div>
	</div>
	<?php 
	$product_sale_label = isset($louris_settings['product-sale-label']) && !empty($louris_settings['product-sale-label']) ? $louris_settings['product-sale-label'] : '';
	$product_sale = louris_get_config('product-sale', true);
	$product_sale_discount = louris_get_product_discount();
	if ($product_sale) : ?>
		<div class="discount">
			<?php if ($product->is_on_sale() && $product_sale && !empty($product_sale_discount)) : ?>
				<?php if (!empty($product_sale_label)) : ?>
					<?php echo apply_filters('woocommerce_sale_flash', '<div class="onsale">' . esc_html($product_sale_discount) . ' ' . esc_html($product_sale_label) . '</div>', $post, $product); ?>
				<?php else : ?>
					<?php echo apply_filters('woocommerce_sale_flash', '<div class="onsale">' . esc_html($product_sale_discount) . '</div>', $post, $product); ?>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>

