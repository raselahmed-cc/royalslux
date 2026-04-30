<?php
/***** Active Plugin ********/
add_action( 'tgmpa_register', 'louris_register_required_plugins' );
function louris_register_required_plugins() {
    $plugins = array(
		array(
            'name'               => esc_html__('Woocommerce', 'louris'), 
            'slug'               => 'woocommerce', 
            'required'           => true
        ),
		array(
            'name'      		 => esc_html__('Elementor', 'louris'),
            'slug'     			 => 'elementor',
            'required' 			 => true
        ),
		array(
            'name'               => esc_html__('Wpbingo Core', 'louris'), 
            'slug'               => 'wpbingo', 
            'source'             => get_template_directory() . '/plugins/wpbingo.zip',
            'required'           => true, 
        ),
        array(
            'name'               => esc_html__('Revolution Slider', 'louris'), 
            'slug'               => 'revslider', 
            'source'             => get_template_directory() . '/plugins/revslider.zip',
            'required'           => false, 
        ),		
		array(
            'name'               => esc_html__('Redux Framework', 'louris'), 
            'slug'               => 'redux-framework', 
            'required'           => true
        ),			
		array(
            'name'      		 => esc_html__('Contact Form 7', 'louris'),
            'slug'     			 => 'contact-form-7',
            'required' 			 => false
        ),	
        array(
            'name'      		 => esc_html__('Classic Widgets', 'louris'),
            'slug'     			 => 'classic-widgets',
            'required' 			 => false
        ),
		array(
            'name'     			 => esc_html__('WPC Smart Wishlist for WooCommerce', 'louris'),
            'slug'      		 => 'woo-smart-wishlist',
            'required' 			 => false
        ),		
		array(
            'name'     			 => esc_html__('WooCommerce Variation Swatches', 'louris'),
            'slug'      		 => 'variation-swatches-for-woocommerce',
            'required' 			 => false
        ),
    );
    $config = array();
    tgmpa( $plugins, $config );
}