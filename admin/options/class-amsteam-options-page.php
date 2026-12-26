<?php
/**
 * Render the Options admin interface.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/options
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Options_Page' ) ) {

	/**
	 * Class Amsteam_Options_Page.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Options_Page {

		/**
		 * Render the complete Options admin screen.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function render() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$instance = Amsteam_Options::get_instance();
			$config   = $instance->get_config();
			$options  = get_option( AMSTEAM_OPTIONS_NAME, array() );
			if ( ! is_array( $options ) ) {
				$options = array();
			}

			$core_tabs  = array();
			$addon_tabs = array();

			foreach ( $config as $tab_id => $tab ) {
				if ( ! empty( $tab['is_addon'] ) ) {
					$addon_tabs[ $tab_id ] = $tab;
				} else {
					$core_tabs[ $tab_id ] = $tab;
				}
			}

			$first_tab_id = ! empty( $core_tabs ) ? (string) array_key_first( $core_tabs ) : '';
			$export_json  = wp_json_encode( $options, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );

			?>
			<div class="wrap amsteam-options-wrap">
				<!-- Top Branded Header -->
				<div class="amsteam-opt-header">
					<div class="amsteam-opt-brand">
						<span class="dashicons dashicons-car"></span>
						<h1><?php esc_html_e( 'AMSteam Car & Moto Stock', 'amsteam-car-moto-stock' ); ?></h1>
						<span class="amsteam-opt-version">
							<?php echo esc_html( 'v' . AMSTEAM_PLUGIN_VER ); ?>
						</span>
					</div>

					<div class="amsteam-opt-search">
						<span class="dashicons dashicons-search"></span>
						<input type="search"
							id="amsteam-opt-search-input"
							placeholder="<?php esc_attr_e( 'Search for options...', 'amsteam-car-moto-stock' ); ?>"
							autocomplete="off" />
					</div>
				</div>

				<!-- Persistent Sticky Action & Status Bar -->
				<div id="amsteam-opt-sticky-bar" class="amsteam-opt-sticky-bar is-idle">
					<div class="amsteam-opt-sticky-msg">
						<span class="dashicons hidden"></span>
						<span class="amsteam-opt-status-text"></span>
					</div>
					<div class="amsteam-opt-sticky-actions">
						<span class="spinner amsteam-opt-spinner"></span>
						<button type="submit" form="amsteam-options-form" class="button button-primary" id="amsteam-opt-save-btn">
							<?php esc_html_e( 'Save Options', 'amsteam-car-moto-stock' ); ?>
						</button>
					</div>
				</div>

				<!-- Main Settings Form -->
				<form method="post" action="options.php" id="amsteam-options-form" novalidate="novalidate">
					<?php settings_fields( 'amsteam_options_group' ); ?>

					<div class="amsteam-opt-body">
						<!-- Left Sidebar Navigation -->
						<div class="amsteam-opt-sidebar">
							<ul class="amsteam-opt-nav">
								<?php foreach ( $core_tabs as $tab_id => $tab ) : ?>
									<?php
									$icon       = ! empty( $tab['icon'] ) ? $tab['icon'] : 'dashicons-admin-generic';
									$active_cls = ( (string) $tab_id === $first_tab_id ) ? ' is-active' : '';
									?>
									<li class="amsteam-opt-nav-item<?php echo esc_attr( $active_cls ); ?>" data-tab="<?php echo esc_attr( (string) $tab_id ); ?>">
										<span class="dashicons <?php echo esc_attr( $icon ); ?>"></span>
										<span><?php echo esc_html( $tab['title'] ); ?></span>
									</li>
								<?php endforeach; ?>

								<?php if ( ! empty( $addon_tabs ) ) : ?>
									<li class="amsteam-opt-nav-divider">
										<span><?php esc_html_e( 'Add-ons', 'amsteam-car-moto-stock' ); ?></span>
									</li>
									<?php foreach ( $addon_tabs as $tab_id => $tab ) : ?>
										<?php $icon = ! empty( $tab['icon'] ) ? $tab['icon'] : 'dashicons-admin-plugins'; ?>
										<li class="amsteam-opt-nav-item" data-tab="<?php echo esc_attr( (string) $tab_id ); ?>">
											<span class="dashicons <?php echo esc_attr( $icon ); ?>"></span>
											<span><?php echo esc_html( $tab['title'] ); ?></span>
										</li>
									<?php endforeach; ?>
								<?php endif; ?>
							</ul>
						</div>

						<!-- Right Content Panels -->
						<div class="amsteam-opt-main">
							<div>
								<div id="amsteam-opt-no-results" class="amsteam-info-box hidden">
									<p><?php esc_html_e( 'No matching settings found for your search query.', 'amsteam-car-moto-stock' ); ?></p>
								</div>

								<?php foreach ( $config as $tab_id => $tab ) : ?>
									<?php $panel_active = ( (string) $tab_id === $first_tab_id ) ? ' is-active' : ''; ?>
									<div id="amsteam-opt-panel-<?php echo esc_attr( (string) $tab_id ); ?>" class="amsteam-opt-panel<?php echo esc_attr( $panel_active ); ?>">
										<div class="amsteam-opt-panel-head">
											<h2><?php echo esc_html( $tab['title'] ); ?></h2>
											<?php if ( ! empty( $tab['desc'] ) ) : ?>
												<p class="description"><?php echo esc_html( $tab['desc'] ); ?></p>
											<?php endif; ?>
										</div>

										<div class="amsteam-opt-card">
											<?php if ( ! empty( $tab['fields'] ) && is_array( $tab['fields'] ) ) : ?>
												<?php foreach ( $tab['fields'] as $field ) : ?>
													<?php Amsteam_Options_Fields::render_field( $field, $options ); ?>
												<?php endforeach; ?>
											<?php else : ?>
												<div class="amsteam-info-box">
													<p><?php esc_html_e( 'Fields for this section are being configured in the next step.', 'amsteam-car-moto-stock' ); ?></p>
												</div>
											<?php endif; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>

							<!-- Footer Service Actions (No duplicate Save button) -->
							<div class="amsteam-opt-footer">
								<div class="amsteam-opt-footer-actions">
									<button type="submit"
										form="amsteam-options-section-reset-form"
										class="button button-secondary amsteam-opt-reset-section-btn"
										data-confirm="<?php esc_attr_e( 'Reset only the current section to its default values?', 'amsteam-car-moto-stock' ); ?>">
										<?php esc_html_e( 'Reset Section', 'amsteam-car-moto-stock' ); ?>
									</button>

									<button type="submit"
										form="amsteam-options-reset-form"
										class="button button-secondary amsteam-opt-reset-btn"
										data-confirm="<?php esc_attr_e( 'Are you sure you want to reset ALL settings to their default values?', 'amsteam-car-moto-stock' ); ?>">
										<?php esc_html_e( 'Reset All', 'amsteam-car-moto-stock' ); ?>
									</button>

									<button type="button" class="button button-secondary" id="amsteam-opt-toggle-io">
										<?php esc_html_e( 'Import / Export', 'amsteam-car-moto-stock' ); ?>
									</button>
								</div>

								<!-- Collapsible Import / Export Drawer -->
								<div id="amsteam-opt-io-box" class="amsteam-opt-io-box hidden">
									<div class="amsteam-opt-io-grid">
										<div class="amsteam-opt-io-col">
											<label for="amsteam-export-json">
												<strong><?php esc_html_e( 'Export Settings (JSON)', 'amsteam-car-moto-stock' ); ?></strong>
											</label>
											<textarea id="amsteam-export-json" rows="6" class="large-text code" readonly="readonly"><?php echo esc_textarea( (string) $export_json ); ?></textarea>
											<p>
												<button type="button" class="button button-secondary" id="amsteam-copy-export-btn">
													<?php esc_html_e( 'Copy JSON', 'amsteam-car-moto-stock' ); ?>
												</button>
											</p>
										</div>

										<div class="amsteam-opt-io-col">
											<label for="amsteam-import-json">
												<strong><?php esc_html_e( 'Import Settings (Paste JSON)', 'amsteam-car-moto-stock' ); ?></strong>
											</label>
											<textarea id="amsteam-import-json" name="amsteam_import_json" form="amsteam-options-import-form" rows="6" class="large-text code" placeholder="<?php esc_attr_e( 'Paste exported JSON here...', 'amsteam-car-moto-stock' ); ?>"></textarea>
											<p>
												<button type="submit" form="amsteam-options-import-form" class="button button-primary">
													<?php esc_html_e( 'Import Options', 'amsteam-car-moto-stock' ); ?>
												</button>
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>

				<form method="post" action="" id="amsteam-options-section-reset-form" class="hidden">
					<?php wp_nonce_field( 'amsteam_reset_section_action', 'amsteam_section_nonce' ); ?>
					<input type="hidden" name="amsteam_reset_section" value="1" />
					<input type="hidden" name="amsteam_active_tab" id="amsteam-active-tab-input" value="<?php echo esc_attr( $first_tab_id ); ?>" />
				</form>

				<form method="post" action="" id="amsteam-options-reset-form" class="hidden">
					<?php wp_nonce_field( 'amsteam_reset_options_action', 'amsteam_reset_nonce' ); ?>
					<input type="hidden" name="amsteam_reset_options" value="1" />
				</form>

				<form method="post" action="" id="amsteam-options-import-form" class="hidden">
					<?php wp_nonce_field( 'amsteam_import_options_action', 'amsteam_import_nonce' ); ?>
					<input type="hidden" name="amsteam_import_submit" value="1" />
				</form>
			</div>
			<?php
		}
	}
}

