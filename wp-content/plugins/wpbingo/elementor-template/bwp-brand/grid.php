<?php 
$widget_id = 'bwp_brand_' . wp_rand() . time();
$term_brands = [];
$classes = 'bwp-brand elementor-grid ' . esc_html( $layout );

if (!empty($category) && !is_array($category)) {
    $category = explode(',', $category);
}

if (!empty($category)) {
    $term_brands = array_map('trim', $category);
?>
    <div id="<?php echo esc_attr($widget_id); ?>" class="<?php echo trim($classes); ?>">
        <?php foreach ($term_brands as $term_brand): 
            $term = get_term_by('slug', $term_brand, 'product_brand');
            if ($term):
                $thumb = get_term_meta($term->term_id, 'thumbnail_bid', true);
                $thumbnail = !empty($thumb) ? esc_url($thumb) : get_template_directory_uri() . "/assets/images/placeholder.jpg";
            ?>
            <div class="item-image">
                <a href="<?php echo esc_url(get_term_link($term->term_id, 'product_brand')); ?>">
                    <img class="<?php echo $image_hover ? 'elementor-animation-' . esc_attr($image_hover) : ''; ?>" src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($term->name); ?>">
                </a>
            </div>
        <?php endif; endforeach; ?>
    </div>
<?php } ?>
