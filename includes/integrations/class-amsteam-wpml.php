<?php
/**
 * Class WPML compatibility integration.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/integrations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_WPML' ) ) {

	/**
	 * Class Amsteam_WPML.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_WPML {

		/**
		 * Initialize WPML hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function init() {
			add_filter( 'amsteam_ajax_url', array( __CLASS__, 'filter_ajax_url' ) );
			add_filter( 'amsteam_get_page_id', array( __CLASS__, 'translate_page_id' ) );
			add_action( 'admin_init', array( __CLASS__, 'set_current_lang_ajax' ) );
		}

		/**
		 * Append current WPML language parameter to AJAX URL.
		 *
		 * @since  1.0.0
		 *
		 * @param string $ajax_url Default AJAX URL.
		 * @return string
		 */
		public static function filter_ajax_url( $ajax_url ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Official third-party WPML hook.
			$current_lang = apply_filters( 'wpml_current_language', null );

			if ( $current_lang ) {
				$ajax_url = add_query_arg( 'amsteam_wpml_lang', rawurlencode( $current_lang ), $ajax_url );
			}

			return $ajax_url;
		}

		/**
		 * Switch WPML language during AJAX requests.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function set_current_lang_ajax() {
			if ( ! wp_doing_ajax() ) {
				return;
			}

			$lang_filter_options = array(
				'options' => array(
					'regexp' => '/\A[a-zA-Z0-9_-]*\z/',
				),
			);
			$raw_lang            = filter_input( INPUT_GET, 'amsteam_wpml_lang', FILTER_VALIDATE_REGEXP, $lang_filter_options );
			$lang                = is_string( $raw_lang ) ? sanitize_key( $raw_lang ) : '';

			if ( '' !== $lang ) {
				// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Official third-party WPML hook.
				do_action( 'wpml_switch_language', $lang );
			}
		}

		/**
		 * Translate page ID for the current language.
		 *
		 * @since  1.0.0
		 *
		 * @param int $page_id Original page ID.
		 * @return int
		 */
		public static function translate_page_id( $page_id ) {
			if ( ! $page_id ) {
				return $page_id;
			}

			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Official third-party WPML hook.
			$translated_id = apply_filters( 'wpml_object_id', $page_id, 'page', true );

			return $translated_id ? (int) $translated_id : $page_id;
		}
	}
}
