<?php
/**
 * Header Builder
 * Search Icon Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Font Size
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_search_icon_size', 
    array( 'desktop' => 19, 'tablet' => 19, 'mobile' => 19 ),
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon .search-box .bwp-svg-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon .search-box .bwp-svg-icon'
    ]),
    'font-size',
    'px' 
);

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_search_icon_visibility', 
    'visible',
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-search-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon'
    ]),
    'display',
    ''
);

// Icon Color
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_search_icon_color', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon .search-box .search-toggle svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon .search-box .search-toggle svg path'
    ])
);

// Icon Color Hover
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_search_icon_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon .search-box .search-toggle:hover svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon .search-box .search-toggle:hover svg path'
    ])
);

if( louris_sticky_header_enabled() ) {
    // Sticky Header - Icon Color
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_search_icon_sticky_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-search-icon .search-box .search-toggle svg path' );

    // Sticky Header - Icon Color Hover
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_search_icon_sticky_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-search-icon .search-box .search-toggle:hover svg path' );
}

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_search_icon_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-search-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-search-icon'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_search_icon_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-search-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-search-icon'
    ]),
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound