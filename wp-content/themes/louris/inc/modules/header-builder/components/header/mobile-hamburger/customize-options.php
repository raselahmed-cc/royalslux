<?php
/**
 * Header Builder
 * Mobile Hamburger Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 
// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(),
    'style'   => array()
);

$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__mobile_hamburger',
        array(
            'title'      => esc_html__( 'Menu Toggle', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

$wp_customize->add_setting(
    'louris_section_hb_component__mobile_hamburger_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_component__mobile_hamburger_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_component__mobile_hamburger',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_mobile_hamburger_visibility',
                        '#customize-control-bwp_mobile_hamburger_change_control'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_mobile_hamburger_icon_color',
                        '#customize-control-bwp_mobile_hamburger_size',
                        '#customize-control-bwp_mobile_hamburger_padding',
                        '#customize-control-bwp_mobile_hamburger_margin'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'style' ] )
                )
            ),
            'priority' 				=> 20
        )
    )
);

// Change Icon
$wp_customize->add_setting(
    'bwp_mobile_hamburger_change_icon',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    )
);

$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'bwp_mobile_hamburger_change_control',
        array(
            'label'    => esc_html__( 'Change Icon', 'louris' ),
            'section'  => 'louris_section_hb_component__mobile_hamburger',
            'settings' => 'bwp_mobile_hamburger_change_icon',
            'mime_type' => 'image/svg+xml',
            'description' => esc_html__( 'Only SVG files are supported. Please upload an SVG file.', 'louris' ),
            'button_labels' => array(
                'select'       => esc_html__( 'Select Icon', 'louris' ),
                'change'       => esc_html__( 'Change Icon', 'louris' ),
            ),
            'priority' => 22,
        )
    )
);

// Visibility
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'bwp_mobile_hamburger_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__mobile_hamburger',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'bwp_mobile_hamburger_visibility_desktop',
                'tablet' 		=> 'bwp_mobile_hamburger_visibility_tablet',
                'mobile' 		=> 'bwp_mobile_hamburger_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 30
        )
    ) 
);

// Font Size
$wp_customize->add_setting( 'bwp_mobile_hamburger_size_desktop', array(
	'default'           => 20,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );            

$wp_customize->add_setting( 'bwp_mobile_hamburger_size_tablet', array(
	'default'           => 20,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_mobile_hamburger_size_mobile', array(
	'default'           => 20,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'bwp_mobile_hamburger_size',
	array(
		'label'         => esc_html__( 'Font Size', 'louris' ),
		'section'       => 'louris_section_hb_component__mobile_hamburger',
		'is_responsive' => true,
		'settings'      => array(
			'size_desktop'      => 'bwp_mobile_hamburger_size_desktop',
			'size_tablet'       => 'bwp_mobile_hamburger_size_tablet',
			'size_mobile'       => 'bwp_mobile_hamburger_size_mobile',
		),
		'input_attrs' => array(
			'min'   => 0,
			'max'   => 500,
		),  
        'priority'	      	 => 20     
	)
) );

// Icon Color
$wp_customize->add_setting(
	'bwp_mobile_hamburger_icon_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'bwp_mobile_hamburger_icon_color',
		array(
			'label'         	=> esc_html__( 'Icon color', 'louris' ),
			'section'       	=> 'louris_section_hb_component__mobile_hamburger',
			'priority'			=> 25
		)
	)
);

// Padding
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_mobile_hamburger_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__mobile_hamburger',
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
                'desktop' => 'bwp_mobile_hamburger_padding_desktop',
                'tablet'  => 'bwp_mobile_hamburger_padding_tablet',
                'mobile'  => 'bwp_mobile_hamburger_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_mobile_hamburger_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_mobile_hamburger_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__mobile_hamburger',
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
                'desktop' => 'bwp_mobile_hamburger_margin_desktop',
                'tablet'  => 'bwp_mobile_hamburger_margin_tablet',
                'mobile'  => 'bwp_mobile_hamburger_margin_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Move existing options.
$priority = 30;
foreach( $opts_to_move as $control_tabs ) {
    foreach( $control_tabs as $option_name ) {

        if( $wp_customize->get_control( $option_name ) === NULL ) {
            continue;
        }
        
        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__mobile_hamburger';
        $wp_customize->get_control( $option_name )->priority = $priority;
        
        $priority++;
    }
}

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound