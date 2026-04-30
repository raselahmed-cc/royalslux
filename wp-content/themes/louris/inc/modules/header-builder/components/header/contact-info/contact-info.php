<?php
/**
 * Header Builder
 * Contact Info Component
 */ ?>

<div class="bwp-builder-item bwp-component-contact_info" data-component-id="contact_info">
    <?php 
    $this->customizer_edit_button();
    
    // @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
    $email 	        = get_theme_mod( 'header_contact_mail', esc_html__( 'office@example.org', 'louris' ) );
    $phone	        = get_theme_mod( 'header_contact_phone', esc_html__( '111222333', 'louris' ) ); 
    // @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

    ?>

    <div class="header-contact">
        <?php if ( $email ) : ?>
            <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><i class="bwp-svg-icon"><?php louris_get_svg_icon( 'icon-mail', true ); ?></i><?php echo esc_html( antispambot( $email ) ); ?></a>
        <?php endif; ?>
        <?php if ( $phone ) : ?>
            <a href="tel:<?php echo esc_attr( $phone ); ?>"><i class="bwp-svg-icon"><?php louris_get_svg_icon( 'icon-phone', true ); ?></i><?php echo esc_html( $phone ); ?></a>
        <?php endif; ?>					
    </div>
</div>