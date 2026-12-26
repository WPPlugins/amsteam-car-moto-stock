<?php
/**
 * Widget template: Top Managers.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/widgets/managers.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_managers   = isset( $args['managers'] ) && is_array( $args['managers'] ) ? $args['managers'] : array();
$amsteam_show_count = ! empty( $args['show_count'] );
$amsteam_show_phone = ! empty( $args['show_phone'] );
$amsteam_all_url    = isset( $args['all_url'] ) ? (string) $args['all_url'] : '';

if ( empty( $amsteam_managers ) ) {
	return;
}
?>
<div class="amsteam-widget-managers-box">
	<ul class="amsteam-widget-managers-list">
		<?php foreach ( $amsteam_managers as $amsteam_mgr ) : ?>
			<?php
			$amsteam_phone = ! empty( $amsteam_mgr['mobile'] )
				? (string) $amsteam_mgr['mobile']
				: (string) ( isset( $amsteam_mgr['office_phone'] ) ? $amsteam_mgr['office_phone'] : '' );
			$amsteam_count = isset( $amsteam_mgr['cars_count'] ) ? absint( $amsteam_mgr['cars_count'] ) : 0;
			?>
			<li class="amsteam-widget-manager-item">
				<a href="<?php echo esc_url( (string) $amsteam_mgr['url'] ); ?>" class="amsteam-widget-manager-avatar">
					<img src="<?php echo esc_url( (string) $amsteam_mgr['avatar'] ); ?>" alt="<?php echo esc_attr( (string) $amsteam_mgr['name'] ); ?>" loading="lazy" />
				</a>

				<div class="amsteam-widget-manager-body">
					<h4 class="amsteam-widget-manager-name">
						<a href="<?php echo esc_url( (string) $amsteam_mgr['url'] ); ?>">
							<?php echo esc_html( (string) $amsteam_mgr['name'] ); ?>
						</a>
					</h4>

					<?php if ( ! empty( $amsteam_mgr['position'] ) ) : ?>
						<span class="amsteam-widget-manager-role"><?php echo esc_html( (string) $amsteam_mgr['position'] ); ?></span>
					<?php elseif ( ! empty( $amsteam_mgr['dealer_name'] ) ) : ?>
						<span class="amsteam-widget-manager-role"><?php echo esc_html( (string) $amsteam_mgr['dealer_name'] ); ?></span>
					<?php endif; ?>

					<?php if ( $amsteam_show_phone && '' !== $amsteam_phone ) : ?>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $amsteam_phone ) ); ?>" class="amsteam-widget-manager-phone">
							<?php echo esc_html( $amsteam_phone ); ?>
						</a>
					<?php endif; ?>

					<?php if ( $amsteam_show_count ) : ?>
						<span class="amsteam-widget-manager-count">
							<?php
							printf(
								/* translators: %s: number of active vehicles */
								esc_html( _n( '%s vehicle', '%s vehicles', $amsteam_count, 'amsteam-car-moto-stock' ) ),
								esc_html( number_format_i18n( $amsteam_count ) )
							);
							?>
						</span>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php if ( '' !== $amsteam_all_url ) : ?>
		<a href="<?php echo esc_url( $amsteam_all_url ); ?>" class="amsteam-widget-all-link">
			<?php esc_html_e( 'View All Managers', 'amsteam-car-moto-stock' ); ?> &rarr;
		</a>
	<?php endif; ?>
</div>
