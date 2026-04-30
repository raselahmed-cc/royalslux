<?php
use ElementorWpbingo\Classes\Bwp_Helper;
$id = $this->get_id();
$classes = 'bwp-brand ' . esc_html( $layout );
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
if (!empty($category) && !is_array($category)) {
    $category = explode(',', $category);
}

if (!empty($category)) {
	$swiper_id = 'swiper-wrapper-' . uniqid(); 
	$term_brands = array_map('trim', $category);
?>
	<div class="<?php echo trim($classes); ?>">
		<div class="<?php echo esc_attr($swiper_classes); ?>" data-swiper-id="<?php echo esc_attr($id); ?>" data-slider-settings='<?php echo esc_attr($slider_settings_json); ?>'>
			<div id="<?php echo esc_attr($swiper_id); ?>" class="swiper-wrapper">
				<?php foreach ($term_brands as $term_brand): 
					$term = get_term_by('slug', $term_brand, 'product_brand');
					if ($term):
						$thumb_id = get_term_meta($term->term_id, 'thumbnail_id', true);
						$thumb = wp_get_attachment_url( $thumb_id );
						$thumbnail = !empty($thumb) ? esc_url($thumb) : get_template_directory_uri() . "/assets/images/placeholder.jpg";
					?>
					<div class="swiper-slide item-image">
						<a href="<?php echo esc_url(get_term_link($term->term_id, 'product_brand')); ?>">
							<img class="<?php echo $image_hover ? 'elementor-animation-' . esc_attr($image_hover) : ''; ?>" src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($term->name); ?>">
						</a>
					</div>
				<?php endif; endforeach; ?>
			</div>
			<?php
				Bwp_Helper::render_arrows($this);
				Bwp_Helper::render_dots($this);
				Bwp_Helper::render_scrollbar($this);
			?>
		</div>
	</div>
<?php 
}
?>
