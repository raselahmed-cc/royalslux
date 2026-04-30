<?php
/**
 * Header Builder
 * Cart Component CSS Output
 */
 // @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Font Size
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_cart_icon_size', 
    array( 'desktop' => 20, 'tablet' => 20, 'mobile' => 20 ),
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .cart-icon .bwp-svg-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-itembwp-component-cart-icon .cart-icon .bwp-svg-icon'
    ]),
    'font-size',
    'px' 
);

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'bwp_cart_icon_visibility', 
    'visible',
    implode(', ', [
        '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-cart-icon',
        '.bwp-mobile_offcanvas .bwp-builder-item.bwp-component-cart-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon'
    ]),
    'display',
    ''
);

// Icon Color
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_cart_icon_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .mini-cart > a svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon .mini-cart > a svg path'
    ])
);

// Icon Color Hover
$css .= Louris_Custom_CSS::get_fill_css( 
    'bwp_cart_icon_color_hover', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .mini-cart > a:hover svg path',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon .mini-cart > a:hover svg path'
    ])
);

// Icon Color Count
$css .= Louris_Custom_CSS::get_color_css( 
    'bwp_cart_icon_count_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .mini-cart .cart-icon .icons-cart .cart-count',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon .mini-cart .cart-icon .icons-cart .cart-count'
    ])
);

// Icon Background Color Count
$css .= Louris_Custom_CSS::get_background_color_css( 
    'bwp_cart_icon_count_background_color', 
    '', 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .mini-cart .cart-icon .icons-cart .cart-count',
        '.bwp-header.bwp-mobile_toolbar .bwp-builder-item.bwp-component-cart-icon .mini-cart .cart-icon .icons-cart .cart-count'
    ])
);

if( louris_sticky_header_enabled() ) {
    // Sticky Header - Icon Color
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_cart_icon_sticky_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .mini-cart > a svg path' );

    // Sticky Header - Icon Color Hover
    $css .= Louris_Custom_CSS::get_fill_css( 'bwp_cart_icon_sticky_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .mini-cart > a:hover svg path' );

    // Sticky Header - Icon Color Count
    $css .= Louris_Custom_CSS::get_color_css( 'bwp_cart_icon_sticky_count_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .mini-cart .cart-icon .icons-cart .cart-count' );

    // Sticky Header - Icon Background Color Count
    $css .= Louris_Custom_CSS::get_background_color_css( 'bwp_cart_icon_sticky_count_background_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-cart-icon .mini-cart .cart-icon .icons-cart .cart-count' );
}

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_cart_icon_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-cart-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-cart-icon'
    ]),
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_cart_icon_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    implode(', ', [
        '.bwp-header.'.$header_layout.' .bwp-component-cart-icon',
        '.bwp-header.bwp-mobile_toolbar .bwp-component-cart-icon'
    ]),
    'margin',
    true
);