<?php
/**
 * Header Builder
 * Wishlist Icon Component
 */
$wishlist_icon_svg = get_theme_mod( 'louris_wishlist_icon_change', '' );
$enable_whishlist_icon_count = get_theme_mod( 'enable_whishlist_icon_count', 1 );
?>
<div class="bwp-builder-item bwp-component-wishlist-icon" data-component-id="wishlist_icon">
    <?php $this->customizer_edit_button(); ?>
    <?php if(class_exists( 'WPCleverWoosw' )){ ?>
        <div class="wishlist-box">
            <a href="<?php echo WPcleverWoosw::get_url(); ?>">
                <span class="bwp-svg-icon">
                    <?php 
                        if ( ! empty( $wishlist_icon_svg ) ) {
                            echo file_get_contents( esc_url( $wishlist_icon_svg ) );
                        } else {
                            louris_get_svg_icon( 'icon-wishlist', true );
                        }
                        if ( $enable_whishlist_icon_count ) {
                            ?>
                            <span class="count-wishlist"><?php echo WPcleverWoosw::get_count(); ?></span>
                            <?php
                        }
                    ?>
                </span>
            </a>
        </div>
    <?php } ?>
</div>