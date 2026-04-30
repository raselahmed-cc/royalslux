<?php
	global $wpdb,$product;
	$widget_id = 'lookbook-'.rand().time();
	$j = 0;
	?>
	<?php $arr = array('br' => array(), 'p' => array(), 'span' => array()); ?>
	<div class="bwp-lookbook <?php echo esc_attr($layout); ?> <?php if(!empty($show_clipped)) echo 'clipped-content-show'; ?> <?php if ($show_nav !== 'false') { echo esc_attr($navigational_style);} ?>">
		<div class="cover-content">
			<div class="slick-carousel" data-autoplay="false" data-infinite="true" data-nav="<?php echo esc_attr($show_nav);?>" data-dots="<?php echo esc_attr($show_pag);?>" data-columns4="<?php echo $columns4; ?>" data-columns3="<?php echo $columns3; ?>" data-columns2="<?php echo $columns2; ?>" data-columns1="<?php echo $columns1; ?>" data-columns="<?php echo $columns; ?>" >
				<?php foreach ($settings['list_images'] as  $key => $image_data){ ?>
					<?php if( $image_data['lookbook_image'] && $image_data['lookbook_image'] ){ 
						$image_url = $image_data['lookbook_image']['url'];
						$pins = isset($image_data['list_pins']) && is_array($image_data['list_pins']) ? $image_data['list_pins'] : [];
					?>
						<div class="lookbook-item">
							<div class="bwp-content-lookbook">
								<img src="<?php echo esc_url($image_url) ?>" alt="Lookbook Image" class="lookbook-image">
								<?php  if (!empty($pins)) {
									foreach ($pins as $pin_index => $pin) { 
										$x = isset($pin['pin_x']['size']) ? $pin['pin_x']['size'] . '%' : '50%';
										$y = isset($pin['pin_y']['size']) ? $pin['pin_y']['size'] . '%' : '50%';
									?>
									<div class="item-lookbook draggable-pin" data-tager_lookbook="<?php echo esc_attr($widget_id.'-'.$image_data['_id'].'-'.$pin['_id']); ?>" style="top:<?php echo esc_attr($y) ?>; left:<?php echo esc_attr($x) ?>; transform: translate(-50%, -50%);width:30px;height:30px;cursor: pointer;">
										<span class="number-lookbook"><?php echo esc_html($pin_index +1); ?></span>
									</div>
									<?php }
								} ?>
							</div>
						</div>
				<?php }
				} ?>
			</div>
			<?php foreach ($settings['list_images'] as  $key => $image_data){ ?>
				<?php if( $image_data['lookbook_image'] && $image_data['lookbook_image'] ){ 
					$pins = isset($image_data['list_pins']) && is_array($image_data['list_pins']) ? $image_data['list_pins'] : [];
					if (!empty($pins)) {
						foreach ($pins as $pin_index => $pin) {
							$id_product = isset($pin['select_product']) ? $pin['select_product'] : '';
							$position_product = (!empty($pin) && is_array($pin) && isset($pin['position_product'])) ? $pin['position_product'] : 'top-left';
							if($id_product){
							$product = wc_get_product( $id_product );
				?>
						<div class="content-lookbook <?php echo esc_attr($position_product); ?>" data-lookbook="<?php echo esc_attr($widget_id.'-'.$image_data['_id'].'-'.$pin['_id']); ?>">
							<div class="content-product products-list grid">
								<div class="mobile-lookbook hidden-lg hidden-md hidden-sm">
									<div class="title"><?php echo esc_html('Product','wpbingo'); ?></div>
									<div class="close-lookbook-mobile"><?php echo esc_html('Close','wpbingo'); ?></div>
								</div>
								<?php
								$template_path = WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product' . esc_attr($style_product) . '.php';
									if (file_exists($template_path)) {
										include($template_path);
									} else {
										include(WPBINGO_ELEMENTOR_TEMPLATE_PATH . 'content-product.php');
									}
								?>
							</div>
						</div>
						<?php }
						}
					}
				}
			} ?>
		</div>
	</div>