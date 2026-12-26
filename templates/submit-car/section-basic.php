<?php
/**
 * Vehicle Submission Wizard Step: Basic Info.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/section-basic.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_step_index = isset( $args['step_index'] ) ? absint( $args['step_index'] ) : 1;
$amsteam_step_key   = isset( $args['step_key'] ) ? sanitize_key( (string) $args['step_key'] ) : 'basic_info';
$amsteam_data       = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta       = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();
$amsteam_terms      = isset( $amsteam_data['terms'] ) && is_array( $amsteam_data['terms'] ) ? $amsteam_data['terms'] : array();
$amsteam_mileage_u  = (string) amsteam_get_option( 'mileage_unit', 'km' );

$amsteam_tax_fields = array(
	'car_type'   => array(
		'label'        => __( 'Vehicle Type', 'amsteam-car-moto-stock' ),
		'placeholder'  => __( 'Select Type', 'amsteam-car-moto-stock' ),
		'required'     => '1' === (string) amsteam_get_option( 'req_field_type', '1' ),
		'hierarchical' => false,
	),
	'car_make'   => array(
		'label'        => __( 'Make & Model', 'amsteam-car-moto-stock' ),
		'placeholder'  => __( 'Select Make / Model', 'amsteam-car-moto-stock' ),
		'required'     => '1' === (string) amsteam_get_option( 'req_field_make', '1' ),
		'hierarchical' => true,
	),
	'car_body'   => array(
		'label'        => __( 'Body Type', 'amsteam-car-moto-stock' ),
		'placeholder'  => __( 'Select Body Type', 'amsteam-car-moto-stock' ),
		'required'     => '1' === (string) amsteam_get_option( 'req_field_body', '0' ),
		'hierarchical' => false,
	),
	'car_status' => array(
		'label'        => __( 'Vehicle Status', 'amsteam-car-moto-stock' ),
		'placeholder'  => __( 'Select Status', 'amsteam-car-moto-stock' ),
		'required'     => '1' === (string) amsteam_get_option( 'req_field_status', '0' ),
		'hierarchical' => false,
	),
	'car_label'  => array(
		'label'        => __( 'Vehicle Label', 'amsteam-car-moto-stock' ),
		'placeholder'  => __( 'Select Label', 'amsteam-car-moto-stock' ),
		'required'     => false,
		'hierarchical' => false,
	),
);

$amsteam_basic_fields = array(
	'car_year'           => array(
		'label' => __( 'Year', 'amsteam-car-moto-stock' ),
		'type'  => 'number',
		'req'   => 'req_field_year',
		'attrs' => 'min="1900" max="2035"',
	),
	'car_condition'      => array(
		'label'   => __( 'Condition', 'amsteam-car-moto-stock' ),
		'type'    => 'select',
		'req'     => 'req_field_condition',
		'options' => array(
			''          => __( 'Select Condition', 'amsteam-car-moto-stock' ),
			'new'       => __( 'New', 'amsteam-car-moto-stock' ),
			'used'      => __( 'Used', 'amsteam-car-moto-stock' ),
			'certified' => __( 'Certified Pre-Owned', 'amsteam-car-moto-stock' ),
		),
	),
	'car_mileage'        => array(
		/* translators: %s: mileage unit (km or mi). */
		'label' => sprintf( __( 'Mileage (%s)', 'amsteam-car-moto-stock' ), $amsteam_mileage_u ),
		'type'  => 'number',
		'req'   => 'req_field_mileage',
		'attrs' => 'min="0" step="1"',
	),
	'car_owners'         => array(
		'label' => __( 'Number of Owners', 'amsteam-car-moto-stock' ),
		'type'  => 'number',
		'req'   => '',
		'attrs' => 'min="1" max="20"',
	),
	'car_exterior_color' => array(
		'label' => __( 'Exterior Color', 'amsteam-car-moto-stock' ),
		'type'  => 'text',
		'req'   => 'req_field_color',
		'attrs' => '',
	),
	'car_interior_color' => array(
		'label' => __( 'Interior Color', 'amsteam-car-moto-stock' ),
		'type'  => 'text',
		'req'   => '',
		'attrs' => '',
	),
	'car_steering'       => array(
		'label'   => __( 'Steering', 'amsteam-car-moto-stock' ),
		'type'    => 'select',
		'req'     => '',
		'options' => array(
			''      => __( 'Select Steering', 'amsteam-car-moto-stock' ),
			'left'  => __( 'Left-hand drive', 'amsteam-car-moto-stock' ),
			'right' => __( 'Right-hand drive', 'amsteam-car-moto-stock' ),
		),
	),
	'car_doors'          => array(
		'label' => __( 'Doors', 'amsteam-car-moto-stock' ),
		'type'  => 'number',
		'req'   => '',
		'attrs' => 'min="1" max="8"',
	),
	'car_seats'          => array(
		'label' => __( 'Seats', 'amsteam-car-moto-stock' ),
		'type'  => 'number',
		'req'   => '',
		'attrs' => 'min="1" max="60"',
	),
	'car_identity'       => array(
		'label' => __( 'Vehicle ID / Stock #', 'amsteam-car-moto-stock' ),
		'type'  => 'text',
		'req'   => '',
		'attrs' => '',
	),
	'car_vin'            => array(
		'label' => __( 'VIN / Chassis Number', 'amsteam-car-moto-stock' ),
		'type'  => 'text',
		'req'   => 'req_field_vin',
		'attrs' => 'maxlength="25"',
	),
);
?>
<div class="amsteam-account-card amsteam-wizard-panel" data-step-index="<?php echo esc_attr( (string) $amsteam_step_index ); ?>" data-step-key="<?php echo esc_attr( $amsteam_step_key ); ?>">
	<h3><?php esc_html_e( 'Basic Information', 'amsteam-car-moto-stock' ); ?></h3>

	<div class="amsteam-form-grid amsteam-form-grid-3">
		<?php foreach ( $amsteam_tax_fields as $amsteam_tax => $amsteam_t_cfg ) : ?>
			<?php
			$amsteam_tax_name = 'amsteam_' . $amsteam_tax;
			if ( ! taxonomy_exists( $amsteam_tax_name ) ) {
				continue;
			}
			$amsteam_selected_term = ! empty( $amsteam_terms[ $amsteam_tax ] ) ? absint( reset( $amsteam_terms[ $amsteam_tax ] ) ) : 0;
			$amsteam_req_attr      = $amsteam_t_cfg['required'] ? ' required="required"' : '';
			$amsteam_dropdown      = wp_dropdown_categories(
				array(
					'taxonomy'          => $amsteam_tax_name,
					'name'              => $amsteam_tax,
					'id'                => 'amsteam-field-' . $amsteam_tax,
					'class'             => 'amsteam-input',
					'selected'          => $amsteam_selected_term,
					'show_option_none'  => $amsteam_t_cfg['placeholder'],
					'option_none_value' => '',
					'hide_empty'        => false,
					'hierarchical'      => $amsteam_t_cfg['hierarchical'],
					'depth'             => $amsteam_t_cfg['hierarchical'] ? 2 : 1,
					'orderby'           => 'name',
					'echo'              => 0,
				)
			);
			if ( '' !== $amsteam_req_attr ) {
				$amsteam_dropdown = str_replace( '<select ', '<select' . $amsteam_req_attr . ' ', $amsteam_dropdown );
			}
			?>
			<div class="amsteam-form-group">
				<label for="<?php echo esc_attr( 'amsteam-field-' . $amsteam_tax ); ?>" class="amsteam-field-label">
					<?php echo esc_html( $amsteam_t_cfg['label'] . ( $amsteam_t_cfg['required'] ? ' *' : '' ) ); ?>
				</label>
				<?php
				echo wp_kses(
					$amsteam_dropdown,
					array(
						'select' => array(
							'name'     => true,
							'id'       => true,
							'class'    => true,
							'required' => true,
						),
						'option' => array(
							'value'    => true,
							'class'    => true,
							'selected' => true,
						),
					)
				);
				?>
			</div>
		<?php endforeach; ?>

		<?php foreach ( $amsteam_basic_fields as $amsteam_key => $amsteam_f_cfg ) : ?>
			<?php
			if ( amsteam_is_field_hidden( $amsteam_key ) ) {
				continue;
			}
			$amsteam_val    = isset( $amsteam_meta[ $amsteam_key ] ) ? (string) $amsteam_meta[ $amsteam_key ] : '';
			$amsteam_is_req = ( '' !== $amsteam_f_cfg['req'] && '1' === (string) amsteam_get_option( $amsteam_f_cfg['req'], '0' ) );
			?>
			<div class="amsteam-form-group">
				<label for="<?php echo esc_attr( 'amsteam-field-' . $amsteam_key ); ?>" class="amsteam-field-label">
					<?php echo esc_html( $amsteam_f_cfg['label'] . ( $amsteam_is_req ? ' *' : '' ) ); ?>
				</label>

				<?php if ( 'select' === $amsteam_f_cfg['type'] ) : ?>
					<select id="<?php echo esc_attr( 'amsteam-field-' . $amsteam_key ); ?>"
						name="<?php echo esc_attr( $amsteam_key ); ?>"
						class="amsteam-input"<?php echo $amsteam_is_req ? ' required="required"' : ''; ?>>
						<?php foreach ( $amsteam_f_cfg['options'] as $amsteam_opt_val => $amsteam_opt_label ) : ?>
							<option value="<?php echo esc_attr( (string) $amsteam_opt_val ); ?>" <?php selected( $amsteam_val, (string) $amsteam_opt_val ); ?>>
								<?php echo esc_html( $amsteam_opt_label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input type="<?php echo esc_attr( $amsteam_f_cfg['type'] ); ?>"
						id="<?php echo esc_attr( 'amsteam-field-' . $amsteam_key ); ?>"
						name="<?php echo esc_attr( $amsteam_key ); ?>"
						class="amsteam-input"
						value="<?php echo esc_attr( $amsteam_val ); ?>"
						<?php echo $amsteam_is_req ? 'required="required"' : ''; ?>
						<?php echo wp_kses_data( $amsteam_f_cfg['attrs'] ); ?> />
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
