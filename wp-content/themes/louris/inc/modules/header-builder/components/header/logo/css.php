<?php
/**
 * Header Builder
 * Rows CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Site Logo Size
$css .= Louris_Custom_CSS::get_responsive_css( 
    'site_logo_size', 
    array( 'desktop' => 120, 'tablet' => 100, 'mobile' => 100 ),
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-logo .wpbingoLogo img',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-logo .wpbingoLogo img'
    ]),
    'width',
    'px' 
);

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'louris_section_hb_component__logo_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-logo',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-logo',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-logo'
    ]),
    'display',
    ''
);

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'louris_section_hb_component__logo_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-logo',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-logo'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'louris_section_hb_component__logo_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-logo',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-logo'
    ]),
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound