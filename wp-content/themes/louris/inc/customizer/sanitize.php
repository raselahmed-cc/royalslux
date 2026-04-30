<?php
/**
 * Sanitize functions
 */


/**
 * Selects
 */
function louris_sanitize_select( $input, $setting ){
          
    $input = sanitize_key($input);

    $choices = $setting->manager->get_control( $setting->id )->choices;
                      
    return ( array_key_exists( $input, $choices ) ? $input : $setting->default );                
}

/**
 * Sanitize text
 */
function louris_sanitize_text( $input ) {
    return wp_kses_post( $input );
}

/**
 * Sanitize hex and rgba
 */
function louris_sanitize_hex_rgba( $input, $setting ) {
    if ( empty( $input ) || is_array( $input ) ) {
        return $setting->default;
    }

    // RGB
    if ( strpos( $input, 'rgb(' ) !== false ) {
        $input = str_replace( ' ', '', $input );
        sscanf( $input, 'rgb(%d,%d,%d)', $red, $green, $blue );
        $input = 'rgb(' . louris_in_range( $red, 0, 255 ) . ',' . louris_in_range( $green, 0, 255 ) . ',' . louris_in_range( $blue, 0, 255 ) . ')';

        return $input;
    }

    // RGBA
    if ( strpos( $input, 'rgba(' ) !== false ) {
        $input = str_replace( ' ', '', $input );
        sscanf( $input, 'rgba(%d,%d,%d,%f)', $red, $green, $blue, $alpha );
        $input = 'rgba(' . louris_in_range( $red, 0, 255 ) . ',' . louris_in_range( $green, 0, 255 ) . ',' . louris_in_range( $blue, 0, 255 ) . ',' . louris_in_range( $alpha, 0, 1 ) . ')';

        return $input;
    }

    // HEX
    return sanitize_hex_color( $input );
}

/**
 * Helper function to check if value is in range
 */
function louris_in_range( $input, $min, $max ){
    if ( $input < $min ) {
        $input = $min;
    }
    if ( $input > $max ) {
        $input = $max;
    }
    return $input;
}

/**
 * Sanitize checkboxes
 */
function louris_sanitize_checkbox( $input ) {
    if ( $input == 1 ) {
        return 1;
    } else {
        return '';
    }
}