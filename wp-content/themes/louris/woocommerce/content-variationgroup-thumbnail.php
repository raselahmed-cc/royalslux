<?php 
global $post, $woocommerce, $product;
$variation_id = $product->get_id(); 
$image = get_post_meta( $variation_id, '_variation_images', true );
$image_urls = explode(";", $image);
$variation = wc_get_product( $variation_id );
$image_feature_url = wp_get_attachment_image_url( $variation->get_image_id(), 'full' );
$columns = 	louris_image_single_product()->product_count_thumb;
?>
<?php if(louris_image_single_product()->product_layout_thumb == "grid_sticky"){ ?>
	<div class="content-thumbnail-scroll">
		<div class="image-thumbnail bwp-swiper-thumbs swiper"
			<?php if (louris_image_single_product()->direction === "horizontal") : ?>
				data-thumbs-per-view="<?php echo esc_attr($columns); ?>"
			<?php endif; ?>
			<?php echo esc_attr(louris_image_single_product()->class_data_image); ?>>
			<div class="swiper-wrapper">
				<div class="swiper-slide img-thumbnail">
					<span class="img-thumbnail-scroll">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</span>
				</div>
				<?php
				if($image){
					foreach ($image_urls as $url) { 
					?>
					<div class="swiper-slide img-thumbnail">
						<span class="img-thumbnail-scroll">
							<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
						</span>
					</div>
					<?php }
				}
				?>
			</div>
		</div>
	</div>
<?php }elseif(louris_image_single_product()->product_layout_thumb == "full_width"){ ?>
	<div class="content-thumbnail-scroll">
		<div class="image-thumbnail bwp-swiper-thumbs swiper"
			<?php if (louris_image_single_product()->direction === "horizontal") : ?>
				data-thumbs-per-view="<?php echo esc_attr($columns); ?>"
			<?php endif; ?>
			<?php echo esc_attr(louris_image_single_product()->class_data_image); ?>>
			<div class="swiper-wrapper">
				<div class="swiper-slide img-thumbnail">
					<span class="img-thumbnail-scroll">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</span>
				</div>
				<?php
				if($image){
					foreach ($image_urls as $url) { 
					?>
					<div class="swiper-slide img-thumbnail">
						<span class="img-thumbnail-scroll">
							<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
						</span>
					</div>
					<?php }
				}
				?>
			</div>
		</div>
	</div>
<?php }else{ ?>
	<div class="content-thumbnail-scroll">
		<div class="image-thumbnail bwp-swiper-thumbs swiper"
			<?php if (louris_image_single_product()->direction === "horizontal") : ?>
				data-thumbs-per-view="<?php echo esc_attr($columns); ?>"
			<?php endif; ?>
			<?php echo esc_attr(louris_image_single_product()->class_data_image); ?>>
				<div class="swiper-wrapper">
					<div class="img-thumbnail swiper-slide">
						<span class="img-thumbnail-scroll">
							<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
						</span>
					</div>
				
				<?php
				if($image){
					foreach ($image_urls as $url) { 
					?>
					<div class="img-thumbnail swiper-slide">
						<span class="img-thumbnail-scroll">
							<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
						</span>
					</div>
					<?php }
				}
				?>
			</div>
		</div>	
	</div>
<?php } ?>