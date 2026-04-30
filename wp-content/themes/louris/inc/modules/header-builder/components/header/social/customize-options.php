<?php
/**
 * Header Builder
 * Social Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(
        'social_profiles_topbar'
    ),
    'style'   => array()
);

$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__social',
        array(
            'title'      => esc_html__( 'Social Icons', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

$wp_customize->add_setting(
    'louris_section_hb_component__social_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_component__social_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_component__social',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_social_visibility'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_social',
                        '#customize-control-bwp_social_border',
                        '#customize-control-bwp_social_background',
                        '#customize-control-bwp_social_sticky_title',
                        '#customize-control-bwp_social_sticky',
                        '#customize-control-bwp_social_sticky_border',
                        '#customize-control-bwp_social_sticky_background',
                        '#customize-control-bwp_social_padding',
                        '#customize-control-bwp_social_margin'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'style' ] )
                )
            ),
            'priority' 				=> 20
        )
    )
);

// Visibility
$wp_customize->add_setting( 
    'bwp_social_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_social_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_social_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'bwp_social_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__social',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'bwp_social_visibility_desktop',
                'tablet' 		=> 'bwp_social_visibility_tablet',
                'mobile' 		=> 'bwp_social_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 55
        )
    ) 
);

// Icons Color.
$wp_customize->add_setting(
	'bwp_social_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_social_color_hover',
	array(
		'default'           => '#ffffff',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_social',
        array(
            'label'    => esc_html__( 'Icons Color', 'louris' ),
            'section'  => 'louris_section_hb_component__social',
            'settings' => array(
                'normal' => 'bwp_social_color',
                'hover'  => 'bwp_social_color_hover',
            ),
            'priority' => 25
        )
    )
);

// Icons Border Color.
$wp_customize->add_setting(
	'bwp_social_border_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_social_border_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_social_border',
        array(
            'label'    => esc_html__( 'Icons Border Color', 'louris' ),
            'section'  => 'louris_section_hb_component__social',
            'settings' => array(
                'normal' => 'bwp_social_border_color',
                'hover'  => 'bwp_social_border_color_hover',
            ),
            'priority' => 27
        )
    )
);

// Icons Background Color.
$wp_customize->add_setting(
	'bwp_social_background_color',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_social_background_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_social_background',
        array(
            'label'    => esc_html__( 'Icons Background Color', 'louris' ),
            'section'  => 'louris_section_hb_component__social',
            'settings' => array(
                'normal' => 'bwp_social_background_color',
                'hover'  => 'bwp_social_background_color_hover',
            ),
            'priority' => 29
        )
    )
);

// Sticky Header - Title
$wp_customize->add_setting( 
    'bwp_social_sticky_title',
    array(
        'default' 			=> '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control( 
    new Louris_Text_Control( 
        $wp_customize, 
        'bwp_social_sticky_title',
        array(
            'label'			  => esc_html__( 'Sticky Header - Active State', 'louris' ),
            'section' 		  => 'louris_section_hb_component__social',
            'active_callback' => 'louris_sticky_header_enabled',
            'priority'	 	  => 32
        )
    )
);

// Sticky Header - Icons Color.
$wp_customize->add_setting(
	'bwp_social_sticky_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_social_sticky_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_social_sticky',
        array(
            'label'    => esc_html__( 'Icons Color', 'louris' ),
            'section'  => 'louris_section_hb_component__social',
            'settings' => array(
                'normal' => 'bwp_social_sticky_color',
                'hover'  => 'bwp_social_sticky_color_hover',
            ),
            'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 33
        )
    )
);

// Sticky Header - Icons Border Color.
$wp_customize->add_setting(
	'bwp_social_sticky_border_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_social_sticky_border_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_social_sticky_border',
        array(
            'label'    => esc_html__( 'Icons Border Color', 'louris' ),
            'section'  => 'louris_section_hb_component__social',
            'settings' => array(
                'normal' => 'bwp_social_sticky_border_color',
                'hover'  => 'bwp_social_sticky_border_color_hover',
            ),
            'priority' => 35
        )
    )
);

// Sticky Header - Icons Background Color.
$wp_customize->add_setting(
	'bwp_social_sticky_background_color',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_social_sticky_background_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_social_sticky_background',
        array(
            'label'    => esc_html__( 'Icons Background Color', 'louris' ),
            'section'  => 'louris_section_hb_component__social',
            'settings' => array(
                'normal' => 'bwp_social_sticky_background_color',
                'hover'  => 'bwp_social_sticky_background_color_hover',
            ),
            'priority' => 37
        )
    )
);

// Padding
$wp_customize->add_setting( 
    'bwp_social_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_social_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_social_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_social_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__social',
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
                'desktop' => 'bwp_social_padding_desktop',
                'tablet'  => 'bwp_social_padding_tablet',
                'mobile'  => 'bwp_social_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'bwp_social_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_social_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_social_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_social_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__social',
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
                'desktop' => 'bwp_social_margin_desktop',
                'tablet'  => 'bwp_social_margin_tablet',
                'mobile'  => 'bwp_social_margin_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Move existing options.
$priority = 35;
foreach( $opts_to_move as $control_tabs ) {
    foreach( $control_tabs as $option_name ) {
        
        if( $wp_customize->get_control( $option_name ) === NULL ) {
            continue;
        }

        if( $option_name === 'social_profiles_topbar' ) {
            $wp_customize->get_setting( $option_name )->transport = 'postMessage';
        }

        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__social';
        $wp_customize->get_control( $option_name )->priority = $priority;
        $wp_customize->get_control( $option_name )->active_callback  = function(){};
        
        $priority++;
    }
}

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound