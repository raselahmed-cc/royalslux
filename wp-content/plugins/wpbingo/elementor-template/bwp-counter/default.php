<div class="bwp-counter-container">
	<div <?php $this->print_render_attribute_string( 'counter' ); ?>>
		<?php if ( 'layout-1' === $settings['counter_layout'] ) { ?>
			<?php
				$this->render_icon();
			?>
			<div class="bwp-counter-number-title-wrap">
				<?php
					$this->render_counter_number();
				?>
				<?php
					$this->render_counter_title();
				?>
			</div>
		<?php } elseif ( 'layout-2' === $settings['counter_layout'] ) { ?>
			<?php
			$this->render_icon();
			$this->render_counter_title();
			$this->render_counter_number();
		}elseif ( 'layout-3' === $settings['counter_layout'] ) {
			?>
			<div class="bwp-icon-number-wrap">
				<?php
					$this->render_counter_number();
					$this->render_icon();
				?>
			</div>
			<?php
				$this->render_counter_title();
			?>
		<?php } ?>
	</div>
</div>