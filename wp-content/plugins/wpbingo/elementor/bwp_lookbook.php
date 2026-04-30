<?php
namespace ElementorWpbingo\Widgets;
use Elementor\Widget_Base;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Typography;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Repeater;


if (!defined('ABSPATH')) exit;

class Bwp_Lookbook extends Widget_Base {
   public function get_name() {
		return 'bwp-lookbook';
	}
	public function get_title() {
		return __( 'Wpbingo Lookbook', 'wpbingo' );
	}
	public function get_icon() {
		return 'eicon-image-hotspot';
	}

    public function get_categories() {
        return ['wpbingo'];
    }
	public function get_product_options() {
		$options = [];
		$args = [
			'post_type' => 'product',
			'posts_per_page' => -1,
			'post_status' => 'publish',
		];
		$products = get_posts($args);
		if ($products) {
			foreach ($products as $product) {
				$options[$product->ID] = $product->post_title;
			}
		}
		return $options;
	}
    protected function register_controls() {
		$number = array('1' => 1, '2' => 2, '3' => 3, '4' => 4, '5' => 5, '6' => 6);
        $this->start_controls_section(
            'content_lookbook',
            [
                'label' => __('Lookbook', 'wpbingo'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $pin_repeater = new \Elementor\Repeater();
		$pin_repeater->add_control(
			'select_product',
			[
				'label' => esc_html__('Select Product', 'wpbingo'),
				'type' => Controls_Manager::SELECT,
				'options' => $this->get_product_options(),
				'default' => '',
			]
		);
        $pin_repeater->add_control(
            'pin_x',
            [
                'label' => esc_html__('X Position (%)', 'wpbingo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => ['%' => ['min' => 0, 'max' => 100]],
                'default' => ['unit' => '%', 'size' => 50],
            ]
        );
        $pin_repeater->add_control(
            'pin_y',
            [
                'label' => esc_html__('Y Position (%)', 'wpbingo'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => ['%' => ['min' => 0, 'max' => 100]],
                'default' => ['unit' => '%', 'size' => 50],
            ]
        );
		$pin_repeater->add_control(
			'position_product',
			[
				'label' => esc_html__( 'Position product', 'wpbingo' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'top-left',
				'options' => [
					'top-left' => esc_html__('Top Left', 'wpbingo'),
					'top-center' => esc_html__('Top Center', 'wpbingo'),
					'top-right' => esc_html__('Top Right', 'wpbingo'),
					'left-center' => esc_html__('Left Center', 'wpbingo'),
					'right-center' => esc_html__('Right Center', 'wpbingo'),
					'center-center' => esc_html__('Center Center', 'wpbingo'),
					'bottom-left' => esc_html__('Bottom Left', 'wpbingo'),
					'bottom-center' => esc_html__('Bottom Center', 'wpbingo'),
					'bottom-right' => esc_html__('Bottom Right', 'wpbingo'),
					
				],
				'render_type' => 'ui',
			]
		);

        $image_repeater = new \Elementor\Repeater();
        $image_repeater->add_control(
            'lookbook_image',
            [
                'label' => esc_html__('Upload Image', 'wpbingo'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
        $image_repeater->add_control(
			'list_pins',
			[
				'label' => esc_html__('Pins', 'wpbingo'),
				'type' => Controls_Manager::REPEATER,
				'fields' => array_values($pin_repeater->get_controls()),
				'title_field' => esc_html__('Pin', 'wpbingo'),
				'separator' => 'before',
				'button_text' => ' ',
				'default' => [
					[
						'pin_label' => 'Pin',
						'pin_x' => ['size' => 50, 'unit' => '%'],
						'pin_y' => ['size' => 50, 'unit' => '%'],
					]
				],
			]
		);

        $this->add_control(
			'list_images',
			[
				'label' => esc_html__('Lookbook Images', 'wpbingo'),
				'type' => Controls_Manager::REPEATER,
				'fields' => array_values($image_repeater->get_controls()),
				'title_field' => esc_html__('Image', 'wpbingo'),
				'default'   => [
					[
						'lookbook_image' => \Elementor\Utils::get_placeholder_image_src(),
					]
				],
				'button_text' => esc_html__('Add image', 'elementor'),
				'prevent_empty' => false,
			]
		);
        $this->end_controls_section();
		
		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Garenal', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'item_row',
			[
				'label' => __( 'Number row per column', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array('1' => 1, '2' => 2),
				'default' => 1,
				'condition'          => array(
					'layout' => ['slider','slider-2'],
				),
			]
		);
		$this->add_control(
			'columns',
			[
				'label' => __( 'Number of Columns >1200px', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => $number,
				'default' => 1,
				'condition'          => array(
					'layout' => ['slider','slider-2'],
				),
			]
		);
		$this->add_control(
			'columns1',
			[
				'label' => __( 'Number of Columns on 992px to 1199px', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => $number,
				'default' => 1,
				'condition'          => array(
					'layout' => ['slider','slider-2'],
				),
			]
		);
		$this->add_control(
			'columns2',
			[
				'label' => __( 'Number of Columns on 768px to 991px', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => $number,
				'default' => 1,
				'condition'          => array(
					'layout' => ['slider','slider-2'],
				),
			]
		);
		$this->add_control(
			'columns3',
			[
				'label' => __( 'Number of Columns on 480px to 767px', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => $number,
				'default' => 1,
				'condition'          => array(
					'layout' => ['slider','slider-2'],
				),
			]
		);
		$this->add_control(
			'columns4',
			[
				'label' => __( 'Number of Columns in 480px or less than', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => $number,
				'default' => 1,
				'condition'          => array(
					'layout' => ['slider','slider-2'],
				),
			]
		);
		$this->add_control(
			'show_clipped',
			[
				'label' => __( 'Show Clipped Content Mobile', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'1'  => __( 'Yes', 'wpbingo' ),
					'0' => __( 'No', 'wpbingo' ),
				],
				'default' => '1',
				'condition'   => [
                    'layout' => ['slider','slider-2'],
                ]				
			]
		);
		$this->add_control(
			'show_nav',
			[
				'label' => __( 'Show Navigation', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'true'  => __( 'Yes', 'wpbingo' ),
					'false' => __( 'No', 'wpbingo' ),
				],
				'default' => 'false'
			]
		);
		$this->add_control(
			'navigational_style',
			[
				'label' => __( 'Navigational Style', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'nav-show-hover',
				'options' => [
					'nav-show-hover'   => __( 'Hover show', 'wpbingo' ),
					'nav-button-above'   => __( 'Button Above', 'wpbingo' ),
					'nav-show-always'  => __( 'Always show', 'wpbingo' )
				],
				'condition'   => [
                    'show_nav' => ['true'],
					'layout' => ["slider","slider2"],
                ]
			]
		);
		$this->add_control(
			'show_pag',
			[
				'label' => __( 'Show Pagination', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'true'  => __( 'Yes', 'wpbingo' ),
					'false' => __( 'No', 'wpbingo' ),
				],
				'default' => 'false',
				'condition'   => [
                    'layout' => ['slider','slider-2'],
                ]
			]
		);
		$this->add_control(
			'style_product',
			[
				'label' => __( 'Style content product', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '1',
				'options' => [
					'1' => __( 'Icons On Hover', 'wpbingo' ),
					'2' => __( 'Quick View Button', 'wpbingo' ),
					'3' => __( 'Add to cart Button', 'wpbingo' ),
					'4' => __( 'Wishlists Icon', 'wpbingo' ),
					'5' => __( 'Quick Shop Light', 'wpbingo' ),
					'6' => __( 'Product Card', 'wpbingo' )
				],
			]
		);
		$this->add_responsive_control(
			'align',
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
						'title' => __( 'Justified', 'wpbingo' ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'default' => '',
				'selectors' => [
					'{{WRAPPER}}  .bwp-lookbook' => 'text-align: {{VALUE}};',
				],
			]
		);		
		$this->add_control(
			'layout',
			[
				'label' => __( 'Layout', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default'  => __( 'Default', 'wpbingo' ),
					'slider'   => __( 'Slider', 'wpbingo' ),
					'slider-2'   => __( 'Slider 2', 'wpbingo' )
				],
			]
		);
		$this->end_controls_section();
    }
	protected function render() {
		$settings = $this->get_settings_for_display();
		extract( shortcode_atts(
			array(
				'show_nav'  => 'true',
				'show_pag'  => 'true',
				'item_row' => 1,
				'columns' => 4,
				'columns1' => 4,
				'columns2' => 3,
				'columns3' => 2,
				'columns4' => 1,
				'style_product' => 1,
				'show_clipped'	=> '',
				'layout'  	=> 'default',
				'navigational_style' => 'nav-show-hover',
			), $settings )
		);
		if( $layout == 'default' ){
			include(WPBINGO_ELEMENTOR_TEMPLATE_PATH.'bwp-lookbook/default.php' );
		}elseif( $layout == 'slider' || $layout == 'slider-2' ){
			include(WPBINGO_ELEMENTOR_TEMPLATE_PATH.'bwp-lookbook/slider.php' );
		}
	}
}

