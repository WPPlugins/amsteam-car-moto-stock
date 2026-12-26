<?php
/**
 * Country helper functions.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amsteam_get_countries' ) ) {
	/**
	 * Get full list of countries (ISO 3166-1 alpha-2).
	 *
	 * @since  1.0.0
	 * @return array
	 */
	function amsteam_get_countries() {
		static $countries = null;

		if ( null === $countries ) {
			$file = AMSTEAM_PLUGIN_DIR . 'includes/data/countries.php';

			if ( file_exists( $file ) ) {
				$countries = include $file;
			}

			if ( ! is_array( $countries ) ) {
				$countries = array();
			}
		}

		return apply_filters( 'amsteam_countries', $countries );
	}
}

if ( ! function_exists( 'amsteam_get_selected_countries' ) ) {
	/**
	 * Get countries added in car_country taxonomy or plugin settings (or all if none added).
	 *
	 * @since  1.0.0
	 * @return array
	 */
	function amsteam_get_selected_countries() {
		$countries = amsteam_get_countries();

		// 1. Check countries added as terms in 'amsteam_car_country' taxonomy.
		if ( taxonomy_exists( 'amsteam_car_country' ) ) {
			$country_terms = get_terms(
				array(
					'taxonomy'   => 'amsteam_car_country',
					'hide_empty' => false,
					'orderby'    => 'name',
					'order'      => 'ASC',
				)
			);

			if ( ! is_wp_error( $country_terms ) && ! empty( $country_terms ) ) {
				$results = array();
				foreach ( $country_terms as $term ) {
					$code             = strtoupper( $term->slug );
					$results[ $code ] = isset( $countries[ $code ] ) ? $countries[ $code ] : $term->name;
				}
				return $results;
			}
		}

		// 2. Fallback to legacy option 'amsteam_country_list'.
		$countries_selected = get_option( 'amsteam_country_list' );

		if ( ! empty( $countries_selected ) && is_array( $countries_selected ) ) {
			$results = array();
			foreach ( $countries_selected as $country_code ) {
				$code = strtoupper( $country_code );
				if ( isset( $countries[ $code ] ) ) {
					$results[ $code ] = $countries[ $code ];
				}
			}
			if ( ! empty( $results ) ) {
				return $results;
			}
		}

		return $countries;
	}
}

if ( ! function_exists( 'amsteam_get_country_by_code' ) ) {
	/**
	 * Get country name by ISO code.
	 *
	 * @since  1.0.0
	 * @param  string $code Country ISO code (e.g., 'RU').
	 * @return string|null
	 */
	function amsteam_get_country_by_code( $code ) {
		$countries = amsteam_get_countries();
		$code      = strtoupper( trim( (string) $code ) );

		return isset( $countries[ $code ] ) ? $countries[ $code ] : null;
	}
}

if ( ! function_exists( 'amsteam_get_country_code_by_name' ) ) {
	/**
	 * Get country ISO code by country name.
	 *
	 * @since  1.0.0
	 * @param  string $name Country name.
	 * @return string|false
	 */
	function amsteam_get_country_code_by_name( $name ) {
		$countries = amsteam_get_countries();

		return array_search( $name, $countries, true );
	}
}

if ( ! function_exists( 'amsteam_get_or_create_location_term' ) ) {
	/**
	 * Find existing location term matching parent meta or create a new one.
	 *
	 * @since 1.0.0
	 * @param string $term_name   Term name.
	 * @param string $taxonomy    Taxonomy slug (`car_state`, `car_city`, `car_neighborhood`).
	 * @param array  $parent_meta Associative array of meta_key => meta_value to match and save.
	 * @return int Term ID or 0 on failure.
	 */
	function amsteam_get_or_create_location_term( $term_name, $taxonomy, $parent_meta = array() ) {
		$term_name = sanitize_text_field( $term_name );
		if ( '' === $term_name || ! taxonomy_exists( $taxonomy ) ) {
			return 0;
		}

		$term_id    = 0;
		$candidates = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'name'       => $term_name,
				'hide_empty' => false,
			)
		);

		if ( ! is_wp_error( $candidates ) && ! empty( $candidates ) ) {
			// 1. Try to find an exact match by name and parent meta.
			foreach ( $candidates as $candidate ) {
				$matched = true;
				foreach ( $parent_meta as $meta_key => $meta_value ) {
					if ( '' === (string) $meta_value ) {
						continue;
					}
					$saved_val = get_term_meta( $candidate->term_id, $meta_key, true );
					if ( (string) $saved_val !== (string) $meta_value ) {
						$matched = false;
						break;
					}
				}
				if ( $matched ) {
					$term_id = (int) $candidate->term_id;
					break;
				}
			}

			// 2. Fallback: match a term with the same name that has no conflicting parent meta yet.
			if ( 0 === $term_id ) {
				foreach ( $candidates as $candidate ) {
					$has_conflict = false;
					foreach ( $parent_meta as $meta_key => $meta_value ) {
						$saved_val = get_term_meta( $candidate->term_id, $meta_key, true );
						if ( '' !== (string) $saved_val && (string) $saved_val !== (string) $meta_value ) {
							$has_conflict = true;
							break;
						}
					}
					if ( ! $has_conflict ) {
						$term_id = (int) $candidate->term_id;
						break;
					}
				}
			}
		}

		// Create a new term if no suitable match was found.
		if ( 0 === $term_id ) {
			$slug   = sanitize_title( $term_name );
			$suffix = 1;
			while ( term_exists( $slug, $taxonomy ) ) {
				++$suffix;
				$slug = sanitize_title( $term_name ) . '-' . $suffix;
			}

			$inserted = wp_insert_term(
				$term_name,
				$taxonomy,
				array(
					'slug' => $slug,
				)
			);

			if ( is_wp_error( $inserted ) ) {
				return 0;
			}

			$term_id = (int) $inserted['term_id'];
		}

		// Ensure parent hierarchy term_meta is saved/updated.
		foreach ( $parent_meta as $meta_key => $meta_value ) {
			if ( '' !== (string) $meta_value ) {
				update_term_meta( $term_id, $meta_key, $meta_value );
			}
		}

		return $term_id;
	}
}

if ( ! function_exists( 'amsteam_save_car_location_from_map' ) ) {
	/**
	 * Create/assign location taxonomy terms and link their hierarchy from Maps API data.
	 *
	 * Expected $location keys:
	 * - country_code (string, e.g. 'US')
	 * - country      (string, fallback country name if code is omitted)
	 * - state        (string, province / state name)
	 * - city         (string, city / town name)
	 * - neighborhood (string, district / neighborhood name)
	 *
	 * @since 1.0.0
	 * @param int   $car_id   Car post ID.
	 * @param array $location Parsed address components from Maps API.
	 */
	function amsteam_save_car_location_from_map( $car_id, $location ) {
		$car_id = absint( $car_id );
		if ( 0 === $car_id || ! is_array( $location ) ) {
			return;
		}

		$country_code = isset( $location['country_code'] ) ? strtoupper( sanitize_text_field( $location['country_code'] ) ) : '';
		if ( '' === $country_code && ! empty( $location['country'] ) ) {
			$resolved_code = amsteam_get_country_code_by_name( sanitize_text_field( $location['country'] ) );
			if ( $resolved_code ) {
				$country_code = strtoupper( $resolved_code );
			}
		}

		if ( '' !== $country_code ) {
			update_post_meta( $car_id, AMSTEAM_METABOX_PREFIX . 'car_country', $country_code );
		}

		$state_id = 0;
		if ( ! empty( $location['state'] ) ) {
			$state_meta = array();
			if ( '' !== $country_code ) {
				$state_meta['amsteam_car_state_country'] = $country_code;
			}
			$state_id = amsteam_get_or_create_location_term( $location['state'], 'amsteam_car_state', $state_meta );
			if ( $state_id > 0 ) {
				wp_set_object_terms( $car_id, array( $state_id ), 'amsteam_car_state', false );
			}
		}

		$city_id = 0;
		if ( ! empty( $location['city'] ) ) {
			$city_meta = array();
			if ( '' !== $country_code ) {
				$city_meta['amsteam_car_city_country'] = $country_code;
			}
			if ( $state_id > 0 ) {
				$city_meta['amsteam_car_city_state'] = $state_id;
			}
			$city_id = amsteam_get_or_create_location_term( $location['city'], 'amsteam_car_city', $city_meta );
			if ( $city_id > 0 ) {
				wp_set_object_terms( $car_id, array( $city_id ), 'amsteam_car_city', false );
			}
		}

		if ( ! empty( $location['neighborhood'] ) ) {
			$neighborhood_meta = array();
			if ( '' !== $country_code ) {
				$neighborhood_meta['amsteam_car_neighborhood_country'] = $country_code;
			}
			if ( $state_id > 0 ) {
				$neighborhood_meta['amsteam_car_neighborhood_state'] = $state_id;
			}
			if ( $city_id > 0 ) {
				$neighborhood_meta['amsteam_car_neighborhood_city'] = $city_id;
			}
			$neighborhood_id = amsteam_get_or_create_location_term( $location['neighborhood'], 'amsteam_car_neighborhood', $neighborhood_meta );
			if ( $neighborhood_id > 0 ) {
				wp_set_object_terms( $car_id, array( $neighborhood_id ), 'amsteam_car_neighborhood', false );
			}
		}
	}
}
