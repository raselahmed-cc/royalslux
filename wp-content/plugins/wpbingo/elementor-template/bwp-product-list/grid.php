<?php
global $product, $post, $wpdb, $average;
$widget_id = isset( $widget_id ) ? $widget_id : 'bwp_woo_slider_'.rand().time();
$classes = 'bwp-product-list ' . esc_html( $layout );
do_action( 'before' );
if ( $list -> have_posts() ){ ?>
	<div id="<?php echo $widget_id; ?>" class="<?php echo trim($classes); ?>">
		<div class="products-list elementor-grid grid">	
			<?php while($list->have_posts()): $list->the_post(); ?>
				<div class="elementor-grid-item item-product">
					<?php
						$template_path = WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product' . esc_attr($style_product) . '.php';
						if (file_exists($template_path)) {
							include($template_path);
						} else {
							include(WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product.php');
						}
					?>
				</div>
			<?php endwhile; wp_reset_postdata();?>
		</div>		
	</div>
	<?php
	}
?>