<?php
add_action( 'init', 'louris_button_product' );
add_action( 'woocommerce_before_single_product', 'louris_woocommerce_single_product_summary' );
remove_action( 'woocommerce_shop_loop_subcategory_title', 'woocommerce_template_loop_category_title', 10 );
add_action( 'woocommerce_after_subcategory', 'louris_woocommerce_template_loop_category_title', 10 );
add_action( 'woocommerce_after_subcategory_only', 'louris_woocommerce_template_loop_only_category_title', 10 );
remove_action( 'woocommerce_before_subcategory_title', 'woocommerce_subcategory_thumbnail', 10 );
add_action( 'woocommerce_before_subcategory_title', 'louris_woocommerce_subcategory_thumbnail', 10 );
add_filter( 'louris_custom_category', 'louris_woocommerce_maybe_show_product_subcategories' );
add_filter( 'woocommerce_add_to_cart_redirect','louris_quick_buy_redirect');
remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display');
add_action( 'woocommerce_after_cart', 'woocommerce_cross_sell_display');
add_filter('woocommerce_placeholder_img_src', 'louris_woocommerce_placeholder_img_src');
add_filter( 'woosw_button_position_single', '__return_false' );
add_filter( 'woosw_button_position_archive', '__return_false' );
add_filter( 'woosc_button_position_single', '__return_false' );
add_filter( 'woosc_button_position_archive', '__return_false' );
function louris_quick_buy_redirect( $url_redirect ) {
	if ( ! isset( $_REQUEST['quick_buy'] ) || $_REQUEST['quick_buy'] == false ) {
		return $url_redirect;
	}
	return wc_get_checkout_url();
}
function louris_woocommerce_placeholder_img_src( $src ){
	$src = get_template_directory_uri().'/assets/images/placeholder.jpg';
	return $src;
}
function louris_button_product(){
	$louris_settings = louris_global_settings();
	//Button List Product
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
	//Category
		add_action('woocommerce_before_shop_loop_item', 'louris_woocommerce_template_loop_category', 15 );
	//Sale Flash
		add_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
	//Cart
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart');
		remove_action('woocommerce_after_shop_loop_item', 'louris_woocommerce_template_loop_add_to_cart', 15 );
	//Quickview
		add_action('woocommerce_after_shop_loop_item', 'louris_quickview', 18 );	
	//Whishlist
		add_action('woocommerce_after_shop_loop_item', 'louris_add_loop_wishlist_link', 20 );
	//Compare
		add_action('woocommerce_after_shop_loop_item', 'louris_add_loop_compare_link', 25 );
	/* Remove sold by in product loops */
	if(class_exists("WCV_Vendors")){
		remove_action( 'woocommerce_after_shop_loop_item', array('WCV_Vendor_Shop', 'template_loop_sold_by'), 9);
		add_action('woocommerce_after_shop_loop_item_title', array('WCV_Vendor_Shop', 'template_loop_sold_by'), 5 );
	}
	//Attribute
	if( function_exists("bwp_display_woocommerce_attribute")){
		add_action('woocommerce_after_shop_loop_item_title', 'bwp_display_woocommerce_attribute', 20 );
	}

	add_action('woocommerce_before_shop_loop_item_title', 'louris_add_countdownt_item', 15 );
	/* Remove result count in product shop */
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );

	
}
function louris_woocommerce_single_product_summary(){
	global $product;
	$product_short_desc = louris_get_config('product-short-desc',true);
	if(get_theme_mod('single_scroll_order', '')){
		$single_scroll_order = explode("-", get_theme_mod('single_scroll_order', ''));
	}else{
		$single_scroll_order = explode("-","rating-title-price-countview-description-buymore-countdown-stock-actions-imagecheckout-delivers-infomation");
	}
	remove_action( 'woocommerce_single_product_summary', 'louris_get_brands', 5 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash');
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	add_action( 'woocommerce_after_single_product', 'louris_prev_next_product', 0 );
	foreach ($single_scroll_order as $value) { 
		switch ($value) {
		case 'title':
			add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 0 );
		break;
		case 'brand':
			add_action( 'woocommerce_single_product_summary', 'louris_get_brands', 0 );
		break;
		case 'rating':
			add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 0 );
		break;
		case 'price':
			add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 0 );
		break;
		case 'countview':
			add_action( 'woocommerce_single_product_summary', 'louris_count_view', 0 );
		break;
		case 'description':
			add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 0 );
		break;
		case 'buymore':
			if( function_exists("bwp_display_bmsm")){
				add_action( 'woocommerce_single_product_summary', 'bwp_display_bmsm', 0 );
			}
		break;
		case 'countdown':
			add_action( 'woocommerce_single_product_summary', 'louris_get_countdown', 0 );
		break;
		case 'stock':
			add_action( 'woocommerce_single_product_summary', 'louris_label_stock', 0 );
		break;
		case 'actions':
			add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 0 );
		break;
		case 'imagecheckout':
			add_action( 'woocommerce_single_product_summary', 'louris_safe_checkout', 0 );
		break;
		case 'delivers':
			add_action( 'woocommerce_single_product_summary', 'louris_shipping_delivers', 0 );
		break;
		case 'infomation':
			if(get_theme_mod('scroll_infomation_meta', true)){ add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 0 ); }
		break; default:
		}
	}
	add_action( 'woocommerce_single_product_summary', 'louris_sticky_cart', 0 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash');
	add_action( 'woocommerce_after_add_to_cart_button', 'louris_add_loop_wishlist_link', 40 );
	add_action( 'woocommerce_after_add_to_cart_button', 'louris_add_loop_compare_link', 45 );
	add_action( 'woocommerce_after_add_to_cart_button', 'louris_add_social', 50 );
	add_action( 'woocommerce_after_single_product_summary', 'louris_recent_view_products', 25 );
	add_action( 'woocommerce_after_add_to_cart_button', 'louris_product_quick_buy_button', 35 );
}
function louris_recent_view_products() {
	wc_get_template( 'single-product/recent-view.php' );
}
//End Contact Single Product //
if ( ! function_exists( 'louris_count_view' ) ){
	function louris_count_view() {
		global $product;
		$show_count_view = louris_get_config('product-count-view',false);
		if( $show_count_view ){
			$min = louris_get_config('min-count-view',30);
			$max = louris_get_config('max-count-view',40);
			$timeout = louris_get_config('timeout-count-view',10000);
			$html = '';
			$html .= '<div class="product-count-view" data-min="'.esc_attr($min).'" data-max="'.esc_attr($max).'" data-timeout="'.esc_attr($timeout).'" data-id_product="'.esc_attr($product->get_id()).'"> <i class="feather-eye"></i> <span></span> '.esc_html__("people are viewing this right now","louris").'</div>';
			echo wp_kses($html,'social');
		}
	}
}
if ( ! function_exists( 'louris_safe_checkout' ) ){
	function louris_safe_checkout(){
		global $product; ?>
		<div class="safe-checkout">
			<div class="img-safe-checkout">
				<?php if(get_theme_mod('scroll_imagecheckout_image', '')){ ?>
					<img src="<?php echo esc_url(get_theme_mod('scroll_imagecheckout_image', '')); ?>" alt="<?php echo esc_attr__( "Image Checkout","louris" ); ?>">
				<?php }else{ ?>
					<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payment-product.png'); ?>" alt="<?php echo esc_attr__( "Image Checkout","louris" ); ?>">
				<?php } ?>
			</div>
			<div class="title-safe-checkout"><?php echo esc_html(get_theme_mod('scroll_imagecheckout_title','Guaranteed Checkout')); ?></div>
		</div>
	<?php }
}
if ( ! function_exists( 'louris_shipping_delivers' ) ){
	function louris_shipping_delivers(){
		$content_shipping = get_theme_mod('scroll_delivers_text1', 'Free worldwide shipping on all orders over $100');
		$content_delivers = get_theme_mod('scroll_delivers_text2', 'Delivers in: 3-7 Working Days <a href="https://louris.wpbingosite.com/refund_returns/">Shipping &amp; Return</a>');
		if( $content_shipping || $content_delivers ){ ?>
		<ul class="product-shipping-delivers">
			<?php if($content_shipping){ ?>
				<li class="product-shipping">
					<div class="content-info">
						<?php if(get_theme_mod('scroll_delivers_icon1', '')){
							$icon1_url = get_theme_mod('scroll_delivers_icon1', '');
							$response = wp_remote_get($icon1_url);
							if (!is_wp_error($response) && $response['response']['code'] === 200) {
								echo wp_remote_retrieve_body($response);
							}
						}else{ ?>
							<svg width="30" height="31" viewBox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M29.714 7.29593L15.2312 0.0545514C15.1594 0.0186763 15.0803 0 15 0C14.9197 0 14.8406 0.0186763 14.7688 0.0545514L0.286042 7.29593C0.20006 7.33889 0.12775 7.40497 0.0772263 7.48674C0.0267024 7.56851 -3.70821e-05 7.66274 7.70867e-06 7.75886V22.2416C-0.000519374 22.3382 0.0259928 22.4329 0.0765436 22.5152C0.127094 22.5975 0.199665 22.664 0.286042 22.7071L14.7688 29.9485C14.8406 29.9844 14.9197 30.0031 15 30.0031C15.0803 30.0031 15.1594 29.9844 15.2312 29.9485L29.714 22.7071C29.8003 22.664 29.8729 22.5975 29.9235 22.5152C29.974 22.4329 30.0005 22.3382 30 22.2416V7.75886C30 7.66274 29.9733 7.56851 29.9228 7.48674C29.8723 7.40497 29.7999 7.33889 29.714 7.29593ZM15 14.422L10.9567 12.4001L23.8805 5.53472L28.3288 7.75886L15 14.422ZM6.8188 10.3311L19.7426 3.46576L22.7426 4.96576L9.82035 11.8321L6.8188 10.3311ZM6.2069 11.182L9.31035 12.7337V16.8551L8.12431 15.669C8.02734 15.572 7.89579 15.5175 7.75862 15.5175H6.2069V11.182ZM15 1.09576L18.6062 2.89679L5.68242 9.76317L1.6738 7.75886L15 1.09576ZM1.03449 8.59575L5.17242 10.6647V16.0347C5.17242 16.1719 5.22691 16.3035 5.32392 16.4005C5.42092 16.4975 5.55248 16.552 5.68966 16.552H7.54449L9.4619 18.4694C9.53424 18.5417 9.62639 18.5909 9.72671 18.6109C9.82703 18.6308 9.93101 18.6206 10.0255 18.5814C10.12 18.5423 10.2008 18.476 10.2576 18.391C10.3145 18.3059 10.3448 18.206 10.3448 18.1037V13.2509L14.4828 15.3199V28.6461L1.03449 21.922V8.59575ZM15.5172 28.6461V15.3199L28.9655 8.59575V21.922L15.5172 28.6461Z" fill="black"/>
							</svg>
						<?php } ?>
						<div class="content"><?php echo wp_kses($content_shipping,'social'); ?></div>
					</div>
				</li>
			<?php } ?>
			<?php if($content_delivers){ ?>
				<li class="product-delivers">
					<div class="content-info">
						<?php if(get_theme_mod('scroll_delivers_icon2', '')){
							$icon2_url = get_theme_mod('scroll_delivers_icon2', '');
							$response = wp_remote_get($icon2_url);
							if (!is_wp_error($response) && $response['response']['code'] === 200) {
								echo wp_remote_retrieve_body($response);
							}
						}else{ ?>
							<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M15 30C6.72884 30 0 23.2712 0 15C0 6.72884 6.72884 0 15 0C23.2712 0 30 6.72884 30 15C30 23.2712 23.2712 30 15 30ZM15 1.42863C7.51674 1.42863 1.42863 7.51674 1.42863 15C1.42863 22.4833 7.51674 28.5714 15 28.5714C22.4833 28.5714 28.5714 22.4833 28.5714 15C28.5714 7.51674 22.4833 1.42863 15 1.42863Z" fill="black"/>
								<path d="M21.984 15.7143H15C14.8106 15.7143 14.6289 15.6391 14.4949 15.5051C14.3609 15.3711 14.2857 15.1894 14.2857 15V4.7621C14.2857 4.57266 14.3609 4.39097 14.4949 4.25701C14.6289 4.12305 14.8106 4.04779 15 4.04779C15.1894 4.04779 15.3711 4.12305 15.5051 4.25701C15.6391 4.39097 15.7143 4.57266 15.7143 4.7621V14.2857H21.984C22.1734 14.2857 22.3551 14.3609 22.4891 14.4949C22.6231 14.6289 22.6983 14.8106 22.6983 15C22.6983 15.1894 22.6231 15.3711 22.4891 15.5051C22.3551 15.6391 22.1734 15.7143 21.984 15.7143Z" fill="black"/>
							</svg>
						<?php } ?>
						<div class="content"><?php echo wp_kses($content_delivers,'social'); ?></div>
					</div>
				</li>
			<?php } ?>
		</ul>
		<?php }
	}
}
if ( ! function_exists( 'louris_woocommerce_template_loop_category' ) ){
	function louris_woocommerce_template_loop_category() {
		global $product;
		$html = '';
		$show_category = louris_get_config('show-category');
		$category =  get_the_terms( $product->get_id(), 'product_cat' );
		if ( $show_category && $category && ! is_wp_error( $category ) ) {	
			$html = '<div class="cat-products">';
				$html .= '<a href="'.get_term_link( $category[0]->term_id, 'product_cat' ).'">';
					$html .= $category[0]->name;
				$html .= '</a>';
			$html .= '</div>';
		}
		echo wp_kses($html,'social');
	}
}
function louris_update_total_price() {
	global $woocommerce;
	$data = array(
		'total_price' => $woocommerce->cart->get_cart_total(),
	);
	wp_send_json($data);
}	
add_action( 'wp_ajax_louris_update_total_price', 'louris_update_total_price' );
add_action( 'wp_ajax_nopriv_louris_update_total_price', 'louris_update_total_price' );
/* Ajax Search */
add_action( 'wp_ajax_louris_search_products_ajax', 'louris_search_products_ajax' );
add_action( 'wp_ajax_nopriv_louris_search_products_ajax', 'louris_search_products_ajax' );
function louris_search_products_ajax(){
	$character = (isset($_GET['character']) && $_GET['character'] ) ? sanitize_text_field($_GET['character']) : '';
	$limit = (isset($_GET['limit']) && $_GET['limit'] ) ? absint($_GET['limit']) : 5;
	$category = (isset($_GET['category']) && $_GET['category'] ) ? sanitize_text_field($_GET['category']) : "";
	$args = array(
		'post_type' 			=> 'product',
		'post_status'    		=> 'publish',
		'ignore_sticky_posts'   => 1,	  
		's' 					=> $character,
		'posts_per_page'		=> $limit
	);
	
	if($category){
		$args['tax_query'] = array(
			array(
				'taxonomy'  => 'product_cat',
				'field'     => 'slug',
				'terms'     => $category 
			),
			array(
			  'taxonomy'         => 'product_visibility',
			  'terms'            => array( 'exclude-from-catalog', 'exclude-from-search' ),
			  'field'            => 'name',
			  'operator'         => 'NOT IN',
			  'include_children' => false,
			)
		);
	}else{
		$args['tax_query'] = array(
			array(
			  'taxonomy'         => 'product_visibility',
			  'terms'            => array( 'exclude-from-catalog', 'exclude-from-search' ),
			  'field'            => 'name',
			  'operator'         => 'NOT IN',
			  'include_children' => false,
			)
		);		
	}
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ){
		$args['meta_query'] = array(
			array(
				  'key' => '_stock_status',
				  'value' => 'outofstock',
				  'compare' => '!='
			)
		);
	}
	$list = new WP_Query( $args );
	$json = array();
	if ($list->have_posts()) {
		while($list->have_posts()): $list->the_post();
		global $product, $post;
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $product->get_id() ), 'shop_catalog' );
		$json[] = array(
			'product_id' => $product->get_id(),
			'name'       => $product->get_title(),		
			'image'		 =>  $image[0],
			'link'		 =>  get_permalink( $product->get_id() ),
			'price'      =>  $product->get_price_html(),
		);			
		endwhile;
	}
	die (json_encode($json));
}
/* Time Nofication */
add_action( 'wp_ajax_louris_time_nofication_ajax', 'louris_time_nofication_ajax' );
add_action( 'wp_ajax_nopriv_louris_time_nofication_ajax', 'louris_time_nofication_ajax' );
function louris_time_nofication_ajax(){
	check_ajax_referer( 'louris_ajax_nonce', 'security' );
	$json = array();
	$id_product = (isset($_REQUEST["id_product"]) && $_REQUEST["id_product"]>0) ? $_REQUEST["id_product"] : 0;
	$query_args = array(
		'post_type'	=> 'product',
		'p'			=> $id_product
	);
	$list = new WP_Query($query_args);
	$json = array();
	if ($list->have_posts()) {
		while($list->have_posts()): $list->the_post();
		global $product, $post;
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $product->get_id() ), 'shop_catalog' );
		$json[] = array(
			'title'       => $product->get_title(),		
			'image'		 =>  $image[0],
			'href'		 =>  get_permalink( $product->get_id() ),
		);			
		endwhile;
	}
	die (json_encode($json));
}
/* Login ajax */
add_action( 'wp_ajax_louris_login_ajax', 'louris_login_ajax' );
add_action( 'wp_ajax_nopriv_louris_login_ajax', 'louris_login_ajax' );
function louris_login_ajax(){
    check_ajax_referer( 'ajax-login-nonce', 'security' );
    $info = array();
    $info['user_login'] = sanitize_user( wp_unslash( $_POST['username'] ), true );
    $info['user_password'] = wp_unslash(trim($_POST['password']));
    $info['remember'] = sanitize_text_field($_POST['rememberme']);
    $user_signon = wp_signon( $info, false );
    if ( !is_wp_error($user_signon) ){
        wp_set_current_user($user_signon->ID);
        wp_set_auth_cookie($user_signon->ID);
        echo json_encode(array('loggedin' => true, 'message' => esc_html__('Login successful, redirecting...','louris')));
    }else{
		echo json_encode(array('loggedin' => false, 'message'=> esc_html__('Wrong username or password.','louris')));
	}
    die();
}
//Stock Product //
if ( ! function_exists( 'louris_label_stock' ) ) {
	function louris_label_stock(){
		global $product; 
		$stock 			= ( $product->is_in_stock() )? 'in-stock' : 'out-stock' ;
		$stock_format 	= get_option('woocommerce_stock_format');
		$low_stock 		= get_option('woocommerce_notify_low_stock_amount');
		if( !$product->is_type('grouped') ){ ?>
			<?php if($stock == "out-stock"): ?>
				<div class="product-stock">    
					<span class="stock"><?php echo esc_html__( 'Out Of Stock', 'louris' ); ?></span>
				</div>
				<div class="product-notify">    
					<span class="notify"><?php echo esc_html__( 'Notify Me When Available', 'louris' ); ?></span>
				</div>
				<?php louris_add_notify_me_form(); ?>
			<?php else: ?>
				<?php
				if ($stock_format != 'no_amount'){
					if ($stock_format == 'low_amount'){
						$low_stock_amount = 0;
						$low_stock_amount_variation = 0;
					}elseif($stock_format == ''){
						$low_stock_amount 			= 10000000;
						$low_stock_amount_variation = 10000000;
						$low_stock_variation 		= 10000000;
					}
					if($product->is_type('variable')){
						$available = 0;
						if(!$product->get_stock_quantity()){
							$variations = $product->get_available_variations();
							foreach($variations as $variation){
								$variation_id = $variation['variation_id'];
								$variation_obj = new WC_Product_variation($variation_id);
								$available = $available + $variation_obj->get_stock_quantity();
								$low_stock_amount_variation = $low_stock_amount_variation + (int)$variation_obj->get_low_stock_amount();
							}
						}else{
							$available 	=	$product->get_stock_quantity();
							if ($stock_format == 'low_amount'){
								$low_stock_amount = ($product->get_low_stock_amount() > 0) ? $product->get_low_stock_amount() : $low_stock;
							}
						}
					}else{
						$available 	=	$product->get_stock_quantity();
						if ($stock_format == 'low_amount'){
							$low_stock_amount = ($product->get_low_stock_amount() > 0) ? $product->get_low_stock_amount() : $low_stock;
						}
					}
					$sold		=	$product->get_total_sales();
					$total 		=	$available + $sold;
					if(($total > 0) && ($available > 0) && ($available <= $low_stock_amount)){
						$percent = round( ($available  / $total ) * 100 ) ; ?>
						<div class="percent_quantity_stock product_main">
							<div class="quantity_stock">
								<?php echo esc_html__("Only","louris"); ?><span><?php echo esc_html($available); ?> <?php echo esc_html__("item(s)","louris"); ?></span><?php echo esc_html__("left in stock!","louris"); ?>
							</div>
							<div class="percent"><div class="content" style="width:<?php echo esc_attr($percent); ?>%;"></div></div>
						</div>
					<?php }	?>
					<?php 
					if($product->is_type('variable') && $low_stock_amount_variation > 0){
						$available_variation = 0;
						if(!$product->get_stock_quantity()){
							$variations = $product->get_available_variations();
							foreach($variations as $variation){
								$variation_id 				= $variation['variation_id'];
								$variation_product 			= wc_get_product($variation_id);
								$variation_obj_variation 	= new WC_Product_variation($variation_id);
								$available_variation 		= $variation_obj_variation->get_stock_quantity();
								if ($stock_format == 'low_amount'){
									$low_stock_variation = ($variation_obj_variation->get_low_stock_amount() > 0) ? $variation_obj_variation->get_low_stock_amount() : $low_stock;
								}
								$sold_variation				=	$variation_product->get_total_sales();
								$total_variation 			=	$available_variation + $sold_variation;
								if(($total_variation > 0) && ($available_variation > 0) && ($available_variation <= $low_stock_variation)){
									$percent_variation = round( ($available_variation  / $total_variation ) * 100 ) ;
								?>
								<div class="percent_quantity_stock variation-stock hidden" data-variation_id="<?php echo esc_attr($variation_id); ?>">
									<div class="quantity_stock">
										<?php echo esc_html__("Only","louris"); ?><span><?php echo esc_html($available_variation); ?> <?php echo esc_html__("item(s)","louris"); ?></span><?php echo esc_html__("left in stock!","louris"); ?>
									</div>
									<div class="percent"><div class="content" style="width:<?php echo esc_attr($percent_variation); ?>%;"></div></div>
								</div>
							<?php }
							}
						}
					}
				} ?>
			<?php endif; ?>
		<?php } ?>
	<?php }
}
//Notify Me Form
if ( ! function_exists( 'louris_add_notify_me_form' ) ){
	function louris_add_notify_me_form() {
		global $product;
		$show_contact_form = louris_get_config('product-notify-me-form',true);
		if($show_contact_form){
			$html = "";
			$html .= '<div class="single-product-notify-me-form">';
				$html .= '<div class="close-back_notify_me-form full">';
				$html .= '</div>';
				$html .= '<div class="notify-me-form-popup">';
					$html .= '<div class="notify-me-form-close">';
						$html .= '<span class="close-wrap">';
							$html .= '<span class="close-line close-line1">';
							$html .= '</span>';
							$html .= '<span class="close-line close-line2">';
							$html .= '</span>';
						$html .= '</span>';
					$html .= '</div>';
					$html .= do_shortcode('[contact-form-7 id="36196" product="'.esc_html($product->get_title()).'" product_url="'.get_permalink($product->get_id()).'"]');
				$html .= '</div>';
			$html .= '</div>';
			echo wp_kses($html,'social');
		}
	}
}
add_filter( 'shortcode_atts_wpcf7', 'louris_shortcode_atts_wpcf7_filter', 10, 3 );
function louris_shortcode_atts_wpcf7_filter( $out, $pairs, $atts ) {
    if ( isset( $atts['product'] ) ) {
        $out['product'] = $atts['product'];
    }
    if ( isset( $atts['product_url'] ) ) {
        $out['product_url'] = $atts['product_url'];
    }	
    return $out;
}
if ( ! function_exists( 'louris_product_quick_buy_button' ) ){
	function louris_product_quick_buy_button() {
		$show_quick_buy = louris_get_config('show-quick-buy',true);
		$class_ajax_load 	= "";	 
		$show_ajax_load = louris_get_config('show-ajax-load',true);
		if($show_ajax_load){
			$class_ajax_load = "ajax-loading";
		}
		if($show_quick_buy){
			global $product;
			if ( $product->get_type() == 'external'  || $product -> is_on_backorder( 1 ) ) {
				return;
			}
			$html = '<button class="button quick-buy ' . esc_attr( $class_ajax_load ) . '">'.esc_html__("Buy Now","louris").'</button>';
			echo wp_kses($html,'social');		
		}
	}
}
if ( ! function_exists( 'louris_quickview_short_desc' ) ){
	function louris_quickview_short_desc(){
		global $post;
		if ( ! $post->post_excerpt ) {
			return;
		}
		$length_product_short_desc = louris_get_config('length-product-short-desc',true);
		?>
		<div itemprop="description" class="description">
			<?php echo apply_filters( 'woocommerce_short_description', wp_trim_words( $post->post_excerpt, $length_product_short_desc ) ) ?>
		</div>
	<?php }
}
if ( ! function_exists( 'louris_get_countdown' ) ) {
    function louris_get_countdown() {
        global $product;
        $dates = time();
        $start_time = 0;
        $countdown_time = 0;
        $symboy = get_woocommerce_currency_symbol( get_woocommerce_currency() );
        $show_countdown = louris_get_config('show-countdown', true);
        $countdown_title = get_theme_mod('scroll_countdown_title', 'Hurry up! Sale ends in:');
		$default_attributes = $product->get_default_attributes();
		$default_variation_id = 0;
		foreach ($product->get_children() as $child_id) {
			$variation = wc_get_product($child_id);
			if (!$variation || !$variation instanceof WC_Product_Variation) {
				continue;
			}
			$variation_attributes = $variation->get_attributes();
			if ($variation_attributes == $default_attributes) {
				$default_variation_id = $child_id;
				break;
			}
		}
        
        if ( $product->is_type('variable') ) {
            $variations = $product->get_children();
            foreach ( $variations as $variation_id ) {
                $variation = wc_get_product( $variation_id );
				$orginal_price = $variation->get_regular_price(); 
        		$sale_price = $variation->get_sale_price();
                $start_time = get_post_meta( $variation->get_id(), '_sale_price_dates_from', true );
                $countdown_time = get_post_meta( $variation->get_id(), '_sale_price_dates_to', true );
                
                if ( $show_countdown && $start_time && $countdown_time && $dates >= $start_time ) {
                    $date = louris_timezone_offset( $countdown_time );
                    ?>
					<div id="countdown-<?php echo esc_attr('product_' . $variation->get_id()); ?>" class="countdown-single countdown-single-variation"<?php echo esc_attr(($variation_id == $default_variation_id) ? 'style="display:block;"' : ''); ?>>
                        <div class="content-title">
                            <?php if(get_theme_mod('scroll_countdown_icon', '')) {
                                $icon1_url = get_theme_mod('scroll_countdown_icon', '');
                                $response = wp_remote_get($icon1_url);
                                if (!is_wp_error($response) && $response['response']['code'] === 200) {
                                    echo wp_remote_retrieve_body($response);
                                }
                            } else { ?>
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 443.294 443.294" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M221.647 0C99.433 0 0 99.433 0 221.647s99.433 221.647 221.647 221.647 221.647-99.433 221.647-221.647S343.861 0 221.647 0zm0 415.588c-106.941 0-193.941-87-193.941-193.941s87-193.941 193.941-193.941 193.941 87 193.941 193.941-87 193.941-193.941 193.941z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M235.5 83.118h-27.706v144.265l87.176 87.176 19.589-19.589-79.059-79.059z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg>
                            <?php } ?>
                            <div class="title-countdown">
                                <?php echo wp_kses($countdown_title,'social'); ?>
                            </div>					
                        </div>
                        <div class="product-countdown" data-day="<?php echo esc_attr__("Days","louris"); ?>" 
                            data-hour="<?php echo esc_attr__("Hours","louris"); ?>" 
                            data-min="<?php echo esc_attr__("Mins","louris"); ?>" 
                            data-sec="<?php echo esc_attr__("Secs","louris"); ?>" 
                            data-date="<?php echo esc_attr($date); ?>" 
                            data-orginal-price="<?php echo esc_attr($symboy . $orginal_price); ?>" 
							data-sale-price="<?php echo esc_attr($sale_price); ?>"
                            data-sttime="<?php echo esc_attr($start_time); ?>" 
                            data-cdtime="<?php echo esc_attr($countdown_time); ?>" 
                            data-id="<?php echo esc_attr('product_' . $variation->get_id()); ?>">
                        </div>
                    </div>
                    <?php 
                }
            }
        } else {
			$orginal_price = get_post_meta( $product->get_id(), '_regular_price', true );
        	$sale_price = get_post_meta( $product->get_id(), '_sale_price', true ); 
            $start_time = get_post_meta( $product->get_id(), '_sale_price_dates_from', true );
            $countdown_time = get_post_meta( $product->get_id(), '_sale_price_dates_to', true );
            
            if ( $show_countdown && $start_time && $countdown_time && $dates >= $start_time ) {
                $date = louris_timezone_offset( $countdown_time );
                ?>
                <div class="countdown-single">
                    <div class="content-title">
                        <?php if(get_theme_mod('scroll_countdown_icon', '')) {
                            $icon1_url = get_theme_mod('scroll_countdown_icon', '');
                            $response = wp_remote_get($icon1_url);
                            if (!is_wp_error($response) && $response['response']['code'] === 200) {
                                echo wp_remote_retrieve_body($response);
                            }
                        } else { ?>
                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 443.294 443.294" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M221.647 0C99.433 0 0 99.433 0 221.647s99.433 221.647 221.647 221.647 221.647-99.433 221.647-221.647S343.861 0 221.647 0zm0 415.588c-106.941 0-193.941-87-193.941-193.941s87-193.941 193.941-193.941 193.941 87 193.941 193.941-87 193.941-193.941 193.941z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path d="M235.5 83.118h-27.706v144.265l87.176 87.176 19.589-19.589-79.059-79.059z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg>
                        <?php } ?>
                        <div class="title-countdown">
                            <?php echo wp_kses($countdown_title, 'social'); ?>
                        </div>					
                    </div>
                    <div class="product-countdown" data-day="<?php echo esc_attr__("Days", "louris"); ?>" 
                        data-hour="<?php echo esc_attr__("Hours", "louris"); ?>" 
                        data-min="<?php echo esc_attr__("Mins", "louris"); ?>" 
                        data-sec="<?php echo esc_attr__("Secs", "louris"); ?>" 
                        data-date="<?php echo esc_attr($date); ?>" 
                        data-orginal-price="<?php echo esc_attr($symboy . $orginal_price); ?>" 
						data-sale-price="<?php echo esc_attr($sale_price); ?>"
                        data-sttime="<?php echo esc_attr($start_time); ?>" 
                        data-cdtime="<?php echo esc_attr($countdown_time); ?>" 
                        data-id="<?php echo esc_attr('product_' . $product->get_id()); ?>">
                    </div>
                </div>
                <?php
            }
        }
    }
}

if ( ! function_exists( 'louris_size_guide' ) ){
	function louris_size_guide(){
		global $product;
		$louris_settings = louris_global_settings();
		$size_guide = louris_get_config('size-guide',false);
		if($size_guide && $product->is_type( 'variable' )){
			if(isset($louris_settings['img-size-guide']['url']) && !empty($louris_settings['img-size-guide']['url'])):?>
			<div class="size-guide">
				<div class="size-guide__title size-guide__click"><?php echo esc_html__('Size guide','louris') ?></div>
				<div class="size-guide__overlay size-guide__click"></div>
				<div class="size-guide__img">
					<div class="size-guide__close size-guide__click"></div>
					<img src="<?php echo esc_url($louris_settings['img-size-guide']['url']); ?>" alt="<?php echo esc_attr__( "Image Size Guide","louris" ); ?>">
				</div>
			</div>
			<?php endif; ?>
		<?php } ?>
	<?php }
}
if ( ! function_exists( 'louris_prev_next_product' ) ){
	function louris_prev_next_product(){
		$prevnext_single = louris_get_config('prevnext-single',true);
		if($prevnext_single){
			$prev_post = get_previous_post();
			$next_post = get_next_post();
		?>
		<div class="prev_next_buttons">
			<?php
			if($prev_post){ 
				$prevpost = get_the_post_thumbnail( $prev_post->ID, array(180,120));
			?>
			<div class="prev_button">
				<?php previous_post_link( '%link', ''.esc_html__('Previous','louris').'' ); ?>
				<div class="image">
					<?php echo wp_kses($prevpost,'social'); ?>
					<?php previous_post_link( '%link', '<h2 class="title">%title</h2>' ); ?>
				</div>
			</div>
			<?php } ?>
			<?php
			if($next_post){ 
				$nextpost = get_the_post_thumbnail( $next_post->ID, array(180,120));
			?>
			<div class="next_button">
				<?php next_post_link( '%link', ''.esc_html__('Next','louris').'' ); ?>
				<div class="image">
					<?php echo wp_kses($nextpost,'social'); ?>
					<?php next_post_link( '%link', '<h2 class="title">%title</h2>' ); ?>
				</div>
			</div>
			<?php } ?>
			<div class="continue-shop">
				<a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>"><i class="feather-grid"></i></a>
				<span><?php echo esc_html__("Back to Shop","louris") ?></span>
			</div>
		</div> <?php }
	}
}
if ( ! function_exists( 'louris_sticky_cart' ) ){
	function louris_sticky_cart(){
		global $product; 
		$show_sticky_cart = louris_get_config('show-sticky-cart',true);
		remove_action( 'woocommerce_after_add_to_cart_button', 'louris_add_loop_wishlist_link', 40 );
		remove_action( 'woocommerce_after_add_to_cart_button', 'louris_add_loop_compare_link', 45 );
		remove_action( 'woocommerce_after_add_to_cart_button', 'louris_add_social', 50 );
		if($show_sticky_cart){ ?>
		<div class="sticky-product">
			<div class="content">
				<div class="content-product">
					<div class="item-thumb">
						<a href="<?php echo get_permalink( $product->get_id() ); ?>"><img src="<?php echo wp_get_attachment_url( $product->get_image_id() ); ?>" /></a>
					</div>
					<div class="content-bottom">
						<div class="item-title">
							<a href="<?php echo esc_url(get_permalink( $product->get_id() )); ?>"><?php echo esc_html($product->get_title()); ?></a>
						</div>
						<div class="price">
							<?php echo wp_kses($product->get_price_html(),'social'); ?>
						</div>
					</div>
				</div>
				<div class="content-cart">
					<?php if ( $product->get_type() == 'simple' || $product->get_type() == 'external' ) {
						woocommerce_template_single_add_to_cart();
					}else{ ?>
						<div class="select-cart-option"><?php echo esc_html__("select option","louris") ?></div>
					<?php } ?>
				</div>
			</div>
		</div>
		<?php } ?>
	<?php }
}
if ( ! function_exists( 'louris_add_countdownt_item' ) ) {
    function louris_add_countdownt_item() {
        global $product;
        $dates = time();
        $product_countdown = louris_get_config('product-countdown', true);

        if ( $product->is_type('variable') ) {
			$available_variations = $product->get_available_variations();
			$earliest_end_time = null;
			$earliest_variation_id = null;
			foreach ( $available_variations as $variation ) {
				$variation_id = $variation['variation_id'];
				$start_time = get_post_meta( $variation_id, '_sale_price_dates_from', true );
				$countdown_time = get_post_meta( $variation_id, '_sale_price_dates_to', true );
		
				if ( $product_countdown && $start_time && $countdown_time && ( $dates >= $start_time ) ) {
					if ( is_null($earliest_end_time) || $countdown_time < $earliest_end_time ) {
						$earliest_end_time = $countdown_time;
						$earliest_variation_id = $variation_id;
					}
				}
			}
			if ( !is_null($earliest_end_time) && $earliest_variation_id ) {
				$variation_id = $earliest_variation_id;
				$start_time = get_post_meta( $variation_id, '_sale_price_dates_from', true );
				$countdown_time = get_post_meta( $variation_id, '_sale_price_dates_to', true );
				$date = louris_timezone_offset( $countdown_time );
				$item_id = 'item_countdown_' . $variation_id . '_' . time();
				?>
				<div class="countdown">
					<div class="item-countdown">
						<div class="product-countdown"
							data-day="<?php echo esc_attr__("Days", "louris"); ?>"
							data-hour="<?php echo esc_attr__("Hour", "louris"); ?>"
							data-min="<?php echo esc_attr__("Mins", "louris"); ?>"
							data-sec="<?php echo esc_attr__("Secs", "louris"); ?>"
							data-date="<?php echo esc_attr($date); ?>"
							data-sttime="<?php echo esc_attr($start_time); ?>"
							data-cdtime="<?php echo esc_attr($countdown_time); ?>"
							data-id="<?php echo esc_attr($item_id); ?>">
						</div>
					</div>
				</div>
				<?php
			}
		} else {
            $start_time = get_post_meta( $product->get_id(), '_sale_price_dates_from', true );
            $countdown_time = get_post_meta( $product->get_id(), '_sale_price_dates_to', true );

            if ( $product_countdown && $start_time && $countdown_time && ( $dates >= $start_time ) ) {
                $date = louris_timezone_offset( $countdown_time );
                $item_id = 'item_countdown_' . $product->get_id() . '_' . time();
                ?>
                <div class="countdown">
                    <div class="item-countdown">
                        <div class="product-countdown"
                            data-day="<?php echo esc_attr__("Days", "louris"); ?>"
                            data-hour="<?php echo esc_attr__("Hour", "louris"); ?>"
                            data-min="<?php echo esc_attr__("Mins", "louris"); ?>"
                            data-sec="<?php echo esc_attr__("Secs", "louris"); ?>"
                            data-date="<?php echo esc_attr($date); ?>"
                            data-sttime="<?php echo esc_attr($start_time); ?>"
                            data-cdtime="<?php echo esc_attr($countdown_time); ?>"
                            data-id="<?php echo esc_attr($item_id); ?>">
                        </div>
                    </div>
                </div>
                <?php
            }
        }
    }
}

function louris_woocommerce_template_loop_add_to_cart( $args = array() ) {
	global $product;
	$show_cart = louris_get_config('product-cart'); 
	if ( $product && $show_cart) {
		$defaults = array(
			'quantity' => 1,
			'class'    => implode( ' ', array_filter( array(
					'button',
					'product_type_' . $product->get_type(),
					$product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : 'read_more',
					$product->supports( 'ajax_add_to_cart' ) ? 'ajax_add_to_cart' : '',
			) ) ),
		);
		$args = apply_filters( 'woocommerce_loop_add_to_cart_args', wp_parse_args( $args, $defaults ), $product );
		wc_get_template( 'loop/add-to-cart.php', $args );
	}
}
function louris_add_excerpt_in_product_archives() {
	global $post;
	if ( ! $post->post_excerpt ) return;		
	echo '<div class="item-description item-description2">'.wp_trim_words( $post->post_excerpt, 25 ).'</div>';
}	
/*add second thumbnail loop product*/
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', 'louris_woocommerce_template_loop_product_thumbnail', 10 );
if ( ! function_exists( 'louris_product_thumbnail' ) ){
	function louris_product_thumbnail( $size = 'woocommerce_thumbnail', $placeholder_width = 0, $placeholder_height = 0  ) {
		global $louris_settings, $product;
		$html = '';
		$attachment_ids = $product->get_gallery_image_ids();
		$attachment_image = '';
	
		if (!empty($attachment_ids)) {
			$first_image_id = $attachment_ids[0];
			$attachment_image = wp_get_attachment_image($first_image_id , $size, false, array('class' => 'hover-image back', 'loading' => 'eager'));
		}
	
		if ($attachment_image) {
			if (isset($louris_settings['category-image-hover']) && $louris_settings['category-image-hover']) {
				$html .= '<div class="product-thumb-hover">';
				$html .= '<a href="' . esc_attr($product->get_permalink()) . '" class="woocommerce-LoopProduct-link">';
				$html .= get_the_post_thumbnail($product->get_id(), $size, array('class' => 'fade-in lazyload', 'loading' => 'eager')) ? get_the_post_thumbnail($product->get_id(), $size, array('class' => 'fade-in lazyload', 'loading' => 'eager')) : '<img src="'.get_template_directory_uri().'/assets/images/placeholder.jpg" alt="'. esc_attr__('No thumb', 'louris').'">';
				$html .= $attachment_image;
				$html .= '</a>';
				$html .= '</div>';
			} else {
				$html .= '<a href="' . esc_attr($product->get_permalink()) . '" class="woocommerce-LoopProduct-link">';
				$html .= get_the_post_thumbnail($product->get_id(), $size, array('class' => 'fade-in lazyload', 'loading' => 'eager')) ? get_the_post_thumbnail($product->get_id(), $size, array('class' => 'fade-in lazyload', 'loading' => 'eager')) : '<img src="'.get_template_directory_uri().'/assets/images/placeholder.jpg" alt="'. esc_attr__('No thumb', 'louris').'">';
				$html .= '</a>';
			}
		} else {
			$html .= '<a href="' . esc_attr($product->get_permalink()) . '" class="woocommerce-LoopProduct-link">';
			$html .= get_the_post_thumbnail($product->get_id(), $size, array('class' => 'fade-in lazyload', 'loading' => 'eager')) ? get_the_post_thumbnail($product->get_id(), $size, array('class' => 'fade-in lazyload', 'loading' => 'eager')) : '<img src="'.get_template_directory_uri().'/assets/images/placeholder.jpg" alt="'. esc_attr__('No thumb', 'louris').'">';
			$html .= '</a>';
		}
	
		return $html;
	}
	
}
function louris_woocommerce_template_loop_product_thumbnail(){
	echo louris_product_thumbnail();
}
function louris_countdown_woocommerce_template_loop_product_thumbnail(){
	echo louris_product_thumbnail("shop_single");
}
//Button List Product
/*********QUICK VIEW PRODUCT**********/
function louris_product_quick_view_scripts() {	
	wp_enqueue_script('wc-add-to-cart-variation');
}
add_action( 'wp_enqueue_scripts', 'louris_product_quick_view_scripts' );
if ( ! function_exists( 'louris_quickview' ) ){	
	function louris_quickview(){
		global $product;
		$quickview = louris_get_config('product_quickview');
		if( $quickview ) : 
			echo '<span class="product-quickview" data-title="'.esc_html__("Quick View","louris").'"><a href="#" data-product_id="'.esc_attr($product->get_id()).'" class="quickview quickview-button quickview-'.esc_attr($product->get_id()).'" >'.'<span>'.apply_filters( 'out_of_stock_add_to_cart_text', 'Quick View' ).'</span></a></span>';
		endif;
	}
}
add_action("wp_ajax_louris_quickviewproduct", "louris_quickviewproduct");
add_action("wp_ajax_nopriv_louris_quickviewproduct", "louris_quickviewproduct");
function louris_quickviewproduct(){
	check_ajax_referer( 'louris_ajax_nonce', 'security' );
	echo louris_content_product();exit();
}
function louris_content_product(){
	$product_id = (isset($_REQUEST["product_id"]) && $_REQUEST["product_id"]>0) ? $_REQUEST["product_id"] : 0;
	$query_args = array(
		'post_type'	=> 'product',
		'p'			=> $product_id
	);
	$outputraw = $output = '';
	$r = new WP_Query($query_args);
	if($r->have_posts()){ 
		while ($r->have_posts()){ $r->the_post(); setup_postdata($r->post);
			ob_start();
			wc_get_template_part( 'content', 'quickview-product' );
			$outputraw = ob_get_contents();
			ob_end_clean();
		}
	}
	$output = preg_replace(array('/\s{2,}/', '/[\t\n]/'), ' ', $outputraw);
	return $output;	
}
// variation image group
add_action("wp_ajax_louris_variation_group", "louris_variation_group");
add_action("wp_ajax_nopriv_louris_variation_group", "louris_variation_group");

function louris_variation_group() {
    check_ajax_referer('louris_ajax_nonce', 'security');
	$variation_id = isset($_REQUEST["variation_id"]) && $_REQUEST["variation_id"] > 0 ? $_REQUEST["variation_id"] : 0;
	$product_layout_thumb = isset($_REQUEST["product_layout_thumb"]) && $_REQUEST["product_layout_thumb"] ? $_REQUEST["product_layout_thumb"] : '';
    $variation_images = get_post_meta($variation_id, '_variation_images', true);
    if (empty($variation_images)) {
        wp_send_json(array());
        wp_die();
    }
    $content = louris_content_variation_group($variation_id,$product_layout_thumb);
    wp_send_json($content);
}

function louris_content_variation_group($variation_id,$product_layout_thumb) {
    $query_args = array(
        'post_type' => 'product_variation',
        'p' => $variation_id
    );
    $outputraw_thumbnail = $outputraw_image = '';
    $r = new WP_Query($query_args);
    if ($r->have_posts()) {
        while ($r->have_posts()){ $r->the_post(); setup_postdata($r->post);
			set_query_var('product_layout_thumb', $product_layout_thumb);
            ob_start();
            wc_get_template_part('content', 'variationgroup-image');
            $outputraw_image = ob_get_clean();
			wc_get_template_part('content', 'variationgroup-thumbnail');
            $outputraw_thumbnail = ob_get_clean();
        }
    }
    $output_image = preg_replace(array('/\s{2,}/', '/[\t\n]/'), ' ', $outputraw_image);
    $output_thumbnail = preg_replace(array('/\s{2,}/', '/[\t\n]/'), ' ', $outputraw_thumbnail);
    return array('image' => $output_image, 'thumbnail' => $output_thumbnail);
}
//Cart Ajax
add_action("wp_ajax_louris_cartajax", "louris_cartajax");
add_action("wp_ajax_nopriv_louris_cartajax", "louris_cartajax");
function louris_cartajax(){
	check_ajax_referer( 'louris_ajax_nonce', 'security' );
	$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $variation_id = isset($_POST['variation_id']) ? intval($_POST['variation_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
	$grouped_products = isset($_POST['grouped_products']) ? $_POST['grouped_products'] : [];
	$added_to_cart = false;
    if ($product_id > 0) {
		$product = wc_get_product($product_id);
        if ($product->is_type('variable') && $variation_id > 0) {
            $added_to_cart = WC()->cart->add_to_cart($product_id, $quantity, $variation_id);
        }else{
			$added_to_cart = WC()->cart->add_to_cart($product_id, $quantity);
		}
		if (!empty($grouped_products)) {
            foreach ($grouped_products as $grouped_product_id => $grouped_quantity) {
                $grouped_quantity = intval($grouped_quantity);
                if ($grouped_quantity > 0) {
                    WC()->cart->add_to_cart($grouped_product_id, $grouped_quantity);
					$added_to_cart = true;
                }
            }
        }
        if ($added_to_cart) {
            echo louris_content_cart();
        } else {
            echo louris_content_cart();
        }
    } else {
        echo louris_content_cart();
    }
    exit();
}

function louris_content_cart(){
	$outputraw = $output = '';
	ob_start();
		wc_get_template_part( 'content', 'cart-popup' );
		$outputraw = ob_get_contents();
	ob_end_clean();
	$output = preg_replace(array('/\s{2,}/', '/[\t\n]/'), ' ', $outputraw);
	return $output;
}

//sale flash
function louris_add_sale_flash(){	
	wc_get_template( 'loop/sale-flash.php' );
}
//Wishlist
if ( ! function_exists( 'louris_add_loop_wishlist_link' ) ){
	function louris_add_loop_wishlist_link(){
		global $product;
		$product_wishlist	 = louris_get_config('product-wishlist',true);
		$product_id = $product->get_id();
		$html = "";
		if( class_exists( 'WPCleverWoosw' ) && $product_wishlist){
			$html .= '<div class="woosw-wishlist" data-title="'.esc_html__("Wishlist","louris").'">';
				$html .= do_shortcode('[woosw id='.esc_attr($product_id).']');
			$html .= '</div>';
		}
		echo wp_kses($html,'social');
	}
}
//Compare
if ( ! function_exists( 'louris_add_loop_compare_link' ) ){
	function louris_add_loop_compare_link(){
		global $product;
		$product_compare	 = louris_get_config('product-compare',true);
		$product_id = $product->get_id();
		$html = "";
		if( class_exists( 'WPCleverWoosc' ) && $product_compare){
			$html .= '<div class="woosc-compare" data-title="'.esc_html__("Compare","louris").'">';
				$html .= do_shortcode('[woosc id='.esc_attr($product_id).']');
			$html .= '</div>';
		}
		echo wp_kses($html,'social');
	}
}
//Social share
if ( ! function_exists( 'louris_add_social' ) ){
	function louris_add_social() {
		$social_share	 = louris_get_config('social-share',true);
		if ($social_share) :
			echo '<div class="share-content">';
				echo '<div class="title">';
				echo esc_html__('Share','louris');
				echo '</div>';
			echo '</div>';
		endif;	
	}
}
if ( ! function_exists( 'louris_add_thumb_single_product' ) ){
	function louris_add_thumb_single_product() {
		echo '<div class="image-thumbnail-list">';
		do_action( 'woocommerce_product_thumbnails' );
		echo '</div>';
	}
}
function louris_get_class_item_product(){
	$product_col_large = 12 /(louris_get_config('product_col_large',4));	
	$product_col_medium = 12 /(louris_get_config('product_col_medium',3));
	$product_col_sm 	= 12 /(louris_get_config('product_col_sm',1));
	$product_col_xs 	= 12 /(louris_get_config('product_col_xs',1));
	$class_item_product = 'col-lg-'.$product_col_large.' col-md-'.$product_col_medium.' col-sm-'.$product_col_sm.' col-'.$product_col_xs;
	return $class_item_product;
}
if ( ! function_exists( 'louris_catalog_perpage' ) ){
	function louris_catalog_perpage(){
		$louris_settings = louris_global_settings();
		$query_string = louris_get_query_string();
		parse_str($query_string, $params);
		$query_string 	= '?'.$query_string;
		$per_page 	=   (isset($louris_settings['product_count']) && $louris_settings['product_count'])  ? (int)$louris_settings['product_count'] : 12;
		$product_count = (isset($params['product_count']) && $params['product_count']) ? ($params['product_count']) : $per_page;
		?>
		<div class="louris-woocommerce-sort-count">
			<div class="woocommerce-sort-count">
				<ul class="list-show">
					<li data-value="<?php echo esc_attr($per_page); 	?>"<?php if ($product_count == $per_page){?>class="active"<?php } ?>><a href="<?php echo add_query_arg('product_count', $per_page, $query_string); ?>"><?php echo esc_html($per_page); ?></a></li>
					<li data-value="<?php echo esc_attr($per_page*2); 	?>"<?php if ($product_count == $per_page*2){?>class="active"<?php } ?>><a href="<?php echo add_query_arg('product_count', $per_page*2, $query_string); ?>"><?php echo esc_html($per_page*2); ?></a></li>
					<li data-value="<?php echo esc_attr($per_page*3); 	?>"<?php if ($product_count == $per_page*3){?>class="active"<?php } ?>><a href="<?php echo add_query_arg('product_count', $per_page*3,$query_string); ?>"><?php echo esc_html($per_page*3); ?></a></li>
				</ul>
			</div>
		</div>
	<?php }	
}
add_filter('loop_shop_per_page', 'louris_loop_shop_per_page');
function louris_loop_shop_per_page() {
	$louris_settings = louris_global_settings();
	$query_string = louris_get_query_string();
	parse_str($query_string, $params);
	$per_page 	=   (isset($louris_settings['product_count']) && $louris_settings['product_count'])  ? (int)$louris_settings['product_count'] : 12;
	$product_count = (isset($params['product_count']) && $params['product_count']) ? ($params['product_count']) : $per_page;
	return $product_count;
}	
function louris_found_posts(){
	wc_get_template( 'loop/woocommerce-found-posts.php' );
}	
remove_action('woocommerce_before_main_content', 'louris_woocommerce_breadcrumb', 20);	
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
if ( ! function_exists( 'louris_search_form_product' ) ){
	function louris_search_form_product(){
		$query_string = louris_get_query_string();
		parse_str($query_string, $params);
		$category_slug = isset( $params['product_cat'] ) ? $params['product_cat'] : '';
		$terms =	get_terms( 'product_cat', 
		array(  
			'hide_empty' => true,	
			'parent' => 0	
		));
		$class_ajax_search 	= "";	 
		$ajax_search 		= get_theme_mod('show_ajax_search', true);
		$limit_ajax_search 	= get_theme_mod('limit_ajax_search',6);
		if($ajax_search){
			$class_ajax_search = "ajax-search";
		}
		?>
		<form method="get" class="search-from <?php echo esc_attr($class_ajax_search); ?>" action="<?php echo esc_url(home_url( '/' )); ?>" data-admin="<?php echo admin_url( 'admin-ajax.php', 'louris' ); ?>" data-noresult="<?php echo esc_attr__('No Result','louris') ; ?>" data-limit="<?php echo esc_attr($limit_ajax_search); ?>">
			<?php if($terms && is_object($terms)){ ?>
			<div class="select_category pwb-dropdown dropdown">
				<span class="pwb-dropdown-toggle dropdown-toggle" data-toggle="dropdown"><?php echo esc_html__('Category','louris'); ?></span>
				<span class="caret"></span>
				<ul class="pwb-dropdown-menu dropdown-menu category-search">
				<li data-value="" class="<?php  echo (empty($category_slug) ?  esc_attr("active") : ""); ?>"><?php echo esc_html__('Browse Category','louris'); ?></li>
					<?php foreach($terms as $term){ ?>
						<?php if( $term && is_object($term) ){ ?>
							<li data-value="<?php echo esc_attr($term->slug); ?>" class="<?php  echo (($term->slug == $category_slug) ?  esc_attr("active") : ""); ?>"><?php echo esc_html($term->name); ?></li>
							<?php
								$terms_vl1 =	get_terms( 'product_cat', 
								array( 
										'parent' => '', 
										'hide_empty' => false,
										'parent' 		=> $term->term_id, 
								));						
							?>	
							<?php foreach ($terms_vl1 as $term_vl1) { ?>
								<?php if( $term_vl1 && is_object($term_vl1) ){ ?>
									<li data-value="<?php echo esc_attr($term_vl1->slug); ?>" class="<?php  echo (($term_vl1->slug == $category_slug) ?  esc_attr("active") : ""); ?>"><?php echo esc_html($term_vl1->name); ?></li>
									<?php
										$terms_vl2 =	get_terms( 'product_cat', 
										array( 
												'parent' => '', 
												'hide_empty' => false,
												'parent' 		=> $term_vl1->term_id, 
									));	?>					
									<?php foreach ($terms_vl2 as $term_vl2) { ?>
										<?php if( $term_vl2 && is_object($term_vl2) ){ ?>
											<li data-value="<?php echo esc_attr($term_vl2->slug); ?>" class="<?php  echo (($term_vl2->slug == $category_slug) ?  esc_attr("active") : ""); ?>"><?php echo esc_html($term_vl2->name); ?></li>
										<?php } ?>
									<?php } ?>
								<?php } ?>
							<?php } ?>
						<?php } ?>
					<?php } ?>
				</ul>	
				<input type="hidden" name="product_cat" class="product-cat" value="<?php echo esc_attr($category_slug); ?>"/>
			</div>	
			<?php } ?>	
			<div class="search-box">
				<button id="searchsubmit" class="btn" type="submit">
					<i class="icon-search"></i>
					<span><?php echo esc_html__('search','louris'); ?></span>
				</button>
				<input type="text" value="<?php echo get_search_query(); ?>" name="s" id="s" class="input-search s" placeholder="<?php echo esc_attr__( 'Search products...', 'louris' ); ?>" />
				<div class="result-search-products-content">
					<ul class="result-search-products">
					</ul>
				</div>
			</div>
			<input type="hidden" name="post_type" value="product" />
		</form>
	<?php }
}
if ( ! function_exists( 'louris_top_cart' ) ){
	function louris_top_cart(){
		global $woocommerce; ?>
		<div id="cart" class="top-cart">
			<a class="cart-icon" href="<?php echo get_permalink( wc_get_page_id( 'cart' ) ); ?>" title="<?php esc_attr_e('View your shopping cart', 'louris'); ?>">
				<i class="flaticon-bag"></i>
			</a>
		</div>
	<?php }
}
if ( ! function_exists( 'louris_button_filter' ) ){
	function louris_button_filter(){
		$html = '<div class="button-filter"><a class="button-filter-toggle"><span class="icon"><span></span><span></span><span></span></span><label>'.esc_html__('Filter','louris').'</label></a></div>';
		echo wp_kses($html,'social');
	}	
}
function louris_image_single_product(){
	$class = new stdClass;
	$class->show_thumb = louris_get_config('product-thumbs');
	$position = louris_get_config('position-thumbs',"bottom");
	$class->direction = ($position == 'left' || $position == 'right') ? 'vertical' : 'horizontal';
	$product_layout_thumb = louris_get_config("layout-thumbs","scroll");
	$class->position = $position;
	if($class->show_thumb == 'show' && $position == "outsite"){
		add_action( 'woocommerce_single_product_summary', 'louris_add_thumb_single_product', 40 );
	}	
	if(( $position == 'left' || $position == "right") && ( $product_layout_thumb == "scroll" || $product_layout_thumb == "grid_sticky" || $product_layout_thumb == "full_width" || $product_layout_thumb == "light" || $product_layout_thumb == "one_column" || $product_layout_thumb == "two_column" || $product_layout_thumb == "grid" ) && $class->show_thumb == 'show' ){
		$class->class_thumb = "col-md-2";
		$class->class_data_image = 'data-thumbs-direction=vertical';
		$class->class_image = "col-md-10";
	}else{
		$class->class_thumb = $class->class_image = "col-sm-12";
		$class->class_data_image = '';
	}
	$product_count_thumb = louris_get_config("product-thumbs-count",4) ? louris_get_config("product-thumbs-count",4) : apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
	$class->product_count_thumb =	$product_count_thumb;
	$product_layout_thumb = louris_get_config("layout-thumbs","scroll");
	$class->product_layout_thumb =	$product_layout_thumb;
	return $class;
}
if ( ! function_exists( 'louris_category_top_bar' ) ){
	function louris_category_top_bar(){
		remove_action('woocommerce_before_shop_loop','woocommerce_result_count',40);
		remove_action('woocommerce_before_shop_loop','louris_found_posts', 20);
		remove_action('woocommerce_before_shop_loop','woocommerce_catalog_ordering', 30);
		$category_style  = louris_get_config('category_style','sidebar');
		echo '<div class="content-top">';
			if(is_active_sidebar('sidebar-product')){
				louris_button_filter();
			}
			if( $category_style=='sidebar' ){ woocommerce_result_count(); }
			louris_display_view();
			woocommerce_catalog_ordering();
		echo '</div>';
		do_action( 'woocommerce_before_shop_loop' );
	}
}
function louris_get_product_discount(){
	global $product;
	$discount = 0;
	if ($product->is_on_sale() && $product->is_type( 'variable' )){
		$available_variations = $product->get_available_variations();
		for ($i = 0; $i < count($available_variations); ++$i) {
			$variation_id=$available_variations[$i]['variation_id'];
			$variable_product1= new WC_Product_Variation( $variation_id );
			$regular_price = $variable_product1->get_regular_price();
			$sales_price = $variable_product1->get_sale_price();
			if(is_numeric($regular_price) && is_numeric($sales_price)){
				$percentage = round( (( $regular_price - $sales_price ) / $regular_price ) * 100 ) ;
				if ($percentage > $discount) {
					$discount = $percentage;
				}
			}
		}
	}elseif($product->is_on_sale() && $product->is_type( 'simple' )){
		$regular_price	= $product->get_regular_price();
		$sales_price	= $product->get_sale_price();
		if(is_numeric($regular_price) && is_numeric($sales_price)){
			$discount = round( ( ( $regular_price - $sales_price ) / $regular_price ) * 100 );
		}
	}
	if( $discount > 0 ){
		$text_discount = $discount.'%';
	}else{
		$text_discount = '';
	}
	return 	$text_discount;
}
add_action( 'woocommerce_before_quantity_input_field', 'louris_display_quantity_plus' );
if ( ! function_exists( 'louris_display_quantity_plus' ) ){
	function louris_display_quantity_plus() {
	$html = '<button type="button" class="plus" ><i class="feather-plus" aria-hidden="true"></i></button>';
	echo wp_kses($html,'social');
	}
}
add_action( 'woocommerce_after_quantity_input_field', 'louris_display_quantity_minus' );
if ( ! function_exists( 'louris_display_quantity_minus' ) ){
	function louris_display_quantity_minus() {
		$html = '<button type="button" class="minus" ><i class="feather-minus" aria-hidden="true"></i></button>';
		echo wp_kses($html,'social');
	}
}
if ( ! function_exists( 'louris_woocommerce_template_loop_category_title' ) ){
	function louris_woocommerce_template_loop_category_title( $category ) { ?>
		<div class="woocommerce-loop-category">
			<h2 class="woocommerce-loop-category__title">
				<a href="<?php echo get_term_link( $category->term_id, 'product_cat' ); ?>"><?php echo esc_html( $category->name ); ?></a>
			</h2>
		</div>
		<?php
	}
}
if ( ! function_exists( 'louris_woocommerce_template_loop_only_category_title' ) ){
	function louris_woocommerce_template_loop_only_category_title( $category ) { ?>
			<div class="woocommerce-loop-category">
				<h2 class="woocommerce-loop-category__title">
					<a href="<?php echo get_term_link( $category->term_id, 'product_cat' ); ?>"><?php echo esc_html( $category->name ); ?></a>
				</h2>
				<div class="count-product">
					<?php if ( $category->count == 1 ) {
						echo apply_filters( 'woocommerce_subcategory_count_html', esc_html( $category->count ) . '' . esc_html__(' product','louris'), $category );
					}else{
						echo apply_filters( 'woocommerce_subcategory_count_html', esc_html( $category->count ) . '' . esc_html__(' products','louris'), $category );
					} ?>
				</div>
				<div class="view-all">
					<a href="<?php echo get_term_link( $category->term_id, 'product_cat' ); ?>"><?php echo esc_html__('View all products','louris'); ?></a>
				</div>
			</div>
		<?php
	}
}
if ( ! function_exists( 'louris_woocommerce_subcategory_thumbnail' ) ){
	function louris_woocommerce_subcategory_thumbnail( $category ){
		$subcategories_style = louris_get_config('style-subcategories','shop_mini_categories');
		if($subcategories_style == "icon_categories"){
			$icon_category = get_term_meta( $category->term_id, 'category_icon', true );
			if($icon_category){?>
				<i class="<?php echo esc_attr($icon_category); ?>"></i>
				<?php }
		}else{
			$thumbnail_id         = get_term_meta( $category->term_id, 'thumbnail_id', true );
			if ( $thumbnail_id ) {
				$image        = wp_get_attachment_image_src( $thumbnail_id, 'full' );
				if( is_array($image) && $image[0] ){
					$image        = $image[0];
				}else{
					$image = get_template_directory_uri().'/assets/images/placeholder_cat.jpg';
				} ?>
				<img class="fade-in lazyloaded" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $category->name ); ?>"/>
				<?php
			}
		}
	}
}
if ( ! function_exists( 'louris_get_video_product' ) ){
	function louris_get_video_product(){
		global $product;
		$video  = (get_post_meta( $product->get_id(), 'video_product', true )) ? get_post_meta($product->get_id(), 'video_product', true ) : "";
		if($video){ ?>
			<?php
				$youtube_id = louris_get_youtube_video_id($video);
				$vimeo_id = louris_get_vimeo_video_id($video);
				$url_video = "#";
				if($youtube_id){
					$url_video = "https://www.youtube.com/embed/".esc_attr($youtube_id);
				}elseif($vimeo_id){
					$url_video = "https://player.vimeo.com/video/".esc_attr($vimeo_id);
				}
			?>
			<div class="louris-product-button ">
				<div class="louris-bt-video">
					<div class="bwp-video modal" data-src="<?php echo esc_attr($url_video); ?>" data-title="<?php echo esc_attr__( 'Play video', 'louris' ); ?>">
						<i class="wpb-icon-play-video"></i>
					</div>
					<div class="content-video modal fade" id="myModal">
						<div class="remove-show-modal"></div>
						<div class="modal-dialog modal-dialog-centered">
							<div class="close-video"></div>
							<?php louris_display_video_product(); ?>
						</div>
					</div>
				</div>
			</div>
		<?php }
	}
}
if ( ! function_exists( 'louris_display_video_product' ) ){
	function louris_display_video_product(){
		global $product;
		$video  = (get_post_meta( $product->get_id(), 'video_product', true )) ? get_post_meta($product->get_id(), 'video_product', true ) : "";
		if($video){
			$youtube_id = louris_get_youtube_video_id($video);
			$vimeo_id = louris_get_vimeo_video_id($video);
			?>
			<?php if($youtube_id){ ?>
				<iframe id="video" src="https://www.youtube.com/embed/<?php echo esc_attr($youtube_id); ?>" title="<?php echo esc_attr__('YouTube video player','louris'); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
			<?php }elseif($vimeo_id){?>
				<iframe id="video" src="https://player.vimeo.com/video/<?php echo esc_attr($vimeo_id); ?>"  frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
			<?php } ?>
		<?php }
	}
}
if ( ! function_exists( 'louris_display_thumb_video' ) ){
	function louris_display_thumb_video(){
		global $product;
		$html = "";
		$video  = (get_post_meta( $product->get_id(), 'video_product', true )) ? get_post_meta($product->get_id(), 'video_product', true ) : "";
		if($video){
			$youtube_id = louris_get_youtube_video_id($video);
			$vimeo_id = louris_get_vimeo_video_id($video);		
			if($youtube_id){
				$html .= '<div class="swiper-slide img-thumbnail-video">';
					$html .= '<img src="http://img.youtube.com/vi/'.$youtube_id.'/sddefault.jpg"/>';
				$html .= '</div>';
			}elseif($vimeo_id){
				$arr_vimeo = unserialize(WP_Filesystem_Direct::get_contents("https://vimeo.com/api/v2/video/".esc_attr($vimeo_id).".php"));
				$html .= '<div class="swiper-slide img-thumbnail-video">';
					$html .= '<img src="'.esc_attr($arr_vimeo[0]['thumbnail_large']).'"/>';
				$html .= '</div>';
			}
		}
		if($html){
			echo wp_kses($html,'social');
		}
	}
}
function louris_get_vimeo_video_id($url){
	$regs = array();
	$video_id = '';
	if (preg_match('%^https?:\/\/(?:www\.|player\.)?vimeo.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)(?:[?]?.*)$%im', $url, $regs)) {
	$video_id = $regs[3];
	}
	return $video_id;
}
function louris_get_youtube_video_id($url) {
    $video_id = false;
    if (empty($url)) {
        return false;
    }
    $url = parse_url($url);
    if (!isset($url['host'])) {
        return false;
    }

    if (strcasecmp($url['host'], 'youtu.be') === 0) {
        $video_id = substr($url['path'], 1);
    } elseif (strcasecmp($url['host'], 'www.youtube.com') === 0) {
        if (isset($url['query'])) {
            parse_str($url['query'], $url['query']);
            if (isset($url['query']['v'])) {
                $video_id = $url['query']['v'];
            }
        }
        if ($video_id == false) {
            if (isset($url['path'])) {
                $url['path'] = explode('/', substr($url['path'], 1));
                if (in_array($url['path'][0], array('e', 'embed', 'v'))) {
                    $video_id = $url['path'][1];
                }
            }
        }
    } else {
        return false;
    }
    return $video_id;
}
function louris_woocommerce_maybe_show_product_subcategories( $loop_html = '' ) {
	if(class_exists( 'WooCommerce' )){
		$product_categories = get_terms( 'product_cat', array('hide_empty' => true,'parent' => 0) );
		ob_start();
		foreach ( $product_categories as $category ) {
			wc_get_template(
				'content-product_cat_breadcrumb.php',
				array(
					'category' => $category,
				)
			);
		}
		$loop_html .= ob_get_clean();
		return $loop_html;
	}
}
function louris_woocommerce_output_product_categories( ){
	if(class_exists( 'WooCommerce' )){ 
		$product_categories = get_terms( 'product_cat', array('hide_empty' => true,'parent' => 0) );
		if ( ! $product_categories ) {
			return false;
		}
		foreach ( $product_categories as $category ) {
			wc_get_template(
				'content-only-product_cat.php',
				array(
					'category' => $category,
				)
			);
		}
		return true;
	}
}
//Cart Ajax Page
add_action("wp_ajax_louris_cartajax_page", "louris_cartajax_page");
add_action("wp_ajax_nopriv_louris_cartajax_page", "louris_cartajax_page");
function louris_cartajax_page(){
	check_ajax_referer( 'louris_ajax_nonce', 'security' );
	echo louris_content_cart_page();exit();
}
function louris_content_cart_page(){
	$outputraw = $output = '';
	ob_start();
		wc_get_template('cart/cart.php');
		$outputraw = ob_get_contents();
	ob_end_clean();
	$output = preg_replace(array('/\s{2,}/', '/[\t\n]/'), ' ', $outputraw);
	return $output;
}
function louris_timezone_offset( $countdowntime ){
	$timeOffset = 0;	
	if( get_option( 'timezone_string' ) != '' ) :
		$timezone = get_option( 'timezone_string' );
		$dateTimeZone = new DateTimeZone( $timezone );
		$dateTime = new DateTime( "now", $dateTimeZone );
		$timeOffset = $dateTimeZone->getOffset( $dateTime );
	else :
		$dateTime = get_option( 'gmt_offset' );
		$dateTime = intval( $dateTime );
		$timeOffset = $dateTime * 3600;
	endif;
	$offset =  ( $timeOffset < 0 ) ? '-' . gmdate( "H:i", abs( $timeOffset ) ) : '+' . gmdate( "H:i", $timeOffset );
	$date = date( 'Y/m/d H:i:s', $countdowntime );
	$date1 = new DateTime( $date );
	$cd_date =  $date1->format('Y-m-d H:i:s') . $offset;
	return strtotime( $cd_date );
}
 
function louris_ajax_add_to_cart(){
	check_ajax_referer( 'louris_ajax_nonce', 'security' );
    $product_id = apply_filters('woocommerce_add_to_cart_product_id', absint($_POST['product_id']));
    $quantity = empty($_POST['quantity']) ? 1 : wc_stock_amount($_POST['quantity']);
    $variation_id = absint($_POST['variation_id']);
    $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity);
    $product_status = get_post_status($product_id);
    if ($passed_validation && WC()->cart->add_to_cart($product_id, $quantity, $variation_id) && 'publish' === $product_status) {
        do_action('woocommerce_ajax_added_to_cart', $product_id);
        if ('yes' === get_option('woocommerce_cart_redirect_after_add')) {
            wc_add_to_cart_message(array($product_id => $quantity), true);
        }
        WC_AJAX:: get_refreshed_fragments();
    } else {
        $data = array(
            'error' => true,
            'product_url' => apply_filters('woocommerce_cart_redirect_after_error', get_permalink($product_id), $product_id));
 
        echo wp_send_json($data);
    }
    wp_die();
	echo louris_content_cart();exit();
}
add_action('wp_ajax_louris_ajax_add_to_cart', 'louris_ajax_add_to_cart');
add_action('wp_ajax_nopriv_louris_ajax_add_to_cart', 'louris_ajax_add_to_cart');

function louris_time_nofication(){
	if ( class_exists( 'WooCommerce' ) ) {
		wc_get_template( 'time-nofication.php' );
	}
}
?>