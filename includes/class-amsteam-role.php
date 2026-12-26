<?php
/**
 * Role and capabilities management.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Role' ) ) {

	/**
	 * Class Amsteam_Role.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Role {

		/**
		 * Create roles and capabilities.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function create_roles() {
			if ( ! class_exists( 'WP_Roles' ) ) {
				return;
			}

			$roles                 = wp_roles();
			$amsteam_customer_type = 'amsteam_car';
			$customer_role_name    = apply_filters(
				'amsteam_customer_role_name',
				esc_html__( 'Customer', 'amsteam-car-moto-stock' )
			);

			// Customer role.
			add_role(
				'amsteam_customer',
				$customer_role_name,
				array(
					'read'                             => true,
					'assign_amsteam_car_terms'         => true,
					// Car.
					"edit_{$amsteam_customer_type}"    => true,
					"read_{$amsteam_customer_type}"    => true,
					"delete_{$amsteam_customer_type}"  => true,
					"edit_{$amsteam_customer_type}s"   => true,
					"read_private_{$amsteam_customer_type}s" => true,
					"delete_{$amsteam_customer_type}s" => true,
					"delete_private_{$amsteam_customer_type}s" => true,
					"delete_published_{$amsteam_customer_type}s" => true,
					"edit_private_{$amsteam_customer_type}s" => true,
					"edit_published_{$amsteam_customer_type}s" => true,
				)
			);

			$capabilities = self::get_core_capabilities();

			foreach ( $capabilities as $cap_group ) {
				foreach ( $cap_group as $cap ) {
					$roles->add_cap( 'administrator', $cap );
				}
			}
		}

		/**
		 * Get core capabilities.
		 *
		 * @since  1.0.0
		 * @access private
		 * @return array List of core capabilities.
		 */
		private static function get_core_capabilities() {
			$capabilities = array();

			$capabilities['core'] = array(
				'manage_amst',
			);

			$capability_types = array(
				'amsteam_car',
				'amsteam_manager',
				'amsteam_package',
				'amsteam_user_pack',
				'amsteam_invoice',
				'amsteam_transaction',
			);

			foreach ( $capability_types as $capability_type ) {
				$capabilities[ $capability_type ] = array(
					// Post type.
					"edit_{$capability_type}",
					"read_{$capability_type}",
					"delete_{$capability_type}",
					"edit_{$capability_type}s",
					"edit_others_{$capability_type}s",
					"publish_{$capability_type}s",
					"read_private_{$capability_type}s",
					"delete_{$capability_type}s",
					"delete_private_{$capability_type}s",
					"delete_published_{$capability_type}s",
					"delete_others_{$capability_type}s",
					"edit_private_{$capability_type}s",
					"edit_published_{$capability_type}s",

					// Terms.
					"manage_{$capability_type}_terms",
					"edit_{$capability_type}_terms",
					"delete_{$capability_type}_terms",
					"assign_{$capability_type}_terms",
				);
			}

			return $capabilities;
		}

		/**
		 * Remove roles and capabilities.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function remove_roles() {
			if ( ! class_exists( 'WP_Roles' ) ) {
				return;
			}

			$roles        = wp_roles();
			$capabilities = self::get_core_capabilities();

			foreach ( $capabilities as $cap_group ) {
				foreach ( $cap_group as $cap ) {
					$roles->remove_cap( 'administrator', $cap );
				}
			}

			remove_role( 'amsteam_customer' );
		}
	}
}
