<?php
/**
 * Modules.
 */

if ( ! class_exists( 'Louris_Modules' ) ) {

	class Louris_Modules {

		/**
		 * Constructor
		 */
		public function __construct() {
			add_action( 'admin_init', array( $this, 'activate_modules' ) );
		}

		/**
		 * Check if a specific module is activated
		 */
		public static function is_module_active( $module ) {
			$all_modules = get_option( 'bwp-modules' );
			$all_modules = ( is_array( $all_modules ) ) ? $all_modules : (array) $all_modules;

			if ( array_key_exists( $module, $all_modules ) && true === $all_modules[$module] ) {
				return true;
			}
		
			return false;
		}

		/**
		 * Activate modules on click
		 */
		public function activate_modules() {

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( ! isset( $_GET['activate-module'] ) && ! isset( $_GET['deactivate-module'] ) ) {
				return;
			}

     		$all_modules = get_option( 'bwp-modules' );
			$all_modules = ( is_array( $all_modules ) ) ? $all_modules : (array) $all_modules;

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( isset( $_GET['activate-module'] ) ) {
				$module = sanitize_text_field( wp_unslash( $_GET['activate-module'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

				update_option( 'bwp-modules', array_merge( $all_modules, array( $module => true ) ) );

			}

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( isset( $_GET['deactivate-module'] ) ) {
				$module = sanitize_text_field( wp_unslash( $_GET['deactivate-module'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

				update_option( 'bwp-modules', array_merge( $all_modules, array( $module => false ) ) );

			}

			// Update Custom CSS
			$custom_css = Louris_Custom_CSS::get_instance();
			$custom_css->update_custom_css_file();
			exit;
		}
	}   
    
    new Louris_Modules();
}