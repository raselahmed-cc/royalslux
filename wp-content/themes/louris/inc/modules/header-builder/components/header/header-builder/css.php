<?php
/**
 * Header Builder
 * Header Builder CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

// Contained width
$contained_width = absint( get_theme_mod( 'contained_width', 1890 ) );
$css .= " .bwp-header.{$header_layout} .container{max-width: {$contained_width}px;} ";

// Mobile breakpoint.
$mobile_breakpoint = absint( get_theme_mod( 'mobile_breakpoint', 1199 ) );
$min_width         = $mobile_breakpoint + 1;

// Some of the CSS below is already present in the .CSS files. However we have to duplicate it here 
// because the breakpoint in those static CSS files are not dynamic.
$css .= "
    @media (max-width: {$mobile_breakpoint}px) {
        .bwp-header.bwp-mobile,
        .bwp-offcanvas-menu {
            display: block;
        }
        .bwp-mobile_toolbar{
            display: block;
        }
        .bwp-header.bwp-desktop {
            display: none;
        }
        .bwp-offcanvas-menu .bwp-dropdown .bwp-dropdown-ul .bwp-dropdown-ul {
            -webkit-transform: none;
            transform: none;
            opacity: 1;
        }

        .bwp-mega-menu-column {
            margin-left: -10px;
        }
        .bwp-mega-menu-column > .bwp-dropdown-link,
        .bwp-mega-menu-column > span {
            display: none !important;
        }
        .bwp-mega-menu-column > .sub-menu.bwp-dropdown-ul{
            display: block !important;
        }
        .is-mega-menu:not(.is-mega-menu-vertical) .bwp-mega-menu-column .is-mega-menu-heading {
            display: none !important;
        }
    }

    @media (min-width: {$min_width}px) {
        .bwp-header.bwp-mobile {
            display: none;
        }
        .bwp-mobile_toolbar{
            display: none;
        }
        .bwp-header.bwp-desktop {
            display: block;
        }
        .bwp-header .bwp-dropdown > .bwp-dropdown-ul,
        .bwp-header .bwp-dropdown > div > .bwp-dropdown-ul {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
        }
    }
";

// Padding
$css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
    'louris_section_hb_wrapper__header_builder_padding', 
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    '.bwp-header.bwp-desktop, .bwp-header.bwp-mobile', 
    'padding'
);

// Background Image
$hb_background_image = get_theme_mod( 'louris_section_hb_wrapper__header_builder_background_image', '' );
if( $hb_background_image ) {
    $image_url           = wp_get_attachment_image_url( $hb_background_image, 'full' );

    $css .= '.bwp-header.bwp-desktop.'.$header_layout.', .bwp-header.bwp-mobile_toolbar, .bwp-header.bwp-mobile.'.$header_layout.'  { background-image: url(' . esc_url( $image_url ) . '); }';
    $css .= Louris_Custom_CSS::get_css( 
        'louris_section_hb_wrapper__header_builder_background_size', 
        'cover', 
        '.bwp-header.bwp-desktop.'.$header_layout.', .bwp-header.bwp-mobile_toolbar, .bwp-header.bwp-mobile.'.$header_layout.'', 
        'background-size', 
        '' 
    );
    $css .= Louris_Custom_CSS::get_css( 
        'louris_section_hb_wrapper__header_builder_background_position', 
        'center', 
        '.bwp-header.bwp-desktop.'.$header_layout.', .bwp-header.bwp-mobile_toolbar, .bwp-header.bwp-mobile.'.$header_layout.'', 
        'background-position', 
        '' 
    );
    $css .= Louris_Custom_CSS::get_css( 
        'louris_section_hb_wrapper__header_builder_background_repeat', 
        'no-repeat', 
        '.bwp-header.bwp-desktop.'.$header_layout.', .bwp-header.bwp-mobile_toolbar, .bwp-header.bwp-mobile.'.$header_layout.'', 
        'background-repeat', 
        '' 
    );
}

// Background Color
$css .= Louris_Custom_CSS::get_background_color_css( 'louris_section_hb_wrapper__header_builder_background_color', '', '.bwp-header.bwp-desktop.'.$header_layout.', .bwp-header.bwp-mobile_toolbar, .bwp-header.bwp-mobile.'.$header_layout.'' );
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound