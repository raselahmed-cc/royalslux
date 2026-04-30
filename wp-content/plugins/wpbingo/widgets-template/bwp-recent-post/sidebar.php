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
	$j = 1;	
?>
<?php if($query->have_posts()):?>
<div class="bwp-recent-post <?php echo esc_attr($layout); ?>">
	<div class="block">
		<?php if(isset($title1) && $title1) { ?>
			<h2 class="widget-title"><?php echo esc_html($title1); ?></h2>
		<?php } ?>
		<div class="block_content">
			<div id="<?php echo esc_attr($tag_id); ?>">
				<?php while($query->have_posts()):$query->the_post(); ?>
					<div <?php post_class( 'post-grid' ); ?>>
						<div class="item">
							<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true">
								<?php
									if( has_post_thumbnail() ) :
										the_post_thumbnail( 'louris-blog-sidebar', array( 'alt' => get_the_title() ) );
									else :
										echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/placeholder.jpg' ) . '" alt="' . get_the_title() . '">';
									endif;
								?>
							</a>
							<div class="post-content">
								<?php wpbingo_posted_on2(); ?>
								<h2 class="entry-title"><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h2> 	 
							</div>
						</div>
					</div><!-- #post-## -->	
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</div>
</div>
<?php endif;?>