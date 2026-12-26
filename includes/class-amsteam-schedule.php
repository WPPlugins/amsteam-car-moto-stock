<?php
/**
 * Scheduled events and cron tasks.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Schedule' ) ) {

	/**
	 * Class Amsteam_Schedule.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Schedule {

		/**
		 * Singleton instance.
		 *
		 * @since 1.0.0
		 * @var Amsteam_Schedule|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since 1.0.0
		 * @return Amsteam_Schedule
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Check expired per-listing cars and update their status.
		 *
		 * @since 1.0.0
		 */
		public function per_listing_check_expire() {
			$paid_submission_type = amsteam_get_option( 'paid_submission_type', 'no' );
			if ( 'per_listing' !== $paid_submission_type ) {
				return;
			}

			$per_listing_expire_days = absint( amsteam_get_option( 'per_listing_expire_days', 0 ) );
			$number_expire_days      = absint( amsteam_get_option( 'number_expire_days', 30 ) );

			if ( $number_expire_days > 0 && 1 === $per_listing_expire_days ) {
				$batch_limit = absint( apply_filters( 'amsteam_cron_expire_batch_limit', 200 ) );
				$args        = array(
					'post_type'      => 'amsteam_car',
					'post_status'    => 'publish',
					'posts_per_page' => $batch_limit > 0 ? $batch_limit : 200,
					'fields'         => 'ids',
					'no_found_rows'  => true,
				);

				$car_ids = get_posts( $args );

				if ( ! empty( $car_ids ) ) {
					$today = time();

					foreach ( $car_ids as $post_id ) {
						$car_date     = strtotime( get_the_date( 'Y-m-d H:i:s', $post_id ) );
						$expired_date = $car_date + ( $number_expire_days * DAY_IN_SECONDS );
						$user_id      = (int) get_post_field( 'post_author', $post_id );
						$user         = get_userdata( $user_id );

						if ( $user && ! in_array( 'administrator', (array) $user->roles, true ) ) {
							if ( $expired_date < $today ) {
								wp_update_post(
									array(
										'ID'          => $post_id,
										'post_type'   => 'amsteam_car',
										'post_status' => 'amsteam_expired',
									)
								);

								update_post_meta( $post_id, AMSTEAM_METABOX_PREFIX . 'car_featured', 0 );
								update_post_meta( $post_id, AMSTEAM_METABOX_PREFIX . 'payment_status', 'not_paid' );

								$mail_args = array(
									'listing_title' => get_the_title( $post_id ),
									'listing_url'   => get_permalink( $post_id ),
								);

								amsteam_send_email( $user->user_email, 'mail_expired_listing', $mail_args );
							}
						}
					}
				}
			}
		}

		/**
		 * Get matching car permalinks for a saved search query.
		 *
		 * @since 1.0.0
		 *
		 * @param array $search_query WP_Query arguments.
		 * @return string
		 */
		public function search_query_results( $search_query ) {
			$links                          = '';
			$saved_search_limit             = absint( apply_filters( 'amsteam_saved_search_results_limit', 100 ) );
			$search_query['posts_per_page'] = $saved_search_limit > 0 ? $saved_search_limit : 100;
			$search_query['fields']         = 'ids';
			$search_query['no_found_rows']  = true;

			$car_ids = get_posts( $search_query );

			if ( ! empty( $car_ids ) ) {
				foreach ( $car_ids as $car_id ) {
					$links .= get_the_permalink( $car_id ) . "\r\n";
				}
			}

			return $links;
		}

		/**
		 * Check saved searches against newly published cars and notify subscribers.
		 *
		 * @since 1.0.0
		 */
		public function saved_search_check_result() {
			$yesterday  = getdate( strtotime( '-1 days' ) );
			$date_query = array(
				array(
					'year'  => $yesterday['year'],
					'month' => $yesterday['mon'],
					'day'   => $yesterday['mday'],
				),
			);

			$daily_cars_limit = absint( apply_filters( 'amsteam_cron_daily_cars_limit', 500 ) );
			$new_cars         = get_posts(
				array(
					'post_type'      => 'amsteam_car',
					'post_status'    => 'publish',
					'posts_per_page' => $daily_cars_limit > 0 ? $daily_cars_limit : 500,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'date_query'     => $date_query,
				)
			);

			if ( ! empty( $new_cars ) && class_exists( 'Amsteam_Save_Search' ) ) {
				global $wpdb;

				$table_name = $wpdb->prefix . 'amsteam_save_search';
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom table query.
				$results = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM %i', $table_name ), OBJECT );

				if ( ! empty( $results ) ) {
					foreach ( $results as $result ) {
						$search_query = Amsteam_Save_Search::decode_query( $result->query );
						if ( ! is_array( $search_query ) ) {
							continue;
						}

						$search_query['date_query'] = $date_query;
						$links                      = $this->search_query_results( $search_query );

						if ( '' !== $links ) {
							amsteam_send_email(
								$result->email,
								'mail_matching_saved_search',
								array(
									'listings' => $links,
								)
							);
						}
					}
				}
			}
		}

		/**
		 * Register scheduled cron events.
		 *
		 * @since 1.0.0
		 */
		public function scheduled_hook() {
			$paid_submission_type = amsteam_get_option( 'paid_submission_type', 'no' );
			if ( 'per_listing' === $paid_submission_type ) {
				$per_listing_expire_days = absint( amsteam_get_option( 'per_listing_expire_days', 0 ) );
				if ( 1 === $per_listing_expire_days && ! wp_next_scheduled( 'amsteam_per_listing_check_expire' ) ) {
					wp_schedule_event( time(), 'twicedaily', 'amsteam_per_listing_check_expire' );
				}
			}

			$enable_saved_search = absint( amsteam_get_option( 'enable_saved_search', 1 ) );
			if ( 1 === $enable_saved_search && ! wp_next_scheduled( 'amsteam_saved_search_check_result' ) ) {
				wp_schedule_event( time(), 'daily', 'amsteam_saved_search_check_result' );
			}
		}

		/**
		 * Clear scheduled cron events on plugin deactivation.
		 *
		 * @since 1.0.0
		 */
		public static function clear_scheduled_hook() {
			wp_clear_scheduled_hook( 'amsteam_per_listing_check_expire' );
			wp_clear_scheduled_hook( 'amsteam_saved_search_check_result' );
			do_action( 'amsteam_clear_scheduled_hook' );
		}
	}
}
