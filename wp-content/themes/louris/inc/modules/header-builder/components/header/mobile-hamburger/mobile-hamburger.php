<?php
/**
 * Header Builder
 * Mobile Hamburger Component
 */
$mobile_hamburger_icon_svg = get_theme_mod( 'bwp_mobile_hamburger_change_icon', '' );
?>
<div class="bwp-builder-item bwp-component-mobile_hamburger" data-component-id="mobile_hamburger">
    <?php $this->customizer_edit_button(); ?>
    <a href="#" class="menu-toggle" title="<?php echo esc_attr__( 'Open mobile offcanvas menu', 'louris' ); ?>">
        <span class="bwp-svg-icon">
            <?php 
                if ( ! empty( $mobile_hamburger_icon_svg ) ) {
                    echo file_get_contents( esc_url( $mobile_hamburger_icon_svg ) );
                } else {
                    louris_get_svg_icon( 'icon-menu', true );
                }
            ?>
        </span>
    </a>
</div>