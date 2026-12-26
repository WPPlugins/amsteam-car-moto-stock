<?php
/**
 * Single vehicle seller / manager contact box and inquiry form.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/seller-box.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id = get_the_ID();
$amsteam_seller = amsteam_get_car_seller_info( $amsteam_car_id );

if ( empty( $amsteam_seller ) || ( isset( $amsteam_seller['mode'] ) && 'no_info' === $amsteam_seller['mode'] ) ) {
	return;
}

$amsteam_hide_contacts = 1 === absint( amsteam_get_option( 'hide_contact_from_guests', 0 ) ) && ! is_user_logged_in();
$amsteam_login_url     = amsteam_get_permalink( 'login' );
if ( '' === $amsteam_login_url ) {
	$amsteam_login_url = wp_login_url( get_permalink( $amsteam_car_id ) );
}

$amsteam_show_form    = 1 === absint( amsteam_get_option( 'enable_manager_contact_form', 1 ) );
$amsteam_whatsapp_url = isset( $amsteam_seller['whatsapp'] ) ? amsteam_get_whatsapp_url( $amsteam_seller['whatsapp'] ) : '';
$amsteam_telegram_url = isset( $amsteam_seller['telegram'] ) ? amsteam_get_telegram_url( $amsteam_seller['telegram'] ) : '';
?>
<div class="amsteam-seller-box">
	<div class="amsteam-seller-header">
		<?php if ( ! empty( $amsteam_seller['avatar'] ) ) : ?>
			<div class="amsteam-seller-avatar">
				<?php if ( ! empty( $amsteam_seller['url'] ) ) : ?>
					<a href="<?php echo esc_url( $amsteam_seller['url'] ); ?>">
						<img src="<?php echo esc_url( $amsteam_seller['avatar'] ); ?>" alt="<?php echo esc_attr( $amsteam_seller['name'] ); ?>" loading="lazy" />
					</a>
				<?php else : ?>
					<img src="<?php echo esc_url( $amsteam_seller['avatar'] ); ?>" alt="<?php echo esc_attr( $amsteam_seller['name'] ); ?>" loading="lazy" />
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="amsteam-seller-meta">
			<?php if ( ! empty( $amsteam_seller['name'] ) ) : ?>
				<h3 class="amsteam-seller-name">
					<?php if ( ! empty( $amsteam_seller['url'] ) ) : ?>
						<a href="<?php echo esc_url( $amsteam_seller['url'] ); ?>"><?php echo esc_html( $amsteam_seller['name'] ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $amsteam_seller['name'] ); ?>
					<?php endif; ?>
				</h3>
			<?php endif; ?>

			<?php if ( ! empty( $amsteam_seller['position'] ) && ! amsteam_is_field_hidden( 'user_field_position' ) ) : ?>
				<p class="amsteam-seller-position"><?php echo esc_html( $amsteam_seller['position'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $amsteam_seller['dealer_name'] ) && ! empty( $amsteam_seller['dealer_url'] ) ) : ?>
				<p class="amsteam-seller-dealer">
					<a href="<?php echo esc_url( $amsteam_seller['dealer_url'] ); ?>">
						<?php echo esc_html( $amsteam_seller['dealer_name'] ); ?>
					</a>
				</p>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $amsteam_hide_contacts ) : ?>
		<div class="amsteam-seller-login-notice">
			<p><?php esc_html_e( 'Seller contact details are visible to registered users only.', 'amsteam-car-moto-stock' ); ?></p>
			<a href="<?php echo esc_url( $amsteam_login_url ); ?>" class="amsteam-btn amsteam-btn-outline amsteam-btn-block">
				<?php esc_html_e( 'Sign In to View Contacts', 'amsteam-car-moto-stock' ); ?>
			</a>
		</div>
	<?php else : ?>
		<div class="amsteam-seller-contacts">
			<?php if ( ! empty( $amsteam_seller['phone'] ) ) : ?>
				<?php $amsteam_tel_href = preg_replace( '/[^0-9+]/', '', (string) $amsteam_seller['phone'] ); ?>
				<a href="tel:<?php echo esc_attr( $amsteam_tel_href ); ?>" class="amsteam-btn amsteam-btn-primary amsteam-btn-block">
					<?php echo esc_html( $amsteam_seller['phone'] ); ?>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $amsteam_whatsapp_url || '' !== $amsteam_telegram_url ) : ?>
				<div class="amsteam-seller-messengers">
					<?php if ( '' !== $amsteam_whatsapp_url ) : ?>
						<a href="<?php echo esc_url( $amsteam_whatsapp_url ); ?>" class="amsteam-btn amsteam-btn-outline amsteam-btn-whatsapp" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?>
						</a>
					<?php endif; ?>

					<?php if ( '' !== $amsteam_telegram_url ) : ?>
						<a href="<?php echo esc_url( $amsteam_telegram_url ); ?>" class="amsteam-btn amsteam-btn-outline amsteam-btn-telegram" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $amsteam_show_form ) : ?>
		<form class="amsteam-contact-seller-form" method="post" action="">
			<h4 class="amsteam-seller-form-title"><?php esc_html_e( 'Message Seller', 'amsteam-car-moto-stock' ); ?></h4>
			<input type="hidden" name="car_id" value="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" />
			<?php wp_nonce_field( 'amsteam_contact_seller', 'amsteam_contact_nonce' ); ?>

			<div class="amsteam-form-group amsteam-hp-field" aria-hidden="true">
				<input type="text" name="amsteam_website_hp" value="" tabindex="-1" autocomplete="off" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-sender-name" class="screen-reader-text"><?php esc_html_e( 'Your Name', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="amsteam-sender-name" name="sender_name" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Name *', 'amsteam-car-moto-stock' ); ?>" required="required" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-sender-email" class="screen-reader-text"><?php esc_html_e( 'Your Email', 'amsteam-car-moto-stock' ); ?></label>
				<input type="email" id="amsteam-sender-email" name="sender_email" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Email *', 'amsteam-car-moto-stock' ); ?>" required="required" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-sender-phone" class="screen-reader-text"><?php esc_html_e( 'Your Phone', 'amsteam-car-moto-stock' ); ?></label>
				<input type="tel" id="amsteam-sender-phone" name="sender_phone" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Phone', 'amsteam-car-moto-stock' ); ?>" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-sender-message" class="screen-reader-text"><?php esc_html_e( 'Message', 'amsteam-car-moto-stock' ); ?></label>
				<textarea id="amsteam-sender-message" name="message" rows="4" class="amsteam-input" placeholder="<?php echo esc_attr( sprintf( /* translators: %s: vehicle title */ __( 'Hello, I am interested in %s.', 'amsteam-car-moto-stock' ), get_the_title( $amsteam_car_id ) ) ); ?>" required="required"></textarea>
			</div>

			<button type="submit" class="amsteam-btn amsteam-btn-primary amsteam-btn-block">
				<?php esc_html_e( 'Send Message', 'amsteam-car-moto-stock' ); ?>
			</button>
			<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
		</form>
	<?php endif; ?>
</div>
