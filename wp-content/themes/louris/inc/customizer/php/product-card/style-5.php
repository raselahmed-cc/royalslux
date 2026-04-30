<?php
	$wp_customize->add_section('bwp-quick_shop', array(
		'title'          => 'Wpbingo Product card',
		'priority' => 3,
	));

	class Bwp_quick_shop extends WP_Customize_Control {
		public $type = 'bwp_quick_shop';
		public function render_content() { ?>
			<div id="bwp-accordion">
				<div class="accordion-list">
					<!-- button -->
					<div class="accordion-item">
						<div class="accordion-title active">
							<span><?php echo esc_html('Icon Button', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_button_5')); ?>" <?php $this->link('color_button_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Background color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('background_button_5')); ?>" <?php $this->link('background_button_5'); ?> />
							</li>
						</ul>
					</div>
					<!-- attribute form -->
					<div class="accordion-item">
						<div class="accordion-title">
							<span><?php echo esc_html('Attribute Form', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul style="display: none;">
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_attr_5')); ?>" <?php $this->link('color_attr_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Background color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('background_attr_5')); ?>" <?php $this->link('background_attr_5'); ?> />
							</li>
						</ul>
					</div>
					<!-- product categories -->
					<div class="accordion-item">
						<div class="accordion-title">
							<span><?php echo esc_html('Categories', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul style="display: none;">
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_categories_5')); ?>" <?php $this->link('color_categories_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Font size','louris'); ?></span>
								<input type="number" min="0" value="<?php echo esc_attr($this->value('size_categories_5')); ?>" <?php $this->link('size_categories_5'); ?> />
							</li>
						</ul>
					</div>
					<!-- product title -->
					<div class="accordion-item">
						<div class="accordion-title">
							<span><?php echo esc_html('Tilte', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul style="display: none;">
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_title_5')); ?>" <?php $this->link('color_title_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Font size','louris'); ?></span>
								<input type="number" min="0" value="<?php echo esc_attr($this->value('size_title_5')); ?>" <?php $this->link('size_title_5'); ?> />
							</li>
						</ul>
					</div>
					<!-- product price -->
					<div class="accordion-item">
						<div class="accordion-title">
							<span><?php echo esc_html('Price', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul style="display: none;">
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_price_5')); ?>" <?php $this->link('color_price_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color price sale','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_price_sale_5')); ?>" <?php $this->link('color_price_sale_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Font size','louris'); ?></span>
								<input type="number" min="0" value="<?php echo esc_attr($this->value('size_price_5')); ?>" <?php $this->link('size_price_5'); ?> />
							</li>
						</ul>
					</div>
					<!-- product rating -->
					<div class="accordion-item">
						<div class="accordion-title">
							<span><?php echo esc_html('Rating', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul style="display: none;">
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Reviewed','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_rated_5')); ?>" <?php $this->link('color_rated_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Unreviewed','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_unrated_5')); ?>" <?php $this->link('color_unrated_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Count','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_review_count_5')); ?>" <?php $this->link('color_review_count_5'); ?> />
							</li>
						</ul>
					</div>
					<!-- product label sale -->
					<div class="accordion-item">
						<div class="accordion-title">
							<span><?php echo esc_html('Label Sale', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul style="display: none;">
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_sale_5')); ?>" <?php $this->link('color_sale_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Background','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('background_sale_5')); ?>" <?php $this->link('background_sale_5'); ?> />
							</li>
						</ul>
					</div>
					<!-- product label hot -->
					<div class="accordion-item">
						<div class="accordion-title">
							<span><?php echo esc_html('Label Hot', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul style="display: none;">
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_hot_5')); ?>" <?php $this->link('color_hot_5'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Background','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('background_hot_5')); ?>" <?php $this->link('background_hot_5'); ?> />
							</li>
						</ul>
					</div>
				</div>
			</div>
		<?php }
	}

	$wp_customize->add_setting( 'color_button_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'background_button_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_attr_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'refresh',
	));
	$wp_customize->add_setting( 'background_attr_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'refresh',
	));
	$wp_customize->add_setting( 'color_categories_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'size_categories_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_title_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'size_title_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_price_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_price_sale_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'size_price_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_review_count_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_rated_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_unrated_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_sale_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'background_sale_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_hot_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'background_hot_5' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_control( new Bwp_quick_shop( $wp_customize,'bwp_quick_shop', array(
		'section' => 'bwp-quick_shop',
		'settings' => [
			'color_button_5' => 'color_button_5',
			'background_button_5' => 'background_button_5',
			'color_attr_5' => 'color_attr_5',
			'background_attr_5' => 'background_attr_5',
			'color_categories_5' => 'color_categories_5',
			'size_categories_5' => 'size_categories_5',
			'color_title_5' => 'color_title_5',
			'size_title_5' => 'size_title_5',
			'color_price_5' => 'color_price_5',
			'color_price_sale_5' => 'color_price_sale_5',
			'size_price_5' => 'size_price_5',
			'color_review_count_5' => 'color_review_count_5',
			'color_rated_5' => 'color_rated_5',
			'color_unrated_5' => 'color_unrated_5',
			'color_sale_5' => 'color_sale_5',
			'background_sale_5' => 'background_sale_5',
			'color_hot_5' => 'color_hot_5',
			'background_hot_5' => 'background_hot_5',
		],
	)));