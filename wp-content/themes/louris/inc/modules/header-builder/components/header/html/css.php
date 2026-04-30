<?php
/**
 * Header Builder
 * HTML Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Typography
$css .= Louris_Custom_CSS::get_responsive_css(
    'louris_html_size', 
    array( 'desktop' => 15, 'tablet' => 15, 'mobile' => 15 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-html .header-html',
    'font-size',
    'px' 
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'louris_html_line_height', 
    array( 'desktop' => 25, 'tablet' => 25, 'mobile' => 25 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-html .header-html',
    'line-height',
    'px' 
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'louris_html_letter_spacing', 
    array( 'desktop' => 0, 'tablet' => 0, 'mobile' => 0 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-html .header-html',
    'letter-spacing',
    'px' 
);

$css .= Louris_Custom_CSS::get_select_css(
	'louris_html_font_weight',
	'400',
	'.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-html .header-html',
	'font-weight'
);

$css .= Louris_Custom_CSS::get_select_css(
	'louris_html_text_transform',
	'none',
	'.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-html .header-html',
	'text-transform'
);

$css .= Louris_Custom_CSS::get_select_css(
	'louris_html_font_style',
	'normal',
	'.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-html .header-html',
	'font-style'
);

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'louris_section_hb_component__html_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-html',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-html',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-html'
    ]),
    'display',
    ''
);

/**
 * Colors Default State
 */

// Text Color
$css .= Louris_Custom_CSS::get_color_css( 
    'louris_section_hb_component__html_text_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-html',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-html'
    ])
);

// Links Color
$css .= Louris_Custom_CSS::get_color_css( 
    'louris_section_hb_component__html_link_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-html a',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-html a'
    ])
);

// Links Color Hover
$css .= Louris_Custom_CSS::get_color_css( 
    'louris_section_hb_component__html_link_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-html a:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-html a:hover'
    ])
);

if( louris_sticky_header_enabled() ) {
/** 
 * Colors Sticky Header State
 */

// Text Color
$css .= Louris_Custom_CSS::get_color_css( 'louris_section_hb_component__html_sticky_text_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-html' );

// Links Color
$css .= Louris_Custom_CSS::get_color_css( 'louris_section_hb_component__html_sticky_link_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-html a' );

// Links Color Hover
$css .= Louris_Custom_CSS::get_color_css( 'louris_section_hb_component__html_sticky_link_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-component-html a:hover' );

}
// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'louris_section_hb_component__html_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-html',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-html'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'louris_section_hb_component__html_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-html',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-html'
    ]),
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound