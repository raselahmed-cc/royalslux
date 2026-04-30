<?php

namespace ElementorWpbingo\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
if ( ! defined( 'ABSPATH' ) ) exit;
class Bwp_Marquee_Text extends Widget_Base {
	
	public function get_name() {
		return 'wpbingo-marquee-text';
	}
	
	public function get_title() {
		return __( 'Wpbingo Marquee', 'wpbingo' );
	}
	
	public function get_icon() {
		return 'wpbicon-marquee';
	}
	
	public function get_categories() {
		return [ 'wpbingo' ];
	}

	
	protected function _register_controls() {
		/* Content Tab */
		$this->register_content_marquee_controls();

		/* Style Tab */
		$this->register_style_layout_controls();
		$this->register_style_marquee_controls();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	CONTENT TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_content_marquee_controls() {
		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Marquee', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'wpbingo_marquee_item',
			[
				'label'			=> esc_html__( 'Content', 'wpbingo'),
				'type'			=> \Elementor\Controls_Manager::TEXT,
				'label_block'	=> true,
				'dynamic'		=> [ 'active' => true ]
			]
		);

		$repeater->add_control(
			'selected_icon',
			[
				'label' => esc_html__( 'Icon', 'wpbingo' ),
				'type' => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin' => 'inline',
				'label_block' => false,
				'icon_exclude_inline_options' => [],
			]
		);

		$repeater->add_control(
			'wpbingo_marquee_link',
			[
				'label'			=> esc_html__( 'Link', 'wpbingo'),
				'type' 			=> \Elementor\Controls_Manager::URL,
				'dynamic'		=> [ 'active' => true ],
				'placeholder' => esc_html__( 'https://your-link.com', 'wpbingo' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'wpbingo_marquee_item_strings',
			[
				'type'   	  => \Elementor\Controls_Manager::REPEATER,
				'show_label'  => true,
				'fields'      =>  $repeater->get_controls(),
				'default' => [
					[
						'wpbingo_marquee_item' => esc_html__( 'Enter Your Text', 'wpbingo' ),
					],
					[
						'selected_icon' => [
							'value' => 'fas fa-exchange-alt',
							'library' => 'fa-solid',
						],
					],
					[
						'wpbingo_marquee_item' => esc_html__( 'Enter Your Text', 'wpbingo' ),
					],
					[
						'selected_icon' => [
							'value' => 'fas fa-exchange-alt',
							'library' => 'fa-solid',
						],
					],
					[
						'wpbingo_marquee_item' => esc_html__( 'Enter Your Text', 'wpbingo' ),
					],
					[
						'selected_icon' => [
							'value' => 'fas fa-exchange-alt',
							'library' => 'fa-solid',
						],
					],
					[
						'wpbingo_marquee_item' => esc_html__( 'Enter Your Text', 'wpbingo' ),
					],
					[
						'selected_icon' => [
							'value' => 'fas fa-exchange-alt',
							'library' => 'fa-solid',
						],
					],
					[
						'wpbingo_marquee_item' => esc_html__( 'Enter Your Text', 'wpbingo' ),
					],
					[
						'selected_icon' => [
							'value' => 'fas fa-exchange-alt',
							'library' => 'fa-solid',
						],
					],
					[
						'wpbingo_marquee_item' => esc_html__( 'Enter Your Text', 'wpbingo' ),
					],
					[
						'selected_icon' => [
							'value' => 'fas fa-exchange-alt',
							'library' => 'fa-solid',
						],
					],
					[
						'wpbingo_marquee_item' => esc_html__( 'Enter Your Text', 'wpbingo' ),
					],
				],
				'title_field' => '{{{ elementor.helpers.renderIcon( this, selected_icon, {}, "i", "panel" ) || \'<i class="{{ icon }}" aria-hidden="true"></i>\' }}} {{{ wpbingo_marquee_item }}}',
			]
		);	

		$this->add_control(
			'wpbingo_marquee_text_start_visible',
			[
				'label' => __( 'Start Visible', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'true',
				'default' => 'true',
			]
		);

		$this->add_control(
			'wpbingo_marquee_text_duplicated',
			[
				'label' => __( 'Duplicated', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'true',
				'default' => 'true',
			]
		);

		$this->add_control(
			'wpbingo_marquee_text_pause_on_hover',
			[
				'label' => __( 'Pause On Hover', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'true',
				'default' => 'true',
			]
		);

		$this->add_control(
			'wpbingo_marquee_text_direction',
			[
				'label' => __( 'Direction', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left'  => __( 'Left', 'wpbingo' ),
					'right' => __( 'Right', 'wpbingo' ),
				],
			]
		);

		$this->add_control(
			'wpbingo_marquee_text_duration',
			[
				'label' => __( 'Duration', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1000,
				'max' => 100000,
				'step' => 100,
				'default' => 10000,
			]
		);

		$this->add_control(
			'wpbingo_marquee_text_delay_before_start',
			[
				'label' => __( 'Delay Before Start', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 99999,
				'step' => 1,
				'default' => 0,
			]
		);

		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	STYLE TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_style_layout_controls() {

		$this->start_controls_section(
			'wpbingo_section_layout_style',
			[
				'label' => esc_html__( 'Layout', 'wpbingo'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE
			]
		);

		$this->add_responsive_control(
			'gap_marquee',
			[
				'label' => __( 'Gap', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', '%' ],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-marquee-text .js-marquee-wrapper, 
					{{WRAPPER}} .wpbingo-marquee-text .js-marquee-wrapper .js-marquee' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);	

		$this->add_responsive_control(
			'wpbingo_marquee_layout_padding',
			[
				'label' => esc_html__( 'Padding', 'wpbingo'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-marquee-text .js-marquee-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_marquee_controls() {

		$this->start_controls_section(
			'wpbingo_section_text_icon_style',
			[
				'label' => esc_html__( 'Text & Icon', 'wpbingo'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE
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
					'{{WRAPPER}} .wpbingo-marquee-text-item' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
                    'font_custom_title!' => '',
                ]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'wpbingo_elementor_marquee_text_typography',
				'selector' => '{{WRAPPER}} .wpbingo-marquee-text-item',
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_ACCENT,
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'wpbingo_marquee_text_stroke',
				'selector' => '{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item ',
				'fields_options' => [
					'text_stroke_type' => [
						'label' => esc_html__( 'Text Stroke', 'wpbingo' ),
					],
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'wpbingo_marquee_text_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item',
			]
		);

		$this->add_control(
			'wpbingo_marquee_text_color',
			[
				'label' => __( 'Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item' => 'color: {{VALUE}};',
					'{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item svg path' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'wpbingo_marquee_text_second_color',
			[
				'label' => __( 'Second Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'global' => [
					'default' => Global_Colors::COLOR_PRIMARY,
				],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item:nth-child(odd)' => 'color: {{VALUE}};',
					'{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item:nth-child(odd) svg path' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'wpbingo_marquee_text_background',
				'label' => __( 'Background', 'wpbingo' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item',
				'fields_options' => [
					'background' => [
						'default' => 'classic',
					],
					'color' => [
						'global' => [
							'default' => Global_Colors::COLOR_ACCENT,
						],
					],
				],
			]
		);

		$this->add_responsive_control(
			'gap_marquee_text',
			[
				'label' => __( 'Gap', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', '%' ],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);	

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'wpbingo_marquee_text_border',
				'label' => esc_html__( 'Border', 'wpbingo'),
				'selector' => '{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item',
			]
		);

		$this->add_responsive_control(
			'wpbingo_marquee_text_padding',
			[
				'label' => esc_html__( 'Padding', 'wpbingo'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%', 'rem' ],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
	
		$this->add_responsive_control(
			'wpbingo_marquee_text_radius',
			[
				'label' => esc_html__( 'Border Radius', 'wpbingo'),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'wpbingo_marquee_text_box_shadow',
				'exclude' => [
					'box_shadow_position',
				],
				'selector' => '{{WRAPPER}} .wpbingo-marquee-text .wpbingo-marquee-text-item',
			]
		);

		$this->end_controls_section();
	}
	
	protected function render() {
		$settings = $this->get_settings_for_display();
		
		$direction = isset($settings['wpbingo_marquee_text_direction']) ? $settings['wpbingo_marquee_text_direction'] : 'left';
		$duration = isset($settings['wpbingo_marquee_text_duration']) ? $settings['wpbingo_marquee_text_duration'] : 5000;
		$delayBeforeStart = isset($settings['wpbingo_marquee_text_delay_before_start']) ? $settings['wpbingo_marquee_text_delay_before_start'] : 0;
		$startVisible = isset($settings['wpbingo_marquee_text_start_visible']) ? $settings['wpbingo_marquee_text_start_visible'] : 'false';
		$duplicated = isset($settings['wpbingo_marquee_text_duplicated']) ? $settings['wpbingo_marquee_text_duplicated'] : 'false';
		$pauseOnHover = isset($settings['wpbingo_marquee_text_pause_on_hover']) ? $settings['wpbingo_marquee_text_pause_on_hover'] : 'true';
	
		$this->add_render_attribute('marquee-text', 'data-direction', $direction);
		$this->add_render_attribute('marquee-text', 'data-duration', $duration);
		$this->add_render_attribute('marquee-text', 'data-delayBeforeStart', $delayBeforeStart);
		$this->add_render_attribute('marquee-text', 'data-startVisible', $startVisible);
		$this->add_render_attribute('marquee-text', 'data-duplicated', $duplicated);
		$this->add_render_attribute('marquee-text', 'data-pauseOnHover', $pauseOnHover);
	
		$icon_svg = $this->get_settings_for_display('selected_icon');
		$icon = $this->get_settings_for_display('icon');
		$migrated = isset($settings['__fa4_migrated']['selected_icon']) ? $settings['__fa4_migrated']['selected_icon'] : false;
		$is_new = empty($settings['icon']) && Icons_Manager::is_migration_allowed();
	
		include(WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'bwp-marquee-text/default.php');
	}
	
}
