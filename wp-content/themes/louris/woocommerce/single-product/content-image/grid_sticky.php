<?php 
global $post, $woocommerce, $product;
$data_product = $product->get_data();
$image_id = $data_product['image_id'] ? $data_product['image_id'] : array();
$post_thumbnail_id = get_post_thumbnail_id( $post->ID );
$full_size_image   = wp_get_attachment_image_src( $post_thumbnail_id, 'full' );
$image_title       = get_post_field( 'post_excerpt', $post_thumbnail_id );
$video_style = louris_get_config("video-style","inner");
$video  = (get_post_meta( $product->get_id(), 'video_product', true )) ? get_post_meta($product->get_id(), 'video_product', true ) : "";
$product_360_images  = (get_post_meta( $product->get_id(), '_product_360_images', true )) ? get_post_meta($product->get_id(), '_product_360_images', true ) : "";
$placeholder       = has_post_thumbnail() ? 'with-images' : 'without-images';
$wrapper_classes   = apply_filters( 'woocommerce_single_product_image_gallery_classes', array(
	'woocommerce-product-gallery',
	'woocommerce-product-gallery--' . $placeholder,
	'images',
) );
$attachment_ids = $product->get_gallery_image_ids();
$class = "";
if(louris_image_single_product()->show_thumb == "show" && (louris_image_single_product()->position == "left" || louris_image_single_product()->position == "right"))
	$class = "vertical";
?>
<div class="images <?php echo esc_attr($class); ?>">
	<figure class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>">
		<div class="row <?php echo esc_attr(louris_image_single_product()->position); ?>">
			<?php if(louris_image_single_product()->show_thumb == "show" && louris_image_single_product()->position == "left") : ?>
				<div class="col-md-2">
					<?php
						/**
						 * woocommerce_before_single_product_summary hooked
						 *
						 * @hooked woocommerce_show_product_sale_flash - 10
						 * @hooked woocommerce_show_product_images - 20
						 */

						wc_get_template( 'single-product/thumbnails-image/grid_sticky.php' );
					?>
				</div>
			<?php endif; ?>
			<div class="col-md-10">
				<div class="container-image-single">
					<div class="scroll-image">
						<div class="image-additional bwp-swiper-slider swiper">
							<div class="swiper-wrapper">
								<?php
								if ( has_post_thumbnail() && $full_size_image) {
									$attributes = array(
										'id'						=> "image", 	
										'title'                   => $image_title,
										'data-src'                => $full_size_image[0],
										'data-large_image'        => $full_size_image[0],
										'data-large_image_width'  => $full_size_image[1],
										'data-large_image_height' => $full_size_image[2],
									);
									$html  = '<div data-thumb="' . get_the_post_thumbnail_url( $post->ID, 'shop_thumbnail' ) . '" class="swiper-slide img-thumbnail woocommerce-product-gallery__image" data-media-id="'. esc_attr($image_id.'-0').'">
									<a data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional" href="' . esc_url( $full_size_image[0] ) . '">';
										$html .= get_the_post_thumbnail( $post->ID, 'shop_single', $attributes );
										$html .= '</a>
									</div>';
								} else {
									$html  = '<div class="swiper-slide img-thumbnail woocommerce-product-gallery__image--placeholder">';
									$html .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src() ), esc_html__( 'Awaiting product image', 'louris' ) );
									$html .= '</div>';
								} 		
								echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, get_post_thumbnail_id( $post->ID ) ); ?>
								<?php
									if ( $attachment_ids ) {
										$loop 		= 1;
										foreach ( $attachment_ids as $attachment_id ) { ?>
											<div class="swiper-slide img-thumbnail"  data-media-id="<?php echo esc_attr($image_id.'-'.$loop); ?>">
											<?php $image_link = wp_get_attachment_url( $attachment_id );
											if ( ! $image_link )
												continue;
											$image_title 	= esc_attr( get_the_title( $attachment_id ) );
											$image_caption 	= esc_attr( get_post_field( 'post_excerpt', $attachment_id ) );
											$image       = wp_get_attachment_image( $attachment_id, apply_filters( 'single_product_small_thumbnail_size', 'shop_single' ), 0, $attr = array(
												'title' => $image_title,
												'alt'   => $image_title,
												) );
											$image_class = "image-scroll";
											echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', sprintf( '<a href="%s" data-elementor-open-lightbox="default" data-elementor-lightbox-slideshow="image-additional"  data-image="%s" class="%s" title="%s">%s</a>', $image_link, $image_link, $image_class, $image_caption, $image ), $attachment_id, $post->ID, $image_class );
											?>
											</div>
											<?php $loop++;
										}							
									}
								?>
								<?php if($video_style == 'inner' && $video ){ ?>
									<div class="swiper-slide video-additional text-center">
										<?php louris_display_video_product($full_size_image); ?>
									</div>
								<?php } ?>
								<?php if($product_360_images){  ?>
									<div class="swiper-slide img-thumbnail product-360" data-media-id="product-360">
										<div class="product-360-view" data-count="<?php echo esc_attr(count($product_360_images) - 1); ?>">
											<ul class="images-list">
											<?php 
												$j=0;
												foreach ($product_360_images as $image_url) {
													$attachment_id = attachment_url_to_postid($image_url);
													if ($attachment_id) {
														$image_title = 'Product 360';
														$image_link = $image_url;

														$image = wp_get_attachment_image(
															$attachment_id, 
															'woocommerce_single', 
															false, 
															array(
																'title' => $image_title,
																'alt' => $image_title
															)
														);
														$image = str_replace('loading="lazy"', '', $image);
														echo '<li class="images-display image-' . esc_attr($j) . ' ' . ($j == 0 ? 'active' : '') . '">' . $image . '</li>';
														$j++;
													}
												}
											?>
											</ul>
										</div>
									</div>
								<?php } ?>
							</div>
							<?php echo get_swiper_navigation(); ?>
						</div>
					</div>
					<div class="function-button">
						<?php if($video_style == 'popup' && $video){ louris_get_video_product(); } ?>
					</div>
				</div>
			</div>
			<?php if(louris_image_single_product()->show_thumb == "show" && (louris_image_single_product()->position == "right" || louris_image_single_product()->position == "bottom")) : ?>
				<div class="<?php echo esc_attr(louris_image_single_product()->class_thumb); ?> content-thumbs-scroll">
				<?php do_action( 'woocommerce_product_thumbnails' ); ?>
				</div>
			<?php endif; ?>	
		</div>
	</figure>
</div>