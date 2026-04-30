<?php
/**
 * Single Product Thumbnails
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-thumbnails.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme louriser) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.8.0
 */
 
global $post, $product, $woocommerce;
$columns = 	louris_image_single_product()->product_count_thumb;
$attachment_ids = $product->get_gallery_image_ids();
$data_product = $product->get_data();
$video  = (get_post_meta( $product->get_id(), 'video_product', true )) ? get_post_meta($product->get_id(), 'video_product', true ) : "";
$product_360_images  = (get_post_meta( $product->get_id(), '_product_360_images', true )) ? get_post_meta($product->get_id(), '_product_360_images', true ) : "";
$video_style = louris_get_config("video-style","inner");
$image_id = $data_product['image_id'] ? $data_product['image_id'] : array();
if($image_id )
	array_unshift ($attachment_ids,$image_id);
if ( $attachment_ids ) {
	?>
	<div class="container-thumbnail-single">
		<div class="content-thumbnail-scroll">
			<div class="image-thumbnail bwp-swiper-thumbs swiper"
				<?php if (louris_image_single_product()->direction === "horizontal") : ?>
					data-thumbs-per-view="<?php echo esc_attr($columns); ?>"
				<?php endif; ?>
				<?php echo esc_attr(louris_image_single_product()->class_data_image); ?>>
				<div class="swiper-wrapper">
					<?php
						foreach ( $attachment_ids as $attachment_id ){
							$image_link = wp_get_attachment_image_url( (int)$attachment_id );
							if ( !$image_link )
								continue;
							$image_title 	= get_the_title( (int)$attachment_id );
							$image       = wp_get_attachment_image( (int)$attachment_id, apply_filters( 'single_product_small_thumbnail_size', 'shop_catalog' ), 0, $attr = array(
								'title' => $image_title,
								'alt'   => $image_title,
								'data-zoom-image'=> $image_link
								) );	
							?>
							<div class="swiper-slide img-thumbnail">
								<span class="img-thumbnail-scroll">
									<?php echo wp_kses($image,'social'); ?>
								</span>
							</div>
							<?php
						}
						if($video_style == 'inner' && $video){
							louris_display_thumb_video();
						}
						if($product_360_images){ 
							$attachment_id = attachment_url_to_postid($product_360_images[0]);
							if ($attachment_id) {
								$image_title = 'Product 360';
								$image_link = $product_360_images[0];
								$image = wp_get_attachment_image(
									$attachment_id, 
									apply_filters('single_product_small_thumbnail_size', 'shop_catalog'), 
									false, 
									array(
										'title' => $image_title,
										'alt' => $image_title,
										'data-zoom-image' => $image_link
									)
								);
							}
						?>
							<div class="swiper-slide img-thumbnail">
								<span class="img-thumbnail-scroll product-360">
									<span class="text-360"><?php echo esc_html__('360','louris') ?></span>
									<?php echo wp_kses($image,'social'); ?>
								</span>
							</div>
						<?php }
					?>
				</div>
			</div>
		</div>
	</div>
	<?php
}