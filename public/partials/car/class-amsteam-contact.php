<?php
/**
 * AJAX Contact Seller / Manager / Dealership form handler.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Contact' ) ) {

	/**
	 * Class Amsteam_Contact.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Contact {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Contact|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Contact
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register AJAX hooks for contact forms.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_action( 'wp_ajax_amsteam_send_contact_message', array( $this, 'ajax_send_contact_message' ) );
			add_action( 'wp_ajax_nopriv_amsteam_send_contact_message', array( $this, 'ajax_send_contact_message' ) );
		}

		/**
		 * Resolve recipient email, seller name, listing title, and listing URL from form context.
		 *
		 * @since  1.0.0
		 * @param  int $car_id     Vehicle post ID.
		 * @param  int $manager_id Manager post ID.
		 * @param  int $dealer_id  Dealer term ID.
		 * @return array<string, string>|WP_Error
		 */
		private function resolve_target( $car_id, $manager_id, $dealer_id ) {
			$admin_email = (string) amsteam_get_option( 'email_from_address', '' );
			if ( ! is_email( $admin_email ) ) {
				$admin_email = (string) get_option( 'admin_email' );
			}

			if ( $car_id > 0 && 'amsteam_car' === get_post_type( $car_id ) ) {
				$seller = amsteam_get_car_seller_info( $car_id );
				$email  = ! empty( $seller['email'] ) && is_email( $seller['email'] ) ? $seller['email'] : $admin_email;
				$name   = ! empty( $seller['name'] ) ? $seller['name'] : get_bloginfo( 'name' );

				return array(
					'recipient_email' => $email,
					'seller_name'     => $name,
					'listing_title'   => (string) get_the_title( $car_id ),
					'listing_url'     => (string) get_permalink( $car_id ),
				);
			}

			if ( $manager_id > 0 && 'amsteam_manager' === get_post_type( $manager_id ) ) {
				$prefix = AMSTEAM_METABOX_PREFIX;
				$email  = (string) get_post_meta( $manager_id, $prefix . 'manager_email', true );
				if ( ! is_email( $email ) ) {
					$user_id = absint( get_post_meta( $manager_id, $prefix . 'manager_user_id', true ) );
					$user    = $user_id > 0 ? get_userdata( $user_id ) : false;
					$email   = ( $user && is_email( $user->user_email ) ) ? $user->user_email : $admin_email;
				}

				return array(
					'recipient_email' => $email,
					'seller_name'     => (string) get_the_title( $manager_id ),
					'listing_title'   => (string) get_the_title( $manager_id ),
					'listing_url'     => (string) get_permalink( $manager_id ),
				);
			}

			if ( $dealer_id > 0 ) {
				$term = get_term( $dealer_id, 'amsteam_dealer' );
				if ( $term && ! is_wp_error( $term ) ) {
					$email = (string) get_term_meta( $dealer_id, 'amsteam_dealer_email', true );
					if ( ! is_email( $email ) ) {
						$email = $admin_email;
					}
					$term_link = get_term_link( $term );

					return array(
						'recipient_email' => $email,
						'seller_name'     => (string) $term->name,
						'listing_title'   => (string) $term->name,
						'listing_url'     => is_wp_error( $term_link ) ? home_url( '/' ) : (string) $term_link,
					);
				}
			}

			return new WP_Error(
				'amsteam_invalid_contact_target',
				esc_html__( 'Unable to determine message recipient.', 'amsteam-car-moto-stock' )
			);
		}

		/**
		 * Process contact form submission via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_send_contact_message() {
			check_ajax_referer( 'amsteam_contact_seller', 'nonce' );

			// 1. Honeypot anti-spam trap.
			$honeypot = isset( $_POST['amsteam_website_hp'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['amsteam_website_hp'] ) ) ) : '';
			if ( '' !== $honeypot ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Spam protection triggered. Please try again.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			// 2. Invisible Captcha verification (Google reCAPTCHA v3 / Cloudflare Turnstile).
			$captcha_token = isset( $_POST['captcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['captcha_token'] ) ) : '';
			$captcha_check = Amsteam_Captcha::verify_token( $captcha_token, 'contact_form' );
			if ( is_wp_error( $captcha_check ) ) {
				wp_send_json_error(
					array(
						'message' => $captcha_check->get_error_message(),
					)
				);
			}

			// 3. Sanitize and validate form fields.
			$sender_name  = isset( $_POST['sender_name'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['sender_name'] ) ) ) : '';
			$sender_email = isset( $_POST['sender_email'] ) ? trim( sanitize_email( wp_unslash( $_POST['sender_email'] ) ) ) : '';
			$sender_phone = isset( $_POST['sender_phone'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['sender_phone'] ) ) ) : '';
			$message      = isset( $_POST['message'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) ) : '';

			if ( '' === $sender_name || mb_strlen( $sender_name ) < 2 ) {
				wp_send_json_error(
					array(
						'field'   => 'sender_name',
						'message' => esc_html__( 'Please enter your name.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			if ( '' === $sender_email || ! is_email( $sender_email ) ) {
				wp_send_json_error(
					array(
						'field'   => 'sender_email',
						'message' => esc_html__( 'Please enter a valid email address.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			if ( '' === $message || mb_strlen( $message ) < 5 ) {
				wp_send_json_error(
					array(
						'field'   => 'message',
						'message' => esc_html__( 'Please enter your message (at least 5 characters).', 'amsteam-car-moto-stock' ),
					)
				);
			}

			// 4. Resolve recipient context.
			$car_id     = isset( $_POST['car_id'] ) ? absint( wp_unslash( $_POST['car_id'] ) ) : 0;
			$manager_id = isset( $_POST['manager_id'] ) ? absint( wp_unslash( $_POST['manager_id'] ) ) : 0;
			$dealer_id  = isset( $_POST['dealer_id'] ) ? absint( wp_unslash( $_POST['dealer_id'] ) ) : 0;

			$target = $this->resolve_target( $car_id, $manager_id, $dealer_id );
			if ( is_wp_error( $target ) ) {
				wp_send_json_error(
					array(
						'message' => $target->get_error_message(),
					)
				);
			}

			// 5. Prepare placeholders and send email via core email helper.
			$safe_reply_name = str_replace( array( "\r", "\n" ), '', $sender_name );
			$headers         = array(
				'Reply-To: ' . $safe_reply_name . ' <' . $sender_email . '>',
			);

			$bcc_email = apply_filters( 'amsteam_contact_email_bcc', '' );
			if ( '' !== $bcc_email && is_email( $bcc_email ) ) {
				$headers[] = 'Bcc: ' . $bcc_email;
			}

			$email_args = array(
				'seller_name'   => $target['seller_name'],
				'sender_name'   => $sender_name,
				'sender_email'  => $sender_email,
				'sender_phone'  => '' !== $sender_phone ? $sender_phone : '&ndash;',
				'message'       => nl2br( esc_html( $message ) ),
				'listing_title' => $target['listing_title'],
				'listing_url'   => $target['listing_url'],
			);

			$sent = amsteam_send_email( $target['recipient_email'], 'mail_contact_seller', $email_args, $headers );

			if ( ! $sent ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Failed to send your message. Please try again later or contact the seller by phone.', 'amsteam-car-moto-stock' ),
					)
				);
			}

			wp_send_json_success(
				array(
					'message' => esc_html__( 'Your message has been sent successfully. The seller will contact you shortly.', 'amsteam-car-moto-stock' ),
				)
			);
		}
	}
}
