<?php
namespace ElementorWpbingo\Widgets;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) exit;
class Bwp_Button extends Widget_Base {
	public function get_name() {
		return 'bwp-button';
	}
	public function get_title() {
		return __( 'Wpbingo Button', 'wpbingo' );
	}
	public function get_icon() {
		return 'eicon-button';
	}	
	public function get_categories() {
		return [ 'wpbingo' ];
	}
	protected function register_controls() {
		/* Content Tab */
		$this->register_content_button_controls();

		/* Style Tab */
		$this->register_style_button_controls();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	CONTENT TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_content_button_controls() {
		$this->start_controls_section(
			'content_button_section',
			[
				'label' => __( 'Button', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'text',
			[
				'label' => esc_html__( 'Text', 'wpbingo' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => [
					'active' => true,
				],
				'default' => esc_html__( 'Click here', 'wpbingo' ),
				'placeholder' => esc_html__( 'Click here', 'wpbingo' ),
			]
		);
		$this->add_control(
			'link',
			[
				'label' => esc_html__( 'Link', 'wpbingo' ),
				'type' => Controls_Manager::URL,
				'dynamic' => [
					'active' => true,
				],
				'placeholder' => esc_html__( 'https://your-link.com', 'wpbingo' ),
				'default' => [
					'url' => '#',
				],
			]
		);
		$this->add_responsive_control(
			'align',
			[
				'label' => esc_html__( 'Alignment', 'wpbingo' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left'    => [
						'title' => esc_html__( 'Left', 'wpbingo' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'wpbingo' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'wpbingo' ),
						'icon' => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'wpbingo' ),
						'icon' => 'eicon-text-align-justify',
					],
				],
				'prefix_class' => 'elementor%s-align-',
				'default' => '',
			]
		);
		$this->add_control(
			'selected_icon',
			[
				'label' => esc_html__( 'Icon', 'wpbingo' ),
				'type' => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin' => 'inline',
				'label_block' => false,
				'icon_exclude_inline_options' => [],
			]
		);
		$this->add_control(
			'icon_align',
			[
				'label' => esc_html__( 'Icon Position', 'wpbingo' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left' => esc_html__( 'Before', 'wpbingo' ),
					'right' => esc_html__( 'After', 'wpbingo' ),
				],
				'condition' => array_merge( [ 'selected_icon[value]!' => '' ] ),
			]
		);
		$this->add_control(
			'icon_indent',
			[
				'label' => esc_html__( 'Icon Spacing', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 50,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-button-widget .bwp-button .bwp-align-icon-right' => 'margin-left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .bwp-button-widget .bwp-button .bwp-align-icon-left' => 'margin-right: {{SIZE}}{{UNIT}};',
				],
				'condition' => array_merge( [ 'selected_icon[value]!' => '' ] ),
			]
		);
		$this->add_control(
			'icon_position_vertical',
			[
				'label' => esc_html__( 'Adjust Vertical Position', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 50,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-button-widget .bwp-button .bwp-button-icon' => 'top: {{SIZE}}{{UNIT}};',
				],
				'condition' => array_merge( [ 'selected_icon[value]!' => '' ] ),
			]
		);
		$this->end_controls_section();
	}

	/*-----------------------------------------------------------------------------------*/
	/*	STYLE TAB
	/*-----------------------------------------------------------------------------------*/
	protected function register_style_button_controls() {
		$button_selectors = [
			'{{WRAPPER}} .bwp-button-widget .bwp-button',
		];
		$button_hover_selectors = [
			'{{WRAPPER}} .bwp-button-widget .bwp-button:hover',
			'{{WRAPPER}} .bwp-button-widget .bwp-button:focus',
		];
		$button_selector = implode( ',', $button_selectors );
		$button_hover_selector = implode( ',', $button_hover_selectors );
		$this->start_controls_section(
			'section_content_style',
			[
				'label' => __( 'Button', 'wpbingo' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'selector' => $button_selector,
				'global' => [
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				],
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'button_text_shadow',
				'selector' => $button_selector,
				'fields_options' => [
					'text_shadow_type' => [
						'label' => esc_html__( 'Text Shadow', 'wpbingo' ),
					],
				],
			]
		);
		$this->add_responsive_control(
			'min_width_button',
			[
				'label' => __( 'Min Width', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
				'selectors' => [
					$button_selector => 'min-width: {{SIZE}}{{UNIT}};justify-content:center;',
				],
			]
		);
		$this->add_control(
			'size_icon',
			[
				'label' => esc_html__( 'Size Icon', 'wpbingo' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 50,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .bwp-button-widget .bwp-button svg' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .bwp-button-widget .bwp-button i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs( 'tabs_button_style' );
		$this->start_controls_tab(
			'tab_button_normal',
			[
				'label' => __( 'Normal', 'wpbingo' ),
			]
		);

		$this->add_control(
			'button_text_color',
			[
				'label' => __( 'Text Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '',
				'dynamic' => [],
				'selectors' => [
					$button_selector => 'color: {{VALUE}};',
					'{{WRAPPER}} .bwp-button-widget .bwp-button svg path' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background_button',
				'types' => [ 'classic', 'gradient' ],
				'exclude' => [ 'image' ],
				'selector' => $button_selector,
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'button_border',
				'selector' => $button_selector,
				'fields_options' => [
					'color' => [
						'dynamic' => [],
					],
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_button_hover',
			[
				'label' => __( 'Hover', 'wpbingo' ),
			]
		);

		$this->add_control(
			'hover_color',
			[
				'label' => __( 'Text Color', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'dynamic' => [],
				'selectors' => [
					$button_hover_selector => 'color: {{VALUE}}',
					'{{WRAPPER}} .bwp-button-widget .bwp-button:hover svg path' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background_hover_button',
				'types' => [ 'classic', 'gradient' ],
				'exclude' => [ 'image' ],
				'selector' => $button_hover_selector,
				'fields_options' => [
					'background' => [
						'default' => 'classic',
					],
					'color' => [
						'dynamic' => [],
					],
					'color_b' => [
						'dynamic' => [],
					],
				],
			]
		);

		$this->add_control(
			'button_hover_border_color',
			[
				'label' => esc_html__( 'Border Color', 'wpbingo' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					$button_hover_selector => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'select_hover_button_style',
			[
				'label' => __( 'Style', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'effect',
				'options' => [
					'effect'  	 => __( 'Effect', 'wpbingo' ),
					'animation'  => __( 'Animation', 'wpbingo' ),
				],
				'separator' => 'before',
			]
		);

		$hover_button_styles = [
			'default'  => __( 'None', 'wpbingo' ),
			'style_1'  => __( 'Swipe', 'wpbingo' ),
			'style_2'  => __( 'Diagonal Swipe', 'wpbingo' ),
			'style_3'  => __( 'Double Swipe', 'wpbingo' ),
			'style_4'  => __( 'Alternate', 'wpbingo' ),
			'style_5'  => __( 'Smoosh', 'wpbingo' ),
			'style_6'  => __( 'Collision', 'wpbingo' ),
			'style_7'  => __( 'Position Aware', 'wpbingo' ),
			'style_8'  => __( 'Shadow', 'wpbingo' )
		];

		$this->add_control(
			'hover_button_style',
			[
				'label' => __( 'Hover Effect', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'default',
				'options' => $hover_button_styles,
				'condition'   => [
					'select_hover_button_style' => ['effect'],
				]
			]
		);

		$this->add_control(
			'button_hover_style_selector',
			[
				'label' => esc_html__( 'Background Color', 'wpbingo' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .bwp-button-widget .bwp-button.style_1:before' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-button-widget .bwp-button.style_2:before, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_3:before, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_3:after' => 'border-bottom-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-button-widget .bwp-button.style_4:before, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_4:after, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_4 .bwp-button-content-wrapper:before, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_4 .bwp-button-content-wrapper:after, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_5:before, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_5:after, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_6:before, 
					{{WRAPPER}} .bwp-button-widget .bwp-button.style_6:after' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-button-widget .bwp-button.style_7 .mouse' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .bwp-button-widget .bwp-button.style_8:hover' => 'box-shadow: 0 0 0 .2rem {{VALUE}};',
				],
				'condition' => [
					'select_hover_button_style' => ['effect'],
					'hover_button_style' => array_keys(array_slice($hover_button_styles, 1, 8))
				]
			]
		);

		$this->add_control(
			'button_hover_animation',
			[
				'label' => __( 'Hover Animation', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
				'condition'   => [
					'select_hover_button_style' => ['animation'],
				]
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'border_radius',
			[
				'label' => __( 'Border Radius', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					$button_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'button_box_shadow',
				'selector' => '{{WRAPPER}} .bwp-button-widget .bwp-button',
				'condition' => [],
			]
		);
		$this->add_responsive_control(
			'button_margin',
			[
				'label' => __( 'Margin', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					$button_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'button_padding',
			[
				'label' => __( 'Padding', 'wpbingo' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					$button_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->end_controls_section();
	}

	protected function render_button( Widget_Base $instance = null ) {
		if ( empty( $instance ) ) {
			$instance = $this;
		}

		$settings = $instance->get_settings_for_display();

		$instance->add_render_attribute( 'wrapper', 'class', 'bwp-button-widget' );

		if ( ! empty( $settings['link']['url'] ) ) {
			$instance->add_link_attributes( 'button', $settings['link'] );
			$instance->add_render_attribute( 'button', 'class', 'bwp-button-link' );
		}
		if ( ! empty( $settings['hover_button_style'] ) ) {
			$instance->add_render_attribute( 'button', 'class', $settings['hover_button_style'] );
		}
		if ( ! empty( $settings['button_hover_animation'] ) ) {
			$instance->add_render_attribute( 'button', 'class', 'elementor-animation-' . $settings['button_hover_animation'] );
		}
		$instance->add_render_attribute( 'button', 'class', 'bwp-button' );
		$instance->add_render_attribute( 'button', 'role', 'button' );
		?>
		<div <?php $instance->print_render_attribute_string( 'wrapper' ); ?>>
			<a <?php $instance->print_render_attribute_string( 'button' ); ?>>
				<?php $this->render_text( $instance ); ?>
			</a>
		</div>
		<?php
	}

	/**
	 * Render button widget output in the editor.
	 *
	 * Written as a Backbone JavaScript template and used to generate the live preview.
	 *
	 * @since  3.4.0
	 * @access protected
	 */
	protected function content_template() {
		?>
		<#
		if ( '' === settings.text && '' === settings.selected_icon.value ) {
			return;
		}
		view.addRenderAttribute( 'wrapper', 'class', 'bwp-button-widget' );

		view.addRenderAttribute( 'button', 'class', 'bwp-button' );

		if ( '' !== settings.link.url ) {
			view.addRenderAttribute( 'button', 'href', settings.link.url );
			view.addRenderAttribute( 'button', 'class', 'bwp-button-link' );
		} else {
			view.addRenderAttribute( 'button', 'role', 'button' );
		}

		if ( '' !== settings.button_css_id ) {
			view.addRenderAttribute( 'button', 'id', settings.button_css_id );
		}

		if ( 'effect' === settings.select_hover_button_style && '' !== settings.hover_button_style ) {
			view.addRenderAttribute( 'button', 'class', settings.hover_button_style );
		}

		if ( 'animation' === settings.select_hover_button_style && '' !== settings.button_hover_animation ) {
			view.addRenderAttribute( 'button', 'class', 'elementor-animation-' + settings.button_hover_animation );
		}


		view.addRenderAttribute( 'text', 'class', 'bwp-button-text' );
		view.addInlineEditingAttributes( 'text', 'none' );
		var iconHTML = elementor.helpers.renderIcon( view, settings.selected_icon, { 'aria-hidden': true }, 'i' , 'object' ),
		migrated = elementor.helpers.isIconMigrated( settings, 'selected_icon' );
		#>
		<div {{{ view.getRenderAttributeString( 'wrapper' ) }}}>
			<a {{{ view.getRenderAttributeString( 'button' ) }}}>
				<span class="bwp-button-content-wrapper">
					<# if ( settings.icon || settings.selected_icon ) { #>
					<span class="bwp-button-icon bwp-align-icon-{{ settings.icon_align }}">
						<# if ( ( migrated || ! settings.icon ) && iconHTML.rendered ) { #>
							{{{ iconHTML.value }}}
						<# } else { #>
							<i class="{{ settings.icon }}" aria-hidden="true"></i>
						<# } #>
					</span>
					<# } #>
					<span {{{ view.getRenderAttributeString( 'text' ) }}}>{{{ settings.text }}}</span>
				</span>
				<# if ( 'style_7' === settings.hover_button_style ) { #>
					<span class="mouse"></span>
				<# } #>
			</a>
		</div>
		<?php
	}

	/**
	 * Render button text.
	 *
	 * Render button widget text.
	 *
	 * @param \Elementor\Widget_Base|null $instance
	 *
	 * @since  3.4.0
	 * @access protected
	 */
	protected function render_text( Widget_Base $instance = null ) {
		// The default instance should be `$this` (a Button widget), unless the Trait is being used from outside of a widget (e.g. `Skin_Base`) which should pass an `$instance`.
		if ( empty( $instance ) ) {
			$instance = $this;
		}

		$settings = $instance->get_settings_for_display();

		$migrated = isset( $settings['__fa4_migrated']['selected_icon'] );
		$is_new = empty( $settings['icon'] ) && Icons_Manager::is_migration_allowed();

		if ( ! $is_new && empty( $settings['icon_align'] ) ) {
			// @todo: remove when deprecated
			// added as bc in 2.6
			//old default
			$settings['icon_align'] = $instance->get_settings( 'icon_align' );
		}

		$instance->add_render_attribute( [
			'content-wrapper' => [
				'class' => [
					'bwp-button-content-wrapper',
				],
			],
			'icon-align' => [
				'class' => [
					'bwp-button-icon',
					'bwp-align-icon-' . $settings['icon_align'],
				],
			],
			'text' => [
				'class' => 'bwp-button-text',
			],
		] );

		// TODO: replace the protected with public
		//$instance->add_inline_editing_attributes( 'text', 'none' );
		?>
		<span <?php $instance->print_render_attribute_string( 'content-wrapper' ); ?>>
			<?php if ( ! empty( $settings['icon'] ) || ! empty( $settings['selected_icon']['value'] ) ) : ?>
				<span <?php $instance->print_render_attribute_string( 'icon-align' ); ?>>
					<?php if ( $is_new || $migrated ) :
						Icons_Manager::render_icon( $settings['selected_icon'], [ 'aria-hidden' => 'true' ] );
					else : ?>
						<i class="<?php echo esc_attr( $settings['icon'] ); ?>" aria-hidden="true"></i>
					<?php endif; ?>
				</span>
			<?php endif; ?>
			<span <?php $instance->print_render_attribute_string( 'text' ); ?>><?php $this->print_unescaped_setting( 'text' ); ?></span>
		</span>
		<?php if ( !empty( $settings['hover_button_style'] ) && $settings['hover_button_style'] == 'style_7' ) : ?>
            <span class="mouse"></span>
        <?php endif; ?>
		<?php
	}

	public function on_import( $element ) {
		return Icons_Manager::on_import_migration( $element, 'icon', 'selected_icon' );
	}
	protected function render() {
		$this->render_button();
	}
}
