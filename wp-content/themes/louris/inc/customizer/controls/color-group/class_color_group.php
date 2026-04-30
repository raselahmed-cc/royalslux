<?php
/**
 * Color group control
 */

class Louris_Color_Group extends WP_Customize_Control {

	public $type = 'bwp-color-group-control';

	public $remove_bordertop = false;

	public function enqueue() {
		wp_enqueue_script( 'bwp-pickr', get_template_directory_uri() . '/assets/vendors/pickr/pickr.min.js', array( 'jquery' ), '1.8.2', true );
	}

	public function render_content() {
		?>
			<div class="bwp-color-group<?php echo esc_attr($this->remove_bordertop  ? ' border-top-none' : ''); ?>">
				<?php if ( $this->label ) { ?>
					<div class="bwp-color-title"><?php echo esc_html( $this->label ); ?></div>
				<?php } ?>
				<div class="bwp-color-controls">
					<?php foreach ( array_keys( $this->settings ) as $key => $value ) : ?>
						<div class="bwp-color-control" data-control-id="<?php echo esc_attr( $this->settings[ $value ]->id ); ?>">
							<div class="bwp-color-tooltip">
								<?php
									if ( $key === 0 ) {
										esc_html_e( 'Normal', 'louris' );
									} else {
										esc_html_e( 'Hover', 'louris' );
									}
								?>
							</div>
							<div class="bwp-color-picker" data-default-color="<?php echo esc_attr( $this->settings[ $value ]->default ); ?>" style="background-color: <?php echo esc_attr( $this->value( $value ) ); ?>;"></div>
							<input type="text" name="<?php echo esc_attr( $this->settings[ $value ]->id ); ?>" value="<?php echo esc_attr( $this->value( $value ) ); ?>" class="bwp-color-input" <?php $this->link( $value ); ?> />
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php 
	}
}