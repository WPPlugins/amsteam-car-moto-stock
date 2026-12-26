<?php
/**
 * Saved Searches and New Listings Subscription manager.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Save_Search' ) ) {

	/**
	 * Class Amsteam_Save_Search.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Save_Search {

		/**
		 * Singleton instance.
		 *
		 * @since 1.0.0
		 * @var   Amsteam_Save_Search|null
		 */
		private static $instance = null;

		/**
		 * Whether a search form with Save Search button was rendered on the current request.
		 *
		 * @since 1.0.0
		 * @var   bool
		 */
		private $has_search_form = false;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Save_Search
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register hooks for saved searches.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'amsteam_shortcode_amsteam_my_save_search', array( $this, 'render_my_save_search_shortcode' ), 10, 2 );
			add_action( 'wp_ajax_amsteam_save_search', array( $this, 'ajax_save_search' ) );
			add_action( 'wp_ajax_nopriv_amsteam_save_search', array( $this, 'ajax_save_search' ) );
			add_action( 'wp_ajax_amsteam_delete_saved_search', array( $this, 'ajax_delete_saved_search' ) );
			add_action( 'wp_footer', array( $this, 'render_modal' ) );
		}

		/**
		 * Check whether saved searches feature is enabled in plugin options.
		 *
		 * @since  1.0.0
		 * @return bool
		 */
		public static function is_enabled() {
			return 1 === absint( amsteam_get_option( 'enable_saved_search', 1 ) );
		}

		/**
		 * Mark that the search form was rendered so the modal is printed in wp_footer.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function mark_form_rendered() {
			$this->has_search_form = true;
		}

		/**
		 * Get database table name for saved searches.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		public static function get_table_name() {
			global $wpdb;
			return $wpdb->prefix . 'amsteam_save_search';
		}

		/**
		 * Create or update the saved searches database table via dbDelta().
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function create_table() {
			global $wpdb;

			$table_name      = self::get_table_name();
			$charset_collate = $wpdb->get_charset_collate();

			$sql = "CREATE TABLE {$table_name} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				user_id bigint(20) unsigned NOT NULL DEFAULT 0,
				email varchar(190) NOT NULL DEFAULT '',
				title varchar(255) NOT NULL DEFAULT '',
				query longtext NOT NULL,
				url text NOT NULL,
				time datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
				PRIMARY KEY  (id),
				KEY user_id (user_id),
				KEY email (email)
			) {$charset_collate};";

			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			dbDelta( $sql );
		}

		/**
		 * Encode normalized search parameters into JSON string for database storage.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed> $params Sanitized search parameters.
		 * @return string
		 */
		public static function encode_query( $params ) {
			if ( ! is_array( $params ) || empty( $params ) ) {
				return '{}';
			}

			ksort( $params );
			return (string) wp_json_encode( $params, JSON_UNESCAPED_UNICODE );
		}

		/**
		 * Decode stored JSON query string back into WP_Query / search arguments.
		 *
		 * @since  1.0.0
		 * @param  string $raw_query Raw JSON query from database.
		 * @return array<string, mixed>|null
		 */
		public static function decode_query( $raw_query ) {
			if ( ! is_string( $raw_query ) || '' === trim( $raw_query ) ) {
				return null;
			}

			$decoded = json_decode( $raw_query, true );
			if ( ! is_array( $decoded ) ) {
				return null;
			}

			$query_args = array(
				'post_type'      => 'amsteam_car',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
			);

			if ( ! empty( $decoded ) && class_exists( 'Amsteam_Search' ) ) {
				$temp_query = new WP_Query();
				Amsteam_Search::apply_params_to_query( $temp_query, $decoded );
				$query_args = array_merge( $query_args, $temp_query->query_vars );
			}

			return $query_args;
		}

		/**
		 * Strip non-filter parameters (like sortby) and check whether meaningful filters exist.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed> $params Parsed search parameters.
		 * @return array<string, mixed>
		 */
		public static function normalize_filter_params( $params ) {
			if ( ! is_array( $params ) ) {
				return array();
			}

			unset( $params['sortby'] );

			$bound_min_price = (float) amsteam_get_option( 'search_min_price', 0 );
			$bound_max_price = (float) amsteam_get_option( 'search_max_price', 150000 );
			$bound_min_mile  = (float) amsteam_get_option( 'search_min_mileage', 0 );
			$bound_max_mile  = (float) amsteam_get_option( 'search_max_mileage', 300000 );

			if ( isset( $params['min_price'] ) && (float) $params['min_price'] <= $bound_min_price ) {
				unset( $params['min_price'] );
			}
			if ( isset( $params['max_price'] ) && (float) $params['max_price'] >= $bound_max_price ) {
				unset( $params['max_price'] );
			}
			if ( isset( $params['min_mileage'] ) && (float) $params['min_mileage'] <= $bound_min_mile ) {
				unset( $params['min_mileage'] );
			}
			if ( isset( $params['max_mileage'] ) && (float) $params['max_mileage'] >= $bound_max_mile ) {
				unset( $params['max_mileage'] );
			}

			if ( empty( $params['radius'] ) ) {
				unset( $params['radius'], $params['lat'], $params['lng'] );
			}

			return $params;
		}

		/**
		 * Handle AJAX form submission to save a search or subscribe to all new arrivals.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_save_search() {
			check_ajax_referer( 'amsteam_save_search', 'nonce' );

			if ( ! self::is_enabled() ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Saved searches are currently disabled.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			// 1. Honeypot check.
			$honeypot = isset( $_POST['amsteam_website_hp'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['amsteam_website_hp'] ) ) ) : '';
			if ( '' !== $honeypot ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Spam protection triggered. Please try again.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			// 2. Invisible Captcha check.
			$captcha_token = isset( $_POST['captcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['captcha_token'] ) ) : '';
			$captcha_check = Amsteam_Captcha::verify_token( $captcha_token, 'save_search' );
			if ( is_wp_error( $captcha_check ) ) {
				wp_send_json_error(
					array(
						'message' => $captcha_check->get_error_message(),
					)
				);
			}

			// 3. Validate email and title.
			$user_id      = get_current_user_id();
			$current_user = $user_id > 0 ? get_userdata( $user_id ) : false;
			$raw_email    = isset( $_POST['email'] ) ? trim( sanitize_email( wp_unslash( $_POST['email'] ) ) ) : '';

			if ( '' === $raw_email && $current_user instanceof WP_User ) {
				$raw_email = sanitize_email( $current_user->user_email );
			}

			if ( '' === $raw_email || ! is_email( $raw_email ) ) {
				wp_send_json_error(
					array(
						'field'   => 'email',
						'message' => esc_html__( 'Please enter a valid email address.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			$subscribe_all = isset( $_POST['subscribe_all'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['subscribe_all'] ) );
			$raw_filters   = isset( $_POST['filters'] ) && is_array( $_POST['filters'] )
				? map_deep( wp_unslash( $_POST['filters'] ), 'sanitize_text_field' )
				: array();
			$parsed_params = class_exists( 'Amsteam_Search' ) ? Amsteam_Search::parse_request_params( $raw_filters ) : array();
			$clean_params  = $subscribe_all ? array() : self::normalize_filter_params( $parsed_params );

			if ( ! $subscribe_all && empty( $clean_params ) ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Please select at least one search filter or check "Subscribe to all new arrivals".', 'amsteam-car-moto-stock' ),
					)
				);
			}

			$default_title = $subscribe_all
				? esc_html__( 'All New Arrivals', 'amsteam-car-moto-stock' )
				: esc_html__( 'Saved Search', 'amsteam-car-moto-stock' );
			$title         = isset( $_POST['title'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['title'] ) ) ) : '';
			if ( '' === $title ) {
				$title = $default_title;
			}
			$title = mb_substr( $title, 0, 250 );

			$raw_url = isset( $_POST['search_url'] ) ? esc_url_raw( wp_unslash( $_POST['search_url'] ) ) : '';
			if ( '' === $raw_url ) {
				$archive_link = get_post_type_archive_link( 'amsteam_car' );
				$raw_url      = $archive_link ? (string) $archive_link : home_url( '/' );
			}

			global $wpdb;
			$table_name   = self::get_table_name();
			$encoded_json = self::encode_query( $clean_params );

			// 4. Prevent duplicate subscription with identical criteria for this owner.
			$dup_cache_key = 'amsteam_ss_dup_' . md5( $user_id . '|' . $raw_email . '|' . $encoded_json );
			$existing_id   = wp_cache_get( $dup_cache_key, 'amsteam' );

			if ( false === $existing_id ) {
				if ( $user_id > 0 ) {
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table lookup.
					$existing_id = $wpdb->get_var(
						$wpdb->prepare(
							'SELECT id FROM %i WHERE user_id = %d AND query = %s LIMIT 1',
							$table_name,
							$user_id,
							$encoded_json
						)
					);
				} else {
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table lookup.
					$existing_id = $wpdb->get_var(
						$wpdb->prepare(
							'SELECT id FROM %i WHERE user_id = 0 AND email = %s AND query = %s LIMIT 1',
							$table_name,
							$raw_email,
							$encoded_json
						)
					);
				}
				wp_cache_set( $dup_cache_key, $existing_id ? absint( $existing_id ) : 0, 'amsteam', HOUR_IN_SECONDS );
			}

			if ( absint( $existing_id ) > 0 ) {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table update.
				$wpdb->update(
					$table_name,
					array(
						'title' => $title,
						'url'   => $raw_url,
						'time'  => current_time( 'mysql' ),
					),
					array( 'id' => absint( $existing_id ) ),
					array( '%s', '%s', '%s' ),
					array( '%d' )
				);

				wp_cache_delete( 'amsteam_ss_items_' . $user_id, 'amsteam' );

				wp_send_json_success(
					array(
						'message' => esc_html__( 'This search is already saved. Your subscription preferences have been updated.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			// 5. Enforce per-email quota limit.
			$max_allowed = absint( apply_filters( 'amsteam_max_saved_searches', 20 ) );
			if ( $max_allowed > 0 ) {
				$email_cnt_key = 'amsteam_ss_email_cnt_' . md5( $raw_email );
				$current_count = wp_cache_get( $email_cnt_key, 'amsteam' );

				if ( false === $current_count ) {
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table count.
					$current_count = (int) $wpdb->get_var(
						$wpdb->prepare(
							'SELECT COUNT(id) FROM %i WHERE email = %s',
							$table_name,
							$raw_email
						)
					);
					wp_cache_set( $email_cnt_key, $current_count, 'amsteam', HOUR_IN_SECONDS );
				}

				if ( (int) $current_count >= $max_allowed ) {
					wp_send_json_error(
						array(
							'message' => sprintf(
								/* translators: %d: maximum number of saved searches */
								esc_html__( 'You have reached the maximum limit of %d saved searches for this email.', 'amsteam-car-moto-stock' ),
								$max_allowed
							),
						)
					);
				}
			}

			// 6. Insert record into database.
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table insert.
			$inserted = $wpdb->insert(
				$table_name,
				array(
					'user_id' => $user_id,
					'email'   => $raw_email,
					'title'   => $title,
					'query'   => $encoded_json,
					'url'     => $raw_url,
					'time'    => current_time( 'mysql' ),
				),
				array( '%d', '%s', '%s', '%s', '%s', '%s' )
			);

			if ( false === $inserted ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Unable to save your search right now. Please try again later.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			wp_cache_delete( $dup_cache_key, 'amsteam' );
			wp_cache_delete( 'amsteam_ss_email_cnt_' . md5( $raw_email ), 'amsteam' );
			wp_cache_delete( 'amsteam_ss_count_' . md5( $user_id . '|' . $raw_email ), 'amsteam' );
			wp_cache_delete( 'amsteam_ss_items_' . $user_id, 'amsteam' );

			wp_send_json_success(
				array(
					'message' => esc_html__( 'Search saved! You will receive email alerts when matching vehicles are listed.', 'amsteam-car-moto-stock' ),
				)
			);
		}

		/**
		 * Count saved searches for a user by ID or email (with object cache).
		 *
		 * @since  1.0.0
		 * @param  int    $user_id    WordPress user ID.
		 * @param  string $user_email User email address.
		 * @return int
		 */
		public static function count_user_items( $user_id, $user_email = '' ) {
			global $wpdb;

			$user_id = absint( $user_id );
			if ( 0 === $user_id ) {
				return 0;
			}

			$user_email = sanitize_email( $user_email );
			$cache_key  = 'amsteam_ss_count_' . md5( $user_id . '|' . $user_email );
			$cached     = wp_cache_get( $cache_key, 'amsteam' );

			if ( false !== $cached ) {
				return (int) $cached;
			}

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table count.
			$count = (int) $wpdb->get_var(
				$wpdb->prepare(
					'SELECT COUNT(id) FROM %i WHERE user_id = %d',
					self::get_table_name(),
					$user_id
				)
			);

			wp_cache_set( $cache_key, $count, 'amsteam', HOUR_IN_SECONDS );
			return $count;
		}

		/**
		 * Get paginated saved searches for an authenticated user by ID.
		 *
		 * @since  1.0.0
		 * @param  int    $user_id    WordPress user ID.
		 * @param  string $user_email Unused, kept for backward compatibility.
		 * @param  int    $per_page   Items per page.
		 * @param  int    $paged      Current page number.
		 * @return array<int, object>
		 */
		public static function get_user_items( $user_id, $user_email = '', $per_page = 10, $paged = 1 ) {
			global $wpdb;

			$user_id = absint( $user_id );
			if ( 0 === $user_id ) {
				return array();
			}

			$per_page = max( 1, absint( $per_page ) );
			$paged    = max( 1, absint( $paged ) );
			$offset   = ( $paged - 1 ) * $per_page;

			$cache_key = 'amsteam_ss_items_' . $user_id;
			$all_pages = wp_cache_get( $cache_key, 'amsteam' );
			$sub_key   = $per_page . '_' . $paged;

			if ( is_array( $all_pages ) && isset( $all_pages[ $sub_key ] ) ) {
				return $all_pages[ $sub_key ];
			}

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Paginated custom table query.
			$items = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT * FROM %i WHERE user_id = %d ORDER BY time DESC LIMIT %d OFFSET %d',
					self::get_table_name(),
					$user_id,
					$per_page,
					$offset
				)
			);

			$items                 = is_array( $items ) ? $items : array();
			$all_pages             = is_array( $all_pages ) ? $all_pages : array();
			$all_pages[ $sub_key ] = $items;
			wp_cache_set( $cache_key, $all_pages, 'amsteam', HOUR_IN_SECONDS );

			return $items;
		}

		/**
		 * Render [amsteam_my_save_search] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_my_save_search_shortcode( $output, $atts = array() ) {
			if ( ! self::is_enabled() ) {
				return '<div class="amsteam-account-notice is-warning"><p>' . esc_html__( 'Saved searches are currently disabled.', 'amsteam-car-moto-stock' ) . '</p></div>';
			}

			if ( ! is_user_logged_in() ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			Amsteam_Profile::enqueue_assets();

			$user          = wp_get_current_user();
			$per_page      = 10;
			$paged         = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
			$total_items   = self::count_user_items( (int) $user->ID, (string) $user->user_email );
			$items         = $total_items > 0 ? self::get_user_items( (int) $user->ID, (string) $user->user_email, $per_page, $paged ) : array();
			$max_num_pages = $total_items > 0 ? (int) ceil( $total_items / $per_page ) : 1;

			return amsteam_get_template_html(
				'account/my-save-search.php',
				array(
					'items'         => $items,
					'total_items'   => $total_items,
					'max_num_pages' => $max_num_pages,
				)
			);
		}

		/**
		 * Delete a saved search subscription via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_delete_saved_search() {
			check_ajax_referer( 'amsteam_delete_saved_search', 'nonce' );

			if ( ! is_user_logged_in() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please sign in first.', 'amsteam-car-moto-stock' ) ) );
			}

			$search_id = isset( $_POST['search_id'] ) ? absint( wp_unslash( $_POST['search_id'] ) ) : 0;
			if ( 0 === $search_id ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Invalid saved search ID.', 'amsteam-car-moto-stock' ) ) );
			}

			global $wpdb;

			$user       = wp_get_current_user();
			$user_id    = (int) $user->ID;
			$user_email = sanitize_email( (string) $user->user_email );
			$table_name = self::get_table_name();

			$row_cache_key = 'amsteam_ss_row_' . $search_id;
			$row           = wp_cache_get( $row_cache_key, 'amsteam' );

			if ( false === $row ) {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Ownership check on custom table.
				$row = $wpdb->get_row(
					$wpdb->prepare(
						'SELECT id, user_id, email, query FROM %i WHERE id = %d LIMIT 1',
						$table_name,
						$search_id
					)
				);
				if ( $row ) {
					wp_cache_set( $row_cache_key, $row, 'amsteam', HOUR_IN_SECONDS );
				}
			}

			if ( ! $row ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Saved search not found.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( (int) $row->user_id !== $user_id ) {
				wp_send_json_error( array( 'message' => esc_html__( 'You do not have permission to delete this subscription.', 'amsteam-car-moto-stock' ) ) );
			}

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Delete row from custom table.
			$deleted = $wpdb->delete( $table_name, array( 'id' => $search_id ), array( '%d' ) );

			if ( false === $deleted ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Unable to delete saved search.', 'amsteam-car-moto-stock' ) ) );
			}

			$row_email = sanitize_email( (string) $row->email );
			$row_query = isset( $row->query ) ? (string) $row->query : '';

			wp_cache_delete( $row_cache_key, 'amsteam' );
			wp_cache_delete( 'amsteam_ss_count_' . md5( $user_id . '|' . $user_email ), 'amsteam' );
			wp_cache_delete( 'amsteam_ss_items_' . $user_id, 'amsteam' );
			if ( '' !== $row_email ) {
				wp_cache_delete( 'amsteam_ss_email_cnt_' . md5( $row_email ), 'amsteam' );
			}
			if ( '' !== $row_query ) {
				wp_cache_delete( 'amsteam_ss_dup_' . md5( $user_id . '|' . $row_email . '|' . $row_query ), 'amsteam' );
			}

			wp_send_json_success( array( 'message' => esc_html__( 'Saved search deleted.', 'amsteam-car-moto-stock' ) ) );
		}

		/**
		 * Render the Save Search modal in wp_footer when a search form was displayed.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function render_modal() {
			if ( ! self::is_enabled() || is_admin() || ! $this->has_search_form ) {
				return;
			}

			$user_email = '';
			if ( is_user_logged_in() ) {
				$user = wp_get_current_user();
				if ( $user instanceof WP_User ) {
					$user_email = (string) $user->user_email;
				}
			}

			amsteam_get_template(
				'global/save-search-modal.php',
				array(
					'user_email' => $user_email,
				)
			);
		}
	}
}
