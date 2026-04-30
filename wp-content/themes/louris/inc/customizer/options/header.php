<?php
/**
 * Header Customizer options
 */

$wp_customize->add_panel(
	'louris_panel_header',
	array(
		'title'       => esc_html__( 'Wpbingo Header', 'louris' ),
		'description' => esc_html__( 'Build your own header or choose from layout options.', 'louris' ),
		'priority'    => 15,
	)
);

/**
 * Main header
 */
$wp_customize->add_section(
	'louris_section_main_header',
	array(
		'title'      => esc_html__( 'Main header', 'louris'),
		'panel'      => 'louris_panel_header',
	)
);

$wp_customize->add_setting(
	'louris_main_header_tabs',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_attr',
	)
);
$wp_customize->add_control(
	new Louris_Tab_Control (
		$wp_customize,
		'louris_main_header_tabs',
		array(
			'label'                 => '',
			'section'               => 'louris_section_main_header',
			'controls_general'      => wp_json_encode( array( '#customize-control-header_container','#customize-control-show_ajax_search', '#customize-control-enable_sticky_header', '#customize-control-sticky_header_type', '#customize-control-header_html_content_title', '#customize-control-header_html_content', '#customize-control-header_button_text', '#customize-control-header_button_link', '#customize-control-header_button_class', '#customize-control-header_button_newtab', '#customize-control-header_contact_mail', '#customize-control-header_contact_phone' ) ),
			'controls_design'       => wp_json_encode( array( '#customize-control-main_header_submenu', '#customize-control-main_header_submenu_background', '#customize-control-main_header', '#customize-control-main_header_sticky_active_title_1', '#customize-control-main_header_sticky_active', '#customize-control-main_header_sticky_active_submenu_background_color', '#customize-control-main_header_sticky_active_submenu_color', '#customize-control-main_header_sticky_active_submenu_color_hover' ) ),
		)
	)
);

$wp_customize->add_setting(
	'enable_sticky_header',
	array(
		'default'           => 0,
		'sanitize_callback' => 'louris_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	new Louris_Toggle_Control(
		$wp_customize,
		'enable_sticky_header',
		array(
			'label'             => esc_html__( 'Enable sticky header', 'louris' ),
			'section'           => 'louris_section_main_header',
			'priority'          => 21,
		)
	)
);

$wp_customize->add_setting( 'sticky_header_type',
	array(
		'default'           => 'always',
		'sanitize_callback' => 'louris_sanitize_text',
	)
);
$wp_customize->add_control( new Louris_Radio_Buttons( $wp_customize, 'sticky_header_type',
	array(
		'label'         => esc_html__( 'Sticky header type', 'louris' ),
		'section' => 'louris_section_main_header',
		'choices' => array(
			'always'        => esc_html__( 'Always Sticky', 'louris' ),
			'scrolltop'     => esc_html__( 'Scroll Back', 'louris' ),
		),
		'active_callback' => 'louris_callback_sticky_header',
		'priority'        => 21,
	)
) );

//General
$wp_customize->add_setting( 'header_container',
	array(
		'default'           => 'container-fluid',
		'sanitize_callback' => 'louris_sanitize_text',
	)
);
$wp_customize->add_control( new Louris_Radio_Buttons( $wp_customize, 'header_container',
	array(
		'label'         => esc_html__( 'Container type', 'louris' ),
		'section' => 'louris_section_main_header',
		'choices' => array(
			'container'         => esc_html__( 'Contained', 'louris' ),
			'container-fluid'   => esc_html__( 'Full-width', 'louris' ),
		),
		'priority'        => 60,
	)
) );

$wp_customize->add_setting( 'contained_width', array(
    'default'           => 1890,
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'contained_width',
    array(
        'label'           => esc_html__( 'Contained Width', 'louris' ),
        'section'         => 'louris_section_main_header',
        'is_responsive'   => 0,
        'settings'        => array(
            'size_desktop' => 'contained_width',
        ),
        'input_attrs'     => array(
            'min'   => 1200,
            'max'   => 2000,
        ),
        'priority'        => 61,
        'active_callback' => function() use ( $wp_customize ) {
            return $wp_customize->get_setting( 'header_container' )->value() === 'container';
        },
    )
) );

// HTML field content title
$wp_customize->add_setting( 
	'header_html_content_title',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_attr',
	)
);
$wp_customize->add_control( 
	new Louris_Text_Control( 
		$wp_customize, 
		'header_html_content_title',
		array(
			'label'           => esc_html__( 'HTML Content', 'louris' ),
			'section'         => 'louris_section_main_header',
			'priority'        => 221,
		)
	)
);

// HTML field content
$wp_customize->add_setting(
	'header_html_content',
	array(
		'sanitize_callback' => 'louris_sanitize_text',
		'default'           => '',
	)       
);
$wp_customize->add_control( 
	'header_html_content', 
	array(
		'label'           => '',
		'type'            => 'textarea',
		'section'         => 'louris_section_main_header',
		'priority'        => 221,
	) 
);

//Button

$wp_customize->add_setting(
	'header_button_text',
	array(
		'sanitize_callback' => 'louris_sanitize_text',
		'default'           => esc_html__( 'Click me', 'louris' ),
	)       
);
$wp_customize->add_control( 'header_button_text', array(
	'label'       => esc_html__( 'Button text', 'louris' ),
	'type'        => 'text',
	'section'     => 'louris_section_main_header',
	'priority'     => 250,
) );

$wp_customize->add_setting(
	'header_button_link',
	array(
		'sanitize_callback' => 'esc_url_raw',
		'default'           => '#',
	)       
);
$wp_customize->add_control( 'header_button_link', array(
	'label'       => esc_html__( 'Button link', 'louris' ),
	'type'        => 'text',
	'section'     => 'louris_section_main_header',
	'priority'          => 260,
) );

$wp_customize->add_setting(
	'header_button_class',
	array(
		'sanitize_callback' => 'esc_attr',
		'default'           => '',
	)       
);
$wp_customize->add_control( 'header_button_class', array(
	'label'       => esc_html__( 'Button Class', 'louris' ),
	'type'        => 'text',
	'section'     => 'louris_section_main_header',
	'priority'          => 260,
) );

$wp_customize->add_setting(
	'header_button_newtab',
	array(
		'default'           => 0,
		'sanitize_callback' => 'louris_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	new Louris_Toggle_Control(
		$wp_customize,
		'header_button_newtab',
		array(
			'label'             => esc_html__( 'Open in a new tab?', 'louris' ),
			'section'           => 'louris_section_main_header',
			'priority'          => 270,
		)
	)
);

//Contact info

$wp_customize->add_setting(
	'header_contact_mail',
	array(
		'sanitize_callback' => 'louris_sanitize_text',
		'default'           => esc_html__( 'office@example.org', 'louris' ),
	)       
);
$wp_customize->add_control( 'header_contact_mail', array(
	'label'       => esc_html__( 'Email address', 'louris' ),
	'type'        => 'text',
	'section'     => 'louris_section_main_header',
	'priority'          => 300,
) );

$wp_customize->add_setting(
	'header_contact_phone',
	array(
		'sanitize_callback' => 'louris_sanitize_text',
		'default'           => esc_html__( '111222333', 'louris' ),
	)       
);
$wp_customize->add_control( 'header_contact_phone', array(
	'label'       => esc_html__( 'Phone number', 'louris' ),
	'type'        => 'text',
	'section'     => 'louris_section_main_header',
	'priority'          => 310,
) );

// Show Ajax Search
$wp_customize->add_setting(
	'show_ajax_search',
	array(
		'default'           => true,
		'sanitize_callback' => 'louris_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	new Louris_Toggle_Control(
		$wp_customize,
		'show_ajax_search',
		array(
			'label'             => esc_html__( 'Show Ajax Search', 'louris' ),
			'section'           => 'louris_section_main_header',
			'priority'          => 24,
		)
	)
);
$wp_customize->add_setting('limit_ajax_search', array(
    'default'           => 6,
    'sanitize_callback' => 'absint',
));

$wp_customize->add_control('limit_ajax_search', array(
    'type'        => 'number',
    'section'     => 'louris_section_main_header',
    'label'       => esc_html__('Limit of Result Search', 'louris'),
    'input_attrs' => array(
        'min' => 1,
        'max' => 100,
    ),
    'active_callback' => 'louris_limit_search_enabled',
    'priority'          => 26,
));

/**
 * Styling
 */
$wp_customize->add_setting(
	'main_header_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_setting(
	'main_header_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Color_Group(
		$wp_customize,
		'main_header',
		array(
			'label'    => esc_html__( 'Text Color', 'louris' ),
			'section'  => 'louris_section_main_header',
			'settings' => array(
				'normal' => 'main_header_color',
				'hover'  => 'main_header_color_hover',
			),
			'priority' => 330,
		)
	)
);


$wp_customize->add_setting(
	'main_header_submenu_background',
	array(
		'default'           => '#ffffff',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'main_header_submenu_background',
		array(
			'label'             => esc_html__( 'Submenu background', 'louris' ),
			'section'           => 'louris_section_main_header',
			'priority'          => 360,
		)
	)
);

$wp_customize->add_setting(
	'main_header_submenu_color',
	array(
		'default'           => '#878787',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_setting(
	'main_header_submenu_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Color_Group(
		$wp_customize,
		'main_header_submenu',
		array(
			'label'    => esc_html__( 'Submenu Color', 'louris' ),
			'section'  => 'louris_section_main_header',
			'settings' => array(
				'normal' => 'main_header_submenu_color',
				'hover'  => 'main_header_submenu_color_hover',
			),
			'priority' => 370,
		)
	)
);

$wp_customize->add_setting( 
	'main_header_sticky_active_title_1',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_attr',
	)
);
$wp_customize->add_control( 
	new Louris_Text_Control( 
		$wp_customize, 
		'main_header_sticky_active_title_1',
		array(
			'label'           => esc_html__( 'Sticky Header Active State', 'louris' ),
			'section'         => 'louris_section_main_header',
			'active_callback' => 'louris_callback_sticky_header',
			'priority'        => 440,
		)
	)
);

$wp_customize->add_setting(
	'main_header_sticky_active_color',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_setting(
	'main_header_sticky_active_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Color_Group(
		$wp_customize,
		'main_header_sticky_active',
		array(
			'label'    => esc_html__( 'Text Color', 'louris' ),
			'section'  => 'louris_section_main_header',
			'settings' => array(
				'normal' => 'main_header_sticky_active_color',
				'hover'  => 'main_header_sticky_active_color_hover',
			),
			'active_callback' => 'louris_callback_sticky_header',
			'priority' => 440,
		)
	)
);

$wp_customize->add_setting(
	'main_header_sticky_active_submenu_background_color',
	array(
		'default'           => '#ffffff',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'main_header_sticky_active_submenu_background_color',
		array(
			'label'             => esc_html__( 'Submenu Background', 'louris' ),
			'section'           => 'louris_section_main_header',
			'active_callback'   => 'louris_callback_sticky_header',
			'priority'          => 560,
		)
	)
);

$wp_customize->add_setting(
	'main_header_sticky_active_submenu_color',
	array(
		'default'           => '#878787',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_setting(
	'main_header_sticky_active_submenu_color_hover',
	array(
		'default'           => '#000000',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Color_Group(
		$wp_customize,
		'main_header_sticky_active_submenu',
		array(
			'label'    => esc_html__( 'Submenu Text Color', 'louris' ),
			'section'  => 'louris_section_main_header',
			'settings' => array(
				'normal' => 'main_header_sticky_active_submenu_color',
				'hover'  => 'main_header_sticky_active_submenu_color_hover',
			),
			'active_callback' => 'louris_callback_sticky_header',
			'priority' => 560,
		)
	)
);