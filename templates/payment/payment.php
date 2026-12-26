<?php
/**
 * Payment Checkout template ([amsteam_payment]).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/payment
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_item          = isset( $args['item'] ) && is_array( $args['item'] ) ? $args['item'] : null;
$amsteam_gateways      = isset( $args['gateways'] ) && is_array( $args['gateways'] ) ? $args['gateways'] : array();
$amsteam_terms_page_id = isset( $args['terms_page_id'] ) ? absint( $args['terms_page_id'] ) : 0;
$amsteam_packages_url  = amsteam_get_permalink( 'packages' );
$amsteam_my_cars_url   = amsteam_get_permalink( 'my_cars' );
?>
<div class="amsteam-payment-wrap">
	<?php if ( null === $amsteam_item ) : ?>
		<div class="amsteam-account-card amsteam-empty-state">
			<p><?php esc_html_e( 'No valid package or vehicle was selected for checkout.', 'amsteam-car-moto-stock' ); ?></p>
			<?php if ( '' !== $amsteam_packages_url ) : ?>
				<p><a href="<?php echo esc_url( $amsteam_packages_url ); ?>" class="amsteam-btn amsteam-btn-primary"><?php esc_html_e( 'Browse Packages', 'amsteam-car-moto-stock' ); ?></a></p>
			<?php elseif ( '' !== $amsteam_my_cars_url ) : ?>
				<p><a href="<?php echo esc_url( $amsteam_my_cars_url ); ?>" class="amsteam-btn amsteam-btn-primary"><?php esc_html_e( 'Go to My Vehicles', 'amsteam-car-moto-stock' ); ?></a></p>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<?php
		$amsteam_is_free      = ! empty( $amsteam_item['is_free'] );
		$amsteam_payment_type = (string) $amsteam_item['payment_type'];
		$amsteam_item_id      = absint( $amsteam_item['item_id'] );
		$amsteam_first_key    = (string) array_key_first( $amsteam_gateways );
		?>
		<form id="amsteam-checkout-form" class="amsteam-checkout-grid" method="post" novalidate="novalidate">
			<?php wp_nonce_field( 'amsteam_process_payment', 'amsteam_payment_nonce' ); ?>
			<input type="hidden" name="package_id" value="<?php echo esc_attr( 'package' === $amsteam_payment_type ? (string) $amsteam_item_id : '0' ); ?>" />
			<input type="hidden" name="car_id" value="<?php echo esc_attr( 'package' !== $amsteam_payment_type ? (string) $amsteam_item_id : '0' ); ?>" />
			<input type="hidden" name="upgrade" value="<?php echo esc_attr( 'upgrade_featured' === $amsteam_payment_type ? '1' : '0' ); ?>" />

			<div class="amsteam-account-card">
				<h3><?php esc_html_e( 'Payment Method', 'amsteam-car-moto-stock' ); ?></h3>

				<?php if ( empty( $amsteam_gateways ) ) : ?>
					<div class="amsteam-account-notice is-warning">
						<p><?php esc_html_e( 'No payment gateways are currently enabled. Please contact the site administrator.', 'amsteam-car-moto-stock' ); ?></p>
					</div>
				<?php else : ?>
					<div class="amsteam-gateways-list">
						<?php foreach ( $amsteam_gateways as $amsteam_gw_key => $amsteam_gw ) : ?>
							<?php $amsteam_checked = (string) $amsteam_gw_key === $amsteam_first_key; ?>
							<label class="amsteam-gateway-option<?php echo $amsteam_checked ? ' is-selected' : ''; ?>">
								<div class="amsteam-gateway-option-head">
									<input type="radio"
										name="payment_method"
										value="<?php echo esc_attr( (string) $amsteam_gw_key ); ?>"
										<?php checked( $amsteam_checked ); ?> />
									<span class="amsteam-gateway-title"><?php echo esc_html( (string) $amsteam_gw['label'] ); ?></span>
								</div>
								<?php if ( '' !== trim( (string) $amsteam_gw['description'] ) ) : ?>
									<div class="amsteam-gateway-desc"<?php echo $amsteam_checked ? '' : ' hidden'; ?>>
										<?php echo wp_kses_post( wpautop( (string) $amsteam_gw['description'] ) ); ?>
									</div>
								<?php endif; ?>
							</label>
						<?php endforeach; ?>
					</div>

					<?php if ( $amsteam_terms_page_id > 0 ) : ?>
						<?php $amsteam_terms_url = (string) get_permalink( $amsteam_terms_page_id ); ?>
						<div class="amsteam-checkout-terms">
							<label class="amsteam-checkbox-inline">
								<input type="checkbox" name="agree_terms" id="amsteam-checkout-agree-terms" value="1" required="required" />
								<span>
									<?php
									printf(
										/* translators: %s: terms and conditions link */
										esc_html__( 'I have read and agree to the %s.', 'amsteam-car-moto-stock' ),
										'<a href="' . esc_url( $amsteam_terms_url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( get_the_title( $amsteam_terms_page_id ) ) . '</a>'
									);
									?>
								</span>
							</label>
						</div>
					<?php endif; ?>

					<div class="amsteam-form-feedback" aria-live="polite"></div>

					<button type="submit" class="amsteam-btn amsteam-btn-primary amsteam-btn-block amsteam-checkout-submit">
						<?php
						if ( $amsteam_is_free ) {
							esc_html_e( 'Activate Now', 'amsteam-car-moto-stock' );
						} else {
							esc_html_e( 'Proceed to Payment', 'amsteam-car-moto-stock' );
						}
						?>
					</button>
				<?php endif; ?>
			</div>

			<aside class="amsteam-account-card amsteam-order-summary">
				<h3><?php esc_html_e( 'Order Summary', 'amsteam-car-moto-stock' ); ?></h3>
				<ul class="amsteam-order-summary-list">
					<li>
						<span><?php esc_html_e( 'Type', 'amsteam-car-moto-stock' ); ?></span>
						<strong><?php echo esc_html( (string) $amsteam_item['type_label'] ); ?></strong>
					</li>
					<li>
						<span><?php esc_html_e( 'Item', 'amsteam-car-moto-stock' ); ?></span>
						<strong><?php echo esc_html( (string) $amsteam_item['title'] ); ?></strong>
					</li>
					<li class="amsteam-order-total-row">
						<span><?php esc_html_e( 'Total', 'amsteam-car-moto-stock' ); ?></span>
						<strong class="amsteam-order-total"><?php echo esc_html( (string) $amsteam_item['formatted_price'] ); ?></strong>
					</li>
				</ul>
			</aside>
		</form>
	<?php endif; ?>
</div>
