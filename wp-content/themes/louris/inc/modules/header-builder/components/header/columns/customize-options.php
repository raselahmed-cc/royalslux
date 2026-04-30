<?php
foreach( $this->header_rows as $row ) {
    // Up to 6 columns.
    for( $i=1; $i<=6; $i++ ) {
        $section_id = 'louris_header_row__' . $row['id'] . '_column' . $i;

        // Section.
        $wp_customize->add_section(
            new Louris_Section_Hidden(
				$wp_customize,
                $section_id,
                array(
                    /* translators: 1: column number. */
                    'title'      => sprintf( esc_html__( 'Column %s', 'louris' ), $i ),
                    'panel'      => 'louris_panel_header'
                )
            )
        );

        /**
         * Tabs (Layout / Design)
         * 
         */
        $wp_customize->add_setting(
            $section_id . '_tabs',
            array(
                'default'           => '',
                'sanitize_callback' => 'esc_attr'
            )
        );
        $wp_customize->add_control(
            new Louris_Tab_Control (
                $wp_customize,
                $section_id . '_tabs',
                array(
                    'label' 				=> '',
                    'section'       		=> $section_id,
                    'controls_general'		=> wp_json_encode(
                        array(
							"#customize-control-{$section_id}_width_column",
                            "#customize-control-{$section_id}_vertical_alignment",
                            "#customize-control-{$section_id}_inner_layout",
                            "#customize-control-{$section_id}_horizontal_alignment",
                            "#customize-control-{$section_id}_elements_spacing",
                        )
                    ),
                    'controls_design'		=> wp_json_encode(
                        array(
                            "#customize-control-{$section_id}_padding",
                            "#customize-control-{$section_id}_margin",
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
		// Width column
		$default = Louris_Header_Builder::get_row_column_default_customizer_value( $row[ 'id' ], $i, 'width_column' );
		
		$wp_customize->add_setting( 
            $section_id . '_width_column_desktop',
            array(
                'default' 			=> '',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_setting( 
            $section_id . '_width_column_tablet',
            array(
                'default' 			=> '',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_setting( 
            $section_id . '_width_column_mobile',
            array(
                'default' 			=> '',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
		$wp_customize->add_control( 
            new Louris_Radio_Buttons( 
                $wp_customize, 
                $section_id . '_width_column',
                array(
                    'label'         => esc_html__( 'Width Column', 'louris' ),
                    'section'       => $section_id,
                    'is_responsive' => true,
                    'settings' 		=> array (
                        'desktop' 		=> $section_id . '_width_column_desktop',
                        'tablet' 		=> $section_id . '_width_column_tablet',
                        'mobile' 		=> $section_id . '_width_column_mobile'
                    ),
                    'choices'       => array(
                        'unset'    => esc_html__( 'Auto', 'louris' ),
                        '1' => '1',
						'2' => '2',
						'3' => '3',
						'4' => '4',
						'5' => '5',
						'6' => '6'
                    ),
                    'priority'      => 15
                )
            ) 
        );
		
        // Vertical Alignment.
        $default = Louris_Header_Builder::get_row_column_default_customizer_value( $row[ 'id' ], $i, 'vertical_alignment' );

        $wp_customize->add_setting( 
            $section_id . '_vertical_alignment_desktop',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_setting( 
            $section_id . '_vertical_alignment_tablet',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_setting( 
            $section_id . '_vertical_alignment_mobile',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_control( 
            new Louris_Radio_Buttons( 
                $wp_customize, 
                $section_id . '_vertical_alignment',
                array(
                    'label'         => esc_html__( 'Vertical Alignment', 'louris' ),
                    'section'       => $section_id,
                    'is_responsive' => true,
                    'settings' 		=> array (
                        'desktop' 		=> $section_id . '_vertical_alignment_desktop',
                        'tablet' 		=> $section_id . '_vertical_alignment_tablet',
                        'mobile' 		=> $section_id . '_vertical_alignment_mobile'
                    ),
                    'choices'       => array(
                        'top'    => esc_html__( 'Top', 'louris' ),
                        'middle' => esc_html__( 'Middle', 'louris' ),
                        'bottom' => esc_html__( 'Bottom', 'louris' )
                    ),
                    'priority'      => 20
                )
            ) 
        );

        // Inner Elements Layout.
        $default = Louris_Header_Builder::get_row_column_default_customizer_value( $row[ 'id' ], $i, 'inner_layout' );

        $wp_customize->add_setting( 
            $section_id . '_inner_layout_desktop',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_setting( 
            $section_id . '_inner_layout_tablet',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_setting( 
            $section_id . '_inner_layout_mobile',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_control( 
            new Louris_Radio_Buttons( 
                $wp_customize, 
                $section_id . '_inner_layout',
                array(
                    'label'   => esc_html__( 'Inner Elements Layout', 'louris' ),
                    'section' => $section_id,
                    'is_responsive' => true,
                    'settings' => array(
                        'desktop' 		=> $section_id . '_inner_layout_desktop',
                        'tablet' 		=> $section_id . '_inner_layout_tablet',
                        'mobile' 		=> $section_id . '_inner_layout_mobile'
                    ),
                    'choices' => array(
                        'stack'  => esc_html__( 'Stack', 'louris' ),
                        'inline' => esc_html__( 'Inline', 'louris' )
                    ),
                    'priority'              => 25
                )
            ) 
        );
    
        // Horizontal Alignment.
        $default = Louris_Header_Builder::get_row_column_default_customizer_value( $row[ 'id' ], $i, 'horizontal_alignment' );

        $wp_customize->add_setting( 
            $section_id . '_horizontal_alignment_desktop',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_setting( 
            $section_id . '_horizontal_alignment_tablet',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_setting( 
            $section_id . '_horizontal_alignment_mobile',
            array(
                'default' 			=> $default,
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            )
        );
        $wp_customize->add_control( 
            new Louris_Radio_Buttons( 
                $wp_customize, 
                $section_id . '_horizontal_alignment',
                array(
                    'label'         => esc_html__( 'Horizontal Alignment', 'louris' ),
                    'section'       => $section_id,
                    'is_responsive' => true,
                    'settings' => array(
                        'desktop' 		=> $section_id . '_horizontal_alignment_desktop',
                        'tablet' 		=> $section_id . '_horizontal_alignment_tablet',
                        'mobile' 		=> $section_id . '_horizontal_alignment_mobile'
                    ),
                    'choices'       => array(
                        'start'  => esc_html__( 'Start', 'louris' ),
                        'center' => esc_html__( 'Center', 'louris' ),
                        'end'    => esc_html__( 'End', 'louris' )
                    ),
                    'priority'      => 30
                )
            ) 
        );

        // Elements Spacing.
        $wp_customize->add_setting( 
            $section_id . '_elements_spacing_desktop',
            array(
                'default'   		=> 25,
                'transport'			=> 'postMessage',
                'sanitize_callback' => 'absint'
            ) 
        );
        $wp_customize->add_setting( 
            $section_id . '_elements_spacing_tablet',
            array(
                'default'   		=> 25,
                'transport'			=> 'postMessage',
                'sanitize_callback' => 'absint'
            ) 
        );
        $wp_customize->add_setting( 
            $section_id . '_elements_spacing_mobile',
            array(
                'default'   		=> 25,
                'transport'			=> 'postMessage',
                'sanitize_callback' => 'absint'
            ) 
        );			
        
        $wp_customize->add_control( 
            new Louris_Responsive_Slider( 
                $wp_customize, 
                $section_id . '_elements_spacing',
                array(
                    'label' 		=> esc_html__( 'Elements Spacing', 'louris' ),
                    'section' 		=> $section_id,
                    'is_responsive'	=> true,
                    'settings' 		=> array (
                        'size_desktop' 		=> $section_id . '_elements_spacing_desktop',
                        'size_tablet' 		=> $section_id . '_elements_spacing_tablet',
                        'size_mobile' 		=> $section_id . '_elements_spacing_mobile'
                    ),
                    'input_attrs' => array (
                        'min'	=> 0,
                        'max'	=> 150,
                        'step'  => 1
                    ),
                    'priority'     => 30
                )
            ) 
        );

        /**
         * Design (Tab Content)
         * 
         */

        // Padding
        $wp_customize->add_setting( 
            $section_id . '_padding_desktop',
            array(
                'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            ) 
        );
        $wp_customize->add_setting( 
            $section_id . '_padding_tablet',
            array(
                'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            ) 
        );
        $wp_customize->add_setting( 
            $section_id . '_padding_mobile',
            array(
                'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            ) 
        );
        $wp_customize->add_control( 
            new Louris_Dimensions_Control( 
                $wp_customize, 
                $section_id . '_padding',
                array(
                    'label'           	=> __( 'Padding', 'louris' ),
                    'section'         	=> $section_id,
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
                        'desktop' => $section_id . '_padding_desktop',
                        'tablet'  => $section_id . '_padding_tablet',
                        'mobile'  => $section_id . '_padding_mobile'
                    ),
                    'priority'	      	 => 32
                )
            )
        );

        // Margin
        $wp_customize->add_setting( 
            $section_id . '_margin_desktop',
            array(
                'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            ) 
        );
        $wp_customize->add_setting( 
            $section_id . '_margin_tablet',
            array(
                'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            ) 
        );
        $wp_customize->add_setting( 
            $section_id . '_margin_mobile',
            array(
                'default'           => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
                'sanitize_callback' => 'louris_sanitize_text',
                'transport'         => 'postMessage'
            ) 
        );
        $wp_customize->add_control( 
            new Louris_Dimensions_Control( 
                $wp_customize, 
                $section_id . '_margin',
                array(
                    'label'           	=> __( 'Margin', 'louris' ),
                    'section'         	=> $section_id,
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
                        'desktop' => $section_id . '_margin_desktop',
                        'tablet'  => $section_id . '_margin_tablet',
                        'mobile'  => $section_id . '_margin_mobile'
                    ),
                    'priority'	      	 => 32
                )
            )
        );

    }
}