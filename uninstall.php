<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * @since   1.0.0
 * @package AMSteam_Car_Moto_Stock
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$amsteam_options     = get_option( 'amsteam_options', array() );
$amsteam_delete_data = ! empty( $amsteam_options['delete_data_on_uninstall'] ) || get_option( 'amsteam_delete_data_on_uninstall', false );

if ( $amsteam_delete_data ) {
	// 1. Delete all 6 plugin custom post types and their meta.
	$amsteam_cpts = array(
		'amsteam_car',
		'amsteam_manager',
		'amsteam_package',
		'amsteam_user_pack',
		'amsteam_invoice',
		'amsteam_transaction',
	);

	do {
		$amsteam_posts = get_posts(
			array(
				'post_type'      => $amsteam_cpts,
				'post_status'    => 'any',
				'posts_per_page' => 100,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);

		if ( is_array( $amsteam_posts ) && ! empty( $amsteam_posts ) ) {
			foreach ( $amsteam_posts as $amsteam_post_id ) {
				wp_delete_post( absint( $amsteam_post_id ), true );
			}
		}
	} while ( is_array( $amsteam_posts ) && ! empty( $amsteam_posts ) );

	// 2. Register and delete all terms across all 11 plugin taxonomies.
	$amsteam_taxonomies = array(
		'amsteam_car_type',
		'amsteam_car_body',
		'amsteam_car_make',
		'amsteam_car_features',
		'amsteam_car_status',
		'amsteam_car_label',
		'amsteam_car_country',
		'amsteam_car_state',
		'amsteam_car_city',
		'amsteam_car_neighborhood',
		'amsteam_dealer',
	);

	foreach ( $amsteam_taxonomies as $amsteam_tax ) {
		if ( ! taxonomy_exists( $amsteam_tax ) ) {
			register_taxonomy( $amsteam_tax, array( 'amsteam_car', 'amsteam_manager' ) );
		}

		$amsteam_terms = get_terms(
			array(
				'taxonomy'   => $amsteam_tax,
				'hide_empty' => false,
				'fields'     => 'ids',
			)
		);

		if ( is_array( $amsteam_terms ) && ! empty( $amsteam_terms ) ) {
			foreach ( $amsteam_terms as $amsteam_term_id ) {
				wp_delete_term( absint( $amsteam_term_id ), $amsteam_tax );
			}
		}
	}

	// 3. Delete plugin user meta keys across all users.
	$amsteam_user_meta_keys = array(
		'amsteam_meta_manager_email',
		'amsteam_meta_manager_position',
		'amsteam_meta_manager_company',
		'amsteam_meta_manager_licenses',
		'amsteam_meta_manager_office_address',
		'amsteam_meta_manager_mobile_number',
		'amsteam_meta_manager_office_number',
		'amsteam_meta_manager_whatsapp',
		'amsteam_meta_manager_telegram',
		'amsteam_meta_manager_skype',
		'amsteam_meta_manager_website_url',
		'amsteam_meta_manager_facebook_url',
		'amsteam_meta_manager_twitter_url',
		'amsteam_meta_manager_instagram_url',
		'amsteam_meta_manager_linkedin_url',
		'amsteam_meta_manager_youtube_url',
		'amsteam_meta_manager_tiktok_url',
		'amsteam_meta_author_picture_id',
		'amsteam_meta_author_custom_picture',
		'amsteam_meta_author_manager_id',
		'amsteam_meta_package_id',
		'amsteam_meta_user_package_id',
		'amsteam_meta_package_activate_date',
		'amsteam_meta_package_expire_date',
		'amsteam_meta_package_number_listings',
		'amsteam_meta_package_number_featured',
		'amsteam_meta_free_package',
		'amsteam_meta_favorites',
		'amsteam_meta_compare',
	);

	foreach ( $amsteam_user_meta_keys as $amsteam_meta_key ) {
		delete_metadata( 'user', 0, $amsteam_meta_key, '', true );
	}

	// 4. Drop custom database tables (saved searches).
	global $wpdb;
	$amsteam_save_search_table = $wpdb->prefix . 'amsteam_save_search';
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- Cleanup plugin table on uninstall.
	$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $amsteam_save_search_table ) );

	// 5. Remove custom user roles and capabilities.
	if ( ! class_exists( 'Amsteam_Role' ) ) {
		require_once plugin_dir_path( __FILE__ ) . 'includes/class-amsteam-role.php';
	}
	Amsteam_Role::remove_roles();

	// 6. Delete WooCommerce system payment product and main plugin options/transients.
	$amsteam_wc_product_id = absint( get_option( 'amsteam_wc_system_product_id', 0 ) );
	if ( $amsteam_wc_product_id > 0 && 'product' === get_post_type( $amsteam_wc_product_id ) ) {
		wp_delete_post( $amsteam_wc_product_id, true );
	}
	delete_option( 'amsteam_wc_system_product_id' );

	delete_option( 'amsteam_options' );
	delete_site_option( 'amsteam_options' );
	delete_option( 'amsteam_delete_data_on_uninstall' );
	delete_transient( '_amsteam_activation_redirect' );
	delete_transient( 'amsteam_flush_rewrite_rules' );
}

// Clear any scheduled cron hooks if still present.
wp_clear_scheduled_hook( 'amsteam_per_listing_check_expire' );
wp_clear_scheduled_hook( 'amsteam_saved_search_check_result' );
