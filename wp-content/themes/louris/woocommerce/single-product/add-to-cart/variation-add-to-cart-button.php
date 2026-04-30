<?php
/**
 * Single variation cart button
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 10.5.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $product;
$class_ajax_load 	= "";	 
	$show_ajax_load = louris_get_config('show-ajax-load',true);
	if($show_ajax_load){
		$class_ajax_load = "ajax-loading";
	}
?>
<div class="woocommerce-variation-add-to-cart variations_button">
	<?php if ( ! $product->is_sold_individually() ) : ?>
		<?php woocommerce_quantity_input( array( 'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( $_POST['quantity'] ) : 1 ) ); ?>
	<?php endif; ?>
	<button type="submit" class="single_add_to_cart_button button alt <?php echo esc_attr($class_ajax_load); ?>"><span><?php echo esc_html( $product->single_add_to_cart_text() ); ?></span></button>
	<input type="hidden" name="add-to-cart" value="<?php echo absint( $product->get_id() ); ?>" />
	<input type="hidden" name="product_id" value="<?php echo absint( $product->get_id() ); ?>" />
	<input type="hidden" name="variation_id" class="variation_id" value="0" />
</div>