<?php
/**
 * Native REST API Payment Gateways handler (Free, Wire Transfer, PayPal, Stripe).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/payment
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Payment_Gateways' ) ) {

	/**
	 * Class Amsteam_Payment_Gateways.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Payment_Gateways {

		/**
		 * Route checkout initiation to the selected gateway.
		 *
		 * @since  1.0.0
		 * @param  int                  $invoice_id Invoice post ID.
		 * @param  array<string, mixed> $item       Resolved checkout item.
		 * @param  string               $method     Gateway slug.
		 * @return array<string, string>|WP_Error
		 */
		public static function process( $invoice_id, $item, $method ) {
			switch ( $method ) {
				case 'free':
					Amsteam_Admin_Metaboxes::fulfill_paid_invoice( $invoice_id );
					self::send_payment_emails( $invoice_id, true );
					return array(
						'redirect_url' => self::get_completed_url( $invoice_id, 'completed' ),
					);

				case 'wire_transfer':
					self::send_payment_emails( $invoice_id, false );
					return array(
						'redirect_url' => self::get_completed_url( $invoice_id, 'pending' ),
					);

				case 'paypal':
					return self::process_paypal( $invoice_id, $item );

				case 'stripe':
					return self::process_stripe( $invoice_id, $item );

				default:
					$custom = apply_filters( 'amsteam_process_custom_gateway', null, $invoice_id, $item, $method );
					if ( is_array( $custom ) || is_wp_error( $custom ) ) {
						return $custom;
					}
					return new WP_Error(
						'amsteam_invalid_gateway',
						esc_html__( 'Selected payment gateway is not supported.', 'amsteam-car-moto-stock' )
					);
			}
		}

		/**
		 * Resolve ISO 4217 currency code from plugin settings.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		private static function get_currency_code() {
			$code = strtoupper( trim( (string) amsteam_get_option( 'currency_code', 'USD' ) ) );
			if ( 'CUSTOM' === $code ) {
				$custom = strtoupper( trim( (string) amsteam_get_option( 'custom_currency_code', 'USD' ) ) );
				$code   = '' !== $custom ? $custom : 'USD';
			}

			return $code;
		}

		/**
		 * Build confirmation page URL with invoice_id and status parameters.
		 *
		 * @since  1.0.0
		 * @param  int    $invoice_id Invoice post ID.
		 * @param  string $status     Status slug ('completed', 'pending', 'cancelled').
		 * @return string
		 */
		private static function get_completed_url( $invoice_id, $status ) {
			$base = amsteam_get_permalink( 'payment_completed' );
			if ( '' === $base ) {
				$base = home_url( '/' );
			}

			return add_query_arg(
				array(
					'invoice_id'     => absint( $invoice_id ),
					'payment_status' => sanitize_key( $status ),
				),
				$base
			);
		}

		/**
		 * Get PayPal REST API base URL according to configured mode.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		private static function get_paypal_api_base() {
			$mode = (string) amsteam_get_option( 'paypal_api_mode', 'sandbox' );
			return 'live' === $mode ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
		}

		/**
		 * Obtain PayPal OAuth2 access token via wp_remote_post().
		 *
		 * @since  1.0.0
		 * @return string|WP_Error
		 */
		private static function get_paypal_access_token() {
			$client_id = trim( (string) amsteam_get_option( 'paypal_client_id', '' ) );
			$secret    = trim( (string) amsteam_get_option( 'paypal_client_secret', '' ) );

			if ( '' === $client_id || '' === $secret ) {
				return new WP_Error(
					'amsteam_paypal_missing_keys',
					esc_html__( 'PayPal API credentials are not configured.', 'amsteam-car-moto-stock' )
				);
			}

			// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Standard HTTP Basic Auth header for PayPal OAuth2 REST API.
			$auth = base64_encode( $client_id . ':' . $secret );
			$res  = wp_remote_post(
				self::get_paypal_api_base() . '/v1/oauth2/token',
				array(
					'timeout' => 20,
					'headers' => array(
						'Authorization' => 'Basic ' . $auth,
						'Content-Type'  => 'application/x-www-form-urlencoded',
					),
					'body'    => array( 'grant_type' => 'client_credentials' ),
				)
			);

			if ( is_wp_error( $res ) ) {
				return $res;
			}

			$body = json_decode( wp_remote_retrieve_body( $res ), true );
			if ( empty( $body['access_token'] ) ) {
				return new WP_Error(
					'amsteam_paypal_auth_failed',
					esc_html__( 'Unable to authenticate with PayPal.', 'amsteam-car-moto-stock' )
				);
			}

			return (string) $body['access_token'];
		}

		/**
		 * Create PayPal Checkout Order (v2) and return approval redirect URL.
		 *
		 * @since  1.0.0
		 * @param  int                  $invoice_id Invoice post ID.
		 * @param  array<string, mixed> $item       Resolved checkout item.
		 * @return array<string, string>|WP_Error
		 */
		private static function process_paypal( $invoice_id, $item ) {
			$token = self::get_paypal_access_token();
			if ( is_wp_error( $token ) ) {
				return $token;
			}

			$return_url = add_query_arg(
				array(
					'amsteam_gateway' => 'paypal',
					'invoice_id'      => $invoice_id,
				),
				home_url( '/' )
			);

			$payload = array(
				'intent'              => 'CAPTURE',
				'purchase_units'      => array(
					array(
						'reference_id' => (string) $invoice_id,
						'description'  => mb_substr( (string) $item['title'], 0, 120 ),
						'amount'       => array(
							'currency_code' => self::get_currency_code(),
							'value'         => number_format( (float) $item['price'], 2, '.', '' ),
						),
					),
				),
				'application_context' => array(
					'return_url'  => $return_url,
					'cancel_url'  => self::get_completed_url( $invoice_id, 'cancelled' ),
					'user_action' => 'PAY_NOW',
				),
			);

			$res = wp_remote_post(
				self::get_paypal_api_base() . '/v2/checkout/orders',
				array(
					'timeout' => 20,
					'headers' => array(
						'Authorization' => 'Bearer ' . $token,
						'Content-Type'  => 'application/json',
					),
					'body'    => (string) wp_json_encode( $payload ),
				)
			);

			if ( is_wp_error( $res ) ) {
				return $res;
			}

			$body = json_decode( wp_remote_retrieve_body( $res ), true );
			if ( empty( $body['id'] ) || empty( $body['links'] ) || ! is_array( $body['links'] ) ) {
				return new WP_Error(
					'amsteam_paypal_order_failed',
					esc_html__( 'Unable to create PayPal payment order.', 'amsteam-car-moto-stock' )
				);
			}

			update_post_meta( $invoice_id, AMSTEAM_METABOX_PREFIX . 'invoice_trans_id', sanitize_text_field( (string) $body['id'] ) );

			foreach ( $body['links'] as $link ) {
				if ( isset( $link['rel'], $link['href'] ) && 'approve' === $link['rel'] ) {
					return array(
						'redirect_url' => esc_url_raw( (string) $link['href'] ),
					);
				}
			}

			return new WP_Error(
				'amsteam_paypal_no_link',
				esc_html__( 'PayPal approval link was not returned.', 'amsteam-car-moto-stock' )
			);
		}

		/**
		 * Create Stripe Checkout Session via REST API and return hosted URL.
		 *
		 * @since  1.0.0
		 * @param  int                  $invoice_id Invoice post ID.
		 * @param  array<string, mixed> $item       Resolved checkout item.
		 * @return array<string, string>|WP_Error
		 */
		private static function process_stripe( $invoice_id, $item ) {
			$secret_key = trim( (string) amsteam_get_option( 'stripe_secret_key', '' ) );
			if ( '' === $secret_key ) {
				return new WP_Error(
					'amsteam_stripe_missing_key',
					esc_html__( 'Stripe secret key is not configured.', 'amsteam-car-moto-stock' )
				);
			}

			$currency      = strtolower( self::get_currency_code() );
			$zero_decimals = array( 'bif', 'clp', 'djf', 'gnf', 'jpy', 'kmf', 'krw', 'mga', 'pyg', 'rwf', 'ugx', 'vnd', 'vuv', 'xaf', 'xof', 'xpf' );
			$unit_amount   = in_array( $currency, $zero_decimals, true )
				? (int) round( (float) $item['price'] )
				: (int) round( (float) $item['price'] * 100 );

			$success_url = add_query_arg(
				array(
					'amsteam_gateway' => 'stripe',
					'invoice_id'      => $invoice_id,
				),
				home_url( '/' )
			) . '&session_id={CHECKOUT_SESSION_ID}';

			$body = array(
				'mode'                                   => 'payment',
				'success_url'                            => $success_url,
				'cancel_url'                             => self::get_completed_url( $invoice_id, 'cancelled' ),
				'client_reference_id'                    => (string) $invoice_id,
				'line_items[0][price_data][currency]'    => $currency,
				'line_items[0][price_data][unit_amount]' => $unit_amount,
				'line_items[0][price_data][product_data][name]' => (string) $item['title'],
				'line_items[0][quantity]'                => 1,
			);

			$res = wp_remote_post(
				'https://api.stripe.com/v1/checkout/sessions',
				array(
					'timeout' => 20,
					'headers' => array(
						'Authorization' => 'Bearer ' . $secret_key,
					),
					'body'    => $body,
				)
			);

			if ( is_wp_error( $res ) ) {
				return $res;
			}

			$data = json_decode( wp_remote_retrieve_body( $res ), true );
			if ( empty( $data['url'] ) || empty( $data['id'] ) ) {
				$msg = isset( $data['error']['message'] )
					? sanitize_text_field( (string) $data['error']['message'] )
					: esc_html__( 'Unable to initialize Stripe Checkout session.', 'amsteam-car-moto-stock' );
				return new WP_Error( 'amsteam_stripe_error', $msg );
			}

			update_post_meta( $invoice_id, AMSTEAM_METABOX_PREFIX . 'invoice_trans_id', sanitize_text_field( (string) $data['id'] ) );

			return array(
				'redirect_url' => esc_url_raw( (string) $data['url'] ),
			);
		}

		/**
		 * Verify external gateway callback and activate paid invoice.
		 *
		 * @since  1.0.0
		 * @param  string $gateway    Gateway slug ('paypal' or 'stripe').
		 * @param  int    $invoice_id Invoice post ID.
		 * @param  string $token      PayPal order token.
		 * @param  string $session_id Stripe Checkout session ID.
		 * @return string Final payment status ('completed' or 'cancelled').
		 */
		public static function verify_return( $gateway, $invoice_id, $token = '', $session_id = '' ) {
			$prefix  = AMSTEAM_METABOX_PREFIX;
			$invoice = get_post( $invoice_id );
			if ( ! ( $invoice instanceof WP_Post ) || 'amsteam_invoice' !== $invoice->post_type ) {
				return 'cancelled';
			}

			$user_id       = get_current_user_id();
			$invoice_owner = absint( get_post_meta( $invoice_id, $prefix . 'invoice_user_id', true ) );
			if ( ! current_user_can( 'manage_options' ) && (int) $invoice->post_author !== $user_id && $invoice_owner !== $user_id ) {
				return 'cancelled';
			}

			if ( 1 === (int) get_post_meta( $invoice_id, $prefix . 'invoice_payment_status', true ) ) {
				return 'completed';
			}

			if ( 'paypal' === $gateway && '' !== $token ) {
				$access = self::get_paypal_access_token();
				if ( is_wp_error( $access ) ) {
					return 'cancelled';
				}

				$res = wp_remote_post(
					self::get_paypal_api_base() . '/v2/checkout/orders/' . rawurlencode( $token ) . '/capture',
					array(
						'timeout' => 20,
						'headers' => array(
							'Authorization' => 'Bearer ' . $access,
							'Content-Type'  => 'application/json',
						),
						'body'    => '{}',
					)
				);

				if ( ! is_wp_error( $res ) ) {
					$data = json_decode( wp_remote_retrieve_body( $res ), true );
					if ( isset( $data['status'] ) && 'COMPLETED' === $data['status'] ) {
						$capture_id = isset( $data['purchase_units'][0]['payments']['captures'][0]['id'] )
							? sanitize_text_field( (string) $data['purchase_units'][0]['payments']['captures'][0]['id'] )
							: sanitize_text_field( $token );
						update_post_meta( $invoice_id, $prefix . 'invoice_trans_id', $capture_id );
						Amsteam_Admin_Metaboxes::fulfill_paid_invoice( $invoice_id );
						self::send_payment_emails( $invoice_id, true );
						return 'completed';
					}
				}
			}

			if ( 'stripe' === $gateway && '' !== $session_id ) {
				$secret_key = trim( (string) amsteam_get_option( 'stripe_secret_key', '' ) );
				if ( '' !== $secret_key ) {
					$res = wp_remote_get(
						'https://api.stripe.com/v1/checkout/sessions/' . rawurlencode( $session_id ),
						array(
							'timeout' => 20,
							'headers' => array(
								'Authorization' => 'Bearer ' . $secret_key,
							),
						)
					);

					if ( ! is_wp_error( $res ) ) {
						$data = json_decode( wp_remote_retrieve_body( $res ), true );
						if ( isset( $data['payment_status'] ) && 'paid' === $data['payment_status'] ) {
							$intent_id = ! empty( $data['payment_intent'] )
								? sanitize_text_field( (string) $data['payment_intent'] )
								: sanitize_text_field( $session_id );
							update_post_meta( $invoice_id, $prefix . 'invoice_trans_id', $intent_id );
							Amsteam_Admin_Metaboxes::fulfill_paid_invoice( $invoice_id );
							self::send_payment_emails( $invoice_id, true );
							return 'completed';
						}
					}
				}
			}

			return 'cancelled';
		}

		/**
		 * Send admin and buyer email notifications for an invoice.
		 *
		 * @since  1.0.0
		 * @param  int  $invoice_id Invoice post ID.
		 * @param  bool $is_paid    Whether payment is already completed.
		 * @return void
		 */
		public static function send_payment_emails( $invoice_id, $is_paid ) {
			$prefix  = AMSTEAM_METABOX_PREFIX;
			$user_id = absint( get_post_meta( $invoice_id, $prefix . 'invoice_user_id', true ) );
			$item_id = absint( get_post_meta( $invoice_id, $prefix . 'invoice_item_id', true ) );
			$price   = (float) get_post_meta( $invoice_id, $prefix . 'invoice_price', true );
			$method  = (string) get_post_meta( $invoice_id, $prefix . 'invoice_payment_method', true );
			$user    = $user_id > 0 ? get_userdata( $user_id ) : false;

			$args = array(
				'invoice_id'     => (string) $invoice_id,
				'item_title'     => $item_id > 0 ? (string) get_the_title( $item_id ) : '',
				'payment_amount' => $price <= 0 ? esc_html__( 'Free', 'amsteam-car-moto-stock' ) : amsteam_format_price( $price ),
				'payment_method' => $method,
				'payment_status' => $is_paid ? esc_html__( 'Paid', 'amsteam-car-moto-stock' ) : esc_html__( 'Pending', 'amsteam-car-moto-stock' ),
				'user_name'      => $user instanceof WP_User ? $user->display_name : '',
				'user_email'     => $user instanceof WP_User ? $user->user_email : '',
				'edit_url'       => admin_url( 'post.php?post=' . $invoice_id . '&action=edit' ),
				'invoices_url'   => amsteam_get_permalink( 'my_invoices' ),
				'dashboard_url'  => amsteam_get_permalink( 'dashboard' ),
			);

			$admin_email = sanitize_email( (string) amsteam_get_option( 'email_from_address', '' ) );
			$admin_email = is_email( $admin_email ) ? $admin_email : sanitize_email( (string) get_option( 'admin_email' ) );
			amsteam_send_email( $admin_email, 'mail_admin_new_payment', $args );

			if ( $is_paid && $user instanceof WP_User ) {
				amsteam_send_email( $user->user_email, 'mail_user_payment_completed', $args );
			}
		}
	}
}
