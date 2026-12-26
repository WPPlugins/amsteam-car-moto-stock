<?php
/**
 * User Dashboard overview template ([amsteam_dashboard]).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/dashboard.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_user  = isset( $args['user'] ) && $args['user'] instanceof WP_User ? $args['user'] : wp_get_current_user();
$amsteam_stats = isset( $args['stats'] ) && is_array( $args['stats'] ) ? $args['stats'] : array();
$amsteam_cars  = isset( $amsteam_stats['cars'] ) && is_array( $amsteam_stats['cars'] ) ? $amsteam_stats['cars'] : array();
$amsteam_pkg   = isset( $amsteam_stats['package'] ) && is_array( $amsteam_stats['package'] ) ? $amsteam_stats['package'] : array();

$amsteam_publish_cnt = isset( $amsteam_cars['publish'] ) ? absint( $amsteam_cars['publish'] ) : 0;
$amsteam_pending_cnt = isset( $amsteam_cars['pending'] ) ? absint( $amsteam_cars['pending'] ) : 0;
$amsteam_hidden_cnt  = isset( $amsteam_cars['amsteam_hidden'] ) ? absint( $amsteam_cars['amsteam_hidden'] ) : 0;
$amsteam_expired_cnt = isset( $amsteam_cars['amsteam_expired'] ) ? absint( $amsteam_cars['amsteam_expired'] ) : 0;
$amsteam_fav_cnt     = isset( $amsteam_stats['favorites'] ) ? absint( $amsteam_stats['favorites'] ) : 0;

$amsteam_submit_url   = amsteam_get_permalink( 'submit_car' );
$amsteam_my_cars_url  = amsteam_get_permalink( 'my_cars' );
$amsteam_fav_url      = amsteam_get_permalink( 'my_favorites' );
$amsteam_packages_url = amsteam_get_permalink( 'packages' );
$amsteam_can_submit   = 1 === absint( amsteam_get_option( 'enable_frontend_submission', 1 ) );
?>
<div class="amsteam-account-wrap">
	<?php amsteam_get_template( 'account/navigation.php', array( 'active' => 'dashboard' ) ); ?>

	<div class="amsteam-account-content">
		<div class="amsteam-account-header-bar">
			<div>
				<h2 class="amsteam-account-page-title">
					<?php
					printf(
						/* translators: %s: user display name */
						esc_html__( 'Welcome back, %s!', 'amsteam-car-moto-stock' ),
						esc_html( $amsteam_user->display_name )
					);
					?>
				</h2>
				<p class="amsteam-account-page-subtitle">
					<?php esc_html_e( 'Manage your vehicle listings, saved searches, and account settings.', 'amsteam-car-moto-stock' ); ?>
				</p>
			</div>

			<?php if ( $amsteam_can_submit && '' !== $amsteam_submit_url ) : ?>
				<a href="<?php echo esc_url( $amsteam_submit_url ); ?>" class="amsteam-btn amsteam-btn-primary">
					<?php esc_html_e( '+ Submit Vehicle', 'amsteam-car-moto-stock' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<!-- Statistics Cards Grid -->
		<div class="amsteam-dashboard-stats">
			<div class="amsteam-stat-card">
				<span class="amsteam-stat-value"><?php echo esc_html( number_format_i18n( $amsteam_publish_cnt ) ); ?></span>
				<span class="amsteam-stat-label"><?php esc_html_e( 'Active Vehicles', 'amsteam-car-moto-stock' ); ?></span>
				<?php if ( '' !== $amsteam_my_cars_url ) : ?>
					<a href="<?php echo esc_url( $amsteam_my_cars_url ); ?>" class="amsteam-stat-link">
						<?php esc_html_e( 'View All', 'amsteam-car-moto-stock' ); ?> &rarr;
					</a>
				<?php endif; ?>
			</div>

			<div class="amsteam-stat-card">
				<span class="amsteam-stat-value"><?php echo esc_html( number_format_i18n( $amsteam_pending_cnt ) ); ?></span>
				<span class="amsteam-stat-label"><?php esc_html_e( 'Pending Review', 'amsteam-car-moto-stock' ); ?></span>
			</div>

			<div class="amsteam-stat-card">
				<span class="amsteam-stat-value"><?php echo esc_html( number_format_i18n( $amsteam_hidden_cnt + $amsteam_expired_cnt ) ); ?></span>
				<span class="amsteam-stat-label"><?php esc_html_e( 'Hidden / Expired', 'amsteam-car-moto-stock' ); ?></span>
			</div>

			<div class="amsteam-stat-card">
				<span class="amsteam-stat-value"><?php echo esc_html( number_format_i18n( $amsteam_fav_cnt ) ); ?></span>
				<span class="amsteam-stat-label"><?php esc_html_e( 'Favorite Vehicles', 'amsteam-car-moto-stock' ); ?></span>
				<?php if ( '' !== $amsteam_fav_url ) : ?>
					<a href="<?php echo esc_url( $amsteam_fav_url ); ?>" class="amsteam-stat-link">
						<?php esc_html_e( 'Open List', 'amsteam-car-moto-stock' ); ?> &rarr;
					</a>
				<?php endif; ?>
			</div>
		</div>

		<!-- Active Membership Package Card (if per_package monetization is active) -->
		<?php if ( isset( $amsteam_pkg['mode'] ) && 'per_package' === $amsteam_pkg['mode'] ) : ?>
			<div class="amsteam-account-card amsteam-dashboard-package-box">
				<div class="amsteam-account-card-head">
					<h3><?php esc_html_e( 'Membership Package', 'amsteam-car-moto-stock' ); ?></h3>
					<?php if ( '' !== $amsteam_packages_url ) : ?>
						<a href="<?php echo esc_url( $amsteam_packages_url ); ?>" class="amsteam-btn amsteam-btn-outline">
							<?php esc_html_e( 'Select / Upgrade Package', 'amsteam-car-moto-stock' ); ?>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $amsteam_pkg['has_package'] ) ) : ?>
					<ul class="amsteam-package-summary-list">
						<li>
							<span><?php esc_html_e( 'Current Plan:', 'amsteam-car-moto-stock' ); ?></span>
							<strong><?php echo esc_html( (string) $amsteam_pkg['title'] ); ?></strong>
						</li>
						<li>
							<span><?php esc_html_e( 'Remaining Listings:', 'amsteam-car-moto-stock' ); ?></span>
							<strong>
								<?php
								if ( ! empty( $amsteam_pkg['unlimited_listing'] ) ) {
									esc_html_e( 'Unlimited', 'amsteam-car-moto-stock' );
								} else {
									echo esc_html( number_format_i18n( absint( $amsteam_pkg['listings_left'] ) ) );
								}
								?>
							</strong>
						</li>
						<li>
							<span><?php esc_html_e( 'Remaining Featured:', 'amsteam-car-moto-stock' ); ?></span>
							<strong><?php echo esc_html( number_format_i18n( absint( $amsteam_pkg['featured_left'] ) ) ); ?></strong>
						</li>
						<li>
							<span><?php esc_html_e( 'Expiration Date:', 'amsteam-car-moto-stock' ); ?></span>
							<strong>
								<?php
								if ( ! empty( $amsteam_pkg['unlimited_time'] ) ) {
									esc_html_e( 'Never Expires', 'amsteam-car-moto-stock' );
								} elseif ( ! empty( $amsteam_pkg['expire_date'] ) ) {
									echo esc_html( (string) $amsteam_pkg['expire_date'] );
								} else {
									echo '&ndash;';
								}
								?>
							</strong>
						</li>
					</ul>

					<?php if ( ! empty( $amsteam_pkg['is_expired'] ) ) : ?>
						<p class="amsteam-form-feedback is-error">
							<?php esc_html_e( 'Your membership package has expired or is suspended. Please renew your plan to publish new listings.', 'amsteam-car-moto-stock' ); ?>
						</p>
					<?php endif; ?>
				<?php else : ?>
					<p class="amsteam-auth-hint">
						<?php esc_html_e( 'You do not have an active membership package yet. Choose a plan to start submitting vehicles.', 'amsteam-car-moto-stock' ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
