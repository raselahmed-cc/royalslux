<?php
	$classes = 'bwp-instagram elementor-grid ' . esc_html( $layout );
?>
<div class="<?php echo trim($classes); ?>">
	<?php foreach ($settings['list_tab'] as $item){ ?>
		<div class="image-instagram">
			<a class="instagram<?php if (!empty($item['show_like_comment'])) echo ' show-like-comment'; ?>" href="<?php echo esc_url($item['link_instagram']); ?>" target="_blank">
				<img class="fade-in lazyload" src="<?php echo esc_url($item['image']['url']); ?>" alt="<?php echo esc_attr__('Image Instagram','wpbingo'); ?>">
				<?php if( $item['like_instagram'] || $item['comment_instagram'] ){ ?>
					<div class="like-comment">
						<?php if( $item['like_instagram'] && $item['like_instagram'] ){ ?>
							<span class="likes-instagram">
								<span><?php echo esc_html($item['like_instagram']); ?></span>
							</span>
						<?php } ?>
						<?php if( $item['comment_instagram'] && $item['comment_instagram'] ){ ?>
							<span class="comment-instagram">
								<span><?php echo esc_html($item['comment_instagram']); ?></span>
							</span>
						<?php } ?>
					</div>
				<?php } ?>
			</a>
		</div>
	<?php } ?>
</div>