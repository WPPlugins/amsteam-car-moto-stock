<?php
/**
 * Dealerships directory shortcode template.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/shortcodes/dealers.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

wp_enqueue_style( AMSTEAM_PLUGIN_PREFIX . 'manager-dealer-css' );

$amsteam_dealers = isset( $args['dealers'] ) && is_array( $args['dealers'] ) ? $args['dealers'] : array();
$amsteam_columns = isset( $args['columns'] ) ? absint( $args['columns'] ) : 3;
if ( ! in_array( $amsteam_columns, array( 2, 3, 4 ), true ) ) {
	$amsteam_columns = 3;
}

if ( empty( $amsteam_dealers ) ) {
	echo '<div class="amsteam-no-results"><p>' . esc_html__( 'No dealerships found.', 'amsteam-car-moto-stock' ) . '</p></div>';
	return;
}

$amsteam_hide_contacts = 1 === absint( amsteam_get_option( 'hide_contact_from_guests', 0 ) ) && ! is_user_logged_in();
$amsteam_login_page_id = amsteam_get_page_id( 'login' );
$amsteam_default_login = $amsteam_login_page_id > 0 ? (string) get_permalink( $amsteam_login_page_id ) : '';
?>
<div class="amsteam-shortcode-dealers">
	<div class="amsteam-managers-loop amsteam-layout-grid amsteam-cols-<?php echo esc_attr( (string) $amsteam_columns ); ?>">
		<?php foreach ( $amsteam_dealers as $amsteam_dealer ) : ?>
			<?php
			$amsteam_team_count   = isset( $amsteam_dealer['manager_ids'] ) && is_array( $amsteam_dealer['manager_ids'] ) ? count( $amsteam_dealer['manager_ids'] ) : 0;
			$amsteam_whatsapp_url = ! empty( $amsteam_dealer['whatsapp'] ) ? amsteam_get_whatsapp_url( $amsteam_dealer['whatsapp'] ) : '';
			$amsteam_telegram_url = ! empty( $amsteam_dealer['telegram'] ) ? amsteam_get_telegram_url( $amsteam_dealer['telegram'] ) : '';
			$amsteam_login_url    = '' !== $amsteam_default_login ? $amsteam_default_login : wp_login_url( $amsteam_dealer['url'] );
			?>
			<article id="dealer-card-<?php echo esc_attr( (string) $amsteam_dealer['id'] ); ?>" class="amsteam-manager-card amsteam-dealer-card">
				<div class="amsteam-manager-card-media">
					<a href="<?php echo esc_url( $amsteam_dealer['url'] ); ?>" class="amsteam-manager-card-thumb" aria-label="<?php echo esc_attr( $amsteam_dealer['name'] ); ?>">
						<img src="<?php echo esc_url( $amsteam_dealer['logo'] ); ?>" alt="<?php echo esc_attr( $amsteam_dealer['name'] ); ?>" loading="lazy" />
					</a>

					<?php if ( $amsteam_team_count > 0 ) : ?>
						<span class="amsteam-badge amsteam-manager-count-badge">
							<?php
							printf(
								/* translators: %s: number of managers in dealership */
								esc_html( _n( '%s manager', '%s managers', $amsteam_team_count, 'amsteam-car-moto-stock' ) ),
								esc_html( number_format_i18n( $amsteam_team_count ) )
							);
							?>
						</span>
					<?php endif; ?>
				</div>

				<div class="amsteam-manager-card-body">
					<h3 class="amsteam-manager-card-title">
						<a href="<?php echo esc_url( $amsteam_dealer['url'] ); ?>">
							<?php echo esc_html( $amsteam_dealer['name'] ); ?>
						</a>
					</h3>

					<?php if ( ! empty( $amsteam_dealer['address'] ) ) : ?>
						<p class="amsteam-manager-card-position"><?php echo esc_html( $amsteam_dealer['address'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $amsteam_dealer['description'] ) ) : ?>
						<div class="amsteam-manager-card-excerpt">
							<?php echo esc_html( wp_trim_words( wp_strip_all_tags( $amsteam_dealer['description'] ), 18 ) ); ?>
						</div>
					<?php endif; ?>

					<div class="amsteam-manager-card-footer">
						<?php if ( $amsteam_hide_contacts ) : ?>
							<a href="<?php echo esc_url( $amsteam_login_url ); ?>" class="amsteam-btn amsteam-btn-outline amsteam-btn-block">
								<?php esc_html_e( 'Sign In to View Contacts', 'amsteam-car-moto-stock' ); ?>
							</a>
						<?php else : ?>
							<?php if ( ! empty( $amsteam_dealer['phone'] ) ) : ?>
								<?php $amsteam_tel_href = preg_replace( '/[^0-9+]/', '', (string) $amsteam_dealer['phone'] ); ?>
								<a href="tel:<?php echo esc_attr( $amsteam_tel_href ); ?>" class="amsteam-btn amsteam-btn-primary amsteam-btn-block">
									<?php echo esc_html( $amsteam_dealer['phone'] ); ?>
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

							<?php if ( ! empty( $amsteam_dealer['socials'] ) && is_array( $amsteam_dealer['socials'] ) ) : ?>
								<div class="amsteam-social-links">
									<?php foreach ( $amsteam_dealer['socials'] as $amsteam_net => $amsteam_net_url ) : ?>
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
		<?php endforeach; ?>
	</div>
</div>
