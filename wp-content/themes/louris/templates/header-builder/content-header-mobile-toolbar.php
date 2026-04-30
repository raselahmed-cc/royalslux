<?php
$device                 = 'mobile'; 
$row                    = 'toolbar';
$row_data               = json_decode(get_theme_mod('louris_header_row__toolbar_header_row'));
$component_args = array(
    'builder_type' => 'header',
    'device'       => $device
);
if( $row_data === NULL ) {
    return;
}
$row_device = $row_data->$device;
if ( !isset($row_device) ) {
    return;
}
$louris_header_builder = Louris_Header_Builder::get_instance();
$cols_number = $louris_header_builder->get_row_number_of_columns( $row_device ); 

$container       = get_theme_mod( 'header_container', 'container' ); 
$row_empty_class = Louris_Header_Builder::is_row_empty( $row_device ) ? ' bwp-is-row-empty' : ''; ?>
<div class="<?php echo esc_attr( $container ); ?>">
    <div class="bwp-row bwp-cols-<?php echo esc_attr( $cols_number ); echo esc_attr( $row_empty_class ); ?>">
        <?php
            foreach( $row_device as $col_id => $elements ) :
                $column_option_id     = 'louris_header_row__toolbar_header_row_column' . ( $col_id + 1 );
                $vertical_alignment   = get_theme_mod( $column_option_id . '_vertical_alignment_desktop', 'middle' );
                $inner_layout         = get_theme_mod( $column_option_id . '_inner_layout_desktop', 'inline' );
                $horizontal_alignment = get_theme_mod( $column_option_id . '_horizontal_alignment_' . $device, 'start' );

                $column_classes = array( 'bwp-column' );
                $column_classes[] = 'bwp-column-' . esc_attr( $col_id + 1 );
                $column_classes[] = 'horizontal-' . esc_attr( $horizontal_alignment );

                ?>

                <div class="<?php echo implode( ' ', $column_classes ); ?>">

                    <?php Louris_Header_Builder::customizer_edit_column_button( 'header', 'toolbar_header_row', $col_id + 1 ); ?>

                    <?php
                    if( !empty($elements) && is_array($elements) ) {
                        foreach( $elements as $component_callback ) {
                            if( method_exists( $louris_header_builder, $component_callback ) ) {
                                call_user_func( array( $louris_header_builder, $component_callback ), $component_args );
                            }
                        }
                    }
                    ?>

                </div>

            <?php 
            endforeach;
        ?>
    </div>
</div>
<?php ?>