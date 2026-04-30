<?php
/**
 * Header Builder
 * Columns CSS Output
 */
// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');
$rows = array( 'above_header_row', 'main_header_row', 'below_header_row', 'toolbar_header_row' );
foreach( $rows as $row ) {

    // Up to 6 columns.
    for( $i=1; $i<=6; $i++ ) {
        $section_id      = "louris_header_row__{$row}_column$i";
        if($row == 'toolbar_header_row'){
            $column_selector = ".bwp-header.bwp-mobile_toolbar .bwp-$row .bwp-column-$i";
        }else{
            $column_selector = ".bwp-header.".$header_layout." .bwp-$row .bwp-column-$i";
        }
		
		// Width column
		$css .= Louris_Header_Builder::get_responsive_css( 
            $section_id . '_width_column', 
            array( 'desktop' => '1', 'tablet' => '1', 'mobile' => '1' ), 
            $column_selector,
            'flex',
            '',
            $row,
            $section_id
        );
		
        // Vertical Alignment.
        $default = Louris_Header_Builder::get_row_column_default_customizer_value( $row, $i, 'vertical_alignment' );
        $css .= Louris_Header_Builder::get_responsive_css( 
            $section_id . '_vertical_alignment', 
            array( 'desktop' => $default, 'tablet' => $default, 'mobile' => $default ), 
            $column_selector,
            'align-items',
            '',
            $row,
            $section_id
        );

        // Inner Layout.
        $default = Louris_Header_Builder::get_row_column_default_customizer_value( $row, $i, 'inner_layout' );
        $css .= Louris_Header_Builder::get_responsive_css( 
            $section_id . '_inner_layout', 
            array( 'desktop' => $default, 'tablet' => $default, 'mobile' => $default ), 
            $column_selector,
            'flex-direction',
            '',
            $row,
            $section_id
        );

        // Horizontal Alignment.
        $default = Louris_Header_Builder::get_row_column_default_customizer_value( $row, $i, 'horizontal_alignment' );
        $css .= Louris_Header_Builder::get_responsive_css( 
            $section_id . '_horizontal_alignment', 
            array( 'desktop' => $default, 'tablet' => $default, 'mobile' => $default ), 
            $column_selector,
            'justify-content',
            '',
            $row,
            $section_id
        );

        // Elements Spacing.
        $css .= Louris_Header_Builder::get_responsive_css( 
            $section_id . '_elements_spacing', 
            array( 'desktop' => '25', 'tablet' => '25', 'mobile' => '25' ), 
            "$column_selector .bwp-builder-item + .bwp-builder-item",
            is_rtl() ? 'margin-right' : 'margin-left',
            'px',
            $row,
            $section_id
        );

        // Padding
        $css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
            $section_id . '_padding',
            array(
                'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            ), 
            $column_selector, 
            'padding'
        );

        // Margin
        $css .= Louris_Custom_CSS::get_responsive_dimensions_css( 
            $section_id . '_margin',
            array(
                'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            ), 
            $column_selector, 
            'margin'
        );
    }
}
// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound