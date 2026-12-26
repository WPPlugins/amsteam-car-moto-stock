<?php
/**
 * Membership Packages showcase handler ([amsteam_package]).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/package
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Package' ) ) {

	/**
	 * Class Amsteam_Package.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Package {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Package|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Package
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register shortcode filter for membership packages.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'amsteam_shortcode_amsteam_package', array( $this, 'render_packages_shortcode' ), 10, 2 );
		}

		/**
		 * Render [amsteam_package] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_packages_shortcode( $output, $atts = array() ) {
			if ( '' !== $output ) {
				return $output;
			}

			if ( 'per_package' !== (string) amsteam_get_option( 'paid_submission_type', 'no' ) ) {
				return '<div class="amsteam-account-notice is-warning"><p>' . esc_html__( 'Membership packages are not active under the current submission mode.', 'amsteam-car-moto-stock' ) . '</p></div>';
			}

			if ( class_exists( 'Amsteam_Payment' ) ) {
				Amsteam_Payment::enqueue_assets();
			}

			return amsteam_get_template_html(
				'payment/packages.php',
				array(
					'packages'     => $this->get_available_packages(),
					'atts'         => $atts,
					'is_logged_in' => is_user_logged_in(),
				)
			);
		}

		/**
		 * Collect, format, and sort visible membership packages without meta_query.
		 *
		 * @since  1.0.0
		 * @return array<int, array<string, mixed>>
		 */
		public function get_available_packages() {
			$package_ids = get_posts(
				array(
					'post_type'              => 'amsteam_package',
					'post_status'            => 'publish',
					'posts_per_page'         => 100,
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_meta_cache' => true,
					'update_post_term_cache' => false,
				)
			);

			if ( ! is_array( $package_ids ) || empty( $package_ids ) ) {
				return array();
			}

			$prefix         = AMSTEAM_METABOX_PREFIX;
			$is_logged_in   = is_user_logged_in();
			$user_id        = $is_logged_in ? get_current_user_id() : 0;
			$active_pkg_id  = $this->get_user_active_package_id( $user_id );
			$payment_url    = amsteam_get_permalink( 'payment' );
			$login_url      = amsteam_get_permalink( 'login' );
			$fallback_login = '' !== $login_url ? $login_url : wp_login_url( (string) get_permalink() );
			$packages       = array();

			foreach ( $package_ids as $raw_id ) {
				$pkg_id = absint( $raw_id );
				if ( 1 === (int) get_post_meta( $pkg_id, $prefix . 'package_visible', true ) ) {
					continue;
				}

				$is_free       = 1 === (int) get_post_meta( $pkg_id, $prefix . 'package_free', true );
				$raw_price     = (float) get_post_meta( $pkg_id, $prefix . 'package_price', true );
				$unlim_time    = 1 === (int) get_post_meta( $pkg_id, $prefix . 'package_unlimited_time', true );
				$time_unit     = max( 1, absint( get_post_meta( $pkg_id, $prefix . 'package_time_unit', true ) ) );
				$period        = (string) get_post_meta( $pkg_id, $prefix . 'package_period', true );
				$unlim_listing = 1 === (int) get_post_meta( $pkg_id, $prefix . 'package_unlimited_listing', true );
				$num_listings  = absint( get_post_meta( $pkg_id, $prefix . 'package_number_listings', true ) );
				$num_featured  = absint( get_post_meta( $pkg_id, $prefix . 'package_number_featured', true ) );

				$period_labels = array(
					'Day'   => _n( 'Day', 'Days', $time_unit, 'amsteam-car-moto-stock' ),
					'Week'  => _n( 'Week', 'Weeks', $time_unit, 'amsteam-car-moto-stock' ),
					'Month' => _n( 'Month', 'Months', $time_unit, 'amsteam-car-moto-stock' ),
					'Year'  => _n( 'Year', 'Years', $time_unit, 'amsteam-car-moto-stock' ),
				);
				$period_text   = isset( $period_labels[ $period ] ) ? $period_labels[ $period ] : $period;

				$checkout_url = $fallback_login;
				if ( $is_logged_in ) {
					$checkout_url = '' !== $payment_url
						? add_query_arg( array( 'package_id' => $pkg_id ), $payment_url )
						: '#';
				}

				$packages[] = array(
					'id'              => $pkg_id,
					'title'           => (string) get_the_title( $pkg_id ),
					'price'           => $is_free ? 0.0 : $raw_price,
					'formatted_price' => $is_free ? esc_html__( 'Free', 'amsteam-car-moto-stock' ) : amsteam_format_price( $raw_price ),
					'is_free'         => $is_free,
					'duration_text'   => $unlim_time ? esc_html__( 'Unlimited', 'amsteam-car-moto-stock' ) : $time_unit . ' ' . $period_text,
					'listings_text'   => $unlim_listing ? esc_html__( 'Unlimited', 'amsteam-car-moto-stock' ) : number_format_i18n( $num_listings ),
					'featured_count'  => $num_featured,
					'order'           => absint( get_post_meta( $pkg_id, $prefix . 'package_order', true ) ),
					'is_featured'     => 1 === (int) get_post_meta( $pkg_id, $prefix . 'package_featured', true ),
					'is_current'      => $active_pkg_id === $pkg_id,
					'checkout_url'    => $checkout_url,
				);
			}

			usort(
				$packages,
				static function ( $a, $b ) {
					return $a['order'] <=> $b['order'];
				}
			);

			return (array) apply_filters( 'amsteam_available_packages', $packages );
		}

		/**
		 * Get active non-expired package ID for a user, or 0 if none.
		 *
		 * @since  1.0.0
		 * @param  int $user_id WordPress user ID.
		 * @return int
		 */
		private function get_user_active_package_id( $user_id ) {
			if ( 0 === $user_id ) {
				return 0;
			}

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

			return absint( get_user_meta( $user_id, $prefix . 'package_id', true ) );
		}
	}
}
