<?php
/**
 * Header Builder.
 * Header Mobile Offcanvas Template File.
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$row_data   = $args[ 'row_data' ];
$device     = 'mobile';

$component_args = array(
    'builder_type' => 'header',
    'device'       => $device
);

if( $row_data === NULL ) {
    return;
}

$elements = $row_data->mobile_offcanvas;

// Get instance from bwp class
$louris_header_builder = Louris_Header_Builder::get_instance(); ?>

<div class="container">
    <div class="bwp-row bwp-cols-1">
        <?php 
        if( is_array( $elements[0] ) && count( $elements[0] ) > 0 ) : ?>

            <div class="bwp-column bwp-mobile-offcanvas-col">
                <?php foreach( $elements[0] as $component_callback ) {
                    if( method_exists( $louris_header_builder, $component_callback  ) ) {
                        call_user_func( array( $louris_header_builder, $component_callback ), $component_args );
                    }
                } ?>

            </div>

        <?php 
        endif; ?>
    </div>
</div>
<?php // @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>