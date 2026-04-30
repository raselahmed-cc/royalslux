<?php
    use ElementorWpbingo\Classes\Bwp_Helper;
    global $wpdb;
    $arr = array('br' => array(), 'p' => array(), 'span' => array()); 
    $title_tag = Bwp_Helper::validate_html_tag( $settings['title_html_tag'] );
    $widget_id = 'lookbook-' . rand() . time();
    $classes = 'bwp-lookbook-products';
    $id = $this->get_id();
    $lookbook_data = [];
    if (!empty($settings['lookbook'])) {
        $lookbook_id = $settings['lookbook'];
        $lookbook_data = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM `" . $wpdb->prefix . LOOKBOOK_TABLE . "` WHERE id = %d",
                $lookbook_id
            ),
            ARRAY_A
        );
    }
?>
<div class="<?php echo trim($classes); ?>">
    <div class="lookbook-container">
        <?php if (!empty($lookbook_data)) { ?>
            <div class="item-content" >
                <div class="bwp-content-lookbook">
                    <?php $image_url = esc_url(LOOKBOOK_UPLOAD_URL_IMAGE . '/' . UPLOAD_FOLDER_NAME . '/' . $lookbook_data['image']); ?>
                    <img src="<?php echo $image_url; ?>" alt="<?php echo esc_html($lookbook_data['name']); ?>" />

                    <?php if (!empty($lookbook_data['pins'])) {
                        $pins = json_decode($lookbook_data['pins']);
                        foreach ($pins as $pin_key => $pin) {
                            $left = round(($pin->left / $pin->img_width) * 100, 2);
                            $top = round(($pin->top / $pin->img_height) * 100, 2);
                            $style = ($left > 50 ? "right:33px;" : "left:33px;") . ($top > 50 ? "bottom:10px;" : "top:10px;");

                            $pin_id = $widget_id . '-' . $pin->id . $pin_key;
                            ?>
                            <div class="item-lookbook <?php echo esc_attr(($left > 50 ? "left" : "right") . ($top > 50 ? " top" : " bottom")); ?>" data-tager_lookbook="<?php echo esc_attr($pin_id); ?>"
                                    style="height:<?php echo esc_attr($pin->height); ?>px;width:<?php echo esc_attr($pin->width); ?>px;left:<?php echo esc_attr($left); ?>%;top:<?php echo esc_attr($top); ?>%">
                                <span class="number-lookbook"><?php echo esc_attr($pin_key + 1); ?></span>
                            </div>
                        <?php }
                    } ?>
                </div>
                <div class="bwp-content-info">
                    <?php if (!empty($subtitle)) : ?>
                        <div class="subtitle-lookbook">
                            <?php echo wp_kses($subtitle, $arr); ?>
                        </div>	
                    <?php endif; ?>
                    <?php if (!empty($title1)) : ?>
                        <<?php echo esc_html($title_tag); ?> class="title-lookbook">
                            <?php echo wp_kses($title1, $arr); ?>
                        </<?php echo esc_html($title_tag); ?>>
                    <?php endif; ?>
                    <div class="bwp-swiper-inner swiper">
                        <div class="swiper-wrapper">
                            <?php
                                if (!empty($lookbook_data['pins'])) {
                                    $pins = json_decode($lookbook_data['pins']);
                                    foreach ($pins as $key => $pin) { 
                                        if (!empty($pin->slug)) {
                                            $result = get_posts([
                                                'name'           => $pin->slug,
                                                'posts_per_page' => 1,
                                                'post_type'      => 'product',
                                                'post_status'    => 'publish'
                                            ]);

                                            if (!empty($result[0])) {
                                                $product = wc_get_product($result[0]->ID);
                                                if ($product) {
                                                    $product_url = get_permalink($product->get_id());
                                                    $img_url = wp_get_attachment_image_src(get_post_thumbnail_id($product->get_id()), 'shop_catalog')[0] ?? '';
                                                    $terms = get_the_terms($product->get_id(), 'product_cat');
                                                    $categories = [];
                                                    if (!empty($terms) && !is_wp_error($terms)) {
                                                        $categories[] = '<a href="' . esc_url(get_term_link($terms[0])) . '">' . esc_html($terms[0]->name) . '</a>';
                                                    }
                                                    ?>
                                                    <div class="content-lookbook swiper-slide" data-lookbook="<?php echo esc_attr($widget_id . '-' . $pin->id . $key); ?>">
                                                        <div class="content-product">
                                                            <div class="item-thumb">
                                                                <a href="<?php echo esc_url($product_url); ?>">
                                                                    <?php echo !empty($img_url) ? '<img src="' . esc_url($img_url) . '" alt="" />' : ''; ?>
                                                                </a>
                                                                <?php if (!$product->is_in_stock()) { ?>
                                                                    <div class="sold-out-label"><?php echo esc_html( 'Sold Out','wpbingo' ); ?></div>
                                                                <?php } ?>
                                                            </div>
                                                            <div class="content-lookbook-bottom">
                                                                <?php echo !empty($categories) ? '<div class="product-categories">' . implode(', ', $categories) . '</div>' : ''; ?>
                                                                <div class="item-title">
                                                                    <a href="<?php echo esc_url($product_url); ?>"><?php echo esc_html($product->get_title()); ?></a>
                                                                </div>
                                                                <div class="price">
                                                                    <?php echo wp_kses_post($product->get_price_html()); ?>
                                                                </div>
                                                                <div class="btn-atc">
                                                                    <?php
                                                                        if ( $product->is_in_stock() && $product->get_price() ) {
                                                                            $product_id = $product->get_id();
                                                                            $classes = implode( ' ', array_filter( array(
                                                                                'button',
                                                                                'product_type_' . $product->get_type(),
                                                                                $product->is_purchasable() ? 'add_to_cart_button' : '',
                                                                                $product->supports( 'ajax_add_to_cart' ) ? 'ajax_add_to_cart' : '',
                                                                            ) ) );
                                                                            ?>
                                                                            <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
                                                                            data-quantity="1"
                                                                            data-product_id="<?php echo esc_attr( $product_id ); ?>"
                                                                            class="<?php echo esc_attr( $classes ); ?>">
                                                                                <span><?php echo esc_html( $product->add_to_cart_text() ); ?></span>
                                                                            </a>
                                                                            <?php
                                                                        } else {
                                                                            ?>
                                                                            <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="button product-detail-link">
                                                                                <span><?php echo esc_html( 'Read More','wpbingo' ); ?></span>
                                                                            </a>
                                                                            <?php
                                                                        }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php }
                                            }
                                        }
                                    }
                                }
                            ?>
                        </div>
                        <?php echo get_swiper_navigation(); ?>
                        <?php echo get_swiper_pagination(); ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
