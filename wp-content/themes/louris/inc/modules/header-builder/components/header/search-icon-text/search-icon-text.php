<?php
/**
 * Header Builder
 * Search Icon Text Component
 */
$search_icon_text_svg = get_theme_mod( 'louris_search_icon_text_change', '' );
$search_text = get_theme_mod( 'bwp_search_text', esc_html__( 'Search', 'louris' ) );
?>
<div class="bwp-builder-item bwp-component-search-icon-text" data-component-id="search_icon_text">
    <?php $this->customizer_edit_button();?>
    <div class="search-box search-dropdown header-search-icon">
        <div class="search-toggle text-icon-flex">
            <span class="bwp-svg-icon">
                <?php 
                    if ( ! empty( $search_icon_text_svg ) ) {
                        echo file_get_contents( esc_url( $search_icon_text_svg ) );
                    } else {
                        louris_get_svg_icon( 'icon-search', true );
                    }
                ?>
            </span>
            <span class="with-text">
                <?php echo esc_html( $search_text ); ?>
            </span>
        </div>
    </div>
</div>
