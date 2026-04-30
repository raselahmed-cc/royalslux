<?php while($list->have_posts()): $list->the_post();global $product, $post, $wpdb, $average;?>
	<div class="item-product">
		<?php
			$template_path = WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product' . esc_attr($content_product) . '.php';
			if (file_exists($template_path)) {
				include($template_path);
			} else {
				include(WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product.php');
			}
		?>
	</div>
<?php endwhile; wp_reset_postdata(); ?>