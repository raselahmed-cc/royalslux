<?php ///////////////COLOR
	$wp_customize->add_section( 'bwp-color' , array(
		'title'          => 'Wpbingo Color',
		'priority' => 1,
	));
	
	//---- gray dark
	$wp_customize->add_setting( 'gray_dark' , array(
		'default' => '#000000',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'refresh',
	));
	$wp_customize->add_control('gray_dark', array(
		'label'   => esc_html__('Gray dark','louris'),
		'section' => 'bwp-color',
		'type'    => 'color',
	));
	
	//---- theme color
	$wp_customize->add_setting( 'theme_color' , array(
		'default' => '#000000',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'refresh',
	));
	$wp_customize->add_control('theme_color', array(
		'label'   => esc_html__('Theme color','louris'),
		'section' => 'bwp-color',
		'type'    => 'color',
	));
	
	//---- text color
	$wp_customize->add_setting( 'text_color' , array(
		'default' => '#868686',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'refresh',
	));
	$wp_customize->add_control('text_color', array(
		'label'   => esc_html__('Text color','louris'),
		'section' => 'bwp-color',
		'type'    => 'color',
	));
	
	//---- button color
	$wp_customize->add_setting( 'button_color' , array(
		'default' => '#000000',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'refresh',
	));
	$wp_customize->add_control('button_color', array(
		'label'   => esc_html__('Button color','louris'),
		'section' => 'bwp-color',
		'type'    => 'color',
	));
	
	//---- border color
	$wp_customize->add_setting( 'border_color' , array(
		'default' => '#e9e9e9',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'refresh',
	));
	$wp_customize->add_control('border_color', array(
		'label'   => esc_html__('Border color','louris'),
		'section' => 'bwp-color',
		'type'    => 'color',
	));

	//---- hover color
	$wp_customize->add_setting( 'hover_color' , array(
		'default' => '#000000',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'refresh',
	));
	$wp_customize->add_control('hover_color', array(
		'label'   => esc_html__('Hover color','louris'),
		'section' => 'bwp-color',
		'type'    => 'color',
	));
