<?php
/**
 * Front-end Login, Registration, and Password Reset handler.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Login_Register' ) ) {

	/**
	 * Class Amsteam_Login_Register.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Login_Register {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Login_Register|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Login_Register
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register shortcode filters and AJAX authentication hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'amsteam_shortcode_amsteam_login', array( $this, 'render_login_shortcode' ), 10, 2 );
			add_filter( 'amsteam_shortcode_amsteam_register', array( $this, 'render_register_shortcode' ), 10, 2 );

			add_action( 'wp_ajax_nopriv_amsteam_ajax_login', array( $this, 'ajax_login' ) );
			add_action( 'wp_ajax_nopriv_amsteam_ajax_register', array( $this, 'ajax_register' ) );
			add_action( 'wp_ajax_nopriv_amsteam_ajax_lost_password', array( $this, 'ajax_lost_password' ) );
		}

		/**
		 * Enqueue account CSS, JS, and active Captcha scripts.
		 *
		 * @since  1.0.0
		 * @param  string[] $captcha_contexts Captcha contexts used in rendered form.
		 * @return void
		 */
		public static function enqueue_assets( $captcha_contexts = array( 'login', 'register', 'reset_password' ) ) {
			$min_css = 1 === absint( amsteam_get_option( 'enable_min_css', 0 ) ) ? '.min' : '';
			$min_js  = 1 === absint( amsteam_get_option( 'enable_min_js', 0 ) ) ? '.min' : '';

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'account-css',
				AMSTEAM_PLUGIN_URL . 'public/assets/css/account' . $min_css . '.css',
				array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			wp_enqueue_script(
				AMSTEAM_PLUGIN_PREFIX . 'account-js',
				AMSTEAM_PLUGIN_URL . 'public/assets/js/amsteam-account' . $min_js . '.js',
				array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' ),
				AMSTEAM_PLUGIN_VER,
				true
			);

			$active_contexts = array();
			if ( class_exists( 'Amsteam_Captcha' ) ) {
				foreach ( $captcha_contexts as $ctx ) {
					if ( Amsteam_Captcha::is_enabled_for( $ctx ) ) {
						$active_contexts[] = $ctx;
					}
				}
				if ( ! empty( $active_contexts ) ) {
					Amsteam_Captcha::enqueue_script();
				}
			}

			wp_localize_script(
				AMSTEAM_PLUGIN_PREFIX . 'account-js',
				'amsteam_account_vars',
				array(
					'ajax_url'           => defined( 'AMSTEAM_AJAX_URL' ) ? AMSTEAM_AJAX_URL : admin_url( 'admin-ajax.php', 'relative' ),
					'captcha_provider'   => ! empty( $active_contexts ) ? Amsteam_Captcha::get_provider() : 'none',
					'captcha_site_key'   => ! empty( $active_contexts ) ? trim( (string) amsteam_get_option( 'captcha_site_key', '' ) ) : '',
					'captcha_contexts'   => $active_contexts,
					'err_login_required' => esc_html__( 'Please enter your username or email and password.', 'amsteam-car-moto-stock' ),
					'err_email_invalid'  => esc_html__( 'Please enter a valid email address.', 'amsteam-car-moto-stock' ),
					'err_pass_required'  => esc_html__( 'Please enter a password.', 'amsteam-car-moto-stock' ),
					'err_terms_required' => esc_html__( 'You must agree to the Terms & Conditions.', 'amsteam-car-moto-stock' ),
				)
			);
		}

		/**
		 * Render [amsteam_login] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_login_shortcode( $output, $atts = array() ) {
			self::enqueue_assets( array( 'login', 'register', 'reset_password' ) );

			return amsteam_get_template_html(
				'account/login.php',
				array(
					'atts'         => $atts,
					'redirect_url' => $this->get_redirect_url(),
				)
			);
		}

		/**
		 * Render [amsteam_register] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_register_shortcode( $output, $atts = array() ) {
			self::enqueue_assets( array( 'register' ) );

			return amsteam_get_template_html(
				'account/register.php',
				array(
					'atts'         => $atts,
					'redirect_url' => $this->get_redirect_url(),
				)
			);
		}

		/**
		 * Resolve redirect URL after successful login or registration.
		 *
		 * @since  1.0.0
		 * @param  string $fallback Optional fallback URL.
		 * @return string
		 */
		public function get_redirect_url( $fallback = '' ) {
			$target = (string) amsteam_get_option( 'login_redirect_page', 'dashboard' );

			switch ( $target ) {
				case 'my_cars':
					$url = amsteam_get_permalink( 'my_cars' );
					break;

				case 'submit_car':
					$url = amsteam_get_permalink( 'submit_car' );
					break;

				case 'current':
					$url = '' !== $fallback ? $fallback : home_url( '/' );
					break;

				case 'home':
					$url = home_url( '/' );
					break;

				default:
					$url = amsteam_get_permalink( 'dashboard' );
					break;
			}

			if ( '' === $url ) {
				$url = home_url( '/' );
			}

			return (string) apply_filters( 'amsteam_login_redirect_url', $url, $target );
		}

		/**
		 * Process front-end login via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_login() {
			check_ajax_referer( 'amsteam_login_action', 'nonce' );

			$honeypot = isset( $_POST['amsteam_website_hp'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['amsteam_website_hp'] ) ) ) : '';
			if ( '' !== $honeypot ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Spam protection triggered.', 'amsteam-car-moto-stock' ) ) );
			}

			$captcha_token = isset( $_POST['captcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['captcha_token'] ) ) : '';
			$captcha_check = Amsteam_Captcha::verify_token( $captcha_token, 'login' );
			if ( is_wp_error( $captcha_check ) ) {
				wp_send_json_error( array( 'message' => $captcha_check->get_error_message() ) );
			}

			$login = isset( $_POST['user_login'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['user_login'] ) ) ) : '';
			// Validate password as a bounded string without altering valid credential characters.
			$password_filter_options = array(
				'options' => array(
					'regexp' => '/\A.{0,4096}\z/s',
				),
			);
			$password                = filter_input( INPUT_POST, 'user_password', FILTER_VALIDATE_REGEXP, $password_filter_options );
			$password                = is_string( $password ) ? $password : '';
			$remember                = isset( $_POST['rememberme'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['rememberme'] ) );

			$current = isset( $_POST['current_url'] ) ? esc_url_raw( wp_unslash( $_POST['current_url'] ) ) : '';

			if ( '' === $login || '' === $password ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please enter your username or email and password.', 'amsteam-car-moto-stock' ) ) );
			}

			$user = wp_signon(
				array(
					'user_login'    => $login,
					'user_password' => $password,
					'remember'      => $remember,
				),
				is_ssl()
			);

			if ( is_wp_error( $user ) ) {
				wp_send_json_error( array( 'message' => wp_strip_all_tags( $user->get_error_message() ) ) );
			}

			wp_send_json_success(
				array(
					'message'      => esc_html__( 'Login successful! Redirecting...', 'amsteam-car-moto-stock' ),
					'redirect_url' => $this->get_redirect_url( $current ),
				)
			);
		}

		/**
		 * Process front-end user or manager registration via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_register() {
			check_ajax_referer( 'amsteam_register_action', 'nonce' );

			if ( 1 !== absint( amsteam_get_option( 'enable_register_tab', 1 ) ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'User registration is currently disabled.', 'amsteam-car-moto-stock' ) ) );
			}

			$honeypot = isset( $_POST['amsteam_website_hp'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['amsteam_website_hp'] ) ) ) : '';
			if ( '' !== $honeypot ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Spam protection triggered.', 'amsteam-car-moto-stock' ) ) );
			}

			$captcha_token = isset( $_POST['captcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['captcha_token'] ) ) : '';
			$captcha_check = Amsteam_Captcha::verify_token( $captcha_token, 'register' );
			if ( is_wp_error( $captcha_check ) ) {
				wp_send_json_error( array( 'message' => $captcha_check->get_error_message() ) );
			}

			$terms_page_id = absint( amsteam_get_option( 'terms_conditions_page_id', 0 ) );
			if ( $terms_page_id > 0 && empty( $_POST['agree_terms'] ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'You must agree to the Terms & Conditions.', 'amsteam-car-moto-stock' ) ) );
			}

			$username     = isset( $_POST['user_login'] ) ? sanitize_user( wp_unslash( $_POST['user_login'] ), true ) : '';
			$email        = isset( $_POST['user_email'] ) ? trim( sanitize_email( wp_unslash( $_POST['user_email'] ) ) ) : '';
			$account_type = isset( $_POST['account_type'] ) ? sanitize_key( wp_unslash( $_POST['account_type'] ) ) : 'customer';

			if ( '' === $username || ! validate_username( $username ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please enter a valid username.', 'amsteam-car-moto-stock' ) ) );
			}
			if ( '' === $email || ! is_email( $email ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please enter a valid email address.', 'amsteam-car-moto-stock' ) ) );
			}

			$user_id = register_new_user( $username, $email );
			if ( is_wp_error( $user_id ) ) {
				wp_send_json_error( array( 'message' => wp_strip_all_tags( $user_id->get_error_message() ) ) );
			}

			$allow_manager = 1 === absint( amsteam_get_option( 'enable_manager_registration', 1 ) );
			if ( 'manager' === $account_type && $allow_manager && post_type_exists( 'amsteam_manager' ) ) {
				$auto_approve = 1 === absint( amsteam_get_option( 'auto_approve_manager', 1 ) );
				$manager_id   = wp_insert_post(
					array(
						'post_title'  => $username,
						'post_type'   => 'amsteam_manager',
						'post_status' => $auto_approve ? 'publish' : 'pending',
						'post_author' => $user_id,
					)
				);

				if ( $manager_id && ! is_wp_error( $manager_id ) ) {
					$prefix = AMSTEAM_METABOX_PREFIX;
					update_post_meta( $manager_id, $prefix . 'manager_user_id', $user_id );
					update_post_meta( $manager_id, $prefix . 'manager_email', $email );
					update_user_meta( $user_id, $prefix . 'author_manager_id', $manager_id );

					$admin_email = sanitize_email( (string) amsteam_get_option( 'email_from_address', '' ) );
					if ( ! is_email( $admin_email ) ) {
						$admin_email = sanitize_email( (string) get_option( 'admin_email' ) );
					}
					amsteam_send_email(
						$admin_email,
						'mail_admin_new_manager',
						array(
							'manager_name' => $username,
							'user_email'   => $email,
							'edit_url'     => admin_url( 'post.php?post=' . $manager_id . '&action=edit' ),
						)
					);
				}
			}

			wp_send_json_success(
				array(
					'message'      => esc_html__( 'Registration complete! Please check your email for the confirmation link to set your password.', 'amsteam-car-moto-stock' ),
					'redirect_url' => '',
				)
			);
		}

		/**
		 * Process lost password request via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_lost_password() {
			check_ajax_referer( 'amsteam_lost_password_action', 'nonce' );

			$honeypot = isset( $_POST['amsteam_website_hp'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['amsteam_website_hp'] ) ) ) : '';
			if ( '' !== $honeypot ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Spam protection triggered.', 'amsteam-car-moto-stock' ) ) );
			}

			$captcha_token = isset( $_POST['captcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['captcha_token'] ) ) : '';
			$captcha_check = Amsteam_Captcha::verify_token( $captcha_token, 'reset_password' );
			if ( is_wp_error( $captcha_check ) ) {
				wp_send_json_error( array( 'message' => $captcha_check->get_error_message() ) );
			}

			$login = isset( $_POST['user_login'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['user_login'] ) ) ) : '';
			if ( '' === $login ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please enter your username or email address.', 'amsteam-car-moto-stock' ) ) );
			}

			$result = retrieve_password( $login );
			if ( is_wp_error( $result ) ) {
				wp_send_json_error( array( 'message' => wp_strip_all_tags( $result->get_error_message() ) ) );
			}

			wp_send_json_success(
				array(
					'message' => esc_html__( 'Password reset link has been sent to your email address.', 'amsteam-car-moto-stock' ),
				)
			);
		}
	}
}
