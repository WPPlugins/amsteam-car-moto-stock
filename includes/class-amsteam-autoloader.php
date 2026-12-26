<?php
/**
 * Autoloader for the plugin.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Autoloader' ) ) {

	/**
	 * Class Amsteam_Autoloader.
	 *
	 * Handles automatic loading of plugin classes.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Autoloader {

		/**
		 * Path to the plugin directory.
		 *
		 * @var string
		 */
		private $include_path = '';

		/**
		 * The Constructor.
		 */
		public function __construct() {
			spl_autoload_register( array( $this, 'autoload' ) );

			$this->include_path = untrailingslashit( plugin_dir_path( AMSTEAM_PLUGIN_FILE ) );
		}

		/**
		 * Take a class name and turn it into a file name.
		 *
		 * @param  string $class_name Class name.
		 * @return string
		 */
		private function get_file_name_from_class( $class_name ) {
			return 'class-' . str_replace( '_', '-', $class_name ) . '.php';
		}

		/**
		 * Include a class file.
		 *
		 * @param  string $path File path.
		 * @return bool Successful or not.
		 */
		private function load_file( $path ) {
			if ( $path && is_readable( $path ) ) {
				include_once $path;
				return true;
			}
			return false;
		}

		/**
		 * Auto-load plugin classes on demand to reduce memory consumption.
		 *
		 * @param  string $class_name Class name.
		 * @return void
		 */
		public function autoload( $class_name ) {
			$class_name = strtolower( $class_name );

			if ( 0 !== strpos( $class_name, 'amsteam_' ) ) {
				return;
			}

			$file = $this->get_file_name_from_class( $class_name );
			$path = '';

			if ( 0 === strpos( $class_name, 'amsteam_options' ) ) {
				$path = $this->include_path . '/admin/options/';
			} elseif ( 'amsteam_shortcode_generator' === $class_name || 0 === strpos( $class_name, 'amsteam_admin' ) ) {
				$path = $this->include_path . '/admin/';
			} elseif ( 0 === strpos( $class_name, 'amsteam_shortcode' ) ) {
				$path = $this->include_path . '/includes/shortcodes/';
			} elseif ( in_array( $class_name, array( 'amsteam_gutenberg', 'amsteam_wpml', 'amsteam_woocommerce' ), true ) ) {
				$path = $this->include_path . '/includes/integrations/';
			} elseif ( 0 === strpos( $class_name, 'amsteam_widget' ) ) {
				$path = $this->include_path . '/includes/widgets/';
			} elseif ( ( 0 === strpos( $class_name, 'amsteam_login_register' ) ) || ( 0 === strpos( $class_name, 'amsteam_profile' ) ) ) {
				$path = $this->include_path . '/public/partials/account/';
			} elseif ( 0 === strpos( $class_name, 'amsteam_manager' ) ) {
				$path = $this->include_path . '/public/partials/manager/';
			} elseif ( 0 === strpos( $class_name, 'amsteam_invoice' ) ) {
				$path = $this->include_path . '/public/partials/invoice/';
			} elseif ( 0 === strpos( $class_name, 'amsteam_package' ) ) {
				$path = $this->include_path . '/public/partials/package/';
			} elseif ( ( 0 === strpos( $class_name, 'amsteam_payment' ) ) || ( 0 === strpos( $class_name, 'amsteam_trans_action' ) ) ) {
				$path = $this->include_path . '/public/partials/payment/';
			} elseif ( ( 0 === strpos( $class_name, 'amsteam_car' ) ) || ( 0 === strpos( $class_name, 'amsteam_compare' ) ) || ( 0 === strpos( $class_name, 'amsteam_contact' ) ) || ( 0 === strpos( $class_name, 'amsteam_dashboard' ) ) || ( 0 === strpos( $class_name, 'amsteam_favorites' ) ) || ( 0 === strpos( $class_name, 'amsteam_save_search' ) ) || ( 0 === strpos( $class_name, 'amsteam_search' ) ) ) {
				$path = $this->include_path . '/public/partials/car/';
			} elseif ( 'amsteam_public' === $class_name || 'amsteam_template_loader' === $class_name ) {
				$path = $this->include_path . '/public/';
			}

			if ( empty( $path ) || ! $this->load_file( $path . $file ) ) {
				$this->load_file( $this->include_path . '/includes/' . $file );
			}
		}
	}
}
