<?php
/**
 * Payment Completed / Order Confirmation template ([amsteam_payment_completed]).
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

$amsteam_invoice       = isset( $args['invoice'] ) && $args['invoice'] instanceof WP_Post ? $args['invoice'] : null;
$amsteam_status_arg    = isset( $args['status_arg'] ) ? sanitize_key( (string) $args['status_arg'] ) : '';
$amsteam_dashboard_url = amsteam_get_permalink( 'dashboard' );
$amsteam_invoices_url  = amsteam_get_permalink( 'my_invoices' );
$amsteam_submit_url    = amsteam_get_permalink( 'submit_car' );
$amsteam_my_cars_url   = amsteam_get_permalink( 'my_cars' );
?>
<div class="amsteam-payment-completed-wrap">
	<?php if ( null === $amsteam_invoice ) : ?>
		<div class="amsteam-account-card amsteam-empty-state">
			<p><?php esc_html_e( 'Payment details could not be found.', 'amsteam-car-moto-stock' ); ?></p>
			<?php if ( '' !== $amsteam_dashboard_url ) : ?>
				<p><a href="<?php echo esc_url( $amsteam_dashboard_url ); ?>" class="amsteam-btn amsteam-btn-primary"><?php esc_html_e( 'Go to Dashboard', 'amsteam-car-moto-stock' ); ?></a></p>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<?php
		$amsteam_prefix       = AMSTEAM_METABOX_PREFIX;
		$amsteam_invoice_id   = (int) $amsteam_invoice->ID;
		$amsteam_is_paid      = 1 === (int) get_post_meta( $amsteam_invoice_id, $amsteam_prefix . 'invoice_payment_status', true );
		$amsteam_pay_type     = (string) get_post_meta( $amsteam_invoice_id, $amsteam_prefix . 'invoice_payment_type', true );
		$amsteam_item_id      = absint( get_post_meta( $amsteam_invoice_id, $amsteam_prefix . 'invoice_item_id', true ) );
		$amsteam_price        = (float) get_post_meta( $amsteam_invoice_id, $amsteam_prefix . 'invoice_price', true );
		$amsteam_method       = (string) get_post_meta( $amsteam_invoice_id, $amsteam_prefix . 'invoice_payment_method', true );
		$amsteam_trans_id     = (string) get_post_meta( $amsteam_invoice_id, $amsteam_prefix . 'invoice_trans_id', true );
		$amsteam_is_cancelled = ! $amsteam_is_paid && 'cancelled' === $amsteam_status_arg;

		$amsteam_method_labels = array(
			'paypal'        => esc_html__( 'PayPal', 'amsteam-car-moto-stock' ),
			'stripe'        => esc_html__( 'Stripe', 'amsteam-car-moto-stock' ),
			'wire_transfer' => esc_html__( 'Bank / Wire Transfer', 'amsteam-car-moto-stock' ),
			'free'          => esc_html__( 'Free Activation', 'amsteam-car-moto-stock' ),
		);
		$amsteam_method_text   = isset( $amsteam_method_labels[ $amsteam_method ] )
			? $amsteam_method_labels[ $amsteam_method ]
			: $amsteam_method;
		?>
		<div class="amsteam-account-card amsteam-payment-result-card">
			<div class="amsteam-payment-result-head">
				<?php if ( $amsteam_is_paid ) : ?>
					<span class="amsteam-status-badge is-publish"><?php esc_html_e( 'Paid', 'amsteam-car-moto-stock' ); ?></span>
					<h2><?php esc_html_e( 'Payment Completed!', 'amsteam-car-moto-stock' ); ?></h2>
					<p class="amsteam-account-page-subtitle">
						<?php esc_html_e( 'Thank you! Your payment has been confirmed and your service is now active.', 'amsteam-car-moto-stock' ); ?>
					</p>
				<?php elseif ( $amsteam_is_cancelled ) : ?>
					<span class="amsteam-status-badge is-expired"><?php esc_html_e( 'Cancelled', 'amsteam-car-moto-stock' ); ?></span>
					<h2><?php esc_html_e( 'Payment Was Not Completed', 'amsteam-car-moto-stock' ); ?></h2>
					<p class="amsteam-account-page-subtitle">
						<?php esc_html_e( 'Your payment was cancelled or declined. No funds were captured.', 'amsteam-car-moto-stock' ); ?>
					</p>
				<?php else : ?>
					<span class="amsteam-status-badge is-pending"><?php esc_html_e( 'Pending Payment', 'amsteam-car-moto-stock' ); ?></span>
					<h2><?php esc_html_e( 'Order Received — Awaiting Payment', 'amsteam-car-moto-stock' ); ?></h2>
					<p class="amsteam-account-page-subtitle">
						<?php esc_html_e( 'Please complete the bank transfer using the details below and include your invoice number in the payment reference.', 'amsteam-car-moto-stock' ); ?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( ! $amsteam_is_paid && ! $amsteam_is_cancelled && 'wire_transfer' === $amsteam_method ) : ?>
				<?php $amsteam_wire_info = (string) amsteam_get_option( 'wire_transfer_instructions', '' ); ?>
				<?php if ( '' !== trim( $amsteam_wire_info ) ) : ?>
					<div class="amsteam-wire-instructions-box">
						<h4><?php esc_html_e( 'Bank Transfer Instructions', 'amsteam-car-moto-stock' ); ?></h4>
						<?php echo wp_kses_post( wpautop( $amsteam_wire_info ) ); ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>

			<ul class="amsteam-order-summary-list">
				<li>
					<span><?php esc_html_e( 'Invoice Number', 'amsteam-car-moto-stock' ); ?></span>
					<strong><?php echo esc_html( '#' . $amsteam_invoice_id ); ?></strong>
				</li>
				<?php if ( $amsteam_item_id > 0 && get_post( $amsteam_item_id ) ) : ?>
					<li>
						<span><?php esc_html_e( 'Item', 'amsteam-car-moto-stock' ); ?></span>
						<strong><?php echo esc_html( get_the_title( $amsteam_item_id ) ); ?></strong>
					</li>
				<?php endif; ?>
				<li>
					<span><?php esc_html_e( 'Payment Method', 'amsteam-car-moto-stock' ); ?></span>
					<strong><?php echo esc_html( $amsteam_method_text ); ?></strong>
				</li>
				<?php if ( '' !== $amsteam_trans_id ) : ?>
					<li>
						<span><?php esc_html_e( 'Transaction ID', 'amsteam-car-moto-stock' ); ?></span>
						<code><?php echo esc_html( $amsteam_trans_id ); ?></code>
					</li>
				<?php endif; ?>
				<li class="amsteam-order-total-row">
					<span><?php esc_html_e( 'Total Amount', 'amsteam-car-moto-stock' ); ?></span>
					<strong class="amsteam-order-total">
						<?php echo $amsteam_price <= 0 ? esc_html__( 'Free', 'amsteam-car-moto-stock' ) : esc_html( amsteam_format_price( $amsteam_price ) ); ?>
					</strong>
				</li>
			</ul>

			<div class="amsteam-payment-result-actions">
				<?php if ( $amsteam_is_paid && 'package' === $amsteam_pay_type && '' !== $amsteam_submit_url ) : ?>
					<a href="<?php echo esc_url( $amsteam_submit_url ); ?>" class="amsteam-btn amsteam-btn-primary">
						<?php esc_html_e( 'Submit a Vehicle', 'amsteam-car-moto-stock' ); ?>
					</a>
				<?php elseif ( $amsteam_is_paid && '' !== $amsteam_my_cars_url ) : ?>
					<a href="<?php echo esc_url( $amsteam_my_cars_url ); ?>" class="amsteam-btn amsteam-btn-primary">
						<?php esc_html_e( 'Go to My Vehicles', 'amsteam-car-moto-stock' ); ?>
					</a>
				<?php endif; ?>

				<?php if ( '' !== $amsteam_invoices_url ) : ?>
					<a href="<?php echo esc_url( $amsteam_invoices_url ); ?>" class="amsteam-btn amsteam-btn-outline">
						<?php esc_html_e( 'My Invoices', 'amsteam-car-moto-stock' ); ?>
					</a>
				<?php endif; ?>

				<?php if ( '' !== $amsteam_dashboard_url ) : ?>
					<a href="<?php echo esc_url( $amsteam_dashboard_url ); ?>" class="amsteam-btn amsteam-btn-outline">
						<?php esc_html_e( 'Dashboard', 'amsteam-car-moto-stock' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</div>
