<?php
/**
 * Widget template: Account & Quota.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/widgets/account.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_is_logged_in = ! empty( $args['is_logged_in'] );
$amsteam_show_submit  = ! empty( $args['show_submit_btn'] );
$amsteam_show_package = ! empty( $args['show_package'] );
$amsteam_show_counts  = ! empty( $args['show_counts'] );
$amsteam_can_submit   = 1 === absint( amsteam_get_option( 'enable_frontend_submission', 1 ) );
$amsteam_submit_url   = amsteam_get_permalink( 'submit_car' );
$amsteam_login_url    = amsteam_get_permalink( 'login' );
if ( '' === $amsteam_login_url ) {
	$amsteam_login_url = wp_login_url( get_permalink() );
}
?>
<div class="amsteam-widget-account-box">
	<?php if ( ! $amsteam_is_logged_in ) : ?>
		<p class="amsteam-widget-account-guest-text">
			<?php esc_html_e( 'Sign in to manage your vehicle listings, saved searches, and favorites.', 'amsteam-car-moto-stock' ); ?>
		</p>
		<div class="amsteam-widget-account-actions">
			<a href="<?php echo esc_url( $amsteam_login_url ); ?>" class="amsteam-btn amsteam-btn-outline amsteam-open-auth-modal">
				<?php esc_html_e( 'Sign In / Register', 'amsteam-car-moto-stock' ); ?>
			</a>
			<?php if ( $amsteam_show_submit && $amsteam_can_submit && '' !== $amsteam_submit_url ) : ?>
				<a href="<?php echo esc_url( $amsteam_submit_url ); ?>" class="amsteam-btn amsteam-btn-primary">
					<?php esc_html_e( '+ Submit Vehicle', 'amsteam-car-moto-stock' ); ?>
				</a>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<?php
		$amsteam_user        = isset( $args['user'] ) && $args['user'] instanceof WP_User ? $args['user'] : wp_get_current_user();
		$amsteam_user_id     = (int) $amsteam_user->ID;
		$amsteam_prefix      = AMSTEAM_METABOX_PREFIX;
		$amsteam_default_id  = absint( amsteam_get_option( 'default_user_avatar', 0 ) );
		$amsteam_default_img = 0 < $amsteam_default_id
			? (string) wp_get_attachment_image_url( $amsteam_default_id, 'thumbnail' )
			: AMSTEAM_PLUGIN_URL . 'public/assets/images/no-image.png';
		$amsteam_custom_pic  = (string) get_user_meta( $amsteam_user_id, $amsteam_prefix . 'author_custom_picture', true );
		$amsteam_avatar_url  = '' !== $amsteam_custom_pic ? $amsteam_custom_pic : $amsteam_default_img;
		$amsteam_manager_id  = absint( get_user_meta( $amsteam_user_id, $amsteam_prefix . 'author_manager_id', true ) );
		$amsteam_is_manager  = 0 < $amsteam_manager_id && 'publish' === get_post_status( $amsteam_manager_id );

		if ( $amsteam_can_submit && 1 !== absint( amsteam_get_option( 'allow_all_users_submit', 1 ) ) ) {
			$amsteam_can_submit = $amsteam_is_manager || current_user_can( 'manage_options' );
		}

		$amsteam_stats       = isset( $args['stats'] ) && is_array( $args['stats'] ) ? $args['stats'] : array();
		$amsteam_cars_stats  = isset( $amsteam_stats['cars'] ) && is_array( $amsteam_stats['cars'] ) ? $amsteam_stats['cars'] : array();
		$amsteam_pkg         = isset( $amsteam_stats['package'] ) && is_array( $amsteam_stats['package'] ) ? $amsteam_stats['package'] : array();
		$amsteam_publish_cnt = isset( $amsteam_cars_stats['publish'] ) ? absint( $amsteam_cars_stats['publish'] ) : 0;
		$amsteam_fav_cnt     = isset( $amsteam_stats['favorites'] ) ? absint( $amsteam_stats['favorites'] ) : 0;
		$amsteam_paid_mode   = (string) amsteam_get_option( 'paid_submission_type', 'no' );

		$amsteam_links = array();
		$amsteam_add   = static function ( $slug, $label, $count = null ) use ( &$amsteam_links ) {
			$url = amsteam_get_permalink( $slug );
			if ( '' !== $url ) {
				$amsteam_links[ $slug ] = array(
					'label' => $label,
					'url'   => $url,
					'count' => $count,
				);
			}
		};

		$amsteam_add( 'dashboard', esc_html__( 'Dashboard', 'amsteam-car-moto-stock' ) );
		$amsteam_add( 'my_cars', esc_html__( 'My Vehicles', 'amsteam-car-moto-stock' ), $amsteam_publish_cnt );
	if ( 1 === absint( amsteam_get_option( 'enable_favorites', 1 ) ) ) {
		$amsteam_add( 'my_favorites', esc_html__( 'My Favorites', 'amsteam-car-moto-stock' ), $amsteam_fav_cnt );
	}
	if ( 1 === absint( amsteam_get_option( 'enable_saved_search', 1 ) ) ) {
		$amsteam_add( 'my_save_search', esc_html__( 'Saved Searches', 'amsteam-car-moto-stock' ) );
	}
	if ( 'no' !== $amsteam_paid_mode ) {
		$amsteam_add( 'my_invoices', esc_html__( 'My Invoices', 'amsteam-car-moto-stock' ) );
	}
	?>
		<div class="amsteam-widget-account-profile">
			<img src="<?php echo esc_url( $amsteam_avatar_url ); ?>" alt="<?php echo esc_attr( $amsteam_user->display_name ); ?>" class="amsteam-widget-account-avatar" />
			<div class="amsteam-widget-account-meta">
				<strong><?php echo esc_html( $amsteam_user->display_name ); ?></strong>
				<span>
					<?php
					if ( $amsteam_is_manager ) {
						esc_html_e( 'Manager / Seller', 'amsteam-car-moto-stock' );
					} else {
						esc_html_e( 'Member Account', 'amsteam-car-moto-stock' );
					}
					?>
				</span>
			</div>
		</div>

		<?php if ( $amsteam_show_package && isset( $amsteam_pkg['mode'] ) && 'per_package' === $amsteam_pkg['mode'] ) : ?>
			<div class="amsteam-widget-account-quota">
				<?php if ( ! empty( $amsteam_pkg['has_package'] ) ) : ?>
					<div class="amsteam-quota-plan-name">
						<span><?php esc_html_e( 'Plan:', 'amsteam-car-moto-stock' ); ?></span>
						<strong><?php echo esc_html( (string) $amsteam_pkg['title'] ); ?></strong>
					</div>
					<div class="amsteam-quota-metrics">
						<span>
							<?php esc_html_e( 'Listings:', 'amsteam-car-moto-stock' ); ?>
							<strong>
								<?php
								if ( ! empty( $amsteam_pkg['unlimited_listing'] ) ) {
									esc_html_e( 'Unlimited', 'amsteam-car-moto-stock' );
								} else {
									echo esc_html( number_format_i18n( absint( $amsteam_pkg['listings_left'] ) ) );
								}
								?>
							</strong>
						</span>
						<span>
							<?php esc_html_e( 'Featured:', 'amsteam-car-moto-stock' ); ?>
							<strong><?php echo esc_html( number_format_i18n( absint( $amsteam_pkg['featured_left'] ) ) ); ?></strong>
						</span>
					</div>
				<?php else : ?>
					<p class="amsteam-quota-empty"><?php esc_html_e( 'No active package.', 'amsteam-car-moto-stock' ); ?></p>
				<?php endif; ?>
				<?php
				$amsteam_pkg_url = amsteam_get_permalink( 'packages' );
				if ( '' !== $amsteam_pkg_url ) :
					?>
					<a href="<?php echo esc_url( $amsteam_pkg_url ); ?>" class="amsteam-quota-upgrade-link">
						<?php esc_html_e( 'Select / Upgrade Plan', 'amsteam-car-moto-stock' ); ?> &rarr;
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $amsteam_links ) ) : ?>
			<ul class="amsteam-widget-account-links">
				<?php foreach ( $amsteam_links as $amsteam_item ) : ?>
					<li>
						<a href="<?php echo esc_url( $amsteam_item['url'] ); ?>">
							<span><?php echo esc_html( $amsteam_item['label'] ); ?></span>
							<?php if ( $amsteam_show_counts && null !== $amsteam_item['count'] ) : ?>
								<span class="amsteam-widget-badge"><?php echo esc_html( number_format_i18n( absint( $amsteam_item['count'] ) ) ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="amsteam-widget-account-actions">
			<?php if ( $amsteam_show_submit && $amsteam_can_submit && '' !== $amsteam_submit_url ) : ?>
				<a href="<?php echo esc_url( $amsteam_submit_url ); ?>" class="amsteam-btn amsteam-btn-primary">
					<?php esc_html_e( '+ Submit Vehicle', 'amsteam-car-moto-stock' ); ?>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( wp_logout_url( $amsteam_login_url ) ); ?>" class="amsteam-widget-logout-link">
				<?php esc_html_e( 'Log Out', 'amsteam-car-moto-stock' ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>
