<?php
/**
 * Header Builder
 * Account Icon Text Component
 */ 
$account_icon_text_svg = get_theme_mod( 'louris_account_icon_text_change', '' );
$account_text_logged_in = get_theme_mod( 'bwp_account_text_logged_in', esc_html__( 'My account', 'louris' ) );
$account_text_logged_out = get_theme_mod( 'bwp_account_text_logged_out', esc_html__( 'Login / Register', 'louris' ) );
?>

<div class="bwp-builder-item bwp-component-account-icon-text" data-component-id="account_icon_text">
    <?php $this->customizer_edit_button(); ?>
    <div class="login-header">
        <?php if (is_user_logged_in()) { ?>
            <a class="active-login text-icon-flex" href="<?php echo get_permalink(wc_get_page_id('myaccount')); ?>">
                <span class="bwp-svg-icon">
                    <?php 
                        if ( ! empty( $account_icon_text_svg ) ) {
                            echo file_get_contents( esc_url( $account_icon_text_svg ) );
                        } else {
                            louris_get_svg_icon( 'icon-account', true );
                        }
                    ?>
                </span>
                <span class="with-text">
                    <?php echo esc_html( $account_text_logged_in ); ?>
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
            <a class="active-login login-side text-icon-flex" href="#">
                <span class="bwp-svg-icon">
                    <?php 
                        if ( ! empty( $account_icon_text_svg ) ) {
                            echo file_get_contents( esc_url( $account_icon_text_svg ) );
                        } else {
                            louris_get_svg_icon( 'icon-account', true );
                        }
                    ?>
                </span>
                <span class="with-text">
                    <?php echo esc_html( $account_text_logged_out ); ?>
                </span>
            </a>
            <?php if ( !is_account_page() ) {louris_login_form();} ?>
        <?php } ?>
    </div>
</div>