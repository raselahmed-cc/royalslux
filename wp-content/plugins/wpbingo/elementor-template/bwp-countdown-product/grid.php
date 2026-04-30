<?php
do_action( 'before' ); 
$classes = 'bwp-countdown-product ' . esc_html( $layout );
remove_action('woocommerce_before_shop_loop_item_title', 'louris_add_countdownt_item', 15 );
if ( $list -> have_posts() ){ ?>
	<div id="<?php echo $widget_id; ?>" class="<?php echo trim($classes); ?>"> 
		<div class="products-list elementor-grid grid">       
			<?php while($list->have_posts()): $list->the_post();?>
				<?php
					global $product, $post, $wpdb, $average;
					$start_time = get_post_meta( $post->ID, '_sale_price_dates_from', true );
					$countdown_time = get_post_meta( $post->ID, '_sale_price_dates_to', true );		
					$orginal_price = get_post_meta( $post->ID, '_regular_price', true );	
					$sale_price = get_post_meta( $post->ID, '_sale_price', true );	
					$symboy = get_woocommerce_currency_symbol( get_woocommerce_currency() );
					$date = bwp_timezone_offset( $countdown_time );
				?>
				<div class="item-product">
					<?php
						$template_path = WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product' . esc_attr($style_product) . '.php';
						if (file_exists($template_path)) {
							include($template_path);
						} else {
							include(WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product.php');
						}
					?>
					<div class="item-countdown">
						<div class="product-countdown"  
							data-day="<?php echo esc_html__("days","wpbingo"); ?>"
							data-hour="<?php echo esc_html__("hours","wpbingo"); ?>"
							data-min="<?php echo esc_html__("mins","wpbingo"); ?>"
							data-sec="<?php echo esc_html__("secs","wpbingo"); ?>"	
							data-date="<?php echo esc_attr( $date ); ?>"  
							data-sttime="<?php echo esc_attr( $start_time ); ?>" 
							data-cdtime="<?php echo esc_attr( $countdown_time ); ?>" 
							data-id="<?php echo $widget_id; ?>">
						</div>
					</div>	
				</div>
			<?php endwhile; wp_reset_postdata();?>
		</div>
	</div>
	<?php
	}
?>