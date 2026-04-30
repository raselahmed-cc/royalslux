<?php
use Elementor\Icons_Manager;
$classes = 'bwp-team-member elementor-grid ' . esc_html( $layout );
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
		'link'     => 'link_four'
	]
];
?>
<div class="<?php echo trim($classes); ?>">
	<?php foreach ($settings['list_tab'] as $item) {
		$item_id = esc_attr($item['_id']);
		$image_url = esc_url($item['image']['url']);
		?>
		<div class="team-member-container elementor-repeater-item-<?php echo $item_id; ?>">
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
?>