<?php
/**
 * Custom post types, post statuses, and taxonomies registration.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Post_Types' ) ) {

	/**
	 * Class Amsteam_Post_Types.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Post_Types {

		/**
		 * Register custom post types.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_post_types() {
			$car_opt     = sanitize_title( (string) amsteam_get_option( 'car_slug', 'car' ) );
			$manager_opt = sanitize_title( (string) amsteam_get_option( 'manager_slug', 'manager' ) );

			$car_slug          = apply_filters( 'amsteam_car_slug', '' !== $car_opt ? $car_opt : 'car' );
			$manager_slug      = apply_filters( 'amsteam_manager_slug', '' !== $manager_opt ? $manager_opt : 'manager' );
			$package_slug      = apply_filters( 'amsteam_package_slug', 'package' );
			$user_package_slug = apply_filters( 'amsteam_user_package_slug', 'user-package' );
			$invoice_slug      = apply_filters( 'amsteam_invoice_slug', 'invoice' );
			$transaction_slug  = apply_filters( 'amsteam_trans_action_slug', 'trans-action' );

			// Car (Vehicle listings).
			register_post_type(
				'amsteam_car',
				apply_filters(
					'amsteam_register_post_type_car',
					array(
						'labels'              => array(
							'name'               => esc_html__( 'Vehicles', 'amsteam-car-moto-stock' ),
							'singular_name'      => esc_html__( 'Vehicle', 'amsteam-car-moto-stock' ),
							'menu_name'          => esc_html__( 'AMST Vehicles', 'amsteam-car-moto-stock' ),
							'all_items'          => esc_html__( 'All Vehicles', 'amsteam-car-moto-stock' ),
							'add_new'            => esc_html__( 'Add New', 'amsteam-car-moto-stock' ),
							'add_new_item'       => esc_html__( 'Add New Vehicle', 'amsteam-car-moto-stock' ),
							'edit'               => esc_html__( 'Edit', 'amsteam-car-moto-stock' ),
							'edit_item'          => esc_html__( 'Edit Vehicle', 'amsteam-car-moto-stock' ),
							'new_item'           => esc_html__( 'New Vehicle', 'amsteam-car-moto-stock' ),
							'view'               => esc_html__( 'View Vehicle', 'amsteam-car-moto-stock' ),
							'view_item'          => esc_html__( 'View Vehicle', 'amsteam-car-moto-stock' ),
							'search_items'       => esc_html__( 'Search Vehicles', 'amsteam-car-moto-stock' ),
							'not_found'          => esc_html__( 'No vehicles found', 'amsteam-car-moto-stock' ),
							'not_found_in_trash' => esc_html__( 'No vehicles found in trash', 'amsteam-car-moto-stock' ),
						),
						'public'              => true,
						'show_ui'             => true,
						'capability_type'     => 'amsteam_car',
						'map_meta_cap'        => true,
						'publicly_queryable'  => true,
						'exclude_from_search' => false,
						'hierarchical'        => false,
						'rewrite'             => array(
							'slug'       => sanitize_title( $car_slug ),
							'with_front' => false,
							'feeds'      => true,
						),
						'query_var'           => true,
						'supports'            => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt', 'comments' ),
						'has_archive'         => true,
						'show_in_nav_menus'   => true,
						'show_in_rest'        => true,
						'menu_icon'           => 'dashicons-car',
						'menu_position'       => 82,
					)
				)
			);

			// Manager (Dealers / Sellers).
			register_post_type(
				'amsteam_manager',
				apply_filters(
					'amsteam_register_post_type_manager',
					array(
						'labels'              => array(
							'name'               => esc_html__( 'Managers', 'amsteam-car-moto-stock' ),
							'singular_name'      => esc_html__( 'Manager', 'amsteam-car-moto-stock' ),
							'menu_name'          => esc_html__( 'AMST Managers', 'amsteam-car-moto-stock' ),
							'all_items'          => esc_html__( 'Managers', 'amsteam-car-moto-stock' ),
							'add_new'            => esc_html__( 'Add New', 'amsteam-car-moto-stock' ),
							'add_new_item'       => esc_html__( 'Add New Manager', 'amsteam-car-moto-stock' ),
							'edit_item'          => esc_html__( 'Edit Manager', 'amsteam-car-moto-stock' ),
							'new_item'           => esc_html__( 'New Manager', 'amsteam-car-moto-stock' ),
							'view_item'          => esc_html__( 'View Manager', 'amsteam-car-moto-stock' ),
							'search_items'       => esc_html__( 'Search Managers', 'amsteam-car-moto-stock' ),
							'not_found'          => esc_html__( 'No managers found', 'amsteam-car-moto-stock' ),
							'not_found_in_trash' => esc_html__( 'No managers found in trash', 'amsteam-car-moto-stock' ),
						),
						'public'              => true,
						'show_ui'             => true,
						'capability_type'     => 'amsteam_manager',
						'map_meta_cap'        => true,
						'publicly_queryable'  => true,
						'exclude_from_search' => false,
						'hierarchical'        => false,
						'rewrite'             => array(
							'slug'       => sanitize_title( $manager_slug ),
							'with_front' => false,
						),
						'query_var'           => true,
						'supports'            => array( 'title', 'editor', 'thumbnail', 'author', 'comments' ),
						'has_archive'         => true,
						'show_in_nav_menus'   => true,
						'show_in_rest'        => true,
						'menu_icon'           => 'dashicons-businessman',
						'menu_position'       => 84,
					)
				)
			);

			// Package.
			register_post_type(
				'amsteam_package',
				apply_filters(
					'amsteam_register_post_type_package',
					array(
						'labels'              => array(
							'name'               => esc_html__( 'Packages', 'amsteam-car-moto-stock' ),
							'singular_name'      => esc_html__( 'Package', 'amsteam-car-moto-stock' ),
							'all_items'          => esc_html__( 'Packages', 'amsteam-car-moto-stock' ),
							'add_new'            => esc_html__( 'Add New', 'amsteam-car-moto-stock' ),
							'add_new_item'       => esc_html__( 'Add New Package', 'amsteam-car-moto-stock' ),
							'edit_item'          => esc_html__( 'Edit Package', 'amsteam-car-moto-stock' ),
							'new_item'           => esc_html__( 'New Package', 'amsteam-car-moto-stock' ),
							'view_item'          => esc_html__( 'View Package', 'amsteam-car-moto-stock' ),
							'search_items'       => esc_html__( 'Search Packages', 'amsteam-car-moto-stock' ),
							'not_found'          => esc_html__( 'No packages found', 'amsteam-car-moto-stock' ),
							'not_found_in_trash' => esc_html__( 'No packages found in trash', 'amsteam-car-moto-stock' ),
						),
						'public'              => false,
						'show_ui'             => true,
						'show_in_menu'        => 'amsteam_welcome',
						'capability_type'     => 'amsteam_package',
						'map_meta_cap'        => true,
						'publicly_queryable'  => false,
						'exclude_from_search' => true,
						'hierarchical'        => false,
						'rewrite'             => array(
							'slug'       => sanitize_title( $package_slug ),
							'with_front' => false,
						),
						'query_var'           => true,
						'supports'            => array( 'title' ),
						'has_archive'         => false,
						'show_in_nav_menus'   => false,
					)
				)
			);
			// User Package.
			register_post_type(
				'amsteam_user_pack',
				apply_filters(
					'amsteam_register_post_type_user_package',
					array(
						'labels'              => array(
							'name'               => esc_html__( 'User Packs', 'amsteam-car-moto-stock' ),
							'singular_name'      => esc_html__( 'User Package', 'amsteam-car-moto-stock' ),
							'all_items'          => esc_html__( 'User Packages', 'amsteam-car-moto-stock' ),
							'add_new'            => esc_html__( 'Add New', 'amsteam-car-moto-stock' ),
							'add_new_item'       => esc_html__( 'Add New User Package', 'amsteam-car-moto-stock' ),
							'edit_item'          => esc_html__( 'Edit User Package', 'amsteam-car-moto-stock' ),
							'new_item'           => esc_html__( 'New User Package', 'amsteam-car-moto-stock' ),
							'view_item'          => esc_html__( 'View User Package', 'amsteam-car-moto-stock' ),
							'search_items'       => esc_html__( 'Search User Packages', 'amsteam-car-moto-stock' ),
							'not_found'          => esc_html__( 'No user packages found', 'amsteam-car-moto-stock' ),
							'not_found_in_trash' => esc_html__( 'No user packages found in trash', 'amsteam-car-moto-stock' ),
						),
						'public'              => false,
						'show_ui'             => true,
						'show_in_menu'        => 'amsteam_welcome',
						'capability_type'     => 'amsteam_user_pack',
						'map_meta_cap'        => true,
						'publicly_queryable'  => false,
						'exclude_from_search' => true,
						'hierarchical'        => false,
						'rewrite'             => array(
							'slug'       => sanitize_title( $user_package_slug ),
							'with_front' => false,
						),
						'query_var'           => true,
						'supports'            => array( 'title' ),
						'has_archive'         => false,
						'show_in_nav_menus'   => false,
					)
				)
			);

			// Invoice.
			register_post_type(
				'amsteam_invoice',
				apply_filters(
					'amsteam_register_post_type_invoice',
					array(
						'labels'              => array(
							'name'               => esc_html__( 'Invoices', 'amsteam-car-moto-stock' ),
							'singular_name'      => esc_html__( 'Invoice', 'amsteam-car-moto-stock' ),
							'all_items'          => esc_html__( 'Invoices', 'amsteam-car-moto-stock' ),
							'add_new'            => esc_html__( 'Add New', 'amsteam-car-moto-stock' ),
							'add_new_item'       => esc_html__( 'Add New Invoice', 'amsteam-car-moto-stock' ),
							'edit_item'          => esc_html__( 'Edit Invoice', 'amsteam-car-moto-stock' ),
							'new_item'           => esc_html__( 'New Invoice', 'amsteam-car-moto-stock' ),
							'view_item'          => esc_html__( 'View Invoice', 'amsteam-car-moto-stock' ),
							'search_items'       => esc_html__( 'Search Invoices', 'amsteam-car-moto-stock' ),
							'not_found'          => esc_html__( 'No invoices found', 'amsteam-car-moto-stock' ),
							'not_found_in_trash' => esc_html__( 'No invoices found in trash', 'amsteam-car-moto-stock' ),
						),
						'public'              => false,
						'show_ui'             => true,
						'show_in_menu'        => 'amsteam_welcome',
						'capability_type'     => 'amsteam_invoice',
						'map_meta_cap'        => true,
						'publicly_queryable'  => false,
						'exclude_from_search' => true,
						'hierarchical'        => false,
						'rewrite'             => array(
							'slug'       => sanitize_title( $invoice_slug ),
							'with_front' => false,
						),
						'query_var'           => true,
						'supports'            => array( 'title' ),
						'has_archive'         => false,
						'show_in_nav_menus'   => false,
					)
				)
			);

			// Transaction (amsteam_transaction).
			register_post_type(
				'amsteam_transaction',
				apply_filters(
					'amsteam_register_post_type_trans_action',
					array(
						'labels'              => array(
							'name'               => esc_html__( 'Transactions', 'amsteam-car-moto-stock' ),
							'singular_name'      => esc_html__( 'Transaction', 'amsteam-car-moto-stock' ),
							'all_items'          => esc_html__( 'Transactions', 'amsteam-car-moto-stock' ),
							'add_new'            => esc_html__( 'Add New', 'amsteam-car-moto-stock' ),
							'add_new_item'       => esc_html__( 'Add New Transaction', 'amsteam-car-moto-stock' ),
							'edit_item'          => esc_html__( 'Edit Transaction', 'amsteam-car-moto-stock' ),
							'new_item'           => esc_html__( 'New Transaction', 'amsteam-car-moto-stock' ),
							'view_item'          => esc_html__( 'View Transaction', 'amsteam-car-moto-stock' ),
							'search_items'       => esc_html__( 'Search Transactions', 'amsteam-car-moto-stock' ),
							'not_found'          => esc_html__( 'No transactions found', 'amsteam-car-moto-stock' ),
							'not_found_in_trash' => esc_html__( 'No transactions found in trash', 'amsteam-car-moto-stock' ),
						),
						'public'              => false,
						'show_ui'             => true,
						'show_in_menu'        => 'amsteam_welcome',
						'capability_type'     => 'amsteam_transaction',
						'map_meta_cap'        => true,
						'publicly_queryable'  => false,
						'exclude_from_search' => true,
						'hierarchical'        => false,
						'rewrite'             => array(
							'slug'       => sanitize_title( $transaction_slug ),
							'with_front' => false,
						),
						'query_var'           => true,
						'supports'            => array( 'title' ),
						'has_archive'         => false,
						'show_in_nav_menus'   => false,
					)
				)
			);
		}

		/**
		 * Register custom post statuses for vehicles.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_post_status() {
			register_post_status(
				'amsteam_expired',
				array(
					'label'                     => _x( 'Expired', 'post status', 'amsteam-car-moto-stock' ),
					'public'                    => true,
					'protected'                 => true,
					'exclude_from_search'       => true,
					'show_in_admin_all_list'    => true,
					'show_in_admin_status_list' => true,
					/* translators: %s: number of expired vehicles */
					'label_count'               => _n_noop( 'Expired <span class="count">(%s)</span>', 'Expired <span class="count">(%s)</span>', 'amsteam-car-moto-stock' ),
				)
			);

			register_post_status(
				'amsteam_hidden',
				array(
					'label'                     => _x( 'Hidden', 'post status', 'amsteam-car-moto-stock' ),
					'public'                    => true,
					'protected'                 => true,
					'exclude_from_search'       => true,
					'show_in_admin_all_list'    => true,
					'show_in_admin_status_list' => true,
					/* translators: %s: number of hidden vehicles */
					'label_count'               => _n_noop( 'Hidden <span class="count">(%s)</span>', 'Hidden <span class="count">(%s)</span>', 'amsteam-car-moto-stock' ),
				)
			);
		}

		/**
		 * Register custom taxonomies for vehicles and locations.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_taxonomies() {
			$term_capabilities = array(
				'manage_terms' => 'manage_amsteam_car_terms',
				'edit_terms'   => 'edit_amsteam_car_terms',
				'delete_terms' => 'delete_amsteam_car_terms',
				'assign_terms' => 'assign_amsteam_car_terms',
			);

			// Vehicle Type (amsteam_car_type).
			$type_opt  = sanitize_title( (string) amsteam_get_option( 'car_type_slug', 'car-type' ) );
			$type_slug = apply_filters( 'amsteam_car_type_slug', '' !== $type_opt ? $type_opt : 'car-type' );
			register_taxonomy(
				'amsteam_car_type',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_type',
					array(
						'labels'            => array(
							'name'              => esc_html__( 'Vehicle Types', 'amsteam-car-moto-stock' ),
							'singular_name'     => esc_html__( 'Vehicle Type', 'amsteam-car-moto-stock' ),
							'search_items'      => esc_html__( 'Search Vehicle Types', 'amsteam-car-moto-stock' ),
							'all_items'         => esc_html__( 'All Vehicle Types', 'amsteam-car-moto-stock' ),
							'parent_item'       => esc_html__( 'Parent Vehicle Type', 'amsteam-car-moto-stock' ),
							'parent_item_colon' => esc_html__( 'Parent Vehicle Type:', 'amsteam-car-moto-stock' ),
							'edit_item'         => esc_html__( 'Edit Vehicle Type', 'amsteam-car-moto-stock' ),
							'update_item'       => esc_html__( 'Update Vehicle Type', 'amsteam-car-moto-stock' ),
							'add_new_item'      => esc_html__( 'Add New Vehicle Type', 'amsteam-car-moto-stock' ),
							'new_item_name'     => esc_html__( 'New Vehicle Type Name', 'amsteam-car-moto-stock' ),
							'menu_name'         => esc_html__( 'Vehicle Types', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_admin_column' => true,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'         => sanitize_title( $type_slug ),
							'with_front'   => false,
							'hierarchical' => true,
						),
					)
				)
			);

			// Body Type (amsteam_car_body).
			$body_opt  = sanitize_title( (string) amsteam_get_option( 'car_body_slug', 'car-body' ) );
			$body_slug = apply_filters( 'amsteam_car_body_slug', '' !== $body_opt ? $body_opt : 'car-body' );
			register_taxonomy(
				'amsteam_car_body',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_body',
					array(
						'labels'            => array(
							'name'              => esc_html__( 'Body Types', 'amsteam-car-moto-stock' ),
							'singular_name'     => esc_html__( 'Body Type', 'amsteam-car-moto-stock' ),
							'search_items'      => esc_html__( 'Search Body Types', 'amsteam-car-moto-stock' ),
							'all_items'         => esc_html__( 'All Body Types', 'amsteam-car-moto-stock' ),
							'parent_item'       => esc_html__( 'Parent Body Type', 'amsteam-car-moto-stock' ),
							'parent_item_colon' => esc_html__( 'Parent Body Type:', 'amsteam-car-moto-stock' ),
							'edit_item'         => esc_html__( 'Edit Body Type', 'amsteam-car-moto-stock' ),
							'update_item'       => esc_html__( 'Update Body Type', 'amsteam-car-moto-stock' ),
							'add_new_item'      => esc_html__( 'Add New Body Type', 'amsteam-car-moto-stock' ),
							'new_item_name'     => esc_html__( 'New Body Type Name', 'amsteam-car-moto-stock' ),
							'menu_name'         => esc_html__( 'Body Types', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_admin_column' => true,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'         => sanitize_title( $body_slug ),
							'with_front'   => false,
							'hierarchical' => true,
						),
					)
				)
			);

			// Make / Model / Generation (amsteam_car_make - hierarchical).
			$make_opt  = sanitize_title( (string) amsteam_get_option( 'car_make_slug', 'car-make' ) );
			$make_slug = apply_filters( 'amsteam_car_make_slug', '' !== $make_opt ? $make_opt : 'car-make' );
			register_taxonomy(
				'amsteam_car_make',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_make',
					array(
						'labels'            => array(
							'name'              => esc_html__( 'Makes & Models', 'amsteam-car-moto-stock' ),
							'singular_name'     => esc_html__( 'Make / Model', 'amsteam-car-moto-stock' ),
							'search_items'      => esc_html__( 'Search Makes & Models', 'amsteam-car-moto-stock' ),
							'all_items'         => esc_html__( 'All Makes & Models', 'amsteam-car-moto-stock' ),
							'parent_item'       => esc_html__( 'Parent Make / Model', 'amsteam-car-moto-stock' ),
							'parent_item_colon' => esc_html__( 'Parent Make / Model:', 'amsteam-car-moto-stock' ),
							'edit_item'         => esc_html__( 'Edit Make / Model', 'amsteam-car-moto-stock' ),
							'update_item'       => esc_html__( 'Update Make / Model', 'amsteam-car-moto-stock' ),
							'add_new_item'      => esc_html__( 'Add New Make / Model / Generation', 'amsteam-car-moto-stock' ),
							'new_item_name'     => esc_html__( 'New Make / Model / Generation Name', 'amsteam-car-moto-stock' ),
							'menu_name'         => esc_html__( 'Makes & Models', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_admin_column' => true,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'         => sanitize_title( $make_slug ),
							'with_front'   => false,
							'hierarchical' => true,
						),
					)
				)
			);

			// Vehicle Features (amsteam_car_features - hierarchical: Interior, Exterior, Safety & Assistance, Multimedia & Comfort).
			$features_opt  = sanitize_title( (string) amsteam_get_option( 'car_features_slug', 'car-features' ) );
			$features_slug = apply_filters( 'amsteam_car_features_slug', '' !== $features_opt ? $features_opt : 'car-features' );
			register_taxonomy(
				'amsteam_car_features',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_features',
					array(
						'labels'            => array(
							'name'              => esc_html__( 'Vehicle Features', 'amsteam-car-moto-stock' ),
							'singular_name'     => esc_html__( 'Feature', 'amsteam-car-moto-stock' ),
							'search_items'      => esc_html__( 'Search Features', 'amsteam-car-moto-stock' ),
							'all_items'         => esc_html__( 'All Features', 'amsteam-car-moto-stock' ),
							'parent_item'       => esc_html__( 'Parent Feature Group', 'amsteam-car-moto-stock' ),
							'parent_item_colon' => esc_html__( 'Parent Feature Group:', 'amsteam-car-moto-stock' ),
							'edit_item'         => esc_html__( 'Edit Feature', 'amsteam-car-moto-stock' ),
							'update_item'       => esc_html__( 'Update Feature', 'amsteam-car-moto-stock' ),
							'add_new_item'      => esc_html__( 'Add New Feature', 'amsteam-car-moto-stock' ),
							'new_item_name'     => esc_html__( 'New Feature Name', 'amsteam-car-moto-stock' ),
							'menu_name'         => esc_html__( 'Features', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_admin_column' => false,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'meta_box_cb'       => false,
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'         => sanitize_title( $features_slug ),
							'with_front'   => false,
							'hierarchical' => true,
						),
					)
				)
			);

			// Vehicle Status (amsteam_car_status).
			$status_opt  = sanitize_title( (string) amsteam_get_option( 'car_status_slug', 'car-status' ) );
			$status_slug = apply_filters( 'amsteam_car_status_slug', '' !== $status_opt ? $status_opt : 'car-status' );
			register_taxonomy(
				'amsteam_car_status',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_status',
					array(
						'labels'            => array(
							'name'              => esc_html__( 'Vehicle Status', 'amsteam-car-moto-stock' ),
							'singular_name'     => esc_html__( 'Status', 'amsteam-car-moto-stock' ),
							'search_items'      => esc_html__( 'Search Statuses', 'amsteam-car-moto-stock' ),
							'all_items'         => esc_html__( 'All Statuses', 'amsteam-car-moto-stock' ),
							'parent_item'       => esc_html__( 'Parent Status', 'amsteam-car-moto-stock' ),
							'parent_item_colon' => esc_html__( 'Parent Status:', 'amsteam-car-moto-stock' ),
							'edit_item'         => esc_html__( 'Edit Status', 'amsteam-car-moto-stock' ),
							'update_item'       => esc_html__( 'Update Status', 'amsteam-car-moto-stock' ),
							'add_new_item'      => esc_html__( 'Add New Status', 'amsteam-car-moto-stock' ),
							'new_item_name'     => esc_html__( 'New Status Name', 'amsteam-car-moto-stock' ),
							'menu_name'         => esc_html__( 'Vehicle Status', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_admin_column' => true,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'         => sanitize_title( $status_slug ),
							'with_front'   => false,
							'hierarchical' => true,
						),
					)
				)
			);
			// Vehicle Label (amsteam_car_label).
			$label_opt  = sanitize_title( (string) amsteam_get_option( 'car_label_slug', 'car-label' ) );
			$label_slug = apply_filters( 'amsteam_car_label_slug', '' !== $label_opt ? $label_opt : 'car-label' );
			register_taxonomy(
				'amsteam_car_label',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_label',
					array(
						'labels'            => array(
							'name'              => esc_html__( 'Vehicle Labels', 'amsteam-car-moto-stock' ),
							'singular_name'     => esc_html__( 'Label', 'amsteam-car-moto-stock' ),
							'search_items'      => esc_html__( 'Search Labels', 'amsteam-car-moto-stock' ),
							'all_items'         => esc_html__( 'All Labels', 'amsteam-car-moto-stock' ),
							'parent_item'       => esc_html__( 'Parent Label', 'amsteam-car-moto-stock' ),
							'parent_item_colon' => esc_html__( 'Parent Label:', 'amsteam-car-moto-stock' ),
							'edit_item'         => esc_html__( 'Edit Label', 'amsteam-car-moto-stock' ),
							'update_item'       => esc_html__( 'Update Label', 'amsteam-car-moto-stock' ),
							'add_new_item'      => esc_html__( 'Add New Label', 'amsteam-car-moto-stock' ),
							'new_item_name'     => esc_html__( 'New Label Name', 'amsteam-car-moto-stock' ),
							'menu_name'         => esc_html__( 'Vehicle Labels', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_admin_column' => true,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'         => sanitize_title( $label_slug ),
							'with_front'   => false,
							'hierarchical' => true,
						),
					)
				)
			);

			// Country (amsteam_car_country - hidden from Vehicles submenu, displayed in separate Locations menu).
			$country_opt  = sanitize_title( (string) amsteam_get_option( 'car_country_slug', 'car-country' ) );
			$country_slug = apply_filters( 'amsteam_car_country_slug', '' !== $country_opt ? $country_opt : 'car-country' );
			register_taxonomy(
				'amsteam_car_country',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_country',
					array(
						'labels'            => array(
							'name'          => esc_html__( 'Countries', 'amsteam-car-moto-stock' ),
							'singular_name' => esc_html__( 'Country', 'amsteam-car-moto-stock' ),
							'search_items'  => esc_html__( 'Search Countries', 'amsteam-car-moto-stock' ),
							'all_items'     => esc_html__( 'All Countries', 'amsteam-car-moto-stock' ),
							'edit_item'     => esc_html__( 'Edit Country', 'amsteam-car-moto-stock' ),
							'update_item'   => esc_html__( 'Update Country', 'amsteam-car-moto-stock' ),
							'add_new_item'  => esc_html__( 'Add New Country', 'amsteam-car-moto-stock' ),
							'new_item_name' => esc_html__( 'New Country Name', 'amsteam-car-moto-stock' ),
							'menu_name'     => esc_html__( 'Countries', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_in_menu'      => false,
						'show_admin_column' => false,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'meta_box_cb'       => array( 'Amsteam_Admin', 'taxonomy_select_meta_box' ),
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'       => sanitize_title( $country_slug ),
							'with_front' => false,
						),
					)
				)
			);

			// Province / State (amsteam_car_state - hidden from Vehicles submenu, displayed in separate Locations menu).
			$state_opt  = sanitize_title( (string) amsteam_get_option( 'car_state_slug', 'car-state' ) );
			$state_slug = apply_filters( 'amsteam_car_state_slug', '' !== $state_opt ? $state_opt : 'car-state' );
			register_taxonomy(
				'amsteam_car_state',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_state',
					array(
						'labels'            => array(
							'name'          => esc_html__( 'Provinces / States', 'amsteam-car-moto-stock' ),
							'singular_name' => esc_html__( 'Province / State', 'amsteam-car-moto-stock' ),
							'search_items'  => esc_html__( 'Search Provinces / States', 'amsteam-car-moto-stock' ),
							'all_items'     => esc_html__( 'All Provinces / States', 'amsteam-car-moto-stock' ),
							'edit_item'     => esc_html__( 'Edit Province / State', 'amsteam-car-moto-stock' ),
							'update_item'   => esc_html__( 'Update Province / State', 'amsteam-car-moto-stock' ),
							'add_new_item'  => esc_html__( 'Add New Province / State', 'amsteam-car-moto-stock' ),
							'new_item_name' => esc_html__( 'New Province / State Name', 'amsteam-car-moto-stock' ),
							'menu_name'     => esc_html__( 'Provinces / States', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_in_menu'      => false,
						'show_admin_column' => false,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'meta_box_cb'       => array( 'Amsteam_Admin', 'taxonomy_select_meta_box' ),
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'       => sanitize_title( $state_slug ),
							'with_front' => false,
						),
					)
				)
			);

			// City (amsteam_car_city - hidden from Vehicles submenu, displayed in separate Locations menu).
			$city_opt  = sanitize_title( (string) amsteam_get_option( 'car_city_slug', 'car-city' ) );
			$city_slug = apply_filters( 'amsteam_car_city_slug', '' !== $city_opt ? $city_opt : 'car-city' );
			register_taxonomy(
				'amsteam_car_city',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_city',
					array(
						'labels'            => array(
							'name'          => esc_html__( 'Cities', 'amsteam-car-moto-stock' ),
							'singular_name' => esc_html__( 'City', 'amsteam-car-moto-stock' ),
							'search_items'  => esc_html__( 'Search Cities', 'amsteam-car-moto-stock' ),
							'all_items'     => esc_html__( 'All Cities', 'amsteam-car-moto-stock' ),
							'edit_item'     => esc_html__( 'Edit City', 'amsteam-car-moto-stock' ),
							'update_item'   => esc_html__( 'Update City', 'amsteam-car-moto-stock' ),
							'add_new_item'  => esc_html__( 'Add New City', 'amsteam-car-moto-stock' ),
							'new_item_name' => esc_html__( 'New City Name', 'amsteam-car-moto-stock' ),
							'menu_name'     => esc_html__( 'Cities', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_in_menu'      => false,
						'show_admin_column' => false,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'meta_box_cb'       => array( 'Amsteam_Admin', 'taxonomy_select_meta_box' ),
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'       => sanitize_title( $city_slug ),
							'with_front' => false,
						),
					)
				)
			);

			// Neighborhood (amsteam_car_neighborhood - hidden from Vehicles submenu, displayed in separate Locations menu).
			$neighborhood_opt  = sanitize_title( (string) amsteam_get_option( 'car_neighborhood_slug', 'car-neighborhood' ) );
			$neighborhood_slug = apply_filters( 'amsteam_car_neighborhood_slug', '' !== $neighborhood_opt ? $neighborhood_opt : 'car-neighborhood' );
			register_taxonomy(
				'amsteam_car_neighborhood',
				array( 'amsteam_car' ),
				apply_filters(
					'amsteam_register_taxonomy_car_neighborhood',
					array(
						'labels'            => array(
							'name'          => esc_html__( 'Neighborhoods', 'amsteam-car-moto-stock' ),
							'singular_name' => esc_html__( 'Neighborhood', 'amsteam-car-moto-stock' ),
							'search_items'  => esc_html__( 'Search Neighborhoods', 'amsteam-car-moto-stock' ),
							'all_items'     => esc_html__( 'All Neighborhoods', 'amsteam-car-moto-stock' ),
							'edit_item'     => esc_html__( 'Edit Neighborhood', 'amsteam-car-moto-stock' ),
							'update_item'   => esc_html__( 'Update Neighborhood', 'amsteam-car-moto-stock' ),
							'add_new_item'  => esc_html__( 'Add New Neighborhood', 'amsteam-car-moto-stock' ),
							'new_item_name' => esc_html__( 'New Neighborhood Name', 'amsteam-car-moto-stock' ),
							'menu_name'     => esc_html__( 'Neighborhoods', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_in_menu'      => false,
						'show_admin_column' => false,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'meta_box_cb'       => array( 'Amsteam_Admin', 'taxonomy_select_meta_box' ),
						'capabilities'      => $term_capabilities,
						'rewrite'           => array(
							'slug'       => sanitize_title( $neighborhood_slug ),
							'with_front' => false,
						),
					)
				)
			);

			// Dealer / Dealership (amsteam_dealer - attached to amsteam_manager CPT).
			$dealer_opt          = sanitize_title( (string) amsteam_get_option( 'dealer_slug', 'dealer' ) );
			$dealer_slug         = apply_filters( 'amsteam_dealer_slug', '' !== $dealer_opt ? $dealer_opt : 'dealer' );
			$dealer_capabilities = array(
				'manage_terms' => 'manage_amsteam_manager_terms',
				'edit_terms'   => 'edit_amsteam_manager_terms',
				'delete_terms' => 'delete_amsteam_manager_terms',
				'assign_terms' => 'assign_amsteam_manager_terms',
			);

			register_taxonomy(
				'amsteam_dealer',
				array( 'amsteam_manager' ),
				apply_filters(
					'amsteam_register_taxonomy_dealer',
					array(
						'labels'            => array(
							'name'              => esc_html__( 'Dealers', 'amsteam-car-moto-stock' ),
							'singular_name'     => esc_html__( 'Dealer', 'amsteam-car-moto-stock' ),
							'search_items'      => esc_html__( 'Search Dealers', 'amsteam-car-moto-stock' ),
							'all_items'         => esc_html__( 'All Dealers', 'amsteam-car-moto-stock' ),
							'parent_item'       => esc_html__( 'Parent Dealer', 'amsteam-car-moto-stock' ),
							'parent_item_colon' => esc_html__( 'Parent Dealer:', 'amsteam-car-moto-stock' ),
							'edit_item'         => esc_html__( 'Edit Dealer', 'amsteam-car-moto-stock' ),
							'update_item'       => esc_html__( 'Update Dealer', 'amsteam-car-moto-stock' ),
							'add_new_item'      => esc_html__( 'Add New Dealer', 'amsteam-car-moto-stock' ),
							'new_item_name'     => esc_html__( 'New Dealer Name', 'amsteam-car-moto-stock' ),
							'menu_name'         => esc_html__( 'Dealers', 'amsteam-car-moto-stock' ),
						),
						'hierarchical'      => true,
						'public'            => true,
						'show_ui'           => true,
						'show_in_menu'      => true,
						'show_admin_column' => true,
						'show_in_nav_menus' => true,
						'show_in_rest'      => true,
						'capabilities'      => $dealer_capabilities,
						'rewrite'           => array(
							'slug'         => sanitize_title( $dealer_slug ),
							'with_front'   => false,
							'hierarchical' => true,
						),
					)
				)
			);
		}

		/**
		 * Flush rewrite rules once if URL slugs were updated in plugin options.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function maybe_flush_rewrite_rules() {
			if ( 1 === (int) get_option( 'amsteam_flush_rewrite_rules', 0 ) ) {
				delete_option( 'amsteam_flush_rewrite_rules' );
				flush_rewrite_rules();
			}
		}

		/**
		 * Register custom rewrite endpoints.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_endpoints() {
			add_rewrite_endpoint( 'print', EP_PERMALINK );
		}
	}
}
