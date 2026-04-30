<?php
/**
 * Version:            1.0.0
 * Theme Name:         louris * Theme URI:          http://wpbingosite.com/themes/louris/
 * Author:             Wpbingo
 * Author URI:         http://wpbingosite.com/
 * License:            GNU General Public License v2 or later
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<?php
	$background_page = louris_config_header()->background_page;
	$checkout_page_style = louris_config_header()->checkout_page_style;
?>
<!--<![endif]-->
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width">
	<link rel="profile" href="//gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php louris_loading_overlay(); ?>
<div id='page' class="hfeed page-wrapper  <?php echo esc_attr($checkout_page_style) ; ?>" <?php if($background_page) { ?>style="background-image: url('<?php echo esc_url($background_page); ?>');background-repeat:no-repeat;background-position:top center;"<?php } ?>>
<?php do_action( 'louris_header' ); ?>
<div id="bwp-main" class="bwp-main">
<?php louris_get_page_title(); ?>