<?php
/**
 * Vehicle Submission Wizard Step: Technical Data, Custom Fields & Additional Specifications.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/section-tech.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_step_index = isset( $args['step_index'] ) ? absint( $args['step_index'] ) : 2;
$amsteam_step_key   = isset( $args['step_key'] ) ? sanitize_key( (string) $args['step_key'] ) : 'tech_data';
$amsteam_data       = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta       = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();
$amsteam_power_u    = (string) amsteam_get_option( 'power_unit', 'hp' );
$amsteam_engine_u   = (string) amsteam_get_option( 'engine_size_unit', 'cc' );

$amsteam_tech_fields = array(
	'car_horsepower'   => array(
		/* translators: %s: power unit (hp or kW). */
		'label' => sprintf( __( 'Horsepower (%s)', 'amsteam-car-moto-stock' ), $amsteam_power_u ),
		'type'  => 'number',
		'attrs' => 'min="0" step="1"',
	),
	'car_engine_size'  => array(
		/* translators: %s: engine displacement unit (cc or L). */
		'label' => sprintf( __( 'Engine Size (%s)', 'amsteam-car-moto-stock' ), $amsteam_engine_u ),
		'type'  => 'number',
		'attrs' => 'min="0" step="any"',
	),
	'car_fuel_economy' => array(
		'label' => __( 'Fuel Consumption', 'amsteam-car-moto-stock' ),
		'type'  => 'text',
		'attrs' => 'placeholder="' . esc_attr__( 'e.g., 8.5 L/100km', 'amsteam-car-moto-stock' ) . '"',
	),
	'car_transmission' => array(
		'label'   => __( 'Transmission', 'amsteam-car-moto-stock' ),
		'type'    => 'select',
		'options' => array(
			''               => __( 'Select Transmission', 'amsteam-car-moto-stock' ),
			'automatic'      => __( 'Automatic', 'amsteam-car-moto-stock' ),
			'manual'         => __( 'Manual', 'amsteam-car-moto-stock' ),
			'semi-automatic' => __( 'Semi-Automatic / Robot', 'amsteam-car-moto-stock' ),
			'cvt'            => __( 'CVT', 'amsteam-car-moto-stock' ),
		),
	),
	'car_drive_type'   => array(
		'label'   => __( 'Drive Type', 'amsteam-car-moto-stock' ),
		'type'    => 'select',
		'options' => array(
			''    => __( 'Select Drive Type', 'amsteam-car-moto-stock' ),
			'fwd' => __( 'FWD (Front-Wheel Drive)', 'amsteam-car-moto-stock' ),
			'rwd' => __( 'RWD (Rear-Wheel Drive)', 'amsteam-car-moto-stock' ),
			'awd' => __( 'AWD (All-Wheel Drive)', 'amsteam-car-moto-stock' ),
			'4wd' => __( '4WD (Four-Wheel Drive)', 'amsteam-car-moto-stock' ),
		),
	),
	'car_fuel'         => array(
		'label'   => __( 'Fuel Type', 'amsteam-car-moto-stock' ),
		'type'    => 'select',
		'options' => array(
			''         => __( 'Select Fuel Type', 'amsteam-car-moto-stock' ),
			'petrol'   => __( 'Petrol / Gasoline', 'amsteam-car-moto-stock' ),
			'diesel'   => __( 'Diesel', 'amsteam-car-moto-stock' ),
			'hybrid'   => __( 'Hybrid', 'amsteam-car-moto-stock' ),
			'phev'     => __( 'Plug-in Hybrid (PHEV)', 'amsteam-car-moto-stock' ),
			'electric' => __( 'Electric', 'amsteam-car-moto-stock' ),
			'lpg'      => __( 'LPG / CNG', 'amsteam-car-moto-stock' ),
		),
	),
);

$amsteam_custom_fields = amsteam_get_option( 'additional_fields', array() );
$amsteam_add_specs     = isset( $amsteam_meta['car_additional_features'] ) && is_array( $amsteam_meta['car_additional_features'] )
	? $amsteam_meta['car_additional_features']
	: array();
?>
<div class="amsteam-account-card amsteam-wizard-panel" data-step-index="<?php echo esc_attr( (string) $amsteam_step_index ); ?>" data-step-key="<?php echo esc_attr( $amsteam_step_key ); ?>">
	<h3><?php esc_html_e( 'Technical Specifications', 'amsteam-car-moto-stock' ); ?></h3>

	<div class="amsteam-form-grid amsteam-form-grid-3">
		<?php foreach ( $amsteam_tech_fields as $amsteam_key => $amsteam_cfg ) : ?>
			<?php
			if ( amsteam_is_field_hidden( $amsteam_key ) ) {
				continue;
			}
			$amsteam_val = isset( $amsteam_meta[ $amsteam_key ] ) ? (string) $amsteam_meta[ $amsteam_key ] : '';
			?>
			<div class="amsteam-form-group">
				<label for="<?php echo esc_attr( 'amsteam-field-' . $amsteam_key ); ?>" class="amsteam-field-label">
					<?php echo esc_html( $amsteam_cfg['label'] ); ?>
				</label>
				<?php if ( 'select' === $amsteam_cfg['type'] ) : ?>
					<select id="<?php echo esc_attr( 'amsteam-field-' . $amsteam_key ); ?>" name="<?php echo esc_attr( $amsteam_key ); ?>" class="amsteam-input">
						<?php foreach ( $amsteam_cfg['options'] as $amsteam_opt_v => $amsteam_opt_l ) : ?>
							<option value="<?php echo esc_attr( (string) $amsteam_opt_v ); ?>" <?php selected( $amsteam_val, (string) $amsteam_opt_v ); ?>>
								<?php echo esc_html( $amsteam_opt_l ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input type="<?php echo esc_attr( $amsteam_cfg['type'] ); ?>"
						id="<?php echo esc_attr( 'amsteam-field-' . $amsteam_key ); ?>"
						name="<?php echo esc_attr( $amsteam_key ); ?>"
						class="amsteam-input"
						value="<?php echo esc_attr( $amsteam_val ); ?>"
						<?php echo wp_kses_data( $amsteam_cfg['attrs'] ); ?> />
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( is_array( $amsteam_custom_fields ) && ! empty( $amsteam_custom_fields ) ) : ?>
		<h4 class="amsteam-sub-heading"><?php esc_html_e( 'Additional Parameters', 'amsteam-car-moto-stock' ); ?></h4>
		<div class="amsteam-form-grid amsteam-form-grid-3">
			<?php foreach ( $amsteam_custom_fields as $amsteam_cf ) : ?>
				<?php
				$amsteam_cf_id   = isset( $amsteam_cf['id'] ) ? sanitize_key( (string) $amsteam_cf['id'] ) : '';
				$amsteam_cf_name = isset( $amsteam_cf['label'] ) ? (string) $amsteam_cf['label'] : '';
				if ( '' === $amsteam_cf_id || '' === $amsteam_cf_name ) {
					continue;
				}
				$amsteam_cf_type     = isset( $amsteam_cf['type'] ) ? sanitize_key( (string) $amsteam_cf['type'] ) : 'text';
				$amsteam_cf_req      = ! empty( $amsteam_cf['is_required'] );
				$amsteam_cf_val      = $amsteam_meta[ 'cf_' . $amsteam_cf_id ] ?? '';
				$amsteam_cf_raw_opts = isset( $amsteam_cf['select_choices'] ) ? (string) $amsteam_cf['select_choices'] : '';
				$amsteam_cf_split    = preg_split( '/[\r\n,]+/', $amsteam_cf_raw_opts );
				$amsteam_cf_opts     = is_array( $amsteam_cf_split ) ? array_filter( array_map( 'trim', $amsteam_cf_split ) ) : array();
				?>
				<div class="amsteam-form-group<?php echo in_array( $amsteam_cf_type, array( 'textarea', 'checkbox_list' ), true ) ? ' amsteam-grid-span-3' : ''; ?>">
					<label class="amsteam-field-label"><?php echo esc_html( $amsteam_cf_name . ( $amsteam_cf_req ? ' *' : '' ) ); ?></label>
					<?php if ( 'select' === $amsteam_cf_type ) : ?>
						<select name="<?php echo esc_attr( 'cf_' . $amsteam_cf_id ); ?>" class="amsteam-input"<?php echo $amsteam_cf_req ? ' required="required"' : ''; ?>>
							<option value=""><?php esc_html_e( 'Select...', 'amsteam-car-moto-stock' ); ?></option>
							<?php foreach ( $amsteam_cf_opts as $amsteam_opt ) : ?>
								<option value="<?php echo esc_attr( $amsteam_opt ); ?>" <?php selected( (string) $amsteam_cf_val, $amsteam_opt ); ?>><?php echo esc_html( $amsteam_opt ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php elseif ( 'checkbox_list' === $amsteam_cf_type ) : ?>
						<div class="amsteam-inline-choices">
							<?php $amsteam_checked_arr = is_array( $amsteam_cf_val ) ? $amsteam_cf_val : array(); ?>
							<?php foreach ( $amsteam_cf_opts as $amsteam_opt ) : ?>
								<label class="amsteam-checkbox-label"><input type="checkbox" name="<?php echo esc_attr( 'cf_' . $amsteam_cf_id ); ?>[]" value="<?php echo esc_attr( $amsteam_opt ); ?>" <?php checked( in_array( $amsteam_opt, $amsteam_checked_arr, true ) ); ?> /> <?php echo esc_html( $amsteam_opt ); ?></label>
							<?php endforeach; ?>
						</div>
					<?php elseif ( 'radio' === $amsteam_cf_type ) : ?>
						<div class="amsteam-inline-choices">
							<?php foreach ( $amsteam_cf_opts as $amsteam_opt ) : ?>
								<label class="amsteam-checkbox-label"><input type="radio" name="<?php echo esc_attr( 'cf_' . $amsteam_cf_id ); ?>" value="<?php echo esc_attr( $amsteam_opt ); ?>" <?php checked( (string) $amsteam_cf_val, $amsteam_opt ); ?> /> <?php echo esc_html( $amsteam_opt ); ?></label>
							<?php endforeach; ?>
						</div>
					<?php elseif ( 'textarea' === $amsteam_cf_type ) : ?>
						<textarea name="<?php echo esc_attr( 'cf_' . $amsteam_cf_id ); ?>" rows="3" class="amsteam-input"<?php echo $amsteam_cf_req ? ' required="required"' : ''; ?>><?php echo esc_textarea( (string) $amsteam_cf_val ); ?></textarea>
					<?php else : ?>
						<input type="<?php echo 'number' === $amsteam_cf_type ? 'number' : 'text'; ?>" name="<?php echo esc_attr( 'cf_' . $amsteam_cf_id ); ?>" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_cf_val ); ?>"<?php echo $amsteam_cf_req ? ' required="required"' : ''; ?> />
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<h4 class="amsteam-sub-heading"><?php esc_html_e( 'Custom Specifications (Optional)', 'amsteam-car-moto-stock' ); ?></h4>
	<div class="amsteam-repeater-header">
		<span class="amsteam-field-label"><?php esc_html_e( 'Parameter Name', 'amsteam-car-moto-stock' ); ?></span>
		<span class="amsteam-field-label"><?php esc_html_e( 'Value', 'amsteam-car-moto-stock' ); ?></span>
	</div>
	<div id="amsteam-custom-specs-list" class="amsteam-repeater-list">
		<?php foreach ( $amsteam_add_specs as $amsteam_spec ) : ?>
			<div class="amsteam-repeater-row">
				<input type="text" name="car_additional_features[title][]" class="amsteam-input" value="<?php echo esc_attr( (string) ( $amsteam_spec['title'] ?? '' ) ); ?>" />
				<input type="text" name="car_additional_features[value][]" class="amsteam-input" value="<?php echo esc_attr( (string) ( $amsteam_spec['value'] ?? '' ) ); ?>" />
				<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-btn-sm amsteam-remove-spec-row" aria-label="<?php esc_attr_e( 'Remove row', 'amsteam-car-moto-stock' ); ?>">&times;</button>
			</div>
		<?php endforeach; ?>
	</div>
	<button type="button" id="amsteam-add-spec-row" class="amsteam-btn amsteam-btn-outline amsteam-btn-sm">
		+ <?php esc_html_e( 'Add Specification', 'amsteam-car-moto-stock' ); ?>
	</button>
</div>
