<?php
add_filter( 'woocommerce_product_data_tabs', 'product_data_tabs_buymore' );
add_action( 'woocommerce_product_data_panels', 'product_data_panels_buymore' );
add_action( 'woocommerce_variation_options_pricing', 'product_data_panels_buymore_variation', 50, 10 );

function product_data_tabs_buymore( $tabs ) {
	$tabs['bwp_buymore'] = array(
		'label'  => esc_html__( 'Buy More Save More', 'wpbingo' ),
		'target' => 'bwp_buymore',
		'class'  => array('show_if_simple'),
	);
	return $tabs;
}
function product_data_panels_buymore() {
	global $post;
	$qtys = get_post_meta($post->ID, '_bmsm_qtys', true);
	$discounts = get_post_meta($post->ID, '_bmsm_discounts', true);
	if (!is_array($qtys)) $qtys = array();
	if (!is_array($discounts)) $discounts = array();
	?>
	<div id="bwp_buymore" class="panel bwp_buymore woocommerce_options_panel">
		<h5><?php echo esc_html__('Quantity Discount Configuration', 'wpbingo'); ?></h5>
		<ul class="form-table bmsm_table">
			<?php
				if (!empty($qtys)) {
					foreach ($qtys as $i => $qty) {
						$discount = isset($discounts[$i]) ? $discounts[$i] : ''; ?>
						<li>
							<div class="line">
								<label><?php echo esc_html__('Quantity', 'wpbingo'); ?></label>
								<div class="count"><input type="number" name="bmsm_qtys[]" value="<?php echo esc_attr($qty); ?>" /></div>
							</div>
							<div class="line">
								<label><?php echo esc_html__('Discount(%)', 'wpbingo'); ?></label>
								<div class="count"><input type="number" name="bmsm_discounts[]" value="<?php echo esc_attr($discount); ?>" /></div>
							</div>
							<button type="button" class="button remove_row"><i class="feather-x"></i></button>
						</li>
					<?php }
				} ?>
		</ul>
		<p><button type="button" class="button add_discount" id="add_row"><?php _e('Add Discount', 'wpbingo'); ?></button></p>
	</div>
	<?php
}
add_action( 'woocommerce_process_product_meta', 'save_bmsm_fields' );
function save_bmsm_fields( $post_id ) {
	if (isset($_POST['bmsm_qtys']) && isset($_POST['bmsm_discounts'])) {
		$qtys = array_map('intval', $_POST['bmsm_qtys']);
		$discounts = array_map('floatval', $_POST['bmsm_discounts']);
		$valid_qtys = [];
		$valid_discounts = [];
		foreach ($qtys as $i => $qty) {
			if ($qty > 0 && isset($discounts[$i])) {
				$valid_qtys[] = $qty;
				$valid_discounts[] = $discounts[$i];
			}
		}
		if (!empty($valid_qtys)) {
			update_post_meta($post_id, '_bmsm_qtys', $valid_qtys);
			update_post_meta($post_id, '_bmsm_discounts', $valid_discounts);
		} else {
			delete_post_meta($post_id, '_bmsm_qtys');
			delete_post_meta($post_id, '_bmsm_discounts');
		}
	} else {
		delete_post_meta($post_id, '_bmsm_qtys');
		delete_post_meta($post_id, '_bmsm_discounts');
	}
}

function product_data_panels_buymore_variation($loop, $variation_data, $variation) {
	$qtys = get_post_meta($variation->ID, '_bmsm_qtys_variation', true);
	$discounts = get_post_meta($variation->ID, '_bmsm_discounts_variation', true);
	if (!is_array($qtys)) $qtys = array();
	if (!is_array($discounts)) $discounts = array();
	?>
	<div class="bwp_buymore">
		<h5><?php echo esc_html__('Quantity Discount Configuration', 'wpbingo'); ?></h5>
		<ul class="form-table bmsm_table">
			<?php
				if (!empty($qtys)) {
					foreach ($qtys as $i => $qty) {
						$discount = isset($discounts[$i]) ? $discounts[$i] : ''; ?>
						<li>
							<div class="line">
								<label><?php echo esc_html__('Quantity', 'wpbingo'); ?></label>
								<div class="count"><input type="number" name="bmsm_qtys_variation[<?php echo $loop; ?>][]" value="<?php echo esc_attr($qty); ?>" /></div>
							</div>
							<div class="line">
								<label><?php echo esc_html__('Discount(%)', 'wpbingo'); ?></label>
								<div class="count"><input type="number" name="bmsm_discounts_variation[<?php echo $loop; ?>][]" value="<?php echo esc_attr($discount); ?>" /></div>
							</div>
							<button type="button" class="button remove_row"><i class="feather-x"></i></button>
						</li>
					<?php }
				} ?>
		</ul>
		<p><button type="button" data-loop="<?php echo $loop; ?>" class="button add_discount" id="add_row"><?php _e('Add Discount', 'wpbingo'); ?></button></p>
	</div>
	<?php
}

add_action( 'woocommerce_save_product_variation', 'save_variation_bmsm_field', 10, 2 );
function save_variation_bmsm_field( $variation_id, $i ) {
	if ( isset($_POST['bmsm_qtys_variation'][$i]) && isset($_POST['bmsm_discounts_variation'][$i]) ) {
		$qtys = array_map('intval', $_POST['bmsm_qtys_variation'][$i]);
		$discounts = array_map('floatval', $_POST['bmsm_discounts_variation'][$i]);
		$valid_qtys = [];
		$valid_discounts = [];
		foreach ($qtys as $k => $qty) {
			if ($qty > 0 && isset($discounts[$k])) {
				$valid_qtys[] = $qty;
				$valid_discounts[] = $discounts[$k];
			}
		}
		if (!empty($valid_qtys)) {
			update_post_meta($variation_id, '_bmsm_qtys_variation', $valid_qtys);
			update_post_meta($variation_id, '_bmsm_discounts_variation', $valid_discounts);
		} else {
			delete_post_meta($variation_id, '_bmsm_qtys_variation');
			delete_post_meta($variation_id, '_bmsm_discounts_variation');
		}
	} else {
		delete_post_meta($variation_id, '_bmsm_qtys_variation');
		delete_post_meta($variation_id, '_bmsm_discounts_variation');
	}
}

add_action('admin_footer', 'custom_bmsm_field_reload_script');
function custom_bmsm_field_reload_script() {
    ?>
    <script type="text/javascript">
		jQuery(document).ready(function($) {
			add_discount_bmsm();
			function add_discount_bmsm(){
				$(document.body).on('click', '.add_discount', function(e) {
					let loop = $(this).data('loop');
					var $parent = $(this).closest('.bwp_buymore');
					var name_qty,name_discounts;
					if(loop >= 0){
						name_qty = 'bmsm_qtys_variation['+loop+'][]';
						name_discounts = 'bmsm_discounts_variation['+loop+'][]';
					}else{
						name_qty = 'bmsm_qtys[]';
						name_discounts = 'bmsm_discounts[]';
					}
					$('.bmsm_table',$parent).append(
						'<li>' +
						'<div class="line"><label><?php echo esc_html__('Quantity', 'wpbingo'); ?></label><div class="count"><input type="number" name="'+name_qty+'" /></div></div>' +
						'<div class="line"><label><?php echo esc_html__('Discount(%)', 'wpbingo'); ?></label><div class="count"><input type="number" step="0.1" name="'+name_discounts+'" /></div></div>' +
						'<button type="button" class="button remove_row"><i class="feather-x"></i></button>' +
						'</li>'
					);
				});
				$(document).on('click', '.remove_row', function(){
					$(this).closest('li').remove();
				});
			}
		});
	</script>
    <?php
}

add_action( 'woocommerce_before_calculate_totals', 'apply_bmsm_discount', 20, 1 );
function apply_bmsm_discount( $cart ) {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
	if ( did_action('woocommerce_before_calculate_totals') > 1 ) return;
	foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
		$product = $cart_item['data'];
		$product_id = $cart_item['product_id'];
		$qty = $cart_item['quantity'];
		$variation_id = $cart_item['variation_id'];
		if ( $product->get_type() === 'simple' ) {
			$qtys = get_post_meta($product_id, '_bmsm_qtys', true);
			$discounts = get_post_meta($product_id, '_bmsm_discounts', true);
		}
		if ( $product->get_type() === 'variation' ) {
			$qtys = get_post_meta($variation_id, '_bmsm_qtys_variation', true);
			$discounts = get_post_meta($variation_id, '_bmsm_discounts_variation', true);
		}
		
		if (!empty($qtys) && is_array($qtys)) {
			$apply_discount = 0;
			foreach ($qtys as $i => $min_qty) {
				if ($qty >= $min_qty && isset($discounts[$i])) {
					$apply_discount = $discounts[$i];
				}
			}
			if ($apply_discount > 0) {
				$original_price = floatval($cart_item['data']->get_price());
				$new_price = $original_price * (1 - $apply_discount / 100);
				$cart_item['data']->set_price( $new_price );
			}
		}
	}
}

add_filter( 'woocommerce_cart_loaded_from_session', 'bmsm_force_recalc_for_mini_cart_only', 20, 1 );
function bmsm_force_recalc_for_mini_cart_only( $cart ) {
    if (
        defined( 'DOING_AJAX' ) &&
        DOING_AJAX &&
        isset( $_REQUEST['wc-ajax'] ) &&
        $_REQUEST['wc-ajax'] === 'get_refreshed_fragments'
    ) {
        $cart->calculate_totals();
    }
    return $cart;
}

function bwp_display_bmsm() {
	global $product;
	$product_id = $product->get_id();
	if ( $product->is_type('simple') ) {
		$qtys = get_post_meta($product_id, '_bmsm_qtys', true);
		$discounts = get_post_meta($product_id, '_bmsm_discounts', true);
	}
	if ( $product->is_type('variable') ) {
		$variations = $product->get_children();
		foreach ( $variations as $variation_id ) {
			$qtys = get_post_meta($variation_id, '_bmsm_qtys_variation', true);
			$discounts = get_post_meta($variation_id, '_bmsm_discounts_variation', true);
		}
	}
	if (!empty($qtys) && is_array($qtys)) {
		echo '<div class="bwp_bmsm">';
		echo '<div class="bmsm_label"><strong>'.esc_html__('Bulk Savings','wpbingo').'</strong> '.esc_html__('(Buy more save more)','wpbingo').'</div>';
		if ( $product->is_type('simple') ) {
			$qtys = get_post_meta($product_id, '_bmsm_qtys', true);
			$discounts = get_post_meta($product_id, '_bmsm_discounts', true);
			$original_price = floatval($product->get_price());
			echo '<div class="bmsm_content">';
			foreach ($qtys as $i => $qty) {
				$new_price = $original_price * (1 - $discounts[$i] / 100);
				echo '<div class="bmsm_box">';
					echo '<div class="box" data-qty="'.esc_attr($qty).'">';
						echo '<div class="content">'.esc_html__('BUY','wpbingo').' '.esc_html($qty).'<span><strong>' . wc_price($new_price) . '</strong> '.esc_html__('each','wpbingo').'</span></div>';
					echo '</div>';
				echo '</div>';
			}
			echo '</div>';
		}
		if ( $product->is_type('variable') ) {
			$variations = $product->get_children();
			foreach ( $variations as $variation_id ) {
				$qtys = get_post_meta($variation_id, '_bmsm_qtys_variation', true);
				$discounts = get_post_meta($variation_id, '_bmsm_discounts_variation', true);
				$variation = wc_get_product( $variation_id );
				$original_price = floatval($variation->get_regular_price());
				echo '<div class="bmsm_content hidden" data-variation_id="'.esc_attr($variation_id).'">';
				foreach ($qtys as $i => $qty) {
					$new_price = $original_price * (1 - $discounts[$i] / 100);
					echo '<div class="bmsm_box">';
						echo '<div class="box" data-qty="'.esc_attr($qty).'">';
							echo '<div class="content">'.esc_html__('BUY','wpbingo').' '.esc_html($qty).'<span><strong>' . wc_price($new_price) . '</strong> '.esc_html__('each','wpbingo').'</span></div>';
						echo '</div>';
					echo '</div>';
				}
				echo '</div>';
			}
		}
		echo '</div>';
	}
}

function custom_css_bmsm() { ?>
	<style>
		.bwp_buymore li{
			padding:20px 10px 10px;
			position: relative;
		}
		.bwp_buymore h5{
			font-size: 15px;
			margin: 20px 0;
			color: #000;
			padding: 10px;
		}
		.bwp_buymore label{
			display:block;
		}
		.bwp_buymore label{
			float: unset;
			margin: 0 20px 0 0;
			width: 150px;
		}
		.bwp_buymore .line{
			display: flex;
			align-items: center;
			margin-bottom: 10px;
		}
		.bwp_buymore .count{
			flex:1;
		}
		.bwp_buymore li:nth-child(2n){
			background:#f5f5f5;
		}
		.bwp_buymore .remove_row{
			position: absolute;
			background: transparent;
			border: 0;
			right: 30px;
			top: 10px;
			font-size: 20px;
			padding: 0;
			line-height: 1;
			min-height: auto;
		}
		.bwp_buymore .remove_row:hover{
			color:red;
		}
		.bwp_buymore input{
			width:50%;
		}
	</style>
<?php }
add_action('admin_head', 'custom_css_bmsm');