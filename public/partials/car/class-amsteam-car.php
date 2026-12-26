<?php
/**
 * Front-end Vehicle Submission and Editing handler ([amsteam_submit_car]).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Car' ) ) {

	/**
	 * Class Amsteam_Car.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Car {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Car|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Car
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register shortcode, query var, and AJAX submission handlers.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
			add_filter( 'amsteam_shortcode_amsteam_submit_car', array( $this, 'render_submit_car_shortcode' ), 10, 2 );

			add_action( 'wp_ajax_amsteam_submit_car_ajax', array( $this, 'ajax_submit_car' ) );
			add_action( 'wp_ajax_amsteam_upload_car_media', array( $this, 'ajax_upload_car_media' ) );
		}

		/**
		 * Register car_id as a WordPress query variable for front-end editing.
		 *
		 * @since  1.0.0
		 * @param  string[] $vars Registered query vars.
		 * @return string[]
		 */
		public function register_query_vars( $vars ) {
			if ( ! in_array( 'car_id', $vars, true ) ) {
				$vars[] = 'car_id';
			}

			return $vars;
		}

		/**
		 * Enqueue scripts and styles required for the front-end vehicle submission form.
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
				AMSTEAM_PLUGIN_PREFIX . 'submit-car-css',
				AMSTEAM_PLUGIN_URL . 'public/assets/css/submit-car' . $min_css . '.css',
				array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			if ( 1 === absint( amsteam_get_option( 'enable_filter_location', 1 ) ) ) {
				wp_enqueue_style( 'select2' );
				wp_enqueue_script( 'select2' );
			}

			$deps         = array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' );
			$map_instance = Amsteam_Map::get_instance();
			$map_provider = $map_instance->get_provider();
			$map_defaults = $map_instance->get_default_coordinates();

			if ( 'google' === $map_provider ) {
				wp_enqueue_script(
					'amsteam-google-maps',
					$map_instance->get_google_map_api_url(),
					array(),
					AMSTEAM_PLUGIN_VER,
					true
				);
				$deps[] = 'amsteam-google-maps';
			} elseif ( 'osm' === $map_provider ) {
				wp_enqueue_style(
					'leaflet',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/leaflet/css/leaflet.css',
					array(),
					'1.9.4',
					'all'
				);
				wp_enqueue_script(
					'leaflet',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/leaflet/js/leaflet.js',
					array(),
					'1.9.4',
					true
				);
				$deps[] = 'leaflet';
			}

			$use_captcha = class_exists( 'Amsteam_Captcha' ) && Amsteam_Captcha::is_enabled_for( 'submit_car' );
			if ( $use_captcha ) {
				Amsteam_Captcha::enqueue_script();
			}

			wp_enqueue_script(
				AMSTEAM_PLUGIN_PREFIX . 'submit-car-js',
				AMSTEAM_PLUGIN_URL . 'public/assets/js/amsteam-submit-car' . $min_js . '.js',
				$deps,
				AMSTEAM_PLUGIN_VER,
				true
			);

			wp_localize_script(
				AMSTEAM_PLUGIN_PREFIX . 'submit-car-js',
				'amsteam_submit_vars',
				array(
					'ajax_url'          => defined( 'AMSTEAM_AJAX_URL' ) ? AMSTEAM_AJAX_URL : admin_url( 'admin-ajax.php', 'relative' ),
					'location_nonce'    => wp_create_nonce( 'amsteam_location_nonce' ),
					'max_images'        => (string) absint( amsteam_get_option( 'max_gallery_images', 20 ) ),
					'max_image_mb'      => (string) absint( amsteam_get_option( 'max_image_file_size', 5 ) ),
					'max_attachments'   => (string) absint( amsteam_get_option( 'max_attachments', 5 ) ),
					'max_attachment_mb' => (string) absint( amsteam_get_option( 'max_attachment_file_size', 10 ) ),
					'map_provider'      => $map_provider,
					'map_default_lat'   => (string) $map_defaults['lat'],
					'map_default_lng'   => (string) $map_defaults['lng'],
					'map_default_zoom'  => (string) $map_defaults['zoom'],
					'osm_tile_url'      => $map_instance->get_osm_tile_url(),
					'google_map_style'  => $map_instance->get_google_map_style(),
					'map_not_found'     => esc_html__( 'Address not found. Try adjusting your query or drag the pin manually.', 'amsteam-car-moto-stock' ),
					'captcha_provider'  => $use_captcha ? Amsteam_Captcha::get_provider() : 'none',
					'captcha_site_key'  => $use_captcha ? trim( (string) amsteam_get_option( 'captcha_site_key', '' ) ) : '',
					'err_title_req'     => esc_html__( 'Please enter the vehicle title.', 'amsteam-car-moto-stock' ),
					'err_max_images'    => esc_html__( 'Maximum number of gallery images reached.', 'amsteam-car-moto-stock' ),
					'err_max_files'     => esc_html__( 'Maximum number of attachments reached.', 'amsteam-car-moto-stock' ),
				)
			);
		}

		/**
		 * Check whether the given user is allowed to submit vehicles from the front-end.
		 *
		 * @since  1.0.0
		 * @param  int $user_id WordPress user ID.
		 * @return bool
		 */
		public function user_can_submit( $user_id ) {
			if ( 1 !== absint( amsteam_get_option( 'enable_frontend_submission', 1 ) ) ) {
				return false;
			}

			if ( user_can( $user_id, 'manage_options' ) ) {
				return true;
			}

			if ( 1 === absint( amsteam_get_option( 'allow_all_users_submit', 1 ) ) ) {
				return true;
			}

			$manager_id = absint( get_user_meta( $user_id, AMSTEAM_METABOX_PREFIX . 'author_manager_id', true ) );
			return $manager_id > 0 && 'publish' === get_post_status( $manager_id );
		}

		/**
		 * Check whether the user has an active non-expired membership package with remaining listing quota.
		 *
		 * @since  1.0.0
		 * @param  int $user_id WordPress user ID.
		 * @return bool
		 */
		public function user_has_active_package_quota( $user_id ) {
			if ( user_can( $user_id, 'manage_options' ) ) {
				return true;
			}

			$prefix  = AMSTEAM_METABOX_PREFIX;
			$upkg_id = absint( get_user_meta( $user_id, $prefix . 'user_package_id', true ) );
			if ( 0 === $upkg_id || 'publish' !== get_post_status( $upkg_id ) ) {
				return false;
			}

			$status = (string) get_post_meta( $upkg_id, $prefix . 'user_package_status', true );
			if ( 'suspended' === $status ) {
				return false;
			}

			$unlim_time  = 1 === (int) get_post_meta( $upkg_id, $prefix . 'user_package_unlimited_time', true );
			$expire_date = (string) get_post_meta( $upkg_id, $prefix . 'user_package_expire_date', true );
			if ( ! $unlim_time && '' !== $expire_date && strtotime( $expire_date . ' 23:59:59' ) < time() ) {
				return false;
			}

			$unlim_listing = 1 === (int) get_post_meta( $upkg_id, $prefix . 'user_package_unlimited_listing', true );
			if ( $unlim_listing ) {
				return true;
			}

			$listings_left = absint( get_post_meta( $upkg_id, $prefix . 'user_package_number_listings', true ) );
			return $listings_left > 0;
		}

		/**
		 * Render [amsteam_submit_car] front-end submission/editing form shortcode.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_submit_car_shortcode( $output, $atts = array() ) {
			if ( ! is_user_logged_in() ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			$user_id = get_current_user_id();
			if ( ! $this->user_can_submit( $user_id ) ) {
				return '<div class="amsteam-account-notice is-warning"><p>' . esc_html__( 'Front-end vehicle submission is currently restricted to approved managers.', 'amsteam-car-moto-stock' ) . '</p></div>';
			}

			$car_id  = absint( get_query_var( 'car_id', 0 ) );
			$is_edit = false;

			if ( $car_id > 0 ) {
				$car_post = get_post( $car_id );
				if ( ! ( $car_post instanceof WP_Post ) || 'amsteam_car' !== $car_post->post_type ) {
					return '<div class="amsteam-account-notice is-warning"><p>' . esc_html__( 'Vehicle not found.', 'amsteam-car-moto-stock' ) . '</p></div>';
				}
				if ( (int) $car_post->post_author !== $user_id && ! current_user_can( 'edit_post', $car_id ) ) {
					return '<div class="amsteam-account-notice is-warning"><p>' . esc_html__( 'You do not have permission to edit this vehicle.', 'amsteam-car-moto-stock' ) . '</p></div>';
				}
				$is_edit = true;
			}

			$paid_mode = (string) amsteam_get_option( 'paid_submission_type', 'no' );
			if ( ! $is_edit && 'per_package' === $paid_mode && ! $this->user_has_active_package_quota( $user_id ) ) {
				$pkg_url = amsteam_get_permalink( 'packages' );
				$msg     = esc_html__( 'You need an active membership package with available listing quota to submit a vehicle.', 'amsteam-car-moto-stock' );
				$btn     = '' !== $pkg_url
					? '<p><a href="' . esc_url( $pkg_url ) . '" class="amsteam-btn amsteam-btn-primary">' . esc_html__( 'Choose a Package', 'amsteam-car-moto-stock' ) . '</a></p>'
					: '';
				return '<div class="amsteam-account-notice is-warning"><p>' . $msg . '</p>' . $btn . '</div>';
			}

			self::enqueue_assets();

			return amsteam_get_template_html(
				'submit-car/form.php',
				array(
					'car_id'  => $is_edit ? $car_id : 0,
					'is_edit' => $is_edit,
					'data'    => $this->get_car_form_data( $is_edit ? $car_id : 0, $user_id ),
				)
			);
		}
		/**
		 * Collect default or saved field values for the submission form.
		 *
		 * @since  1.0.0
		 * @param  int $car_id  Vehicle post ID (0 for new listing).
		 * @param  int $user_id Current user ID.
		 * @return array<string, mixed>
		 */
		public function get_car_form_data( $car_id, $user_id ) {
			$prefix          = AMSTEAM_METABOX_PREFIX;
			$default_country = strtoupper( (string) amsteam_get_option( 'default_country', 'US' ) );
			$default_city    = (string) amsteam_get_option( 'default_city', '' );
			$default_contact = (string) amsteam_get_option( 'default_contact_display_mode', 'author_info' );

			$get_single_term_id = static function ( $post_id, $taxonomy ) {
				if ( 0 === $post_id ) {
					return 0;
				}
				$terms = wp_get_object_terms( $post_id, $taxonomy, array( 'fields' => 'ids' ) );
				return ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? (int) $terms[0] : 0;
			};

			$country_code = $default_country;
			if ( $car_id > 0 ) {
				$c_terms = wp_get_object_terms( $car_id, 'amsteam_car_country' );
				if ( ! is_wp_error( $c_terms ) && ! empty( $c_terms ) ) {
					$country_code = strtoupper( (string) $c_terms[0]->slug );
				}
			}

			$city_id = $get_single_term_id( $car_id, 'amsteam_car_city' );
			if ( 0 === $city_id && '' !== $default_city ) {
				$city_term = get_term_by( 'slug', $default_city, 'amsteam_car_city' );
				if ( $city_term instanceof WP_Term ) {
					$city_id = (int) $city_term->term_id;
				}
			}

			$car_post     = $car_id > 0 ? get_post( $car_id ) : null;
			$feat_ids     = $car_id > 0 ? wp_get_object_terms( $car_id, 'amsteam_car_features', array( 'fields' => 'ids' ) ) : array();
			$gallery_ids  = $car_id > 0 ? amsteam_get_car_gallery_ids( $car_id ) : array();
			$thumb_id     = $car_id > 0 ? absint( get_post_thumbnail_id( $car_id ) ) : 0;
			$raw_att      = $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_attachments', true ) : '';
			$att_ids      = array_values( array_filter( array_map( 'absint', explode( '|', $raw_att ) ) ) );
			$add_features = $car_id > 0 ? get_post_meta( $car_id, $prefix . 'car_additional_features', true ) : array();
			$custom_feats = $car_id > 0 ? get_post_meta( $car_id, $prefix . 'car_custom_features', true ) : array();

			$meta = array(
				'car_country'                => $country_code,
				'car_year'                   => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_year', true ) : '',
				'car_condition'              => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_condition', true ) : '',
				'car_mileage'                => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_mileage', true ) : '',
				'car_owners'                 => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_owners', true ) : '',
				'car_exterior_color'         => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_exterior_color', true ) : '',
				'car_interior_color'         => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_interior_color', true ) : '',
				'car_steering'               => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_steering', true ) : '',
				'car_doors'                  => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_doors', true ) : '',
				'car_seats'                  => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_seats', true ) : '',
				'car_identity'               => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_identity', true ) : '',
				'car_vin'                    => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_vin', true ) : '',
				'car_horsepower'             => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_horsepower', true ) : '',
				'car_engine_size'            => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_engine_size', true ) : '',
				'car_fuel_economy'           => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_fuel_economy', true ) : '',
				'car_transmission'           => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_transmission', true ) : '',
				'car_drive_type'             => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_drive_type', true ) : '',
				'car_fuel'                   => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_fuel', true ) : '',
				'car_additional_features'    => is_array( $add_features ) ? $add_features : array(),
				'car_custom_features'        => is_array( $custom_feats ) ? $custom_feats : array(),
				'car_price'                  => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_price', true ) : '',
				'car_price_unit'             => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_price_unit', true ) : '1',
				'car_price_prefix'           => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_price_prefix', true ) : '',
				'car_price_postfix'          => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_price_postfix', true ) : '',
				'car_price_on_call'          => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_price_on_call', true ) : '0',
				'car_address'                => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_address', true ) : '',
				'car_zip'                    => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_zip', true ) : '',
				'car_map_location'           => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_map_location', true ) : '',
				'car_video_url'              => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_video_url', true ) : '',
				'car_virtual_tour'           => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_virtual_tour', true ) : '',
				'car_image_360'              => $car_id > 0 ? absint( get_post_meta( $car_id, $prefix . 'car_image_360', true ) ) : 0,
				'car_agent_display_option'   => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_agent_display_option', true ) : $default_contact,
				'car_other_contact_name'     => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_other_contact_name', true ) : '',
				'car_other_contact_phone'    => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_other_contact_phone', true ) : '',
				'car_other_contact_mail'     => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_other_contact_mail', true ) : '',
				'car_other_contact_whatsapp' => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_other_contact_whatsapp', true ) : '',
				'car_other_contact_telegram' => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_other_contact_telegram', true ) : '',
				'car_private_note'           => $car_id > 0 ? (string) get_post_meta( $car_id, $prefix . 'car_private_note', true ) : '',
				'manager_id'                 => absint( get_user_meta( $user_id, $prefix . 'author_manager_id', true ) ),
			);

			$custom_defs = amsteam_get_option( 'additional_fields', array() );
			if ( is_array( $custom_defs ) && $car_id > 0 ) {
				foreach ( $custom_defs as $cf ) {
					if ( ! empty( $cf['id'] ) ) {
						$cf_id                  = sanitize_key( (string) $cf['id'] );
						$meta[ 'cf_' . $cf_id ] = get_post_meta( $car_id, $prefix . $cf_id, true );
					}
				}
			}

			return array(
				'title'        => $car_post instanceof WP_Post ? $car_post->post_title : '',
				'description'  => $car_post instanceof WP_Post ? $car_post->post_content : '',
				'thumbnail_id' => $thumb_id,
				'gallery'      => $gallery_ids,
				'attachments'  => $att_ids,
				'meta'         => $meta,
				'terms'        => array(
					'car_type'         => array_filter( array( $get_single_term_id( $car_id, 'amsteam_car_type' ) ) ),
					'car_make'         => array_filter( array( $get_single_term_id( $car_id, 'amsteam_car_make' ) ) ),
					'car_body'         => array_filter( array( $get_single_term_id( $car_id, 'amsteam_car_body' ) ) ),
					'car_status'       => array_filter( array( $get_single_term_id( $car_id, 'amsteam_car_status' ) ) ),
					'car_label'        => array_filter( array( $get_single_term_id( $car_id, 'amsteam_car_label' ) ) ),
					'car_state'        => array_filter( array( $get_single_term_id( $car_id, 'amsteam_car_state' ) ) ),
					'car_city'         => array_filter( array( $city_id ) ),
					'car_neighborhood' => array_filter( array( $get_single_term_id( $car_id, 'amsteam_car_neighborhood' ) ) ),
					'car_features'     => is_array( $feat_ids ) ? array_map( 'absint', $feat_ids ) : array(),
				),
			);
		}

		/**
		 * Upload gallery photo or document attachment via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_upload_car_media() {
			check_ajax_referer( 'amsteam_submit_car_action', 'nonce' );

			if ( ! is_user_logged_in() || ! $this->user_can_submit( get_current_user_id() ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'amsteam-car-moto-stock' ) ) );
			}

			$media_kind = isset( $_POST['media_kind'] ) ? sanitize_key( wp_unslash( $_POST['media_kind'] ) ) : 'image';
			if ( empty( $_FILES['media_file'] ) || empty( $_FILES['media_file']['name'] ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'No file selected.', 'amsteam-car-moto-stock' ) ) );
			}

			$file_size = isset( $_FILES['media_file']['size'] ) ? absint( $_FILES['media_file']['size'] ) : 0;
			$max_mb    = 'attachment' === $media_kind
				? max( 1, absint( amsteam_get_option( 'max_attachment_file_size', 10 ) ) )
				: max( 1, absint( amsteam_get_option( 'max_image_file_size', 5 ) ) );

			if ( $file_size > $max_mb * MB_IN_BYTES ) {
				wp_send_json_error(
					array(
						'message' => sprintf(
							/* translators: %d: maximum allowed file size in MB */
							esc_html__( 'File size exceeds the maximum limit of %d MB.', 'amsteam-car-moto-stock' ),
							$max_mb
						),
					)
				);
			}

			if ( 'attachment' === $media_kind ) {
				$raw_allowed = (string) amsteam_get_option( 'allowed_attachment_types', 'pdf, doc, docx, xls, xlsx, txt, jpg, png' );
				$allowed_ext = array_filter( array_map( 'trim', explode( ',', strtolower( $raw_allowed ) ) ) );
				$file_name   = sanitize_file_name( wp_unslash( $_FILES['media_file']['name'] ) );
				$ext         = strtolower( pathinfo( $file_name, PATHINFO_EXTENSION ) );

				if ( empty( $ext ) || ! in_array( $ext, $allowed_ext, true ) ) {
					wp_send_json_error( array( 'message' => esc_html__( 'This file extension is not allowed.', 'amsteam-car-moto-stock' ) ) );
				}

				$wp_mimes = wp_get_mime_types();
				$mimes    = array();
				foreach ( $wp_mimes as $ext_pattern => $mime_type ) {
					$pattern_parts = explode( '|', $ext_pattern );
					$matched_parts = array_intersect( $pattern_parts, $allowed_ext );
					if ( ! empty( $matched_parts ) ) {
						$mimes[ implode( '|', $matched_parts ) ] = $mime_type;
					}
				}

				if ( empty( $mimes ) ) {
					wp_send_json_error( array( 'message' => esc_html__( 'No valid MIME types configured for attachments.', 'amsteam-car-moto-stock' ) ) );
				}

				$upload_overrides = array(
					'test_form' => false,
					'mimes'     => $mimes,
				);
			} else {
				$upload_overrides = array(
					'test_form' => false,
					'mimes'     => array(
						'jpg|jpeg|jpe' => 'image/jpeg',
						'png'          => 'image/png',
						'webp'         => 'image/webp',
					),
				);
			}

			if ( ! function_exists( 'wp_handle_upload' ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
			}

			$uploaded = wp_handle_upload( $_FILES['media_file'], $upload_overrides );
			if ( isset( $uploaded['error'] ) ) {
				wp_send_json_error( array( 'message' => sanitize_text_field( (string) $uploaded['error'] ) ) );
			}

			$user_id   = get_current_user_id();
			$attach_id = wp_insert_attachment(
				array(
					'post_mime_type' => $uploaded['type'],
					'post_title'     => sanitize_file_name( pathinfo( $uploaded['file'], PATHINFO_FILENAME ) ),
					'post_content'   => '',
					'post_status'    => 'inherit',
					'post_author'    => $user_id,
				),
				$uploaded['file']
			);

			if ( is_wp_error( $attach_id ) || ! $attach_id ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Failed to register uploaded file.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
				require_once ABSPATH . 'wp-admin/includes/image.php';
			}

			$meta = wp_generate_attachment_metadata( $attach_id, $uploaded['file'] );
			wp_update_attachment_metadata( $attach_id, $meta );

			$thumb_url = 'attachment' === $media_kind
				? (string) $uploaded['url']
				: (string) wp_get_attachment_image_url( $attach_id, 'thumbnail' );

			wp_send_json_success(
				array(
					'id'       => (int) $attach_id,
					'url'      => (string) $uploaded['url'],
					'thumb'    => '' !== $thumb_url ? $thumb_url : (string) $uploaded['url'],
					'filename' => basename( $uploaded['file'] ),
				)
			);
		}

		/**
		 * Create or update a vehicle listing submitted from the front-end via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_submit_car() {
			check_ajax_referer( 'amsteam_submit_car_action', 'nonce' );

			if ( ! is_user_logged_in() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please sign in first.', 'amsteam-car-moto-stock' ) ) );
			}

			$user_id = get_current_user_id();
			if ( ! $this->user_can_submit( $user_id ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'You do not have permission to submit vehicles.', 'amsteam-car-moto-stock' ) ) );
			}

			$honeypot = isset( $_POST['amsteam_website_hp'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['amsteam_website_hp'] ) ) ) : '';
			if ( '' !== $honeypot ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Spam protection triggered.', 'amsteam-car-moto-stock' ) ) );
			}

			$captcha_token = isset( $_POST['captcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['captcha_token'] ) ) : '';
			$captcha_check = Amsteam_Captcha::verify_token( $captcha_token, 'submit_car' );
			if ( is_wp_error( $captcha_check ) ) {
				wp_send_json_error( array( 'message' => $captcha_check->get_error_message() ) );
			}

			$car_id  = isset( $_POST['car_id'] ) ? absint( wp_unslash( $_POST['car_id'] ) ) : 0;
			$is_edit = false;

			if ( $car_id > 0 ) {
				$existing = get_post( $car_id );
				if ( ! ( $existing instanceof WP_Post ) || 'amsteam_car' !== $existing->post_type ) {
					wp_send_json_error( array( 'message' => esc_html__( 'Vehicle not found.', 'amsteam-car-moto-stock' ) ) );
				}
				if ( (int) $existing->post_author !== $user_id && ! current_user_can( 'edit_post', $car_id ) ) {
					wp_send_json_error( array( 'message' => esc_html__( 'Permission denied.', 'amsteam-car-moto-stock' ) ) );
				}
				$is_edit = true;
			}

			$paid_mode = (string) amsteam_get_option( 'paid_submission_type', 'no' );
			if ( ! $is_edit && 'per_package' === $paid_mode && ! $this->user_has_active_package_quota( $user_id ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Your membership package quota is exhausted or expired.', 'amsteam-car-moto-stock' ) ) );
			}

			$title = isset( $_POST['car_title'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['car_title'] ) ) ) : '';
			if ( '' === $title ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please enter the vehicle title.', 'amsteam-car-moto-stock' ) ) );
			}

			$is_req = static function ( $key, $fallback = 0 ) {
				return 1 === absint( amsteam_get_option( 'req_field_' . $key, $fallback ) );
			};

			$gal_raw = isset( $_POST['car_gallery_ids'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['car_gallery_ids'] ) ) ) : '';
			if ( $is_req( 'type', 1 ) && empty( $_POST['car_type'] ) ) {
				wp_send_json_error(
					array(
						'message'  => esc_html__( 'Please select a Vehicle Type.', 'amsteam-car-moto-stock' ),
						'step_key' => 'basic_info',
					)
				);
			}
			if ( $is_req( 'make', 1 ) && empty( $_POST['car_make'] ) ) {
				wp_send_json_error(
					array(
						'message'  => esc_html__( 'Please select a Make & Model.', 'amsteam-car-moto-stock' ),
						'step_key' => 'basic_info',
					)
				);
			}
			if ( $is_req( 'year', 1 ) && empty( $_POST['car_year'] ) ) {
				wp_send_json_error(
					array(
						'message'  => esc_html__( 'Please enter the manufacturing year.', 'amsteam-car-moto-stock' ),
						'step_key' => 'basic_info',
					)
				);
			}
			if ( $is_req( 'price', 1 ) && empty( $_POST['car_price_on_call'] ) && empty( $_POST['car_price'] ) ) {
				wp_send_json_error(
					array(
						'message'  => esc_html__( 'Please enter a vehicle price or check Price on Call.', 'amsteam-car-moto-stock' ),
						'step_key' => 'price',
					)
				);
			}
			if ( $is_req( 'gallery', 1 ) && '' === $gal_raw ) {
				wp_send_json_error(
					array(
						'message'  => esc_html__( 'Please upload at least one vehicle photo.', 'amsteam-car-moto-stock' ),
						'step_key' => 'media',
					)
				);
			}

			$prefix      = AMSTEAM_METABOX_PREFIX;
			$custom_defs = amsteam_get_option( 'additional_fields', array() );
			if ( is_array( $custom_defs ) ) {
				foreach ( $custom_defs as $cf ) {
					if ( empty( $cf['id'] ) || '1' !== (string) ( $cf['is_required'] ?? '0' ) ) {
						continue;
					}
					$cf_key = 'cf_' . sanitize_key( (string) $cf['id'] );
					$empty  = ! isset( $_POST[ $cf_key ] ) || ( is_array( $_POST[ $cf_key ] )
						? empty( array_filter( map_deep( wp_unslash( $_POST[ $cf_key ] ), 'sanitize_text_field' ) ) )
						: '' === trim( sanitize_text_field( wp_unslash( $_POST[ $cf_key ] ) ) ) );
					if ( $empty ) {
						/* translators: %s: custom field label */
						wp_send_json_error( array( 'message' => sprintf( esc_html__( 'Please fill in the required field: %s.', 'amsteam-car-moto-stock' ), esc_html( (string) $cf['label'] ) ) ) );
					}
				}
			}

			$post_status = 'pending';
			if ( $is_edit ) {
				$cur_st      = (string) get_post_status( $car_id );
				$post_status = 'publish' === $cur_st
					? ( 1 === absint( amsteam_get_option( 'auto_approved_edited_vehicle', 1 ) ) ? 'publish' : 'pending' )
					: $cur_st;
			} elseif ( 'per_listing' !== $paid_mode && 1 === absint( amsteam_get_option( 'auto_approved_submission', 0 ) ) ) {
				$post_status = 'publish';
			}

			$post_data = array(
				'post_title'   => $title,
				'post_content' => isset( $_POST['car_description'] ) ? wp_kses_post( wp_unslash( $_POST['car_description'] ) ) : '',
				'post_type'    => 'amsteam_car',
				'post_status'  => $post_status,
			);
			if ( $is_edit ) {
				$post_data['ID'] = $car_id;
				$saved_id        = wp_update_post( $post_data, true );
			} else {
				$post_data['post_author'] = $user_id;
				$saved_id                 = wp_insert_post( $post_data, true );
			}
			if ( is_wp_error( $saved_id ) || ! $saved_id ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Unable to save vehicle listing.', 'amsteam-car-moto-stock' ) ) );
			}
			$saved_id = (int) $saved_id;

			foreach ( array( 'car_type', 'car_make', 'car_body', 'car_status', 'car_label', 'car_state', 'car_city', 'car_neighborhood' ) as $tax ) {
				$term_id = isset( $_POST[ $tax ] ) ? absint( wp_unslash( $_POST[ $tax ] ) ) : 0;
				wp_set_object_terms( $saved_id, $term_id > 0 ? array( $term_id ) : array(), 'amsteam_' . $tax, false );
			}

			$c_code = strtoupper( isset( $_POST['car_country'] ) ? sanitize_text_field( wp_unslash( $_POST['car_country'] ) ) : (string) amsteam_get_option( 'default_country', 'US' ) );
			$c_term = get_term_by( 'slug', strtolower( $c_code ), 'amsteam_car_country' );
			wp_set_object_terms( $saved_id, $c_term instanceof WP_Term ? array( (int) $c_term->term_id ) : array(), 'amsteam_car_country', false );

			$feat_ids = ! empty( $_POST['car_features'] ) && is_array( $_POST['car_features'] ) ? array_values( array_filter( array_map( 'absint', wp_unslash( $_POST['car_features'] ) ) ) ) : array();
			wp_set_object_terms( $saved_id, $feat_ids, 'amsteam_car_features', false );

			$text_meta = array( 'car_year', 'car_condition', 'car_mileage', 'car_owners', 'car_exterior_color', 'car_interior_color', 'car_steering', 'car_doors', 'car_seats', 'car_identity', 'car_vin', 'car_horsepower', 'car_engine_size', 'car_fuel_economy', 'car_transmission', 'car_drive_type', 'car_fuel', 'car_price_prefix', 'car_price_postfix', 'car_address', 'car_zip', 'car_map_location', 'car_agent_display_option', 'car_other_contact_name', 'car_other_contact_phone', 'car_other_contact_whatsapp', 'car_other_contact_telegram' );
			foreach ( $text_meta as $m_key ) {
				update_post_meta( $saved_id, $prefix . $m_key, isset( $_POST[ $m_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $m_key ] ) ) : '' );
			}
			if ( 1 === absint( amsteam_get_option( 'enable_auto_vehicle_id', 1 ) ) && '' === (string) get_post_meta( $saved_id, $prefix . 'car_identity', true ) ) {
				update_post_meta( $saved_id, $prefix . 'car_identity', 'AMSTEAM-' . $saved_id );
			}

			$norm_price  = str_replace( array( ' ', ',' ), array( '', '.' ), isset( $_POST['car_price'] ) ? sanitize_text_field( wp_unslash( $_POST['car_price'] ) ) : '' );
			$clean_price = ( '' !== $norm_price && is_numeric( $norm_price ) && (float) $norm_price >= 0 ) ? $norm_price : '';
			$price_unit  = max( 1, isset( $_POST['car_price_unit'] ) ? absint( wp_unslash( $_POST['car_price_unit'] ) ) : 1 );
			update_post_meta( $saved_id, $prefix . 'car_price', $clean_price );
			update_post_meta( $saved_id, $prefix . 'car_price_unit', (string) $price_unit );
			update_post_meta( $saved_id, $prefix . 'car_price_on_call', isset( $_POST['car_price_on_call'] ) ? 1 : 0 );
			update_post_meta( $saved_id, $prefix . 'car_price_calculated', '' !== $clean_price ? (float) $clean_price * $price_unit : '' );

			$can_attach = static function ( $attachment_id ) use ( $user_id ) {
				return amsteam_user_can_attach_media( $attachment_id, $user_id );
			};

			$max_imgs  = max( 1, absint( amsteam_get_option( 'max_gallery_images', 20 ) ) );
			$raw_imgs  = array_values( array_filter( array_map( 'absint', preg_split( '/[|,]/', $gal_raw ) ), $can_attach ) );
			$clean_img = array_slice( $raw_imgs, 0, $max_imgs );
			$thumb_id  = isset( $_POST['car_thumbnail_id'] ) ? absint( wp_unslash( $_POST['car_thumbnail_id'] ) ) : 0;
			if ( ! $can_attach( $thumb_id ) ) {
				$thumb_id = 0;
			}
			if ( $thumb_id > 0 && in_array( $thumb_id, $clean_img, true ) ) {
				$clean_img = array_values( array_unique( array_merge( array( $thumb_id ), $clean_img ) ) );
			}
			update_post_meta( $saved_id, $prefix . 'car_images', implode( '|', $clean_img ) );
			! empty( $clean_img ) ? set_post_thumbnail( $saved_id, $clean_img[0] ) : delete_post_thumbnail( $saved_id );

			$max_atts  = max( 0, absint( amsteam_get_option( 'max_attachments', 5 ) ) );
			$raw_atts  = isset( $_POST['car_attachment_ids'] ) ? sanitize_text_field( wp_unslash( $_POST['car_attachment_ids'] ) ) : '';
			$valid_att = array_values( array_filter( array_map( 'absint', preg_split( '/[|,]/', $raw_atts ) ), $can_attach ) );
			$clean_att = $max_atts > 0 ? array_slice( $valid_att, 0, $max_atts ) : array();
			update_post_meta( $saved_id, $prefix . 'car_attachments', implode( '|', $clean_att ) );

			$add_specs = array();
			if ( ! empty( $_POST['car_additional_features']['title'] ) && is_array( $_POST['car_additional_features']['title'] ) ) {
				$s_titles = map_deep( wp_unslash( $_POST['car_additional_features']['title'] ), 'sanitize_text_field' );
				$s_vals   = isset( $_POST['car_additional_features']['value'] ) && is_array( $_POST['car_additional_features']['value'] ) ? map_deep( wp_unslash( $_POST['car_additional_features']['value'] ), 'sanitize_text_field' ) : array();
				foreach ( $s_titles as $idx => $s_t ) {
					$s_v = $s_vals[ $idx ] ?? '';
					if ( '' !== $s_t || '' !== $s_v ) {
						$add_specs[] = array(
							'title' => $s_t,
							'value' => $s_v,
						);
					}
				}
			}
			update_post_meta( $saved_id, $prefix . 'car_additional_features', $add_specs );
			update_post_meta( $saved_id, $prefix . 'car_custom_features', array_values( array_filter( array_map( 'trim', explode( ',', isset( $_POST['car_custom_features'] ) ? sanitize_text_field( wp_unslash( $_POST['car_custom_features'] ) ) : '' ) ) ) ) );

			$img_360 = isset( $_POST['car_image_360'] ) ? absint( wp_unslash( $_POST['car_image_360'] ) ) : 0;
			if ( ! $can_attach( $img_360 ) ) {
				$img_360 = 0;
			}
			update_post_meta( $saved_id, $prefix . 'car_video_url', isset( $_POST['car_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['car_video_url'] ) ) : '' );
			update_post_meta( $saved_id, $prefix . 'car_virtual_tour', isset( $_POST['car_virtual_tour'] ) ? esc_url_raw( wp_unslash( $_POST['car_virtual_tour'] ) ) : '' );
			update_post_meta( $saved_id, $prefix . 'car_image_360', $img_360 );
			update_post_meta( $saved_id, $prefix . 'car_virtual_tour_type', $img_360 > 0 ? 'image_360' : 'embed' );
			update_post_meta( $saved_id, $prefix . 'car_private_note', isset( $_POST['car_private_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['car_private_note'] ) ) : '' );
			update_post_meta( $saved_id, $prefix . 'car_other_contact_mail', isset( $_POST['car_other_contact_mail'] ) ? sanitize_email( wp_unslash( $_POST['car_other_contact_mail'] ) ) : '' );
			update_post_meta( $saved_id, $prefix . 'car_manager_id', absint( get_user_meta( $user_id, $prefix . 'author_manager_id', true ) ) );

			if ( is_array( $custom_defs ) ) {
				foreach ( $custom_defs as $cf ) {
					if ( ! empty( $cf['id'] ) ) {
						$cf_id  = sanitize_key( (string) $cf['id'] );
						$cf_key = 'cf_' . $cf_id;
						if ( isset( $_POST[ $cf_key ] ) ) {
							$cf_val = is_array( $_POST[ $cf_key ] ) ? array_values( array_filter( map_deep( wp_unslash( $_POST[ $cf_key ] ), 'sanitize_text_field' ) ) ) : sanitize_textarea_field( wp_unslash( $_POST[ $cf_key ] ) );
							update_post_meta( $saved_id, $prefix . $cf_id, $cf_val );
						} else {
							delete_post_meta( $saved_id, $prefix . $cf_id );
						}
					}
				}
			}

			$redirect_url = amsteam_get_permalink( 'my_cars' );
			$redirect_url = '' !== $redirect_url ? $redirect_url : (string) get_permalink( $saved_id );
			if ( ! $is_edit ) {
				if ( 'per_package' === $paid_mode && ! user_can( $user_id, 'manage_options' ) ) {
					$upkg_id = absint( get_user_meta( $user_id, $prefix . 'user_package_id', true ) );
					if ( $upkg_id > 0 && 1 !== (int) get_post_meta( $upkg_id, $prefix . 'user_package_unlimited_listing', true ) ) {
						$left = max( 0, absint( get_post_meta( $upkg_id, $prefix . 'user_package_number_listings', true ) ) - 1 );
						update_post_meta( $upkg_id, $prefix . 'user_package_number_listings', $left );
						update_user_meta( $user_id, $prefix . 'package_number_listings', $left );
					}
				} elseif ( 'per_listing' === $paid_mode ) {
					update_post_meta( $saved_id, $prefix . 'payment_status', 'not_paid' );
					$pay_url = amsteam_get_permalink( 'payment' );
					if ( '' !== $pay_url ) {
						$redirect_url = add_query_arg(
							array(
								'car_id'       => $saved_id,
								'payment_type' => 'listing',
							),
							$pay_url
						);
					}
				}
			}

			$admin_email = sanitize_email( (string) amsteam_get_option( 'email_from_address', '' ) );
			$admin_email = is_email( $admin_email ) ? $admin_email : sanitize_email( (string) get_option( 'admin_email' ) );
			$user_obj    = get_userdata( $user_id );
			amsteam_send_email(
				$admin_email,
				$is_edit ? 'mail_admin_edit_listing' : 'mail_admin_new_listing',
				array(
					'listing_title' => $title,
					'listing_url'   => (string) get_permalink( $saved_id ),
					'edit_url'      => admin_url( 'post.php?post=' . $saved_id . '&action=edit' ),
					'user_name'     => $user_obj instanceof WP_User ? $user_obj->display_name : '',
					'user_email'    => $user_obj instanceof WP_User ? $user_obj->user_email : '',
				)
			);

			wp_send_json_success(
				array(
					'message'      => $is_edit ? esc_html__( 'Vehicle updated successfully! Redirecting...', 'amsteam-car-moto-stock' ) : esc_html__( 'Vehicle submitted successfully! Redirecting...', 'amsteam-car-moto-stock' ),
					'redirect_url' => $redirect_url,
				)
			);
		}
	}
}
