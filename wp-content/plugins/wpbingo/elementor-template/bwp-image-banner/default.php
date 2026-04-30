<?php 
	$arr = array('br' => array(), 'p' => array(), 'span' => array()); 
	use Elementor\Icons_Manager;
	use ElementorWpbingo\Classes\Bwp_Helper;
	$title_tag = Bwp_Helper::validate_html_tag( $settings['title_html_tag'] );
?>
<div class="bwp-widget-banner">	
	<div class="banner-wrapper <?php echo $hover_image_style ? 'hover-effect ' . esc_attr($hover_image_style) : ''; ?><?php echo ($hover_show_content === 'yes') ? ' hover-show-info' : ''; ?>">
		<?php if(!empty($image)): ?>
			<div class="bwp-image content-image<?php if ($hover_image_animation) { ?> elementor-animation-<?php echo esc_attr($hover_image_animation); } ?>">
				<a href="<?php echo esc_url($link);?>"><img class="fade-in lazyload" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr__("Banner Image","wpbingo"); ?>"></a>
			</div>
		<?php endif;?>
		<?php if ( (!empty($subtitle)) || (!empty($title1)) || (!empty($description)) || (!empty($show_button))) : ?>
			<div class="banner-wrapper-infor">
				<?php if (!empty($subtitle)) : ?>
					<div class="bwp-image-subtitle">
						<?php echo wp_kses($subtitle, $arr); ?>
					</div>	
				<?php endif; ?>

				<?php if (!empty($title1)) : ?>
					<<?php echo esc_html($title_tag); ?> class="title-banner">
						<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses($title1, $arr); ?></a>
					</<?php echo esc_html($title_tag); ?>>
				<?php endif; ?>

				<?php if (!empty($description)) : ?>
					<div class="bwp-image-description">					
						<?php echo wp_kses_post($editor_content); ?>		
					</div>
				<?php endif; ?>	

				<?php if (!empty($show_button === 'yes')) : ?>
					<div class="button-wrapper">
						<a class="bwp-button <?php echo esc_attr($hover_button_style); ?><?php echo $button_hover_animation ? ' elementor-animation-' . esc_attr($button_hover_animation) : ''; ?>" href="<?php echo esc_url($link); ?>">
							<span class="bwp-button-content-wrapper">
								<span class="bwp-button-text"><?php echo esc_html($button_text); ?></span>
								<?php if (!empty($settings['icon']) || !empty($settings['selected_icon']['value'])) : ?>
									<div class="bwp-button-icon bwp-align-icon-<?php echo esc_attr($button_icon_position); ?>">
										<?php
										if ($is_new || $migrated) {
											Icons_Manager::render_icon($icon_svg);
										} else {
											echo '<i class="' . esc_attr($icon) . '" aria-hidden="true"></i>';
										}
										?>
									</div>
								<?php endif; ?>
							</span>
							<?php if (!empty($hover_button_style) && $hover_button_style === 'style_7') echo '<span class="mouse"></span>'; ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
