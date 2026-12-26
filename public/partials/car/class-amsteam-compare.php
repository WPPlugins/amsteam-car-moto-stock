<?php
/**
 * Vehicle comparison manager (cookie storage, batch AJAX handlers, and floating compare bar).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Compare' ) ) {

	/**
	 * Class Amsteam_Compare.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Compare {

		/**
		 * Cookie name for storing compared vehicle IDs.
		 *
		 * @var string
		 */
		const COOKIE_NAME = 'amsteam_compare';

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Compare|null
		 */
		private static $instance = null;

		/**
		 * Request-level cache of valid compared vehicle IDs.
		 *
		 * @var int[]|null
		 */
		private $cached_ids = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Compare
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register hooks for comparison functionality.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_action( 'wp_ajax_amsteam_toggle_compare', array( $this, 'ajax_toggle_compare' ) );
			add_action( 'wp_ajax_nopriv_amsteam_toggle_compare', array( $this, 'ajax_toggle_compare' ) );

			add_action( 'wp_ajax_amsteam_clear_compare', array( $this, 'ajax_clear_compare' ) );
			add_action( 'wp_ajax_nopriv_amsteam_clear_compare', array( $this, 'ajax_clear_compare' ) );

			add_action( 'wp_footer', array( $this, 'render_compare_bar' ) );
		}

		/**
		 * Check whether vehicle comparison feature is enabled in plugin options.
		 *
		 * @since  1.0.0
		 * @return bool
		 */
		public static function is_enabled() {
			return 1 === absint( amsteam_get_option( 'enable_compare', 1 ) );
		}

		/**
		 * Get maximum allowed vehicles in comparison list.
		 *
		 * @since  1.0.0
		 * @return int
		 */
		public static function get_max_items() {
			$max = absint( amsteam_get_option( 'max_compare_vehicles', 4 ) );
			return max( 2, min( 6, $max ) );
		}

		/**
		 * Retrieve validated list of compared vehicle IDs from cookie.
		 *
		 * @since  1.0.0
		 * @return int[]
		 */
		public function get_compare_ids() {
			if ( null !== $this->cached_ids ) {
				return $this->cached_ids;
			}

			if ( ! self::is_enabled() || empty( $_COOKIE[ self::COOKIE_NAME ] ) ) {
				$this->cached_ids = array();
				return $this->cached_ids;
			}

			$raw_cookie = sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE_NAME ] ) );
			$decoded    = json_decode( $raw_cookie, true );

			if ( ! is_array( $decoded ) ) {
				$this->cached_ids = array();
				return $this->cached_ids;
			}

			$max_items = self::get_max_items();
			$valid_ids = array();

			foreach ( $decoded as $raw_id ) {
				$car_id = absint( $raw_id );
				if ( $car_id > 0 && ! in_array( $car_id, $valid_ids, true ) && 'amsteam_car' === get_post_type( $car_id ) && 'publish' === get_post_status( $car_id ) ) {
					$valid_ids[] = $car_id;
					if ( count( $valid_ids ) >= $max_items ) {
						break;
					}
				}
			}

			$this->cached_ids = $valid_ids;
			return $this->cached_ids;
		}

		/**
		 * Check whether a specific vehicle is currently in the comparison list.
		 *
		 * @since  1.0.0
		 * @param  int $car_id Vehicle post ID.
		 * @return bool
		 */
		public function is_in_compare( $car_id ) {
			$car_id = absint( $car_id );
			if ( 0 === $car_id ) {
				return false;
			}

			return in_array( $car_id, $this->get_compare_ids(), true );
		}

		/**
		 * Persist validated vehicle IDs in cookie and update local cache.
		 *
		 * @since  1.0.0
		 * @param  int[] $ids Array of vehicle IDs.
		 * @return void
		 */
		private function save_compare_ids( $ids ) {
			$clean_ids        = array_values( array_unique( array_filter( array_map( 'absint', (array) $ids ) ) ) );
			$this->cached_ids = $clean_ids;
			$encoded          = empty( $clean_ids ) ? '' : (string) wp_json_encode( $clean_ids );
			$expire           = empty( $clean_ids ) ? time() - HOUR_IN_SECONDS : time() + ( 30 * DAY_IN_SECONDS );

			$cookie_options = array(
				'expires'  => $expire,
				'path'     => defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/',
				'secure'   => is_ssl(),
				'httponly' => false,
				'samesite' => 'Lax',
			);

			if ( defined( 'COOKIE_DOMAIN' ) && '' !== (string) COOKIE_DOMAIN ) {
				$cookie_options['domain'] = COOKIE_DOMAIN;
			}

			if ( ! headers_sent() ) {
				setcookie( self::COOKIE_NAME, $encoded, $cookie_options );
			}

			if ( empty( $clean_ids ) ) {
				unset( $_COOKIE[ self::COOKIE_NAME ] );
			} else {
				$_COOKIE[ self::COOKIE_NAME ] = $encoded;
			}
		}

		/**
		 * Build lightweight item payload for front-end compare bar rendering.
		 *
		 * @since  1.0.0
		 * @param  int $car_id Vehicle post ID.
		 * @return array<string, mixed>
		 */
		public static function get_item_summary( $car_id ) {
			$car_id    = absint( $car_id );
			$thumb_url = get_the_post_thumbnail_url( $car_id, 'thumbnail' );
			if ( ! $thumb_url ) {
				$thumb_url = amsteam_get_default_vehicle_image_url();
			}

			return array(
				'id'    => $car_id,
				'title' => (string) get_the_title( $car_id ),
				'url'   => (string) get_permalink( $car_id ),
				'thumb' => (string) $thumb_url,
				'price' => wp_strip_all_tags( amsteam_get_car_price_html( $car_id ) ),
			);
		}

		/**
		 * Handle AJAX update for compared vehicles.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_toggle_compare() {
			check_ajax_referer( 'amsteam_public_nonce', 'nonce' );

			if ( ! self::is_enabled() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Vehicle comparison is disabled.', 'amsteam-car-moto-stock' ) ) );
			}

			$raw_ids   = isset( $_POST['ids'] ) && is_array( $_POST['ids'] ) ? array_map( 'absint', wp_unslash( $_POST['ids'] ) ) : array();
			$max_items = self::get_max_items();
			$valid_ids = array();

			foreach ( $raw_ids as $car_id ) {
				if ( $car_id > 0 && ! in_array( $car_id, $valid_ids, true ) && 'amsteam_car' === get_post_type( $car_id ) && 'publish' === get_post_status( $car_id ) ) {
					$valid_ids[] = $car_id;
					if ( count( $valid_ids ) >= $max_items ) {
						break;
					}
				}
			}

			$this->save_compare_ids( $valid_ids );

			$items = array();
			foreach ( $valid_ids as $id ) {
				$items[] = self::get_item_summary( $id );
			}

			wp_send_json_success(
				array(
					'ids'   => $valid_ids,
					'items' => $items,
					'count' => count( $valid_ids ),
				)
			);
		}

		/**
		 * Clear all vehicles from the comparison list via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_clear_compare() {
			check_ajax_referer( 'amsteam_public_nonce', 'nonce' );

			$this->save_compare_ids( array() );

			wp_send_json_success(
				array(
					'ids'   => array(),
					'items' => array(),
					'count' => 0,
				)
			);
		}

		/**
		 * Render floating bottom comparison bar in site footer.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function render_compare_bar() {
			if ( ! self::is_enabled() || is_admin() ) {
				return;
			}

			$compare_page_id = amsteam_get_page_id( 'compare' );
			if ( $compare_page_id > 0 && is_page( $compare_page_id ) ) {
				return;
			}

			$ids   = $this->get_compare_ids();
			$items = array();
			foreach ( $ids as $car_id ) {
				$items[] = self::get_item_summary( $car_id );
			}

			amsteam_get_template(
				'global/compare-bar.php',
				array(
					'items'       => $items,
					'max_items'   => self::get_max_items(),
					'compare_url' => amsteam_get_permalink( 'compare' ),
				)
			);
		}
	}
}
