<?php
/**
 * Vehicle Submission Wizard Step: Price Options.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/section-price.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_step_index = isset( $args['step_index'] ) ? absint( $args['step_index'] ) : 4;
$amsteam_step_key   = isset( $args['step_key'] ) ? sanitize_key( (string) $args['step_key'] ) : 'price';
$amsteam_data       = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta       = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();
$amsteam_currency   = amsteam_get_currency_symbol();
$amsteam_req_price  = ( '1' === (string) amsteam_get_option( 'req_field_price', '1' ) );
$amsteam_on_call    = ( '1' === (string) ( $amsteam_meta['car_price_on_call'] ?? '0' ) );
$amsteam_price_unit = (string) ( $amsteam_meta['car_price_unit'] ?? '1' );

$amsteam_units = array(
	'1'          => __( 'None', 'amsteam-car-moto-stock' ),
	'1000'       => __( 'Thousand', 'amsteam-car-moto-stock' ),
	'1000000'    => __( 'Million', 'amsteam-car-moto-stock' ),
	'1000000000' => __( 'Billion', 'amsteam-car-moto-stock' ),
);
?>
<div class="amsteam-account-card amsteam-wizard-panel" data-step-index="<?php echo esc_attr( (string) $amsteam_step_index ); ?>" data-step-key="<?php echo esc_attr( $amsteam_step_key ); ?>">
	<h3><?php esc_html_e( 'Price Options', 'amsteam-car-moto-stock' ); ?></h3>

	<div class="amsteam-form-grid amsteam-form-grid-3">
		<div class="amsteam-form-group">
			<label for="amsteam-field-car_price" class="amsteam-field-label">
				<?php
				/* translators: %s: currency symbol. */
				echo esc_html( sprintf( __( 'Price (%s)', 'amsteam-car-moto-stock' ), $amsteam_currency ) . ( $amsteam_req_price && ! $amsteam_on_call ? ' *' : '' ) );
				?>
			</label>
			<input type="text"
				inputmode="decimal"
				id="amsteam-field-car_price"
				name="car_price"
				class="amsteam-input"
				value="<?php echo esc_attr( (string) ( $amsteam_meta['car_price'] ?? '' ) ); ?>"
				<?php echo ( $amsteam_req_price && ! $amsteam_on_call ) ? 'required="required"' : ''; ?>
				<?php disabled( $amsteam_on_call ); ?> />
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_price_unit" class="amsteam-field-label">
				<?php esc_html_e( 'Price Unit', 'amsteam-car-moto-stock' ); ?>
			</label>
			<select id="amsteam-field-car_price_unit" name="car_price_unit" class="amsteam-input"<?php disabled( $amsteam_on_call ); ?>>
				<?php foreach ( $amsteam_units as $amsteam_u_val => $amsteam_u_label ) : ?>
					<option value="<?php echo esc_attr( (string) $amsteam_u_val ); ?>" <?php selected( $amsteam_price_unit, (string) $amsteam_u_val ); ?>>
						<?php echo esc_html( $amsteam_u_label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="amsteam-form-group amsteam-checkbox-align">
			<label class="amsteam-checkbox-card">
				<input type="checkbox"
					id="amsteam-field-car_price_on_call"
					name="car_price_on_call"
					value="1"
					data-required-price="<?php echo $amsteam_req_price ? '1' : '0'; ?>"
					<?php checked( $amsteam_on_call ); ?> />
				<span><?php esc_html_e( 'Price on Call', 'amsteam-car-moto-stock' ); ?></span>
			</label>
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_price_prefix" class="amsteam-field-label">
				<?php esc_html_e( 'Price Prefix (Before)', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="text"
				id="amsteam-field-car_price_prefix"
				name="car_price_prefix"
				class="amsteam-input"
				value="<?php echo esc_attr( (string) ( $amsteam_meta['car_price_prefix'] ?? '' ) ); ?>"
				placeholder="<?php esc_attr_e( 'e.g., From', 'amsteam-car-moto-stock' ); ?>"
				<?php disabled( $amsteam_on_call ); ?> />
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_price_postfix" class="amsteam-field-label">
				<?php esc_html_e( 'Price Postfix (After)', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="text"
				id="amsteam-field-car_price_postfix"
				name="car_price_postfix"
				class="amsteam-input"
				value="<?php echo esc_attr( (string) ( $amsteam_meta['car_price_postfix'] ?? '' ) ); ?>"
				placeholder="<?php esc_attr_e( 'e.g., / day or Negotiable', 'amsteam-car-moto-stock' ); ?>"
				<?php disabled( $amsteam_on_call ); ?> />
		</div>
	</div>
</div>
