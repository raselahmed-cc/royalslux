<?php
/**
 * Header Builder
 * Button Component CSS Output
 */

/**
 * Default State
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_button_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-button',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-button',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-button'
    ]),
    'display',
    ''
);

// Background Color
$css .= Louris_Custom_CSS::get_background_color_css( 
    'bwp_button_background_color', 
    '#212121', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-button .button',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-button .button'
    ]),
    true
);

// Text Color
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_button_color', 
    '#ffffff', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-button .button',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-button .button'
    ]),
    true
);

// Border Color
$css .= Louris_Custom_CSS::get_border_color_css( 
    'bwp_button_border_color', 
    '#212121', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-button .button',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-button .button'
    ]),
    true
);

/**
 * Hover State
 */

// Background Color
$css .= Louris_Custom_CSS::get_background_color_css( 
    'bwp_button_background_color_hover', 
    '#757575', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-button .button:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-button .button:hover'
    ]),
    true
);

// Text Color
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_button_color_hover', 
    '#ffffff', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-button .button:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-button .button:hover'
    ]),
    true
);

// Border Color
$css .= Louris_Custom_CSS::get_border_color_css( 
    'bwp_button_border_color_hover', 
    '#757575', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-button .button:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-button .button:hover'
    ]),
    true
);

/**
 * Sticky Header Active State
 */
if( louris_sticky_header_enabled() ) {

    /**
     * Default State
     */

    // Background Color
    $css .= Louris_Custom_CSS::get_background_color_css( 'bwp_button_sticky_background_color', '#212121', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-button .button', true );

    // Text Color
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_button_sticky_color', '#FFF', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-button .button', true );

    // Border Color
    $css .= Louris_Custom_CSS::get_border_color_css( 'bwp_button_sticky_border_color', '#212121', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-button .button', true );

    /**
     * Hover State
     */

    // Background Color
    $css .= Louris_Custom_CSS::get_background_color_css( 'bwp_button_sticky_background_color_hover', '#757575', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-button .button:hover', true );

    // Text Color
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_button_sticky_color_hover', '#757575', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-button .button:hover', true );

    // Border Color
    $css .= Louris_Custom_CSS::get_border_color_css( 'bwp_button_sticky_border_color_hover', '#757575', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-button .button:hover', true );

}

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_button_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ),
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-button',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-button'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_button_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-button',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-button'
    ]),
    'margin',
    true
);