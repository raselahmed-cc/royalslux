<?php 
	$classes = 'bwp-filter-homepage ' . esc_html( $layout ) . ' ' . esc_html( $tab_content );
    $numberposts = (int)$numberposts;   
	$count_loadmore = ceil($numberposts/$numberposts); 
?>
<div class="<?php echo trim($classes); ?>" <?php if($style_product > 1) { ?>data-content_product="<?php echo esc_attr($style_product) ?>"<?php } ?> data-numberposts="<?php echo esc_attr($numberposts); ?>" data-showmore="<?php echo esc_attr($numberposts); ?>">
	<?php if ($tab_content === 'tab-category') { 
		if ($category) {
		$cat_selected = '';
		$widget_id = 'tab_category_' . rand() . time();    
		?>
		<div class="bwp-filter-category">
			<div class="bwp-filter-heading">
				<?php if (isset($title1) && $title1) { ?>
					<div class="title-block">
						<h2><?php echo esc_html($title1); ?></h2>
					</div>
				<?php } ?>
				<div class="filter-order-by">
					<ul class="filter-category">
						<?php foreach ($category as $key => $cat) {    
							$term = get_term_by('slug', $cat, 'product_cat');
							if ($cat == 'all') { ?>
								<li class="category <?php if (($key + 1) == 1) { echo 'active'; $cat_selected = $cat; } ?>" data-value="<?php echo esc_attr($cat); ?>">
									<a href="#<?php echo esc_attr($widget_id) . '_' . $cat; ?>" data-toggle="tab">
										<span><?php echo esc_html__("All", 'wpbingo'); ?></span>
									</a>
								</li>
							<?php } else {
								$terms = get_term_by('slug', $cat, 'product_cat');
								if ($terms) { ?>
									<li class="category <?php if (($key + 1) == 1) { echo 'active'; $cat_selected = $cat; } ?>" data-value="<?php echo esc_attr($cat); ?>">                    
										<a class="name-category" href="#<?php echo esc_attr($widget_id) . '_' . $cat; ?>" data-toggle="tab">
											<span><?php echo esc_html($terms->name); ?></span>
										</a>
									</li>
								<?php } ?>
							<?php } 
						} ?>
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
					$args['posts_per_page'] = -1;
					$list_total = new WP_Query( $args );
					$total = $list_total->post_count;
				?>
				<ul class="filter-orderby hidden">	  
					<li data-value="<?php echo esc_attr($select_order); ?>" class="active"><?php echo esc_html($select_order); ?></li>
				</ul>
				<div class="content-product-list content-products-<?php echo esc_attr($cat_selected); ?>"
				 	data-page_loadmore="<?php echo esc_attr($count_loadmore + 1); ?>"
					data-list_total="<?php echo esc_attr($total); ?>"
					data-post_count="<?php echo esc_attr($numberposts); ?>">
					<div class="products-list elementor-grid grid">
						<?php while($list->have_posts()): $list->the_post();global $product, $post, $wpdb, $average; ?>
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
				</div>
			</div>	
			<div class="products_loadmore" <?php if($numberposts >= $total) echo 'style="display:none;"' ?>>
				<button type="button" class="btn btn-default loadmore" name="loadmore">
					<span class="loadmore-button-text"><?php echo esc_html__('Load more', 'wpbingo'); ?></span>
					<span class="loader"></span>
				</button>
				<input type="hidden" data-default = "<?php echo esc_attr($count_loadmore + 1); ?>" value="<?php echo esc_attr($count_loadmore + 1); ?>" class="count_loadmore" />
			</div>	
		</div>
		<?php 
		}
	} else { 
		if ($select_category || $checkbox_order) { ?>
		<div class="bwp-filter-product">
			<div class="bwp-filter-heading">
				<?php if(isset($title1) && $title1) { ?>
				<div class="title-block">
					<h2><?php echo esc_html($title1); ?></h2>
				</div>
				<?php } ?>
				<div class="filter-order-by">
					<ul class="filter-orderby">
						<?php $i=0; foreach($checkbox_order as $option){
							$tab_title = '';						
							switch ($option) {
								case 'date':
									$tab_title = __( 'Latest Products', "wpbingo" );
								break;
								case 'popularity':
									$tab_title = __( 'Best Sellers', "wpbingo" );
								break;						
								case 'featured':
									$tab_title = __( 'Featured Products', "wpbingo" );
								break;
								case 'rating':
									$tab_title = __( 'Top Rating', "wpbingo" );
								break;
						} ?>			
						<li data-value="<?php echo esc_attr($option); ?>" <?php if($i == 0) echo 'class="active"'?>><span><?php echo $tab_title; ?></span></li>
						<?php $i++;} ?>				
					</ul>
				</div>
			</div>
			<div class="bwp-filter-content">
				<?php
					$select_order = (isset($checkbox_order[0]) && $checkbox_order[0]) ? $checkbox_order[0] : 'date';
					$args = array(
						'post_type' 			=> 'product',
						'post_status' 			=> 'publish',
						'posts_per_page' 		=> $numberposts,	
					);
					$tax_query = array();
					if($select_category != 'all'){
						$tax_query[] = array(
										'taxonomy'	=> 'product_cat',
										'field'		=> 'slug',
										'terms'		=> $select_category );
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
					$args['posts_per_page'] = -1;
					$list_total = new WP_Query( $args );
					$total = $list_total->post_count;
				?>
				<ul class="filter-category hidden">
					<li data-value="<?php echo esc_attr($select_category); ?>" class="active"><?php echo esc_html($select_category); ?></li>
				</ul>
				<div class="content-product-list content-products-<?php echo esc_attr($select_order); ?>" 
					data-page_loadmore="<?php echo esc_attr($count_loadmore + 1); ?>"
					data-list_total="<?php echo esc_attr($total); ?>"
					data-post_count="<?php echo esc_attr($numberposts); ?>">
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
				</div>
			</div>
			<div class="products_loadmore" <?php if($numberposts >= $total) echo 'style="display:none;"' ?>>
				<button type="button" class="btn btn-default loadmore" name="loadmore">
					<span class="loadmore-button-text"><?php echo esc_html__('Load more', 'wpbingo'); ?></span>
					<span class="loader"></span>
				</button>
				<input type="hidden" data-default = "<?php echo esc_attr($count_loadmore + 1); ?>" value="<?php echo esc_attr($count_loadmore + 1); ?>" class="count_loadmore" />
			</div>	
		</div>
		<?php } 
	}?>			
</div>
