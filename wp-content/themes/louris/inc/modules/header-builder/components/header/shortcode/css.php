<?php
/**
 * Header Builder
 * Shortcode Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_shortcode_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-shortcode',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-shortcode',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-shortcode'
    ]),
    'display',
    ''
);

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_shortcode_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ),  
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-shortcode',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-shortcode'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_shortcode_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-shortcode',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-shortcode'
    ]),
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound