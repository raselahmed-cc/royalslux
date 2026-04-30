<?php

use \Elementor\Plugin;
$settings = $this->get_settings_for_display();
$current_date = new \DateTime(current_time('Y-m-d H:i:s')); //Server time

try {
	$target_date = new \DateTime( $settings['date_time'] );
} catch ( Exception $e ) {
	return esc_html__( 'Invalid date.', 'wpbingo' );
}

if ( $current_date < $target_date ) {
	$dateTime_until = $current_date->diff( $target_date )->format( "+%yy +%mo +%dd +%hh +%im +%ss" );
} else {
	$dateTime_until = 'negative';
}

extract( shortcode_atts( array(
	'date_time'		 => $dateTime_until,
	'show_years' => 'yes',
	'show_months' => 'yes',
	'show_weeks' => 'yes',
	'show_days' => 'yes',
	'show_hours' => 'yes',
	'show_minutes' => 'yes',
	'show_seconds' => 'yes',

	'show_labels' => 'yes',
	'show_separator' => 'yes',
	'label_display' => '',
	'custom_labels' => '',
	'label_years' => 'Years',
	'label_months' => 'Months',
	'label_weeks' => 'Weeks',
	'label_days' => 'Days',
	'label_hours' => 'Hours',
	'label_minutes' => 'Minutes',
	'label_seconds' => 'Seconds',

	'wpbingo_expire_actions' => [],
	'message_after_expire' => '',
	'expire_redirect_url' => '',
), $settings ) );

if ($custom_labels == 'yes'){
	$custom_labels_arr = array(
		$label_years,
		$label_months,
		$label_weeks,
		$label_days,
		$label_hours,
		$label_minutes,
		$label_seconds
	);
}


$is_editor = Plugin::instance()->editor->is_edit_mode();

$countdown_options = array(
	( $show_years == 'yes' ? 'data-years="true"' : '' ),
	( $show_months == 'yes' ? 'data-months="true"' : '' ),
	( $show_weeks == 'yes' ? 'data-weeks="true"' : '' ),
	( $show_days == 'yes' ? 'data-days="true"' : '' ),
	( $show_hours == 'yes' ? 'data-hours="true"' : '' ),
	( $show_minutes == 'yes' ? 'data-minutes="true"' : '' ),
	( $show_seconds == 'yes' ? 'data-seconds="true"' : '' ),
	( $custom_labels == 'yes' ? "data-labels='".json_encode($custom_labels_arr)."'" : '' ),
	((!$is_editor && !empty( $settings['wpbingo_expire_actions'] )) ? "data-expire-actions='".json_encode($wpbingo_expire_actions)."'" : '' ),
	((!$is_editor && is_array($wpbingo_expire_actions) && in_array("redirect", $wpbingo_expire_actions) && $expire_redirect_url['url'] != '') ? "data-expire-url='".esc_url($expire_redirect_url['url'])."'" : '' ),
	((!$is_editor && is_array($wpbingo_expire_actions) && in_array("message", $wpbingo_expire_actions) && $message_after_expire != '') ? "data-expire-text='".esc_attr($message_after_expire)."'" : '' )
);

$countdown_options_str = implode( ' ', $countdown_options );

$widget_name = 'wpbingo-countdown';

$class = $block_name = 'wpbingo-countdown';

$wrapper_class = wpbingo_css_class([
	$widget_name . '__wrapper',
	'countdown_label-' . $label_display,
	($show_labels == 'yes' ? '' : 'hide_labels'),
	($show_separator == 'yes' ? '' : 'hide_separator')
]);

?>
<div class="<?php echo esc_attr( $class ); ?>">
	<div class="<?php echo esc_attr( $wrapper_class ); ?>">
		<div class="<?php echo esc_attr( $widget_name ); ?>__content" data-datetime="<?php echo esc_attr( !empty( $dateTime_until ) ? $dateTime_until : '' ); ?>"
		 	<?php echo $countdown_options_str;?>>
		</div>
	</div>
</div>
