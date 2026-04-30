<?php
	use Elementor\Icons_Manager;
	use ElementorWpbingo\Classes\Bwp_Helper;
	$classes = 'bwp-recent-post elementor-grid ' . esc_html( $layout );
	$title_tag = Bwp_Helper::validate_html_tag( $settings['title_html_tag'] );
?>
<?php if($query->have_posts()):?>
	<div class="<?php echo trim($classes); ?>">
		<?php while($query->have_posts()):$query->the_post(); ?>
			<div class="elementor-grid-item">
				<div class="post-inner <?php echo $hover_image_style ? 'hover-effect ' . esc_attr($hover_image_style) : ''; ?>">
					<div class="content-image post-image <?php echo $hover_image_animation ? 'elementor-animation-' . esc_attr($hover_image_animation) : ''; ?>">
						<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true">
							<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'post-thumbnail', array( 'class' => 'fade-in lazyload', 'loading' => 'eager' ), array( 'alt' => get_the_title() ) );
								} else {
									echo '<img class="fade-in lazyload" src="' . esc_url( get_template_directory_uri() . '/images/placeholder.jpg' ) . '" alt="' . get_the_title() . '">';
								}
							?>
						</a>
					</div>
					<div class="post-content">
						<div class="content-categories_posted">
							<?php if(isset($show_categories) && $show_categories) : ?>
								<?php if( bwp_category_post()){ ?>
									<div class="post-categories">
										<a href="<?php echo esc_url(bwp_category_post()->cat_link);?>"><?php echo esc_html(bwp_category_post()->name); ?></a>
									</div>
								<?php } ?>
							<?php endif;?>
							<?php if(isset($show_posting_time) && $show_posting_time) : ?>
								<?php wpbingo_posted_on2(); ?>
							<?php endif;?>
						</div>
						<<?php echo esc_html( $title_tag ); ?> class="entry-title">
							<a href="<?php the_permalink() ?>"><?php the_title() ?></a>
						</<?php echo esc_html( $title_tag ); ?>>
						<?php if(isset($show_content_meta) && $show_content_meta) : ?>
							<div class="entry-by entry-meta">
								<?php if (louris_get_config('archives-author')) { ?>
									<div class="entry-author">
										<span class="entry-meta-link"><i class="feather-user"></i><?php echo esc_html__("By : ","wpbingo"); ?><?php echo the_author_posts_link(); ?></span>
									</div>
								<?php } ?>
								<div class="comments-link">
									<i class="feather-message-square"></i>
									<a href="<?php echo esc_attr('#respond'); ?>" >
										<?php 
										$comment_count =  wp_count_comments(get_the_ID())->total_comments;
										if($comment_count > 0) {
										?>
											<?php if($comment_count == 1){?>
												<?php echo esc_attr($comment_count) .'<span>'. esc_html__(' Comment', 'wpbingo').'</span>'; ?>
											<?php }else{ ?>
												<?php echo esc_attr($comment_count) .'<span>'. esc_html__(' Comments', 'wpbingo').'</span>'; ?>
											<?php } ?>
										<?php }else{ ?>
											<?php echo esc_attr($comment_count) .'<span>'. esc_html__(' Comments', 'wpbingo').'</span>'; ?>
										<?php } ?>
									</a>
								</div>
							</div>
						<?php endif;?>
						<?php if(isset($show_excerpt) && $show_excerpt) : ?>
							<?php echo wpbingo_get_excerpt( $length, false ); ?>
						<?php endif;?>
						<?php if(isset($show_button) && $show_button) : ?>
							<a class="bwp-button <?php echo esc_attr($hover_button_style) ?><?php if ($button_hover_animation) { ?>elementor-animation-<?php echo esc_attr($button_hover_animation); } ?>" href="<?php the_permalink(); ?>">
								<span class="bwp-button-content-wrapper">
									<span class="bwp-button-text"><?php echo ($label); ?></span>
									<?php if ( ! empty( $settings['icon'] ) || ! empty( $settings['selected_icon']['value'] ) ) : ?>
										<div class="bwp-button-icon bwp-align-icon-<?php echo esc_attr($button_icon_position);?>">
											<?php
												if ( $is_new || $migrated ) {
													Icons_Manager::render_icon( $icon_svg );
												} else {
													echo '<i class="' . esc_attr( $icon ) . '" aria-hidden="true"></i>';
												}
											?>
										</div>
									<?php endif; ?>
								</span>
								<?php if(!empty($hover_button_style == 'style_7')) echo ' <span class="mouse"></span>'; ?>
							</a>
						<?php endif;?>
					</div>
				</div>
			</div>
		<?php endwhile; wp_reset_postdata(); ?>
	</div>
<?php endif;?>