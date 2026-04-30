<?php
namespace ElementorWpbingo\Classes;
use Elementor\Icons_Manager;
use Elementor\Utils;
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Bwp_Helper {

	const ALLOWED_HTML_WRAPPER_TAGS = [
		'article',
		'aside',
		'div',
		'footer',
		'h1',
		'h2',
		'h3',
		'h4',
		'h5',
		'h6',
		'header',
		'main',
		'nav',
		'p',
		'section',
		'span',
	];

	public static function get_widget_icon( $slug = '' ) {
		$widgets_list = [
			'widget-1' => ['icon' => 'wpbicon-brand'],
			'widget-2' => ['icon' => 'wpbicon-star'],
		];
	
		return isset( $widgets_list[$slug] ) ? $widgets_list[$slug]['icon'] : '';
	}

	public static function validate_html_tag( $tag ) {
		if ( method_exists( 'Elementor\Utils', 'validate_html_tag' ) ) {
			return Utils::validate_html_tag( $tag );
		} else {
			return in_array( strtolower( $tag ), self::ALLOWED_HTML_WRAPPER_TAGS, true ) ? $tag : 'div';
		}
	}

	/**
	 * Render swiper slider arrows
	 */
	public static function render_arrows( $widget ) {
		$settings = $widget->get_settings_for_display();
		$widget_id = esc_attr($widget->get_id());
		$migration_allowed = Icons_Manager::is_migration_allowed();
	
		$width_arrows_hide_over = $settings['width_arrows_hide_over']['size'] ?? 1199;
		$width_arrows_hide_under = $settings['width_arrows_hide_under']['size'] ?? 0;
	
		$arrows = [
			'prev' => [
				'icon' => $settings['navigation_previous_icon'] ?? ['value' => 'fa fa-angle-left'],
				'default' => 'icon-arrow-left'
			],
			'next' => [
				'icon' => $settings['navigation_next_icon'] ?? ['value' => 'fa fa-angle-right'],
				'default' => 'icon-arrow-right'
			]
		];
	
		$migrated = isset($settings['__fa4_migrated']['navigation_previous_icon']) || isset($settings['__fa4_migrated']['navigation_next_icon']);
		$is_new = !isset($settings['icon']) && $migration_allowed;
	
		if ('yes' === $settings['arrows']) {
			foreach ($arrows as $type => $arrow) {
				$icon_value = $arrow['icon']['value'];
				?>
				<div class="bwp-slider-arrow bwp-swiper-button-<?php echo $type; ?> swiper-button-<?php echo $type; ?>-<?php echo $widget_id; ?>"
					data-widget-id="<?php echo $widget_id; ?>"
					<?php if ('yes' === $settings['arrows_hide_over']) : ?>
						data-arrows-hide-over="<?php echo esc_attr($width_arrows_hide_over); ?>"
					<?php endif; ?>
					<?php if ('yes' === $settings['arrows_hide_under']) : ?>
						data-arrows-hide-under="<?php echo esc_attr($width_arrows_hide_under); ?>"
					<?php endif; ?>>
					<?php 
						if (($is_new || $migrated) && !empty($icon_value) && $icon_value !== 'none') {
							Icons_Manager::render_icon($arrow['icon'], ['aria-hidden' => 'true']);
						} else {
							echo '<i class="' . esc_attr($arrow['default']) . '" aria-hidden="true"></i>';
						}
					?>
				</div>
				<?php
			}
		}
	}
	
	public static function render_dots( $widget ) {
		$settings = $widget->get_settings_for_display();
		$widget_id = $widget->get_id();
		$width_dots_hide_over = $settings['width_dots_hide_over']['size'] ?? 1199;
		$width_dots_hide_under = $settings['width_dots_hide_under']['size'] ?? 0;
		if ( 'yes' === $settings['dots'] ) { ?>
			<div class="swiper-pagination swiper-pagination-<?php echo esc_attr($widget_id); ?>"
				data-widget-id="<?php echo esc_attr( $widget_id ); ?>"
				<?php if ( 'yes' === $settings['dots_hide_over'] ) : ?>
					data-dots-hide-over="<?php echo esc_attr($width_dots_hide_over); ?>"
				<?php endif; ?>
				<?php if ( 'yes' === $settings['dots_hide_under'] ) : ?>
					data-dots-hide-under="<?php echo esc_attr($width_dots_hide_under); ?>"
				<?php endif; ?>>
			</div>
		<?php }
	}

	public static function render_scrollbar( $widget ) {
		$settings = $widget->get_settings_for_display();
		$widget_id = $widget->get_id();
		if ( 'yes' === $settings['scrollbar'] ) { ?>
			<div class="swiper-scrollbar swiper-scrollbar-<?php echo esc_attr($widget_id); ?>"></div>
		<?php }
	}
}
