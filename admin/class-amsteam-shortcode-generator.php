<?php
/**
 * Classic Editor shortcode generator button and modal UI.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Shortcode_Generator' ) ) {

	/**
	 * Class Amsteam_Shortcode_Generator.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Shortcode_Generator {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Shortcode_Generator|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Shortcode_Generator
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register Classic Editor hooks when shortcodes are enabled.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			if ( 1 !== absint( amsteam_get_option( 'enable_shortcodes', 1 ) ) ) {
				return;
			}

			add_action( 'media_buttons', array( $this, 'render_editor_button' ), 20 );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
			add_action( 'admin_footer', array( $this, 'render_modal' ) );
		}

		/**
		 * Check if current admin screen is a post/page editor.
		 *
		 * @since  1.0.0
		 * @return bool
		 */
		private function is_editor_screen() {
			global $pagenow;
			return in_array( $pagenow, array( 'post.php', 'post-new.php' ), true );
		}

		/**
		 * Enqueue generator stylesheet and JavaScript on post editor screens.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function enqueue_assets() {
			if ( ! $this->is_editor_screen() ) {
				return;
			}

			$min_css = 1 === absint( amsteam_get_option( 'enable_min_css', 0 ) ) ? '.min' : '';
			$min_js  = 1 === absint( amsteam_get_option( 'enable_min_js', 0 ) ) ? '.min' : '';

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'shortcode-gen-css',
				AMSTEAM_PLUGIN_URL . 'admin/assets/css/shortcode-gen' . $min_css . '.css',
				array(),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			wp_enqueue_script(
				AMSTEAM_PLUGIN_PREFIX . 'shortcode-gen-js',
				AMSTEAM_PLUGIN_URL . 'admin/assets/js/amsteam-shortcode-gen' . $min_js . '.js',
				array( 'jquery' ),
				AMSTEAM_PLUGIN_VER,
				true
			);
		}

		/**
		 * Render "Add Shortcode" button next to "Add Media" in Classic Editor.
		 *
		 * @since  1.0.0
		 * @param  string $editor_id Editor HTML ID.
		 * @return void
		 */
		public function render_editor_button( $editor_id ) {
			if ( ! $this->is_editor_screen() ) {
				return;
			}
			?>
			<button type="button"
				class="button amsteam-open-shortcode-modal"
				data-editor="<?php echo esc_attr( $editor_id ); ?>">
				<span class="dashicons dashicons-car amsteam-sc-btn-icon" aria-hidden="true"></span>
				<?php esc_html_e( 'Add Shortcode', 'amsteam-car-moto-stock' ); ?>
			</button>
			<?php
		}

		/**
		 * Get taxonomy terms options for dropdown selectors in the modal.
		 *
		 * @since  1.0.0
		 * @param  string $taxonomy Taxonomy slug.
		 * @return array<string, string>
		 */
		private function get_taxonomy_options( $taxonomy ) {
			if ( ! taxonomy_exists( $taxonomy ) ) {
				return array();
			}

			$terms = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => false,
					'orderby'    => 'name',
					'order'      => 'ASC',
				)
			);

			$options = array();
			if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
				foreach ( $terms as $term ) {
					$options[ $term->slug ] = $term->name;
				}
			}

			return $options;
		}

		/**
		 * Render shortcode generator modal dialog in admin footer.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function render_modal() {
			if ( ! $this->is_editor_screen() ) {
				return;
			}

			$car_types    = $this->get_taxonomy_options( 'amsteam_car_type' );
			$car_makes    = $this->get_taxonomy_options( 'amsteam_car_make' );
			$car_statuses = $this->get_taxonomy_options( 'amsteam_car_status' );
			$dealers      = $this->get_taxonomy_options( 'amsteam_dealer' );
			?>
			<div id="amsteam-sc-modal" class="amsteam-sc-modal" role="dialog" aria-modal="true" aria-labelledby="amsteam-sc-modal-title" hidden>
				<div class="amsteam-sc-backdrop" data-sc-close></div>

				<div class="amsteam-sc-dialog">
					<div class="amsteam-sc-header">
						<h2 id="amsteam-sc-modal-title"><?php esc_html_e( 'Insert AMSteam Car & Moto Stock Shortcode', 'amsteam-car-moto-stock' ); ?></h2>
						<button type="button" class="amsteam-sc-close" data-sc-close aria-label="<?php esc_attr_e( 'Close', 'amsteam-car-moto-stock' ); ?>">&times;</button>
					</div>

					<div class="amsteam-sc-body">
						<div class="amsteam-sc-row">
							<label for="amsteam-sc-tag"><strong><?php esc_html_e( 'Select Shortcode', 'amsteam-car-moto-stock' ); ?></strong></label>
							<select id="amsteam-sc-tag" class="widefat">
								<optgroup label="<?php esc_attr_e( 'Vehicles Catalog', 'amsteam-car-moto-stock' ); ?>">
									<option value="amsteam_cars"><?php esc_html_e( 'Vehicles List / Grid ([amsteam_cars])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_featured_cars"><?php esc_html_e( 'Featured Vehicles ([amsteam_featured_cars])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_car_carousel"><?php esc_html_e( 'Vehicles Carousel ([amsteam_car_carousel])', 'amsteam-car-moto-stock' ); ?></option>
								</optgroup>
								<optgroup label="<?php esc_attr_e( 'Search & Comparison', 'amsteam-car-moto-stock' ); ?>">
									<option value="amsteam_search"><?php esc_html_e( 'Vehicle Search Form ([amsteam_search])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_advanced_search"><?php esc_html_e( 'Advanced Search Page ([amsteam_advanced_search])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_compare"><?php esc_html_e( 'Compare Vehicles Table ([amsteam_compare])', 'amsteam-car-moto-stock' ); ?></option>
								</optgroup>
								<optgroup label="<?php esc_attr_e( 'Managers & Dealerships', 'amsteam-car-moto-stock' ); ?>">
									<option value="amsteam_managers"><?php esc_html_e( 'Managers Directory ([amsteam_managers])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_dealers"><?php esc_html_e( 'Dealerships Directory ([amsteam_dealers])', 'amsteam-car-moto-stock' ); ?></option>
								</optgroup>
									<optgroup label="<?php esc_attr_e( 'User Account & Billing', 'amsteam-car-moto-stock' ); ?>">
									<option value="amsteam_account"><?php esc_html_e( 'Unified Account Container ([amsteam_account])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_dashboard"><?php esc_html_e( 'User Dashboard ([amsteam_dashboard])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_submit_car"><?php esc_html_e( 'Submit Vehicle Form ([amsteam_submit_car])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_my_cars"><?php esc_html_e( 'My Vehicles ([amsteam_my_cars])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_profile"><?php esc_html_e( 'My Profile ([amsteam_profile])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_my_favorites"><?php esc_html_e( 'My Favorites ([amsteam_my_favorites])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_my_save_search"><?php esc_html_e( 'My Saved Searches ([amsteam_my_save_search])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_package"><?php esc_html_e( 'Membership Packages ([amsteam_package])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_payment"><?php esc_html_e( 'Payment Checkout ([amsteam_payment])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_payment_completed"><?php esc_html_e( 'Payment Completed ([amsteam_payment_completed])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_my_invoices"><?php esc_html_e( 'My Invoices ([amsteam_my_invoices])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_login"><?php esc_html_e( 'Login Form ([amsteam_login])', 'amsteam-car-moto-stock' ); ?></option>
									<option value="amsteam_register"><?php esc_html_e( 'Registration Form ([amsteam_register])', 'amsteam-car-moto-stock' ); ?></option>
								</optgroup>
							</select>
						</div>

						<div class="amsteam-sc-params">
							<div class="amsteam-sc-row" data-for="amsteam_search">
								<label for="amsteam-sc-style"><?php esc_html_e( 'Search Form Style', 'amsteam-car-moto-stock' ); ?></label>
								<select id="amsteam-sc-style" data-attr="style" class="widefat">
									<option value="compact"><?php esc_html_e( 'Compact (Primary + Toggle)', 'amsteam-car-moto-stock' ); ?></option>
									<option value="expanded"><?php esc_html_e( 'Expanded (All Filters)', 'amsteam-car-moto-stock' ); ?></option>
								</select>
							</div>

							<div class="amsteam-sc-grid-2">
								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_advanced_search amsteam_managers">
									<label for="amsteam-sc-layout"><?php esc_html_e( 'Layout', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-layout" data-attr="layout" class="widefat">
										<option value="grid"><?php esc_html_e( 'Grid View', 'amsteam-car-moto-stock' ); ?></option>
										<option value="list"><?php esc_html_e( 'List View', 'amsteam-car-moto-stock' ); ?></option>
										<option value="carousel" data-only="amsteam_managers"><?php esc_html_e( 'Carousel Slider', 'amsteam-car-moto-stock' ); ?></option>
									</select>
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_advanced_search amsteam_managers amsteam_dealers">
									<label for="amsteam-sc-columns"><?php esc_html_e( 'Columns', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-columns" data-attr="columns" class="widefat">
										<option value="3" selected="selected"><?php esc_html_e( '3 Columns', 'amsteam-car-moto-stock' ); ?></option>
										<option value="2"><?php esc_html_e( '2 Columns', 'amsteam-car-moto-stock' ); ?></option>
										<option value="4"><?php esc_html_e( '4 Columns', 'amsteam-car-moto-stock' ); ?></option>
									</select>
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_car_carousel amsteam_advanced_search amsteam_managers">
									<label for="amsteam-sc-per-page"><?php esc_html_e( 'Items Per Page / Limit', 'amsteam-car-moto-stock' ); ?></label>
									<input type="number" id="amsteam-sc-per-page" data-attr="per_page" value="12" min="1" max="100" class="widefat" />
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_dealers">
									<label for="amsteam-sc-number"><?php esc_html_e( 'Number of Dealerships', 'amsteam-car-moto-stock' ); ?></label>
									<input type="number" id="amsteam-sc-number" data-attr="number" value="12" min="1" max="100" class="widefat" />
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_car_carousel">
									<label for="amsteam-sc-car-type"><?php esc_html_e( 'Vehicle Type', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-car-type" data-attr="car_type" class="widefat">
										<option value=""><?php esc_html_e( 'All Types', 'amsteam-car-moto-stock' ); ?></option>
										<?php foreach ( $car_types as $slug => $name ) : ?>
											<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $name ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_car_carousel">
									<label for="amsteam-sc-car-make"><?php esc_html_e( 'Make / Brand', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-car-make" data-attr="car_make" class="widefat">
										<option value=""><?php esc_html_e( 'All Makes', 'amsteam-car-moto-stock' ); ?></option>
										<?php foreach ( $car_makes as $slug => $name ) : ?>
											<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $name ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_car_carousel">
									<label for="amsteam-sc-car-status"><?php esc_html_e( 'Vehicle Status', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-car-status" data-attr="car_status" class="widefat">
										<option value=""><?php esc_html_e( 'All Statuses', 'amsteam-car-moto-stock' ); ?></option>
										<?php foreach ( $car_statuses as $slug => $name ) : ?>
											<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $name ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_car_carousel amsteam_managers">
									<label for="amsteam-sc-dealer"><?php esc_html_e( 'Dealership', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-dealer" data-attr="dealer" class="widefat">
										<option value=""><?php esc_html_e( 'All Dealerships', 'amsteam-car-moto-stock' ); ?></option>
										<?php foreach ( $dealers as $slug => $name ) : ?>
											<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $name ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_car_carousel">
									<label for="amsteam-sc-orderby"><?php esc_html_e( 'Order By', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-orderby" data-attr="orderby" class="widefat">
										<option value="date"><?php esc_html_e( 'Date', 'amsteam-car-moto-stock' ); ?></option>
										<option value="price"><?php esc_html_e( 'Price', 'amsteam-car-moto-stock' ); ?></option>
										<option value="year"><?php esc_html_e( 'Year', 'amsteam-car-moto-stock' ); ?></option>
										<option value="mileage"><?php esc_html_e( 'Mileage', 'amsteam-car-moto-stock' ); ?></option>
										<option value="rand"><?php esc_html_e( 'Random', 'amsteam-car-moto-stock' ); ?></option>
									</select>
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars amsteam_car_carousel">
									<label for="amsteam-sc-order"><?php esc_html_e( 'Sort Direction', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-order" data-attr="order" class="widefat">
										<option value="DESC"><?php esc_html_e( 'Descending (DESC)', 'amsteam-car-moto-stock' ); ?></option>
										<option value="ASC"><?php esc_html_e( 'Ascending (ASC)', 'amsteam-car-moto-stock' ); ?></option>
									</select>
								</div>

								<div class="amsteam-sc-row" data-for="amsteam_cars amsteam_featured_cars">
									<label for="amsteam-sc-pagination"><?php esc_html_e( 'Show Pagination', 'amsteam-car-moto-stock' ); ?></label>
									<select id="amsteam-sc-pagination" data-attr="pagination" class="widefat">
										<option value="1"><?php esc_html_e( 'Yes', 'amsteam-car-moto-stock' ); ?></option>
										<option value="0"><?php esc_html_e( 'No', 'amsteam-car-moto-stock' ); ?></option>
									</select>
								</div>
							</div>
						</div>

						<div class="amsteam-sc-preview-box">
							<label for="amsteam-sc-preview"><strong><?php esc_html_e( 'Shortcode Preview', 'amsteam-car-moto-stock' ); ?></strong></label>
							<input type="text" id="amsteam-sc-preview" class="widefat code" readonly="readonly" value="[amsteam_cars]" />
						</div>
					</div>

					<div class="amsteam-sc-footer">
						<button type="button" class="button button-secondary" data-sc-close><?php esc_html_e( 'Cancel', 'amsteam-car-moto-stock' ); ?></button>
						<button type="button" class="button button-primary" id="amsteam-sc-insert"><?php esc_html_e( 'Insert Shortcode', 'amsteam-car-moto-stock' ); ?></button>
					</div>
				</div>
			</div>
			<?php
		}
	}
}
