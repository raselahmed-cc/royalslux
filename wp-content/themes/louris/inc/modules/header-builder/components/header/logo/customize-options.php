<?php
/**
 * Header Builder
 * Logo Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(
        'site_logo_size'
    ),
);

// Register New Options.
$wp_customize->add_section(
    new Louris_Section_Hidden(
        $wp_customize,
        'louris_section_hb_component__logo',
        array(
            'title'      => esc_html__( 'Logo', 'louris' ),
            'panel'      => 'louris_panel_header'
        )
    )
);

// Logo Upload
$wp_customize->add_setting(
    'louris_header_logo',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    )
);

$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'louris_header_logo_control',
        array(
            'label'    => esc_html__( 'Logo', 'louris' ),
            'section'  => 'louris_section_hb_component__logo',
            'settings' => 'louris_header_logo',
            'priority' => 1,
            'button_labels' => array(
                'select'       => esc_html__( 'Select Logo', 'louris' ),
                'change'       => esc_html__( 'Change Logo', 'louris' ),
            ),
        )
    )
);

// Logo Sticky Upload
$wp_customize->add_setting(
    'louris_header_logo_sticky',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    )
);

$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'louris_header_logo_sticky_control',
        array(
            'label'    => esc_html__( 'Logo Sticky', 'louris' ),
            'section'  => 'louris_section_hb_component__logo',
            'settings' => 'louris_header_logo_sticky',
            'active_callback' => 'louris_callback_sticky_header',
            'priority' => 1,
            'button_labels' => array(
                'select'       => esc_html__( 'Select Logo', 'louris' ),
                'change'       => esc_html__( 'Change Logo', 'louris' ),
            ),
        )
    )
);

/**
 * Site Logo
 */
$wp_customize->add_setting( 'site_logo_size_desktop', array(
	'default'           => 180,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );            

$wp_customize->add_setting( 'site_logo_size_tablet', array(
	'default'           => 100,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );

$wp_customize->add_setting( 'site_logo_size_mobile', array(
	'default'           => 100,
	'transport'         => 'postMessage',
	'sanitize_callback' => 'absint',
) );            


$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'site_logo_size',
	array(
		'label'         => esc_html__( 'Logo width', 'louris' ),
		'section'       => 'louris_section_hb_component__logo',
		'is_responsive' => 1,
		'settings'      => array(
			'size_desktop'      => 'site_logo_size_desktop',
			'size_tablet'       => 'site_logo_size_tablet',
			'size_mobile'       => 'site_logo_size_mobile',
		),
		'input_attrs' => array(
			'min'   => 0,
			'max'   => 500,
		),       
	)
) );

// Visibility
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_visibility_desktop',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_visibility_tablet',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_visibility_mobile',
    array(
        'default' 			=> 'visible',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control( 
    new Louris_Radio_Buttons( 
        $wp_customize, 
        'louris_section_hb_component__logo_visibility',
        array(
            'label'         => esc_html__( 'Visibility', 'louris' ),
            'section'       => 'louris_section_hb_component__logo',
            'is_responsive' => true,
            'settings' => array(
                'desktop' 		=> 'louris_section_hb_component__logo_visibility_desktop',
                'tablet' 		=> 'louris_section_hb_component__logo_visibility_tablet',
                'mobile' 		=> 'louris_section_hb_component__logo_visibility_mobile'
            ),
            'choices'       => array(
                'visible' => esc_html__( 'Visible', 'louris' ),
                'hidden'  => esc_html__( 'Hidden', 'louris' )
            ),
            'priority'      => 58
        )
    ) 
);

// Padding
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'louris_section_hb_component__logo_padding',
        array(
            'label'           	=> esc_html__( 'Wrapper Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_component__logo',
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
                'desktop' => 'louris_section_hb_component__logo_padding_desktop',
                'tablet'  => 'louris_section_hb_component__logo_padding_tablet',
                'mobile'  => 'louris_section_hb_component__logo_padding_mobile'
            ),
            'priority'	      	 => 72
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_section_hb_component__logo_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'louris_section_hb_component__logo_margin',
        array(
            'label'           	=> esc_html__( 'Wrapper Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_component__logo',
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
                'desktop' => 'louris_section_hb_component__logo_margin_desktop',
                'tablet'  => 'louris_section_hb_component__logo_margin_tablet',
                'mobile'  => 'louris_section_hb_component__logo_margin_mobile'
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

        if( $option_name === 'site_logo_size' ) {
            $wp_customize->get_setting( $option_name . '_desktop' )->default = 120;
        }
        
        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_component__logo';
        $wp_customize->get_control( $option_name )->priority = $priority;

        if( $option_name === 'site_icon' ) {
            $wp_customize->get_control( $option_name )->priority = 60;
        }
        
        $priority++;
    }
}

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound/ @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound