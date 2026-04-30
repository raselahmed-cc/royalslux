<?php
/**
 * Header Builder
 * Mobile Offcanvas Menu Component
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

echo '<div class="bwp-builder-item bwp-component-mobile_offcanvas_menu" data-component-id="mobile_offcanvas_menu">'; 
    $this->customizer_edit_button();
    $location = 'main_navigation' ;
    if( has_nav_menu( 'mobile' ) ) {
        $location = 'mobile';
    }

    echo '<div class="mobile-offcanvas-menu-content">';
    
        do_action( 'louris_before_header_builder_mobile_offcanvas_menu_output' ); 
        
        $main_site_nav_mobile_classes = apply_filters( 'louris_site_navigation_mobile_class', array( 'bwp-dropdown', 'main-navigation' ) );

        ?>

        <nav id="site-navigation-mobile" class="<?php echo esc_attr( implode( ' ', $main_site_nav_mobile_classes ) ); ?>">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => has_nav_menu( $location ) ? $location : '',
                    'menu_id'        => "$location-menu",
                    'menu_class'     => 'bwp-dropdown-ul menu',
                    'walker'         => new louris_mega_menu_walker,
                )
            );
            ?>
        </nav><!-- #site-navigation -->

        <?php do_action( 'louris_after_header_builder_mobile_offcanvas_menu_output' ); 
    echo '</div>';
    ?>
<?php
echo '</div>';

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound