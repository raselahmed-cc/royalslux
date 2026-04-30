<?php
function louris_customize_css() {
    ob_start();
?>

<?php if(get_theme_mod('font_family_base', '') && get_theme_mod('font_family_base', '') != 'Default' ) { ?>
    <link href="https://fonts.googleapis.com/css2?family=<?php echo wp_kses_post(get_theme_mod('font_family_base', '')); ?>:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<?php } ?>

<?php if(get_theme_mod('font_family_heading', '') && get_theme_mod('font_family_heading', '') != 'Default' ) { ?>
    <link href="https://fonts.googleapis.com/css2?family=<?php echo wp_kses_post(get_theme_mod('font_family_heading', '')); ?>:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<?php } ?>

<style type="text/css">
    <?php if(
        get_theme_mod('gray_dark', '') ||
        get_theme_mod('theme_color', '') ||
        get_theme_mod('text_color', '') ||
        get_theme_mod('button_color', '') ||
        get_theme_mod('border_color', '') ||
        get_theme_mod('hover_color', '') ||
        get_theme_mod('font_family_base', '') ||
        get_theme_mod('font_family_heading', '') ||
        get_theme_mod('font_size_heading', '') ||
        get_theme_mod('font_size_body', '') ||
        get_theme_mod('gap_marquee_campbar', '') ||
        get_theme_mod('delay_marquee_campbar', '')
    ) { ?>
        /* $opacity-to-hex: (
            0: '00',
            0.05: '0C',
            0.08: '14',
            0.1: '1A',
            0.15: '26',
            0.2: '33',
            0.25: '3F',
            0.3: '4C',
            0.35: '59',
            0.4: '66',
            0.45: '72',
            0.5: '7F',
            0.55: '8C',
            0.6: '99',
            0.65: 'A5',
            0.7: 'B2',
            0.75: 'BF',
            0.8: 'CC',
            0.85: 'D8',
            0.9: 'E5',
            0.95: 'F2',
            1: 'FF'
        ); */
        :root {
            <?php if(get_theme_mod('gray_dark', '')) { 
				$gray_dark = get_theme_mod('gray_dark', '');
			?>
                --gray-dark:<?php echo esc_attr($gray_dark); ?>;
                --gray-dark-5:<?php echo esc_attr($gray_dark); ?>0C;
                --gray-dark-8:<?php echo esc_attr($gray_dark); ?>14;
                --gray-dark-10:<?php echo esc_attr($gray_dark); ?>1A;
                --gray-dark-15:<?php echo esc_attr($gray_dark); ?>26;
                --gray-dark-20:<?php echo esc_attr($gray_dark); ?>33;
                --gray-dark-25:<?php echo esc_attr($gray_dark); ?>3f;
                --gray-dark-40:<?php echo esc_attr($gray_dark); ?>66;
                --gray-dark-50:<?php echo esc_attr($gray_dark); ?>7f;
                --gray-dark-75:<?php echo esc_attr($gray_dark); ?>bf;
                --gray-dark-80:<?php echo esc_attr($gray_dark); ?>cc;
            <?php } ?>

            <?php if(get_theme_mod('theme_color', '')) { 
				$theme_color = get_theme_mod('theme_color', '');
			?>
                --theme-color:<?php echo esc_attr($theme_color); ?>;
                --theme-color-8:<?php echo esc_attr($theme_color); ?>14;
                --theme-color-25:<?php echo esc_attr($theme_color); ?>3f;
                --theme-color-50:<?php echo esc_attr($theme_color); ?>7f;
                --theme-color-60:<?php echo esc_attr($theme_color); ?>99;
                --theme-color-75:<?php echo esc_attr($theme_color); ?>bf;
            <?php } ?>

            <?php if(get_theme_mod('text_color', '')) { 
				$text_color = get_theme_mod('text_color', '');
			?>
                --text-color:<?php echo esc_attr($text_color); ?>;
                --text-color-25:<?php echo esc_attr($text_color); ?>3f;
                --text-color-50:<?php echo esc_attr($text_color); ?>7f;
                --text-color-75:<?php echo esc_attr($text_color); ?>bf;
            <?php } ?>

            <?php if(get_theme_mod('button_color', '')) { 
				$button_color = get_theme_mod('button_color', '');
			?>
                --button-color:<?php echo esc_attr($button_color); ?>;
                --button-color-25:<?php echo esc_attr($button_color); ?>3f;
                --button-color-50:<?php echo esc_attr($button_color); ?>7f;
                --button-color-75:<?php echo esc_attr($button_color); ?>bf;
            <?php } ?>

            <?php if(get_theme_mod('border_color', '')) { 
				$border_color = get_theme_mod('border_color', '');
			?>
                --border-color:<?php echo esc_attr($border_color); ?>;
                --border-color-10:<?php echo esc_attr($border_color); ?>19;
                --border-color-25:<?php echo esc_attr($border_color); ?>3f;
                --border-color-50:<?php echo esc_attr($border_color); ?>7f;
                --border-color-75:<?php echo esc_attr($border_color); ?>bf;
            <?php } ?>

            <?php if(get_theme_mod('hover_color', '')) { 
				$hover_color = get_theme_mod('hover_color', '');
			?>
                --hover-color:<?php echo esc_attr($hover_color); ?>;
                --hover-color-25:<?php echo esc_attr($hover_color); ?>3f;
                --hover-color-50:<?php echo esc_attr($hover_color); ?>7f;
                --hover-color-75:<?php echo esc_attr($hover_color); ?>bf;
                --hover-color-80:<?php echo esc_attr($hover_color); ?>cc;
            <?php } ?>

            <?php if(get_theme_mod('font_family_base', '')) { ?>
                --font-family-base:<?php echo wp_kses_post(get_theme_mod('font_family_base', '')); ?>;
            <?php } ?>

            <?php if(get_theme_mod('font_family_heading', '')) { ?>
                --font-family-heading:<?php echo wp_kses_post(get_theme_mod('font_family_heading', '')); ?>;
            <?php } ?>

            <?php if(get_theme_mod('font_size_body', '')) { ?>
                --font-size-body:<?php echo wp_kses_post(get_theme_mod('font_size_body', '')); ?>px;
            <?php } ?>

            <?php if(get_theme_mod('font_size_heading', '')) { ?>
                --font-size-heading:<?php echo wp_kses_post(get_theme_mod('font_size_heading', '')); ?>px;
            <?php } ?>

            <?php if(get_theme_mod('gap_marquee_campbar', '')) { ?>
                --gap-marquee-campbar:<?php echo wp_kses_post(get_theme_mod('gap_marquee_campbar', '')); ?>px;
            <?php } ?>

            <?php if(get_theme_mod('delay_marquee_campbar', '')) { ?>
                --delay-marquee-campbar:<?php echo wp_kses_post(get_theme_mod('delay_marquee_campbar', '')); ?>s;
            <?php } ?>
        }
    <?php } ?>

    <?php
        include( get_template_directory() . '/inc/customizer/apply/product-card.php' );
        include( get_template_directory() . '/inc/customizer/apply/product-single.php' );
        include( get_template_directory() . '/inc/customizer/apply/header-campbar.php' );
    ?>
</style>

<?php
    echo ob_get_clean();
}
add_action( 'wp_head', 'louris_customize_css');
?>