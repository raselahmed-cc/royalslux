<?php
/**
 * Header Builder
 * Button Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(
        'header_button_text',
        'header_button_link',
        'header_button_class',
        'header_button_newtab'
    ),
    'style'   => array()
);

$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__button',
        array(
            'title'      => esc_html__( 'Button', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

$wp_customize->add_setting(
    'louris_section_hb_component__button_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_component__button_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_component__button',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_button_visibility'
                    ),  
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_button_default_state_title',
                        '#customize-control-bwp_button_background',
                        '#customize-control-bwp_button',
                        '#customize-control-bwp_button_border',

			            // Sticky State
			            '#customize-control-bwp_button_sticky_title',
                        '#customize-control-bwp_button_sticky_background',
                        '#customize-control-bwp_button_sticky',
                        '#customize-control-bwp_button_sticky_border',
                        '#customize-control-bwp_button_padding',
                        '#customize-control-bwp_button_margin'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'style' ] )
                )
            ),
            'priority' 				=> 10
        )
    )
);

/**
 * Layout (Tab Content)
 * 
 */

// Visibility
$wp_customize->add_setting( 
    'bwp_button_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_button_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_button_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'bwp_button_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__button',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'bwp_button_visibility_desktop',
                'tablet' 		=> 'bwp_button_visibility_tablet',
                'mobile' 		=> 'bwp_button_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 30
        )
    ) 
);

// Move existing options.
$priority = 20;
foreach( $opts_to_move as $control_tabs ) {
    foreach( $control_tabs as $option_name ) {

        if( $wp_customize->get_control( $option_name ) === NULL ) {
            continue;
        }
        
        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__button';
        $wp_customize->get_control( $option_name )->priority = $priority;
        $wp_customize->get_control( $option_name )->active_callback  = function(){};
        
        $priority++;
    }
}

/**
 * Design (Tab Content)
 * 
 */

// Default State Title.
$wp_customize->add_setting( 'bwp_button_default_state_title',
	array(
		'default' 			=> '',
		'sanitize_callback' => 'esc_attr'
	)
);
$wp_customize->add_control( new Louris_Text_Control( $wp_customize, 'bwp_button_default_state_title',
		array(
			'label'    => esc_html__( 'Default state', 'louris' ),
			'section'  => 'louris_section_hb_component__button',
            'priority' => 30
		)
	)
);

// Background Color.
$wp_customize->add_setting(
	'bwp_button_background_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_button_background_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_button_background',
        array(
            'label'    => esc_html__( 'Background Color', 'louris' ),
            'section'  => 'louris_section_hb_component__button',
            'settings' => array(
                'normal' => 'bwp_button_background_color',
                'hover'  => 'bwp_button_background_color_hover',
            ),
            'priority' => 31
        )
    )
);

// Text Color.
$wp_customize->add_setting(
	'bwp_button_color',
	array(
		'default'           => '#FFF',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);

// Background Color Hover.
$wp_customize->add_setting(
	'bwp_button_color_hover',
	array(
		'default'           => '#FFF',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_button',
        array(
            'label'    => esc_html__( 'Button Color', 'louris' ),
            'section'  => 'louris_section_hb_component__button',
            'settings' => array(
                'normal' => 'bwp_button_color',
                'hover'  => 'bwp_button_color_hover',
            ),
            'priority' => 32
        )
    )
);

// Border Color.
$wp_customize->add_setting(
	'bwp_button_border_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_button_border_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_button_border',
        array(
            'label'    => esc_html__( 'Border Color', 'louris' ),
            'section'  => 'louris_section_hb_component__button',
            'settings' => array(
                'normal' => 'bwp_button_border_color',
                'hover'  => 'bwp_button_border_color_hover',
            ),
            'priority' => 33
        )
    )
);

// Sticky Header - Title
$wp_customize->add_setting( 
    'bwp_button_sticky_title',
    array(
        'default' 			=> '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control( 
    new Louris_Text_Control( 
        $wp_customize, 
        'bwp_button_sticky_title',
        array(
            'label'			  => esc_html__( 'Sticky Header - Active State', 'louris' ),
            'section' 		  => 'louris_section_hb_component__button',
            'active_callback' => 'louris_sticky_header_enabled',
            'priority'	 	  => 67
        )
    )
);

// Sticky Header - Background Color.
$wp_customize->add_setting(
	'bwp_button_sticky_background_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_button_sticky_background_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_button_sticky_background',
        array(
            'label'    => esc_html__( 'Background Color', 'louris' ),
            'section'  => 'louris_section_hb_component__button',
            'settings' => array(
                'normal' => 'bwp_button_sticky_background_color',
                'hover'  => 'bwp_button_sticky_background_color_hover',
            ),
			'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 68
        )
    )
);

// Sticky Header - Text Color.
$wp_customize->add_setting(
	'bwp_button_sticky_color',
	array(
		'default'           => '#FFF',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_button_sticky_color_hover',
	array(
		'default'           => '#FFF',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_button_sticky',
        array(
            'label'    => esc_html__( 'Text Color', 'louris' ),
            'section'  => 'louris_section_hb_component__button',
            'settings' => array(
                'normal' => 'bwp_button_sticky_color',
                'hover'  => 'bwp_button_sticky_color_hover',
            ),
			'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 69
        )
    )
);


// Sticky Header - Border Color.
$wp_customize->add_setting(
	'bwp_button_sticky_border_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_button_sticky_border_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_button_sticky_border',
        array(
            'label'    => esc_html__( 'Border Color', 'louris' ),
            'section'  => 'louris_section_hb_component__button',
            'settings' => array(
                'normal' => 'bwp_button_sticky_border_color',
                'hover'  => 'bwp_button_sticky_border_color_hover',
            ),
			'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 70
        )
    )
);

// Padding
$wp_customize->add_setting( 
    'bwp_button_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_button_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_button_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_button_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__button',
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
                'desktop' => 'bwp_button_padding_desktop',
                'tablet'  => 'bwp_button_padding_tablet',
                'mobile'  => 'bwp_button_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'bwp_button_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_button_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_button_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_button_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__button',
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
                'desktop' => 'bwp_button_margin_desktop',
                'tablet'  => 'bwp_button_margin_tablet',
                'mobile'  => 'bwp_button_margin_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound