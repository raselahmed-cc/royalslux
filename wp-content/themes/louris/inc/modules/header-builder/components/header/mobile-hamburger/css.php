<?php
/**
 * Header Builder
 * Mobile Hamburger Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Font Size
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_mobile_hamburger_size', 
    array( 'desktop' => 20, 'tablet' => 20, 'mobile' => 20 ),
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-mobile_hamburger .menu-toggle .bwp-svg-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-mobile_hamburger .menu-toggle .bwp-svg-icon'
    ]),
    'font-size',
    'px' 
);

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_mobile_hamburger_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-mobile_hamburger',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-mobile_hamburger',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-mobile_hamburger'
    ]),
    'display',
    ''
);

// Icon Color
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_mobile_hamburger_icon_color', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-mobile_hamburger .menu-toggle svg',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-mobile_hamburger .menu-toggle svg path'
    ])
);

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_mobile_hamburger_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ),
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-mobile_hamburger',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-mobile_hamburger'
    ]), 
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_mobile_hamburger_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-mobile_hamburger',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-mobile_hamburger'
    ]), 
    'margin',
    true
);

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound