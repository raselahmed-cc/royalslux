<?php ///////////////HEADER CAMPAR
	$wp_customize->add_section('bwp-header_campbar', array(
		'title'          => 'Wpbingo Campaign Bar',
		'priority' => 5,
	));

	//---- Show campbar
	class Header_show_campbar extends WP_Customize_Control{
		public $type = 'header_show_campbar';
		public function render_content(){ ?>
			<div class="filed-flex">
				<div class="cus-label"><?php echo esc_html__('Show campbar','louris'); ?></div>
				<div class="switch-options">
					<input type="checkbox" value="<?php echo esc_attr($this->value('header_show_campbar')); ?>" <?php $this->link('header_show_campbar'); ?>>
					<label class="disable"></label>
				</div>
			</div>
		<?php }
	}
	$wp_customize->add_setting( 'header_show_campbar' , array(
		'default' => false, 
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'refresh',
	));
	$wp_customize->add_control(new Header_show_campbar(
		$wp_customize,'header_show_campbar',
		array(
			'label' => esc_html__('Show campbar','louris'),
			'section' => 'bwp-header_campbar',
			'settings' => [
				'header_show_campbar' => 'header_show_campbar'
			]
		)
	));

	//---- Campbar
	class Header_campbar extends WP_Customize_Control{
		public $type = 'header_campbar';
		public function render_content(){ ?>
			<div class="filed-flex">
				<div class="bwp-drop-control">
					<div class="d-flex">
						<div class="bwp-drag-drop-items bwp-drag-drop-toggle" data-value="campbar">
							<div class="bwp-drag-drop-item" style="cursor: pointer;">
								<?php echo esc_html__('Campbar','louris'); ?>
								<div class="icon-show"><i class="feather-chevron-down"></i></div>
							</div>
						</div>
					</div>
					<div class="bwp-drag-drop-content bwp-drag-drop-toggle" data-value="campbar">
						<div class="drag-option">
							<div class="cus-label"><?php echo esc_html__('Show marquee','louris'); ?></div>
							<div class="switch-options">
								<input type="checkbox" value="<?php echo esc_attr($this->value('marquee_campbar')); ?>" <?php $this->link('marquee_campbar'); ?>>
								<label class="disable"></label>
							</div>
						</div>
						<div class="drag-option">
							<div class="customize-control-title"><?php echo esc_html__('Content','louris'); ?></div>
							<textarea type="text" value="<?php echo esc_attr($this->value('content_campbar')); ?>" <?php $this->link('content_campbar'); ?>></textarea>
						</div>
						<div class="drag-option">
							<div class="customize-control-title"><?php echo esc_html__('Link','louris'); ?></div>
							<input type="text" value="<?php echo esc_attr($this->value('link_campbar')); ?>" <?php $this->link('link_campbar'); ?>>
						</div>	
						<div class="drag-option">
							<span class="customize-control-title"><?php echo esc_html__('Color','louris'); ?></span>
							<input type="text" class="bwp-input-color" data-default-color="" value="<?php echo esc_attr($this->value('color_campbar')); ?>" <?php $this->link('color_campbar'); ?> />
						</div>
						<div class="drag-option">
							<span class="customize-control-title"><?php echo esc_html__('Font size(px)','louris'); ?></span>
							<input type="number" min="0" value="<?php echo esc_attr($this->value('campbar_size')); ?>" <?php $this->link('campbar_size'); ?> />
						</div>
						<div class="drag-option">
							<span class="customize-control-title"><?php echo esc_html__('Marquee loop(count)','louris'); ?></span>
							<input type="number" min="0" value="<?php echo esc_attr($this->value('loop_marquee_campbar')); ?>" <?php $this->link('loop_marquee_campbar'); ?> />
						</div>
						<div class="drag-option">
							<span class="customize-control-title"><?php echo esc_html__('Marquee gap(px)','louris'); ?></span>
							<input type="number" min="0" value="<?php echo esc_attr($this->value('gap_marquee_campbar')); ?>" <?php $this->link('gap_marquee_campbar'); ?> />
						</div>
						<div class="drag-option">
							<span class="customize-control-title"><?php echo esc_html__('Marquee delay(s)','louris'); ?></span>
							<input type="number" min="0" value="<?php echo esc_attr($this->value('delay_marquee_campbar')); ?>" <?php $this->link('delay_marquee_campbar'); ?> />
						</div>
					</div>
					<input class="bwp-drag-drop-input" type="hidden" <?php $this->link('header_campbar'); ?> value="<?php echo esc_attr( $this->value('header_campbar') ); ?>">
				</div>
			</div>
		<?php }
	}
	$wp_customize->add_setting( 'header_campbar', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_input',
	) );

	//---- Campbar marquee
	$wp_customize->add_setting( 'marquee_campbar' , array(
		'default' => false, 
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'refresh',
	));

	//---- Campbar link
	$wp_customize->add_setting( 'link_campbar' , array(
		'default' => '#',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'refresh',
	));

	//---- Campbar content
	$wp_customize->add_setting( 'content_campbar' , array(
		'default' => 'Freeship Code Today: 50+ codes for free shipping off 60%',
		'sanitize_callback' => 'sanitize_html',
		'transport' => 'refresh',
	));

	//---- Campbar color
	$wp_customize->add_setting( 'color_campbar' , array(
		'default' => '#fff',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));

	//---- Campbar marquee loop
	$wp_customize->add_setting( 'loop_marquee_campbar' , array(
		'default' => 10,
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'refresh',
	));

	//---- Campbar marquee gap
	$wp_customize->add_setting( 'gap_marquee_campbar' , array(
		'default' => 15,
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'refresh',
	));

	//---- Campbar marquee delay
	$wp_customize->add_setting( 'delay_marquee_campbar' , array(
		'default' => 6,
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'refresh',
	));

	//---- Campbar size
	$wp_customize->add_setting( 'campbar_size' , array(
		'default' => 12,
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));

	//---- Campbar url
	$wp_customize->add_setting( 'url_campbar' , array(
		'default' => '#',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'refresh',
	));

	$wp_customize->add_control( new Header_campbar( $wp_customize, 'header_campbar', array(
		'section' => 'bwp-header_campbar',
		'settings' => [
			'header_campbar' => 'header_campbar',
			'marquee_campbar' => 'marquee_campbar',
			'content_campbar' => 'content_campbar',
			'link_campbar' => 'link_campbar',
			'color_campbar' => 'color_campbar',
			'loop_marquee_campbar' => 'loop_marquee_campbar',
			'gap_marquee_campbar' => 'gap_marquee_campbar',
			'delay_marquee_campbar' => 'delay_marquee_campbar',
			'campbar_size' => 'campbar_size',
			'url_campbar' => 'url_campbar',
		],
	)));
	
	//---- background image
	class Header_image_campbar extends WP_Customize_Control{
		public $type = 'header_image_campbar';
		public function render_content(){ ?>
			<div class="bwp-bg-img full-width">
				<div class="drag-option">
					<?php $value = get_theme_mod( 'header_image_campbar', '' ); ?>
					<span class="customize-control-title"><?php echo esc_html__('Background Image','louris'); ?></span>
					<div class="container-image">
						<?php if($value){ ?><img src="<?php echo esc_url($value); ?>" /><?php } ?>
					</div>
					<div class="group-btn-image">
						<?php if($value){ ?>
							<input type="button" class="bwp-select-image have-image" value="<?php echo esc_attr__( 'Select Image', 'louris' ); ?>" />
							<input type="button" class="bwp-remove-image" value="<?php echo esc_attr__( 'Remove Image', 'louris' ); ?>" />
						<?php }else{ ?>
							<input type="button" class="bwp-select-image " value="<?php echo esc_attr__( 'Select Image', 'louris' ); ?>" />
							<input type="button" class="bwp-remove-image hidden" value="<?php echo esc_attr__( 'Remove Image', 'louris' ); ?>" />
						<?php } ?>
					</div>
					<input type="hidden" class="bwp-input-image" data-default-color="" value="<?php echo esc_attr($this->value('header_image_campbar')); ?>" <?php $this->link('header_image_campbar'); ?> />
				</div>
			</div>
		<?php }
	}
	$wp_customize->add_setting( 'header_image_campbar' , array(
		'default' => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport' => 'refresh', 
	));
	$wp_customize->add_control(new Header_image_campbar(
		$wp_customize,'header_image_campbar',
		array(
			'label' => esc_html__('Background Image','louris'),
			'section' => 'bwp-header_campbar',
			'settings' => [
				'header_image_campbar' => 'header_image_campbar'
			]
		)
	));

	//---- background color
	$wp_customize->add_setting( 'background_color_campbar' , array(
		'default' => '#212121',
		'sanitize_callback' => 'sanitize_color',
		'transport' => 'postMessage',
	));
	$wp_customize->add_control('background_color_campbar', array(
		'label'   => esc_html__('Background Color','louris'),
		'section' => 'bwp-header_campbar',
		'type'    => 'color',
	));

	//---- padding
	class Padding_header_campbar extends WP_Customize_Control{
		public $type = 'padding_campbar';
		public function render_content(){ ?>
			<span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
			<table class="tg">
				<thead>
					<tr>
						<th><?php echo esc_html__('Top','louris') ?></th>
						<th><?php echo esc_html__('Right','louris') ?></th>
						<th><?php echo esc_html__('Bottom','louris') ?></th>
						<th><?php echo esc_html__('Left','louris') ?></th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><input type="<?php echo esc_attr($this->type); ?>" value="<?php echo esc_attr($this->value('padding_top_campbar')); ?>" <?php $this->link('padding_top_campbar'); ?> /></td>
						<td><input type="<?php echo esc_attr($this->type); ?>" value="<?php echo esc_attr($this->value('padding_right_campbar')); ?>" <?php $this->link('padding_right_campbar'); ?> /></td>
						<td><input type="<?php echo esc_attr($this->type); ?>" value="<?php echo esc_attr($this->value('padding_bottom_campbar')); ?>" <?php $this->link('padding_bottom_campbar'); ?> /></td>
						<td><input type="<?php echo esc_attr($this->type); ?>" value="<?php echo esc_attr($this->value('padding_left_campbar')); ?>" <?php $this->link('padding_left_campbar'); ?> /></td>
						<td>px</td>
					</tr>
				</tbody>
			</table>
		<?php }
	}
	$wp_customize->add_setting('padding_top_campbar', array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting('padding_right_campbar', array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting('padding_bottom_campbar', array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_setting('padding_left_campbar', array(
		'default' => '',
		'sanitize_callback' => 'sanitize_input',
		'transport' => 'postMessage',
	));
	$wp_customize->add_control(new Padding_header_campbar(
		$wp_customize,'padding_campbar',
		array(
			'label' => esc_html__('Padding','louris'),
			'section' => 'bwp-header_campbar',
			'settings' => [
				'padding_top_campbar' => 'padding_top_campbar',
				'padding_right_campbar' => 'padding_right_campbar',
				'padding_bottom_campbar' => 'padding_bottom_campbar',
				'padding_left_campbar' => 'padding_left_campbar'
			],
			'type' => 'number'
		)
	));