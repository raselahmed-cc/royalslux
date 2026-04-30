<?php
/**
 * Header Builder
 * Account Icon Component
 */ 
$account_icon_svg = get_theme_mod( 'louris_account_icon_change', '' );
?>

<div class="bwp-builder-item bwp-component-account-icon" data-component-id="account_icon">
    <?php $this->customizer_edit_button(); ?>
    <div class="login-header">
        <?php if (is_user_logged_in()) { ?>
            <a class="active-login" href="<?php echo get_permalink(wc_get_page_id('myaccount')); ?>">
                <span class="bwp-svg-icon">
                    <?php 
                        if ( ! empty( $account_icon_svg ) ) {
                            echo file_get_contents( esc_url( $account_icon_svg ) );
                        } else {
                            louris_get_svg_icon( 'icon-account', true );
                        }
                    ?>
                </span>
            </a>
            <div class="wp-dropdown-my-account">
                <ul>
                    <?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
                        <li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); ?>">
                            <a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"><?php echo esc_html( $label ); ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php } else { ?>
            <a class="active-login login-side" href="#">
                <span class="bwp-svg-icon">
                    <?php 
                        if ( ! empty( $account_icon_svg ) ) {
                            echo file_get_contents( esc_url( $account_icon_svg ) );
                        } else {
                            louris_get_svg_icon( 'icon-account', true );
                        }
                    ?>
                </span>
            </a>
            <?php if ( !is_account_page() ) {louris_login_form();} ?>
        <?php } ?>
    </div>
</div>