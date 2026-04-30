<?php
/**
 * Header Builder
 * HTML Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(
        'header_html_content'
    ),
    'style'   => array()
);

$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__html',
        array(
            'title'      => esc_html__( 'HTML', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

$wp_customize->add_setting(
    'louris_section_hb_component__html_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_component__html_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_component__html',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-louris_section_hb_component__html_visibility'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-louris_html_typography',
                        '#customize-control-louris_section_hb_component__html_text_color',
                        '#customize-control-louris_section_hb_component__html_link',

						// Sticky State
                        '#customize-control-louris_section_hb_component__html_sticky_title',
                        '#customize-control-louris_section_hb_component__html_sticky_text_color',
                        '#customize-control-louris_section_hb_component__html_sticky_link',
                        '#customize-control-louris_section_hb_component__html_padding',
                        '#customize-control-louris_section_hb_component__html_margin'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'style' ] )
                )
            ),
            'priority' 				=> 20
        )
    )
);

// Typography
$wp_customize->add_setting( 'louris_html_typography', array(
	'default'           => '',
	'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'louris_html_size_desktop', array(
	'default'           => 15,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );            

$wp_customize->add_setting( 'louris_html_size_tablet', array(
	'default'           => 15,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'louris_html_size_mobile', array(
	'default'           => 15,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'louris_html_line_height_desktop', array(
	'default'           => 25,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_html_line_height_tablet', array(
	'default'           => 25,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_html_line_height_mobile', array(
	'default'           => 25,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_html_letter_spacing_desktop', array(
	'default'           => 0,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_html_letter_spacing_tablet', array(
	'default'           => 0,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_html_letter_spacing_mobile', array(
	'default'           => 0,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_html_font_weight', array(
	'default'           => '400',
	'transport'         => 'postMessage',
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_setting( 'louris_html_text_transform', array(
	'default'           => 'none',
	'transport'         => 'postMessage',
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_setting( 'louris_html_font_style', array(
	'default'           => 'normal',
	'transport'         => 'postMessage',
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Louris_Typography_Control( $wp_customize, 'louris_html_typography',
	array(
		'label'    => esc_html__( 'Typography', 'louris' ),
		'section'  => 'louris_section_hb_component__html',
        'is_responsive' => true,
		'priority' => 20,
        'settings' => array(
			'size_desktop'              => 'louris_html_size_desktop',
			'size_tablet'               => 'louris_html_size_tablet',
			'size_mobile'               => 'louris_html_size_mobile',
            'line_height_desktop'       => 'louris_html_line_height_desktop',
            'line_height_tablet'        => 'louris_html_line_height_tablet',
            'line_height_mobile'        => 'louris_html_line_height_mobile',
            'letter_spacing_desktop'    => 'louris_html_letter_spacing_desktop',
            'letter_spacing_tablet'     => 'louris_html_letter_spacing_tablet',
            'letter_spacing_mobile'     => 'louris_html_letter_spacing_mobile',
            'font_weight'               => 'louris_html_font_weight',
            'text_transform'            => 'louris_html_text_transform',
            'font_style'                => 'louris_html_font_style',
		),
        'input_attrs' => array(
			'min'   => 0,
			'max'   => 500,
		),
	)
) );

// Visibility
$wp_customize->add_setting( 
    'louris_section_hb_component__html_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'louris_section_hb_component__html_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'louris_section_hb_component__html_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'louris_section_hb_component__html_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__html',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'louris_section_hb_component__html_visibility_desktop',
                'tablet' 		=> 'louris_section_hb_component__html_visibility_tablet',
                'mobile' 		=> 'louris_section_hb_component__html_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 30
        )
    ) 
);

// Text Color.
$wp_customize->add_setting(
	'louris_section_hb_component__html_text_color',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'louris_section_hb_component__html_text_color',
		array(
			'label'         	=> esc_html__( 'Text Color', 'louris' ),
			'section'       	=> 'louris_section_hb_component__html',
            'priority'          => 40
		)
	)
);

// Link Color.
$wp_customize->add_setting(
	'louris_section_hb_component__html_link_color',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'louris_section_hb_component__html_link_color_hover',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'louris_section_hb_component__html_link',
        array(
            'label'    => esc_html__( 'Link Color', 'louris' ),
            'section'  => 'louris_section_hb_component__html',
            'settings' => array(
                'normal' => 'louris_section_hb_component__html_link_color',
                'hover'  => 'louris_section_hb_component__html_link_color_hover',
            ),
            'priority' => 41
        )
    )
);

// Sticky Header - Title
$wp_customize->add_setting( 
    'louris_section_hb_component__html_sticky_title',
    array(
        'default' 			=> '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control( 
    new Louris_Text_Control( 
        $wp_customize, 
        'louris_section_hb_component__html_sticky_title',
        array(
            'label'			  => esc_html__( 'Sticky Header - Active State', 'louris' ),
            'section' 		  => 'louris_section_hb_component__html',
            'active_callback' => 'louris_sticky_header_enabled',
            'priority'	 	  => 44
        )
    )
);

// Sticky - Text Color.
$wp_customize->add_setting(
	'louris_section_hb_component__html_sticky_text_color',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'louris_section_hb_component__html_sticky_text_color',
		array(
			'label'         	=> esc_html__( 'Text Color', 'louris' ),
			'section'       	=> 'louris_section_hb_component__html',
            'active_callback'   => 'louris_sticky_header_enabled',
            'priority'          => 45
		)
	)
);

// Sticky - Link Color.
$wp_customize->add_setting(
	'louris_section_hb_component__html_sticky_link_color',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'louris_section_hb_component__html_sticky_link_color_hover',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'louris_section_hb_component__html_sticky_link',
        array(
            'label'    => esc_html__( 'Link Color', 'louris' ),
            'section'  => 'louris_section_hb_component__html',
            'settings' => array(
                'normal' => 'louris_section_hb_component__html_sticky_link_color',
                'hover'  => 'louris_section_hb_component__html_sticky_link_color_hover',
            ),
            'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 46
        )
    )
);

// Padding
$wp_customize->add_setting( 
    'louris_section_hb_component__html_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__html_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__html_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'louris_section_hb_component__html_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__html',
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
                'desktop' => 'louris_section_hb_component__html_padding_desktop',
                'tablet'  => 'louris_section_hb_component__html_padding_tablet',
                'mobile'  => 'louris_section_hb_component__html_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'louris_section_hb_component__html_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__html_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__html_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'louris_section_hb_component__html_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__html',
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
                'desktop' => 'louris_section_hb_component__html_margin_desktop',
                'tablet'  => 'louris_section_hb_component__html_margin_tablet',
                'mobile'  => 'louris_section_hb_component__html_margin_mobile'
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

        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__html';
        $wp_customize->get_control( $option_name )->priority = $priority;
        $wp_customize->get_control( $option_name )->active_callback  = function(){};
        
        $priority++;
    }
}

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound