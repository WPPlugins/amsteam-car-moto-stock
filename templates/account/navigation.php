<?php
/**
 * User Account & Dashboard sidebar navigation template.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/navigation.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_user_logged_in() ) {
	return;
}

$amsteam_active_tab  = isset( $args['active'] ) ? sanitize_key( (string) $args['active'] ) : '';
$amsteam_user        = wp_get_current_user();
$amsteam_user_id     = (int) $amsteam_user->ID;
$amsteam_prefix      = AMSTEAM_METABOX_PREFIX;
$amsteam_default_id  = absint( amsteam_get_option( 'default_user_avatar', 0 ) );
$amsteam_default_img = $amsteam_default_id > 0
	? (string) wp_get_attachment_image_url( $amsteam_default_id, 'thumbnail' )
	: AMSTEAM_PLUGIN_URL . 'public/assets/images/no-image.png';

$amsteam_custom_pic = (string) get_user_meta( $amsteam_user_id, $amsteam_prefix . 'author_custom_picture', true );
$amsteam_avatar_url = '' !== $amsteam_custom_pic ? $amsteam_custom_pic : $amsteam_default_img;
$amsteam_manager_id = absint( get_user_meta( $amsteam_user_id, $amsteam_prefix . 'author_manager_id', true ) );
$amsteam_is_manager = $amsteam_manager_id > 0 && 'publish' === get_post_status( $amsteam_manager_id );

$amsteam_can_submit = 1 === absint( amsteam_get_option( 'enable_frontend_submission', 1 ) );
if ( $amsteam_can_submit && 1 !== absint( amsteam_get_option( 'allow_all_users_submit', 1 ) ) ) {
	$amsteam_can_submit = $amsteam_is_manager || current_user_can( 'manage_options' );
}

$amsteam_paid_mode = (string) amsteam_get_option( 'paid_submission_type', 'no' );
$amsteam_items     = array();

$amsteam_add_item = static function ( $slug, $label ) use ( &$amsteam_items ) {
	$url = amsteam_get_permalink( $slug );
	if ( '' !== $url ) {
		$amsteam_items[ $slug ] = array(
			'label' => $label,
			'url'   => $url,
		);
	}
};

$amsteam_add_item( 'dashboard', esc_html__( 'Dashboard', 'amsteam-car-moto-stock' ) );

if ( $amsteam_can_submit ) {
	$amsteam_add_item( 'submit_car', esc_html__( 'Submit Vehicle', 'amsteam-car-moto-stock' ) );
}

$amsteam_add_item( 'my_cars', esc_html__( 'My Vehicles', 'amsteam-car-moto-stock' ) );
$amsteam_add_item( 'my_profile', esc_html__( 'My Profile', 'amsteam-car-moto-stock' ) );

if ( 1 === absint( amsteam_get_option( 'enable_favorites', 1 ) ) ) {
	$amsteam_add_item( 'my_favorites', esc_html__( 'My Favorites', 'amsteam-car-moto-stock' ) );
}

if ( 1 === absint( amsteam_get_option( 'enable_saved_search', 1 ) ) ) {
	$amsteam_add_item( 'my_save_search', esc_html__( 'Saved Searches', 'amsteam-car-moto-stock' ) );
}

if ( 'per_package' === $amsteam_paid_mode ) {
	$amsteam_add_item( 'packages', esc_html__( 'Membership Packages', 'amsteam-car-moto-stock' ) );
}

if ( 'no' !== $amsteam_paid_mode ) {
	$amsteam_add_item( 'my_invoices', esc_html__( 'My Invoices', 'amsteam-car-moto-stock' ) );
}

$amsteam_logout_redirect = amsteam_get_permalink( 'login' );
if ( '' === $amsteam_logout_redirect ) {
	$amsteam_logout_redirect = home_url( '/' );
}
?>
<aside class="amsteam-account-sidebar">
	<div class="amsteam-account-user-card">
		<img src="<?php echo esc_url( $amsteam_avatar_url ); ?>" alt="<?php echo esc_attr( $amsteam_user->display_name ); ?>" class="amsteam-account-user-avatar" />
		<div class="amsteam-account-user-meta">
			<strong class="amsteam-account-user-name"><?php echo esc_html( $amsteam_user->display_name ); ?></strong>
			<span class="amsteam-account-user-role">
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

	<nav class="amsteam-account-nav" aria-label="<?php esc_attr_e( 'Account navigation', 'amsteam-car-moto-stock' ); ?>">
		<ul class="amsteam-account-nav-list">
			<?php foreach ( $amsteam_items as $amsteam_slug => $amsteam_item ) : ?>
				<?php $amsteam_is_current = $amsteam_active_tab === $amsteam_slug; ?>
				<li class="amsteam-account-nav-item<?php echo $amsteam_is_current ? ' is-active' : ''; ?>">
					<a href="<?php echo esc_url( $amsteam_item['url'] ); ?>"<?php echo $amsteam_is_current ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $amsteam_item['label'] ); ?>
					</a>
				</li>
			<?php endforeach; ?>

			<li class="amsteam-account-nav-item amsteam-account-nav-logout">
				<a href="<?php echo esc_url( wp_logout_url( $amsteam_logout_redirect ) ); ?>">
					<?php esc_html_e( 'Log Out', 'amsteam-car-moto-stock' ); ?>
				</a>
			</li>
		</ul>
	</nav>
</aside>
