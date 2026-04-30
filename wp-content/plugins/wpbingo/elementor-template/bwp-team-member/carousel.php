<?php
use ElementorWpbingo\Classes\Bwp_Helper;
use Elementor\Icons_Manager;
$id = $this->get_id();
$classes = 'bwp-team-member ' . esc_html( $layout );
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
$icons = [
	[
		'icon_svg' => 'selected_icon_one',
		'icon'     => 'icon_one',
		'link'     => 'link_one',
	],
	[
		'icon_svg' => 'selected_icon_two',
		'icon'     => 'icon_two',
		'link'     => 'link_two',
	],
	[
		'icon_svg' => 'selected_icon_three',
		'icon'     => 'icon_three',
		'link'     => 'link_three',
	],
	[
		'icon_svg' => 'selected_icon_four',
		'icon'     => 'icon_four',
		'link'     => 'link_four',
	],
];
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
					<div class="swiper-slide team-member-container elementor-repeater-item-<?php echo $item_id; ?>">
						<div class="team-member-content">
							<?php if ($item['image'] && $item['image']['url']) : ?>
								<div class="content-image">
									<img class="fade-in lazyload" src="<?php echo $image_url; ?>" alt="<?php esc_attr_e('Image Team Member', 'wpbingo'); ?>">
									<?php if($show_social === 'yes') { ?>
										<div class="social-icons">
											<?php
												foreach ( $icons as $icon_data ) {
													$icon_svg = !empty($item[$icon_data['icon_svg']]['value']) ? $item[$icon_data['icon_svg']] : null;
													$icon = !empty($item[$icon_data['icon']]) ? $item[$icon_data['icon']] : null;
													$link = !empty($item[$icon_data['link']]) ? esc_url($item[$icon_data['link']]) : '#';
											
													if ( $icon || $icon_svg ) :
														echo '<a href="' . $link . '" target="_blank" rel="noopener noreferrer">';
															if ( $is_new_one || $migrated_one ) :
																Icons_Manager::render_icon( $icon_svg, [ 'aria-hidden' => 'true' ] );
															else :
																echo '<i class="' . esc_attr($icon) . '" aria-hidden="true"></i>';
															endif;
														echo '</a>';
													endif;
												}
											?>
										</div>
									<?php } ?>
								</div>
							<?php endif; ?>

							<?php if ($item['name_team_member']) : ?>
								<div class="name-team-member"><span><?php echo wp_kses($item['name_team_member'], 'wpbingo'); ?></span></div>
							<?php endif; ?>

							<?php if ($item['job_team_member']) : ?>
								<div class="job-team-member"><span><?php echo wp_kses($item['job_team_member'], 'wpbingo'); ?></span></div>
							<?php endif; ?>

							<?php if ($item['description_team_member']) : ?>
								<div class="description-team-member"><span><?php echo wp_kses($item['description_team_member'], 'wpbingo'); ?></span></div>
							<?php endif; ?>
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
