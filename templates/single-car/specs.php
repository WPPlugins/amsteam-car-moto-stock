<?php
/**
 * Single vehicle specifications (built-in fields, custom fields, additional repeater).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/specs.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id = get_the_ID();
$amsteam_prefix = AMSTEAM_METABOX_PREFIX;
$amsteam_specs  = array();

// Taxonomy summary rows.
$amsteam_tax_map = array(
	'amsteam_car_type' => esc_html__( 'Vehicle Type', 'amsteam-car-moto-stock' ),
	'amsteam_car_make' => esc_html__( 'Make & Model', 'amsteam-car-moto-stock' ),
	'amsteam_car_body' => esc_html__( 'Body Type', 'amsteam-car-moto-stock' ),
);

foreach ( $amsteam_tax_map as $amsteam_tax => $amsteam_label ) {
	$amsteam_terms = get_the_terms( $amsteam_car_id, $amsteam_tax );
	if ( ! is_wp_error( $amsteam_terms ) && ! empty( $amsteam_terms ) ) {
		$amsteam_specs[] = array(
			'label' => $amsteam_label,
			'value' => implode( ', ', wp_list_pluck( $amsteam_terms, 'name' ) ),
		);
	}
}

$amsteam_year = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_year', true );
if ( '' !== $amsteam_year ) {
	$amsteam_specs[] = array(
		'label' => esc_html__( 'Year', 'amsteam-car-moto-stock' ),
		'value' => $amsteam_year,
	);
}

if ( ! amsteam_is_field_hidden( 'condition' ) ) {
	$amsteam_cond = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_condition', true );
	if ( '' !== $amsteam_cond ) {
		$amsteam_specs[] = array(
			'label' => esc_html__( 'Condition', 'amsteam-car-moto-stock' ),
			'value' => ucfirst( $amsteam_cond ),
		);
	}
}

if ( ! amsteam_is_field_hidden( 'mileage' ) ) {
	$amsteam_mileage = amsteam_get_car_mileage_html( $amsteam_car_id );
	if ( '' !== $amsteam_mileage ) {
		$amsteam_specs[] = array(
			'label' => esc_html__( 'Mileage', 'amsteam-car-moto-stock' ),
			'value' => $amsteam_mileage,
		);
	}
}

if ( ! amsteam_is_field_hidden( 'transmission' ) ) {
	$amsteam_trans = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_transmission', true );
	if ( '' !== $amsteam_trans ) {
		$amsteam_specs[] = array(
			'label' => esc_html__( 'Transmission', 'amsteam-car-moto-stock' ),
			'value' => ucfirst( $amsteam_trans ),
		);
	}
}

if ( ! amsteam_is_field_hidden( 'drive_type' ) ) {
	$amsteam_drive = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_drive_type', true );
	if ( '' !== $amsteam_drive ) {
		$amsteam_specs[] = array(
			'label' => esc_html__( 'Drive Type', 'amsteam-car-moto-stock' ),
			'value' => strtoupper( $amsteam_drive ),
		);
	}
}

if ( ! amsteam_is_field_hidden( 'fuel' ) ) {
	$amsteam_fuel = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_fuel', true );
	if ( '' !== $amsteam_fuel ) {
		$amsteam_specs[] = array(
			'label' => esc_html__( 'Fuel Type', 'amsteam-car-moto-stock' ),
			'value' => ucfirst( $amsteam_fuel ),
		);
	}
}

if ( ! amsteam_is_field_hidden( 'horsepower' ) ) {
	$amsteam_hp = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_horsepower', true );
	if ( '' !== $amsteam_hp ) {
		$amsteam_power_unit = 'kw' === amsteam_get_option( 'power_unit', 'hp' )
			? esc_html__( 'kW', 'amsteam-car-moto-stock' )
			: esc_html__( 'HP', 'amsteam-car-moto-stock' );
		$amsteam_specs[]    = array(
			'label' => esc_html__( 'Engine Power', 'amsteam-car-moto-stock' ),
			'value' => $amsteam_hp . ' ' . $amsteam_power_unit,
		);
	}
}

if ( ! amsteam_is_field_hidden( 'engine_size' ) ) {
	$amsteam_engine = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_engine_size', true );
	if ( '' !== $amsteam_engine ) {
		$amsteam_vol_unit = 'cc' === amsteam_get_option( 'engine_size_unit', 'L' )
			? esc_html__( 'cc', 'amsteam-car-moto-stock' )
			: esc_html__( 'L', 'amsteam-car-moto-stock' );
		$amsteam_specs[]  = array(
			'label' => esc_html__( 'Engine Volume', 'amsteam-car-moto-stock' ),
			'value' => $amsteam_engine . ' ' . $amsteam_vol_unit,
		);
	}
}

$amsteam_simple_fields = array(
	'fuel_economy'   => esc_html__( 'Fuel Consumption', 'amsteam-car-moto-stock' ),
	'exterior_color' => esc_html__( 'Exterior Color', 'amsteam-car-moto-stock' ),
	'interior_color' => esc_html__( 'Interior Color', 'amsteam-car-moto-stock' ),
	'steering'       => esc_html__( 'Steering', 'amsteam-car-moto-stock' ),
	'doors'          => esc_html__( 'Doors', 'amsteam-car-moto-stock' ),
	'seats'          => esc_html__( 'Seats', 'amsteam-car-moto-stock' ),
	'owners'         => esc_html__( 'Owners', 'amsteam-car-moto-stock' ),
);
foreach ( $amsteam_simple_fields as $amsteam_key => $amsteam_label ) {
	if ( amsteam_is_field_hidden( $amsteam_key ) ) {
		continue;
	}
	$amsteam_val = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_' . $amsteam_key, true );
	if ( '' !== $amsteam_val ) {
		$amsteam_specs[] = array(
			'label' => $amsteam_label,
			'value' => 'steering' === $amsteam_key ? ucfirst( $amsteam_val ) : $amsteam_val,
		);
	}
}

// VIN privacy check.
if ( ! amsteam_is_field_hidden( 'vin' ) ) {
	$amsteam_vin = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_vin', true );
	if ( '' !== $amsteam_vin ) {
		$amsteam_hide_vin = 1 === absint( amsteam_get_option( 'hide_vin_from_guests', 0 ) ) && ! is_user_logged_in();
		$amsteam_specs[]  = array(
			'label' => esc_html__( 'VIN / Chassis', 'amsteam-car-moto-stock' ),
			'value' => $amsteam_hide_vin ? esc_html__( 'Sign in to view VIN', 'amsteam-car-moto-stock' ) : $amsteam_vin,
		);
	}
}

// Custom fields from Options -> Custom Fields.
foreach ( amsteam_get_car_custom_fields_data( $amsteam_car_id ) as $amsteam_cf ) {
	$amsteam_specs[] = array(
		'label' => $amsteam_cf['label'],
		'value' => $amsteam_cf['value'],
	);
}

// Per-listing additional specifications repeater.
$amsteam_add_specs = get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_additional_features', true );
if ( is_array( $amsteam_add_specs ) ) {
	foreach ( $amsteam_add_specs as $amsteam_row ) {
		if ( ! empty( $amsteam_row['title'] ) && ! empty( $amsteam_row['value'] ) ) {
			$amsteam_specs[] = array(
				'label' => (string) $amsteam_row['title'],
				'value' => (string) $amsteam_row['value'],
			);
		}
	}
}

if ( empty( $amsteam_specs ) ) {
	return;
}
?>
<section class="amsteam-single-section amsteam-single-specs">
	<h2 class="amsteam-section-title"><?php esc_html_e( 'Specifications', 'amsteam-car-moto-stock' ); ?></h2>
	<dl class="amsteam-specs-grid">
		<?php foreach ( $amsteam_specs as $amsteam_item ) : ?>
			<div class="amsteam-spec-item">
				<dt class="amsteam-spec-label"><?php echo esc_html( $amsteam_item['label'] ); ?></dt>
				<dd class="amsteam-spec-value"><?php echo esc_html( $amsteam_item['value'] ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
</section>
