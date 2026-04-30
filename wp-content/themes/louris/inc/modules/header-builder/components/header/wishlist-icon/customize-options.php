<?php
/**
 * Header Builder
 * Wishlist Icon Component
 */

$opts_to_move = apply_filters( 'louris_hb_header_component_wishlist_opts_to_move', array(
    'general' => array(),
    'style'   => array()
) );

$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__wishlist_icon',
        array(
            'title'      => esc_html__( 'Wishlist icon', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

$wp_customize->add_setting(
    'louris_section_hb_component__wishlist_icon_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_component__wishlist_icon_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_component__wishlist_icon',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_wishlist_icon_visibility',
                        '#customize-control-enable_whishlist_icon_count',
                        '#customize-control-bwp_wishlist_icon_change_control'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-bwp_wishlist_icon',
                        '#customize-control-bwp_wishlist_icon_size',
                        '#customize-control-bwp_wishlist_icon_count',
                        '#customize-control-bwp_wishlist_icon_background_count',
                        '#customize-control-bwp_wishlist_icon_sticky_title',
                        '#customize-control-bwp_wishlist_icon_sticky',
                        '#customize-control-bwp_wishlist_icon_sticky_count_color',
                        '#customize-control-bwp_wishlist_icon_sticky_background_count',
                        '#customize-control-bwp_wishlist_icon_padding',
                        '#customize-control-bwp_wishlist_icon_margin'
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
    'louris_wishlist_icon_change',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    )
);

$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'bwp_wishlist_icon_change_control',
        array(
            'label'    => esc_html__( 'Change Icon', 'louris' ),
            'section'  => 'louris_section_hb_component__wishlist_icon',
            'settings' => 'louris_wishlist_icon_change',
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

// Show Count
$wp_customize->add_setting(
	'enable_whishlist_icon_count',
	array(
		'default'           => 1,
		'sanitize_callback' => 'louris_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	new Louris_Toggle_Control(
		$wp_customize,
		'enable_whishlist_icon_count',
		array(
			'label'             => esc_html__( 'Show Mini Count', 'louris' ),
			'section'           => 'louris_section_hb_component__wishlist_icon',
			'priority'          => 24,
		)
	)
);

// Visibility
$wp_customize->add_setting( 
    'bwp_wishlist_icon_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_wishlist_icon_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'bwp_wishlist_icon_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'bwp_wishlist_icon_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__wishlist_icon',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'bwp_wishlist_icon_visibility_desktop',
                'tablet' 		=> 'bwp_wishlist_icon_visibility_tablet',
                'mobile' 		=> 'bwp_wishlist_icon_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 45
        )
    ) 
);

// Font Size
$wp_customize->add_setting( 'bwp_wishlist_icon_size_desktop', array(
	'default'           => 24,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );            

$wp_customize->add_setting( 'bwp_wishlist_icon_size_tablet', array(
	'default'           => 24,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'bwp_wishlist_icon_size_mobile', array(
	'default'           => 24,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'bwp_wishlist_icon_size',
	array(
		'label'         => esc_html__( 'Font Size', 'louris' ),
		'section'       => 'louris_section_hb_component__wishlist_icon',
		'is_responsive' => true,
		'settings'      => array(
			'size_desktop'      => 'bwp_wishlist_icon_size_desktop',
			'size_tablet'       => 'bwp_wishlist_icon_size_tablet',
			'size_mobile'       => 'bwp_wishlist_icon_size_mobile',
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
	'bwp_wishlist_icon_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_wishlist_icon_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_wishlist_icon',
        array(
            'label'    => esc_html__( 'Color', 'louris' ),
            'section'  => 'louris_section_hb_component__wishlist_icon',
            'settings' => array(
                'normal' => 'bwp_wishlist_icon_color',
                'hover'  => 'bwp_wishlist_icon_color_hover',
            ),
            'priority' => 25
        )
    )
);

// Icon Color Count
$wp_customize->add_setting(
	'bwp_wishlist_icon_count_color',
	array(
		'default'           => '#ffffff',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_wishlist_icon_count',
        array(
            'label'    => esc_html__( 'Color Count', 'louris' ),
            'section'  => 'louris_section_hb_component__wishlist_icon',
            'active_callback' => 'louris_wishlist_icon_count_enabled',
            'settings' => array(
                'normal' => 'bwp_wishlist_icon_count_color',
            ),
            'priority' => 27
        )
    )
);

// Icon Background Count
$wp_customize->add_setting(
	'bwp_wishlist_icon_count_background_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_wishlist_icon_background_count',
        array(
            'label'    => esc_html__( 'Background Color Count', 'louris' ),
            'section'  => 'louris_section_hb_component__wishlist_icon',
            'active_callback' => 'louris_wishlist_icon_count_enabled',
            'settings' => array(
                'normal' => 'bwp_wishlist_icon_count_background_color',
            ),
            'priority' => 29
        )
    )
);

// Sticky Header - Title
$wp_customize->add_setting( 
    'bwp_wishlist_icon_sticky_title',
    array(
        'default' 			=> '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control( 
    new Louris_Text_Control( 
        $wp_customize, 
        'bwp_wishlist_icon_sticky_title',
        array(
            'label'			  => esc_html__( 'Sticky Header - Active State', 'louris' ),
            'section' 		  => 'louris_section_hb_component__wishlist_icon',
            'active_callback' => 'louris_sticky_header_enabled',
            'priority'	 	  => 30
        )
    )
);

// Sticky Header - Icon Color
$wp_customize->add_setting(
	'bwp_wishlist_icon_sticky_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_setting(
	'bwp_wishlist_icon_sticky_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_wishlist_icon_sticky',
        array(
            'label'    => esc_html__( 'Color', 'louris' ),
            'section'  => 'louris_section_hb_component__wishlist_icon',
            'settings' => array(
                'normal' => 'bwp_wishlist_icon_sticky_color',
                'hover'  => 'bwp_wishlist_icon_sticky_color_hover',
            ),
            'active_callback' => 'louris_sticky_header_enabled',
            'priority' => 32
        )
    )
);
$wp_customize->add_setting(
	'bwp_wishlist_icon_sticky_count_color',
	array(
		'default'           => '#ffffff',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_wishlist_icon_sticky_count_color',
        array(
            'label'    => esc_html__( 'Color Count', 'louris' ),
            'section'  => 'louris_section_hb_component__wishlist_icon',
            'active_callback' => 'louris_wishlist_icon_count_and_sticky_header_enabled',
            'settings' => array(
                'normal' => 'bwp_wishlist_icon_sticky_count_color',
            ),
            'priority' => 34
        )
    )
);
$wp_customize->add_setting(
	'bwp_wishlist_icon_sticky_count_background_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
    new Louris_Color_Group(
        $wp_customize,
        'bwp_wishlist_icon_sticky_background_count',
        array(
            'label'    => esc_html__( 'Background Color Count', 'louris' ),
            'section'  => 'louris_section_hb_component__wishlist_icon',
            'active_callback' => 'louris_wishlist_icon_count_and_sticky_header_enabled',
            'settings' => array(
                'normal' => 'bwp_wishlist_icon_sticky_count_background_color',
            ),
            'priority' => 36
        )
    )
);

// Padding
$wp_customize->add_setting( 
    'bwp_wishlist_icon_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_wishlist_icon_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_wishlist_icon_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_wishlist_icon_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__wishlist_icon',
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
                'desktop' => 'bwp_wishlist_icon_padding_desktop',
                'tablet'  => 'bwp_wishlist_icon_padding_tablet',
                'mobile'  => 'bwp_wishlist_icon_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'bwp_wishlist_icon_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_wishlist_icon_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'bwp_wishlist_icon_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'bwp_wishlist_icon_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__wishlist_icon',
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
                'desktop' => 'bwp_wishlist_icon_margin_desktop',
                'tablet'  => 'bwp_wishlist_icon_margin_tablet',
                'mobile'  => 'bwp_wishlist_icon_margin_mobile'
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

        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__wishlist_icon';
        $wp_customize->get_control( $option_name )->priority = $priority;
        
        $priority++;
    }
}

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound