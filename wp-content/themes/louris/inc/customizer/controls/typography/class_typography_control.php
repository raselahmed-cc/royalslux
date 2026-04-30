<?php
/**
 * Custom Control for Typography
 */
if ( class_exists( 'WP_Customize_Control' ) ) {
	class Louris_Typography_Control extends WP_Customize_Control {

		public $type = 'bwp-typography-control';

		public $is_responsive;

		public function render_content() {
				if ( isset( $this->input_attrs['step'] ) ) {
					$step = $this->input_attrs['step'];
				} else {
					$step = 1;
				}

				if ( isset( $this->input_attrs['unit'] ) ) {
					$unit = $this->input_attrs['unit'];
				} else {
					$unit = 'px';
				}

				$responsive = '';
				if ( !$this->is_responsive ) {
					$responsive = 'noresponsive';
				}
			?>
			<label>
				<span class="customize-control-title">
					<?php echo esc_html( $this->label ); ?>
					<span class="typography-tooltip-trigger dashicons dashicons-edit"></span>
				</span>
				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
				<?php endif; ?>
			</label>

			<div class="typography-tooltip-wrapper">
				<div class="typography-tooltip-content">
					<div class="bwp-control-wrapper">
						<div class="range-slider-wrapper responsive-control-range">
							<div class="device-heading">				
								<label for="<?php echo esc_attr($this->id); ?>-font-size"><?php esc_html_e( 'Font Size', 'louris' ); ?></label>
								<?php if ( $this->is_responsive ) : ?>
									<ul class="bwp-devices-preview">
										<li class="desktop"><button type="button" class="preview-desktop active" data-device="desktop"><i class="dashicons dashicons-desktop"></i></button></li>
										<li class="tablet"><button type="button" class="preview-tablet" data-device="tablet"><i class="dashicons dashicons-tablet"></i></button></li>
										<li class="mobile"><button type="button" class="preview-mobile" data-device="mobile"><i class="dashicons dashicons-smartphone"></i></button></li>
									</ul>
								<?php endif; ?>
							</div>				
							<div class="range-slider responsive-control-desktop active <?php echo esc_attr( $responsive ); ?>">
								<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'size_desktop' ) ); ?>" <?php $this->link( 'size_desktop' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
								<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'size_desktop' ) ); ?>" <?php $this->link( 'size_desktop' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
								<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
							</div>
							<?php if ( $this->is_responsive ) : ?>
								<div class="range-slider responsive-control-tablet">
									<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'size_tablet' ) ); ?>" <?php $this->link( 'size_tablet' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'size_tablet' ) ); ?>" <?php $this->link( 'size_tablet' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
								</div>
								<div class="range-slider responsive-control-mobile">
									<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'size_mobile' ) ); ?>" <?php $this->link( 'size_mobile' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'size_mobile' ) ); ?>" <?php $this->link( 'size_mobile' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
								</div>		
							<?php endif; ?>								
						</div>
						<div class="range-slider-wrapper responsive-control-range">
							<div class="device-heading">				
								<label for="<?php echo esc_attr($this->id); ?>-line-height"><?php esc_html_e( 'Line Height', 'louris' ); ?></label>
								<?php if ( $this->is_responsive ) : ?>
									<ul class="bwp-devices-preview">
										<li class="desktop"><button type="button" class="preview-desktop active" data-device="desktop"><i class="dashicons dashicons-desktop"></i></button></li>
										<li class="tablet"><button type="button" class="preview-tablet" data-device="tablet"><i class="dashicons dashicons-tablet"></i></button></li>
										<li class="mobile"><button type="button" class="preview-mobile" data-device="mobile"><i class="dashicons dashicons-smartphone"></i></button></li>
									</ul>
								<?php endif; ?>
							</div>				
							<div class="range-slider responsive-control-desktop active <?php echo esc_attr( $responsive ); ?>">
								<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'line_height_desktop' ) ); ?>" <?php $this->link( 'line_height_desktop' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
								<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'line_height_desktop' ) ); ?>" <?php $this->link( 'line_height_desktop' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
								<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
							</div>
							<?php if ( $this->is_responsive ) : ?>
								<div class="range-slider responsive-control-tablet">
									<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'line_height_tablet' ) ); ?>" <?php $this->link( 'line_height_tablet' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'line_height_tablet' ) ); ?>" <?php $this->link( 'line_height_tablet' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
								</div>
								<div class="range-slider responsive-control-mobile">
									<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'line_height_mobile' ) ); ?>" <?php $this->link( 'line_height_mobile' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'line_height_mobile' ) ); ?>" <?php $this->link( 'line_height_mobile' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
								</div>		
							<?php endif; ?>								
						</div>
						<div class="range-slider-wrapper responsive-control-range">
							<div class="device-heading">				
								<label for="<?php echo esc_attr($this->id); ?>-letter-spacing"><?php esc_html_e( 'Letter Spacing', 'louris' ); ?></label>
								<?php if ( $this->is_responsive ) : ?>
									<ul class="bwp-devices-preview">
										<li class="desktop"><button type="button" class="preview-desktop active" data-device="desktop"><i class="dashicons dashicons-desktop"></i></button></li>
										<li class="tablet"><button type="button" class="preview-tablet" data-device="tablet"><i class="dashicons dashicons-tablet"></i></button></li>
										<li class="mobile"><button type="button" class="preview-mobile" data-device="mobile"><i class="dashicons dashicons-smartphone"></i></button></li>
									</ul>
								<?php endif; ?>
							</div>				
							<div class="range-slider responsive-control-desktop active <?php echo esc_attr( $responsive ); ?>">
								<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'letter_spacing_desktop' ) ); ?>" <?php $this->link( 'letter_spacing_desktop' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
								<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'letter_spacing_desktop' ) ); ?>" <?php $this->link( 'letter_spacing_desktop' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
								<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
							</div>
							<?php if ( $this->is_responsive ) : ?>
								<div class="range-slider responsive-control-tablet">
									<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'letter_spacing_tablet' ) ); ?>" <?php $this->link( 'letter_spacing_tablet' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'letter_spacing_tablet' ) ); ?>" <?php $this->link( 'letter_spacing_tablet' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
								</div>
								<div class="range-slider responsive-control-mobile">
									<input class="range-slider__range" type="range" value="<?php echo esc_attr( $this->value( 'letter_spacing_mobile' ) ); ?>" <?php $this->link( 'letter_spacing_mobile' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<input class="range-slider__value" type="number" value="<?php echo esc_attr( $this->value( 'letter_spacing_mobile' ) ); ?>" <?php $this->link( 'letter_spacing_mobile' ); ?> min="<?php echo esc_attr( $this->input_attrs['min'] ); ?>" max="<?php echo absint( $this->input_attrs['max'] ); ?>" step="<?php echo esc_attr( $step ); ?>">
									<span class="range-slider__unit"><?php echo esc_html( $unit ); ?></span>
								</div>		
							<?php endif; ?>								
						</div>
					</div>

					<div class="font-weight">
						<label for="<?php echo esc_attr($this->id); ?>-font-weight"><?php esc_html_e( 'Font Weight', 'louris' ); ?></label>
						<select id="<?php echo esc_attr($this->id); ?>-font-weight" class="typography-font-weight" <?php $this->link( 'font_weight' ); ?>>
							<option value="inherit"><?php esc_html_e( 'Inherit', 'louris' ); ?></option>
							<option value="100"><?php esc_html_e( 'Thin (100)', 'louris' ); ?></option>
							<option value="200"><?php esc_html_e( 'Extra-Light (200)', 'louris' ); ?></option>
							<option value="300"><?php esc_html_e( 'Light (300)', 'louris' ); ?></option>
							<option value="400"><?php esc_html_e( 'Normal (400)', 'louris' ); ?></option>
							<option value="500"><?php esc_html_e( 'Medium (500)', 'louris' ); ?></option>
							<option value="600"><?php esc_html_e( 'Semi-Bold (600)', 'louris' ); ?></option>
							<option value="700"><?php esc_html_e( 'Bold (700)', 'louris' ); ?></option>
							<option value="800"><?php esc_html_e( 'Extra-Bold (800)', 'louris' ); ?></option>
							<option value="900"><?php esc_html_e( 'Black (900)', 'louris' ); ?></option>
						</select>
					</div>

					<div class="text-transform">
						<label for="<?php echo esc_attr($this->id); ?>-text-transform"><?php esc_html_e( 'Text Transform', 'louris' ); ?></label>
						<select id="<?php echo esc_attr($this->id); ?>-text-transform" class="typography-text-transform" <?php $this->link( 'text_transform' ); ?>>
							<option value="none"><?php esc_html_e( 'None', 'louris' ); ?></option>
							<option value="capitalize"><?php esc_html_e( 'Capitalize', 'louris' ); ?></option>
							<option value="uppercase"><?php esc_html_e( 'Uppercase', 'louris' ); ?></option>
							<option value="lowercase"><?php esc_html_e( 'Lowercase', 'louris' ); ?></option>
						</select>
					</div>

					<div class="font-style">
						<label for="<?php echo esc_attr($this->id); ?>-font-style"><?php esc_html_e( 'Font Style', 'louris' ); ?></label>
						<select id="<?php echo esc_attr($this->id); ?>-font-style" class="typography-font-style" <?php $this->link( 'font_style' ); ?>>
							<option value="normal"><?php esc_html_e( 'Normal', 'louris' ); ?></option>
							<option value="italic"><?php esc_html_e( 'Italic', 'louris' ); ?></option>
							<option value="oblique"><?php esc_html_e( 'Oblique', 'louris' ); ?></option>
						</select>
					</div>
					
				</div>
			</div>
			<?php
		}
	}
}