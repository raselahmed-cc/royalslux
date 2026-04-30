/*------------ Header campbar ----------*/
<?php 
	$background_color_campbar = esc_attr(get_theme_mod('background_color_campbar', ''));
	if ($background_color_campbar) { ?>
    .bwp-header .header-campbar {
        background: <?php echo esc_attr($background_color_campbar); ?>;
    }
<?php } ?>
<?php
	$color_campbar = esc_attr(get_theme_mod('color_campbar', ''));
	if ($color_campbar) :?>
	.bwp-header .header-campbar a { color: <?php echo esc_attr($color_campbar); ?>; }
<?php endif; ?>
<?php 
	$campbar_size = esc_attr(get_theme_mod('campbar_size', ''));
	if ($campbar_size) { ?>
    .bwp-header .header-campbar a {
        font-size: <?php echo esc_attr($campbar_size); ?>px;
    }
<?php } ?>
<?php 
	$padding_top_campbar = esc_attr(get_theme_mod('padding_top_campbar', ''));
	$padding_right_campbar = esc_attr(get_theme_mod('padding_right_campbar', ''));
	$padding_bottom_campbar = esc_attr(get_theme_mod('padding_bottom_campbar', ''));
	$padding_left_campbar = esc_attr(get_theme_mod('padding_left_campbar', ''));
	if ($padding_top_campbar || $padding_right_campbar || $padding_bottom_campbar || $padding_left_campbar) { ?>
    .bwp-header .header-campbar {
        <?php if ($padding_top_campbar) echo "padding-top: {$padding_top_campbar}px;"; ?>
        <?php if ($padding_right_campbar) echo "padding-right: {$padding_right_campbar}px;"; ?>
        <?php if ($padding_bottom_campbar) echo "padding-bottom: {$padding_bottom_campbar}px;"; ?>
        <?php if ($padding_left_campbar) echo "padding-left: {$padding_left_campbar}px;"; ?>
    }
<?php } ?>