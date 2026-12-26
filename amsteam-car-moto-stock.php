<?php
/**
 * Plugin Name:       AMSteam Car & Moto Stock
 * Description:       Automotive marketplace and vehicle directory plugin with maps, Gutenberg blocks, WPML, and built-in or WooCommerce payments.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            AMS Team
 * Author URI:        https://github.com/amsteam21-blip
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       amsteam-car-moto-stock
 * Domain Path:       /languages/
 *
 * @package AMSteam_Car_Moto_Stock
 */

/*
 * Copyright 2026 by AMS Team.
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License
 * as published by the Free Software Foundation; either version 2
 * of the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMSTEAM_PLUGIN_VER' ) ) {
	define( 'AMSTEAM_PLUGIN_VER', '1.0.0' );
}

if ( ! defined( 'AMSTEAM_PLUGIN_FILE' ) ) {
	define( 'AMSTEAM_PLUGIN_FILE', __FILE__ );
}

if ( ! defined( 'AMSTEAM_PLUGIN_NAME' ) ) {
	define( 'AMSTEAM_PLUGIN_NAME', plugin_basename( __FILE__ ) );
}

if ( ! defined( 'AMSTEAM_PLUGIN_DIR' ) ) {
	define( 'AMSTEAM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'AMSTEAM_PLUGIN_URL' ) ) {
	define( 'AMSTEAM_PLUGIN_URL', plugins_url( '/', __FILE__ ) );
}

if ( ! defined( 'AMSTEAM_PLUGIN_PREFIX' ) ) {
	define( 'AMSTEAM_PLUGIN_PREFIX', 'amsteam_' );
}

if ( ! defined( 'AMSTEAM_METABOX_PREFIX' ) ) {
	define( 'AMSTEAM_METABOX_PREFIX', 'amsteam_meta_' );
}

if ( ! defined( 'AMSTEAM_OPTIONS_NAME' ) ) {
	define( 'AMSTEAM_OPTIONS_NAME', 'amsteam_options' );
}

if ( ! defined( 'AMSTEAM_ROUNDING_PRECISION' ) ) {
	define( 'AMSTEAM_ROUNDING_PRECISION', 6 );
}

/**
 * Include the helper functions file.
 */
require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-helper.php';

/**
 * The core plugin class that is used to define admin-specific hooks
 * and public-facing site hooks.
 */
require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteamcarmotostock.php';

/**
 * Begins execution of the plugin.
 *
 * @since 1.0.0
 * @return void
 */
function amsteam_run() {
	amsteam()->run();
}
add_action( 'plugins_loaded', 'amsteam_run', 5 );

/**
 * Initialize third-party plugin integrations after all plugins are loaded.
 *
 * @since 1.0.0
 * @return void
 */
function amsteam_load_integrations() {
	if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
		require_once AMSTEAM_PLUGIN_DIR . 'includes/integrations/class-amsteam-wpml.php';
		Amsteam_WPML::init();
	}

	if ( class_exists( 'WooCommerce' ) ) {
		require_once AMSTEAM_PLUGIN_DIR . 'woocommerce/class-amsteam-wc-loader.php';
		Amsteam_WC_Loader::init();
	}
}
add_action( 'plugins_loaded', 'amsteam_load_integrations', 10 );

/**
 * Define AJAX URL after all plugins are loaded.
 *
 * @since 1.0.0
 * @return void
 */
function amsteam_define_ajax_url() {
	if ( defined( 'AMSTEAM_AJAX_URL' ) ) {
		return;
	}

	$amsteam_ajax_url = apply_filters( 'amsteam_ajax_url', admin_url( 'admin-ajax.php', 'relative' ) );

	define( 'AMSTEAM_AJAX_URL', $amsteam_ajax_url );
}
add_action( 'plugins_loaded', 'amsteam_define_ajax_url', 20 );

/**
 * Code that runs during plugin activation.
 *
 * @since 1.0.0
 * @return void
 */
function amsteam_activate() {
	require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-activator.php';
	Amsteam_Activator::activate();
}

/**
 * Code that runs during plugin deactivation.
 *
 * @since 1.0.0
 * @return void
 */
function amsteam_deactivate() {
	require_once AMSTEAM_PLUGIN_DIR . 'includes/class-amsteam-deactivator.php';
	Amsteam_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'amsteam_activate' );
register_deactivation_hook( __FILE__, 'amsteam_deactivate' );
