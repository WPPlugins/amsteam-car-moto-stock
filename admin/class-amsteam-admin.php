<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Admin' ) ) {

	/**
	 * Class Amsteam_Admin.
	 *
	 * Handles admin menus (including standalone Locations menu),
	 * admin scripts/styles, taxonomy UI adjustments, and capability filters.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Admin {

		/**
		 * Check if current admin screen belongs to AMSteam Car & Moto Stock.
		 *
		 * @since  1.0.0
		 * @return bool
		 */
		public function is_amsteam_admin() {
			if ( ! is_admin() ) {
				return false;
			}

			global $pagenow, $post_type;

			$plugin_post_types = array(
				'amsteam_car',
				'amsteam_manager',
				'amsteam_package',
				'amsteam_user_pack',
				'amsteam_invoice',
				'amsteam_transaction',
			);

			if ( in_array( $pagenow, array( 'edit.php', 'post.php', 'post-new.php' ), true ) && in_array( $post_type, $plugin_post_types, true ) ) {
				return true;
			}

			if ( in_array( $pagenow, array( 'edit-tags.php', 'term.php' ), true ) ) {
				$screen            = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
				$taxonomy          = ( $screen && ! empty( $screen->taxonomy ) ) ? $screen->taxonomy : '';
				$plugin_taxonomies = array(
					'amsteam_car_type',
					'amsteam_car_body',
					'amsteam_car_status',
					'amsteam_car_features',
					'amsteam_car_label',
					'amsteam_car_country',
					'amsteam_car_state',
					'amsteam_car_city',
					'amsteam_car_neighborhood',
					'amsteam_car_make',
					'amsteam_dealer',
				);

				if ( in_array( $taxonomy, $plugin_taxonomies, true ) ) {
					return true;
				}
			}

			$plugin_pages = array(
				'amsteam_options',
				'amsteam_locations',
				'countries_settings',
			);

			if ( 'admin.php' === $pagenow ) {
				$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
				if ( $screen ) {
					foreach ( $plugin_pages as $plugin_page ) {
						if ( false !== strpos( $screen->id, $plugin_page ) ) {
							return true;
						}
					}
				}
			}

			return false;
		}

		/**
		 * Check whether current admin screen requires interactive map assets.
		 *
		 * @since  1.0.0
		 * @return bool
		 */
		private function is_map_admin_screen() {
			global $pagenow, $post_type;

			if ( in_array( $pagenow, array( 'post.php', 'post-new.php' ), true ) && 'amsteam_car' === $post_type ) {
				return true;
			}

			if ( in_array( $pagenow, array( 'edit-tags.php', 'term.php' ), true ) ) {
				$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
				if ( $screen && ( 'amsteam_dealer' === $screen->taxonomy || in_array( $screen->id, array( 'edit-amsteam_dealer', 'amsteam_dealer' ), true ) ) ) {
					return true;
				}
			}

			return false;
		}

		/**
		 * Register top-level Locations menu and taxonomy submenus.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_locations_menu() {
			$parent_slug = 'edit-tags.php?taxonomy=amsteam_car_country&post_type=amsteam_car';

			add_menu_page(
				esc_html__( 'AMST Locations', 'amsteam-car-moto-stock' ),
				esc_html__( 'AMST Locations', 'amsteam-car-moto-stock' ),
				'manage_categories',
				$parent_slug,
				'',
				'dashicons-location-alt',
				83
			);

			add_submenu_page(
				$parent_slug,
				esc_html__( 'Countries', 'amsteam-car-moto-stock' ),
				esc_html__( 'Countries', 'amsteam-car-moto-stock' ),
				'manage_categories',
				'edit-tags.php?taxonomy=amsteam_car_country&post_type=amsteam_car'
			);

			add_submenu_page(
				$parent_slug,
				esc_html__( 'Provinces / States', 'amsteam-car-moto-stock' ),
				esc_html__( 'Provinces / States', 'amsteam-car-moto-stock' ),
				'manage_categories',
				'edit-tags.php?taxonomy=amsteam_car_state&post_type=amsteam_car'
			);

			add_submenu_page(
				$parent_slug,
				esc_html__( 'Cities', 'amsteam-car-moto-stock' ),
				esc_html__( 'Cities', 'amsteam-car-moto-stock' ),
				'manage_categories',
				'edit-tags.php?taxonomy=amsteam_car_city&post_type=amsteam_car'
			);

			add_submenu_page(
				$parent_slug,
				esc_html__( 'Neighborhoods', 'amsteam-car-moto-stock' ),
				esc_html__( 'Neighborhoods', 'amsteam-car-moto-stock' ),
				'manage_categories',
				'edit-tags.php?taxonomy=amsteam_car_neighborhood&post_type=amsteam_car'
			);
		}

		/**
		 * Keep Locations top-level menu highlighted when editing location taxonomies.
		 *
		 * @since  1.0.0
		 *
		 * @param  string $parent_file Current parent menu file.
		 * @return string
		 */
		public function set_locations_parent_menu( $parent_file ) {
			global $current_screen;

			if ( $current_screen && ! empty( $current_screen->taxonomy ) ) {
				$location_taxonomies = array(
					'amsteam_car_country',
					'amsteam_car_state',
					'amsteam_car_city',
					'amsteam_car_neighborhood',
				);

				if ( in_array( $current_screen->taxonomy, $location_taxonomies, true ) ) {
					return 'edit-tags.php?taxonomy=amsteam_car_country&post_type=amsteam_car';
				}
			}

			return $parent_file;
		}

		/**
		 * Highlight current submenu item under Locations.
		 *
		 * @since  1.0.0
		 *
		 * @param  string $submenu_file Current submenu file.
		 * @return string
		 */
		public function set_locations_submenu_file( $submenu_file ) {
			global $current_screen;

			if ( $current_screen && ! empty( $current_screen->taxonomy ) ) {
				$location_taxonomies = array(
					'amsteam_car_country',
					'amsteam_car_state',
					'amsteam_car_city',
					'amsteam_car_neighborhood',
				);

				if ( in_array( $current_screen->taxonomy, $location_taxonomies, true ) ) {
					return 'edit-tags.php?taxonomy=' . $current_screen->taxonomy . '&post_type=amsteam_car';
				}
			}

			return $submenu_file;
		}

		/**
		 * Render quick country importer panel above the car_country taxonomy table.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function render_quick_country_importer() {
			if ( ! current_user_can( 'manage_categories' ) || ! function_exists( 'amsteam_get_countries' ) ) {
				return;
			}

			$all_countries  = amsteam_get_countries();
			$existing_terms = get_terms(
				array(
					'taxonomy'   => 'amsteam_car_country',
					'hide_empty' => false,
					'fields'     => 'slugs',
				)
			);

			$existing_slugs = is_array( $existing_terms ) ? $existing_terms : array();
			?>
			<div class="amsteam-quick-country-box">
				<h3><?php esc_html_e( 'Quick Import Countries', 'amsteam-car-moto-stock' ); ?></h3>
				<p class="description">
					<?php esc_html_e( 'Select countries from the built-in ISO list to add them to your site.', 'amsteam-car-moto-stock' ); ?>
				</p>
				<form method="post" action="">
					<?php wp_nonce_field( 'amsteam_import_countries_action', 'amsteam_import_countries_nonce' ); ?>
					<select name="amsteam_countries_to_import[]" class="amsteam-country-select2" multiple="multiple" data-placeholder="<?php esc_attr_e( 'Choose countries...', 'amsteam-car-moto-stock' ); ?>">
						<?php foreach ( $all_countries as $code => $name ) : ?>
							<?php
							$slug     = strtolower( $code );
							$disabled = in_array( $slug, $existing_slugs, true );
							?>
							<option value="<?php echo esc_attr( $code ); ?>" <?php disabled( $disabled ); ?>>
								<?php echo esc_html( $name . ( $disabled ? ' (' . __( 'Added', 'amsteam-car-moto-stock' ) . ')' : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<p class="submit">
						<button type="submit" name="amsteam_import_countries_submit" class="button button-primary">
							<?php esc_html_e( 'Add Selected Countries', 'amsteam-car-moto-stock' ); ?>
						</button>
					</p>
				</form>
			</div>
			<?php
		}

		/**
		 * Process quick country import form submission.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function handle_quick_country_import() {
			if ( ! isset( $_POST['amsteam_import_countries_submit'] ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_categories' ) ) {
				return;
			}

			if ( ! isset( $_POST['amsteam_import_countries_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_import_countries_nonce'] ) ), 'amsteam_import_countries_action' ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_countries_to_import'] ) || ! is_array( $_POST['amsteam_countries_to_import'] ) ) {
				return;
			}

			$selected_codes = map_deep( wp_unslash( $_POST['amsteam_countries_to_import'] ), 'sanitize_key' );
			$all_countries  = function_exists( 'amsteam_get_countries' ) ? amsteam_get_countries() : array();

			foreach ( $selected_codes as $raw_code ) {
				$code = strtoupper( $raw_code );

				if ( ! isset( $all_countries[ $code ] ) ) {
					continue;
				}

				$slug = strtolower( $code );

				if ( ! term_exists( $slug, 'amsteam_car_country' ) ) {
					wp_insert_term(
						$all_countries[ $code ],
						'amsteam_car_country',
						array(
							'slug' => $slug,
						)
					);
				}
			}

			wp_safe_redirect( admin_url( 'edit-tags.php?taxonomy=amsteam_car_country&post_type=amsteam_car' ) );
			exit;
		}

		/**
		 * Register stylesheets for the admin area.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function enqueue_styles() {
			$min_suffix = 1 === absint( amsteam_get_option( 'enable_min_css', 0 ) ) ? '.min' : '';

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'admin-css',
				AMSTEAM_PLUGIN_URL . 'admin/assets/css/admin' . $min_suffix . '.css',
				array(),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

			if ( $screen && ( false !== strpos( $screen->id, 'amsteam_setup' ) || false !== strpos( $screen->id, 'amsteam_welcome' ) || false !== strpos( $screen->id, 'amsteam_overview' ) ) ) {
				wp_enqueue_style(
					AMSTEAM_PLUGIN_PREFIX . 'setup-css',
					AMSTEAM_PLUGIN_URL . 'admin/assets/css/setup' . $min_suffix . '.css',
					array( 'dashicons' ),
					AMSTEAM_PLUGIN_VER,
					'all'
				);
			}

			if ( $screen && false !== strpos( $screen->id, 'amsteam_options' ) ) {
				wp_enqueue_style(
					AMSTEAM_PLUGIN_PREFIX . 'options-css',
					AMSTEAM_PLUGIN_URL . 'admin/assets/css/options' . $min_suffix . '.css',
					array(),
					AMSTEAM_PLUGIN_VER,
					'all'
				);
			}

			if ( $this->is_amsteam_admin() ) {
				$enable_filter_location = absint( amsteam_get_option( 'enable_filter_location', 0 ) );
				$is_country_screen      = ( $screen && 'amsteam_car_country' === $screen->taxonomy );

				if ( 1 === $enable_filter_location || $is_country_screen ) {
					wp_enqueue_style(
						'select2',
						AMSTEAM_PLUGIN_URL . 'public/assets/packages/select2/css/select2.min.css',
						array(),
						'4.1.0',
						'all'
					);
				}

				if ( $this->is_map_admin_screen() ) {
					$map_provider = Amsteam_Map::get_instance()->get_provider();
					if ( 'osm' === $map_provider ) {
						wp_enqueue_style(
							'leaflet',
							AMSTEAM_PLUGIN_URL . 'public/assets/packages/leaflet/css/leaflet.css',
							array(),
							'1.9.4',
							'all'
						);
					}
				}
			}
		}

		/**
		 * Register JavaScript for the admin area.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function enqueue_scripts() {
			$min_suffix             = 1 === absint( amsteam_get_option( 'enable_min_js', 0 ) ) ? '.min' : '';
			$enable_filter_location = absint( amsteam_get_option( 'enable_filter_location', 0 ) );
			$screen                 = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

			if ( $screen && false !== strpos( $screen->id, 'amsteam_options' ) ) {
				wp_enqueue_media();

				wp_enqueue_script(
					AMSTEAM_PLUGIN_PREFIX . 'options-js',
					AMSTEAM_PLUGIN_URL . 'admin/assets/js/amsteam-options' . $min_suffix . '.js',
					array( 'jquery', 'jquery-ui-sortable' ),
					AMSTEAM_PLUGIN_VER,
					true
				);

				wp_localize_script(
					AMSTEAM_PLUGIN_PREFIX . 'options-js',
					'amsteam_options_vars',
					array(
						'ajax_url'     => admin_url( 'admin-ajax.php' ),
						'nonce'        => wp_create_nonce( 'amsteam_options_ajax' ),
						'option_name'  => AMSTEAM_OPTIONS_NAME,
						'idle_msg'     => esc_html__( 'All changes are saved.', 'amsteam-car-moto-stock' ),
						'unsaved_msg'  => esc_html__( 'Settings have been modified. Save your changes.', 'amsteam-car-moto-stock' ),
						'saved_msg'    => esc_html__( 'Settings saved successfully.', 'amsteam-car-moto-stock' ),
						'error_msg'    => esc_html__( 'An unexpected error occurred. Please try again.', 'amsteam-car-moto-stock' ),
						'media_title'  => esc_html__( 'Select Image', 'amsteam-car-moto-stock' ),
						'media_button' => esc_html__( 'Use this image', 'amsteam-car-moto-stock' ),
					)
				);
			}

			if ( ! $this->is_amsteam_admin() ) {
				return;
			}

			$is_country_screen = ( $screen && 'amsteam_car_country' === $screen->taxonomy );
			$deps              = array( 'jquery' );

			if ( 1 === $enable_filter_location || $is_country_screen ) {
				wp_enqueue_script(
					'select2',
					AMSTEAM_PLUGIN_URL . 'public/assets/packages/select2/js/select2.full.min.js',
					array( 'jquery' ),
					'4.1.0',
					true
				);
				$deps[] = 'select2';
			}

			$map_instance = Amsteam_Map::get_instance();
			$map_provider = $map_instance->get_provider();
			$map_defaults = $map_instance->get_default_coordinates();

			global $pagenow, $post_type;
			if ( in_array( $pagenow, array( 'post.php', 'post-new.php' ), true ) && 'amsteam_car' === $post_type ) {
				wp_enqueue_media();
				$deps[] = 'jquery-ui-sortable';
			}

			if ( $this->is_map_admin_screen() ) {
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
					wp_enqueue_script(
						'leaflet',
						AMSTEAM_PLUGIN_URL . 'public/assets/packages/leaflet/js/leaflet.js',
						array(),
						'1.9.4',
						true
					);
					$deps[] = 'leaflet';
				}
			}

			wp_enqueue_script(
				AMSTEAM_PLUGIN_PREFIX . 'admin-js',
				AMSTEAM_PLUGIN_URL . 'admin/assets/js/amsteam-admin' . $min_suffix . '.js',
				$deps,
				AMSTEAM_PLUGIN_VER,
				true
			);

			wp_localize_script(
				AMSTEAM_PLUGIN_PREFIX . 'admin-js',
				'amsteam_admin_vars',
				array(
					'ajax_url'               => admin_url( 'admin-ajax.php' ),
					'nonce'                  => wp_create_nonce( 'amsteam_location_nonce' ),
					'enable_filter_location' => (string) $enable_filter_location,
					'media_title'            => esc_html__( 'Select Image', 'amsteam-car-moto-stock' ),
					'media_button'           => esc_html__( 'Use this image', 'amsteam-car-moto-stock' ),
					'map_provider'           => $map_provider,
					'map_default_lat'        => (string) $map_defaults['lat'],
					'map_default_lng'        => (string) $map_defaults['lng'],
					'map_default_zoom'       => (string) $map_defaults['zoom'],
					'osm_tile_url'           => $map_instance->get_osm_tile_url(),
					'google_map_style'       => $map_instance->get_google_map_style(),
					'map_not_found'          => esc_html__( 'Address not found. Try adjusting your query or drag the pin manually.', 'amsteam-car-moto-stock' ),
					'car_meta_nonce'         => wp_create_nonce( 'amsteam_car_meta' ),
				)
			);
		}

		/**
		 * Restrict manual creation of system post types (user_package, invoice, trans_action).
		 *
		 * @since  1.0.0
		 *
		 * @param  array  $args      Arguments for registering a post type.
		 * @param  string $post_type Post type key.
		 * @return array
		 */
		public function filter_system_post_type_args( $args, $post_type ) {
			$restricted_types = array(
				'amsteam_invoice',
				'amsteam_transaction',
			);

			if ( in_array( $post_type, $restricted_types, true ) ) {
				$plural = $post_type . 's';
				$caps   = array(
					'create_posts'           => 'do_not_allow',
					'edit_post'              => "edit_{$post_type}",
					'read_post'              => "read_{$post_type}",
					'delete_post'            => "delete_{$post_type}",
					'edit_posts'             => "edit_{$plural}",
					'edit_others_posts'      => "edit_others_{$plural}",
					'publish_posts'          => "publish_{$plural}",
					'read_private_posts'     => "read_private_{$plural}",
					'delete_posts'           => "delete_{$plural}",
					'delete_private_posts'   => "delete_private_{$plural}",
					'delete_published_posts' => "delete_published_{$plural}",
					'delete_others_posts'    => "delete_others_{$plural}",
					'edit_private_posts'     => "edit_private_{$plural}",
					'edit_published_posts'   => "edit_published_{$plural}",
				);

				$args['capabilities'] = apply_filters( "amsteam_get_{$post_type}_capabilities", $caps );
			}

			return $args;
		}

		/**
		 * Set default order number term meta when creating a new car_status term.
		 *
		 * @since  1.0.0
		 *
		 * @param  int $term_id Term ID.
		 * @return void
		 */
		public function add_meta_car_status_order_number( $term_id ) {
			if ( ! metadata_exists( 'term', $term_id, 'amsteam_car_status_order_number' ) ) {
				add_term_meta( $term_id, 'amsteam_car_status_order_number', 1, true );
			}
		}

		/**
		 * Render single-select dropdown metabox for location taxonomies on car edit screen.
		 *
		 * @since  1.0.0
		 *
		 * @param  WP_Post $post Current post object.
		 * @param  array   $box  Metabox arguments.
		 * @return void
		 */
		public static function taxonomy_select_meta_box( $post, $box ) {
			$args     = ( isset( $box['args'] ) && is_array( $box['args'] ) ) ? $box['args'] : array();
			$taxonomy = isset( $args['taxonomy'] ) ? sanitize_key( $args['taxonomy'] ) : 'category';
			$tax      = get_taxonomy( $taxonomy );

			if ( ! $tax ) {
				return;
			}

			$selected_terms = wp_get_object_terms(
				$post->ID,
				$taxonomy,
				array(
					'fields' => 'ids',
				)
			);
			$selected       = ( ! is_wp_error( $selected_terms ) && ! empty( $selected_terms ) ) ? (int) $selected_terms[0] : 0;

			$ajax_classes = array(
				'amsteam_car_country'      => 'amsteam-car-country-ajax',
				'amsteam_car_state'        => 'amsteam-car-state-ajax',
				'amsteam_car_city'         => 'amsteam-car-city-ajax',
				'amsteam_car_neighborhood' => 'amsteam-car-neighborhood-ajax',
			);

			$class = 'widefat';
			if ( isset( $ajax_classes[ $taxonomy ] ) ) {
				$class .= ' ' . $ajax_classes[ $taxonomy ];
			}
			?>
			<div id="taxonomy-<?php echo esc_attr( $taxonomy ); ?>" class="selectdiv amsteam-car-select-meta-box-wrap">
				<?php if ( current_user_can( $tax->cap->assign_terms ) ) : ?>
					<?php
					if ( 'amsteam_car_country' === $taxonomy ) {
						$countries = get_terms(
							array(
								'taxonomy'   => 'amsteam_car_country',
								'hide_empty' => false,
								'orderby'    => 'name',
								'order'      => 'ASC',
							)
						);
						?>
						<select name="amsteam_car_country" id="car_country" class="<?php echo esc_attr( $class ); ?>">
							<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
							<?php if ( ! is_wp_error( $countries ) && ! empty( $countries ) ) : ?>
								<?php foreach ( $countries as $country_term ) : ?>
									<option value="<?php echo esc_attr( strtoupper( $country_term->slug ) ); ?>" <?php selected( $selected, (int) $country_term->term_id ); ?>>
										<?php echo esc_html( $country_term->name ); ?>
									</option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
						<?php
					} else {
						$dropdown_html = wp_dropdown_categories(
							array(
								'taxonomy'        => $taxonomy,
								'id'              => $taxonomy,
								'class'           => $class,
								'hide_empty'      => false,
								'name'            => 'tax_input[' . $taxonomy . '][]',
								'selected'        => $selected,
								'orderby'         => 'name',
								'hierarchical'    => false,
								'show_option_all' => esc_html__( 'None', 'amsteam-car-moto-stock' ),
								'echo'            => 0,
							)
						);

						$data_attrs = ' data-slug="0"';
						if ( $selected > 0 ) {
							$data_attrs .= ' data-selected="' . esc_attr( (string) $selected ) . '"';
						}

						$allowed_html = array(
							'select' => array(
								'name'          => true,
								'id'            => true,
								'class'         => true,
								'data-slug'     => true,
								'data-selected' => true,
							),
							'option' => array(
								'value'    => true,
								'class'    => true,
								'selected' => true,
							),
						);

						echo wp_kses( str_replace( '<select ', '<select' . $data_attrs . ' ', $dropdown_html ), $allowed_html );
					}
					?>
				<?php endif; ?>
			</div>
			<?php
		}

		/**
		 * Save car_country taxonomy term from ISO code (slug) without mutating $_POST.
		 *
		 * @since  1.0.0
		 * @param  int $post_id Post ID.
		 * @return void
		 */
		public function save_car_country_taxonomy( $post_id ) {
			if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
				return;
			}

			if ( empty( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'update-post_' . $post_id ) ) {
				return;
			}

			if ( ! isset( $_POST['amsteam_car_country'] ) ) {
				return;
			}

			$tax = get_taxonomy( 'amsteam_car_country' );
			if ( ! $tax || ! current_user_can( $tax->cap->assign_terms ) ) {
				return;
			}

			$raw_val  = sanitize_text_field( wp_unslash( $_POST['amsteam_car_country'] ) );
			$term_ids = array();

			if ( is_numeric( $raw_val ) && absint( $raw_val ) > 0 ) {
				$term_ids[] = absint( $raw_val );
			} elseif ( '' !== $raw_val ) {
				$term = get_term_by( 'slug', strtolower( $raw_val ), 'amsteam_car_country' );
				if ( $term instanceof WP_Term ) {
					$term_ids[] = (int) $term->term_id;
				}
			}

			wp_set_object_terms( $post_id, $term_ids, 'amsteam_car_country', false );
		}

		/**
		 * Disable the Gutenberg block editor for vehicle and manager post types.
		 *
		 * @since  1.0.0
		 * @param  bool   $use_block_editor Whether the post type can be edited with the block editor.
		 * @param  string $post_type        The post type being checked.
		 * @return bool
		 */
		public function disable_gutenberg_for_cpts( $use_block_editor, $post_type ) {
			if ( in_array( $post_type, array( 'amsteam_car', 'amsteam_manager' ), true ) ) {
				return false;
			}

			return $use_block_editor;
		}
	}
}

