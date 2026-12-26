<?php
/**
 * Register Admin menu, create page on first activation, redirect the setup page on first activation.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Admin_Setup' ) ) {

	/**
	 * Class Amsteam_Admin_Setup.
	 */
	class Amsteam_Admin_Setup {

		/**
		 * Admin menu.
		 *
		 * @return void
		 */
		public function admin_menu() {
			add_menu_page(
				esc_html__( 'AMSteam Car & Moto Stock', 'amsteam-car-moto-stock' ),
				esc_html__( 'AMSteam Car & Moto Stock', 'amsteam-car-moto-stock' ),
				'manage_options',
				'amsteam_welcome',
				array( $this, 'menu_welcome_page_callback' ),
				AMSTEAM_PLUGIN_URL . 'admin/assets/images/amsteam-admin-icon.png',
				81
			);
			add_submenu_page(
				'amsteam_welcome',
				esc_html__( 'Welcome', 'amsteam-car-moto-stock' ),
				esc_html__( 'Welcome', 'amsteam-car-moto-stock' ),
				'manage_options',
				'amsteam_welcome',
				array( $this, 'menu_welcome_page_callback' )
			);
			add_submenu_page(
				'amsteam_welcome',
				esc_html__( 'Setup Page', 'amsteam-car-moto-stock' ),
				esc_html__( 'Setup Page', 'amsteam-car-moto-stock' ),
				'manage_options',
				'amsteam_setup',
				array( $this, 'setup_page' )
			);
			add_submenu_page(
				'amsteam_welcome',
				esc_html__( 'Overview', 'amsteam-car-moto-stock' ),
				esc_html__( 'Overview', 'amsteam-car-moto-stock' ),
				'manage_options',
				'amsteam_overview',
				array( $this, 'overview_page' )
			);
		}

		/**
		 * Reorder plugin submenu items into exact desired sequence.
		 *
		 * @return void
		 */
		public function reorder_submenu() {
			global $submenu;

			if ( empty( $submenu['amsteam_welcome'] ) || ! is_array( $submenu['amsteam_welcome'] ) ) {
				return;
			}

			$desired_order = array(
				'amsteam_welcome',
				'amsteam_options',
				'amsteam_setup',
				'edit.php?post_type=amsteam_package',
				'edit.php?post_type=amsteam_user_pack',
				'edit.php?post_type=amsteam_invoice',
				'edit.php?post_type=amsteam_transaction',
				'amsteam_overview',
			);

			$indexed = array();
			$rest    = array();

			foreach ( $submenu['amsteam_welcome'] as $item ) {
				$slug = isset( $item[2] ) ? $item[2] : '';
				if ( in_array( $slug, $desired_order, true ) ) {
					$indexed[ $slug ] = $item;
				} else {
					$rest[] = $item;
				}
			}

			$sorted = array();
			foreach ( $desired_order as $slug ) {
				if ( isset( $indexed[ $slug ] ) ) {
					$sorted[] = $indexed[ $slug ];
				}
			}

			array_splice( $submenu['amsteam_welcome'], 0, count( $submenu['amsteam_welcome'] ), array_merge( $sorted, $rest ) );
		}

		/**
		 * Redirect the setup page on first activation.
		 *
		 * @return void
		 */
		public function redirect() {
			// Bail if no activation redirect transient is set.
			if ( ! get_transient( '_amsteam_activation_redirect' ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			// Delete the redirect transient.
			delete_transient( '_amsteam_activation_redirect' );

			global $pagenow;

			// Bail if activating from network, AJAX, WP-CLI, during plugin update, or within an iFrame.
			if ( is_network_admin() || wp_doing_ajax() || defined( 'WP_CLI' ) || 'update.php' === $pagenow || defined( 'IFRAME_REQUEST' ) ) {
				return;
			}

			wp_safe_redirect( admin_url( 'admin.php?page=amsteam_welcome' ) );
			exit;
		}

		/**
		 * Get Welcome Page.
		 *
		 * @return void
		 */
		public function menu_welcome_page_callback() {
			?>
			<div class="wrap about-wrap">
				<h1>
					<?php
					printf(
						/* translators: %s: plugin version */
						esc_html__( 'Welcome to AMSteam Car & Moto Stock %s', 'amsteam-car-moto-stock' ),
						esc_html( AMSTEAM_PLUGIN_VER )
					);
					?>
				</h1>
				<div class="about-text">
					<?php esc_html_e( 'AMSteam Car & Moto Stock is an all-in-one automotive marketplace and dealership catalog plugin for WordPress with native Gutenberg blocks, WPML multilingual support, OpenStreetMap/Google Maps, front-end seller dashboards, and built-in PayPal, Stripe, or WooCommerce checkout—follow the four steps below to launch your site.', 'amsteam-car-moto-stock' ); ?>
				</div>
				<div class="amsteam-badge">
					<img src="<?php echo esc_url( AMSTEAM_PLUGIN_URL . 'admin/assets/images/amsteam-logo.png' ); ?>"
						alt="<?php esc_attr_e( 'Logo', 'amsteam-car-moto-stock' ); ?>"
						title="<?php esc_attr_e( 'Logo', 'amsteam-car-moto-stock' ); ?>" />
				</div>

				<h2 class="nav-tab-wrapper wp-clearfix">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_welcome' ) ); ?>" class="nav-tab nav-tab-active">
						<?php esc_html_e( 'Getting Started', 'amsteam-car-moto-stock' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_setup' ) ); ?>" class="nav-tab">
						<?php esc_html_e( 'Setup Wizard', 'amsteam-car-moto-stock' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_overview' ) ); ?>" class="nav-tab">
						<?php esc_html_e( 'System Overview', 'amsteam-car-moto-stock' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_options' ) ); ?>" class="nav-tab">
						<?php esc_html_e( 'Settings', 'amsteam-car-moto-stock' ); ?>
					</a>
				</h2>

				<div class="feature-section two-col has-2-columns is-fullwidth">
					<div class="col column">
						<h3><?php esc_html_e( 'Step 1: Create System Pages with Setup Wizard', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Automatically generate all required pages for vehicle submission, seller dashboard, profile management, packages, checkout, comparison, and advanced search in one click.', 'amsteam-car-moto-stock' ); ?>
						</p>
						<p>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_setup' ) ); ?>"
								class="button button-primary"><?php esc_html_e( 'Run Setup Wizard', 'amsteam-car-moto-stock' ); ?></a>
						</p>
					</div>
					<div class="col column">
						<img src="<?php echo esc_url( AMSTEAM_PLUGIN_URL . 'admin/assets/images/step-welcome/amsteam-setup-page.png' ); ?>"
							alt="<?php esc_attr_e( 'Setup pages', 'amsteam-car-moto-stock' ); ?>" />
					</div>
				</div>

				<div class="feature-section two-col has-2-columns is-fullwidth">
					<div class="col column">
						<img src="<?php echo esc_url( AMSTEAM_PLUGIN_URL . 'admin/assets/images/step-welcome/amsteam-options.png' ); ?>"
							alt="<?php esc_attr_e( 'Settings', 'amsteam-car-moto-stock' ); ?>" />
					</div>

					<div class="col column">
						<h3><?php esc_html_e( 'Step 2: Configure Options', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Set your currency, mileage units, map provider (OpenStreetMap or Google Maps), submission rules, custom specification fields, and payment gateways.', 'amsteam-car-moto-stock' ); ?>
						</p>
						<p>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_options' ) ); ?>"
								class="button button-primary"><?php esc_html_e( 'Open Settings', 'amsteam-car-moto-stock' ); ?></a>
						</p>
					</div>
				</div>

				<div class="feature-section two-col has-2-columns is-fullwidth">
					<div class="col column">
						<h3><?php esc_html_e( 'Step 3: Add a Vehicle from the Back-End', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Create your first vehicle listing directly from the WordPress admin panel with technical specs, photo gallery, video or 360° virtual tour, and location details.', 'amsteam-car-moto-stock' ); ?>
						</p>
						<p>
							<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=amsteam_car' ) ); ?>"
								class="button button-primary"><?php esc_html_e( 'Add New Vehicle', 'amsteam-car-moto-stock' ); ?></a>
						</p>
					</div>

					<div class="col column">
						<img src="<?php echo esc_url( AMSTEAM_PLUGIN_URL . 'admin/assets/images/step-welcome/amsteam-new-backend.png' ); ?>"
							alt="<?php esc_attr_e( 'Add New Vehicle', 'amsteam-car-moto-stock' ); ?>" />
					</div>
				</div>

				<div class="feature-section two-col has-2-columns is-fullwidth">
					<div class="col column">
						<img src="<?php echo esc_url( AMSTEAM_PLUGIN_URL . 'admin/assets/images/step-welcome/amsteam-packages.png' ); ?>"
							alt="<?php esc_attr_e( 'Manage Packages', 'amsteam-car-moto-stock' ); ?>" />
					</div>

					<div class="col column">
						<h3><?php esc_html_e( 'Step 4: Set Up Packages & Monetization', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Review the pre-installed starter packages or configure custom listing limits, featured vehicle quotas, durations, and pricing tiers for sellers and dealerships.', 'amsteam-car-moto-stock' ); ?>
						</p>
						<p>
							<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=amsteam_package' ) ); ?>"
								class="button button-primary"><?php esc_html_e( 'Manage Packages', 'amsteam-car-moto-stock' ); ?></a>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_overview' ) ); ?>"
								class="button"><?php esc_html_e( 'View System Overview', 'amsteam-car-moto-stock' ); ?></a>
						</p>
					</div>
				</div>
			</div>
			<?php
		}

		/**
		 * Render Plugin Overview Page.
		 *
		 * @return void
		 */
		public function overview_page() {
			$pages_config   = self::get_page_setup_config();
			$car_counts     = wp_count_posts( 'amsteam_car' );
			$package_counts = wp_count_posts( 'amsteam_package' );
			$manager_counts = wp_count_posts( 'amsteam_manager' );
			$invoice_counts = wp_count_posts( 'amsteam_invoice' );

			$published_cars     = isset( $car_counts->publish ) ? absint( $car_counts->publish ) : 0;
			$pending_cars       = isset( $car_counts->pending ) ? absint( $car_counts->pending ) : 0;
			$published_packages = isset( $package_counts->publish ) ? absint( $package_counts->publish ) : 0;
			$published_managers = isset( $manager_counts->publish ) ? absint( $manager_counts->publish ) : 0;
			$published_invoices = isset( $invoice_counts->publish ) ? absint( $invoice_counts->publish ) : 0;

			$submit_car_url = function_exists( 'amsteam_get_permalink' ) ? amsteam_get_permalink( 'submit_car' ) : '';
			?>
			<div class="wrap about-wrap">
				<h1>
					<?php
					printf(
						/* translators: %s: plugin version */
						esc_html__( 'AMSteam Car & Moto Stock %s Overview', 'amsteam-car-moto-stock' ),
						esc_html( AMSTEAM_PLUGIN_VER )
					);
					?>
				</h1>
				<div class="about-text">
					<?php esc_html_e( 'Monitor your live vehicle inventory, front-end submission pages, core platform modules, and active shortcodes from one central place.', 'amsteam-car-moto-stock' ); ?>
				</div>

				<h2 class="nav-tab-wrapper wp-clearfix">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_welcome' ) ); ?>" class="nav-tab">
						<?php esc_html_e( 'Getting Started', 'amsteam-car-moto-stock' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_setup' ) ); ?>" class="nav-tab">
						<?php esc_html_e( 'Setup Wizard', 'amsteam-car-moto-stock' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_overview' ) ); ?>" class="nav-tab nav-tab-active">
						<?php esc_html_e( 'System Overview', 'amsteam-car-moto-stock' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_options' ) ); ?>" class="nav-tab">
						<?php esc_html_e( 'Settings', 'amsteam-car-moto-stock' ); ?>
					</a>
				</h2>

				<div class="amsteam-overview-stats">
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=amsteam_car' ) ); ?>" class="amsteam-stat-card">
						<span class="amsteam-stat-number"><?php echo esc_html( number_format_i18n( $published_cars ) ); ?></span>
						<span class="amsteam-stat-label"><?php esc_html_e( 'Published Vehicles', 'amsteam-car-moto-stock' ); ?></span>
						<?php if ( $pending_cars > 0 ) : ?>
							<span class="amsteam-stat-meta">
								<?php
								printf(
									/* translators: %d: number of pending vehicles */
									esc_html__( '%d pending review', 'amsteam-car-moto-stock' ),
									absint( $pending_cars )
								);
								?>
							</span>
						<?php endif; ?>
					</a>

					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=amsteam_package' ) ); ?>" class="amsteam-stat-card">
						<span class="amsteam-stat-number"><?php echo esc_html( number_format_i18n( $published_packages ) ); ?></span>
						<span class="amsteam-stat-label"><?php esc_html_e( 'Active Packages', 'amsteam-car-moto-stock' ); ?></span>
					</a>

					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=amsteam_manager' ) ); ?>" class="amsteam-stat-card">
						<span class="amsteam-stat-number"><?php echo esc_html( number_format_i18n( $published_managers ) ); ?></span>
						<span class="amsteam-stat-label"><?php esc_html_e( 'Managers', 'amsteam-car-moto-stock' ); ?></span>
					</a>

					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=amsteam_invoice' ) ); ?>" class="amsteam-stat-card">
						<span class="amsteam-stat-number"><?php echo esc_html( number_format_i18n( $published_invoices ) ); ?></span>
						<span class="amsteam-stat-label"><?php esc_html_e( 'Invoices', 'amsteam-car-moto-stock' ); ?></span>
					</a>
				</div>

				<div class="feature-section two-col has-2-columns is-fullwidth">
					<div class="col column">
						<h3><?php esc_html_e( 'Front-End Vehicle Submission Wizard', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Allow private sellers and dealership managers to submit and edit vehicles directly from your website using the multi-step front-end form—without accessing the WordPress admin dashboard.', 'amsteam-car-moto-stock' ); ?>
						</p>
						<p>
							<?php if ( ! empty( $submit_car_url ) ) : ?>
								<a href="<?php echo esc_url( $submit_car_url ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary">
									<?php esc_html_e( 'Open Front-End Submission Form', 'amsteam-car-moto-stock' ); ?>
								</a>
							<?php else : ?>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_setup' ) ); ?>" class="button button-primary">
									<?php esc_html_e( 'Create Front-End Pages', 'amsteam-car-moto-stock' ); ?>
								</a>
							<?php endif; ?>
						</p>
					</div>

					<div class="col column">
						<h3><?php esc_html_e( 'Vehicle Inventory & Custom Fields', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Manage vehicle listings across 10+ built-in taxonomies (makes, vehicle types, body styles, features, statuses, labels, and locations). Build unlimited custom specification fields, galleries, video embeds, and 360° virtual tours.', 'amsteam-car-moto-stock' ); ?>
						</p>
					</div>
				</div>

				<div class="feature-section two-col has-2-columns is-fullwidth">
					<div class="col column">
						<h3><?php esc_html_e( 'Smart Search, Maps & Comparison', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Includes instant AJAX filtering, 4-level cascading location dropdowns, geolocation radius search, interactive Google Maps and OpenStreetMap support, guest and user favorites, saved searches with email alerts, and side-by-side comparison.', 'amsteam-car-moto-stock' ); ?>
						</p>
					</div>

					<div class="col column">
						<h3><?php esc_html_e( 'Monetization, Packages & WooCommerce', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Choose between Free Submission, Pay Per Listing (with Featured upgrades), or Membership Packages. Process payments via built-in PayPal, Stripe, and Bank Transfer gateways or delegate checkout directly to WooCommerce.', 'amsteam-car-moto-stock' ); ?>
						</p>
					</div>
				</div>

				<div class="feature-section two-col has-2-columns is-fullwidth">
					<div class="col column">
						<h3><?php esc_html_e( 'Multilingual (WPML) & RTL Ready', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Includes built-in WPML compatibility with pre-configured wpml-config.xml for translating vehicles, taxonomies, custom fields, system pages, and email templates, plus full RTL stylesheet support.', 'amsteam-car-moto-stock' ); ?>
						</p>
					</div>

					<div class="col column">
						<h3><?php esc_html_e( 'Gutenberg Blocks, Widgets & Theme Overrides', 'amsteam-car-moto-stock' ); ?></h3>
						<p>
							<?php esc_html_e( 'Build pages visually using 9 native Gutenberg blocks, 6 classic sidebar widgets, or 20 shortcodes. Override any front-end template cleanly inside your theme folder without touching core plugin files.', 'amsteam-car-moto-stock' ); ?>
						</p>
					</div>
				</div>

				<h2><?php esc_html_e( 'Built-In Shortcodes & Page Status', 'amsteam-car-moto-stock' ); ?></h2>
				<p><?php esc_html_e( 'Use the Setup Wizard to create missing pages automatically, or place any shortcode below into your own pages:', 'amsteam-car-moto-stock' ); ?></p>

				<table class="amsteam-shortcodes widefat">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Default Page', 'amsteam-car-moto-stock' ); ?></th>
							<th><?php esc_html_e( 'Shortcode', 'amsteam-car-moto-stock' ); ?></th>
							<th><?php esc_html_e( 'Status', 'amsteam-car-moto-stock' ); ?></th>
							<th><?php esc_html_e( 'Description', 'amsteam-car-moto-stock' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $pages_config as $page_key => $page_item ) : ?>
							<?php
							$page_id     = function_exists( 'amsteam_get_page_id' ) ? amsteam_get_page_id( $page_key ) : 0;
							$post_status = $page_id > 0 ? get_post_status( $page_id ) : false;
							$is_active   = false !== $post_status && 'trash' !== $post_status && 'page' === get_post_type( $page_id );
							?>
							<tr>
								<td><strong><?php echo esc_html( isset( $page_item['title'] ) ? $page_item['title'] : '' ); ?></strong></td>
								<td><code><?php echo esc_html( isset( $page_item['content'] ) ? $page_item['content'] : '' ); ?></code></td>
								<td>
									<?php if ( $is_active ) : ?>
										<a href="<?php echo esc_url( get_permalink( $page_id ) ); ?>" target="_blank" rel="noopener noreferrer" class="amsteam-page-status amsteam-page-status-active">
											<?php esc_html_e( 'Active', 'amsteam-car-moto-stock' ); ?>
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_setup' ) ); ?>" class="amsteam-page-status amsteam-page-status-missing">
											<?php esc_html_e( 'Not created', 'amsteam-car-moto-stock' ); ?>
										</a>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( isset( $page_item['desc'] ) ? $page_item['desc'] : '' ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<p class="submit">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_setup' ) ); ?>" class="button button-primary">
						<?php esc_html_e( 'Run Setup Wizard', 'amsteam-car-moto-stock' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_options' ) ); ?>" class="button">
						<?php esc_html_e( 'Open Settings', 'amsteam-car-moto-stock' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=amsteam_car' ) ); ?>" class="button">
						<?php esc_html_e( 'Add New Vehicle', 'amsteam-car-moto-stock' ); ?>
					</a>
				</p>
			</div>
			<?php
		}

		/**
		 * Create page during setup wizard if it does not already exist.
		 *
		 * @param string $title   Page title.
		 * @param string $content Page content.
		 * @param string $option  Option name to save page ID.
		 * @return void
		 */
		private function create_page( $title, $content, $option ) {
			$config = get_option( AMSTEAM_OPTIONS_NAME, array() );
			if ( ! is_array( $config ) ) {
				$config = array();
			}

			if ( '' !== $option && ! empty( $config[ $option ] ) ) {
				$existing_id = absint( $config[ $option ] );
				$status      = $existing_id > 0 ? get_post_status( $existing_id ) : false;

				if ( false !== $status && 'page' === get_post_type( $existing_id ) ) {
					if ( 'trash' === $status ) {
						wp_untrash_post( $existing_id );
					}
					return;
				}
			}

			$page_data = array(
				'post_status'    => 'publish',
				'post_type'      => 'page',
				'post_author'    => get_current_user_id() ? get_current_user_id() : 1,
				'post_name'      => sanitize_title( $title ),
				'post_title'     => $title,
				'post_content'   => $content,
				'post_parent'    => 0,
				'comment_status' => 'closed',
			);

			$page_id = wp_insert_post( $page_data );

			if ( '' !== $option && ! is_wp_error( $page_id ) && $page_id > 0 ) {
				$config[ $option ] = $page_id;
				update_option( AMSTEAM_OPTIONS_NAME, $config );
			}
		}

		/**
		 * Output page setup.
		 *
		 * @return void
		 */
		public function setup_page() {
			$pages_to_create = self::get_page_setup_config();
			$step            = 1;

			if ( isset( $_GET['_step_nonce'], $_GET['step'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_step_nonce'] ) ), 'amsteam_setup_step' ) ) {
				$step = absint( wp_unslash( $_GET['step'] ) );
			} elseif ( isset( $_POST['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'amsteam_setup_pages' ) ) {
				$step = 3;
			}

			if ( 3 === $step && ! empty( $_POST ) ) {
				if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'amsteam_setup_pages' ) ) {
					return;
				}

				if ( ! current_user_can( 'manage_options' ) ) {
					return;
				}

				$create_pages = isset( $_POST['amsteam-create-page'] ) ? map_deep( wp_unslash( $_POST['amsteam-create-page'] ), 'sanitize_text_field' ) : array();
				$page_titles  = isset( $_POST['amsteam-page-title'] ) ? map_deep( wp_unslash( $_POST['amsteam-page-title'] ), 'sanitize_text_field' ) : array();

				foreach ( $pages_to_create as $page => $v ) {
					if ( ! isset( $create_pages[ $page ] ) || empty( $page_titles[ $page ] ) ) {
						continue;
					}
					$content = isset( $v['content'] ) ? $v['content'] : '';
					$this->create_page( $page_titles[ $page ], $content, 'amsteam_' . $page . '_page_id' );
				}
			}

			$step_2_url = wp_nonce_url( admin_url( 'admin.php?page=amsteam_setup&step=2' ), 'amsteam_setup_step', '_step_nonce' );
			$step_3_url = wp_nonce_url( admin_url( 'admin.php?page=amsteam_setup&step=3' ), 'amsteam_setup_step', '_step_nonce' );
			$skip_url   = wp_nonce_url( admin_url( 'admin.php?page=amsteam_setup&step=3&skip-amsteam-setup=1' ), 'amsteam_setup_step', '_step_nonce' );
			?>
			<div class="amsteam-setup-wrap">
				<h2><?php esc_html_e( 'Setup Wizard.', 'amsteam-car-moto-stock' ); ?></h2>
				<ul class="amsteam-setup-steps">
					<li class="<?php echo esc_attr( 1 === $step ? 'amsteam-setup-active-step' : '' ); ?>">
				<?php esc_html_e( '1. Introduction', 'amsteam-car-moto-stock' ); ?>
					</li>
					<li class="<?php echo esc_attr( 2 === $step ? 'amsteam-setup-active-step' : '' ); ?>">
				<?php esc_html_e( '2. Page Setup', 'amsteam-car-moto-stock' ); ?>
					</li>
					<li class="<?php echo esc_attr( 3 === $step ? 'amsteam-setup-active-step' : '' ); ?>">
				<?php esc_html_e( '3. Done', 'amsteam-car-moto-stock' ); ?>
					</li>
				</ul>

				<?php if ( 1 === $step ) : ?>
					<h3><?php esc_html_e( 'Thanks for installing AMSteam Car & Moto Stock!', 'amsteam-car-moto-stock' ); ?></h3>
					<p><?php esc_html_e( 'This setup wizard will help you get started by creating the pages for vehicle submission, profile management, listing vehicle, packages, payment, advanced search, saved search, login, register...', 'amsteam-car-moto-stock' ); ?></p>
					<p>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %1$s: opening link tag to plugin overview page, %2$s: closing link tag */
								__( 'If you want to skip the wizard and setup the pages and shortcodes yourself manually, the process is still relatively simple. Refer to the %1$splugin overview%2$s for the full shortcodes reference.', 'amsteam-car-moto-stock' ),
								'<a href="' . esc_url( admin_url( 'admin.php?page=amsteam_overview' ) ) . '">',
								'</a>'
							)
						);
						?>
					</p>

					<p class="submit">
						<a href="<?php echo esc_url( $step_2_url ); ?>"
							class="button button-primary"><?php esc_html_e( 'Continue to Pages Setup', 'amsteam-car-moto-stock' ); ?></a>
						<a href="<?php echo esc_url( $skip_url ); ?>"
							class="button"><?php esc_html_e( 'Skip Pages Setup.', 'amsteam-car-moto-stock' ); ?></a>
					</p>
				<?php endif; ?>

				<?php if ( 2 === $step ) : ?>
					<h3><?php esc_html_e( 'Page Setup', 'amsteam-car-moto-stock' ); ?></h3>
					<p>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %1$s: opening link tag to WordPress shortcodes documentation, %2$s: closing link tag, %3$s: opening link tag to WordPress pages documentation, %4$s: opening link tag to plugin overview page */
								__( 'AMSteam Car & Moto Stock includes %1$sshortcodes%2$s which can be used within your %3$spages%2$s to output content. These can be created for you below. For more information on the shortcodes view the %4$sshortcodes reference%2$s.', 'amsteam-car-moto-stock' ),
								'<a href="https://wordpress.org" title="What is a shortcode?" target="_blank" rel="noopener noreferrer" class="help-page-link">',
								'</a>',
								'<a href="https://wordpress.org" target="_blank" rel="noopener noreferrer" class="help-page-link">',
								'<a href="' . esc_url( admin_url( 'admin.php?page=amsteam_overview' ) ) . '" class="help-page-link">'
							)
						);
						?>
					</p>

					<form action="<?php echo esc_url( $step_3_url ); ?>" method="post">
						<?php wp_nonce_field( 'amsteam_setup_pages' ); ?>
						<table class="amsteam-shortcodes widefat">
							<thead>
								<tr>
									<th>&nbsp;</th>
									<th><?php esc_html_e( 'Page Title', 'amsteam-car-moto-stock' ); ?></th>
									<th><?php esc_html_e( 'Page Description', 'amsteam-car-moto-stock' ); ?></th>
									<th><?php esc_html_e( 'Content Shortcode', 'amsteam-car-moto-stock' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $pages_to_create as $k => $v ) : ?>
									<?php
									$title       = isset( $v['title'] ) ? $v['title'] : '';
									$desc        = isset( $v['desc'] ) ? $v['desc'] : '';
									$content     = isset( $v['content'] ) ? $v['content'] : '';
									$existing_id = amsteam_get_page_id( $k );
									$post_status = $existing_id > 0 ? get_post_status( $existing_id ) : false;
									$is_created  = false !== $post_status && 'trash' !== $post_status && 'page' === get_post_type( $existing_id );
									?>
									<tr>
										<td>
											<input type="checkbox" <?php checked( ! $is_created ); ?>
												name="amsteam-create-page[<?php echo esc_attr( $k ); ?>]" />
										</td>
										<td>
											<input type="text" value="<?php echo esc_attr( $is_created ? get_the_title( $existing_id ) : $title ); ?>"
												name="amsteam-page-title[<?php echo esc_attr( $k ); ?>]" />
											<?php if ( $is_created ) : ?>
												<p class="description">
													<a href="<?php echo esc_url( get_permalink( $existing_id ) ); ?>" target="_blank" rel="noopener noreferrer">
														<?php
														printf(
															/* translators: %d: page ID */
															esc_html__( 'Already created (ID #%d)', 'amsteam-car-moto-stock' ),
															absint( $existing_id )
														);
														?>
													</a>
												</p>
											<?php endif; ?>
										</td>
										<td>
											<?php if ( ! empty( $desc ) ) : ?>
												<p><?php echo esc_html( $desc ); ?></p>
											<?php endif; ?>
										</td>
										<td>
											<?php if ( ! empty( $content ) ) : ?>
												<code><?php echo esc_html( $content ); ?></code>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
							<tfoot>
								<tr>
									<th colspan="4">
										<input type="submit" class="button button-primary"
											value="<?php esc_html_e( 'Create selected pages', 'amsteam-car-moto-stock' ); ?>" />
										<a href="<?php echo esc_url( $step_3_url ); ?>"
											class="button"><?php esc_html_e( 'Skip this step', 'amsteam-car-moto-stock' ); ?></a>
									</th>
								</tr>
							</tfoot>
						</table>
					</form>
				<?php endif; ?>

				<?php if ( 3 === $step ) : ?>
					<h3><?php esc_html_e( 'All Done!', 'amsteam-car-moto-stock' ); ?></h3>
					<p><?php esc_html_e( 'Looks like you\'re all set to start using the plugin. In case you\'re wondering where to go next:', 'amsteam-car-moto-stock' ); ?></p>

					<ul class="amsteam-next-steps">
						<li>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=amsteam_options' ) ); ?>">
								<?php esc_html_e( 'Settings', 'amsteam-car-moto-stock' ); ?>
							</a>
						</li>
						<li>
							<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=amsteam_car' ) ); ?>">
								<?php esc_html_e( 'Add a vehicle in the back-end', 'amsteam-car-moto-stock' ); ?>
							</a>
						</li>
						<?php foreach ( $pages_to_create as $k => $v ) : ?>
							<?php
							$permalink = amsteam_get_permalink( $k );
							if ( $permalink ) :
								$link_label = amsteam_get_page_title( $k );
								if ( 'submit_car' === $k ) {
									$link_label = sprintf(
										/* translators: %s: front-end vehicle submission page title */
										__( '%s - Add a vehicle in the front-end', 'amsteam-car-moto-stock' ),
										$link_label
									);
								}
								?>
								<li>
									<a href="<?php echo esc_url( $permalink ); ?>">
										<?php echo esc_html( $link_label ); ?>
									</a>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<?php
		}

		/**
		 * Setup Config.
		 *
		 * @return array
		 */
		public static function get_page_setup_config() {
			$config = apply_filters(
				'amsteam_page_setup_config',
				array(
					'dashboard'         => array(
						'title'    => esc_html__( 'Dashboard', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is the main user dashboard overview page displaying vehicle stats, active package limits, and quick actions.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_dashboard]',
						'priority' => 5,
					),
					'submit_car'        => array(
						'title'    => esc_html__( 'New Vehicle', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is the page for listing a vehicle on your site via the front-end. If you only want to accept requests from users and add their vehicles via the admin panel, you can skip creating this page.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_submit_car]',
						'priority' => 10,
					),
					'my_cars'           => array(
						'title'    => esc_html__( 'My Vehicles', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is the page for managing and editing your vehicle in the front-end.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_my_cars]',
						'priority' => 20,
					),
					'my_profile'        => array(
						'title'    => esc_html__( 'My Profile', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is profile view and edit page in the front-end.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_profile]',
						'priority' => 30,
					),
					'my_invoices'       => array(
						'title'    => esc_html__( 'My Invoices', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is invoice view page in the front-end.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_my_invoices]',
						'priority' => 40,
					),
					'my_favorites'      => array(
						'title'    => esc_html__( 'My Favorites', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is favorites view page in the front-end.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_my_favorites]',
						'priority' => 50,
					),
					'my_save_search'    => array(
						'title'    => esc_html__( 'My Saved Search', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is the saved search view page in the front-end.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_my_save_search]',
						'priority' => 60,
					),
					'packages'          => array(
						'title'    => esc_html__( 'Packages', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is packages page.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_package]',
						'priority' => 70,
					),
					'payment'           => array(
						'title'    => esc_html__( 'Payment Invoice', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is payment page.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_payment]',
						'priority' => 80,
					),
					'payment_completed' => array(
						'title'    => esc_html__( 'Payment Completed', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is payment completed page.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_payment_completed]',
						'priority' => 90,
					),
					'login'             => array(
						'title'    => esc_html__( 'Login', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is login page.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_login]',
						'priority' => 100,
					),
					'register'          => array(
						'title'    => esc_html__( 'Register', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is register page.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_register]',
						'priority' => 110,
					),
					'compare'           => array(
						'title'    => esc_html__( 'Compare', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is compare page.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_compare]',
						'priority' => 120,
					),
					'advanced_search'   => array(
						'title'    => esc_html__( 'Advanced Search', 'amsteam-car-moto-stock' ),
						'desc'     => esc_html__( 'This is advanced search page.', 'amsteam-car-moto-stock' ),
						'content'  => '[amsteam_advanced_search]',
						'priority' => 130,
					),
				)
			);
			uasort( $config, array( __CLASS__, 'sort_by_order_callback' ) );

			return $config;
		}

		/**
		 * Sort config items by priority.
		 *
		 * @param array $a First item.
		 * @param array $b Second item.
		 * @return int
		 */
		public static function sort_by_order_callback( $a, $b ) {
			$priority_a = isset( $a['priority'] ) ? absint( $a['priority'] ) : 0;
			$priority_b = isset( $b['priority'] ) ? absint( $b['priority'] ) : 0;

			return $priority_a <=> $priority_b;
		}
	}
}
