<?php
/**
 * My Invoices dashboard template ([amsteam_my_invoices]).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/my-invoices.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_invoices_query = isset( $args['invoices_query'] ) && $args['invoices_query'] instanceof WP_Query ? $args['invoices_query'] : null;
$amsteam_enable_print   = ! empty( $args['enable_print'] );
$amsteam_base_url       = isset( $args['my_invoices_url'] ) && '' !== (string) $args['my_invoices_url'] ? (string) $args['my_invoices_url'] : get_permalink();
$amsteam_total_count    = $amsteam_invoices_query instanceof WP_Query ? absint( $amsteam_invoices_query->found_posts ) : 0;
?>
<div class="amsteam-account-wrap">
	<?php amsteam_get_template( 'account/navigation.php', array( 'active' => 'my_invoices' ) ); ?>

	<div class="amsteam-account-content">
		<div class="amsteam-account-header-bar">
			<div>
				<h2 class="amsteam-account-page-title">
					<?php esc_html_e( 'My Invoices', 'amsteam-car-moto-stock' ); ?>
					(<?php echo esc_html( number_format_i18n( $amsteam_total_count ) ); ?>)
				</h2>
				<p class="amsteam-account-page-subtitle"><?php esc_html_e( 'View your billing history, payment statuses and printable receipts.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
		</div>

		<?php if ( $amsteam_invoices_query instanceof WP_Query && $amsteam_invoices_query->have_posts() ) : ?>
			<div class="amsteam-account-card amsteam-table-card">
				<div class="amsteam-table-responsive">
					<table class="amsteam-account-table amsteam-invoices-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Invoice', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Payment For', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Method', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Amount', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Status', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Date', 'amsteam-car-moto-stock' ); ?></th>
								<?php if ( $amsteam_enable_print ) : ?>
									<th class="amsteam-text-right"><?php esc_html_e( 'Actions', 'amsteam-car-moto-stock' ); ?></th>
								<?php endif; ?>
							</tr>
						</thead>
						<tbody>
							<?php
							while ( $amsteam_invoices_query->have_posts() ) :
								$amsteam_invoices_query->the_post();
								$amsteam_inv_id  = get_the_ID();
								$amsteam_pay_for = (string) get_post_meta( $amsteam_inv_id, 'amsteam_meta_invoice_payment_for', true );
								if ( '' === $amsteam_pay_for ) {
									$amsteam_pay_type = (string) get_post_meta( $amsteam_inv_id, 'amsteam_meta_invoice_payment_type', true );
									$amsteam_type_map = array(
										'package'          => __( 'Membership Package', 'amsteam-car-moto-stock' ),
										'listing'          => __( 'Single Listing', 'amsteam-car-moto-stock' ),
										'upgrade_featured' => __( 'Featured Upgrade', 'amsteam-car-moto-stock' ),
									);
									$amsteam_pay_for  = isset( $amsteam_type_map[ $amsteam_pay_type ] ) ? $amsteam_type_map[ $amsteam_pay_type ] : $amsteam_pay_type;
								}
								$amsteam_pay_method = (string) get_post_meta( $amsteam_inv_id, 'amsteam_meta_invoice_payment_method', true );
								$amsteam_raw_price  = (float) get_post_meta( $amsteam_inv_id, 'amsteam_meta_invoice_price', true );
								$amsteam_raw_status = (string) get_post_meta( $amsteam_inv_id, 'amsteam_meta_invoice_payment_status', true );
								$amsteam_is_paid    = '1' === $amsteam_raw_status || 'paid' === strtolower( $amsteam_raw_status );
								$amsteam_print_url  = add_query_arg( 'print_invoice', $amsteam_inv_id, $amsteam_base_url );
								?>
								<tr>
									<td><strong>#<?php echo esc_html( (string) $amsteam_inv_id ); ?></strong></td>
									<td><?php echo esc_html( '' !== $amsteam_pay_for ? $amsteam_pay_for : get_the_title() ); ?></td>
									<td><?php echo esc_html( '' !== $amsteam_pay_method ? $amsteam_pay_method : '—' ); ?></td>
									<td><strong><?php echo wp_kses_post( amsteam_format_price( $amsteam_raw_price ) ); ?></strong></td>
									<td>
										<?php if ( $amsteam_is_paid ) : ?>
											<span class="amsteam-status-badge is-publish"><?php esc_html_e( 'Paid', 'amsteam-car-moto-stock' ); ?></span>
										<?php else : ?>
											<span class="amsteam-status-badge is-pending"><?php esc_html_e( 'Not Paid', 'amsteam-car-moto-stock' ); ?></span>
										<?php endif; ?>
									</td>
									<td><?php echo esc_html( get_the_date() ); ?></td>
									<?php if ( $amsteam_enable_print ) : ?>
										<td class="amsteam-text-right amsteam-table-actions">
											<a href="<?php echo esc_url( $amsteam_print_url ); ?>" target="_blank" rel="noopener noreferrer" class="amsteam-btn amsteam-btn-sm amsteam-btn-outline">
												<?php esc_html_e( 'Print Invoice', 'amsteam-car-moto-stock' ); ?>
											</a>
										</td>
									<?php endif; ?>
								</tr>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						</tbody>
					</table>
				</div>
			</div>

			<?php
			amsteam_get_template(
				'global/pagination.php',
				array( 'max_num_pages' => $amsteam_invoices_query->max_num_pages )
			);
			?>
		<?php else : ?>
			<div class="amsteam-account-card amsteam-empty-state">
				<p><?php esc_html_e( 'You do not have any invoices yet.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>
