<?php use Elementor\Icons_Manager; ?>
<div class="bwp-widget-video">
	<?php if($image): ?>
		<div class="bg-video">		
			<div class="video-wrapper videos">
				<div class="bwp-image">
					<div class="videoThumb">
						<img class="img-responsive" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr__("Image Video","wpbingo"); ?>" />
					</div>
				</div>
			</div>
		</div>
	<?php endif;?>
	<?php if($link): ?>
	<div class="content">
		<div class="video-button"> 
			<?php
				$youtube_id = louris_get_youtube_video_id($link);
				$vimeo_id = louris_get_vimeo_video_id($link);
				$url_video = "#";
				if($youtube_id){
					$url_video = "https://www.youtube.com/embed/".esc_attr($youtube_id);
				}elseif($vimeo_id){
					$url_video = "https://player.vimeo.com/video/".esc_attr($vimeo_id);
				}
			?>
			<div class="bwp-video modal" data-src="<?php echo esc_attr($url_video); ?>">
				<div class="button-video button-<?php echo esc_attr($layout); ?>" <?php if (!empty($show_button_image)) echo 'style="background-image: url(\'' . esc_url($image_button) . '\');"'; ?>>
					<?php if (empty($settings['icon']) && empty($settings['selected_icon']['value'])) : ?>
						<div class="icon">
							<svg width="20" height="23" viewBox="0 0 20 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M19.4607 10.5561L1.61655 0.145974C1.10126 -0.154565 0.441933 0.0237819 0.1445 0.544896C0.0498021 0.710215 7.69466e-06 0.897996 7.69466e-06 1.08892V21.9092C-0.00221527 22.5094 0.4775 22.9977 1.07148 23C1.2631 23.0009 1.45116 22.9497 1.61655 22.8522L19.4607 12.442C19.976 12.1415 20.1529 11.4753 19.8551 10.9546C19.7604 10.7888 19.6243 10.6514 19.4607 10.5561ZM1.4227 21.3055V1.69269L18.2323 11.4991L1.4227 21.3055Z" fill="black"/>
							</svg>
						</div>
					<?php else : ?>
						<div class="icon">
							<?php
							if ($is_new || $migrated) {
								Icons_Manager::render_icon($icon_svg);
							} else {
								echo '<i class="' . esc_attr($icon) . '" aria-hidden="true"></i>';
							}
							?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<div class="content-video modal fade" id="myModal">
				<div class="remove-show-modal"></div>
				<div class="modal-dialog modal-dialog-centered">
					<div class="close-video"></div>
					<?php if($youtube_id){ ?>
						<iframe id="video" src="https://www.youtube.com/embed/<?php echo esc_attr($youtube_id); ?>" title="<?php echo esc_html__("YouTube video player","wpbingo"); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
					<?php }elseif($vimeo_id){?>
						<iframe id="video" src="https://player.vimeo.com/video/<?php echo esc_attr($vimeo_id); ?>"  frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
	<?php endif;?>
</div>
