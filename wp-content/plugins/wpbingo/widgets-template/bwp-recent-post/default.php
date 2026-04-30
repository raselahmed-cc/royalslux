<?php
	if($category){				
		$args = array(
			'post_type' => 'post',
			'category_name' => $category, 
			'posts_per_page' => $limit
		);
	}else{
		$args = array(
			'post_type' => 'post',
			'posts_per_page' => $limit
		);				
	}
	$query = new WP_Query($args);
	$post_count = $query->post_count; 
?>
<?php if($query->have_posts()):?>
<div class="bwp-recent-post <?php echo esc_attr($layout); ?>">
	<div class="block">
		<?php if(isset($title1) && $title1) { ?>
			<h2 class="widget-title"><?php echo esc_html($title1); ?></h2>
		<?php } ?>
		<div class="block_content">
			<div id="<?php echo esc_attr($tag_id); ?>" class="bwp-swiper-slider swiper" data-slides-per-view-lg="1" data-slides-per-view-md="1" data-slides-per-view-sm="1" data-slides-per-view-xs="1">
				<div class="swiper-wrapper">
					<?php while($query->have_posts()):$query->the_post(); ?>
						<div <?php post_class( 'post-grid swiper-slide' ); ?>>					
							<div class="post-image">
								<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true">
								<?php
									if( has_post_thumbnail() ) :
										the_post_thumbnail( 'phavi-thumbnails-6', array( 'alt' => get_the_title() ) );
									else :
										echo '<img src="' . esc_url( get_template_directory_uri() . '/images/placeholder.jpg' ) . '" alt="' . get_the_title() . '">';
									endif;
								?>
								</a>
							</div>
							<div class="post-content">
								<?php wpbingo_posted_on2(); ?>
								<h2 class="entry-title"><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h2>
								<div class="post-content"><?php echo wpbingo_get_excerpt( $length, false ); ?></div>
							</div>
						</div>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
				<?php echo get_swiper_pagination(); ?>
			</div>
		</div>
	</div>
</div>
<?php endif;?>