<?php
/**
 * Header Builder
 * Account Icon Text Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// List of options we'll need to move.
$opts_to_move = apply_filters( 'louris_hb_header_component_account_icon_text_opts_to_move', array(
    'general' => array(),
    'style'   => array()
) );

$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__account_icon_text',
        array(
            'title'      => esc_html__( 'Account Icon Text', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

$wp_customize->add_setting(
    'louris_section_hb_component__account_icon_text_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_component__account_icon_text_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_component__account_icon_text',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_account_icon_text_visibility',
                        '#customize-control-bwp_account_icon_text_change_control',
                        '#customize-control-bwp_account_text_logged_in',
                        '#customize-control-bwp_account_text_logged_out'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_account_text_typography',
                        '#customize-control-bwp_account_icon_text',
                        '#customize-control-bwp_account_icon_text_size',
                        '#customize-control-bwp_account_text_size',
                        '#customize-control-bwp_account_icon_text_sticky_title',
                        '#customize-control-bwp_account_icon_text_sticky',
                        '#customize-control-bwp_account_icon_text_padding',
                        '#customize-control-bwp_account_icon_text_margin'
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
    'louris_account_icon_text_change',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    )
);

$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'bwp_account_icon_text_change_control',
        array(
            'label'    => esc_html__( 'Change Icon', 'louris' ),
            'section'  => 'louris_section_hb_component__account_icon_text',
            'settings' => 'louris_account_icon_text_change',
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

// Change Text Logged In
$wp_customize->add_setting( 
    'bwp_account_text_logged_in',
    array(
        'default' 			=> 'My account',
        'sanitize_callback' => 'louris_sanitize_text',
    )
);
$wp_customize->add_control( 'bwp_account_text_logged_in', array(
	'label'       => esc_html__( 'Change text logged in', 'louris' ),
	'type'        => 'text',
	'section'     => 'louris_section_hb_component__account_icon_text',
	'priority'     => 24,
) );

// Change Text Logged Out
$wp_customize->add_setting( 
    'bwp_account_text_logged_out',
    array(
        'default' 			=> 'Login / Register',
        'sanitize_callback' => 'louris_sanitize_text',
    )
);
$wp_customize->add_control( 'bwp_account_text_logged_out', array(
	'label'       => esc_html__( 'Change text logged out', 'louris' ),
	'type'        => 'text',
	'section'     => 'louris_section_hb_component__account_icon_text',
	'priority'     => 26,
) );

// Visibility
$wp_customize->add_setting( 
    'bwp_account_icon_text_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_account_icon_text_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_account_icon_text_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'bwp_account_icon_text_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__account_icon_text',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'bwp_account_icon_text_visibility_desktop',
                'tablet' 		=> 'bwp_account_icon_text_visibility_tablet',
                'mobile' 		=> 'bwp_account_icon_text_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 45
        )
    ) 
);

// Font Size Icon
$wp_customize->add_setting( 'bwp_account_icon_text_size_desktop', array(
	'default'           => 18,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );            

$wp_customize->add_setting( 'bwp_account_icon_text_size_tablet', array(
	'default'           => 18,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_account_icon_text_size_mobile', array(
	'default'           => 18,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'bwp_account_icon_text_size',
	array(
		'label'         => esc_html__( 'Font Size Icon', 'louris' ),
		'section'       => 'louris_section_hb_component__account_icon_text',
		'is_responsive' => true,
		'settings'      => array(
			'size_desktop'      => 'bwp_account_icon_text_size_desktop',
			'size_tablet'       => 'bwp_account_icon_text_size_tablet',
			'size_mobile'       => 'bwp_account_icon_text_size_mobile',
		),
		'input_attrs' => array(
			'min'   => 0,
			'max'   => 500,
		),  
        'priority'	      	 => 20     
	)
) );

// Typography
$wp_customize->add_setting( 'bwp_account_text_typography', array(
    'default'           => '',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_account_text_size_desktop', array(
    'default'           => 15,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );            

$wp_customize->add_setting( 'bwp_account_text_size_tablet', array(
    'default'           => 15,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_account_text_size_mobile', array(
    'default'           => 15,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_account_text_line_height_desktop', array(
    'default'           => 25,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_account_text_line_height_tablet', array(
    'default'           => 25,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_account_text_line_height_mobile', array(
    'default'           => 25,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_account_text_letter_spacing_desktop', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_account_text_letter_spacing_tablet', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_account_text_letter_spacing_mobile', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'bwp_account_text_font_weight', array(
    'default'           => '400',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_setting( 'bwp_account_text_text_transform', array(
    'default'           => 'none',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_setting( 'bwp_account_text_font_style', array(
    'default'           => 'normal',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Louris_Typography_Control( $wp_customize, 'bwp_account_text_typography',
    array(
        'label'    => esc_html__( 'Typography', 'louris' ),
        'section'  => 'louris_section_hb_component__account_icon_text',
        'is_responsive' => true,
        'priority' => 20,
        'settings' => array(
            'size_desktop'              => 'bwp_account_text_size_desktop',
            'size_tablet'               => 'bwp_account_text_size_tablet',
            'size_mobile'               => 'bwp_account_text_size_mobile',
            'line_height_desktop'       => 'bwp_account_text_line_height_desktop',
            'line_height_tablet'        => 'bwp_account_text_line_height_tablet',
            'line_height_mobile'        => 'bwp_account_text_line_height_mobile',
            'letter_spacing_desktop'    => 'bwp_account_text_letter_spacing_desktop',
            'letter_spacing_tablet'     => 'bwp_account_text_letter_spacing_tablet',
            'letter_spacing_mobile'     => 'bwp_account_text_letter_spacing_mobile',
            'font_weight'               => 'bwp_account_text_font_weight',
            'text_transform'            => 'bwp_account_text_text_transform',
            'font_style'                => 'bwp_account_text_font_style',
        ),
        'input_attrs' => array(
            'min'   => 0,
            'max'   => 500,
        ),
    )
) );

// Icon Color
$wp_customize->add_setting(
	'bwp_account_icon_text_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_account_icon_text_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_account_icon_text',
        array(
            'label'    => esc_html__( 'Icon Color', 'louris' ),
            'section'  => 'louris_section_hb_component__account_icon_text',
            'settings' => array(
                'normal' => 'bwp_account_icon_text_color',
                'hover'  => 'bwp_account_icon_text_color_hover',
            ),
            'priority' => 25
        )
    )
);

// Sticky Header - Title
$wp_customize->add_setting( 
    'bwp_account_icon_text_sticky_title',
    array(
        'default' 			=> '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control( 
    new Louris_Text_Control( 
        $wp_customize, 
        'bwp_account_icon_text_sticky_title',
        array(
            'label'			  => esc_html__( 'Sticky Header - Active State', 'louris' ),
            'section' 		  => 'louris_section_hb_component__account_icon_text',
            'active_callback' => 'louris_sticky_header_enabled',
            'priority'	 	  => 25
        )
    )
);

// Sticky Header - Icon Color
$wp_customize->add_setting(
	'bwp_account_icon_text_sticky_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_account_icon_text_sticky_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_account_icon_text_sticky',
        array(
            'label'    => esc_html__( 'Icon Color', 'louris' ),
            'section'  => 'louris_section_hb_component__account_icon_text',
            'settings' => array(
                'normal' => 'bwp_account_icon_text_sticky_color',
                'hover'  => 'bwp_account_icon_text_sticky_color_hover',
            ),
            'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 25
        )
    )
);

// Padding
$wp_customize->add_setting( 
    'bwp_account_icon_text_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_account_icon_text_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_account_icon_text_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_account_icon_text_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__account_icon_text',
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
                'desktop' => 'bwp_account_icon_text_padding_desktop',
                'tablet'  => 'bwp_account_icon_text_padding_tablet',
                'mobile'  => 'bwp_account_icon_text_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'bwp_account_icon_text_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_account_icon_text_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_account_icon_text_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_account_icon_text_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__account_icon_text',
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
                'desktop' => 'bwp_account_icon_text_margin_desktop',
                'tablet'  => 'bwp_account_icon_text_margin_tablet',
                'mobile'  => 'bwp_account_icon_text_margin_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Move existing options.
$priority = 40;
foreach( $opts_to_move as $control_tabs ) {
    foreach( $control_tabs as $option_name ) {
        
        if( $wp_customize->get_control( $option_name ) === NULL ) {
            continue;
        }

        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__account_icon_text';
        $wp_customize->get_control( $option_name )->priority = $priority;
        
        $priority++;
    }
}

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound