<?php
/**
 * Header Builder
 * Menu Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(),
    'style'   => array(
        'main_header',
        'main_header_submenu_background',
        'main_header_submenu',
        'main_header_sticky_active_title_1',
        'main_header_sticky_active',
        'main_header_sticky_active_submenu_background_color',
        'main_header_sticky_active_submenu'
    )
);

$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__menu',
        array(
            'title'      => esc_html__( 'Primary Menu', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

$wp_customize->add_setting(
    'louris_section_hb_component__menu_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_component__menu_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_component__menu',
            'controls_general'		=> wp_json_encode(
                array_merge(
                    array( 
                        '#customize-control-louris_section_hb_component__menu_config',
                        '#customize-control-louris_section_hb_component__menu_visibility'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
                )
            ),
            'controls_design'		=> wp_json_encode(
                array_merge(
                    array(
                        '#customize-control-louris_menu_typography',
                        '#customize-control-louris_section_hb_component__menu_padding',
                        '#customize-control-louris_section_hb_component__menu_margin',
                        '#customize-control-louris_menu_size'
                    ),
                    array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'style' ] )
                )
            ),
            'priority' 				=> 20
        )
    )
);

$wp_customize->add_setting( 
    'louris_section_hb_component__menu_config',
	array(
		'default' 			=> '',
		'sanitize_callback' => 'esc_attr'
	)
);
$wp_customize->add_control( 
    new Louris_Text_Control( 
        $wp_customize, 
        'louris_section_hb_component__menu_config',
		array(
			'description' 	=> '<span class="customize-control-title" style="font-style: normal;">' . esc_html__( 'Configure Menu', 'louris' ) . '</span><a class="bwp-to-widget-area-link" href="javascript:wp.customize.section( \'menu_locations\' ).focus();">' . esc_html__( 'Configure Menu', 'louris' ) . '<span class="dashicons dashicons-arrow-right-alt2"></span></a>',
			'section' 		=> 'louris_section_hb_component__menu',
            'priority'      => 20
		)
	)
);


// Typography
$wp_customize->add_setting( 'louris_menu_typography', array(
    'default'           => '',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'louris_menu_size_desktop', array(
    'default'           => 14,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );            

$wp_customize->add_setting( 'louris_menu_size_tablet', array(
    'default'           => 14,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'louris_menu_size_mobile', array(
    'default'           => 14,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'louris_menu_line_height_desktop', array(
    'default'           => 17,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_menu_line_height_tablet', array(
    'default'           => 17,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_menu_line_height_mobile', array(
    'default'           => 17,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_menu_letter_spacing_desktop', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_menu_letter_spacing_tablet', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_menu_letter_spacing_mobile', array(
    'default'           => 0,
    'transport'         => 'postMessage',
    'sanitize_callback' => 'absint',
) ); 

$wp_customize->add_setting( 'louris_menu_font_weight', array(
    'default'           => '500',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_setting( 'louris_menu_text_transform', array(
    'default'           => 'none',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_setting( 'louris_menu_font_style', array(
    'default'           => 'normal',
    'transport'         => 'postMessage',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Louris_Typography_Control( $wp_customize, 'louris_menu_typography',
    array(
        'label'    => esc_html__( 'Typography', 'louris' ),
        'section'  => 'louris_section_hb_component__menu',
        'is_responsive' => true,
        'priority' => 20,
        'settings' => array(
            'size_desktop'              => 'louris_menu_size_desktop',
            'size_tablet'               => 'louris_menu_size_tablet',
            'size_mobile'               => 'louris_menu_size_mobile',
            'line_height_desktop'       => 'louris_menu_line_height_desktop',
            'line_height_tablet'        => 'louris_menu_line_height_tablet',
            'line_height_mobile'        => 'louris_menu_line_height_mobile',
            'letter_spacing_desktop'    => 'louris_menu_letter_spacing_desktop',
            'letter_spacing_tablet'     => 'louris_menu_letter_spacing_tablet',
            'letter_spacing_mobile'     => 'louris_menu_letter_spacing_mobile',
            'font_weight'               => 'louris_menu_font_weight',
            'text_transform'            => 'louris_menu_text_transform',
            'font_style'                => 'louris_menu_font_style',
        ),
        'input_attrs' => array(
            'min'   => 0,
            'max'   => 500,
        ),
    )
) );

// Visibility
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'louris_section_hb_component__menu_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__menu',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'louris_section_hb_component__menu_visibility_desktop',
                'tablet' 		=> 'louris_section_hb_component__menu_visibility_tablet',
                'mobile' 		=> 'louris_section_hb_component__menu_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 22
        )
    ) 
);

// Padding
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'louris_section_hb_component__menu_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__menu',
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
                'desktop' => 'louris_section_hb_component__menu_padding_desktop',
                'tablet'  => 'louris_section_hb_component__menu_padding_tablet',
                'mobile'  => 'louris_section_hb_component__menu_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__menu_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'louris_section_hb_component__menu_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__menu',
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
                'desktop' => 'louris_section_hb_component__menu_margin_desktop',
                'tablet'  => 'louris_section_hb_component__menu_margin_tablet',
                'mobile'  => 'louris_section_hb_component__menu_margin_mobile'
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
        
        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__menu';
        $wp_customize->get_control( $option_name )->priority = $priority;
        
        $priority++;
    }
}