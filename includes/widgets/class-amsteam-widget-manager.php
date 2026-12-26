<?php
/**
 * Widgets manager and registration for AMSteam Car & Moto Stock.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Widget_Manager' ) ) {

	/**
	 * Class Amsteam_Widget_Manager.
	 *
	 * Registers classic WordPress widgets and handles widget cache invalidation.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Widget_Manager {

		/**
		 * Singleton instance.
		 *
		 * @since  1.0.0
		 * @access private
		 * @var    Amsteam_Widget_Manager|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Widget_Manager
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Initialize widget hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_action( 'widgets_init', array( $this, 'register_widgets' ) );
			add_action( 'save_post_amsteam_car', array( $this, 'bump_cache_version' ) );
			add_action( 'save_post_amsteam_manager', array( $this, 'bump_cache_version' ) );
			add_action( 'created_term', array( $this, 'bump_cache_version' ) );
		}

		/**
		 * Register all plugin widgets.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_widgets() {
			$widgets = array(
				'Amsteam_Widget_Search',
				'Amsteam_Widget_Account',
				'Amsteam_Widget_Cars',
				'Amsteam_Widget_Taxonomies',
				'Amsteam_Widget_Loan_Calculator',
				'Amsteam_Widget_Managers',
			);

			foreach ( $widgets as $widget_class ) {
				if ( class_exists( $widget_class ) ) {
					register_widget( $widget_class );
				}
			}
		}

		/**
		 * Get current widget cache version salt.
		 *
		 * @since  1.0.0
		 * @return int
		 */
		public static function get_cache_version() {
			return absint( get_option( 'amsteam_widget_cache_ver', 1 ) );
		}

		/**
		 * Increment widget cache version to invalidate stale transients.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function bump_cache_version() {
			$current = self::get_cache_version();
			update_option( 'amsteam_widget_cache_ver', $current + 1, false );
		}
	}
}
