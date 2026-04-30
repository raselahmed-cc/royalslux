<?php
/**
 * Header Builder
 * Rows CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');

$sticky_header_type = get_theme_mod( 'sticky_header_type', 'always' );
$sticky_row         = get_theme_mod( 'louris_section_hb_wrapper__header_builder_sticky_row', 'main-header-row' );

$rows = array( 'above_header_row', 'main_header_row', 'below_header_row', 'toolbar_header_row' );
foreach( $rows as $row ) {
    if($row == 'toolbar_header_row'){
        $header_layout = 'bwp-mobile_toolbar';
    }else{
        $header_layout = $header_layout;
    }
    // Height
    $css .= Louris_Custom_CSS::get_responsive_css( 
        "louris_header_row__{$row}_height", 
        array( 'desktop' => 100, 'tablet' => 100, 'mobile' => 100 ), 
        ".bwp-header.".$header_layout." .bwp-$row",
        'min-height',
        'px' 
    );

    // Background Color
    $css .= Louris_Custom_CSS::get_background_color_css( "louris_header_row__{$row}_background_color", '#FFF', ".bwp-header.".$header_layout." .bwp-$row" );
    
    // Background Image
    $background_image = get_theme_mod( "louris_header_row__{$row}_background_image", '' );
    if( $background_image ) {
        $image_url           = wp_get_attachment_image_url( $background_image, 'full' );
        $background_size     = get_theme_mod( "louris_header_row__{$row}_background_size", 'cover' );
        $background_position = get_theme_mod( "louris_header_row__{$row}_background_position", 'center' );
        $background_repeat   = get_theme_mod( "louris_header_row__{$row}_background_repeat", 'no-repeat' );

        $css .= ".bwp-$row { background-image: url(" . esc_url( $image_url ) . "); }";
        $css .= Louris_Custom_CSS::get_css( 
            "louris_header_row__{$row}_background_size", 
            'cover', 
            ".bwp-header.$header_layout .bwp-$row", 
            'background-size', 
            '' 
        );
        $css .= Louris_Custom_CSS::get_css( 
            "louris_header_row__{$row}_background_position", 
            'center', 
            ".bwp-header.$header_layout .bwp-$row", 
            'background-position', 
            '' 
        );
        $css .= Louris_Custom_CSS::get_css( 
            "louris_header_row__{$row}_background_repeat", 
            'no-repeat', 
            ".bwp-header.$header_layout .bwp-$row", 
            'background-repeat', 
            '' 
        );
    }

    // Border Bottom
    $css .= Louris_Custom_CSS::get_css( 
        "louris_header_row__{$row}_border_bottom_desktop",
        1, 
        ".bwp-$row",
        array(
            array(
                'prop' => 'border-bottom-width',
                'unit' => 'px'
            )
        )
    );
    $css .= ".bwp-$row { border-bottom-style: solid; }";
    $css .= Louris_Custom_CSS::get_border_bottom_color_rgba_css( "louris_header_row__{$row}_border_bottom_color", '#EAEAEA', ".bwp-header.".$header_layout." .bwp-$row", 0.1 );

    // Padding
    $css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
        "louris_header_row__{$row}_padding",
        array(
            'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        ), 
        ".bwp-header.$header_layout .bwp-$row", 
        'padding'
    );

    // Margin
    $css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
        "louris_header_row__{$row}_margin",
        array(
            'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        ), 
        ".bwp-header.$header_layout .bwp-$row", 
        'margin'
    );

    /**
     * Stick Header State
     * 
     */

    if( louris_sticky_header_enabled() ) {
        
        // Sticky Header - Background Color
        $css .= Louris_Custom_CSS::get_background_color_css( "louris_header_row__{$row}_sticky_background_color", '', ".sticky-header-active .bwp-header.$header_layout.has-sticky-header .bwp-$row" ); 

        // Sticky Header - Border Bottom Color
        $css .= Louris_Custom_CSS::get_border_bottom_color_rgba_css( "louris_header_row__{$row}_sticky_border_bottom_color", '#EAEAEA', ".sticky-header-active .bwp-header.$header_layout.has-sticky-header .bwp-$row" );

    }
}
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound