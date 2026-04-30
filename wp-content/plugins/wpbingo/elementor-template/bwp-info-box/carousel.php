<?php
use ElementorWpbingo\Classes\Bwp_Helper;
use Elementor\Icons_Manager;
use Elementor\Control_Media;
$id = $this->get_id();
$classes = 'bwp-info-box ' . esc_html( $layout );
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

if ($settings['info_boxes']) {
	$swiper_id = 'swiper-wrapper-' . uniqid(); 
?>
	<div class="<?php echo trim($classes); ?>">
		<div class="<?php echo esc_attr($swiper_classes); ?>" data-swiper-id="<?php echo esc_attr($id); ?>" data-slider-settings='<?php echo esc_attr($slider_settings_json); ?>'>
			<div id="<?php echo esc_attr($swiper_id); ?>" class="swiper-wrapper">
				<?php foreach ($settings['info_boxes'] as $item) {
					$item_id = esc_attr($item['_id']);
					$link = ! empty( $item['link']['url'] ) ? $item['link']['url'] : '';
					$title_tag = Bwp_Helper::validate_html_tag( $settings['title_html_tag'] );
					$subtitle_tag = Bwp_Helper::validate_html_tag( $settings['sub_title_html_tag'] );
					$migrated = isset( $settings['__fa4_migrated']['selected_icon'] );
					$is_new = empty( $settings['icon'] ) && Icons_Manager::is_migration_allowed();
					?>
					<div class="swiper-slide info-box elementor-repeater-item-<?php echo $item_id; ?> <?php echo $hover_image_style ? 'hover-effect ' . esc_attr($hover_image_style) : ''; ?>">
						<?php 
							if ( isset( $item['link_type'] ) && $item['link_type'] === 'box' && $link ) :
								echo '<a href="'. esc_url( $link ) .'">';
							endif;
						?>
							<?php if ( ! empty( $item['icon'] ) || ( ! empty( $item['selected_icon']['value'] ) && $is_new ) || ! empty( $item['image']['url'] ) ) : ?>
								<div class="info-box-wrapper">
									<?php 
										if ( isset( $item['link_type'] ) && $item['link_type'] === 'icon_image' && $link ) :
											echo '<a href="'. esc_url( $link ) .'">';
										endif;
									?>
										<?php if ( isset( $item['icon_image_type'] ) && 'icon' === $item['icon_image_type'] ) : ?>
											<div class="content-icon <?php echo $hover_icon_animation ? 'elementor-animation-' . esc_attr($hover_icon_animation) : ''; ?>">
												<?php
												if ( $is_new || $migrated ) {
													Icons_Manager::render_icon( $item['selected_icon'], [ 'aria-hidden' => 'true' ] );
												} else { ?>
													<i class="<?php echo esc_attr( $item['icon'] ); ?>" aria-hidden="true"></i>
												<?php } ?>
											</div>
										<?php elseif ( isset( $item['icon_image_type'] ) && 'image' === $item['icon_image_type'] ) :
											$image_url = esc_url($item['image']['url']);
										?>
											<?php if ( ! empty( $item['image']['url'] ) ) : ?>
												<div class="content-image <?php echo $hover_image_animation ? 'elementor-animation-' . esc_attr($hover_image_animation) : ''; ?>">
													<img class="fade-in lazyload" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $item['image'] ) ); ?>">
												</div>
											<?php endif; ?>
										<?php endif; ?>
									<?php
										if ( isset( $item['link_type'] ) && $item['link_type'] === 'icon_image' && $link ) :
											echo '</a>';
										endif;
									?>
								</div>
							<?php endif;?>
							<div class="info-box-content">
								<?php if (!empty($item['title'])) :
									if ( isset( $item['link_type'] ) && $item['link_type'] === 'title' && $link ) :
										echo '<a href="'. esc_url( $link ) .'">';
									endif;
								?>
									<<?php echo esc_html( $title_tag ); ?> class="info-box-title">
										<?php echo wp_kses_post( $item['title'], 'wpbingo' ); ?>
									</<?php echo esc_html( $title_tag ); ?>>
								<?php
									if ( isset( $item['link_type'] ) && $item['link_type'] === 'title' && $link ) :
										echo '</a>';
									endif;
								endif;
								?>

								<?php if (!empty($item['subtitle'])) : ?>
									<<?php echo esc_html( $subtitle_tag ); ?> class="info-box-subtitle">
										<?php echo wp_kses_post( $item['subtitle'], 'wpbingo' ); ?>
									</<?php echo esc_html( $subtitle_tag ); ?>>
								<?php endif; ?>

								<?php if ($item['description']) : ?>
									<div class="info-box-description">
										<?php echo wp_kses_post( $this->parse_text_editor( $item['description'], 'wpbingo' ) ); ?>
									</div>
								<?php endif; ?>

								<?php if (!empty($item['button_text']) || (!empty($item['select_button_icon']) && !empty($item['select_button_icon']['value']))) : ?>
									<a class="bwp-button <?php echo $button_hover_animation ? 'elementor-animation-' . esc_attr($button_hover_animation) : ''; ?> <?php echo esc_attr($hover_button_style); ?>" href="<?php echo $link; ?>">
										<span class="bwp-button-content-wrapper">
											<?php if (!empty($item['button_text'])) : ?>
												<span class="bwp-button-text"><?php echo esc_html($item['button_text']); ?></span>
											<?php endif; ?>
											<?php if (!empty($item['button_icon']) || !empty($item['select_button_icon']['value'])) : ?>
												<div class="bwp-button-icon bwp-align-icon-<?php echo esc_attr($item['button_icon_position']); ?>">
													<?php 
														if ($is_new || $migrated) {
															Icons_Manager::render_icon($item['select_button_icon'], ['aria-hidden' => 'true']);
														} else {
															echo '<i class="' . esc_attr($item['button_icon']) . '" aria-hidden="true"></i>';
														}
													?>
												</div>
											<?php endif; ?>
										</span>
										<?php if ($hover_button_style == 'style_7') : ?><span class="mouse"></span><?php endif; ?>
									</a>
								<?php endif; ?>
							</div>
						<?php
							if ( isset( $item['link_type'] ) && $item['link_type'] === 'box' && $link ) :
								echo '</a>';
							endif;
						?>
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
