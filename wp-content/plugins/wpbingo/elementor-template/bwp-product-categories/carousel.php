<?php
use ElementorWpbingo\Classes\Bwp_Helper;

$id = $this->get_id();
$classes = 'bwp-woo-categories ' . esc_html($layout);
$slider_settings = method_exists($this, 'get_slider_settings') ? $this->get_slider_settings() : [];
$slider_settings_json = json_encode($slider_settings);
$swiper_classes = 'bwp-swiper-slider swiper';
$swiper_id = 'swiper-wrapper-' . uniqid();
$title_tag = Bwp_Helper::validate_html_tag( $settings['title_html_tag'] );

if (!empty($settings['arrows_type'])) {
    $swiper_classes .= ' swiper-container-arrows-' . esc_attr($settings['arrows_type']);
}
if (!empty($settings['dots_position'])) {
    $swiper_classes .= ' swiper-container-wrap-dots-' . esc_attr($settings['dots_position']);
} elseif (!empty($settings['pagination_type']) && 'fraction' === $settings['pagination_type']) {
    $swiper_classes .= ' swiper-container-wrap-dots-outside';
}
?>
<div class="<?php echo trim($classes); ?>">
    <div class="<?php echo esc_attr($swiper_classes); ?>" data-swiper-id="<?php echo esc_attr($id); ?>" data-slider-settings='<?php echo esc_attr($slider_settings_json); ?>'>
        <div id="<?php echo esc_attr($swiper_id); ?>" class="swiper-wrapper">
            <?php
            foreach ($category as $cat) :
                $term = get_term_by('slug', $cat, 'product_cat');
                if ($term) :
                    $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
                    $thumbnail_id1 = get_term_meta($term->term_id, 'thumbnail_id1', true);
                    $thumb = wp_get_attachment_url($thumbnail_id);
                    if (!$thumb) {
                        $thumb = wc_placeholder_img_src();
                    }

                    $thumb1 = $thumbnail_id1;
                    if (!$thumb1) {
                        $thumb1 = wc_placeholder_img_src();
                    }
                    ?>
                    <div class="swiper-slide item-product-cat-content <?php echo $hover_image_style ? 'hover-effect ' . esc_attr($hover_image_style) : ''; ?>">
                        <?php if (!empty($show_thumbnail) && $show_thumbnail === 'yes') : ?>
                            <div class="content-image item-image<?php if ($hover_image_animation) { ?> elementor-animation-<?php echo esc_attr($hover_image_animation); } ?>">
                                <a href="<?php echo get_term_link($term->term_id, 'product_cat'); ?>">
                                    <?php if ($thumb) : ?>
                                        <img class="fade-in lazyload" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($term->slug); ?>" />
                                    <?php endif; ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($show_thumbnail1) && $show_thumbnail1 === 'yes') : ?>
                            <a href="<?php echo get_term_link($term->term_id, 'product_cat'); ?>">
                                <div class="content-image item-thumbnail<?php if ($hover_image_animation) { ?> elementor-animation-<?php echo esc_attr($hover_image_animation); } ?>">
                                    <img class="fade-in lazyload" src="<?php echo esc_url($thumb1); ?>" alt="<?php echo esc_attr($term->slug); ?>" />
                                </div>
                            </a>
                        <?php endif; ?>

                        <div class="product-cat-content-info">
                            <?php if (!empty($show_name) && $show_name === 'yes') : ?>
                                <<?php echo esc_html($title_tag); ?> class="item-title">
                                    <a href="<?php echo get_term_link($term->term_id, 'product_cat'); ?>"><span><?php echo esc_html($term->name); ?></span></a>
                                </<?php echo esc_html($title_tag); ?>>
                            <?php endif; ?>

                            <?php if (!empty($show_count) && $show_count === 'yes') : ?>
                                <div class="item-count">
                                    <?php
                                    if ($term->count == 1) {
                                        echo esc_attr($term->count) . '<span>' . esc_html__(' product', 'wpbingo') . '</span>';
                                    } elseif ($term->count > 1) {
                                        echo esc_attr($term->count) . '<span>' . esc_html__(' products', 'wpbingo') . '</span>';
                                    } else {
                                        echo esc_html__('0 products', 'wpbingo');
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php
        Bwp_Helper::render_arrows($this);
        Bwp_Helper::render_dots($this);
        Bwp_Helper::render_scrollbar($this);
        ?>
    </div>
</div>
