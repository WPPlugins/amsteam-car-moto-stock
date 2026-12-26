<?php
/**
 * Core Options registry, defaults, and sanitization (WoodMart-style modular architecture).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/options
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Options' ) ) {

	/**
	 * Class Amsteam_Options.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Options {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Options|null
		 */
		private static $instance = null;

		/**
		 * Cached configuration array.
		 *
		 * @var array|null
		 */
		private $config = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Options
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Initialize admin options hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_action( 'admin_menu', array( $this, 'register_options_page' ), 20 );
			add_action( 'admin_init', array( $this, 'register_settings' ) );
			add_action( 'admin_init', array( $this, 'handle_reset_section' ) );
			add_action( 'admin_init', array( $this, 'handle_reset_defaults' ) );
			add_action( 'admin_init', array( $this, 'handle_import_options' ) );

			add_action( 'wp_ajax_amsteam_save_options', array( $this, 'ajax_save_options' ) );
			add_action( 'wp_ajax_amsteam_reset_section', array( $this, 'ajax_reset_section' ) );
			add_action( 'wp_ajax_amsteam_reset_all', array( $this, 'ajax_reset_all' ) );
			add_action( 'wp_ajax_amsteam_import_options', array( $this, 'ajax_import_options' ) );
		}

		/**
		 * Register Options submenu page.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_options_page() {
			add_submenu_page(
				'amsteam_welcome',
				esc_html__( 'Options', 'amsteam-car-moto-stock' ),
				esc_html__( 'Options', 'amsteam-car-moto-stock' ),
				'manage_options',
				'amsteam_options',
				array( 'Amsteam_Options_Page', 'render' ),
			);
		}

		/**
		 * Register option group and sanitization callback with WordPress Settings API.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_settings() {
			register_setting(
				'amsteam_options_group',
				AMSTEAM_OPTIONS_NAME,
				array(
					'type'              => 'array',
					'sanitize_callback' => array( $this, 'sanitize_options' ),
					'default'           => $this->get_defaults(),
				)
			);
		}

		/**
		 * Load full declarative configuration of tabs, sections, and fields.
		 *
		 * @since  1.0.0
		 * @return array
		 */
		public function get_config() {
			if ( null === $this->config ) {
				$config_file = AMSTEAM_PLUGIN_DIR . 'admin/options/options-config.php';
				$base_config = file_exists( $config_file ) ? include $config_file : array();

				if ( ! is_array( $base_config ) ) {
					$base_config = array();
				}

				/**
				 * Filter Options tabs and fields configuration.
				 * Allows add-ons and themes (e.g., Highway) to register new tabs or fields.
				 *
				 * @since 1.0.0
				 * @param array $base_config Tabs configuration array.
				 */
				$this->config = (array) apply_filters( 'amsteam_options_config', $base_config );
			}

			return $this->config;
		}

		/**
		 * Extract default values for all registered fields.
		 *
		 * @since  1.0.0
		 * @return array
		 */
		public function get_defaults() {
			$defaults = array();
			$config   = $this->get_config();

			foreach ( $config as $tab ) {
				if ( empty( $tab['fields'] ) || ! is_array( $tab['fields'] ) ) {
					continue;
				}
				foreach ( $tab['fields'] as $field ) {
					if ( ! empty( $field['id'] ) && array_key_exists( 'default', $field ) ) {
						$defaults[ $field['id'] ] = $field['default'];
					}
				}
			}

			return $defaults;
		}

		/**
		 * Sanitize submitted options array based on registered field types.
		 *
		 * @since  1.0.0
		 * @param  mixed $raw_input    Raw submitted options.
		 * @param  bool  $is_full_form Whether full settings form was submitted (unchecked checkboxes become '0').
		 * @return array
		 */
		public function sanitize_options( $raw_input, $is_full_form = false ) {
			$existing = get_option( AMSTEAM_OPTIONS_NAME, array() );
			if ( ! is_array( $existing ) ) {
				$existing = array();
			}

			if ( ! is_array( $raw_input ) ) {
				return $existing;
			}

			$sanitized = $existing;
			$config    = $this->get_config();

			foreach ( $config as $tab ) {
				if ( empty( $tab['fields'] ) || ! is_array( $tab['fields'] ) ) {
					continue;
				}

				foreach ( $tab['fields'] as $field ) {
					if ( empty( $field['id'] ) ) {
						continue;
					}

					$id   = $field['id'];
					$type = isset( $field['type'] ) ? $field['type'] : 'text';

					if ( ! array_key_exists( $id, $raw_input ) ) {
						if ( $is_full_form && 'checkbox' === $type ) {
							$sanitized[ $id ] = '0';
						}
						continue;
					}

					$val = $raw_input[ $id ];

					switch ( $type ) {
						case 'switcher':
						case 'checkbox':
							$sanitized[ $id ] = ( '1' === (string) $val || 1 === $val || true === $val ) ? '1' : '0';
							break;

						case 'number':
							$sanitized[ $id ] = is_numeric( $val ) ? (string) ( $val + 0 ) : '0';
							break;

						case 'pages':
							$sanitized[ $id ] = absint( $val );
							break;

						case 'image':
							$sanitized[ $id ] = absint( $val );
							break;

						case 'email':
							$sanitized[ $id ] = sanitize_email( $val );
							break;

						case 'url':
							$sanitized[ $id ] = esc_url_raw( $val );
							break;

						case 'textarea':
							$sanitized[ $id ] = sanitize_textarea_field( $val );
							break;

						case 'editor':
							$sanitized[ $id ] = wp_kses_post( $val );
							break;

						case 'multicheck':
							$sanitized[ $id ] = is_array( $val ) ? map_deep( $val, 'sanitize_key' ) : array();
							break;

						case 'slug':
							$clean_slug       = sanitize_title( (string) $val );
							$sanitized[ $id ] = '' !== $clean_slug ? $clean_slug : (string) ( $field['default'] ?? '' );
							break;

						case 'custom_fields':
							$sanitized[ $id ] = Amsteam_Options_Custom_Fields::sanitize( $val );
							break;

						case 'sortable_sections':
							$allowed_keys = isset( $field['options'] ) && is_array( $field['options'] ) ? array_keys( $field['options'] ) : array();
							$clean_list   = array();
							if ( is_array( $val ) ) {
								foreach ( $val as $sec_key => $sec_state ) {
									$clean_key = sanitize_key( (string) $sec_key );
									if ( in_array( $clean_key, $allowed_keys, true ) ) {
										$clean_list[ $clean_key ] = ( '1' === (string) $sec_state || 1 === $sec_state ) ? '1' : '0';
									}
								}
							}
							foreach ( $allowed_keys as $req_key ) {
								if ( ! array_key_exists( $req_key, $clean_list ) ) {
									$clean_list[ $req_key ] = '1';
								}
							}
							$sanitized[ $id ] = $clean_list;
							break;

						default:
							$sanitized[ $id ] = sanitize_text_field( $val );
							break;
					}
				}
			}

			$slug_keys = array(
				'car_slug',
				'manager_slug',
				'car_type_slug',
				'car_body_slug',
				'car_make_slug',
				'car_features_slug',
				'car_status_slug',
				'car_label_slug',
				'dealer_slug',
				'car_country_slug',
				'car_state_slug',
				'car_city_slug',
				'car_neighborhood_slug',
			);

			foreach ( $slug_keys as $slug_key ) {
				$old_slug = isset( $existing[ $slug_key ] ) ? (string) $existing[ $slug_key ] : '';
				$new_slug = isset( $sanitized[ $slug_key ] ) ? (string) $sanitized[ $slug_key ] : '';
				if ( $old_slug !== $new_slug ) {
					update_option( 'amsteam_flush_rewrite_rules', 1 );
					break;
				}
			}

			return $sanitized;
		}

		/**
		 * Handle Reset Defaults button submission.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function handle_reset_defaults() {
			if ( empty( $_POST['amsteam_reset_options'] ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_reset_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_reset_nonce'] ) ), 'amsteam_reset_options_action' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			update_option( AMSTEAM_OPTIONS_NAME, $this->get_defaults() );
			update_option( 'amsteam_flush_rewrite_rules', 1 );

			wp_safe_redirect(
				add_query_arg(
					array(
						'page'          => 'amsteam_options',
						'amsteam_reset' => '1',
					),
					admin_url( 'admin.php' )
				)
			);
			exit;
		}

		/**
		 * Handle Reset Current Section button submission.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function handle_reset_section() {
			if ( empty( $_POST['amsteam_reset_section'] ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_section_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_section_nonce'] ) ), 'amsteam_reset_section_action' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$tab_id = isset( $_POST['amsteam_active_tab'] ) ? sanitize_key( wp_unslash( $_POST['amsteam_active_tab'] ) ) : '';
			$config = $this->get_config();

			if ( '' !== $tab_id && isset( $config[ $tab_id ]['fields'] ) && is_array( $config[ $tab_id ]['fields'] ) ) {
				$current = get_option( AMSTEAM_OPTIONS_NAME, array() );
				if ( ! is_array( $current ) ) {
					$current = array();
				}

				foreach ( $config[ $tab_id ]['fields'] as $field ) {
					if ( ! empty( $field['id'] ) ) {
						if ( array_key_exists( 'default', $field ) ) {
							$current[ $field['id'] ] = $field['default'];
						} else {
							unset( $current[ $field['id'] ] );
						}
					}
				}

				update_option( AMSTEAM_OPTIONS_NAME, $current );
				update_option( 'amsteam_flush_rewrite_rules', 1 );
			}

			wp_safe_redirect(
				add_query_arg(
					array(
						'page'           => 'amsteam_options',
						'amsteam_notice' => 'section_reset',
						'amsteam_tab'    => $tab_id,
					),
					admin_url( 'admin.php' )
				)
			);
			exit;
		}

		/**
		 * Handle JSON Import submission.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function handle_import_options() {
			if ( empty( $_POST['amsteam_import_submit'] ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_import_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_import_nonce'] ) ), 'amsteam_import_options_action' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$raw_json = isset( $_POST['amsteam_import_json'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['amsteam_import_json'] ) ) ) : '';
			$decoded  = '' !== $raw_json ? json_decode( $raw_json, true ) : null;

			if ( ! is_array( $decoded ) ) {
				wp_safe_redirect(
					add_query_arg(
						array(
							'page'           => 'amsteam_options',
							'amsteam_notice' => 'import_error',
						),
						admin_url( 'admin.php' )
					)
				);
				exit;
			}

			$sanitized = $this->sanitize_options( $decoded );
			update_option( AMSTEAM_OPTIONS_NAME, $sanitized );

			wp_safe_redirect(
				add_query_arg(
					array(
						'page'           => 'amsteam_options',
						'amsteam_notice' => 'imported',
					),
					admin_url( 'admin.php' )
				)
			);
			exit;
		}

		/**
		 * Format current options payload for AJAX responses.
		 *
		 * @since  1.0.0
		 * @param  string $message Feedback notice text.
		 * @return array
		 */
		private function build_ajax_response( $message ) {
			$options = get_option( AMSTEAM_OPTIONS_NAME, array() );
			if ( ! is_array( $options ) ) {
				$options = array();
			}

			return array(
				'message' => $message,
				'options' => $options,
				'json'    => (string) wp_json_encode( $options, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ),
			);
		}

		/**
		 * Save options via AJAX without full page reload.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_save_options() {
			check_ajax_referer( 'amsteam_options_ajax', 'nonce' );

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'amsteam-car-moto-stock' ) ) );
			}

			$raw_input = array();
			if ( isset( $_POST[ AMSTEAM_OPTIONS_NAME ] ) && is_array( $_POST[ AMSTEAM_OPTIONS_NAME ] ) ) {
				$raw_input = map_deep( wp_unslash( $_POST[ AMSTEAM_OPTIONS_NAME ] ), 'wp_kses_post' );
			}

			$sanitized = $this->sanitize_options( $raw_input, true );
			update_option( AMSTEAM_OPTIONS_NAME, $sanitized );

			wp_send_json_success(
				$this->build_ajax_response( esc_html__( 'Settings saved successfully.', 'amsteam-car-moto-stock' ) )
			);
		}

		/**
		 * Reset active tab section via AJAX without full page reload.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_reset_section() {
			check_ajax_referer( 'amsteam_options_ajax', 'nonce' );

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'amsteam-car-moto-stock' ) ) );
			}

			$tab_id = isset( $_POST['tab'] ) ? sanitize_key( wp_unslash( $_POST['tab'] ) ) : '';
			$config = $this->get_config();

			if ( '' !== $tab_id && isset( $config[ $tab_id ]['fields'] ) && is_array( $config[ $tab_id ]['fields'] ) ) {
				$current = get_option( AMSTEAM_OPTIONS_NAME, array() );
				if ( ! is_array( $current ) ) {
					$current = array();
				}

				foreach ( $config[ $tab_id ]['fields'] as $field ) {
					if ( ! empty( $field['id'] ) ) {
						if ( array_key_exists( 'default', $field ) ) {
							$current[ $field['id'] ] = $field['default'];
						} else {
							unset( $current[ $field['id'] ] );
						}
					}
				}

				update_option( AMSTEAM_OPTIONS_NAME, $current );
				update_option( 'amsteam_flush_rewrite_rules', 1 );
			}

			wp_send_json_success(
				$this->build_ajax_response( esc_html__( 'Current section settings have been reset to defaults.', 'amsteam-car-moto-stock' ) )
			);
		}

		/**
		 * Reset all options to defaults via AJAX without full page reload.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_reset_all() {
			check_ajax_referer( 'amsteam_options_ajax', 'nonce' );

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'amsteam-car-moto-stock' ) ) );
			}

			update_option( AMSTEAM_OPTIONS_NAME, $this->get_defaults() );
			update_option( 'amsteam_flush_rewrite_rules', 1 );

			wp_send_json_success(
				$this->build_ajax_response( esc_html__( 'All settings have been reset to defaults.', 'amsteam-car-moto-stock' ) )
			);
		}

		/**
		 * Import JSON options via AJAX without full page reload.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_import_options() {
			check_ajax_referer( 'amsteam_options_ajax', 'nonce' );

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'amsteam-car-moto-stock' ) ) );
			}

			$raw_json = isset( $_POST['json'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['json'] ) ) ) : '';
			$decoded  = '' !== $raw_json ? json_decode( $raw_json, true ) : null;

			if ( ! is_array( $decoded ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Invalid JSON format. Import failed.', 'amsteam-car-moto-stock' ) ) );
			}

			$sanitized = $this->sanitize_options( $decoded );
			update_option( AMSTEAM_OPTIONS_NAME, $sanitized );

			wp_send_json_success(
				$this->build_ajax_response( esc_html__( 'Settings imported successfully.', 'amsteam-car-moto-stock' ) )
			);
		}
	}
}
