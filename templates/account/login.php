<?php
/**
 * Login, Registration Tab, and Lost Password form template.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/login.php.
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

$amsteam_allow_register = 1 === absint( amsteam_get_option( 'enable_register_tab', 1 ) );
$amsteam_current_url    = is_singular() ? (string) get_permalink() : home_url( '/' );
?>
<div class="amsteam-auth-box">
	<?php if ( $amsteam_allow_register ) : ?>
		<div class="amsteam-auth-tabs" role="tablist">
			<button type="button" class="amsteam-auth-tab is-active" data-auth-target="login" role="tab" aria-selected="true">
				<?php esc_html_e( 'Sign In', 'amsteam-car-moto-stock' ); ?>
			</button>
			<button type="button" class="amsteam-auth-tab" data-auth-target="register" role="tab" aria-selected="false">
				<?php esc_html_e( 'Register', 'amsteam-car-moto-stock' ); ?>
			</button>
		</div>
	<?php endif; ?>

	<!-- Panel 1: Login & Lost Password -->
	<div class="amsteam-auth-panel is-active" data-auth-panel="login">
		<form id="amsteam-login-form" class="amsteam-auth-form" method="post" action="" novalidate="novalidate">
			<?php wp_nonce_field( 'amsteam_login_action', 'amsteam_login_nonce' ); ?>
			<input type="hidden" name="current_url" value="<?php echo esc_url( $amsteam_current_url ); ?>" />

			<div class="amsteam-form-group amsteam-hp-field" aria-hidden="true">
				<input type="text" name="amsteam_website_hp" value="" tabindex="-1" autocomplete="off" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-login-username" class="amsteam-field-label">
					<?php esc_html_e( 'Username or Email Address *', 'amsteam-car-moto-stock' ); ?>
				</label>
				<input type="text" id="amsteam-login-username" name="user_login" class="amsteam-input" autocomplete="username" required="required" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-login-password" class="amsteam-field-label">
					<?php esc_html_e( 'Password *', 'amsteam-car-moto-stock' ); ?>
				</label>
				<input type="password" id="amsteam-login-password" name="user_password" class="amsteam-input" autocomplete="current-password" required="required" />
			</div>

			<div class="amsteam-auth-options-row">
				<label class="amsteam-checkbox-inline">
					<input type="checkbox" name="rememberme" value="1" />
					<span><?php esc_html_e( 'Remember me', 'amsteam-car-moto-stock' ); ?></span>
				</label>

				<button type="button" class="amsteam-link-btn amsteam-toggle-lost-password">
					<?php esc_html_e( 'Lost your password?', 'amsteam-car-moto-stock' ); ?>
				</button>
			</div>

			<button type="submit" class="amsteam-btn amsteam-btn-primary amsteam-btn-block">
				<?php esc_html_e( 'Sign In', 'amsteam-car-moto-stock' ); ?>
			</button>

			<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
		</form>

		<form id="amsteam-lost-password-form" class="amsteam-auth-form amsteam-lost-password-box" method="post" action="" novalidate="novalidate" hidden>
			<h3 class="amsteam-auth-subtitle"><?php esc_html_e( 'Reset Password', 'amsteam-car-moto-stock' ); ?></h3>
			<p class="amsteam-auth-hint">
				<?php esc_html_e( 'Enter your username or email address and we will send you a link to reset your password.', 'amsteam-car-moto-stock' ); ?>
			</p>

			<?php wp_nonce_field( 'amsteam_lost_password_action', 'amsteam_lost_password_nonce' ); ?>

			<div class="amsteam-form-group amsteam-hp-field" aria-hidden="true">
				<input type="text" name="amsteam_website_hp" value="" tabindex="-1" autocomplete="off" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-lost-username" class="amsteam-field-label">
					<?php esc_html_e( 'Username or Email Address *', 'amsteam-car-moto-stock' ); ?>
				</label>
				<input type="text" id="amsteam-lost-username" name="user_login" class="amsteam-input" required="required" />
			</div>

			<div class="amsteam-auth-lost-actions">
				<button type="submit" class="amsteam-btn amsteam-btn-primary">
					<?php esc_html_e( 'Reset Password', 'amsteam-car-moto-stock' ); ?>
				</button>
				<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-toggle-lost-password">
					<?php esc_html_e( 'Back to Sign In', 'amsteam-car-moto-stock' ); ?>
				</button>
			</div>

			<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
		</form>
	</div>

	<!-- Panel 2: Registration Tab -->
	<?php if ( $amsteam_allow_register ) : ?>
		<div class="amsteam-auth-panel" data-auth-panel="register" hidden>
			<?php amsteam_get_template( 'account/register-form.php', array( 'current_url' => $amsteam_current_url ) ); ?>
		</div>
	<?php endif; ?>
</div>
