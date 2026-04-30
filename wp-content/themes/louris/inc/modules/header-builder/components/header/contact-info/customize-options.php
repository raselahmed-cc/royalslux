<?php
/**
 * Header Builder
 * Contact Info Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(
        'header_contact_mail',
        'header_contact_phone'
    ),
    'style'   => array()
);

$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__contact_info',
        array(
            'title'      => esc_html__( 'Contact Info', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

$wp_customize->add_setting(
    'louris_section_hb_component__contact_info_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_component__contact_info_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_component__contact_info',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_contact_info_visibility'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_contact_info_typography',
                        '#customize-control-bwp_contact_info_icon',
                        '#customize-control-bwp_contact_info_text',

                        // Sticky Active State
                        '#customize-control-bwp_contact_info_sticky_title',
                        '#customize-control-bwp_contact_info_icon_sticky',
                        '#customize-control-bwp_contact_info_text_sticky',
                        '#customize-control-bwp_contact_info_padding',
                        '#customize-control-bwp_contact_info_margin'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'style' ] )
                )
            ),
            'priority' 				=> 20
        )
    )
);

/**
 * Layout (Tab Content)
 * 
 */

// Typography
$wp_customize->add_setting( 'bwp_contact_info_typography', array(
    'default'           => '',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_contact_info_size_desktop', array(
    'default'           => 15,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );            

$wp_customize->add_setting( 'bwp_contact_info_size_tablet', array(
    'default'           => 15,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_contact_info_size_mobile', array(
    'default'           => 15,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_contact_info_line_height_desktop', array(
    'default'           => 25,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_contact_info_line_height_tablet', array(
    'default'           => 25,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_contact_info_line_height_mobile', array(
    'default'           => 25,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_contact_info_letter_spacing_desktop', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_contact_info_letter_spacing_tablet', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_contact_info_letter_spacing_mobile', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_contact_info_font_weight', array(
    'default'           => '400',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_setting( 'bwp_contact_info_text_transform', array(
    'default'           => 'none',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_setting( 'bwp_contact_info_font_style', array(
    'default'           => 'normal',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Louris_Typography_Control( $wp_customize, 'bwp_contact_info_typography',
    array(
        'label'    => esc_html__( 'Typography', 'louris' ),
        'section'  => 'louris_section_hb_component__contact_info',
        'is_responsive' => true,
        'priority' => 20,
        'settings' => array(
            'size_desktop'              => 'bwp_contact_info_size_desktop',
            'size_tablet'               => 'bwp_contact_info_size_tablet',
            'size_mobile'               => 'bwp_contact_info_size_mobile',
            'line_height_desktop'       => 'bwp_contact_info_line_height_desktop',
            'line_height_tablet'        => 'bwp_contact_info_line_height_tablet',
            'line_height_mobile'        => 'bwp_contact_info_line_height_mobile',
            'letter_spacing_desktop'    => 'bwp_contact_info_letter_spacing_desktop',
            'letter_spacing_tablet'     => 'bwp_contact_info_letter_spacing_tablet',
            'letter_spacing_mobile'     => 'bwp_contact_info_letter_spacing_mobile',
            'font_weight'               => 'bwp_contact_info_font_weight',
            'text_transform'            => 'bwp_contact_info_text_transform',
            'font_style'                => 'bwp_contact_info_font_style',
        ),
        'input_attrs' => array(
            'min'   => 0,
            'max'   => 500,
        ),
    )
) );

// Visibility
$wp_customize->add_setting( 
    'bwp_contact_info_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_contact_info_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_contact_info_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'bwp_contact_info_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__contact_info',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'bwp_contact_info_visibility_desktop',
                'tablet' 		=> 'bwp_contact_info_visibility_tablet',
                'mobile' 		=> 'bwp_contact_info_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 55
        )
    ) 
);

/**
 * Style (Tab Content)
 * 
 */

// Icons Color
$wp_customize->add_setting(
	'bwp_contact_info_icon_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_contact_info_icon_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_contact_info_icon',
        array(
            'label'    => esc_html__( 'Icons Color', 'louris' ),
            'section'  => 'louris_section_hb_component__contact_info',
            'settings' => array(
                'normal' => 'bwp_contact_info_icon_color',
                'hover'  => 'bwp_contact_info_icon_color_hover',
            ),
            'priority' => 25
        )
    )
);

// Text Color
$wp_customize->add_setting(
	'bwp_contact_info_text_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_contact_info_text_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_contact_info_text',
        array(
            'label'    => esc_html__( 'Text Color', 'louris' ),
            'section'  => 'louris_section_hb_component__contact_info',
            'settings' => array(
                'normal' => 'bwp_contact_info_text_color',
                'hover'  => 'bwp_contact_info_text_color_hover',
            ),
            'priority' => 35
        )
    )
);

// Sticky Header - Title
$wp_customize->add_setting( 
    'bwp_contact_info_sticky_title',
    array(
        'default' 			=> '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control( 
    new Louris_Text_Control( 
        $wp_customize, 
        'bwp_contact_info_sticky_title',
        array(
            'label'			  => esc_html__( 'Sticky Header - Active State', 'louris' ),
            'section' 		  => 'louris_section_hb_component__contact_info',
            'active_callback' => 'louris_sticky_header_enabled',
            'priority'	 	  => 42
        )
    )
);

// Sticky Header - Icons Color
$wp_customize->add_setting(
	'bwp_contact_info_icon_sticky_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_contact_info_icon_sticky_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_contact_info_icon_sticky',
        array(
            'label'    => esc_html__( 'Icons Color', 'louris' ),
            'section'  => 'louris_section_hb_component__contact_info',
            'settings' => array(
                'normal' => 'bwp_contact_info_icon_sticky_color',
                'hover'  => 'bwp_contact_info_icon_sticky_color_hover',
            ),
			'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 43
        )
    )
);

// Sticky Header - Text Color
$wp_customize->add_setting(
	'bwp_contact_info_text_sticky_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_contact_info_text_sticky_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_contact_info_text_sticky',
        array(
            'label'    => esc_html__( 'Text Color', 'louris' ),
            'section'  => 'louris_section_hb_component__contact_info',
            'settings' => array(
                'normal' => 'bwp_contact_info_text_sticky_color',
                'hover'  => 'bwp_contact_info_text_sticky_color_hover',
            ),
            'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 45
        )
    )
);

// Padding
$wp_customize->add_setting( 
    'bwp_contact_info_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_contact_info_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_contact_info_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_contact_info_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__contact_info',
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
                'desktop' => 'bwp_contact_info_padding_desktop',
                'tablet'  => 'bwp_contact_info_padding_tablet',
                'mobile'  => 'bwp_contact_info_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'bwp_contact_info_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_contact_info_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_contact_info_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_contact_info_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__contact_info',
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
                'desktop' => 'bwp_contact_info_margin_desktop',
                'tablet'  => 'bwp_contact_info_margin_tablet',
                'mobile'  => 'bwp_contact_info_margin_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Move existing options.
$priority = 50;
foreach( $opts_to_move as $control_tabs ) {
    foreach( $control_tabs as $option_name ) {

		if( $wp_customize->get_control( $option_name ) === NULL ) {
            continue;
        }
		
        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__contact_info';
        $wp_customize->get_control( $option_name )->priority = $priority;
        $wp_customize->get_control( $option_name )->active_callback  = function(){};
        
        $priority++;
    }
}

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound