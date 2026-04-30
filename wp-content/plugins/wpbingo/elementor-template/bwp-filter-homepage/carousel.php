<?php 
	use ElementorWpbingo\Classes\Bwp_Helper;
	$classes = 'bwp-filter-homepage ' . esc_html( $layout ) . ' ' . esc_html( $tab_content );
    $numberposts = (int)$numberposts;    
	$id = $this->get_id();
	$swiper_id = 'swiper-wrapper-' . uniqid();
	$slider_settings = method_exists($this, 'get_slider_settings') ? $this->get_slider_settings() : [];
	$slider_settings_json = json_encode($slider_settings);
	$swiper_classes = 'bwp-swiper-slider swiper';
	if (!empty($settings['arrows_type'])) {
		$swiper_classes .= ' swiper-container-arrows-' . esc_attr($settings['arrows_type']);
	}
	if (!empty($settings['dots_position'])) {
		$swiper_classes .= ' swiper-container-wrap-dots-' . esc_attr($settings['dots_position']);
	} elseif (!empty($settings['pagination_type']) && 'fraction' === $settings['pagination_type']) {
		$swiper_classes .= ' swiper-container-wrap-dots-outside';
	}
?>
<div class="<?php echo trim($classes); ?>" <?php if($style_product > 1) { ?>data-content_product="<?php echo esc_attr($style_product) ?>"<?php } ?> data-numberposts = "<?php echo esc_attr($numberposts); ?>">
	<?php if ($tab_content === 'tab-category') { 
		if ($category) {
			$cat_selected = '';
			$widget_id = 'tab_category_' . rand() . time();    
	?>
	<div class="bwp-filter-category">
		<div class="bwp-filter-heading">
			<?php if(isset($title1) && $title1) { ?>
					<div class="title-block">
						<h2><?php echo esc_html($title1); ?></h2>
					</div>
			<?php } ?>
			<div class="filter-order-by">
				<ul class="filter-category">
					<?php
					foreach($category as $key => $cat){	?>
						<?php
						$term = get_term_by('slug', $cat, 'product_cat');
						?>
						<?php if($cat == 'all'){?>
							<li class="category <?php if( ( $key + 1 ) == 1 ){echo 'active'; $cat_selected = $cat;}?>" data-value="<?php echo esc_attr($cat); ?>">
								<a href="#<?php echo esc_attr($widget_id).'_' . $cat; ?>" data-toggle="tab">
									<span><?php echo esc_html__( "All", 'wpbingo'); ?></span>
								</a>
							</li>
						<?php }else{?>
							<?php $terms = get_term_by('slug', $cat, 'product_cat');
							if($terms) : ?>
							<li class="category <?php if( ( $key + 1 ) == 1 ){echo 'active'; $cat_selected = $cat;}?>" data-value="<?php echo esc_attr($cat); ?>">					
								<a class="name-category" href="#<?php echo esc_attr($widget_id).'_'. $cat; ?>" data-toggle="tab">
									<span><?php echo esc_html($terms->name); ?></span>
								</a>
							</li>
							<?php endif; ?>
						<?php }?>
					<?php } ?>
				</ul>
			</div>
		</div>
		<div class="bwp-filter-content">
			<?php
				$args = array(
					'post_type' 			=> 'product',
					'post_status' 			=> 'publish',
					'posts_per_page' 		=> $numberposts,	
				);
				$tax_query = array();
				if($cat_selected != 'all'){
					$tax_query[] = array(
									'taxonomy'	=> 'product_cat',
									'field'		=> 'slug',
									'terms'		=> $cat_selected );
				}
				$meta_query = array();
				switch ($select_order) {
					case 'date':
						$args['orderby']	= 'date';
					break;
					case 'rating':
						add_filter( 'posts_clauses',  'order_by_rating_post_clauses'  );				
					break;
					case 'popularity':
						$args['meta_key']	= 'total_sales';
						$args['orderby']	= 'meta_value_num';
					break;
					case 'featured':
						$product_visibility_term_ids = wc_get_product_visibility_term_ids();
						$tax_query[] = 	array(
											'taxonomy' => 'product_visibility',
											'field'    => 'term_taxonomy_id',
											'terms'    => $product_visibility_term_ids['featured'],
										);			
					break;
				}
				$args['tax_query'] = $tax_query;
				$args['meta_query'] = $meta_query;
				$list = new WP_Query( $args );
				$count = $list->post_count;
			?>
			<ul class="filter-orderby hidden">	  
				<li data-value="<?php echo esc_attr($select_order); ?>" class="active"><?php echo esc_html($select_order); ?></li>
			</ul>
			<div class="content-product-list content-products-<?php echo esc_attr($cat_selected); ?>">
				<div class="<?php echo esc_attr($swiper_classes); ?>" data-swiper-id="<?php echo esc_attr($id); ?>" data-slider-settings='<?php echo esc_attr($slider_settings_json); ?>'>
					<div id="<?php echo esc_attr($swiper_id); ?>" class="swiper-wrapper products-list grid">	
						<?php while($list->have_posts()): $list->the_post();global $product, $post, $wpdb, $average;?>		
							<div class="swiper-slide item-product">
								<?php
									$template_path = WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product' . esc_attr($style_product) . '.php';
									if (file_exists($template_path)) {
										include($template_path);
									} else {
										include(WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product.php');
									}
								?>
							</div>	
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
					<?php
						Bwp_Helper::render_arrows($this);
						Bwp_Helper::render_dots($this);
						Bwp_Helper::render_scrollbar($this);
					?>
				</div>	
			</div>
		</div>
	</div>
	<?php 
		}
	} else { 
		if ($select_category && $checkbox_order) { 
	?>
	<div class="bwp-filter-product">
		<div class="bwp-filter-heading">
            <?php if (!empty($title1)) { ?>
            <div class="title-block">
                <h2><?php echo esc_html($title1); ?></h2>
            </div>
            <?php } ?>
            <div class="filter-order-by">
                <ul class="filter-orderby">
                    <?php
                    $order_titles = [
                        'date' => __('Latest products', 'wpbingo'),
                        'popularity' => __('Best sellers', 'wpbingo'),
                        'featured' => __('Featured products', 'wpbingo'),
                        'rating' => __('Top rating', 'wpbingo')
                    ];
                    foreach ($checkbox_order as $i => $option) {
                        $tab_title = $order_titles[$option] ?? '';
                        ?>
                        <li data-value="<?php echo esc_attr($option); ?>" <?php if ($i == 0) echo 'class="active"'; ?>>
                            <span><?php echo esc_html($tab_title); ?></span>
                        </li>
                        <?php
                    }
                    ?>
                </ul>
            </div>
        </div>
        <div class="bwp-filter-content">
            <?php
				$select_order = $checkbox_order[0] ?? 'date';
				$args = [
					'post_type' => 'product',
					'post_status' => 'publish',
					'posts_per_page' => $numberposts,
					'tax_query' => [],
					'meta_query' => []
				];

				if ($select_category != 'all') {
					$args['tax_query'][] = [
						'taxonomy' => 'product_cat',
						'field' => 'slug',
						'terms' => $select_category
					];
				}

				switch ($select_order) {
					case 'date':
						$args['orderby'] = 'date';
						break;
					case 'rating':
						add_filter('posts_clauses', 'order_by_rating_post_clauses');
						break;
					case 'popularity':
						$args['meta_key'] = 'total_sales';
						$args['orderby'] = 'meta_value_num';
						break;
					case 'featured':
						$product_visibility_term_ids = wc_get_product_visibility_term_ids();
						$args['tax_query'][] = [
							'taxonomy' => 'product_visibility',
							'field' => 'term_taxonomy_id',
							'terms' => $product_visibility_term_ids['featured']
						];
						break;
				}

				$list = new WP_Query($args);
            ?>
            <ul class="filter-category hidden">
                <li data-value="<?php echo esc_attr($select_category); ?>" class="active"><?php echo esc_html($select_category); ?></li>
            </ul>
            <div class="content-product-list content-products-<?php echo esc_attr($select_order); ?>">
                <div class="<?php echo esc_attr($swiper_classes); ?>" data-swiper-id="<?php echo esc_attr($id); ?>" data-slider-settings='<?php echo esc_attr($slider_settings_json); ?>'>
					<div id="<?php echo esc_attr($swiper_id); ?>" class="swiper-wrapper products-list grid">	
						<?php while($list->have_posts()): $list->the_post();global $product, $post, $wpdb, $average;?>		
							<div class="swiper-slide item-product">
								<?php
									$template_path = WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product' . esc_attr($style_product) . '.php';
									if (file_exists($template_path)) {
										include($template_path);
									} else {
										include(WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product.php');
									}
								?>
							</div>	
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
					<?php
						Bwp_Helper::render_arrows($this);
						Bwp_Helper::render_dots($this);
						Bwp_Helper::render_scrollbar($this);
					?>
				</div>	
            </div>
        </div>    
	</div>
	<?php 
		} 
	}
	?>
</div>