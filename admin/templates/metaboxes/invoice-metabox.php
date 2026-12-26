<?php
/**
 * Metabox template for Invoice post type.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/templates/metaboxes
 *
 * @var WP_Post $post Current invoice post object.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_prefix = AMSTEAM_METABOX_PREFIX;

$amsteam_user_id        = absint( get_post_meta( $post->ID, $amsteam_prefix . 'invoice_user_id', true ) );
$amsteam_item_id        = absint( get_post_meta( $post->ID, $amsteam_prefix . 'invoice_item_id', true ) );
$amsteam_payment_type   = (string) get_post_meta( $post->ID, $amsteam_prefix . 'invoice_payment_type', true );
$amsteam_price          = (string) get_post_meta( $post->ID, $amsteam_prefix . 'invoice_price', true );
$amsteam_payment_method = (string) get_post_meta( $post->ID, $amsteam_prefix . 'invoice_payment_method', true );
$amsteam_trans_id       = (string) get_post_meta( $post->ID, $amsteam_prefix . 'invoice_trans_id', true );
$amsteam_payment_date   = (string) get_post_meta( $post->ID, $amsteam_prefix . 'invoice_payment_date', true );
$amsteam_payment_status = (int) get_post_meta( $post->ID, $amsteam_prefix . 'invoice_payment_status', true );

$amsteam_buyer      = $amsteam_user_id > 0 ? get_userdata( $amsteam_user_id ) : false;
$amsteam_buyer_link = $amsteam_user_id > 0 ? get_edit_user_link( $amsteam_user_id ) : '';

$amsteam_item_post = $amsteam_item_id > 0 ? get_post( $amsteam_item_id ) : null;
$amsteam_item_link = $amsteam_item_post instanceof WP_Post ? get_edit_post_link( $amsteam_item_id ) : '';

$amsteam_type_labels = array(
	'package'          => esc_html__( 'Membership Package', 'amsteam-car-moto-stock' ),
	'listing'          => esc_html__( 'Single Vehicle Listing', 'amsteam-car-moto-stock' ),
	'upgrade_featured' => esc_html__( 'Upgrade to Featured', 'amsteam-car-moto-stock' ),
);
$amsteam_type_text   = isset( $amsteam_type_labels[ $amsteam_payment_type ] )
	? $amsteam_type_labels[ $amsteam_payment_type ]
	: ( '' !== $amsteam_payment_type ? $amsteam_payment_type : '&ndash;' );

$amsteam_method_labels = array(
	'paypal'        => esc_html__( 'PayPal', 'amsteam-car-moto-stock' ),
	'stripe'        => esc_html__( 'Stripe', 'amsteam-car-moto-stock' ),
	'wire_transfer' => esc_html__( 'Wire Transfer / Bank', 'amsteam-car-moto-stock' ),
	'woocommerce'   => esc_html__( 'WooCommerce', 'amsteam-car-moto-stock' ),
	'free'          => esc_html__( 'Free', 'amsteam-car-moto-stock' ),
);
$amsteam_method_text   = isset( $amsteam_method_labels[ $amsteam_payment_method ] )
	? $amsteam_method_labels[ $amsteam_payment_method ]
	: ( '' !== $amsteam_payment_method ? $amsteam_payment_method : '&ndash;' );

$amsteam_currency_sign = (string) amsteam_get_option( 'currency_sign', '$' );
$amsteam_currency_pos  = (string) amsteam_get_option( 'currency_position', 'before' );
$amsteam_thousand_sep  = (string) amsteam_get_option( 'thousand_separator', ',' );
$amsteam_decimal_sep   = (string) amsteam_get_option( 'decimal_separator', '.' );
$amsteam_decimals      = absint( amsteam_get_option( 'number_of_decimals', 0 ) );

$amsteam_formatted_price = number_format( (float) $amsteam_price, $amsteam_decimals, $amsteam_decimal_sep, $amsteam_thousand_sep );
$amsteam_display_price   = 'after' === $amsteam_currency_pos
	? $amsteam_formatted_price . ' ' . $amsteam_currency_sign
	: $amsteam_currency_sign . $amsteam_formatted_price;

wp_nonce_field( 'amsteam_invoice_meta', 'amsteam_invoice_meta_nonce' );
?>
<div class="amsteam-invoice-metabox-wrap">
	<!-- Section 1: Buyer & Purchased Item -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field">
			<label><?php esc_html_e( 'Buyer', 'amsteam-car-moto-stock' ); ?></label>
			<div>
				<?php if ( $amsteam_buyer instanceof WP_User ) : ?>
					<strong><?php echo esc_html( $amsteam_buyer->display_name ); ?></strong>
					(<?php echo esc_html( $amsteam_buyer->user_email ); ?>)
					<?php if ( '' !== $amsteam_buyer_link ) : ?>
						<br /><a href="<?php echo esc_url( $amsteam_buyer_link ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View User Profile', 'amsteam-car-moto-stock' ); ?></a>
					<?php endif; ?>
				<?php else : ?>
					&ndash;
				<?php endif; ?>
			</div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Payment Type', 'amsteam-car-moto-stock' ); ?></label>
			<div><?php echo esc_html( wp_strip_all_tags( $amsteam_type_text ) ); ?></div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Package / Vehicle Item', 'amsteam-car-moto-stock' ); ?></label>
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

	<!-- Section 2: Financial & Gateway Details -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field">
			<label><?php esc_html_e( 'Total Amount', 'amsteam-car-moto-stock' ); ?></label>
			<div><strong><?php echo esc_html( $amsteam_display_price ); ?></strong></div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Payment Method', 'amsteam-car-moto-stock' ); ?></label>
			<div><?php echo esc_html( wp_strip_all_tags( $amsteam_method_text ) ); ?></div>
		</div>

		<div class="amsteam-field">
			<label for="amsteam_invoice_trans_id"><?php esc_html_e( 'Gateway Transaction ID', 'amsteam-car-moto-stock' ); ?></label>
			<input type="text" id="amsteam_invoice_trans_id" name="<?php echo esc_attr( $amsteam_prefix . 'invoice_trans_id' ); ?>" value="<?php echo esc_attr( $amsteam_trans_id ); ?>" />
		</div>
	</div>

	<hr class="amsteam-divider" />

	<!-- Section 3: Payment Status & Activation -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field">
			<label><?php esc_html_e( 'Payment Status', 'amsteam-car-moto-stock' ); ?></label>
			<div class="amsteam-button-set">
				<label>
					<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'invoice_payment_status' ); ?>" value="1" <?php checked( $amsteam_payment_status, 1 ); ?> />
					<span><?php esc_html_e( 'Paid', 'amsteam-car-moto-stock' ); ?></span>
				</label>
				<label>
					<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'invoice_payment_status' ); ?>" value="0" <?php checked( $amsteam_payment_status, 0 ); ?> />
					<span><?php esc_html_e( 'Not Paid', 'amsteam-car-moto-stock' ); ?></span>
				</label>
			</div>
		</div>

		<div class="amsteam-field amsteam-span-2">
			<label><?php esc_html_e( 'Payment Date', 'amsteam-car-moto-stock' ); ?></label>
			<div>
				<?php echo '' !== $amsteam_payment_date ? esc_html( $amsteam_payment_date ) : esc_html( get_the_date( 'Y-m-d H:i:s', $post->ID ) ); ?>
				<p class="description">
					<?php esc_html_e( 'Setting status to Paid will automatically activate the purchased package or publish the vehicle listing.', 'amsteam-car-moto-stock' ); ?>
				</p>
			</div>
		</div>
	</div>
</div>
