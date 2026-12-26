<?php
/**
 * Front-end Checkout and Payment Completion handler ([amsteam_payment], [amsteam_payment_completed]).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/payment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Payment' ) ) {

	/**
	 * Class Amsteam_Payment.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Payment {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Payment|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Payment
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register query vars, shortcode filters, AJAX checkout, and gateway return hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
			add_filter( 'amsteam_shortcode_amsteam_payment', array( $this, 'render_payment_shortcode' ), 10, 2 );
			add_filter( 'amsteam_shortcode_amsteam_payment_completed', array( $this, 'render_completed_shortcode' ), 10, 2 );

			add_action( 'wp_ajax_amsteam_process_payment', array( $this, 'ajax_process_payment' ) );
			add_action( 'template_redirect', array( $this, 'handle_gateway_return' ) );
		}

		/**
		 * Register checkout and gateway return query variables.
		 *
		 * @since  1.0.0
		 * @param  string[] $vars Registered public query variables.
		 * @return string[]
		 */
		public function register_query_vars( $vars ) {
			$custom = array( 'package_id', 'car_id', 'upgrade', 'invoice_id', 'payment_status', 'amsteam_gateway', 'token', 'session_id' );
			foreach ( $custom as $var ) {
				if ( ! in_array( $var, $vars, true ) ) {
					$vars[] = $var;
				}
			}

			return $vars;
		}

		/**
		 * Enqueue checkout stylesheet and script.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function enqueue_assets() {
			$min_css = 1 === absint( amsteam_get_option( 'enable_min_css', 0 ) ) ? '.min' : '';
			$min_js  = 1 === absint( amsteam_get_option( 'enable_min_js', 0 ) ) ? '.min' : '';

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'account-css',
				AMSTEAM_PLUGIN_URL . 'public/assets/css/account' . $min_css . '.css',
				array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'payment-css',
				AMSTEAM_PLUGIN_URL . 'public/assets/css/payment' . $min_css . '.css',
				array( AMSTEAM_PLUGIN_PREFIX . 'account-css' ),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			wp_enqueue_script(
				AMSTEAM_PLUGIN_PREFIX . 'payment-js',
				AMSTEAM_PLUGIN_URL . 'public/assets/js/amsteam-payment' . $min_js . '.js',
				array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' ),
				AMSTEAM_PLUGIN_VER,
				true
			);

			wp_localize_script(
				AMSTEAM_PLUGIN_PREFIX . 'payment-js',
				'amsteam_payment_vars',
				array(
					'ajax_url'           => defined( 'AMSTEAM_AJAX_URL' ) ? AMSTEAM_AJAX_URL : admin_url( 'admin-ajax.php', 'relative' ),
					'err_terms_required' => esc_html__( 'You must agree to the Payment Terms & Conditions.', 'amsteam-car-moto-stock' ),
					'err_method_req'     => esc_html__( 'Please select a payment method.', 'amsteam-car-moto-stock' ),
				)
			);
		}

		/**
		 * Render [amsteam_payment] checkout shortcode.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_payment_shortcode( $output, $atts = array() ) {
			if ( '' !== $output ) {
				return $output;
			}

			if ( ! is_user_logged_in() ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			self::enqueue_assets();
			$item = $this->resolve_checkout_item(
				absint( get_query_var( 'package_id', 0 ) ),
				absint( get_query_var( 'car_id', 0 ) ),
				1 === absint( get_query_var( 'upgrade', 0 ) ),
				get_current_user_id()
			);

			return amsteam_get_template_html(
				'payment/payment.php',
				array(
					'item'          => $item,
					'gateways'      => $this->get_enabled_gateways( is_array( $item ) && ! empty( $item['is_free'] ) ),
					'terms_page_id' => absint( amsteam_get_option( 'payment_terms_page_id', 0 ) ),
					'atts'          => $atts,
				)
			);
		}

		/**
		 * Render [amsteam_payment_completed] confirmation shortcode.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_completed_shortcode( $output, $atts = array() ) {
			if ( '' !== $output ) {
				return $output;
			}

			if ( ! is_user_logged_in() ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			self::enqueue_assets();
			$invoice_id = absint( get_query_var( 'invoice_id', 0 ) );
			$status_arg = sanitize_key( (string) get_query_var( 'payment_status', '' ) );
			$invoice    = $invoice_id > 0 ? get_post( $invoice_id ) : null;
			$user_id    = get_current_user_id();
			$prefix     = AMSTEAM_METABOX_PREFIX;

			if ( ! ( $invoice instanceof WP_Post ) || 'amsteam_invoice' !== $invoice->post_type ) {
				$invoice = null;
			} elseif ( ! current_user_can( 'manage_options' ) && (int) $invoice->post_author !== $user_id && absint( get_post_meta( $invoice_id, $prefix . 'invoice_user_id', true ) ) !== $user_id ) {
				$invoice = null;
			}

			return amsteam_get_template_html(
				'payment/payment-completed.php',
				array(
					'invoice'    => $invoice,
					'status_arg' => $status_arg,
					'atts'       => $atts,
				)
			);
		}

		/**
		 * Resolve checkout item details from package_id or car_id + upgrade flag.
		 *
		 * @since  1.0.0
		 * @param  int  $package_id Package post ID.
		 * @param  int  $car_id     Car post ID.
		 * @param  bool $is_upgrade Whether upgrading listing to Featured.
		 * @param  int  $user_id    Current user ID.
		 * @return array<string, mixed>|null
		 */
		public function resolve_checkout_item( $package_id, $car_id, $is_upgrade, $user_id ) {
			$paid_mode = (string) amsteam_get_option( 'paid_submission_type', 'no' );
			$prefix    = AMSTEAM_METABOX_PREFIX;

			if ( 'per_package' === $paid_mode && $package_id > 0 && 'amsteam_package' === get_post_type( $package_id ) && 'publish' === get_post_status( $package_id ) ) {
				if ( 1 === (int) get_post_meta( $package_id, $prefix . 'package_visible', true ) ) {
					return null;
				}
				$is_free = 1 === (int) get_post_meta( $package_id, $prefix . 'package_free', true );
				$price   = $is_free ? 0.0 : (float) get_post_meta( $package_id, $prefix . 'package_price', true );

				return array(
					'payment_type'    => 'package',
					'type_label'      => esc_html__( 'Membership Package', 'amsteam-car-moto-stock' ),
					'item_id'         => $package_id,
					'title'           => (string) get_the_title( $package_id ),
					'price'           => $price,
					'formatted_price' => $price <= 0 ? esc_html__( 'Free', 'amsteam-car-moto-stock' ) : amsteam_format_price( $price ),
					'is_free'         => $price <= 0,
				);
			}

			if ( 'per_listing' === $paid_mode && $car_id > 0 && 'amsteam_car' === get_post_type( $car_id ) ) {
				$car_post = get_post( $car_id );
				if ( ! ( $car_post instanceof WP_Post ) || ( (int) $car_post->post_author !== $user_id && ! current_user_can( 'manage_options' ) ) ) {
					return null;
				}

				if ( $is_upgrade ) {
					$price = (float) amsteam_get_option( 'price_featured_listing', 5 );
					return array(
						'payment_type'    => 'upgrade_featured',
						'type_label'      => esc_html__( 'Upgrade to Featured', 'amsteam-car-moto-stock' ),
						'item_id'         => $car_id,
						'title'           => (string) get_the_title( $car_id ),
						'price'           => $price,
						'formatted_price' => $price <= 0 ? esc_html__( 'Free', 'amsteam-car-moto-stock' ) : amsteam_format_price( $price ),
						'is_free'         => $price <= 0,
					);
				}

				$price = (float) amsteam_get_option( 'price_per_listing', 10 );
				return array(
					'payment_type'    => 'listing',
					'type_label'      => esc_html__( 'Single Vehicle Listing', 'amsteam-car-moto-stock' ),
					'item_id'         => $car_id,
					'title'           => (string) get_the_title( $car_id ),
					'price'           => $price,
					'formatted_price' => $price <= 0 ? esc_html__( 'Free', 'amsteam-car-moto-stock' ) : amsteam_format_price( $price ),
					'is_free'         => $price <= 0,
				);
			}

			return null;
		}

		/**
		 * Get enabled payment gateways for checkout UI.
		 *
		 * @since  1.0.0
		 * @param  bool $is_free Whether order total is zero.
		 * @return array<string, array<string, string>>
		 */
		public function get_enabled_gateways( $is_free = false ) {
			if ( $is_free ) {
				return array(
					'free' => array(
						'label'       => esc_html__( 'Free Activation', 'amsteam-car-moto-stock' ),
						'description' => esc_html__( 'No payment required. Your package or listing will be activated immediately.', 'amsteam-car-moto-stock' ),
					),
				);
			}

			$gateways = array();
			if ( 1 === absint( amsteam_get_option( 'enable_paypal', 0 ) ) ) {
				$gateways['paypal'] = array(
					'label'       => esc_html__( 'PayPal', 'amsteam-car-moto-stock' ),
					'description' => esc_html__( 'Pay securely via your PayPal account or debit/credit card.', 'amsteam-car-moto-stock' ),
				);
			}
			if ( 1 === absint( amsteam_get_option( 'enable_stripe', 0 ) ) ) {
				$gateways['stripe'] = array(
					'label'       => esc_html__( 'Credit / Debit Card (Stripe)', 'amsteam-car-moto-stock' ),
					'description' => esc_html__( 'Fast and secure credit/debit card checkout via Stripe.', 'amsteam-car-moto-stock' ),
				);
			}
			if ( 1 === absint( amsteam_get_option( 'enable_wire_transfer', 1 ) ) ) {
				$gateways['wire_transfer'] = array(
					'label'       => esc_html__( 'Bank / Wire Transfer', 'amsteam-car-moto-stock' ),
					'description' => wp_kses_post( (string) amsteam_get_option( 'wire_transfer_instructions', '' ) ),
				);
			}

			return (array) apply_filters( 'amsteam_payment_gateways', $gateways );
		}

		/**
		 * Create invoice and initiate gateway checkout via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_process_payment() {
			check_ajax_referer( 'amsteam_process_payment', 'nonce' );

			if ( ! is_user_logged_in() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please sign in first.', 'amsteam-car-moto-stock' ) ) );
			}

			$terms_page_id = absint( amsteam_get_option( 'payment_terms_page_id', 0 ) );
			if ( $terms_page_id > 0 && empty( $_POST['agree_terms'] ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'You must agree to the Payment Terms & Conditions.', 'amsteam-car-moto-stock' ) ) );
			}

			$user_id    = get_current_user_id();
			$package_id = isset( $_POST['package_id'] ) ? absint( wp_unslash( $_POST['package_id'] ) ) : 0;
			$car_id     = isset( $_POST['car_id'] ) ? absint( wp_unslash( $_POST['car_id'] ) ) : 0;
			$is_upgrade = isset( $_POST['upgrade'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['upgrade'] ) );
			$method     = isset( $_POST['payment_method'] ) ? sanitize_key( wp_unslash( $_POST['payment_method'] ) ) : '';

			$item = $this->resolve_checkout_item( $package_id, $car_id, $is_upgrade, $user_id );
			if ( ! is_array( $item ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Invalid checkout item or access denied.', 'amsteam-car-moto-stock' ) ) );
			}

			$gateways = $this->get_enabled_gateways( ! empty( $item['is_free'] ) );
			if ( '' === $method || ! isset( $gateways[ $method ] ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please select a valid payment method.', 'amsteam-car-moto-stock' ) ) );
			}

			$invoice_id = $this->create_invoice( $user_id, $item, $method );
			if ( $invoice_id <= 0 ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Unable to create invoice. Please try again.', 'amsteam-car-moto-stock' ) ) );
			}

			$result = Amsteam_Payment_Gateways::process( $invoice_id, $item, $method );
			if ( is_wp_error( $result ) ) {
				wp_send_json_error( array( 'message' => $result->get_error_message() ) );
			}

			wp_send_json_success( $result );
		}

		/**
		 * Create an unpaid invoice post record for tracking checkout.
		 *
		 * @since  1.0.0
		 * @param  int                  $user_id Buyer user ID.
		 * @param  array<string, mixed> $item    Resolved checkout item.
		 * @param  string               $method  Gateway key.
		 * @return int Invoice post ID or 0 on failure.
		 */
		private function create_invoice( $user_id, $item, $method ) {
			$prefix     = AMSTEAM_METABOX_PREFIX;
			$invoice_id = wp_insert_post(
				array(
					'post_title'  => sprintf( '%1$s — %2$s', $item['type_label'], $item['title'] ),
					'post_type'   => 'amsteam_invoice',
					'post_status' => 'publish',
					'post_author' => $user_id,
				),
				true
			);

			if ( is_wp_error( $invoice_id ) || ! $invoice_id ) {
				return 0;
			}

			$invoice_id = (int) $invoice_id;
			wp_update_post(
				array(
					'ID'         => $invoice_id,
					'post_title' => sprintf( '#%1$d — %2$s', $invoice_id, $item['title'] ),
				)
			);

			update_post_meta( $invoice_id, $prefix . 'invoice_user_id', $user_id );
			update_post_meta( $invoice_id, $prefix . 'invoice_item_id', absint( $item['item_id'] ) );
			update_post_meta( $invoice_id, $prefix . 'invoice_payment_type', (string) $item['payment_type'] );
			update_post_meta( $invoice_id, $prefix . 'invoice_price', (string) $item['price'] );
			update_post_meta( $invoice_id, $prefix . 'invoice_payment_method', $method );
			update_post_meta( $invoice_id, $prefix . 'invoice_payment_status', 0 );

			return $invoice_id;
		}

		/**
		 * Verify external payment gateway return parameters and finalize invoice.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function handle_gateway_return() {
			$gateway    = sanitize_key( (string) get_query_var( 'amsteam_gateway', '' ) );
			$invoice_id = absint( get_query_var( 'invoice_id', 0 ) );

			if ( '' === $gateway || 0 === $invoice_id || ! is_user_logged_in() ) {
				return;
			}

			$invoice = get_post( $invoice_id );
			$user_id = get_current_user_id();
			$prefix  = AMSTEAM_METABOX_PREFIX;

			if ( ! ( $invoice instanceof WP_Post ) || 'amsteam_invoice' !== $invoice->post_type ) {
				return;
			}

			if ( ! current_user_can( 'manage_options' ) && (int) $invoice->post_author !== $user_id && absint( get_post_meta( $invoice_id, $prefix . 'invoice_user_id', true ) ) !== $user_id ) {
				return;
			}

			$completed_url = amsteam_get_permalink( 'payment_completed' );
			if ( '' === $completed_url ) {
				$completed_url = home_url( '/' );
			}

			$status = Amsteam_Payment_Gateways::verify_return(
				$gateway,
				$invoice_id,
				sanitize_text_field( (string) get_query_var( 'token', '' ) ),
				sanitize_text_field( (string) get_query_var( 'session_id', '' ) )
			);

			wp_safe_redirect(
				add_query_arg(
					array(
						'invoice_id'     => $invoice_id,
						'payment_status' => $status,
					),
					$completed_url
				)
			);
			exit;
		}
	}
}
