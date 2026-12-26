<?php
/**
 * Invisible anti-spam verification service (Google reCAPTCHA v3 & Cloudflare Turnstile).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Captcha' ) ) {

	/**
	 * Class Amsteam_Captcha.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Captcha {

		/**
		 * Get active captcha provider slug ('recaptcha_v3', 'turnstile', or 'none').
		 *
		 * @since  1.0.0
		 * @return string
		 */
		public static function get_provider() {
			$provider = (string) amsteam_get_option( 'captcha_provider', 'recaptcha_v3' );
			if ( ! in_array( $provider, array( 'recaptcha_v3', 'turnstile', 'none' ), true ) ) {
				return 'none';
			}

			return $provider;
		}

		/**
		 * Check whether captcha protection is configured and enabled for a specific form context.
		 *
		 * Supported contexts: 'login', 'register', 'reset_password', 'contact_form', 'submit_car'.
		 *
		 * @since  1.0.0
		 * @param  string $form_context Form identifier.
		 * @return bool
		 */
		public static function is_enabled_for( $form_context ) {
			$provider = self::get_provider();
			if ( 'none' === $provider ) {
				return false;
			}

			$site_key   = trim( (string) amsteam_get_option( 'captcha_site_key', '' ) );
			$secret_key = trim( (string) amsteam_get_option( 'captcha_secret_key', '' ) );

			if ( '' === $site_key || '' === $secret_key ) {
				return false;
			}

			$option_key = 'captcha_on_' . sanitize_key( $form_context );
			return 1 === absint( amsteam_get_option( $option_key, 0 ) );
		}

		/**
		 * Enqueue the active captcha provider script if not already enqueued.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function enqueue_script() {
			$provider = self::get_provider();
			$site_key = trim( (string) amsteam_get_option( 'captcha_site_key', '' ) );

			if ( 'none' === $provider || '' === $site_key ) {
				return;
			}

			if ( 'recaptcha_v3' === $provider ) {
				$api_url = add_query_arg(
					array(
						'render' => rawurlencode( $site_key ),
					),
					'https://www.google.com/recaptcha/api.js'
				);
				wp_enqueue_script(
					'amsteam-recaptcha-v3',
					esc_url_raw( $api_url ),
					array(),
					AMSTEAM_PLUGIN_VER,
					true
				);
			} elseif ( 'turnstile' === $provider ) {
				wp_enqueue_script(
					'amsteam-turnstile',
					// phpcs:ignore PluginCheck.CodeAnalysis.EnqueuedResourceOffloading.OffloadedContent -- Official Cloudflare Turnstile API script documented in readme.txt.
					'https://challenges.cloudflare.com/turnstile/v0/api.js',
					array(),
					AMSTEAM_PLUGIN_VER,
					true
				);
			}
		}

		/**
		 * Get sanitized client IP address.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		private static function get_client_ip() {
			if ( empty( $_SERVER['REMOTE_ADDR'] ) ) {
				return '';
			}

			$raw_ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
			return filter_var( $raw_ip, FILTER_VALIDATE_IP ) ? $raw_ip : '';
		}

		/**
		 * Verify submitted captcha token against the configured provider API.
		 *
		 * @since  1.0.0
		 * @param  string $token        Token received from front-end widget/API.
		 * @param  string $form_context Form identifier (e.g., 'contact_form').
		 * @return true|WP_Error
		 */
		public static function verify_token( $token, $form_context ) {
			if ( ! self::is_enabled_for( $form_context ) ) {
				return true;
			}

			$clean_token = trim( sanitize_text_field( (string) $token ) );
			if ( '' === $clean_token ) {
				return new WP_Error(
					'amsteam_captcha_missing',
					esc_html__( 'Security verification token is missing. Please refresh the page and try again.', 'amsteam-car-moto-stock' )
				);
			}

			$provider   = self::get_provider();
			$secret_key = trim( (string) amsteam_get_option( 'captcha_secret_key', '' ) );
			$client_ip  = self::get_client_ip();

			if ( 'recaptcha_v3' === $provider ) {
				return self::verify_recaptcha_v3( $clean_token, $secret_key, $client_ip, $form_context );
			}

			if ( 'turnstile' === $provider ) {
				return self::verify_turnstile( $clean_token, $secret_key, $client_ip );
			}

			return true;
		}

		/**
		 * Verify Google reCAPTCHA v3 token and score threshold.
		 *
		 * @since  1.0.0
		 * @param  string $token        Response token.
		 * @param  string $secret_key   Secret key.
		 * @param  string $client_ip    Client IP address.
		 * @param  string $form_context Expected action name.
		 * @return true|WP_Error
		 */
		private static function verify_recaptcha_v3( $token, $secret_key, $client_ip, $form_context ) {
			$body = array(
				'secret'   => $secret_key,
				'response' => $token,
			);
			if ( '' !== $client_ip ) {
				$body['remoteip'] = $client_ip;
			}

			$response = wp_remote_post(
				// phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- Official Cloudflare Turnstile server-side verification endpoint documented in readme.txt.
				'https://www.google.com/recaptcha/api/siteverify',
				array(
					'timeout' => 10,
					'body'    => $body,
				)
			);

			if ( is_wp_error( $response ) ) {
				return new WP_Error(
					'amsteam_captcha_request_failed',
					esc_html__( 'Unable to reach security verification service. Please try again later.', 'amsteam-car-moto-stock' )
				);
			}

			$data = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( ! is_array( $data ) || empty( $data['success'] ) ) {
				return new WP_Error(
					'amsteam_captcha_invalid',
					esc_html__( 'Security verification failed. Please try again.', 'amsteam-car-moto-stock' )
				);
			}

			if ( ! empty( $data['action'] ) && sanitize_key( (string) $data['action'] ) !== sanitize_key( $form_context ) ) {
				return new WP_Error(
					'amsteam_captcha_action_mismatch',
					esc_html__( 'Security action mismatch. Please reload the page and try again.', 'amsteam-car-moto-stock' )
				);
			}

			$min_score = (float) amsteam_get_option( 'recaptcha_v3_score', 0.5 );
			$score     = isset( $data['score'] ) ? (float) $data['score'] : 0.0;

			if ( $score < $min_score ) {
				return new WP_Error(
					'amsteam_captcha_low_score',
					esc_html__( 'Your request was flagged by automated spam protection. Please try again.', 'amsteam-car-moto-stock' )
				);
			}

			return true;
		}

		/**
		 * Verify Cloudflare Turnstile token.
		 *
		 * @since  1.0.0
		 * @param  string $token      Response token.
		 * @param  string $secret_key Secret key.
		 * @param  string $client_ip  Client IP address.
		 * @return true|WP_Error
		 */
		private static function verify_turnstile( $token, $secret_key, $client_ip ) {
			$body = array(
				'secret'   => $secret_key,
				'response' => $token,
			);
			if ( '' !== $client_ip ) {
				$body['remoteip'] = $client_ip;
			}

			$response = wp_remote_post(
				// phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- Official Cloudflare Turnstile server-side verification endpoint documented in readme.txt.
				'https://challenges.cloudflare.com/turnstile/v0/siteverify',
				array(
					'timeout' => 10,
					'body'    => $body,
				)
			);

			if ( is_wp_error( $response ) ) {
				return new WP_Error(
					'amsteam_captcha_request_failed',
					esc_html__( 'Unable to reach security verification service. Please try again later.', 'amsteam-car-moto-stock' )
				);
			}

			$data = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( ! is_array( $data ) || empty( $data['success'] ) ) {
				return new WP_Error(
					'amsteam_captcha_invalid',
					esc_html__( 'Security verification failed. Please try again.', 'amsteam-car-moto-stock' )
				);
			}

			return true;
		}
	}
}
