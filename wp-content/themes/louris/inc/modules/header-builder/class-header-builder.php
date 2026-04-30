<?php
/**
 * Header Builder
 */

if ( ! Louris_Modules::is_module_active( 'bwp-builder' ) ) {
	return;
}

class Louris_Header_Builder {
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
     * Properties
     */
    public $desktop_components;
    public $mobile_components;
    public $header_rows;

    /**
     * Constructor
     */
    public function __construct() {
        // Important: Components data must be the first thing to run and set before any other actions.
        // This is required to make sure the components data is available for other methods.
        // Lourisment Note: Previously we was setting the data in the constructor, however since WP 6.7 we had to move it here
        // to avoid translations loaded too early warning. 
        add_action( 'init', array( $this, 'set_components_data' ), -1 );

        if( is_customize_preview() ) {
            add_action( 'admin_enqueue_scripts', array( $this, 'admin_enqueue_scripts' ) );
        }
        
        add_action( 'customize_preview_init', array( $this, 'customize_preview_scripts' ) );

        // The order '1000' is required here to make sure BP features will be registered as well.
        add_action( 'customize_register', array( $this, 'customizer_options' ), 1000 );

        add_action( 'customize_controls_print_footer_scripts', function(){
            $this->header_builder_admin_grid( 'header' );
        } );
        add_filter( 'body_class', array( $this, 'body_class' ) );

        remove_all_actions( 'louris_header' );
        add_action( 'louris_header', array( $this, 'header_front_output' ) );

        // Important: Priority 20 is required here to ensure the mobile offcanvas is not outputted
        // inside the header transparent wrapper which causes issues with large mobile breakpoints.
        add_action( 'louris_header', array( $this, 'mobile_offcanvas_output' ), 10 );
        add_action( 'louris_header', array( $this, 'mobile_toolbar_output' ), 15 );
        
    }

    /**
     * Set components data.
     * 
     */
    public function set_components_data() {

        // Desktop Components.
        $this->desktop_components = array(
            array(
                'id'    => 'menu',
                'label' => esc_html__( 'Primary Menu', 'louris' ),
            ),
            array(
                'id'    => 'social',
                'label' => esc_html__( 'Social', 'louris' ),
            ),
            array(
                'id'    => 'logo',
                'label' => esc_html__( 'Logo', 'louris' ),
            ),
            array(
                'id'    => 'button',
                'label' => esc_html__( 'Button', 'louris' ),
            ),
            array(
                'id'    => 'contact_info',
                'label' => esc_html__( 'Contact Info', 'louris' ),
            ),
            array(
                'id'    => 'html',
                'label' => esc_html__( 'HTML', 'louris' ),
            ),
            array(
                'id'    => 'search_icon',
                'label' => esc_html__( 'Search Icon', 'louris' ),
            ),
            array(
                'id'    => 'search_icon_text',
                'label' => esc_html__( 'Search Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'account_icon',
                'label' => esc_html__( 'Account Icon', 'louris' ),
            ),
            array(
                'id'    => 'account_icon_text',
                'label' => esc_html__( 'Account Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'wishlist_icon',
                'label' => esc_html__( 'Wishlist Icon', 'louris' ),
            ),
            array(
                'id'    => 'wishlist_icon_text',
                'label' => esc_html__( 'Wishlist Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'cart_icon',
                'label' => esc_html__( 'Cart Icon', 'louris' ),
            ),
            array(
                'id'    => 'cart_icon_text',
                'label' => esc_html__( 'Cart Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'shortcode',
                'label' => esc_html__( 'Shortcode', 'louris' ),
            ),
        );

        // Mobile components.
        $this->mobile_components = array(
            array(
                'id'    => 'mobile_offcanvas_menu',
                'label' => esc_html__( 'Off-Canvas Menu', 'louris' ),
            ),
            array(
                'id'    => 'shop_icon_text',
                'label' => esc_html__( 'Shop Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'mobile_hamburger',
                'label' => esc_html__( 'Menu Toggle', 'louris' ),
            ),
            array(
                'id'    => 'social',
                'label' => esc_html__( 'Social', 'louris' ),
            ),
            array(
                'id'    => 'logo',
                'label' => esc_html__( 'Logo', 'louris' ),
            ),
            array(
                'id'    => 'button',
                'label' => esc_html__( 'Button', 'louris' ),
            ),
            array(
                'id'    => 'contact_info',
                'label' => esc_html__( 'Contact Info', 'louris' ),
            ),
            array(
                'id'    => 'html',
                'label' => esc_html__( 'HTML', 'louris' ),
            ),
            array(
                'id'    => 'search_icon',
                'label' => esc_html__( 'Search Icon', 'louris' ),
            ),
            array(
                'id'    => 'search_icon_text',
                'label' => esc_html__( 'Search Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'account_icon',
                'label' => esc_html__( 'Account Icon', 'louris' ),
            ),
            array(
                'id'    => 'account_icon_text',
                'label' => esc_html__( 'Account Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'wishlist_icon',
                'label' => esc_html__( 'Wishlist Icon', 'louris' ),
            ),
            array(
                'id'    => 'wishlist_icon_text',
                'label' => esc_html__( 'Wishlist Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'cart_icon',
                'label' => esc_html__( 'Cart Icon', 'louris' ),
            ),
            array(
                'id'    => 'cart_icon_text',
                'label' => esc_html__( 'Cart Icon Text', 'louris' ),
            ),
            array(
                'id'    => 'shortcode',
                'label' => esc_html__( 'Shortcode', 'louris' ),
            ),
        );

        // Header Rows Options
        $this->header_rows = array(
            array(
                'id'          => 'above_header_row',
                'label'       => esc_html__( 'Top Row', 'louris' ),
                'description' => esc_html__( 'The settings from the first row from header builder.', 'louris' ),
                'section'     => 'louris_section_hb_above_header_row',
                'default'     => $this->get_row_default_value( 'above_header_row' ),
            ),
            array(
                'id'          => 'main_header_row',
                'label'       => esc_html__( 'Main Row', 'louris' ),
                'description' => esc_html__( 'The settings from the second row from header builder.', 'louris' ),
                'section'     => 'louris_section_hb_main_header_row',
                'default'     => $this->get_row_default_value( 'main_header_row' ),
            ),
            array(
                'id'          => 'below_header_row',
                'label'       => esc_html__( 'Bottom Rowssss', 'louris' ),
                'description' => esc_html__( 'The settings from the third row from header builder.', 'louris' ),
                'section'     => 'louris_section_hb_below_header_row',
                'default'     => $this->get_row_default_value( 'below_header_row' ),
            ),
            array(
                'id'          => 'toolbar_header_row',
                'label'       => esc_html__( 'Toolbar Row', 'louris' ),
                'description' => esc_html__( 'The settings from the toolbar row from header builder.', 'louris' ),
                'section'     => 'louris_section_hb_toolbar_header_row',
                'default'     => $this->get_row_default_value( 'toolbar_header_row' ),
            ),
        );
    }

    /**
     * Enqueue Admin Scripts
     */
    public function admin_enqueue_scripts() {
        $this->set_components_data();

        wp_enqueue_script( 'jquery-ui-sortable' );

        wp_enqueue_style( 'bwp-header', get_template_directory_uri() . '/assets/css/bwp-header.css', array() );
        wp_enqueue_script( 'bwp-header', get_template_directory_uri() . '/assets/js/bwp-header.js', array(), true );
        wp_localize_script( 'bwp-header', 'louris_hb', array(
            'rows' => array(
                'defaults' => array(
                    'above_header_row' => $this::get_row_default_value( 'above_header_row' ),
                    'main_header_row'  => $this::get_row_default_value( 'main_header_row' ),
                    'below_header_row' => $this::get_row_default_value( 'below_header_row' ),
                    'toolbar_header_row' => $this::get_row_default_value( 'toolbar_header_row' ),
                    'mobile_offcanvas' => $this::get_row_default_value( 'mobile_offcanvas' ),
                ),
            ),
            'components' => array(

                /**
                 * Hook 'louris_header_builder_desktop_components'
                 *
                 * @since 1.0.0
                 */
                'desktop' => apply_filters( 'louris_header_builder_desktop_components', $this->desktop_components ),

                /**
                 * Hook 'louris_header_builder_mobile_components'
                 *
                 * @since 1.0.0
                 */
                'mobile'  => apply_filters( 'louris_header_builder_mobile_components', $this->mobile_components ),

            ),
            'header_presets' => $this->header_presets_values(),
            'i18n' => array(
                'elementsMessage' => esc_html__( 'It looks like you already are using all available components.', 'louris' ),
            ),
        ) );
    }

    /**
     * Enqueue Customize Preview Scripts.
     */
    public function customize_preview_scripts() {
        wp_enqueue_style( 'bwp-customize-preview', get_template_directory_uri() . '/assets/css/bwp-customize-preview.css', array() );
        wp_enqueue_script( 'bwp-customize-preview', get_template_directory_uri() . '/assets/js/bwp-customize-preview.js', array(), true );
    }

    /**
     * Body Class Callback
     */
    public function body_class( $classes ) {
        $classes[] = 'has-bwp-builder';

        return $classes;
    }

    /**
     * Register Customizer Header Builder Options
     */
    public function customizer_options( $wp_customize ) {
        $this->header_customizer_options( $wp_customize );
    }

    /**
     * Header Customizer Options
     */
    public function header_customizer_options( $wp_customize ) {
        
        // Remove sections
        $wp_customize->remove_section('louris_section_top_bar');
        $wp_customize->remove_section('louris_section_main_header');
        $wp_customize->remove_section('louris_section_mobile_header');
        $wp_customize->remove_section('louris_section_header_icons');

        // Header Builder Wrapper
        $wp_customize->add_section(
            'louris_section_hb_wrapper',
            array(
                'title'       => esc_html__( 'Header Builder', 'louris' ),
                'description' => esc_html__( 'Powerful drag and drop tool to build your own header.', 'louris' ),
                'panel'       => 'louris_panel_header',
            )
        );

        // Header Builder Top Header Row Section
        $wp_customize->add_section(
            new Louris_Section_Hidden(
				$wp_customize, 
                'louris_section_hb_above_header_row',
                array(
                    'title'       => esc_html__( 'Top Row', 'louris' ),
                    'description' => esc_html__( 'The settings from the first row from header builder.', 'louris' ),
                    'panel'       => 'louris_panel_header',
                )
            )
        );

        // Header Builder Main Header Row Section
        $wp_customize->add_section(
            new Louris_Section_Hidden(
				$wp_customize,
                'louris_section_hb_main_header_row',
                array(
                    'title'       => esc_html__( 'Main Row', 'louris' ),
                    'description' => esc_html__( 'The settings from the second row from header builder.', 'louris' ),
                    'panel'       => 'louris_panel_header',
                )
            )
        );

        // Header Builder Bottom Header Row Section
        $wp_customize->add_section(
            new Louris_Section_Hidden(
				$wp_customize,
                'louris_section_hb_below_header_row',
                array(
                    'title'       => esc_html__( 'Bottom Row', 'louris' ),
                    'description' => esc_html__( 'The settings from the third row from header builder.', 'louris' ),
                    'panel'       => 'louris_panel_header',
                )
            )
        );

        // Header Builder Toolbar Header Row Section
        $wp_customize->add_section(
            new Louris_Section_Hidden(
				$wp_customize,
                'louris_section_hb_toolbar_header_row',
                array(
                    'title'       => esc_html__( 'Toolbar Row', 'louris' ),
                    'description' => esc_html__( 'The settings from the toolbar row from header builder.', 'louris' ),
                    'panel'       => 'louris_panel_header',
                )
            )
        );

        // Header Builder Mobile Offcanvas Header Section
        $wp_customize->add_section(
            new Louris_Section_Hidden(
				$wp_customize,
                'louris_section_hb_mobile_offcanvas',
                array(
                    'title'       => esc_html__( 'Mobile Offcanvas', 'louris' ),
                    'description' => esc_html__( 'The settings from the mobile offcanvas from header builder.', 'louris' ),
                    'panel'       => 'louris_panel_header',
                )
            )
        );

        // Components
        // @codingStandardsIgnoreStart WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
        require get_template_directory() . '/inc/modules/header-builder/components/header/button/customize-options.php'; 
        require get_template_directory() . '/inc/modules/header-builder/components/header/contact-info/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/menu/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/social/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/search-icon/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/search-icon-text/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/cart-icon/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/cart-icon-text/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/account-icon/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/account-icon-text/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/wishlist-icon/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/wishlist-icon-text/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/shop-icon-text/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/logo/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/html/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/mobile-hamburger/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/mobile-offcanvas-menu/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/shortcode/customize-options.php';

        // Structure Components.
        require get_template_directory() . '/inc/modules/header-builder/components/header/header-builder/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/row/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/columns/customize-options.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/mobile-offcanvas/customize-options.php';
        // @codingStandardsIgnoreEnd WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Header Presets Values
     */
    public function header_presets_values() {
        return array(
            'header_layout_1' => array(),
            'header_layout_2' => array(),
            'header_layout_3' => array(),
            'header_layout_4' => array(),
            'header_layout_5' => array(),
        );
    }

    /**
     * Get Row Data
     */
    public static function get_row_data($row, $area) {
        return json_decode( get_theme_mod( 'louris_header_row__' . $row, Louris_Header_Builder::get_row_default_value( $row ) ) );
    }

    /**
     * Get Row Toolbar Data
     */
    public static function get_row_toolbar_data($row, $area) {
        return json_decode( get_theme_mod( 'louris_header_row__toolbar', Louris_Header_Builder::get_row_default_value( $row ) ) );
    }
       
    /**
     * Get Row Default Value
     */
    public static function get_row_default_value( $row ) {
        switch ( $row ) {
            case 'main_header_row':
                if( class_exists( 'Woocommerce' ) ) {
                    $default = '{ "desktop": [["menu"], ["logo"], ["search"]], "mobile": [["search"], ["logo"], ["mobile_hamburger"]] }';
                } else {
                    $default = '{ "desktop": [["menu"], ["logo"], ["search"]], "mobile": [["search"], ["logo"], ["mobile_hamburger"]] }';
                }
                break;

            case 'mobile_offcanvas':
                $default = '{ "desktop": [], "mobile": [], "mobile_offcanvas": [["mobile_offcanvas_menu"]] }';
                break;  

            default:
                $default = '{ "desktop": [[], [], []], "mobile": [[], [], []], "mobile_offcanvas": [[]] }';
                break;
        }

        return $default;
    }

    /**
     * Row Output
     */
    public function rows_callback( $row_data_page, $row, $device,$header_page ) {
		if($header_page){
			$row_data = $row_data_page;
		}else{
			$row_data = $this->get_row_data( $row, 'header' );
		}
        $args = array(
            'area'     => 'header',
            'row'      => $row,
            'device'   => $device,
            'row_data' => $row_data,
        );
        louris_get_template( 'templates/header-builder/content', 'header-row', $args );
    }

    /**
     * Mobile Toolbar Output
     */
    public function row_toolbar_callback($row, $device) {
        $row_data = $this->get_row_toolbar_data( $row, 'header' );
        $args = array(
            'area'     => 'header',
            'row'      => $row,
            'device'   => $device,
            'row_data' => $row_data,
        );
        louris_get_template( 'templates/header-builder/content', 'header-mobile-toolbar', $args );
    }

    /**
     * Mobile Offcanvas Output
     */
    public function mobile_offcanvas_callback() { 
        $args = array(
            'row_data' => json_decode( get_theme_mod( 'louris_header_row__mobile_offcanvas', $this->get_row_default_value( 'mobile_offcanvas' ) ) ),
        );
        louris_get_template( 'templates/header-builder/content', 'header-mobile-offcanvas', $args );
    }

    /**
     * Edit icon inside customizer.
     */
    public static function customizer_edit_button() {
        if( !is_customize_preview() ) {
            return;
        } ?>

        <div class="customize-partial-edit-shortcut" data-id="bwp">
            <button aria-label="<?php esc_attr_e( 'Click to edit this element.', 'louris' ); ?>"
                    title="<?php esc_attr_e( 'Click to edit this element.', 'louris' ); ?>"
                    class="customize-partial-edit-shortcut-button bwp-item-customizer-focus">
                <?php echo louris_get_svg_icon( 'icon-edit' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
        </div>
        <?php
    }

    /**
     * Edit column icon inside customizer.
     */
    public static function customizer_edit_column_button( $builderType, $row, $column_id ) {
        if( !is_customize_preview() ) {
            return;
        } 
        
        // Mount customize column setting id.
        $columnOptionID = 'louris_'. $builderType .'_row__'. $row .'_column' . $column_id; ?>

        <div class="customize-partial-edit-shortcut bwp-customize-partial-edit-column-shortcut" data-section-id="<?php echo esc_attr( $columnOptionID ); ?>">
            <button aria-label="<?php esc_attr_e( 'Click to edit this element.', 'louris' ); ?>"
                    title="<?php esc_attr_e( 'Click to edit this element.', 'louris' ); ?>"
                    class="customize-partial-edit-shortcut-button bwp-item-customizer-focus">
            <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="2" height="15" fill="#FFF"/><rect x="7" width="2" height="15" fill="#FFF"/><rect y="3" width="3" height="16" transform="rotate(-90 0 3)" fill="#FFF"/><rect y="15" width="2" height="16" transform="rotate(-90 0 15)" fill="#FFF"/><rect x="14" width="2" height="15" fill="#FFF"/></svg>
            </button>
        </div>
        <?php
    }

    /**
     * Customizer Header Builder Grid System Output
     */
    public function header_builder_admin_grid( $area ) { 
        $area_prefix = $area === 'header' ? 'hb' : '';
        ?>
        <div class="bwp bwp-<?php echo esc_attr( $area ); ?>">
            <div class="bwp-devices">
                <div class="bwp-device">
                    <a href="#" class="bwp-device-link active" data-device="desktop">
                        <span class="dashicons dashicons-desktop"></span>
                        <?php echo esc_html__( 'Desktop', 'louris' ); ?>
                    </a>
                </div>
                <div class="bwp-device">
                    <a href="#" class="bwp-device-link" data-device="tablet">
                        <span class="dashicons dashicons-smartphone"></span>
                        <?php echo esc_html__( 'Tablet/Mobile', 'louris' ); ?>
                    </a>
                </div>
            </div>
            <div class="bwp-top">
                <div id="bwp-elements" class="bwp-elements">
                    <div class="bwp-elements-wrapper">
                        <div class="bwp-elements-desktop"></div>
                        <div class="bwp-elements-mobile"></div>
                    </div>
                </div>
                <div class="bwp-desktop">
                    <div class="bwp-rows-wrapper">
                        <div class="bwp-row bwp-row-top bwp-above-row">
                            <div class="bwp-row-controls">
                                <a href="#" class="settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_above_<?php echo esc_attr( $area ); ?>_row').focus();">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.7604 7.62398C11.7844 7.42398 11.8004 7.21598 11.8004 6.99998C11.8004 6.78398 11.7844 6.57598 11.7524 6.37598L13.1044 5.31998C13.2244 5.22398 13.2564 5.04798 13.1844 4.91198L11.9044 2.69598C11.8244 2.55198 11.6564 2.50398 11.5124 2.55198L9.9204 3.19198C9.5844 2.93598 9.2324 2.72798 8.8404 2.56798L8.6004 0.871976C8.5764 0.711976 8.4404 0.599976 8.2804 0.599976H5.7204C5.5604 0.599976 5.4324 0.711976 5.4084 0.871976L5.1684 2.56798C4.7764 2.72798 4.4164 2.94398 4.0884 3.19198L2.4964 2.55198C2.3524 2.49598 2.1844 2.55198 2.1044 2.69598L0.824397 4.91198C0.744397 5.05598 0.776397 5.22398 0.904397 5.31998L2.2564 6.37598C2.2244 6.57598 2.2004 6.79198 2.2004 6.99998C2.2004 7.20798 2.2164 7.42398 2.2484 7.62398L0.896397 8.67998C0.776397 8.77598 0.744397 8.95198 0.816397 9.08798L2.0964 11.304C2.1764 11.448 2.3444 11.496 2.4884 11.448L4.0804 10.808C4.4164 11.064 4.7684 11.272 5.1604 11.432L5.4004 13.128C5.4324 13.288 5.5604 13.4 5.7204 13.4H8.2804C8.4404 13.4 8.5764 13.288 8.5924 13.128L8.8324 11.432C9.2244 11.272 9.5844 11.056 9.9124 10.808L11.5044 11.448C11.6484 11.504 11.8164 11.448 11.8964 11.304L13.1764 9.08798C13.2564 8.94398 13.2244 8.77598 13.0964 8.67998L11.7604 7.62398ZM7.0004 9.39998C5.6804 9.39998 4.6004 8.31998 4.6004 6.99998C4.6004 5.67998 5.6804 4.59998 7.0004 4.59998C8.3204 4.59998 9.4004 5.67998 9.4004 6.99998C9.4004 8.31998 8.3204 9.39998 7.0004 9.39998Z" fill="white"/>
                                    </svg>
                                </a>
                                <span class="title"><?php echo esc_html__( 'TOP ROW', 'louris' ); ?></span>
                            </div>
                            <div class="bwp-area bwp-area-left" data-bwp-row="above_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="left"></div>
                            <div class="bwp-area bwp-area-center" data-bwp-row="above_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="center"></div>
                            <div class="bwp-area bwp-area-right" data-bwp-row="above_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="right"></div>
                        </div>
                        <div class="bwp-row bwp-row-main bwp-main-row">
                            <div class="bwp-row-controls">
                                <a href="#" class="settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_main_<?php echo esc_attr( $area ); ?>_row').focus();">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.7604 7.62398C11.7844 7.42398 11.8004 7.21598 11.8004 6.99998C11.8004 6.78398 11.7844 6.57598 11.7524 6.37598L13.1044 5.31998C13.2244 5.22398 13.2564 5.04798 13.1844 4.91198L11.9044 2.69598C11.8244 2.55198 11.6564 2.50398 11.5124 2.55198L9.9204 3.19198C9.5844 2.93598 9.2324 2.72798 8.8404 2.56798L8.6004 0.871976C8.5764 0.711976 8.4404 0.599976 8.2804 0.599976H5.7204C5.5604 0.599976 5.4324 0.711976 5.4084 0.871976L5.1684 2.56798C4.7764 2.72798 4.4164 2.94398 4.0884 3.19198L2.4964 2.55198C2.3524 2.49598 2.1844 2.55198 2.1044 2.69598L0.824397 4.91198C0.744397 5.05598 0.776397 5.22398 0.904397 5.31998L2.2564 6.37598C2.2244 6.57598 2.2004 6.79198 2.2004 6.99998C2.2004 7.20798 2.2164 7.42398 2.2484 7.62398L0.896397 8.67998C0.776397 8.77598 0.744397 8.95198 0.816397 9.08798L2.0964 11.304C2.1764 11.448 2.3444 11.496 2.4884 11.448L4.0804 10.808C4.4164 11.064 4.7684 11.272 5.1604 11.432L5.4004 13.128C5.4324 13.288 5.5604 13.4 5.7204 13.4H8.2804C8.4404 13.4 8.5764 13.288 8.5924 13.128L8.8324 11.432C9.2244 11.272 9.5844 11.056 9.9124 10.808L11.5044 11.448C11.6484 11.504 11.8164 11.448 11.8964 11.304L13.1764 9.08798C13.2564 8.94398 13.2244 8.77598 13.0964 8.67998L11.7604 7.62398ZM7.0004 9.39998C5.6804 9.39998 4.6004 8.31998 4.6004 6.99998C4.6004 5.67998 5.6804 4.59998 7.0004 4.59998C8.3204 4.59998 9.4004 5.67998 9.4004 6.99998C9.4004 8.31998 8.3204 9.39998 7.0004 9.39998Z" fill="white"/>
                                    </svg>
                                </a>
                                <span class="title"><?php echo esc_html__( 'MAIN ROW', 'louris' ); ?></span>
                            </div>
                            <div class="bwp-area bwp-area-left" data-bwp-row="main_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="left"></div>
                            <div class="bwp-area bwp-area-center" data-bwp-row="main_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="center"></div>
                            <div class="bwp-area bwp-area-right" data-bwp-row="main_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="right"></div>
                        </div>
                        <div class="bwp-row bwp-row-bottom bwp-below-row">
                            <div class="bwp-row-controls">
                                <a href="#" class="settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_below_<?php echo esc_attr( $area ); ?>_row').focus();">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.7604 7.62398C11.7844 7.42398 11.8004 7.21598 11.8004 6.99998C11.8004 6.78398 11.7844 6.57598 11.7524 6.37598L13.1044 5.31998C13.2244 5.22398 13.2564 5.04798 13.1844 4.91198L11.9044 2.69598C11.8244 2.55198 11.6564 2.50398 11.5124 2.55198L9.9204 3.19198C9.5844 2.93598 9.2324 2.72798 8.8404 2.56798L8.6004 0.871976C8.5764 0.711976 8.4404 0.599976 8.2804 0.599976H5.7204C5.5604 0.599976 5.4324 0.711976 5.4084 0.871976L5.1684 2.56798C4.7764 2.72798 4.4164 2.94398 4.0884 3.19198L2.4964 2.55198C2.3524 2.49598 2.1844 2.55198 2.1044 2.69598L0.824397 4.91198C0.744397 5.05598 0.776397 5.22398 0.904397 5.31998L2.2564 6.37598C2.2244 6.57598 2.2004 6.79198 2.2004 6.99998C2.2004 7.20798 2.2164 7.42398 2.2484 7.62398L0.896397 8.67998C0.776397 8.77598 0.744397 8.95198 0.816397 9.08798L2.0964 11.304C2.1764 11.448 2.3444 11.496 2.4884 11.448L4.0804 10.808C4.4164 11.064 4.7684 11.272 5.1604 11.432L5.4004 13.128C5.4324 13.288 5.5604 13.4 5.7204 13.4H8.2804C8.4404 13.4 8.5764 13.288 8.5924 13.128L8.8324 11.432C9.2244 11.272 9.5844 11.056 9.9124 10.808L11.5044 11.448C11.6484 11.504 11.8164 11.448 11.8964 11.304L13.1764 9.08798C13.2564 8.94398 13.2244 8.77598 13.0964 8.67998L11.7604 7.62398ZM7.0004 9.39998C5.6804 9.39998 4.6004 8.31998 4.6004 6.99998C4.6004 5.67998 5.6804 4.59998 7.0004 4.59998C8.3204 4.59998 9.4004 5.67998 9.4004 6.99998C9.4004 8.31998 8.3204 9.39998 7.0004 9.39998Z" fill="white"/>
                                    </svg>
                                </a>
                                <span class="title"><?php echo esc_html__( 'BOTTOM ROW', 'louris' ); ?></span>
                            </div>
                            <div class="bwp-area bwp-area-left" data-bwp-row="below_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="left"></div>
                            <div class="bwp-area bwp-area-center" data-bwp-row="below_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="center"></div>
                            <div class="bwp-area bwp-area-right" data-bwp-row="below_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="right"></div>
                        </div>
                    </div>
                </div>
                <div class="bwp-mobile">
                    <div class="bwp-col-2">
                        <div class="bwp-offcanvas">
                            <div class="bwp-offcanvas-settings">
                                <a href="#" class="settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_mobile_offcanvas').focus();">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.7604 7.62398C11.7844 7.42398 11.8004 7.21598 11.8004 6.99998C11.8004 6.78398 11.7844 6.57598 11.7524 6.37598L13.1044 5.31998C13.2244 5.22398 13.2564 5.04798 13.1844 4.91198L11.9044 2.69598C11.8244 2.55198 11.6564 2.50398 11.5124 2.55198L9.9204 3.19198C9.5844 2.93598 9.2324 2.72798 8.8404 2.56798L8.6004 0.871976C8.5764 0.711976 8.4404 0.599976 8.2804 0.599976H5.7204C5.5604 0.599976 5.4324 0.711976 5.4084 0.871976L5.1684 2.56798C4.7764 2.72798 4.4164 2.94398 4.0884 3.19198L2.4964 2.55198C2.3524 2.49598 2.1844 2.55198 2.1044 2.69598L0.824397 4.91198C0.744397 5.05598 0.776397 5.22398 0.904397 5.31998L2.2564 6.37598C2.2244 6.57598 2.2004 6.79198 2.2004 6.99998C2.2004 7.20798 2.2164 7.42398 2.2484 7.62398L0.896397 8.67998C0.776397 8.77598 0.744397 8.95198 0.816397 9.08798L2.0964 11.304C2.1764 11.448 2.3444 11.496 2.4884 11.448L4.0804 10.808C4.4164 11.064 4.7684 11.272 5.1604 11.432L5.4004 13.128C5.4324 13.288 5.5604 13.4 5.7204 13.4H8.2804C8.4404 13.4 8.5764 13.288 8.5924 13.128L8.8324 11.432C9.2244 11.272 9.5844 11.056 9.9124 10.808L11.5044 11.448C11.6484 11.504 11.8164 11.448 11.8964 11.304L13.1764 9.08798C13.2564 8.94398 13.2244 8.77598 13.0964 8.67998L11.7604 7.62398ZM7.0004 9.39998C5.6804 9.39998 4.6004 8.31998 4.6004 6.99998C4.6004 5.67998 5.6804 4.59998 7.0004 4.59998C8.3204 4.59998 9.4004 5.67998 9.4004 6.99998C9.4004 8.31998 8.3204 9.39998 7.0004 9.39998Z" fill="white"/>
                                    </svg>
                                </a>
                                <span class="title"><?php echo esc_html__( 'OFFCANVAS', 'louris' ); ?></span>
                            </div>
                            <div class="bwp-offcanvas-components-wrapper">
                                <div class="bwp-area bwp-area-offcanvas" data-bwp-row="mobile_offcanvas" data-bwp-column="left"></div>
                            </div>
                        </div>
                        <div class="bwp-rows-wrapper">
                            <div class="bwp-row bwp-row-top bwp-above-row">
                                <div class="bwp-row-controls">
                                    <a href="#" class="settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_above_<?php echo esc_attr( $area ); ?>_row').focus();">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.7604 7.62398C11.7844 7.42398 11.8004 7.21598 11.8004 6.99998C11.8004 6.78398 11.7844 6.57598 11.7524 6.37598L13.1044 5.31998C13.2244 5.22398 13.2564 5.04798 13.1844 4.91198L11.9044 2.69598C11.8244 2.55198 11.6564 2.50398 11.5124 2.55198L9.9204 3.19198C9.5844 2.93598 9.2324 2.72798 8.8404 2.56798L8.6004 0.871976C8.5764 0.711976 8.4404 0.599976 8.2804 0.599976H5.7204C5.5604 0.599976 5.4324 0.711976 5.4084 0.871976L5.1684 2.56798C4.7764 2.72798 4.4164 2.94398 4.0884 3.19198L2.4964 2.55198C2.3524 2.49598 2.1844 2.55198 2.1044 2.69598L0.824397 4.91198C0.744397 5.05598 0.776397 5.22398 0.904397 5.31998L2.2564 6.37598C2.2244 6.57598 2.2004 6.79198 2.2004 6.99998C2.2004 7.20798 2.2164 7.42398 2.2484 7.62398L0.896397 8.67998C0.776397 8.77598 0.744397 8.95198 0.816397 9.08798L2.0964 11.304C2.1764 11.448 2.3444 11.496 2.4884 11.448L4.0804 10.808C4.4164 11.064 4.7684 11.272 5.1604 11.432L5.4004 13.128C5.4324 13.288 5.5604 13.4 5.7204 13.4H8.2804C8.4404 13.4 8.5764 13.288 8.5924 13.128L8.8324 11.432C9.2244 11.272 9.5844 11.056 9.9124 10.808L11.5044 11.448C11.6484 11.504 11.8164 11.448 11.8964 11.304L13.1764 9.08798C13.2564 8.94398 13.2244 8.77598 13.0964 8.67998L11.7604 7.62398ZM7.0004 9.39998C5.6804 9.39998 4.6004 8.31998 4.6004 6.99998C4.6004 5.67998 5.6804 4.59998 7.0004 4.59998C8.3204 4.59998 9.4004 5.67998 9.4004 6.99998C9.4004 8.31998 8.3204 9.39998 7.0004 9.39998Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <span class="title"><?php echo esc_html__( 'TOP ROW', 'louris' ); ?></span>
                                </div>
                                <div class="bwp-area bwp-area-left" data-bwp-row="above_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="left"></div>
                                <div class="bwp-area bwp-area-center" data-bwp-row="above_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="center"></div>
                                <div class="bwp-area bwp-area-right" data-bwp-row="above_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="right"></div>
                            </div>
                            <div class="bwp-row bwp-row-main bwp-main-row">
                                <div class="bwp-row-controls">
                                    <a href="#" class="settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_main_<?php echo esc_attr( $area ); ?>_row').focus();">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.7604 7.62398C11.7844 7.42398 11.8004 7.21598 11.8004 6.99998C11.8004 6.78398 11.7844 6.57598 11.7524 6.37598L13.1044 5.31998C13.2244 5.22398 13.2564 5.04798 13.1844 4.91198L11.9044 2.69598C11.8244 2.55198 11.6564 2.50398 11.5124 2.55198L9.9204 3.19198C9.5844 2.93598 9.2324 2.72798 8.8404 2.56798L8.6004 0.871976C8.5764 0.711976 8.4404 0.599976 8.2804 0.599976H5.7204C5.5604 0.599976 5.4324 0.711976 5.4084 0.871976L5.1684 2.56798C4.7764 2.72798 4.4164 2.94398 4.0884 3.19198L2.4964 2.55198C2.3524 2.49598 2.1844 2.55198 2.1044 2.69598L0.824397 4.91198C0.744397 5.05598 0.776397 5.22398 0.904397 5.31998L2.2564 6.37598C2.2244 6.57598 2.2004 6.79198 2.2004 6.99998C2.2004 7.20798 2.2164 7.42398 2.2484 7.62398L0.896397 8.67998C0.776397 8.77598 0.744397 8.95198 0.816397 9.08798L2.0964 11.304C2.1764 11.448 2.3444 11.496 2.4884 11.448L4.0804 10.808C4.4164 11.064 4.7684 11.272 5.1604 11.432L5.4004 13.128C5.4324 13.288 5.5604 13.4 5.7204 13.4H8.2804C8.4404 13.4 8.5764 13.288 8.5924 13.128L8.8324 11.432C9.2244 11.272 9.5844 11.056 9.9124 10.808L11.5044 11.448C11.6484 11.504 11.8164 11.448 11.8964 11.304L13.1764 9.08798C13.2564 8.94398 13.2244 8.77598 13.0964 8.67998L11.7604 7.62398ZM7.0004 9.39998C5.6804 9.39998 4.6004 8.31998 4.6004 6.99998C4.6004 5.67998 5.6804 4.59998 7.0004 4.59998C8.3204 4.59998 9.4004 5.67998 9.4004 6.99998C9.4004 8.31998 8.3204 9.39998 7.0004 9.39998Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <span class="title"><?php echo esc_html__( 'MAIN ROW', 'louris' ); ?></span>
                                </div>
                                <div class="bwp-area bwp-area-left" data-bwp-row="main_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="left"></div>
                                <div class="bwp-area bwp-area-center" data-bwp-row="main_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="center"></div>
                                <div class="bwp-area bwp-area-right" data-bwp-row="main_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="right"></div>
                            </div>
                            <div class="bwp-row bwp-row-bottom bwp-below-row">
                                <div class="bwp-row-controls">
                                    <a href="#" class="settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_below_<?php echo esc_attr( $area ); ?>_row').focus();">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.7604 7.62398C11.7844 7.42398 11.8004 7.21598 11.8004 6.99998C11.8004 6.78398 11.7844 6.57598 11.7524 6.37598L13.1044 5.31998C13.2244 5.22398 13.2564 5.04798 13.1844 4.91198L11.9044 2.69598C11.8244 2.55198 11.6564 2.50398 11.5124 2.55198L9.9204 3.19198C9.5844 2.93598 9.2324 2.72798 8.8404 2.56798L8.6004 0.871976C8.5764 0.711976 8.4404 0.599976 8.2804 0.599976H5.7204C5.5604 0.599976 5.4324 0.711976 5.4084 0.871976L5.1684 2.56798C4.7764 2.72798 4.4164 2.94398 4.0884 3.19198L2.4964 2.55198C2.3524 2.49598 2.1844 2.55198 2.1044 2.69598L0.824397 4.91198C0.744397 5.05598 0.776397 5.22398 0.904397 5.31998L2.2564 6.37598C2.2244 6.57598 2.2004 6.79198 2.2004 6.99998C2.2004 7.20798 2.2164 7.42398 2.2484 7.62398L0.896397 8.67998C0.776397 8.77598 0.744397 8.95198 0.816397 9.08798L2.0964 11.304C2.1764 11.448 2.3444 11.496 2.4884 11.448L4.0804 10.808C4.4164 11.064 4.7684 11.272 5.1604 11.432L5.4004 13.128C5.4324 13.288 5.5604 13.4 5.7204 13.4H8.2804C8.4404 13.4 8.5764 13.288 8.5924 13.128L8.8324 11.432C9.2244 11.272 9.5844 11.056 9.9124 10.808L11.5044 11.448C11.6484 11.504 11.8164 11.448 11.8964 11.304L13.1764 9.08798C13.2564 8.94398 13.2244 8.77598 13.0964 8.67998L11.7604 7.62398ZM7.0004 9.39998C5.6804 9.39998 4.6004 8.31998 4.6004 6.99998C4.6004 5.67998 5.6804 4.59998 7.0004 4.59998C8.3204 4.59998 9.4004 5.67998 9.4004 6.99998C9.4004 8.31998 8.3204 9.39998 7.0004 9.39998Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <span class="title"><?php echo esc_html__( 'BOTTOM ROW', 'louris' ); ?></span>
                                </div>
                                <div class="bwp-area bwp-area-left" data-bwp-row="below_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="left"></div>
                                <div class="bwp-area bwp-area-center" data-bwp-row="below_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="center"></div>
                                <div class="bwp-area bwp-area-right" data-bwp-row="below_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="right"></div>
                            </div>
                        </div>
                    </div>
                    <div class="bwp-col-1">
                        <div class="bwp-rows-wrapper bwp-rows-toolbar">
                            <div class="bwp-row bwp-row-toolbar bwp-toolbar-row">
                                <div class="bwp-row-controls">
                                    <a href="#" class="settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_toolbar_<?php echo esc_attr( $area ); ?>_row').focus();">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.7604 7.62398C11.7844 7.42398 11.8004 7.21598 11.8004 6.99998C11.8004 6.78398 11.7844 6.57598 11.7524 6.37598L13.1044 5.31998C13.2244 5.22398 13.2564 5.04798 13.1844 4.91198L11.9044 2.69598C11.8244 2.55198 11.6564 2.50398 11.5124 2.55198L9.9204 3.19198C9.5844 2.93598 9.2324 2.72798 8.8404 2.56798L8.6004 0.871976C8.5764 0.711976 8.4404 0.599976 8.2804 0.599976H5.7204C5.5604 0.599976 5.4324 0.711976 5.4084 0.871976L5.1684 2.56798C4.7764 2.72798 4.4164 2.94398 4.0884 3.19198L2.4964 2.55198C2.3524 2.49598 2.1844 2.55198 2.1044 2.69598L0.824397 4.91198C0.744397 5.05598 0.776397 5.22398 0.904397 5.31998L2.2564 6.37598C2.2244 6.57598 2.2004 6.79198 2.2004 6.99998C2.2004 7.20798 2.2164 7.42398 2.2484 7.62398L0.896397 8.67998C0.776397 8.77598 0.744397 8.95198 0.816397 9.08798L2.0964 11.304C2.1764 11.448 2.3444 11.496 2.4884 11.448L4.0804 10.808C4.4164 11.064 4.7684 11.272 5.1604 11.432L5.4004 13.128C5.4324 13.288 5.5604 13.4 5.7204 13.4H8.2804C8.4404 13.4 8.5764 13.288 8.5924 13.128L8.8324 11.432C9.2244 11.272 9.5844 11.056 9.9124 10.808L11.5044 11.448C11.6484 11.504 11.8164 11.448 11.8964 11.304L13.1764 9.08798C13.2564 8.94398 13.2244 8.77598 13.0964 8.67998L11.7604 7.62398ZM7.0004 9.39998C5.6804 9.39998 4.6004 8.31998 4.6004 6.99998C4.6004 5.67998 5.6804 4.59998 7.0004 4.59998C8.3204 4.59998 9.4004 5.67998 9.4004 6.99998C9.4004 8.31998 8.3204 9.39998 7.0004 9.39998Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <span class="title"><?php echo esc_html__( 'TOOLBAR ROW', 'louris' ); ?></span>
                                </div>
                                <div class="bwp-area bwp-area-left" data-bwp-row="toolbar_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="left"></div>
                                <div class="bwp-area bwp-area-center" data-bwp-row="toolbar_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="center"></div>
                                <div class="bwp-area bwp-area-right" data-bwp-row="toolbar_<?php echo esc_attr( $area ); ?>_row" data-bwp-column="right"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bwp-bottom">
                <a href="#" class="bwp-bottom-settings" onClick="wp.customize.section('louris_section_<?php echo esc_js( $area_prefix ); ?>_wrapper').focus();">
                    <span class="dashicons dashicons-admin-generic"></span>
                </a>
                <a href="#" class="bwp-bottom-display">
                    <div class="bwp-bottom-display-show">
                        <span class="dashicons dashicons-arrow-up-alt2"></span>
                        <?php echo esc_html__( 'Show', 'louris' ); ?>
                    </div>
                    <div class="bwp-bottom-display-hide">
                        <span class="dashicons dashicons-arrow-down-alt2"></span>
                        <?php echo esc_html__( 'Hide', 'louris' ); ?>
                    </div>
                </a>
            </div>
        </div>
    <?php
    }

    /**
     * Header Builder Front Output
     */
    public function header_front_output() {
		global $wp_customize;
        $sticky_header_styles = array();
        $sticky_header        = get_theme_mod('enable_sticky_header', 0);
        $sticky_header_type   = get_theme_mod('sticky_header_type', 'always');
        $sticky_row           = get_theme_mod('louris_section_hb_wrapper__header_builder_sticky_row', 'main-header-row');
        $post_id              = get_queried_object_id();
		$selected_layout      = get_post_meta($post_id, 'page_header_style',true);
		if($selected_layout && !isset( $wp_customize) && $selected_layout != 1){
			$header_layout   =   $selected_layout;
		}else{
			$header_layout   = get_theme_mod('louris_section_hb_presets__header_preset_layout', 'header_layout_1');
		}
        $header_row = get_theme_mod('louris_section_hb_presets__content_'.$header_layout);
        if ( ! empty( $header_row )) {
            $header_content = json_decode($header_row);
        }else{
            $header_content = $this->header_rows;
        }
        $devices = array('desktop', 'mobile');
        foreach ($devices as $device) { ?>
            <?php
                if (!did_action('louris_before_header')) {
                    do_action('louris_before_header');
                }
            ?>
			 <header data-header_layout="<?php echo esc_attr($header_layout); ?>" class="bwp_hb bwp-header bwp-<?php echo esc_attr($device); ?> <?php echo esc_attr($header_layout); ?> <?php echo esc_attr($sticky_header ? "has-sticky-header sticky-{$sticky_header_type} sticky-row-{$sticky_row}" : ''); ?>" <?php echo !empty($sticky_header_styles) ? ' style="' . implode('; ', array_map('esc_attr', $sticky_header_styles)) . '"' : ''; ?>>
                <?php louris_campbar(); ?>
                <?php do_action('louris_bwp_header_inner_before'); ?>
                <div class="bwp-rows">
                    <?php
                    foreach ($header_content as $row) {
                        if ( ! empty( $header_row )) {
                            $row_data = $row;
                            $row_id = $row->ID;
                        }else{
                            $row_data = $this->get_row_data($row['id'], 'header');
                            $row_id = $row['id'];
                        }
						
                        if ($row_data === NULL || !is_object($row_data) || !isset($row_data->$device)) {
                            continue;
                        }
                        $attributes = $classes = array();
    
                        $classes[] = 'bwp-row-wrapper';
                        $classes[] = 'bwp-' . esc_attr($row_id);
    
                        $hide_row = (int)$this->is_row_empty($row_data->$device);
                        if ($hide_row) {
                            $classes[] = 'bt-d-none';
                        }
    
                        if ($sticky_header) {
                            if ($row_id === 'main_header_row' && $sticky_row !== 'below-header-row') {
                                $classes[] = 'bwp-sticky-header';
                            }
    
                            if ($row_id === 'below_header_row') {
                                $classes[] = 'bwp-sticky-header';
                            }
                        }
    
                        $attributes[] = 'class="' . esc_attr(implode(' ', $classes)) . '"'; ?>
    
                        <div <?php echo implode(' ', $attributes); ?>>
    
                            <?php do_action("louris_bwp_header_{$row_id}_before"); ?>
    
                            <?php $this->rows_callback($row_data, $row_id, $device,$selected_layout); ?>
    
                            <?php do_action("louris_bwp_header_{$row_id}_after"); ?>
                        </div>
    
                    <?php
                    } ?>
                </div>
                <?php do_action('louris_bwp_header_inner_after'); ?>
            </header>
            <?php
                if (!did_action('louris_after_header')) {
                    do_action('louris_after_header');
                }
            }?>
        <?php
    }
    
    /**
     * Mobile Offcanvas output.
     */
    public function mobile_offcanvas_output() {
        $mobile_offcanvas_classes = apply_filters( 'louris_mobile_offcanvas_classes', array( 'bwp-header', 'bwp-mobile_offcanvas', 'bwp-offcanvas-menu' ) );
        ?>

        <div class="<?php echo esc_attr( implode( ' ', $mobile_offcanvas_classes ) ); ?>">
            <a class="mobile-menu-close" href="#" title="<?php echo esc_attr__( 'Close mobile menu', 'louris' ); ?>"><i class="bwp-svg-icon icon-cancel"><?php louris_get_svg_icon( 'icon-cancel', true ); ?></i></a>
            <div class="bwp-mobile-offcanvas-rows">
                <?php $this->mobile_offcanvas_callback( 'mobile_offcanvas' ); ?>
            </div>
        </div>
        
        <?php
    }

    /**
     * Mobile toolbar output.
     */
    public function mobile_toolbar_output() {
        $device = 'mobile';
        $mobile_toolbar_classes = apply_filters('louris_mobile_toolbar_classes', array('bwp-header', 'bwp-mobile_toolbar')); ?>
    
        <div class="<?php echo esc_attr(implode(' ', $mobile_toolbar_classes)); ?>">
            <div class="bwp-rows">
                <?php
                $row_id = 'toolbar_header_row';
                $row_data   = json_decode(get_theme_mod('louris_header_row__toolbar_header_row'));
    
                if ($row_data !== NULL && is_object($row_data) && isset($row_data->$device)) {
                    $attributes = $classes = array();
    
                    $classes[] = 'bwp-row-wrapper';
                    $classes[] = 'bwp-' . esc_attr($row_id);
    
                    $hide_row = (int)$this->is_row_empty($row_data->$device);
                    if ($hide_row) {
                        $classes[] = 'bt-d-none';
                    }
    
                    $attributes[] = 'class="' . esc_attr(implode(' ', $classes)) . '"'; ?>
    
                    <div <?php echo implode(' ', $attributes); ?>>

                        <?php do_action("louris_bwp_header_{$row_id}_before"); ?>
    
                        <?php $this->row_toolbar_callback($row_data, $row_id, $device); ?>
    
                        <?php do_action("louris_bwp_header_{$row_id}_after"); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
        <?php
    }

    /**
     * Header Builder get number of columns
     */
    public static function get_row_number_of_columns( $columns ) {
        $cols = 0;

        foreach( $columns as $columnComponents ) {
            ++$cols;
        }
    
        return $cols; 
    }

    /**
     * Check if row is empty (without any component)
     */
    public static function is_row_empty( $columns ) {
        $empty = true;
        foreach( $columns as $columnComponents ) {
            $columnComponents = array_filter($columnComponents, function($value) {
                return $value !== "";
            });
            if( is_array( $columnComponents ) && count( $columnComponents ) > 0 ) {
                $empty = false;
            }
        }
        return $empty; 
    }

    /**
     * Get rows height default customizer value
     */
    public static function get_row_height_default_customizer_value( $row ) {
        $default = 100;
        return $default;
    }

    /**
     * Get rows border default customizer value
     */
    public static function get_row_border_default_customizer_value( $row ) {
        $default = 0;
        return $default;
    }

    /**
     * Get rows column default customizer value
     */
    public static function get_row_column_default_customizer_value( $row, $column_id, $setting_id ) {
        $default = '';

        // Vertical Alignment.
        if( $setting_id === 'vertical_alignment' ) {
            $default = 'middle';
        }

        // Inner Layout.
        if( $setting_id === 'inner_layout' ) {
            $default = 'inline';
        }

        // Horizontal Alignment.
        if( $setting_id === 'horizontal_alignment' ) {
            $default = 'start';
            
            if( $row === 'main_header_row' ) {
                if( $column_id === 2 ) {
                    $default = 'center';
                }

                if( $column_id === 3 ) {
                    $default = 'end';
                }
            }
        }

        return $default;
    }

    /**
     * Convert CSS value
     */
    public static function convert_column_css_value( $value ) {
        switch ( $value ) {
            case 'top':
            case 'start':
                $value = 'flex-start';
                break;

            case 'middle':
                $value = 'center';
                break;

            case 'bottom':
            case 'end':
                $value = 'flex-end';
                break;

            case 'stack':
                $value = 'column';
                break;

            case 'inline':
                $value = 'row';
                break;
            
        }

        return $value;
    }

    /**
     * Convert css alignment props.
     */
    public static function convert_column_css_alignment_prop( $prop, $row, $column ) {

        // Get 'Inner Layout' to check and convert according to.
        $default = self::get_row_column_default_customizer_value( $row, $column, 'inner_layout' );
        $inner_layout = get_theme_mod( $column . 'inner_layout', $default );

        if( $inner_layout === 'stack' ) {
            if( $prop === 'align-items' ) {
                $prop = 'justify-content';
            }
        }

        return $prop;
    }

    /**
     * Generate responsive css output (specific to header builder).
     */
    public static function get_responsive_css( $setting = '', $defaults = array(), $selector = '', $css_prop = '', $unit = 'px', $row = '', $column = '' ) {
        $devices    = array( 
            'desktop'   => '@media (min-width: 1199px)',
            'tablet'    => '@media (min-width: 768px) and (max-width: 1199px)',
            'mobile'    => '@media (max-width: 767px)',
        );
        
        $css = '';
        $new_css_prop = '';

        // Get 'Inner Layout' default values.
        $default = self::get_row_column_default_customizer_value( $row, $column, 'inner_layout' );

        foreach ( $devices as $device => $media ) {
            $mod = get_theme_mod( $setting . '_' . $device, $defaults[$device] );
            $mod = self::convert_column_css_value( $mod );

            if( $row && $column ) {
                
                // Get 'Inner Layout' to check and convert according to its value.
                $inner_layout = get_theme_mod( $column . '_inner_layout' . '_' . $device, $default );

                // Stack.
                if( $inner_layout === 'stack' ) {

                    // Vertical and Horizontal alignment.
                    if( $css_prop === 'align-items' ) {
                        $new_css_prop = 'justify-content';
                    } elseif( $css_prop === 'justify-content' ) {
                        $new_css_prop = 'align-items';
                    }

                    // Elements Spacing.
                    if( $css_prop === 'margin-left' ) {
                        $new_css_prop = 'margin-top';
                    } elseif( $css_prop === 'margin-top' ) {
                        $new_css_prop = 'margin-left';
                    }

                // Inline.
                } elseif( $css_prop === 'margin-top' ) {
                    $new_css_prop = 'margin-left';
                }
                
            }

            if( ! $unit ) {
                $mod  = esc_attr( $mod );
                $unit = '';
            } else {
                $mod = intval( $mod );
            }

            // If new css prop is empty, then it should reveive the default css prop value.
            if( ! $new_css_prop ) {
                $new_css_prop = $css_prop;
            }

            $css .= $media . ' { ' . $selector . ' { ' . $new_css_prop . ':' . $mod . $unit . '; } }' . "\n";   
        }

        return $css;
    }

    /**
     * Require wrapper
     * To require files with params
     */
    public function require_wrapper( $file_path, $params ) {
        extract( $params );
        require $file_path; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Primary Menu
     */
    public function menu( $params ) {
        require get_template_directory() . '/inc/modules/header-builder/components/header/menu/menu.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Social
     */
    public function social( $params ) {
        require get_template_directory() . '/inc/modules/header-builder/components/'. $params[ 'builder_type' ] .'/social/social.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Account Icon
     */
    public function account_icon() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/account-icon/account-icon.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Account Icon Text
     */
    public function account_icon_text() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/account-icon-text/account-icon-text.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Wishlist Icon
     */
    public function wishlist_icon() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/wishlist-icon/wishlist-icon.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Wishlist Icon Text
     */
    public function wishlist_icon_text() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/wishlist-icon-text/wishlist-icon-text.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Cart Icon
     */
    public function cart_icon() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/cart-icon/cart-icon.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Cart Icon Text
     */
    public function cart_icon_text() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/cart-icon-text/cart-icon-text.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Search icon
     */
    public function search_icon() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/search-icon/search-icon.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Search icon text
     */
    public function search_icon_text() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/search-icon-text/search-icon-text.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Shop icon text
     */
    public function shop_icon_text() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/shop-icon-text/shop-icon-text.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Site branding
     */     
    public function logo( $params ) {
        return $this->require_wrapper(
            get_template_directory() . '/inc/modules/header-builder/components/'. $params[ 'builder_type' ] .'/logo/logo.php',
            $params
        );
    }

    /**
     * Button
     */     
    public function button( $params ) {
        require get_template_directory() . '/inc/modules/header-builder/components/'. $params[ 'builder_type' ] .'/button/button.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Shortcode
     */     
    public function shortcode( $params ) {
        require get_template_directory() . '/inc/modules/header-builder/components/'. $params[ 'builder_type' ] .'/shortcode/shortcode.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Contact Info
     */     
    public function contact_info() {
        require get_template_directory() . '/inc/modules/header-builder/components/header/contact-info/contact-info.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * HTML
     */     
    public function html( $params ) {
        require get_template_directory() . '/inc/modules/header-builder/components/'. $params[ 'builder_type' ] .'/html/html.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Mobile menu trigger
     */
    public function mobile_hamburger() { 
        require get_template_directory() . '/inc/modules/header-builder/components/header/mobile-hamburger/mobile-hamburger.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * Mobile Offcanvas Menu
     */
    public function mobile_offcanvas_menu() { 
        require get_template_directory() . '/inc/modules/header-builder/components/header/mobile-offcanvas-menu/menu.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
    }

    /**
     * CSS Output
     */
    public static function custom_css() {

        require_once get_template_directory() . '/inc/customizer/callbacks.php';

        $css = '';

        // Header.
        // Structure Components.
        require get_template_directory() . '/inc/modules/header-builder/components/header/header-builder/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/row/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/columns/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/mobile-offcanvas/css.php';

        // General Components.
        require get_template_directory() . '/inc/modules/header-builder/components/header/logo/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/menu/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/search-icon/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/search-icon-text/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/cart-icon/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/cart-icon-text/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/wishlist-icon/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/wishlist-icon-text/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/account-icon/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/account-icon-text/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/social/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/button/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/contact-info/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/mobile-hamburger/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/mobile-offcanvas-menu/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/html/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/shortcode/css.php';
        require get_template_directory() . '/inc/modules/header-builder/components/header/shop-icon-text/css.php';

        // @codingStandardsIgnoreEnd WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound

        /**
         * Hook 'louris_bwp_builder_custom_css'
         *
         * @since 1.0.0
         */
        return apply_filters( 'louris_bwp_builder_custom_css', $css );
    }
}
/**
 * Initialize class
 */
Louris_Header_Builder::get_instance();