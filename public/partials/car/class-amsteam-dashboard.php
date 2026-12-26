<?php
/**
 * User Dashboard ([amsteam_my_cars]).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Dashboard' ) ) {

	/**
	 * Class Amsteam_Dashboard.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Dashboard {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Dashboard|null
		 */
		private static $instance = null;

		/**
		 * Allowed vehicle statuses in dashboard.
		 *
		 * @var string[]
		 */
		private $allowed_statuses = array( 'publish', 'pending', 'amsteam_hidden', 'amsteam_expired' );

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Dashboard
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register hooks for user vehicle dashboard.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
			add_filter( 'amsteam_shortcode_amsteam_my_cars', array( $this, 'render_my_cars_shortcode' ), 10, 2 );
			add_action( 'wp_ajax_amsteam_my_car_action', array( $this, 'ajax_my_car_action' ) );
		}

		/**
		 * Register dashboard filter query variables so get_query_var() works natively.
		 *
		 * @since  1.0.0
		 * @param  string[] $vars Registered public query variables.
		 * @return string[]
		 */
		public function register_query_vars( $vars ) {
			$vars[] = 'car_status';
			$vars[] = 'car_search';
			return $vars;
		}

		/**
		 * Render [amsteam_my_cars] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_my_cars_shortcode( $output, $atts = array() ) {
			if ( '' !== $output ) {
				return $output;
			}

			if ( ! is_user_logged_in() ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			Amsteam_Profile::enqueue_assets();

			$user_id        = get_current_user_id();
			$raw_status     = sanitize_key( (string) get_query_var( 'car_status', 'all' ) );
			$active_status  = in_array( $raw_status, $this->allowed_statuses, true ) ? $raw_status : 'all';
			$search_keyword = sanitize_text_field( (string) get_query_var( 'car_search', '' ) );
			$per_page       = 10;
			$paged          = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );

			$query_args = array(
				'post_type'           => 'amsteam_car',
				'author'              => $user_id,
				'post_status'         => 'all' === $active_status ? $this->allowed_statuses : array( $active_status ),
				'posts_per_page'      => $per_page,
				'paged'               => $paged,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'ignore_sticky_posts' => true,
			);

			if ( '' !== $search_keyword ) {
				$query_args['s'] = $search_keyword;
			}

			$cars_query    = new WP_Query( $query_args );
			$status_counts = $this->get_user_status_counts( $user_id );

			$paid_mode = (string) amsteam_get_option( 'paid_submission_type', 'no' );

			return amsteam_get_template_html(
				'account/my-cars.php',
				array(
					'cars_query'       => $cars_query,
					'active_status'    => $active_status,
					'search_keyword'   => $search_keyword,
					'status_counts'    => $status_counts,
					'submit_url'       => amsteam_get_permalink( 'submit_car' ),
					'my_cars_url'      => amsteam_get_permalink( 'my_cars' ),
					'payment_url'      => amsteam_get_permalink( 'payment' ),
					'paid_mode'        => $paid_mode,
					'can_set_featured' => 'per_package' === $paid_mode && $this->get_user_featured_quota( $user_id ) > 0,
				)
			);
		}

		/**
		 * Count author vehicles grouped by status using shared cached dashboard stats.
		 *
		 * @since  1.0.0
		 * @param  int $user_id Author ID.
		 * @return array<string, int>
		 */
		private function get_user_status_counts( $user_id ) {
			$user_id = absint( $user_id );
			$counts  = array(
				'all'             => 0,
				'publish'         => 0,
				'pending'         => 0,
				'amsteam_hidden'  => 0,
				'amsteam_expired' => 0,
			);

			if ( 0 < $user_id && class_exists( 'Amsteam_Profile' ) ) {
				$stats = Amsteam_Profile::get_instance()->get_user_dashboard_stats( $user_id );
				if ( isset( $stats['cars'] ) && is_array( $stats['cars'] ) ) {
					$counts['all']             = isset( $stats['cars']['total'] ) ? absint( $stats['cars']['total'] ) : 0;
					$counts['publish']         = isset( $stats['cars']['publish'] ) ? absint( $stats['cars']['publish'] ) : 0;
					$counts['pending']         = isset( $stats['cars']['pending'] ) ? absint( $stats['cars']['pending'] ) : 0;
					$counts['amsteam_hidden']  = isset( $stats['cars']['amsteam_hidden'] ) ? absint( $stats['cars']['amsteam_hidden'] ) : 0;
					$counts['amsteam_expired'] = isset( $stats['cars']['amsteam_expired'] ) ? absint( $stats['cars']['amsteam_expired'] ) : 0;
				}
			}

			return $counts;
		}

		/**
		 * Handle owner actions on a vehicle (hide, show, relist, delete) via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_my_car_action() {
			check_ajax_referer( 'amsteam_my_car_action', 'nonce' );

			if ( ! is_user_logged_in() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please sign in first.', 'amsteam-car-moto-stock' ) ) );
			}

			$car_id     = isset( $_POST['car_id'] ) ? absint( wp_unslash( $_POST['car_id'] ) ) : 0;
			$car_action = isset( $_POST['car_action'] ) ? sanitize_key( wp_unslash( $_POST['car_action'] ) ) : '';
			$post       = 0 < $car_id ? get_post( $car_id ) : null;

			if ( ! ( $post instanceof WP_Post ) || 'amsteam_car' !== $post->post_type || get_current_user_id() !== (int) $post->post_author ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Vehicle not found or access denied.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( 'delete' === $car_action ) {
				wp_trash_post( $car_id );
				wp_send_json_success( array( 'message' => esc_html__( 'Vehicle moved to trash.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( 'hide' === $car_action && 'publish' === $post->post_status ) {
				wp_update_post(
					array(
						'ID'          => $car_id,
						'post_status' => 'amsteam_hidden',
					)
				);
				wp_send_json_success( array( 'message' => esc_html__( 'Vehicle has been hidden.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( 'show' === $car_action && 'amsteam_hidden' === $post->post_status ) {
				wp_update_post(
					array(
						'ID'          => $car_id,
						'post_status' => 'publish',
					)
				);
				wp_send_json_success( array( 'message' => esc_html__( 'Vehicle is now visible in catalog.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( 'relist' === $car_action && 'amsteam_expired' === $post->post_status ) {
				$auto_relist = 1 === absint( amsteam_get_option( 'auto_approved_relist', 0 ) );
				$new_status  = $auto_relist ? 'publish' : 'pending';
				wp_update_post(
					array(
						'ID'            => $car_id,
						'post_status'   => $new_status,
						'post_date'     => current_time( 'mysql' ),
						'post_date_gmt' => current_time( 'mysql', 1 ),
					)
				);
				$msg = $auto_relist
					? esc_html__( 'Vehicle relisted and published.', 'amsteam-car-moto-stock' )
					: esc_html__( 'Vehicle relisted and sent for moderation.', 'amsteam-car-moto-stock' );
				wp_send_json_success( array( 'message' => $msg ) );
			}

			if ( 'set_featured' === $car_action && 'publish' === $post->post_status ) {
				$prefix = AMSTEAM_METABOX_PREFIX;
				if ( 1 === (int) get_post_meta( $car_id, $prefix . 'car_featured', true ) ) {
					wp_send_json_error( array( 'message' => esc_html__( 'This vehicle is already featured.', 'amsteam-car-moto-stock' ) ) );
				}

				$user_id   = get_current_user_id();
				$remaining = $this->get_user_featured_quota( $user_id );
				if ( $remaining <= 0 ) {
					wp_send_json_error( array( 'message' => esc_html__( 'No featured listing slots remaining in your active package.', 'amsteam-car-moto-stock' ) ) );
				}

				$upkg_id = absint( get_user_meta( $user_id, $prefix . 'user_package_id', true ) );
				update_post_meta( $car_id, $prefix . 'car_featured', 1 );
				update_post_meta( $upkg_id, $prefix . 'user_package_number_featured', $remaining - 1 );

				wp_send_json_success( array( 'message' => esc_html__( 'Vehicle marked as Featured!', 'amsteam-car-moto-stock' ) ) );
			}

			wp_send_json_error( array( 'message' => esc_html__( 'Invalid action for current vehicle status.', 'amsteam-car-moto-stock' ) ) );
		}

		/**
		 * Get remaining featured listing slots from user's active package.
		 *
		 * @since  1.0.0
		 * @param  int $user_id WordPress user ID.
		 * @return int
		 */
		private function get_user_featured_quota( $user_id ) {
			$prefix  = AMSTEAM_METABOX_PREFIX;
			$upkg_id = absint( get_user_meta( $user_id, $prefix . 'user_package_id', true ) );
			if ( 0 === $upkg_id || 'publish' !== get_post_status( $upkg_id ) ) {
				return 0;
			}

			if ( 'suspended' === (string) get_post_meta( $upkg_id, $prefix . 'user_package_status', true ) ) {
				return 0;
			}

			$unlim_time  = 1 === (int) get_post_meta( $upkg_id, $prefix . 'user_package_unlimited_time', true );
			$expire_date = (string) get_post_meta( $upkg_id, $prefix . 'user_package_expire_date', true );
			if ( ! $unlim_time && '' !== $expire_date && strtotime( $expire_date . ' 23:59:59' ) < time() ) {
				return 0;
			}

			return absint( get_post_meta( $upkg_id, $prefix . 'user_package_number_featured', true ) );
		}
	}
}
