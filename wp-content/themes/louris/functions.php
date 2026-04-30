<?php
define('louris_version','1.0'); 
define('url_demo','https://louris.wpbingosite.com');
if (!isset($content_width)) { $content_width = 1200; }
include_once( get_template_directory().'/inc/megamenu/mega_menu_custom_walker.php' );
include_once( get_template_directory().'/inc/template-tags.php' );
require_once( get_template_directory().'/inc/loader.php' );
require_once( get_template_directory().'/inc/class-tgm-plugin-activation.php' );
require_once( get_template_directory().'/inc/plugin-requirement.php' );
require_once( get_template_directory().'/inc/megamenu/megamenu.php' );
require_once( get_template_directory().'/inc/function.php' );
require_once( get_template_directory().'/inc/woocommerce.php' );
require_once( get_template_directory().'/inc/admin/functions.php' );
require_once( get_template_directory().'/inc/classes/class-svg-icons.php' );
require_once( get_template_directory().'/inc/customizer.php' );
require_once( get_template_directory().'/inc/classes/class-custom-css.php' );
require_once( get_template_directory().'/inc/modules/class-modules.php' );
require_once( get_template_directory().'/inc/modules/header-builder/class-header-builder.php' );
require_once( get_template_directory().'/inc/customizer/settings/custom-apply.php' );
require_once( get_template_directory().'/inc/customizer/settings/customizer.php' );

add_action( 'after_setup_theme', function() {
	include_once( get_template_directory().'/inc/menus.php' );
	require_once( get_template_directory().'/inc/admin/theme-options.php' );
} );

/**
 * Initialize class
 */
Louris_Header_Builder::get_instance();

/**
 * Legacy composer autoload.
 */
require_once get_parent_theme_file_path( '/assets/vendors/autoload.php' );
function louris_custom_css() {
	if (!is_admin()) {
		wp_enqueue_style( 'louris-style-template', get_template_directory_uri().'/css/template.css');
		wp_enqueue_style( 'louris-custom-styles' );
		ob_start(); 
		include( get_template_directory().'/inc/custom-css.php' );
		$content = ob_get_clean();
		$content = str_replace(array("\r\n", "\r"), "\n", $content);
		$csss = explode("\n", $content);
		$custom_css = array();
		foreach ($csss as $i => $css) { if(!empty($css)) $custom_css[] = trim($css); }
		wp_add_inline_style( 'louris-style-template', implode($custom_css) );
	}
}
add_action('wp_enqueue_scripts', 'louris_custom_css' );
function louris_custom_js() {
	if (!is_admin()) {
		wp_enqueue_script('louris-script', get_template_directory_uri() . '/assets/js/functions.js', array('jquery'), null, true);
		wp_localize_script( 'louris-script', 'louris_ajax',
			array( 
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'redirecturl' => home_url(),
				'ajax_nonce' => wp_create_nonce('louris_ajax_nonce'),
				'checkout_url' => wc_get_checkout_url(),
			)
		);
		$custom_js = 'jQuery(function($){ "use strict"; $(document).on("click",".plus, .minus",function(){var t=$(this).closest(".quantity").find(".qty"),a=parseFloat(t.val()),n=parseFloat(t.attr("max")),s=parseFloat(t.attr("min")),e=t.attr("step");a&&""!==a&&"NaN"!==a||(a=0),(""===n||"NaN"===n)&&(n=""),(""===s||"NaN"===s)&&(s=0),("any"===e||""===e||void 0===e||"NaN"===parseFloat(e))&&(e=1),$(this).is(".plus")?t.val(n&&(n==a||a>n)?n:a+parseFloat(e)):s&&(s==a||s>a)?t.val(s):a>0&&t.val(a-parseFloat(e)),t.trigger("change")})});';
		wp_add_inline_script( 'louris-script', $custom_js);
	}
}
add_action('wp_enqueue_scripts', 'louris_custom_js' );
function louris_scripts() {
	wp_enqueue_script( 'louris-custom', get_template_directory_uri() . '/assets/js/custom.js', array(), true );
	wp_localize_script( 'louris-custom', 'louris', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'louris_scripts' );
function louris_get_template( $slug, $name = null, $args = array() ) {
	if ( version_compare( get_bloginfo( 'version' ), '5.5', '>=' ) ) {
		return get_template_part( $slug, $name, $args );
	} else {
		extract($args);
		$templates = array();
		$name = (string) $name;
		if ( '' !== $name ) {
			$templates[] = "{$slug}-{$name}.php";
		}
		$templates[] = "{$slug}.php";
		return include( locate_template($templates) );
	}
}

function save_page_header_style($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return $post_id;

    if (!current_user_can('edit_post', $post_id)) {
        return $post_id;
    }

    if (isset($_POST['page_header_style'])) {
        $selected_layout = sanitize_text_field($_POST['page_header_style']);

        $header_presets = (new Louris_Header_Builder())->header_presets_values();
        if (isset($header_presets[$selected_layout])) {
            update_post_meta($post_id, 'page_header_style', $selected_layout);
        }
    }

    return $post_id;
}
add_action('save_post', 'save_page_header_style');

function louris_add_bwp_modules_and_builder() {
    $all_modules = get_option( 'bwp-modules' );

    if ( !$all_modules ) {
        $all_modules = array();
    }

    $modules_default_status = array(
        'bwp-builder' => true,
    );

    foreach ( $modules_default_status as $module => $status ) {
        if ( ! isset( $all_modules[$module] ) ) {
            $all_modules[$module] = $status;
        }
    }

    update_option( 'bwp-modules', $all_modules );
}

add_action( 'init', 'louris_add_bwp_modules_and_builder' );

function add_mobile_breakpoint_script() {
    $mobile_breakpoint = absint( get_theme_mod( 'mobile_breakpoint', 1199 ) );
    echo "<script type='text/javascript'>
        var mobileBreakpoint = {$mobile_breakpoint};
    </script>";
}
add_action( 'wp_head', 'add_mobile_breakpoint_script' );

function allow_javascript_protocol( $protocols ) {
    if ( ! in_array( 'javascript', $protocols ) ) {
        $protocols[] = 'javascript';
    }
    return $protocols;
}
add_filter( 'kses_allowed_protocols', 'allow_javascript_protocol' );