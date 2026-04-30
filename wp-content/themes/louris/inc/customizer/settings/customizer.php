<?php
add_action('customize_register', 'louris_color_customizer');
add_action('customize_register', 'louris_typo_customizer');
add_action('customize_register', 'louris_header_campbar');
if ( class_exists( 'WooCommerce' ) ) {
	add_action('customize_register', 'louris_product_card_customizer');
	add_action('customize_register', 'louris_product_single_customizer');
}

function louris_color_customizer($wp_customize){
	include( get_template_directory() . '/inc/customizer/php/style/color.php' );
}
function louris_typo_customizer($wp_customize){
	include( get_template_directory() . '/inc/customizer/php/style/typo.php' );
}
function louris_header_campbar($wp_customize){
	include( get_template_directory() . '/inc/customizer/php/header/header-campbar.php' );
}
function louris_product_card_customizer($wp_customize){
	$louris_settings = louris_global_settings();
	$layout_shop = louris_get_config('layout_shop','1');
	if ($layout_shop == '1') {
		include( get_template_directory() . '/inc/customizer/php/product-card/style-1.php' );
	}
	if ($layout_shop == '2') {
		include( get_template_directory() . '/inc/customizer/php/product-card/style-2.php' );
	}
	if ($layout_shop == '3') {
		include( get_template_directory() . '/inc/customizer/php/product-card/style-3.php' );
	}
	if ($layout_shop == '4') {
		include( get_template_directory() . '/inc/customizer/php/product-card/style-4.php' );
	}
	if ($layout_shop == '5') {
		include( get_template_directory() . '/inc/customizer/php/product-card/style-5.php' );
	}
}
function louris_product_single_customizer($wp_customize){
	$louris_settings = louris_global_settings();
	$layout_thumbs = louris_get_config('layout-thumbs','scroll');
	$wp_customize->add_panel( 'main_single_section' , array(
		'title'          => 'Wpbingo Product Single',
		'priority' => 4,
	));
	include( get_template_directory() . '/inc/customizer/php/product-single/scroll.php' );
}
function get_custom_google_fonts() {
	update_option( 'google_font_api_key', 'AIzaSyAqQn4a3Q-ts5n-PHxJI_BWUWiiWUm12oI' );
	$api_key = get_option( 'google_font_api_key' );
    $url = 'https://www.googleapis.com/webfonts/v1/webfonts?key='.$api_key;
    $response = wp_remote_get( $url );
    $body = wp_remote_retrieve_body( $response );
    $fonts = json_decode( $body, true );
    return $fonts['items'];
}
function sanitize_color( $color ) {
    return sanitize_hex_color( $color );
}
function sanitize_input( $input ) {
	$output = sanitize_text_field($input);
    return $output;
}
function sanitize_html($input) {
	$output = wp_kses_post($input);
    return $output;
}
function louris_customizer_scripts() {
	wp_enqueue_script( 'louris-card', get_template_directory_uri() . '/assets/js/customizer-preview-card.js', array( 'jquery', 'customize-preview' ), '1.0.0', true );
	wp_enqueue_script( 'louris-single', get_template_directory_uri() . '/assets/js/customizer-preview-single.js', array( 'jquery', 'customize-preview' ), '1.0.0', true );
	wp_enqueue_script( 'louris-campbar', get_template_directory_uri() . '/assets/js/customizer-preview-campbar.js', array( 'jquery', 'customize-preview' ), '1.0.0', true );
}
add_action( 'customize_preview_init', 'louris_customizer_scripts' );
function customizer_setting() { 
	global $args_product;
	$url = '';
	if($args_product){
		$random_product = $args_product[array_rand($args_product)];
		$product_id = $random_product->ID;
		$url = get_permalink($product_id);
	} ?>
	<script type="text/javascript">
		var shopUrl 	= '<?php echo esc_js( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>';
		var homeUrl 	= '<?php echo esc_js( home_url() ); ?>';
		var productUrl 	= '<?php echo esc_url($url) ; ?>';
	</script>
    <?php wp_enqueue_script( 'customizer-setting', get_template_directory_uri().'/assets/js/customizer-setting.js', array( 'jquery' ), '1.0', true );
}
add_action( 'customize_controls_enqueue_scripts', 'customizer_setting' );