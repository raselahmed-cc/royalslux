<?php
/**
 * Alpha color control
 */

class Louris_Alpha_Color extends WP_Customize_Control {

	public $type = 'bwp-alpha-color';

	public $remove_bordertop = false;

	public function enqueue() {
		wp_enqueue_script( 'bwp-pickr', get_template_directory_uri() . '/assets/vendors/pickr/pickr.min.js', array( 'jquery' ), '1.8.2', true );
	}

	public function render_content() {
		?>
			<div class="bwp-color-control<?php echo esc_attr( $this->remove_bordertop ? ' border-top-none' : ''); ?>">
				<?php if ( $this->label ) { ?>
					<div class="bwp-color-title"><?php echo esc_html( $this->label ); ?></div>
				<?php } ?>
				<div class="bwp-color-picker" data-default-color="<?php echo esc_attr( $this->settings['default']->default ); ?>" style="background-color: <?php echo esc_attr( $this->value() ); ?>;"></div>
				<input type="text" value="<?php echo esc_attr( $this->value() ); ?>" class="bwp-color-input" <?php $this->link(); ?> />
			</div>
		<?php 
	}
}

class Louris_Alpha_Color_Border_Bottom extends Louris_Alpha_Color {
	public $type = 'bwp-alpha-color bwp-alpha-color-border-bottom';
}