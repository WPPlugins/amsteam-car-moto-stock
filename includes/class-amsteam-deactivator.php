<?php
/**
 * Fired during plugin deactivation.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Deactivator' ) ) {

	/**
	 * Fired during plugin deactivation.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Deactivator {

		/**
		 * Run tasks when the plugin is deactivated.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function deactivate() {
			if ( ! class_exists( 'Amsteam_Schedule' ) ) {
				require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-schedule.php';
			}

			Amsteam_Schedule::clear_scheduled_hook();
			flush_rewrite_rules();
		}
	}
}
