<?php
	if ( ! function_exists( 'louris_setup' ) ) :
		function louris_setup() {
			load_theme_textdomain( 'louris', get_template_directory() . '/languages' );
			// Add RSS feed links to <head> for posts and comments.
			add_theme_support( 'automatic-feed-links' );
			// Enable support for Post Thumbnails, and declare two sizes.
			add_theme_support( 'post-thumbnails' );
			set_post_thumbnail_size( 720, 484, true );
			add_image_size( 'louris-full-width', 1440, 1000, true );
			add_image_size( 'louris-blog-sidebar', 500, 500, true );
			add_image_size( 'louris-blog-layout-1', 900, 1000, true );
			add_theme_support( 'title-tag' );
			/*
				* Switch default core markup for search form, comment form, and comments
				* to output valid HTML5.
				*/
			add_theme_support( 'html5', array(
				'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
			) );
			/*
				* Enable support for Post Formats.
				* See http://codex.wordpress.org/Post_Formats
				*/
			add_theme_support( 'post-formats', array(
				'aside', 'image', 'video', 'quote', 'link', 'gallery', 'status', 'audio', 'chat'
			) );
			// This theme allows users to set a custom background.
			add_theme_support( 'custom-background', apply_filters( 'louris_custom_background_args', array(
				'default-color' => 'f5f5f5',
			) ) );
			// Custom image header
			$louris_image_headers = array(
				'default-image' => get_template_directory_uri().'/assets/images/logo/logo.svg',
				'uploads'       => true
			);
			add_theme_support( 'custom-header', $louris_image_headers );
			// Tell the TinyMCE editor to use a custom stylesheet
			add_editor_style( 'css/editor-style.css' );
			// This theme uses its own gallery styles.
			add_filter( 'use_default_gallery_style', '__return_false' );
			add_theme_support( 'woocommerce' );
		}
		add_action( 'after_setup_theme', 'louris_setup' );
	endif;
	function louris_pingback_header() {
		if ( is_singular() && pings_open() ) {
			echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
		}
	}
	add_action( 'wp_head', 'louris_pingback_header' );
	function louris_widgets_init() {
		register_sidebar( array(
			'name'          => esc_html__( 'Sidebar Blog', 'louris' ),
			'id'            => 'sidebar-blog',
			'description'   => esc_html__( 'Add widgets here to appear in your sidebar blog.', 'louris' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );			
		register_sidebar( array(
			'name'          => esc_html__( 'Sidebar Shop', 'louris' ),
			'id'            => 'sidebar-product',
			'description'   => esc_html__( 'Add widgets here to appear in your sidebar shop.', 'louris' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
		register_sidebar( array(
			'name'          => esc_html__( 'Sidebar Vendor', 'louris' ),
			'id'            => 'sidebar-vendor',
			'description'   => esc_html__( 'Add widgets here to appear in your sidebar vendor.', 'louris' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );			
		register_sidebar( array(
			'name'          => esc_html__( 'Newsletter Popup', 'louris' ),
			'id'            => 'newsletter-popup-form',
			'description'   => esc_html__( 'Add widgets here to appear in your newsletter popup.', 'louris' ),
			'before_widget' => '<aside id="%1$s" class="widget clearfix %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
		register_sidebar( array(
			'name'          => esc_html__( 'Filter Product', 'louris' ),
			'id'            => 'filter-product',
			'description'   => esc_html__( 'Add widgets here to appear in your Filter Product.', 'louris' ),
			'before_widget' => '<aside id="%1$s" class="widget clearfix %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
	add_action( 'widgets_init', 'louris_widgets_init' );
	function louris_scripts_styles() {
		wp_enqueue_style('louris-wp-fonts-jost', 'https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap', array(), null);
	}
	add_action( 'wp_enqueue_scripts', 'louris_scripts_styles' );
	function louris_add_scripts() {
		// Load our main stylesheet.
		wp_enqueue_style( 'louris-style', get_stylesheet_uri() );
		// Load the Internet Explorer specific stylesheet.
		wp_enqueue_style( 'louris-ie', get_template_directory_uri() . '/css/ie.css', array( 'louris-style' ), '20131205' );
		wp_style_add_data( 'louris-ie', 'conditional', 'lt IE 9' );
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
		// Load file min.js
		wp_enqueue_script( 'popper',get_template_directory_uri().'/assets/js/min/popper.min.js', array('jquery'), null, true);
		wp_enqueue_script( 'bootstrap',get_template_directory_uri().'/assets/js/min/bootstrap.min.js', array('jquery'), null, true);
		wp_enqueue_script( 'jquery-mmenu-all',get_template_directory_uri().'/assets/js/min/jquery.mmenu.all.min.js', array('jquery'), null, true);
		wp_enqueue_script( 'instafeed',get_template_directory_uri().'/assets/js/min/instafeed.min.js', array('jquery'), null, true);
		wp_enqueue_script( 'jquery-countdown',get_template_directory_uri().'/assets/js/min/jquery.countdown.min.js', array('jquery'), null, true);
		wp_enqueue_script( 'sly',get_template_directory_uri().'/assets/js/min/sly.min.js', array('jquery'), null, true);
		wp_enqueue_script( 'lazysizes',get_template_directory_uri().'/assets/js/min/lazysizes.min.js', array('jquery'), null, true);
		wp_enqueue_script( 'marquee',get_template_directory_uri().'/assets/js/min/marquee.min.js', array('jquery'), null, true);
		wp_enqueue_script( 'widget-scripts',get_template_directory_uri().'/assets/js/min/widget-scripts.min.js', array('jquery'), null, true);

		// Load file js
		wp_enqueue_script( 'jquery-elevatezoom', get_template_directory_uri() . '/assets/js/jquery.elevatezoom.js' , array('jquery'), null, true );
		wp_enqueue_script( 'jquery-circlestime', get_template_directory_uri().'/assets/js/jquery.circlestime.js', array('jquery'), null, true);
		wp_enqueue_script( '360imagerotate', get_template_directory_uri().'/assets/js/360imagerotate.js', array('jquery'), null, true);
		wp_enqueue_script( 'modernizr',get_template_directory_uri().'/assets/js/modernizr.js', array('jquery'), null, true);
		wp_enqueue_script('frontend-carousel', get_template_directory_uri() . '/assets/js/frontend-carousel.js', array('jquery'), null, true);	

		if ( did_action('elementor/loaded') ) {
			if ( wp_script_is('swiper', 'registered') ) {
				wp_enqueue_script('swiper');
			} else {
				wp_enqueue_script('elementor-swiper');
			}
			wp_enqueue_style('e-swiper');
		} else {
			wp_enqueue_script('swiper', get_template_directory_uri() . '/assets/vendors/swiper/swiper-bundle.min.js', array(), null, true);
			wp_enqueue_style('swiper-style', get_template_directory_uri() . '/assets/vendors/swiper/swiper-bundle.min.css', array(), null);
		}
		if (!is_admin()) {
			wp_enqueue_script('louris-script', get_template_directory_uri() . '/assets/js/functions.js', array('jquery'), null, true);
		}		
		$direction = louris_get_direction();
		if( is_rtl() || $direction == "rtl"){
			wp_enqueue_style( 'bootstrap-rtl',get_template_directory_uri().'/css/bootstrap-rtl.css' );
		}else{
			wp_enqueue_style( 'bootstrap', get_template_directory_uri().'/css/bootstrap.css' );
		}
		wp_enqueue_style('circlestime', get_template_directory_uri().'/css/jquery.circlestime.css', array(), null);
		wp_enqueue_style( 'mmenu-all', get_template_directory_uri().'/css/jquery.mmenu.all.css' );
		wp_enqueue_style( 'font-awesome',get_template_directory_uri().'/css/font-awesome.css' );
		wp_enqueue_style( 'elegant',get_template_directory_uri().'/css/elegant.css' );
		wp_enqueue_style( 'wpbingo',get_template_directory_uri().'/css/wpbingo.css' );
		wp_enqueue_style( 'icomoon',get_template_directory_uri().'/css/icomoon.css' );
		wp_enqueue_style( 'feather',get_template_directory_uri().'/css/feather.css' );
		if (!is_admin()) {
			wp_enqueue_style( 'louris-style-template', get_template_directory_uri().'/css/template.css');
		}
		add_filter( 'woocommerce_enqueue_styles', '__return_false' );	

		//Countdown
		wp_enqueue_script('jquery-plugin',get_template_directory_uri().'/assets/vendors/jquery.countdown/jquery.plugin.min.js',array('jquery'), null, true);
		wp_enqueue_script('jquery-countdown2',get_template_directory_uri().'/assets/vendors/jquery.countdown/jquery.countdown.min.js',array('jquery'), null, true);

		preg_match( '/^(.*)_/', get_locale(), $current_locale );
		$locale_prefix = isset( $current_locale[ 1 ] ) && $current_locale[ 1 ] !='en' ? $current_locale[ 1 ] : '';

		if ( $locale_prefix != '' ) {
			$locale_path = '/assets/vendors/jquery.countdown/localization/jquery.countdown-' . $locale_prefix . '.js';

			if ( file_exists( get_template_directory_uri().$locale_path ) ) {
				wp_register_script(
					'jquery-countdown-' . $locale_prefix,
					get_template_directory_uri().$locale_path,
					[ 'jquery-countdown2' ],
					'2.1.0',
					true
				);
			}
		}
	}
	add_action( 'wp_enqueue_scripts', 'louris_add_scripts' );
	function louris_admin_style() {
		wp_enqueue_style('louris-admin-styles', get_template_directory_uri().'/inc/admin/css/options.css');
	}
	add_action('admin_enqueue_scripts', 'louris_admin_style');	
	add_action('wp_enqueue_scripts', function () {
		    if (is_admin() || \Elementor\Plugin::$instance->preview->is_preview_mode()) {
		        wp_enqueue_script('jquery-ui-draggable');
		    }
		});
?>