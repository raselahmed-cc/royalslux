<?php
/**
 * Louris Customizer Section
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Louris_Section_Hidden extends WP_Customize_Section {
		
	/**
	 * The type of control being rendered
	 */
	public $type = 'bwp-section-hidden';
}
