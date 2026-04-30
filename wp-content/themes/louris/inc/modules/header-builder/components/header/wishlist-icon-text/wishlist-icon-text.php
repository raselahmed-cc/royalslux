<?php
/**
 * Header Builder
 * Wishlist Icon Text Component
 */

$wishlist_text = get_theme_mod( 'bwp_wishlist_text', esc_html__( 'Wishlist', 'louris' ) );
$wishlist_icon_text_svg = get_theme_mod( 'louris_wishlist_icon_text_change', '' );
$enable_whishlist_icon_text_count = get_theme_mod( 'enable_whishlist_icon_text_count', 1 );
?>
<div class="bwp-builder-item bwp-component-wishlist-icon-text" data-component-id="wishlist_icon_text">
    <?php $this->customizer_edit_button(); ?>
    <?php if(class_exists( 'WPCleverWoosw' )){ ?>
        <div class="wishlist-box">
            <a class="text-icon-flex" href="<?php echo WPcleverWoosw::get_url(); ?>">
                <span class="bwp-svg-icon">
                    <?php 
                        if ( ! empty( $wishlist_icon_svg ) ) {
                            echo file_get_contents( esc_url( $wishlist_icon_svg ) );
                        } else {
                            louris_get_svg_icon( 'icon-wishlist', true );
                        }
                        if ( $enable_whishlist_icon_text_count ) {
                            ?>
                            <span class="count-wishlist"><?php echo WPcleverWoosw::get_count(); ?></span>
                            <?php
                        }
                    ?>
                </span>
                <span class="with-text">
                    <?php echo esc_html( $wishlist_text ); ?>
                </span>
            </a>
        </div>
    <?php } ?>
</div>