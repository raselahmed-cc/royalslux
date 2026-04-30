<?php
namespace ElementorWpbingo\Widgets;
use Elementor\Widget_Base;
use Elementor\Utils;
use Elementor\Plugin;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Text_Shadow;

if ( ! defined( 'ABSPATH' ) ) exit;
class Bwp_Info_Box extends Widget_Base {
	public function get_name() {
		return 'bwp-info-box';
	}
	public function get_title() {
		return __( 'Wpbingo Info Box', 'wpbingo' );
	}
	public function get_icon() {
		return 'eicon-info-box';
	}	
	public function get_categories() {
		return [ 'wpbingo' ];
	}

	protected function register_controls() {
		/* Content Tab */
		$this->register_content_info_box_controls();
		$this->register_content_carousel_settings_controls();

		/* Style Tab */
		$this->register_style_layout_controls();
		$this->register_style_icon_controls();
		$this->register_style_image_controls();
		$this->register_style_title_controls();
		$this->register_style_subtitle_controls();
		$this->register_style_description_controls();
		$this->register_style_button_controls();
		$this->register_style_content_info_controls();
		$this->register_style_arrows_controls();
		$this->register_style_dots_controls();
		$this->register_style_fraction_controls();
		$this->register_style_scrollbar_controls();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	CONTENT TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_content_info_box_controls() {
		$this->start_controls_section('content_tab_settings',
			[
				'label' => esc_html__('Info Boxes', 'wpbingo'),
			]
		);
		$repeater = new \Elementor\Repeater();

		$repeater->start_controls_tabs( 'items_repeater' );

			$repeater->start_controls_tab( 'tab_content', [ 'label' => esc_html__( 'Content', 'wpbingo' ) ] );
				$repeater->add_control(
					'title',
					[
						'label'                 => esc_html__( 'Title', 'wpbingo' ),
						'type' 					=> \Elementor\Controls_Manager::TEXT,
						'dynamic'               => [
							'active'   => true,
						],
						'default'               => esc_html__( 'Title', 'wpbingo' ),
					]
				);
				$repeater->add_control(
					'subtitle',
					[
						'label' => __( 'Sub Title', 'wpbingo' ),
						'type' => \Elementor\Controls_Manager::TEXT,
						'dynamic'               => [
								'active'   => true,
							],
						'default'               => esc_html__( 'Subtitle', 'wpbingo' ),
					]
				);
				$repeater->add_control(
					'description',
					[
						'label' => __( 'Description', 'wpbingo' ),
						'type' => \Elementor\Controls_Manager::WYSIWYG,
						'dynamic'               => [
								'active'   => true,
							],
						'default'               => esc_html__( 'Enter info box description', 'wpbingo' ),
					]
				);

				$repeater->add_group_control(
					\Elementor\Group_Control_Background::get_type(),
					[
						'name' => 'background',
						'types' => [ 'classic', 'gradient' ],
						'selector' => '{{WRAPPER}} .bwp-info-box {{CURRENT_ITEM}}',
					]
				);
				
			$repeater->end_controls_tab();

			$repeater->start_controls_tab( 'tab_icon_image', [ 'label' => esc_html__( 'Image/Icon', 'wpbingo' ) ] );
				$repeater->add_control(
					'icon_image_type',
					[
						'label'                 => esc_html__( 'Type', 'wpbingo' ),
						'type'                  => Controls_Manager::CHOOSE,
						'label_block'           => false,
						'options'               => [
							'none'  => [
								'title' => esc_html__( 'None', 'wpbingo' ),
								'icon'  => 'eicon-ban',
							],
							'icon'  => [
								'title' => esc_html__( 'Icon', 'wpbingo' ),
								'icon'  => 'eicon-star',
							],
							'image' => [
								'title' => esc_html__( 'Image', 'wpbingo' ),
								'icon'  => 'eicon-image-bold',
							],
						],
						'default'               => 'image',
					]
				);
				$repeater->add_control(
					'selected_icon',
					[
						'label'                 => esc_html__( 'Icon', 'wpbingo' ),
						'type'                  => Controls_Manager::ICONS,
						'label_block'           => true,
						'default'               => [
							'value'     => 'fas fa-check',
							'library'   => 'fa-solid',
						],
						'fa4compatibility'      => 'icon',
						'condition'             => [
							'icon_image_type'     => 'icon',
						],
					]
				);
				$repeater->add_control(
					'image',
					[
						'label'                 => esc_html__( 'Image', 'wpbingo' ),
						'type'                  => Controls_Manager::MEDIA,
						'dynamic'               => [
							'active'   => true,
						],
						'default'               => [
							'url' => Utils::get_placeholder_image_src(),
						],
						'condition'             => [
							'icon_image_type' => 'image',
						],
					]
				);
			$repeater->end_controls_tab();

			$repeater->start_controls_tab( 'tab_link', [ 'label' => esc_html__( 'Link', 'wpbingo' ) ] );
				$repeater->add_control(
					'link_type',
					[
						'label'                 => esc_html__( 'Link Type', 'wpbingo' ),
						'type'                  => Controls_Manager::SELECT,
						'default'               => 'none',
						'options'               => [
							'none'              => esc_html__( 'None', 'wpbingo' ),
							'box'       	    => esc_html__( 'Box', 'wpbingo' ),
							'icon_image'        => esc_html__( 'Image/Icon', 'wpbingo' ),
							'title'             => esc_html__( 'Title', 'wpbingo' ),
							'button'            => esc_html__( 'Button', 'wpbingo' ),
						],
					]
				);
				$repeater->add_control(
					'link',
					[
						'label'                 => esc_html__( 'Link', 'wpbingo' ),
						'type'                  => Controls_Manager::URL,
						'dynamic'               => [
							'active'   => true,
						],
						'default'               => [
							'url' => '#',
						],
						'condition'             => [
							'link_type!'   => 'none',
						],
					]
				);
				$repeater->add_control(
					'button_visible',
					[
						'label'        => esc_html__( 'Show Button', 'wpbingo' ),
						'type'         => Controls_Manager::SWITCHER,
						'default'      => 'no',
						'label_on'     => esc_html__( 'Yes', 'wpbingo' ),
						'label_off'    => esc_html__( 'No', 'wpbingo' ),
						'return_value' => 'yes',
						'condition'    => [
							'link_type' => 'box',
						],
					]
				);
				$repeater->add_control(
					'button_text',
					[
						'label'                 => esc_html__( 'Button Text', 'wpbingo' ),
						'type'                  => Controls_Manager::TEXT,
						'dynamic'               => [
							'active'   => true,
						],
						'default'               => esc_html__( 'Get Started', 'wpbingo' ),
						'conditions'            => [
							'relation' => 'or',
							'terms' => [
								[
									'name'     => 'link_type',
									'operator' => '==',
									'value'    => 'button',
								],
								[
									'relation' => 'and',
									'terms' => [
										[
											'name'     => 'link_type',
											'operator' => '==',
											'value'    => 'box',
										],
										[
											'name'     => 'button_visible',
											'operator' => '==',
											'value'    => 'yes',
										],
									],
								],
							],
						],
					]
				);
				$repeater->add_control(
					'select_button_icon',
					[
						'label'                 => esc_html__( 'Button Icon', 'wpbingo' ),
						'type'                  => Controls_Manager::ICONS,
						'label_block'           => true,
						'fa4compatibility'      => 'button_icon',
						'conditions'            => [
							'relation' => 'or',
							'terms' => [
								[
									'name'     => 'link_type',
									'operator' => '==',
									'value'    => 'button',
								],
								[
									'relation' => 'and',
									'terms' => [
										[
											'name'     => 'link_type',
											'operator' => '==',
											'value'    => 'box',
										],
										[
											'name'     => 'button_visible',
											'operator' => '==',
											'value'    => 'yes',
										],
									],
								],
							],
						],
					]
				);
				$repeater->add_control(
					'button_icon_position',
					[
						'label' => esc_html__( 'Icon Position', 'wpbingo' ),
						'type' => Controls_Manager::SELECT,
						'default' => 'left',
						'options' => [
							'left' => esc_html__( 'Before', 'wpbingo' ),
							'right' => esc_html__( 'After', 'wpbingo' ),
						],
						'conditions'            => [
							'relation' => 'or',
							'terms' => [
								[
									'relation' => 'and',
									'terms' => [
										[
											'name'     => 'link_type',
											'operator' => '==',
											'value'    => 'button',
										],
										[
											'name'     => 'select_button_icon[value]',
											'operator' => '!=',
											'value'    => '',
										],
									],
								],
								[
									'relation' => 'and',
									'terms' => [
										[
											'name'     => 'link_type',
											'operator' => '==',
											'value'    => 'box',
										],
										[
											'name'     => 'button_visible',
											'operator' => '==',
											'value'    => 'yes',
										],
										[
											'name'     => 'select_button_icon[value]',
											'operator' => '!=',
											'value'    => '',
										],
									],
								],
							],
						],
					]
				);
				$repeater->add_responsive_control(
					'icon_indent',
					[
						'label' => esc_html__( 'Icon Spacing', 'wpbingo' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'em', 'rem' ],
						'range' => [
							'px' => [
								'max' => 50,
							],
						],
						'default' => [
							'size' => 7,
							'unit' => 'px',
						],
						'conditions'            => [
							'relation' => 'or',
							'terms' => [
								[
									'relation' => 'and',
									'terms' => [
										[
											'name'     => 'link_type',
											'operator' => '==',
											'value'    => 'button',
										],
										[
											'name'     => 'select_button_icon[value]',
											'operator' => '!=',
											'value'    => '',
										],
									],
								],
								[
									'relation' => 'and',
									'terms' => [
										[
											'name'     => 'link_type',
											'operator' => '==',
											'value'    => 'box',
										],
										[
											'name'     => 'button_visible',
											'operator' => '==',
											'value'    => 'yes',
										],
										[
											'name'     => 'select_button_icon[value]',
											'operator' => '!=',
											'value'    => '',
										],
									],
								],
							],
						],
						'selectors' => [
							'{{WRAPPER}} .bwp-info-box {{CURRENT_ITEM}} .bwp-button .bwp-button-icon.bwp-align-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
							'{{WRAPPER}} .bwp-info-box {{CURRENT_ITEM}} .bwp-button .bwp-button-icon.bwp-align-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
						],
					]
				);
				$repeater->add_responsive_control(
					'icon_position',
					[
						'label' => esc_html__( 'Adjust Vertical Position', 'wpbingo' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'em', 'rem' ],
						'range' => [
							'px' => [
								'min' => -15,
								'max' => 15,
							],
						],
						'conditions'            => [
							'relation' => 'or',
							'terms' => [
								[
									'relation' => 'and',
									'terms' => [
										[
											'name'     => 'link_type',
											'operator' => '==',
											'value'    => 'button',
										],
										[
											'name'     => 'select_button_icon[value]',
											'operator' => '!=',
											'value'    => '',
										],
									],
								],
								[
									'relation' => 'and',
									'terms' => [
										[
											'name'     => 'link_type',
											'operator' => '==',
											'value'    => 'box',
										],
										[
											'name'     => 'button_visible',
											'operator' => '==',
											'value'    => 'yes',
										],
										[
											'name'     => 'select_button_icon[value]',
											'operator' => '!=',
											'value'    => '',
										],
									],
								],
							],
						],
						'selectors' => [
							'{{WRAPPER}} .bwp-info-box {{CURRENT_ITEM}} .bwp-button .bwp-button-icon' => 'top: {{SIZE}}{{UNIT}};position: relative;',
						],
					]
				);

			$repeater->end_controls_tab();

		$repeater->end_controls_tabs();

		$this->add_control(
			'info_boxes',
			[
				'label'  => '',
				'type'   => \Elementor\Controls_Manager::REPEATER,
				'default'   => [
					[
						'title' => esc_html__( 'Info Box 1', 'wpbingo' ),
					],
					[
						'title' => esc_html__( 'Info Box 2', 'wpbingo' ),
					],
					[
						'title' => esc_html__( 'Info Box 3', 'wpbingo' ),
					],
				],
				'fields' => $repeater->get_controls(),
				'title_field'   => '{{{ title }}}',
			],
		);
		$this->add_control(
			'layout',
			[
				'label' => __( 'Layout', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => [
					'grid' 			=> __( 'Grid', 'wpbingo' ),
					'carousel'  	=> __( 'Carousel', 'wpbingo' ),
				],
			]
		);
		$this->add_responsive_control(
			'columns',
			array(
				'label'              => esc_html__( 'Columns', 'wpbingo' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '3',
				'tablet_default'     => '2',
				'mobile_default'     => '1',
				'options'            => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
					'7' => '7',
					'8' => '8',
				),
				'prefix_class'       => 'elementor-grid%s-',
				'condition'          => array(
					'layout' => 'grid',
				),
			)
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
		$this->add_control(
			'sub_title_html_tag',
			[
				'label'                 => esc_html__( 'Subtitle HTML Tag', 'wpbingo' ),
				'type'                  => Controls_Manager::SELECT,
				'default'               => 'h5',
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
		$this->add_control(
			'equal_height_boxes',
			[
				'label'                 => esc_html__( 'Equal Height Boxes', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => '',
				'label_on'              => esc_html__( 'On', 'wpbingo' ),
				'label_off'             => esc_html__( 'Off', 'wpbingo' ),
				'return_value'          => 'yes',
				'frontend_available'    => true,
				'condition'          => array(
					'layout' => 'carousel',
				),
			]
		);

		$this->end_controls_section();
	}

	protected function register_content_carousel_settings_controls() {
		$this->start_controls_section(
			'section_carousel_settings',
			[
				'label'                 => esc_html__( 'Carousel Settings', 'wpbingo' ),
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_responsive_control(
			'items',
			[
				'label'                 => esc_html__( 'Visible Items', 'wpbingo' ),
				'description'           => esc_html__( 'Number of slides visible at the same time on slider\'s container.', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 3 ],
				'tablet_default'        => [ 'size' => 2 ],
				'mobile_default'        => [ 'size' => 1 ],
				'range'                 => [
					'px' => [
						'max'   => 10,
						'min'   => 0.1,
						'step'  => 0.1,
					],
				],
				'size_units'            => '',
				'separator'             => 'before',
				'condition'             => [
					'layout'          => 'carousel',
				],
			]
		);

		$this->add_responsive_control(
			'scroll',
			[
				'label'                 => esc_html__( 'Items Scroll', 'wpbingo' ),
				'description'           => esc_html__( 'Set how many slide\'s are scrolled per swipe.', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 1 ],
				'tablet_default'        => [ 'size' => 1 ],
				'mobile_default'        => [ 'size' => 1 ],
				'range'                 => [
					'px' => [
						'min'   => 1,
						'max'   => 10,
						'step'  => 1,
					],
				],
				'size_units'            => '',
				'separator'             => 'before',
				'condition'             => [
					'layout'          => 'carousel',
				],
			]
		);

		$this->add_responsive_control(
			'margin',
			[
				'label'                 => esc_html__( 'Items Gap', 'wpbingo' ),
				'description'           => esc_html__( 'Distance between slides (in px)', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 30 ],
				'tablet_default'        => [ 'size' => 15 ],
				'mobile_default'        => [ 'size' => 15 ],
				'range'                 => [
					'px' => [
						'min'   => 0,
						'max'   => 100,
						'step'  => 1,
					],
				],
				'size_units'            => '',
				'separator'             => 'before',
				'condition'             => [
					'layout'          => 'carousel',
				],
			]
		);

		$this->add_control(
			'slider_speed',
			[
				'label'                 => esc_html__( 'Transition Duration', 'wpbingo' ),
				'description'           => esc_html__( 'Duration of transition between slides (in ms)', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 500 ],
				'range'                 => [
					'px' => [
						'min'   => 100,
						'max'   => 3000,
						'step'  => 1,
					],
				],
				'size_units'            => '',
				'separator'             => 'before',
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label'                 => esc_html__( 'Autoplay', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => 'yes',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'separator'             => 'before',
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_control(
			'pause_on_hover',
			[
				'label'                 => esc_html__( 'Pause on Hover', 'wpbingo' ),
				'description'           => '',
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => '',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'frontend_available'    => true,
				'condition'             => [
					'layout'   => 'carousel',
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'pause_on_interaction',
			[
				'label'                 => esc_html__( 'Pause on Interaction', 'wpbingo' ),
				'description'           => esc_html__( 'Disables autoplay completely on first interaction with the carousel.', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => '',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'frontend_available'    => true,
				'condition'             => [
					'layout'   => 'carousel',
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'                 => esc_html__( 'Autoplay Speed', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 3000 ],
				'range'                 => [
					'px' => [
						'min'   => 500,
						'max'   => 5000,
						'step'  => 1,
					],
				],
				'size_units'            => '',
				'condition'             => [
					'layout'   => 'carousel',
					'autoplay' => 'yes',
				],
			]
		);

		$this->add_control(
			'infinite_loop',
			[
				'label'                 => esc_html__( 'Infinite Loop', 'wpbingo' ),
				'description'           => esc_html__( 'Enables continuous loop mode', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => 'yes',
				'label_on'          	=> esc_html__( 'Yes', 'wpbingo' ),
				'label_off'         	=> esc_html__( 'No', 'wpbingo' ),
				'return_value'      	=> 'yes',
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_control(
			'centered_slides',
			[
				'label'                 => esc_html__( 'Centered Slides', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'separator'             => 'before',
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_control(
			'grab_cursor',
			[
				'label'                 => esc_html__( 'Grab Cursor', 'wpbingo' ),
				'description'           => esc_html__( 'Shows grab cursor when you hover over the slider', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => '',
				'label_on'              => esc_html__( 'Show', 'wpbingo' ),
				'label_off'             => esc_html__( 'Hide', 'wpbingo' ),
				'return_value'          => 'yes',
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_control(
			'navigation_heading',
			[
				'label'                 => esc_html__( 'Navigation', 'wpbingo' ),
				'type'                  => Controls_Manager::HEADING,
				'separator'             => 'before',
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_control(
			'arrows',
			[
				'label'                 => esc_html__( 'Arrows', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => 'yes',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_control(
			'arrows_hide_over',
			[
				'label'                 => esc_html__( 'Hide Over', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => 'no',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'condition'             => [
					'layout' => 'carousel',
					'arrows' => 'yes',
				],
			]
		);

		$this->add_control(
			'width_arrows_hide_over',
			[
				'label'                 => esc_html__( 'Width Hide Over', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 1199 ],
				'range'                 => [
					'px' => [
						'min'   => 0,
						'max'   => 2000,
						'step'  => 1,
					],
				],
				'size_units'            => '',
				'condition'             => [
					'layout'   => 'carousel',
					'arrows_hide_over' => 'yes',
					'arrows' => 'yes',
				],
			]
		);

		$this->add_control(
			'arrows_hide_under',
			[
				'label'                 => esc_html__( 'Hide Under', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => 'yes',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'condition'             => [
					'layout' => 'carousel',
					'arrows' => 'yes',
				],
			]
		);

		$this->add_control(
			'width_arrows_hide_under',
			[
				'label'                 => esc_html__( 'Width Hide Under', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 1199 ],
				'range'                 => [
					'px' => [
						'min'   => 0,
						'max'   => 1200,
						'step'  => 1,
					],
				],
				'size_units'            => '',
				'condition'             => [
					'layout'   => 'carousel',
					'arrows_hide_under' => 'yes',
					'arrows' => 'yes',
				],
			]
		);

		$this->add_control(
			'navigation_previous_icon',
			array(
				'label'                  => esc_html__( 'Previous Arrow Icon', 'wpbingo' ),
				'type'                   => Controls_Manager::ICONS,
				'fa4compatibility'       => 'icon',
				'skin'                   => 'inline',
				'label_block'            => false,
				'skin_settings' => [
					'inline' => [
						'none' => [
							'label' => 'Default',
							'icon' => 'eicon-chevron-left',
						],
						'icon' => [
							'icon' => 'eicon-star',
						],
					],
				],
				'recommended' => [
					'fa-regular' => [
						'arrow-alt-circle-left',
						'caret-square-left',
					],
					'fa-solid' => [
						'angle-double-left',
						'angle-left',
						'arrow-alt-circle-left',
						'arrow-circle-left',
						'arrow-left',
						'caret-left',
						'caret-square-left',
						'chevron-circle-left',
						'chevron-left',
						'long-arrow-alt-left',
					],
				],
				'condition'             => [
					'layout' => 'carousel',
					'arrows'   => 'yes',
				],
			)
		);

		$this->add_control(
			'navigation_next_icon',
			array(
				'label'                  => esc_html__( 'Next Arrow Icon', 'wpbingo' ),
				'type'                   => Controls_Manager::ICONS,
				'fa4compatibility'       => 'icon',
				'skin'                   => 'inline',
				'label_block'            => false,
				'skin_settings' => [
					'inline' => [
						'none' => [
							'label' => 'Default',
							'icon' => 'eicon-chevron-right',
						],
						'icon' => [
							'icon' => 'eicon-star',
						],
					],
				],
				'recommended' => [
					'fa-regular' => [
						'arrow-alt-circle-right',
						'caret-square-right',
					],
					'fa-solid' => [
						'angle-double-right',
						'angle-right',
						'arrow-alt-circle-right',
						'arrow-circle-right',
						'arrow-right',
						'caret-right',
						'caret-square-right',
						'chevron-circle-right',
						'chevron-right',
						'long-arrow-alt-right',
					],
				],
				'condition'             => [
					'layout' => 'carousel',
					'arrows'   => 'yes',
				],
			)
		);

		$this->add_control(
			'arrows_type',
			[
				'label'                 => esc_html__( 'Arrows Type', 'wpbingo' ),
				'type'                  => Controls_Manager::SELECT,
				'default'               => 'hover-show',
				'options'               => [
					'hover-show'     => esc_html__( 'Hover Show', 'wpbingo' ),
					'always-show'    => esc_html__( 'Always Show', 'wpbingo' ),
				],
				'condition'             => [
					'layout' => 'carousel',
					'arrows'   => 'yes',
				],
			]
		);

		$this->add_control(
			'dots',
			[
				'label'                 => esc_html__( 'Pagination', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => 'yes',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'separator'             => 'before',
				'condition'             => [
					'layout' => 'carousel',
				],
			]
		);

		$this->add_control(
			'dots_hide_over',
			[
				'label'                 => esc_html__( 'Hide Over', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => 'yes',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'condition'             => [
					'layout' => 'carousel',
					'dots' => 'yes',
				],
			]
		);

		$this->add_control(
			'width_dots_hide_over',
			[
				'label'                 => esc_html__( 'Width Hide Over', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 1199 ],
				'range'                 => [
					'px' => [
						'min'   => 0,
						'max'   => 2000,
						'step'  => 1,
					],
				],
				'size_units'            => '',
				'condition'             => [
					'layout'   => 'carousel',
					'dots_hide_over' => 'yes',
					'dots' => 'yes',
				],
			]
		);

		$this->add_control(
			'dots_hide_under',
			[
				'label'                 => esc_html__( 'Hide Under', 'wpbingo' ),
				'type'                  => Controls_Manager::SWITCHER,
				'default'               => 'no',
				'label_on'              => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'             => esc_html__( 'No', 'wpbingo' ),
				'return_value'          => 'yes',
				'condition'             => [
					'layout' => 'carousel',
					'dots' => 'yes',
				],
			]
		);

		$this->add_control(
			'width_dots_hide_under',
			[
				'label'                 => esc_html__( 'Width Hide Under', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => 1199 ],
				'range'                 => [
					'px' => [
						'min'   => 0,
						'max'   => 1200,
						'step'  => 1,
					],
				],
				'size_units'            => '',
				'condition'             => [
					'layout'   => 'carousel',
					'dots_hide_under' => 'yes',
					'dots' => 'yes',
				],
			]
		);

		$this->add_control(
			'pagination_type',
			[
				'label'                 => esc_html__( 'Pagination Type', 'wpbingo' ),
				'type'                  => Controls_Manager::SELECT,
				'default'               => 'bullets',
				'options'               => [
					'bullets'  => esc_html__( 'Dots', 'wpbingo' ),
					'fraction' => esc_html__( 'Fraction', 'wpbingo' ),
				],
				'condition'             => [
					'layout' => 'carousel',
					'dots'   => 'yes',
				],
			]
		);

		$this->add_control(
			'scrollbar',
			[
				'label'         => esc_html__( 'Scrollbar', 'wpbingo' ),
				'type'          => Controls_Manager::SWITCHER,
				'default'       => '',
				'label_on'      => esc_html__( 'Yes', 'wpbingo' ),
				'label_off'     => esc_html__( 'No', 'wpbingo' ),
				'return_value'  => 'yes',
				'separator'             => 'before',
				'condition'     => [
					'layout' => 'carousel',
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
		$this->add_responsive_control(
			'position_icon_image',
			[
				'label' => esc_html__( 'Icon/Image Position', 'wpbingo' ),
				'type' => Controls_Manager::CHOOSE,
				'default' => 'top',
				'mobile_default' => 'top',
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'wpbingo' ),
						'icon' => 'eicon-h-align-left',
					],
					'top' => [
						'title' => esc_html__( 'Top', 'wpbingo' ),
						'icon' => 'eicon-v-align-top',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'wpbingo' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'selectors_dictionary' => [
					'left'  => 'display: flex;',
					'top'   => '',
					'right' => 'display: flex;flex-direction: row-reverse;text-align: end;',
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box' => '{{VALUE}}',
					'{{WRAPPER}} .bwp-info-box .info-box > a' => '{{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'content_vertical_alignment',
			[
				'label' => esc_html__( 'Vertical Alignment', 'wpbingo' ),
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
				'selectors_dictionary' => [
					'top'      => '',
					'middle'   => 'align-items: center;',
					'bottom'   => 'align-items: flex-end;',
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box' => '{{VALUE}}',
					'{{WRAPPER}} .bwp-info-box .info-box > a' => '{{VALUE}}',
				],
				'condition' => [
					'position_icon_image!' => 'top',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'info_box_border',
				'selector' => '{{WRAPPER}} .bwp-info-box .info-box',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'horizontal_align',
			[
				'label' => __( 'Alignment', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'wpbingo' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'wpbingo' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'wpbingo' ),
						'icon' => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'wpbingo' ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'default' => 'left',
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'columns_gap',
			array(
				'label'          => esc_html__( 'Columns Gap', 'wpbingo' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => array( 'px', '%', 'em', 'rem', 'vw', 'custom' ),
				'default'        => array(
					'size' => 30,
					'unit' => 'px',
				),
				'range'          => array(
					'px' => array(
						'max' => 100,
					),
				),
				'tablet_default' => array(
					'unit' => 'px',
				),
				'mobile_default' => array(
					'unit' => 'px',
				),
				'selectors'      => array(
					'{{WRAPPER}}' => '--grid-column-gap: {{SIZE}}{{UNIT}}',
				),
				'condition'      => array(
					'layout' => 'grid',
				),
			)
		);
		$this->add_responsive_control(
			'rows_gap',
			array(
				'label'          => esc_html__( 'Rows Gap', 'wpbingo' ),
				'type'           => Controls_Manager::SLIDER,
				'default'        => array(
					'size' => 30,
					'unit' => 'px',
				),
				'size_units'     => array( 'px', '%', 'em', 'rem', 'vw', 'custom' ),
				'range'          => array(
					'px' => array(
						'max' => 100,
					),
				),
				'tablet_default' => array(
					'unit' => 'px',
				),
				'mobile_default' => array(
					'unit' => 'px',
				),
				'selectors'      => array(
					'{{WRAPPER}}' => '--grid-row-gap: {{SIZE}}{{UNIT}}',
				),
				'condition'      => array(
					'layout' => 'grid',
				),
			)
		);
		$this->add_responsive_control(
			'padding_info',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_icon_controls() {
		$this->start_controls_section(
			'section_icon_style',
			[
				'label' => __( 'Icon', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->start_controls_tabs( 'icon_colors' );
		$this->start_controls_tab(
			'icon_colors_normal',
			[
				'label' => esc_html__( 'Normal', 'wpbingo' ),
			]
		);
		$this->add_control(
			'icon_color',
			[
				'label' => __( 'Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon svg path' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'icon_bg_color',
			[
				'label' => __( 'Background', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'icon_colors_hover',
			[
				'label' => esc_html__( 'Hover', 'wpbingo' ),
			]
		);
		$this->add_control(
			'icon_color_hover',
			[
				'label' => __( 'Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon:hover svg path' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'icon_bg_color_hover',
			[
				'label' => __( 'Background', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon:hover' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'hover_border_color',
			[
				'label' => esc_html__( 'Border Color', 'wpbingo' ),
				'type' => Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}}.bwp-info-box .info-box-wrapper .content-icon:hover' => 'border-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'hover_icon_animation',
			[
				'label' => esc_html__( 'Hover Animation', 'wpbingo' ),
				'type' => Controls_Manager::HOVER_ANIMATION,
			]
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'icon_size',
			[
				'label' => esc_html__( 'Size', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'range' => [
					'px' => [
						'min' => 6,
						'max' => 300,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_padding',
			[
				'label' => esc_html__( 'Padding', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon' => 'padding: {{SIZE}}{{UNIT}};',
				],
				'range' => [
					'px' => [
						'max' => 50,
					],
					'em' => [
						'min' => 0,
						'max' => 5,
					],
					'rem' => [
						'min' => 0,
						'max' => 5,
					],
				],
			]
		);
		$active_breakpoints = Plugin::$instance->breakpoints->get_active_breakpoints();

		$rotate_device_args = [];

		$rotate_device_settings = [
			'default' => [
				'unit' => 'deg',
			],
		];

		foreach ( $active_breakpoints as $breakpoint_name => $breakpoint ) {
			$rotate_device_args[ $breakpoint_name ] = $rotate_device_settings;
		}

		$this->add_responsive_control(
			'rotate',
			[
				'label' => esc_html__( 'Rotate', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'deg', 'grad', 'rad', 'turn', 'custom' ],
				'default' => [
					'unit' => 'deg',
				],
				'tablet_default' => [
					'unit' => 'deg',
				],
				'mobile_default' => [
					'unit' => 'deg',
				],
				'device_args' => $rotate_device_args,
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon i' => 'transform: rotate({{SIZE}}{{UNIT}});',
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon svg' => 'transform: rotate({{SIZE}}{{UNIT}});',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'border',
				'selector' => '{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'margin_icon',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'wpbingo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-wrapper .content-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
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
					'{{WRAPPER}} .bwp-info-box .content-image img' => 'width: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .bwp-info-box .content-image' => 'max-width: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .bwp-info-box .content-image img' => 'height: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .bwp-info-box .content-image img' => 'object-fit: {{VALUE}};',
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
					'{{WRAPPER}} .bwp-info-box .content-image img' => 'object-position: {{VALUE}};',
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

		$this->add_control(
			'opacity',
			[
				'label' => esc_html__( 'Opacity', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .content-image img' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name' => 'css_filters',
				'selector' => '{{WRAPPER}} .bwp-info-box .content-image img',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'hover',
			[
				'label' => esc_html__( 'Hover', 'wpbingo' ),
			]
		);

		$this->add_control(
			'opacity_hover',
			[
				'label' => esc_html__( 'Opacity', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}}:hover .bwp-info-box .content-image img' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name' => 'css_filters_hover',
				'selector' => '{{WRAPPER}}:hover .bwp-info-box .content-image img',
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
					'{{WRAPPER}} .bwp-info-box .content-image img' => 'transition-duration: {{SIZE}}s',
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
				'selector' => '{{WRAPPER}} .bwp-info-box .content-image img',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'margin_image',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .content-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .bwp-info-box .content-image img, {{WRAPPER}} .bwp-info-box .content-image a' => 
					'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'space_odd_item',
			[
				'label' => __( 'Odd Item', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .swiper-wrapper .info-box:nth-child(odd)' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'space_even_item',
			[
				'label' => __( 'Even Item', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .swiper-wrapper .info-box:nth-child(even)' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'selector' => '{{WRAPPER}} .bwp-info-box .content-image img',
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
					'{{WRAPPER}} .bwp-info-box .info-box-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'title_bg_color',
			[
				'label' => __( 'Background', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-title' => 'background: {{VALUE}};padding:0 5px;',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .bwp-info-box .info-box-title',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				],
			]
		);
		$this->add_responsive_control(
			'margin_title',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'padding_title',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
			]
		);
		$this->add_control(
			'subtitle_color',
			[
				'label' => __( 'Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-subtitle' => 'color: {{VALUE}};',
				],
				'global' => [
					'default' => Global_Colors::COLOR_TEXT,
				],
			]
		);
		$this->add_control(
			'subtitle_bg_color',
			[
				'label' => __( 'Background', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-subtitle' => 'background: {{VALUE}};padding:0 5px;',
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
				'selector' => '{{WRAPPER}} .bwp-info-box .info-box-subtitle',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
			]
		);
		$this->add_responsive_control(
			'margin_subtitle',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'padding_subtitle',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-subtitle ' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
			]
		);
		$this->add_control(
			'description_color',
			[
				'label' => __( 'Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-description p' => 'color: {{VALUE}};',
				],
				'global' => [
					'default' => Global_Colors::COLOR_TEXT,
				],
			]
		);
		$this->add_control(
			'description_bg_color',
			[
				'label' => __( 'Background', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-description p' => 'background: {{VALUE}};padding:0 5px;',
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
				'selector' => '{{WRAPPER}} .bwp-info-box .info-box-description p',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
			]
		);
		$this->add_responsive_control(
			'margin_description',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-description p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'padding_description',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-description p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

	}

	protected function register_style_button_controls() {
		// Button selectors
		$button_selectors = [
			'{{WRAPPER}} .bwp-info-box .bwp-button',
		];
		$button_hover_selectors = [
			'{{WRAPPER}} .bwp-info-box .bwp-button:hover'
		];
		$button_selector = implode( ',', $button_selectors );
		$button_hover_selector = implode( ',', $button_hover_selectors );

		$this->start_controls_section(
			'section_button_style',
			[
				'label' => __( 'Button', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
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
					'{{WRAPPER}} .bwp-info-box .bwp-button-icon svg path' => 'fill: {{VALUE}};',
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
					'{{WRAPPER}} .bwp-info-box .bwp-button:hover .bwp-button-icon svg path' => 'fill: {{VALUE}};',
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
			'style_8'  => __( 'Shadow', 'wpbingo' )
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
					'{{WRAPPER}} .bwp-info-box .bwp-button.style_1:before' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-info-box .bwp-button.style_2:before, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_3:before, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_3:after' => 'border-bottom-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-info-box .bwp-button.style_4:before, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_4:after, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_4 .bwp-button-content-wrapper:before, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_4 .bwp-button-content-wrapper:after, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_5:before, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_5:after, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_6:before, 
					{{WRAPPER}} .bwp-info-box .bwp-button.style_6:after' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-info-box .bwp-button.style_7 .mouse' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-info-box .bwp-button.style_8:hover' => 'box-shadow: 0 0 0 .2rem {{VALUE}};',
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
		$this->add_responsive_control(
			'min_width_button',
			[
				'label' => __( 'Min Width', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .bwp-button' => 'min-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'width_button',
			[
				'label' => __( 'Width', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .bwp-button' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'height_button',
			[
				'label' => __( 'Height', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .bwp-button' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'border_radius',
			[
				'label' => __( 'Border Radius', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .bwp-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'button_padding',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .bwp-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_content_info_controls() {
		$this->start_controls_section(
			'content_info_style',
			[
				'label' => __( 'Content Info', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'postion_contents',
			[
				'label' => __( 'Position Content', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'inside'  => __( 'Inside', 'wpbingo' ),
					'outside' => __( 'Outside', 'wpbingo' ),
				],
				'condition'   => [
                    'position_icon_image' => ["top"],
                ],
				'default' => 'outside',
			]
		);
		$this->add_responsive_control(
			'vertical_alignment',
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
				'selectors_dictionary' => [
					'top' => 'top:0;transform: translateY(0);bottom:auto;',
					'middle' => 'top:50%;transform: translateY(-50%);bottom:auto;',
					'bottom' => 'bottom:0;transform: translateY(0);top:auto;',
				],
				'condition'   => [
                    'postion_contents' => ["inside"],
                ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-content' => '{{VALUE}};display:flex;flex-direction: column;position: absolute;width: 100%;left: 0;',
				]
			]
		);
		$this->add_responsive_control(
			'horizontal_alignment',
			[
				'label' => __( 'Horizontal Alignment', 'wpbingo' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'wpbingo' ),
						'icon' => 'eicon-h-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'wpbingo' ),
						'icon' => 'eicon-h-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'wpbingo' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'default' => 'left',
				'selectors_dictionary' => [
					'left' => 'align-items: flex-start',
					'center' => 'align-items: center;',
					'right' => 'align-items: flex-end;',
				],
				'condition'   => [
                    'postion_contents' => ["inside"],
                ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-content' => '{{VALUE}};',
				]
				
			]
		);
		$this->add_responsive_control(
			'content_info_margin',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_info_padding',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_info_border_radius',
			[
				'label' => __( 'Border Radius', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .info-box-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function register_style_arrows_controls() {
		$this->start_controls_section(
			'section_arrows_style',
			[
				'label'                 => esc_html__( 'Arrows', 'wpbingo' ),
				'tab'                   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout'        => 'carousel',
					'arrows'        => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'arrows_size',
			[
				'label'                 => esc_html__( 'Arrows Size', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'default'               => [ 'size' => '14' ],
				'range'                 => [
					'px' => [
						'min'   => 15,
						'max'   => 100,
						'step'  => 1,
					],
				],
				'size_units'            => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .bwp-slider-arrow' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'left_arrow_position',
			[
				'label'                 => esc_html__( 'Align Left Arrow', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'range'                 => [
					'px' => [
						'min'   => -100,
						'max'   => 40,
						'step'  => 1,
					],
				],
				'size_units'            => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .elementor-swiper-button-prev' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'right_arrow_position',
			[
				'label'                 => esc_html__( 'Align Right Arrow', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'range'                 => [
					'px' => [
						'min'   => -100,
						'max'   => 40,
						'step'  => 1,
					],
				],
				'size_units'            => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .elementor-swiper-button-next' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'navigation_position',
			[
				'label' => __( 'Position', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .bwp-slider-arrow' => 'top: {{SIZE}}%;',
				],
			]
		);
		$this->add_responsive_control(
			'navigation_position_left',
			[
				'label' => __( 'Left icon position', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [
					'px' => [
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .bwp-slider-arrow.bwp-swiper-button-prev' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'navigation_position_right',
			[
				'label' => __( 'Right icon position', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
					'{{WRAPPER}} .bwp-info-box .bwp-slider-arrow.bwp-swiper-button-next' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_arrows_style' );

		$this->start_controls_tab(
			'tab_arrows_normal',
			[
				'label'                 => esc_html__( 'Normal', 'wpbingo' ),
			]
		);

		$this->add_control(
			'arrows_bg_color_normal',
			[
				'label'                 => esc_html__( 'Background Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .bwp-slider-arrow' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrows_color_normal',
			[
				'label'                 => esc_html__( 'Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .bwp-slider-arrow' => 'color: {{VALUE}};',
					'{{WRAPPER}} .bwp-slider-arrow svg path' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'                  => 'arrows_border_normal',
				'label'                 => esc_html__( 'Border', 'wpbingo' ),
				'placeholder'           => '1px',
				'default'               => '1px',
				'selector'              => '{{WRAPPER}} .bwp-slider-arrow',
			]
		);

		$this->add_control(
			'arrows_border_radius_normal',
			[
				'label'                 => esc_html__( 'Border Radius', 'wpbingo' ),
				'type'                  => Controls_Manager::DIMENSIONS,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .bwp-slider-arrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_arrows_hover',
			[
				'label'                 => esc_html__( 'Hover', 'wpbingo' ),
			]
		);

		$this->add_control(
			'arrows_bg_color_hover',
			[
				'label'                 => esc_html__( 'Background Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .bwp-slider-arrow:hover' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrows_color_hover',
			[
				'label'                 => esc_html__( 'Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .bwp-slider-arrow:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} .bwp-slider-arrow:hover svg path' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrows_border_color_hover',
			[
				'label'                 => esc_html__( 'Border Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .bwp-slider-arrow:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'arrows_padding',
			[
				'label'                 => esc_html__( 'Padding', 'wpbingo' ),
				'type'                  => Controls_Manager::DIMENSIONS,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .bwp-slider-arrow' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator'             => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_dots_controls() {
		$this->start_controls_section(
			'section_dots_style',
			[
				'label'                 => esc_html__( 'Pagination: Dots', 'wpbingo' ),
				'tab'                   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'dots'              => 'yes',
					'pagination_type'   => 'bullets',
					'layout'            => 'carousel',
				],
			]
		);

		$this->add_control(
			'dots_position',
			[
				'label'                 => esc_html__( 'Position', 'wpbingo' ),
				'type'                  => Controls_Manager::SELECT,
				'options'               => [
					'inside'     => esc_html__( 'Inside', 'wpbingo' ),
					'outside'    => esc_html__( 'Outside', 'wpbingo' ),
				],
				'default'               => 'outside',
			]
		);

		$this->add_responsive_control(
			'dots_size',
			[
				'label'                 => esc_html__( 'Size', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'range'                 => [
					'px' => [
						'min'   => 2,
						'max'   => 40,
						'step'  => 1,
					],
				],
				'size_units'            => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'dots_spacing',
			[
				'label'                 => esc_html__( 'Spacing', 'wpbingo' ),
				'type'                  => Controls_Manager::SLIDER,
				'range'                 => [
					'px' => [
						'min'   => 1,
						'max'   => 30,
						'step'  => 1,
					],
				],
				'size_units'            => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'margin-left: {{SIZE}}{{UNIT}}; margin-right: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->start_controls_tabs( 'tabs_dots_style' );

		$this->start_controls_tab(
			'tab_dots_normal',
			[
				'label'                 => esc_html__( 'Normal', 'wpbingo' ),
			]
		);

		$this->add_control(
			'dots_color_normal',
			[
				'label'                 => esc_html__( 'Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .bwp-swiper-slider .swiper-pagination-bullet:before' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'active_dot_color_normal',
			[
				'label'                 => esc_html__( 'Active Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors' => [
					'{{WRAPPER}} .bwp-swiper-slider .swiper-pagination-bullet-active:before' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-swiper-slider .swiper-pagination-bullet-active' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'                  => 'dots_border_normal',
				'label'                 => esc_html__( 'Border', 'wpbingo' ),
				'placeholder'           => '1px',
				'default'               => '1px',
				'selector'              => '{{WRAPPER}} .bwp-swiper-slider .swiper-pagination-bullet',
			]
		);

		$this->add_control(
			'dots_border_radius_normal',
			[
				'label'                 => esc_html__( 'Border Radius', 'wpbingo' ),
				'type'                  => Controls_Manager::DIMENSIONS,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'             => [
					'{{WRAPPER}} .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'dots_margin',
			[
				'label'                 => esc_html__( 'Margin', 'wpbingo' ),
				'type'                  => Controls_Manager::DIMENSIONS,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'allowed_dimensions'    => 'vertical',
				'placeholder'           => [
					'top'      => '',
					'right'    => 'auto',
					'bottom'   => '',
					'left'     => 'auto',
				],
				'selectors'             => [
					'{{WRAPPER}} .swiper-pagination-bullets' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_dots_hover',
			[
				'label'                 => esc_html__( 'Hover', 'wpbingo' ),
			]
		);

		$this->add_control(
			'dots_color_hover',
			[
				'label'                 => esc_html__( 'Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .swiper-pagination-bullet:hover' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'dots_border_color_hover',
			[
				'label'                 => esc_html__( 'Border Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .swiper-pagination-bullet:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_fraction_controls() {
		$this->start_controls_section(
			'section_fraction_style',
			[
				'label'                 => esc_html__( 'Pagination: Fraction', 'wpbingo' ),
				'tab'                   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'dots'              => 'yes',
					'pagination_type'   => 'fraction',
					'layout'            => 'carousel',
				],
			]
		);

		$this->add_control(
			'fraction_text_color',
			[
				'label'                 => esc_html__( 'Text Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .swiper-pagination-fraction' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'                  => 'fraction_typography',
				'label'                 => esc_html__( 'Typography', 'wpbingo' ),
				'global'                => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
				'selector'              => '{{WRAPPER}} .swiper-pagination-fraction',
			]
		);

		$this->add_responsive_control(
			'fraction_margin',
			[
				'label'                 => esc_html__( 'Margin', 'wpbingo' ),
				'type'                  => Controls_Manager::DIMENSIONS,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'allowed_dimensions'    => 'vertical',
				'placeholder'           => [
					'top'      => '',
					'right'    => 'auto',
					'bottom'   => '',
					'left'     => 'auto',
				],
				'selectors'             => [
					'{{WRAPPER}} .swiper-pagination-fraction' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_scrollbar_controls() {
		$this->start_controls_section(
			'section_scrollbar_style',
			[
				'label'                 => esc_html__( 'Scollbar', 'wpbingo' ),
				'tab'                   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout'        => 'carousel',
					'scrollbar'        => 'yes',
				],
			]
		);

		$this->add_control(
			'scrollbar_size',
			[
				'label'     => esc_html__( 'Size', 'wpbingo' ),
				'type'      => Controls_Manager::SLIDER,
				'size_units'=> ['px'],
				'range'     => [
					'px' => [
						'min' => 1,
						'max' => 10,
					],
				],
				'default'   => [
					'size' => 2,
					'unit' => 'px',
				],
				'selectors'             => [
					'{{WRAPPER}} .swiper-scrollbar' => 'height: {{SIZE}}px;',
				],
			]
		);

		$this->add_control(
			'scrollbar_bg_color',
			[
				'label'                 => esc_html__( 'Background Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .swiper-scrollbar' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'scrollbar_drag_bg_color',
			[
				'label'                 => esc_html__( 'Drag Background Color', 'wpbingo' ),
				'type'                  => Controls_Manager::COLOR,
				'default'               => '',
				'selectors'             => [
					'{{WRAPPER}} .swiper-scrollbar .swiper-scrollbar-drag' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'scrollbar_border_radius_normal',
			[
				'label'                 => esc_html__( 'Border Radius', 'wpbingo' ),
				'type'                  => Controls_Manager::DIMENSIONS,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .swiper-scrollbar, {{WRAPPER}} .swiper-scrollbar-drag' => 
					'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'scrollbar_margin',
			[
				'label'                 => esc_html__( 'Margin', 'wpbingo' ),
				'type'                  => Controls_Manager::DIMENSIONS,
				'size_units'            => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'allowed_dimensions'    => 'vertical',
				'placeholder'           => [
					'top'      => '',
					'right'    => 'auto',
					'bottom'   => '',
					'left'     => 'auto',
				],
				'selectors'             => [
					'{{WRAPPER}} .swiper-scrollbar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	public function get_slider_settings() {
		$settings      = $this->get_settings_for_display();
		$items         = ( isset( $settings['items']['size'] ) && $settings['items']['size'] ) ? floatval( $settings['items']['size'] ) : 3;
		$items_tablet  = ( isset( $settings['items_tablet']['size'] ) && $settings['items_tablet']['size'] ) ? floatval( $settings['items_tablet']['size'] ) : 2;
		$items_mobile  = ( isset( $settings['items_mobile']['size'] ) && $settings['items_mobile']['size'] ) ? floatval( $settings['items_mobile']['size'] ) : 1;
		$scroll         = ( isset( $settings['scroll']['size'] ) && $settings['scroll']['size'] ) ? absint( $settings['scroll']['size'] ) : 1;
		$scroll_tablet  = ( isset( $settings['scroll_tablet']['size'] ) && $settings['scroll_tablet']['size'] ) ? absint( $settings['scroll_tablet']['size'] ) : 1;
		$scroll_mobile  = ( isset( $settings['scroll_mobile']['size'] ) && $settings['scroll_mobile']['size'] ) ? absint( $settings['scroll_mobile']['size'] ) : 1;
		$margin        = isset($settings['margin']['size']) ? absint($settings['margin']['size']) : 30;
		$margin_tablet = isset($settings['margin_tablet']['size']) ? absint($settings['margin_tablet']['size']) : 15;
		$margin_mobile = isset($settings['margin_mobile']['size']) ? absint($settings['margin_mobile']['size']) : 15;

		$slider_options = [
			'speed'            => ( $settings['slider_speed']['size'] ) ? $settings['slider_speed']['size'] : 500,
			'slides_per_view'  => $items,
			'slides_to_scroll' => $scroll,
			'space_between'    => $margin,
			'auto_height'      => false,
			'loop'             => ( 'yes' === $settings['infinite_loop'] ) ? 'yes' : '',
		];

		if ( 'yes' === $settings['grab_cursor'] ) {
			$slider_options['grab_cursor'] = 'yes';
		}

		if ( 'yes' === $settings['centered_slides'] ) {
			$slider_options['centered_slides'] = 'yes';
		}

		if ( 'yes' === $settings['autoplay'] ) {
			$autoplay_speed = 999999;
			$slider_options['autoplay'] = 'yes';

			if ( isset( $settings['autoplay_speed']['size'] ) ) {
				$autoplay_speed = $settings['autoplay_speed']['size'];
			} elseif ( $settings['autoplay_speed'] ) {
				$autoplay_speed = $settings['autoplay_speed'];
			}

			$slider_options['autoplay_speed'] = $autoplay_speed;
			$slider_options['pause_on_interaction'] = ( 'yes' === $settings['pause_on_interaction'] ) ? 'yes' : '';
		}

		if ( 'yes' === $settings['dots'] && $settings['pagination_type'] ) {
			$slider_options['pagination'] = $settings['pagination_type'];
		}

		if ( 'yes' === $settings['arrows'] ) {
			$slider_options['show_arrows'] = true;
		}

		if ( 'yes' === $settings['scrollbar'] ) {
			$slider_options['show_scrollbar'] = true;
		}

		$breakpoints = \Elementor\Plugin::$instance->breakpoints->get_active_breakpoints();


		foreach ( $breakpoints as $device => $breakpoint ) {
			if ( in_array( $device, [ 'mobile', 'tablet', 'desktop' ] ) ) {
				switch ( $device ) {
					case 'desktop':
						$slider_options['slides_per_view'] = floatval( $items );
						$slider_options['slides_to_scroll'] = absint( $scroll );
						$slider_options['space_between'] = absint( $margin );
						break;
					case 'tablet':
						$slider_options['slides_per_view_tablet'] = floatval( $items_tablet );
						$slider_options['slides_to_scroll_tablet'] = absint( $scroll_tablet );
						$slider_options['space_between_tablet'] = absint( $margin_tablet );
						break;
					case 'mobile':
						$slider_options['slides_per_view_mobile'] = floatval( $items_mobile );
						$slider_options['slides_to_scroll_mobile'] = absint( $scroll_mobile );
						$slider_options['space_between_mobile'] = absint( $margin_mobile );
						break;
				}
			} else {

				if ( isset( $settings['items_' . $device]['size'] ) && $settings['items_' . $device]['size'] ) {
					$slider_options['slides_per_view_' . $device] = floatval( $settings['items_' . $device]['size'] );
					
				}

				if ( isset( $settings['scroll_' . $device]['size'] ) && $settings['scroll_' . $device]['size'] ) {
					$slider_options['slides_to_scroll_' . $device] = absint( $settings['scroll_' . $device]['size'] );
				}

				if ( isset( $settings['margin_' . $device]['size'] ) && $settings['margin_' . $device]['size'] ) {
					$slider_options['space_between_' . $device] = absint( $settings['margin_' . $device]['size'] );
				}
			}
		}

		return $slider_options;
	}
	
	protected function render() {
		$settings = $this->get_settings_for_display();
		extract( shortcode_atts(
			array(
				'hover_icon_animation'   => '',
				'hover_image_animation'  => '',
				'hover_image_style'  => 'effect',
				'hover_button_style'  => '',
				'button_hover_animation' => '',
				'layout'  => 'grid'
			), $settings )
		);
		if($layout == 'grid'){
			include(WPBINGO_ELEMENTOR_TEMPLATE_PATH.'bwp-info-box/grid.php' );
		}elseif($layout == 'carousel'){
			include(WPBINGO_ELEMENTOR_TEMPLATE_PATH.'bwp-info-box/carousel.php' );
		}
	}
}
