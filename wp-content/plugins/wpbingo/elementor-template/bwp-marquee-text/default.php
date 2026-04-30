<?php 
	use Elementor\Icons_Manager;
?>
<div class="wpbingo-marquee-text-widget">
	<div class="wpbingo-marquee-text" <?php echo $this->get_render_attribute_string('marquee-text'); ?>>
		<?php foreach ($settings['wpbingo_marquee_item_strings'] as $marquee_string) : ?>
			<a class="wpbingo-marquee-text-item" href="<?php echo esc_url($marquee_string['wpbingo_marquee_link']['url']); ?>">
				<?php if ( ! empty( $marquee_string['wpbingo_marquee_item'] ) ) : ?>
					<span><?php echo wp_kses($marquee_string['wpbingo_marquee_item'], true); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $marquee_string['icon'] ) || ! empty( $marquee_string['selected_icon']['value'] ) ) : ?>
					<div class="icon">
						<?php
							if ( isset( $marquee_string['selected_icon']['value'] ) ) {
								Icons_Manager::render_icon( $marquee_string['selected_icon'] );
							} else {
								echo '<i class="' . esc_attr( $marquee_string['icon'] ) . '" aria-hidden="true"></i>';
							}
						?>
					</div>
				<?php endif; ?>
			</a>
		<?php endforeach; ?>
	</div>
</div>
