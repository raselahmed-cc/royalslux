<?php
/**
 * Header Builder
 * Cart Text Component CSS Output
 */
 // @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Font Size Icon
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_cart_icon_text_size', 
    array( 'desktop' => 24, 'tablet' => 24, 'mobile' => 24 ),
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .bwp-svg-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .bwp-svg-icon'
    ]),
    'font-size',
    'px' 
);

// Typography
$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_cart_text_size', 
    array( 'desktop' => 15, 'tablet' => 15, 'mobile' => 15 ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text'
    ]),
    'font-size',
    'px'
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_cart_text_line_height', 
    array( 'desktop' => 25, 'tablet' => 25, 'mobile' => 25 ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text'
    ]),
    'line-height',
    'px' 
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'bwp_cart_text_letter_spacing', 
    array( 'desktop' => 0, 'tablet' => 0, 'mobile' => 0 ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text'
    ]),
    'letter-spacing',
    'px' 
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_cart_text_font_weight',
    '400',
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text'
    ]),
    'font-weight'
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_cart_text_text_transform',
    'none',
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text'
    ]),
    'text-transform'
);

$css .= Louris_Custom_CSS::get_select_css(
    'bwp_cart_text_font_style',
    'normal',
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .with-text'
    ]),
    'font-style'
);


// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_cart_icon_text_visibility', 
    'visible', 
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-cart-icon-text',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-cart-icon-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text'
    ]),
    'display',
    ''
);

// Icon Color
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_cart_icon_text_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a'
    ])
);
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_cart_icon_text_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a svg path'
    ])
);

// Icon Color Hover
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_cart_icon_text_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a:hover',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a:hover'
    ])
);
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_cart_icon_text_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a:hover svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a:hover svg path'
    ])
);

// Icon Color Count
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_cart_icon_text_count_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .icons-cart .cart-count',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .icons-cart .cart-count'
    ])
);

// Icon Background Color Count
$css .= Louris_Custom_CSS::get_background_color_css( 
    'bwp_cart_icon_text_count_background_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .icons-cart .cart-count',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .icons-cart .cart-count'
    ])
);

if( louris_sticky_header_enabled() ) {
    // Sticky Header - Icon Color
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_cart_icon_text_sticky_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a' );
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_cart_icon_text_sticky_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a svg path' );

    // Sticky Header - Icon Color Hover
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_cart_icon_text_sticky_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a:hover' );
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_cart_icon_text_sticky_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a:hover svg path' );

    // Sticky Header - Icon Color Count
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_cart_icon_text_sticky_count_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .icons-cart .cart-count' );

    // Sticky Header - Icon Background Color Count
    $css .= Louris_Custom_CSS::get_background_color_css( 'bwp_cart_icon_text_sticky_count_background_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon-text .mini-cart-text > a .icons-cart .cart-count' );
}

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_cart_icon_text_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-cart-icon-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-cart-icon-text'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_cart_icon_text_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-cart-icon-text',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-cart-icon-text'
    ]),
    'margin',
    true
);