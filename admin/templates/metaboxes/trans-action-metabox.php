<?php
/**
 * Metabox template for Transaction (trans_action) post type (Read-Only).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/templates/metaboxes
 *
 * @var WP_Post $post Current trans_action post object.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_prefix = AMSTEAM_METABOX_PREFIX;

$amsteam_user_id         = absint( get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_user_id', true ) );
$amsteam_item_id         = absint( get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_item_id', true ) );
$amsteam_invoice_id      = absint( get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_invoice_id', true ) );
$amsteam_user_package_id = absint( get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_user_package_id', true ) );
$amsteam_payment_type    = (string) get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_payment_type', true );
$amsteam_payment_method  = (string) get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_payment_method', true );
$amsteam_trans_id        = (string) get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_trans_id', true );
$amsteam_price           = (string) get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_price', true );
$amsteam_status          = (string) get_post_meta( $post->ID, $amsteam_prefix . 'trans_action_status', true );

$amsteam_user      = $amsteam_user_id > 0 ? get_userdata( $amsteam_user_id ) : false;
$amsteam_user_link = $amsteam_user_id > 0 ? get_edit_user_link( $amsteam_user_id ) : '';

$amsteam_item_post = $amsteam_item_id > 0 ? get_post( $amsteam_item_id ) : null;
$amsteam_item_link = $amsteam_item_post instanceof WP_Post ? get_edit_post_link( $amsteam_item_id ) : '';

$amsteam_inv_post = $amsteam_invoice_id > 0 ? get_post( $amsteam_invoice_id ) : null;
$amsteam_inv_link = $amsteam_inv_post instanceof WP_Post ? get_edit_post_link( $amsteam_invoice_id ) : '';

$amsteam_upkg_post = $amsteam_user_package_id > 0 ? get_post( $amsteam_user_package_id ) : null;
$amsteam_upkg_link = $amsteam_upkg_post instanceof WP_Post ? get_edit_post_link( $amsteam_user_package_id ) : '';

$amsteam_type_labels = array(
	'package'          => esc_html__( 'Membership Package', 'amsteam-car-moto-stock' ),
	'listing'          => esc_html__( 'Single Vehicle Listing', 'amsteam-car-moto-stock' ),
	'upgrade_featured' => esc_html__( 'Upgrade to Featured', 'amsteam-car-moto-stock' ),
);
$amsteam_type_text   = isset( $amsteam_type_labels[ $amsteam_payment_type ] )
	? $amsteam_type_labels[ $amsteam_payment_type ]
	: $amsteam_payment_type;

$amsteam_method_labels = array(
	'paypal'        => esc_html__( 'PayPal', 'amsteam-car-moto-stock' ),
	'stripe'        => esc_html__( 'Stripe', 'amsteam-car-moto-stock' ),
	'wire_transfer' => esc_html__( 'Wire Transfer / Bank', 'amsteam-car-moto-stock' ),
	'woocommerce'   => esc_html__( 'WooCommerce', 'amsteam-car-moto-stock' ),
	'manual_admin'  => esc_html__( 'Manual Admin Assignment', 'amsteam-car-moto-stock' ),
	'free'          => esc_html__( 'Free', 'amsteam-car-moto-stock' ),
);
$amsteam_method_text   = isset( $amsteam_method_labels[ $amsteam_payment_method ] )
	? $amsteam_method_labels[ $amsteam_payment_method ]
	: $amsteam_payment_method;

$amsteam_status_labels = array(
	'completed' => esc_html__( 'Completed', 'amsteam-car-moto-stock' ),
	'pending'   => esc_html__( 'Pending', 'amsteam-car-moto-stock' ),
	'failed'    => esc_html__( 'Failed', 'amsteam-car-moto-stock' ),
);
$amsteam_status_text   = isset( $amsteam_status_labels[ $amsteam_status ] )
	? $amsteam_status_labels[ $amsteam_status ]
	: $amsteam_status;

$amsteam_currency_sign = (string) amsteam_get_option( 'currency_sign', '$' );
$amsteam_currency_pos  = (string) amsteam_get_option( 'currency_position', 'before' );
$amsteam_thousand_sep  = (string) amsteam_get_option( 'thousand_separator', ',' );
$amsteam_decimal_sep   = (string) amsteam_get_option( 'decimal_separator', '.' );
$amsteam_decimals      = absint( amsteam_get_option( 'number_of_decimals', 0 ) );

$amsteam_formatted_price = number_format( (float) $amsteam_price, $amsteam_decimals, $amsteam_decimal_sep, $amsteam_thousand_sep );
$amsteam_display_price   = 'after' === $amsteam_currency_pos
	? $amsteam_formatted_price . ' ' . $amsteam_currency_sign
	: $amsteam_currency_sign . $amsteam_formatted_price;
?>
<div class="amsteam-trans-action-metabox-wrap">
	<!-- Section 1: User & Target Item -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field">
			<label><?php esc_html_e( 'User', 'amsteam-car-moto-stock' ); ?></label>
			<div>
				<?php if ( $amsteam_user instanceof WP_User ) : ?>
					<strong><?php echo esc_html( $amsteam_user->display_name ); ?></strong>
					(<?php echo esc_html( $amsteam_user->user_email ); ?>)
					<?php if ( '' !== $amsteam_user_link ) : ?>
						<br /><a href="<?php echo esc_url( $amsteam_user_link ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View User Profile', 'amsteam-car-moto-stock' ); ?></a>
					<?php endif; ?>
				<?php else : ?>
					&ndash;
				<?php endif; ?>
			</div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Action / Payment Type', 'amsteam-car-moto-stock' ); ?></label>
			<div><?php echo esc_html( '' !== $amsteam_type_text ? $amsteam_type_text : '–' ); ?></div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Target Package / Vehicle', 'amsteam-car-moto-stock' ); ?></label>
			<div>
				<?php if ( $amsteam_item_post instanceof WP_Post ) : ?>
					<?php if ( $amsteam_item_link ) : ?>
						<a href="<?php echo esc_url( $amsteam_item_link ); ?>"><?php echo esc_html( sprintf( '#%1$d — %2$s', $amsteam_item_id, $amsteam_item_post->post_title ) ); ?></a>
					<?php else : ?>
						<?php echo esc_html( sprintf( '#%1$d — %2$s', $amsteam_item_id, $amsteam_item_post->post_title ) ); ?>
					<?php endif; ?>
				<?php else : ?>
					&ndash;
				<?php endif; ?>
			</div>
		</div>
	</div>

	<hr class="amsteam-divider" />

	<!-- Section 2: Linked Records -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field">
			<label><?php esc_html_e( 'Linked Invoice', 'amsteam-car-moto-stock' ); ?></label>
			<div>
				<?php if ( $amsteam_inv_post instanceof WP_Post ) : ?>
					<?php if ( $amsteam_inv_link ) : ?>
						<a href="<?php echo esc_url( $amsteam_inv_link ); ?>"><?php echo esc_html( sprintf( '#%1$d — %2$s', $amsteam_invoice_id, $amsteam_inv_post->post_title ) ); ?></a>
					<?php else : ?>
						<?php echo esc_html( sprintf( '#%1$d — %2$s', $amsteam_invoice_id, $amsteam_inv_post->post_title ) ); ?>
					<?php endif; ?>
				<?php else : ?>
					&ndash;
				<?php endif; ?>
			</div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Linked User Package', 'amsteam-car-moto-stock' ); ?></label>
			<div>
				<?php if ( $amsteam_upkg_post instanceof WP_Post ) : ?>
					<?php if ( $amsteam_upkg_link ) : ?>
						<a href="<?php echo esc_url( $amsteam_upkg_link ); ?>"><?php echo esc_html( sprintf( '#%1$d — %2$s', $amsteam_user_package_id, $amsteam_upkg_post->post_title ) ); ?></a>
					<?php else : ?>
						<?php echo esc_html( sprintf( '#%1$d — %2$s', $amsteam_user_package_id, $amsteam_upkg_post->post_title ) ); ?>
					<?php endif; ?>
				<?php else : ?>
					&ndash;
				<?php endif; ?>
			</div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Logged Date', 'amsteam-car-moto-stock' ); ?></label>
			<div><?php echo esc_html( get_the_date( 'Y-m-d H:i:s', $post->ID ) ); ?></div>
		</div>
	</div>

	<hr class="amsteam-divider" />

	<!-- Section 3: Payment Summary -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field">
			<label><?php esc_html_e( 'Amount', 'amsteam-car-moto-stock' ); ?></label>
			<div><strong><?php echo esc_html( $amsteam_display_price ); ?></strong></div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Payment Method', 'amsteam-car-moto-stock' ); ?></label>
			<div><?php echo esc_html( '' !== $amsteam_method_text ? $amsteam_method_text : '–' ); ?></div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Status & Gateway ID', 'amsteam-car-moto-stock' ); ?></label>
			<div>
				<strong><?php echo esc_html( '' !== $amsteam_status_text ? $amsteam_status_text : '–' ); ?></strong>
				<?php if ( '' !== $amsteam_trans_id ) : ?>
					<br /><code><?php echo esc_html( $amsteam_trans_id ); ?></code>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
