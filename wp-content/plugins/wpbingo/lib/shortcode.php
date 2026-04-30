<?php

	function wpbingo_social_link_shortcode($content) {
		global $louris_settings;
		if (!$louris_settings['socials_link']) return false;
		
		$target = $louris_settings['target_social_link'] ? 'target="_blank"' : '';
	
		$socials = [
			'link-tiktok' => 'tiktok',
			'link-x' => 'x',
			'link-instagram' => 'instagram',
			'link-fb' => 'facebook',
			'link-youtube' => 'youtube',
			'link-dribbble' => 'dribbble',
			'link-behance' => 'behance',
			'link-linkedin' => 'linkedin',
			'link-whatapp' => 'whatsapp',
			'link-pinterest' => 'pinterest'
		];
	
		$content = '<ul class="social-link">';
		foreach ($socials as $key => $social) {
			if (!empty($louris_settings[$key])) {
				$content .= '<li><a class="social-icon" '.esc_attr($target).' href="'.esc_url($louris_settings[$key]).'"><i class="bwp-svg-icon">' . louris_get_svg_icon( 'icon-' . esc_html( $social ), false ) . '</i></a></li>';
			}
		}
		$content .= '</ul>';
	
		return $content;
	}
	
	add_shortcode('social_link', 'wpbingo_social_link_shortcode');
	
	function wpbingo_social_share_shortcode() {
		global $post, $louris_settings;
	
		if (empty($louris_settings['social-share'])) return false;
	
		$permalink = esc_url(get_permalink($post->ID));
		$image = esc_url(wp_get_attachment_url(get_post_thumbnail_id()));
	
		$social_networks = [
			'share-fb' => [
				'url' => "https://www.facebook.com/sharer.php?u={$permalink}&i={$image}",
				'title' => __('Facebook', 'wpbingo'),
				'class' => 'share-facebook',
				'icon' => 'wpb-icon-facebook-f'
			],
			'share-tw' => [
				'url' => "https://twitter.com/intent/tweet?url={$permalink}",
				'title' => __('Twitter', 'wpbingo'),
				'class' => 'share-twitter',
				'icon' => 'wpb-icon-x-twitter'
			],
			'share-linkedin' => [
				'url' => "https://www.linkedin.com/shareArticle?mini=true&url={$permalink}",
				'title' => __('LinkedIn', 'wpbingo'),
				'class' => 'share-linkedin',
				'icon' => 'wpb-icon-linkedin-in'
			],
			'share-pinterest' => [
				'url' => "https://pinterest.com/pin/create/button/?url={$permalink}&media={$image}",
				'title' => __('Pinterest', 'wpbingo'),
				'class' => 'share-pinterest',
				'icon' => 'wpb-icon-pinterest'
			]
		];
	
		$data = '<div class="social-icon">';
		foreach ($social_networks as $key => $network) {
			if (!empty($louris_settings[$key])) {
				$data .= '<a href="' . esc_url($network['url']) . '" title="' . esc_attr($network['title']) . '" class="' . esc_attr($network['class']) . '" target="_blank"><i class="' . esc_attr($network['icon']) . '"></i></a>';
			}
		}
		$data .= '</div>';
	
		return $data;
	}
	
	add_shortcode('social_share', 'wpbingo_social_share_shortcode');