<?php
/**
 * Header Builder
 * Cart Component
 */ 
$cart_style = get_theme_mod('bwp_cart_icon_style','light');
$cart_layout = isset($_GET['cart_layout']) ? sanitize_text_field($_GET['cart_layout']) : get_theme_mod('bwp_cart_icon_layout', 'popup');
if (!in_array($cart_layout, ['dropdown', 'popup'])) {
    $cart_layout = 'popup';
}
?>

<div class="bwp-builder-item bwp-component-cart-icon" data-component-id="cart_icon">
    <?php $this->customizer_edit_button(); ?>
    <?php if(class_exists( 'WooCommerce' )){ ?>
        <div class="remove-cart-shadow"></div>
        <div class="louris-topcart <?php echo esc_attr($cart_layout); ?> <?php echo esc_attr($cart_style); ?>">
            <?php get_template_part( '/inc/modules/header-builder/components/header/cart-icon/minicart-ajax' ); ?>
        </div>
    <?php } ?>
</div>