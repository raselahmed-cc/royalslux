<?php 
if ( !class_exists('Woocommerce') ) { 
	return false;
}
global $woocommerce;
$cart_icon_svg = get_theme_mod( 'louris_cart_icon_change', '' );
$enable_cart_icon_count = get_theme_mod( 'enable_cart_icon_count', 1 );
?>
<div class="dropdown mini-cart top-cart" data-text_added="<?php echo esc_attr__("Product was added to cart successfully!","louris"); ?>">
	<a class="cart-icon" href="#" role="button">
		<div class="icons-cart">
			<span class="bwp-svg-icon">
				<?php 
					if ( ! empty( $cart_icon_svg ) ) {
						echo file_get_contents( esc_url( $cart_icon_svg ) );
					} else {
						louris_get_svg_icon( 'icon-cart', true );
					}
					if ( $enable_cart_icon_count ) {
						?>
						<span class="cart-count"><?php echo esc_html($woocommerce->cart->cart_contents_count); ?></span>
						<?php
					}
				?>
			</span>
		</div>
	</a>
	<div class="cart-popup"><?php woocommerce_mini_cart(); ?></div>
</div>