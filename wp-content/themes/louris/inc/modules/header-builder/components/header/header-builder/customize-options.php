<?php
/**
 * Header Builder
 */

// List of options we'll need to move.
$opts_to_move = array(
    'general' => array(
        'header_container',
		'contained_width',
		'enable_sticky_header',
        'sticky_header_type',
        'show_ajax_search',
        'limit_ajax_search'
    ),
    'style'   => array()
);

/**
 * Tabs (Layout / Design)
 * 
 */
$wp_customize->add_setting(
    'louris_section_hb_wrapper__header_builder_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_section_hb_wrapper__header_builder_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_wrapper',
            'controls_general'		=> wp_json_encode(
				array_merge(
					array(
						'#customize-control-louris_section_hb_wrapper__header_builder_goto_sections',
						'#customize-control-louris_section_hb_wrapper__header_builder_sticky_row',
						'#customize-control-mobile_breakpoint'
					),
					array_map( function( $name ){ return "#customize-control-$name"; }, $opts_to_move[ 'general' ] )
				)
            ),
            'controls_design'		=> wp_json_encode(
				array(
					'#customize-control-louris_section_hb_wrapper__header_builder_background_color',
					'#customize-control-louris_section_hb_wrapper__header_builder_background_image',
					'#customize-control-louris_section_hb_wrapper__header_builder_background_size',
					'#customize-control-louris_section_hb_wrapper__header_builder_background_position',
					'#customize-control-louris_section_hb_wrapper__header_builder_background_repeat',
					'#customize-control-louris_section_hb_wrapper__header_builder_padding'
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

// Header Section Shortcuts
$wp_customize->add_setting( 'louris_section_hb_wrapper__header_builder_goto_sections',
	array(
		'default'             => '',
		'sanitize_callback' => 'esc_attr'
	)
);
$wp_customize->add_control( new Louris_Text_Control( $wp_customize, 'louris_section_hb_wrapper__header_builder_goto_sections',
		array(
			'description' 	=> '
				<span class="customize-control-title" style="font-style: normal;">'. esc_html__( 'Global Header', 'louris' ) .'</span>
				<div class="customize-section-shortcuts">
					<a class="bwp-to-widget-area-link" href="javascript:wp.customize.section( \'louris_section_hb_presets\' ).focus();" data-goto-section="louris_section_hb_presets">' . esc_html__( 'Header Layouts', 'louris' ) . '<span class="dashicons dashicons-arrow-right-alt2"></span></a>
					<a class="bwp-to-widget-area-link" href="javascript:wp.customize.section( \'louris_section_hb_above_header_row\' ).focus();" data-goto-section="louris_section_hb_above_header_row">' . esc_html__( 'Top Row', 'louris' ) . '<span class="dashicons dashicons-arrow-right-alt2"></span></a>
					<a class="bwp-to-widget-area-link" href="javascript:wp.customize.section( \'louris_section_hb_main_header_row\' ).focus();" data-goto-section="louris_section_hb_main_header_row">' . esc_html__( 'Main Row', 'louris' ) . '<span class="dashicons dashicons-arrow-right-alt2"></span></a>
					<a class="bwp-to-widget-area-link" href="javascript:wp.customize.section( \'louris_section_hb_below_header_row\' ).focus();" data-goto-section="louris_section_hb_below_header_row">' . esc_html__( 'Bottom Row', 'louris' ) . '<span class="dashicons dashicons-arrow-right-alt2"></span></a>
					<a class="bwp-to-widget-area-link" href="javascript:wp.customize.section( \'louris_section_hb_toolbar_header_row\' ).focus();" data-goto-section="louris_section_hb_toolbar_header_row">' . esc_html__( 'Toolbar Row', 'louris' ) . '<span class="dashicons dashicons-arrow-right-alt2"></span></a>
					<a class="bwp-to-widget-area-link" href="javascript:wp.customize.section( \'louris_section_hb_mobile_offcanvas\' ).focus();" data-goto-section="louris_section_hb_mobile_offcanvas">' . esc_html__( 'Mobile Header', 'louris' ) . '<span class="dashicons dashicons-arrow-right-alt2"></span></a>
				</div>
			',
			'section' 		=> 'louris_section_hb_wrapper',
            'priority' 		=> 20
		)
	)
);

// Sticky Header Row
$wp_customize->add_setting( 
	'louris_section_hb_wrapper__header_builder_sticky_row', 
	array(
		'sanitize_callback' => 'louris_sanitize_select',
		'default' 			=> 'main-header-row'
	) 
);
$wp_customize->add_control( 
	'louris_section_hb_wrapper__header_builder_sticky_row', 
	array(
		'type' 		      => 'select',
		'label' 	      => esc_html__( 'Header Row To Sticky', 'louris' ),
		'choices'         => array(
            'all' 	            => esc_html__( 'All Rows', 'louris' ),
			'main-header-row' 	=> esc_html__( 'Main Row', 'louris' ),
            'below-header-row' 	=> esc_html__( 'Bottom Row', 'louris' )
		),
        'section' 	      => 'louris_section_hb_wrapper',
        'active_callback' => 'louris_sticky_header_enabled',
        'priority'        => 26
	) 
);

// Mobile breakpoint.
$wp_customize->add_setting( 'mobile_breakpoint', array(
	'default'           => 1024,
	'sanitize_callback' => 'absint',
) );            
$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'mobile_breakpoint',
	array(
		'label'           => esc_html__( 'Mobile Breakpoint', 'louris' ),
		'section'         => 'louris_section_hb_wrapper',
		'is_responsive'   => 0,
		'settings'        => array(
			'size_desktop'      => 'mobile_breakpoint',
		),
		'input_attrs'     => array(
			'min'   => 0,
			'max'   => 2000,
		),
		'priority'        => 20,
	)
) );

/**
 * Design (Tab Content)
 * 
 */

// Background Color
$wp_customize->add_setting(
	'louris_section_hb_wrapper__header_builder_background_color',
	array(
		'default'           => '',
		'sanitize_callback' => 'louris_sanitize_hex_rgba',
		'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
	new Louris_Alpha_Color(
		$wp_customize,
		'louris_section_hb_wrapper__header_builder_background_color',
		array(
			'label'         	=> esc_html__( 'Background color', 'louris' ),
			'section'       	=> 'louris_section_hb_wrapper',
			'priority'			=> 35
		)
	)
);

// Background Image
$wp_customize->add_setting( 
	'louris_section_hb_wrapper__header_builder_background_image',
	array(
		'default'           => '',
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh'
	) 
);
$wp_customize->add_control( 
	new WP_Customize_Media_Control( 
		$wp_customize, 
		'louris_section_hb_wrapper__header_builder_background_image',
		array(
			'label'           => __( 'Background Image', 'louris' ),
			'section'         => 'louris_section_hb_wrapper',
			'mime_type'       => 'image',
			'priority'	      => 35
		)
	)
);

// Background Size
$wp_customize->add_setting( 
	'louris_section_hb_wrapper__header_builder_background_size',
	array(
		'default'           => 'cover',
		'sanitize_callback' => 'louris_sanitize_select',
		'transport'         => 'postMessage'
	) 
);
$wp_customize->add_control( 
	'louris_section_hb_wrapper__header_builder_background_size',
	array(
		'type' 		      => 'select',
		'label' 	      => esc_html__( 'Background Size', 'louris' ),
		'choices'         => array(
			'cover'   => esc_html__( 'Cover', 'louris' ),
			'contain' => esc_html__( 'Contain', 'louris' )
		),
		'section' 	      => 'louris_section_hb_wrapper',
		'active_callback' => function(){ return get_theme_mod( 'louris_section_hb_wrapper__header_builder_background_image' ) ? true : false; },
		'priority'        => 35
	)
);

// Background Position
$wp_customize->add_setting( 
	'louris_section_hb_wrapper__header_builder_background_position',
	array(
		'default'           => 'center',
		'sanitize_callback' => 'louris_sanitize_select',
		'transport'         => 'postMessage'
	) 
);
$wp_customize->add_control( 
	'louris_section_hb_wrapper__header_builder_background_position',
	array(
		'type' 		      => 'select',
		'label' 	      => esc_html__( 'Background Position', 'louris' ),
		'choices'         => array(
			'top'    => esc_html__( 'Top', 'louris' ),
			'center' => esc_html__( 'Center', 'louris' ),
			'bottom' => esc_html__( 'Bottom', 'louris' )
		),
		'section' 	      => 'louris_section_hb_wrapper',
		'active_callback' => function(){ return get_theme_mod( 'louris_section_hb_wrapper__header_builder_background_image' ) ? true : false; },
		'priority'        => 35
	)
);

// Background Repeat
$wp_customize->add_setting( 
	'louris_section_hb_wrapper__header_builder_background_repeat',
	array(
		'default'           => 'no-repeat',
		'sanitize_callback' => 'louris_sanitize_select',
		'transport'         => 'postMessage'
	) 
);
$wp_customize->add_control( 
	'louris_section_hb_wrapper__header_builder_background_repeat',
	array(
		'type' 		      => 'select',
		'label' 	      => esc_html__( 'Background Repeat', 'louris' ),
		'choices'         => array(
			'no-repeat' => esc_html__( 'No Repeat', 'louris' ),
			'repeat'    => esc_html__( 'Repeat', 'louris' )
		),
		'section' 	      => 'louris_section_hb_wrapper',
		'active_callback' => function(){ return get_theme_mod( 'louris_section_hb_wrapper__header_builder_background_image' ) ? true : false; },
		'priority'        => 35
	)
);

// Padding
$wp_customize->add_setting( 
	'louris_section_hb_wrapper__header_builder_padding_desktop',
	array(
		'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
		'sanitize_callback' => 'louris_sanitize_text',
		'transport'         => 'postMessage'
	) 
);
$wp_customize->add_setting( 
	'louris_section_hb_wrapper__header_builder_padding_tablet',
	array(
		'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
		'sanitize_callback' => 'louris_sanitize_text',
		'transport'         => 'postMessage'
	) 
);
$wp_customize->add_setting( 
	'louris_section_hb_wrapper__header_builder_padding_mobile',
	array(
		'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
		'sanitize_callback' => 'louris_sanitize_text',
		'transport'         => 'postMessage'
	) 
);
$wp_customize->add_control( 
	new Louris_Dimensions_Control( 
		$wp_customize, 
		'louris_section_hb_wrapper__header_builder_padding',
		array(
			'label'           	=> __( 'Padding', 'louris' ),
			'section'         	=> 'louris_section_hb_wrapper',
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
				'desktop' => 'louris_section_hb_wrapper__header_builder_padding_desktop',
				'tablet'  => 'louris_section_hb_wrapper__header_builder_padding_tablet',
				'mobile'  => 'louris_section_hb_wrapper__header_builder_padding_mobile'
			),
			'priority'	      	 => 35
		)
	)
);

// Available Header Components Area
$wp_customize->add_setting( 'louris_section_hb_wrapper__header_builder_available_components',
	array(
		'default' 			=> '',
		'sanitize_callback' => 'esc_attr'
	)
);
$wp_customize->add_control( new Louris_Text_Control( $wp_customize, 'louris_section_hb_wrapper__header_builder_available_components',
		array(
			'description' 	=> '<span class="customize-control-title" style="font-style: normal;">'. esc_html__( 'Available Components', 'louris' ) .'</span><div class="bwp-available-components bwp-header-builder-available-components bwp-area"></div>',
			'section' 		=> 'louris_section_hb_wrapper',
            'priority' 		=> 40
		)
	)
);

// Available Header Mobile Components Area
$wp_customize->add_setting( 'louris_section_hb_wrapper__header_builder_available_mobile_components',
	array(
		'default' 			=> '',
		'sanitize_callback' => 'esc_attr'
	)
);
$wp_customize->add_control( new Louris_Text_Control( $wp_customize, 'louris_section_hb_wrapper__header_builder_available_mobile_components',
		array(
			'description' 	=> '<span class="customize-control-title" style="font-style: normal;">'. esc_html__( 'Available Components', 'louris' ) .'</span><div class="bwp-available-components bwp-header-builder-available-mobile-components bwp-area"></div>',
			'section' 		=> 'louris_section_hb_wrapper',
            'priority' 		=> 40
		)
	)
);


// Move existing options.
$priority = 25;
foreach( $opts_to_move as $control_tabs ) {
    foreach( $control_tabs as $option_name ) {

        if( $wp_customize->get_control( $option_name ) === NULL ) {
            continue;
        }

        $wp_customize->get_control( $option_name )->section  = 'louris_section_hb_wrapper';
        $wp_customize->get_control( $option_name )->priority = $priority;
        
        $priority++;
    }
}

/**
 * Header Presets Section
 * 
 */
$wp_customize->add_section(
	new Louris_Section_Hidden(
        $wp_customize,
		'louris_section_hb_presets',
		array(
			'title'       => esc_html__( 'Header Layouts', 'louris' ),
			'description' => esc_html__( 'Choose a header layout to start with.', 'louris' ),
			'panel'       => 'louris_panel_header'
		)
	)
);

$choices = louris_header_layouts();
$wp_customize->add_setting(
	'louris_section_hb_presets__header_preset_layout',
	array(
		'default'           => 'header_layout_1',
		'sanitize_callback' => 'sanitize_key',
        'transport'         => 'postMessage'
	)
);
$wp_customize->add_control(
	new Louris_Radio_Images(
		$wp_customize,
		'louris_section_hb_presets__header_preset_layout',
		array(
			'label'    	=> esc_html__( 'Layout', 'louris' ),
			'section'  	=> 'louris_section_hb_presets',
			'cols'		=> 1,
			'choices'  	=> $choices,
			'priority'	=> 20
		)
	)
);

// Header layout 1
$json_default1 = json_encode(array(
    'above_header_row' => array(
        'ID' => 'above_header_row',
        'desktop' => [[""], [""], [""]],
        'mobile' => [[""], [""], [""]],
        'mobile_offcanvas' => [[""]]
    ),
    'main_header_row' => array(
        'ID' => 'main_header_row',
        'desktop' => [["menu"], ["logo"], ["search_icon_text", "account_icon_text", "cart_icon"]],
        'mobile' => [["mobile_hamburger"], ["logo"], ["cart_icon"]],
        'mobile_offcanvas' => [["mobile_offcanvas_menu"]]
    ),
    'below_header_row' => array(
        'ID' => 'below_header_row',
        'desktop' => [[""], [""], [""]],
        'mobile' => [[], [], []],
        'mobile_offcanvas' => [[""]]
	),
	'toolbar_header_row' => array(
        'ID' => 'toolbar_header_row',
        'mobile' => [["shop_icon_text"], ["account_icon_text"], ["search_icon_text"], ["wishlist_icon_text"]]
    )
));

$wp_customize->add_setting(
    'louris_section_hb_presets__content_header_layout_1',
    array(
        'default' => $json_default1,
        'sanitize_callback' => 'louris_sanitize_text',
        'transport' => 'postMessage',
    )
);
$wp_customize->add_control('louris_section_hb_presets__content_header_layout_1', array(
	'label'   => esc_html__('Header layout 1','louris'),
	'section' => 'louris_section_hb_presets',
	'type'    => 'input',
));

// Header layout 2
$json_default2 = json_encode(array(
    'above_header_row' => array(
        'ID' => 'above_header_row',
        'desktop' => [["html"]],
        'mobile' => [[""], [""], [""]],
        'mobile_offcanvas' => [[""]]
    ),
    'main_header_row' => array(
        'ID' => 'main_header_row',
        'desktop' => [["logo"], ["menu"], ["search_icon_text", "account_icon_text", "cart_icon"]],
        'mobile' => [["mobile_hamburger"], ["logo"], ["cart_icon"]],
        'mobile_offcanvas' => [["mobile_offcanvas_menu"]]
    ),
    'below_header_row' => array(
        'ID' => 'below_header_row',
        'desktop' => [[""], [""], [""]],
        'mobile' => [[], [], []],
        'mobile_offcanvas' => [[""]]
	),
	'toolbar_header_row' => array(
        'ID' => 'toolbar_header_row',
        'mobile' => [["shop_icon_text"], ["account_icon_text"], ["search_icon_text"], ["wishlist_icon_text"]]
    )
));

$wp_customize->add_setting(
    'louris_section_hb_presets__content_header_layout_2',
    array(
        'default' => $json_default2,
        'sanitize_callback' => 'louris_sanitize_text',
        'transport' => 'postMessage',
    )
);
$wp_customize->add_control('louris_section_hb_presets__content_header_layout_2', array(
	'label'   => esc_html__('Header layout 2','louris'),
	'section' => 'louris_section_hb_presets',
	'type'    => 'input',
));

// Header layout 3
$json_default3 = json_encode(array(
    'above_header_row' => array(
        'ID' => 'above_header_row',
        'desktop' => [["html"]],
        'mobile' => [[""], [""], [""]],
        'mobile_offcanvas' => [[""]]
    ),
    'main_header_row' => array(
        'ID' => 'main_header_row',
        'desktop' => [["search_icon_text"], ["logo"], ["account_icon_text", "cart_icon"]],
        'mobile' => [["mobile_hamburger"], ["logo"], ["cart_icon"]],
        'mobile_offcanvas' => [["mobile_offcanvas_menu"]]
    ),
    'below_header_row' => array(
        'ID' => 'below_header_row',
        'desktop' => [["menu"]],
        'mobile' => [[], [], []],
        'mobile_offcanvas' => [[""]]
	),
	'toolbar_header_row' => array(
        'ID' => 'toolbar_header_row',
        'mobile' => [["shop_icon_text"], ["account_icon_text"], ["search_icon_text"], ["wishlist_icon_text"]]
    )
));

$wp_customize->add_setting(
    'louris_section_hb_presets__content_header_layout_3',
    array(
        'default' => $json_default3,
        'sanitize_callback' => 'louris_sanitize_text',
        'transport' => 'postMessage',
    )
);
$wp_customize->add_control('louris_section_hb_presets__content_header_layout_3', array(
	'label'   => esc_html__('Header layout 3','louris'),
	'section' => 'louris_section_hb_presets',
	'type'    => 'input',
));

// Header layout 4
$json_default4 = json_encode(array(
    'above_header_row' => array(
        'ID' => 'above_header_row',
        'desktop' => [[""]],
        'mobile' => [[""], [""], [""]],
        'mobile_offcanvas' => [[""]]
    ),
    'main_header_row' => array(
        'ID' => 'main_header_row',
        'desktop' => [["logo","menu"], ["search_icon_text" ,"account_icon_text", "cart_icon"]],
        'mobile' => [["mobile_hamburger"], ["logo"], ["cart_icon"]],
        'mobile_offcanvas' => [["mobile_offcanvas_menu"]]
    ),
    'below_header_row' => array(
        'ID' => 'below_header_row',
        'desktop' => [[]],
        'mobile' => [[], [], []],
        'mobile_offcanvas' => [[""]]
	),
	'toolbar_header_row' => array(
        'ID' => 'toolbar_header_row',
        'mobile' => [["shop_icon_text"], ["account_icon_text"], ["search_icon_text"], ["wishlist_icon_text"]]
    )
));

$wp_customize->add_setting(
    'louris_section_hb_presets__content_header_layout_4',
    array(
        'default' => $json_default4,
        'sanitize_callback' => 'louris_sanitize_text',
        'transport' => 'postMessage',
    )
);
$wp_customize->add_control('louris_section_hb_presets__content_header_layout_4', array(
	'label'   => esc_html__('Header layout 4','louris'),
	'section' => 'louris_section_hb_presets',
	'type'    => 'input',
));

// Header layout 5
$json_default5 = json_encode(array(
    'above_header_row' => array(
        'ID' => 'above_header_row',
        'desktop' => [[""]],
        'mobile' => [[""], [""], [""]],
        'mobile_offcanvas' => [[""]]
    ),
    'main_header_row' => array(
        'ID' => 'main_header_row',
        'desktop' => [["logo","menu"], ["search_icon_text" ,"account_icon_text", "cart_icon"]],
        'mobile' => [["mobile_hamburger"], ["logo"], ["cart_icon"]],
        'mobile_offcanvas' => [["mobile_offcanvas_menu"]]
    ),
    'below_header_row' => array(
        'ID' => 'below_header_row',
        'desktop' => [[]],
        'mobile' => [[], [], []],
        'mobile_offcanvas' => [[""]]
	),
	'toolbar_header_row' => array(
        'ID' => 'toolbar_header_row',
        'mobile' => [["shop_icon_text"], ["account_icon_text"], ["search_icon_text"], ["wishlist_icon_text"]]
    )
));

$wp_customize->add_setting(
    'louris_section_hb_presets__content_header_layout_5',
    array(
        'default' => $json_default5,
        'sanitize_callback' => 'louris_sanitize_text',
        'transport' => 'postMessage',
    )
);
$wp_customize->add_control('louris_section_hb_presets__content_header_layout_5', array(
	'label'   => esc_html__('Header layout 5','louris'),
	'section' => 'louris_section_hb_presets',
	'type'    => 'input',
));