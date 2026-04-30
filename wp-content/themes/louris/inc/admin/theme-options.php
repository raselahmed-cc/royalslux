<?php
/**
 * Louris Settings Options
 */
if (!class_exists('Redux_Framework_louris_settings')) {
    class Redux_Framework_louris_settings {
        public $args        = array();
        public $sections    = array();
        public $theme;
        public $ReduxFramework;
        public function __construct() {
            if (!class_exists('ReduxFramework')) {
                return;
            }
            // This is needed. Bah WordPress bugs.  ;)
            if (  true == Redux_Helpers::isTheme(__FILE__) ) {
                $this->initSettings();
            } else {
                add_action('plugins_loaded', array($this, 'initSettings'), 10);
            }
        }
        public function initSettings() {
            $this->theme = wp_get_theme();
            // Set the default arguments
            $this->setArguments();
            // Set a few help tabs so you can see how it's done
            $this->setHelpTabs();
            // Create the sections and fields
            $this->setSections();
            if (!isset($this->args['opt_name'])) { // No errors please
                return;
            }
            $this->ReduxFramework = new ReduxFramework($this->sections, $this->args);
			$custom_font = louris_get_config('custom_font',false);
			if($custom_font != 1){
				remove_action( 'wp_head', array( $this->ReduxFramework, '_output_css' ),150 );
			}
        }
        function compiler_action($options, $css, $changed_values) {
        }
        function dynamic_section($sections) {
            return $sections;
        }
        function change_arguments($args) {
            return $args;
        }
        function change_defaults($defaults) {
            return $defaults;
        }
        function remove_demo() {
        }
        public function setSections() {
			$shop_hover = louris_options_hover_style();
            $page_layouts = louris_options_layouts();
            $louris_loading_effect = louris_options_loading_effect();
            $louris_banners_effect = louris_options_banners_effect();
            // General Settings  ------------
            $this->sections[] = array(
                'icon' => 'feather-layers',
                'title' => esc_html__('General', 'louris'),
                'fields' => array(                
                )
            );  
            // Layout Settings
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('Layout', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
                    array(
                        'id' => 'background_img',
                        'type' => 'media',
                        'title' => esc_html__('Background Image', 'louris'),
                        'sub_desc' => '',
                        'default' => ''
                    ),
                    array(
                        'id'=>'show-loading-overlay',
                        'type' => 'switch',
                        'title' => esc_html__('Loading Overlay', 'louris'),
                        'default' => false,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id' => 'gif_loading',
                        'type' => 'media',
                        'title' => esc_html__('Gif Loading', 'louris'),
						'required' => array('show-loading-overlay','equals',array(true)),
                    ),
					 array(
                        'id' => 'gif_loading_width',
                        'type' => 'text',
                        'title' => esc_html__('Width', 'louris'),
						'required' => array('show-loading-overlay','equals',array(true)),
						'desc' => esc_html__('Width image gif Loading', 'louris'),
                    ),
                    array(
                        'id'=>'show-newsletter',
                        'type' => 'switch',
                        'title' => esc_html__('Show Newsletter Form', 'louris'),
                        'default' => false,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id' => 'background_newsletter_img',
                        'type' => 'media',
                        'title' => esc_html__('Popup Newsletter Image', 'louris'),
                        'url'=> true,
                        'readonly' => false,
                        'sub_desc' => '',
                        'required' => array('show-newsletter','equals',true),
                        'default' => array(
                            'url' => get_template_directory_uri() . '/assets/images/newsletter-image.jpg'
                        )
                    ),
                    array(
                        'id' => 'background_sign_in_img',
                        'type' => 'media',
                        'title' => esc_html__('Sign In Image', 'louris'),
                        'url'=> true,
                        'readonly' => false,
                        'sub_desc' => '',
                        'default' => array(
                            'url' => get_template_directory_uri() . '/assets/images/sign-in.jpg'
                        )
                    ),
                    array(
						'id' => 'back_active',
						'type' => 'switch',
						'title' => esc_html__('Back to top', 'louris'),
						'sub_desc' => '',
						'desc' => '',
						'default' => '1'// 1 = on | 0 = off
					),
                    array(
						'id' => 'come_back_alert',
						'type' => 'button_set',
						'title' => esc_html__('Come Back Alert', 'louris'),
						'class' => 'button_swith',
						'options' => array(
							'show' => esc_html__('on', 'louris'),
							'hide' => esc_html__('off', 'louris'),
							),
						'default' => 'hide',
					),
					array(
						'id' => 'come_back_text1',
						'type' => 'text',
						'title' => esc_html__('Come Back Content 1', 'louris'),
						'sub_desc' => '',
						'desc' => '',
						'required' => array('come_back_alert','equals','show'),
						'default' => "Don't forget this..."
					),
					array(
						'id' => 'come_back_text2',
						'type' => 'text',
						'title' => esc_html__('Come Back Content 2', 'louris'),
						'sub_desc' => '',
						'desc' => '',
						'required' => array('come_back_alert','equals','show'),
						'default' => 'Come back!'
					),
					array(
                        'id'=>'direction',
						'type' => 'button_set',
                        'title' => esc_html__('Direction', 'louris'),
                        'options' => array('ltr' => esc_html__('Left to Right', 'louris'),
											'rtl' => esc_html__('Right to Left', 'louris')),
						'default' => 'ltr',
                    ),
					array(
						'id'=>'time-nofication',
						'type' => 'switch',
						'title' => esc_html__('Show Time Nofication', 'louris'),
						'default' => false,
						'on' => esc_html__('on', 'louris'),
						'off' => esc_html__('off', 'louris'),
					),
					array(
						'id'=>'time-nofication-start',
						'type' => 'text',
						'required' => array('time-nofication','equals',true),
						'title' => esc_html__('Time Nofication Start', 'louris'),
						'default' => '5'
					),
					array(
						'id'=>'time-nofication-stay',
						'type' => 'text',
						'required' => array('time-nofication','equals',true),
						'title' => esc_html__('Time Nofication Stay', 'louris'),
						'default' => '5'
					),
					array(
						'id'=>'time-nofication-products',
						'type' => 'textarea',
						'required' => array('time-nofication','equals',true),
						'title' => esc_html__('Time Nofication List Products Ids', 'louris'),
						'default' => '17691,16588,16546',
						'desc'  => esc_html__('Example : 17691,16588,16546', 'louris'),
					),
					array(
						'id'=>'time-nofication-user',
						'type' => 'textarea',
						'required' => array('time-nofication','equals',true),
						'title' => esc_html__('Time Nofication List User Purchased', 'louris'),
						'default' => 'Jond(Tokyo),Maria(New York),Jack(Monaco)',
						'desc'  => esc_html__('Example : Jond(Tokyo),Maria(New York),Jack(Monaco)', 'louris'),
					),
					array(
						'id'=>'time-nofication-range',
						'type' => 'textarea',
						'required' => array('time-nofication','equals',true),
						'title' => esc_html__('Time Nofication List Times Purchased', 'louris'),
						'default' => '5 minutes ago,10 minutes ago,15 minutes ago',
						'desc'  => esc_html__('Example : 5 minutes ago,10 minutes ago,15 minutes ago', 'louris'),
					)
                )
            );
            // Footer Settings
            $footers = louris_get_footers();
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('Footer', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
                    array(
                        'id' => 'footer_style',
                        'type' => 'image_select',
                        'title' => esc_html__('Footer Style', 'louris'),
                        'sub_desc' => esc_html__( 'Select Footer Style', 'louris' ),
                        'desc' => '',
                        'options' => $footers,
                        'default' => '32'
                    ),
                )
            );
            // Copyright Settings
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('Copyright', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
                    array(
                        'id' => "footer-copyright",
                        'type' => 'textarea',
                        'title' => esc_html__('Copyright', 'louris'),
                        'default' => sprintf( wp_kses('&copy; Copyright %s. All Rights Reserved.', 'louris'), date('Y') )
                    ),
                    array(
                        'id'=>'footer-payments',
                        'type' => 'switch',
                        'title' => esc_html__('Show Payments Logos', 'louris'),
                        'default' => false,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'footer-payments-image',
                        'type' => 'media',
                        'url'=> true,
                        'readonly' => false,
                        'title' => esc_html__('Payments Image', 'louris'),
                        'required' => array('footer-payments','equals','1'),
                        'default' => array(
                            'url' => get_template_directory_uri() . '/assets/images/payment.png'
                        )
                    ),
                    array(
                        'id'=>'footer-payments-image-alt',
                        'type' => 'text',
                        'title' => esc_html__('Payments Image Alt', 'louris'),
                        'required' => array('footer-payments','equals','1'),
                        'default' => ''
                    ),
                    array(
                        'id'=>'footer-payments-link',
                        'type' => 'text',
                        'title' => esc_html__('Payments Link URL', 'louris'),
                        'required' => array('footer-payments','equals','1'),
                        'default' => ''
                    )
                )
            );
            // Page Title Settings
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('Page Title', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
					array(
                        'id'=>'show_page_title',
                        'type' => 'switch',
                        'title' => esc_html__('Show Header Breadcrumb', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'page_title',
                        'type' => 'switch',
                        'title' => esc_html__('Show Page Title', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
						'required' => array('show_page_title','equals', true),
                    ),
					 array(
                        'id' => 'show_page_title_bg',
                        'type' => 'switch',
                        'title' => esc_html__('Show Background Breadcrumb', 'louris'),
                        'default' => false,
						'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                        'required' => array('show_page_title','equals', true),
                    ),
                    array(
                        'id'=>'page_title_bg',
                        'type' => 'media',
                        'url'=> true,
                        'readonly' => false,
                        'title' => esc_html__('Background', 'louris'),
                        'required' => array('show_page_title_bg','equals', true),
	                    'default' => array(
                            'url' => get_template_directory_uri() . '/assets/images/bg-breadcrumb.jpg'
                        )							
                    ),
					array(
						'id'=>'color_contet',
						'type' => 'button_set',
						'title' => esc_html__('Color content', 'louris'),
						'options' => array(
							'dark' => esc_html__('Dark', 'louris'),
							'light' => esc_html__('Light', 'louris'),
							),
						'default' => 'dark',
						'required' => array('show_page_title_bg','equals', true),
					),
                    array(
                        'id' => 'breadcrumb',
                        'type' => 'switch',
                        'title' => esc_html__('Show Breadcrumb', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                        'required' => array('show_page_title','equals', true),
                    ),
                )
            );
            // 404 Page Settings
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('404 Error', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
                    array(
                        'id'=>'title-error',
                        'type' => 'text',
                        'title' => esc_html__('Title Page 404', 'louris'),
                        'desc' => esc_html__('Input a block slug name', 'louris'),
                        'default' => '404'
                    ),
					array(
                        'id'=>'sub-title',
                        'type' => 'textarea',
                        'title' => esc_html__('Subtitle Page 404', 'louris'),
                        'desc' => esc_html__('Input a block slug name', 'louris'),
                        'default' => "Oops! That page can't be found."
                    ), 					
                    array(
                        'id'=>'sub-error',
                        'type' => 'textarea',
                        'title' => esc_html__('Content Page 404', 'louris'),
                        'desc' => esc_html__('Input a block slug name', 'louris'),
                        'default' => "We're really sorry but we can't seem to find the page you were looking for."
                    ),               
                    array(
                        'id'=>'btn-error',
                        'type' => 'text',
                        'title' => esc_html__('Button Page 404', 'louris'),
                        'desc' => esc_html__('Input a block slug name', 'louris'),
                        'default' => 'Back The Homepage'
                    )                      
                )
            );
            // Social Share Settings
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('Social Share', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
                    array(
                        'id'=>'social-share',
                        'type' => 'switch',
                        'title' => esc_html__('Show Social Links', 'louris'),
                        'desc' => esc_html__('Show social links in post and product, page, portfolio, etc.', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'share-fb',
                        'type' => 'switch',
                        'title' => esc_html__('Enable Facebook Share', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                        'required' => array('social-share','equals', true),
                    ),
                    array(
                        'id'=>'share-tw',
                        'type' => 'switch',
                        'title' => esc_html__('Enable Twitter Share', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                        'required' => array('social-share','equals', true),
                    ),
                    array(
                        'id'=>'share-linkedin',
                        'type' => 'switch',
                        'title' => esc_html__('Enable LinkedIn Share', 'louris'),
                        'default' => true,
						'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                        'required' => array('social-share','equals', true),
                    ),
                    array(
                        'id'=>'share-pinterest',
                        'type' => 'switch',
                        'title' => esc_html__('Enable Pinterest Share', 'louris'),
                        'default' => false,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                        'required' => array('social-share','equals', true),
                    ),
                )
            );
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('Socials Link', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
                    array(
                        'id'=>'socials_link',
                        'type' => 'switch',
                        'title' => esc_html__('Enable Socials link', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'target_social_link',
                        'type' => 'switch',
                        'title' => esc_html__('Enable Target Socials Link', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                        'required' => array('socials_link','equals', true),
                    ),
                    array(
                        'id'=>'link-tiktok',
                        'type' => 'text',
                        'title' => esc_html__('Enter Tiktok link', 'louris'),
						'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                    array(
                        'id'=>'link-fb',
                        'type' => 'text',
                        'title' => esc_html__('Enter Facebook link', 'louris'),
						'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
					array(
                        'id'=>'link-whatapp',
                        'type' => 'text',
                        'title' => esc_html__('Enter Whatapp link', 'louris'),
						'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                    array(
                        'id'=>'link-x',
                        'type' => 'text',
                        'title' => esc_html__('Enter X link', 'louris'),
						'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                    array(
                        'id'=>'link-linkedin',
                        'type' => 'text',
                        'title' => esc_html__('Enter LinkedIn link', 'louris'),
						'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                     array(
                        'id'=>'link-dribbble',
                        'type' => 'text',
                        'title' => esc_html__('Enter Dribbble link', 'louris'),
                        'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                      array(
                        'id'=>'link-behance',
                        'type' => 'text',
                        'title' => esc_html__('Enter Behance link', 'louris'),
                        'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                    array(
                        'id'=>'link-youtube',
                        'type' => 'text',
                        'title' => esc_html__('Enter Youtube link', 'louris'),
						'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                    array(
                        'id'=>'link-pinterest',
                        'type' => 'text',
                        'title' => esc_html__('Enter Pinterest link', 'louris'),
						'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                    array(
                        'id'=>'link-instagram',
                        'type' => 'text',
                        'title' => esc_html__('Enter Instagram link', 'louris'),
						'default' => '#',
                        'required' => array('socials_link','equals', true)
                    ),
                )
            );			
            //     The end -----------
            if ( class_exists( 'Woocommerce' ) ) :
                $this->sections[] = array(
                    'icon' => 'feather-shopping-bag',
                    'title' => esc_html__('Ecommerce', 'louris'),
                    'fields' => array(              
                    )
                );
                $this->sections[] = array(
                    'subsection' => true,
                    'title' => esc_html__('Product Archives', 'louris'),
					'class' => 'sub-content',
                    'fields' => array(
						array(
                            'id'=>'category_style',
                            'type' => 'button_set',
							'class' => 'button_layout_shop',
                            'title' => esc_html__('Layout Shop Page', 'louris'),
							'options' => array(
								'sidebar' => esc_html__('Sidebar', 'louris'),
								'filter_ontop' => esc_html__('Filter On Top', 'louris'),
								'filter_dropdown' => esc_html__('Filter Dropdown', 'louris'),
								'filter_sideout' => esc_html__('Filter Side Out', 'louris'),
								'filter_drawer' => esc_html__('Filter Drawer', 'louris'),
								'only_categories' => esc_html__('Shop Only Categories', 'louris'),
								),
                           'default' => 'sidebar',
                        ),
						array(
                            'id'=>'shop-layout',
                            'type' => 'button_set',
                            'title' => esc_html__('Shop Layout', 'louris'),
							'options' => array(
								'full' => esc_html__('Full', 'louris'),
								'boxed' => esc_html__('Boxed', 'louris'),
								),
                            'default' => 'boxed',
                        ),
						array(
                            'id'=>'shop_paging',
							'title' => esc_html__('Shop Paging', 'louris'),
                            'type' => 'button_set',
							'options' => array(
								'shop-pagination' => esc_html__('Pagination', 'louris'),
								'shop-infinity' => esc_html__('Infinity', 'louris'),
								'shop-loadmore' => esc_html__('Load More', 'louris'),
								),
                             'default' => 'shop-pagination',
                        ),
						array(
                            'id'=>'show-subcategories',
                            'type' => 'button_set',
                            'title' => esc_html__('Show Sub Categories', 'louris'),
							'class' => 'button_swith',
							'options' => array(
								'show' => esc_html__('on', 'louris'),
								'hide' => esc_html__('off', 'louris'),
								),
                            'default' => 'show',
                        ),
						array(
                            'id'=>'style-subcategories',
							'title' => esc_html__('Style Sub Categories', 'louris'),
							'type' => 'button_set',
							'options' => array(
								'shop_mini_categories' => esc_html__('Mini Categories', 'louris'),
								'icon_categories' => esc_html__('Icon Categories', 'louris'),
								'image_categories' => esc_html__('Image Categories', 'louris'),
								'image_categories2' => esc_html__('Image Categories 2', 'louris'),
                             ),
                            'default' => 'mini',
							'required' => array('show-subcategories','equals','show'),
                        ),
                        array(
                            'id'=>'show-swiper-settings',
                            'type' => 'button_set',
                            'title' => esc_html__('Show Swiper Settings', 'louris'),
							'class' => 'button_swith',
							'options' => array(
								'show' => esc_html__('on', 'louris'),
								'hide' => esc_html__('off', 'louris'),
								),
                            'default' => 'hide',
                            'required' => array('show-subcategories','equals','show'),
                        ),
                        array(
                            'id'=>'show-autoplay',
                            'type' => 'button_set',
                            'title' => esc_html__('Show Autoplay', 'louris'),
							'class' => 'button_swith',
							'options' => array(
								'show' => esc_html__('on', 'louris'),
								'hide' => esc_html__('off', 'louris'),
								),
                            'default' => 'hide',
                            'required' => array('show-swiper-settings','equals','show'),
                        ),
                        array(
                            'id'=>'show-loop',
                            'type' => 'button_set',
                            'title' => esc_html__('Show Loop', 'louris'),
							'class' => 'button_swith',
							'options' => array(
								'show' => esc_html__('on', 'louris'),
								'hide' => esc_html__('off', 'louris'),
								),
                            'default' => 'hide',
                            'required' => array('show-swiper-settings','equals','show'),
                        ),
						array(
                            'id' => 'sub_col_large',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Sub Categories column Desktop', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4',  
									'5' => '5',
                                    '6' => '6'                          
                                ),
                            'default' => '4',
							'required' => array('show-swiper-settings','equals','show'),
                            'sub_desc' => esc_html__( 'Select number of column on Desktop Screen', 'louris' ),
                        ),
                        array(
                            'id' => 'sub_col_medium',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Sub Categories column Medium Desktop', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4',  
									'5' => '5',
                                    '6' => '6'                          
                                ),
                            'default' => '3',
							'required' => array('show-swiper-settings','equals','show'),
                            'sub_desc' => esc_html__( 'Select number of column on Medium Desktop Screen', 'louris' ),
                        ),
                        array(
                            'id' => 'sub_col_sm',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Sub Categories column Ipad Screen', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4',  
									'5' => '5',
                                    '6' => '6'                          
                                ),
                            'default' => '3',
							'required' => array('show-swiper-settings','equals','show'),
                            'sub_desc' => esc_html__( 'Select number of column on Ipad Screen', 'louris' ),
                        ),
						 array(
                            'id' => 'sub_col_xs',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Sub Categories column Mobile Screen', 'louris'),
                            'options' => array(
                                    '1' => '1',
									'2' => '2',
                                    '3' => '3',
                                    '4' => '4',  
									'5' => '5'         
                                ),
                            'default' => '1',
							'required' => array('show-swiper-settings','equals','show'),
                            'sub_desc' => esc_html__( 'Select number of column on Mobile Screen', 'louris' ),
                        ),
                        array(
                            'id'=>'loading_effect',
                            'title' => esc_html__('Shop Loading Effect', 'louris'),
                            'type' => 'image_select',
                            'class' => 'img_option',
                            'options' => $louris_loading_effect,
                            'default' => 'loading-effect-1',
                        ),
						array(
                            'id'=>'layout_shop',
							'title' => esc_html__('Shop Hover Style', 'louris'),
                            'type' => 'image_select',
							'class' => 'img_option',
							'options' => $shop_hover,
                            'default' => '1',
                        ),						
                        array(
                            'id'=>'category-view-mode',
                            'type' => 'button_set',
							'class' => 'style_listgrid',
                            'title' => esc_html__('View Mode', 'louris'),
                            'options' => louris_ct_category_view_mode(),
                            'default' => 'grid',
                        ),
                        array(
                            'id' => 'product_col_large',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Product Listing column Desktop', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4'                        
                                ),
                            'default' => '4',
							'required' => array('category-view-mode','equals','grid'),
                            'sub_desc' => esc_html__( 'Select number of column on Desktop Screen', 'louris' ),
                        ),
                        array(
                            'id' => 'product_col_medium',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Product Listing column Medium Desktop', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4'                          
                                ),
                            'default' => '3',
							'required' => array('category-view-mode','equals','grid'),
                            'sub_desc' => esc_html__( 'Select number of column on Medium Desktop Screen', 'louris' ),
                        ),
                        array(
                            'id' => 'product_col_sm',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Product Listing column Ipad Screen', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4'                          
                                ),
                            'default' => '3',
							'required' => array('category-view-mode','equals','grid'),
                            'sub_desc' => esc_html__( 'Select number of column on Ipad Screen', 'louris' ),
                        ),
						array(
                            'id' => 'product_col_xs',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Product Listing column Mobile Screen', 'louris'),
                            'options' => array(
									'1' => '1',
                                    '2' => '2',
                                    '3' => '3'                        
                                ),
                            'default' => '2',
							'required' => array('category-view-mode','equals','grid'),
                            'sub_desc' => esc_html__( 'Select number of column on Mobile Screen', 'louris' ),
                        ),
                        array(
                            'id'=>'woo-show-rating',
                            'type' => 'switch',
                            'title' => esc_html__('Show Rating in Woocommerce Products Widget', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id' => 'product_count',
                            'type' => 'text',
                            'title' => esc_html__('Shop pages show at product', 'louris'),
                            'default' => '12',
                            'sub_desc' => esc_html__( 'Type Count Product Per Shop Page', 'louris' ),
                        ),						
                        array(
                            'id'=>'category-image-hover',
                            'type' => 'switch',
                            'title' => esc_html__('Enable Image Hover Effect', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-tooltip',
                            'type' => 'switch',
                            'title' => esc_html__('Show Tooltip', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-cart',
                            'type' => 'switch',
                            'title' => esc_html__('Show Add to cart', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-wishlist',
                            'type' => 'switch',
                            'title' => esc_html__('Show Wishlist', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-compare',
                            'type' => 'switch',
                            'title' => esc_html__('Show Compare', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),					
                        array(
                            'id'=>'product_quickview',
                            'type' => 'switch',
                            'title' => esc_html__('Show Quick View', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-quickview-label',
                            'type' => 'text',
                            'required' => array('product-quickview','equals',true),
                            'title' => esc_html__('"Quick View" Text', 'louris'),
                            'default' => ''
                        ),
						array(
                            'id'=>'product-countdown',
                            'type' => 'switch',
                            'title' => esc_html__('Show Product Countdown', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'show-category',
                            'type' => 'switch',
                            'title' => esc_html__('Show Categories', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
						array(
                            'id'=>'product-attribute',
                            'type' => 'switch',
                            'title' => esc_html__('Show Product Attribute', 'louris'),
                            'default' => false,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
						array(
                            'id'=>'checkout_page_style',
                            'title' => esc_html__('Checkout Page Style', 'louris'),
                            'type' => 'image_select',
							'class' => 'img_option',
                            'options' => array(
									"checkout-page-style-1" => array('alt' => esc_html__("Style 1", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/checkout_1.jpg'),
                                    "checkout-page-style-2" => array('alt' => esc_html__("Style 2", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/checkout_2.jpg'),                        
                                ),
                            'default' => 'checkout-page-style-1',
                        ),
                    )
                );
                $this->sections[] = array(
                    'subsection' => true,
                    'title' => esc_html__('Single Product', 'louris'),
					'class' => 'sub-content',
                    'fields' => array(
                        array(
                            'id'=>'product-count-view',
                            'type' => 'switch',
                            'title' => esc_html__('Show Count View Product', 'louris'),
                            'default' => false,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
						array(
							'id' => 'min-count-view',
							'type' => 'text',
							'title' => esc_html__('Min Count View', 'louris'),
							'required' => array('product-count-view','equals',true),
							'default' =>'30',
						),
						array(
							'id' => 'max-count-view',
							'type' => 'text',
							'title' => esc_html__('Max Count View', 'louris'),
							'required' => array('product-count-view','equals',true),
							'default' =>'40',
						),
						array(
							'id' => 'timeout-count-view',
							'type' => 'text',
							'title' => esc_html__('Time Out Count View', 'louris'),
							'required' => array('product-count-view','equals',true),
							'default' =>'10000',
						),
						array(
                            'id'=>'show-sticky-cart',
                            'type' => 'switch',
                            'title' => esc_html__('Show Sticky Cart Product', 'louris'),
                            'default' => false,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),						
						array(
                            'id'=>'show-countdown',
                            'type' => 'switch',
                            'title' => esc_html__('Show CountDown', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'show-ajax-load',
                            'type' => 'switch',
                            'title' => esc_html__('Show Add To Cart Ajax', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
						array(
                            'id'=>'show-quick-buy',
                            'type' => 'switch',
                            'title' => esc_html__('Show Button Buy Now', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-short-desc',
                            'type' => 'switch',
                            'title' => esc_html__('Show Short Description', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
						array(
							'id' => 'length-product-short-desc',
							'type' => 'text',
							'title' => esc_html__('Length Short Description Quickview', 'louris'),
							'required' => array('product-short-desc','equals',true),
							'default' =>'25',
						),					
                        array(
                            'id'=>'product-related',
                            'type' => 'switch',
                            'title' => esc_html__('Show Related Product', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'recent-view',
                            'type' => 'switch',
                            'title' => esc_html__('Show Recently Viewed Products', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),	
                        array(
                            'id'=>'product-upsell',
                            'type' => 'switch',
                            'title' => esc_html__('Show Upsell Products', 'louris'),
                            'default' => false,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-crosssells',
                            'type' => 'switch',
                            'title' => esc_html__('Show Crooss Sells Products', 'louris'),
                            'default' => false,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-count-settings',
                            'type' => 'text',
                            'title' => esc_html__('Product Count Settings', 'louris'),
                            'default' => '10',
                            'validate' => 'numeric',
                        ),
                        array(
                            'id'=>'show-swiper-settings-products',
                            'type' => 'button_set',
                            'title' => esc_html__('Show Swiper Settings', 'louris'),
                            'class' => 'button_swith',
                            'options' => array(
                                'show' => esc_html__('on', 'louris'),
                                'hide' => esc_html__('off', 'louris'),
                                ),
                            'default' => 'hide',
                        ),
                        array(
                            'id'=>'show-autoplay-products',
                            'type' => 'button_set',
                            'title' => esc_html__('Show Autoplay', 'louris'),
                            'class' => 'button_swith',
                            'options' => array(
                                'show' => esc_html__('on', 'louris'),
                                'hide' => esc_html__('off', 'louris'),
                                ),
                            'default' => 'hide',
                            'required' => array('show-swiper-settings-products','equals','show'),
                        ),
                        array(
                            'id'=>'show-loop-products',
                            'type' => 'button_set',
                            'title' => esc_html__('Show Loop', 'louris'),
                            'class' => 'button_swith',
                            'options' => array(
                                'show' => esc_html__('on', 'louris'),
                                'hide' => esc_html__('off', 'louris'),
                                ),
                            'default' => 'hide',
                            'required' => array('show-swiper-settings-products','equals','show'),
                        ),
                        array(
                            'id' => 'products_col_large',
                            'type' => 'button_set',
                            'class' => 'select_col',
                            'title' => esc_html__('Products column Desktop', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4',
                                    '5' => '5',                         
                                    '6' => '6'                          
                                ),
                            'default' => '4',
                            'required' => array('show-swiper-settings-products','equals','show'),
                            'sub_desc' => esc_html__( 'Select number of column on Desktop Screen', 'louris' ),
                        ),
                        array(
                            'id' => 'products_col_medium',
                            'type' => 'button_set',
                            'class' => 'select_col',
                            'title' => esc_html__('Products column Medium Desktop', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4',
                                    '5' => '5',                         
                                    '6' => '6'                     
                                ),
                            'default' => '4',
                            'required' => array('show-swiper-settings-products','equals','show'),
                            'sub_desc' => esc_html__( 'Select number of column on Medium Desktop Screen', 'louris' ),
                        ),   
                        array(
                            'id' => 'products_col_sm',
                            'type' => 'button_set',
                            'class' => 'select_col',
                            'title' => esc_html__('Products column Ipad Screen', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4',
                                    '5' => '5'                      
                                ),
                            'default' => '3',
                            'required' => array('show-swiper-settings-products','equals','show'),
                            'sub_desc' => esc_html__( 'Select number of column on Ipad Screen', 'louris' ),
                        ),
                        array(
                            'id' => 'products_col_xs',
                            'type' => 'button_set',
                            'class' => 'select_col',
                            'title' => esc_html__('Products column Mobile Screen', 'louris'),
                            'options' => array(
                                    '1' => '1',
                                    '2' => '2',
                                    '3' => '3',                        
                                ),
                            'default' => '2',
                            'required' => array('show-swiper-settings-products','equals','show'),
                            'sub_desc' => esc_html__( 'Select number of column on Mobile Screen', 'louris' ),
                            ),					
                        array(
                            'id'=>'product-hot',
                            'type' => 'switch',
                            'title' => esc_html__('Show "Hot" Label', 'louris'),
                            'desc' => esc_html__('Will be show in the featured product.', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-hot-label',
                            'type' => 'text',
                            'required' => array('product-hot','equals',true),
                            'title' => esc_html__('"Hot" Text', 'louris'),
                            'default' => 'Hot'
                        ),
                        array(
                            'id'=>'product-sale',
                            'type' => 'switch',
                            'title' => esc_html__('Show "Sale" Label', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
                        array(
                            'id'=>'product-sale-label',
                            'type' => 'text',
                            'required' => array('product-sale','equals',true),
                            'title' => esc_html__('"Sale" Text', 'louris'),
                            'default' => 'Off'
                        ),
                         array(
                            'id'=>'product-sale-percent',
                            'type' => 'switch',
                            'required' => array('product-sale','equals',true),
                            'title' => esc_html__('Show Sale Price Percentage', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),  
                        array(
                            'id'=>'product-share',
                            'type' => 'switch',
                            'title' => esc_html__('Show Social Share Links', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
						array(
                            'id'=>'prevnext-single',
                            'type' => 'switch',
                            'title' => esc_html__('Show Prev-Next', 'louris'),
                            'default' => false,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
						array(
                            'id'=>'size-guide',
                            'type' => 'switch',
                            'title' => esc_html__('Show Size Guide', 'louris'),
                            'default' => false,
							'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),
						array(
							'id' => 'img-size-guide',
							'type' => 'media',
							'title' => esc_html__('Image Size Guide', 'louris'),
							'url'=> true,
							'readonly' => false,
							'required' => array('size-guide','equals',true),
							'sub_desc' => '',
							'default' => array(
								'url' => get_template_directory_uri() . '/assets/images/1sizeguide-clothes.webp'
							)
						),
						array(
							'id'=>'description-style',
							'type' => 'button_set',
							'title' => esc_html__('Description Style', 'louris'),
							'options' => array(
										'accordion' => esc_html__('Accordion', 'louris'),
										'full-content' => esc_html__('Full Content', 'louris'),
										'tab' => esc_html__('Tab', 'louris'),
										'vertical' => esc_html__('Vertical', 'louris'),
										),
							'default' => 'tab',
						),
                    )
                );
                $this->sections[] = array(
                    'subsection' => true,
                    'title' => esc_html__('Image Product', 'louris'),
					'class' => 'sub-content',
                    'fields' => array(
						array(
                            'id'=>'layout-thumbs',
                            'type' => 'button_set',
                            'title' => esc_html__('Layouts Product', 'louris'),
                            'options' => array('scroll' => esc_html__('Scroll', 'louris'),
												'one_column' => esc_html__('One Column', 'louris'),
                                                'two_column' => esc_html__('Two Column', 'louris'),
												'slider' => esc_html__('Slider', 'louris'),
												'grid' => esc_html__('Grid', 'louris'),
                                                'grid_sticky' => esc_html__('Grid Sticky', 'louris'),
												'lagre_gallery' => esc_html__('Lagre Gallery', 'louris'),
                                                'clean' => esc_html__('Clean', 'louris'),
												'moderm' => esc_html__('Moderm', 'louris'),
												'full_width' => esc_html__('Full Width', 'louris'),
                                                'light' => esc_html__('Light', 'louris'),
											),	
                            'default' => 'scroll',
                        ),
                        array(
                            'id'=>'product-thumbs',
                            'type' => 'button_set',
                            'title' => esc_html__('Show Thumbnails', 'louris'),
							'class' => 'button_swith',
							'options' => array(
								'show' => esc_html__('on', 'louris'),
								'hide' => esc_html__('off', 'louris'),
								),
                            'default' => 'show',
                        ),
                        array(
                            'id'=>'position-thumbs',
                            'type' => 'button_set',
                            'title' => esc_html__('Position Thumbnails', 'louris'),
                            'options' => array('left' => esc_html__('Left', 'louris'),
												'right' => esc_html__('Right', 'louris'),
												'bottom' => esc_html__('Bottom', 'louris'),
												'outsite' => esc_html__('Outsite', 'louris')),
                            'default' => 'bottom',
							'required' => array('product-thumbs','equals','show'),
                        ),						
                        array(
                            'id' => 'product-thumbs-count',
                            'type' => 'button_set',
							'class' => 'select_col',
                            'title' => esc_html__('Thumbnails Count', 'louris'),
                            'options' => array(
                                    '2' => '2',
                                    '3' => '3',
                                    '4' => '4', 
									'5' => '5', 									
                                    '6' => '6'                          
                                ),
							'default' => '4',
							'required' => array(
                                array('product-thumbs', 'equals', 'show'), 
                                array('position-thumbs', 'equals', array('bottom', 'outsite'))
                            ),
                        ),
						array(
                            'id' => 'video-style',
                            'type' => 'button_set',
                            'title' => esc_html__('Video Style', 'louris'),
                            'options' => array(
                                    'popup' => 'Popup',
                                    'inner' => 'Inner',                          
                                ),
							'default' => 'inner',
                        ),
						 array(
                            'id'=>'zoom-image',
                            'type' => 'switch',
                            'title' => esc_html__('Zoom Image', 'louris'),
                            'default' => false,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
                        ),						
                        array(
                            'id'=>'zoom-type',
                            'type' => 'button_set',
                            'title' => esc_html__('Zoom Type', 'louris'),
                            'options' => array(
									'inner' => esc_html__('Inner', 'louris'),
									'window' => esc_html__('Window', 'louris'),
									'lens' => esc_html__('Lens', 'louris')
									),
                            'default' => 'inner',
							'required' => array('zoom-image','equals',true),
                        ),
                        array(
                            'id'=>'zoom-scroll',
                            'type' => 'switch',
                            'title' => esc_html__('Scroll Zoom', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
							'required' => array('zoom-image','equals',true),
                        ),
                        array(
                            'id'=>'zoom-border',
                            'type' => 'text',
                            'title' => esc_html__('Border Size', 'louris'),
                            'default' => '2',
							'required' => array('zoom-image','equals',true),
                        ),
                        array(
                            'id'=>'zoom-border-color',
                            'type' => 'color',
                            'title' => esc_html__('Border Color', 'louris'),
                            'default' => '#f9b61e',
							'required' => array('zoom-image','equals',true),
                        ),                      
                        array(
                            'id'=>'zoom-lens-size',
                            'type' => 'text',
                            'required' => array('zoom-type','equals',array('lens')),
                            'title' => esc_html__('Lens Size', 'louris'),
                            'default' => '200',
							'required' => array('zoom-image','equals',true),
                        ),
                        array(
                            'id'=>'zoom-lens-shape',
                            'type' => 'button_set',
                            'required' => array('zoom-type','equals',array('lens')),
                            'title' => esc_html__('Lens Shape', 'louris'),
                            'options' => array('round' => esc_html__('Round', 'louris'), 'square' => esc_html__('Square', 'louris')),
                            'default' => 'square',
							'required' => array('zoom-image','equals',true),
                        ),
                        array(
                            'id'=>'zoom-contain-lens',
                            'type' => 'switch',
                            'required' => array('zoom-type','equals',array('lens')),
                            'title' => esc_html__('Contain Lens Zoom', 'louris'),
                            'default' => true,
                            'on' => esc_html__('on', 'louris'),
                            'off' => esc_html__('off', 'louris'),
							'required' => array('zoom-image','equals',true),
                        ),
                        array(
                            'id'=>'zoom-lens-border',
                            'type' => 'text',
                            'required' => array('zoom-type','equals',array('lens')),
                            'title' => esc_html__('Lens Border', 'louris'),
                            'default' => true,
							'required' => array('zoom-image','equals',true),
                        ),
                    )
                );
            endif;
            // Blog Settings  -------------
            $this->sections[] = array(
                'icon' => 'feather-file-text',
                'title' => esc_html__('Blog', 'louris'),
                'fields' => array(              
                )
            );      
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('Blog & Post Archives', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
                    array(
                        'id'=>'post-format',
                        'type' => 'switch',
                        'title' => esc_html__('Show Post Format', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'hot-label',
                        'type' => 'text',
                        'title' => esc_html__('"HOT" Text', 'louris'),
                        'desc' => esc_html__('Hot post label', 'louris'),
                        'default' => ''
                    ),
                    array(
                        'id'=>'sidebar_blog',
                        'type' => 'image_select',
						'class' => 'img_option',
                        'title' => esc_html__('Page Layout', 'louris'),
                        'options' => $page_layouts,
                        'default' => 'left'
                    ),
                    array(
                        'id' => 'layout_blog',
                        'type' => 'button_set',
                        'title' => esc_html__('Layout Blog', 'louris'),
                        'options' => array(
                                'list'  =>  esc_html__( 'List', 'louris' ),
                                'grid' =>  esc_html__( 'Grid', 'louris' ),
                                'card' =>  esc_html__( 'Card', 'louris' ),
								'modern' =>  esc_html__( 'Modern', 'louris' ),
								'standar' =>  esc_html__( 'Standar', 'louris' )
                        ),
                        'default' => 'standar',
                        'sub_desc' => esc_html__( 'Select style layout blog', 'louris' ),
                    ),
                    array(
                        'id' => 'blog_col_large',
                        'type' => 'button_set',
						'class' => 'select_col',
                        'title' => esc_html__('Blog Listing column Desktop', 'louris'),
                        'required' => array('layout_blog','equals','grid'),
                        'options' => array(
                                '2' => '2',
                                '3' => '3',
                                '4' => '4',                         
                                '6' => '6'                          
                            ),
                        'default' => '4',
                        'sub_desc' => esc_html__( 'Select number of column on Desktop Screen', 'louris' ),
                    ),
                    array(
                        'id' => 'blog_col_medium',
                        'type' => 'button_set',
						'class' => 'select_col',
                        'title' => esc_html__('Blog Listing column Medium Desktop', 'louris'),
                        'required' => array('layout_blog','equals','grid'),
                        'options' => array(
                                '2' => '2',
                                '3' => '3',
                                '4' => '4',                         
                                '6' => '6'                          
                            ),
                        'default' => '3',
                        'sub_desc' => esc_html__( 'Select number of column on Medium Desktop Screen', 'louris' ),
                    ),   
                    array(
                        'id' => 'blog_col_sm',
                        'type' => 'button_set',
						'class' => 'select_col',
                        'title' => esc_html__('Blog Listing column Ipad Screen', 'louris'),
                        'required' => array('layout_blog','equals','grid'),
                        'options' => array(
                                '2' => '2',
                                '3' => '3',
                                '4' => '4',                         
                                '6' => '6'                          
                            ),
                        'default' => '3',
                        'sub_desc' => esc_html__( 'Select number of column on Ipad Screen', 'louris' ),
                    ),                 
                    array(
                        'id'=>'blog-excerpt',
                        'type' => 'switch',
                        'title' => esc_html__('Show Excerpt', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'list-blog-excerpt-length',
                        'type' => 'text',
                        'required' => array('blog-excerpt','equals',true),
                        'title' => esc_html__('List Excerpt Length', 'louris'),
                        'desc' => esc_html__('The number of words', 'louris'),
                        'default' => '50',
                    ),
                    array(
                        'id'=>'grid-blog-excerpt-length',
                        'type' => 'text',
                        'required' => array('blog-excerpt','equals',true),
                        'title' => esc_html__('Grid Excerpt Length', 'louris'),
                        'desc' => esc_html__('The number of words', 'louris'),
                        'default' => '12',
                    ),                  
                )
            );
            $this->sections[] = array(
                'subsection' => true,
                'title' => esc_html__('Single Post', 'louris'),
				'class' => 'sub-content',
                'fields' => array(
                    array(
                        'id'=>'post-single-layout',
                        'type' => 'button_set',
                        'title' => esc_html__('Page Layout', 'louris'),
                        'options' => array(
								'sidebar' =>  esc_html__( 'Sidebar', 'louris' ),
                                'one_column' =>  esc_html__( 'One Column', 'louris' ),
								'prallax_image' =>  esc_html__( 'Prallax Image', 'louris' ),
								'simple_title' =>  esc_html__( 'Simple Title', 'louris' ),
								'sticky_title' =>  esc_html__( 'Sticky Title', 'louris' )
                        ),
                        'default' => 'sidebar'
                    ),
                    array(
                        'id'=>'post-category',
                        'type' => 'switch',
                        'title' => esc_html__('Show Category', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'post-title',
                        'type' => 'switch',
                        'title' => esc_html__('Show Title', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'archives-author',
                        'type' => 'switch',
                        'title' => esc_html__('Show Author Info', 'louris'),
                        'default' => true,
                        'on' => esc_html__('on', 'louris'),
                        'off' => esc_html__('off', 'louris'),
                    ),
                    array(
                        'id'=>'show-post-related',
                        'type' => 'button_set',
                        'title' => esc_html__('Show Post Related', 'louris'),
                        'class' => 'button_swith',
                        'options' => array(
                            'show' => esc_html__('on', 'louris'),
                            'hide' => esc_html__('off', 'louris'),
                            ),
                        'default' => 'show',
                    ),
                    array(
                        'id'=>'related-limit',
                        'type' => 'text',
                        'title' => esc_html__('Related Limit', 'louris'),
                        'desc' => esc_html__('The Related Limit number', 'louris'),
                        'default' => '2',
                        'required' => array('show-post-related','equals','show'),
                    ),
                    array(
                        'id'=>'show-swiper-settings-post-related',
                        'type' => 'button_set',
                        'title' => esc_html__('Show Swiper Settings', 'louris'),
                        'class' => 'button_swith',
                        'options' => array(
                            'show' => esc_html__('on', 'louris'),
                            'hide' => esc_html__('off', 'louris'),
                            ),
                        'default' => 'hide',
                        'required' => array('show-post-related','equals','show'),
                    ),
                    array(
                        'id'=>'show-autoplay-post-related',
                        'type' => 'button_set',
                        'title' => esc_html__('Show Autoplay', 'louris'),
                        'class' => 'button_swith',
                        'options' => array(
                            'show' => esc_html__('on', 'louris'),
                            'hide' => esc_html__('off', 'louris'),
                            ),
                        'default' => 'hide',
                        'required' => array('show-swiper-settings-post-related','equals','show'),
                    ),
                    array(
                        'id'=>'show-loop-post-related',
                        'type' => 'button_set',
                        'title' => esc_html__('Show Loop', 'louris'),
                        'class' => 'button_swith',
                        'options' => array(
                            'show' => esc_html__('on', 'louris'),
                            'hide' => esc_html__('off', 'louris'),
                            ),
                        'default' => 'hide',
                        'required' => array('show-swiper-settings-post-related','equals','show'),
                    ),
                    array(
                        'id' => 'related_col_large',
                        'type' => 'button_set',
						'class' => 'select_col',
                        'title' => esc_html__('Related column Desktop', 'louris'),
                        'options' => array(
                                '2' => '2',
                                '3' => '3',
                                '4' => '4',
                                '5' => '5',                         
                                '6' => '6'                          
                            ),
                        'default' => '4',
                        'required' => array('show-swiper-settings-post-related','equals','show'),
                        'sub_desc' => esc_html__( 'Select number of column on Desktop Screen', 'louris' ),
                    ),
                    array(
                        'id' => 'related_col_medium',
                        'type' => 'button_set',
                        'class' => 'select_col',
                        'title' => esc_html__('Related column Medium Desktop', 'louris'),
                        'options' => array(
                                '2' => '2',
                                '3' => '3',
                                '4' => '4',
                                '5' => '5',                         
                                '6' => '6'                     
                            ),
                        'default' => '4',
                        'required' => array('show-swiper-settings-post-related','equals','show'),
                        'sub_desc' => esc_html__( 'Select number of column on Medium Desktop Screen', 'louris' ),
                    ),   
                    array(
                        'id' => 'related_col_sm',
                        'type' => 'button_set',
                        'class' => 'select_col',
                        'title' => esc_html__('Related column Ipad Screen', 'louris'),
                        'options' => array(
                                '2' => '2',
                                '3' => '3',
                                '4' => '4',
                                '5' => '5'                      
                            ),
                        'default' => '3',
                        'required' => array('show-swiper-settings-post-related','equals','show'),
                        'sub_desc' => esc_html__( 'Select number of column on Ipad Screen', 'louris' ),
                    ),
                    array(
                        'id' => 'related_col_xs',
                        'type' => 'button_set',
                        'class' => 'select_col',
                        'title' => esc_html__('Related column Mobile Screen', 'louris'),
                        'options' => array(
                                '1' => '1',
                                '2' => '2',
                                '3' => '3',                        
                            ),
                        'default' => '2',
                        'required' => array('show-swiper-settings-post-related','equals','show'),
                        'sub_desc' => esc_html__( 'Select number of column on Mobile Screen', 'louris' ),
                    )
				)
			);
            // Effect Settings
            $this->sections[] = array(
				'class' => 'sub-content',
                'subsection' => true,
                'title' => esc_html__('Blog Effect', 'louris'),
                'fields' => array(
                    array(
                        'id'=>'banners_effect',
                        'type' => 'image_select',
                        'full_width' => true,
                        'title' => esc_html__('Banner Effect', 'louris'),
                        'options' => $louris_banners_effect,
                        'default' => 'banners-effect-1'
                    )                   
                )
            );	
            $this->sections[] = array(
				'id' => 'wbc_importer_section',
				'class' => 'info_import',
				'title'  => esc_html__( 'Demo Importer', 'louris' ),
				'icon'   => 'feather-upload',
				'fields' => array(
					array(
						'desc'   => wp_kses( 'Increase your max execution time, try 600 I know its high but trust me.<br>
						Increase your PHP memory limit, try 512MB.<br>
						1. The import process will work best on a clean install. You can use a plugin such as WordPress Reset to clear your data for you.<br>
						2. Ensure all plugins are installed beforehand, e.g. WooCommerce - any plugins that you add content to.<br>
						3. Be patient and wait for the import process to complete. It can take up to 3-5 minutes.<br>
						4. Enjoy','social' ),
						'id'   => 'wbc_demo_importer',
						'type' => 'wbc_importer'
					)
				)
            );			
        }
        public function setHelpTabs() {
        }
        public function setArguments() {
            $theme = wp_get_theme(); // For use with some settings. Not necessary.
            $this->args = array(
                'opt_name'          => 'louris_settings',
                'display_name'      => $theme->get('Name') . ' ' . wp_kses('<br>Theme Options', 'social'),
                'display_version'   => esc_html__('Theme Version: ', 'louris') . louris_version,
                'menu_type'         => 'submenu',
                'allow_sub_menu'    => true,
                'menu_title'        => esc_html__('Theme Options', 'louris'),
                'page_title'        => esc_html__('Theme Options', 'louris'),
                'footer_credit'     => esc_html__('Theme Options', 'louris'),
                'google_api_key' => 'AIzaSyAX_2L_UzCDPEnAHTG7zhESRVpMPS4ssII',
                'disable_google_fonts_link' => true,
                'async_typography'  => false,
                'admin_bar'         => false,
                'admin_bar_icon'       => 'dashicons-admin-generic',
                'admin_bar_priority'   => 50,
                'global_variable'   => '',
                'dev_mode'          => false,
                'customizer'        => false,
                'compiler'          => false,
                'page_priority'     => null,
                'page_parent'       => 'themes.php',
                'page_permissions'  => 'manage_options',
                'menu_icon'         => '',
                'last_tab'          => '',
                'page_icon'         => 'icon-themes',
                'page_slug'         => 'louris_settings',
                'save_defaults'     => true,
                'default_show'      => false,
                'default_mark'      => '',
                'show_import_export' => true,
                'show_options_object' => false,
                'transient_time'    => 60 * MINUTE_IN_SECONDS,
                'output'            => true,
                'output_tag'        => true,
                'database'              => '',
                'system_info'           => false,
                'hints' => array(
                    'icon'          => 'icon-question-sign',
                    'icon_position' => 'right',
                    'icon_color'    => 'lightgray',
                    'icon_size'     => 'normal',
                    'tip_style'     => array(
                        'color'         => 'light',
                        'shadow'        => true,
                        'rounded'       => false,
                        'style'         => '',
                    ),
                    'tip_position'  => array(
                        'my' => 'top left',
                        'at' => 'bottom right',
                    ),
                    'tip_effect'    => array(
                        'show'          => array(
                            'effect'        => 'slide',
                            'duration'      => '500',
                            'event'         => 'mouseover',
                        ),
                        'hide'      => array(
                            'effect'    => 'slide',
                            'duration'  => '500',
                            'event'     => 'click mouseleave',
                        ),
                    ),
                ),
                'ajax_save'                 => true,
                'use_cdn'                   => true,
            );
            // Panel Intro text -> before the form
            if (!isset($this->args['global_variable']) || $this->args['global_variable'] !== false) {
                if (!empty($this->args['global_variable'])) {
                    $v = $this->args['global_variable'];
                } else {
                    $v = str_replace('-', '_', $this->args['opt_name']);
                }
            }
            $this->args['intro_text'] = sprintf('<p>'.wp_kses('Please regenerate again default css files in <strong>Skin > Compile Default CSS</strong> after <strong>update theme</strong>.', 'louris').'</p>', $v);
        }           
    }
	if ( !function_exists( 'wbc_extended_example' ) ) {
		function wbc_extended_example( $demo_active_import , $demo_directory_path ) {
			reset( $demo_active_import );
			$current_key = key( $demo_active_import );
			if ( isset( $demo_active_import[$current_key]['directory'] ) && !empty( $demo_active_import[$current_key]['directory'] )) {
				//Import Sliders
				if ( class_exists( 'RevSlider' ) ) {
					$wbc_sliders_array = array(
						'louris' => array('slider-1.zip','slider-2.zip','slider-3.zip','slider-4.zip','slider-5.zip','slider-6.zip')
					);
					$wbc_slider_import = $wbc_sliders_array[$demo_active_import[$current_key]['directory']];
					if( is_array( $wbc_slider_import ) ){
						foreach ($wbc_slider_import as $slider_zip) {
							if ( !empty($slider_zip) && file_exists( $demo_directory_path.'rev_slider/'.$slider_zip ) ) {
								$slider = new RevSlider();
								$slider->importSliderFromPost( true, true, $demo_directory_path.'rev_slider/'.$slider_zip );
							}
						}
					}else{
						if ( file_exists( $demo_directory_path.'rev_slider/'.$wbc_slider_import ) ) {
							$slider = new RevSlider();
							$slider->importSliderFromPost( true, true, $demo_directory_path.'rev_slider/'.$wbc_slider_import );
						}
					}
				}
                // Import Template Kit
				if ( class_exists( '\Elementor\Plugin' ) ) {
					$import_settings = [];
					$import_settings['referrer'] = "kit-library";
					$zip_path = $demo_directory_path."elementor-kit.zip";
					$import_export_module = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
					$import = $import_export_module->import_kit( $zip_path, $import_settings );
				}	
                // Replace URL
				if ( class_exists( '\Elementor\Utils' ) ) {
					\Elementor\Utils::replace_urls( url_demo, site_url() );
				}			
				// Setting Menus
				$primary = get_term_by( 'name', 'Main menu', 'nav_menu' );
				if ( isset( $primary->term_id ) ) {
					set_theme_mod( 'nav_menu_locations', array(
							'main_navigation' => $primary->term_id
						)
					);
				}
				// Import customizer
				$file_path = $demo_directory_path.'customizer-settings.dat';
				if (file_exists($file_path)) {
					$json_data = file_get_contents($file_path);
					$customizer_settings = unserialize($json_data);
					if ($customizer_settings) {
						foreach ($customizer_settings['mods'] as $key => $value) {
							if ($key === 'nav_menu_locations') {
								continue;
							}
							set_theme_mod($key, $value);
						}
					}
				}
				// Set HomePage
				$home_page = 'Home 1';
				$page = get_page_by_title( $home_page );
				if ( isset( $page->ID ) ) {
					update_option( 'page_on_front', $page->ID );
					update_option( 'show_on_front', 'page' );
				}					
			}
		}
		// Uncomment the below
		add_action( 'wbc_importer_after_content_import', 'wbc_extended_example', 10, 2 );
	}
    global $reduxLourisSettings;
    $reduxLourisSettings = new Redux_Framework_louris_settings();
}