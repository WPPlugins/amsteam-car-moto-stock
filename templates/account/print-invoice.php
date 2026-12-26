<?php
/**
 * Standalone printable invoice template (?print_invoice=ID).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/print-invoice.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_invoice = isset( $args['invoice'] ) && $args['invoice'] instanceof WP_Post ? $args['invoice'] : null;
if ( ! $amsteam_invoice ) {
	exit;
}

$amsteam_inv_id  = (int) $amsteam_invoice->ID;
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
$amsteam_user       = get_userdata( (int) $amsteam_invoice->post_author );
$amsteam_logo_opt   = amsteam_get_option( 'print_invoice_logo', '' );
$amsteam_logo_url   = is_numeric( $amsteam_logo_opt ) ? (string) wp_get_attachment_image_url( absint( $amsteam_logo_opt ), 'medium' ) : (string) $amsteam_logo_opt;
$amsteam_comp_name  = (string) amsteam_get_option( 'company_name', get_bloginfo( 'name' ) );
$amsteam_comp_addr  = (string) amsteam_get_option( 'company_address', '' );
$amsteam_comp_phone = (string) amsteam_get_option( 'company_phone', '' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
		<title><?php echo esc_html( sprintf( /* translators: %d: invoice ID */ __( 'Invoice #%d', 'amsteam-car-moto-stock' ), $amsteam_inv_id ) ); ?></title>
	<?php wp_print_styles( AMSTEAM_PLUGIN_PREFIX . 'print-invoice-css' ); ?>
</head>
<body>
	<div class="amsteam-print-actions">
		<button type="button" class="amsteam-print-btn"><?php esc_html_e( 'Print Invoice', 'amsteam-car-moto-stock' ); ?></button>
	</div>

	<div class="amsteam-print-sheet">
		<div class="amsteam-print-top">
			<div class="amsteam-print-logo">
				<?php if ( '' !== $amsteam_logo_url ) : ?>
					<img src="<?php echo esc_url( $amsteam_logo_url ); ?>" alt="<?php echo esc_attr( $amsteam_comp_name ); ?>" />
				<?php else : ?>
					<strong><?php echo esc_html( $amsteam_comp_name ); ?></strong>
				<?php endif; ?>
			</div>
			<div class="amsteam-print-meta">
				<strong><?php echo esc_html( sprintf( /* translators: %d: invoice ID */ __( 'Invoice #%d', 'amsteam-car-moto-stock' ), $amsteam_inv_id ) ); ?></strong><br />
				<?php echo esc_html( get_the_date( '', $amsteam_invoice ) ); ?><br />
				<?php echo esc_html( $amsteam_is_paid ? __( 'Status: Paid', 'amsteam-car-moto-stock' ) : __( 'Status: Not Paid', 'amsteam-car-moto-stock' ) ); ?>
			</div>
		</div>

		<div class="amsteam-print-grid">
			<div>
				<strong><?php esc_html_e( 'From:', 'amsteam-car-moto-stock' ); ?></strong><br />
				<?php echo esc_html( $amsteam_comp_name ); ?><br />
				<?php if ( '' !== $amsteam_comp_addr ) : ?>
					<?php echo esc_html( $amsteam_comp_addr ); ?><br />
				<?php endif; ?>
				<?php if ( '' !== $amsteam_comp_phone ) : ?>
					<?php echo esc_html( $amsteam_comp_phone ); ?>
				<?php endif; ?>
			</div>
			<div>
				<strong><?php esc_html_e( 'Bill To:', 'amsteam-car-moto-stock' ); ?></strong><br />
				<?php if ( $amsteam_user instanceof WP_User ) : ?>
					<?php echo esc_html( $amsteam_user->display_name ); ?><br />
					<?php echo esc_html( $amsteam_user->user_email ); ?>
				<?php endif; ?>
			</div>
		</div>

		<table class="amsteam-print-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Description', 'amsteam-car-moto-stock' ); ?></th>
					<th><?php esc_html_e( 'Payment Method', 'amsteam-car-moto-stock' ); ?></th>
					<th><?php esc_html_e( 'Amount', 'amsteam-car-moto-stock' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><?php echo esc_html( '' !== $amsteam_pay_for ? $amsteam_pay_for : get_the_title( $amsteam_invoice ) ); ?></td>
					<td><?php echo esc_html( '' !== $amsteam_pay_method ? $amsteam_pay_method : '—' ); ?></td>
					<td><?php echo wp_kses_post( amsteam_format_price( $amsteam_raw_price ) ); ?></td>
				</tr>
			</tbody>
		</table>

		<div class="amsteam-print-total">
			<?php esc_html_e( 'Total:', 'amsteam-car-moto-stock' ); ?>
			<?php echo wp_kses_post( amsteam_format_price( $amsteam_raw_price ) ); ?>
		</div>
	</div>
	<?php wp_print_scripts( AMSTEAM_PLUGIN_PREFIX . 'print-js' ); ?>
</body>
</html>

