<?php
/**
 * AJAX handlers for AMSteam Car & Moto Stock.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Ajax' ) ) {

	/**
	 * Class Amsteam_Ajax.
	 */
	class Amsteam_Ajax {

		/**
		 * Register AJAX hooks.
		 *
		 * @since 1.0.0
		 */
		public function register_ajax_hooks() {
			$public_actions = array(
				'get_states_by_country_ajax',
				'get_cities_by_state_ajax',
				'get_neighborhoods_by_city_ajax',
				'geocode_osm_ajax',
			);

			foreach ( $public_actions as $action ) {
				add_action( 'wp_ajax_amsteam_' . $action, array( $this, $action ) );
				add_action( 'wp_ajax_nopriv_amsteam_' . $action, array( $this, $action ) );
			}

			add_action( 'wp_ajax_amsteam_add_car_feature_ajax', array( $this, 'add_car_feature_ajax' ) );
		}

		/**
		 * Get states by country code via AJAX.
		 *
		 * @since 1.0.0
		 */
		public function get_states_by_country_ajax() {
			check_ajax_referer( 'amsteam_location_nonce', 'nonce' );

			$country = isset( $_POST['country'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_POST['country'] ) ) ) : '';
			$type    = isset( $_POST['type'] ) ? absint( wp_unslash( $_POST['type'] ) ) : 0;
			$is_slug = isset( $_POST['is_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['is_slug'] ) ) : '1';

			$html = '';
			if ( 1 === $type ) {
				$html .= '<option value="" selected="selected">' . esc_html__( 'All Province / State', 'amsteam-car-moto-stock' ) . '</option>';
			} else {
				$html .= '<option value="" selected="selected">' . esc_html__( 'None', 'amsteam-car-moto-stock' ) . '</option>';
			}

			if ( '' !== $country ) {
				$terms = get_terms(
					array(
						'taxonomy'   => 'amsteam_car_state',
						'orderby'    => 'name',
						'order'      => 'ASC',
						'hide_empty' => false,
					)
				);

				if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
					foreach ( $terms as $term ) {
						$term_country = strtoupper( (string) get_term_meta( $term->term_id, 'amsteam_car_state_country', true ) );
						if ( $term_country !== $country ) {
							continue;
						}
						$val   = ( '0' === $is_slug ) ? $term->term_id : $term->slug;
						$html .= '<option value="' . esc_attr( $val ) . '">' . esc_html( $term->name ) . '</option>';
					}
				}
			}

			wp_send_json_success( array( 'html' => $html ) );
		}

		/**
		 * Get cities by state ID or slug via AJAX.
		 *
		 * @since 1.0.0
		 */
		public function get_cities_by_state_ajax() {
			check_ajax_referer( 'amsteam_location_nonce', 'nonce' );

			$state   = isset( $_POST['state'] ) ? sanitize_text_field( wp_unslash( $_POST['state'] ) ) : '';
			$type    = isset( $_POST['type'] ) ? absint( wp_unslash( $_POST['type'] ) ) : 0;
			$is_slug = isset( $_POST['is_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['is_slug'] ) ) : '1';

			$html = '';
			if ( 1 === $type ) {
				$html .= '<option value="" selected="selected">' . esc_html__( 'All City / Town', 'amsteam-car-moto-stock' ) . '</option>';
			} else {
				$html .= '<option value="" selected="selected">' . esc_html__( 'None', 'amsteam-car-moto-stock' ) . '</option>';
			}

			if ( '' !== $state ) {
				$state_id = 0;
				if ( is_numeric( $state ) ) {
					$state_id = absint( $state );
				} else {
					$state_term = get_term_by( 'slug', $state, 'amsteam_car_state' );
					if ( $state_term && ! is_wp_error( $state_term ) ) {
						$state_id = (int) $state_term->term_id;
					}
				}

				if ( $state_id > 0 ) {
					$terms = get_terms(
						array(
							'taxonomy'   => 'amsteam_car_city',
							'orderby'    => 'name',
							'order'      => 'ASC',
							'hide_empty' => false,
						)
					);

					if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
						foreach ( $terms as $term ) {
							$term_state = absint( get_term_meta( $term->term_id, 'amsteam_car_city_state', true ) );
							if ( $term_state !== $state_id ) {
								continue;
							}
							$val   = ( '0' === $is_slug ) ? $term->term_id : $term->slug;
							$html .= '<option value="' . esc_attr( $val ) . '">' . esc_html( $term->name ) . '</option>';
						}
					}
				}
			}

			wp_send_json_success( array( 'html' => $html ) );
		}

		/**
		 * Get neighborhoods by city ID or slug via AJAX.
		 *
		 * @since 1.0.0
		 */
		public function get_neighborhoods_by_city_ajax() {
			check_ajax_referer( 'amsteam_location_nonce', 'nonce' );

			$city    = isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '';
			$type    = isset( $_POST['type'] ) ? absint( wp_unslash( $_POST['type'] ) ) : 0;
			$is_slug = isset( $_POST['is_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['is_slug'] ) ) : '1';

			$html = '';
			if ( 1 === $type ) {
				$html .= '<option value="" selected="selected">' . esc_html__( 'All Neighborhood', 'amsteam-car-moto-stock' ) . '</option>';
			} else {
				$html .= '<option value="" selected="selected">' . esc_html__( 'None', 'amsteam-car-moto-stock' ) . '</option>';
			}

			if ( '' !== $city ) {
				$city_id = 0;
				if ( is_numeric( $city ) ) {
					$city_id = absint( $city );
				} else {
					$city_term = get_term_by( 'slug', $city, 'amsteam_car_city' );
					if ( $city_term && ! is_wp_error( $city_term ) ) {
						$city_id = (int) $city_term->term_id;
					}
				}

				if ( $city_id > 0 ) {
					$terms = get_terms(
						array(
							'taxonomy'   => 'amsteam_car_neighborhood',
							'orderby'    => 'name',
							'order'      => 'ASC',
							'hide_empty' => false,
						)
					);

					if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
						foreach ( $terms as $term ) {
							$term_city = absint( get_term_meta( $term->term_id, 'amsteam_car_neighborhood_city', true ) );
							if ( $term_city !== $city_id ) {
								continue;
							}
							$val   = ( '0' === $is_slug ) ? $term->term_id : $term->slug;
							$html .= '<option value="' . esc_attr( $val ) . '">' . esc_html( $term->name ) . '</option>';
						}
					}
				}
			}

			wp_send_json_success( array( 'html' => $html ) );
		}

		/**
		 * Proxy Nominatim OpenStreetMap geocoding requests with proper User-Agent.
		 *
		 * @since 1.0.0
		 */
		public function geocode_osm_ajax() {
			check_ajax_referer( 'amsteam_location_nonce', 'nonce' );

			if ( 'osm' !== Amsteam_Map::get_instance()->get_provider() ) {
				wp_send_json_error();
			}

			$mode = isset( $_POST['mode'] ) ? sanitize_key( wp_unslash( $_POST['mode'] ) ) : 'search';

			$lang = str_replace( '_', '-', get_locale() );

			if ( 'reverse' === $mode ) {
				$lat = isset( $_POST['lat'] ) ? (float) sanitize_text_field( wp_unslash( $_POST['lat'] ) ) : 0.0;
				$lng = isset( $_POST['lng'] ) ? (float) sanitize_text_field( wp_unslash( $_POST['lng'] ) ) : 0.0;

				$url = add_query_arg(
					array(
						'format'          => 'jsonv2',
						'lat'             => $lat,
						'lon'             => $lng,
						'addressdetails'  => 1,
						'accept-language' => $lang,
					),
					'https://nominatim.openstreetmap.org/reverse'
				);
			} else {
				$query = isset( $_POST['query'] ) ? sanitize_text_field( wp_unslash( $_POST['query'] ) ) : '';
				if ( '' === $query ) {
					wp_send_json_error();
				}

				$url = add_query_arg(
					array(
						'format'          => 'jsonv2',
						'q'               => $query,
						'addressdetails'  => 1,
						'limit'           => 1,
						'accept-language' => $lang,
					),
					'https://nominatim.openstreetmap.org/search'
				);
			}

			$response = wp_remote_get(
				$url,
				array(
					'timeout' => 10,
					'headers' => array(
						'User-Agent' => 'AMSteamCarMotoStock/' . AMSTEAM_PLUGIN_VER . ' (' . home_url( '/' ) . ')',
					),
				)
			);

			if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
				wp_send_json_error();
			}

			$body = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( empty( $body ) ) {
				wp_send_json_error();
			}

			wp_send_json_success( $body );
		}

		/**
		 * Quickly add a new vehicle feature term via AJAX from the Car metabox.
		 *
		 * @since 1.0.0
		 */
		public function add_car_feature_ajax() {
			check_ajax_referer( 'amsteam_car_meta', 'nonce' );

			if ( ! current_user_can( 'manage_categories' ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'You do not have permission to add features.', 'amsteam-car-moto-stock' ) ) );
			}

			$name   = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
			$parent = isset( $_POST['parent'] ) ? absint( wp_unslash( $_POST['parent'] ) ) : 0;

			if ( '' === $name ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please enter a feature name.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( $parent > 0 ) {
				$parent_term = get_term( $parent, 'amsteam_car_features' );
				if ( ! $parent_term || is_wp_error( $parent_term ) ) {
					$parent = 0;
				}
			}

			$existing = term_exists( $name, 'amsteam_car_features', $parent );
			if ( $existing ) {
				$term_id = is_array( $existing ) ? absint( $existing['term_id'] ) : absint( $existing );
				$term    = get_term( $term_id, 'amsteam_car_features' );
			} else {
				$inserted = wp_insert_term(
					$name,
					'amsteam_car_features',
					array(
						'parent' => $parent,
					)
				);

				if ( is_wp_error( $inserted ) ) {
					wp_send_json_error( array( 'message' => $inserted->get_error_message() ) );
				}

				$term_id = absint( $inserted['term_id'] );
				$term    = get_term( $term_id, 'amsteam_car_features' );
			}

			if ( ! $term || is_wp_error( $term ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Unable to load created feature.', 'amsteam-car-moto-stock' ) ) );
			}

			wp_send_json_success(
				array(
					'term_id' => (int) $term->term_id,
					'name'    => $term->name,
					'parent'  => (int) $term->parent,
				)
			);
		}
	}
}
