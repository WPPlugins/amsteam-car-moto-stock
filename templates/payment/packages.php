<?php
/**
 * Membership Packages showcase template.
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

$amsteam_packages     = isset( $args['packages'] ) && is_array( $args['packages'] ) ? $args['packages'] : array();
$amsteam_is_logged_in = ! empty( $args['is_logged_in'] );
?>
<div class="amsteam-packages-wrap">
	<?php if ( empty( $amsteam_packages ) ) : ?>
		<div class="amsteam-account-card amsteam-empty-state">
			<p><?php esc_html_e( 'No membership packages are currently available.', 'amsteam-car-moto-stock' ); ?></p>
		</div>
	<?php else : ?>
		<div class="amsteam-packages-grid">
			<?php foreach ( $amsteam_packages as $amsteam_pkg ) : ?>
				<?php
				$amsteam_is_featured = ! empty( $amsteam_pkg['is_featured'] );
				$amsteam_is_current  = ! empty( $amsteam_pkg['is_current'] );
				$amsteam_card_class  = 'amsteam-package-card';
				if ( $amsteam_is_featured ) {
					$amsteam_card_class .= ' is-featured';
				}
				if ( $amsteam_is_current ) {
					$amsteam_card_class .= ' is-current';
				}
				$amsteam_btn_class = $amsteam_is_featured && ! $amsteam_is_current
					? 'amsteam-btn amsteam-btn-primary amsteam-btn-block'
					: 'amsteam-btn amsteam-btn-outline amsteam-btn-block';
				?>
				<div class="<?php echo esc_attr( $amsteam_card_class ); ?>">
					<?php if ( $amsteam_is_current ) : ?>
						<span class="amsteam-package-ribbon is-current">
							<?php esc_html_e( 'Current Plan', 'amsteam-car-moto-stock' ); ?>
						</span>
					<?php elseif ( $amsteam_is_featured ) : ?>
						<span class="amsteam-package-ribbon is-featured">
							<?php esc_html_e( 'Recommended', 'amsteam-car-moto-stock' ); ?>
						</span>
					<?php endif; ?>

					<div class="amsteam-package-head">
						<h3 class="amsteam-package-title"><?php echo esc_html( (string) $amsteam_pkg['title'] ); ?></h3>
						<div class="amsteam-package-price">
							<?php echo esc_html( (string) $amsteam_pkg['formatted_price'] ); ?>
						</div>
					</div>

					<ul class="amsteam-package-features">
						<li>
							<span class="amsteam-package-feat-label"><?php esc_html_e( 'Duration', 'amsteam-car-moto-stock' ); ?></span>
							<strong><?php echo esc_html( (string) $amsteam_pkg['duration_text'] ); ?></strong>
						</li>
						<li>
							<span class="amsteam-package-feat-label"><?php esc_html_e( 'Vehicle Listings', 'amsteam-car-moto-stock' ); ?></span>
							<strong><?php echo esc_html( (string) $amsteam_pkg['listings_text'] ); ?></strong>
						</li>
						<li>
							<span class="amsteam-package-feat-label"><?php esc_html_e( 'Featured Listings', 'amsteam-car-moto-stock' ); ?></span>
							<strong><?php echo esc_html( number_format_i18n( absint( $amsteam_pkg['featured_count'] ) ) ); ?></strong>
						</li>
					</ul>

					<div class="amsteam-package-footer">
						<a href="<?php echo esc_url( (string) $amsteam_pkg['checkout_url'] ); ?>" class="<?php echo esc_attr( $amsteam_btn_class ); ?>">
							<?php
							if ( ! $amsteam_is_logged_in ) {
								esc_html_e( 'Sign In to Select', 'amsteam-car-moto-stock' );
							} elseif ( $amsteam_is_current ) {
								esc_html_e( 'Renew Package', 'amsteam-car-moto-stock' );
							} else {
								esc_html_e( 'Select Package', 'amsteam-car-moto-stock' );
							}
							?>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
