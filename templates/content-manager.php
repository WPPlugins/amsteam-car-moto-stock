<?php
/**
 * The template for displaying manager content within loops (Grid / List / Carousel).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/content-manager.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_manager_id = get_the_ID();
$amsteam_manager    = amsteam_get_manager_info( $amsteam_manager_id );

if ( empty( $amsteam_manager ) ) {
	return;
}

$amsteam_hide_contacts = 1 === absint( amsteam_get_option( 'hide_contact_from_guests', 0 ) ) && ! is_user_logged_in();
$amsteam_login_url     = amsteam_get_permalink( 'login' );
if ( '' === $amsteam_login_url ) {
	$amsteam_login_url = wp_login_url( $amsteam_manager['url'] );
}

$amsteam_phone = '' !== $amsteam_manager['mobile'] ? $amsteam_manager['mobile'] : $amsteam_manager['office_phone'];

$amsteam_whatsapp_url = amsteam_get_whatsapp_url( $amsteam_manager['whatsapp'] );
$amsteam_telegram_url = amsteam_get_telegram_url( $amsteam_manager['telegram'] );
$amsteam_count        = isset( $amsteam_manager['cars_count'] ) ? absint( $amsteam_manager['cars_count'] ) : 0;
?>
<article id="manager-<?php echo esc_attr( (string) $amsteam_manager_id ); ?>" <?php post_class( array( 'amsteam-manager-card' ) ); ?>>
	<div class="amsteam-manager-card-media">
		<a href="<?php echo esc_url( $amsteam_manager['url'] ); ?>" class="amsteam-manager-card-thumb" aria-label="<?php echo esc_attr( $amsteam_manager['name'] ); ?>">
			<img src="<?php echo esc_url( $amsteam_manager['avatar'] ); ?>" alt="<?php echo esc_attr( $amsteam_manager['name'] ); ?>" loading="lazy" />
		</a>

		<span class="amsteam-badge amsteam-manager-count-badge">
			<?php
			printf(
				/* translators: %s: number of active vehicles */
				esc_html( _n( '%s vehicle', '%s vehicles', $amsteam_count, 'amsteam-car-moto-stock' ) ),
				esc_html( number_format_i18n( $amsteam_count ) )
			);
			?>
		</span>
	</div>

	<div class="amsteam-manager-card-body">
		<h3 class="amsteam-manager-card-title">
			<a href="<?php echo esc_url( $amsteam_manager['url'] ); ?>">
				<?php echo esc_html( $amsteam_manager['name'] ); ?>
			</a>
		</h3>

		<?php if ( '' !== $amsteam_manager['position'] ) : ?>
			<p class="amsteam-manager-card-position"><?php echo esc_html( $amsteam_manager['position'] ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== $amsteam_manager['dealer_name'] && '' !== $amsteam_manager['dealer_url'] ) : ?>
			<p class="amsteam-manager-card-dealer">
				<a href="<?php echo esc_url( $amsteam_manager['dealer_url'] ); ?>">
					<?php echo esc_html( $amsteam_manager['dealer_name'] ); ?>
				</a>
			</p>
		<?php endif; ?>

		<?php if ( has_excerpt() ) : ?>
			<div class="amsteam-manager-card-excerpt">
				<?php the_excerpt(); ?>
			</div>
		<?php endif; ?>

		<div class="amsteam-manager-card-footer">
			<?php if ( $amsteam_hide_contacts ) : ?>
				<a href="<?php echo esc_url( $amsteam_login_url ); ?>" class="amsteam-btn amsteam-btn-outline amsteam-btn-block">
					<?php esc_html_e( 'Sign In to View Contacts', 'amsteam-car-moto-stock' ); ?>
				</a>
			<?php else : ?>
				<?php if ( '' !== $amsteam_phone ) : ?>
					<?php $amsteam_tel_href = preg_replace( '/[^0-9+]/', '', $amsteam_phone ); ?>
					<a href="tel:<?php echo esc_attr( $amsteam_tel_href ); ?>" class="amsteam-btn amsteam-btn-primary amsteam-btn-block">
						<?php echo esc_html( $amsteam_phone ); ?>
					</a>
				<?php endif; ?>

				<?php if ( '' !== $amsteam_whatsapp_url || '' !== $amsteam_telegram_url ) : ?>
					<div class="amsteam-manager-card-messengers">
						<?php if ( '' !== $amsteam_whatsapp_url ) : ?>
							<a href="<?php echo esc_url( $amsteam_whatsapp_url ); ?>" class="amsteam-btn amsteam-btn-outline" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?>
							</a>
						<?php endif; ?>

						<?php if ( '' !== $amsteam_telegram_url ) : ?>
							<a href="<?php echo esc_url( $amsteam_telegram_url ); ?>" class="amsteam-btn amsteam-btn-outline" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $amsteam_manager['socials'] ) ) : ?>
					<div class="amsteam-social-links">
						<?php foreach ( $amsteam_manager['socials'] as $amsteam_net => $amsteam_net_url ) : ?>
							<a href="<?php echo esc_url( $amsteam_net_url ); ?>" class="amsteam-social-link amsteam-social-<?php echo esc_attr( $amsteam_net ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( ucfirst( $amsteam_net ) ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
</article>
