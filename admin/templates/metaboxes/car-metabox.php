<?php
/**
 * Metabox template for Car (Vehicle) post type.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/templates/metaboxes
 *
 * @var WP_Post $post Current vehicle post object.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_prefix = AMSTEAM_METABOX_PREFIX;

// 1. Basic Info.
$amsteam_year           = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_year', true );
$amsteam_condition      = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_condition', true );
$amsteam_mileage        = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_mileage', true );
$amsteam_owners         = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_owners', true );
$amsteam_exterior_color = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_exterior_color', true );
$amsteam_interior_color = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_interior_color', true );
$amsteam_steering       = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_steering', true );
$amsteam_doors          = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_doors', true );
$amsteam_seats          = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_seats', true );
$amsteam_identity       = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_identity', true );
$amsteam_vin            = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_vin', true );

// 2. Technical Data.
$amsteam_horsepower   = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_horsepower', true );
$amsteam_engine_size  = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_engine_size', true );
$amsteam_fuel_economy = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_fuel_economy', true );
$amsteam_transmission = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_transmission', true );
$amsteam_drive_type   = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_drive_type', true );
$amsteam_fuel         = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_fuel', true );
$amsteam_add_features = get_post_meta( $post->ID, $amsteam_prefix . 'car_additional_features', true );
if ( ! is_array( $amsteam_add_features ) ) {
	$amsteam_add_features = array();
}

// 3. Features (amsteam_car_features taxonomy).
$amsteam_selected_features = wp_get_object_terms( $post->ID, 'amsteam_car_features', array( 'fields' => 'ids' ) );
if ( is_wp_error( $amsteam_selected_features ) ) {
	$amsteam_selected_features = array();
}
$amsteam_selected_features = array_map( 'absint', $amsteam_selected_features );

$amsteam_all_features = get_terms(
	array(
		'taxonomy'   => 'amsteam_car_features',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);

$amsteam_feature_groups = array();
$amsteam_feature_items  = array();
if ( ! is_wp_error( $amsteam_all_features ) && ! empty( $amsteam_all_features ) ) {
	foreach ( $amsteam_all_features as $amsteam_term ) {
		if ( 0 === (int) $amsteam_term->parent ) {
			$amsteam_feature_groups[ (int) $amsteam_term->term_id ] = $amsteam_term;
		} else {
			$amsteam_feature_items[ (int) $amsteam_term->parent ][] = $amsteam_term;
		}
	}
}

// 4. Price.
$amsteam_price         = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_price', true );
$amsteam_price_unit    = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_price_unit', true );
$amsteam_price_prefix  = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_price_prefix', true );
$amsteam_price_postfix = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_price_postfix', true );
$amsteam_price_on_call = (int) get_post_meta( $post->ID, $amsteam_prefix . 'car_price_on_call', true );

$amsteam_currency_sign = (string) amsteam_get_option( 'currency_sign', '$' );
$amsteam_currency_pos  = (string) amsteam_get_option( 'currency_position', 'before' );
$amsteam_thousand_sep  = (string) amsteam_get_option( 'thousand_separator', ',' );
$amsteam_decimal_sep   = (string) amsteam_get_option( 'decimal_separator', '.' );
$amsteam_decimals      = absint( amsteam_get_option( 'number_of_decimals', 0 ) );

// 5. Location.
$amsteam_address      = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_address', true );
$amsteam_zip          = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_zip', true );
$amsteam_map_location = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_map_location', true );

$amsteam_conditions = apply_filters(
	'amsteam_car_conditions',
	array(
		''          => esc_html__( 'Select Condition', 'amsteam-car-moto-stock' ),
		'new'       => esc_html__( 'New', 'amsteam-car-moto-stock' ),
		'used'      => esc_html__( 'Used', 'amsteam-car-moto-stock' ),
		'certified' => esc_html__( 'Certified Pre-Owned', 'amsteam-car-moto-stock' ),
		'damaged'   => esc_html__( 'Damaged / For Parts', 'amsteam-car-moto-stock' ),
	)
);

$amsteam_steerings = apply_filters(
	'amsteam_car_steerings',
	array(
		''      => esc_html__( 'Select Steering', 'amsteam-car-moto-stock' ),
		'left'  => esc_html__( 'Left-hand drive', 'amsteam-car-moto-stock' ),
		'right' => esc_html__( 'Right-hand drive', 'amsteam-car-moto-stock' ),
	)
);

$amsteam_transmissions = apply_filters(
	'amsteam_car_transmissions',
	array(
		''          => esc_html__( 'Select Transmission', 'amsteam-car-moto-stock' ),
		'manual'    => esc_html__( 'Manual', 'amsteam-car-moto-stock' ),
		'automatic' => esc_html__( 'Automatic', 'amsteam-car-moto-stock' ),
		'robot'     => esc_html__( 'Robot / DCT', 'amsteam-car-moto-stock' ),
		'cvt'       => esc_html__( 'CVT', 'amsteam-car-moto-stock' ),
	)
);

$amsteam_drive_types = apply_filters(
	'amsteam_car_drive_types',
	array(
		''      => esc_html__( 'Select Drive Type', 'amsteam-car-moto-stock' ),
		'fwd'   => esc_html__( 'Front-Wheel Drive (FWD)', 'amsteam-car-moto-stock' ),
		'rwd'   => esc_html__( 'Rear-Wheel Drive (RWD)', 'amsteam-car-moto-stock' ),
		'awd'   => esc_html__( 'All-Wheel Drive (AWD / 4WD)', 'amsteam-car-moto-stock' ),
		'chain' => esc_html__( 'Chain / Belt (Moto)', 'amsteam-car-moto-stock' ),
	)
);

$amsteam_fuels = apply_filters(
	'amsteam_car_fuels',
	array(
		''         => esc_html__( 'Select Fuel Type', 'amsteam-car-moto-stock' ),
		'petrol'   => esc_html__( 'Petrol / Gasoline', 'amsteam-car-moto-stock' ),
		'diesel'   => esc_html__( 'Diesel', 'amsteam-car-moto-stock' ),
		'hybrid'   => esc_html__( 'Hybrid', 'amsteam-car-moto-stock' ),
		'electric' => esc_html__( 'Electric', 'amsteam-car-moto-stock' ),
		'gas'      => esc_html__( 'LPG / CNG Gas', 'amsteam-car-moto-stock' ),
		'hydrogen' => esc_html__( 'Hydrogen', 'amsteam-car-moto-stock' ),
	)
);

wp_nonce_field( 'amsteam_car_meta', 'amsteam_car_meta_nonce' );
?>
<div class="amsteam-metabox-tabs-wrap">
	<ul class="amsteam-metabox-nav">
		<li class="is-active" data-tab="car-basic">
			<span class="dashicons dashicons-car"></span>
			<?php esc_html_e( 'Basic Info', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-tech">
			<span class="dashicons dashicons-admin-tools"></span>
			<?php esc_html_e( 'Technical Data', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-features">
			<span class="dashicons dashicons-yes-alt"></span>
			<?php esc_html_e( 'Features', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-price">
			<span class="dashicons dashicons-tag"></span>
			<?php esc_html_e( 'Price', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-location">
			<span class="dashicons dashicons-location"></span>
			<?php esc_html_e( 'Location', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-gallery">
			<span class="dashicons dashicons-format-gallery"></span>
			<?php esc_html_e( 'Gallery Images', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-attachments">
			<span class="dashicons dashicons-media-document"></span>
			<?php esc_html_e( 'File Attachments', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-video">
			<span class="dashicons dashicons-video-alt3"></span>
			<?php esc_html_e( 'Video & 360°', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-contact">
			<span class="dashicons dashicons-businessman"></span>
			<?php esc_html_e( 'Manager / Contact', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="car-note">
			<span class="dashicons dashicons-lock"></span>
			<?php esc_html_e( 'Private Note', 'amsteam-car-moto-stock' ); ?>
		</li>
	</ul>

	<div class="amsteam-metabox-content">
		<!-- Tab 1: Basic Info -->
		<div id="amsteam-tab-car-basic" class="amsteam-metabox-panel is-active">
			<div class="amsteam-grid-3">
				<div class="amsteam-field">
					<label for="amsteam_car_year"><?php esc_html_e( 'Year', 'amsteam-car-moto-stock' ); ?></label>
					<input type="number" id="amsteam_car_year" name="<?php echo esc_attr( $amsteam_prefix . 'car_year' ); ?>" value="<?php echo esc_attr( $amsteam_year ); ?>" min="1900" max="<?php echo esc_attr( (string) ( (int) wp_date( 'Y' ) + 1 ) ); ?>" step="1" />
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_condition"><?php esc_html_e( 'Condition', 'amsteam-car-moto-stock' ); ?></label>
					<select id="amsteam_car_condition" name="<?php echo esc_attr( $amsteam_prefix . 'car_condition' ); ?>">
						<?php foreach ( $amsteam_conditions as $amsteam_val => $amsteam_label ) : ?>
							<option value="<?php echo esc_attr( $amsteam_val ); ?>" <?php selected( $amsteam_condition, $amsteam_val ); ?>><?php echo esc_html( $amsteam_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_mileage"><?php esc_html_e( 'Mileage', 'amsteam-car-moto-stock' ); ?></label>
					<input type="number" id="amsteam_car_mileage" name="<?php echo esc_attr( $amsteam_prefix . 'car_mileage' ); ?>" value="<?php echo esc_attr( $amsteam_mileage ); ?>" min="0" step="1" />
				</div>

				<div class="amsteam-field">
					<label for="amsteam_car_owners"><?php esc_html_e( 'Number of Owners', 'amsteam-car-moto-stock' ); ?></label>
					<input type="number" id="amsteam_car_owners" name="<?php echo esc_attr( $amsteam_prefix . 'car_owners' ); ?>" value="<?php echo esc_attr( $amsteam_owners ); ?>" min="0" max="50" step="1" />
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_exterior_color"><?php esc_html_e( 'Exterior Color', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam_car_exterior_color" name="<?php echo esc_attr( $amsteam_prefix . 'car_exterior_color' ); ?>" value="<?php echo esc_attr( $amsteam_exterior_color ); ?>" />
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_interior_color"><?php esc_html_e( 'Interior Color', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam_car_interior_color" name="<?php echo esc_attr( $amsteam_prefix . 'car_interior_color' ); ?>" value="<?php echo esc_attr( $amsteam_interior_color ); ?>" />
				</div>

				<div class="amsteam-field">
					<label for="amsteam_car_steering"><?php esc_html_e( 'Steering', 'amsteam-car-moto-stock' ); ?></label>
					<select id="amsteam_car_steering" name="<?php echo esc_attr( $amsteam_prefix . 'car_steering' ); ?>">
						<?php foreach ( $amsteam_steerings as $amsteam_val => $amsteam_label ) : ?>
							<option value="<?php echo esc_attr( $amsteam_val ); ?>" <?php selected( $amsteam_steering, $amsteam_val ); ?>><?php echo esc_html( $amsteam_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_doors"><?php esc_html_e( 'Doors', 'amsteam-car-moto-stock' ); ?></label>
					<input type="number" id="amsteam_car_doors" name="<?php echo esc_attr( $amsteam_prefix . 'car_doors' ); ?>" value="<?php echo esc_attr( $amsteam_doors ); ?>" min="0" max="10" step="1" />
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_seats"><?php esc_html_e( 'Seats', 'amsteam-car-moto-stock' ); ?></label>
					<input type="number" id="amsteam_car_seats" name="<?php echo esc_attr( $amsteam_prefix . 'car_seats' ); ?>" value="<?php echo esc_attr( $amsteam_seats ); ?>" min="1" max="100" step="1" />
				</div>
			
				<div class="amsteam-field">
					<label for="amsteam_car_identity"><?php esc_html_e( 'Vehicle ID / Stock #', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam_car_identity" name="<?php echo esc_attr( $amsteam_prefix . 'car_identity' ); ?>" value="<?php echo esc_attr( $amsteam_identity ); ?>" />
				</div>

				<div class="amsteam-field amsteam-span-2">
					<label for="amsteam_car_vin"><?php esc_html_e( 'VIN / Chassis / Frame Number', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam_car_vin" name="<?php echo esc_attr( $amsteam_prefix . 'car_vin' ); ?>" value="<?php echo esc_attr( $amsteam_vin ); ?>" />
				</div>
			</div>
		</div>

		<!-- Tab 2: Technical Data -->
		<div id="amsteam-tab-car-tech" class="amsteam-metabox-panel">
			<div class="amsteam-grid-3">
				<div class="amsteam-field">
					<label for="amsteam_car_horsepower"><?php esc_html_e( 'Horsepower (HP)', 'amsteam-car-moto-stock' ); ?></label>
					<input type="number" id="amsteam_car_horsepower" name="<?php echo esc_attr( $amsteam_prefix . 'car_horsepower' ); ?>" value="<?php echo esc_attr( $amsteam_horsepower ); ?>" min="0" step="1" />
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_engine_size"><?php esc_html_e( 'Engine Size (L / cc)', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam_car_engine_size" name="<?php echo esc_attr( $amsteam_prefix . 'car_engine_size' ); ?>" value="<?php echo esc_attr( $amsteam_engine_size ); ?>" placeholder="<?php esc_attr_e( 'e.g., 2.0 or 650', 'amsteam-car-moto-stock' ); ?>" />
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_fuel_economy"><?php esc_html_e( 'Fuel Consumption', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam_car_fuel_economy" name="<?php echo esc_attr( $amsteam_prefix . 'car_fuel_economy' ); ?>" value="<?php echo esc_attr( $amsteam_fuel_economy ); ?>" placeholder="<?php esc_attr_e( 'e.g., 7.5 L/100km', 'amsteam-car-moto-stock' ); ?>" />
				</div>

				<div class="amsteam-field">
					<label for="amsteam_car_transmission"><?php esc_html_e( 'Transmission', 'amsteam-car-moto-stock' ); ?></label>
					<select id="amsteam_car_transmission" name="<?php echo esc_attr( $amsteam_prefix . 'car_transmission' ); ?>">
						<?php foreach ( $amsteam_transmissions as $amsteam_val => $amsteam_label ) : ?>
							<option value="<?php echo esc_attr( $amsteam_val ); ?>" <?php selected( $amsteam_transmission, $amsteam_val ); ?>><?php echo esc_html( $amsteam_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_drive_type"><?php esc_html_e( 'Drive Type', 'amsteam-car-moto-stock' ); ?></label>
					<select id="amsteam_car_drive_type" name="<?php echo esc_attr( $amsteam_prefix . 'car_drive_type' ); ?>">
						<?php foreach ( $amsteam_drive_types as $amsteam_val => $amsteam_label ) : ?>
							<option value="<?php echo esc_attr( $amsteam_val ); ?>" <?php selected( $amsteam_drive_type, $amsteam_val ); ?>><?php echo esc_html( $amsteam_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="amsteam-field">
					<label for="amsteam_car_fuel"><?php esc_html_e( 'Fuel Type', 'amsteam-car-moto-stock' ); ?></label>
					<select id="amsteam_car_fuel" name="<?php echo esc_attr( $amsteam_prefix . 'car_fuel' ); ?>">
						<?php foreach ( $amsteam_fuels as $amsteam_val => $amsteam_label ) : ?>
							<option value="<?php echo esc_attr( $amsteam_val ); ?>" <?php selected( $amsteam_fuel, $amsteam_val ); ?>><?php echo esc_html( $amsteam_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="amsteam-repeater-section">
				<h4><?php esc_html_e( 'Additional Specifications', 'amsteam-car-moto-stock' ); ?></h4>
				<table class="widefat striped amsteam-repeater-table" id="amsteam-additional-features-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Title', 'amsteam-car-moto-stock' ); ?></th>
							<th><?php esc_html_e( 'Value', 'amsteam-car-moto-stock' ); ?></th>
							<th class="amsteam-repeater-col-action"></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( ! empty( $amsteam_add_features ) ) : ?>
							<?php foreach ( $amsteam_add_features as $amsteam_row ) : ?>
								<?php
								$amsteam_row_title = isset( $amsteam_row['title'] ) ? $amsteam_row['title'] : '';
								$amsteam_row_value = isset( $amsteam_row['value'] ) ? $amsteam_row['value'] : '';
								?>
								<tr>
									<td><input type="text" name="<?php echo esc_attr( $amsteam_prefix . 'car_additional_features[title][]' ); ?>" value="<?php echo esc_attr( $amsteam_row_title ); ?>" class="widefat" /></td>
									<td><input type="text" name="<?php echo esc_attr( $amsteam_prefix . 'car_additional_features[value][]' ); ?>" value="<?php echo esc_attr( $amsteam_row_value ); ?>" class="widefat" /></td>
									<td><button type="button" class="button button-link-delete amsteam-remove-repeater-row">&times;</button></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
				<p>
					<button type="button" class="button button-secondary" id="amsteam-add-repeater-row">
						<?php esc_html_e( '+ Add Specification', 'amsteam-car-moto-stock' ); ?>
					</button>
				</p>
			</div>
		</div>

		<!-- Tab 3: Features -->
		<div id="amsteam-tab-car-features" class="amsteam-metabox-panel">
			<div class="amsteam-features-groups">
				<?php foreach ( $amsteam_feature_groups as $amsteam_group_id => $amsteam_group ) : ?>
					<?php $amsteam_children = isset( $amsteam_feature_items[ $amsteam_group_id ] ) ? $amsteam_feature_items[ $amsteam_group_id ] : array(); ?>
					<div class="amsteam-feature-group" data-group-id="<?php echo esc_attr( $amsteam_group_id ); ?>">
						<div class="amsteam-feature-group-header">
							<h4><?php echo esc_html( $amsteam_group->name ); ?></h4>
							<button type="button" class="button-link amsteam-toggle-feature-group"><?php esc_html_e( 'Toggle All', 'amsteam-car-moto-stock' ); ?></button>
						</div>
						<div class="amsteam-grid-3 amsteam-feature-list">
							<?php foreach ( $amsteam_children as $amsteam_item ) : ?>
								<label class="amsteam-checkbox-label">
									<input type="checkbox" name="amsteam_car_features[]" value="<?php echo esc_attr( $amsteam_item->term_id ); ?>" <?php checked( in_array( (int) $amsteam_item->term_id, $amsteam_selected_features, true ) ); ?> />
									<span><?php echo esc_html( $amsteam_item->name ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="amsteam-feature-quick-add">
				<h4><?php esc_html_e( 'Quick Add New Feature', 'amsteam-car-moto-stock' ); ?></h4>
				<div class="amsteam-feature-add-row">
					<input type="text" id="amsteam-new-feature-name" class="regular-text" placeholder="<?php esc_attr_e( 'Feature name (e.g., Panoramic Sunroof)', 'amsteam-car-moto-stock' ); ?>" />
					<select id="amsteam-new-feature-parent">
						<?php foreach ( $amsteam_feature_groups as $amsteam_group_id => $amsteam_group ) : ?>
							<option value="<?php echo esc_attr( $amsteam_group_id ); ?>"><?php echo esc_html( $amsteam_group->name ); ?></option>
						<?php endforeach; ?>
					</select>
					<button type="button" class="button button-secondary" id="amsteam-add-feature-btn">
						<?php esc_html_e( 'Add Feature', 'amsteam-car-moto-stock' ); ?>
					</button>
				</div>
			</div>
		</div>

		<!-- Tab 4: Price -->
		<div id="amsteam-tab-car-price" class="amsteam-metabox-panel">
			<?php $amsteam_price_disabled_cls = 1 === $amsteam_price_on_call ? ' amsteam-price-fields-disabled' : ''; ?>
			<div class="amsteam-grid-3 amsteam-price-box"
				data-currency-sign="<?php echo esc_attr( $amsteam_currency_sign ); ?>"
				data-currency-pos="<?php echo esc_attr( $amsteam_currency_pos ); ?>"
				data-thousand-sep="<?php echo esc_attr( $amsteam_thousand_sep ); ?>"
				data-decimal-sep="<?php echo esc_attr( $amsteam_decimal_sep ); ?>"
				data-decimals="<?php echo esc_attr( $amsteam_decimals ); ?>">
				<div class="amsteam-field amsteam-span-2 amsteam-price-toggle-target<?php echo esc_attr( $amsteam_price_disabled_cls ); ?>">
					<label for="amsteam_car_price"><?php esc_html_e( 'Price', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" inputmode="decimal" id="amsteam_car_price" name="<?php echo esc_attr( $amsteam_prefix . 'car_price' ); ?>" value="<?php echo esc_attr( $amsteam_price ); ?>" placeholder="15000.50" />
					<p class="amsteam-field-error hidden" id="amsteam-price-error">
						<?php esc_html_e( 'Please enter a valid number using a dot or comma (e.g., 15000.50).', 'amsteam-car-moto-stock' ); ?>
					</p>
					<p class="description amsteam-price-preview-wrap">
						<?php esc_html_e( 'Preview:', 'amsteam-car-moto-stock' ); ?> <strong id="amsteam-price-preview">&ndash;</strong>
					</p>
				</div>
				<div class="amsteam-field amsteam-price-toggle-target<?php echo esc_attr( $amsteam_price_disabled_cls ); ?>">
					<label for="amsteam_car_price_unit"><?php esc_html_e( 'Price Unit', 'amsteam-car-moto-stock' ); ?></label>
					<select id="amsteam_car_price_unit" name="<?php echo esc_attr( $amsteam_prefix . 'car_price_unit' ); ?>">
						<option value="1" <?php selected( $amsteam_price_unit, '1' ); ?>><?php esc_html_e( 'None', 'amsteam-car-moto-stock' ); ?></option>
						<option value="1000" <?php selected( $amsteam_price_unit, '1000' ); ?>><?php esc_html_e( 'Thousand', 'amsteam-car-moto-stock' ); ?></option>
						<option value="1000000" <?php selected( $amsteam_price_unit, '1000000' ); ?>><?php esc_html_e( 'Million', 'amsteam-car-moto-stock' ); ?></option>
						<option value="1000000000" <?php selected( $amsteam_price_unit, '1000000000' ); ?>><?php esc_html_e( 'Billion', 'amsteam-car-moto-stock' ); ?></option>
					</select>
				</div>

				<div class="amsteam-field amsteam-price-toggle-target<?php echo esc_attr( $amsteam_price_disabled_cls ); ?>">
					<label for="amsteam_car_price_prefix"><?php esc_html_e( 'Price Prefix (Before)', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam_car_price_prefix" name="<?php echo esc_attr( $amsteam_prefix . 'car_price_prefix' ); ?>" value="<?php echo esc_attr( $amsteam_price_prefix ); ?>" placeholder="<?php esc_attr_e( 'e.g., From', 'amsteam-car-moto-stock' ); ?>" />
				</div>
				<div class="amsteam-field amsteam-price-toggle-target<?php echo esc_attr( $amsteam_price_disabled_cls ); ?>">
					<label for="amsteam_car_price_postfix"><?php esc_html_e( 'Price Postfix (After)', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam_car_price_postfix" name="<?php echo esc_attr( $amsteam_prefix . 'car_price_postfix' ); ?>" value="<?php echo esc_attr( $amsteam_price_postfix ); ?>" placeholder="<?php esc_attr_e( 'e.g., / day or Negotiable', 'amsteam-car-moto-stock' ); ?>" />
				</div>
				<div class="amsteam-field amsteam-field-checkbox-align">
					<label class="amsteam-checkbox-label">
						<input type="checkbox" id="amsteam_car_price_on_call" name="<?php echo esc_attr( $amsteam_prefix . 'car_price_on_call' ); ?>" value="1" <?php checked( $amsteam_price_on_call, 1 ); ?> />
						<span><?php esc_html_e( 'Price on Call', 'amsteam-car-moto-stock' ); ?></span>
					</label>
				</div>
			</div>
		</div>

		<!-- Tab 5: Location -->
		<div id="amsteam-tab-car-location" class="amsteam-metabox-panel">
			<div class="amsteam-grid-3">
				<div class="amsteam-field">
					<label for="car_address"><?php esc_html_e( 'Street Address', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="car_address" name="<?php echo esc_attr( $amsteam_prefix . 'car_address' ); ?>" value="<?php echo esc_attr( $amsteam_address ); ?>" />
				</div>
				<div class="amsteam-field">
					<label for="car_zip"><?php esc_html_e( 'Postal / ZIP Code', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="car_zip" name="<?php echo esc_attr( $amsteam_prefix . 'car_zip' ); ?>" value="<?php echo esc_attr( $amsteam_zip ); ?>" />
				</div>
				<div class="amsteam-field">
					<label for="car_map_location"><?php esc_html_e( 'Map Coordinates (Lat, Lng)', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="car_map_location" name="<?php echo esc_attr( $amsteam_prefix . 'car_map_location' ); ?>" value="<?php echo esc_attr( $amsteam_map_location ); ?>" placeholder="55.7558, 37.6173" />
				</div>
			</div>
			<?php
			Amsteam_Admin_Metaboxes::render_map_picker_field(
				array(
					'address_input_id'  => 'car_address',
					'location_input_id' => 'car_map_location',
					'address_value'     => $amsteam_address,
					'location_value'    => $amsteam_map_location,
					'include_geo_parts' => true,
				)
			);
			?>
		</div>
		<?php
		// 6. Gallery Images.
		$amsteam_images_raw = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_images', true );
		$amsteam_image_ids  = array_filter( array_map( 'absint', explode( '|', $amsteam_images_raw ) ) );

		// 7. File Attachments.
		$amsteam_attachments_raw = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_attachments', true );
		$amsteam_attachment_ids  = array_filter( array_map( 'absint', explode( '|', $amsteam_attachments_raw ) ) );

		// 8. Video & 360.
		$amsteam_video_url        = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_video_url', true );
		$amsteam_video_file_id    = absint( get_post_meta( $post->ID, $amsteam_prefix . 'car_video_file', true ) );
		$amsteam_video_file_url   = $amsteam_video_file_id ? (string) wp_get_attachment_url( $amsteam_video_file_id ) : '';
		$amsteam_video_image_id   = absint( get_post_meta( $post->ID, $amsteam_prefix . 'car_video_image', true ) );
		$amsteam_video_image_url  = $amsteam_video_image_id ? (string) wp_get_attachment_image_url( $amsteam_video_image_id, 'medium' ) : '';
		$amsteam_virtual_type     = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_virtual_tour_type', true );
		$amsteam_virtual_image_id = absint( get_post_meta( $post->ID, $amsteam_prefix . 'car_image_360', true ) );
		$amsteam_virtual_img_url  = $amsteam_virtual_image_id ? (string) wp_get_attachment_image_url( $amsteam_virtual_image_id, 'medium' ) : '';
		$amsteam_virtual_embed    = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_virtual_tour', true );
		if ( '' === $amsteam_virtual_type ) {
			$amsteam_virtual_type = 'image_360';
		}
		?>

		<!-- Tab 6: Gallery Images -->
		<div id="amsteam-tab-car-gallery" class="amsteam-metabox-panel">
			<div class="amsteam-gallery-wrap">
				<input type="hidden" id="amsteam_car_images" name="<?php echo esc_attr( $amsteam_prefix . 'car_images' ); ?>" value="<?php echo esc_attr( implode( '|', $amsteam_image_ids ) ); ?>" />
				<ul class="amsteam-gallery-list" id="amsteam-car-gallery-list">
					<?php foreach ( $amsteam_image_ids as $amsteam_img_id ) : ?>
						<?php $amsteam_thumb = wp_get_attachment_image_url( $amsteam_img_id, 'thumbnail' ); ?>
						<?php if ( $amsteam_thumb ) : ?>
							<li class="amsteam-gallery-item" data-id="<?php echo esc_attr( $amsteam_img_id ); ?>">
								<img src="<?php echo esc_url( $amsteam_thumb ); ?>" alt="" />
								<button type="button" class="amsteam-remove-media-item" title="<?php esc_attr_e( 'Remove', 'amsteam-car-moto-stock' ); ?>">&times;</button>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<p>
					<button type="button" class="button button-secondary" id="amsteam-add-gallery-images">
						<?php esc_html_e( 'Add Gallery Images', 'amsteam-car-moto-stock' ); ?>
					</button>
				</p>
				<p class="description"><?php esc_html_e( 'Drag and drop thumbnails to reorder gallery images.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
		</div>

		<!-- Tab 7: File Attachments -->
		<div id="amsteam-tab-car-attachments" class="amsteam-metabox-panel">
			<div class="amsteam-attachments-wrap">
				<input type="hidden" id="amsteam_car_attachments" name="<?php echo esc_attr( $amsteam_prefix . 'car_attachments' ); ?>" value="<?php echo esc_attr( implode( '|', $amsteam_attachment_ids ) ); ?>" />
				<ul class="amsteam-attachments-list" id="amsteam-car-attachments-list">
					<?php foreach ( $amsteam_attachment_ids as $amsteam_att_id ) : ?>
						<?php $amsteam_att_url = wp_get_attachment_url( $amsteam_att_id ); ?>
						<?php if ( $amsteam_att_url ) : ?>
							<li class="amsteam-attachment-item" data-id="<?php echo esc_attr( $amsteam_att_id ); ?>">
								<span class="dashicons dashicons-media-default"></span>
								<a href="<?php echo esc_url( $amsteam_att_url ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( basename( $amsteam_att_url ) ); ?>
								</a>
								<button type="button" class="button button-link-delete amsteam-remove-media-item"><?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?></button>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<p>
					<button type="button" class="button button-secondary" id="amsteam-add-attachments">
						<?php esc_html_e( 'Add File Attachments', 'amsteam-car-moto-stock' ); ?>
					</button>
				</p>
				<p class="description"><?php esc_html_e( 'Attach inspection reports, auction sheets, service records, or PDF brochures.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
		</div>

		<!-- Tab 8: Video & 360 -->
		<div id="amsteam-tab-car-video" class="amsteam-metabox-panel">
			<div class="amsteam-grid-3">
				<div class="amsteam-field amsteam-span-2">
					<label for="amsteam_car_video_url"><?php esc_html_e( 'External Video URL (YouTube or Vimeo)', 'amsteam-car-moto-stock' ); ?></label>
					<div class="amsteam-input-with-btn">
						<input type="url" id="amsteam_car_video_url" name="<?php echo esc_attr( $amsteam_prefix . 'car_video_url' ); ?>" value="<?php echo esc_url( $amsteam_video_url ); ?>" placeholder="https://youtube.com..." />
						<a href="<?php echo '' !== $amsteam_video_url ? esc_url( $amsteam_video_url ) : '#'; ?>"
							id="amsteam-open-video-btn"
							class="button button-secondary<?php echo '' === $amsteam_video_url ? ' disabled' : ''; ?>"
							target="_blank"
							rel="noopener noreferrer">
							<?php esc_html_e( 'Open Video', 'amsteam-car-moto-stock' ); ?>
						</a>
					</div>
				</div>

				<div class="amsteam-field amsteam-video-file-wrap">
					<label for="amsteam_car_video_file_url"><?php esc_html_e( 'Local Video File (MP4)', 'amsteam-car-moto-stock' ); ?></label>
					<div class="amsteam-input-with-btn">
						<input type="hidden" id="amsteam_car_video_file" name="<?php echo esc_attr( $amsteam_prefix . 'car_video_file' ); ?>" class="amsteam-video-file-id" value="<?php echo esc_attr( $amsteam_video_file_id ); ?>" />
						<input type="text" id="amsteam_car_video_file_url" class="amsteam-video-file-url" value="<?php echo esc_url( $amsteam_video_file_url ); ?>" placeholder="<?php esc_attr_e( 'No MP4 file selected', 'amsteam-car-moto-stock' ); ?>" readonly="readonly" />
						<button type="button" class="button button-secondary amsteam-upload-video-btn"><?php esc_html_e( 'Select MP4', 'amsteam-car-moto-stock' ); ?></button>
						<button type="button" class="button button-secondary amsteam-remove-video-btn<?php echo '' === $amsteam_video_file_url ? ' hidden' : ''; ?>"><?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?></button>
					</div>
				</div>
			</div>

			<div class="amsteam-field amsteam-icon-field-wrap amsteam-mt-16">
				<label><?php esc_html_e( 'Video Cover Image (Optional)', 'amsteam-car-moto-stock' ); ?></label>
				<div class="amsteam-media-control">
					<div class="amsteam-icon-preview">
						<?php if ( '' !== $amsteam_video_image_url ) : ?>
							<img src="<?php echo esc_url( $amsteam_video_image_url ); ?>" alt="" />
						<?php endif; ?>
					</div>
					<div class="amsteam-media-inputs">
						<input type="hidden" name="<?php echo esc_attr( $amsteam_prefix . 'car_video_image' ); ?>" class="amsteam-icon-id" value="<?php echo esc_attr( $amsteam_video_image_id ); ?>" />
						<input type="text" class="amsteam-icon-url regular-text" value="<?php echo esc_url( $amsteam_video_image_url ); ?>" placeholder="<?php esc_attr_e( 'No cover image selected', 'amsteam-car-moto-stock' ); ?>" readonly="readonly" />
						<div class="amsteam-media-buttons">
							<button type="button" class="button button-secondary amsteam-upload-icon-btn"><?php esc_html_e( 'Select Image', 'amsteam-car-moto-stock' ); ?></button>
							<button type="button" class="button button-secondary amsteam-remove-icon-btn<?php echo '' === $amsteam_video_image_url ? ' hidden' : ''; ?>"><?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?></button>
						</div>
					</div>
				</div>
				<p class="description"><?php esc_html_e( 'Custom thumbnail displayed on the vehicle page before video playback starts.', 'amsteam-car-moto-stock' ); ?></p>
			</div>

			<hr class="amsteam-divider" />

			<div class="amsteam-field">
				<label><?php esc_html_e( '360° Virtual Tour Type', 'amsteam-car-moto-stock' ); ?></label>
				<div class="amsteam-radio-inline">
					<label>
						<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'car_virtual_tour_type' ); ?>" value="image_360" <?php checked( $amsteam_virtual_type, 'image_360' ); ?> class="amsteam-virtual-type-radio" />
						<?php esc_html_e( '360° Panoramic Image', 'amsteam-car-moto-stock' ); ?>
					</label>
					<label>
						<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'car_virtual_tour_type' ); ?>" value="embed" <?php checked( $amsteam_virtual_type, 'embed' ); ?> class="amsteam-virtual-type-radio" />
						<?php esc_html_e( 'Embed Code / Iframe URL', 'amsteam-car-moto-stock' ); ?>
					</label>
				</div>
			</div>

			<div class="amsteam-virtual-panel amsteam-icon-field-wrap <?php echo 'image_360' !== $amsteam_virtual_type ? 'hidden' : ''; ?>" data-virtual-mode="image_360">
				<div class="amsteam-media-control">
					<div class="amsteam-icon-preview">
						<?php if ( '' !== $amsteam_virtual_img_url ) : ?>
							<img src="<?php echo esc_url( $amsteam_virtual_img_url ); ?>" alt="" />
						<?php endif; ?>
					</div>
					<div class="amsteam-media-inputs">
						<input type="hidden" name="<?php echo esc_attr( $amsteam_prefix . 'car_image_360' ); ?>" class="amsteam-icon-id" value="<?php echo esc_attr( $amsteam_virtual_image_id ); ?>" />
						<input type="text" class="amsteam-icon-url regular-text" value="<?php echo esc_url( $amsteam_virtual_img_url ); ?>" placeholder="<?php esc_attr_e( 'No 360° image selected', 'amsteam-car-moto-stock' ); ?>" readonly="readonly" />
						<div class="amsteam-media-buttons">
							<button type="button" class="button button-secondary amsteam-upload-icon-btn"><?php esc_html_e( 'Select 360° Panorama', 'amsteam-car-moto-stock' ); ?></button>
							<button type="button" class="button button-secondary amsteam-remove-icon-btn<?php echo '' === $amsteam_virtual_img_url ? ' hidden' : ''; ?>"><?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?></button>
						</div>
					</div>
				</div>
			</div>

			<div class="amsteam-virtual-panel <?php echo 'embed' !== $amsteam_virtual_type ? 'hidden' : ''; ?>" data-virtual-mode="embed">
				<label for="amsteam_car_virtual_tour"><?php esc_html_e( 'Virtual Tour Embed Code or URL', 'amsteam-car-moto-stock' ); ?></label>
				<textarea id="amsteam_car_virtual_tour" name="<?php echo esc_attr( $amsteam_prefix . 'car_virtual_tour' ); ?>" rows="4" class="large-text"><?php echo esc_textarea( $amsteam_virtual_embed ); ?></textarea>
			</div>
		</div>
		<?php
		// 9. Manager / Contact.
		$amsteam_contact_option = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_agent_display_option', true );
		if ( '' === $amsteam_contact_option ) {
			$amsteam_contact_option = 'manager_info';
		}
		$amsteam_manager_id     = absint( get_post_meta( $post->ID, $amsteam_prefix . 'car_manager_id', true ) );
		$amsteam_other_name     = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_other_contact_name', true );
		$amsteam_other_phone    = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_other_contact_phone', true );
		$amsteam_other_email    = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_other_contact_mail', true );
		$amsteam_other_whatsapp = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_other_contact_whatsapp', true );
		$amsteam_other_telegram = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_other_contact_telegram', true );

		$amsteam_managers_limit = absint( apply_filters( 'amsteam_metabox_managers_limit', 200 ) );
		$amsteam_managers       = get_posts(
			array(
				'post_type'              => 'amsteam_manager',
				'post_status'            => 'publish',
				'posts_per_page'         => $amsteam_managers_limit > 0 ? $amsteam_managers_limit : 200,
				'orderby'                => 'title',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		$amsteam_author_id   = (int) $post->post_author > 0 ? (int) $post->post_author : get_current_user_id();
		$amsteam_author_user = get_userdata( $amsteam_author_id );
		$amsteam_author_link = get_edit_user_link( $amsteam_author_id );

		// 10. Private Note.
		$amsteam_private_note = (string) get_post_meta( $post->ID, $amsteam_prefix . 'car_private_note', true );
		?>

		<!-- Tab 9: Manager / Contact -->
		<div id="amsteam-tab-car-contact" class="amsteam-metabox-panel">
			<div class="amsteam-field">
				<label><?php esc_html_e( 'Contact Information Display Mode', 'amsteam-car-moto-stock' ); ?></label>
				<div class="amsteam-radio-stack">
					<label>
						<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'car_agent_display_option' ); ?>" value="manager_info" <?php checked( $amsteam_contact_option, 'manager_info' ); ?> class="amsteam-contact-mode-radio" />
						<?php esc_html_e( 'Manager Information (Select from Managers)', 'amsteam-car-moto-stock' ); ?>
					</label>
					<label>
						<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'car_agent_display_option' ); ?>" value="author_info" <?php checked( $amsteam_contact_option, 'author_info' ); ?> class="amsteam-contact-mode-radio" />
						<?php esc_html_e( 'Author Information (WordPress Post Author / Customer)', 'amsteam-car-moto-stock' ); ?>
					</label>
					<label>
						<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'car_agent_display_option' ); ?>" value="other_info" <?php checked( $amsteam_contact_option, 'other_info' ); ?> class="amsteam-contact-mode-radio" />
						<?php esc_html_e( 'Other Contact (Custom Seller Details)', 'amsteam-car-moto-stock' ); ?>
					</label>
					<label>
						<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'car_agent_display_option' ); ?>" value="no_info" <?php checked( $amsteam_contact_option, 'no_info' ); ?> class="amsteam-contact-mode-radio" />
						<?php esc_html_e( 'Hide Contact Information', 'amsteam-car-moto-stock' ); ?>
					</label>
				</div>
			</div>

			<div class="amsteam-contact-subpanel <?php echo 'manager_info' !== $amsteam_contact_option ? 'hidden' : ''; ?>" data-contact-mode="manager_info">
				<div class="amsteam-field">
					<label for="amsteam_car_manager_id"><?php esc_html_e( 'Select Manager', 'amsteam-car-moto-stock' ); ?></label>
					<select id="amsteam_car_manager_id" name="<?php echo esc_attr( $amsteam_prefix . 'car_manager_id' ); ?>" class="regular-text">
						<option value="0"><?php esc_html_e( '— Select Manager —', 'amsteam-car-moto-stock' ); ?></option>
						<?php foreach ( $amsteam_managers as $amsteam_mgr ) : ?>
							<option value="<?php echo esc_attr( $amsteam_mgr->ID ); ?>" <?php selected( $amsteam_manager_id, (int) $amsteam_mgr->ID ); ?>>
								<?php echo esc_html( $amsteam_mgr->post_title ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="amsteam-contact-subpanel <?php echo 'author_info' !== $amsteam_contact_option ? 'hidden' : ''; ?>" data-contact-mode="author_info">
				<div class="amsteam-info-box">
					<p>
						<?php esc_html_e( 'Contact details (name, avatar, phone, email, and messengers) will be displayed automatically from the post author\'s WordPress / Customer profile.', 'amsteam-car-moto-stock' ); ?>
					</p>
					<?php if ( $amsteam_author_user instanceof WP_User ) : ?>
						<p>
							<strong><?php esc_html_e( 'Current Post Author:', 'amsteam-car-moto-stock' ); ?></strong>
							<?php echo esc_html( sprintf( '%s (%s)', $amsteam_author_user->display_name, $amsteam_author_user->user_email ) ); ?>
							<?php if ( '' !== $amsteam_author_link ) : ?>
								&mdash; <a href="<?php echo esc_url( $amsteam_author_link ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Edit Author Profile', 'amsteam-car-moto-stock' ); ?></a>
							<?php endif; ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<div class="amsteam-contact-subpanel <?php echo 'other_info' !== $amsteam_contact_option ? 'hidden' : ''; ?>" data-contact-mode="other_info">
				<div class="amsteam-grid-3">
					<div class="amsteam-field">
						<label for="amsteam_car_other_contact_name"><?php esc_html_e( 'Contact Name', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam_car_other_contact_name" name="<?php echo esc_attr( $amsteam_prefix . 'car_other_contact_name' ); ?>" value="<?php echo esc_attr( $amsteam_other_name ); ?>" />
					</div>
					<div class="amsteam-field">
						<label for="amsteam_car_other_contact_phone"><?php esc_html_e( 'Phone Number', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam_car_other_contact_phone" name="<?php echo esc_attr( $amsteam_prefix . 'car_other_contact_phone' ); ?>" value="<?php echo esc_attr( $amsteam_other_phone ); ?>" />
					</div>
					<div class="amsteam-field">
						<label for="amsteam_car_other_contact_mail"><?php esc_html_e( 'Email Address', 'amsteam-car-moto-stock' ); ?></label>
						<input type="email" id="amsteam_car_other_contact_mail" name="<?php echo esc_attr( $amsteam_prefix . 'car_other_contact_mail' ); ?>" value="<?php echo esc_attr( $amsteam_other_email ); ?>" />
					</div>
					<div class="amsteam-field">
						<label for="amsteam_car_other_contact_whatsapp"><?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam_car_other_contact_whatsapp" name="<?php echo esc_attr( $amsteam_prefix . 'car_other_contact_whatsapp' ); ?>" value="<?php echo esc_attr( $amsteam_other_whatsapp ); ?>" />
					</div>
					<div class="amsteam-field amsteam-span-2">
						<label for="amsteam_car_other_contact_telegram"><?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam_car_other_contact_telegram" name="<?php echo esc_attr( $amsteam_prefix . 'car_other_contact_telegram' ); ?>" value="<?php echo esc_attr( $amsteam_other_telegram ); ?>" />
					</div>
				</div>
			</div>
		</div>

		<!-- Tab 10: Private Note -->
		<div id="amsteam-tab-car-note" class="amsteam-metabox-panel">
			<div class="amsteam-field">
				<label for="amsteam_car_private_note"><?php esc_html_e( 'Internal Private Note', 'amsteam-car-moto-stock' ); ?></label>
				<textarea id="amsteam_car_private_note" name="<?php echo esc_attr( $amsteam_prefix . 'car_private_note' ); ?>" rows="6" class="large-text"><?php echo esc_textarea( $amsteam_private_note ); ?></textarea>
				<p class="description"><?php esc_html_e( 'Visible only to administrators and managers in the back-end. Never displayed on the public website.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
		</div>
	</div>
</div>
