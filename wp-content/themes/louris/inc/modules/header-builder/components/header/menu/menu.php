<?php
/**
 * Header Builder
 * Menu Component
 */

echo '<div class="bwp-builder-item bwp-component-menu" data-component-id="menu">';
$this->customizer_edit_button();

echo '<div class="wpbingo-menu-wrapper">
        <div class="megamenu">
            <nav class="navbar-default main-navigation">
                <div class="bwp-navigation primary-navigation navbar-mega" data-text_close="' . esc_html__('Close', 'louris') . '">';
                if (function_exists('wp_nav_menu')) {
                    if (has_nav_menu('main_navigation')) {
                        ?>
                        <nav id="site-navigation" class="louris-dropdown">
                            <?php
                            wp_nav_menu(
                                array(
                                    'theme_location' => 'main_navigation',
                                    'menu_id'        => 'primary-menu',
                                    'menu_class'     => 'louris-dropdown-ul menu',
                                    'walker'         => new louris_mega_menu_walker,
                                )
                            );
                            ?>
                        </nav><!-- #site-navigation -->
                        <?php
                    } else {
                        if (is_user_logged_in()) {
                            echo '<div class="no-menu">' . esc_html__("Please assign a menu to the Main Menu in Appearance > Menus", 'louris') . '</div>';
                        }
                    }
                }
                echo '</div>
            </nav>
        </div>       
    </div>';
echo '</div>';
