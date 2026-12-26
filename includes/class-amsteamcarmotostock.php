<?php
/**
 * The file that defines the core plugin class.
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AMSteamCarMotoStock' ) ) {

	/**
	 * The core plugin class.
	 *
	 * @since 1.0.0
	 */
	class AMSteamCarMotoStock {

		/**
		 * The loader that's responsible for maintaining and registering all hooks.
		 *
		 * @since  1.0.0
		 * @access protected
		 * @var    Amsteam_Loader
		 */
		protected $loader;

		/**
		 * Instance variable for singleton pattern.
		 *
		 * @since  1.0.0
		 * @access private
		 * @var    AMSteamCarMotoStock|null
		 */
		private static $instance = null;

		/**
		 * Return class instance.
		 *
		 * @since  1.0.0
		 * @return AMSteamCarMotoStock
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Define the core functionality of the plugin.
		 *
		 * @since 1.0.0
		 */
		private function __construct() {
			$this->include_library();
			$this->admin_hook();
			$this->public_hook();
		}

		/**
		 * Load the required dependencies for this plugin.
		 *
		 * @since  1.0.0
		 * @access private
		 * @return void
		 */
		private function include_library() {
			/**
			 * Autoloader for plugin classes.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-autoloader.php';
			new Amsteam_Autoloader();

			/**
			 * Country helper functions.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'includes/amsteam-countries-functions.php';

			/**
			 * Public template helper functions.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'public/amsteam-template-functions.php';

			/**
			 * The class responsible for orchestrating the actions and filters of the core plugin.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-loader.php';
			$this->loader = new Amsteam_Loader();

			/**
			 * Plugin updater and default options initializer.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-updater.php';

			/**
			 * Custom post types, post statuses, and taxonomies registration.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-post-types.php';

			/**
			 * Scheduled events and cron tasks.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-schedule.php';

			/**
			 * Metaboxes for plugin classes.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'admin/class-amsteam-admin-metaboxes.php';

			/**
			 * Map providers and API integration.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-map.php';
			Amsteam_Map::get_instance();

			/**
			 * AJAX for plugin classes.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-ajax.php';

			/**
			 * Columns for plugin classes.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'admin/class-amsteam-admin-columns.php';

			/**
			 * Create page on first activations for plugin classes.
			 */
			require_once AMSTEAM_PLUGIN_DIR . 'admin/class-amsteam-admin-setup.php';

			/**
			 * Fires after core plugin libraries are included.
			 *
			 * @since 1.0.0
			 */
			do_action( 'amsteam_include_library' );
		}

		/**
		 * Register all of the hooks related to the admin area functionality.
		 *
		 * @since  1.0.0
		 * @access private
		 * @return void
		 */
		private function admin_hook() {
			$this->loader->add_action( 'admin_init', null, 'Amsteam_Updater::updater' );

			if ( is_admin() ) {
				$plugin_admin = new Amsteam_Admin();

				$plugin_options = Amsteam_Options::get_instance();
				$plugin_options->init();

				$this->loader->add_action( 'admin_menu', $plugin_admin, 'register_locations_menu' );

				$this->loader->add_filter( 'parent_file', $plugin_admin, 'set_locations_parent_menu' );

				$this->loader->add_filter( 'submenu_file', $plugin_admin, 'set_locations_submenu_file' );

				$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );

				$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

				$this->loader->add_filter( 'register_post_type_args', $plugin_admin, 'filter_system_post_type_args', 10, 2 );

				$this->loader->add_filter( 'use_block_editor_for_post_type', $plugin_admin, 'disable_gutenberg_for_cpts', 10, 2 );

				$this->loader->add_action( 'created_amsteam_car_status', $plugin_admin, 'add_meta_car_status_order_number', 20 );

				$this->loader->add_action( 'admin_init', $plugin_admin, 'handle_quick_country_import' );

				$this->loader->add_action( 'amsteam_car_country_pre_add_form', $plugin_admin, 'render_quick_country_importer' );

				$this->loader->add_action( 'save_post_amsteam_car', $plugin_admin, 'save_car_country_taxonomy', 15 );

				$plugin_metaboxes = new Amsteam_Admin_Metaboxes();
				$plugin_metaboxes->register_term_meta_hooks();
				$plugin_metaboxes->register_post_meta_hooks();

				$plugin_columns = new Amsteam_Admin_Columns();
				$plugin_columns->register_taxonomy_columns_hooks();
				$plugin_columns->register_post_columns_hooks();

				$plugin_admin_setup = new Amsteam_Admin_Setup();
				$this->loader->add_action( 'admin_menu', $plugin_admin_setup, 'admin_menu' );
				$this->loader->add_action( 'admin_menu', $plugin_admin_setup, 'reorder_submenu', 999 );
				$this->loader->add_action( 'admin_init', $plugin_admin_setup, 'redirect' );

				$shortcode_generator = Amsteam_Shortcode_Generator::get_instance();
				$shortcode_generator->init();
			}
		}

		/**
		 * Register all of the hooks related to the public-facing functionality.
		 *
		 * @since  1.0.0
		 * @access private
		 * @return void
		 */
		private function public_hook() {
			$post_types = new Amsteam_Post_Types();
			$this->loader->add_action( 'init', $post_types, 'register_post_types', 5 );
			$this->loader->add_action( 'init', $post_types, 'register_endpoints', 5 );
			$this->loader->add_action( 'init', $post_types, 'register_post_status', 5 );
			$this->loader->add_action( 'init', $post_types, 'register_taxonomies', 5 );
			$this->loader->add_action( 'init', $post_types, 'maybe_flush_rewrite_rules', 20 );

			$schedule = Amsteam_Schedule::get_instance();
			$this->loader->add_action( 'init', $schedule, 'scheduled_hook' );
			$this->loader->add_action( 'amsteam_per_listing_check_expire', $schedule, 'per_listing_check_expire' );
			$this->loader->add_action( 'amsteam_saved_search_check_result', $schedule, 'saved_search_check_result' );

			$plugin_public = new Amsteam_Public();
			$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
			$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
			$this->loader->add_action( 'pre_get_posts', $plugin_public, 'modify_archive_queries' );
			$this->loader->add_filter( 'get_the_archive_title', $plugin_public, 'clean_archive_title' );
			$this->loader->add_action( 'admin_init', $plugin_public, 'restrict_admin_access' );

			$template_loader = new Amsteam_Template_Loader();
			$this->loader->add_filter( 'template_include', $template_loader, 'template_loader' );

			$plugin_ajax = new Amsteam_Ajax();
			$plugin_ajax->register_ajax_hooks();

			$search = Amsteam_Search::get_instance();
			$search->init();

			$favorites = Amsteam_Favorites::get_instance();
			$favorites->init();

			$compare = Amsteam_Compare::get_instance();
			$compare->init();

			$contact = Amsteam_Contact::get_instance();
			$contact->init();

			$save_search = Amsteam_Save_Search::get_instance();
			$save_search->init();

			$shortcodes = Amsteam_Shortcodes::get_instance();
			$shortcodes->init();

			$widget_manager = Amsteam_Widget_Manager::get_instance();
			$widget_manager->init();

			$gutenberg = Amsteam_Gutenberg::get_instance();
			$gutenberg->init();

			$login_register = Amsteam_Login_Register::get_instance();
			$login_register->init();

			$profile = Amsteam_Profile::get_instance();
			$profile->init();

			$car_submit = Amsteam_Car::get_instance();
			$car_submit->init();

			$car_dashboard = Amsteam_Dashboard::get_instance();
			$car_dashboard->init();

			$invoice = Amsteam_Invoice::get_instance();
			$invoice->init();

			$package = Amsteam_Package::get_instance();
			$package->init();

			$payment = Amsteam_Payment::get_instance();
			$payment->init();
		}

		/**
		 * Run the loader to execute all of the hooks with WordPress.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function run() {
			$this->loader->run();
		}

		/**
		 * The reference to the class that orchestrates the hooks with the plugin.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Loader
		 */
		public function get_loader() {
			return $this->loader;
		}

		/**
		 * Get template override path in active theme.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		public function template_path() {
			return apply_filters( 'amsteam_template_path', 'amsteam-car-moto-stock/' );
		}
	}
}
