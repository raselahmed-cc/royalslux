<?php 
if ( !class_exists('Woocommerce') ) { 
	return false;
}
global $woocommerce;
$cart_text = get_theme_mod( 'bwp_cart_text', esc_html__( 'Your cart', 'louris' ) );
$cart_icon_text_svg = get_theme_mod( 'louris_cart_icon_text_change', '' );
$enable_cart_icon_text_count = get_theme_mod( 'enable_cart_icon_text_count', 1 );
?>
<div class="dropdown mini-cart-text top-cart" data-text_added="<?php echo esc_attr__("Product was added to cart successfully!","louris"); ?>">
	<a class="cart-icon" href="#" role="button">
		<div class="icons-cart text-icon-flex">
			<span class="bwp-svg-icon">
				<?php 
					if ( ! empty( $cart_icon_text_svg ) ) {
						echo file_get_contents( esc_url( $cart_icon_text_svg ) );
					} else {
						louris_get_svg_icon( 'icon-cart', true );
					}
					if ( $enable_cart_icon_text_count ) {
						?>
						<span class="cart-count"><?php echo esc_html($woocommerce->cart->cart_contents_count); ?></span>
						<?php
					}
				?>
			</span>
			<span class="with-text">
				<?php echo esc_html( $cart_text ); ?>
			</span>
		</div>
	</a>
	<div class="cart-popup"><?php woocommerce_mini_cart(); ?></div>
</div>