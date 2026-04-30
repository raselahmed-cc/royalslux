	</div><!-- #main -->
		<?php 
			global $louris_page_id;
			$louris_settings = louris_global_settings();
			$louris_page_id = is_home() ? get_option('page_for_posts') : get_the_ID();
			$footer_style = louris_get_config('footer_style', '');
			$meta_footer_style = get_post_meta($louris_page_id, 'page_footer_style', true);
			$footer_style = !empty($meta_footer_style) ? $meta_footer_style : $footer_style;
		?>
		<?php if($footer_style && (get_post($footer_style)) && in_array( 'elementor/elementor.php', apply_filters('active_plugins', get_option( 'active_plugins' )))){ ?>
			<?php $elementor_instance = Elementor\Plugin::instance(); ?>
			<footer id="bwp-footer" class="bwp-footer <?php echo esc_attr( get_post($footer_style)->post_name ); ?><?php if(!get_theme_mod('header_moble_bottom', true)){ ?>no-padding<?php } ?>">
				<?php echo louris_render_footer($footer_style);	?>
			</footer>
		<?php }else{
			louris_copyright();
		}?>
	</div><!-- #page -->
	<div class="search-overlay">	
		<div class="close-search-overlay"></div>
		<div class="search-overlay--inner">
			<div class="container wrapper-search">
				<div class="close-search"></div>
				<div class="search-top">
					<h2><?php echo esc_html__('What are you looking for?','louris'); ?></h2>
				</div>
				<div class="form-search">
					<?php louris_search_form_product(); ?>
				</div>
			</div>
		</div>	
	</div>
	<div class="container-quickview">
		<div class="quickview-overlay"></div>
		<div class="bwp-quick-view"></div>
	</div>
	<?php 
	$back_active = louris_get_config('back_active',true);
	if($back_active): ?>
	<div class="back-top">
		<span class="back-top-icon">
			<span class="back-to-top-text"><?php echo esc_html('Top','louris') ?></span>
		</span>
	</div>
	<?php endif;?>
	<?php if((isset($louris_settings['show-newsletter']) && $louris_settings['show-newsletter']) && is_active_sidebar('newsletter-popup-form') && function_exists('louris_popup_newsletter')) : ?>
		<?php louris_popup_newsletter(); ?>
	<?php endif;  ?>
	<?php 
	$time_nofication = louris_get_config('time-nofication',true);
	if($time_nofication): ?>
		<?php louris_time_nofication(); ?>
	<?php endif;?>	
	<?php 
	$cart_layout = get_theme_mod( 'louris_cart_layout', 'dropdown' );
	if($cart_layout == 'dropdown'): ?>
	<div class = "content-cart-popup"></div>
	<?php endif;?>
	<div class="attribute-mobile-content quick-shop"></div>
	<?php 
		$come_back_alert = louris_get_config('come_back_alert','hide');
		$come_back_text1 = louris_get_config('come_back_text1',"Don't forget this...");
		$come_back_text2 = louris_get_config('come_back_text2','Come back!');
		if($come_back_alert == "show"): ?>
		<div class="come-back-alert hidden" data-content1="⚡ <?php echo esc_attr($come_back_text1); ?>" data-content2="📢 <?php echo esc_attr($come_back_text2); ?>"></div>
	<?php endif;?>
	<?php
		if ( function_exists('is_product') && is_product() && is_single() ) {
			global $post;
			$permalink = get_permalink($post->ID);
			$social_share = louris_get_config('social-share', true);
			if (shortcode_exists('social_share') && $social_share) : ?>
			<div class="modal-product-share">
				<div class="social-overlay"></div>
				<div class="social-share">
					<div class="button-social-close"></div>
					<div class="social-url">
						<label class="form-label">
							<?php echo esc_html__('Copy link', 'louris'); ?>
						</label>
						<div class="share-group">
							<div class="form-field">
								<input id="product-share-url" class="text" type="text" value="<?php echo esc_url($permalink); ?>" readonly>
							</div>
							<button class="button" data-copied="Copied">
								<i class="wpb-icon-copy"></i>
							</button>
						</div>
					</div>
					<div class="social-list">
						<label class="form-label">
							<?php echo esc_html__('Share', 'louris'); ?>
						</label>
						<?php 
						do_action('woocommerce_share');
						echo do_shortcode('[social_share]'); 
						?>
					</div>
				</div>
			</div>
		<?php endif; ?>
	<?php } ?>
	<?php wp_footer(); ?>
</body>
</html>