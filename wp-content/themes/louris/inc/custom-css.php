<?php 
	$louris_settings = louris_global_settings(); 
	$repeat = isset($louris_settings['background_repeat']) && $louris_settings['background_repeat'] ? $louris_settings['background_repeat'] : "no-repeat";
	$layout = isset($louris_settings['layout']) && $louris_settings['layout'] ? $louris_settings['layout'] : "";
	$bg_image_box =	isset($louris_settings['background_box_img']) ? $louris_settings['background_box_img'] : "";
	$background_color = isset($louris_settings['background_color']) ? $louris_settings['background_color'] : "";
?>
<?php if($background_color) : ?>
	body{
		background-color: <?php echo esc_html($background_color); ?> ;
	}
<?php endif; ?>
<?php if( (isset($bg_image_box['url']) && $bg_image_box['url']) && ($layout == 'boxed' )) {?>
	body.box-layout{
	<?php if( $layout == 'boxed' && $bg_image_box['url']) : ?>
		background-image: url("<?php echo esc_url( $bg_image_box['url'] ) ?>");
		background-position: top center; 
		background-attachment: fixed;
		background-size: cover;
		background-repeat: <?php echo esc_html( $repeat )?>;	
	<?php endif; ?>
	}
<?php } ?>
<?php 
	$background_img =  isset($louris_settings['background_img']) ? $louris_settings['background_img'] : "";
	if( ( isset($background_img['url']) && $background_img['url']) && ($layout != 'boxed' ) ) { ?>
	body{
		background-image: url("<?php echo esc_url ( $background_img['url'] ); ?>");
		background-repeat: <?php echo esc_html( $repeat )?>;
	}
<?php } ?>