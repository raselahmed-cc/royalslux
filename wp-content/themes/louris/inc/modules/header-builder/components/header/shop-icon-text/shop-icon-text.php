<?php
/**
 * Header Builder
 * Shop Icon Text Component
 */
$shop_icon_text_svg = get_theme_mod( 'louris_shop_icon_text_change', '' );
$shop_text = get_theme_mod( 'bwp_shop_text', esc_html__( 'Shop', 'louris' ) );
?>
<div class="bwp-builder-item bwp-component-shop-icon-text" data-component-id="shop_icon_text">
    <?php $this->customizer_edit_button();?>
    <div class="shop-page">
        <a class="text-icon-flex" href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>">
            <span class="bwp-svg-icon">
                <?php 
                    if ( ! empty( $shop_icon_text_svg ) ) {
                        echo file_get_contents( esc_url( $shop_icon_text_svg ) );
                    } else {
                        louris_get_svg_icon( 'icon-shop', true );
                    }
                ?>
            </span>
            <span class="with-text">
                <?php echo esc_html( $shop_text ); ?>
            </span>
        </a>
    </div>
</div>
