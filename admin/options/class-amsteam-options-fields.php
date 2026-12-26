<?php
/**
 * Options Field Renderer (controls with On/Off & Yes/No switches).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/options
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Options_Fields' ) ) {

	/**
	 * Class Amsteam_Options_Fields.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Options_Fields {

		/**
		 * Render a single option row (label + description on left, control on right).
		 *
		 * @since  1.0.0
		 * @param  array $field   Field configuration array.
		 * @param  array $options Saved options values.
		 * @return void
		 */
		public static function render_field( $field, $options ) {
			$type = isset( $field['type'] ) ? $field['type'] : 'text';

			if ( 'heading' === $type ) {
				$title = isset( $field['title'] ) ? $field['title'] : '';
				$desc  = isset( $field['desc'] ) ? $field['desc'] : '';
				?>
				<div class="amsteam-opt-section-heading">
					<h3><?php echo esc_html( $title ); ?></h3>
					<?php if ( '' !== $desc ) : ?>
						<p class="description"><?php echo esc_html( $desc ); ?></p>
					<?php endif; ?>
				</div>
				<?php
				return;
			}

			if ( 'custom_fields' === $type ) {
				$id    = isset( $field['id'] ) ? $field['id'] : 'additional_fields';
				$items = isset( $options[ $id ] ) && is_array( $options[ $id ] ) ? $options[ $id ] : array();
				Amsteam_Options_Custom_Fields::render( $id, $items );
				return;
			}

			if ( 'accordion_start' === $type ) {
				$title   = isset( $field['title'] ) ? $field['title'] : '';
				$is_open = ! empty( $field['open'] );
				?>
				<div class="amsteam-opt-accordion<?php echo $is_open ? ' is-open' : ''; ?>">
					<button type="button" class="amsteam-opt-accordion-head" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
						<span class="amsteam-opt-accordion-title"><?php echo esc_html( $title ); ?></span>
						<span class="amsteam-opt-accordion-toggle"><?php echo $is_open ? '&minus;' : '+'; ?></span>
					</button>
					<div class="amsteam-opt-accordion-body"<?php echo $is_open ? '' : ' hidden'; ?>>
				<?php
				return;
			}

			if ( 'accordion_end' === $type ) {
				?>
					</div>
				</div>
				<?php
				return;
			}

			if ( empty( $field['id'] ) ) {
				return;
			}

			$id          = $field['id'];
			$type        = isset( $field['type'] ) ? $field['type'] : 'text';
			$title       = isset( $field['title'] ) ? $field['title'] : '';
			$desc        = isset( $field['desc'] ) ? $field['desc'] : '';
			$default     = array_key_exists( 'default', $field ) ? $field['default'] : '';
			$value       = array_key_exists( $id, $options ) ? $options[ $id ] : $default;
			$option_name = AMSTEAM_OPTIONS_NAME . '[' . $id . ']';
			$search_text = strtolower( $title . ' ' . $desc );
			$row_class   = 'amsteam-opt-row';
			if ( in_array( $type, array( 'image', 'sortable_sections', 'editor' ), true ) || ! empty( $field['wide'] ) ) {
				$row_class .= ' has-wide-control';
			}
			$dep_field = '';
			$dep_value = '';

			if ( ! empty( $field['dependency'] ) && is_array( $field['dependency'] ) ) {
				$dep_field = isset( $field['dependency']['field'] ) ? (string) $field['dependency']['field'] : '';
				$raw_val   = $field['dependency']['value'] ?? '';
				$dep_value = is_array( $raw_val ) ? wp_json_encode( array_values( $raw_val ) ) : (string) $raw_val;
			}

			?>
				<div class="<?php echo esc_attr( $row_class ); ?>"
				data-field-id="<?php echo esc_attr( $id ); ?>"
				data-search="<?php echo esc_attr( $search_text ); ?>"
				<?php if ( '' !== $dep_field ) : ?>
					data-dep-field="<?php echo esc_attr( $dep_field ); ?>"
					data-dep-value="<?php echo esc_attr( $dep_value ); ?>"
				<?php endif; ?>>
				<div class="amsteam-opt-info">
					<label class="amsteam-opt-title" for="amsteam_opt_<?php echo esc_attr( $id ); ?>">
						<?php echo esc_html( $title ); ?>
					</label>
					<?php if ( '' !== $desc ) : ?>
						<p class="description amsteam-opt-desc"><?php echo esc_html( $desc ); ?></p>
					<?php endif; ?>
				</div>

				<div class="amsteam-opt-control">
					<?php
					switch ( $type ) {
						case 'switcher':
							self::render_switcher( $id, $option_name, $value, $field );
							break;

						case 'checkbox':
							self::render_checkbox( $id, $option_name, $value, $field );
							break;

						case 'select':
							self::render_select( $id, $option_name, $value, $field );
							break;

						case 'pages':
							self::render_pages_dropdown( $id, $option_name, $value );
							break;

						case 'number':
							self::render_number( $id, $option_name, $value, $field );
							break;

						case 'textarea':
							self::render_textarea( $id, $option_name, $value, $field );
							break;

						case 'editor':
							self::render_editor( $id, $option_name, $value );
							break;

						case 'image':
							self::render_image( $id, $option_name, $value, $field );
							break;

						case 'sortable_sections':
							self::render_sortable_sections( $id, $option_name, $value, $field );
							break;

						case 'wc_status':
							self::render_wc_status();
							break;

						default:
							self::render_text( $id, $option_name, $value, $field, $type );
							break;
					}
					?>
				</div>
			</div>
			<?php
		}

		/**
		 * Render On/Off or Yes/No segmented switch.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current value.
		 * @param  array  $field       Field config.
		 * @return void
		 */
		private static function render_switcher( $id, $option_name, $value, $field ) {
			$mode      = isset( $field['switch_style'] ) ? $field['switch_style'] : 'on_off';
			$on_label  = 'yes_no' === $mode ? esc_html__( 'Yes', 'amsteam-car-moto-stock' ) : esc_html__( 'On', 'amsteam-car-moto-stock' );
			$off_label = 'yes_no' === $mode ? esc_html__( 'No', 'amsteam-car-moto-stock' ) : esc_html__( 'Off', 'amsteam-car-moto-stock' );
			$current   = ( '1' === (string) $value || 1 === $value ) ? '1' : '0';
			?>
			<div class="amsteam-button-set" id="amsteam_opt_<?php echo esc_attr( $id ); ?>">
				<label>
					<input type="radio" name="<?php echo esc_attr( $option_name ); ?>" value="1" <?php checked( $current, '1' ); ?> />
					<span><?php echo esc_html( $on_label ); ?></span>
				</label>
				<label>
					<input type="radio" name="<?php echo esc_attr( $option_name ); ?>" value="0" <?php checked( $current, '0' ); ?> />
					<span><?php echo esc_html( $off_label ); ?></span>
				</label>
			</div>
			<?php
		}

		/**
		 * Render single native checkbox control.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current value.
		 * @param  array  $field       Field config.
		 * @return void
		 */
		private static function render_checkbox( $id, $option_name, $value, $field ) {
			$checked_label = isset( $field['checkbox_label'] ) ? (string) $field['checkbox_label'] : esc_html__( 'Enable', 'amsteam-car-moto-stock' );
			$current       = ( '1' === (string) $value || 1 === $value || true === $value ) ? '1' : '0';
			?>
			<label class="amsteam-checkbox-label" for="amsteam_opt_<?php echo esc_attr( $id ); ?>">
				<input type="checkbox"
					id="amsteam_opt_<?php echo esc_attr( $id ); ?>"
					name="<?php echo esc_attr( $option_name ); ?>"
					value="1"
					<?php checked( $current, '1' ); ?> />
				<span><?php echo esc_html( $checked_label ); ?></span>
			</label>
			<?php
		}

		/**
		 * Render select dropdown.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current value.
		 * @param  array  $field       Field config.
		 * @return void
		 */
		private static function render_select( $id, $option_name, $value, $field ) {
			$choices     = isset( $field['options'] ) && is_array( $field['options'] ) ? $field['options'] : array();
			$option_meta = array();

			if ( isset( $field['data_source'] ) ) {
				if ( 'countries' === $field['data_source'] && function_exists( 'amsteam_get_selected_countries' ) ) {
					$choices = array( '' => esc_html__( '— Select Country —', 'amsteam-car-moto-stock' ) ) + amsteam_get_selected_countries();
				} elseif ( 'cities' === $field['data_source'] && taxonomy_exists( 'car_city' ) ) {
					$choices = array( '' => esc_html__( '— None (Not Selected) —', 'amsteam-car-moto-stock' ) );
					$cities  = get_terms(
						array(
							'taxonomy'   => 'car_city',
							'hide_empty' => false,
							'orderby'    => 'name',
							'order'      => 'ASC',
						)
					);
					if ( ! is_wp_error( $cities ) && ! empty( $cities ) ) {
						foreach ( $cities as $city ) {
							$choices[ $city->slug ] = $city->name;
						}
					}
				} elseif ( 'currencies' === $field['data_source'] && function_exists( 'amsteam_get_currencies' ) ) {
					$choices    = array();
					$currencies = amsteam_get_currencies();
					foreach ( $currencies as $code => $info ) {
						$name                 = isset( $info['name'] ) ? $info['name'] : $code;
						$symbol               = isset( $info['symbol'] ) ? $info['symbol'] : '';
						$choices[ $code ]     = sprintf( '%1$s (%2$s) — %3$s', $name, $symbol, $code );
						$option_meta[ $code ] = $symbol;
					}
					$choices['custom'] = esc_html__( 'Custom Currency (Optional)', 'amsteam-car-moto-stock' );
				}
			}
			?>
			<select id="amsteam_opt_<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $option_name ); ?>" class="regular-text">
				<?php foreach ( $choices as $key => $label ) : ?>
					<option value="<?php echo esc_attr( (string) $key ); ?>"
						<?php if ( isset( $option_meta[ $key ] ) ) : ?>
							data-symbol="<?php echo esc_attr( $option_meta[ $key ] ); ?>"
						<?php endif; ?>
						<?php selected( (string) $value, (string) $key ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<?php
		}

		/**
		 * Render WordPress pages dropdown.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current page ID.
		 * @return void
		 */
		private static function render_pages_dropdown( $id, $option_name, $value ) {
			wp_dropdown_pages(
				array(
					'name'              => esc_attr( $option_name ),
					'id'                => 'amsteam_opt_' . esc_attr( $id ),
					'selected'          => absint( $value ),
					'show_option_none'  => esc_html__( '— Select Page —', 'amsteam-car-moto-stock' ),
					'option_none_value' => '0',
					'class'             => 'regular-text',
				)
			);
		}

		/**
		 * Render number input.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current value.
		 * @param  array  $field       Field config.
		 * @return void
		 */
		private static function render_number( $id, $option_name, $value, $field ) {
			$min  = isset( $field['min'] ) ? $field['min'] : 0;
			$max  = isset( $field['max'] ) ? $field['max'] : '';
			$step = isset( $field['step'] ) ? $field['step'] : '1';
			?>
			<input type="number"
				id="amsteam_opt_<?php echo esc_attr( $id ); ?>"
				name="<?php echo esc_attr( $option_name ); ?>"
				value="<?php echo esc_attr( (string) $value ); ?>"
				min="<?php echo esc_attr( (string) $min ); ?>"
				<?php if ( '' !== (string) $max ) : ?>
					max="<?php echo esc_attr( (string) $max ); ?>"
				<?php endif; ?>
				step="<?php echo esc_attr( (string) $step ); ?>"
				class="small-text" />
			<?php
		}

		/**
		 * Render textarea input.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current value.
		 * @param  array  $field       Field config.
		 * @return void
		 */
		private static function render_textarea( $id, $option_name, $value, $field ) {
			$rows = isset( $field['rows'] ) ? absint( $field['rows'] ) : 4;
			?>
			<textarea id="amsteam_opt_<?php echo esc_attr( $id ); ?>"
				name="<?php echo esc_attr( $option_name ); ?>"
				rows="<?php echo esc_attr( (string) $rows ); ?>"
				class="large-text"><?php echo esc_textarea( (string) $value ); ?></textarea>
			<?php
		}

		/**
		 * Render WP WYSIWYG editor.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current HTML content.
		 * @return void
		 */
		private static function render_editor( $id, $option_name, $value ) {
			wp_editor(
				(string) $value,
				'amsteam_opt_' . sanitize_key( $id ),
				array(
					'textarea_name' => $option_name,
					'textarea_rows' => 6,
					'media_buttons' => true,
				)
			);
		}

		/**
		 * Render text / email / url input.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current value.
		 * @param  array  $field       Field config.
		 * @param  string $type        Input type.
		 * @return void
		 */
		private static function render_text( $id, $option_name, $value, $field, $type ) {
			$input_type   = in_array( $type, array( 'text', 'email', 'url' ), true ) ? $type : 'text';
			$placeholder  = isset( $field['placeholder'] ) ? $field['placeholder'] : '';
			$autocomplete = isset( $field['autocomplete'] ) ? (string) $field['autocomplete'] : '';
			?>
			<input type="<?php echo esc_attr( $input_type ); ?>"
				id="amsteam_opt_<?php echo esc_attr( $id ); ?>"
				name="<?php echo esc_attr( $option_name ); ?>"
				value="<?php echo esc_attr( (string) $value ); ?>"
				placeholder="<?php echo esc_attr( $placeholder ); ?>"
				<?php if ( '' !== $autocomplete ) : ?>
					autocomplete="<?php echo esc_attr( $autocomplete ); ?>"
				<?php endif; ?>
				class="regular-text" />
			<?php
		}

		/**
		 * Render WordPress Media Library image picker (Dealer-style preview + URL + Reset).
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Current attachment ID.
		 * @param  array  $field       Field configuration array.
		 * @return void
		 */
		private static function render_image( $id, $option_name, $value, $field ) {
			$attachment_id = absint( $value );
			$default_url   = isset( $field['default_url'] ) ? (string) $field['default_url'] : '';
			$image_url     = $attachment_id > 0 ? (string) wp_get_attachment_image_url( $attachment_id, 'medium' ) : $default_url;
			?>
			<div class="amsteam-media-control amsteam-opt-image-wrap" data-default-url="<?php echo esc_url( $default_url ); ?>">
				<div class="amsteam-icon-preview amsteam-opt-image-preview">
					<?php if ( '' !== $image_url ) : ?>
						<img src="<?php echo esc_url( $image_url ); ?>" alt="" />
					<?php endif; ?>
				</div>

				<div class="amsteam-media-inputs">
					<input type="hidden"
						id="amsteam_opt_<?php echo esc_attr( $id ); ?>"
						name="<?php echo esc_attr( $option_name ); ?>"
						value="<?php echo esc_attr( $attachment_id > 0 ? (string) $attachment_id : '0' ); ?>"
						class="amsteam-opt-image-id" />

					<input type="text"
						class="amsteam-icon-url regular-text amsteam-opt-image-url"
						value="<?php echo esc_url( $image_url ); ?>"
						placeholder="<?php esc_attr_e( 'No image selected', 'amsteam-car-moto-stock' ); ?>"
						readonly="readonly" />

					<div class="amsteam-media-buttons">
						<button type="button" class="button button-secondary amsteam-opt-upload-image">
							<?php esc_html_e( 'Select Image', 'amsteam-car-moto-stock' ); ?>
						</button>
						<button type="button" class="button button-secondary amsteam-opt-reset-image">
							<?php esc_html_e( 'Reset', 'amsteam-car-moto-stock' ); ?>
						</button>
					</div>
				</div>
			</div>
			<?php
		}

		/**
		 * Render sortable list of sections with On/Off segmented switches.
		 *
		 * @since  1.0.0
		 * @param  string $id          Field ID.
		 * @param  string $option_name Input name attribute.
		 * @param  mixed  $value       Saved associative array [ section_key => '1'|'0' ].
		 * @param  array  $field       Field configuration array.
		 * @return void
		 */
		private static function render_sortable_sections( $id, $option_name, $value, $field ) {
			$available = isset( $field['options'] ) && is_array( $field['options'] ) ? $field['options'] : array();
			$defaults  = isset( $field['default'] ) && is_array( $field['default'] ) ? $field['default'] : array();
			$saved     = is_array( $value ) ? $value : $defaults;

			$ordered = array();
			foreach ( $saved as $sec_key => $sec_enabled ) {
				if ( isset( $available[ $sec_key ] ) ) {
					$ordered[ $sec_key ] = ( '1' === (string) $sec_enabled || 1 === $sec_enabled ) ? '1' : '0';
				}
			}
			foreach ( $available as $sec_key => $sec_label ) {
				if ( ! array_key_exists( $sec_key, $ordered ) ) {
					$def_val             = isset( $defaults[ $sec_key ] ) ? (string) $defaults[ $sec_key ] : '1';
					$ordered[ $sec_key ] = '1' === $def_val ? '1' : '0';
				}
			}
			?>
			<ul class="amsteam-sortable-sections" id="amsteam_opt_<?php echo esc_attr( $id ); ?>">
				<?php foreach ( $ordered as $sec_key => $is_enabled ) : ?>
					<?php $input_name = $option_name . '[' . $sec_key . ']'; ?>
					<li class="amsteam-sortable-section-item">
						<div class="amsteam-sortable-section-left">
							<span class="dashicons dashicons-menu amsteam-cf-drag-handle" title="<?php esc_attr_e( 'Drag to reorder', 'amsteam-car-moto-stock' ); ?>"></span>
							<span class="amsteam-sortable-section-label"><?php echo esc_html( $available[ $sec_key ] ); ?></span>
						</div>
						<div class="amsteam-button-set">
							<label>
								<input type="radio" name="<?php echo esc_attr( $input_name ); ?>" value="1" <?php checked( $is_enabled, '1' ); ?> />
								<span><?php esc_html_e( 'On', 'amsteam-car-moto-stock' ); ?></span>
							</label>
							<label>
								<input type="radio" name="<?php echo esc_attr( $input_name ); ?>" value="0" <?php checked( $is_enabled, '0' ); ?> />
								<span><?php esc_html_e( 'Off', 'amsteam-car-moto-stock' ); ?></span>
							</label>
						</div>
										</li>
				<?php endforeach; ?>
			</ul>
			<?php
		}

		/**
		 * Render WooCommerce plugin installation / activation status box.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		private static function render_wc_status() {
			$wc_plugin_file = 'woocommerce/woocommerce.php';
			$is_installed   = file_exists( WP_PLUGIN_DIR . '/' . $wc_plugin_file );
			$is_active      = class_exists( 'WooCommerce' );

			if ( $is_active ) {
				$settings_url = admin_url( 'admin.php?page=wc-settings&tab=checkout' );
				?>
				<div class="notice notice-success inline amsteam-wc-status-box">
					<p>
						<strong><?php esc_html_e( 'WooCommerce is active.', 'amsteam-car-moto-stock' ); ?></strong>
						<?php esc_html_e( 'Packages and listings will be paid through WooCommerce Checkout.', 'amsteam-car-moto-stock' ); ?>
						<a href="<?php echo esc_url( $settings_url ); ?>" class="button button-secondary">
							<?php esc_html_e( 'Configure WooCommerce Gateways', 'amsteam-car-moto-stock' ); ?>
						</a>
					</p>
				</div>
				<?php
				return;
			}

			if ( $is_installed ) {
				$activate_url = wp_nonce_url(
					self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $wc_plugin_file ) ),
					'activate-plugin_' . $wc_plugin_file
				);
				?>
				<div class="notice notice-warning inline amsteam-wc-status-box">
					<p>
						<strong><?php esc_html_e( 'WooCommerce is installed, but not activated.', 'amsteam-car-moto-stock' ); ?></strong>
						<?php esc_html_e( 'Activate WooCommerce to accept payments via WooCommerce Checkout.', 'amsteam-car-moto-stock' ); ?>
						<?php if ( current_user_can( 'activate_plugins' ) ) : ?>
							<a href="<?php echo esc_url( $activate_url ); ?>" class="button button-primary">
								<?php esc_html_e( 'Activate WooCommerce', 'amsteam-car-moto-stock' ); ?>
							</a>
						<?php endif; ?>
					</p>
				</div>
				<?php
				return;
			}

			$install_url = wp_nonce_url(
				self_admin_url( 'update.php?action=install-plugin&plugin=woocommerce' ),
				'install-plugin_woocommerce'
			);
			?>
			<div class="notice notice-warning inline amsteam-wc-status-box">
				<p>
					<strong><?php esc_html_e( 'WooCommerce plugin is required.', 'amsteam-car-moto-stock' ); ?></strong>
					<?php esc_html_e( 'Install and activate WooCommerce to process package and listing payments through WooCommerce Checkout.', 'amsteam-car-moto-stock' ); ?>
					<?php if ( current_user_can( 'install_plugins' ) ) : ?>
						<a href="<?php echo esc_url( $install_url ); ?>" class="button button-primary">
							<?php esc_html_e( 'Install WooCommerce', 'amsteam-car-moto-stock' ); ?>
						</a>
					<?php endif; ?>
				</p>
			</div>
			<?php
		}
	}
}

