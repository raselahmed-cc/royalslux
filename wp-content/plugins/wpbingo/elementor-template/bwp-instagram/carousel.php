<?php
use ElementorWpbingo\Classes\Bwp_Helper;
$id = $this->get_id();
$classes = 'bwp-instagram ' . esc_html( $layout );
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

if ($settings['list_tab']) {
	$swiper_id = 'swiper-wrapper-' . uniqid(); 
?>
	<div class="<?php echo trim($classes); ?>">
		<div class="<?php echo esc_attr($swiper_classes); ?>" data-swiper-id="<?php echo esc_attr($id); ?>" data-slider-settings='<?php echo esc_attr($slider_settings_json); ?>'>
			<div id="<?php echo esc_attr($swiper_id); ?>" class="swiper-wrapper">
				<?php foreach ($settings['list_tab'] as $item) {
					?>
					<div class="swiper-slide <?php echo $hover_image_style ? 'hover-effect ' . esc_attr($hover_image_style) : ''; ?>">
						<div class="content-image image-instagram <?php echo $hover_image_animation ? 'elementor-animation-' . esc_attr($hover_image_animation) : ''; ?>">
							<a class="instagram<?php if (!empty($item['show_like_comment'])) echo ' show-like-comment'; ?>" href="<?php echo esc_url($item['link_instagram']); ?>" target="_blank">
								<img class="fade-in lazyload" src="<?php echo esc_url($item['image']['url']); ?>" alt="<?php echo esc_attr__('Image Instagram','wpbingo'); ?>">
								<?php if( $item['like_instagram'] || $item['comment_instagram'] ){ ?>
									<div class="like-comment">
										<?php if( $item['like_instagram'] && $item['like_instagram'] ){ ?>
											<span class="likes-instagram">
												<span><?php echo esc_html($item['like_instagram']); ?></span>
											</span>
										<?php } ?>
										<?php if( $item['comment_instagram'] && $item['comment_instagram'] ){ ?>
											<span class="comment-instagram">
												<span><?php echo esc_html($item['comment_instagram']); ?></span>
											</span>
										<?php } ?>
									</div>
								<?php } ?>
								<span class="bwp-svg-icon">
									<?php louris_get_svg_icon( 'icon-instagram', true ); ?>
								</span>
							</a>
						</div>
					</div>
				<?php } ?>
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
