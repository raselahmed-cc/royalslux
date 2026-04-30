<?php
/**
 * Header Builder
 * Primary Menu CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout  = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Typography
$css .= Louris_Custom_CSS::get_responsive_css(
    'louris_menu_size', 
    array( 'desktop' => 14, 'tablet' => 14, 'mobile' => 14 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-menu .bwp-navigation ul.menu > li.level-0 > a',
    'font-size',
    'px' 
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'louris_menu_line_height', 
    array( 'desktop' => 17, 'tablet' => 17, 'mobile' => 17 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-menu .bwp-navigation ul.menu > li.level-0 > a',
    'line-height',
    'px' 
);

$css .= Louris_Custom_CSS::get_responsive_css(
    'louris_menu_letter_spacing', 
    array( 'desktop' => 0, 'tablet' => 0, 'mobile' => 0 ), 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-menu .bwp-navigation ul.menu > li.level-0 > a',
    'letter-spacing',
    'px' 
);

$css .= Louris_Custom_CSS::get_select_css(
    'louris_menu_font_weight',
    '500',
    '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-menu .bwp-navigation ul.menu > li.level-0 > a',
    'font-weight'
);

$css .= Louris_Custom_CSS::get_select_css(
    'louris_menu_text_transform',
    'none',
    '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-menu .bwp-navigation ul.menu > li.level-0 > a',
    'text-transform'
);

$css .= Louris_Custom_CSS::get_select_css(
    'louris_menu_font_style',
    'normal',
    '.bwp-header.' . $header_layout . ' .bwp-builder-item.bwp-component-menu .bwp-navigation ul.menu > li.level-0 > a',
    'font-style'
);

// Visibility
$css .= Louris_Custom_CSS::get_responsive_css( 
    'louris_section_hb_component__menu_visibility', 
    'visible', 
    '.bwp-header.'.$header_layout.' .bwp-builder-item.bwp-component-menu', 
    'display',
    ''
);

// Text Color
$css .= Louris_Custom_CSS::get_color_css( 'main_header_color', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > a' );
$css .= Louris_Custom_CSS::get_color_css( 'main_header_color', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 .dropdown-symbol i' );
$css .= Louris_Custom_CSS::get_background_color_css( 'main_header_color', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > a > span:before' );

// Text Color Hover
$css .= Louris_Custom_CSS::get_color_css( 'main_header_color_hover', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0:hover > a' );
$css .= Louris_Custom_CSS::get_color_css( 'main_header_color_hover', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0:hover .dropdown-symbol i' );
$css .= Louris_Custom_CSS::get_background_color_css( 'main_header_color_hover', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0:hover > a > span:before' );

// Submenu Background
$css .= Louris_Custom_CSS::get_background_color_css( 'main_header_submenu_background', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li .sub-menu, .bwp-header.'.$header_layout.' .main-navigation .sub-menu li' );

// Submenu Text Color
$css .= Louris_Custom_CSS::get_color_css( 'main_header_submenu_color', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > ul.sub-menu li a' );
$css .= Louris_Custom_CSS::get_color_css( 'main_header_submenu_color', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > ul.sub-menu li .dropdown-symbol i' );

// Submenu Text Color Hover
$css .= Louris_Custom_CSS::get_color_css( 'main_header_submenu_color_hover', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > ul.sub-menu li:hover a' );
$css .= Louris_Custom_CSS::get_color_css( 'main_header_submenu_color_hover', '', '.bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > ul.sub-menu li:hover .dropdown-symbol i' );

// Sticky Header - Text Color
$css .= Louris_Custom_CSS::get_color_css( 'main_header_sticky_active_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > a' );
$css .= Louris_Custom_CSS::get_color_css( 'main_header_sticky_active_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 .dropdown-symbol i' );

// Sticky Header - Text Color Hover
$css .= Louris_Custom_CSS::get_color_css( 'main_header_sticky_active_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0:hover > a' );
$css .= Louris_Custom_CSS::get_color_css( 'main_header_sticky_active_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0:hover .dropdown-symbol i' );

// Sticky Header - Submenu Background
$css .= Louris_Custom_CSS::get_background_color_css( 'main_header_sticky_active_submenu_background_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li .sub-menu, .sticky-header-active .bwp-header.'.$header_layout.' .main-navigation .sub-menu li' );

// Sticky Header - Submenu Text Color
$css .= Louris_Custom_CSS::get_color_css( 'main_header_sticky_active_submenu_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > ul.sub-menu li a' );
$css .= Louris_Custom_CSS::get_color_css( 'main_header_sticky_active_submenu_color', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > ul.sub-menu li .dropdown-symbol i' );

// Sticky Header - Submenu Text Color Hover
$css .= Louris_Custom_CSS::get_color_css( 'main_header_sticky_active_submenu_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > ul.sub-menu li:hover a' );
$css .= Louris_Custom_CSS::get_color_css( 'main_header_sticky_active_submenu_color_hover', '', '.sticky-header-active .bwp-header.'.$header_layout.' .main-navigation ul.menu > li.level-0 > ul.sub-menu li:hover .dropdown-symbol i' );

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'louris_section_hb_component__menu_padding',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    '.bwp-header.'.$header_layout.' .bwp-component-menu', 
    'padding'
);

// Margin
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'louris_section_hb_component__menu_margin',
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    '.bwp-header.'.$header_layout.' .bwp-component-menu', 
    'margin',
    true
);
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound