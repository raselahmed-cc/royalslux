<?php
/**
 * The template for displaying product category thumbnails within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product_cat.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme louriser) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 4.7.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$category_style = louris_get_config('category_style','sidebar');
$subcategories_style = louris_get_config('style-subcategories','shop_mini_categories');
$icon_category = $thumbnail_id = "";
$id_category =  is_tax() ? get_queried_object()->term_id : 0;
$category_view_mode = louris_category_view();
if($category_view_mode == 'list')
	$class_item_product	= "col-lg-12 col-md-12 col-xs-12";
else
	$product_col_large = 12 /(louris_get_config('product_col_large',4));	
	$product_col_medium = 12 /(louris_get_config('product_col_medium',3));
	$product_col_sm 	= 12 /(louris_get_config('product_col_sm',1));
	$product_col_xs 	= 12 /(louris_get_config('product_col_xs',1));
	$class_item_product = 'col-lg-'.$product_col_large.' col-md-'.$product_col_medium.' col-sm-'.$product_col_sm.' col-'.$product_col_xs;
?>
<li data-id_category="<?php echo esc_attr($category->term_id); ?>"  class="product-category product <?php echo esc_attr($class_item_product); ?>">
	<div class="woocommerce-loop-category">
		<?php
			$thumbnail_id         = get_term_meta( $category->term_id, 'thumbnail_id', true );
			if ( $thumbnail_id ) {
				$image        = wp_get_attachment_image_src( $thumbnail_id, 'full' );
				$image        = $image[0]; ?>
				<a href="<?php echo get_term_link( $category->term_id, 'product_cat' ); ?>"><img class="fade-in lazyloaded" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $category->name ); ?>"/></a>
				<?php
			}
		?>
		<div class="content">
			<h2 class="woocommerce-loop-category__title">
				<a href="<?php echo get_term_link( $category->term_id, 'product_cat' ); ?>"><?php echo esc_html( $category->name ); ?></a>
			</h2>
			<div class="description">
				<?php echo esc_html( $category->description ); ?>
			</div>
		</div>
	</div>
</li>