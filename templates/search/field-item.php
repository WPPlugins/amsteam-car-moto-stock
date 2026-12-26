<?php
/**
 * Render a single built-in vehicle search field.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/search/field-item.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/search
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_field_key = isset( $args['field_key'] ) ? sanitize_key( (string) $args['field_key'] ) : '';
$amsteam_params    = isset( $args['params'] ) && is_array( $args['params'] ) ? $args['params'] : array();

if ( '' === $amsteam_field_key ) {
	return;
}

$amsteam_select2_cls = 1 === absint( amsteam_get_option( 'enable_filter_location', 1 ) ) ? ' amsteam-select2' : '';

switch ( $amsteam_field_key ) {
	case 'keyword':
		$amsteam_kw_val = isset( $amsteam_params['keyword'] ) ? (string) $amsteam_params['keyword'] : '';
		?>
		<div class="amsteam-search-field amsteam-search-field-keyword">
			<input type="text"
				id="amsteam-sf-keyword"
				name="keyword"
				class="amsteam-input"
				value="<?php echo esc_attr( $amsteam_kw_val ); ?>"
				placeholder="<?php esc_attr_e( 'Title, VIN, or Vehicle ID...', 'amsteam-car-moto-stock' ); ?>"
				aria-label="<?php esc_attr_e( 'Keyword', 'amsteam-car-moto-stock' ); ?>" />
		</div>
		<?php
		break;

	case 'car_type':
	case 'car_make':
	case 'car_body':
	case 'car_status':
	case 'car_label':
		$amsteam_all_labels = array(
			'car_type'   => esc_html__( 'All Vehicle Types', 'amsteam-car-moto-stock' ),
			'car_make'   => esc_html__( 'All Makes & Models', 'amsteam-car-moto-stock' ),
			'car_body'   => esc_html__( 'All Body Types', 'amsteam-car-moto-stock' ),
			'car_status' => esc_html__( 'All Statuses', 'amsteam-car-moto-stock' ),
			'car_label'  => esc_html__( 'All Labels', 'amsteam-car-moto-stock' ),
		);
		$amsteam_selected   = isset( $amsteam_params[ $amsteam_field_key ] ) ? (string) $amsteam_params[ $amsteam_field_key ] : '';
		$amsteam_terms      = get_terms(
			array(
				'taxonomy'   => 'amsteam_' . $amsteam_field_key,
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);
		?>
		<div class="amsteam-search-field amsteam-search-field-<?php echo esc_attr( $amsteam_field_key ); ?>">
			<select id="amsteam-sf-<?php echo esc_attr( $amsteam_field_key ); ?>"
				name="<?php echo esc_attr( $amsteam_field_key ); ?>"
				class="amsteam-input<?php echo esc_attr( $amsteam_select2_cls ); ?>"
				aria-label="<?php echo esc_attr( $amsteam_all_labels[ $amsteam_field_key ] ); ?>">
				<option value=""><?php echo esc_html( $amsteam_all_labels[ $amsteam_field_key ] ); ?></option>
				<?php if ( ! is_wp_error( $amsteam_terms ) && ! empty( $amsteam_terms ) ) : ?>
					<?php foreach ( $amsteam_terms as $amsteam_term ) : ?>
						<?php $amsteam_indent = (int) $amsteam_term->parent > 0 ? '— ' : ''; ?>
						<option value="<?php echo esc_attr( $amsteam_term->slug ); ?>" <?php selected( $amsteam_selected, $amsteam_term->slug ); ?>>
							<?php echo esc_html( $amsteam_indent . $amsteam_term->name ); ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>
		<?php
		break;

	case 'car_country':
	case 'car_state':
	case 'car_city':
	case 'car_neighborhood':
		$amsteam_loc_all  = array(
			'car_country'      => esc_html__( 'All Countries', 'amsteam-car-moto-stock' ),
			'car_state'        => esc_html__( 'All Province / State', 'amsteam-car-moto-stock' ),
			'car_city'         => esc_html__( 'All City / Town', 'amsteam-car-moto-stock' ),
			'car_neighborhood' => esc_html__( 'All Neighborhood', 'amsteam-car-moto-stock' ),
		);
		$amsteam_selected = isset( $amsteam_params[ $amsteam_field_key ] ) ? (string) $amsteam_params[ $amsteam_field_key ] : '';
		$amsteam_terms    = get_terms(
			array(
				'taxonomy'   => 'amsteam_' . $amsteam_field_key,
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);
		?>
		<div class="amsteam-search-field amsteam-search-field-<?php echo esc_attr( $amsteam_field_key ); ?>">
			<select id="amsteam-sf-<?php echo esc_attr( $amsteam_field_key ); ?>"
				name="<?php echo esc_attr( $amsteam_field_key ); ?>"
				class="amsteam-input amsteam-location-ajax<?php echo esc_attr( $amsteam_select2_cls ); ?>"
				data-selected="<?php echo esc_attr( $amsteam_selected ); ?>"
				aria-label="<?php echo esc_attr( $amsteam_loc_all[ $amsteam_field_key ] ); ?>">
				<option value=""><?php echo esc_html( $amsteam_loc_all[ $amsteam_field_key ] ); ?></option>
				<?php if ( ! is_wp_error( $amsteam_terms ) && ! empty( $amsteam_terms ) ) : ?>
					<?php foreach ( $amsteam_terms as $amsteam_term ) : ?>
						<option value="<?php echo esc_attr( $amsteam_term->slug ); ?>" <?php selected( $amsteam_selected, $amsteam_term->slug ); ?>>
							<?php echo esc_html( $amsteam_term->name ); ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</div>
		<?php
		break;

	case 'price':
	case 'mileage':
		$amsteam_is_price  = 'price' === $amsteam_field_key;
		$amsteam_mode      = (string) amsteam_get_option(
			$amsteam_is_price ? 'search_price_field_type' : 'search_mileage_field_type',
			$amsteam_is_price ? 'slider' : 'min_max'
		);
		$amsteam_bound_min = (float) amsteam_get_option( $amsteam_is_price ? 'search_min_price' : 'search_min_mileage', 0 );
		$amsteam_bound_max = (float) amsteam_get_option( $amsteam_is_price ? 'search_max_price' : 'search_max_mileage', $amsteam_is_price ? 150000 : 300000 );
		$amsteam_step      = $amsteam_is_price ? max( 1, (float) amsteam_get_option( 'search_price_step', 500 ) ) : 1000;
		$amsteam_min_key   = $amsteam_is_price ? 'min_price' : 'min_mileage';
		$amsteam_max_key   = $amsteam_is_price ? 'max_price' : 'max_mileage';
		$amsteam_cur_min   = isset( $amsteam_params[ $amsteam_min_key ] ) ? (float) $amsteam_params[ $amsteam_min_key ] : $amsteam_bound_min;
		$amsteam_cur_max   = isset( $amsteam_params[ $amsteam_max_key ] ) ? (float) $amsteam_params[ $amsteam_max_key ] : $amsteam_bound_max;
		$amsteam_label     = $amsteam_is_price
			? esc_html__( 'Price', 'amsteam-car-moto-stock' )
			: esc_html__( 'Mileage', 'amsteam-car-moto-stock' );
		$amsteam_unit_tag  = $amsteam_is_price
			? (string) amsteam_get_option( 'currency_sign', '$' )
			: (string) amsteam_get_option( 'mileage_unit', 'km' );
		?>
		<div class="amsteam-search-field amsteam-search-field-range amsteam-search-field-<?php echo esc_attr( $amsteam_field_key ); ?>">
			<?php if ( 'slider' === $amsteam_mode ) : ?>
				<div class="amsteam-range-slider-wrap"
					data-range-type="<?php echo esc_attr( $amsteam_field_key ); ?>"
					data-unit="<?php echo esc_attr( $amsteam_unit_tag ); ?>"
					data-min="<?php echo esc_attr( (string) $amsteam_bound_min ); ?>"
					data-max="<?php echo esc_attr( (string) $amsteam_bound_max ); ?>">
					<div class="amsteam-range-values">
						<span class="amsteam-range-title"><?php echo esc_html( $amsteam_label ); ?>:</span>
						<span class="amsteam-range-min-display"><?php echo esc_html( number_format_i18n( $amsteam_cur_min ) ); ?></span>
						<span>&ndash;</span>
						<span class="amsteam-range-max-display"><?php echo esc_html( number_format_i18n( $amsteam_cur_max ) ); ?></span>
						<span class="amsteam-range-unit"><?php echo esc_html( $amsteam_unit_tag ); ?></span>
					</div>
					<div class="amsteam-range-sliders">
						<input type="range"
							name="<?php echo esc_attr( $amsteam_min_key ); ?>"
							class="amsteam-range-input amsteam-range-min"
							min="<?php echo esc_attr( (string) $amsteam_bound_min ); ?>"
							max="<?php echo esc_attr( (string) $amsteam_bound_max ); ?>"
							step="<?php echo esc_attr( (string) $amsteam_step ); ?>"
							value="<?php echo esc_attr( (string) $amsteam_cur_min ); ?>"
							aria-label="<?php echo esc_attr( $amsteam_label . ' Min' ); ?>" />
						<input type="range"
							name="<?php echo esc_attr( $amsteam_max_key ); ?>"
							class="amsteam-range-input amsteam-range-max"
							min="<?php echo esc_attr( (string) $amsteam_bound_min ); ?>"
							max="<?php echo esc_attr( (string) $amsteam_bound_max ); ?>"
							step="<?php echo esc_attr( (string) $amsteam_step ); ?>"
							value="<?php echo esc_attr( (string) $amsteam_cur_max ); ?>"
							aria-label="<?php echo esc_attr( $amsteam_label . ' Max' ); ?>" />
					</div>
				</div>
			<?php else : ?>
				<div class="amsteam-minmax-row">
					<input type="number" name="<?php echo esc_attr( $amsteam_min_key ); ?>" class="amsteam-input" min="0" step="<?php echo esc_attr( (string) $amsteam_step ); ?>" value="<?php echo isset( $amsteam_params[ $amsteam_min_key ] ) ? esc_attr( (string) $amsteam_params[ $amsteam_min_key ] ) : ''; ?>" placeholder="<?php echo esc_attr( $amsteam_label . ' Min' ); ?>" aria-label="<?php echo esc_attr( $amsteam_label . ' Min' ); ?>" />
					<input type="number" name="<?php echo esc_attr( $amsteam_max_key ); ?>" class="amsteam-input" min="0" step="<?php echo esc_attr( (string) $amsteam_step ); ?>" value="<?php echo isset( $amsteam_params[ $amsteam_max_key ] ) ? esc_attr( (string) $amsteam_params[ $amsteam_max_key ] ) : ''; ?>" placeholder="<?php echo esc_attr( $amsteam_label . ' Max' ); ?>" aria-label="<?php echo esc_attr( $amsteam_label . ' Max' ); ?>" />
				</div>
			<?php endif; ?>
		</div>
		<?php
		break;

	case 'year':
		$amsteam_y_min = absint( amsteam_get_option( 'search_min_year', 1990 ) );
		$amsteam_y_max = absint( amsteam_get_option( 'search_max_year', 0 ) );
		if ( $amsteam_y_max < 1900 ) {
			$amsteam_y_max = (int) wp_date( 'Y' );
		}
		$amsteam_cur_ymin = isset( $amsteam_params['min_year'] ) ? absint( $amsteam_params['min_year'] ) : 0;
		$amsteam_cur_ymax = isset( $amsteam_params['max_year'] ) ? absint( $amsteam_params['max_year'] ) : 0;
		?>
		<div class="amsteam-search-field amsteam-search-field-year">
			<div class="amsteam-minmax-row">
				<select name="min_year" class="amsteam-input" aria-label="<?php esc_attr_e( 'Min Year', 'amsteam-car-moto-stock' ); ?>">
					<option value=""><?php esc_html_e( 'Year From', 'amsteam-car-moto-stock' ); ?></option>
					<?php for ( $amsteam_y = $amsteam_y_max; $amsteam_y >= $amsteam_y_min; $amsteam_y-- ) : ?>
						<option value="<?php echo esc_attr( (string) $amsteam_y ); ?>" <?php selected( $amsteam_cur_ymin, $amsteam_y ); ?>>
							<?php echo esc_html( (string) $amsteam_y ); ?>
						</option>
					<?php endfor; ?>
				</select>
				<select name="max_year" class="amsteam-input" aria-label="<?php esc_attr_e( 'Max Year', 'amsteam-car-moto-stock' ); ?>">
					<option value=""><?php esc_html_e( 'Year To', 'amsteam-car-moto-stock' ); ?></option>
					<?php for ( $amsteam_y = $amsteam_y_max; $amsteam_y >= $amsteam_y_min; $amsteam_y-- ) : ?>
						<option value="<?php echo esc_attr( (string) $amsteam_y ); ?>" <?php selected( $amsteam_cur_ymax, $amsteam_y ); ?>>
							<?php echo esc_html( (string) $amsteam_y ); ?>
						</option>
					<?php endfor; ?>
				</select>
			</div>
		</div>
		<?php
		break;

	case 'transmission':
	case 'fuel':
	case 'drive_type':
	case 'condition':
		$amsteam_spec_options = array(
			'transmission' => array(
				'all'     => esc_html__( 'Any Transmission', 'amsteam-car-moto-stock' ),
				'choices' => array(
					'manual'    => esc_html__( 'Manual', 'amsteam-car-moto-stock' ),
					'automatic' => esc_html__( 'Automatic', 'amsteam-car-moto-stock' ),
					'robot'     => esc_html__( 'Robot / DCT', 'amsteam-car-moto-stock' ),
					'cvt'       => esc_html__( 'CVT', 'amsteam-car-moto-stock' ),
				),
			),
			'fuel'         => array(
				'all'     => esc_html__( 'Any Fuel Type', 'amsteam-car-moto-stock' ),
				'choices' => array(
					'petrol'   => esc_html__( 'Petrol / Gasoline', 'amsteam-car-moto-stock' ),
					'diesel'   => esc_html__( 'Diesel', 'amsteam-car-moto-stock' ),
					'hybrid'   => esc_html__( 'Hybrid', 'amsteam-car-moto-stock' ),
					'electric' => esc_html__( 'Electric', 'amsteam-car-moto-stock' ),
					'gas'      => esc_html__( 'LPG / CNG Gas', 'amsteam-car-moto-stock' ),
				),
			),
			'drive_type'   => array(
				'all'     => esc_html__( 'Any Drive Type', 'amsteam-car-moto-stock' ),
				'choices' => array(
					'fwd'   => esc_html__( 'Front-Wheel Drive (FWD)', 'amsteam-car-moto-stock' ),
					'rwd'   => esc_html__( 'Rear-Wheel Drive (RWD)', 'amsteam-car-moto-stock' ),
					'awd'   => esc_html__( 'All-Wheel Drive (AWD / 4WD)', 'amsteam-car-moto-stock' ),
					'chain' => esc_html__( 'Chain / Belt (Moto)', 'amsteam-car-moto-stock' ),
				),
			),
			'condition'    => array(
				'all'     => esc_html__( 'Any Condition', 'amsteam-car-moto-stock' ),
				'choices' => array(
					'new'       => esc_html__( 'New', 'amsteam-car-moto-stock' ),
					'used'      => esc_html__( 'Used', 'amsteam-car-moto-stock' ),
					'certified' => esc_html__( 'Certified Pre-Owned', 'amsteam-car-moto-stock' ),
					'damaged'   => esc_html__( 'Damaged / For Parts', 'amsteam-car-moto-stock' ),
				),
			),
		);
		$amsteam_cfg          = $amsteam_spec_options[ $amsteam_field_key ];
		$amsteam_selected     = isset( $amsteam_params[ $amsteam_field_key ] ) ? (string) $amsteam_params[ $amsteam_field_key ] : '';
		?>
		<div class="amsteam-search-field amsteam-search-field-<?php echo esc_attr( $amsteam_field_key ); ?>">
			<select id="amsteam-sf-<?php echo esc_attr( $amsteam_field_key ); ?>"
				name="<?php echo esc_attr( $amsteam_field_key ); ?>"
				class="amsteam-input"
				aria-label="<?php echo esc_attr( $amsteam_cfg['all'] ); ?>">
				<option value=""><?php echo esc_html( $amsteam_cfg['all'] ); ?></option>
				<?php foreach ( $amsteam_cfg['choices'] as $amsteam_val => $amsteam_text ) : ?>
					<option value="<?php echo esc_attr( $amsteam_val ); ?>" <?php selected( $amsteam_selected, $amsteam_val ); ?>>
						<?php echo esc_html( $amsteam_text ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php
		break;

	case 'radius':
		if ( 1 === absint( amsteam_get_option( 'enable_radius_search', 1 ) ) ) :
			$amsteam_def_rad  = absint( amsteam_get_option( 'search_default_radius', 50 ) );
			$amsteam_max_rad  = max( 10, absint( amsteam_get_option( 'search_max_radius', 500 ) ) );
			$amsteam_cur_rad  = isset( $amsteam_params['radius'] ) ? absint( $amsteam_params['radius'] ) : 0;
			$amsteam_cur_lat  = isset( $amsteam_params['lat'] ) ? (string) $amsteam_params['lat'] : '';
			$amsteam_cur_lng  = isset( $amsteam_params['lng'] ) ? (string) $amsteam_params['lng'] : '';
			$amsteam_dist_tag = (string) amsteam_get_option( 'mileage_unit', 'km' );
			$amsteam_rad_opts = array_unique( array( 10, 25, $amsteam_def_rad, 100, 250, $amsteam_max_rad ) );
			sort( $amsteam_rad_opts, SORT_NUMERIC );
			?>
			<div class="amsteam-search-field amsteam-search-field-radius">
				<div class="amsteam-radius-row">
					<select id="amsteam-sf-radius" name="radius" class="amsteam-input" aria-label="<?php esc_attr_e( 'Radius', 'amsteam-car-moto-stock' ); ?>">
						<option value=""><?php esc_html_e( 'Any Distance', 'amsteam-car-moto-stock' ); ?></option>
						<?php foreach ( $amsteam_rad_opts as $amsteam_step_rad ) : ?>
							<?php if ( $amsteam_step_rad > 0 && $amsteam_step_rad <= $amsteam_max_rad ) : ?>
								<option value="<?php echo esc_attr( (string) $amsteam_step_rad ); ?>" <?php selected( $amsteam_cur_rad, $amsteam_step_rad ); ?>>
									<?php echo esc_html( $amsteam_step_rad . ' ' . $amsteam_dist_tag ); ?>
								</option>
							<?php endif; ?>
						<?php endforeach; ?>
					</select>
					<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-geo-locate-btn" title="<?php esc_attr_e( 'Use My Location', 'amsteam-car-moto-stock' ); ?>">
						&#9678;
					</button>
					<input type="hidden" name="lat" class="amsteam-geo-lat" value="<?php echo esc_attr( $amsteam_cur_lat ); ?>" />
					<input type="hidden" name="lng" class="amsteam-geo-lng" value="<?php echo esc_attr( $amsteam_cur_lng ); ?>" />
				</div>
			</div>
			<?php
		endif;
		break;
}
