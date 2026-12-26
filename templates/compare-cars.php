<?php
/**
 * Side-by-side vehicle comparison table template.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/compare-cars.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 1 !== absint( amsteam_get_option( 'enable_compare', 1 ) ) ) {
	echo '<p class="amsteam-no-results">' . esc_html__( 'Vehicle comparison is currently disabled.', 'amsteam-car-moto-stock' ) . '</p>';
	return;
}

$amsteam_compare_ids = class_exists( 'Amsteam_Compare' )
	? Amsteam_Compare::get_instance()->get_compare_ids()
	: array();

$amsteam_archive_url = (string) get_post_type_archive_link( 'amsteam_car' );

if ( empty( $amsteam_compare_ids ) ) {
	?>
	<div class="amsteam-compare-empty">
		<p><?php esc_html_e( 'No vehicles selected for comparison yet.', 'amsteam-car-moto-stock' ); ?></p>
		<?php if ( '' !== $amsteam_archive_url ) : ?>
			<a href="<?php echo esc_url( $amsteam_archive_url ); ?>" class="amsteam-btn amsteam-btn-primary">
				<?php esc_html_e( 'Browse Vehicles', 'amsteam-car-moto-stock' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
	return;
}

$amsteam_prefix = AMSTEAM_METABOX_PREFIX;

// Criteria labels matching options-config.php compare_fields.
$amsteam_field_labels = array(
	'price'          => esc_html__( 'Price', 'amsteam-car-moto-stock' ),
	'car_type'       => esc_html__( 'Vehicle Type', 'amsteam-car-moto-stock' ),
	'car_make'       => esc_html__( 'Make & Model', 'amsteam-car-moto-stock' ),
	'car_body'       => esc_html__( 'Body Type', 'amsteam-car-moto-stock' ),
	'year'           => esc_html__( 'Year', 'amsteam-car-moto-stock' ),
	'condition'      => esc_html__( 'Condition', 'amsteam-car-moto-stock' ),
	'mileage'        => esc_html__( 'Mileage', 'amsteam-car-moto-stock' ),
	'owners'         => esc_html__( 'Number of Owners', 'amsteam-car-moto-stock' ),
	'transmission'   => esc_html__( 'Transmission', 'amsteam-car-moto-stock' ),
	'drive_type'     => esc_html__( 'Drive Type', 'amsteam-car-moto-stock' ),
	'fuel'           => esc_html__( 'Fuel Type', 'amsteam-car-moto-stock' ),
	'horsepower'     => esc_html__( 'Horsepower', 'amsteam-car-moto-stock' ),
	'engine_size'    => esc_html__( 'Engine Volume', 'amsteam-car-moto-stock' ),
	'fuel_economy'   => esc_html__( 'Fuel Consumption', 'amsteam-car-moto-stock' ),
	'exterior_color' => esc_html__( 'Exterior Color', 'amsteam-car-moto-stock' ),
	'interior_color' => esc_html__( 'Interior Color', 'amsteam-car-moto-stock' ),
	'steering'       => esc_html__( 'Steering Side', 'amsteam-car-moto-stock' ),
	'doors'          => esc_html__( 'Doors', 'amsteam-car-moto-stock' ),
	'seats'          => esc_html__( 'Seats', 'amsteam-car-moto-stock' ),
	'features'       => esc_html__( 'Features & Equipment', 'amsteam-car-moto-stock' ),
);

$amsteam_compare_cfg = amsteam_get_option( 'compare_fields', array() );
if ( ! is_array( $amsteam_compare_cfg ) || empty( $amsteam_compare_cfg ) ) {
	$amsteam_compare_cfg = array_fill_keys( array_keys( $amsteam_field_labels ), '1' );
}

// Collect active built-in criteria in configured order.
$amsteam_rows = array();
foreach ( $amsteam_compare_cfg as $amsteam_key => $amsteam_is_on ) {
	if ( '1' !== (string) $amsteam_is_on || ! isset( $amsteam_field_labels[ $amsteam_key ] ) ) {
		continue;
	}
	if ( amsteam_is_field_hidden( $amsteam_key ) ) {
		continue;
	}
	$amsteam_rows[] = array(
		'key'   => $amsteam_key,
		'label' => $amsteam_field_labels[ $amsteam_key ],
		'is_cf' => false,
	);
}

// Append custom specification fields defined in Options -> Custom Fields.
$amsteam_custom_defs = amsteam_get_option( 'additional_fields', array() );
if ( is_array( $amsteam_custom_defs ) ) {
	foreach ( $amsteam_custom_defs as $amsteam_cf ) {
		if ( ! empty( $amsteam_cf['id'] ) && ! empty( $amsteam_cf['label'] ) ) {
			$amsteam_rows[] = array(
				'key'   => sanitize_key( (string) $amsteam_cf['id'] ),
				'label' => (string) $amsteam_cf['label'],
				'is_cf' => true,
			);
		}
	}
}

$amsteam_power_unit = 'kw' === amsteam_get_option( 'power_unit', 'hp' )
	? esc_html__( 'kW', 'amsteam-car-moto-stock' )
	: esc_html__( 'HP', 'amsteam-car-moto-stock' );
$amsteam_vol_unit   = 'cc' === amsteam_get_option( 'engine_size_unit', 'L' )
	? esc_html__( 'cc', 'amsteam-car-moto-stock' )
	: esc_html__( 'L', 'amsteam-car-moto-stock' );

// Pre-build vehicle cards and cell values.
$amsteam_vehicles = array();
foreach ( $amsteam_compare_ids as $amsteam_cid ) {
	$amsteam_thumb = get_the_post_thumbnail_url( $amsteam_cid, 'medium' );
	if ( ! $amsteam_thumb ) {
		$amsteam_thumb = amsteam_get_default_vehicle_image_url();
	}

	$amsteam_vehicles[ $amsteam_cid ] = array(
		'id'    => $amsteam_cid,
		'title' => (string) get_the_title( $amsteam_cid ),
		'url'   => (string) get_permalink( $amsteam_cid ),
		'thumb' => (string) $amsteam_thumb,
	);
}
?>

<div class="amsteam-compare-page-wrap">
	<div class="amsteam-compare-toolbar">
		<label class="amsteam-compare-diff-toggle">
			<input type="checkbox" class="amsteam-diff-only-checkbox" />
			<span><?php esc_html_e( 'Show differences only', 'amsteam-car-moto-stock' ); ?></span>
		</label>

		<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-compare-clear-btn" onclick="window.location.reload()">
			<?php esc_html_e( 'Clear All', 'amsteam-car-moto-stock' ); ?>
		</button>
	</div>

	<div class="amsteam-compare-table-wrap">
		<table class="amsteam-compare-table">
			<thead>
				<tr>
					<th class="amsteam-compare-label-col"><?php esc_html_e( 'Vehicle', 'amsteam-car-moto-stock' ); ?></th>
					<?php foreach ( $amsteam_vehicles as $amsteam_veh ) : ?>
						<th class="amsteam-compare-vehicle-col" data-compare-col="<?php echo esc_attr( (string) $amsteam_veh['id'] ); ?>">
							<div class="amsteam-compare-vehicle-head">
								<a href="<?php echo esc_url( $amsteam_veh['url'] ); ?>" class="amsteam-compare-vehicle-thumb">
									<img src="<?php echo esc_url( $amsteam_veh['thumb'] ); ?>" alt="<?php echo esc_attr( $amsteam_veh['title'] ); ?>" loading="lazy" />
								</a>
								<h3 class="amsteam-compare-vehicle-title">
									<a href="<?php echo esc_url( $amsteam_veh['url'] ); ?>">
										<?php echo esc_html( $amsteam_veh['title'] ); ?>
									</a>
								</h3>
								<button type="button"
									class="amsteam-btn amsteam-btn-outline amsteam-compare-remove-col"
									data-car-id="<?php echo esc_attr( (string) $amsteam_veh['id'] ); ?>">
									<?php esc_html_e( 'Remove', 'amsteam-car-moto-stock' ); ?>
								</button>
							</div>
						</th>
					<?php endforeach; ?>
				</tr>
			</thead>

			<tbody>
				<?php foreach ( $amsteam_rows as $amsteam_row ) : ?>
					<?php
					$amsteam_rkey  = $amsteam_row['key'];
					$amsteam_is_cf = $amsteam_row['is_cf'];
					$amsteam_cells = array();
					$amsteam_norm  = array();

					foreach ( $amsteam_compare_ids as $amsteam_cid ) {
						$amsteam_val_html = '&ndash;';
						$amsteam_plain    = '';

						if ( $amsteam_is_cf ) {
							$amsteam_raw = get_post_meta( $amsteam_cid, $amsteam_prefix . $amsteam_rkey, true );
							if ( is_array( $amsteam_raw ) ) {
								$amsteam_plain = implode( ', ', array_filter( array_map( 'sanitize_text_field', $amsteam_raw ) ) );
							} else {
								$amsteam_plain = trim( (string) $amsteam_raw );
							}
							if ( '' !== $amsteam_plain ) {
								$amsteam_val_html = esc_html( $amsteam_plain );
							}
						} elseif ( 'price' === $amsteam_rkey ) {
							$amsteam_val_html = wp_kses_post( amsteam_get_car_price_html( $amsteam_cid ) );
							$amsteam_plain    = trim( wp_strip_all_tags( $amsteam_val_html ) );
						} elseif ( in_array( $amsteam_rkey, array( 'car_type', 'car_make', 'car_body' ), true ) ) {
							$amsteam_terms = get_the_terms( $amsteam_cid, 'amsteam_' . $amsteam_rkey );
							if ( ! is_wp_error( $amsteam_terms ) && ! empty( $amsteam_terms ) ) {
								$amsteam_plain    = implode( ', ', wp_list_pluck( $amsteam_terms, 'name' ) );
								$amsteam_val_html = esc_html( $amsteam_plain );
							}
						} elseif ( 'mileage' === $amsteam_rkey ) {
							$amsteam_plain = amsteam_get_car_mileage_html( $amsteam_cid );
							if ( '' !== $amsteam_plain ) {
								$amsteam_val_html = esc_html( $amsteam_plain );
							}
						} elseif ( 'features' === $amsteam_rkey ) {
							$amsteam_f_terms = get_the_terms( $amsteam_cid, 'amsteam_car_features' );
							$amsteam_f_names = array();
							if ( ! is_wp_error( $amsteam_f_terms ) && ! empty( $amsteam_f_terms ) ) {
								foreach ( $amsteam_f_terms as $amsteam_ft ) {
									if ( (int) $amsteam_ft->parent > 0 ) {
										$amsteam_f_names[] = $amsteam_ft->name;
									}
								}
							}
							if ( ! empty( $amsteam_f_names ) ) {
								sort( $amsteam_f_names );
								$amsteam_plain    = implode( '|', $amsteam_f_names );
								$amsteam_val_html = '<ul class="amsteam-compare-features-list">';
								foreach ( $amsteam_f_names as $amsteam_fn ) {
									$amsteam_val_html .= '<li><span class="amsteam-check-icon" aria-hidden="true">&#10003;</span> ' . esc_html( $amsteam_fn ) . '</li>';
								}
								$amsteam_val_html .= '</ul>';
							}
						} else {
							$amsteam_meta = trim( (string) get_post_meta( $amsteam_cid, $amsteam_prefix . 'car_' . $amsteam_rkey, true ) );
							if ( '' !== $amsteam_meta ) {
								if ( 'horsepower' === $amsteam_rkey ) {
									$amsteam_plain = $amsteam_meta . ' ' . $amsteam_power_unit;
								} elseif ( 'engine_size' === $amsteam_rkey ) {
									$amsteam_plain = $amsteam_meta . ' ' . $amsteam_vol_unit;
								} elseif ( 'drive_type' === $amsteam_rkey ) {
									$amsteam_plain = strtoupper( $amsteam_meta );
								} elseif ( in_array( $amsteam_rkey, array( 'condition', 'transmission', 'fuel', 'steering' ), true ) ) {
									$amsteam_plain = ucfirst( $amsteam_meta );
								} else {
									$amsteam_plain = $amsteam_meta;
								}
								$amsteam_val_html = esc_html( $amsteam_plain );
							}
						}

						$amsteam_cells[ $amsteam_cid ] = $amsteam_val_html;
						$amsteam_norm[]                = $amsteam_plain;
					}

					// Skip row completely if no vehicle has data for this field.
					if ( empty( array_filter( $amsteam_norm ) ) ) {
						continue;
					}

					$amsteam_is_same = count( $amsteam_norm ) > 1 && 1 === count( array_unique( $amsteam_norm ) );
					?>
					<tr class="<?php echo $amsteam_is_same ? 'is-same' : ''; ?>">
						<th class="amsteam-compare-label-col"><?php echo esc_html( $amsteam_row['label'] ); ?></th>
						<?php foreach ( $amsteam_compare_ids as $amsteam_cid ) : ?>
							<td data-compare-col="<?php echo esc_attr( (string) $amsteam_cid ); ?>">
								<?php echo wp_kses_post( $amsteam_cells[ $amsteam_cid ] ); ?>
							</td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
