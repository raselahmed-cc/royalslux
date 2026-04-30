<?php
/**
 * Header Customizer options
 */

/**
 * Mobile Header
 */
$wp_customize->add_section(
	'louris_section_mobile_header',
	array(
		'title'      => esc_html__( 'Mobile header', 'louris'),
		'panel'      => 'louris_panel_header',
	)
);

$wp_customize->add_setting(
	'header_offcanvas_mode',
	array(
		'default'           => 'layout1',
		'sanitize_callback' => 'sanitize_key',
	)
);
$wp_customize->add_control(
	new Louris_Radio_Images(
		$wp_customize,
		'header_offcanvas_mode',
		array(
			'label'     => esc_html__( 'Offcanvas mode', 'louris' ),
			'section'   => 'louris_section_mobile_header',
			'cols'      => 2,
			'choices'  => array(
				'layout1' => array(
					'label' => esc_html__( 'Layout 1', 'louris' ),
					'url'   => '%s/assets/images/canvas-menu/canvas_menu_1.jpg',
				),
				'layout2' => array(
					'label' => esc_html__( 'Layout 2', 'louris' ),
					'url'   => '%s/assets/images/canvas-menu/canvas_menu_2.jpg',
				),  
			),
			'priority'  => 80,
		)
	)
);

$wp_customize->add_setting( 'mobile_menu_alignment',
	array(
		'default'           => 'left',
		'sanitize_callback' => 'louris_sanitize_text',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control( new Louris_Radio_Buttons( $wp_customize, 'mobile_menu_alignment',
	array(
		'label'   => esc_html__( 'Link alignment', 'louris' ),
		'section' => 'louris_section_mobile_header',
		'choices' => array(
			'left'      => '<svg width="16" height="13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h10v1H0zM0 4h16v1H0zM0 8h10v1H0zM0 12h16v1H0z"/></svg>',
			'center'    => '<svg width="16" height="13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 0h10v1H3zM0 4h16v1H0zM3 8h10v1H3zM0 12h16v1H0z"/></svg>',
			'right'     => '<svg width="16" height="13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 0h10v1H6zM0 4h16v1H0zM6 8h10v1H6zM0 12h16v1H0z"/></svg>',
		),
		'priority'  => 140,
	)
) );

$wp_customize->add_setting(
	'mobile_menu_link_separator',
	array(
		'default'           => 0,
		'sanitize_callback' => 'louris_sanitize_checkbox',
	)
);
$wp_customize->add_control(
	new Louris_Toggle_Control(
		$wp_customize,
		'mobile_menu_link_separator',
		array(
			'label'             => esc_html__( 'Link separator', 'louris' ),
			'section'           => 'louris_section_mobile_header',
			'priority'          => 150,
		)
	)
);

$wp_customize->add_setting( 'mobile_menu_link_spacing', array(
	'default'           => 20,
	'sanitize_callback' => 'absint',
	'transport'         => 'postMessage',
) );            

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'mobile_menu_link_spacing',
	array(
		'label'         => esc_html__( 'Link spacing', 'louris' ),
		'section'       => 'louris_section_mobile_header',
		'is_responsive' => 0,
		'settings'      => array(
			'size_desktop'      => 'mobile_menu_link_spacing',
		),
		'input_attrs' => array(
			'min'   => 0,
			'max'   => 50,
			'step'  => 1,
		),
		'priority'  => 160,
	)
) );

$wp_customize->add_setting( 'mobile_menu_elements_spacing', array(
	'default'           => 20,
	'sanitize_callback' => 'absint',
	'transport'         => 'postMessage',
) );            

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'mobile_menu_elements_spacing',
	array(
		'label'         => esc_html__( 'Elements spacing', 'louris' ),
		'section'       => 'louris_section_mobile_header',
		'is_responsive' => 0,
		'settings'      => array(
			'size_desktop'      => 'mobile_menu_elements_spacing',
		),
		'input_attrs' => array(
			'min'   => 0,
			'max'   => 200,
			'step'  => 1,
		),
		'priority'  => 161,
	)
) );

/**
 * Styling
 */
$wp_customize->add_setting( 'mobile_header_bar_title',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_attr',
	)
);

$wp_customize->add_control( new Louris_Text_Control( $wp_customize, 'mobile_header_bar_title',
		array(
			'label'         => esc_html__( 'Menu bar', 'louris' ),
			'section'       => 'louris_section_mobile_header',
			'priority'      => 180,
		)
	)
);
$wp_customize->add_setting(
	'mobile_header_background',
	array(
		'default'           => '#fff',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'mobile_header_background',
		array(
			'label'             => esc_html__( 'Background color', 'louris' ),
			'section'           => 'louris_section_mobile_header',
			'priority'          => 190,
		)
	)
);

$wp_customize->add_setting(
	'mobile_header_color',
	array(
		'default'           => '#212121',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'mobile_header_color',
		array(
			'label'             => esc_html__( 'Text color', 'louris' ),
			'section'           => 'louris_section_mobile_header',
			'priority'          => 200,
		)
	)
);

$wp_customize->add_setting( 'mobile_header_padding', array(
	'default'           => 15,
	'sanitize_callback' => 'absint',
	'transport'         => 'postMessage',
) );            

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'mobile_header_padding',
	array(
		'label'         => esc_html__( 'Top&amp;bottom padding', 'louris' ),
		'section'       => 'louris_section_mobile_header',
		'is_responsive' => 0,
		'settings'      => array(
			'size_desktop'      => 'mobile_header_padding',
		),
		'input_attrs' => array(
			'min'   => 0,
			'max'   => 50,
			'step'  => 1,
		),
		'priority'  => 210,
	)
) );

$wp_customize->add_setting( 'mobile_header_offcanvas_title',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_attr',
	)
);

$wp_customize->add_control( new Louris_Text_Control( $wp_customize, 'mobile_header_offcanvas_title',
		array(
			'label'         => esc_html__( 'Offcanvas menu', 'louris' ),
			'section'       => 'louris_section_mobile_header',
			'priority'      => 230,
		)
	)
);

$wp_customize->add_setting(
	'offcanvas_menu_background',
	array(
		'default'           => '#fff',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'offcanvas_menu_background',
		array(
			'label'             => esc_html__( 'Background color', 'louris' ),
			'section'           => 'louris_section_mobile_header',
			'priority'          => 240,
		)
	)
);

$wp_customize->add_setting(
	'offcanvas_menu_color',
	array(
		'default'           => '#212121',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'offcanvas_menu_color',
		array(
			'label'             => esc_html__( 'Color', 'louris' ),
			'section'           => 'louris_section_mobile_header',
			'priority'          => 250,
		)
	)
);

$wp_customize->add_setting( 'mobile_header_separator_title',
	array(
		'default'           => '',
		'sanitize_callback' => 'esc_attr',
	)
);

$wp_customize->add_control( new Louris_Text_Control( $wp_customize, 'mobile_header_separator_title',
		array(
			'label'         => esc_html__( 'Link separator', 'louris' ),
			'section'       => 'louris_section_mobile_header',
			'priority'      => 270,
		)
	)
);

$wp_customize->add_setting( 'mobile_header_separator_width', array(
	'default'           => 1,
	'sanitize_callback' => 'absint',
	'transport'         => 'postMessage',
) );            

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'mobile_header_separator_width',
	array(
		'label'         => esc_html__( 'Separator size', 'louris' ),
		'section'       => 'louris_section_mobile_header',
		'is_responsive' => 0,
		'settings'      => array(
			'size_desktop'      => 'mobile_header_separator_width',
		),
		'input_attrs' => array(
			'min'   => 0,
			'max'   => 50,
			'step'  => 1,
		),
		'priority'  => 280,
	)
) );

$wp_customize->add_setting(
	'link_separator_color',
	array(
		'default'           => '#eee',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage',
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'link_separator_color',
		array(
			'label'             => esc_html__( 'Separator color', 'louris' ),
			'section'           => 'louris_section_mobile_header',
			'priority'          => 290,
		)
	)
);