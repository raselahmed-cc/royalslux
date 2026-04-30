<?php 
global $post, $woocommerce, $product;
$variation_id = $product->get_id(); 
$image = get_post_meta( $variation_id, '_variation_images', true );
$image_urls = explode(";", $image);
$variation = wc_get_product( $variation_id );
$image_feature_url = wp_get_attachment_image_url( $variation->get_image_id(), 'full' );
$product_layout_thumb = get_query_var('product_layout_thumb', 'scroll');
?>
<?php if($product_layout_thumb == "grid_sticky"){ ?>
	<div class="image-additional bwp-swiper-slider swiper">
		<div class="swiper-wrapper">
			<div class="swiper-slide img-thumbnail">
				<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($image_feature_url);?>">
					<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
				</a>
			</div>
			<?php
			if($image){
				foreach ($image_urls as $url) { 
				?>
				<div class="swiper-slide img-thumbnail">
					<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($url);?>">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</a>
				</div>
				<?php }
			}
			?>
		</div>
		<?php echo get_swiper_navigation(); ?>
	</div>
<?php }elseif($product_layout_thumb == "one_column"){ ?>
	<div class="image-additional bwp-swiper-slider swiper">
		<div class="swiper-wrapper">
			<div class="swiper-slide img-thumbnail">
				<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($image_feature_url);?>">
					<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
				</a>
			</div>
			<?php
			if($image){
				foreach ($image_urls as $url) { 
				?>
				<div class="swiper-slide img-thumbnail">
					<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($url);?>">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</a>
				</div>
				<?php }
			}
			?>
		</div>
		<?php echo get_swiper_navigation(); ?>
	</div>
<?php }elseif($product_layout_thumb == "two_column"){ ?>
	<div class="image-additional bwp-swiper-slider swiper">
		<div class="swiper-wrapper">
			<div class="swiper-slide img-thumbnail">
				<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($image_feature_url);?>">
					<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
				</a>
			</div>
			<?php
			if($image){
				foreach ($image_urls as $url) { 
				?>
				<div class="swiper-slide img-thumbnail">
					<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($url);?>">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</a>
				</div>
				<?php }
			}
			?>
		</div>
		<?php echo get_swiper_navigation(); ?>
	</div>
<?php }elseif($product_layout_thumb == "lagre_gallery"){ ?>
	<div class="image-additional bwp-swiper-slider swiper">
		<div class="swiper-wrapper">
			<div class="swiper-slide img-thumbnail woocommerce-product-gallery__image">
				<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($image_feature_url);?>">
					<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
				</a>
			</div>
			<?php
			if($image){
				foreach ($image_urls as $url) { 
				?>
				<div class="swiper-slide img-thumbnail">
					<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($url);?>">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</a>
				</div>
				<?php }
			}
			?>
		</div>
		<?php echo get_swiper_navigation(); ?>
		<?php echo get_swiper_pagination(); ?>
	</div>
<?php }elseif($product_layout_thumb == "grid"){ ?>
	<div class="image-additional bwp-swiper-slider swiper">
		<div class="swiper-wrapper">
			<div class="swiper-slide img-thumbnail woocommerce-product-gallery__image">
				<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($image_feature_url);?>">
					<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
				</a>
			</div>
			<?php
			if($image){
				foreach ($image_urls as $url) { 
				?>
				<div class="swiper-slide img-thumbnail">
					<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($url);?>">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</a>
				</div>
				<?php }
			}
			?>
		</div>
		<?php echo get_swiper_navigation(); ?>
	</div>
<?php }elseif($product_layout_thumb == "slider"){ ?>
	<div class="image-additional bwp-swiper-slider swiper have-variation" data-slides-per-view-lg="3" data-slides-per-view-md="3" data-slides-per-view-sm="3" data-slides-per-view-xs="3" data-centered="true" data-loop="true">
		<div class="swiper-wrapper">
			<div class="swiper-slide img-thumbnail woocommerce-product-gallery__image">
				<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($image_feature_url);?>">
					<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
				</a>
			</div>
			<?php
			if($image){
				foreach ($image_urls as $url) { 
				?>
				<div class="swiper-slide img-thumbnail">
					<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($url);?>">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</a>
				</div>
				<?php }
			}
			?>
		</div>
		<?php echo get_swiper_navigation(); ?>
		<?php echo get_swiper_pagination(); ?>
	</div>
<?php }elseif($product_layout_thumb == "clean"){ ?>
	<div class="image-additional bwp-swiper-slider swiper have-variation">
		<div class="swiper-wrapper">
			<div class="swiper-slide img-thumbnail woocommerce-product-gallery__image">
				<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($image_feature_url);?>">
					<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
				</a>
			</div>
			<?php
			if($image){
				foreach ($image_urls as $url) { 
				?>
				<div class="swiper-slide img-thumbnail">
					<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($url);?>">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</a>
				</div>
				<?php }
			}
			?>
		</div>
		<?php echo get_swiper_navigation(); ?>
		<?php echo get_swiper_pagination(); ?>
	</div>
<?php }else{ ?>
	<div class="image-additional bwp-swiper-slider swiper have-variation">
		<div class="swiper-wrapper">
			<div class="img-thumbnail swiper-slide woocommerce-product-gallery__image">
				<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($image_feature_url);?>">
					<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($image_feature_url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
				</a>
			</div>
			<?php
			if($image){
				foreach ($image_urls as $url) { 
				?>
				<div class="img-thumbnail swiper-slide">
					<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="<?php echo esc_url($url);?>">
						<img id="image" class="attachment-shop_single size-shop_single wp-post-image" src="<?php echo esc_url($url);?>" alt="<?php echo esc_attr__('variation image','louris') ?>" />
					</a>
				</div>
				<?php }
			}
			?>
		</div>
		<?php echo get_swiper_navigation(); ?>
	</div>
<?php } ?>