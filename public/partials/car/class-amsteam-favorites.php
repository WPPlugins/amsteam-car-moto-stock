<?php
/**
 * Vehicle Favorites manager (Guests via cookie + Logged-in users via user_meta).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Favorites' ) ) {

	/**
	 * Class Amsteam_Favorites.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Favorites {

		/**
		 * Cookie name for guest favorites.
		 *
		 * @var string
		 */
		const COOKIE_NAME = 'amsteam_favorites';

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Favorites|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Favorites
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register AJAX and login merge hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'amsteam_shortcode_amsteam_my_favorites', array( $this, 'render_my_favorites_shortcode' ), 10, 2 );
			add_action( 'wp_ajax_amsteam_toggle_favorite', array( $this, 'ajax_toggle_favorite' ) );
			add_action( 'wp_ajax_nopriv_amsteam_toggle_favorite', array( $this, 'ajax_toggle_favorite' ) );
			add_action( 'wp_login', array( $this, 'merge_guest_favorites_on_login' ), 10, 2 );
		}

		/**
		 * Render [amsteam_my_favorites] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_my_favorites_shortcode( $output, $atts = array() ) {
			if ( 1 !== absint( amsteam_get_option( 'enable_favorites', 1 ) ) ) {
				return '<div class="amsteam-account-notice is-warning"><p>' . esc_html__( 'Favorites feature is currently disabled.', 'amsteam-car-moto-stock' ) . '</p></div>';
			}

			$is_logged_in = is_user_logged_in();
			$allow_guests = 1 === absint( amsteam_get_option( 'enable_guest_favorites', 1 ) );

			if ( ! $is_logged_in && ! $allow_guests ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			if ( $is_logged_in ) {
				Amsteam_Profile::enqueue_assets();
			}

			$favorite_ids = self::get_favorite_ids();
			$cars_query   = null;

			if ( ! empty( $favorite_ids ) ) {
				$per_page   = max( 1, absint( amsteam_get_option( 'vehicles_per_page', 12 ) ) );
				$paged      = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
				$cars_query = new WP_Query(
					array(
						'post_type'           => 'amsteam_car',
						'post_status'         => 'publish',
						'post__in'            => $favorite_ids,
						'orderby'             => 'post__in',
						'posts_per_page'      => $per_page,
						'paged'               => $paged,
						'ignore_sticky_posts' => true,
					)
				);
			}

			return amsteam_get_template_html(
				'account/my-favorites.php',
				array(
					'cars_query'   => $cars_query,
					'is_logged_in' => $is_logged_in,
					'login_url'    => amsteam_get_permalink( 'login' ),
					'register_url' => amsteam_get_permalink( 'register' ),
				)
			);
		}

		/**
		 * Read favorite vehicle IDs from cookie.
		 *
		 * @since  1.0.0
		 * @return int[]
		 */
		public static function get_cookie_ids() {
			if ( empty( $_COOKIE[ self::COOKIE_NAME ] ) ) {
				return array();
			}

			$raw     = sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE_NAME ] ) );
			$decoded = json_decode( $raw, true );

			if ( ! is_array( $decoded ) ) {
				return array();
			}

			return array_values( array_unique( array_filter( array_map( 'absint', $decoded ) ) ) );
		}

		/**
		 * Save favorite vehicle IDs into browser cookie.
		 *
		 * @since  1.0.0
		 * @param  int[] $ids Vehicle IDs.
		 * @return void
		 */
		public static function set_cookie_ids( $ids ) {
			$clean_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $ids ) ) ) );
			$value     = empty( $clean_ids ) ? '' : (string) wp_json_encode( $clean_ids );
			$expire    = empty( $clean_ids ) ? time() - HOUR_IN_SECONDS : time() + ( 30 * DAY_IN_SECONDS );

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
				setcookie( self::COOKIE_NAME, $value, $cookie_options );
			}

			if ( empty( $clean_ids ) ) {
				unset( $_COOKIE[ self::COOKIE_NAME ] );
			} else {
				$_COOKIE[ self::COOKIE_NAME ] = $value;
			}
		}

				/**
				 * Get favorite vehicle IDs for the current visitor (user_meta or cookie).
				 *
				 * @since  1.0.0
				 * @param  int $user_id Optional. User ID. Defaults to current user.
				 * @return int[]
				 */
		public static function get_favorite_ids( $user_id = 0 ) {
			if ( 1 !== absint( amsteam_get_option( 'enable_favorites', 1 ) ) ) {
				return array();
			}

			$user_id = $user_id ? absint( $user_id ) : get_current_user_id();

			if ( $user_id > 0 ) {
				$saved = get_user_meta( $user_id, AMSTEAM_METABOX_PREFIX . 'favorites', true );
				if ( ! is_array( $saved ) ) {
					return array();
				}
				return array_values( array_unique( array_filter( array_map( 'absint', $saved ) ) ) );
			}

			if ( 1 !== absint( amsteam_get_option( 'enable_guest_favorites', 1 ) ) ) {
				return array();
			}

			return self::get_cookie_ids();
		}

		/**
		 * Merge guest cookie favorites into user_meta upon login.
		 *
		 * @since  1.0.0
		 * @param  string  $user_login Username.
		 * @param  WP_User $user       Authenticated user object.
		 * @return void
		 */
		public function merge_guest_favorites_on_login( $user_login, $user ) {
			if ( ! ( $user instanceof WP_User ) ) {
				return;
			}

			$cookie_ids = self::get_cookie_ids();
			if ( empty( $cookie_ids ) ) {
				return;
			}

			$user_ids = self::get_favorite_ids( $user->ID );
			$merged   = array_values( array_unique( array_merge( $user_ids, $cookie_ids ) ) );

			update_user_meta( $user->ID, AMSTEAM_METABOX_PREFIX . 'favorites', $merged );
			self::set_cookie_ids( array() );
		}

		/**
		 * Handle AJAX batch update for favorite vehicles.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_toggle_favorite() {
			check_ajax_referer( 'amsteam_public_nonce', 'nonce' );

			if ( 1 !== absint( amsteam_get_option( 'enable_favorites', 1 ) ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Favorites feature is disabled.', 'amsteam-car-moto-stock' ) ) );
			}

			$raw_items = array();
			if ( ! empty( $_POST['items'] ) && is_array( $_POST['items'] ) ) {
				$raw_items = map_deep( wp_unslash( $_POST['items'] ), 'sanitize_text_field' );
			} elseif ( isset( $_POST['car_id'] ) ) {
				$single_id = absint( wp_unslash( $_POST['car_id'] ) );
				$desired   = isset( $_POST['desired'] ) ? sanitize_text_field( wp_unslash( $_POST['desired'] ) ) : '';
				if ( $single_id > 0 ) {
					$raw_items[ $single_id ] = $desired;
				}
			}

			if ( empty( $raw_items ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Invalid vehicle.', 'amsteam-car-moto-stock' ) ) );
			}

			$user_id       = get_current_user_id();
			$allow_guests  = 1 === absint( amsteam_get_option( 'enable_guest_favorites', 1 ) );
			$first_car_id  = absint( array_key_first( $raw_items ) );
			$login_page_id = amsteam_get_page_id( 'login' );
			$login_url     = $login_page_id > 0 ? (string) get_permalink( $login_page_id ) : wp_login_url( (string) get_permalink( $first_car_id ) );

			if ( 0 === $user_id && ! $allow_guests ) {
				wp_send_json_error(
					array(
						'require_login' => true,
						'login_url'     => $login_url,
						'message'       => esc_html__( 'Please sign in to save favorite vehicles.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			$favorites = self::get_favorite_ids( $user_id );

			foreach ( $raw_items as $raw_id => $state ) {
				$car_id = absint( $raw_id );
				if ( ! $car_id || 'amsteam_car' !== get_post_type( $car_id ) ) {
					continue;
				}

				$index = array_search( $car_id, $favorites, true );
				if ( '1' === (string) $state ) {
					if ( false === $index ) {
						$favorites[] = $car_id;
					}
				} elseif ( '0' === (string) $state ) {
					if ( false !== $index ) {
						unset( $favorites[ $index ] );
						$favorites = array_values( $favorites );
					}
				} elseif ( false !== $index ) {
					unset( $favorites[ $index ] );
					$favorites = array_values( $favorites );
				} else {
					$favorites[] = $car_id;
				}
			}

			if ( $user_id > 0 ) {
				update_user_meta( $user_id, AMSTEAM_METABOX_PREFIX . 'favorites', $favorites );
			} else {
				self::set_cookie_ids( $favorites );
			}

			wp_send_json_success(
				array(
					'count'     => count( $favorites ),
					'favorites' => $favorites,
				)
			);
		}
	}
}
