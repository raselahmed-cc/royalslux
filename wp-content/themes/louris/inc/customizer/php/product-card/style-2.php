<?php
	$wp_customize->add_section('bwp-qv_button', array(
		'title'          => 'Wpbingo Product card',
		'priority' => 3,
	));

	class Bwp_qv_button extends WP_Customize_Control {
		public $type = 'bwp_qv_button';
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
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_button_2')); ?>" <?php $this->link('color_button_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Background color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('background_button_2')); ?>" <?php $this->link('background_button_2'); ?> />
							</li>
						</ul>
					</div>
					<div class="accordion-item">
						<div class="accordion-title">
							<span><?php echo esc_html('Quick View Button', 'louris') ?></span> 
							<i class="feather-chevron-down"></i>
						</div>
						<ul style="display: none;">
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_qv_button_2')); ?>" <?php $this->link('color_qv_button_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Background color','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('background_qv_button_2')); ?>" <?php $this->link('background_qv_button_2'); ?> />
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
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_categories_2')); ?>" <?php $this->link('color_categories_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Font size','louris'); ?></span>
								<input type="number" min="0" value="<?php echo esc_attr($this->value('size_categories_2')); ?>" <?php $this->link('size_categories_2'); ?> />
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
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_title_2')); ?>" <?php $this->link('color_title_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Font size','louris'); ?></span>
								<input type="number" min="0" value="<?php echo esc_attr($this->value('size_title_2')); ?>" <?php $this->link('size_title_2'); ?> />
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
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_price_2')); ?>" <?php $this->link('color_price_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Color price sale','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_price_sale_2')); ?>" <?php $this->link('color_price_sale_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Font size','louris'); ?></span>
								<input type="number" min="0" value="<?php echo esc_attr($this->value('size_price_2')); ?>" <?php $this->link('size_price_2'); ?> />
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
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_rated_2')); ?>" <?php $this->link('color_rated_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Unreviewed','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_unrated_2')); ?>" <?php $this->link('color_unrated_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Count','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_review_count_2')); ?>" <?php $this->link('color_review_count_2'); ?> />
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
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_sale_2')); ?>" <?php $this->link('color_sale_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Background','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('background_sale_2')); ?>" <?php $this->link('background_sale_2'); ?> />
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
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_hot_2')); ?>" <?php $this->link('color_hot_2'); ?> />
							</li>
							<li>
								<span class="customize-control-title"><?php echo esc_html__('Background','louris'); ?></span>
								<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('background_hot_2')); ?>" <?php $this->link('background_hot_2'); ?> />
							</li>
						</ul>
					</div>
				</div>
			</div>
		<?php }
	}

	$wp_customize->add_setting( 'color_button_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'background_button_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_categories_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'size_categories_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_qv_button_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'background_qv_button_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_title_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'size_title_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_price_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_price_sale_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'size_price_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_review_count_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_rated_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_unrated_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_sale_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'background_sale_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'color_hot_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting( 'background_hot_2' , array(
		'default' => '',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_control( new Bwp_qv_button( $wp_customize,'bwp_qv_button', array(
		'section' => 'bwp-qv_button',
		'settings' => [
			'color_button_2' => 'color_button_2',
			'background_button_2' => 'background_button_2',
			'color_categories_2' => 'color_categories_2',
			'size_categories_2' => 'size_categories_2',
			'color_qv_button_2' => 'color_qv_button_2',
			'background_qv_button_2' => 'background_qv_button_2',
			'color_title_2' => 'color_title_2',
			'size_title_2' => 'size_title_2',
			'color_price_2' => 'color_price_2',
			'color_price_sale_2' => 'color_price_sale_2',
			'size_price_2' => 'size_price_2',
			'color_review_count_2' => 'color_review_count_2',
			'color_rated_2' => 'color_rated_2',
			'color_unrated_2' => 'color_unrated_2',
			'color_sale_2' => 'color_sale_2',
			'background_sale_2' => 'background_sale_2',
			'color_hot_2' => 'color_hot_2',
			'background_hot_2' => 'background_hot_2',
		],
	)));