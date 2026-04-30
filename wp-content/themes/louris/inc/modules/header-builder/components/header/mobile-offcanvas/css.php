<?php
/**
 * Header Builder
 * Mobile Offcanvas CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
// Elements Spacing.
$el_spacing = get_theme_mod( 'mobile_menu_elements_spacing', 20 );
$css .= '.bwp-mobile_offcanvas .bwp-builder-item + .bwp-builder-item { margin-top: '. esc_attr( $el_spacing ) .'px; }';

// Close Icon Offset
$offset = get_theme_mod( 'bwp_mobile_offcanvas_close_offset', 25 );
$css .= '.bwp-mobile_offcanvas .mobile-menu-close { top: '. esc_attr( $offset ) .'px; right: '. esc_attr( $offset ) .'px; }';

// Background Color
$css .= Louris_Custom_CSS::get_background_color_css( 'offcanvas_menu_background', '#FFF', '.bwp-mobile_offcanvas' );

// Close Icon Background
$css .= Louris_Custom_CSS::get_background_color_css( 'bwp_mobile_offcanvas_close_background_color', 'rgba(255,255,255,0)', '.bwp-mobile_offcanvas .mobile-menu-close' );

// Close Icon Text Color
$css .= Louris_Custom_CSS::get_fill_css( 'bwp_mobile_offcanvas_close_text_color', '#000000', '.bwp-mobile_offcanvas .mobile-menu-close svg path' );

// Close Icon Text Color Hover
$css .= Louris_Custom_CSS::get_fill_css( 'bwp_mobile_offcanvas_close_text_color_hover', '#000000', '.bwp-mobile_offcanvas .mobile-menu-close:hover svg path' );

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_mobile_offcanvas_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    '.bwp-mobile_offcanvas', 
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'bwp_mobile_offcanvas_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    '.bwp-mobile_offcanvas', 
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound