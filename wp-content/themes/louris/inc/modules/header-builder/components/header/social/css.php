<?php
/**
 * Header Builder
 * Social Icons Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_social_visibility', 
    'visible',
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-social',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-social',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-social'
    ]),
    'display',
    ''
);

// Icon Color
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_social_color', 
    '#00000', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-social .social-link li > a svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-social .social-link li > a svg path'
    ])
);

// Icon Color Hover
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_social_color_hover', 
    '#ffffff', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-social .social-link li > a:hover svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-social .social-link li > a:hover svg path'
    ])
);

// Icon Border Color
$css .= Louris_Custom_CSS::get_border_color_css( 
    'bwp_social_border_color', 
    '#000000', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-social .social-link li > a',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-social .social-link li > a'
    ])
);

// Icon Border Color Hover
$css .= Louris_Custom_CSS::get_border_color_css( 
    'bwp_social_border_color_hover', 
    '#000000', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-social .social-link li > a:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-social .social-link li > a:hover'
    ])
);

// Icon Background Color
$css .= Louris_Custom_CSS::get_background_color_css( 
    'bwp_social_background_color', 
    '#000000', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-social .social-link li > a',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-social .social-link li > a'
    ])
);

// Icon Background Color Hover
$css .= Louris_Custom_CSS::get_background_color_css( 
    'bwp_social_background_color_hover', 
    '#000000', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-social .social-link li > a:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-social .social-link li > a:hover'
    ])
);

if( louris_sticky_header_enabled() ) {
    // Sticky Header - Icon Color
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_social_sticky_color', '#000000', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-social .social-link li > a svg path' );
    
    // Sticky Header - Icon Color Hover
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_social_sticky_color_hover', '#ffffff', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-social .social-link li > a:hover svg path' );

    // Sticky Header - Icon Border Color
    $css .= Louris_Custom_CSS::get_border_color_css( 'bwp_social_sticky_border_color', '#000000', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-social .social-link li > a' );

    // Sticky Header - Icon Border Color Hover
    $css .= Louris_Custom_CSS::get_border_color_css( 'bwp_social_sticky_border_color_hover', '#000000', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-social .social-link li > a:hover' );

    // Sticky Header - Icon Background Color
    $css .= Louris_Custom_CSS::get_background_color_css( 'bwp_social_sticky_background_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-social .social-link li > a' );

    // Sticky Header - Icon Background Color Hover
    $css .= Louris_Custom_CSS::get_background_color_css( 'bwp_social_sticky_background_color_hover', '#000000', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-social .social-link li > a:hover' );
}

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_social_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-social',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-social'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_social_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-social',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-social'
    ]),
    'margin',
    true
);

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound