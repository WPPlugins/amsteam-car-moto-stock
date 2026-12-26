<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Public' ) ) {

	/**
	 * Class Amsteam_Public.
	 *
	 * Handles front-end assets (styles, scripts, localized variables),
	 * archive query sorting/pagination, and admin area restriction for customers.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Public {

		/**
		 * Vehicle taxonomies list.
		 *
		 * @since  1.0.0
		 * @return array
		 */
		private function get_car_taxonomies() {
			return array(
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
		}

		/**
		 * Check whether the current front-end page displays an interactive map.
		 *
		 * @since  1.0.0
		 * @return bool
		 */
		private function is_map_page() {
			if ( ! Amsteam_Map::get_instance()->is_enabled() ) {
				return false;
			}

			if ( is_singular( 'amsteam_car' ) && 1 === absint( amsteam_get_option( 'enable_vehicle_location', 1 ) ) ) {
				return true;
			}

			if ( is_tax( 'amsteam_dealer' ) && 1 === absint( amsteam_get_option( 'enable_dealer_map', 1 ) ) ) {
				return true;
			}

			return (bool) apply_filters( 'amsteam_is_map_page', false );
		}

		/**
		 * Check whether at least one plugin widget is active in any sidebar.
		 *
		 * @since  1.0.0
		 * @return bool
		 */
		private function has_active_plugin_widget() {
			if ( is_customize_preview() ) {
				return true;
			}

			$widget_ids = array(
				'amsteam_widget_search',
				'amsteam_widget_account',
				'amsteam_widget_cars',
				'amsteam_widget_taxonomies',
				'amsteam_widget_loan_calculator',
				'amsteam_widget_managers',
			);

			foreach ( $widget_ids as $id_base ) {
				if ( false !== is_active_widget( false, false, $id_base, true ) ) {
					return true;
				}
			}

			return false;
		}

		/**
		 * Register and enqueue stylesheets for the public-facing side of the site.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function enqueue_styles() {
			$min_suffix             = 1 === absint( amsteam_get_option( 'enable_min_css', 0 ) ) ? '.min' : '';
			$enable_filter_location = absint( amsteam_get_option( 'enable_filter_location', 1 ) );

			// Select2 (local package).
			if ( 1 === $enable_filter_location ) {
				wp_register_style(
					'select2',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/select2/css/select2.min.css',
					array(),
					'4.1.0',
					'all'
				);
			}

			// Swiper 14.5.0 (local package, registered on demand for galleries/carousels).
			if ( file_exists( AMSTEAM_PLUGIN_DIR . 'public/assets/packages/swiper/swiper-bundle.min.css' ) ) {
				wp_register_style(
					'swiper',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/swiper/swiper-bundle.min.css',
					array(),
					'14.5.0',
					'all'
				);
			}

			// GLightbox 3.3.1 (local package, registered on demand for photo/video lightbox).
			if ( file_exists( AMSTEAM_PLUGIN_DIR . 'public/assets/packages/glightbox/glightbox.min.css' ) ) {
				wp_register_style(
					'glightbox',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/glightbox/glightbox.min.css',
					array(),
					'3.3.1',
					'all'
				);
			}

			// Search form front-end stylesheet.
			$search_css_rel = 'public/assets/css/search-form' . $min_suffix . '.css';
			if ( file_exists( AMSTEAM_PLUGIN_DIR . $search_css_rel ) ) {
				wp_register_style(
					AMSTEAM_PLUGIN_PREFIX . 'search-form-css',
					AMSTEAM_PLUGIN_URL . $search_css_rel,
					array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
					AMSTEAM_PLUGIN_VER,
					'all'
				);
			}

			// Save Search modal stylesheet.
			$save_search_css_rel = 'public/assets/css/save-search' . $min_suffix . '.css';
			if ( file_exists( AMSTEAM_PLUGIN_DIR . $save_search_css_rel ) ) {
				wp_register_style(
					AMSTEAM_PLUGIN_PREFIX . 'save-search-css',
					AMSTEAM_PLUGIN_URL . $save_search_css_rel,
					array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
					AMSTEAM_PLUGIN_VER,
					'all'
				);
			}

			// Leaflet (OSM) CSS when map is needed on current page.
			if ( $this->is_map_page() && 'osm' === Amsteam_Map::get_instance()->get_provider() ) {
				wp_enqueue_style(
					'leaflet',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/leaflet/css/leaflet.css',
					array(),
					'1.9.4',
					'all'
				);
			}

			// Main plugin front-end stylesheet.
			$public_css_rel = 'public/assets/css/public' . $min_suffix . '.css';
			if ( file_exists( AMSTEAM_PLUGIN_DIR . $public_css_rel ) ) {
				wp_enqueue_style(
					AMSTEAM_PLUGIN_PREFIX . 'public-css',
					AMSTEAM_PLUGIN_URL . $public_css_rel,
					array(),
					AMSTEAM_PLUGIN_VER,
					'all'
				);
			}

			// Single vehicle, manager, dealer stylesheet.
			if ( is_singular( 'amsteam_car' ) || is_singular( 'amsteam_manager' ) || is_tax( 'amsteam_dealer' ) ) {
				$single_car_css_rel = 'public/assets/css/single-car' . $min_suffix . '.css';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $single_car_css_rel ) ) {
					wp_enqueue_style(
						AMSTEAM_PLUGIN_PREFIX . 'single-car-css',
						AMSTEAM_PLUGIN_URL . $single_car_css_rel,
						array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
						AMSTEAM_PLUGIN_VER,
						'all'
					);
				}
			}

			// Print vehicle specification sheet stylesheet.
			if ( is_singular( 'amsteam_car' ) && false !== get_query_var( 'print', false ) ) {
				$print_css_rel = 'public/assets/css/print-car' . $min_suffix . '.css';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $print_css_rel ) ) {
					wp_enqueue_style(
						AMSTEAM_PLUGIN_PREFIX . 'print-car-css',
						AMSTEAM_PLUGIN_URL . $print_css_rel,
						array(),
						AMSTEAM_PLUGIN_VER,
						'all'
					);
				}
			}

			// Managers & Dealerships stylesheet.
			if ( is_post_type_archive( 'amsteam_manager' ) || is_singular( 'amsteam_manager' ) || is_tax( 'amsteam_dealer' ) ) {
				$mgr_dealer_css_rel = 'public/assets/css/manager-dealer' . $min_suffix . '.css';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $mgr_dealer_css_rel ) ) {
					wp_enqueue_style(
						AMSTEAM_PLUGIN_PREFIX . 'manager-dealer-css',
						AMSTEAM_PLUGIN_URL . $mgr_dealer_css_rel,
						array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
						AMSTEAM_PLUGIN_VER,
						'all'
					);
				}
			}

			// Widgets stylesheet (loaded on demand when any widget is active).
			if ( $this->has_active_plugin_widget() ) {
				$widgets_css_rel = 'public/assets/css/widgets' . $min_suffix . '.css';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $widgets_css_rel ) ) {
					wp_enqueue_style(
						AMSTEAM_PLUGIN_PREFIX . 'widgets-css',
						AMSTEAM_PLUGIN_URL . $widgets_css_rel,
						array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
						AMSTEAM_PLUGIN_VER,
						'all'
					);
				}
			}

			// Vehicle Comparison stylesheet.
			if ( 1 === absint( amsteam_get_option( 'enable_compare', 1 ) ) ) {
				$compare_css_rel = 'public/assets/css/compare' . $min_suffix . '.css';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $compare_css_rel ) ) {
					wp_enqueue_style(
						AMSTEAM_PLUGIN_PREFIX . 'compare-css',
						AMSTEAM_PLUGIN_URL . $compare_css_rel,
						array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
						AMSTEAM_PLUGIN_VER,
						'all'
					);
				}
			}

			// RTL support (either WordPress RTL or explicit plugin RTL option).
			if ( is_rtl() || 1 === absint( amsteam_get_option( 'enable_rtl', 0 ) ) ) {
				$rtl_css_rel = 'public/assets/css/public-rtl' . $min_suffix . '.css';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $rtl_css_rel ) ) {
					wp_enqueue_style(
						AMSTEAM_PLUGIN_PREFIX . 'public-rtl-css',
						AMSTEAM_PLUGIN_URL . $rtl_css_rel,
						array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
						AMSTEAM_PLUGIN_VER,
						'all'
					);
				}
			}
		}
		/**
		 * Register and enqueue JavaScript for the public-facing side of the site.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function enqueue_scripts() {
			$min_suffix             = 1 === absint( amsteam_get_option( 'enable_min_js', 0 ) ) ? '.min' : '';
			$enable_filter_location = absint( amsteam_get_option( 'enable_filter_location', 1 ) );
			$deps                   = array( 'jquery' );

			if ( 1 === $enable_filter_location ) {
				wp_register_script(
					'select2',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/select2/js/select2.full.min.js',
					array( 'jquery' ),
					'4.1.0',
					true
				);
			}

			if ( file_exists( AMSTEAM_PLUGIN_DIR . 'public/assets/packages/swiper/swiper-bundle.min.js' ) ) {
				wp_register_script(
					'swiper',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/swiper/swiper-bundle.min.js',
					array(),
					'14.5.0',
					true
				);
			}

			if ( file_exists( AMSTEAM_PLUGIN_DIR . 'public/assets/packages/glightbox/glightbox.min.js' ) ) {
				wp_register_script(
					'glightbox',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/glightbox/glightbox.min.js',
					array(),
					'3.3.1',
					true
				);
			}

			$search_js_rel = 'public/assets/js/amsteam-search' . $min_suffix . '.js';
			if ( file_exists( AMSTEAM_PLUGIN_DIR . $search_js_rel ) ) {
				wp_register_script(
					AMSTEAM_PLUGIN_PREFIX . 'search-js',
					AMSTEAM_PLUGIN_URL . $search_js_rel,
					array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' ),
					AMSTEAM_PLUGIN_VER,
					true
				);
			}

			$loan_js_rel = 'public/assets/js/amsteam-loan-calculator' . $min_suffix . '.js';
			if ( file_exists( AMSTEAM_PLUGIN_DIR . $loan_js_rel ) ) {
				wp_register_script(
					AMSTEAM_PLUGIN_PREFIX . 'loan-calculator-js',
					AMSTEAM_PLUGIN_URL . $loan_js_rel,
					array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' ),
					AMSTEAM_PLUGIN_VER,
					true
				);
			}

			$save_search_js_rel = 'public/assets/js/amsteam-save-search' . $min_suffix . '.js';
			if ( file_exists( AMSTEAM_PLUGIN_DIR . $save_search_js_rel ) ) {
				wp_register_script(
					AMSTEAM_PLUGIN_PREFIX . 'save-search-js',
					AMSTEAM_PLUGIN_URL . $save_search_js_rel,
					array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' ),
					AMSTEAM_PLUGIN_VER,
					true
				);

				$captcha_ss = class_exists( 'Amsteam_Captcha' ) && Amsteam_Captcha::is_enabled_for( 'save_search' );
				wp_localize_script(
					AMSTEAM_PLUGIN_PREFIX . 'save-search-js',
					'amsteam_save_search_vars',
					array(
						'ajax_url'          => defined( 'AMSTEAM_AJAX_URL' ) ? AMSTEAM_AJAX_URL : admin_url( 'admin-ajax.php', 'relative' ),
						'captcha_provider'  => $captcha_ss ? Amsteam_Captcha::get_provider() : 'none',
						'captcha_site_key'  => $captcha_ss ? trim( (string) amsteam_get_option( 'captcha_site_key', '' ) ) : '',
						'all_new_title'     => esc_html__( 'All New Arrivals', 'amsteam-car-moto-stock' ),
						'err_empty_filters' => esc_html__( 'Please select at least one filter before saving your search.', 'amsteam-car-moto-stock' ),
						'err_email_invalid' => esc_html__( 'Please enter a valid email address.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			$map_instance = Amsteam_Map::get_instance();
			$map_provider = $map_instance->get_provider();
			$map_defaults = $map_instance->get_default_coordinates();

			if ( $this->is_map_page() ) {
				if ( 'google' === $map_provider ) {
					wp_enqueue_script(
						'amsteam-google-maps',
						$map_instance->get_google_map_api_url(),
						array(),
						AMSTEAM_PLUGIN_VER,
						true
					);
					$deps[] = 'amsteam-google-maps';
				} elseif ( 'osm' === $map_provider ) {
					wp_enqueue_script(
						'leaflet',
						AMSTEAM_PLUGIN_URL . 'public/assets/packages/leaflet/js/leaflet.js',
						array(),
						'1.9.4',
						true
					);
					$deps[] = 'leaflet';
				}
			}

			$public_js_rel = 'public/assets/js/amsteam-public' . $min_suffix . '.js';
			if ( file_exists( AMSTEAM_PLUGIN_DIR . $public_js_rel ) ) {
				wp_enqueue_script(
					AMSTEAM_PLUGIN_PREFIX . 'public-js',
					AMSTEAM_PLUGIN_URL . $public_js_rel,
					$deps,
					AMSTEAM_PLUGIN_VER,
					true
				);

				$is_contact_page = is_singular( 'amsteam_car' ) || is_singular( 'amsteam_manager' ) || is_tax( 'amsteam_dealer' );
				$captcha_contact = $is_contact_page && class_exists( 'Amsteam_Captcha' ) && Amsteam_Captcha::is_enabled_for( 'contact_form' );
				if ( $captcha_contact ) {
					Amsteam_Captcha::enqueue_script();
				}

				wp_localize_script(
					AMSTEAM_PLUGIN_PREFIX . 'public-js',
					'amsteam_public_vars',
					array(
						'ajax_url'               => defined( 'AMSTEAM_AJAX_URL' ) ? AMSTEAM_AJAX_URL : admin_url( 'admin-ajax.php', 'relative' ),
						'location_nonce'         => wp_create_nonce( 'amsteam_location_nonce' ),
						'public_nonce'           => wp_create_nonce( 'amsteam_public_nonce' ),
						'is_user_logged_in'      => is_user_logged_in() ? '1' : '0',
						'enable_filter_location' => (string) $enable_filter_location,
						'enable_ajax_search'     => (string) absint( amsteam_get_option( 'enable_ajax_search', 1 ) ),
						'max_compare'            => (string) absint( amsteam_get_option( 'max_compare_vehicles', 4 ) ),
						'compare_ids'            => class_exists( 'Amsteam_Compare' ) ? Amsteam_Compare::get_instance()->get_compare_ids() : array(),
						'compare_url'            => amsteam_get_permalink( 'compare' ),
						'captcha_provider'       => $captcha_contact ? Amsteam_Captcha::get_provider() : 'none',
						'captcha_site_key'       => $captcha_contact ? trim( (string) amsteam_get_option( 'captcha_site_key', '' ) ) : '',
						'err_name_required'      => esc_html__( 'Please enter your name.', 'amsteam-car-moto-stock' ),
						'err_email_invalid'      => esc_html__( 'Please enter a valid email address.', 'amsteam-car-moto-stock' ),
						'err_message_required'   => esc_html__( 'Please enter your message.', 'amsteam-car-moto-stock' ),
						'currency_sign'          => (string) amsteam_get_option( 'currency_sign', '$' ),
						'currency_position'      => (string) amsteam_get_option( 'currency_position', 'before' ),
						'thousand_separator'     => (string) amsteam_get_option( 'thousand_separator', ',' ),
						'decimal_separator'      => (string) amsteam_get_option( 'decimal_separator', '.' ),
						'number_of_decimals'     => (string) absint( amsteam_get_option( 'number_of_decimals', 0 ) ),
						'map_provider'           => $map_provider,
						'map_default_lat'        => (string) $map_defaults['lat'],
						'map_default_lng'        => (string) $map_defaults['lng'],
						'map_default_zoom'       => (string) $map_defaults['zoom'],
						'map_single_zoom'        => (string) $map_defaults['single_zoom'],
						'osm_tile_url'           => $map_instance->get_osm_tile_url(),
						'google_map_style'       => $map_instance->get_google_map_style(),
						'copied_msg'             => esc_html__( 'Link copied to clipboard!', 'amsteam-car-moto-stock' ),
						'compare_limit_msg'      => esc_html__( 'Maximum number of vehicles for comparison reached.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			if ( 1 === absint( amsteam_get_option( 'enable_favorites', 1 ) ) ) {
				$favorites_js_rel = 'public/assets/js/amsteam-favorites' . $min_suffix . '.js';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $favorites_js_rel ) ) {
					wp_enqueue_script(
						AMSTEAM_PLUGIN_PREFIX . 'favorites-js',
						AMSTEAM_PLUGIN_URL . $favorites_js_rel,
						array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' ),
						AMSTEAM_PLUGIN_VER,
						true
					);
				}
			}

			if ( 1 === absint( amsteam_get_option( 'enable_compare', 1 ) ) ) {
				$compare_js_rel = 'public/assets/js/amsteam-compare' . $min_suffix . '.js';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $compare_js_rel ) ) {
					wp_enqueue_script(
						AMSTEAM_PLUGIN_PREFIX . 'compare-js',
						AMSTEAM_PLUGIN_URL . $compare_js_rel,
						array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' ),
						AMSTEAM_PLUGIN_VER,
						true
					);
				}
			}

			if ( is_singular( 'amsteam_car' ) && false !== get_query_var( 'print', false ) ) {
				$print_js_rel = 'public/assets/js/amsteam-print' . $min_suffix . '.js';
				if ( file_exists( AMSTEAM_PLUGIN_DIR . $print_js_rel ) ) {
					wp_enqueue_script(
						AMSTEAM_PLUGIN_PREFIX . 'print-car-js',
						AMSTEAM_PLUGIN_URL . $print_js_rel,
						array(),
						AMSTEAM_PLUGIN_VER,
						true
					);
				}
			}
		}

		/**
		 * Apply pagination and sorting options from Options to main front-end archive queries.
		 *
		 * @since  1.0.0
		 * @param  WP_Query $query Main query instance.
		 * @return void
		 */
		public function modify_archive_queries( $query ) {
			if ( is_admin() || ! $query->is_main_query() ) {
				return;
			}

			// Vehicles archive & taxonomies.
			if ( $query->is_post_type_archive( 'amsteam_car' ) || $query->is_tax( $this->get_car_taxonomies() ) ) {
				$per_page = absint( amsteam_get_option( 'vehicles_per_page', 12 ) );
				if ( $per_page > 0 ) {
					$query->set( 'posts_per_page', $per_page );
				}

				$prefix       = AMSTEAM_METABOX_PREFIX;
				$default_sort = (string) amsteam_get_option( 'default_archive_sort', 'date_desc' );
				$raw_sort     = sanitize_key( (string) get_query_var( 'sortby', '' ) );
				$sort_by      = '' !== $raw_sort ? $raw_sort : $default_sort;
				$featured_top = 1 === absint( amsteam_get_option( 'enable_featured_top', 1 ) );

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
						if ( $featured_top ) {
							$query->set(
								'meta_query',
								array(
									'relation'        => 'OR',
									'featured_clause' => array(
										'key'     => $prefix . 'car_featured',
										'compare' => 'EXISTS',
									),
									'no_featured'     => array(
										'key'     => $prefix . 'car_featured',
										'compare' => 'NOT EXISTS',
									),
								)
							);
							$query->set(
								'orderby',
								array(
									'featured_clause' => 'DESC',
									'date'            => 'DESC',
								)
							);
						} else {
							$query->set( 'orderby', 'date' );
							$query->set( 'order', 'DESC' );
						}
						break;
				}
			} elseif ( $query->is_post_type_archive( 'amsteam_manager' ) ) {
				$managers_per_page = absint( amsteam_get_option( 'managers_per_page', 12 ) );
				if ( $managers_per_page > 0 ) {
					$query->set( 'posts_per_page', $managers_per_page );
				}
			}
		}

		/**
		 * Restrict /wp-admin/ access for regular customers when enabled in Options.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function restrict_admin_access() {
			if ( wp_doing_ajax() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
				return;
			}

			if ( 1 !== absint( amsteam_get_option( 'block_admin_access', 1 ) ) ) {
				return;
			}

			if ( ! is_user_logged_in() || current_user_can( 'edit_posts' ) || current_user_can( 'manage_options' ) ) {
				return;
			}

			$user = wp_get_current_user();
			if ( in_array( 'amsteam_customer', (array) $user->roles, true ) ) {
				$redirect_url = amsteam_get_permalink( 'dashboard' );
				if ( '' === $redirect_url ) {
					$redirect_url = home_url( '/' );
				}
				wp_safe_redirect( $redirect_url );
				exit;
			}
		}

		/**
		 * Remove default WordPress archive prefixes (e.g. "Archives:") on plugin archives.
		 *
		 * @since  1.0.0
		 * @param  string $title Default archive title.
		 * @return string
		 */
		public function clean_archive_title( $title ) {
			if ( is_post_type_archive( array( 'amsteam_car', 'amsteam_manager' ) ) ) {
				return post_type_archive_title( '', false );
			}

			if ( is_tax( array_merge( $this->get_car_taxonomies(), array( 'amsteam_dealer' ) ) ) ) {
				return single_term_title( '', false );
			}

			return $title;
		}
	}
}
