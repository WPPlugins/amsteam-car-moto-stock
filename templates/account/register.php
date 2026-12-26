<?php
/**
 * Standalone Registration page template ([amsteam_register]).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/register.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_user_logged_in() ) {
	$amsteam_user          = wp_get_current_user();
	$amsteam_dashboard_url = amsteam_get_permalink( 'dashboard' );
	?>
	<div class="amsteam-auth-box amsteam-auth-logged-in">
		<p>
			<?php
			printf(
				/* translators: %s: user display name */
				esc_html__( 'You are currently signed in as %s.', 'amsteam-car-moto-stock' ),
				'<strong>' . esc_html( $amsteam_user->display_name ) . '</strong>'
			);
			?>
		</p>
		<div class="amsteam-auth-logged-actions">
			<?php if ( '' !== $amsteam_dashboard_url ) : ?>
				<a href="<?php echo esc_url( $amsteam_dashboard_url ); ?>" class="amsteam-btn amsteam-btn-primary">
					<?php esc_html_e( 'Go to Dashboard', 'amsteam-car-moto-stock' ); ?>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="amsteam-btn amsteam-btn-outline">
				<?php esc_html_e( 'Log Out', 'amsteam-car-moto-stock' ); ?>
			</a>
		</div>
	</div>
	<?php
	return;
}

$amsteam_current_url = is_singular() ? (string) get_permalink() : home_url( '/' );
$amsteam_login_url   = amsteam_get_permalink( 'login' );
?>
<div class="amsteam-auth-box">
	<h2 class="amsteam-auth-title"><?php esc_html_e( 'Create an Account', 'amsteam-car-moto-stock' ); ?></h2>

	<?php amsteam_get_template( 'account/register-form.php', array( 'current_url' => $amsteam_current_url ) ); ?>

	<?php if ( '' !== $amsteam_login_url ) : ?>
		<p class="amsteam-auth-switch-note">
			<?php esc_html_e( 'Already have an account?', 'amsteam-car-moto-stock' ); ?>
			<a href="<?php echo esc_url( $amsteam_login_url ); ?>">
				<?php esc_html_e( 'Sign In', 'amsteam-car-moto-stock' ); ?>
			</a>
		</p>
	<?php endif; ?>
</div>
