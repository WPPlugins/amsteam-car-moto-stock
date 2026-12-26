<?php
/**
 * Map providers and API integration.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Map' ) ) {

	/**
	 * Class Amsteam_Map.
	 *
	 * Handles map provider selection (OSM/Leaflet, Google Maps),
	 * API URL configuration, custom map styles, and default coordinates.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Map {

		/**
		 * Singleton instance.
		 *
		 * @since 1.0.0
		 * @var Amsteam_Map|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Map
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor.
		 *
		 * @since 1.0.0
		 */
		private function __construct() {
			add_filter( 'amsteam_google_map_api_url', array( $this, 'get_google_map_api_url' ), 1 );
		}

		/**
		 * Get active map provider slug.
		 *
		 * Supported values: 'none' (default), 'osm', 'google'.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		public function get_provider() {
			$provider = amsteam_get_option( 'map_provider', 'none' );
			$allowed  = array( 'none', 'osm', 'google' );

			if ( ! in_array( $provider, $allowed, true ) ) {
				$provider = 'none';
			}

			return (string) apply_filters( 'amsteam_map_provider', $provider );
		}

		/**
		 * Check whether interactive maps are enabled by the administrator.
		 *
		 * @since  1.0.0
		 * @return bool
		 */
		public function is_enabled() {
			return 'none' !== $this->get_provider();
		}

		/**
		 * Get Google Maps JavaScript API URL with proper escaping.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		public function get_google_map_api_url() {
			$api_key  = amsteam_get_option( 'googlemap_api_key', '' );
			$locale   = str_replace( '_', '-', get_locale() );
			$base_url = 'https://maps.googleapis.com/maps/api/js';

			$url = add_query_arg(
				array(
					'libraries' => 'places',
					'language'  => rawurlencode( $locale ),
					'key'       => rawurlencode( $api_key ),
				),
				$base_url
			);

			return esc_url_raw( $url );
		}

		/**
		 * Get OpenStreetMap XYZ tile server URL template.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		public function get_osm_tile_url() {
			$custom_url = trim( (string) amsteam_get_option( 'osm_tile_url', '' ) );
			$tile_url   = '' !== $custom_url ? $custom_url : 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';

			return (string) apply_filters( 'amsteam_osm_tile_url', $tile_url );
		}

		/**
		 * Get validated Google Maps custom JSON style array.
		 *
		 * @since  1.0.0
		 * @return array
		 */
		public function get_google_map_style() {
			$raw_style = trim( (string) amsteam_get_option( 'googlemap_style', '' ) );
			if ( '' === $raw_style ) {
				return array();
			}

			$decoded = json_decode( $raw_style, true );
			return is_array( $decoded ) ? $decoded : array();
		}

		/**
		 * Get default map center coordinates and zoom levels.
		 *
		 * @since  1.0.0
		 * @return array{lat: float, lng: float, zoom: int, single_zoom: int}
		 */
		public function get_default_coordinates() {
			$lat         = 40.7128;
			$lng         = -74.0060;
			$raw_loc     = trim( (string) amsteam_get_option( 'map_default_location', '' ) );
			$default_z   = absint( amsteam_get_option( 'map_default_zoom', 12 ) );
			$single_zoom = absint( amsteam_get_option( 'map_single_zoom', 15 ) );

			if ( '' !== $raw_loc && false !== strpos( $raw_loc, ',' ) ) {
				list( $raw_lat, $raw_lng ) = explode( ',', $raw_loc, 2 );
				$p_lat                     = trim( $raw_lat );
				$p_lng                     = trim( $raw_lng );
				if ( is_numeric( $p_lat ) && is_numeric( $p_lng ) ) {
					$lat = (float) $p_lat;
					$lng = (float) $p_lng;
				}
			}

			$coords = array(
				'lat'         => $lat,
				'lng'         => $lng,
				'zoom'        => $default_z > 0 ? $default_z : 12,
				'single_zoom' => $single_zoom > 0 ? $single_zoom : 15,
			);

			return (array) apply_filters( 'amsteam_map_default_coordinates', $coords );
		}
	}
}
