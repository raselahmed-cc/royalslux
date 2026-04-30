<?php
use ElementorWpbingo\Classes\Bwp_Helper;
$id = $this->get_id();
$classes = 'bwp-testimonial ' . esc_html( $layout );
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
					$item_id = esc_attr($item['_id']);
					$image_url = esc_url($item['image']['url']);
					?>
					<div class="swiper-slide testimonial-container elementor-repeater-item-<?php echo $item_id; ?>">
						<div class="testimonial-content">
							<?php if ($item['title_testimonial']) : ?>
								<h2 class="title-testimonial">
									<span><?php echo wp_kses($item['title_testimonial'], 'wpbingo'); ?></span>
								</h2>
							<?php endif; ?>
							

							<?php if ($item['image'] && $item['image']['url']) : ?>
								<div class="content-image">
									<img class="fade-in lazyload" src="<?php echo $image_url; ?>" alt="<?php esc_attr_e('Image Testimonial', 'wpbingo'); ?>">
								</div>
							<?php endif; ?>

							<?php if ($show_rating === 'yes') : ?>
								<div class="rating-wrapper">
									<?php
									$rating = !empty($item['rating_testimonial']) ? intval($item['rating_testimonial']) : 4;
									for ($i = 1; $i <= 5; $i++) : ?>
										<div class="rating-testimonial <?php echo ($i <= $rating) ? 'active' : ''; ?>">
											<span class="bwp-svg-icon">
												<?php louris_get_svg_icon( 'icon-star', true ); ?>
											</span>
										</div>
									<?php endfor; ?>
								</div>
							<?php endif; ?>

							<div class="content-info">
								<?php if ($item['subtitle_testimonial']) : ?>
								<div class="subtitle-testimonial"><span><?php echo wp_kses($item['subtitle_testimonial'], 'wpbingo'); ?></span></div>
								<?php endif; ?>
								<?php if ($item['description_testimonial']) : ?>
									<div class="description-testimonial"><span><?php echo wp_kses($item['description_testimonial'], 'wpbingo'); ?></span></div>
								<?php endif; ?>
								<?php if ($item['name_testimonial']) : ?>
									<div class="name-testimonial"><span><?php echo wp_kses($item['name_testimonial'], 'wpbingo'); ?></span></div>
								<?php endif; ?>

								<?php if ($item['job_testimonial']) : ?>
									<div class="job-testimonial"><span><?php echo wp_kses($item['job_testimonial'], 'wpbingo'); ?></span></div>
								<?php endif; ?>
							</div>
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
