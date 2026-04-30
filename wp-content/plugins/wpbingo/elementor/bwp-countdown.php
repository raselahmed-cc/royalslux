<?php
namespace ElementorWpbingo\Widgets;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;
use Elementor\Widget_Base;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Text_Shadow;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Bwp_Countdown extends Widget_Base {
	public function get_name() {
		return 'bwp-countdown';
	}

	public function get_title() {
		return esc_html__( 'Wpbingo Countdown', 'wpbingo' );
	}

	public function get_categories() {
		return [ 'wpbingo' ];
	}

	public function get_icon() {
		return 'eicon-countdown';
	}

    public function __construct($data = [], $args = null) {
        parent::__construct( $data, $args );
    }

	public function get_script_depends() {
		$script_depends = [
			'jquery-plugin',
			'jquery-countdown'
		];

		preg_match( '/^(.*)_/', get_locale(), $current_locale );
		$locale_prefix = isset( $current_locale[ 1 ] ) && $current_locale[ 1 ] !='en' ? $current_locale[ 1 ] : '';

		if ( $locale_prefix != '' ) {
			$locale_path = '/vendors/jquery.countdown/localization/jquery.countdown-' . $locale_prefix . '.js';

			if ( file_exists( wpbingo_get_plugin_path( $locale_path ) ) ) {
				$script_depends[] = 'jquery-countdown-' . $locale_prefix;
			}
		}

        return $script_depends;
    }

    protected function register_controls() {
		/* Content Tab */
		$this->register_content_countdown_controls();

		/* Style Tab */
		$this->register_style_items_controls();
		$this->register_style_number_controls();
		$this->register_style_label_controls();
		$this->register_style_separator_controls();
		$this->register_style_years_controls();
		$this->register_style_months_controls();
		$this->register_style_weeks_controls();
		$this->register_style_days_controls();
		$this->register_style_hours_controls();
		$this->register_style_minutes_controls();
		$this->register_style_seconds_controls();
    }

	/*-----------------------------------------------------------------------------------*/
	/*	CONTENT TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_content_countdown_controls() {
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'wpbingo' )
			]
		);

		$this->add_control(
			'date_time',
			[
				'label' => esc_html__( 'Due Date', 'wpbingo' ),
				'type' => Controls_Manager::DATE_TIME,
				'default' => gmdate( 'Y-m-d H:i', strtotime( '+1 week' ) + ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ) ),
				/* translators: %s: Time zone. */
				'description' => sprintf( esc_html__( 'Date set according to your timezone: %s.', 'wpbingo' ), Utils::get_timezone_string() ),
			]
		);

		$this->add_control(
			'wpbingo_expire_actions',
			[
				'label' => esc_html__( 'Actions After Expire', 'wpbingo' ),
				'description' => sprintf( esc_html__( 'Redirect, hide or show custom message', 'wpbingo' ), Utils::get_timezone_string() ),
				'type' => Controls_Manager::SELECT2,
				'options' => [
					'redirect' => esc_html__( 'Redirect', 'wpbingo' ),
					'hide' => esc_html__( 'Hide', 'wpbingo' ),
					'message' => esc_html__( 'Show Message', 'wpbingo' ),
				],
				'label_block' => true,
				'separator' => 'before',
				'render_type' => 'none',
				'multiple' => true
			]
		);

		$this->add_control(
			'message_after_expire',
			[
				'label' => esc_html__( 'Message', 'wpbingo' ),
				'type' => Controls_Manager::WYSIWYG,
				'separator' => 'before',
				'render_type' => 'none',
				'default' => esc_html__( 'Countdown End!', 'wpbingo' ),
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'wpbingo_expire_actions' => 'message',
				]
			]
		);

		$this->add_control(
			'expire_redirect_url',
			[
				'label' => esc_html__( 'Redirect URL', 'wpbingo' ),
				'type' => Controls_Manager::URL,
				'separator' => 'before',
				'options' => false,
				'render_type' => 'none',
				'dynamic' => [
					'active' => true,
				],
				'condition' => [
					'wpbingo_expire_actions' => 'redirect',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_count',
			[
				'label' => esc_html__( 'Count Layout', 'wpbingo' ),
			]
		);

		$this->add_responsive_control(
			'box_spacing',
			[
				'label' => esc_html__( 'Item Gap', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'unit' => 'px',
					'size' => 10,
				],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-row' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'number_label_gap',
			[
				'label'   => esc_html__( 'Number & Label Gap', 'wpbingo' ),
				'type'    => Controls_Manager::SLIDER,
				'default' => [
					'unit' => 'px',
					'size' => 10,
				],
				'range' => [
					'px' => [
						'min' => -100,
						'max' => 100,
					],
				],
				'size_units' => [ 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown_label-block .countdown-amount'  => 'margin-bottom: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .wpbingo-countdown .countdown_label-inline .countdown-amount' => 'margin-right: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'show_labels!' => ''
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_additional',
			[
				'label' => esc_html__( 'Additional Options', 'wpbingo' ),
			]
		);

		$this->add_control(
			'label_display',
			[
				'label'   => esc_html__( 'View', 'wpbingo' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'block'  => esc_html__( 'Block', 'wpbingo' ),
					'inline' => esc_html__( 'Inline', 'wpbingo' ),
				],
				'default'      => 'block'
			]
		);

		$this->add_control(
			'show_years',
			[
				'label' => esc_html__( 'Years', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'wpbingo' ),
				'label_off' => esc_html__( 'Hide', 'wpbingo' ),
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_months',
			[
				'label' => esc_html__( 'Months', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'wpbingo' ),
				'label_off' => esc_html__( 'Hide', 'wpbingo' ),
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_weeks',
			[
				'label' => esc_html__( 'Weeks', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'wpbingo' ),
				'label_off' => esc_html__( 'Hide', 'wpbingo' ),
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_days',
			[
				'label' => esc_html__( 'Days', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'wpbingo' ),
				'label_off' => esc_html__( 'Hide', 'wpbingo' ),
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_hours',
			[
				'label' => esc_html__( 'Hours', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'wpbingo' ),
				'label_off' => esc_html__( 'Hide', 'wpbingo' ),
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_minutes',
			[
				'label' => esc_html__( 'Minutes', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'wpbingo' ),
				'label_off' => esc_html__( 'Hide', 'wpbingo' ),
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_seconds',
			[
				'label' => esc_html__( 'Seconds', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'wpbingo' ),
				'label_off' => esc_html__( 'Hide', 'wpbingo' ),
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_labels',
			[
				'label' => esc_html__( 'Show Label', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'wpbingo' ),
				'label_off' => esc_html__( 'Hide', 'wpbingo' ),
				'default' => 'yes',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'custom_labels',
			[
				'label' => esc_html__( 'Custom Label', 'wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'condition' => [
					'show_labels!' => '',
				],
			]
		);

		$this->add_control(
			'label_years',
			[
				'label' => esc_html__( 'Years', 'wpbingo' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Years', 'wpbingo' ),
				'placeholder' => esc_html__( 'Years', 'wpbingo' ),
				'condition' => [
					'show_labels!' => '',
					'custom_labels!' => '',
					'show_years' => 'yes',
				],
			]
		);

		$this->add_control(
			'label_months',
			[
				'label' => esc_html__( 'Months', 'wpbingo' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Months', 'wpbingo' ),
				'placeholder' => esc_html__( 'Months', 'wpbingo' ),
				'condition' => [
					'show_labels!' => '',
					'custom_labels!' => '',
					'show_months' => 'yes',
				],
			]
		);

		$this->add_control(
			'label_weeks',
			[
				'label' => esc_html__( 'Weeks', 'wpbingo' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Weeks', 'wpbingo' ),
				'placeholder' => esc_html__( 'Weeks', 'wpbingo' ),
				'condition' => [
					'show_labels!' => '',
					'custom_labels!' => '',
					'show_weeks' => 'yes',
				],
			]
		);

		$this->add_control(
			'label_days',
			[
				'label' => esc_html__( 'Days', 'wpbingo' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Days', 'wpbingo' ),
				'placeholder' => esc_html__( 'Days', 'wpbingo' ),
				'condition' => [
					'show_labels!' => '',
					'custom_labels!' => '',
					'show_days' => 'yes',
				],
			]
		);

		$this->add_control(
			'label_hours',
			[
				'label' => esc_html__( 'Hours', 'wpbingo' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Hours', 'wpbingo' ),
				'placeholder' => esc_html__( 'Hours', 'wpbingo' ),
				'condition' => [
					'show_labels!' => '',
					'custom_labels!' => '',
					'show_hours' => 'yes',
				],
			]
		);

		$this->add_control(
			'label_minutes',
			[
				'label' => esc_html__( 'Minutes', 'wpbingo' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Minutes', 'wpbingo' ),
				'placeholder' => esc_html__( 'Minutes', 'wpbingo' ),
				'condition' => [
					'show_labels!' => '',
					'custom_labels!' => '',
					'show_minutes' => 'yes',
				],
			]
		);

		$this->add_control(
			'label_seconds',
			[
				'label' => esc_html__( 'Seconds', 'wpbingo' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__( 'Seconds', 'wpbingo' ),
				'placeholder' => esc_html__( 'Seconds', 'wpbingo' ),
				'condition' => [
					'show_labels!' => '',
					'custom_labels!' => '',
					'show_seconds' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_separator',
			[
				'label' => esc_html__('Show Separator', 'wpbingo'),
				'type' => Controls_Manager::SWITCHER,
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	STYLE TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_style_items_controls() {
		$this->start_controls_section(
			'section_style',
			[
				'label' => esc_html__( 'Items', 'wpbingo' ),
				'tab' => Controls_Manager::TAB_STYLE
			]
		);

		$this->add_responsive_control(
			'box_width',
			[
				'label' => esc_html__( 'Box Width', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'size' => 100,
				],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 300,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_height',
			[
				'label' => esc_html__( 'Box Height', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'size' => 100,
				],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 300,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'align_title',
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
					'justify' => [
					'title' => esc_html__( 'Justified', 'wpbingo' ),
					'icon' => 'eicon-text-align-justify',
				],
				],
				'default' => 'left',
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'count_background_color',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section',
				'condition' => [
					'individual_style' => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'box_border',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section',
				'separator' => 'before',
				'condition' => [
					'individual_style' => ''
				]
			]
		);

		$this->add_control(
			'box_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'wpbingo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'individual_style' => ''
				]
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label' => esc_html__( 'Padding', 'wpbingo' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'individual_style' => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'count_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section',
				'condition' => [
					'individual_style' => ''
				]
			]
		);

		$this->add_control(
			'individual_style',
			[
				'label'     => esc_html__( 'Individual Style', 'wpbingo' ),
				'type'      => Controls_Manager::SWITCHER,
				'separator' => 'before'
			]
		);

        $this->end_controls_section();
	}

	protected function register_style_number_controls() {
		$this->start_controls_section(
			'section_number_style',
			[
				'label' => esc_html__( 'Number', 'wpbingo' ),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition' => [
					'individual_style' => ''
				]
			]
		);

		$this->add_control(
			'number_color',
			[
				'label'  => esc_html__( 'Color', 'wpbingo' ),
				'type'   => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'number_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'number_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-amount',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'number_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-amount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'number_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-amount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'text_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'number_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'number_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-amount',
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_label_controls() {
		$this->start_controls_section(
			'section_label_style',
			[
				'label'     => esc_html__( 'Label', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_labels' => 'yes',
					'individual_style' => '',
				],
			]
		);

		$this->add_control(
			'label_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'label_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'label_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'label_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'label_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'label_margin',
			[
				'label'      => esc_html__( 'Margin', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'label_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'label_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section .countdown-period',
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_separator_controls() {
		$this->start_controls_section(
			'section_separator_style',
			[
				'label'     => esc_html__( 'Separator', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_separator' => 'yes',
				],
			]
		);

		$this->add_control(
			'separator_color',
			[
				'label' => __('Color', 'wpbingo'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-separator' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'separator_size',
			[
				'label' => __('Size', 'wpbingo'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-separator' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'separator_position',
			[
				'label' => __( 'Position', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'min' => -100,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-separator' => 'top: {{SIZE}}px;',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_years_controls() {
		$this->start_controls_section(
			'section_years_style',
			[
				'label'     => esc_html__( 'Years Style', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_years' => 'yes',
					'individual_style' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'years_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'years_border',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'years_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'years_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'years_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years',
			]
		);

		$this->start_controls_tabs( 'tabs_years_number' );

		$this->start_controls_tab( 
			'tab_years_number',
			[
				'label' => __( 'Number', 'wpbingo' ),
			]
		);

		$this->add_control(
			'years_number_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'years_number_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'years_number_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'years_number_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'years_number_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'years_number_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'years_number_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'years_number_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount',
			]
		);

		$this->add_control(
			'font_number_custom_years',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);

		$this->add_control(
			'input_font_number_custom_years',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-amount' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_number_custom_years!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_years_label',
			[
				'label' => __( 'Label', 'wpbingo' ),
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'years_label_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'years_label_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'years_label_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period',
				'separator' => 'before',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'years_label_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'years_label_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'years_label_margin',
			[
				'label'      => esc_html__( 'Margin', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'years_label_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'years_label_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'years_label_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'font_label_custom_years',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'input_font_label_custom_years',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.years .countdown-period' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_label_custom_years!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_months_controls() {
		$this->start_controls_section(
			'section_months_style',
			[
				'label'     => esc_html__( 'Months Style', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_months' => 'yes',
					'individual_style' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'months_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'months_border',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'months_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'months_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'months_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months',
			]
		);

		$this->start_controls_tabs( 'tabs_months_number' );

		$this->start_controls_tab( 
			'tab_months_number',
			[
				'label' => __( 'Number', 'wpbingo' ),
			]
		);

		$this->add_control(
			'months_number_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'months_number_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'months_number_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'months_number_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'months_number_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'months_number_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'months_number_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'months_number_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount',
			]
		);

		$this->add_control(
			'font_number_custom_months',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);
		
		$this->add_control(
			'input_font_number_custom_months',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-amount' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_number_custom_months!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_months_label',
			[
				'label' => __( 'Label', 'wpbingo' ),
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'months_label_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'months_label_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'months_label_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period',
				'separator' => 'before',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'months_label_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'months_label_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'months_label_margin',
			[
				'label'      => esc_html__( 'Margin', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'months_label_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'months_label_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'months_label_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'font_label_custom_months',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'input_font_label_custom_months',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.months .countdown-period' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_label_custom_months!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_weeks_controls() {
		$this->start_controls_section(
			'section_weeks_style',
			[
				'label'     => esc_html__( 'Weeks Style', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_weeks' => 'yes',
					'individual_style' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'weeks_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'weeks_border',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'weeks_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'weeks_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'weeks_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks',
			]
		);

		$this->start_controls_tabs( 'tabs_weeks_number' );

		$this->start_controls_tab( 
			'tab_weeks_number',
			[
				'label' => __( 'Number', 'wpbingo' ),
			]
		);

		$this->add_control(
			'weeks_number_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'weeks_number_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'weeks_number_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'weeks_number_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'weeks_number_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'weeks_number_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'weeks_number_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'weeks_number_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount',
			]
		);

		$this->add_control(
			'font_number_custom_weeks',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);
		
		$this->add_control(
			'input_font_number_custom_weeks',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-amount' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_number_custom_weeks!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_weeks_label',
			[
				'label' => __( 'Label', 'wpbingo' ),
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'weeks_label_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'weeks_label_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'weeks_label_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period',
				'separator' => 'before',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'weeks_label_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'weeks_label_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'weeks_label_margin',
			[
				'label'      => esc_html__( 'Margin', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'weeks_label_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'weeks_label_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'weeks_label_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'font_label_custom_weeks',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'input_font_label_custom_weeks',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.weeks .countdown-period' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_label_custom_weeks!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_days_controls() {
		$this->start_controls_section(
			'section_days_style',
			[
				'label'     => esc_html__( 'Days Style', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_days' => 'yes',
					'individual_style' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'days_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'days_border',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'days_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'days_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'days_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days',
			]
		);

		$this->start_controls_tabs( 'tabs_days_number' );

		$this->start_controls_tab( 
			'tab_days_number',
			[
				'label' => __( 'Number', 'wpbingo' ),
			]
		);

		$this->add_control(
			'days_number_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'days_number_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'days_number_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'days_number_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'days_number_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'days_number_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'days_number_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'days_number_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount',
			]
		);

		$this->add_control(
			'font_number_custom_days',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);
		
		$this->add_control(
			'input_font_number_custom_days',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-amount' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_number_custom_days!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_days_label',
			[
				'label' => __( 'Label', 'wpbingo' ),
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'days_label_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'days_label_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'days_label_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period',
				'separator' => 'before',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'days_label_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'days_label_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'days_label_margin',
			[
				'label'      => esc_html__( 'Margin', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'days_label_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'days_label_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'days_label_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'font_label_custom_days',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'input_font_label_custom_days',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.days .countdown-period' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_label_custom_days!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_hours_controls() {
		$this->start_controls_section(
			'section_hours_style',
			[
				'label'     => esc_html__( 'Hours Style', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_hours' => 'yes',
					'individual_style' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'hours_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'hours_border',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'hours_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'hours_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hours_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours',
			]
		);

		$this->start_controls_tabs( 'tabs_hours_number' );

		$this->start_controls_tab( 
			'tab_hours_number',
			[
				'label' => __( 'Number', 'wpbingo' ),
			]
		);

		$this->add_control(
			'hours_number_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'hours_number_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'hours_number_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'hours_number_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'hours_number_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'hours_number_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hours_number_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'hours_number_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount',
			]
		);

		$this->add_control(
			'font_number_custom_hours',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);
		
		$this->add_control(
			'input_font_number_custom_hours',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-amount' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_number_custom_hours!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_hours_label',
			[
				'label' => __( 'Label', 'wpbingo' ),
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'hours_label_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'hours_label_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'hours_label_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period',
				'separator' => 'before',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'hours_label_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'hours_label_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'hours_label_margin',
			[
				'label'      => esc_html__( 'Margin', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'hours_label_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hours_label_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'hours_label_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'font_label_custom_hours',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'input_font_label_custom_hours',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.hours .countdown-period' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_label_custom_hours!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_minutes_controls() {
		$this->start_controls_section(
			'section_minutes_style',
			[
				'label'     => esc_html__( 'Minutes Style', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_minutes' => 'yes',
					'individual_style' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'minutes_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'minutes_border',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'minutes_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'minutes_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'minutes_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes',
			]
		);

		$this->start_controls_tabs( 'tabs_minutes_number' );

		$this->start_controls_tab( 
			'tab_minutes_number',
			[
				'label' => __( 'Number', 'wpbingo' ),
			]
		);

		$this->add_control(
			'minutes_number_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'minutes_number_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'minutes_number_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'minutes_number_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'minutes_number_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'minutes_number_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'minutes_number_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'minutes_number_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount',
			]
		);

		$this->add_control(
			'font_number_custom_minutes',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);
		
		$this->add_control(
			'input_font_number_custom_minutes',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-amount' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_number_custom_minutes!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_minutes_label',
			[
				'label' => __( 'Label', 'wpbingo' ),
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'minutes_label_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'minutes_label_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'minutes_label_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period',
				'separator' => 'before',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'minutes_label_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'minutes_label_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'minutes_label_margin',
			[
				'label'      => esc_html__( 'Margin', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'minutes_label_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'minutes_label_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'minutes_label_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'font_label_custom_minutes',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'input_font_label_custom_minutes',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.minutes .countdown-period' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_label_custom_minutes!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function register_style_seconds_controls() {
		$this->start_controls_section(
			'section_seconds_style',
			[
				'label'     => esc_html__( 'Seconds Style', 'wpbingo' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_seconds' => 'yes',
					'individual_style' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'seconds_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'seconds_border',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'seconds_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'seconds_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'seconds_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds',
			]
		);

		$this->start_controls_tabs( 'tabs_seconds_number' );

		$this->start_controls_tab( 
			'tab_seconds_number',
			[
				'label' => __( 'Number', 'wpbingo' ),
			]
		);

		$this->add_control(
			'seconds_number_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'seconds_number_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'seconds_number_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount',
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'seconds_number_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'seconds_number_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'seconds_number_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'seconds_number_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'seconds_number_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount',
			]
		);

		$this->add_control(
			'font_number_custom_seconds',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
			]
		);
		
		$this->add_control(
			'input_font_number_custom_seconds',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-amount' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_number_custom_seconds!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_seconds_label',
			[
				'label' => __( 'Label', 'wpbingo' ),
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'seconds_label_color',
			[
				'label'     => esc_html__( 'Color', 'wpbingo' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'seconds_label_background',
				'selector'  => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'        => 'seconds_label_border',
				'placeholder' => '1px',
				'default'     => '1px',
				'selector'    => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period',
				'separator' => 'before',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'seconds_label_border_radius',
			[
				'label'      => __( 'Border Radius', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'seconds_label_padding',
			[
				'label'      => esc_html__( 'Padding', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'seconds_label_margin',
			[
				'label'      => esc_html__( 'Margin', 'wpbingo' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'seconds_label_shadow',
				'label' => __( 'Text Shadow', 'wpbingo' ),
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'seconds_label_box_shadow',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'seconds_label_typography',
				'selector' => '{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);

		$this->add_control(
			'font_label_custom_seconds',
			[
				'label' => _x( 'Use custom fonts','wpbingo' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'On', 'wpbingo' ),
				'label_off' => esc_html__( 'Off', 'wpbingo' ),
				'default' => '',
				'condition' => [
					'show_labels' => 'yes',
				],
			]
		);
		
		$this->add_control(
			'input_font_label_custom_seconds',
			[
				'label' => __( 'Enter your font name', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'placeholder' => __( 'Enter your font name here', 'wpbingo' ),
				'selectors' => [
					'{{WRAPPER}} .wpbingo-countdown .countdown-section.seconds .countdown-period' => 'font-family: {{VALUE}};',
				],
				'condition'   => [
					'font_label_custom_seconds!' => '',
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}
	

    protected function render() {
		include( WPBINGO_ELEMENTOR_TEMPLATE_PATH.'bwp-countdown/countdown.php' );
	}

	public function render_plain_content( $instance = [] ) {}
}