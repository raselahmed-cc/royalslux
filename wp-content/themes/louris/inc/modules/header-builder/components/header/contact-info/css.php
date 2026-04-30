<?php
/**
 * Header Builder
 * Contact Info Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Typography
$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_contact_info_size', 
    array( 'desktop' => 15, 'tablet' => 15, 'mobile' => 15 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-contact_info .header-contact a',
    'font-size',
    'px' 
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_contact_info_line_height', 
    array( 'desktop' => 25, 'tablet' => 25, 'mobile' => 25 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-contact_info .header-contact a',
    'line-height',
    'px' 
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_contact_info_letter_spacing', 
    array( 'desktop' => 0, 'tablet' => 0, 'mobile' => 0 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-contact_info .header-contact a',
    'letter-spacing',
    'px' 
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_contact_info_font_weight',
    '400',
    '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-contact_info .header-contact a',
    'font-weight'
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_contact_info_text_transform',
    'none',
    '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-contact_info .header-contact a',
    'text-transform'
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_contact_info_font_style',
    'normal',
    '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-contact_info .header-contact a',
    'font-style'
);

/**
 * Colors Default State
 */

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_contact_info_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-contact_info',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-contact_info',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-contact_info'
    ]),
    'display',
    ''
);

// Icons Color
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_contact_info_icon_color', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-contact_info .header-contact > a svg',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-contact_info .header-contact > a svg'
    ])
);

// Icons Color Hover
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_contact_info_icon_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-contact_info .header-contact > a:hover svg',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-contact_info .header-contact > a:hover svg'
    ])
);

// Text Color
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_contact_info_text_color', 
    '#000000', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-contact_info .header-contact > a',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-contact_info .header-contact > a'
    ])
);

// Text Color Hover
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_contact_info_text_color_hover', 
    '#000000', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-component-contact_info .header-contact > a:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-contact_info .header-contact > a:hover'
    ])
);

// Sticky Header Active
if( louris_sticky_header_enabled() ) {

    // Icons Color
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_contact_info_icon_sticky_color', '#212121', '.sticky-header-active .bwp-header.'.$header_layout.'  .bwp-component-contact_info .header-contact > a svg' );

    // Icons Color Hover
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_contact_info_icon_sticky_color_hover', '#757575', '.sticky-header-active .bwp-header.'.$header_layout.'  .bwp-component-contact_info .header-contact > a:hover svg' );

    // Text Color
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_contact_info_text_sticky_color', '#212121', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-contact_info .header-contact > a' );

    // Text Color Hover
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_contact_info_text_sticky_color_hover', '#757575', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-contact_info .header-contact > a:hover' );

}

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_contact_info_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-contact_info',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-contact_info'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_contact_info_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-contact_info',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-contact_info'
    ]),
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound