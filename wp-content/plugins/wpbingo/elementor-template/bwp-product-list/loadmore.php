<?php
$widget_id = isset( $widget_id ) ? $widget_id : 'bwp_woo_slider_'.rand().time();
$classes = 'bwp-product-list ' . esc_html( $layout );
do_action( 'before' ); 
if ( $list -> have_posts() ){ ?>
	<div id="<?php echo $widget_id; ?>" class="<?php echo trim($classes); ?>"
		data-orderby= "<?php echo esc_attr($orderby); ?>"
		data-order= "<?php echo esc_attr($order); ?>"
		data-category = "<?php echo esc_attr($category); ?>"
		data-numberposts = "<?php echo esc_attr($numberposts); ?>"
		data-source = "<?php echo esc_attr($source); ?>"
		data-total	= 	"<?php echo esc_attr($total); ?>"
		data-url = "<?php echo esc_url(admin_url( 'admin-ajax.php' )); ?>"
		<?php if($style_product > 1) { ?>data-content_product="<?php echo esc_attr($style_product) ?>"<?php } ?>>        
		<div class="products-list elementor-grid grid">	
		<?php while($list->have_posts()): $list->the_post();
			global $product, $post, $wpdb, $average; ?>
			<div class="item-product">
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
		<?php if($total > $numberposts) : ?>
		<div class="products_loadmore">
			<button class="btn btn-default loadmore" name="loadmore">
				<span class="loadmore-button-text"><?php echo esc_html__('Load more', 'wpbingo'); ?></span>
				<span class="loader"></span>
			</button>
			<input type="hidden"  value="2" class="count_loadmore" />
		</div>	
		<?php endif; ?>	
	</div>
	<?php
	}
?>