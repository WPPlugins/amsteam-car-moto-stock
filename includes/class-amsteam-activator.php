<?php
/**
 * Fired during plugin activation.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Activator' ) ) {

	/**
	 * Fired during plugin activation.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Activator {

		/**
		 * Run tasks when the plugin is activated.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function activate() {
			if ( ! class_exists( 'Amsteam_Role' ) ) {
				require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-role.php';
			}

			if ( ! class_exists( 'Amsteam_Save_Search' ) ) {
				require_once AMSTEAM_PLUGIN_DIR . 'public/partials/car/class-amsteam-save-search.php';
			}

			if ( ! class_exists( 'Amsteam_Post_Types' ) ) {
				require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-post-types.php';
			}

			Amsteam_Role::create_roles();
			self::setup_page();
			Amsteam_Save_Search::create_table();

			$post_types = new Amsteam_Post_Types();
			$post_types->register_post_types();
			$post_types->register_post_status();
			$post_types->register_taxonomies();
			$post_types->register_endpoints();

			self::setup_default_feature_groups();
			self::setup_default_packages();

			flush_rewrite_rules();
		}

		/**
		 * Setup initial pages and plugin version.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		private static function setup_page() {
			if ( ! class_exists( 'Amsteam_Updater' ) ) {
				require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-updater.php';
			}

			// Redirect to setup screen for new setup_pages.
			if ( ! get_option( 'amsteam_version' ) ) {
				set_transient( '_amsteam_activation_redirect', 1, HOUR_IN_SECONDS );
			}

			Amsteam_Updater::updater();
			update_option( 'amsteam_version', AMSTEAM_PLUGIN_VER );
		}

		/**
		 * Create default parent feature groups in amsteam_car_features taxonomy on first activation.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		private static function setup_default_feature_groups() {
			if ( ! taxonomy_exists( 'amsteam_car_features' ) ) {
				return;
			}

			if ( get_option( 'amsteam_default_features_created', false ) ) {
				return;
			}

			$default_groups = apply_filters(
				'amsteam_default_feature_groups',
				array(
					'interior'           => esc_html__( 'Interior', 'amsteam-car-moto-stock' ),
					'exterior'           => esc_html__( 'Exterior', 'amsteam-car-moto-stock' ),
					'safety-assistance'  => esc_html__( 'Safety & Assistance', 'amsteam-car-moto-stock' ),
					'multimedia-comfort' => esc_html__( 'Multimedia & Comfort', 'amsteam-car-moto-stock' ),
				)
			);

			foreach ( $default_groups as $slug => $name ) {
				if ( ! term_exists( $slug, 'amsteam_car_features' ) ) {
					wp_insert_term(
						$name,
						'amsteam_car_features',
						array(
							'slug' => sanitize_title( $slug ),
						)
					);
				}
			}

			update_option( 'amsteam_default_features_created', true );
		}

		/**
		 * Create default starter packages on first activation.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		private static function setup_default_packages() {
			if ( ! post_type_exists( 'amsteam_package' ) ) {
				return;
			}

			if ( get_option( 'amsteam_default_packages_created', false ) ) {
				return;
			}

			$existing = get_posts(
				array(
					'post_type'      => 'amsteam_package',
					'post_status'    => 'any',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
				)
			);

			if ( ! empty( $existing ) ) {
				update_option( 'amsteam_default_packages_created', true );
				return;
			}

			$prefix   = AMSTEAM_METABOX_PREFIX;
			$packages = apply_filters(
				'amsteam_default_packages',
				array(
					array(
						'title'             => esc_html__( 'Free', 'amsteam-car-moto-stock' ),
						'price'             => '0',
						'free'              => 1,
						'time_unit'         => 30,
						'period'            => 'Day',
						'unlimited_time'    => 0,
						'number_listings'   => 2,
						'unlimited_listing' => 0,
						'number_featured'   => 0,
						'order'             => 1,
						'featured'          => 0,
						'visible'           => 0,
					),
					array(
						'title'             => esc_html__( 'Standard', 'amsteam-car-moto-stock' ),
						'price'             => '29',
						'free'              => 0,
						'time_unit'         => 30,
						'period'            => 'Day',
						'unlimited_time'    => 0,
						'number_listings'   => 15,
						'unlimited_listing' => 0,
						'number_featured'   => 3,
						'order'             => 2,
						'featured'          => 1,
						'visible'           => 0,
					),
					array(
						'title'             => esc_html__( 'Premium', 'amsteam-car-moto-stock' ),
						'price'             => '79',
						'free'              => 0,
						'time_unit'         => 30,
						'period'            => 'Day',
						'unlimited_time'    => 0,
						'number_listings'   => 0,
						'unlimited_listing' => 1,
						'number_featured'   => 10,
						'order'             => 3,
						'featured'          => 0,
						'visible'           => 0,
					),
				)
			);

			foreach ( $packages as $pkg ) {
				$post_id = wp_insert_post(
					array(
						'post_title'  => $pkg['title'],
						'post_type'   => 'amsteam_package',
						'post_status' => 'publish',
					)
				);

				if ( $post_id && ! is_wp_error( $post_id ) ) {
					update_post_meta( $post_id, $prefix . 'package_price', $pkg['price'] );
					update_post_meta( $post_id, $prefix . 'package_free', $pkg['free'] );
					update_post_meta( $post_id, $prefix . 'package_time_unit', $pkg['time_unit'] );
					update_post_meta( $post_id, $prefix . 'package_period', $pkg['period'] );
					update_post_meta( $post_id, $prefix . 'package_unlimited_time', $pkg['unlimited_time'] );
					update_post_meta( $post_id, $prefix . 'package_number_listings', $pkg['number_listings'] );
					update_post_meta( $post_id, $prefix . 'package_unlimited_listing', $pkg['unlimited_listing'] );
					update_post_meta( $post_id, $prefix . 'package_number_featured', $pkg['number_featured'] );
					update_post_meta( $post_id, $prefix . 'package_order', $pkg['order'] );
					update_post_meta( $post_id, $prefix . 'package_featured', $pkg['featured'] );
					update_post_meta( $post_id, $prefix . 'package_visible', $pkg['visible'] );
				}
			}

			update_option( 'amsteam_default_packages_created', true );
		}
	}
}
