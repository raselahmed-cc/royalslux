<?php
	function louris_get_config($option,$default='1'){
		$louris_settings = louris_global_settings();
		$query_string = louris_get_query_string();
		parse_str($query_string, $params);
		if(isset($params[$option]) && $params[$option]){
			return $params[$option];
		}else{
			$value = isset($louris_settings[$option]) ? $louris_settings[$option] : $default;
			return $value;
		}
	}
	function louris_get_query_string(){
		global $wp_rewrite;
		$request = remove_query_arg( 'paged' );
		$home_root = esc_url(home_url());
		$home_root = parse_url($home_root);
		$home_root = ( isset($home_root['path']) ) ? $home_root['path'] : '';
		$home_root = preg_quote( $home_root, '|' );
		$request = preg_replace('|^'. $home_root . '|i', '', $request);
		$request = preg_replace('|^/+|', '', $request);
		$request = preg_replace( "|$wp_rewrite->pagination_base/\d+/?$|", '', $request);
		$request = preg_replace( '|^' . preg_quote( $wp_rewrite->index, '|' ) . '|i', '', $request);
		$request = ltrim($request, '/');
		$qs_regex = '|\?.*?$|';
		preg_match( $qs_regex, $request, $qs_match );
		if ( !empty( $qs_match[0] ) ) {
			$query_string = $qs_match[0];
			$query_string = str_replace("?","",$query_string);
		} else {
			$query_string = '';
		}
		return 	$query_string;
	}
	function louris_global_settings(){
		global $louris_settings;
		return $louris_settings;
	}
	function louris_limit_verticalmenu(){
		global $louris_page_id;
		$vertical = new stdClass;
		$max_number_1530	= louris_get_config('max_number_1530',12);
		$vertical->max_number_1530 	= (get_post_meta( $louris_page_id, 'max_number_1530', true )) ? get_post_meta($louris_page_id, 'max_number_1530', true ) : $max_number_1530;
		
		$max_number_1200	= louris_get_config('max_number_1200',8);
		$vertical->max_number_1200  	= (get_post_meta( $louris_page_id, 'max_number_1200', true )) ? get_post_meta($louris_page_id, 'max_number_1200', true ) : $max_number_1200;
		
		$max_number_991		= louris_get_config('max_number_991',6);
		$vertical->max_number_991  	= (get_post_meta( $louris_page_id, 'max_number_991', true )) ? get_post_meta($louris_page_id, 'max_number_991', true ) : $max_number_991;
		
		return $vertical;
	}
	if ( ! function_exists( 'louris_popup_newsletter' ) ) {
		function louris_popup_newsletter() {
			$louris_settings = louris_global_settings();
			echo '<div id="newsletterpopup" class="bingo-modal newsletterpopup">';
			echo '<div class="newsletterpopup_overlay"></div>';
			echo '<div class="wp-newsletter">';
			echo '<div class="close-popup"><span class="close-wrap"><span class="close-line close-line1"></span><span class="close-line close-line2"></span></span></div>';
				if(isset($louris_settings['background_newsletter_img']['url']) && !empty($louris_settings['background_newsletter_img']['url'])){
					echo '<div class="image"> <img src='.esc_url($louris_settings['background_newsletter_img']['url']).' alt="'.esc_attr__( 'Image Newsletter','louris' ).'"></div>';
				}
				dynamic_sidebar('newsletter-popup-form');
			echo '</div>';
			echo '</div>';
		}
	}
	function louris_config_font(){
		$config_fonts = array();
		$text_fonts = array(
			'family_font_body',
			'family_font_custom',
			'h1-font',
			'h2-font',
			'h3-font',
			'h4-font',
			'h5-font',
			'h6-font',
			'class_font_custom'
		);
		foreach ($text_fonts as $text) {
			if(louris_get_config($text))
				$config_fonts[$text] = louris_get_config($text);
		}
		return $config_fonts;
	}
	function louris_get_class(){
		$class = new stdClass;
		$sidebar_left_expand 		= louris_get_config('sidebar_left_expand',3);
		$sidebar_left_expand_md 	= louris_get_config('sidebar_left_expand_md',3);
		$class->class_sidebar_left  = 'col-xl-'.$sidebar_left_expand.' col-lg-'.$sidebar_left_expand_md.' col-md-12 col-12';
		$sidebar_right_expand 		= louris_get_config('sidebar_right_expand',3);
		$sidebar_right_expand_md 	= louris_get_config('sidebar_right_expand_md',3);
		$class->class_sidebar_right  = 'col-xl-'.$sidebar_right_expand.' col-lg-'.$sidebar_right_expand_md.' col-md-12 col-12';
		$sidebar_blog = louris_blog_sidebar();
		if($sidebar_blog == 'left' && is_active_sidebar('sidebar-blog')){
			$blog_content_expand = 12- $sidebar_left_expand;
			$blog_content_expand_md = 12- $sidebar_left_expand_md;
		}elseif($sidebar_blog == 'right' && is_active_sidebar('sidebar-blog')){
			$blog_content_expand = 12- $sidebar_right_expand;
			$blog_content_expand_md = 12- $sidebar_right_expand_md;
		}else{
			$blog_content_expand = 12;
			$blog_content_expand_md = 12;
		}
		$class->class_blog_content  = 'col-xl-'.$blog_content_expand.' col-lg-'.$blog_content_expand_md.' col-md-12 col-12';		
		$post_single_layout = louris_post_sidebar();
		if($post_single_layout == 'sidebar' && is_active_sidebar('sidebar-blog')){
			$blog_single_expand = 12- $sidebar_left_expand;
			$blog_single_expand_md = 12- $sidebar_left_expand_md;
		}else{
			$blog_single_expand = 12;
			$blog_single_expand_md = 12;
		}
		$class->class_single_content  = 'col-xl-'.$blog_single_expand.' col-lg-'.$blog_single_expand_md.' col-md-12 col-12';		
		$category_style = louris_get_config('category_style','sidebar');
		if($category_style == 'sidebar' && is_active_sidebar('sidebar-product')){
			$product_content_expand = 12- $sidebar_left_expand;
			$product_content_expand_md = 12- $sidebar_left_expand_md;
		}else{
			$product_content_expand = 12;
			$product_content_expand_md = 12;
		}
		$class->class_product_content  = 'col-xl-'.$product_content_expand.' col-lg-'.$product_content_expand_md.' col-md-12 col-12';		
		$blog_col_large 	= 12/(louris_get_config('blog_col_large',3));
		$blog_col_medium = 12/(louris_get_config('blog_col_medium',3));
		$blog_col_sm 	= 12/(louris_get_config('blog_col_sm',3));
		$class->class_item_blog = 'col-xl-'.$blog_col_large.' col-lg-'.$blog_col_medium.' col-md-'.$blog_col_sm.' col-sm-12 col-12';
		return $class;
	}
	function louris_post_sidebar(){
		$post_single_layout = louris_get_config('post-single-layout','sidebar');
		return 	$post_single_layout;
	}
	function louris_blog_view(){
		$blog_view = louris_get_config('layout_blog','standar');
		return 	$blog_view;
	}
	function louris_blog_sidebar(){
		$sidebar 		= louris_get_config('sidebar_blog','left');
		return 	$sidebar;
	}	
	if ( !function_exists( 'louris_search_form' ) ) {	
		function louris_search_form( $form ) {
			$form = '<form method="get" id="searchform" class="search-from" action="' . esc_url(home_url( '/' )) . '" >
						<div class="container">
							<div class="form-content">
								<input type="text" value="' . esc_attr(get_search_query()) . '" name="s"  class="s" placeholder="' . esc_attr__( 'Search...', 'louris' ) . '" />
								<button id="searchsubmit" class="btn" type="submit">
									<i class="icon-search"></i>
									<span>' . esc_html__( 'Search', 'louris' ) . '</span>
								</button>
							</div>
						</div>
					</form>';
			return $form;
		}
	}
	add_filter( 'get_search_form', 'louris_search_form' );
	// Remove each style one by one
	add_filter( 'woocommerce_enqueue_styles', 'louris_jk_dequeue_styles' );
	function louris_jk_dequeue_styles( $enqueue_styles ) {
		unset( $enqueue_styles['woocommerce-general'] );	// Remove the gloss
		unset( $enqueue_styles['woocommerce-layout'] );		// Remove the layout
		unset( $enqueue_styles['woocommerce-smallscreen'] );	// Remove the smallscreen optimisation
		return $enqueue_styles;
	}
	// Or just remove them all in one line
	add_filter( 'woocommerce_enqueue_styles', '__return_false' );
	if ( !function_exists( 'louris_woocommerce_breadcrumb' ) ) {					
		function louris_woocommerce_breadcrumb( $args = array() ) {
			$args = wp_parse_args( $args, apply_filters( 'woocommerce_breadcrumb_defaults', array(
				'delimiter'   => '<span class="delimiter">/</span>',
				'wrap_before' => '<div class="breadcrumb" ' . ( is_single() ? 'itemprop="breadcrumb"' : '' ) . '>',
				'wrap_after'  => '</div>',
				'before'      => '',
				'after'       => '',
				'home'        => _x( 'Home', 'breadcrumb', 'louris' )
			) ) );
			$breadcrumbs = new WC_Breadcrumb();
			if ( $args['home'] ) {
				$breadcrumbs->add_crumb( $args['home'], apply_filters( 'woocommerce_breadcrumb_home_url', home_url() ) );
			}
			$args['breadcrumb'] = $breadcrumbs->generate();
			wc_get_template( 'global/breadcrumb.php', $args );
		}
	}
	add_filter('woocommerce_add_to_cart_fragments', 'louris_woocommerce_header_add_to_cart_fragment');
	function louris_woocommerce_header_add_to_cart_fragment( $fragments )
	{
	    global $woocommerce;
	    ob_start(); 
		get_template_part( '/inc/modules/header-builder/components/header/cart-icon/minicart-ajax' );
	    $fragments['.mini-cart'] = ob_get_clean();
	    return $fragments;
	}
	add_filter('woocommerce_add_to_cart_fragments', 'louris_woocommerce_header_add_to_cart_text_fragment');
	function louris_woocommerce_header_add_to_cart_text_fragment( $fragments )
	{
	    global $woocommerce;
	    ob_start(); 
		get_template_part( '/inc/modules/header-builder/components/header/cart-icon-text/minicart-text-ajax' );
	    $fragments['.mini-cart-text'] = ob_get_clean();
	    return $fragments;
	}
	function louris_display_view(){
		echo louris_grid_list();
    }
	if ( !function_exists( 'louris_grid_list' ) ) {
		function louris_grid_list(){
			$active_column_2 = $active_column_3 = $active_column_4 = $active_list = '';
			$product_col_large = louris_get_config('product_col_large',4);
			$category_view_mode = louris_category_view();
			$query_string = '?'.louris_get_query_string();
			$product_col_medium = 12 /(louris_get_config('product_col_medium',3));
			$product_col_sm 	= 12 /(louris_get_config('product_col_sm',1));
			$product_col_xs 	= 12 /(louris_get_config('product_col_xs',1));
			$class_item_product = 'col-lg-'.$product_col_medium.' col-md-'.$product_col_sm.' col-'.$product_col_xs;
			if($category_view_mode == 'grid'){
				$active_column_2 = ($product_col_large == 2 ) ? 'active' : '';
				$active_column_3 = ($product_col_large == 3 ) ? 'active' : '';
				$active_column_4 = ($product_col_large == 4 ) ? 'active' : '';			
			}else{
				$active_list = ($category_view_mode == 'list') ? 'active' : '';
			}
			$query_grid_string = add_query_arg( 'category-view-mode', 'grid', $query_string );
			$html = '<ul class="display hidden-sm hidden-xs">
					<li>
						<a class="view-list '.esc_html($active_list).'" href="'. add_query_arg('category-view-mode', 'list', $query_string).'"><div><span></span><span class="line"></span></div><div><span></span><span class="line"></span></div></a>
					</li>
					<li>
						<a data-col="col-xl-6 '.esc_attr($class_item_product).'" class="view-grid two '.esc_attr($active_column_2).'" href="'. add_query_arg('product_col_large', '2', $query_grid_string).'"><div><span></span><span></span></div><div><span></span><span></span></div></a>
					</li>
					<li>
						<a data-col="col-xl-4 '.esc_attr($class_item_product).'" class="view-grid three '.esc_attr($active_column_3).'" href="'. add_query_arg('product_col_large', '3', $query_grid_string).'"><div><span></span><span></span><span></span></div><div><span></span><span></span><span></span></div></a>
					</li>
					<li>
						<a data-col="col-xl-3 '.esc_attr($class_item_product).'" class="view-grid four '.esc_attr($active_column_4).'" href="'. add_query_arg('product_col_large', '4', $query_grid_string).'"><div><span></span><span></span><span></span><span></span></div><div><span></span><span></span><span></span><span></span></div></a>
					</li>
				</ul>';
			return $html;
		}
	}
	function louris_category_view(){
		$id_category =  is_tax() ? get_queried_object()->term_id : 0;
		$category_view = get_term_meta( $id_category, 'category_view', true );
		if( $category_view &&  $id_category != 0 ){
			$category_view_mode = $category_view;
		}else{
			$category_view_mode 		= louris_get_config('category-view-mode','grid');	
		}
		return 	$category_view_mode;
	}	
	if ( !function_exists( 'louris_main_menu' ) ) {
		function louris_main_menu($id,$name,$layout = "") {
			global $louris_settings, $post;
			$show_cart = $show_wishlist = false;
			if ( isset($louris_settings['show_cart']) ) {
			$show_cart            = $louris_settings['show_cart'];
			}
			if ( isset($louris_settings['show_wishlist']) ) {
			$show_wishlist            = $louris_settings['show_wishlist'];
			}
			$vertical_header_text = (isset($louris_settings['vertical_header_text']) && $louris_settings['vertical_header_text']) ? $louris_settings['vertical_header_text'] : '';
			$page_menu = $menu_output = $menu_full_output = $menu_with_search_output = $menu_float_output = $menu_vert_output = "";
			$main_menu_args = array(
				'echo'            => false,
				'theme_location' => $name,
				'walker' => new louris_mega_menu_walker,
			);
			$menu_output .= '<nav id="'.$id.'" class="std-menu clearfix">'. "\n";
			if(function_exists('wp_nav_menu')) {
				if (has_nav_menu('main_navigation')) {
					$menu_output .= wp_nav_menu( 
						array(
							'echo'            => false,
							'theme_location' => $name,
							'walker' => new louris_mega_menu_walker,
						)
					);
				}
				else {
					if(is_user_logged_in()){
						$menu_output .= '<div class="no-menu">'. esc_html__("Please assign a menu to the Main Menu in Appearance > Menus", 'louris').'</div>';
					}
				}
			}
			$menu_output .= '</nav>'. "\n";
			switch ($layout) {
				case 'full':
						$menu_full_output .= '<div class="container">'. "\n";
						$menu_full_output .= '<div class="row">'. "\n";
						$menu_full_output .= '<div class="menu-left">'. "\n";
						$menu_full_output .= $menu_output . "\n";
						$menu_full_output .= '</div>'. "\n";
						$menu_full_output .= '<div class="menu-right">'. "\n";
						$menu_full_output .= '</div>'. "\n";
						$menu_full_output .= '</div>'. "\n";
						$menu_full_output .= '</div>'. "\n";
						$menu_output = $menu_full_output;
					break;
				case 'float':
						$menu_float_output .= '<div class="float-menu">'. "\n";
						$menu_float_output .= $menu_output . "\n";
						$menu_float_output .= '</div>'. "\n";
						$menu_output = $menu_float_output;
					break;
				case 'float-2':
						$menu_float_output .= '<div class="float-menu container">'. "\n";
						$menu_float_output .= $menu_output . "\n";
						$menu_float_output .= '</div>'. "\n";
						$menu_output = $menu_float_output;
					break;				
				case 'vertical':
					$menu_vertical_output .= $menu_output . "\n";
					$menu_vertical_output .= '<div class="vertical-menu-bottom">'. "\n";
					if($vertical_header_text)
					$menu_vertical_output .= '<div class="copyright">'.do_shortcode(stripslashes($vertical_header_text)).'</div>'. "\n";
					$menu_vertical_output .= '</div>'. "\n";
					$menu_output = $menu_vertical_output;
					break;
			}	
			return $menu_output;
		}	
	}			
	add_action('admin_enqueue_scripts','louris_upload_scripts');	
	function louris_upload_scripts()
    {
        wp_enqueue_script('media-upload');
        wp_enqueue_script('thickbox');
        wp_enqueue_style('thickbox');
    }		
	function louris_body_classes( $classes ) {
		if (is_single() || is_page() && !is_front_page()) {
			$classes[] = basename(get_permalink());
		}			
		$type_banner 					= 	louris_get_config('banners_effect');
		$type_loading_effect 			= 	louris_get_config('loading_effect');
		$product_layout_thumb 			= 	louris_get_config('layout-thumbs');
		$header_overlay					= 	louris_get_config('header-overlay');
		$single_background 				= 	louris_get_config('single_background','');
		$show_page_title_bg 			= 	louris_get_config('show_page_title_bg',false);
		$bg_default 					= 	isset($louris_settings['page_title_bg']['url']) ? $louris_settings['page_title_bg']['url'] : "";
		$post_single_layout 			=   louris_post_sidebar();
		$classes[] 						= 	$type_banner;	
		$classes[] 						= 	$type_loading_effect;		
		$direction 						= 	louris_get_direction(); 
		if($direction && $direction == 'rtl'){
			$classes[] = 'rtl';
		}
		if( $header_overlay == 'show' && $show_page_title_bg == 'show' && ( is_shop() || is_product_category())){
			$classes[] = 'shop-header_overlay';
		}
		if(  function_exists('is_product') && is_single() && is_product()){
			$classes[] = $product_layout_thumb;
		}
		if(is_single() && is_singular( 'post' )){
			$classes[] = 'single-post-'.$post_single_layout;
		}
		if (is_front_page() || is_home() || is_page()) {
			$post_id = is_home() ? get_option('page_for_posts') : get_the_ID();
			foreach (['header_transparent' => 'header-transparent', 'header_transparent_text_light' => 'header-transparent-text-light'] as $meta_key => $class) {
				if ($post_id && get_post_meta($post_id, $meta_key, true) === 'yes') {
					$classes[] = $class;
				}
			}
		}
		return $classes;
	}
	add_filter( 'body_class', 'louris_body_classes' );
	function louris_post_classes( $classes ) {
		if ( ! post_password_required() && ! is_attachment() && has_post_thumbnail() ) {
			$classes[] = 'has-post-thumbnail';
		}
		return $classes;
	}
	add_filter( 'post_class', 'louris_post_classes' );
	if ( !function_exists( 'louris_get_excerpt' ) ) {
		function louris_get_excerpt($limit = 45, $more_link = true, $more_style_block = false) {
			$louris_settings = louris_global_settings();
			if (!$limit) {
				$limit = 45;
			}
			if (has_excerpt()) {
				$content = get_the_excerpt();
			} else {
				$content = get_the_content();
			}
			if($content)
			{
				$check_readmore = false;
				$content = louris_strip_tags( apply_filters( 'the_content', $content ) );
				$content = explode(' ', $content, $limit);
				if (count($content) >= $limit) {
					$check_readmore = true;
					array_pop($content);
					$content = implode(" ",$content).'... ';
				} else {
					$content = implode(" ",$content);
				}
				$content = '<p class="post-excerpt">'.wp_kses($content,'social').'</p>';
				if ($more_link && $check_readmore) {
					if ($more_style_block) {
						$content .= ' <a class="read-more read-more-block" href="'.esc_url( apply_filters( 'the_permalink', get_permalink() ) ).'">'.esc_html__('Read More', 'louris').'</a>';
					} else {
						$content .= ' <a class="read-more" href="'.esc_url( apply_filters( 'the_permalink', get_permalink() ) ).'">'.esc_html__('Read More', 'louris').'</a>';
					}
				}
			}
			return $content;
		}
	}
	function louris_strip_tags( $content ) {
		$content = str_replace( ']]>', ']]&gt;', $content );
		$content = preg_replace("/<script.*?\/script>/s", "", $content);
		$content = preg_replace("/<style.*?\/style>/s", "", $content);
		$content = strip_tags( $content );
		return $content;
	}
	if( !function_exists( 'louris_get_direction' ) ) :
	function louris_get_direction(){
		$direction = louris_get_config('direction','ltr');		
		if (isset($_COOKIE['louris_direction_cookie']))
			$direction = $_COOKIE['louris_direction_cookie'];
		if(isset($_GET['direction']) && $_GET['direction'])
			$direction = $_GET['direction'];
		return 	$direction;
	}
	endif;
	if ( !function_exists( 'louris_get_entry_content_asset' ) ) {	
		function louris_get_entry_content_asset( $post_id ){
			$post = get_post( $post_id );
			$content = apply_filters ("the_content", $post->post_content);
			$video = get_media_embedded_in_content( $content, array( 'video', 'object', 'embed', 'iframe' ) );
			if ( ! empty( $video ) ) {
				$html = '';
				foreach ( $video as $video_html ) {
					$html .=   '<div class="video-wrapper">';
						$html .= $video_html;
					$html .= '</div>';
				}
				return $html;
			}
		}
	}
	if ( !function_exists( 'louris_loading_overlay' ) ) {
		function louris_loading_overlay(){
			$louris_settings 		= louris_global_settings();
			$gif_loading 			= isset($louris_settings['gif_loading']['url']) && !empty($louris_settings['gif_loading']['url']);
			$gif_loading_width	 	= louris_get_config('gif_loading_width','');
			if(isset($louris_settings['show-loading-overlay']) && $louris_settings['show-loading-overlay'] ){ ?>
				<div class="loading-gif">
					<div id="loader-gif" <?php if($gif_loading){ ?> style="background:url('<?php echo esc_url($louris_settings['gif_loading']['url']); ?>') no-repeat;width:<?php echo esc_attr($gif_loading_width); ?>px;background-size: contain;background-position: center;"<?php } ?>>
					</div>
				</div>
			<?php }
		}
	}
	if ( ! function_exists( 'louris_header_logo' ) ) {
		function louris_header_logo() {
			$louris_page_id = is_home() ? get_option('page_for_posts') : get_the_ID();
			$custom_logo_url       = get_theme_mod('louris_header_logo', '');
			$custom_logo_sticky_url = get_theme_mod('louris_header_logo_sticky', '');
			$page_logo_url        = get_post_meta($louris_page_id, 'page_logo', true);
			$page_logo_sticky_url = get_post_meta($louris_page_id, 'page_logo_sticky', true);
			$default_logo = get_template_directory_uri() . '/assets/images/logo/logo.svg';
			$logo_url        = !empty($page_logo_url) ? $page_logo_url : (!empty($custom_logo_url) ? $custom_logo_url : $default_logo);
			$sticky_logo_url = !empty($page_logo_sticky_url) ? $page_logo_sticky_url : (!empty($custom_logo_sticky_url) ? $custom_logo_sticky_url : $logo_url);
			?>
			<div class="wpbingoLogo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="default-logo"/>
					<img src="<?php echo esc_url( $sticky_logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="sticky-logo"/>
				</a>
			</div>
			<?php
		}
	}
	function louris_dropdown_vertical_menu(){
		global $louris_page_id;
		$show_vertical_menu  = (get_post_meta( $louris_page_id, 'show_vertical_menu', true )) ? get_post_meta($louris_page_id, 'show_vertical_menu', true ) : 'accordion';
		return $show_vertical_menu;
	}	
	function louris_category_post(){
		global $post;
		$obj_category = new stdClass;
		$term_list = wp_get_post_terms($post->ID,'category',array('fields'=>'ids'));
		$cat_id = (int)$term_list[0];
		$category = get_term( $cat_id, 'category' );
		$obj_category->name = $category->name;
		$obj_category->cat_link = get_term_link ($cat_id, 'category');	
		return $obj_category;
	}
	if ( !function_exists( 'louris_copyright' ) ) {
		function louris_copyright(){
			$louris_settings = louris_global_settings();?>
			<div class="bwp-copyright">
				<div class="container">		
					<div class="row">
						<?php if(isset($louris_settings['footer-copyright']) && $louris_settings['footer-copyright']) : ?>		
							<div class="site-info col-sm-6 col-xs-12">
								<?php echo esc_html($louris_settings['footer-copyright']); ?>
							</div><!-- .site-info -->
						<?php else: ?>					
							<div class="site-info col-sm-6 col-xs-12">
								<?php echo esc_html__( 'Copyright 2025 ','louris'); ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__('louris', 'louris'); ?></a><?php echo esc_html__( '. All Rights Reserved.','louris'); ?>
							</div><!-- .site-info -->		
						<?php endif; ?>
						<?php if(isset($louris_settings['footer-payments']) && $louris_settings['footer-payments']) : ?>
							<div class="payment col-sm-6 col-xs-12">
								<a href="<?php echo isset($louris_settings['footer-payments-link']) ? esc_url($louris_settings['footer-payments-link']) : "#"; ?>">
									<img src="<?php echo isset($louris_settings['footer-payments-image']['url']) ? esc_url($louris_settings['footer-payments-image']['url']) : ""; ?>" alt="<?php echo isset($louris_settings['footer-payments-image-alt']) ? esc_attr($louris_settings['footer-payments-image-alt']) : ""; ?>" />
								</a>
							</div>		
						<?php endif; ?>	
					</div>
				</div>
			</div>	
			<?php	
		}
	}
	function louris_render_footer($footer_style){
		$elementor_instance = Elementor\Plugin::instance();
		return $elementor_instance->frontend->get_builder_content_for_display( $footer_style );
	}
	if( !is_admin() ){
		add_filter( 'language_attributes', 'louris_direction', 20 );
		function louris_direction( $doctype = 'html' ){
	   		$direction = louris_get_direction();
	   		if ( ( function_exists( 'is_rtl' ) && is_rtl() ) || $direction == 'rtl' ){
	    		$attribute[] = 'direction="rtl"';
				$attribute[] = 'dir="rtl"';
	    		$attribute[] = 'class="rtl"';
	   		}
	   		( $direction === 'rtl' ) ? $lang = 'ar' : $lang = get_bloginfo('language');
	   		if ( $lang ) {
	   			if ( get_option('html_type') == 'text/html' || $doctype == 'html' )
	    			$attribute[] = "lang=\"$lang\"";
	   			if ( get_option('html_type') != 'text/html' || $doctype == 'xhtml' )
	    			$attribute[] = "xml:lang=\"$lang\"";
	   		}
	   		$louris_output = implode(' ', $attribute);
	   		return $louris_output;
		}
	}	
	if ( !function_exists( 'louris_comment' ) ) {
		function louris_comment( $comment, $args, $depth ) {
			if ( 'div' == $args['style'] ) {
				$tag = 'div';
				$add_below = 'comment';
			} else {
				$tag = 'li';
				$add_below = 'div-comment';
			}
			?>
			<div class="media">
				<div class="media-left">
					<?php echo get_avatar( $comment, 70 ); ?>
				</div>
				<div class="media-body">
					<div class="comment-meta media-content commentmetadata">
						<div class="comment-author vcard">
						<?php printf( wp_kses_post( '<h2 class="media-heading">%s</h2>', 'louris' ), get_comment_author_link() ); ?>
						</div>
						<?php if ( '0' == $comment->comment_approved ) : ?>
						<em class="comment-awaiting-moderation"><?php echo esc_html__( 'Your comment is awaiting moderation.', 'louris' ); ?></em>
						<?php endif; ?>
						<div class="media-silver">
							<a href="<?php echo esc_url( htmlspecialchars( get_comment_link( $comment->comment_ID ) ) ); ?>" class="comment-date">
								<?php echo '<time datetime="' . get_comment_date( 'c' ) . '">' . get_comment_date() . ' ' . esc_attr__( 'at', 'louris'  ) . ' ' . get_comment_time() . '</time>'; ?>
							</a>
							<?php comment_reply_link( array_merge( $args, array( 'add_below' => $add_below, 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); ?>
						</div>
						<div id="div-comment-<?php comment_ID() ?>" class="comment-content">
							<div class="comment-text">
							<?php comment_text(); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php
		}
	}
	function louris_prefix_kses_allowed_html($allowed_tags, $context) {
		switch($context) {
			case 'social': 
			$allowed_tags = array(
				'a' => array(
					'class' => array(),
					'href'  => array(),
					'rel'   => array(),
					'title' => array(),
				),
				'abbr' => array(
					'title' => array(),
				),
				'b' => array(),
				'blockquote' => array(
					'cite'  => array(),
				),
				'cite' => array(
					'title' => array(),
				),
				'code' => array(),
				'br' => array(),
				'del' => array(
					'datetime' => array(),
					'title' => array(),
				),
				'dd' => array(),
				'div' => array(
					'class' => array(),
					'title' => array(),
					'style' => array(),
					'data-title' => array(),
					'data-min' => array(),
					'data-max' => array(),
					'data-timeout' => array(),
					'data-id_product' => array(),
				),
				'dl' => array(),
				'dt' => array(),
				'em' => array(),
				'h1' => array(),
				'h2' => array(),
				'h3' => array(),
				'h4' => array(),
				'h5' => array(),
				'h6' => array(),
				'i' => array(
					'class'  => array(),
				),
				'img' => array(
					'alt'    => array(),
					'class'  => array(),
					'height' => array(),
					'src'    => array(),
					'width'  => array(),
				),
				'li' => array(
					'class' => array(),
				),
				'ol' => array(
					'class' => array(),
				),
				'p' => array(
					'class' => array(),
					'role'  => array(),
				),
				'q' => array(
					'cite' => array(),
					'title' => array(),
				),
				'span' => array(
					'class' => array(),
					'title' => array(),
					'style' => array(),
				),
				'strike' => array(),
				'strong' => array(),
				'ul' => array(
					'class' => array(),
				),
				'button' => array(
					'class' => array(),
					'type' => array(),
					'data-id' => array(),
				),
				'input' => array(
					'class' => array(),
					'type' => array(),
					'name' => array(),
					'value' => array(),
					'size' => array(),
					'aria-required' => array(),
					'aria-invalid' => array(),
					'placeholder' => array(),
				),
				'textarea' => array(
					'name' => array(),
					'class' => array(),
					'cols' => array(),
					'rows' => array(),
					'aria-required' => array(),
					'aria-invalid' => array(),
					'placeholder' => array(),
				),
				'form' => array(
					'action' => array(),
					'method' => array(),
					'class' => array(),
					'novalidate' => array(),
					'data-status' => array(),
				),				
				'label' => array(),				
			);
			return $allowed_tags;
			default:
			return $allowed_tags;
		}
	}
	add_filter( 'wp_kses_allowed_html', 'louris_prefix_kses_allowed_html', 10, 2);
	if ( ! function_exists( 'wp_body_open' ) ) {
		function wp_body_open() {
			do_action( 'wp_body_open' );
		}
	}
	if ( !function_exists( 'louris_campbar' ) ) {
		function louris_campbar(){
			$show_campbar 			= get_theme_mod('header_show_campbar', false);
			$img_campbar 			= get_theme_mod('header_image_campbar', '');
			$color_campbar 			= get_theme_mod('color_background_campbar','#4D513C');
			$color_content_campbar 	= get_theme_mod('color_content_campbar','#ffffff');
			$content_campbar 		= get_theme_mod('content_campbar','Everything 70% Off Or More — Shop Now');
			$link_campbar 			= get_theme_mod('link_campbar','http://localhost/wordpress/louris/shop/');
			$content_marquee 		= get_theme_mod('marquee_campbar',false);
			$number_marquee 		= get_theme_mod('loop_marquee_campbar', 10);
		if($show_campbar) {
		?>
		<div class="header-campbar" style="<?php if($show_campbar){ ?>background-color:<?php echo esc_attr($color_campbar); ?>;<?php if($img_campbar){ ?>background-image:url('<?php echo esc_url($img_campbar); ?>');background-size: cover;background-repeat: no-repeat;<?php } ?><?php } ?>">
			<div class="content-campbar">
				<div class="content-text">
					<?php if( $content_marquee ){ ?>
						<div class="marquee_text_content">
							<ul>
								<?php for ($i = 1; $i <= $number_marquee; $i++) { ?>
									<li>
										<a style="<?php if($show_campbar){ ?>color:<?php echo esc_attr($color_content_campbar);?><?php } ?>" href="<?php echo esc_url($link_campbar); ?>">
											<?php echo wp_kses_post($content_campbar); ?>
										</a>
									</li>
								<?php } ?>
							</ul>
						</div>
					<?php }else{ ?>
						<a style="<?php if($show_campbar){ ?>color:<?php echo esc_attr($color_content_campbar);?><?php } ?>" href="<?php echo esc_url($link_campbar); ?>">
							<?php echo wp_kses_post($content_campbar); ?>
						</a>
					<?php } ?>
				</div>
				<div class="close-campbar"></div>
			</div>
		</div>
		<?php } }
	}
	if ( !function_exists( 'louris_login_form' ) ) {
		function louris_login_form() { 
			$louris_settings = louris_global_settings();
			if (isset($louris_settings['background_sign_in_img']['url']) && !empty($louris_settings['background_sign_in_img']['url'])) {
				echo '<link rel="preload" as="image" href="' . esc_url($louris_settings['background_sign_in_img']['url']) . '" />';
			}
			?>
	
			<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
	
			<div class="form-login-register">
				<div class="overlay_form-login-register"></div>
				<div class="box-form-login">
					<div class="close-login"></div>
	
					<?php if (isset($louris_settings['background_sign_in_img']['url']) && !empty($louris_settings['background_sign_in_img']['url'])): ?>
						<img src="<?php echo esc_url($louris_settings['background_sign_in_img']['url']); ?>" style="display: none;" alt="preload bg" loading="eager" />
	
						<div class="sign__in--img" style="background-image: url('<?php echo esc_url($louris_settings['background_sign_in_img']['url']); ?>');">
							<h2 class="title-sign"><?php echo esc_html__("Sign in", 'louris'); ?></h2>
							<h2 class="title-register hidden"><?php echo esc_html__("Sign up", 'louris'); ?></h2>
						</div>
					<?php endif; ?>
	
					<div class="box-content">
						<div class="form-login active">
							<form data-login-ajax method="post" class="login">
								<div class="sign__in--content">
									<p class="status"></p>
									<div class="content">
										<?php do_action( 'woocommerce_login_form_start' ); ?>
										<div class="username">
											<input type="text" required="required" class="input-text" name="username" id="username" data-username placeholder="<?php echo esc_attr__("Name*", 'louris'); ?>" />
										</div>
										<div class="password">
											<span class="password-input">
												<input class="woocommerce-Input woocommerce-Input--text input-text" required="required" type="password" name="password" id="password" data-password placeholder="<?php echo esc_attr__("Password*", 'louris'); ?>" />
											</span>
										</div>
										<div class="rememberme-lost">
											<div class="lost_password">
												<a href="<?php echo esc_url( wc_lostpassword_url() ); ?>"><?php echo esc_html__( 'Forgot password?', 'louris' ); ?></a>
											</div>
										</div>
										<div class="button-login">
											<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
											<input type="submit" class="button" name="login" value="<?php echo esc_attr__( 'Sign in', 'louris' ); ?>" /> 
										</div>
										<div class="button-next-reregister">
											<span><?php echo esc_html__("Don't have an account?", 'louris'); ?></span>
											<a href="#"><?php echo esc_html__( 'Sign up', 'louris' ); ?></a>
										</div>
									</div>
									<?php wp_nonce_field( 'ajax-login-nonce', 'security' ); ?>
								</div>
							</form>
						</div>
	
						<div class="form-register">
							<form method="post" class="register">
								<div class="sign__in--content">
									<div class="content">
										<?php do_action( 'woocommerce_register_form_start' ); ?>
										<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
											<div class="username">
												<input type="text" required="required" class="input-text" placeholder="<?php echo esc_attr__("Username", 'louris'); ?>" name="username" id="reg_username" value="<?php if ( ! empty( $_POST['username'] ) ) echo esc_attr( $_POST['username'] ); ?>" />
											</div>
										<?php endif; ?>
	
										<div class="email">
											<input type="email" required="required" class="input-text" placeholder="<?php echo esc_attr__("Email*", 'louris'); ?>" name="email" id="reg_email" value="<?php if ( ! empty( $_POST['email'] ) ) echo esc_attr( $_POST['email'] ); ?>" />
										</div>
	
										<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
											<div class="password">
												<span class="password-input">
													<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" placeholder="<?php echo esc_attr__("Password*", 'louris'); ?>" name="password" id="reg_password" required />
												</span>
											</div>
										<?php endif; ?>
	
										<!-- Spam Trap -->
										<div style="<?php echo ( ( is_rtl() ) ? 'right' : 'left' ); ?>: -999em; position: absolute;">
											<label for="trap"><?php echo esc_html__( 'Anti-spam', 'louris' ); ?></label>
											<input type="text" name="email_2" id="trap" tabindex="-1" />
										</div>
	
										<?php do_action( 'woocommerce_register_form' ); ?>
										<?php do_action( 'register_form' ); ?>
	
										<div class="button-register">
											<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
											<input type="submit" class="button" name="register" value="<?php echo esc_attr__( 'Sign up', 'louris' ); ?>" />
										</div>
	
										<?php do_action( 'woocommerce_register_form_end' ); ?>
	
										<div class="button-next-login">
											<span><?php echo esc_html__("Already has an account?", 'louris'); ?></span>
											<a href=""><?php echo esc_html__("Sign in", 'louris'); ?></a>
										</div>
									</div>
								</div>
							</form>
						</div>
	
					</div>
				</div>
			</div>
		<?php }
	}
	
	function louris_config_header(){
		global $louris_page_id;
		$header = new stdClass;
		$louris_settings = louris_global_settings();
		$direction = louris_get_direction(); 
		$louris_page_id = get_the_ID();		
		$header_style = louris_get_config('header_style', '');
		$header->header_style  = (get_post_meta( $louris_page_id, 'page_header_style', true )) ? get_post_meta($louris_page_id, 'page_header_style', true ) : $header_style ;
		$header->show_minicart = (isset($louris_settings['show-minicart']) && $louris_settings['show-minicart']) ? ($louris_settings['show-minicart']) : false;
		$header->show_searchform = (isset($louris_settings['show-searchform']) && $louris_settings['show-searchform']) ? ($louris_settings['show-searchform']) : false;
		$header->background_page = get_post_meta( get_the_ID(), 'page_background', true );
		$header->checkout_page_style="";
		if( function_exists('is_checkout') && is_checkout() ){
			$header->checkout_page_style = louris_get_config('checkout_page_style','checkout-page-style-1');
		}
		return $header;
	}
	function louris_add_submenu_icons( $item_output, $item, $depth, $args ) {
		
		if ( empty( $args->theme_location ) || ( 'main_navigation' !== $args->theme_location && 'mobile' !== $args->theme_location && 'secondary'  !== $args->theme_location && 'top-bar-mobile' !== $args->theme_location ) ) {
			return $item_output;
		}

		if ( ! empty( $item->classes ) && in_array( 'menu-item-has-children', $item->classes ) ) {
			return $item_output . '<span tabindex=0 class="dropdown-symbol"><i class="feather-chevron-down"></i></span>';
		}

		return $item_output;
	}
	add_filter( 'walker_nav_menu_start_el', 'louris_add_submenu_icons', 10, 4 );
	function louris_get_svg_icon( $icon, $do_echo = false, $wpkses = true ) {
		$svg_code = $wpkses ? wp_kses(
			Louris_SVG_Icons::get_svg_icon( $icon ),
			array(
				'svg'     => array(
					'class'       => true,
					'xmlns'       => true,
					'width'       => true,
					'height'      => true,
					'viewbox'     => true,
					'aria-hidden' => true,
					'role'        => true,
					'focusable'   => true,
					'fill'      => true,
				),
				'path'    => array(
					'fill'      => true,
					'fill-rule' => true,
					'd'         => true,
					'transform' => true,
					'stroke'    => true,
					'stroke-width' => true,
					'stroke-linejoin' => true,
				),
				'polygon' => array(
					'fill'      => true,
					'fill-rule' => true,
					'points'    => true,
					'transform' => true,
					'focusable' => true,
				),
				'rect'    => array(
					'x'      => true,
					'y'      => true,
					'width'  => true,
					'height' => true,
					'transform' => true,
				),              
			)
		) : Louris_SVG_Icons::get_svg_icon( $icon );
	
		$svg_code = apply_filters( 'louris_get_svg_icon_output', $svg_code, $icon );
	
		if ( $do_echo !== false ) {
			echo apply_filters( 'boosin_get_svg_icon_output', $svg_code, $icon ); //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			return $svg_code;
		}
	}

	/**
	 * Swiper Navigation
	 */
	if (!function_exists('get_swiper_navigation')) {
		function get_swiper_navigation() {
			ob_start();
			?>
			<div class="bwp-slider-arrow bwp-swiper-button-prev" aria-label="Previous">
				<?php echo louris_get_svg_icon('icon-arrow-left', true); ?>
			</div>
			<div class="bwp-slider-arrow bwp-swiper-button-next" aria-label="Next">
				<?php echo louris_get_svg_icon('icon-arrow-right', true); ?>
			</div>
			<?php
			return ob_get_clean();
		}
	}
	
	if (!function_exists('get_swiper_pagination')) {
		function get_swiper_pagination() {
			return '<div class="swiper-pagination" aria-label="Pagination"></div>';
		}
	}
	
	/**
	 * Header layouts
	 */
	function louris_header_layouts() {
		$choices = array(           
			'header_layout_1' => array(
				'label' => esc_html__( 'Layout 1', 'louris' ),
				'url'   => '%s/assets/images/headers/heaader_layout_1.jpg',
			),
			'header_layout_2' => array(
				'label' => esc_html__( 'Layout 2', 'louris' ),
				'url'   => '%s/assets/images/headers/heaader_layout_2.jpg',
			),
			'header_layout_3' => array(
				'label' => esc_html__( 'Layout 3', 'louris' ),
				'url'   => '%s/assets/images/headers/heaader_layout_3.jpg',
			),
			'header_layout_4' => array(
				'label' => esc_html__( 'Layout 4', 'louris' ),
				'url'   => '%s/assets/images/headers/heaader_layout_4.jpg',
			),
			'header_layout_5' => array(
				'label' => esc_html__( 'Layout 5', 'louris' ),
				'url'   => '%s/assets/images/headers/heaader_layout_5.jpg',
			)
		);
		return apply_filters( 'louris_header_layout_choices', $choices );
	}
?>