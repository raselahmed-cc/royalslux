<?php
/**
 * Header Builder
 * Search Icon Text Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Font Size Icon
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_search_icon_text_size', 
    array( 'desktop' => 16, 'tablet' => 16, 'mobile' => 16 ), 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .bwp-svg-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .bwp-svg-icon'
    ]),
    'font-size',
    'px' 
);

// Typography
$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_search_text_size', 
    array( 'desktop' => 15, 'tablet' => 15, 'mobile' => 15 ), 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text'
    ]),
    'font-size',
    'px'
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_search_text_line_height', 
    array( 'desktop' => 25, 'tablet' => 25, 'mobile' => 25 ), 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text'
    ]),
    'line-height',
    'px' 
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_search_text_letter_spacing', 
    array( 'desktop' => 0, 'tablet' => 0, 'mobile' => 0 ), 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text'
    ]),
    'letter-spacing',
    'px' 
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_search_text_font_weight',
    '400',
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text'
    ]),
    'font-weight'
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_search_text_text_transform',
    'none',
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text'
    ]),
    'text-transform'
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_search_text_font_style',
    'normal',
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .with-text'
    ]),
    'font-style'
);

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_search_icon_text_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-search-icon-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text'
    ]),
    'display',
    ''
);


// Icon Color
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_search_icon_text_color', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle'
    ])
);
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_search_icon_text_color', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle svg path'
    ])
);

// Icon Color Hover
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_search_icon_text_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle:hover'
    ])
);
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_search_icon_text_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle:hover svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle:hover svg path'
    ])
);

if( louris_sticky_header_enabled() ) {
    // Sticky Header - Icon Color
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_search_icon_text_sticky_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle' );
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_search_icon_text_sticky_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle svg path' );

    // Sticky Header - Icon Color Hover
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_search_icon_text_sticky_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle:hover' );
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_search_icon_text_sticky_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-search-icon-text .search-box .search-toggle:hover svg path' );
}

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_search_icon_text_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-search-icon-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-search-icon-text'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_search_icon_text_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-search-icon-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-search-icon-text'
    ]),
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound