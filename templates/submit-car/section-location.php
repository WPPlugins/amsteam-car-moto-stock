<?php
/**
 * Vehicle Submission Wizard Step: 4-Level Location & Map Picker.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/section-location.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_step_index = isset( $args['step_index'] ) ? absint( $args['step_index'] ) : 5;
$amsteam_step_key   = isset( $args['step_key'] ) ? sanitize_key( (string) $args['step_key'] ) : 'location';
$amsteam_data       = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta       = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();
$amsteam_terms      = isset( $amsteam_data['terms'] ) && is_array( $amsteam_data['terms'] ) ? $amsteam_data['terms'] : array();
$amsteam_req_loc    = ( '1' === (string) amsteam_get_option( 'req_field_location', '0' ) );

$amsteam_countries    = amsteam_get_selected_countries();
$amsteam_sel_country  = strtoupper( (string) ( $amsteam_meta['car_country'] ?? amsteam_get_option( 'default_country', 'US' ) ) );
$amsteam_sel_state    = ! empty( $amsteam_terms['car_state'] ) ? absint( reset( $amsteam_terms['car_state'] ) ) : 0;
$amsteam_sel_city     = ! empty( $amsteam_terms['car_city'] ) ? absint( reset( $amsteam_terms['car_city'] ) ) : 0;
$amsteam_sel_neigh    = ! empty( $amsteam_terms['car_neighborhood'] ) ? absint( reset( $amsteam_terms['car_neighborhood'] ) ) : 0;
$amsteam_map_location = (string) ( $amsteam_meta['car_map_location'] ?? '' );

$amsteam_map_enabled = class_exists( 'Amsteam_Map' ) && Amsteam_Map::get_instance()->is_enabled();

$amsteam_lat = '';
$amsteam_lng = '';
if ( '' !== $amsteam_map_location && false !== strpos( $amsteam_map_location, ',' ) ) {
	list( $amsteam_lat, $amsteam_lng ) = array_map( 'trim', explode( ',', $amsteam_map_location, 2 ) );
}

$amsteam_tax_levels = array(
	'car_state'        => array(
		'label'    => __( 'Province / State', 'amsteam-car-moto-stock' ),
		'hide_key' => 'state',
		'selected' => $amsteam_sel_state,
	),
	'car_city'         => array(
		'label'    => __( 'City', 'amsteam-car-moto-stock' ),
		'hide_key' => 'city',
		'selected' => $amsteam_sel_city,
	),
	'car_neighborhood' => array(
		'label'    => __( 'Neighborhood', 'amsteam-car-moto-stock' ),
		'hide_key' => 'neighborhood',
		'selected' => $amsteam_sel_neigh,
	),
);
?>
<div class="amsteam-account-card amsteam-wizard-panel" data-step-index="<?php echo esc_attr( (string) $amsteam_step_index ); ?>" data-step-key="<?php echo esc_attr( $amsteam_step_key ); ?>">
	<h3><?php esc_html_e( 'Vehicle Location & Map', 'amsteam-car-moto-stock' ); ?></h3>

	<div class="amsteam-form-grid amsteam-form-grid-3 amsteam-location-cascade">
		<?php if ( ! amsteam_is_field_hidden( 'country' ) ) : ?>
			<div class="amsteam-form-group">
				<label for="amsteam-field-car_country" class="amsteam-field-label">
					<?php echo esc_html( __( 'Country', 'amsteam-car-moto-stock' ) . ( $amsteam_req_loc ? ' *' : '' ) ); ?>
				</label>
				<select id="amsteam-field-car_country" name="car_country" class="amsteam-input amsteam-car-country-ajax"<?php echo $amsteam_req_loc ? ' required="required"' : ''; ?>>
					<option value=""><?php esc_html_e( 'Select Country', 'amsteam-car-moto-stock' ); ?></option>
					<?php foreach ( $amsteam_countries as $amsteam_code => $amsteam_name ) : ?>
						<option value="<?php echo esc_attr( (string) $amsteam_code ); ?>" <?php selected( $amsteam_sel_country, (string) $amsteam_code ); ?>>
							<?php echo esc_html( $amsteam_name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		<?php endif; ?>

		<?php foreach ( $amsteam_tax_levels as $amsteam_tax => $amsteam_l_cfg ) : ?>
			<?php
			$amsteam_tax_name = 'amsteam_' . $amsteam_tax;
			if ( ! taxonomy_exists( $amsteam_tax_name ) || amsteam_is_field_hidden( $amsteam_l_cfg['hide_key'] ) ) {
				continue;
			}
			$amsteam_terms_list = get_terms(
				array(
					'taxonomy'   => $amsteam_tax_name,
					'hide_empty' => false,
					'orderby'    => 'name',
				)
			);
			?>
			<div class="amsteam-form-group">
				<label for="<?php echo esc_attr( 'amsteam-field-' . $amsteam_tax ); ?>" class="amsteam-field-label">
					<?php echo esc_html( $amsteam_l_cfg['label'] ); ?>
				</label>
				<select id="<?php echo esc_attr( 'amsteam-field-' . $amsteam_tax ); ?>"
					name="<?php echo esc_attr( $amsteam_tax ); ?>"
					class="amsteam-input <?php echo esc_attr( 'amsteam-' . str_replace( '_', '-', $amsteam_tax ) . '-ajax' ); ?>"
					data-slug="0"
					data-selected="<?php echo esc_attr( (string) $amsteam_l_cfg['selected'] ); ?>">
					<option value=""><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
					<?php if ( is_array( $amsteam_terms_list ) && ! is_wp_error( $amsteam_terms_list ) ) : ?>
						<?php foreach ( $amsteam_terms_list as $amsteam_t ) : ?>
							<option value="<?php echo esc_attr( (string) $amsteam_t->term_id ); ?>" <?php selected( $amsteam_l_cfg['selected'], $amsteam_t->term_id ); ?>>
								<?php echo esc_html( $amsteam_t->name ); ?>
							</option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="amsteam-form-grid amsteam-form-grid-3">
		<div class="amsteam-form-group amsteam-grid-span-2">
			<label for="amsteam-field-car_address" class="amsteam-field-label">
				<?php echo esc_html( __( 'Street Address', 'amsteam-car-moto-stock' ) . ( $amsteam_req_loc ? ' *' : '' ) ); ?>
			</label>
			<div class="amsteam-input-action-row">
				<input type="text"
					id="amsteam-field-car_address"
					name="car_address"
					class="amsteam-input"
					value="<?php echo esc_attr( (string) ( $amsteam_meta['car_address'] ?? '' ) ); ?>"
					placeholder="<?php esc_attr_e( 'e.g., 1200 Motorway Blvd', 'amsteam-car-moto-stock' ); ?>"
					<?php echo $amsteam_req_loc ? 'required="required"' : ''; ?> />
				<?php if ( $amsteam_map_enabled ) : ?>
					<button type="button" id="amsteam-geocode-address-btn" class="amsteam-btn amsteam-btn-outline amsteam-btn-sm">
						<?php esc_html_e( 'Find on Map', 'amsteam-car-moto-stock' ); ?>
					</button>
				<?php endif; ?>
			</div>
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_zip" class="amsteam-field-label">
				<?php esc_html_e( 'Postal / ZIP Code', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="text"
				id="amsteam-field-car_zip"
				name="car_zip"
				class="amsteam-input"
				value="<?php echo esc_attr( (string) ( $amsteam_meta['car_zip'] ?? '' ) ); ?>"
				placeholder="347360" />
		</div>
	</div>

	<div class="amsteam-map-picker-wrap">
		<div class="amsteam-map-picker-toolbar">
			<span class="amsteam-field-label">
				<?php
				echo $amsteam_map_enabled
					? esc_html__( 'Pin Location on Map (click or drag marker)', 'amsteam-car-moto-stock' )
					: esc_html__( 'Coordinates (Optional)', 'amsteam-car-moto-stock' );
				?>
			</span>
			<button type="button" id="amsteam-geolocate-me-btn" class="amsteam-btn amsteam-btn-outline amsteam-btn-sm">
				<?php esc_html_e( 'Use My Location', 'amsteam-car-moto-stock' ); ?>
			</button>
		</div>

		<?php if ( $amsteam_map_enabled ) : ?>
			<div id="amsteam-submit-map" class="amsteam-submit-map-canvas"></div>
		<?php endif; ?>

		<input type="hidden" id="amsteam-field-car_map_location" name="car_map_location" value="<?php echo esc_attr( $amsteam_map_location ); ?>" />

		<div class="amsteam-form-grid amsteam-form-grid-3 amsteam-coords-row">
			<div class="amsteam-form-group">
				<label for="amsteam-ui-car_lat" class="amsteam-field-label"><?php esc_html_e( 'Latitude', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="amsteam-ui-car_lat" class="amsteam-input" value="<?php echo esc_attr( $amsteam_lat ); ?>" placeholder="47.5136" />
			</div>
			<div class="amsteam-form-group">
				<label for="amsteam-ui-car_lng" class="amsteam-field-label"><?php esc_html_e( 'Longitude', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="amsteam-ui-car_lng" class="amsteam-input" value="<?php echo esc_attr( $amsteam_lng ); ?>" placeholder="42.1514" />
			</div>
		</div>
	</div>
</div>
