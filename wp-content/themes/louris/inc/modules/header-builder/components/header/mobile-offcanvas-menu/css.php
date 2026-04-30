<?php
/**
 * Header Builder
 * Mobile Offcanvas Menu Component CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'mobile_offcanvas_menu_visibility', 
    'visible', 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-mobile_offcanvas_menu, .bwp-mobile_offcanvas .bwp-builder-item.bwp-component-mobile_offcanvas_menu', 
    'display',
    ''
);

// Link Separator Color and Size.
$mobile_menu_link_separator 	= get_theme_mod( 'mobile_menu_link_separator', 0 );
if ( $mobile_menu_link_separator ) {
    $link_separator_color 			= get_theme_mod( 'link_separator_color', '#eeeeee' );
    $mobile_header_separator_width	= get_theme_mod( 'mobile_header_separator_width', 1 );

    $css .= ".bwp-offcanvas-menu .bwp-dropdown ul li { padding-top: 5px; border-bottom: " . intval( $mobile_header_separator_width ) . "px solid " . esc_attr( $link_separator_color ) . ";}";
}

// Text Color
$css .= Louris_Custom_CSS::get_color_css( 'mobile_offcanvas_menu_color', '', '.bwp-header.bwp-mobile_offcanvas .main-navigation a' );
$css .= Louris_Custom_CSS::get_fill_css( 'mobile_offcanvas_menu_color', '', '.bwp-header.bwp-mobile_offcanvas .main-navigation .dropdown-symbol' );

// Text Color Hover
$css .= Louris_Custom_CSS::get_color_css( 'mobile_offcanvas_menu_color_hover', '', '.bwp-header.bwp-mobile_offcanvas .main-navigation a:hover' );
$css .= Louris_Custom_CSS::get_fill_css( 'mobile_offcanvas_menu_color_hover', '', '.bwp-header.bwp-mobile_offcanvas .main-navigation ul li:hover .dropdown-symbol' );

// Submenu Text Color
$css .= Louris_Custom_CSS::get_color_css( 'mobile_offcanvas_menu_submenu_color', '', '.bwp-header.bwp-mobile_offcanvas .main-navigation .sub-menu a' );
$css .= Louris_Custom_CSS::get_fill_css( 'mobile_offcanvas_menu_submenu_color', '', '.bwp-header.bwp-mobile_offcanvas .main-navigation .sub-menu li .dropdown-symbol' );

// Submenu Text Color Hover
$css .= Louris_Custom_CSS::get_color_css( 'mobile_offcanvas_menu_submenu_color_hover', '', '.bwp-header.bwp-mobile_offcanvas .main-navigation .sub-menu a:hover' );
$css .= Louris_Custom_CSS::get_fill_css( 'mobile_offcanvas_menu_submenu_color_hover', '', '.bwp-header.bwp-mobile_offcanvas .main-navigation .sub-menu li:hover .dropdown-symbol' );

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'mobile_offcanvas_menu_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    '.bwp-component-mobile_offcanvas_menu', 
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'mobile_offcanvas_menu_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    '.bwp-component-mobile_offcanvas_menu', 
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound