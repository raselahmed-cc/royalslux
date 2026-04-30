<?php
use ElementorWpbingo\Classes\Bwp_Helper;
$id = $this->get_id();
$widget_id = isset( $widget_id ) ? $widget_id : 'bwp_woo_slider_'.rand().time();
$classes = 'bwp-product-list ' . esc_html( $layout );
$slider_settings = method_exists($this, 'get_slider_settings') ? $this->get_slider_settings() : [];
$slider_settings_json = json_encode($slider_settings);
$swiper_classes = 'bwp-swiper-slider swiper';
if (!empty($settings['arrows_type'])) {
    $swiper_classes .= ' swiper-container-arrows-' . esc_attr($settings['arrows_type']);
}
if (!empty($settings['dots_position'])) {
    $swiper_classes .= ' swiper-container-wrap-dots-' . esc_attr($settings['dots_position']);
} elseif (!empty($settings['pagination_type']) && 'fraction' === $settings['pagination_type']) {
    $swiper_classes .= ' swiper-container-wrap-dots-outside';
}
do_action( 'before' ); 
if ( $list -> have_posts() ){ 
	$swiper_id = 'swiper-wrapper-' . uniqid();
?>
	<div id="<?php echo $widget_id; ?>" class="<?php echo trim($classes); ?>">
		<div class="<?php echo esc_attr($swiper_classes); ?>" data-swiper-id="<?php echo esc_attr($id); ?>" data-slider-settings='<?php echo esc_attr($slider_settings_json); ?>'>
			<div id="<?php echo esc_attr($swiper_id); ?>" class="swiper-wrapper products-list grid">	
				<?php while($list->have_posts()): $list->the_post();global $product, $post, $wpdb, $average; ?>
					<div class="swiper-slide item-product">
						<?php
							$template_path = WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product' . esc_attr($style_product) . '.php';
							if (file_exists($template_path)) {
								include($template_path);
							} else {
								include(WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product.php');
							}
						?>
					</div>
				<?php endwhile; wp_reset_postdata();?>
			</div>
			<?php
				Bwp_Helper::render_arrows($this);
				Bwp_Helper::render_dots($this);
				Bwp_Helper::render_scrollbar($this);
			?>
		</div>
	</div>
<?php }?>