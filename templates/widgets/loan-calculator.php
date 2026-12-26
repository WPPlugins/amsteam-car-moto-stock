<?php
/**
 * Widget template: Loan Calculator.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/widgets/loan-calculator.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

wp_enqueue_script( AMSTEAM_PLUGIN_PREFIX . 'loan-calculator-js' );

$amsteam_price       = isset( $args['price'] ) ? (float) $args['price'] : 25000.0;
$amsteam_down_amount = isset( $args['down_amount'] ) ? (float) $args['down_amount'] : 5000.0;
$amsteam_rate        = isset( $args['rate'] ) ? (float) $args['rate'] : 7.5;
$amsteam_term_months = isset( $args['term_months'] ) ? max( 1, absint( $args['term_months'] ) ) : 36;
$amsteam_uid         = wp_unique_id( 'amsteam-w-loan-' );

$amsteam_has_car_price = false;
if ( is_singular( 'amsteam_car' ) ) {
	$amsteam_car_id        = absint( get_queried_object_id() );
	$amsteam_prefix        = AMSTEAM_METABOX_PREFIX;
	$amsteam_price_on_call = (int) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_price_on_call', true );
	$amsteam_calc_price    = (float) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_price_calculated', true );

	if ( 1 !== $amsteam_price_on_call && $amsteam_calc_price > 0 ) {
		$amsteam_price         = $amsteam_calc_price;
		$amsteam_has_car_price = true;
	}
}

$amsteam_price_val = $amsteam_has_car_price ? (string) $amsteam_price : '';
/* translators: %s: example numeric value */
$amsteam_ph_price = sprintf( esc_html__( 'ex. %s', 'amsteam-car-moto-stock' ), (string) $amsteam_price );
/* translators: %s: example numeric value */
$amsteam_ph_down = sprintf( esc_html__( 'ex. %s', 'amsteam-car-moto-stock' ), (string) $amsteam_down_amount );
/* translators: %s: example numeric value */
$amsteam_ph_rate = sprintf( esc_html__( 'ex. %s', 'amsteam-car-moto-stock' ), (string) $amsteam_rate );
/* translators: %s: example numeric value */
$amsteam_ph_term = sprintf( esc_html__( 'ex. %s', 'amsteam-car-moto-stock' ), (string) $amsteam_term_months );
?>
<div class="amsteam-widget-loan-calc">
	<form class="amsteam-loan-calc-form" novalidate="novalidate">
		<div class="amsteam-loan-calc-stack">
			<div class="amsteam-form-group">
				<label for="<?php echo esc_attr( $amsteam_uid . 'price' ); ?>"><?php esc_html_e( 'Vehicle Price', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="<?php echo esc_attr( $amsteam_uid . 'price' ); ?>" class="amsteam-input amsteam-loan-price" value="<?php echo esc_attr( $amsteam_price_val ); ?>" data-default="<?php echo esc_attr( (string) $amsteam_price ); ?>" placeholder="<?php echo esc_attr( $amsteam_ph_price ); ?>" min="0" step="100" />
			</div>

			<div class="amsteam-form-group">
				<label for="<?php echo esc_attr( $amsteam_uid . 'down' ); ?>"><?php esc_html_e( 'Down Payment', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="<?php echo esc_attr( $amsteam_uid . 'down' ); ?>" class="amsteam-input amsteam-loan-down" value="" data-default="<?php echo esc_attr( (string) $amsteam_down_amount ); ?>" placeholder="<?php echo esc_attr( $amsteam_ph_down ); ?>" min="0" step="100" />
			</div>

			<div class="amsteam-form-group">
				<label for="<?php echo esc_attr( $amsteam_uid . 'rate' ); ?>"><?php esc_html_e( 'Interest Rate (%)', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="<?php echo esc_attr( $amsteam_uid . 'rate' ); ?>" class="amsteam-input amsteam-loan-rate" value="" data-default="<?php echo esc_attr( (string) $amsteam_rate ); ?>" placeholder="<?php echo esc_attr( $amsteam_ph_rate ); ?>" min="0" max="100" step="0.1" />
			</div>

			<div class="amsteam-form-group">
				<label for="<?php echo esc_attr( $amsteam_uid . 'term' ); ?>"><?php esc_html_e( 'Loan Term (Months)', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="<?php echo esc_attr( $amsteam_uid . 'term' ); ?>" class="amsteam-input amsteam-loan-term" value="" data-default="<?php echo esc_attr( (string) $amsteam_term_months ); ?>" placeholder="<?php echo esc_attr( $amsteam_ph_term ); ?>" min="1" max="120" step="1" />
			</div>

			<button type="submit" class="amsteam-btn amsteam-btn-primary amsteam-btn-block">
				<?php esc_html_e( 'Calculate', 'amsteam-car-moto-stock' ); ?>
			</button>
		</div>

		<div class="amsteam-loan-calc-results">
			<div class="amsteam-loan-result-item">
				<span class="amsteam-loan-result-label"><?php esc_html_e( 'Monthly Payment', 'amsteam-car-moto-stock' ); ?></span>
				<strong class="amsteam-loan-result-value amsteam-loan-monthly">&ndash;</strong>
			</div>
			<div class="amsteam-loan-result-item">
				<span class="amsteam-loan-result-label"><?php esc_html_e( 'Total Interest', 'amsteam-car-moto-stock' ); ?></span>
				<strong class="amsteam-loan-result-value amsteam-loan-total-interest">&ndash;</strong>
			</div>
			<div class="amsteam-loan-result-item">
				<span class="amsteam-loan-result-label"><?php esc_html_e( 'Total Payment', 'amsteam-car-moto-stock' ); ?></span>
				<strong class="amsteam-loan-result-value amsteam-loan-total-payment">&ndash;</strong>
			</div>
		</div>
	</form>
</div>
