<?php
/**
 * Single vehicle auto loan calculator.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/loan-calculator.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 1 !== absint( amsteam_get_option( 'enable_loan_calculator', 1 ) ) ) {
	return;
}

$amsteam_car_id        = get_the_ID();
$amsteam_prefix        = AMSTEAM_METABOX_PREFIX;
$amsteam_price_on_call = (int) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_price_on_call', true );
$amsteam_calc_price    = (float) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_price_calculated', true );

if ( 1 === $amsteam_price_on_call || $amsteam_calc_price <= 0 ) {
	return;
}

wp_enqueue_script( AMSTEAM_PLUGIN_PREFIX . 'loan-calculator-js' );

$amsteam_interest_rate = (float) amsteam_get_option( 'loan_default_interest', 7.5 );
$amsteam_term_months   = absint( amsteam_get_option( 'loan_default_term_months', 36 ) );
$amsteam_down_percent  = (float) amsteam_get_option( 'loan_default_down_payment_percent', 20 );

if ( $amsteam_term_months < 1 ) {
	$amsteam_term_months = 36;
}

$amsteam_down_amount = round( $amsteam_calc_price * ( $amsteam_down_percent / 100 ), 2 );

/* translators: %s: example numeric value */
$amsteam_ph_price = sprintf( esc_html__( 'ex. %s', 'amsteam-car-moto-stock' ), (string) $amsteam_calc_price );
/* translators: %s: example numeric value */
$amsteam_ph_down = sprintf( esc_html__( 'ex. %s', 'amsteam-car-moto-stock' ), (string) $amsteam_down_amount );
/* translators: %s: example numeric value */
$amsteam_ph_rate = sprintf( esc_html__( 'ex. %s', 'amsteam-car-moto-stock' ), (string) $amsteam_interest_rate );
/* translators: %s: example numeric value */
$amsteam_ph_term = sprintf( esc_html__( 'ex. %s', 'amsteam-car-moto-stock' ), (string) $amsteam_term_months );
?>
<section class="amsteam-single-section amsteam-single-loan-calc">
	<h2 class="amsteam-section-title"><?php esc_html_e( 'Auto Loan Calculator', 'amsteam-car-moto-stock' ); ?></h2>

	<form class="amsteam-loan-calc-form" novalidate="novalidate">
		<div class="amsteam-loan-calc-grid">
			<div class="amsteam-form-group">
				<label for="amsteam-loan-price"><?php esc_html_e( 'Vehicle Price', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="amsteam-loan-price" class="amsteam-input amsteam-loan-price" value="<?php echo esc_attr( (string) $amsteam_calc_price ); ?>" data-default="<?php echo esc_attr( (string) $amsteam_calc_price ); ?>" placeholder="<?php echo esc_attr( $amsteam_ph_price ); ?>" min="0" step="100" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-loan-down"><?php esc_html_e( 'Down Payment', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="amsteam-loan-down" class="amsteam-input amsteam-loan-down" value="" data-default="<?php echo esc_attr( (string) $amsteam_down_amount ); ?>" placeholder="<?php echo esc_attr( $amsteam_ph_down ); ?>" min="0" step="100" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-loan-rate"><?php esc_html_e( 'Interest Rate (%)', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="amsteam-loan-rate" class="amsteam-input amsteam-loan-rate" value="" data-default="<?php echo esc_attr( (string) $amsteam_interest_rate ); ?>" placeholder="<?php echo esc_attr( $amsteam_ph_rate ); ?>" min="0" max="100" step="0.1" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-loan-term"><?php esc_html_e( 'Loan Term (Months)', 'amsteam-car-moto-stock' ); ?></label>
				<input type="number" id="amsteam-loan-term" class="amsteam-input amsteam-loan-term" value="" data-default="<?php echo esc_attr( (string) $amsteam_term_months ); ?>" placeholder="<?php echo esc_attr( $amsteam_ph_term ); ?>" min="1" max="120" step="1" />
			</div>
		</div>

		<div class="amsteam-loan-calc-actions">
			<button type="submit" class="amsteam-btn amsteam-btn-primary">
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
</section>
