<?php
/**
 * Vehicle search engine, query builder, and AJAX live filtering.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Search' ) ) {

	/**
	 * Class Amsteam_Search.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Search {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Search|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Search
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register front-end search and AJAX hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
			add_action( 'pre_get_posts', array( $this, 'filter_main_archive_query' ), 20 );
			add_action( 'wp_ajax_amsteam_ajax_search', array( $this, 'ajax_search' ) );
			add_action( 'wp_ajax_nopriv_amsteam_ajax_search', array( $this, 'ajax_search' ) );
		}

		/**
		 * Get list of public search query variable names.
		 *
		 * @since  1.0.0
		 * @return string[]
		 */
		public static function get_public_query_var_keys() {
			$keys = array(
				'keyword',
				'car_type',
				'car_make',
				'car_body',
				'car_status',
				'car_label',
				'car_country',
				'car_state',
				'car_city',
				'car_neighborhood',
				'car_features',
				'min_price',
				'max_price',
				'min_year',
				'max_year',
				'min_mileage',
				'max_mileage',
				'transmission',
				'fuel',
				'drive_type',
				'condition',
				'radius',
				'lat',
				'lng',
				'sortby',
			);

			$custom_defs = amsteam_get_option( 'additional_fields', array() );
			if ( is_array( $custom_defs ) ) {
				foreach ( $custom_defs as $field ) {
					if ( ! empty( $field['id'] ) && ! empty( $field['is_search'] ) && '1' === (string) $field['is_search'] ) {
						$keys[] = 'cf_' . sanitize_key( (string) $field['id'] );
					}
				}
			}

			return $keys;
		}

		/**
		 * Register public search parameters as WordPress query vars.
		 *
		 * @since  1.0.0
		 * @param  string[] $vars Registered query variables.
		 * @return string[]
		 */
		public function register_query_vars( $vars ) {
			foreach ( self::get_public_query_var_keys() as $key ) {
				if ( ! in_array( $key, $vars, true ) ) {
					$vars[] = $key;
				}
			}

			return $vars;
		}

		/**
		 * Read and sanitize active search filters from registered WordPress query vars.
		 *
		 * @since  1.0.0
		 * @return array<string, mixed>
		 */
		public static function get_current_request_params() {
			$raw_values = array();

			foreach ( self::get_public_query_var_keys() as $key ) {
				$value = get_query_var( $key, null );
				if ( null !== $value && '' !== $value ) {
					$raw_values[ $key ] = $value;
				}
			}

			return self::parse_request_params( $raw_values );
		}

		/**
		 * Extract and sanitize search filter values from a source array (e.g. $_GET or $_POST).
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed> $source Raw unslashed input array.
		 * @return array<string, mixed>
		 */
		public static function parse_request_params( $source ) {
			if ( ! is_array( $source ) ) {
				return array();
			}

			$params = array();

			$text_keys = array(
				'keyword',
				'transmission',
				'fuel',
				'drive_type',
				'condition',
				'sortby',
			);
			foreach ( $text_keys as $key ) {
				if ( isset( $source[ $key ] ) && '' !== trim( (string) $source[ $key ] ) ) {
					$params[ $key ] = sanitize_text_field( (string) $source[ $key ] );
				}
			}

			$tax_keys = array(
				'car_type',
				'car_make',
				'car_body',
				'car_status',
				'car_label',
				'car_country',
				'car_state',
				'car_city',
				'car_neighborhood',
			);
			foreach ( $tax_keys as $tax ) {
				if ( isset( $source[ $tax ] ) && '' !== trim( (string) $source[ $tax ] ) ) {
					$params[ $tax ] = sanitize_title( (string) $source[ $tax ] );
				}
			}

			if ( ! empty( $source['car_features'] ) && is_array( $source['car_features'] ) ) {
				$features = array_values( array_filter( array_map( 'absint', $source['car_features'] ) ) );
				if ( ! empty( $features ) ) {
					$params['car_features'] = $features;
				}
			}

			$numeric_keys = array(
				'min_price',
				'max_price',
				'min_year',
				'max_year',
				'min_mileage',
				'max_mileage',
				'radius',
				'lat',
				'lng',
			);
			foreach ( $numeric_keys as $num_key ) {
				if ( isset( $source[ $num_key ] ) && '' !== trim( (string) $source[ $num_key ] ) && is_numeric( $source[ $num_key ] ) ) {
					$params[ $num_key ] = (float) $source[ $num_key ];
				}
			}

			// Custom fields marked with is_search = 1.
			$custom_defs = amsteam_get_option( 'additional_fields', array() );
			if ( is_array( $custom_defs ) && ! empty( $custom_defs ) ) {
				$custom_values = array();
				foreach ( $custom_defs as $field ) {
					if ( empty( $field['id'] ) || empty( $field['is_search'] ) || '1' !== (string) $field['is_search'] ) {
						continue;
					}
					$cf_id  = sanitize_key( (string) $field['id'] );
					$cf_key = 'cf_' . $cf_id;
					if ( ! isset( $source[ $cf_key ] ) ) {
						continue;
					}
					if ( is_array( $source[ $cf_key ] ) ) {
						$clean_arr = array_values( array_filter( array_map( 'sanitize_text_field', $source[ $cf_key ] ) ) );
						if ( ! empty( $clean_arr ) ) {
							$custom_values[ $cf_id ] = $clean_arr;
						}
					} else {
						$clean_str = trim( sanitize_text_field( (string) $source[ $cf_key ] ) );
						if ( '' !== $clean_str ) {
							$custom_values[ $cf_id ] = $clean_str;
						}
					}
				}
				if ( ! empty( $custom_values ) ) {
					$params['custom_fields'] = $custom_values;
				}
			}

			return $params;
		}

		/**
		 * Apply sanitized search parameters to a WP_Query instance via $query->set().
		 *
		 * @since  1.0.0
		 * @param  WP_Query             $query  Query instance to modify.
		 * @param  array<string, mixed> $params Sanitized search parameters.
		 * @return void
		 */
		public static function apply_params_to_query( $query, $params ) {
			if ( ! ( $query instanceof WP_Query ) || empty( $params ) ) {
				return;
			}

			$prefix = AMSTEAM_METABOX_PREFIX;

			// 1. Taxonomy filters.
			$tax_query = array( 'relation' => 'AND' );
			$tax_list  = array(
				'car_type',
				'car_make',
				'car_body',
				'car_status',
				'car_label',
				'car_country',
				'car_state',
				'car_city',
				'car_neighborhood',
			);

			foreach ( $tax_list as $tax ) {
				if ( ! empty( $params[ $tax ] ) ) {
					$tax_query[] = array(
						'taxonomy'         => 'amsteam_' . $tax,
						'field'            => 'slug',
						'terms'            => (string) $params[ $tax ],
						'include_children' => true,
					);
				}
			}

			if ( ! empty( $params['car_features'] ) && is_array( $params['car_features'] ) ) {
				foreach ( $params['car_features'] as $feature_id ) {
					$tax_query[] = array(
						'taxonomy' => 'amsteam_car_features',
						'field'    => 'term_id',
						'terms'    => absint( $feature_id ),
					);
				}
			}

			if ( count( $tax_query ) > 1 ) {
				$existing_tax = $query->get( 'tax_query' );
				if ( is_array( $existing_tax ) && ! empty( $existing_tax ) ) {
					$tax_query = array_merge( array( 'relation' => 'AND' ), $existing_tax, array_slice( $tax_query, 1 ) );
				}
				$query->set( 'tax_query', $tax_query );
			}

			// 2. Keyword search criteria.
			$keyword          = isset( $params['keyword'] ) ? trim( (string) $params['keyword'] ) : '';
			$keyword_criteria = (string) amsteam_get_option( 'search_keyword_criteria', 'title_vin_id' );

			if ( '' !== $keyword && 'title_content' === $keyword_criteria ) {
				$query->set( 's', $keyword );
			}

			// 3. Meta, range, keyword (title_vin_id / title_only), and radius filtering via cached IDs.
			if ( self::has_meta_or_radius_filters( $params, $keyword, $keyword_criteria ) ) {
				$matched_ids = self::filter_car_ids_by_meta( $params, $keyword, $keyword_criteria );
				if ( empty( $matched_ids ) ) {
					$query->set( 'post__in', array( 0 ) );
				} else {
					$query->set( 'post__in', $matched_ids );
				}
			}

			// 4. Sorting.
			$sort_by = ! empty( $params['sortby'] ) ? sanitize_key( (string) $params['sortby'] ) : '';
			if ( '' !== $sort_by ) {
				switch ( $sort_by ) {
					case 'date_asc':
						$query->set( 'orderby', 'date' );
						$query->set( 'order', 'ASC' );
						break;

					case 'price_asc':
						$query->set( 'meta_key', $prefix . 'car_price_calculated' );
						$query->set( 'orderby', 'meta_value_num' );
						$query->set( 'order', 'ASC' );
						break;

					case 'price_desc':
						$query->set( 'meta_key', $prefix . 'car_price_calculated' );
						$query->set( 'orderby', 'meta_value_num' );
						$query->set( 'order', 'DESC' );
						break;

					case 'mileage_asc':
						$query->set( 'meta_key', $prefix . 'car_mileage' );
						$query->set( 'orderby', 'meta_value_num' );
						$query->set( 'order', 'ASC' );
						break;

					case 'year_desc':
						$query->set( 'meta_key', $prefix . 'car_year' );
						$query->set( 'orderby', 'meta_value_num' );
						$query->set( 'order', 'DESC' );
						break;

					default:
						$query->set( 'orderby', 'date' );
						$query->set( 'order', 'DESC' );
						break;
				}
			}
		}

		/**
		 * Check whether any meta, range, radius, or custom keyword filter is active.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed> $params           Sanitized parameters.
		 * @param  string               $keyword          Keyword string.
		 * @param  string               $keyword_criteria Keyword search mode.
		 * @return bool
		 */
		private static function has_meta_or_radius_filters( $params, $keyword, $keyword_criteria ) {
			if ( '' !== $keyword && 'title_content' !== $keyword_criteria ) {
				return true;
			}

			$bound_min_price = (float) amsteam_get_option( 'search_min_price', 0 );
			$bound_max_price = (float) amsteam_get_option( 'search_max_price', 150000 );

			if ( isset( $params['min_price'] ) && (float) $params['min_price'] > $bound_min_price ) {
				return true;
			}
			if ( isset( $params['max_price'] ) && (float) $params['max_price'] < $bound_max_price ) {
				return true;
			}

			$bound_min_mile = (float) amsteam_get_option( 'search_min_mileage', 0 );
			$bound_max_mile = (float) amsteam_get_option( 'search_max_mileage', 300000 );

			if ( isset( $params['min_mileage'] ) && (float) $params['min_mileage'] > $bound_min_mile ) {
				return true;
			}
			if ( isset( $params['max_mileage'] ) && (float) $params['max_mileage'] < $bound_max_mile ) {
				return true;
			}

			$meta_param_keys = array(
				'min_year',
				'max_year',
				'transmission',
				'fuel',
				'drive_type',
				'condition',
				'custom_fields',
			);

			foreach ( $meta_param_keys as $key ) {
				if ( isset( $params[ $key ] ) && '' !== $params[ $key ] ) {
					return true;
				}
			}

			if ( ! empty( $params['radius'] ) && isset( $params['lat'], $params['lng'] ) ) {
				return true;
			}

			return false;
		}

		/**
		 * Filter published vehicle IDs in memory using cached post meta.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed> $params           Sanitized parameters.
		 * @param  string               $keyword          Keyword string.
		 * @param  string               $keyword_criteria Keyword search mode.
		 * @return int[]
		 */
		private static function filter_car_ids_by_meta( $params, $keyword, $keyword_criteria ) {
			$all_car_ids = array();
			$batch_page  = 1;

			do {
				$batch_ids = get_posts(
					array(
						'post_type'              => 'amsteam_car',
						'post_status'            => 'publish',
						'posts_per_page'         => 100,
						'paged'                  => $batch_page,
						'fields'                 => 'ids',
						'no_found_rows'          => true,
						'update_post_meta_cache' => true,
						'update_post_term_cache' => false,
					)
				);

				$batch_count = is_array( $batch_ids ) ? count( $batch_ids ) : 0;
				if ( $batch_count > 0 ) {
					$all_car_ids = array_merge( $all_car_ids, $batch_ids );
				}

				++$batch_page;
			} while ( 100 === $batch_count && $batch_page <= 50 );

			if ( empty( $all_car_ids ) ) {
				return array();
			}

			$prefix             = AMSTEAM_METABOX_PREFIX;
			$matched_ids        = array();
			$has_radius         = ! empty( $params['radius'] ) && isset( $params['lat'], $params['lng'] );
			$unit               = (string) amsteam_get_option( 'mileage_unit', 'km' );
			$bound_min_price    = (float) amsteam_get_option( 'search_min_price', 0 );
			$bound_max_price    = (float) amsteam_get_option( 'search_max_price', 150000 );
			$has_price_filter   = ( isset( $params['min_price'] ) && (float) $params['min_price'] > $bound_min_price )
				|| ( isset( $params['max_price'] ) && (float) $params['max_price'] < $bound_max_price );
			$bound_min_mile     = (float) amsteam_get_option( 'search_min_mileage', 0 );
			$bound_max_mile     = (float) amsteam_get_option( 'search_max_mileage', 300000 );
			$has_mileage_filter = ( isset( $params['min_mileage'] ) && (float) $params['min_mileage'] > $bound_min_mile )
				|| ( isset( $params['max_mileage'] ) && (float) $params['max_mileage'] < $bound_max_mile );

			foreach ( $all_car_ids as $raw_id ) {
				$car_id = absint( $raw_id );

				// 1. Keyword (title_only or title_vin_id).
				if ( '' !== $keyword && 'title_content' !== $keyword_criteria ) {
					$title       = (string) get_the_title( $car_id );
					$title_match = function_exists( 'mb_stripos' )
						? false !== mb_stripos( $title, $keyword )
						: false !== stripos( $title, $keyword );

					if ( 'title_only' === $keyword_criteria && ! $title_match ) {
						continue;
					}
					if ( 'title_vin_id' === $keyword_criteria && ! $title_match ) {
						$vin       = (string) get_post_meta( $car_id, $prefix . 'car_vin', true );
						$stock     = (string) get_post_meta( $car_id, $prefix . 'car_identity', true );
						$vin_match = function_exists( 'mb_stripos' )
							? false !== mb_stripos( $vin, $keyword )
							: false !== stripos( $vin, $keyword );
						$id_match  = function_exists( 'mb_stripos' )
							? false !== mb_stripos( $stock, $keyword )
							: false !== stripos( $stock, $keyword );

						if ( ! $vin_match && ! $id_match ) {
							continue;
						}
					}
				}

				// 2. Price range (only when user narrows default slider bounds).
				if ( $has_price_filter ) {
					$on_call = (int) get_post_meta( $car_id, $prefix . 'car_price_on_call', true );
					$price   = (string) get_post_meta( $car_id, $prefix . 'car_price_calculated', true );
					if ( 1 === $on_call || '' === $price || ! is_numeric( $price ) ) {
						continue;
					}
					$price_val = (float) $price;
					if ( isset( $params['min_price'] ) && $price_val < (float) $params['min_price'] ) {
						continue;
					}
					if ( isset( $params['max_price'] ) && $price_val > (float) $params['max_price'] ) {
						continue;
					}
				}

				// 4. Mileage range (only when user narrows default slider bounds).
				if ( $has_mileage_filter ) {
					$mileage = (string) get_post_meta( $car_id, $prefix . 'car_mileage', true );
					if ( '' === $mileage || ! is_numeric( $mileage ) ) {
						continue;
					}
					$mileage_val = (float) $mileage;
					if ( isset( $params['min_mileage'] ) && $mileage_val < (float) $params['min_mileage'] ) {
						continue;
					}
					if ( isset( $params['max_mileage'] ) && $mileage_val > (float) $params['max_mileage'] ) {
						continue;
					}
				}

				// 4. Mileage range.
				if ( isset( $params['min_mileage'] ) || isset( $params['max_mileage'] ) ) {
					$mileage = (string) get_post_meta( $car_id, $prefix . 'car_mileage', true );
					if ( '' === $mileage || ! is_numeric( $mileage ) ) {
						continue;
					}
					$mileage_val = (float) $mileage;
					if ( isset( $params['min_mileage'] ) && $mileage_val < (float) $params['min_mileage'] ) {
						continue;
					}
					if ( isset( $params['max_mileage'] ) && $mileage_val > (float) $params['max_mileage'] ) {
						continue;
					}
				}

				// 5. Select specifications.
				$select_map = array(
					'transmission' => 'car_transmission',
					'fuel'         => 'car_fuel',
					'drive_type'   => 'car_drive_type',
					'condition'    => 'car_condition',
				);
				$select_ok  = true;
				foreach ( $select_map as $param_key => $meta_suffix ) {
					if ( ! empty( $params[ $param_key ] ) ) {
						$saved = (string) get_post_meta( $car_id, $prefix . $meta_suffix, true );
						if ( $saved !== (string) $params[ $param_key ] ) {
							$select_ok = false;
							break;
						}
					}
				}
				if ( ! $select_ok ) {
					continue;
				}

				// 6. Custom fields (is_search = 1).
				if ( ! empty( $params['custom_fields'] ) && is_array( $params['custom_fields'] ) ) {
					$cf_ok = true;
					foreach ( $params['custom_fields'] as $cf_id => $cf_filter ) {
						$raw_saved = get_post_meta( $car_id, $prefix . $cf_id, true );
						if ( is_array( $cf_filter ) ) {
							$saved_arr = is_array( $raw_saved ) ? $raw_saved : array( (string) $raw_saved );
							if ( empty( array_intersect( $cf_filter, $saved_arr ) ) ) {
								$cf_ok = false;
								break;
							}
						} else {
							$cf_match = function_exists( 'mb_stripos' )
								? false !== mb_stripos( (string) $raw_saved, (string) $cf_filter )
								: false !== stripos( (string) $raw_saved, (string) $cf_filter );
							if ( ! $cf_match ) {
								$cf_ok = false;
								break;
							}
						}
					}
					if ( ! $cf_ok ) {
						continue;
					}
				}

				// 7. Radius proximity check.
				if ( $has_radius ) {
					$raw_loc = (string) get_post_meta( $car_id, $prefix . 'car_map_location', true );
					if ( '' === $raw_loc || false === strpos( $raw_loc, ',' ) ) {
						continue;
					}
					list( $c_lat, $c_lng ) = explode( ',', $raw_loc, 2 );
					if ( ! is_numeric( trim( $c_lat ) ) || ! is_numeric( trim( $c_lng ) ) ) {
						continue;
					}
					$dist = self::calculate_distance( (float) $params['lat'], (float) $params['lng'], (float) trim( $c_lat ), (float) trim( $c_lng ), $unit );
					if ( $dist > (float) $params['radius'] ) {
						continue;
					}
				}

				$matched_ids[] = $car_id;
			}

			return $matched_ids;
		}

		/**
		 * Calculate great-circle distance between two coordinate pairs.
		 *
		 * @since  1.0.0
		 * @param  float  $lat1 Origin latitude.
		 * @param  float  $lng1 Origin longitude.
		 * @param  float  $lat2 Target latitude.
		 * @param  float  $lng2 Target longitude.
		 * @param  string $unit Distance unit ('mi' or 'km').
		 * @return float
		 */
		private static function calculate_distance( $lat1, $lng1, $lat2, $lng2, $unit = 'km' ) {
			$earth_radius = 'mi' === $unit ? 3958.8 : 6371.0;
			$d_lat        = deg2rad( $lat2 - $lat1 );
			$d_lng        = deg2rad( $lng2 - $lng1 );
			$a            = sin( $d_lat / 2 ) * sin( $d_lat / 2 ) + cos( deg2rad( $lat1 ) ) * cos( deg2rad( $lat2 ) ) * sin( $d_lng / 2 ) * sin( $d_lng / 2 );
			$c            = 2 * atan2( sqrt( $a ), sqrt( 1 - $a ) );

			return $earth_radius * $c;
		}

		/**
		 * Apply GET search filters to the main vehicle archive query.
		 *
		 * @since  1.0.0
		 * @param  WP_Query $query Main query instance.
		 * @return void
		 */
		public function filter_main_archive_query( $query ) {
			if ( is_admin() || ! $query->is_main_query() ) {
				return;
			}

			$car_taxonomies = array(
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
			);

			if ( ! $query->is_post_type_archive( 'amsteam_car' ) && ! $query->is_tax( $car_taxonomies ) ) {
				return;
			}

			$params = self::get_current_request_params();
			if ( ! empty( $params ) ) {
				self::apply_params_to_query( $query, $params );
			}
		}

		/**
		 * Handle AJAX live search filtering and return rendered loop HTML.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_search() {
			check_ajax_referer( 'amsteam_public_nonce', 'nonce' );

			$raw_post = array();
			foreach ( self::get_public_query_var_keys() as $key ) {
				if ( isset( $_POST[ $key ] ) ) {
					$raw_post[ $key ] = is_array( $_POST[ $key ] )
						? map_deep( wp_unslash( $_POST[ $key ] ), 'sanitize_text_field' )
						: sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
				}
			}

			$params   = self::parse_request_params( $raw_post );
			$paged    = isset( $_POST['paged'] ) ? max( 1, absint( wp_unslash( $_POST['paged'] ) ) ) : 1;
			$per_page = absint( amsteam_get_option( 'vehicles_per_page', 12 ) );

			$hook_callback = static function ( $q ) use ( $params, &$hook_callback ) {
				if ( 'amsteam_car' === $q->get( 'post_type' ) ) {
					remove_action( 'pre_get_posts', $hook_callback, 20 );
					self::apply_params_to_query( $q, $params );
				}
			};

			add_action( 'pre_get_posts', $hook_callback, 20 );
			$search_query = new WP_Query(
				array(
					'post_type'      => 'amsteam_car',
					'post_status'    => 'publish',
					'posts_per_page' => $per_page > 0 ? $per_page : 12,
					'paged'          => $paged,
				)
			);
			remove_action( 'pre_get_posts', $hook_callback, 20 );

			ob_start();
			if ( $search_query->have_posts() ) {
				while ( $search_query->have_posts() ) {
					$search_query->the_post();
					amsteam_get_template( 'content-car.php' );
				}
				wp_reset_postdata();
			} else {
				echo '<div class="amsteam-no-results"><p>' . esc_html__( 'No vehicles found matching your criteria.', 'amsteam-car-moto-stock' ) . '</p></div>';
			}
			$items_html = (string) ob_get_clean();

			$pagination_html = amsteam_get_template_html(
				'global/pagination.php',
				array( 'max_num_pages' => $search_query->max_num_pages )
			);

			$found       = absint( $search_query->found_posts );
			$active_args = class_exists( 'Amsteam_Save_Search' )
				? Amsteam_Save_Search::normalize_filter_params( $params )
				: $params;
			if ( ! empty( $active_args ) ) {
				$count = sprintf(
					/* translators: %s: number of vehicles found */
					esc_html( _n( '%s vehicle found', '%s vehicles found', $found, 'amsteam-car-moto-stock' ) ),
					'<strong>' . esc_html( number_format_i18n( $found ) ) . '</strong>'
				);
			} else {
				$count = '<strong>' . esc_html__( 'All Vehicles', 'amsteam-car-moto-stock' ) . '</strong>';
			}

			wp_send_json_success(
				array(
					'items_html'      => $items_html,
					'pagination_html' => $pagination_html,
					'count_html'      => $count,
					'found_posts'     => $found,
				)
			);
		}
	}
}
