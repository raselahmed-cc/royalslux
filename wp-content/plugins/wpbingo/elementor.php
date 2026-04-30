<?php
namespace ElementorWpbingo;
class Plugin {
	private static $_instance = null;
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}
	public function register_widgets() {
		$this->include_widgets_files(WPBINGO_ELEMENTOR_PATH);
	
		$widgets = [
			'Bwp_Image_Banner',
			'Bwp_Recent_Post',
			'Bwp_Instagram',
			'Bwp_Team_Member',
			'Bwp_Testimonial',
			'Bwp_Info_Box',
			'Bwp_Product_List',
			'Bwp_Filter_Homepage',
			'Bwp_Brand',
			'Bwp_Product_Categories',
			'Bwp_Countdown_Product',
			'Bwp_Counter_Up',
			'Bwp_Google_Maps',
			'Bwp_Video_Popup',
			'Bwp_Countdown',
			'Bwp_Lookbook',
			'Bwp_Lookbook_Products',
			'Bwp_Button',
			'Bwp_Marquee_Text',
			'Bwp_Coupon_Code',
			'Bwp_Icon_List',
			'Bwp_Accordion',
			'Bwp_Justified_Gallery',
			'Bwp_Image_Grid',
		];
	
		$widgets_manager = \Elementor\Plugin::instance()->widgets_manager;
	
		foreach ($widgets as $widget) {
			$class = "ElementorWpbingo\Widgets\\$widget";
			if (class_exists($class)) {
				$widgets_manager->register(new $class());
			}
		}
	}
	
	public function include_widgets_files($path) {
		foreach (glob($path . '*.php') as $file) {
			require_once $file;
		}
	}

	public function register_categories( $elements_manager ) {
		$elements_manager->add_category(
			'wpbingo',
			[
				'title' => __( 'Wpbingo', 'wpbingo' ),
				'icon' => 'fa fa-plug',
			]
		);
	}
	
	
	public function __construct() {
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'elementor/elements/categories_registered', [ $this, 'register_categories' ] );
		add_action( 'wp_ajax_bwp_load_more_callback', array( $this, 'bwp_load_more_callback' ) );
		add_action( 'wp_ajax_nopriv_bwp_load_more_callback', array( $this, 'bwp_load_more_callback' ) );
		add_action( 'wp_ajax_bwp_filter_homepage_callback', array( $this, 'bwp_filter_homepage_callback' ) );
		add_action( 'wp_ajax_nopriv_bwp_filter_homepage_callback', array( $this, 'bwp_filter_homepage_callback' ) );	
		add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'enqueue_elementor_styles' ] );
		add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'custom_elementor_admin_css' ] );		
	}
	public function custom_elementor_admin_css() {
		echo '<style>
			.elementor-control-list_pins .elementor-repeater-add { display: none !important; }
		</style>';
	}
	public function enqueue_elementor_styles() {
		wp_enqueue_style( 'wpb-elementor-icons', plugins_url('/wpbingo/assets/lib/elementor-icons/css/elementor-icons.css') );
	}
	function bwp_load_more_callback(){
		global $wpdb;
		$dir =	WPBINGO_ELEMENTOR_TEMPLATE_PATH.'bwp-product-list/default_ajax.php';
		include $dir;
	}
	function bwp_filter_homepage_callback(){
		global $wpdb;
		$dir =	WPBINGO_ELEMENTOR_TEMPLATE_PATH.'bwp-filter-homepage/default_ajax.php';
		include $dir;
	}	
}
Plugin::instance();