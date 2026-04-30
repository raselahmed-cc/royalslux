<?php
/**
 * Desktop Controls
 */
$default_content = '{"above_header_row":{"ID":"above_header_row","desktop":[[],[],[]],"mobile":[[],[],[]],"mobile_offcanvas":[[]]},"main_header_row":{"ID":"main_header_row","desktop":[["logo", "menu"],["search", "cart", "wishlist", "cart"]],"mobile":[["mobile_hamburger"],["logo"],["search"]],"mobile_offcanvas":[["mobile_offcanvas_menu"]]},"below_header_row":{"ID":"below_header_row","desktop":[[],[],[]],"mobile":[[],[],[]],"mobile_offcanvas":[[]]}}';
$header_layout        = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');
$header_row = get_theme_mod('louris_section_hb_presets__content_'.$header_layout, $default_content);
$header_content = json_decode($header_row);
foreach( $header_content as $row ) {
	if($row->ID == 'above_header_row'){
		$label = esc_html__( 'Top Row', 'louris' );
	}else if($row->ID == 'main_header_row'){
		$label = esc_html__( 'Main Row', 'louris' );
	}else if($row->ID == 'below_header_row'){
		$label = esc_html__( 'Bottom Row', 'louris' );
	}
    $wp_customize->add_setting(
        'louris_header_row__'.$row->ID,
        array(
            'default'           => json_encode($row),
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        )
    );
    $wp_customize->add_control(
        'louris_header_row__'.$row->ID,
        array(
            'type'     => 'text',
            'label'    => esc_html( $label ),
            'section'  => 'louris_section_hb_'.$row->ID,
            'settings' => 'louris_header_row__' . $row->ID,
            'priority' => 10
        )
    );
    // Selective Refresh
    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial(
            'louris_header_row__' . $row->ID,
            array(
                'selector'        => '.bwp-desktop .bwp-rows .bwp-' . $row->ID,
                'render_callback' => function() use( $row ) {
                    $this->rows_callback( $row, $row->ID, 'desktop',$header_layout );
                },
            )
        );
    }

    $wp_customize->add_setting(
        'louris_header_row__' . $row->ID . '_tabs',
        array(
            'default'           => '',
            'sanitize_callback' => 'esc_attr'
        )
    );
    $wp_customize->add_control(
        new Louris_Tab_Control (
            $wp_customize,
            'louris_header_row__' . $row->ID . '_tabs',
            array(
                'label' 				=> '',
                'section'       		=> 'louris_section_hb_'.$row->ID,
                'controls_general'		=> wp_json_encode( array( 
                    '#customize-control-louris_header_row__mobile_above_header_row',
                    '#customize-control-louris_header_row__mobile_main_header_row',
                    '#customize-control-louris_header_row__mobile_below_header_row',
                    '#customize-control-louris_header_row__' . $row->ID ,
                    '#customize-control-louris_header_row__' . $row->ID . '_height',
                    '#customize-control-louris_header_row__' . $row->ID . '_columns',
                    '#customize-control-louris_header_row__' . $row->ID . '_columns_layout',
                    '#customize-control-louris_header_row__' . $row->ID . '_available_columns'
                ) ),
                'controls_design'		=> wp_json_encode( array( 
                    '#customize-control-louris_header_row__' . $row->ID . '_background_color',
                    '#customize-control-louris_header_row__' . $row->ID . '_divider2',
                    '#customize-control-louris_header_row__' . $row->ID . '_background_image',
                    '#customize-control-louris_header_row__' . $row->ID . '_background_size',
                    '#customize-control-louris_header_row__' . $row->ID . '_background_position',
                    '#customize-control-louris_header_row__' . $row->ID . '_background_repeat',
                    '#customize-control-louris_header_row__' . $row->ID . '_border_bottom',
                    '#customize-control-louris_header_row__' . $row->ID . '_border_bottom_color',
                    '#customize-control-louris_header_row__' . $row->ID . '_padding',
                    '#customize-control-louris_header_row__' . $row->ID . '_margin',

                    // Stiky Active State
                    '#customize-control-louris_header_row__' . $row->ID . '_sticky_divider1',
                    '#customize-control-louris_header_row__' . $row->ID . '_sticky_title',
                    '#customize-control-louris_header_row__' . $row->ID . '_sticky_background_color',
                    '#customize-control-louris_header_row__' . $row->ID . '_sticky_border_bottom_color'
                ) ),
                'priority' 				=> 20
            )
        )
    );

    /**
     * General
     */

    // Height.
    $wp_customize->add_setting( 'louris_header_row__' . $row->ID . '_height_desktop', array(
        'default'   		=> 100,
        'transport'			=> 'postMessage',
        'sanitize_callback' => 'absint'
    ) );			
    $wp_customize->add_setting( 'louris_header_row__' . $row->ID . '_height_tablet', array(
        'default'   		=> 100,
        'transport'			=> 'postMessage',
        'sanitize_callback' => 'absint'
    ) );
    $wp_customize->add_setting( 'louris_header_row__' . $row->ID . '_height_mobile', array(
        'default'   		=> 100,
        'transport'			=> 'postMessage',
        'sanitize_callback' => 'absint'
    ) );			
    
    $wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'louris_header_row__' . $row->ID . '_height',
        array(
            'label' 		=> esc_html__( 'Height', 'louris' ),
            'section' 		=> 'louris_section_hb_'.$row->ID,
            'is_responsive'	=> 1,
            'settings' 		=> array (
                'size_desktop' 		=> 'louris_header_row__' . $row->ID . '_height_desktop',
                'size_tablet' 		=> 'louris_header_row__' . $row->ID . '_height_tablet',
                'size_mobile' 		=> 'louris_header_row__' . $row->ID . '_height_mobile',
            ),
            'input_attrs' => array (
                'min'	=> 0,
                'max'	=> 500
            ),
            'priority'              => 30
        )
    ) );

    // Columns.
    $wp_customize->add_setting( 'louris_header_row__' . $row->ID . '_columns_desktop',
        array(
            'default' 			=> '3',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        )
    );
    $wp_customize->add_setting( 'louris_header_row__' . $row->ID . '_columns_tablet',
        array(
            'default' 			=> '3',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        )
    );
    $wp_customize->add_control( new Louris_Radio_Buttons( $wp_customize, 'louris_header_row__' . $row->ID . '_columns',
        array(
            'label'         => esc_html__( 'Columns', 'louris' ),
            'section'       => 'louris_section_hb_'.$row->ID,
            'is_responsive' => true,
            'settings' 		=> array (
                'desktop' 		=> 'louris_header_row__' . $row->ID . '_columns_desktop',
                'tablet' 		=> 'louris_header_row__' . $row->ID . '_columns_tablet'
            ),
            'choices'       => array(
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5',
                '6' => '6'
            ),
            'priority'      => 35
        )
    ) );

    // Available Columns.
    $devices = array( 'desktop', 'tablet' );
    $desc    = '';
    foreach( $devices as $device ) {
        $desc .= '<div class="bwp-available-columns bwp-available-columns-'. esc_attr( $device ) .'">';
            $desc .= '<span class="customize-control-title bwp-columns-control-title" style="font-style: normal;">'. esc_html__( 'Available Columns', 'louris' ) .'</span>';
            $desc .= '<div class="bwp-available-columns-items-wrapper">';
            for( $i=1;$i<=6;$i++ ) {
                $col_section_id = 'louris_header_row__' . $row->ID . '_column' . $i;

                $desc .= '<a class="bwp-available-columns-item" href="#" data-column="'. absint( $i ) .'" onClick="wp.customize.section(\''. esc_js( $col_section_id ) .'\').focus()">'. /* translators: 1: column number. */ sprintf( esc_html__( 'Column %s', 'louris' ), absint( $i ) ) .'<span class="dashicons dashicons-arrow-right-alt2"></span></a>';
            }
            $desc .= '</div>';
        $desc .= '</div>';
    }

    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_available_columns',
        array(
            'default' 			=> '',
            'sanitize_callback' => 'esc_attr'
        )
    );
    $wp_customize->add_control( 
        new Louris_Text_Control( 
            $wp_customize, 
            'louris_header_row__' . $row->ID . '_available_columns',
            array(
                'description' 	=> $desc,
                'section' 		=> 'louris_section_hb_'.$row->ID,
                'priority' 		=> 37
            )
        )
    );

    /**
     * Styling
     */

    // Background.
    $wp_customize->add_setting(
        'louris_header_row__' . $row->ID . '_background_color',
        array(
            'default'           => '#FFF',
            'sanitize_callback' => 'louris_sanitize_hex_rgba',
            'transport'         => 'postMessage'
        )
    );
    $wp_customize->add_control(
        new Louris_Alpha_Color(
            $wp_customize,
            'louris_header_row__' . $row->ID . '_background_color',
            array(
                'label'         	=> esc_html__( 'Background Color', 'louris' ),
                'section'       	=> 'louris_section_hb_'.$row->ID,
                'priority'			=> 32
            )
        )
    );

    // Background Image
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_background_image',
        array(
            'default'           => '',
            'sanitize_callback' => 'absint',
            'transport'         => 'refresh'
        ) 
    );
    $wp_customize->add_control( 
        new WP_Customize_Media_Control( 
            $wp_customize, 
            'louris_header_row__' . $row->ID . '_background_image',
            array(
                'label'           => __( 'Background Image', 'louris' ),
                'section'         => 'louris_section_hb_'.$row->ID,
                'mime_type'       => 'image',
                'priority'	      => 32
            )
        )
    );

    // Background Size
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_background_size',
        array(
            'default'           => 'cover',
            'sanitize_callback' => 'louris_sanitize_select',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_control( 
        'louris_header_row__' . $row->ID . '_background_size',
        array(
            'type' 		      => 'select',
            'label' 	      => esc_html__( 'Background Size', 'louris' ),
            'choices'         => array(
                'cover'   => esc_html__( 'Cover', 'louris' ),
                'contain' => esc_html__( 'Contain', 'louris' )
            ),
            'section' 	      => 'louris_section_hb_'.$row->ID,
            'active_callback' => function() use ( $row ){ return get_theme_mod( 'louris_header_row__' . $row->ID . '_background_image' ) ? true : false; },
            'priority'        => 32
        )
    );

    // Background Position
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_background_position',
        array(
            'default'           => 'center',
            'sanitize_callback' => 'louris_sanitize_select',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_control( 
        'louris_header_row__' . $row->ID . '_background_position',
        array(
            'type' 		      => 'select',
            'label' 	      => esc_html__( 'Background Position', 'louris' ),
            'choices'         => array(
                'top'    => esc_html__( 'Top', 'louris' ),
                'center' => esc_html__( 'Center', 'louris' ),
                'bottom' => esc_html__( 'Bottom', 'louris' )
            ),
            'section' 	      => 'louris_section_hb_'.$row->ID,
            'active_callback' => function() use ( $row ){ return get_theme_mod( 'louris_header_row__' . $row->ID . '_background_image' ) ? true : false; },
            'priority'        => 32
        )
    );

    // Background Repeat
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_background_repeat',
        array(
            'default'           => 'no-repeat',
            'sanitize_callback' => 'louris_sanitize_select',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_control( 
        'louris_header_row__' . $row->ID . '_background_repeat',
        array(
            'type' 		      => 'select',
            'label' 	      => esc_html__( 'Background Repeat', 'louris' ),
            'choices'         => array(
                'no-repeat' => esc_html__( 'No Repeat', 'louris' ),
                'repeat'    => esc_html__( 'Repeat', 'louris' )
            ),
            'section' 	      => 'louris_section_hb_'.$row->ID,
            'active_callback' => function() use ( $row ){ return get_theme_mod( 'louris_header_row__' . $row->ID . '_background_image' ) ? true : false; },
            'priority'        => 32
        )
    );

    // Border Bottom.
    $wp_customize->add_setting( 'louris_header_row__' . $row->ID . '_border_bottom_desktop', array(
        'default'   		=> 1,
        'transport'			=> 'postMessage',
        'sanitize_callback' => 'absint'
    ) );						
    $wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'louris_header_row__' . $row->ID . '_border_bottom',
        array(
            'label' 		=> esc_html__( 'Border Bottom Size', 'louris' ),
            'section' 		=> 'louris_section_hb_'.$row->ID,
            'is_responsive'	=> 0,
            'settings' 		=> array (
                'size_desktop' 		=> 'louris_header_row__' . $row->ID . '_border_bottom_desktop'
            ),
            'input_attrs' => array (
                'min'	=> 0,
                'max'	=> 10
            ),
            'priority'              => 34
        )
    ) );

    // Border Bottom Color.
    $wp_customize->add_setting(
        'louris_header_row__' . $row->ID . '_border_bottom_color',
        array(
            'default'           => '#EAEAEA',
            'sanitize_callback' => 'louris_sanitize_hex_rgba',
            'transport'         => 'refresh'
        )
    );
    $wp_customize->add_control(
        new Louris_Alpha_Color_Border_Bottom(
            $wp_customize,
            'louris_header_row__' . $row->ID . '_border_bottom_color',
            array(
                'label'         	=> esc_html__( 'Border Bottom Color', 'louris' ),
                'section'       	=> 'louris_section_hb_'.$row->ID,
                'priority'			=> 36
            )
        )
    );

    // Padding
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_padding_desktop',
        array(
            'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_padding_tablet',
        array(
            'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_padding_mobile',
        array(
            'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_control( 
        new Louris_Dimensions_Control( 
            $wp_customize, 
            'louris_header_row__' . $row->ID . '_padding',
            array(
                'label'           	=> __( 'Padding', 'louris' ),
                'section'         	=> 'louris_section_hb_'.$row->ID,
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
                    'desktop' => 'louris_header_row__' . $row->ID . '_padding_desktop',
                    'tablet'  => 'louris_header_row__' . $row->ID . '_padding_tablet',
                    'mobile'  => 'louris_header_row__' . $row->ID . '_padding_mobile'
                ),
                'priority'	      	 => 36
            )
        )
    );

    // Margin
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_margin_desktop',
        array(
            'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_margin_tablet',
        array(
            'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_margin_mobile',
        array(
            'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        ) 
    );
    $wp_customize->add_control( 
        new Louris_Dimensions_Control( 
            $wp_customize, 
            'louris_header_row__' . $row->ID . '_margin',
            array(
                'label'           	=> __( 'Margin', 'louris' ),
                'section'         	=> 'louris_section_hb_'.$row->ID,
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
                    'desktop' => 'louris_header_row__' . $row->ID . '_margin_desktop',
                    'tablet'  => 'louris_header_row__' . $row->ID . '_margin_tablet',
                    'mobile'  => 'louris_header_row__' . $row->ID . '_margin_mobile'
                ),
                'priority'	      	 => 36
            )
        )
    );

    /**
     * Sticky Header State
     * 
     */

    // Sticky Header - Title
    $wp_customize->add_setting( 
        'louris_header_row__' . $row->ID . '_sticky_title',
        array(
            'default' 			=> '',
            'sanitize_callback' => 'esc_attr'
        )
        );
        $wp_customize->add_control( 
        new Louris_Text_Control( 
            $wp_customize, 
            'louris_header_row__' . $row->ID . '_sticky_title',
            array(
                'label'			  => esc_html__( 'Sticky Header - Active State', 'louris' ),
                'section' 		  => 'louris_section_hb_'.$row->ID,
                'active_callback' => 'louris_sticky_header_enabled',
                'priority'	 	  => 38
            )
        )
    );

    // Sticky Header - Background.
    $wp_customize->add_setting(
        'louris_header_row__' . $row->ID . '_sticky_background_color',
        array(
            'default'           => '',
            'sanitize_callback' => 'louris_sanitize_hex_rgba',
            'transport'         => 'refresh'
        )
    );
    $wp_customize->add_control(
        new Louris_Alpha_Color(
            $wp_customize,
            'louris_header_row__' . $row->ID . '_sticky_background_color',
            array(
                'label'         	=> esc_html__( 'Background Color', 'louris' ),
                'section'       	=> 'louris_section_hb_'.$row->ID,
                'active_callback'   => 'louris_sticky_header_enabled',
                'priority'			=> 39
            )
        )
    );

    // Sticky Header - Border Bottom Color.
    $wp_customize->add_setting(
        'louris_header_row__' . $row->ID . '_sticky_border_bottom_color',
        array(
            'default'           => '#EAEAEA',
            'sanitize_callback' => 'louris_sanitize_hex_rgba',
            'transport'         => 'refresh'
        )
    );
    $wp_customize->add_control(
        new Louris_Alpha_Color(
            $wp_customize,
            'louris_header_row__' . $row->ID . '_sticky_border_bottom_color',
            array(
                'label'         	=> esc_html__( 'Border Bottom Color', 'louris' ),
                'section'       	=> 'louris_section_hb_'.$row->ID,
                'active_callback'   => 'louris_sticky_header_enabled',
                'priority'			=> 40
            )
        )
    );
}

/**
 * Mobile Controls
 */
foreach( $header_content as $row ) {
	if($row->ID == 'above_header_row'){
		$label = esc_html__( 'Top Row', 'louris' );
	}elseif($row->ID == 'main_header_row'){
		$label = esc_html__( 'Main Row', 'louris' );
	}elseif($row->ID == 'below_header_row'){
		$label = esc_html__( 'Bottom Row', 'louris' );
	}
    $wp_customize->add_setting(
        'louris_header_row__mobile_' . $row->ID,
        array(
            'default'           => '',
            'sanitize_callback' => 'louris_sanitize_text',
            'transport'         => 'postMessage'
        )
    );
    $wp_customize->add_control(
        'louris_header_row__mobile_' . $row->ID,
        array(
            'type'     => 'text',
            /* translators: 1: Mobile row identifier. */
            'label'    => sprintf( esc_html__( 'Mobile - %s', 'louris' ), $label ),
            'section'  => 'louris_section_hb_'.$row->ID,
            'settings' => 'louris_header_row__mobile_' . $row->ID,
            'priority' => 10
        )
    );

    // Selective Refresh
    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial(
            'louris_header_row__mobile_' . $row->ID,
            array(
                'selector'        => '.bwp-mobile .bwp-' . $row->ID,
                'render_callback' => function() use( $row ) {
                    $this->rows_callback($row, $row->ID, 'mobile',$header_layout );
                },
            )
        );
    }
}

/**
 * Toolbar Controls
 */

// Selective Refresh
$default_toolbar = '{"desktop":[[],[],[]],"mobile":[["social","shop_icon_text"],["account_icon"],[],[]],"mobile_offcanvas":[[]]}';
$toolbar_row = get_theme_mod('louris_header_row__toolbar_header_row',$default_toolbar);

if ( isset( $wp_customize->selective_refresh ) ) {
    $wp_customize->selective_refresh->add_partial(
        'louris_header_row__toolbar_header_row',
        array(
            'selector'        => '.bwp-mobile_toolbar .bwp-rows .bwp-toolbar_header_row',
            'render_callback' => function() use( $toolbar_row ) {
                $this->row_toolbar_callback( $toolbar_row, 'toolbar_header_row', 'mobile' );
            },
        )
    );
}


$wp_customize->add_setting(
    'louris_header_row__toolbar_header_row',
    array(
        'default'           => '',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    )
);
$wp_customize->add_control(
    'louris_header_row__toolbar_header_row',
    array(
        'type'     => 'text',
        'label'    => esc_html('Toolbar Row','louris'),
        'section'  => 'louris_section_hb_toolbar_header_row',
        'settings' => 'louris_header_row__toolbar_header_row',
        'priority' => 10
    )
);
$wp_customize->add_setting(
    'louris_header_row__toolbar_header_row' . '_tabs',
    array(
        'default'           => '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control(
    new Louris_Tab_Control (
        $wp_customize,
        'louris_header_row__toolbar_header_row' . '_tabs',
        array(
            'label' 				=> '',
            'section'       		=> 'louris_section_hb_toolbar_header_row',
            'controls_general'		=> wp_json_encode( array(
                '#customize-control-louris_header_row__toolbar_header_row' ,
                '#customize-control-louris_header_row__toolbar_header_row' . '_height',
                '#customize-control-louris_header_row__toolbar_header_row' . '_columns',
                '#customize-control-louris_header_row__toolbar_header_row' . '_columns_layout',
                '#customize-control-louris_header_row__toolbar_header_row' . '_available_columns'
            ) ),
            'controls_design'		=> wp_json_encode( array( 
                '#customize-control-louris_header_row__toolbar_header_row' . '_background_color',
                '#customize-control-louris_header_row__toolbar_header_row' . '_background_image',
                '#customize-control-louris_header_row__toolbar_header_row' . '_background_size',
                '#customize-control-louris_header_row__toolbar_header_row' . '_background_position',
                '#customize-control-louris_header_row__toolbar_header_row' . '_background_repeat',
                '#customize-control-louris_header_row__toolbar_header_row' . '_border_bottom',
                '#customize-control-louris_header_row__toolbar_header_row' . '_border_bottom_color',
                '#customize-control-louris_header_row__toolbar_header_row' . '_padding',
                '#customize-control-louris_header_row__toolbar_header_row' . '_margin'
            ) ),
            'priority' 				=> 20
        )
    )
);

/**
 * General
 */

// Height.
$wp_customize->add_setting( 'louris_header_row__toolbar_header_row' . '_height_desktop', array(
    'default'   		=> 100,
    'transport'			=> 'postMessage',
    'sanitize_callback' => 'absint'
) );			
$wp_customize->add_setting( 'louris_header_row__toolbar_header_row' . '_height_tablet', array(
    'default'   		=> 100,
    'transport'			=> 'postMessage',
    'sanitize_callback' => 'absint'
) );
$wp_customize->add_setting( 'louris_header_row__toolbar_header_row' . '_height_mobile', array(
    'default'   		=> 100,
    'transport'			=> 'postMessage',
    'sanitize_callback' => 'absint'
) );			

$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'louris_header_row__toolbar_header_row' . '_height',
    array(
        'label' 		=> esc_html__( 'Height', 'louris' ),
        'section' 		=> 'louris_section_hb_toolbar_header_row',
        'is_responsive'	=> 1,
        'settings' 		=> array (
            'size_desktop' 		=> 'louris_header_row__toolbar_header_row' . '_height_desktop',
            'size_tablet' 		=> 'louris_header_row__toolbar_header_row' . '_height_tablet',
            'size_mobile' 		=> 'louris_header_row__toolbar_header_row' . '_height_mobile',
        ),
        'input_attrs' => array (
            'min'	=> 0,
            'max'	=> 500
        ),
        'priority'              => 30
    )
) );

// Columns.
$wp_customize->add_setting( 'louris_header_row__toolbar_header_row' . '_columns_desktop',
    array(
        'default' 			=> '3',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    )
);
$wp_customize->add_setting( 'louris_header_row__toolbar_header_row' . '_columns_tablet',
    array(
        'default' 			=> '3',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    )
);
$wp_customize->add_control( new Louris_Radio_Buttons( $wp_customize, 'louris_header_row__toolbar_header_row' . '_columns',
    array(
        'label'         => esc_html__( 'Columns', 'louris' ),
        'section'       => 'louris_section_hb_toolbar_header_row',
        'is_responsive' => true,
        'settings' 		=> array (
            'desktop' 		=> 'louris_header_row__toolbar_header_row' . '_columns_desktop',
            'tablet' 		=> 'louris_header_row__toolbar_header_row' . '_columns_tablet'
        ),
        'choices'       => array(
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
            '5' => '5',
            '6' => '6'
        ),
        'priority'      => 35
    )
) );

// Available Columns.
$devices = array( 'desktop', 'tablet' );
$desc    = '';
foreach( $devices as $device ) {
    $desc .= '<div class="bwp-available-columns bwp-available-columns-'. esc_attr( $device ) .'">';
        $desc .= '<span class="customize-control-title bwp-columns-control-title" style="font-style: normal;">'. esc_html__( 'Available Columns', 'louris' ) .'</span>';
        $desc .= '<div class="bwp-available-columns-items-wrapper">';
        for( $i=1;$i<=6;$i++ ) {
            $col_section_id = 'louris_header_row__toolbar_header_row_column' . $i;

            $desc .= '<a class="bwp-available-columns-item" href="#" data-column="'. absint( $i ) .'" onClick="wp.customize.section(\''. esc_js( $col_section_id ) .'\').focus()">'. /* translators: 1: column number. */ sprintf( esc_html__( 'Column %s', 'louris' ), absint( $i ) ) .'<span class="dashicons dashicons-arrow-right-alt2"></span></a>';
        }
        $desc .= '</div>';
    $desc .= '</div>';
}

$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row_available_columns',
    array(
        'default' 			=> '',
        'sanitize_callback' => 'esc_attr'
    )
);
$wp_customize->add_control( 
    new Louris_Text_Control( 
        $wp_customize, 
        'louris_header_row__toolbar_header_row_available_columns',
        array(
            'description' 	=> $desc,
            'section' 		=> 'louris_section_hb_toolbar_header_row',
            'priority' 		=> 37
        )
    )
);

/**
 * Styling
 */

// Background.
$wp_customize->add_setting(
    'louris_header_row__toolbar_header_row' . '_background_color',
    array(
        'default'           => '#FFF',
        'sanitize_callback' => 'louris_sanitize_hex_rgba',
        'transport'         => 'postMessage'
    )
);
$wp_customize->add_control(
    new Louris_Alpha_Color(
        $wp_customize,
        'louris_header_row__toolbar_header_row' . '_background_color',
        array(
            'label'         	=> esc_html__( 'Background Color', 'louris' ),
            'section'       	=> 'louris_section_hb_toolbar_header_row',
            'priority'			=> 32
        )
    )
);

// Background Image
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_background_image',
    array(
        'default'           => '',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh'
    ) 
);
$wp_customize->add_control( 
    new WP_Customize_Media_Control( 
        $wp_customize, 
        'louris_header_row__toolbar_header_row' . '_background_image',
        array(
            'label'           => __( 'Background Image', 'louris' ),
            'section'         => 'louris_section_hb_toolbar_header_row',
            'mime_type'       => 'image',
            'priority'	      => 32
        )
    )
);

// Background Size
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_background_size',
    array(
        'default'           => 'cover',
        'sanitize_callback' => 'louris_sanitize_select',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    'louris_header_row__toolbar_header_row' . '_background_size',
    array(
        'type' 		      => 'select',
        'label' 	      => esc_html__( 'Background Size', 'louris' ),
        'choices'         => array(
            'cover'   => esc_html__( 'Cover', 'louris' ),
            'contain' => esc_html__( 'Contain', 'louris' )
        ),
        'section' 	      => 'louris_section_hb_toolbar_header_row',
        'active_callback' => 'louris_has_background_image',
        'priority'        => 32
    )
);

// Background Position
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_background_position',
    array(
        'default'           => 'center',
        'sanitize_callback' => 'louris_sanitize_select',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    'louris_header_row__toolbar_header_row' . '_background_position',
    array(
        'type' 		      => 'select',
        'label' 	      => esc_html__( 'Background Position', 'louris' ),
        'choices'         => array(
            'top'    => esc_html__( 'Top', 'louris' ),
            'center' => esc_html__( 'Center', 'louris' ),
            'bottom' => esc_html__( 'Bottom', 'louris' )
        ),
        'section' 	      => 'louris_section_hb_toolbar_header_row',
        'active_callback' => 'louris_has_background_image',
        'priority'        => 32
    )
);

// Background Repeat
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_background_repeat',
    array(
        'default'           => 'no-repeat',
        'sanitize_callback' => 'louris_sanitize_select',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    'louris_header_row__toolbar_header_row' . '_background_repeat',
    array(
        'type' 		      => 'select',
        'label' 	      => esc_html__( 'Background Repeat', 'louris' ),
        'choices'         => array(
            'no-repeat' => esc_html__( 'No Repeat', 'louris' ),
            'repeat'    => esc_html__( 'Repeat', 'louris' )
        ),
        'section' 	      => 'louris_section_hb_toolbar_header_row',
        'active_callback' => 'louris_has_background_image',
        'priority'        => 32
    )
);

// Border Bottom.
$wp_customize->add_setting( 'louris_header_row__toolbar_header_row' . '_border_bottom_desktop', array(
    'default'   		=> 1,
    'transport'			=> 'postMessage',
    'sanitize_callback' => 'absint'
) );						
$wp_customize->add_control( new Louris_Responsive_Slider( $wp_customize, 'louris_header_row__toolbar_header_row' . '_border_bottom',
    array(
        'label' 		=> esc_html__( 'Border Bottom Size', 'louris' ),
        'section' 		=> 'louris_section_hb_toolbar_header_row',
        'is_responsive'	=> 0,
        'settings' 		=> array (
            'size_desktop' 		=> 'louris_header_row__toolbar_header_row' . '_border_bottom_desktop'
        ),
        'input_attrs' => array (
            'min'	=> 0,
            'max'	=> 10
        ),
        'priority'              => 34
    )
) );

// Border Bottom Color.
$wp_customize->add_setting(
    'louris_header_row__toolbar_header_row' . '_border_bottom_color',
    array(
        'default'           => '#EAEAEA',
        'sanitize_callback' => 'louris_sanitize_hex_rgba',
        'transport'         => 'refresh'
    )
);
$wp_customize->add_control(
    new Louris_Alpha_Color_Border_Bottom(
        $wp_customize,
        'louris_header_row__toolbar_header_row' . '_border_bottom_color',
        array(
            'label'         	=> esc_html__( 'Border Bottom Color', 'louris' ),
            'section'       	=> 'louris_section_hb_toolbar_header_row',
            'priority'			=> 36
        )
    )
);

// Padding
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_padding_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_padding_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_padding_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'louris_header_row__toolbar_header_row' . '_padding',
        array(
            'label'           	=> __( 'Padding', 'louris' ),
            'section'         	=> 'louris_section_hb_toolbar_header_row',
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
                'desktop' => 'louris_header_row__toolbar_header_row' . '_padding_desktop',
                'tablet'  => 'louris_header_row__toolbar_header_row' . '_padding_tablet',
                'mobile'  => 'louris_header_row__toolbar_header_row' . '_padding_mobile'
            ),
            'priority'	      	 => 36
        )
    )
);

// Margin
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_margin_desktop',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_margin_tablet',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_setting( 
    'louris_header_row__toolbar_header_row' . '_margin_mobile',
    array(
        'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'sanitize_callback' => 'louris_sanitize_text',
        'transport'         => 'postMessage'
    ) 
);
$wp_customize->add_control( 
    new Louris_Dimensions_Control( 
        $wp_customize, 
        'louris_header_row__toolbar_header_row' . '_margin',
        array(
            'label'           	=> __( 'Margin', 'louris' ),
            'section'         	=> 'louris_section_hb_toolbar_header_row',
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
                'desktop' => 'louris_header_row__toolbar_header_row' . '_margin_desktop',
                'tablet'  => 'louris_header_row__toolbar_header_row' . '_margin_tablet',
                'mobile'  => 'louris_header_row__toolbar_header_row' . '_margin_mobile'
            ),
            'priority'	      	 => 36
        )
    )
);