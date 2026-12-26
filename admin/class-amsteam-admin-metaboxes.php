<?php
/**
 * Register and handle post meta boxes and taxonomy term meta fields.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Admin_Metaboxes' ) ) {

	/**
	 * Class Amsteam_Admin_Metaboxes.
	 */
	class Amsteam_Admin_Metaboxes {

		/**
		 * Render unified interactive map picker widget for Car and Dealer screens.
		 *
		 * @since 1.0.0
		 * @param array $args Widget configuration.
		 */
		public static function render_map_picker_field( $args = array() ) {
			if ( class_exists( 'Amsteam_Map' ) && ! Amsteam_Map::get_instance()->is_enabled() ) {
				$options_url = admin_url( 'edit.php?post_type=amsteam_car&page=amsteam-options&tab=maps' );
				printf(
					'<p class="description">%s <a href="%s">%s</a></p>',
					esc_html__( 'Interactive maps are disabled by default to prevent external requests without consent.', 'amsteam-car-moto-stock' ),
					esc_url( $options_url ),
					esc_html__( 'Enable OpenStreetMap or Google Maps in Options', 'amsteam-car-moto-stock' )
				);
				return;
			}

			$defaults = array(
				'address_input_id'  => 'car_address',
				'location_input_id' => 'car_map_location',
				'address_value'     => '',
				'location_value'    => '',
				'include_geo_parts' => false,
			);
			$args     = wp_parse_args( $args, $defaults );
			?>
			<div class="amsteam-map-picker"
				data-address-target="#<?php echo esc_attr( $args['address_input_id'] ); ?>"
				data-location-target="#<?php echo esc_attr( $args['location_input_id'] ); ?>">
				<div class="amsteam-map-search-row">
					<input type="text"
						class="regular-text amsteam-map-search-input"
						value="<?php echo esc_attr( $args['address_value'] ); ?>"
						placeholder="<?php esc_attr_e( 'Enter an address or place to search...', 'amsteam-car-moto-stock' ); ?>"
						autocomplete="off" />
					<button type="button" class="button button-secondary amsteam-map-find-btn">
						<?php esc_html_e( 'Find Address', 'amsteam-car-moto-stock' ); ?>
					</button>
				</div>
				<div class="amsteam-map-canvas"></div>
				<p class="description amsteam-map-hint">
					<?php esc_html_e( 'Search for an address, click on the map, or drag the marker to set the exact location.', 'amsteam-car-moto-stock' ); ?>
				</p>
				<?php if ( ! empty( $args['include_geo_parts'] ) ) : ?>
					<input type="hidden" name="amsteam_geo[country_code]" class="amsteam-geo-country-code" value="" />
					<input type="hidden" name="amsteam_geo[country]" class="amsteam-geo-country" value="" />
					<input type="hidden" name="amsteam_geo[state]" class="amsteam-geo-state" value="" />
					<input type="hidden" name="amsteam_geo[city]" class="amsteam-geo-city" value="" />
					<input type="hidden" name="amsteam_geo[neighborhood]" class="amsteam-geo-neighborhood" value="" />
				<?php endif; ?>
			</div>
			<?php
		}

		/**
		 * Register taxonomy term meta hooks.
		 *
		 * @since 1.0.0
		 */
		public function register_term_meta_hooks() {
			add_action( 'amsteam_car_state_add_form_fields', array( $this, 'add_form_fields_car_state' ) );
			add_action( 'amsteam_car_state_edit_form_fields', array( $this, 'edit_form_fields_car_state' ) );
			add_action( 'created_amsteam_car_state', array( $this, 'save_car_state_meta' ) );
			add_action( 'edited_amsteam_car_state', array( $this, 'save_car_state_meta' ) );

			add_action( 'amsteam_car_city_add_form_fields', array( $this, 'add_form_fields_car_city' ) );
			add_action( 'amsteam_car_city_edit_form_fields', array( $this, 'edit_form_fields_car_city' ) );
			add_action( 'created_amsteam_car_city', array( $this, 'save_car_city_meta' ) );
			add_action( 'edited_amsteam_car_city', array( $this, 'save_car_city_meta' ) );

			add_action( 'amsteam_car_neighborhood_add_form_fields', array( $this, 'add_form_fields_car_neighborhood' ) );
			add_action( 'amsteam_car_neighborhood_edit_form_fields', array( $this, 'edit_form_fields_car_neighborhood' ) );
			add_action( 'created_amsteam_car_neighborhood', array( $this, 'save_car_neighborhood_meta' ) );
			add_action( 'edited_amsteam_car_neighborhood', array( $this, 'save_car_neighborhood_meta' ) );

			add_action( 'amsteam_car_status_add_form_fields', array( $this, 'add_form_fields_car_status' ) );
			add_action( 'amsteam_car_status_edit_form_fields', array( $this, 'edit_form_fields_car_status' ) );
			add_action( 'created_amsteam_car_status', array( $this, 'save_car_status_meta' ) );
			add_action( 'edited_amsteam_car_status', array( $this, 'save_car_status_meta' ) );

			add_action( 'amsteam_car_label_add_form_fields', array( $this, 'add_form_fields_car_label' ) );
			add_action( 'amsteam_car_label_edit_form_fields', array( $this, 'edit_form_fields_car_label' ) );
			add_action( 'created_amsteam_car_label', array( $this, 'save_car_label_meta' ) );
			add_action( 'edited_amsteam_car_label', array( $this, 'save_car_label_meta' ) );

			add_action( 'amsteam_car_type_add_form_fields', array( $this, 'add_form_fields_car_type' ) );
			add_action( 'amsteam_car_type_edit_form_fields', array( $this, 'edit_form_fields_car_type' ) );
			add_action( 'created_amsteam_car_type', array( $this, 'save_car_type_meta' ) );
			add_action( 'edited_amsteam_car_type', array( $this, 'save_car_type_meta' ) );

			add_action( 'amsteam_dealer_add_form_fields', array( $this, 'add_form_fields_dealer' ) );
			add_action( 'amsteam_dealer_edit_form_fields', array( $this, 'edit_form_fields_dealer' ) );
			add_action( 'created_amsteam_dealer', array( $this, 'save_dealer_meta' ) );
			add_action( 'edited_amsteam_dealer', array( $this, 'save_dealer_meta' ) );

			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_term_meta_assets' ) );
		}

		/**
		 * Enqueue WordPress color picker and media uploader on taxonomy pages.
		 *
		 * @since 1.0.0
		 * @param string $hook Current admin page hook.
		 */
		public function enqueue_term_meta_assets( $hook ) {
			if ( ! in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) ) {
				return;
			}

			$screen   = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
			$taxonomy = ( $screen && ! empty( $screen->taxonomy ) ) ? $screen->taxonomy : '';

			if ( in_array( $taxonomy, array( 'amsteam_car_status', 'amsteam_car_label' ), true ) ) {
				wp_enqueue_style( 'wp-color-picker' );
				wp_enqueue_script( 'wp-color-picker' );
			}

			if ( in_array( $taxonomy, array( 'amsteam_car_type', 'amsteam_dealer' ), true ) ) {
				wp_enqueue_media();
			}
		}

		/**
		 * Render fields when adding a new amsteam_car_state term.
		 *
		 * @since 1.0.0
		 */
		public function add_form_fields_car_state() {
			$default_country = amsteam_get_option( 'default_country', 'US' );
			$countries       = amsteam_get_selected_countries();
			wp_nonce_field( 'amsteam_car_state_meta', 'amsteam_car_state_meta_nonce' );
			?>
			<div class="form-field term-group amsteam-select-meta-box-wrap">
				<label for="car_state_country"><?php esc_html_e( 'Country', 'amsteam-car-moto-stock' ); ?></label>
				<select id="car_state_country" name="car_state_country" class="postform amsteam-car-country-ajax">
					<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
					<?php foreach ( $countries as $code => $name ) : ?>
						<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $code, $default_country ); ?>><?php echo esc_html( $name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php
		}

		/**
		 * Render fields when editing an existing amsteam_car_state term.
		 *
		 * @since 1.0.0
		 * @param WP_Term $term Term object.
		 */
		public function edit_form_fields_car_state( $term ) {
			$selected_country = get_term_meta( $term->term_id, 'amsteam_car_state_country', true );
			$countries        = amsteam_get_selected_countries();
			wp_nonce_field( 'amsteam_car_state_meta', 'amsteam_car_state_meta_nonce' );
			?>
			<tr class="form-field term-group-wrap amsteam-select-meta-box-wrap">
				<th scope="row">
					<label for="car_state_country"><?php esc_html_e( 'Country', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<select id="car_state_country" name="car_state_country" class="postform amsteam-car-country-ajax">
						<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
						<?php foreach ( $countries as $code => $name ) : ?>
							<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $code, $selected_country ); ?>><?php echo esc_html( $name ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<?php
		}

		/**
		 * Save amsteam_car_state term meta.
		 *
		 * @since 1.0.0
		 * @param int $term_id Term ID.
		 */
		public function save_car_state_meta( $term_id ) {
			if ( empty( $_POST['amsteam_car_state_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_car_state_meta_nonce'] ) ), 'amsteam_car_state_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_categories' ) ) {
				return;
			}

			$country = isset( $_POST['car_state_country'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_POST['car_state_country'] ) ) ) : '';
			update_term_meta( $term_id, 'amsteam_car_state_country', $country );
		}

		/**
		 * Render fields when adding a new amsteam_car_city term.
		 *
		 * @since 1.0.0
		 */
		public function add_form_fields_car_city() {
			$default_country = amsteam_get_option( 'default_country', 'US' );
			$countries       = amsteam_get_selected_countries();
			$states          = get_terms(
				array(
					'taxonomy'   => 'amsteam_car_state',
					'orderby'    => 'name',
					'order'      => 'ASC',
					'hide_empty' => false,
				)
			);
			wp_nonce_field( 'amsteam_car_city_meta', 'amsteam_car_city_meta_nonce' );
			?>
			<div class="form-field term-group amsteam-select-meta-box-wrap">
				<label for="car_city_country"><?php esc_html_e( 'Country', 'amsteam-car-moto-stock' ); ?></label>
				<select id="car_city_country" name="car_city_country" class="postform amsteam-car-country-ajax">
					<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
					<?php foreach ( $countries as $code => $name ) : ?>
						<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $code, $default_country ); ?>><?php echo esc_html( $name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="form-field term-group amsteam-select-meta-box-wrap">
				<label for="car_city_state"><?php esc_html_e( 'Province / State', 'amsteam-car-moto-stock' ); ?></label>
				<select id="car_city_state" name="car_city_state" data-slug="0" class="postform amsteam-car-state-ajax">
					<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
					<?php if ( ! is_wp_error( $states ) && ! empty( $states ) ) : ?>
						<?php foreach ( $states as $state ) : ?>
							<option value="<?php echo esc_attr( $state->term_id ); ?>"><?php echo esc_html( $state->name ); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<?php
		}

		/**
		 * Render fields when editing an existing amsteam_car_city term.
		 *
		 * @since 1.0.0
		 * @param WP_Term $term Term object.
		 */
		public function edit_form_fields_car_city( $term ) {
			$selected_country = get_term_meta( $term->term_id, 'amsteam_car_city_country', true );
			$selected_state   = get_term_meta( $term->term_id, 'amsteam_car_city_state', true );
			$countries        = amsteam_get_selected_countries();
			$states           = get_terms(
				array(
					'taxonomy'   => 'amsteam_car_state',
					'orderby'    => 'name',
					'order'      => 'ASC',
					'hide_empty' => false,
				)
			);
			wp_nonce_field( 'amsteam_car_city_meta', 'amsteam_car_city_meta_nonce' );
			?>
			<tr class="form-field term-group-wrap amsteam-select-meta-box-wrap">
				<th scope="row">
					<label for="car_city_country"><?php esc_html_e( 'Country', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<select id="car_city_country" name="car_city_country" class="postform amsteam-car-country-ajax">
						<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
						<?php foreach ( $countries as $code => $name ) : ?>
							<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $code, $selected_country ); ?>><?php echo esc_html( $name ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr class="form-field term-group-wrap amsteam-select-meta-box-wrap">
				<th scope="row">
					<label for="car_city_state"><?php esc_html_e( 'Province / State', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<select id="car_city_state" name="car_city_state" data-selected="<?php echo esc_attr( $selected_state ); ?>" data-slug="0" class="postform amsteam-car-state-ajax">
						<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
						<?php if ( ! is_wp_error( $states ) && ! empty( $states ) ) : ?>
							<?php foreach ( $states as $state ) : ?>
								<option value="<?php echo esc_attr( $state->term_id ); ?>" <?php selected( (string) $state->term_id, (string) $selected_state ); ?>><?php echo esc_html( $state->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</td>
			</tr>
			<?php
		}

		/**
		 * Save amsteam_car_city term meta.
		 *
		 * @since 1.0.0
		 * @param int $term_id Term ID.
		 */
		public function save_car_city_meta( $term_id ) {
			if ( empty( $_POST['amsteam_car_city_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_car_city_meta_nonce'] ) ), 'amsteam_car_city_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_categories' ) ) {
				return;
			}

			$country = isset( $_POST['car_city_country'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_POST['car_city_country'] ) ) ) : '';
			$state   = isset( $_POST['car_city_state'] ) ? absint( wp_unslash( $_POST['car_city_state'] ) ) : 0;

			update_term_meta( $term_id, 'amsteam_car_city_country', $country );
			update_term_meta( $term_id, 'amsteam_car_city_state', $state ? $state : '' );
		}

		/**
		 * Render fields when adding a new amsteam_car_neighborhood term.
		 *
		 * @since 1.0.0
		 */
		public function add_form_fields_car_neighborhood() {
			$default_country = amsteam_get_option( 'default_country', 'US' );
			$countries       = amsteam_get_selected_countries();
			$states          = get_terms(
				array(
					'taxonomy'   => 'amsteam_car_state',
					'orderby'    => 'name',
					'order'      => 'ASC',
					'hide_empty' => false,
				)
			);
			$cities          = get_terms(
				array(
					'taxonomy'   => 'amsteam_car_city',
					'orderby'    => 'name',
					'order'      => 'ASC',
					'hide_empty' => false,
				)
			);
			wp_nonce_field( 'amsteam_car_neighborhood_meta', 'amsteam_car_neighborhood_meta_nonce' );
			?>
			<div class="form-field term-group amsteam-select-meta-box-wrap">
				<label for="car_neighborhood_country"><?php esc_html_e( 'Country', 'amsteam-car-moto-stock' ); ?></label>
				<select id="car_neighborhood_country" name="car_neighborhood_country" class="postform amsteam-car-country-ajax">
					<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
					<?php foreach ( $countries as $code => $name ) : ?>
						<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $code, $default_country ); ?>><?php echo esc_html( $name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="form-field term-group amsteam-select-meta-box-wrap">
				<label for="car_neighborhood_state"><?php esc_html_e( 'Province / State', 'amsteam-car-moto-stock' ); ?></label>
				<select id="car_neighborhood_state" name="car_neighborhood_state" data-slug="0" class="postform amsteam-car-state-ajax">
					<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
					<?php if ( ! is_wp_error( $states ) && ! empty( $states ) ) : ?>
						<?php foreach ( $states as $state ) : ?>
							<option value="<?php echo esc_attr( $state->term_id ); ?>"><?php echo esc_html( $state->name ); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div class="form-field term-group amsteam-select-meta-box-wrap">
				<label for="car_neighborhood_city"><?php esc_html_e( 'City', 'amsteam-car-moto-stock' ); ?></label>
				<select id="car_neighborhood_city" name="car_neighborhood_city" data-slug="0" class="postform amsteam-car-city-ajax">
					<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
					<?php if ( ! is_wp_error( $cities ) && ! empty( $cities ) ) : ?>
						<?php foreach ( $cities as $city ) : ?>
							<option value="<?php echo esc_attr( $city->term_id ); ?>"><?php echo esc_html( $city->name ); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<?php
		}

		/**
		 * Render fields when editing an existing amsteam_car_neighborhood term.
		 *
		 * @since 1.0.0
		 * @param WP_Term $term Term object.
		 */
		public function edit_form_fields_car_neighborhood( $term ) {
			$selected_country = get_term_meta( $term->term_id, 'amsteam_car_neighborhood_country', true );
			$selected_state   = get_term_meta( $term->term_id, 'amsteam_car_neighborhood_state', true );
			$selected_city    = get_term_meta( $term->term_id, 'amsteam_car_neighborhood_city', true );
			$countries        = amsteam_get_selected_countries();
			$states           = get_terms(
				array(
					'taxonomy'   => 'amsteam_car_state',
					'orderby'    => 'name',
					'order'      => 'ASC',
					'hide_empty' => false,
				)
			);
			$cities           = get_terms(
				array(
					'taxonomy'   => 'amsteam_car_city',
					'orderby'    => 'name',
					'order'      => 'ASC',
					'hide_empty' => false,
				)
			);
			wp_nonce_field( 'amsteam_car_neighborhood_meta', 'amsteam_car_neighborhood_meta_nonce' );
			?>
			<tr class="form-field term-group-wrap amsteam-select-meta-box-wrap">
				<th scope="row">
					<label for="car_neighborhood_country"><?php esc_html_e( 'Country', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<select id="car_neighborhood_country" name="car_neighborhood_country" class="postform amsteam-car-country-ajax">
						<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
						<?php foreach ( $countries as $code => $name ) : ?>
							<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $code, $selected_country ); ?>><?php echo esc_html( $name ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr class="form-field term-group-wrap amsteam-select-meta-box-wrap">
				<th scope="row">
					<label for="car_neighborhood_state"><?php esc_html_e( 'Province / State', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<select id="car_neighborhood_state" name="car_neighborhood_state" data-selected="<?php echo esc_attr( $selected_state ); ?>" data-slug="0" class="postform amsteam-car-state-ajax">
						<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
						<?php if ( ! is_wp_error( $states ) && ! empty( $states ) ) : ?>
							<?php foreach ( $states as $state ) : ?>
								<option value="<?php echo esc_attr( $state->term_id ); ?>" <?php selected( (string) $state->term_id, (string) $selected_state ); ?>><?php echo esc_html( $state->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</td>
			</tr>
			<tr class="form-field term-group-wrap amsteam-select-meta-box-wrap">
				<th scope="row">
					<label for="car_neighborhood_city"><?php esc_html_e( 'City', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<select id="car_neighborhood_city" name="car_neighborhood_city" data-selected="<?php echo esc_attr( $selected_city ); ?>" data-slug="0" class="postform amsteam-car-city-ajax">
						<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
						<?php if ( ! is_wp_error( $cities ) && ! empty( $cities ) ) : ?>
							<?php foreach ( $cities as $city ) : ?>
								<option value="<?php echo esc_attr( $city->term_id ); ?>" <?php selected( (string) $city->term_id, (string) $selected_city ); ?>><?php echo esc_html( $city->name ); ?></option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</td>
			</tr>
			<?php
		}

		/**
		 * Save amsteam_car_neighborhood term meta.
		 *
		 * @since 1.0.0
		 * @param int $term_id Term ID.
		 */
		public function save_car_neighborhood_meta( $term_id ) {
			if ( empty( $_POST['amsteam_car_neighborhood_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_car_neighborhood_meta_nonce'] ) ), 'amsteam_car_neighborhood_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_categories' ) ) {
				return;
			}

			$country = isset( $_POST['car_neighborhood_country'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_POST['car_neighborhood_country'] ) ) ) : '';
			$state   = isset( $_POST['car_neighborhood_state'] ) ? absint( wp_unslash( $_POST['car_neighborhood_state'] ) ) : 0;
			$city    = isset( $_POST['car_neighborhood_city'] ) ? absint( wp_unslash( $_POST['car_neighborhood_city'] ) ) : 0;

			update_term_meta( $term_id, 'amsteam_car_neighborhood_country', $country );
			update_term_meta( $term_id, 'amsteam_car_neighborhood_state', $state ? $state : '' );
			update_term_meta( $term_id, 'amsteam_car_neighborhood_city', $city ? $city : '' );
		}

		/**
		 * Render fields when adding a new amsteam_car_status term.
		 *
		 * @since 1.0.0
		 */
		public function add_form_fields_car_status() {
			wp_nonce_field( 'amsteam_car_status_meta', 'amsteam_car_status_meta_nonce' );
			?>
			<div class="form-field term-group">
				<label for="car_status_color"><?php esc_html_e( 'Background Color', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="car_status_color" name="car_status_color" value="#888888" class="amsteam-color-picker" />
				<p class="description"><?php esc_html_e( 'Set background color for status badge.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
			<div class="form-field term-group">
				<label for="car_status_order_number"><?php esc_html_e( 'Order Number', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="car_status_order_number" name="car_status_order_number" value="1" min="0" step="1" />
				<p class="description"><?php esc_html_e( 'The number used to sort statuses.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
			<?php
		}

		/**
		 * Render fields when editing an existing amsteam_car_status term.
		 *
		 * @since 1.0.0
		 * @param WP_Term $term Term object.
		 */
		public function edit_form_fields_car_status( $term ) {
			$color        = get_term_meta( $term->term_id, 'amsteam_car_status_color', true );
			$order_number = get_term_meta( $term->term_id, 'amsteam_car_status_order_number', true );
			if ( empty( $color ) ) {
				$color = '#888888';
			}
			if ( '' === $order_number ) {
				$order_number = 1;
			}
			wp_nonce_field( 'amsteam_car_status_meta', 'amsteam_car_status_meta_nonce' );
			?>
			<tr class="form-field term-group-wrap">
				<th scope="row">
					<label for="car_status_color"><?php esc_html_e( 'Background Color', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<input type="text" id="car_status_color" name="car_status_color" value="<?php echo esc_attr( $color ); ?>" class="amsteam-color-picker" />
					<p class="description"><?php esc_html_e( 'Set background color for status badge.', 'amsteam-car-moto-stock' ); ?></p>
				</td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row">
					<label for="car_status_order_number"><?php esc_html_e( 'Order Number', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<input type="number" id="car_status_order_number" name="car_status_order_number" value="<?php echo esc_attr( $order_number ); ?>" min="0" step="1" />
					<p class="description"><?php esc_html_e( 'The number used to sort statuses.', 'amsteam-car-moto-stock' ); ?></p>
				</td>
			</tr>
			<?php
		}

		/**
		 * Save amsteam_car_status term meta.
		 *
		 * @since 1.0.0
		 * @param int $term_id Term ID.
		 */
		public function save_car_status_meta( $term_id ) {
			if ( empty( $_POST['amsteam_car_status_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_car_status_meta_nonce'] ) ), 'amsteam_car_status_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_categories' ) ) {
				return;
			}

			$color        = isset( $_POST['car_status_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['car_status_color'] ) ) : '#888888';
			$order_number = isset( $_POST['car_status_order_number'] ) ? absint( wp_unslash( $_POST['car_status_order_number'] ) ) : 1;

			update_term_meta( $term_id, 'amsteam_car_status_color', $color ? $color : '#888888' );
			update_term_meta( $term_id, 'amsteam_car_status_order_number', $order_number );
		}

		/**
		 * Render fields when adding a new amsteam_car_label term.
		 *
		 * @since 1.0.0
		 */
		public function add_form_fields_car_label() {
			wp_nonce_field( 'amsteam_car_label_meta', 'amsteam_car_label_meta_nonce' );
			?>
			<div class="form-field term-group">
				<label for="car_label_color"><?php esc_html_e( 'Background Color', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="car_label_color" name="car_label_color" value="#888888" class="amsteam-color-picker" />
				<p class="description"><?php esc_html_e( 'Set background color for label badge.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
			<?php
		}

		/**
		 * Render fields when editing an existing amsteam_car_label term.
		 *
		 * @since 1.0.0
		 * @param WP_Term $term Term object.
		 */
		public function edit_form_fields_car_label( $term ) {
			$color = get_term_meta( $term->term_id, 'amsteam_car_label_color', true );
			if ( empty( $color ) ) {
				$color = '#888888';
			}
			wp_nonce_field( 'amsteam_car_label_meta', 'amsteam_car_label_meta_nonce' );
			?>
			<tr class="form-field term-group-wrap">
				<th scope="row">
					<label for="car_label_color"><?php esc_html_e( 'Background Color', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<input type="text" id="car_label_color" name="car_label_color" value="<?php echo esc_attr( $color ); ?>" class="amsteam-color-picker" />
					<p class="description"><?php esc_html_e( 'Set background color for label badge.', 'amsteam-car-moto-stock' ); ?></p>
				</td>
			</tr>
			<?php
		}

		/**
		 * Save amsteam_car_label term meta.
		 *
		 * @since 1.0.0
		 * @param int $term_id Term ID.
		 */
		public function save_car_label_meta( $term_id ) {
			if ( empty( $_POST['amsteam_car_label_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_car_label_meta_nonce'] ) ), 'amsteam_car_label_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_categories' ) ) {
				return;
			}

			$color = isset( $_POST['car_label_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['car_label_color'] ) ) : '#888888';
			update_term_meta( $term_id, 'amsteam_car_label_color', $color ? $color : '#888888' );
		}

		/**
		 * Render fields when adding a new amsteam_car_type term.
		 *
		 * @since 1.0.0
		 */
		public function add_form_fields_car_type() {
			wp_nonce_field( 'amsteam_car_type_meta', 'amsteam_car_type_meta_nonce' );
			?>
			<div class="form-field term-group amsteam-icon-field-wrap">
				<label><?php esc_html_e( 'Icon Image', 'amsteam-car-moto-stock' ); ?></label>
				<input type="hidden" name="car_type_icon[id]" class="amsteam-icon-id" value="" />
				<input type="hidden" name="car_type_icon[url]" class="amsteam-icon-url" value="" />
				<div class="amsteam-icon-preview"></div>
				<button type="button" class="button button-secondary amsteam-upload-icon-btn"><?php esc_html_e( 'Upload / Select Icon', 'amsteam-car-moto-stock' ); ?></button>
				<button type="button" class="button button-link-delete amsteam-remove-icon-btn hidden"><?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?></button>
				<p class="description"><?php esc_html_e( 'Icon displayed on map markers for this vehicle type.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
			<?php
		}

		/**
		 * Render fields when editing an existing amsteam_car_type term.
		 *
		 * @since 1.0.0
		 * @param WP_Term $term Term object.
		 */
		public function edit_form_fields_car_type( $term ) {
			$icon     = get_term_meta( $term->term_id, 'amsteam_car_type_icon', true );
			$icon_id  = is_array( $icon ) && isset( $icon['id'] ) ? absint( $icon['id'] ) : 0;
			$icon_url = is_array( $icon ) && isset( $icon['url'] ) ? $icon['url'] : '';
			wp_nonce_field( 'amsteam_car_type_meta', 'amsteam_car_type_meta_nonce' );
			?>
			<tr class="form-field term-group-wrap amsteam-icon-field-wrap">
				<th scope="row">
					<label><?php esc_html_e( 'Icon Image', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<input type="hidden" name="car_type_icon[id]" class="amsteam-icon-id" value="<?php echo esc_attr( $icon_id ); ?>" />
					<input type="hidden" name="car_type_icon[url]" class="amsteam-icon-url" value="<?php echo esc_url( $icon_url ); ?>" />
					<div class="amsteam-icon-preview">
						<?php if ( ! empty( $icon_url ) ) : ?>
							<img src="<?php echo esc_url( $icon_url ); ?>" alt="" />
						<?php endif; ?>
					</div>
					<button type="button" class="button button-secondary amsteam-upload-icon-btn"><?php esc_html_e( 'Upload / Select Icon', 'amsteam-car-moto-stock' ); ?></button>
					<button type="button" class="button button-link-delete amsteam-remove-icon-btn <?php echo empty( $icon_url ) ? 'hidden' : ''; ?>"><?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?></button>
					<p class="description"><?php esc_html_e( 'Icon displayed on map markers for this vehicle type.', 'amsteam-car-moto-stock' ); ?></p>
				</td>
			</tr>
			<?php
		}

		/**
		 * Save amsteam_car_type term meta.
		 *
		 * @since 1.0.0
		 * @param int $term_id Term ID.
		 */
		public function save_car_type_meta( $term_id ) {
			if ( empty( $_POST['amsteam_car_type_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_car_type_meta_nonce'] ) ), 'amsteam_car_type_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_categories' ) ) {
				return;
			}

			$icon_id  = isset( $_POST['car_type_icon']['id'] ) ? absint( wp_unslash( $_POST['car_type_icon']['id'] ) ) : 0;
			$icon_url = isset( $_POST['car_type_icon']['url'] ) ? esc_url_raw( wp_unslash( $_POST['car_type_icon']['url'] ) ) : '';

			if ( $icon_id || ! empty( $icon_url ) ) {
				update_term_meta(
					$term_id,
					'amsteam_car_type_icon',
					array(
						'id'  => $icon_id,
						'url' => $icon_url,
					)
				);
			} else {
				delete_term_meta( $term_id, 'amsteam_car_type_icon' );
			}
		}

		/**
		 * Render fields when adding a new amsteam_dealer term.
		 *
		 * @since 1.0.0
		 */
		public function add_form_fields_dealer() {
			wp_nonce_field( 'amsteam_dealer_meta', 'amsteam_dealer_meta_nonce' );
			?>
			<div class="form-field term-group">
				<label for="dealer_des"><?php esc_html_e( 'Content', 'amsteam-car-moto-stock' ); ?></label>
				<?php
				wp_editor(
					'',
					'dealer_des',
					array(
						'textarea_name' => 'dealer_des',
						'textarea_rows' => 8,
						'media_buttons' => true,
					)
				);
				?>
			</div>
			<div class="form-field term-group amsteam-icon-field-wrap">
				<label><?php esc_html_e( 'Logo', 'amsteam-car-moto-stock' ); ?></label>
				<div class="amsteam-media-control">
					<div class="amsteam-icon-preview"></div>
					<div class="amsteam-media-inputs">
						<input type="hidden" name="dealer_logo[id]" class="amsteam-icon-id" value="" />
						<input type="text" name="dealer_logo[url]" class="amsteam-icon-url regular-text" value="" placeholder="<?php esc_attr_e( 'No image selected', 'amsteam-car-moto-stock' ); ?>" readonly="readonly" />
						<div class="amsteam-media-buttons">
							<button type="button" class="button button-secondary amsteam-upload-icon-btn"><?php esc_html_e( 'Select Image', 'amsteam-car-moto-stock' ); ?></button>
							<button type="button" class="button button-secondary amsteam-remove-icon-btn"><?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?></button>
						</div>
					</div>
				</div>
			</div>
			<div class="form-field term-group">
				<label for="dealer_address"><?php esc_html_e( 'Address', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="dealer_address" name="dealer_address" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_map_location"><?php esc_html_e( 'Map Coordinates (Lat, Lng)', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="dealer_map_location" name="dealer_map_location" value="" placeholder="55.7558, 37.6173" />
				<?php
				self::render_map_picker_field(
					array(
						'address_input_id'  => 'dealer_address',
						'location_input_id' => 'dealer_map_location',
					)
				);
				?>
			</div>
			<div class="form-field term-group">
				<label for="dealer_phone"><?php esc_html_e( 'Phone', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="dealer_phone" name="dealer_phone" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_email"><?php esc_html_e( 'Email', 'amsteam-car-moto-stock' ); ?></label>
				<input type="email" id="dealer_email" name="dealer_email" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_website"><?php esc_html_e( 'Website URL', 'amsteam-car-moto-stock' ); ?></label>
				<input type="url" id="dealer_website" name="dealer_website" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_license"><?php esc_html_e( 'License / Tax ID', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="dealer_license" name="dealer_license" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_whatsapp"><?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="dealer_whatsapp" name="dealer_whatsapp" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_telegram"><?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="dealer_telegram" name="dealer_telegram" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_youtube"><?php esc_html_e( 'YouTube URL', 'amsteam-car-moto-stock' ); ?></label>
				<input type="url" id="dealer_youtube" name="dealer_youtube" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_instagram"><?php esc_html_e( 'Instagram URL', 'amsteam-car-moto-stock' ); ?></label>
				<input type="url" id="dealer_instagram" name="dealer_instagram" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_tiktok"><?php esc_html_e( 'TikTok URL', 'amsteam-car-moto-stock' ); ?></label>
				<input type="url" id="dealer_tiktok" name="dealer_tiktok" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_facebook"><?php esc_html_e( 'Facebook URL', 'amsteam-car-moto-stock' ); ?></label>
				<input type="url" id="dealer_facebook" name="dealer_facebook" value="" />
			</div>
			<div class="form-field term-group">
				<label for="dealer_twitter"><?php esc_html_e( 'Twitter / X URL', 'amsteam-car-moto-stock' ); ?></label>
				<input type="url" id="dealer_twitter" name="dealer_twitter" value="" />
			</div>
			<?php
		}

		/**
		 * Render fields when editing an existing amsteam_dealer term.
		 *
		 * @since 1.0.0
		 * @param WP_Term $term Term object.
		 */
		public function edit_form_fields_dealer( $term ) {
			$dealer_des   = get_term_meta( $term->term_id, 'amsteam_dealer_des', true );
			$logo         = get_term_meta( $term->term_id, 'amsteam_dealer_logo', true );
			$logo_id      = is_array( $logo ) && isset( $logo['id'] ) ? absint( $logo['id'] ) : 0;
			$logo_url     = is_array( $logo ) && isset( $logo['url'] ) ? $logo['url'] : '';
			$address      = get_term_meta( $term->term_id, 'amsteam_dealer_address', true );
			$map_location = get_term_meta( $term->term_id, 'amsteam_dealer_map_location', true );
			$phone        = get_term_meta( $term->term_id, 'amsteam_dealer_phone', true );
			$email        = get_term_meta( $term->term_id, 'amsteam_dealer_email', true );
			$website      = get_term_meta( $term->term_id, 'amsteam_dealer_website', true );
			$license      = get_term_meta( $term->term_id, 'amsteam_dealer_license', true );
			$whatsapp     = get_term_meta( $term->term_id, 'amsteam_dealer_whatsapp', true );
			$telegram     = get_term_meta( $term->term_id, 'amsteam_dealer_telegram', true );
			$youtube      = get_term_meta( $term->term_id, 'amsteam_dealer_youtube', true );
			$instagram    = get_term_meta( $term->term_id, 'amsteam_dealer_instagram', true );
			$tiktok       = get_term_meta( $term->term_id, 'amsteam_dealer_tiktok', true );
			$facebook     = get_term_meta( $term->term_id, 'amsteam_dealer_facebook', true );
			$twitter      = get_term_meta( $term->term_id, 'amsteam_dealer_twitter', true );

			wp_nonce_field( 'amsteam_dealer_meta', 'amsteam_dealer_meta_nonce' );
			?>
			<tr class="form-field term-group-wrap">
				<th scope="row">
					<label for="dealer_des"><?php esc_html_e( 'Content', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<?php
					wp_editor(
						$dealer_des,
						'dealer_des',
						array(
							'textarea_name' => 'dealer_des',
							'textarea_rows' => 10,
							'media_buttons' => true,
						)
					);
					?>
				</td>
			</tr>
			<tr class="form-field term-group-wrap amsteam-icon-field-wrap">
				<th scope="row">
					<label><?php esc_html_e( 'Logo', 'amsteam-car-moto-stock' ); ?></label>
				</th>
				<td>
					<div class="amsteam-media-control">
						<div class="amsteam-icon-preview">
							<?php if ( ! empty( $logo_url ) ) : ?>
								<img src="<?php echo esc_url( $logo_url ); ?>" alt="" />
							<?php endif; ?>
						</div>
						<div class="amsteam-media-inputs">
							<input type="hidden" name="dealer_logo[id]" class="amsteam-icon-id" value="<?php echo esc_attr( $logo_id ); ?>" />
							<input type="text" name="dealer_logo[url]" class="amsteam-icon-url regular-text" value="<?php echo esc_url( $logo_url ); ?>" placeholder="<?php esc_attr_e( 'No image selected', 'amsteam-car-moto-stock' ); ?>" readonly="readonly" />
							<div class="amsteam-media-buttons">
								<button type="button" class="button button-secondary amsteam-upload-icon-btn"><?php esc_html_e( 'Select Image', 'amsteam-car-moto-stock' ); ?></button>
								<button type="button" class="button button-secondary amsteam-remove-icon-btn"><?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?></button>
							</div>
						</div>
					</div>
				</td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_address"><?php esc_html_e( 'Address', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="text" id="dealer_address" name="dealer_address" value="<?php echo esc_attr( $address ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_map_location"><?php esc_html_e( 'Map Coordinates (Lat, Lng)', 'amsteam-car-moto-stock' ); ?></label></th>
				<td>
					<input type="text" id="dealer_map_location" name="dealer_map_location" value="<?php echo esc_attr( $map_location ); ?>" placeholder="55.7558, 37.6173" />
					<?php
					self::render_map_picker_field(
						array(
							'address_input_id'  => 'dealer_address',
							'location_input_id' => 'dealer_map_location',
							'address_value'     => $address,
							'location_value'    => $map_location,
						)
					);
					?>
				</td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_phone"><?php esc_html_e( 'Phone', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="text" id="dealer_phone" name="dealer_phone" value="<?php echo esc_attr( $phone ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_email"><?php esc_html_e( 'Email', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="email" id="dealer_email" name="dealer_email" value="<?php echo esc_attr( $email ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_website"><?php esc_html_e( 'Website URL', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="url" id="dealer_website" name="dealer_website" value="<?php echo esc_url( $website ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_license"><?php esc_html_e( 'License / Tax ID', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="text" id="dealer_license" name="dealer_license" value="<?php echo esc_attr( $license ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_whatsapp"><?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="text" id="dealer_whatsapp" name="dealer_whatsapp" value="<?php echo esc_attr( $whatsapp ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_telegram"><?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="text" id="dealer_telegram" name="dealer_telegram" value="<?php echo esc_attr( $telegram ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_youtube"><?php esc_html_e( 'YouTube URL', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="url" id="dealer_youtube" name="dealer_youtube" value="<?php echo esc_url( $youtube ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_instagram"><?php esc_html_e( 'Instagram URL', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="url" id="dealer_instagram" name="dealer_instagram" value="<?php echo esc_url( $instagram ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_tiktok"><?php esc_html_e( 'TikTok URL', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="url" id="dealer_tiktok" name="dealer_tiktok" value="<?php echo esc_url( $tiktok ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_facebook"><?php esc_html_e( 'Facebook URL', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="url" id="dealer_facebook" name="dealer_facebook" value="<?php echo esc_url( $facebook ); ?>" /></td>
			</tr>
			<tr class="form-field term-group-wrap">
				<th scope="row"><label for="dealer_twitter"><?php esc_html_e( 'Twitter / X URL', 'amsteam-car-moto-stock' ); ?></label></th>
				<td><input type="url" id="dealer_twitter" name="dealer_twitter" value="<?php echo esc_url( $twitter ); ?>" /></td>
			</tr>
			<?php
		}

		/**
		 * Save amsteam_dealer term meta.
		 *
		 * @since 1.0.0
		 * @param int $term_id Term ID.
		 */
		public function save_dealer_meta( $term_id ) {
			if ( empty( $_POST['amsteam_dealer_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_dealer_meta_nonce'] ) ), 'amsteam_dealer_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_categories' ) ) {
				return;
			}

			$dealer_des = isset( $_POST['dealer_des'] ) ? wp_kses_post( wp_unslash( $_POST['dealer_des'] ) ) : '';
			update_term_meta( $term_id, 'amsteam_dealer_des', $dealer_des );

			$logo_id  = isset( $_POST['dealer_logo']['id'] ) ? absint( wp_unslash( $_POST['dealer_logo']['id'] ) ) : 0;
			$logo_url = isset( $_POST['dealer_logo']['url'] ) ? esc_url_raw( wp_unslash( $_POST['dealer_logo']['url'] ) ) : '';

			if ( $logo_id || ! empty( $logo_url ) ) {
				update_term_meta(
					$term_id,
					'amsteam_dealer_logo',
					array(
						'id'  => $logo_id,
						'url' => $logo_url,
					)
				);
			} else {
				delete_term_meta( $term_id, 'amsteam_dealer_logo' );
			}

			$text_fields = array(
				'dealer_address',
				'dealer_map_location',
				'dealer_phone',
				'dealer_license',
				'dealer_whatsapp',
				'dealer_telegram',
			);

			foreach ( $text_fields as $field ) {
				$value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
				update_term_meta( $term_id, 'amsteam_' . $field, $value );
			}

			$email = isset( $_POST['dealer_email'] ) ? sanitize_email( wp_unslash( $_POST['dealer_email'] ) ) : '';
			update_term_meta( $term_id, 'amsteam_dealer_email', $email );

			$url_fields = array(
				'dealer_website',
				'dealer_youtube',
				'dealer_instagram',
				'dealer_tiktok',
				'dealer_facebook',
				'dealer_twitter',
			);

			foreach ( $url_fields as $field ) {
				$value = isset( $_POST[ $field ] ) ? esc_url_raw( wp_unslash( $_POST[ $field ] ) ) : '';
				update_term_meta( $term_id, 'amsteam_' . $field, $value );
			}
		}

		/**
		 * Register post meta box hooks.
		 *
		 * @since 1.0.0
		 */
		public function register_post_meta_hooks() {
			add_action( 'add_meta_boxes', array( $this, 'register_meta_boxes' ) );
			add_action( 'save_post_amsteam_manager', array( $this, 'save_manager_meta' ) );
			add_action( 'save_post_amsteam_car', array( $this, 'save_car_meta' ) );
			add_action( 'save_post_amsteam_package', array( $this, 'save_package_meta' ) );
			add_action( 'save_post_amsteam_user_pack', array( $this, 'save_user_package_meta' ) );
			add_action( 'save_post_amsteam_invoice', array( $this, 'save_invoice_meta' ) );
		}

		/**
		 * Register custom post meta boxes.
		 *
		 * @since 1.0.0
		 */
		public function register_meta_boxes() {
			add_meta_box(
				'amsteam_manager_details',
				esc_html__( 'Manager Details', 'amsteam-car-moto-stock' ),
				array( $this, 'render_manager_meta_box' ),
				'amsteam_manager',
				'normal',
				'high'
			);

			add_meta_box(
				'amsteam_car_details',
				esc_html__( 'Vehicle Details', 'amsteam-car-moto-stock' ),
				array( $this, 'render_car_meta_box' ),
				'amsteam_car',
				'normal',
				'high'
			);

			add_meta_box(
				'amsteam_car_featured',
				esc_html__( 'Featured Vehicle', 'amsteam-car-moto-stock' ),
				array( $this, 'render_car_featured_meta_box' ),
				'amsteam_car',
				'side',
				'default'
			);

			add_meta_box(
				'amsteam_package_details',
				esc_html__( 'Package Details', 'amsteam-car-moto-stock' ),
				array( $this, 'render_package_meta_box' ),
				'amsteam_package',
				'normal',
				'high'
			);

			add_meta_box(
				'amsteam_user_package_details',
				esc_html__( 'User Package Details', 'amsteam-car-moto-stock' ),
				array( $this, 'render_user_package_meta_box' ),
				'amsteam_user_pack',
				'normal',
				'high'
			);

			add_meta_box(
				'amsteam_invoice_details',
				esc_html__( 'Invoice Details', 'amsteam-car-moto-stock' ),
				array( $this, 'render_invoice_meta_box' ),
				'amsteam_invoice',
				'normal',
				'high'
			);

			add_meta_box(
				'amsteam_trans_action_details',
				esc_html__( 'Transaction Details', 'amsteam-car-moto-stock' ),
				array( $this, 'render_trans_action_meta_box' ),
				'amsteam_transaction',
				'normal',
				'high'
			);
		}

		/**
		 * Render Manager Details meta box from template.
		 *
		 * @since 1.0.0
		 * @param WP_Post $post Current post object.
		 */
		public function render_manager_meta_box( $post ) {
			if ( ! ( $post instanceof WP_Post ) ) {
				return;
			}

			$template = AMSTEAM_PLUGIN_DIR . 'admin/templates/metaboxes/manager-metabox.php';
			if ( file_exists( $template ) ) {
				include $template;
			}
		}

		/**
		 * Render Vehicle Details meta box from template.
		 *
		 * @since 1.0.0
		 * @param WP_Post $post Current post object.
		 */
		public function render_car_meta_box( $post ) {
			if ( ! ( $post instanceof WP_Post ) ) {
				return;
			}

			$template = AMSTEAM_PLUGIN_DIR . 'admin/templates/metaboxes/car-metabox.php';
			if ( file_exists( $template ) ) {
				include $template;
			}
		}

		/**
		 * Render Featured Vehicle sidebar meta box.
		 *
		 * @since 1.0.0
		 * @param WP_Post $post Current post object.
		 */
		public function render_car_featured_meta_box( $post ) {
			if ( ! ( $post instanceof WP_Post ) ) {
				return;
			}

			$prefix      = AMSTEAM_METABOX_PREFIX;
			$is_featured = (int) get_post_meta( $post->ID, $prefix . 'car_featured', true );
			?>
			<p>
				<label for="amsteam_car_featured_cb">
					<input type="checkbox" id="amsteam_car_featured_cb" name="<?php echo esc_attr( $prefix . 'car_featured' ); ?>" value="1" <?php checked( $is_featured, 1 ); ?> />
					<?php esc_html_e( 'Mark this vehicle as Featured', 'amsteam-car-moto-stock' ); ?>
				</label>
			</p>
			<p class="description">
				<?php esc_html_e( 'Featured vehicles are highlighted in listings and featured sliders.', 'amsteam-car-moto-stock' ); ?>
			</p>
			<?php
		}

		/**
		 * Save Car (Vehicle) post meta, features taxonomy, and map location sync.
		 *
		 * @since 1.0.0
		 * @param int $post_id Post ID.
		 */
		public function save_car_meta( $post_id ) {
			if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_car_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_car_meta_nonce'] ) ), 'amsteam_car_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				return;
			}

			$prefix = AMSTEAM_METABOX_PREFIX;

			$text_fields = array(
				'car_year',
				'car_condition',
				'car_mileage',
				'car_owners',
				'car_exterior_color',
				'car_interior_color',
				'car_steering',
				'car_doors',
				'car_seats',
				'car_identity',
				'car_vin',
				'car_horsepower',
				'car_engine_size',
				'car_fuel_economy',
				'car_transmission',
				'car_drive_type',
				'car_fuel',
				'car_price_prefix',
				'car_price_postfix',
				'car_address',
				'car_zip',
				'car_map_location',
				'car_virtual_tour_type',
				'car_agent_display_option',
				'car_other_contact_name',
				'car_other_contact_phone',
				'car_other_contact_whatsapp',
				'car_other_contact_telegram',
			);

			foreach ( $text_fields as $field ) {
				$key   = $prefix . $field;
				$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
				update_post_meta( $post_id, $key, $value );
			}

			$raw_price_input  = isset( $_POST[ $prefix . 'car_price' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $prefix . 'car_price' ] ) ) : '';
			$normalized_price = str_replace( array( ' ', ',' ), array( '', '.' ), $raw_price_input );
			$raw_price        = ( '' !== $normalized_price && is_numeric( $normalized_price ) && (float) $normalized_price >= 0 ) ? $normalized_price : '';

			$price_unit = isset( $_POST[ $prefix . 'car_price_unit' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'car_price_unit' ] ) ) : 1;
			if ( $price_unit < 1 ) {
				$price_unit = 1;
			}
			$price_on_call = isset( $_POST[ $prefix . 'car_price_on_call' ] ) ? 1 : 0;

			update_post_meta( $post_id, $prefix . 'car_price', $raw_price );
			update_post_meta( $post_id, $prefix . 'car_price_unit', (string) $price_unit );
			update_post_meta( $post_id, $prefix . 'car_price_on_call', $price_on_call );

			if ( '' !== $raw_price ) {
				update_post_meta( $post_id, $prefix . 'car_price_calculated', (float) $raw_price * $price_unit );
			} else {
				update_post_meta( $post_id, $prefix . 'car_price_calculated', '' );
			}

			// Additional specifications repeater.
			$add_features = array();
			if ( ! empty( $_POST[ $prefix . 'car_additional_features' ]['title'] ) && is_array( $_POST[ $prefix . 'car_additional_features' ]['title'] ) ) {
				$titles = map_deep( wp_unslash( $_POST[ $prefix . 'car_additional_features' ]['title'] ), 'sanitize_text_field' );
				$values = isset( $_POST[ $prefix . 'car_additional_features' ]['value'] ) && is_array( $_POST[ $prefix . 'car_additional_features' ]['value'] )
					? map_deep( wp_unslash( $_POST[ $prefix . 'car_additional_features' ]['value'] ), 'sanitize_text_field' )
					: array();

				foreach ( $titles as $idx => $title ) {
					$val = isset( $values[ $idx ] ) ? $values[ $idx ] : '';
					if ( '' !== $title || '' !== $val ) {
						$add_features[] = array(
							'title' => $title,
							'value' => $val,
						);
					}
				}
			}
			update_post_meta( $post_id, $prefix . 'car_additional_features', $add_features );

			// Car features taxonomy terms.
			$feature_ids = array();
			if ( ! empty( $_POST['amsteam_car_features'] ) && is_array( $_POST['amsteam_car_features'] ) ) {
				$feature_ids = array_filter( array_map( 'absint', wp_unslash( $_POST['amsteam_car_features'] ) ) );
			}
			wp_set_object_terms( $post_id, $feature_ids, 'amsteam_car_features', false );

			// Gallery images & file attachments (pipe-separated IDs).
			foreach ( array( 'car_images', 'car_attachments' ) as $media_list_field ) {
				$key     = $prefix . $media_list_field;
				$raw_ids = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
				$clean   = implode( '|', array_filter( array_map( 'absint', explode( '|', $raw_ids ) ) ) );
				update_post_meta( $post_id, $key, $clean );
			}

			// Single attachment IDs.
			foreach ( array( 'car_video_file', 'car_video_image', 'car_image_360', 'car_manager_id' ) as $int_field ) {
				$key = $prefix . $int_field;
				$val = isset( $_POST[ $key ] ) ? absint( wp_unslash( $_POST[ $key ] ) ) : 0;
				update_post_meta( $post_id, $key, $val );
			}

			// URLs, email, virtual tour & private note.
			$video_url = isset( $_POST[ $prefix . 'car_video_url' ] ) ? esc_url_raw( wp_unslash( $_POST[ $prefix . 'car_video_url' ] ) ) : '';
			update_post_meta( $post_id, $prefix . 'car_video_url', $video_url );

			$other_mail = isset( $_POST[ $prefix . 'car_other_contact_mail' ] ) ? sanitize_email( wp_unslash( $_POST[ $prefix . 'car_other_contact_mail' ] ) ) : '';
			update_post_meta( $post_id, $prefix . 'car_other_contact_mail', $other_mail );

			if ( isset( $_POST[ $prefix . 'car_virtual_tour' ] ) ) {
				$virtual_tour = current_user_can( 'unfiltered_html' )
					? wp_kses( wp_unslash( $_POST[ $prefix . 'car_virtual_tour' ] ), amsteam_get_allowed_embed_html() )
					: wp_kses_post( wp_unslash( $_POST[ $prefix . 'car_virtual_tour' ] ) );
			} else {
				$virtual_tour = '';
			}
			update_post_meta( $post_id, $prefix . 'car_virtual_tour', $virtual_tour );

			$private_note = isset( $_POST[ $prefix . 'car_private_note' ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $prefix . 'car_private_note' ] ) ) : '';
			update_post_meta( $post_id, $prefix . 'car_private_note', $private_note );

			// Featured Vehicle sidebar checkbox + timestamp.
			$old_featured = (int) get_post_meta( $post_id, $prefix . 'car_featured', true );
			$new_featured = isset( $_POST[ $prefix . 'car_featured' ] ) ? 1 : 0;
			update_post_meta( $post_id, $prefix . 'car_featured', $new_featured );
			if ( 1 === $new_featured && 0 === $old_featured ) {
				update_post_meta( $post_id, $prefix . 'car_featured_datetime', current_time( 'mysql' ) );
			}

			// Sync parsed map address components with location taxonomies if map was used.
			if ( ! empty( $_POST['amsteam_geo'] ) && is_array( $_POST['amsteam_geo'] ) && function_exists( 'amsteam_save_car_location_from_map' ) ) {
				$geo_data = map_deep( wp_unslash( $_POST['amsteam_geo'] ), 'sanitize_text_field' );
				if ( ! empty( array_filter( $geo_data ) ) ) {
					amsteam_save_car_location_from_map( $post_id, $geo_data );
				}
			}
		}

		/**
		 * Save Manager post meta and synchronize with linked WordPress user meta.
		 *
		 * @since 1.0.0
		 * @param int $post_id Post ID.
		 */
		public function save_manager_meta( $post_id ) {
			if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_manager_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_manager_meta_nonce'] ) ), 'amsteam_manager_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				return;
			}

			$prefix      = AMSTEAM_METABOX_PREFIX;
			$old_user_id = absint( get_post_meta( $post_id, $prefix . 'manager_user_id', true ) );
			$new_user_id = isset( $_POST[ $prefix . 'manager_user_id' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'manager_user_id' ] ) ) : 0;

			update_post_meta( $post_id, $prefix . 'manager_user_id', $new_user_id );

			if ( $old_user_id > 0 && $old_user_id !== $new_user_id ) {
				delete_user_meta( $old_user_id, $prefix . 'author_manager_id' );
			}

			$text_fields = array(
				'manager_position',
				'manager_company',
				'manager_licenses',
				'manager_office_address',
				'manager_mobile_number',
				'manager_office_number',
				'manager_whatsapp',
				'manager_telegram',
				'manager_skype',
			);

			$saved_data = array();
			foreach ( $text_fields as $field ) {
				$key                = $prefix . $field;
				$value              = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
				$saved_data[ $key ] = $value;
				update_post_meta( $post_id, $key, $value );
			}

			$email_key                = $prefix . 'manager_email';
			$email_val                = isset( $_POST[ $email_key ] ) ? sanitize_email( wp_unslash( $_POST[ $email_key ] ) ) : '';
			$saved_data[ $email_key ] = $email_val;
			update_post_meta( $post_id, $email_key, $email_val );

			$url_fields = array(
				'manager_website_url',
				'manager_facebook_url',
				'manager_twitter_url',
				'manager_instagram_url',
				'manager_linkedin_url',
				'manager_youtube_url',
				'manager_tiktok_url',
			);

			foreach ( $url_fields as $field ) {
				$key                = $prefix . $field;
				$value              = isset( $_POST[ $key ] ) ? esc_url_raw( wp_unslash( $_POST[ $key ] ) ) : '';
				$saved_data[ $key ] = $value;
				update_post_meta( $post_id, $key, $value );
			}

			if ( $new_user_id > 0 ) {
				update_user_meta( $new_user_id, $prefix . 'author_manager_id', $post_id );

				foreach ( $saved_data as $meta_key => $meta_val ) {
					update_user_meta( $new_user_id, $meta_key, $meta_val );
				}

				$thumb_id = get_post_thumbnail_id( $post_id );
				if ( $thumb_id ) {
					update_user_meta( $new_user_id, $prefix . 'author_custom_picture', wp_get_attachment_url( $thumb_id ) );
					update_user_meta( $new_user_id, $prefix . 'author_picture_id', $thumb_id );
				}

				$post_obj = get_post( $post_id );
				if ( $post_obj instanceof WP_Post && '' !== $post_obj->post_content ) {
					wp_update_user(
						array(
							'ID'          => $new_user_id,
							'description' => $post_obj->post_content,
						)
					);
				}
			}
		}
		/**
		 * Render Package Details meta box from template.
		 *
		 * @since 1.0.0
		 * @param WP_Post $post Current post object.
		 */
		public function render_package_meta_box( $post ) {
			if ( ! ( $post instanceof WP_Post ) ) {
				return;
			}

			$template = AMSTEAM_PLUGIN_DIR . 'admin/templates/metaboxes/package-metabox.php';
			if ( file_exists( $template ) ) {
				include $template;
			}
		}

		/**
		 * Save Package post meta.
		 *
		 * @since 1.0.0
		 * @param int $post_id Post ID.
		 */
		public function save_package_meta( $post_id ) {
			if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_package_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_package_meta_nonce'] ) ), 'amsteam_package_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				return;
			}

			$prefix = AMSTEAM_METABOX_PREFIX;

			$raw_price_input  = isset( $_POST[ $prefix . 'package_price' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $prefix . 'package_price' ] ) ) : '';
			$normalized_price = str_replace( array( ' ', ',' ), array( '', '.' ), $raw_price_input );
			$clean_price      = ( '' !== $normalized_price && is_numeric( $normalized_price ) && (float) $normalized_price >= 0 ) ? $normalized_price : '0';

			$free = isset( $_POST[ $prefix . 'package_free' ] ) ? 1 : 0;
			if ( 1 === $free ) {
				$clean_price = '0';
			}

			$time_unit = isset( $_POST[ $prefix . 'package_time_unit' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'package_time_unit' ] ) ) : 30;
			if ( $time_unit < 1 ) {
				$time_unit = 1;
			}

			$allowed_periods = array( 'Day', 'Week', 'Month', 'Year' );
			$period          = isset( $_POST[ $prefix . 'package_period' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $prefix . 'package_period' ] ) ) : 'Day';
			if ( ! in_array( $period, $allowed_periods, true ) ) {
				$period = 'Day';
			}

			$unlimited_time    = isset( $_POST[ $prefix . 'package_unlimited_time' ] ) ? 1 : 0;
			$num_listings      = isset( $_POST[ $prefix . 'package_number_listings' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'package_number_listings' ] ) ) : 0;
			$unlimited_listing = isset( $_POST[ $prefix . 'package_unlimited_listing' ] ) ? 1 : 0;
			$num_featured      = isset( $_POST[ $prefix . 'package_number_featured' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'package_number_featured' ] ) ) : 0;
			$order             = isset( $_POST[ $prefix . 'package_order' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'package_order' ] ) ) : 0;
			$featured          = ( isset( $_POST[ $prefix . 'package_featured' ] ) && 1 === absint( wp_unslash( $_POST[ $prefix . 'package_featured' ] ) ) ) ? 1 : 0;
			$hidden            = ( isset( $_POST[ $prefix . 'package_visible' ] ) && 1 === absint( wp_unslash( $_POST[ $prefix . 'package_visible' ] ) ) ) ? 1 : 0;

			update_post_meta( $post_id, $prefix . 'package_price', $clean_price );
			update_post_meta( $post_id, $prefix . 'package_free', $free );
			update_post_meta( $post_id, $prefix . 'package_time_unit', $time_unit );
			update_post_meta( $post_id, $prefix . 'package_period', $period );
			update_post_meta( $post_id, $prefix . 'package_unlimited_time', $unlimited_time );
			update_post_meta( $post_id, $prefix . 'package_number_listings', $num_listings );
			update_post_meta( $post_id, $prefix . 'package_unlimited_listing', $unlimited_listing );
			update_post_meta( $post_id, $prefix . 'package_number_featured', $num_featured );
			update_post_meta( $post_id, $prefix . 'package_order', $order );
			update_post_meta( $post_id, $prefix . 'package_featured', $featured );
			update_post_meta( $post_id, $prefix . 'package_visible', $hidden );
		}

		/**
		 * Render User Package Details meta box from template.
		 *
		 * @since 1.0.0
		 * @param WP_Post $post Current post object.
		 */
		public function render_user_package_meta_box( $post ) {
			if ( ! ( $post instanceof WP_Post ) ) {
				return;
			}

			$template = AMSTEAM_PLUGIN_DIR . 'admin/templates/metaboxes/user-package-metabox.php';
			if ( file_exists( $template ) ) {
				include $template;
			}
		}

		/**
		 * Save User Package post meta, sync user meta, and log manual admin assignment.
		 *
		 * @since 1.0.0
		 * @param int $post_id Post ID.
		 */
		public function save_user_package_meta( $post_id ) {
			if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_user_package_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_user_package_meta_nonce'] ) ), 'amsteam_user_package_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				return;
			}

			$prefix = AMSTEAM_METABOX_PREFIX;

			$user_id           = isset( $_POST[ $prefix . 'user_package_user_id' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'user_package_user_id' ] ) ) : 0;
			$package_id        = isset( $_POST[ $prefix . 'user_package_id' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'user_package_id' ] ) ) : 0;
			$num_listings      = isset( $_POST[ $prefix . 'user_package_number_listings' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'user_package_number_listings' ] ) ) : 0;
			$unlimited_listing = isset( $_POST[ $prefix . 'user_package_unlimited_listing' ] ) ? 1 : 0;
			$num_featured      = isset( $_POST[ $prefix . 'user_package_number_featured' ] ) ? absint( wp_unslash( $_POST[ $prefix . 'user_package_number_featured' ] ) ) : 0;
			$activate_date     = isset( $_POST[ $prefix . 'user_package_activate_date' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $prefix . 'user_package_activate_date' ] ) ) : wp_date( 'Y-m-d' );
			$expire_date       = isset( $_POST[ $prefix . 'user_package_expire_date' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $prefix . 'user_package_expire_date' ] ) ) : '';
			$unlimited_time    = isset( $_POST[ $prefix . 'user_package_unlimited_time' ] ) ? 1 : 0;

			$allowed_statuses = array( 'active', 'suspended' );
			$status           = isset( $_POST[ $prefix . 'user_package_status' ] ) ? sanitize_key( wp_unslash( $_POST[ $prefix . 'user_package_status' ] ) ) : 'active';
			if ( ! in_array( $status, $allowed_statuses, true ) ) {
				$status = 'active';
			}

			update_post_meta( $post_id, $prefix . 'user_package_user_id', $user_id );
			update_post_meta( $post_id, $prefix . 'user_package_id', $package_id );
			update_post_meta( $post_id, $prefix . 'user_package_number_listings', $num_listings );
			update_post_meta( $post_id, $prefix . 'user_package_unlimited_listing', $unlimited_listing );
			update_post_meta( $post_id, $prefix . 'user_package_number_featured', $num_featured );
			update_post_meta( $post_id, $prefix . 'user_package_activate_date', $activate_date );
			update_post_meta( $post_id, $prefix . 'user_package_expire_date', $expire_date );
			update_post_meta( $post_id, $prefix . 'user_package_unlimited_time', $unlimited_time );
			update_post_meta( $post_id, $prefix . 'user_package_status', $status );

			if ( $user_id > 0 ) {
				update_user_meta( $user_id, $prefix . 'package_id', $package_id );
				update_user_meta( $user_id, $prefix . 'user_package_id', $post_id );
				update_user_meta( $user_id, $prefix . 'package_number_listings', 1 === $unlimited_listing ? -1 : $num_listings );
				update_user_meta( $user_id, $prefix . 'package_number_featured', $num_featured );
				update_user_meta( $user_id, $prefix . 'package_activate_date', $activate_date );
				update_user_meta( $user_id, $prefix . 'package_expire_date', 1 === $unlimited_time ? '' : $expire_date );
			}

			// Auto-generate readable title if left blank.
			$current_post = get_post( $post_id );
			if ( $current_post instanceof WP_Post && ( '' === trim( $current_post->post_title ) || __( 'Auto Draft', 'amsteam-car-moto-stock' ) === $current_post->post_title ) ) {
				$user_obj  = $user_id > 0 ? get_userdata( $user_id ) : false;
				$pkg_title = $package_id > 0 ? get_the_title( $package_id ) : esc_html__( 'Custom', 'amsteam-car-moto-stock' );
				$user_name = ( $user_obj instanceof WP_User ) ? $user_obj->display_name : esc_html__( 'Guest', 'amsteam-car-moto-stock' );
				$new_title = sprintf( '#%1$d — %2$s (%3$s)', $post_id, $user_name, $pkg_title );

				remove_action( 'save_post_amsteam_user_pack', array( $this, 'save_user_package_meta' ) );
				wp_update_post(
					array(
						'ID'         => $post_id,
						'post_title' => $new_title,
					)
				);
				add_action( 'save_post_amsteam_user_pack', array( $this, 'save_user_package_meta' ) );
			}

			// Log manual admin assignment once in amsteam_transaction.
			$already_logged = (int) get_post_meta( $post_id, $prefix . 'user_package_logged', true );
			if ( 0 === $already_logged && $user_id > 0 && post_type_exists( 'amsteam_transaction' ) ) {
				$log_title = sprintf(
					/* translators: 1: user package ID, 2: package title */
					esc_html__( 'Manual Admin Assignment — Subscription #%1$d (%2$s)', 'amsteam-car-moto-stock' ),
					$post_id,
					$package_id > 0 ? get_the_title( $package_id ) : esc_html__( 'Custom', 'amsteam-car-moto-stock' )
				);

				$log_id = wp_insert_post(
					array(
						'post_title'  => $log_title,
						'post_type'   => 'amsteam_transaction',
						'post_status' => 'publish',
						'post_author' => get_current_user_id(),
					)
				);

				if ( $log_id && ! is_wp_error( $log_id ) ) {
					update_post_meta( $log_id, $prefix . 'trans_action_user_id', $user_id );
					update_post_meta( $log_id, $prefix . 'trans_action_item_id', $package_id );
					update_post_meta( $log_id, $prefix . 'trans_action_user_package_id', $post_id );
					update_post_meta( $log_id, $prefix . 'trans_action_payment_type', 'package' );
					update_post_meta( $log_id, $prefix . 'trans_action_payment_method', 'manual_admin' );
					update_post_meta( $log_id, $prefix . 'trans_action_price', '0' );
					update_post_meta( $log_id, $prefix . 'trans_action_status', 'completed' );
					update_post_meta( $post_id, $prefix . 'user_package_logged', 1 );
				}
			}
		}

		/**
		 * Render Invoice Details meta box from template.
		 *
		 * @since 1.0.0
		 * @param WP_Post $post Current post object.
		 */
		public function render_invoice_meta_box( $post ) {
			if ( ! ( $post instanceof WP_Post ) ) {
				return;
			}

			$template = AMSTEAM_PLUGIN_DIR . 'admin/templates/metaboxes/invoice-metabox.php';
			if ( file_exists( $template ) ) {
				include $template;
			}
		}

		/**
		 * Save Invoice post meta and trigger fulfillment when marked as Paid.
		 *
		 * @since 1.0.0
		 * @param int $post_id Post ID.
		 */
		public function save_invoice_meta( $post_id ) {
			if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
				return;
			}

			if ( empty( $_POST['amsteam_invoice_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['amsteam_invoice_meta_nonce'] ) ), 'amsteam_invoice_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				return;
			}

			$prefix = AMSTEAM_METABOX_PREFIX;

			$trans_id   = isset( $_POST[ $prefix . 'invoice_trans_id' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $prefix . 'invoice_trans_id' ] ) ) : '';
			$new_status = ( isset( $_POST[ $prefix . 'invoice_payment_status' ] ) && 1 === absint( wp_unslash( $_POST[ $prefix . 'invoice_payment_status' ] ) ) ) ? 1 : 0;

			update_post_meta( $post_id, $prefix . 'invoice_trans_id', $trans_id );
			update_post_meta( $post_id, $prefix . 'invoice_payment_status', $new_status );

			if ( 1 === $new_status ) {
				self::fulfill_paid_invoice( $post_id );
			}
		}

		/**
		 * Activate purchased package or vehicle listing once an invoice is paid.
		 *
		 * @since 1.0.0
		 * @param int $invoice_id Invoice post ID.
		 */
		public static function fulfill_paid_invoice( $invoice_id ) {
			$invoice_id = absint( $invoice_id );
			if ( ! $invoice_id ) {
				return;
			}

			$prefix = AMSTEAM_METABOX_PREFIX;
			update_post_meta( $invoice_id, $prefix . 'invoice_payment_status', 1 );

			if ( '' === (string) get_post_meta( $invoice_id, $prefix . 'invoice_payment_date', true ) ) {
				update_post_meta( $invoice_id, $prefix . 'invoice_payment_date', current_time( 'mysql' ) );
			}

			$already_fulfilled = (int) get_post_meta( $invoice_id, $prefix . 'invoice_fulfilled', true );
			if ( 1 === $already_fulfilled ) {
				return;
			}

			$user_id      = absint( get_post_meta( $invoice_id, $prefix . 'invoice_user_id', true ) );
			$item_id      = absint( get_post_meta( $invoice_id, $prefix . 'invoice_item_id', true ) );
			$payment_type = (string) get_post_meta( $invoice_id, $prefix . 'invoice_payment_type', true );
			$price        = (string) get_post_meta( $invoice_id, $prefix . 'invoice_price', true );
			$method       = (string) get_post_meta( $invoice_id, $prefix . 'invoice_payment_method', true );
			$trans_id     = (string) get_post_meta( $invoice_id, $prefix . 'invoice_trans_id', true );

			$user_package_id = 0;

			if ( 'package' === $payment_type && $user_id > 0 && $item_id > 0 ) {
				$num_listings      = absint( get_post_meta( $item_id, $prefix . 'package_number_listings', true ) );
				$unlimited_listing = (int) get_post_meta( $item_id, $prefix . 'package_unlimited_listing', true );
				$num_featured      = absint( get_post_meta( $item_id, $prefix . 'package_number_featured', true ) );
				$time_unit         = absint( get_post_meta( $item_id, $prefix . 'package_time_unit', true ) );
				$period            = (string) get_post_meta( $item_id, $prefix . 'package_period', true );
				$unlimited_time    = (int) get_post_meta( $item_id, $prefix . 'package_unlimited_time', true );

				$time_unit     = $time_unit > 0 ? $time_unit : 30;
				$period        = '' !== $period ? $period : 'Day';
				$activate_date = wp_date( 'Y-m-d' );
				$expire_date   = wp_date( 'Y-m-d', strtotime( '+' . $time_unit . ' ' . strtolower( $period ) ) );

				$user_obj  = get_userdata( $user_id );
				$user_name = ( $user_obj instanceof WP_User ) ? $user_obj->display_name : esc_html__( 'Subscriber', 'amsteam-car-moto-stock' );
				$pkg_title = get_the_title( $item_id );

				$user_package_id = wp_insert_post(
					array(
						'post_title'  => sprintf( '%1$s (%2$s)', $user_name, $pkg_title ),
						'post_type'   => 'amsteam_user_pack',
						'post_status' => 'publish',
						'post_author' => $user_id,
					)
				);

				if ( $user_package_id && ! is_wp_error( $user_package_id ) ) {
					update_post_meta( $user_package_id, $prefix . 'user_package_user_id', $user_id );
					update_post_meta( $user_package_id, $prefix . 'user_package_id', $item_id );
					update_post_meta( $user_package_id, $prefix . 'user_package_number_listings', $num_listings );
					update_post_meta( $user_package_id, $prefix . 'user_package_unlimited_listing', $unlimited_listing );
					update_post_meta( $user_package_id, $prefix . 'user_package_number_featured', $num_featured );
					update_post_meta( $user_package_id, $prefix . 'user_package_activate_date', $activate_date );
					update_post_meta( $user_package_id, $prefix . 'user_package_expire_date', $expire_date );
					update_post_meta( $user_package_id, $prefix . 'user_package_unlimited_time', $unlimited_time );
					update_post_meta( $user_package_id, $prefix . 'user_package_status', 'active' );
					update_post_meta( $user_package_id, $prefix . 'user_package_logged', 1 );

					update_user_meta( $user_id, $prefix . 'package_id', $item_id );
					update_user_meta( $user_id, $prefix . 'user_package_id', $user_package_id );
					update_user_meta( $user_id, $prefix . 'package_number_listings', 1 === $unlimited_listing ? -1 : $num_listings );
					update_user_meta( $user_id, $prefix . 'package_number_featured', $num_featured );
					update_user_meta( $user_id, $prefix . 'package_activate_date', $activate_date );
					update_user_meta( $user_id, $prefix . 'package_expire_date', 1 === $unlimited_time ? '' : $expire_date );
				}
			} elseif ( 'listing' === $payment_type && $item_id > 0 ) {
				update_post_meta( $item_id, $prefix . 'payment_status', 'paid' );
				$car_post = get_post( $item_id );
				if ( $car_post instanceof WP_Post && 'publish' !== $car_post->post_status ) {
					wp_update_post(
						array(
							'ID'          => $item_id,
							'post_status' => 'publish',
						)
					);
				}
			} elseif ( 'upgrade_featured' === $payment_type && $item_id > 0 ) {
				update_post_meta( $item_id, $prefix . 'car_featured', 1 );
				update_post_meta( $item_id, $prefix . 'car_featured_datetime', current_time( 'mysql' ) );
			}

			if ( post_type_exists( 'amsteam_transaction' ) ) {
				$log_title = sprintf(
					/* translators: %d: invoice ID */
					esc_html__( 'Invoice #%d Paid', 'amsteam-car-moto-stock' ),
					$invoice_id
				);

				$log_id = wp_insert_post(
					array(
						'post_title'  => $log_title,
						'post_type'   => 'amsteam_transaction',
						'post_status' => 'publish',
						'post_author' => $user_id > 0 ? $user_id : get_current_user_id(),
					)
				);

				if ( $log_id && ! is_wp_error( $log_id ) ) {
					update_post_meta( $log_id, $prefix . 'trans_action_user_id', $user_id );
					update_post_meta( $log_id, $prefix . 'trans_action_item_id', $item_id );
					update_post_meta( $log_id, $prefix . 'trans_action_invoice_id', $invoice_id );
					update_post_meta( $log_id, $prefix . 'trans_action_user_package_id', $user_package_id );
					update_post_meta( $log_id, $prefix . 'trans_action_payment_type', $payment_type );
					update_post_meta( $log_id, $prefix . 'trans_action_payment_method', $method );
					update_post_meta( $log_id, $prefix . 'trans_action_trans_id', $trans_id );
					update_post_meta( $log_id, $prefix . 'trans_action_price', $price );
					update_post_meta( $log_id, $prefix . 'trans_action_status', 'completed' );
				}
			}

			update_post_meta( $invoice_id, $prefix . 'invoice_fulfilled', 1 );
		}

		/**
		 * Render Transaction Details meta box from template.
		 *
		 * @since 1.0.0
		 * @param WP_Post $post Current post object.
		 */
		public function render_trans_action_meta_box( $post ) {
			if ( ! ( $post instanceof WP_Post ) ) {
				return;
			}

			$template = AMSTEAM_PLUGIN_DIR . 'admin/templates/metaboxes/trans-action-metabox.php';
			if ( file_exists( $template ) ) {
				include $template;
			}
		}
	}
}
