<?php
/**
 * Active callback functions
 */

/**
 * Sticky header
 */
if( ! function_exists( 'louris_sticky_header_enabled' ) ) {
	function louris_sticky_header_enabled() {
		$enable = get_theme_mod( 'enable_sticky_header', 0 );
		if ( $enable ) {
			return true;
		} else {
			return false;
		} 
	}
}

/**
 * Limit of Result Search
 */
if( ! function_exists( 'louris_limit_search_enabled' ) ) {
    function louris_limit_search_enabled() {
        $enable = get_theme_mod( 'show_ajax_search', 0 );
        if ( $enable ) {
            return true;
        } else {
            return false;
        }
    }
}

function louris_callback_sticky_header() {
	$header_layout = get_theme_mod( 'louris_section_hb_presets__header_preset_layout', 'header_layout_1' );
	$enable        = get_theme_mod( 'enable_sticky_header', 0 );

	if ( $enable && $header_layout ) {
		return true;
	} else {
		return false;
	}
}

/**
 * Show wishlist icon count
 */
if( ! function_exists( 'louris_wishlist_icon_count_enabled' ) ) {
	function louris_wishlist_icon_count_enabled() {
		$enable = get_theme_mod( 'enable_whishlist_icon_count', 1 );
		if ( $enable ) {
			return true;
		} else {
			return false;
		} 
	}
}
function louris_wishlist_icon_count_and_sticky_header_enabled() {
    return louris_wishlist_icon_count_enabled() && louris_sticky_header_enabled();
}

/**
 * Show wishlist icon text count
 */
if( ! function_exists( 'louris_wishlist_icon_text_count_enabled' ) ) {
	function louris_wishlist_icon_text_count_enabled() {
		$enable = get_theme_mod( 'enable_whishlist_icon_text_count', 1 );
		if ( $enable ) {
			return true;
		} else {
			return false;
		} 
	}
}
function louris_wishlist_icon_text_count_and_sticky_header_enabled() {
    return louris_wishlist_icon_text_count_enabled() && louris_sticky_header_enabled();
}

/**
 * Show cart icon count
 */
if( ! function_exists( 'louris_cart_icon_count_enabled' ) ) {
	function louris_cart_icon_count_enabled() {
		$enable = get_theme_mod( 'enable_cart_icon_count', 1 );
		if ( $enable ) {
			return true;
		} else {
			return false;
		} 
	}
}
function louris_cart_icon_count_and_sticky_header_enabled() {
    return louris_cart_icon_count_enabled() && louris_sticky_header_enabled();
}

/**
 * Show cart icon text count
 */
if( ! function_exists( 'louris_cart_icon_text_count_enabled' ) ) {
	function louris_cart_icon_text_count_enabled() {
		$enable = get_theme_mod( 'enable_cart_icon_text_count', 1 );
		if ( $enable ) {
			return true;
		} else {
			return false;
		} 
	}
}
function louris_cart_icon_text_count_and_sticky_header_enabled() {
    return louris_cart_icon_text_count_enabled() && louris_sticky_header_enabled();
}

function louris_has_background_image() {
    return get_theme_mod('louris_header_row__toolbar_header_row_background_image', '') ? true : false;
}