<?php
/**
 * Registration form fields partial (used in login tabs and standalone register page).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/register-form.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 1 !== absint( amsteam_get_option( 'enable_register_tab', 1 ) ) ) {
	echo '<p class="amsteam-no-results">' . esc_html__( 'User registration is currently disabled.', 'amsteam-car-moto-stock' ) . '</p>';
	return;
}

$amsteam_current_url    = isset( $args['current_url'] ) ? (string) $args['current_url'] : home_url( '/' );
$amsteam_allow_manager  = 1 === absint( amsteam_get_option( 'enable_manager_registration', 1 ) );
$amsteam_terms_page_id  = absint( amsteam_get_option( 'terms_conditions_page_id', 0 ) );
$amsteam_terms_page_url = $amsteam_terms_page_id > 0 ? (string) get_permalink( $amsteam_terms_page_id ) : '';
?>
<form class="amsteam-auth-form amsteam-register-form" method="post" action="" novalidate="novalidate">
	<?php wp_nonce_field( 'amsteam_register_action', 'amsteam_register_nonce' ); ?>
	<input type="hidden" name="current_url" value="<?php echo esc_url( $amsteam_current_url ); ?>" />

	<div class="amsteam-form-group amsteam-hp-field" aria-hidden="true">
		<input type="text" name="amsteam_website_hp" value="" tabindex="-1" autocomplete="off" />
	</div>

	<?php if ( $amsteam_allow_manager ) : ?>
		<div class="amsteam-form-group">
			<span class="amsteam-field-label"><?php esc_html_e( 'Account Type', 'amsteam-car-moto-stock' ); ?></span>
			<div class="amsteam-account-type-switch">
				<label class="amsteam-account-type-option">
					<input type="radio" name="account_type" value="customer" checked="checked" />
					<span><?php esc_html_e( 'Private Seller / Buyer', 'amsteam-car-moto-stock' ); ?></span>
				</label>
				<label class="amsteam-account-type-option">
					<input type="radio" name="account_type" value="manager" />
					<span><?php esc_html_e( 'Manager / Seller', 'amsteam-car-moto-stock' ); ?></span>
				</label>
			</div>
		</div>
	<?php else : ?>
		<input type="hidden" name="account_type" value="customer" />
	<?php endif; ?>

	<div class="amsteam-form-group">
		<label for="amsteam-reg-username" class="amsteam-field-label">
			<?php esc_html_e( 'Username *', 'amsteam-car-moto-stock' ); ?>
		</label>
		<input type="text" id="amsteam-reg-username" name="user_login" class="amsteam-input" autocomplete="username" required="required" />
	</div>

	<div class="amsteam-form-group">
		<label for="amsteam-reg-email" class="amsteam-field-label">
			<?php esc_html_e( 'Email Address *', 'amsteam-car-moto-stock' ); ?>
		</label>
		<input type="email" id="amsteam-reg-email" name="user_email" class="amsteam-input" autocomplete="email" required="required" />
	</div>

	<p class="amsteam-auth-hint">
		<?php esc_html_e( 'Registration confirmation and a link to set your password will be emailed to you.', 'amsteam-car-moto-stock' ); ?>
	</p>

	<?php if ( '' !== $amsteam_terms_page_url ) : ?>
		<div class="amsteam-form-group">
			<label class="amsteam-checkbox-inline">
				<input type="checkbox" name="agree_terms" value="1" required="required" />
				<span>
					<?php
					printf(
						/* translators: %1$s: opening link tag, %2$s: closing link tag */
						esc_html__( 'I agree to the %1$sTerms & Conditions%2$s *', 'amsteam-car-moto-stock' ),
						'<a href="' . esc_url( $amsteam_terms_page_url ) . '" target="_blank" rel="noopener noreferrer">',
						'</a>'
					);
					?>
				</span>
			</label>
		</div>
	<?php endif; ?>

	<button type="submit" class="amsteam-btn amsteam-btn-primary amsteam-btn-block">
		<?php esc_html_e( 'Create Account', 'amsteam-car-moto-stock' ); ?>
	</button>

	<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
</form>
