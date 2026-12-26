<?php
/**
 * Front-end User Dashboard and Profile management handler.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Profile' ) ) {

	/**
	 * Class Amsteam_Profile.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Profile {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Profile|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Profile
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register shortcode filters, fallback content, and AJAX profile handlers.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'amsteam_shortcode_amsteam_dashboard', array( $this, 'render_dashboard_shortcode' ), 10, 2 );
			add_filter( 'amsteam_shortcode_amsteam_profile', array( $this, 'render_profile_shortcode' ), 10, 2 );

			add_action( 'wp_ajax_amsteam_update_profile', array( $this, 'ajax_update_profile' ) );
			add_action( 'wp_ajax_amsteam_upload_avatar', array( $this, 'ajax_upload_avatar' ) );
			add_action( 'wp_ajax_amsteam_change_password', array( $this, 'ajax_change_password' ) );
			add_action( 'wp_ajax_amsteam_become_manager', array( $this, 'ajax_become_manager' ) );

			add_action( 'save_post_amsteam_car', array( $this, 'flush_user_car_counts_cache' ), 10, 2 );
			add_action( 'before_delete_post', array( $this, 'flush_user_car_counts_cache_on_delete' ) );
		}

		/**
		 * Flush cached dashboard vehicle counts when a car post is saved.
		 *
		 * @since  1.0.0
		 * @param  int     $post_id Vehicle post ID.
		 * @param  WP_Post $post    Post object.
		 * @return void
		 */
		public function flush_user_car_counts_cache( $post_id, $post ) {
			if ( $post instanceof WP_Post && 0 < (int) $post->post_author ) {
				wp_cache_delete( 'amsteam_user_car_counts_' . (int) $post->post_author, 'amsteam' );
			}
		}

		/**
		 * Flush cached dashboard vehicle counts before a car post is deleted.
		 *
		 * @since  1.0.0
		 * @param  int $post_id Post ID.
		 * @return void
		 */
		public function flush_user_car_counts_cache_on_delete( $post_id ) {
			$post = get_post( $post_id );
			if ( $post instanceof WP_Post && 'amsteam_car' === $post->post_type && 0 < (int) $post->post_author ) {
				wp_cache_delete( 'amsteam_user_car_counts_' . (int) $post->post_author, 'amsteam' );
			}
		}

		/**
		 * Enqueue account stylesheet and profile script.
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

			wp_enqueue_script(
				AMSTEAM_PLUGIN_PREFIX . 'profile-js',
				AMSTEAM_PLUGIN_URL . 'public/assets/js/amsteam-profile' . $min_js . '.js',
				array( 'jquery', AMSTEAM_PLUGIN_PREFIX . 'public-js' ),
				AMSTEAM_PLUGIN_VER,
				true
			);

			wp_localize_script(
				AMSTEAM_PLUGIN_PREFIX . 'profile-js',
				'amsteam_profile_vars',
				array(
					'ajax_url'           => defined( 'AMSTEAM_AJAX_URL' ) ? AMSTEAM_AJAX_URL : admin_url( 'admin-ajax.php', 'relative' ),
					'err_email_invalid'  => esc_html__( 'Please enter a valid email address.', 'amsteam-car-moto-stock' ),
					'err_pass_mismatch'  => esc_html__( 'New password and confirmation do not match.', 'amsteam-car-moto-stock' ),
					'err_pass_short'     => esc_html__( 'New password must be at least 6 characters long.', 'amsteam-car-moto-stock' ),
					'err_file_too_large' => esc_html__( 'Selected image file is too large (max 5 MB).', 'amsteam-car-moto-stock' ),
				)
			);
		}

		/**
		 * Render [amsteam_dashboard] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_dashboard_shortcode( $output, $atts = array() ) {
			if ( ! is_user_logged_in() ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			self::enqueue_assets();
			$user_id = get_current_user_id();

			return amsteam_get_template_html(
				'account/dashboard.php',
				array(
					'user'  => wp_get_current_user(),
					'stats' => $this->get_user_dashboard_stats( $user_id ),
				)
			);
		}

		/**
		 * Render [amsteam_profile] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_profile_shortcode( $output, $atts = array() ) {
			if ( ! is_user_logged_in() ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			self::enqueue_assets();
			$user_id = get_current_user_id();

			return amsteam_get_template_html(
				'account/profile.php',
				array(
					'user'    => wp_get_current_user(),
					'profile' => $this->get_user_profile_data( $user_id ),
				)
			);
		}

		/**
		 * Collect vehicle counts, saved items, and active package quota for the user dashboard.
		 *
		 * @since  1.0.0
		 * @param  int $user_id WordPress user ID.
		 * @return array<string, mixed>
		 */
		public function get_user_dashboard_stats( $user_id ) {
			$user_id  = absint( $user_id );
			$prefix   = AMSTEAM_METABOX_PREFIX;
			$statuses = array( 'publish', 'pending', 'amsteam_hidden', 'amsteam_expired' );
			$counts   = array(
				'total'           => 0,
				'publish'         => 0,
				'pending'         => 0,
				'amsteam_hidden'  => 0,
				'amsteam_expired' => 0,
			);

			if ( 0 < $user_id ) {
				$cache_key     = 'amsteam_user_car_counts_' . $user_id;
				$cached_counts = wp_cache_get( $cache_key, 'amsteam' );

				if ( false === $cached_counts || ! is_array( $cached_counts ) ) {
					foreach ( $statuses as $status ) {
						$status_query      = new WP_Query(
							array(
								'post_type'              => 'amsteam_car',
								'author'                 => $user_id,
								'post_status'            => $status,
								'posts_per_page'         => 1,
								'fields'                 => 'ids',
								'update_post_meta_cache' => false,
								'update_post_term_cache' => false,
							)
						);
						$cnt               = absint( $status_query->found_posts );
						$counts[ $status ] = $cnt;
						$counts['total']  += $cnt;
					}

					wp_cache_set( $cache_key, $counts, 'amsteam', 5 * MINUTE_IN_SECONDS );
				} else {
					$counts = $cached_counts;
				}
			}

			$favorites_count = class_exists( 'Amsteam_Favorites' )
			? count( Amsteam_Favorites::get_favorite_ids( $user_id ) )
			: 0;

			$saved_searches_count = 0;
			if ( class_exists( 'Amsteam_Save_Search' ) ) {
				$user_obj             = get_userdata( $user_id );
				$user_email           = $user_obj instanceof WP_User ? (string) $user_obj->user_email : '';
				$saved_searches_count = Amsteam_Save_Search::count_user_items( $user_id, $user_email );
			}

			$paid_mode    = (string) amsteam_get_option( 'paid_submission_type', 'no' );
			$package_info = array(
				'mode'              => $paid_mode,
				'has_package'       => false,
				'title'             => '',
				'listings_left'     => 0,
				'unlimited_listing' => false,
				'featured_left'     => 0,
				'expire_date'       => '',
				'unlimited_time'    => false,
				'is_expired'        => false,
			);

			if ( 'per_package' === $paid_mode ) {
				$upkg_id = absint( get_user_meta( $user_id, $prefix . 'user_package_id', true ) );
				$pkg_id  = absint( get_user_meta( $user_id, $prefix . 'package_id', true ) );

				if ( $upkg_id > 0 && 'publish' === get_post_status( $upkg_id ) ) {
					$upkg_status   = (string) get_post_meta( $upkg_id, $prefix . 'user_package_status', true );
					$unlim_listing = 1 === (int) get_post_meta( $upkg_id, $prefix . 'user_package_unlimited_listing', true );
					$unlim_time    = 1 === (int) get_post_meta( $upkg_id, $prefix . 'user_package_unlimited_time', true );
					$expire_date   = (string) get_post_meta( $upkg_id, $prefix . 'user_package_expire_date', true );
					$is_expired    = 'suspended' === $upkg_status || ( ! $unlim_time && '' !== $expire_date && strtotime( $expire_date . ' 23:59:59' ) < time() );

					$package_info['has_package']       = true;
					$package_info['title']             = $pkg_id > 0 ? (string) get_the_title( $pkg_id ) : esc_html__( 'Active Package', 'amsteam-car-moto-stock' );
					$package_info['listings_left']     = absint( get_post_meta( $upkg_id, $prefix . 'user_package_number_listings', true ) );
					$package_info['unlimited_listing'] = $unlim_listing;
					$package_info['featured_left']     = absint( get_post_meta( $upkg_id, $prefix . 'user_package_number_featured', true ) );
					$package_info['expire_date']       = $expire_date;
					$package_info['unlimited_time']    = $unlim_time;
					$package_info['is_expired']        = $is_expired;
				}
			}

			return array(
				'cars'           => $counts,
				'favorites'      => $favorites_count,
				'saved_searches' => $saved_searches_count,
				'package'        => $package_info,
			);
		}

		/**
		 * Retrieve normalized profile fields and linked manager status for a user.
		 *
		 * @since  1.0.0
		 * @param  int $user_id WordPress user ID.
		 * @return array<string, mixed>
		 */
		public function get_user_profile_data( $user_id ) {
			$user_id = absint( $user_id );
			$user    = get_userdata( $user_id );
			if ( ! ( $user instanceof WP_User ) ) {
				return array();
			}

			$prefix            = AMSTEAM_METABOX_PREFIX;
			$default_avatar_id = absint( amsteam_get_option( 'default_user_avatar', 0 ) );
			$default_avatar    = $default_avatar_id > 0
			? (string) wp_get_attachment_image_url( $default_avatar_id, 'thumbnail' )
			: AMSTEAM_PLUGIN_URL . 'public/assets/images/no-image.png';

			$custom_pic = (string) get_user_meta( $user_id, $prefix . 'author_custom_picture', true );
			$manager_id = absint( get_user_meta( $user_id, $prefix . 'author_manager_id', true ) );
			$is_manager = $manager_id > 0 && false !== get_post_status( $manager_id );

			$dealer_id = 0;
			if ( $is_manager ) {
				$dealers = get_the_terms( $manager_id, 'amsteam_dealer' );
				if ( ! is_wp_error( $dealers ) && ! empty( $dealers ) ) {
					$first_dealer = reset( $dealers );
					$dealer_id    = (int) $first_dealer->term_id;
				}
			}

			return array(
				'user_id'            => $user_id,
				'user_login'         => $user->user_login,
				'user_email'         => $user->user_email,
				'first_name'         => (string) get_user_meta( $user_id, 'first_name', true ),
				'last_name'          => (string) get_user_meta( $user_id, 'last_name', true ),
				'display_name'       => $user->display_name,
				'description'        => (string) get_user_meta( $user_id, 'description', true ),
				'avatar_url'         => '' !== $custom_pic ? $custom_pic : $default_avatar,
				'is_manager'         => $is_manager,
				'can_become_manager' => ! $is_manager && 1 === absint( amsteam_get_option( 'enable_manager_registration', 1 ) ),
				'manager_id'         => $is_manager ? $manager_id : 0,
				'manager_status'     => $is_manager ? (string) get_post_status( $manager_id ) : '',
				'manager_url'        => $is_manager && 'publish' === get_post_status( $manager_id ) ? (string) get_permalink( $manager_id ) : '',
				'dealer_id'          => $dealer_id,
				'position'           => (string) get_user_meta( $user_id, $prefix . 'manager_position', true ),
				'company'            => (string) get_user_meta( $user_id, $prefix . 'manager_company', true ),
				'licenses'           => (string) get_user_meta( $user_id, $prefix . 'manager_licenses', true ),
				'office_address'     => (string) get_user_meta( $user_id, $prefix . 'manager_office_address', true ),
				'mobile'             => (string) get_user_meta( $user_id, $prefix . 'manager_mobile_number', true ),
				'office_phone'       => (string) get_user_meta( $user_id, $prefix . 'manager_office_number', true ),
				'website'            => (string) get_user_meta( $user_id, $prefix . 'manager_website_url', true ),
				'whatsapp'           => (string) get_user_meta( $user_id, $prefix . 'manager_whatsapp', true ),
				'telegram'           => (string) get_user_meta( $user_id, $prefix . 'manager_telegram', true ),
				'skype'              => (string) get_user_meta( $user_id, $prefix . 'manager_skype', true ),
				'facebook'           => (string) get_user_meta( $user_id, $prefix . 'manager_facebook_url', true ),
				'twitter'            => (string) get_user_meta( $user_id, $prefix . 'manager_twitter_url', true ),
				'instagram'          => (string) get_user_meta( $user_id, $prefix . 'manager_instagram_url', true ),
				'linkedin'           => (string) get_user_meta( $user_id, $prefix . 'manager_linkedin_url', true ),
				'youtube'            => (string) get_user_meta( $user_id, $prefix . 'manager_youtube_url', true ),
				'tiktok'             => (string) get_user_meta( $user_id, $prefix . 'manager_tiktok_url', true ),
			);
		}

				/**
				 * Save front-end user profile and synchronize linked manager post via AJAX.
				 *
				 * @since  1.0.0
				 * @return void
				 */
		public function ajax_update_profile() {
			check_ajax_referer( 'amsteam_update_profile', 'nonce' );

			if ( ! is_user_logged_in() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please sign in first.', 'amsteam-car-moto-stock' ) ) );
			}

			$user_id      = get_current_user_id();
			$current_user = get_userdata( $user_id );
			$prefix       = AMSTEAM_METABOX_PREFIX;

			$first_name   = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
			$last_name    = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
			$display_name = isset( $_POST['display_name'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['display_name'] ) ) ) : '';
			$email        = isset( $_POST['user_email'] ) ? trim( sanitize_email( wp_unslash( $_POST['user_email'] ) ) ) : '';
			$description  = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';

			if ( '' === $email || ! is_email( $email ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please enter a valid email address.', 'amsteam-car-moto-stock' ) ) );
			}

			$existing_email_user = email_exists( $email );
			if ( $existing_email_user && (int) $existing_email_user !== $user_id ) {
				wp_send_json_error( array( 'message' => esc_html__( 'This email address is already used by another account.', 'amsteam-car-moto-stock' ) ) );
			}

			$current_email = ( $current_user instanceof WP_User ) ? (string) $current_user->user_email : '';
			$email_changed = ( '' !== $current_email && strtolower( $email ) !== strtolower( $current_email ) );

			if ( $email_changed ) {
				$hash = md5( $email . time() . wp_rand() );
				update_user_meta(
					$user_id,
					'_new_email',
					array(
						'hash'     => $hash,
						'newemail' => $email,
					)
				);

				$confirm_url = esc_url( admin_url( 'profile.php?newuseremail=' . $hash ) );
				$blog_name   = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );
				$subject     = sprintf(
					/* translators: %s: Site title */
					__( '[%s] Email Change Request', 'amsteam-car-moto-stock' ),
					$blog_name
				);
				$message = sprintf(
					/* translators: 1: User login, 2: Confirmation URL, 3: New email address, 4: Site title, 5: Home URL */
					__(
						"Howdy %1\$s,\n\nYou recently requested to have the email address on your account changed.\n\nIf this is correct, please click on the following link to change it:\n%2\$s\n\nYou can safely ignore and delete this email if you do not want to take this action.\n\nThis email has been sent to %3\$s\n\nRegards,\nAll at %4\$s\n%5\$s",
						'amsteam-car-moto-stock'
					),
					$current_user instanceof WP_User ? $current_user->user_login : '',
					$confirm_url,
					$email,
					$blog_name,
					home_url()
				);

				wp_mail( $email, $subject, $message );
			}

			if ( '' === $display_name ) {
				$display_name = trim( $first_name . ' ' . $last_name );
				if ( '' === $display_name && $current_user instanceof WP_User ) {
					$display_name = $current_user->user_login;
				}
			}

			$updated = wp_update_user(
				array(
					'ID'           => $user_id,
					'first_name'   => $first_name,
					'last_name'    => $last_name,
					'display_name' => $display_name,
					'user_email'   => '' !== $current_email ? $current_email : $email,
					'description'  => $description,
				)
			);

			if ( is_wp_error( $updated ) ) {
				wp_send_json_error( array( 'message' => wp_strip_all_tags( $updated->get_error_message() ) ) );
			}

			$confirmed_email = '' !== $current_email ? $current_email : $email;
			update_user_meta( $user_id, $prefix . 'manager_email', $confirmed_email );

			$text_fields = array(
				'position'       => 'manager_position',
				'company'        => 'manager_company',
				'licenses'       => 'manager_licenses',
				'office_address' => 'manager_office_address',
				'mobile'         => 'manager_mobile_number',
				'office_phone'   => 'manager_office_number',
				'whatsapp'       => 'manager_whatsapp',
				'telegram'       => 'manager_telegram',
				'skype'          => 'manager_skype',
			);

			$synced_meta = array(
				$prefix . 'manager_email' => $confirmed_email,
			);

			foreach ( $text_fields as $post_key => $meta_suffix ) {
				if ( amsteam_is_field_hidden( 'user_field_' . $post_key ) ) {
					continue;
				}
				$val                      = isset( $_POST[ $post_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) : '';
				$meta_key                 = $prefix . $meta_suffix;
				$synced_meta[ $meta_key ] = $val;
				update_user_meta( $user_id, $meta_key, $val );
			}

			if ( ! amsteam_is_field_hidden( 'user_field_website' ) ) {
				$website_val                                    = isset( $_POST['website'] ) ? esc_url_raw( wp_unslash( $_POST['website'] ) ) : '';
				$synced_meta[ $prefix . 'manager_website_url' ] = $website_val;
				update_user_meta( $user_id, $prefix . 'manager_website_url', $website_val );
			}

			if ( ! amsteam_is_field_hidden( 'user_field_socials' ) ) {
				$social_fields = array(
					'facebook'  => 'manager_facebook_url',
					'twitter'   => 'manager_twitter_url',
					'instagram' => 'manager_instagram_url',
					'linkedin'  => 'manager_linkedin_url',
					'youtube'   => 'manager_youtube_url',
					'tiktok'    => 'manager_tiktok_url',
				);
				foreach ( $social_fields as $post_key => $meta_suffix ) {
					$val                      = isset( $_POST[ $post_key ] ) ? esc_url_raw( wp_unslash( $_POST[ $post_key ] ) ) : '';
					$meta_key                 = $prefix . $meta_suffix;
					$synced_meta[ $meta_key ] = $val;
					update_user_meta( $user_id, $meta_key, $val );
				}
			}

			// Synchronize linked Manager post if present.
			$manager_id = absint( get_user_meta( $user_id, $prefix . 'author_manager_id', true ) );
			if ( $manager_id > 0 && 'amsteam_manager' === get_post_type( $manager_id ) ) {
				wp_update_post(
					array(
						'ID'           => $manager_id,
						'post_title'   => $display_name,
						'post_content' => $description,
					)
				);

				foreach ( $synced_meta as $m_key => $m_val ) {
					update_post_meta( $manager_id, $m_key, $m_val );
				}

				if ( 1 === absint( amsteam_get_option( 'enable_frontend_dealer_select', 1 ) ) && isset( $_POST['dealer_id'] ) ) {
					$dealer_id = absint( wp_unslash( $_POST['dealer_id'] ) );
					if ( $dealer_id > 0 && term_exists( $dealer_id, 'amsteam_dealer' ) ) {
						wp_set_object_terms( $manager_id, array( $dealer_id ), 'amsteam_dealer', false );
					} else {
						wp_set_object_terms( $manager_id, array(), 'amsteam_dealer', false );
					}
				}
			}

			$success_message = $email_changed
				? esc_html__( 'Profile updated. A confirmation link has been sent to your new email address.', 'amsteam-car-moto-stock' )
				: esc_html__( 'Profile updated successfully.', 'amsteam-car-moto-stock' );

			wp_send_json_success(
				array(
					'message' => $success_message,
				)
			);
		}

		/**
		 * Upload custom profile avatar via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_upload_avatar() {
			check_ajax_referer( 'amsteam_upload_avatar', 'nonce' );

			if ( ! is_user_logged_in() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please sign in first.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( empty( $_FILES['avatar_file'] ) || empty( $_FILES['avatar_file']['name'] ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please select an image file.', 'amsteam-car-moto-stock' ) ) );
			}

			$file_size = isset( $_FILES['avatar_file']['size'] ) ? absint( $_FILES['avatar_file']['size'] ) : 0;
			if ( $file_size > 5 * MB_IN_BYTES ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Image file size must not exceed 5 MB.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( ! function_exists( 'wp_handle_upload' ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
			}

			$uploaded = wp_handle_upload(
				$_FILES['avatar_file'],
				array(
					'test_form' => false,
					'mimes'     => array(
						'jpg|jpeg|jpe' => 'image/jpeg',
						'png'          => 'image/png',
						'webp'         => 'image/webp',
					),
				)
			);

			if ( isset( $uploaded['error'] ) ) {
				wp_send_json_error( array( 'message' => sanitize_text_field( (string) $uploaded['error'] ) ) );
			}

			$user_id   = get_current_user_id();
			$prefix    = AMSTEAM_METABOX_PREFIX;
			$attach_id = wp_insert_attachment(
				array(
					'post_mime_type' => $uploaded['type'],
					'post_title'     => sanitize_file_name( basename( $uploaded['file'] ) ),
					'post_content'   => '',
					'post_status'    => 'inherit',
					'post_author'    => $user_id,
				),
				$uploaded['file']
			);

			if ( is_wp_error( $attach_id ) || ! $attach_id ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Unable to save uploaded avatar.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
				require_once ABSPATH . 'wp-admin/includes/image.php';
			}

			$meta = wp_generate_attachment_metadata( $attach_id, $uploaded['file'] );
			wp_update_attachment_metadata( $attach_id, $meta );

			$avatar_url = (string) wp_get_attachment_image_url( $attach_id, 'thumbnail' );
			if ( '' === $avatar_url ) {
				$avatar_url = (string) $uploaded['url'];
			}

			update_user_meta( $user_id, $prefix . 'author_picture_id', $attach_id );
			update_user_meta( $user_id, $prefix . 'author_custom_picture', $uploaded['url'] );

			$manager_id = absint( get_user_meta( $user_id, $prefix . 'author_manager_id', true ) );
			if ( $manager_id > 0 && 'amsteam_manager' === get_post_type( $manager_id ) ) {
				set_post_thumbnail( $manager_id, $attach_id );
			}

			wp_send_json_success(
				array(
					'message'    => esc_html__( 'Profile photo updated.', 'amsteam-car-moto-stock' ),
					'avatar_url' => $avatar_url,
				)
			);
		}

		/**
		 * Change user password from front-end profile via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_change_password() {
			check_ajax_referer( 'amsteam_change_password', 'nonce' );

			if ( ! is_user_logged_in() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please sign in first.', 'amsteam-car-moto-stock' ) ) );
			}

			// Validate passwords as strings without changing valid credential characters.
			$password_filter_options = array(
				'options' => array(
					'regexp' => '/\A[\s\S]*\z/',
				),
			);
			$current_pass            = filter_input( INPUT_POST, 'current_password', FILTER_VALIDATE_REGEXP, $password_filter_options );
			$current_pass            = is_string( $current_pass ) ? $current_pass : '';
			$new_pass                = filter_input( INPUT_POST, 'new_password', FILTER_VALIDATE_REGEXP, $password_filter_options );
			$new_pass                = is_string( $new_pass ) ? $new_pass : '';
			$confirm_pass            = filter_input( INPUT_POST, 'confirm_password', FILTER_VALIDATE_REGEXP, $password_filter_options );
			$confirm_pass            = is_string( $confirm_pass ) ? $confirm_pass : '';

			if ( '' === $current_pass || '' === $new_pass || '' === $confirm_pass ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please fill in all password fields.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( $new_pass !== $confirm_pass ) {
				wp_send_json_error( array( 'message' => esc_html__( 'New password and confirmation do not match.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( mb_strlen( $new_pass ) < 6 ) {
				wp_send_json_error( array( 'message' => esc_html__( 'New password must be at least 6 characters long.', 'amsteam-car-moto-stock' ) ) );
			}

			$user = wp_get_current_user();
			if ( ! wp_check_password( $current_pass, $user->user_pass, $user->ID ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Current password is incorrect.', 'amsteam-car-moto-stock' ) ) );
			}

			wp_set_password( $new_pass, $user->ID );
			wp_set_current_user( $user->ID );
			wp_set_auth_cookie( $user->ID, true, is_ssl() );

			wp_send_json_success(
				array(
					'message' => esc_html__( 'Password updated successfully.', 'amsteam-car-moto-stock' ),
				)
			);
		}

		/**
		 * Upgrade a regular user account to Seller / Manager via AJAX.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function ajax_become_manager() {
			check_ajax_referer( 'amsteam_become_manager', 'nonce' );

			if ( ! is_user_logged_in() ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Please sign in first.', 'amsteam-car-moto-stock' ) ) );
			}

			if ( 1 !== absint( amsteam_get_option( 'enable_manager_registration', 1 ) ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Seller registration is currently disabled.', 'amsteam-car-moto-stock' ) ) );
			}

			$user_id = get_current_user_id();
			$user    = get_userdata( $user_id );
			if ( ! ( $user instanceof WP_User ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'User account not found.', 'amsteam-car-moto-stock' ) ) );
			}

			$prefix      = AMSTEAM_METABOX_PREFIX;
			$existing_id = absint( get_user_meta( $user_id, $prefix . 'author_manager_id', true ) );
			if ( 0 < $existing_id && false !== get_post_status( $existing_id ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Your account is already registered as a Seller / Manager.', 'amsteam-car-moto-stock' ) ) );
			}

			$auto_approved = 1 === absint( amsteam_get_option( 'auto_approve_manager', 1 ) );
			$post_status   = $auto_approved ? 'publish' : 'pending';
			$display_name  = '' !== trim( (string) $user->display_name ) ? (string) $user->display_name : (string) $user->user_login;

			$manager_id = wp_insert_post(
				array(
					'post_type'    => 'amsteam_manager',
					'post_title'   => $display_name,
					'post_content' => (string) get_user_meta( $user_id, 'description', true ),
					'post_status'  => $post_status,
					'post_author'  => $user_id,
				),
				true
			);

			if ( is_wp_error( $manager_id ) || ! $manager_id ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Unable to create seller profile. Please try again.', 'amsteam-car-moto-stock' ) ) );
			}

			$user->add_role( 'amsteam_manager' );

			update_user_meta( $user_id, $prefix . 'author_manager_id', $manager_id );
			update_user_meta( $user_id, $prefix . 'manager_email', $user->user_email );
			update_post_meta( $manager_id, $prefix . 'manager_user_id', $user_id );
			update_post_meta( $manager_id, $prefix . 'manager_email', $user->user_email );

			$pic_id = absint( get_user_meta( $user_id, $prefix . 'author_picture_id', true ) );
			if ( 0 < $pic_id ) {
				set_post_thumbnail( $manager_id, $pic_id );
			}

			$msg = $auto_approved
			? esc_html__( 'Your Seller / Manager profile is now active!', 'amsteam-car-moto-stock' )
			: esc_html__( 'Your Seller / Manager application has been submitted for approval.', 'amsteam-car-moto-stock' );

			wp_send_json_success( array( 'message' => $msg ) );
		}
	}
}
