<?php
/**
 * Header Builder
 * Shortcode Component
 */ 
$shortcode_content = get_theme_mod( 'bwp_shortcode_1', '' );
?>

<div class="bwp-builder-item bwp-component-shortcode" data-component-id="shortcode">
    <?php $this->customizer_edit_button(); ?>
    <div class="shortcode">
        <?php 
        if ( empty( $shortcode_content ) ) {
            echo '<p class="notice">' . esc_html__( 'Please enter a shortcode in the Customizer.', 'louris' ) . '</p>';
        } else {
            echo do_shortcode( $shortcode_content );
        }
        ?>
    </div>
</div>