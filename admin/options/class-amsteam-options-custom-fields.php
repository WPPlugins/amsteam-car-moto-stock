<?php
/**
 * Custom Fields Repeater Builder & Sanitizer for Options.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/options
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Options_Custom_Fields' ) ) {

	/**
	 * Class Amsteam_Options_Custom_Fields.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Options_Custom_Fields {

		/**
		 * Get supported custom field types.
		 *
		 * @since  1.0.0
		 * @return array
		 */
		public static function get_field_types() {
			return array(
				'text'          => esc_html__( 'Text', 'amsteam-car-moto-stock' ),
				'number'        => esc_html__( 'Number', 'amsteam-car-moto-stock' ),
				'textarea'      => esc_html__( 'Textarea', 'amsteam-car-moto-stock' ),
				'select'        => esc_html__( 'Select Dropdown', 'amsteam-car-moto-stock' ),
				'radio'         => esc_html__( 'Radio Buttons', 'amsteam-car-moto-stock' ),
				'checkbox_list' => esc_html__( 'Checkbox List', 'amsteam-car-moto-stock' ),
			);
		}

		/**
		 * Get reserved meta keys that cannot be overwritten by custom fields.
		 *
		 * @since  1.0.0
		 * @return array
		 */
		private static function get_reserved_keys() {
			return array(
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
				'car_price',
				'car_price_unit',
				'car_price_calculated',
				'car_price_prefix',
				'car_price_postfix',
				'car_price_on_call',
				'car_address',
				'car_zip',
				'car_map_location',
				'car_images',
				'car_attachments',
				'car_featured',
			);
		}

		/**
		 * Render Custom Fields Repeater Builder as collapsible vertical cards.
		 *
		 * @since  1.0.0
		 * @param  string $id    Option key (e.g. 'additional_fields').
		 * @param  array  $items Saved custom fields array.
		 * @return void
		 */
		public static function render( $id, $items ) {
			$base_name = AMSTEAM_OPTIONS_NAME . '[' . $id . ']';
			$types     = self::get_field_types();

			if ( empty( $items ) ) {
				$items = array(
					array(
						'id'             => '',
						'label'          => '',
						'type'           => 'text',
						'select_choices' => '',
						'is_search'      => '0',
						'is_required'    => '0',
					),
				);
			}
			?>
			<div class="amsteam-cf-builder" data-base-name="<?php echo esc_attr( $base_name ); ?>">
				<div class="amsteam-cf-list">
					<?php foreach ( array_values( $items ) as $index => $item ) : ?>
						<?php
						$field_id      = isset( $item['id'] ) ? (string) $item['id'] : '';
						$label         = isset( $item['label'] ) ? (string) $item['label'] : '';
						$field_type    = isset( $item['type'] ) && isset( $types[ $item['type'] ] ) ? (string) $item['type'] : 'text';
						$choices       = isset( $item['select_choices'] ) ? (string) $item['select_choices'] : '';
						$is_search     = ! empty( $item['is_search'] ) && '1' === (string) $item['is_search'] ? '1' : '0';
						$is_required   = ! empty( $item['is_required'] ) && '1' === (string) $item['is_required'] ? '1' : '0';
						$is_saved      = '' !== $field_id;
						$has_choices   = in_array( $field_type, array( 'select', 'radio', 'checkbox_list' ), true );
						$row_search    = strtolower( $label . ' ' . $field_id . ' ' . $field_type . ' ' . $choices );
						$row_name_pref = $base_name . '[' . $index . ']';
						$card_title    = '' !== $label ? $label : esc_html__( 'New Custom Field', 'amsteam-car-moto-stock' );
						$badge_text    = '' !== $field_id ? $types[ $field_type ] . ' • ' . $field_id : $types[ $field_type ];
						?>
						<div class="amsteam-cf-card<?php echo $is_saved ? ' is-collapsed' : ''; ?>" data-search="<?php echo esc_attr( $row_search ); ?>">
							<!-- Card Header -->
							<div class="amsteam-cf-card-head">
								<div class="amsteam-cf-card-head-left">
									<span class="dashicons dashicons-menu amsteam-cf-drag-handle" title="<?php esc_attr_e( 'Drag to reorder', 'amsteam-car-moto-stock' ); ?>"></span>
									<strong class="amsteam-cf-card-title"><?php echo esc_html( $card_title ); ?></strong>
									<span class="amsteam-cf-card-badge"><?php echo esc_html( $badge_text ); ?></span>
								</div>
								<div class="amsteam-cf-card-head-right">
									<button type="button"
										class="button-link amsteam-cf-toggle-card"
										aria-expanded="<?php echo $is_saved ? 'false' : 'true'; ?>"
										title="<?php esc_attr_e( 'Expand / Collapse', 'amsteam-car-moto-stock' ); ?>">
										<span class="dashicons <?php echo $is_saved ? 'dashicons-arrow-down-alt2' : 'dashicons-arrow-up-alt2'; ?>"></span>
									</button>
									<button type="button"
										class="button-link amsteam-cf-remove-row"
										title="<?php esc_attr_e( 'Remove Field', 'amsteam-car-moto-stock' ); ?>">
										<span class="dashicons dashicons-trash"></span>
									</button>
								</div>
							</div>

							<!-- Card Body -->
							<div class="amsteam-cf-card-body"<?php echo $is_saved ? ' hidden' : ''; ?>>
								<!-- 1. Field Label -->
								<div class="amsteam-opt-row">
									<div class="amsteam-opt-info">
										<label class="amsteam-opt-title"><?php esc_html_e( 'Field Label', 'amsteam-car-moto-stock' ); ?></label>
										<p class="description amsteam-opt-desc">
											<?php esc_html_e( 'Visible name of the specification displayed on vehicle submission forms and listing pages.', 'amsteam-car-moto-stock' ); ?>
										</p>
									</div>
									<div class="amsteam-opt-control">
										<input type="text"
											name="<?php echo esc_attr( $row_name_pref . '[label]' ); ?>"
											value="<?php echo esc_attr( $label ); ?>"
											placeholder="<?php esc_attr_e( 'e.g., Warranty or Customs Cleared', 'amsteam-car-moto-stock' ); ?>"
											class="regular-text amsteam-cf-label-input"
											data-cf-key="label" />
									</div>
								</div>

								<!-- 2. Field ID -->
								<div class="amsteam-opt-row">
									<div class="amsteam-opt-info">
										<label class="amsteam-opt-title"><?php esc_html_e( 'Field ID', 'amsteam-car-moto-stock' ); ?></label>
										<p class="description amsteam-opt-desc">
											<?php
											if ( $is_saved ) {
												esc_html_e( 'Unique database key (locked after saving to preserve existing vehicle data).', 'amsteam-car-moto-stock' );
											} else {
												esc_html_e( 'Unique lowercase key using letters, numbers, and underscores (auto-generated from label).', 'amsteam-car-moto-stock' );
											}
											?>
										</p>
									</div>
									<div class="amsteam-opt-control">
										<input type="text"
											name="<?php echo esc_attr( $row_name_pref . '[id]' ); ?>"
											value="<?php echo esc_attr( $field_id ); ?>"
											placeholder="<?php esc_attr_e( 'e.g., warranty', 'amsteam-car-moto-stock' ); ?>"
											class="regular-text code amsteam-cf-id-input"
											data-cf-key="id"
											data-locked="<?php echo $is_saved ? '1' : '0'; ?>"
											<?php echo $is_saved ? 'readonly="readonly"' : ''; ?> />
									</div>
								</div>

								<!-- 3. Field Type -->
								<div class="amsteam-opt-row">
									<div class="amsteam-opt-info">
										<label class="amsteam-opt-title"><?php esc_html_e( 'Field Type', 'amsteam-car-moto-stock' ); ?></label>
										<p class="description amsteam-opt-desc">
											<?php esc_html_e( 'Input control type used to enter and display this value.', 'amsteam-car-moto-stock' ); ?>
										</p>
									</div>
									<div class="amsteam-opt-control">
										<select name="<?php echo esc_attr( $row_name_pref . '[type]' ); ?>" class="regular-text amsteam-cf-type-select" data-cf-key="type">
											<?php foreach ( $types as $t_val => $t_label ) : ?>
												<option value="<?php echo esc_attr( $t_val ); ?>" <?php selected( $field_type, $t_val ); ?>>
													<?php echo esc_html( $t_label ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>

								<!-- 4. Options / Choices -->
								<div class="amsteam-opt-row amsteam-cf-choices-row<?php echo $has_choices ? '' : ' hidden'; ?>">
									<div class="amsteam-opt-info">
										<label class="amsteam-opt-title"><?php esc_html_e( 'Options / Choices', 'amsteam-car-moto-stock' ); ?></label>
										<p class="description amsteam-opt-desc">
											<?php esc_html_e( 'Enter selectable options separated by a comma or a new line.', 'amsteam-car-moto-stock' ); ?>
										</p>
									</div>
									<div class="amsteam-opt-control">
										<textarea name="<?php echo esc_attr( $row_name_pref . '[select_choices]' ); ?>"
											rows="3"
											class="large-text amsteam-cf-choices"
											placeholder="<?php esc_attr_e( 'Dealer Warranty, Extended Warranty, None', 'amsteam-car-moto-stock' ); ?>"
											data-cf-key="select_choices"><?php echo esc_textarea( $choices ); ?></textarea>
									</div>
								</div>

								<!-- 5. Show in Search Form -->
								<div class="amsteam-opt-row">
									<div class="amsteam-opt-info">
										<label class="amsteam-opt-title"><?php esc_html_e( 'Show in Search Form', 'amsteam-car-moto-stock' ); ?></label>
										<p class="description amsteam-opt-desc">
											<?php esc_html_e( 'Allow visitors to filter vehicles by this field in search forms.', 'amsteam-car-moto-stock' ); ?>
										</p>
									</div>
									<div class="amsteam-opt-control">
										<div class="amsteam-button-set">
											<label>
												<input type="radio"
													name="<?php echo esc_attr( $row_name_pref . '[is_search]' ); ?>"
													value="1"
													data-cf-key="is_search"
													<?php checked( $is_search, '1' ); ?> />
												<span><?php esc_html_e( 'Yes', 'amsteam-car-moto-stock' ); ?></span>
											</label>
											<label>
												<input type="radio"
													name="<?php echo esc_attr( $row_name_pref . '[is_search]' ); ?>"
													value="0"
													data-cf-key="is_search"
													<?php checked( $is_search, '0' ); ?> />
												<span><?php esc_html_e( 'No', 'amsteam-car-moto-stock' ); ?></span>
											</label>
										</div>
									</div>
								</div>

								<!-- 6. Required Field -->
								<div class="amsteam-opt-row">
									<div class="amsteam-opt-info">
										<label class="amsteam-opt-title"><?php esc_html_e( 'Required Field', 'amsteam-car-moto-stock' ); ?></label>
										<p class="description amsteam-opt-desc">
											<?php esc_html_e( 'Require sellers to fill in this field when submitting a vehicle.', 'amsteam-car-moto-stock' ); ?>
										</p>
									</div>
									<div class="amsteam-opt-control">
										<div class="amsteam-button-set">
											<label>
												<input type="radio"
													name="<?php echo esc_attr( $row_name_pref . '[is_required]' ); ?>"
													value="1"
													data-cf-key="is_required"
													<?php checked( $is_required, '1' ); ?> />
												<span><?php esc_html_e( 'Yes', 'amsteam-car-moto-stock' ); ?></span>
											</label>
											<label>
												<input type="radio"
													name="<?php echo esc_attr( $row_name_pref . '[is_required]' ); ?>"
													value="0"
													data-cf-key="is_required"
													<?php checked( $is_required, '0' ); ?> />
												<span><?php esc_html_e( 'No', 'amsteam-car-moto-stock' ); ?></span>
											</label>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<p class="amsteam-cf-actions">
					<button type="button" class="button button-secondary" id="amsteam-cf-add-row">
						<?php esc_html_e( '+ Add Custom Field', 'amsteam-car-moto-stock' ); ?>
					</button>
				</p>
			</div>
			<?php
		}

		/**
		 * Sanitize submitted custom fields repeater array.
		 *
		 * @since  1.0.0
		 * @param  mixed $raw_value Raw submitted value.
		 * @return array
		 */
		public static function sanitize( $raw_value ) {
			$clean_fields  = array();
			$used_ids      = array();
			$reserved_keys = self::get_reserved_keys();
			$allowed_types = array_keys( self::get_field_types() );

			if ( ! is_array( $raw_value ) ) {
				return $clean_fields;
			}

			foreach ( $raw_value as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}

				$label = isset( $row['label'] ) ? sanitize_text_field( (string) $row['label'] ) : '';
				if ( '' === $label ) {
					continue;
				}

				$raw_id   = isset( $row['id'] ) ? sanitize_key( (string) $row['id'] ) : '';
				$field_id = '' !== $raw_id ? $raw_id : sanitize_key( sanitize_title( $label ) );
				$field_id = str_replace( '-', '_', $field_id );

				if ( '' === $field_id ) {
					$field_id = 'custom_field_' . ( count( $clean_fields ) + 1 );
				}

				if ( in_array( $field_id, $reserved_keys, true ) ) {
					$field_id = 'cf_' . $field_id;
				}

				$base_id = $field_id;
				$suffix  = 1;
				while ( in_array( $field_id, $used_ids, true ) ) {
					++$suffix;
					$field_id = $base_id . '_' . $suffix;
				}
				$used_ids[] = $field_id;

				$field_type = isset( $row['type'] ) ? sanitize_key( (string) $row['type'] ) : 'text';
				if ( ! in_array( $field_type, $allowed_types, true ) ) {
					$field_type = 'text';
				}

				$choices     = isset( $row['select_choices'] ) ? sanitize_textarea_field( (string) $row['select_choices'] ) : '';
				$is_search   = ( isset( $row['is_search'] ) && '1' === (string) $row['is_search'] ) ? '1' : '0';
				$is_required = ( isset( $row['is_required'] ) && '1' === (string) $row['is_required'] ) ? '1' : '0';

				$clean_fields[] = array(
					'id'             => $field_id,
					'label'          => $label,
					'type'           => $field_type,
					'select_choices' => $choices,
					'is_search'      => $is_search,
					'is_required'    => $is_required,
				);
			}

			return $clean_fields;
		}
	}
}

