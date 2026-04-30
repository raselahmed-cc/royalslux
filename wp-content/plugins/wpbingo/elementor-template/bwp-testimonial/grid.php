<?php
use ElementorWpbingo\Classes\Bwp_Helper;
$classes = 'bwp-testimonial elementor-grid ' . esc_html( $layout );
$title_tag = Bwp_Helper::validate_html_tag( $settings['title_html_tag'] );

if ($settings['list_tab']) {
?>
	<div class="<?php echo trim($classes); ?>">
		<?php foreach ($settings['list_tab'] as $item) {
			$item_id = esc_attr($item['_id']);
			$image_url = esc_url($item['image']['url']);
			?>
			<div class="testimonial-container elementor-repeater-item-<?php echo $item_id; ?>">
				<div class="testimonial-content">
					<?php if ($item['title_testimonial']) : ?>
						<<?php echo esc_html( $title_tag ); ?> class="title-testimonial">
							<?php echo wp_kses_post( $item['title_testimonial'], 'wpbingo' ); ?>
						</<?php echo esc_html( $title_tag ); ?>>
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

					<?php if ($item['description_testimonial']) : ?>
						<div class="description-testimonial"><span><?php echo wp_kses($item['description_testimonial'], 'wpbingo'); ?></span></div>
					<?php endif; ?>

					<?php if ($item['subtitle_testimonial']) : ?>
						<div class="subtitle-testimonial"><span><?php echo wp_kses($item['subtitle_testimonial'], 'wpbingo'); ?></span></div>
					<?php endif; ?>

					<?php if ($item['name_testimonial']) : ?>
						<div class="name-testimonial"><span><?php echo wp_kses($item['name_testimonial'], 'wpbingo'); ?></span></div>
					<?php endif; ?>

					<?php if ($item['job_testimonial']) : ?>
						<div class="job-testimonial"><span><?php echo wp_kses($item['job_testimonial'], 'wpbingo'); ?></span></div>
					<?php endif; ?>
				</div>
			</div>
		<?php } ?>
	</div>
<?php 
}
?>