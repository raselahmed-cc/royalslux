<?php
/**
 * Header Builder
 * Wishlist Icon Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Font Size
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_wishlist_icon_size', 
    array( 'desktop' => 24, 'tablet' => 24, 'mobile' => 24 ), 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box .bwp-svg-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box .bwp-svg-icon'
    ]),
    'font-size',
    'px' 
);

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_wishlist_icon_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-wishlist-icon',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-wishlist-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-wishlist-icon'
    ]),
    'display',
    ''
);

// Icon Color
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_wishlist_icon_color', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box > a svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box > a svg path'
    ])
);

// Icon Color Hover
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_wishlist_icon_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box > a:hover svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box > a:hover svg path'
    ])
);

// Icon Color Count
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_wishlist_icon_count_color', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box .count-wishlist',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box .count-wishlist'
    ])
);

// Icon Background Color Count
$css .= Louris_Custom_CSS::get_background_color_css( 
    'bwp_wishlist_icon_count_background_color', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box .count-wishlist',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box .count-wishlist'
    ])
);

if( louris_sticky_header_enabled() ) {
    // Sticky Header - Icon Color
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_wishlist_icon_sticky_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box > a svg path' );

    // Sticky Header - Icon Color Hover
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_wishlist_icon_sticky_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box > a:hover svg path' );

    // Sticky Header - Icon Color Count
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_wishlist_icon_sticky_count_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box .count-wishlist' );

    // Sticky Header - Icon Background Color Count
    $css .= Louris_Custom_CSS::get_background_color_css( 'bwp_wishlist_icon_sticky_count_background_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-wishlist-icon .wishlist-box .count-wishlist' );
    }

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_wishlist_icon_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ),
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-wishlist-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-wishlist-icon'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_wishlist_icon_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-wishlist-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-wishlist-icon'
    ]), 
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound