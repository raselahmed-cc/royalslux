<?php
function louris_check_theme_options() {
    // check default options
    $louris_settings = louris_global_settings();
    ob_start();
    $options = ob_get_clean();
    $louris_default_settings = json_decode($options, true);
    foreach ($louris_default_settings as $key => $value) {
        if (is_array($value)) {
            foreach ($value as $key1 => $value1) {
                if ($key1 != 'google' && (!isset($louris_settings[$key][$key1]) || !$louris_settings[$key][$key1])) {
                    $louris_settings[$key][$key1] = $louris_default_settings[$key][$key1];
                }
            }
        } else {
            if (!isset($louris_settings[$key])) {
                $louris_settings[$key] = $louris_default_settings[$key];
            }
        }
    }
    return $louris_settings;
}
function louris_options_hover_style() {
    return array(
		"1" => array('alt' => esc_html__("Icons On Hover", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/style_1.jpg'),
        "2" => array('alt' => esc_html__("Quick View Button", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/style_2.jpg'),
        "3" => array('alt' => esc_html__("Add to cart Button", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/style_3.jpg'),
        "4" => array('alt' => esc_html__("Wishlists Icon", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/style_4.jpg'),
        "5" => array('alt' => esc_html__("Quick Shop Light", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/style_5.jpg'),
    );
}
function louris_options_layouts() {
    return array(
        "full" => array('alt' => esc_html__("Without Sidebar", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/page_full.jpg'),
        "left" => array('alt' => esc_html__("Left Sidebar", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/page_full_left.jpg'),
        "right" => array('alt' => esc_html__("Right Sidebar", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/layouts/page_full_right.jpg')
    );
}
function louris_options_loading_effect() {
	return array(
		"loading-effect-1" => array('alt' => esc_html__("Skeleton", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/effects/loading_1.gif'),
        "loading-effect-2" => array('alt' => esc_html__("Infinity", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/effects/loading_2.gif'),
        
    );
}
function louris_options_banners_effect() {
	$banners_effects = array();
	for ($i = 1; $i <= 12; $i++) {
		$banners_effects['banners-effect-'.$i] =  array('alt' => esc_html__("Banner Effect", 'louris'), 'img' => get_template_directory_uri().'/inc/admin/theme_options/effects/banner-effect.png');
	}
    return $banners_effects;
}
if(!function_exists('louris_get_footers')) :
	function louris_get_footers() {
		$footer = array();
		$footers = get_posts( array('posts_per_page'=>-1,
							'post_type'=>'bwp_footer',
							'orderby'          => 'name',
							'order'            => 'ASC'
					) );
		foreach ($footers as  $key=>$value) {
			$footer[$value->ID] = array('title' => $value->post_title, 'img' => get_template_directory_uri().'/inc/admin/theme_options/footers/'.$value->post_name.'.jpg');
		}
		return $footer;
	}
endif;
function louris_ct_category_view_mode() {
    return array(
        "grid" => esc_html__("Grid", 'louris'),
        "list" => esc_html__("List", 'louris')
    );
}