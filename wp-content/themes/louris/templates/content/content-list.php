<?php 
	global $instance;
	$format = get_post_format();
?>
<div class="list-post">
    <article id="post-<?php esc_attr(the_ID()); ?>" <?php post_class(); ?>>
		<?php if( empty($format) || $format == 'image' || $format == 'quote') : ?>	
			<?php if ( get_the_post_thumbnail() ){?>
			<div class="entry-thumb single-thumb">
				<a class="post-thumbnail" href="<?php echo esc_url(get_permalink()); ?>" title="<?php the_title_attribute(); ?>">
					<?php the_post_thumbnail( 'louris-full-width' )?>				
				</a>
				<?php if( bwp_category_post()){ ?>
					<div class="post-categories">
						<a href="<?php echo esc_url(bwp_category_post()->cat_link);?>"><span><?php echo esc_html(bwp_category_post()->name); ?></span></a>
					</div>
				<?php } ?>
			</div>		
			<?php } ?>
		<?php elseif( $format == 'video' || $format == 'audio' ) : ?>
			<?php if ( get_the_post_thumbnail() ){?>
			<div class="entry-thumb single-thumb">
				<a class="post-thumbnail" href="<?php echo esc_url(get_permalink()); ?>" title="<?php echo the_title_attribute(); ?>">
					<?php the_post_thumbnail( 'louris-full-width', array( 'alt' => get_the_title() ) );	?>      
				</a>
				<?php if( bwp_category_post()){ ?>
					<div class="post-categories">
						<a href="<?php echo esc_url(bwp_category_post()->cat_link);?>"><span><?php echo esc_html(bwp_category_post()->name); ?></span></a>
					</div>
				<?php } ?> 
			</div>
			<?php } ?>
		<?php elseif( $format == 'gallery' ) : 
			$ids = "";	
			if(preg_match_all('/\[gallery(.*?)?\]/', get_the_content(), $matches)){
				$attrs = array();
					if (count($matches[1])>0){
						foreach ($matches[1] as $m){
							$attrs[] = shortcode_parse_atts($m);
						}
					}
					if (count($attrs)> 0){
						foreach ($attrs as $attr){
							if (is_array($attr) && array_key_exists('ids', $attr)){
								$ids = $attr['ids'];
								break;
							}
						}
					}
				?>
				<?php if($ids){ ?>
				<div class="entry-thumb">
					<div id="gallery_slider_<?php echo esc_attr($post->ID); ?>" class="gallery-slider">	
						<div class="bwp-swiper-slider swiper" data-loop="true" data-slides-per-view-lg="1" data-slides-per-view-md="1" data-slides-per-view-sm="1" data-slides-per-view-xs="1">
							<div class="swiper-wrapper">
								<?php
									if($ids){
										$ids = explode(',', $ids);						
										foreach ( $ids as $i => $id ){ ?>
											<div class="swiper-slide item">
												<?php echo wp_get_attachment_image($id, 'louris-full-width'); ?>
											</div>
										<?php }	
									}
								?>
							</div>
							<?php echo get_swiper_navigation(); ?>
						</div>
					</div>
					<?php if( bwp_category_post()){ ?>
						<div class="post-categories">
							<a href="<?php echo esc_url(bwp_category_post()->cat_link);?>"><span><?php echo esc_html(bwp_category_post()->name); ?></span></a>
						</div>
					<?php } ?>
				</div>
				<?php }
			} ?>			
		<?php endif; ?>			
		<div class="post-content">
			<?php louris_posted_on_2(); ?>
			<?php if ( is_sticky() && is_home() && ! is_paged() ) { ?>
				<span class="sticky-post<?php if ( get_the_post_thumbnail() ){?> have-thumbnail<?php } ?>"><?php echo esc_html__( 'Featured', 'louris' ) ?></span>
			<?php } ?>
			<h3 class="entry-title"><a href="<?php echo esc_url(get_permalink()) ?>"><?php echo the_title(); ?></a></h3>
			<?php
        		if (louris_get_config('blog-excerpt')) {
                    echo louris_get_excerpt( louris_get_config('list-blog-excerpt-length',70), true);
                }
			?>
    	</div>	
    </article><!-- #post-## -->
</div>