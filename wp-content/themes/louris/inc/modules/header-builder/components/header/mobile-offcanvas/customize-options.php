<?php
/**
 * Header Builder
 * Mobile Offcanvas Options
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(
        'header_offcanvas_mode',
        'mobile_menu_elements_spacing',
        'mobile_menu_alignment'
    ),
    'style'   => array(
        'offcanvas_menu_background'
    )
);

// Mobile Offcanvas Wrapper/Row
$wp_customize->add_setting(
    'louris_header_row__mobile_offcanvas',
    array(
        'default'           => $this->get_row_default_value( 'mobile_offcanvas' ),
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    )
);
$wp_customize->add_control(
    'louris_header_row__mobile_offcanvas',
    array(
        'type'     => 'text',
        'label'    => esc_html__( 'Mobile Offcanvas', 'louris' ),
        'section'  => 'louris_section_hb_mobile_offcanvas',
        'settings' => 'louris_header_row__mobile_offcanvas',
        'priority' => 10
    )
);

// Selective Refresh
if ( isset( $wp_customize->selective_refresh ) ) {
    $wp_customize->selective_refresh->add_partial(
        'louris_header_row__mobile_offcanvas',
        array(
            'selector'        => '.bwp-mobile_offcanvas .bwp-mobile-offcanvas-rows',
            'render_callback' => function() {
                $this->mobile_offcanvas_callback( 'mobile_offcanvas' ); // phpcs:ignore PHPCompatibility.FunctionDeclarations.NewClosure.ThisFoundOutsideClass
            },
        )
    );
}

// Tabs
$wp_customize->add_setting(
    'louris_header_row__mobile_offcanvas_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_header_row__mobile_offcanvas_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_mobile_offcanvas',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-louris_header_row__mobile_offcanvas',
                        '#customize-control-bwp_mobile_offcanvas_close_offset',
                        '#customize-control-bwp_mobile_offcanvas_hide_close_button'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_mobile_offcanvas_close_background_color',
                        '#customize-control-bwp_mobile_offcanvas_close_text',
                        '#customize-control-bwp_mobile_offcanvas_padding',
                        '#customize-control-bwp_mobile_offcanvas_margin'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'style' ] )
                )
            ),
            'priority' 				=> 20
        )
    )
);

// Hide Close Button.
$wp_customize->add_setting(
    'bwp_mobile_offcanvas_hide_close_button',
    array(
        'default'           => 0,
        'sanitize_callback' => 'louris_sanitize_checkbox'
    )
);
$wp_customize->add_control(
    new Louris_Toggle_Control(
        $wp_customize,
        'bwp_mobile_offcanvas_hide_close_button',
        array(
            'label'         	=> esc_html__( 'Hide Close Icon', 'louris' ),
            'section'       	=> 'louris_section_hb_mobile_offcanvas',
            'priority' 			=> 25
        )
    )
);

// Close Button Offset.
$wp_customize->add_setting( 
    'bwp_mobile_offcanvas_close_offset', 
    array(
        'default'   		=> 20,
        'transport'			=> 'postMessage',
        'sanitize_callback' => 'absint',
    ) 
);			
$wp_customize->add_control( 
    new Louris_Responsive_Slider( 
        $wp_customize, 
        'bwp_mobile_offcanvas_close_offset',
        array(
            'label' 		=> esc_html__( 'Close Icon Offset', 'louris' ),
            'section' 		=> 'louris_section_hb_mobile_offcanvas',
            'is_responsive'	=> 0,
            'settings' 		=> array (
                'size_desktop' 		=> 'bwp_mobile_offcanvas_close_offset',
            ),
            'input_attrs' => array (
                'min'	=> 0,
                'max'	=> 100,
                'step'  => 1
            ),
            'active_callback' => function(){ return ! get_theme_mod( 'bwp_mobile_offcanvas_hide_close_button', 0 ); },
            'priority'     => 25
        )
    ) 
);

// Close Icon Background.
$wp_customize->add_setting(
	'bwp_mobile_offcanvas_close_background_color',
	array(
		'default'           => 'rgba(255,255,255,0)',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'bwp_mobile_offcanvas_close_background_color',
		array(
			'label'         	=> esc_html__( 'Close Icon Background', 'louris' ),
			'section'       	=> 'louris_section_hb_mobile_offcanvas',
			'priority'			=> 40
		)
	)
);

// Close Icon Text Color.
$wp_customize->add_setting(
	'bwp_mobile_offcanvas_close_text_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_mobile_offcanvas_close_text_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_mobile_offcanvas_close_text',
        array(
            'label'    => esc_html__( 'Close Icon Text', 'louris' ),
            'section'  => 'louris_section_hb_mobile_offcanvas',
            'settings' => array(
                'normal' => 'bwp_mobile_offcanvas_close_text_color',
                'hover'  => 'bwp_mobile_offcanvas_close_text_color_hover',
            ),
            'priority' => 40
        )
    )
);

// Padding
$wp_customize->add_setting( 
    'bwp_mobile_offcanvas_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "20", "right": "20", "bottom": "20", "left": "20" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_mobile_offcanvas_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "20", "right": "20", "bottom": "20", "left": "20" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_mobile_offcanvas_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "20", "right": "20", "bottom": "20", "left": "20" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_mobile_offcanvas_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_mobile_offcanvas',
            'sides'             => array(
                'top'    => true,
                'right'  => true,
                'bottom' => true,
                'left'   => true
            ),
            'units'              => array( 'px', '%', 'rem', 'em', 'vw', 'vh' ),
            'link_values_toggle' => true,
            'is_responsive'   	 => true,
            'settings'        	 => array(
                'desktop' => 'bwp_mobile_offcanvas_padding_desktop',
                'tablet'  => 'bwp_mobile_offcanvas_padding_tablet',
                'mobile'  => 'bwp_mobile_offcanvas_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'bwp_mobile_offcanvas_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_mobile_offcanvas_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_mobile_offcanvas_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_mobile_offcanvas_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_mobile_offcanvas',
            'sides'             => array(
                'top'    => true,
                'right'  => true,
                'bottom' => true,
                'left'   => true
            ),
            'units'              => array( 'px', '%', 'rem', 'em', 'vw', 'vh' ),
            'link_values_toggle' => true,
            'is_responsive'   	 => true,
            'settings'        	 => array(
                'desktop' => 'bwp_mobile_offcanvas_margin_desktop',
                'tablet'  => 'bwp_mobile_offcanvas_margin_tablet',
                'mobile'  => 'bwp_mobile_offcanvas_margin_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Move existing options.
$priority = 25;
foreach( $opts_to_move as $control_tabs ) {
    foreach( $control_tabs as $option_name ) {
        
        if( $wp_customize->get_control( $option_name ) === NULL ) {
            continue;
        }
        
        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_mobile_offcanvas';
        $wp_customize->get_control( $option_name )->priority = $priority;
        
        $priority++;
    }
}

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound