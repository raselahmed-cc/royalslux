<?php
if ( !class_exists( 'Louris_Customizer' ) ) {
	class Louris_Customizer {

		/**
		 * Instance
		 */     
		private static $instance;

		/**
		 * Initiator
		 */
		public static function get_instance() {
			if ( ! isset( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Constructor
		 */
		public function __construct() {
			add_action( 'customize_preview_init', array( $this, 'customize_preview_js' ) );
			add_action( 'customize_register', array( $this, 'customize_register' ), 99 );
			add_action( 'customize_controls_print_scripts', array( $this, 'styles' ) );
			add_action( 'customize_controls_print_footer_scripts', array( $this, 'scripts' ) );
		}

		/**
		 * Options
		 */     
		function customize_register( $wp_customize ) {
			// @codingStandardsIgnoreStart WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
			require get_template_directory() . '/inc/customizer/controls/alpha-color/class_alpha_color.php';
			require get_template_directory() . '/inc/customizer/controls/radio-images/class_radio_images.php';
			require get_template_directory() . '/inc/customizer/controls/radio-buttons/class_radio_buttons.php';
			require get_template_directory() . '/inc/customizer/controls/responsive-slider/class_responsive_slider.php';
			require get_template_directory() . '/inc/customizer/controls/class_tab_control.php';
			require get_template_directory() . '/inc/customizer/controls/class_text_control.php';
			require get_template_directory() . '/inc/customizer/controls/toggle/class_toggle_control.php';
			require get_template_directory() . '/inc/customizer/controls/typography/class_typography_control.php';
			require get_template_directory() . '/inc/customizer/controls/class_section.php';
			require get_template_directory() . '/inc/customizer/controls/color-group/class_color_group.php';
			require get_template_directory() . '/inc/customizer/controls/color-palettes/class_color_palettes_control.php';
			require get_template_directory() . '/inc/customizer/controls/color-palettes/class_custom_palettes_control.php';
			require get_template_directory() . '/inc/customizer/controls/dimensions/class_dimensions_control.php';
			// @codingStandardsIgnoreEnd WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound

			$wp_customize->register_control_type( '\Kirki\Control\Sortable' );

			// @codingStandardsIgnoreStart WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
			require get_template_directory() . '/inc/customizer/sanitize.php';
			require_once get_template_directory() . '/inc/customizer/callbacks.php';
			require get_template_directory() . '/inc/customizer/options/header.php';
			require get_template_directory() . '/inc/customizer/options/header-mobile.php';
			// @codingStandardsIgnoreEnd WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
		}

		public function customize_preview_js() {
			wp_enqueue_script( 'louris-customizer', get_template_directory_uri() . '/assets/js/customizer.js', array( 'jquery', 'customize-preview' ), true );
		}       

		public function styles() {
			wp_enqueue_style( 'louris-customizer-styles', get_template_directory_uri() . '/assets/css/customizer.css', array());
			wp_enqueue_style( 'custom_controls_css', get_template_directory_uri().'/assets/css/custom_controls.css');
		}

		public function scripts() {

			wp_enqueue_script( 'louris-customizer-scripts', get_template_directory_uri() . '/assets/js/customizer-scripts.js', array( 'jquery', 'jquery-ui-core' ), true );

			wp_localize_script( 'louris-customizer-scripts', 'ajax_object', array(
				'ajax_url'   => admin_url( 'admin-ajax.php' ),
				'ajax_nonce' => wp_create_nonce( 'louris_ajax_nonce' ),
			) );
		}
	}
}

//Initiate
Louris_Customizer::get_instance();