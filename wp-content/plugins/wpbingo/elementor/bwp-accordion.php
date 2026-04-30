<?php
namespace ElementorWpbingo\Widgets;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;

if (! defined( 'ABSPATH' ) ) exit;

class Bwp_Accordion extends Widget_Base {

	public function get_name() {
		return 'bwp-accordion';
	}

    public function get_title() {
		return esc_html__( 'Wpbingo Accordion', 'wpbingo' );
	}
    public function get_icon() {
		return 'eicon-accordion';
	}

    public function get_categories() {
		return [ 'wpbingo' ];
	}

    public function get_keywords() {
		return [ 'accordion', 'tabs', 'toggle' ];
	}

    protected function is_dynamic_content(): bool {
        return false;
    }
    protected function register_controls() {
        /* Content Tab */
        $this->register_content_accordion_controls();
        $this->register_content_icon_controls();

        /* Style Tab */
        $this->register_style_title_controls();
        $this->register_style_description_controls();
        $this->register_style_border_controls();
        $this->register_style_icon_controls();
	}

    /*-----------------------------------------------------------------------------------*/
	/*	CONTENT TAB
	/*-----------------------------------------------------------------------------------*/
    protected function register_content_accordion_controls() {
        $this->start_controls_section(
            'section_tab', [
                'label' =>esc_html__( 'Accordion', 'wpbingo' ),
            ]
        );
		$repeater = new \Elementor\Repeater();


        $repeater->add_control(
            'acc_title', [
                'label'         => esc_html__('Title', 'wpbingo'),
                'type'          => Controls_Manager::TEXT,
				'dynamic' => [
					'active' => true,
				],
                'label_block'   => true,
                'default'       => 'Accordion Item',
            ]
        );

        $repeater->add_control(
            'wpb_acc_is_active',
            [
                'label' => esc_html__('Keep this slide open? ', 'wpbingo'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no',
                'label_on' =>esc_html__( 'Yes', 'wpbingo' ),
                'label_off' =>esc_html__( 'No', 'wpbingo' ),
            ]
        );

        $repeater->add_control(
            'acc_content', [
                'label'         => esc_html__('Description', 'wpbingo'),
                'type'          => Controls_Manager::WYSIWYG,
				'dynamic' => [
					'active' => true,
				],
                'label_block'   => true,
                'default'       => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.',
            ]
        );

        $this->add_control(
            'wpb_accordion_items',
            [
                'label' => esc_html__('Content', 'wpbingo'),
                'type' => Controls_Manager::REPEATER,
                'separator' => 'before',
                'title_field' => '{{ acc_title }}',
                'default' => [
                    [
                        'acc_title' => 'Font Awesome Icons Used',
                        'acc_content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.',
                        'wpb_acc_is_active'    => 'yes'
                    ],
                    [
                        'acc_title' => 'Free Demo Content Installations',
                        'acc_content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.',
                    ],
                    [
                        'acc_title' => 'Visual Page Builder',
                        'acc_content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.',
                    ],
                ],
                'fields' => $repeater->get_controls(),
            ]
        );
        $this->add_control(
            'wpb_accordion_open_first_slide',
            [
                'label' => esc_html__( 'Keep first slide auto open?', 'wpbingo' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'wpbingo' ),
                'label_off' => esc_html__( 'No', 'wpbingo' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'wpb_accordion_style',
            [
                'label' =>esc_html__( 'Style', 'wpbingo' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'accordion-primary',
                'options' => [
                    'accordion-primary' =>esc_html__( 'Primary', 'wpbingo' ),
                    'curve-shape' =>esc_html__( 'Curve Shape', 'wpbingo' ),
                    'accordion-primary side-curve' =>esc_html__( 'Side Curve', 'wpbingo' ),
                    'accordion-4' =>esc_html__( 'Box Icon', 'wpbingo' ),
                    'floating-style' =>esc_html__( 'Floating Style', 'wpbingo' ),
                ],
            ]
        );
        $this->add_control(
			'wpb_accordian_faq_schema',
			[
				'label' => esc_html__( 'Accordian FAQ Schema', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'separator' => 'before',
			]
        );
        $this->end_controls_section();
    }

    protected function register_content_icon_controls() {
        $this->start_controls_section(
            'wpb_accordion_section_setting', [
                'label' =>esc_html__( 'Icon', 'wpbingo' ),
            ]
        );
        $this->add_control(
            'wpb_accordion_icon_pos_style',
            [
                'label' => esc_html__( 'Icon Position', 'wpbingo' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'right',
                'options' => [
                    'right'  => esc_html__( 'Right', 'wpbingo' ),
                    'left' => esc_html__( 'Left', 'wpbingo' ),
                    'bothside' => esc_html__( 'Both side', 'wpbingo' ),
                ],
            ]
        );

        $this->add_control(
            'wpb_accordion_display_loop_count',
            [
                'label' => esc_html__( 'Show Loop Count', 'wpbingo' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'wpbingo' ),
                'label_off' => esc_html__( 'Hide', 'wpbingo' ),
                'return_value' => 'yes',
                'default' => 'no',
                'condition' => [
                    'wpb_accordion_icon_pos_style' => 'right',
                ]
            ]
        );
        $this->add_control(
            'wpb_accordion_left_icons',
            [
                'label' => esc_html__( 'Left Icon', 'wpbingo' ),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'wpb_accordion_left_icon',
                'default' => [
                    'value' => 'fas fa-angle-down',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'wpb_accordion_icon_pos_style' => ['left', 'bothside']
                ]
            ]
        );
        $this->add_control(
            'wpb_accordion_left_icon_actives',
            [
                'label' => esc_html__( 'Left Icon Active', 'wpbingo' ),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'wpb_accordion_left_icon_active',
                'default' => [
                    'value' => 'fas fa-angle-up',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'wpb_accordion_icon_pos_style' => ['left', 'bothside']
                ]
            ]
        );
        $this->add_control(
            'wpb_accordion_right_icons',
            [
                'label' => esc_html__( 'Right Icon', 'wpbingo' ),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'wpb_accordion_right_icon',
                'default' => [
                    'value' => 'fas fa-angle-down',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'wpb_accordion_icon_pos_style' => ['right', 'bothside']
                ]
            ]
        );
        $this->add_control(
            'wpb_accordion_right_icon_actives',
            [
                'label' => esc_html__( 'Right Icon Active', 'wpbingo' ),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'wpb_accordion_right_icon_active',
                'default' => [
                    'value' => 'fas fa-angle-up',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'wpb_accordion_icon_pos_style' => ['right', 'bothside']
                ]
            ]
        );
        $this->end_controls_section();
    }

    /*-----------------------------------------------------------------------------------*/
	/*	STYLE TAB
	/*-----------------------------------------------------------------------------------*/
    protected function register_style_title_controls() {
        $this->start_controls_section(
            'wpb_accordion_section_title_style', [
                'label'	 =>esc_html__( 'Title', 'wpbingo' ),
                'tab'	 => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(), [
                'name'		 => 'wpb_accordion_title_typography',
                'selector'	 => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link',
            ]
        );
        $this->start_controls_tabs(
            'wpb_accordion_style_tabs'
        );
        $this->start_controls_tab(
            'wpb_accordion_style_open_tab',
            [
                'label' => esc_html__( 'Open', 'wpbingo' ),
            ]
        );
        $this->add_control(
            'wpb_accordion_title_color', [
                'label'		 =>esc_html__( 'Color', 'wpbingo' ),
                'type'		 => Controls_Manager::COLOR,
                'selectors'	 => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card .wpbingo-card-header>.wpbingo-btn-link[aria-expanded="true"]' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .wpbingo-accordion.curve-shape .wpbingo-card-header>.wpbingo-btn-link[aria-expanded=true]' => 'color: {{VALUE}};'
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'wpb_accordion_background',
                'label' => esc_html__( 'Background', 'wpbingo' ),
                'types' => [ 'classic', 'gradient' ],
                'condition' => [
                    'wpb_accordion_style!' => ['curve-shape']
                ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion.accordion-primary .wpbingo-card .wpbingo-card-header>.wpbingo-btn-link[aria-expanded="true"], {{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link[aria-expanded=true], {{WRAPPER}} .wpbingo-accordion.floating-style .wpbingo-card .wpbingo-btn-link[aria-expanded="true"]',
            ]
        );
        $this->add_control(
            'wpb_accordion_curve_fill_color', [
                'label'      =>esc_html__( 'Background Color', 'wpbingo' ),
                'type'       => Controls_Manager::COLOR,
                'condition' => [
                    'wpb_accordion_style' => ['curve-shape']
                ],
                'selectors'  => [
                    '{{WRAPPER}} .wpbingo-accordion.curve-shape .wpbingo-card-header>.wpbingo-btn-link[aria-expanded=true] .path' => 'fill: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'wpb_accordion_curve_stroke_color', [
                'label'      =>esc_html__( 'Border Color', 'wpbingo' ),
                'type'       => Controls_Manager::COLOR,
                'condition' => [
                    'wpb_accordion_style' => ['curve-shape']
                ],
                'selectors'  => [
                    '{{WRAPPER}} .wpbingo-accordion.curve-shape .wpbingo-card-header>.wpbingo-btn-link[aria-expanded=true] .path' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'wpb_accordion_title_border_open',
                'label' => esc_html__( 'Border', 'wpbingo' ),
                'condition' => [
                    'wpb_accordion_style!' => ['curve-shape']
                ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card .wpbingo-card-header>.wpbingo-btn-link[aria-expanded="true"]',
            ]
        );

        $this->add_control(
            'wpb_accordion_border_radious_curve_shape_open',
            [
                'label' => esc_html__( 'Border Radius', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'condition' => [
                    'wpb_accordion_style!' => ['curve-shape']
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card .wpbingo-card-header>.wpbingo-btn-link[aria-expanded="true"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'wpb_accordion_box_shadow_open',
                'label' => esc_html__( 'Box Shadow', 'wpbingo' ),
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card .wpbingo-card-header>.wpbingo-btn-link[aria-expanded="true"]',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'wpb_accordion_style_close_tab',
            [
                'label' => esc_html__( 'Closed', 'wpbingo' ),
            ]
        );
        $this->add_control(
            'wpb_accordion_title_color_close', [
                'label'		 =>esc_html__( 'Color', 'wpbingo' ),
                'type'		 => Controls_Manager::COLOR,
                'selectors'	 => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link' => 'color: {{VALUE}};'
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'wpb_accordion_background_close',
                'label' => esc_html__( 'Background', 'wpbingo' ),
                'types' => [ 'classic', 'gradient' ],
                'condition' => [
                    'wpb_accordion_style!' => ['curve-shape']
                ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link',
            ]
        );
        $this->add_control(
            'wpb_accordion_curve_fill_close', [
                'label'      =>esc_html__( 'Background', 'wpbingo' ),
                'type'       => Controls_Manager::COLOR,
                'condition' => [
                    'wpb_accordion_style' => ['curve-shape']
                ],
                'selectors'  => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link .path' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'wpb_accordion_curve_stroke_close', [
                'label'      =>esc_html__( 'Border Color', 'wpbingo' ),
                'type'       => Controls_Manager::COLOR,
                'condition' => [
                    'wpb_accordion_style' => ['curve-shape']
                ],
                'selectors'  => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link .path' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'wpb_accordion_title_border_close',
                'label' => esc_html__( 'Border', 'wpbingo' ),
                'condition' => [
                    'wpb_accordion_style!' => ['curve-shape']
                ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link',
            ]
        );
        $this->add_control(
            'wpb_accordion_border_radious_close',
            [
                'label' => esc_html__( 'Border Radius', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'condition' => [
                    'wpb_accordion_style!' => ['curve-shape']
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'wpb_accordion_box_shadow_close',
                'label' => esc_html__( 'Box Shadow', 'wpbingo' ),
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link',
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'wpb_accordion_title_divide',
            [
                'type' => Controls_Manager::DIVIDER,
                'style' => 'thick',
            ]
        );

        $this->add_responsive_control(
            'wpb_accordion_title_padding',
            [
                'label' => esc_html__( 'Padding', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px' ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header>.wpbingo-btn-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wpb_accordion_title_margin_bottom', [
                'label'			 =>esc_html__( 'Margin Bottom', 'wpbingo' ),
                'type'			 => Controls_Manager::SLIDER,
                'default'		 => [
                    'size' => '',
                ],
                'range'			 => [
                    'px' => [
                        'min'	 => -30,
                        'max'   => 100,
                        'step'	 => 1,
                    ],
                ],
                'size_units'	 => ['px'],
                'selectors'		 => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card:not(:last-child)'	=> 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function register_style_description_controls() {
        $this->start_controls_section(
            'wpb_accordion_section_content_style', [
                'label'	 =>esc_html__( 'Description', 'wpbingo' ),
                'tab'	 => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'wpb_accordion_content_color', [
                'label'		 =>esc_html__( 'Color', 'wpbingo' ),
                'type'		 => Controls_Manager::COLOR,
                'selectors'	 => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-body p' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-body' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(), [
                'name'		 => 'wpb_accordion_content_typography',
                'selector'	 => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-body p, {{WRAPPER}} .wpbingo-accordion .wpbingo-card-body',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'wpb_accordion_content_background',
                'label' => esc_html__( 'Background', 'wpbingo' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-body, {{WRAPPER}} .accordion.floating-style .wpbingo-card-body',
            ]
        );

        $this->add_control(
            'wpb_accordion_content_border_radious',
            [
                'label' => esc_html__( 'Border Radius', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-body' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wpb_accordion_content_padding',
            [
                'label' => esc_html__( 'Padding', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wpb_accordion_content_width',
            [
                'label' => esc_html__( 'Width', 'wpbingo' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ '%' ],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 90,
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion.floating-style .wpbingo-card-body' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'wpb_accordion_style' => 'floating-style'
                ]
            ]
        );

        $this->end_controls_section();
    }

    protected function register_style_border_controls() {
        $this->start_controls_section(
            'wpb_accordion_section_border_style', [
                'label'	 =>esc_html__( 'Border', 'wpbingo' ),
                'tab'	 => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs(
            'border_style_tabs'
        );
        
        $this->start_controls_tab(
            'style_open_tab',
            [
                'label' => esc_html__( 'Open', 'wpbingo' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'wpb_accordion_border_closed',
                'label' => esc_html__( 'Border', 'wpbingo' ),
                'selector' => '{{WRAPPER}} .wpbingo-accordion > .wpbingo-card.active',
            ]
        );

        $this->add_control(
            'wpb_accordion_border_radious_closed',
            [
                'label' => esc_html__( 'Border Radius', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion > .wpbingo-card.active' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header > .wpbingo-btn-link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} 0{{UNIT}} 0{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'wpb_accordion_element_box_shadow_group_closed',
                'label' => esc_html__( 'Box Shadow', 'wpbingo' ),
                'selector' => '{{WRAPPER}} .wpbingo-accordion > .wpbingo-card.active',
            ]
        );
        
        $this->end_controls_tab();

        $this->start_controls_tab(
            'style_close_tab',
            [
                'label' => esc_html__( 'Closed', 'wpbingo' ),
            ]
        );
        
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'wpb_accordion_border_open',
                'label' => esc_html__( 'Border', 'wpbingo' ),
                'selector' => '{{WRAPPER}} .wpbingo-accordion > .wpbingo-card',
            ]
        );

        $this->add_control(
            'wpb_accordion_border_radious_open',
            [
                'label' => esc_html__( 'Border Radius', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion > .wpbingo-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header > .wpbingo-btn-link.collapsed' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'wpb_accordion_element_box_shadow_group',
                'label' => esc_html__( 'Box Shadow', 'wpbingo' ),
                'selector' => '{{WRAPPER}} .wpbingo-accordion > .wpbingo-card',
            ]
        );

        $this->end_controls_tab();
        
        $this->end_controls_tabs();

        $this->add_control(
            'wpb_accordion_last_child_border_bottom',
            [
                'label' => esc_html__( 'Disable Border for last Element?', 'wpbingo' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'wpbingo' ),
                'label_off' => esc_html__( 'No', 'wpbingo' ),
                'default' => '',
                'return_value' => 'yes',
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .wpb-wid-accordion > .wpbingo-accordion > .wpbingo-card:last-child' => 'border: 0px;',
                ]
            ]
        );

        $this->end_controls_section();
    }

    protected function register_style_icon_controls() {
        $this->start_controls_section(
            'wpb_accordion_section_icon_style', [
                'label'	 =>esc_html__( 'Icon', 'wpbingo' ),
                'tab'	 => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs(
            'wpb_accordion_style_tabs_icon'
        );
        $this->start_controls_tab(
            'wpb_accordion_icon_open_tab',
            [
                'label' => esc_html__( 'Slide Closed Icon', 'wpbingo' ),
            ]
        );
        
        $this->add_responsive_control(
            'wpb_accordion_icon_typography_close',
            [
                'label' => esc_html__( 'Size', 'wpbingo' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 6,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link  .icon-open' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link svg'  => 'max-width: {{SIZE}}{{UNIT}}; height: auto;'
                ],
            ]
        );
		$this->add_responsive_control(
			'wpb_accordion_icon_position',
			[
				'label' => esc_html__( 'Position', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => -100,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link .wpb-accordion-icon' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
            'wpb_accordion_icon_color_close', [
                'label'		 =>esc_html__( 'Color', 'wpbingo' ),
                'type'		 => Controls_Manager::COLOR,
                'selectors'	 => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link .icon-open' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link[aria-expanded="false"] svg path' => 'stroke: {{VALUE}}; fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wpb_accordion_icon_box_open_bg_hr',
            [
                'type' => Controls_Manager::DIVIDER,
                'style' => 'thick',
                'condition' => [
                    'wpb_accordion_style' => 'accordion-4'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'wpb_accordion_icon_box_open_bg',
                'label' => esc_html__( 'Background', 'wpbingo' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion.accordion-4 .wpbingo-card-header .wpbingo-btn-link::before',
                'condition' => [
                    'wpb_accordion_style' => 'accordion-4'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'wpb_accordion_icon_box_bg',
                'label' => esc_html__( 'Background', 'wpbingo' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link[aria-expanded="false"] > .wpb_accordion_icon_group',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'wpb_accordion_icon_border',
                'label' => esc_html__( 'Border', 'wpbingo' ),
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link[aria-expanded="false"] > .wpb_accordion_icon_group',
            ]
        );

        $this->end_controls_tab();
        $this->start_controls_tab(
            'wpb_accordion_icon_close_tab',
            [
                'label' => esc_html__( ' Slide Open icon', 'wpbingo' ),
            ]
        );

        $this->add_responsive_control(
            'wpb_accordion_icon_typography',
            [
                'label' => esc_html__( 'Size', 'wpbingo' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 6,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card .wpbingo-card-header .wpbingo-btn-link .icon-closed' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card .wpbingo-card-header .wpbingo-btn-link svg'  => 'max-width: {{SIZE}}{{UNIT}}; height: auto;'
                ]
            ]
        );

        $this->add_control(
            'wpb_accordion_icon_color', [
                'label'		 =>esc_html__( 'Color', 'wpbingo' ),
                'type'		 => Controls_Manager::COLOR,
                'selectors'	 => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link .icon-closed' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link[aria-expanded="true"] svg path'   => 'stroke: {{VALUE}}; fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wpb_accordion_icon_box_close_bg_hr',
            [
                'type' => Controls_Manager::DIVIDER,
                'style' => 'thick',
                'condition' => [
                    'wpb_accordion_style' => 'accordion-4'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'wpb_accordion_icon_box_close_bg',
                'label' => esc_html__( 'Background', 'wpbingo' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion.accordion-4 .wpbingo-card-header .wpbingo-btn-link[aria-expanded="true"]::before',
                'condition' => [
                    'wpb_accordion_style' => ['accordion-4']
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'wpb_accordion_closed_icon_bg',
                'label' => esc_html__( 'Background', 'wpbingo' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link .wpb_accordion_icon_group',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'wpb_accordion_closed_icon_border',
                'label' => esc_html__( 'Border', 'wpbingo' ),
                'selector' => '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link .wpb_accordion_icon_group',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control(
            'wpb_accordion_icon_border_radious',
            [
                'label' => esc_html__( 'Border Radius', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card-header .wpbingo-btn-link .wpb_accordion_icon_group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wpb_accordion_icon_padding',
            [
                'label' => esc_html__( 'Padding', 'wpbingo' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .wpbingo-accordion .wpbingo-card .wpbingo-card-header .wpbingo-btn-link .wpb_accordion_icon_group' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
			'wpb_accordion_section_icon_margin',
			[
				'label' => esc_html__( 'Margin', 'wpbingo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .wpb_accordion_icon_group, {{WRAPPER}} .wpb_accordion_icon_left_group' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
 
        $this->end_controls_section();
    }

    protected function render( ) {
        echo '<div class="wpb-wid-accordion" >';
            $this->render_raw();
        echo '</div>';
    }

    protected function render_raw( ) {

        $settings = $this->get_settings_for_display();

        extract($settings);

        $has_user_defined_active_tab = false;
        foreach($wpb_accordion_items as $tab){
            if($tab['wpb_acc_is_active'] == 'yes'){
                $has_user_defined_active_tab = true;
            }
        }
        $acc_id = uniqid();
        
        ?>

        <div class="wpbingo-accordion <?php echo esc_attr( $wpb_accordion_style ); ?>" id="accordion-<?php echo esc_attr($acc_id); ?>">

            <?php
        
            foreach ($wpb_accordion_items as $i=>$accorion_content) :
                $is_active = ($accorion_content['wpb_acc_is_active'] == 'yes') ? ' show collapse' : ' collapse';
                $is_active = ($wpb_accordion_open_first_slide == 'yes' && $has_user_defined_active_tab == false && $i == 0) ? ' show collapse' : $is_active;
                ?>

                <div class="wpbingo-card <?php echo esc_attr($is_active == ' collapse' ? '' : 'active');  ?>">
                    <div class="wpbingo-card-header" id="primaryHeading-<?php echo esc_attr($i); ?>-<?php echo esc_attr($this->get_id()); ?>">
                        <a href="#collapse-<?php echo esc_attr($accorion_content['_id'].$acc_id)?>" class="wpb-accordion--toggler wpbingo-btn-link collapsed" data-wpb-toggle="collapse" data-target="#Collapse-<?php echo esc_attr($accorion_content['_id'].$acc_id)?>" aria-expanded="<?php echo esc_attr($is_active == ' collapse' ? 'false' : 'true');  ?>" aria-controls="Collapse-<?php echo esc_attr($accorion_content['_id'].$acc_id)?>">
                            <?php if(($wpb_accordion_icon_pos_style == 'left') || ($wpb_accordion_icon_pos_style == 'bothside')) :  ?>
                                <div class="wpb-accordion-icon wpb_accordion_icon_left_group">
                                    <div class="wpb_accordion_normal_icon">
                                        <?php
                                            $migrated = isset( $settings['__fa4_migrated']['wpb_accordion_left_icons'] );
                                            $is_new = empty( $settings['wpb_accordion_left_icon'] );
                                            if ( $is_new || $migrated ) {
                                                Icons_Manager::render_icon( $settings['wpb_accordion_left_icons'], [ 'aria-hidden' => 'true', 'class'    => 'icon-open icon-left' ] );
                                            } else {
                                                ?>
                                                <i class="<?php echo esc_attr($settings['wpb_accordion_left_icon']); ?> icon-open icon-left" aria-hidden="true"></i>
                                                <?php
                                            }
                                        ?>
                                    </div>

                                    <div class="wpb_accordion_active_icon">
                                        <?php
                                            $migrated = isset( $settings['__fa4_migrated']['wpb_accordion_left_icon_actives'] );
                                            $is_new = empty( $settings['wpb_accordion_left_icon_active'] );
                                            if ( $is_new || $migrated ) {
                                                Icons_Manager::render_icon( $settings['wpb_accordion_left_icon_actives'], [ 'aria-hidden' => 'true', 'class'    => 'icon-closed icon-left' ] );
                                            } else {
                                                ?>
                                                <i class="<?php echo esc_attr($settings['wpb_accordion_left_icon_active']); ?> icon-closed icon-left" aria-hidden="true"></i>
                                                <?php
                                            }
                                        ?>
                                    </div>

                                </div>

                            <?php  endif;

                            if($wpb_accordion_display_loop_count == 'yes') :  ?>

                                <span class="number"></span>

                            <?php endif; ?>

                            <span class="wpb-accordion-title"><?php echo esc_html($accorion_content['acc_title']); ?></span>

                            <?php if(($wpb_accordion_icon_pos_style == 'right') || ($wpb_accordion_icon_pos_style == 'bothside')) :  ?>

                                <div class="wpb-accordion-icon wpb_accordion_icon_group">
                                    <div class="wpb_accordion_normal_icon">
                                        <?php
                                            $migrated = isset( $settings['__fa4_migrated']['wpb_accordion_right_icons'] );
                                            $is_new = empty( $settings['wpb_accordion_right_icon'] );
                                            if ( $is_new || $migrated ) {
                                                Icons_Manager::render_icon( $settings['wpb_accordion_right_icons'], [ 'aria-hidden' => 'true', 'class'    => 'icon-open icon-right' ] );
                                            } else {
                                                ?>
                                                <i class="<?php echo esc_attr($settings['wpb_accordion_right_icon']); ?> icon-open icon-right" aria-hidden="true"></i>
                                                <?php
                                            }
                                        ?>
                                    </div>

                                    <div class="wpb_accordion_active_icon">
                                        <?php
                                            $migrated = isset( $settings['__fa4_migrated']['wpb_accordion_right_icon_actives'] );
                                            $is_new = empty( $settings['wpb_accordion_right_icon_active'] );
                                            if ( $is_new || $migrated ) {
                                                Icons_Manager::render_icon( $settings['wpb_accordion_right_icon_actives'], [ 'aria-hidden' => 'true', 'class'    => 'icon-closed icon-right' ] );
                                            } else {
                                                ?>
                                                <i class="<?php echo esc_attr($settings['wpb_accordion_right_icon_active']); ?> icon-closed icon-right" aria-hidden="true"></i>
                                                <?php
                                            }
                                        ?>
                                    </div>

                                </div>

                            <?php endif; ?>

                            <?php if ( $wpb_accordion_style == 'curve-shape' ): ?>
                                <svg version="1.1" class="svg-shape" x="0px" y="0px" viewBox="0 0 541 64" height="64" preserveAspectRatio="none">
                                    <polygon class="path" points="85,55 81,55 51,55 42.5,64 34,55 0,55 0,0 34.4,0 42.5,9.5 50.6,0 81,0 85,0 541,0 541,55 "/>
                                </svg>
                            <?php endif; ?>
                        </a>
                    </div>

                    <div id="Collapse-<?php echo esc_attr($accorion_content['_id'].$acc_id)?>" class="<?php echo esc_attr($is_active); ?>" aria-labelledby="primaryHeading-<?php echo esc_attr($i); ?>-<?php echo esc_attr($this->get_id()); ?>" data-parent="#accordion-<?php echo esc_attr($acc_id); ?>">

                        <div class="wpbingo-card-body wpb-accordion--content">
                            <?php echo do_shortcode( \Utils::kses( $accorion_content['acc_content'] ) ); ?>
                        </div>

                    </div>

                </div>

                <?php endforeach; ?>
                <?php
                    if ( isset( $settings['wpb_accordian_faq_schema'] ) && 'yes' === $settings['wpb_accordian_faq_schema'] ) {
                        $json = [
                            '@context' => 'https://schema.org',
                            '@type' => 'FAQPage',
                            'mainEntity' => [],
                        ];

                        foreach ( $settings['wpb_accordion_items'] as $index => $item ) {
                            $faq_schema_text = !empty( $item['acc_content'] ) ? $item['acc_content'] : '';
                            $json['mainEntity'][]  = [
                                '@type' => 'Question',
                                'name' => esc_html($item['acc_title']),
                                'acceptedAnswer' => [
                                    '@type' => 'Answer',
                                    'text' =>  \Utils::kses($faq_schema_text ) ,
                                ],
                            ];
                        }
                        ?>
                        <script type="application/ld+json"><?php echo wp_json_encode( $json ); ?></script>
                        <?php
                    }
                ?>
        </div>
    <?php
    }
}
