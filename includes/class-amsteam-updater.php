<?php
/**
 * Plugin updater and default options initializer.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Updater' ) ) {

	/**
	 * Class Amsteam_Updater.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Updater {

		/**
		 * Initialize default framework options and run version updates.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function updater() {
			$fix_option  = get_option( 'amsteam_fix_option', false );
			$pre_version = get_option( 'amsteam_version', AMSTEAM_PLUGIN_VER );

			if ( false === $fix_option || version_compare( AMSTEAM_PLUGIN_VER, $pre_version, '>' ) ) {
				if ( class_exists( 'Amsteam_Options' ) ) {
					$options_default = Amsteam_Options::get_instance()->get_defaults();
					$current_option  = get_option( AMSTEAM_OPTIONS_NAME, array() );
					if ( ! is_array( $current_option ) ) {
						$current_option = array();
					}
					$is_update = false;

					foreach ( $options_default as $key => $value ) {
						if ( ! array_key_exists( $key, $current_option ) ) {
							$current_option[ $key ] = $value;
							$is_update              = true;
						}
					}

					if ( $is_update ) {
						update_option( AMSTEAM_OPTIONS_NAME, $current_option );
					}

					update_option( 'amsteam_fix_option', true );
					update_option( 'amsteam_version', AMSTEAM_PLUGIN_VER );
				}
			}

			// Ensure administrator capabilities are always present (0 DB queries if already set).
			if ( function_exists( 'get_role' ) ) {
				$admin_role = get_role( 'administrator' );
				if ( $admin_role && ( ! $admin_role->has_cap( 'publish_amsteam_cars' ) || ! $admin_role->has_cap( 'manage_amst' ) ) ) {
					if ( ! class_exists( 'Amsteam_Role' ) ) {
						require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-role.php';
					}
					Amsteam_Role::create_roles();
				}
			}

			/**
			 * Fires after plugin version update checks are completed.
			 *
			 * @since 1.0.0
			 *
			 * @param string $pre_version Previous stored plugin version.
			 */

			do_action( 'amsteam_updater', $pre_version );
		}
	}
}
