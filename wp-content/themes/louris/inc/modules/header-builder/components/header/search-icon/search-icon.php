<?php
/**
 * Header Builder
 * Search Icon Component
 */
$search_icon_svg = get_theme_mod( 'louris_search_icon_change', '' );
?>
<div class="bwp-builder-item bwp-component-search-icon" data-component-id="search_icon">
    <?php $this->customizer_edit_button();?>
    <div class="search-box search-dropdown header-search-icon">
        <div class="search-toggle">
            <span class="bwp-svg-icon">
                <?php 
                    if ( ! empty( $search_icon_svg ) ) {
                        echo file_get_contents( esc_url( $search_icon_svg ) );
                    } else {
                        louris_get_svg_icon( 'icon-search', true );
                    }
                ?>
            </span>
        </div>
    </div>
</div>
