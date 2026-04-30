<?php
namespace ElementorWpbingo\Widgets;
use Elementor\Widget_Base;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Css_Filter;
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class Bwp_Image_Banner extends Widget_Base {
	public function get_name() {
		return 'bwp-image-banner';
	}
	public function get_title() {
		return __( 'Wpbingo Image Banner', 'wpbingo' );
	}
	public function get_icon() {
		return 'eicon-image';
	}	
	public function get_categories() {
		return [ 'wpbingo' ];
	}
	
	protected function register_controls() {
		/* Content Tab */
		$this->register_content_image_banner_controls();

		/* Style Tab */
		$this->register_style_layout_controls();
		$this->register_style_image_controls();
		$this->register_style_title_controls();
		$this->register_style_subtitle_controls();
		$this->register_style_description_controls();
		$this->register_style_button_controls();
		$this->register_style_info_controls();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	CONTENT TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_content_image_banner_controls() {
		$terms = get_terms( 'product_cat', array( 'hide_empty' => false ) );
		if( count( $terms ) == 0 ){
			return ;
		}
		foreach( $terms as $cat ){
			$term[$cat->slug] = $cat -> name;
		}		
		$this->start_controls_section(
			'content_image_banner_section',
			[
				'label' => __( 'Image Banner', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);	
		$this->add_control(
			'image',
			[
				'label' => __( 'Choose Image', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				]
			]
		);	
		$this->add_control(
			'title1',
			[
				'label' => __( 'Title', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Type your title here', 'wpbingo' ),
			]
		);
		$this->add_control(
			'subtitle',
			[
				'label' => __( 'Sub Title', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Type your sub title here', 'wpbingo' ),
			]
		);
		$this->add_control(
			'description',
			[
				'label' => __( 'Description', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::WYSIWYG,
				'default' => '',
				'placeholder' => __( 'Type your Description here', 'wpbingo' ),
			]
		);
		$this->add_control(
			'show_button',
			[
				'label'        => esc_html__( 'Show Button', 'wpbingo' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'no',
				'label_on'     => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'    => esc_html__( 'No', 'wpbingo' ),
				'return_value' => 'yes',
			]
		);
		$this->add_control(
			'button_text',
			[
				'label' => __( 'Button label', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Get Started', 'wpbingo' ),
				'placeholder' => __( 'Type your Button label here', 'wpbingo' ),
				'condition'    => [
					'show_button' => 'yes',
				],
			]
		);
		$this->add_control(
			'selected_icon',
			[
				'label' => esc_html__( 'Button Icon', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin' => 'inline',
				'label_block' => false,
				'icon_exclude_inline_options' => [],
				'condition'    => [
					'show_button' => 'yes',
				],
			]
		);
		$this->add_control(
			'button_icon_position',
			[
				'label' => esc_html__( 'Icon Position', 'wpbingo' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left' => esc_html__( 'Before', 'wpbingo' ),
					'right' => esc_html__( 'After', 'wpbingo' ),
				],
				'condition'    => [
					'show_button' => 'yes',
					'selected_icon[value]!' => ''
				],
			]
		);
		$this->add_responsive_control(
			'icon_indent',
			[
				'label' => esc_html__( 'Icon Spacing', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 50,
					],
				],
				'default' => [
					'size' => 7,
					'unit' => 'px',
				],
				'condition'    => [
					'show_button' => 'yes',
					'selected_icon[value]!' => ''
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-button .bwp-button-icon.bwp-align-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .bwp-widget-banner .bwp-button .bwp-button-icon.bwp-align-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_position',
			[
				'label' => esc_html__( 'Adjust Vertical Position', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => -15,
						'max' => 15,
					],
				],
				'condition'    => [
					'show_button' => 'yes',
					'selected_icon[value]!' => ''
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-button .bwp-button-icon' => 'top: {{SIZE}}{{UNIT}};position: relative;',
				],
			]
		);
		$this->add_control(
			'link',
			[
				'label' => __( 'Link', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '#',
				'placeholder' => __( 'Type your Link here', 'wpbingo' ),
			]
		);
		$this->add_control(
			'title_html_tag',
			[
				'label'                 => esc_html__( 'Title HTML Tag', 'wpbingo' ),
				'type'                  => Controls_Manager::SELECT,
				'default'               => 'h4',
				'options'               => [
					'h1'     => esc_html__( 'H1', 'wpbingo' ),
					'h2'     => esc_html__( 'H2', 'wpbingo' ),
					'h3'     => esc_html__( 'H3', 'wpbingo' ),
					'h4'     => esc_html__( 'H4', 'wpbingo' ),
					'h5'     => esc_html__( 'H5', 'wpbingo' ),
					'h6'     => esc_html__( 'H6', 'wpbingo' ),
					'div'    => esc_html__( 'div', 'wpbingo' ),
					'span'   => esc_html__( 'span', 'wpbingo' ),
					'p'      => esc_html__( 'p', 'wpbingo' ),
				],
			]
		);
		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	STYLE TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_style_layout_controls() {
		$this->start_controls_section(
			'section_style_layout',
			[
				'label' => __( 'Layout', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'postion_contents',
			[
				'label' => __( 'Postion Content', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'inside'  => __( 'Inside', 'wpbingo' ),
					'outside' => __( 'Outside', 'wpbingo' ),
				],
				'default' => 'outside',
			]
		);
		$this->add_responsive_control(
			'postion_content',
			[
				'label' => __( 'Vertical Alignment', 'wpbingo' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'top' => [
						'title' => esc_html__( 'Top', 'wpbingo' ),
						'icon' => 'eicon-v-align-top',
					],
					'middle' => [
						'title' => esc_html__( 'Middle', 'wpbingo' ),
						'icon' => 'eicon-v-align-middle',
					],
					'bottom' => [
						'title' => esc_html__( 'Bottom', 'wpbingo' ),
						'icon' => 'eicon-v-align-bottom',
					],
				],
				'default' => 'top',
				'toggle' => false,
				'selectors_dictionary' => [
					'top' => 'top:0;transform: translateY(0);bottom:auto;',
					'middle' => 'top:50%;transform: translateY(-50%);bottom:auto;',
					'bottom' => 'bottom:0;transform: translateY(0);top:auto;',
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .banner-wrapper-infor' => '{{VALUE}};position: absolute;width: 100%;left: 0;',
				],
				'condition'   => [
                    'postion_contents' => ["inside"],
                ]
			]
		);
		$this->add_responsive_control(
			'horizontal_align',
			[
				'label' => __( 'Alignment', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __( 'Left', 'wpbingo' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'wpbingo' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __( 'Right', 'wpbingo' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'left',
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .banner-wrapper-infor' => 'text-align:{{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_image_controls() {
		$this->start_controls_section(
			'section_image_style',
			[
				'label' => __( 'Image', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'width',
			[
				'label' => __( 'Width', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'max_width',
			[
				'label' => __( 'Max Width', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image img' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'height',
			[
				'label' => __( 'Height', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'object_fit',
			[
				'label' => esc_html__( 'Object Fit', 'wpbingo' ),
				'type' => Controls_Manager::SELECT,
				'condition' => [
					'height[size]!' => '',
				],
				'options' => [
					'' => esc_html__( 'Default', 'wpbingo' ),
					'fill' => esc_html__( 'Fill', 'wpbingo' ),
					'cover' => esc_html__( 'Cover', 'wpbingo' ),
					'contain' => esc_html__( 'Contain', 'wpbingo' ),
				],
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image img' => 'object-fit: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'object_position',
			[
				'label' => esc_html__( 'Object Position', 'wpbingo' ),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'center center' => esc_html__( 'Center Center', 'wpbingo' ),
					'center left' => esc_html__( 'Center Left', 'wpbingo' ),
					'center right' => esc_html__( 'Center Right', 'wpbingo' ),
					'top center' => esc_html__( 'Top Center', 'wpbingo' ),
					'top left' => esc_html__( 'Top Left', 'wpbingo' ),
					'top right' => esc_html__( 'Top Right', 'wpbingo' ),
					'bottom center' => esc_html__( 'Bottom Center', 'wpbingo' ),
					'bottom left' => esc_html__( 'Bottom Left', 'wpbingo' ),
					'bottom right' => esc_html__( 'Bottom Right', 'wpbingo' ),
				],
				'default' => 'center center',
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image img' => 'object-position: {{VALUE}};',
				],
				'condition' => [
					'height[size]!' => '',
					'object_fit' => 'cover',
				],
			]
		);
		$this->add_control(
			'separator_panel_style',
			[
				'type' => Controls_Manager::DIVIDER,
				'style' => 'thick',
			]
		);
		$this->start_controls_tabs( 'image_effects' );
		$this->start_controls_tab( 'normal',
			[
				'label' => esc_html__( 'Normal', 'wpbingo' ),
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name' => 'css_filters',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image img',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'hover',
			[
				'label' => esc_html__( 'Hover', 'wpbingo' ),
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name' => 'css_filters_hover',
				'selector' => '{{WRAPPER}}:hover .bwp-widget-banner .bwp-image img',
			]
		);

		$this->add_control(
			'background_hover_transition',
			[
				'label' => esc_html__( 'Transition Duration', 'wpbingo' ) . ' (s)',
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 3,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image img' => 'transition-duration: {{SIZE}}s',
				],
			]
		);

		$this->add_control(
			'select_hover_image_style',
			[
				'label' => __( 'Style', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'effect',
				'options' => [
					'effect'  	 => __( 'Effect', 'wpbingo' ),
					'animation'  => __( 'Animation', 'wpbingo' ),
				],
				'separator' => 'before',
			]
		);

		$hover_effect_styles = [
			'default'  => __( 'None', 'wpbingo' ),
			'effect_1' => __( 'Zoom In', 'wpbingo' ),
			'effect_2' => __( 'Zoom Out', 'wpbingo' ),
			'effect_3' => __( 'Slide', 'wpbingo' ),
			'effect_4' => __( 'Rotate', 'wpbingo' ),
			'effect_5' => __( 'Shine', 'wpbingo' ),
			'effect_6' => __( 'Circle', 'wpbingo' )
		];

		$this->add_control(
			'hover_image_style',
			[
				'label' => __( 'Hover Effect', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'effect_1',
				'options' => $hover_effect_styles,
				'condition'   => [
                    'select_hover_image_style' => ['effect'],
                ]
			]
		);

		$this->add_control(
			'hover_image_animation',
			[
				'label' => esc_html__( 'Hover Animation', 'wpbingo' ),
				'type' => Controls_Manager::HOVER_ANIMATION,
				'condition'   => [
                    'select_hover_image_style' => ['animation'],
                ]
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'image_border',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image img',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'margin_image',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'wpbingo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image, {{WRAPPER}} .bwp-widget-banner .bwp-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'image_box_shadow',
				'exclude' => [
					'box_shadow_position',
				],
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image img',
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_title_controls() {
		$this->start_controls_section(
			'section_title_style',
			[
				'label' => __( 'Title', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition'   => [
                    'title1!' => '',
                ]
			]
		);
		$this->add_control(
			'title_color',
			[
				'label' => __( 'Title Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .title-banner a' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .title-banner',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				],
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'title_text_stroke',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .title-banner',
				'fields_options' => [
					'text_stroke_type' => [
						'label' => esc_html__( 'Text Stroke', 'wpbingo' ),
					],
				],
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'title_text_shadow',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .title-banner',
				'fields_options' => [
					'text_shadow_type' => [
						'label' => esc_html__( 'Text Shadow', 'wpbingo' ),
					],
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background_title',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .bwp-widget-banner .title-banner',
			]
		);
		$this->add_control(
			'font_custom_title',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);
		$this->add_control(
			'input_font_custom_title',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .title-banner' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
                    'font_custom_title!' => '',
                ]
			]
		);
		$this->add_responsive_control(
			'margin_title',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .title-banner' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'padding_title',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .title-banner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_subtitle_controls() {
		$this->start_controls_section(
			'section_subtitle_style',
			[
				'label' => __( 'Subtitle', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition'   => [
                    'subtitle!' => '',
                ]
			]
		);
		$this->add_control(
			'subtitle_color',
			[
				'label' => __( 'Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image-subtitle' => 'color: {{VALUE}};',
				],
				'global' => [
					'default' => Global_Colors::COLOR_TEXT,
				],
			]
		);		
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image-subtitle',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
			]
		);
		$this->add_control(
			'font_custom_subtitle',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);
		$this->add_control(
			'input_font_custom_subtitle',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image-subtitle' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
                    'font_custom_subtitle!' => '',
                ]
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'subtitle_text_stroke',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image-subtitle',
				'fields_options' => [
					'text_stroke_type' => [
						'label' => esc_html__( 'Text Stroke', 'wpbingo' ),
					],
				],
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'subtitle_text_shadow',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image-subtitle',
				'fields_options' => [
					'text_shadow_type' => [
						'label' => esc_html__( 'Text Shadow', 'wpbingo' ),
					],
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background_subtitle',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image-subtitle',
			]
		);		
		$this->add_responsive_control(
			'margin_subtitle',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'padding_subtitle',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image-subtitle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_description_controls() {
		$this->start_controls_section(
			'section_description_style',
			[
				'label' => __( 'Description', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition'   => [
                    'description!' => '',
                ]
			]
		);
		$this->add_control(
			'description_color',
			[
				'label' => __( 'Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image-description' => 'color: {{VALUE}};',
				],
				'global' => [
					'default' => Global_Colors::COLOR_TEXT,
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image-description',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'description_text_shadow',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image-description',
				'fields_options' => [
					'text_shadow_type' => [
						'label' => esc_html__( 'Text Shadow', 'wpbingo' ),
					],
				],
			]
		);		
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background_description',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-image-description',
			]
		);		
		$this->add_responsive_control(
			'margin_description',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'padding_description',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-image-description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_button_controls() {
		// Button selectors
		$button_selectors = [
			'{{WRAPPER}} .bwp-widget-banner .bwp-button',
		];
		$button_hover_selectors = [
			'{{WRAPPER}} .bwp-widget-banner .bwp-button:hover',
			'{{WRAPPER}} .bwp-widget-banner .bwp-button:focus',
		];
		$button_selector = implode( ',', $button_selectors );
		$button_hover_selector = implode( ',', $button_hover_selectors );

		$this->start_controls_section(
			'section_button_style',
			[
				'label' => __( 'Button', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition'   => [
                    'show_button!' => '',
                ]
			]
		);
		$this->add_responsive_control(
			'min_width_button',
			[
				'label' => __( 'Min Width', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'selectors' => [
					$button_selector => 'min-width: {{SIZE}}{{UNIT}};justify-content:center;',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'selector' => $button_selector,
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'button_text_shadow',
				'selector' => $button_selector,
				'fields_options' => [
					'text_shadow_type' => [
						'label' => esc_html__( 'Text Shadow', 'wpbingo' ),
					],
				],
			]
		);
		$this->start_controls_tabs( 'tabs_button_style' );
		$this->start_controls_tab(
			'tab_button_normal',
			[
				'label' => __( 'Normal', 'wpbingo' ),
			]
		);

		$this->add_control(
			'button_text_color',
			[
				'label' => __( 'Text Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'dynamic' => [],
				'selectors' => [
					$button_selector => 'color: {{VALUE}};',
					'{{WRAPPER}} .bwp-widget-banner .bwp-button svg path' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background_button',
				'types' => [ 'classic', 'gradient' ],
				'exclude' => [ 'image' ],
				'selector' => $button_selector,
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'button_border',
				'selector' => $button_selector,
				'fields_options' => [
					'color' => [
						'dynamic' => [],
					],
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_button_hover',
			[
				'label' => __( 'Hover', 'wpbingo' ),
			]
		);

		$this->add_control(
			'hover_color',
			[
				'label' => __( 'Text Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'dynamic' => [],
				'selectors' => [
					$button_hover_selector => 'color: {{VALUE}}',
					'{{WRAPPER}} .bwp-widget-banner .bwp-button:hover svg path' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background_hover_button',
				'types' => [ 'classic', 'gradient' ],
				'exclude' => [ 'image' ],
				'selector' => $button_hover_selector,
				'fields_options' => [
					'background' => [
						'default' => 'classic',
					],
					'color' => [
						'dynamic' => [],
					],
					'color_b' => [
						'dynamic' => [],
					],
				],
			]
		);

		$this->add_control(
			'button_hover_border_color',
			[
				'label' => esc_html__( 'Border Color', 'wpbingo' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					$button_hover_selector => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'select_hover_button_style',
			[
				'label' => __( 'Style', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'effect',
				'options' => [
					'effect'  	 => __( 'Effect', 'wpbingo' ),
					'animation'  => __( 'Animation', 'wpbingo' ),
				],
				'separator' => 'before',
			]
		);

		$hover_button_styles = [
			'default'  => __( 'None', 'wpbingo' ),
			'style_1'  => __( 'Swipe', 'wpbingo' ),
			'style_2'  => __( 'Diagonal Swipe', 'wpbingo' ),
			'style_3'  => __( 'Double Swipe', 'wpbingo' ),
			'style_4'  => __( 'Alternate', 'wpbingo' ),
			'style_5'  => __( 'Smoosh', 'wpbingo' ),
			'style_6'  => __( 'Collision', 'wpbingo' ),
			'style_7'  => __( 'Position Aware', 'wpbingo' ),
			'style_8'  => __( 'Shadow', 'wpbingo' ),
			'style_9'  => __( 'Line', 'wpbingo' )
		];

		$this->add_control(
			'hover_button_style',
			[
				'label' => __( 'Hover Effect', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'default',
				'options' => $hover_button_styles,
				'condition'   => [
					'select_hover_button_style' => ['effect'],
				]
			]
		);

		$this->add_control(
			'button_hover_style_selector',
			[
				'label' => esc_html__( 'Background Color', 'wpbingo' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .bwp-button.style_1:before' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-widget-banner .bwp-button.style_2:before, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_3:before, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_3:after' => 'border-bottom-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-widget-banner .bwp-button.style_4:before, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_4:after, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_4 .bwp-button-content-wrapper:before, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_4 .bwp-button-content-wrapper:after, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_5:before, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_5:after, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_6:before, 
					{{WRAPPER}} .bwp-widget-banner .bwp-button.style_6:after' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-widget-banner .bwp-button.style_7 .mouse' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-widget-banner .bwp-button.style_8:hover' => 'box-shadow: 0 0 0 .2rem {{VALUE}};',
				],
				'condition' => [
					'select_hover_button_style' => ['effect'],
					'hover_button_style' => array_keys(array_slice($hover_button_styles, 1, 8))
				]
			]
		);

		$this->add_control(
			'button_hover_animation',
			[
				'label' => __( 'Hover Animation', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
				'condition'   => [
					'select_hover_button_style' => ['animation'],
				]
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'border_radius',
			[
				'label' => __( 'Border Radius', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					$button_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'button_box_shadow',
				'selector' => '{{WRAPPER}} .bwp-widget-banner .bwp-button',
				'condition' => [],
			]
		);
		$this->add_responsive_control(
			'button_margin',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					$button_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'button_padding',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					$button_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_info_controls() {
		$this->start_controls_section(
			'section_info_style',
			[
				'label' => __( 'Content Info', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'hover_show_content',
			[
				'label'        => esc_html__( 'Hover Show', 'wpbingo' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'no',
				'label_on'     => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'    => esc_html__( 'No', 'wpbingo' ),
				'return_value' => 'yes',
				'condition'   => [
                    'postion_contents' => ["inside"],
                ]
			]
		);
		$this->add_responsive_control(
			'info_margin',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .banner-wrapper-infor' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'info_padding',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .banner-wrapper-infor' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'info_background_color',
			[
				'label' => __( 'Background Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .banner-wrapper-infor' => 'background: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'show_box_info_shadow',
			[
				'label' => _x( 'Show Box Shadow','wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'no' => __( 'No','wpbingo' ),
					'yes' => __( 'Yes','wpbingo' ),
				],
				'default' => 'no',
			]
		);
		$this->add_control(
			'box_info_shadow',
			[
				'label' => _x( 'Box Shadow','wpbingo' ),
				'type' => \Elementor\Controls_Manager::BOX_SHADOW,
				'selectors' => [
					'{{WRAPPER}} .bwp-widget-banner .banner-wrapper-infor' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}} {{box_info_shadow_position.VALUE}};',
				],
				'separator' => 'before',
				'condition'   => [
                    'show_box_info_shadow' => ["yes"],
                ]
			]
		);
		$this->add_control(
			'box_info_shadow_position',
			[
				'label' => _x( 'Position','wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					' ' => __( 'Outline','wpbingo' ),
					'inset' => __( 'Inset','wpbingo' ),
				],
				'default' => ' ',
				'render_type' => 'ui',
				'condition'   => [
                    'show_box_info_shadow' => ["yes"],
                ]
			]
		);
		
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$editor_content = $this->get_settings_for_display( 'description' );
		$editor_content = $this->parse_text_editor( $editor_content );
		$icon_svg = $this->get_settings_for_display( 'selected_icon' );
		$icon = $this->get_settings_for_display( 'icon' );
		$migrated = isset( $settings['__fa4_migrated']['selected_icon'] );
		$is_new = empty( $settings['icon'] ) && Icons_Manager::is_migration_allowed();
		extract( shortcode_atts(
			array(
				'title1' 		=> '',
				'subtitle' 		=> '',
				'description' 	=> '',
				'link' 			=> '#',
				'show_button' 	=> 'no',
				'hover_show_content' => 'no',
				'button_text'	=> '',
				'image' 		=> '',
				'hover_image_style' 	=> 'default',
				'hover_image_animation' 	=> '',
				'hover_button_style' 	=> 'default',
				'button_hover_animation' 	=> '',
				'button_icon_position' 	=> '',
			), $settings )
		);
		$image		 = 	( $settings['image'] && $settings['image']['url'] ) ? $settings['image']['url'] : '';
		$widget_id = 'bwp_banner_image_'.rand().time();
		include(WPBINGO_ELEMENTOR_TEMPLATE_PATH.'bwp-image-banner/default.php' );
	}
}