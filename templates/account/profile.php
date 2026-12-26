<?php
/**
 * Front-end User & Manager Profile settings template ([amsteam_profile]).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/profile.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_profile = isset( $args['profile'] ) && is_array( $args['profile'] ) ? $args['profile'] : array();
if ( empty( $amsteam_profile ) ) {
	return;
}

$amsteam_is_manager   = ! empty( $amsteam_profile['is_manager'] );
$amsteam_allow_dealer = $amsteam_is_manager && 1 === absint( amsteam_get_option( 'enable_frontend_dealer_select', 1 ) );
$amsteam_dealers      = $amsteam_allow_dealer
	? get_terms(
		array(
			'taxonomy'   => 'amsteam_dealer',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	)
	: array();
?>
<div class="amsteam-account-wrap">
	<?php amsteam_get_template( 'account/navigation.php', array( 'active' => 'my_profile' ) ); ?>

	<div class="amsteam-account-content">
		<div class="amsteam-account-header-bar">
			<div>
				<h2 class="amsteam-account-page-title"><?php esc_html_e( 'My Profile', 'amsteam-car-moto-stock' ); ?></h2>
				<p class="amsteam-account-page-subtitle">
					<?php esc_html_e( 'Update your personal information, contact details, and account password.', 'amsteam-car-moto-stock' ); ?>
				</p>
			</div>

			<?php if ( ! empty( $amsteam_profile['manager_url'] ) ) : ?>
				<a href="<?php echo esc_url( (string) $amsteam_profile['manager_url'] ); ?>" class="amsteam-btn amsteam-btn-outline" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'View Public Profile', 'amsteam-car-moto-stock' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( $amsteam_is_manager && 'pending' === $amsteam_profile['manager_status'] ) : ?>
			<div class="amsteam-account-notice is-warning">
				<p><?php esc_html_e( 'Your manager profile is currently pending administrator approval.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
		<?php endif; ?>

		<!-- Avatar Upload Card -->
		<div class="amsteam-account-card">
			<h3><?php esc_html_e( 'Profile Photo', 'amsteam-car-moto-stock' ); ?></h3>
			<form id="amsteam-avatar-form" class="amsteam-avatar-upload-row" method="post" enctype="multipart/form-data">
				<?php wp_nonce_field( 'amsteam_upload_avatar', 'amsteam_avatar_nonce' ); ?>
				<img src="<?php echo esc_url( (string) $amsteam_profile['avatar_url'] ); ?>" alt="" id="amsteam-profile-avatar-img" class="amsteam-profile-avatar-preview" />
				<div class="amsteam-avatar-upload-controls">
					<label for="amsteam-avatar-file-input" class="amsteam-btn amsteam-btn-outline">
						<?php esc_html_e( 'Choose New Photo', 'amsteam-car-moto-stock' ); ?>
					</label>
					<input type="file" id="amsteam-avatar-file-input" name="avatar_file" accept="image/jpeg,image/png,image/webp" class="screen-reader-text" />
					<p class="amsteam-auth-hint"><?php esc_html_e( 'JPG, PNG or WebP. Maximum file size: 5 MB.', 'amsteam-car-moto-stock' ); ?></p>
					<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
				</div>
			</form>
		</div>

		<?php if ( ! empty( $amsteam_profile['can_become_manager'] ) ) : ?>
			<!-- Upgrade to Seller / Manager Card -->
			<div class="amsteam-account-card amsteam-become-manager-card">
				<h3><?php esc_html_e( 'Seller / Manager Account', 'amsteam-car-moto-stock' ); ?></h3>
				<p class="amsteam-auth-hint">
					<?php esc_html_e( 'Want to publish vehicle listings and display a public seller profile? Upgrade your account to Seller / Manager.', 'amsteam-car-moto-stock' ); ?>
				</p>
				<input type="hidden" id="amsteam-become-manager-nonce" value="<?php echo esc_attr( wp_create_nonce( 'amsteam_become_manager' ) ); ?>" />
				<button type="button" id="amsteam-become-manager-btn" class="amsteam-btn amsteam-btn-outline">
					<?php esc_html_e( 'Register as Seller / Manager', 'amsteam-car-moto-stock' ); ?>
				</button>
				<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
			</div>
		<?php endif; ?>

		<!-- Profile Details Form -->
		<form id="amsteam-profile-form" class="amsteam-account-card" method="post" action="" novalidate="novalidate">
			<h3><?php esc_html_e( 'Personal & Business Information', 'amsteam-car-moto-stock' ); ?></h3>
			<?php wp_nonce_field( 'amsteam_update_profile', 'amsteam_profile_nonce' ); ?>

			<div class="amsteam-profile-grid-2">
				<div class="amsteam-form-group">
					<label for="amsteam-prof-first-name" class="amsteam-field-label"><?php esc_html_e( 'First Name', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam-prof-first-name" name="first_name" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['first_name'] ); ?>" />
				</div>

				<div class="amsteam-form-group">
					<label for="amsteam-prof-last-name" class="amsteam-field-label"><?php esc_html_e( 'Last Name', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam-prof-last-name" name="last_name" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['last_name'] ); ?>" />
				</div>

				<div class="amsteam-form-group">
					<label for="amsteam-prof-display-name" class="amsteam-field-label"><?php esc_html_e( 'Display Name *', 'amsteam-car-moto-stock' ); ?></label>
					<input type="text" id="amsteam-prof-display-name" name="display_name" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['display_name'] ); ?>" required="required" />
				</div>

				<div class="amsteam-form-group">
					<label for="amsteam-prof-email" class="amsteam-field-label"><?php esc_html_e( 'Email Address *', 'amsteam-car-moto-stock' ); ?></label>
					<input type="email" id="amsteam-prof-email" name="user_email" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['user_email'] ); ?>" required="required" />
				</div>

				<?php if ( $amsteam_allow_dealer && ! is_wp_error( $amsteam_dealers ) && ! empty( $amsteam_dealers ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-dealer" class="amsteam-field-label"><?php esc_html_e( 'Dealership', 'amsteam-car-moto-stock' ); ?></label>
						<select id="amsteam-prof-dealer" name="dealer_id" class="amsteam-input">
							<option value="0"><?php esc_html_e( 'Independent / No Dealership', 'amsteam-car-moto-stock' ); ?></option>
							<?php foreach ( $amsteam_dealers as $amsteam_dealer_term ) : ?>
								<option value="<?php echo esc_attr( (string) $amsteam_dealer_term->term_id ); ?>" <?php selected( absint( $amsteam_profile['dealer_id'] ), (int) $amsteam_dealer_term->term_id ); ?>>
									<?php echo esc_html( $amsteam_dealer_term->name ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_position' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-position" class="amsteam-field-label"><?php esc_html_e( 'Position / Job Title', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-position" name="position" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['position'] ); ?>" />
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_company' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-company" class="amsteam-field-label"><?php esc_html_e( 'Company / Department', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-company" name="company" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['company'] ); ?>" />
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_licenses' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-licenses" class="amsteam-field-label"><?php esc_html_e( 'License / ID Number', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-licenses" name="licenses" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['licenses'] ); ?>" />
					</div>
				<?php endif; ?>
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-prof-bio" class="amsteam-field-label"><?php esc_html_e( 'About / Biography', 'amsteam-car-moto-stock' ); ?></label>
				<textarea id="amsteam-prof-bio" name="description" rows="4" class="amsteam-input"><?php echo esc_textarea( (string) $amsteam_profile['description'] ); ?></textarea>
			</div>

			<h4 class="amsteam-profile-subhead"><?php esc_html_e( 'Contact Details & Messengers', 'amsteam-car-moto-stock' ); ?></h4>
			<div class="amsteam-profile-grid-2">
				<?php if ( ! amsteam_is_field_hidden( 'user_field_office_address' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-address" class="amsteam-field-label"><?php esc_html_e( 'Office Address', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-address" name="office_address" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['office_address'] ); ?>" />
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_mobile' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-mobile" class="amsteam-field-label"><?php esc_html_e( 'Mobile Phone', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-mobile" name="mobile" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['mobile'] ); ?>" />
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_office_phone' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-office-phone" class="amsteam-field-label"><?php esc_html_e( 'Office Phone', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-office-phone" name="office_phone" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['office_phone'] ); ?>" />
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_website' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-website" class="amsteam-field-label"><?php esc_html_e( 'Website URL', 'amsteam-car-moto-stock' ); ?></label>
						<input type="url" id="amsteam-prof-website" name="website" class="amsteam-input" value="<?php echo esc_url( (string) $amsteam_profile['website'] ); ?>" />
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_whatsapp' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-whatsapp" class="amsteam-field-label"><?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-whatsapp" name="whatsapp" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['whatsapp'] ); ?>" />
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_telegram' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-telegram" class="amsteam-field-label"><?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-telegram" name="telegram" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['telegram'] ); ?>" />
					</div>
				<?php endif; ?>

				<?php if ( ! amsteam_is_field_hidden( 'user_field_skype' ) ) : ?>
					<div class="amsteam-form-group">
						<label for="amsteam-prof-skype" class="amsteam-field-label"><?php esc_html_e( 'Skype', 'amsteam-car-moto-stock' ); ?></label>
						<input type="text" id="amsteam-prof-skype" name="skype" class="amsteam-input" value="<?php echo esc_attr( (string) $amsteam_profile['skype'] ); ?>" />
					</div>
				<?php endif; ?>
			</div>

			<?php if ( ! amsteam_is_field_hidden( 'user_field_socials' ) ) : ?>
				<h4 class="amsteam-profile-subhead"><?php esc_html_e( 'Social Networks', 'amsteam-car-moto-stock' ); ?></h4>
				<div class="amsteam-profile-grid-2">
					<div class="amsteam-form-group">
						<label for="amsteam-prof-facebook" class="amsteam-field-label"><?php esc_html_e( 'Facebook URL', 'amsteam-car-moto-stock' ); ?></label>
						<input type="url" id="amsteam-prof-facebook" name="facebook" class="amsteam-input" value="<?php echo esc_url( (string) $amsteam_profile['facebook'] ); ?>" />
					</div>

					<div class="amsteam-form-group">
						<label for="amsteam-prof-twitter" class="amsteam-field-label"><?php esc_html_e( 'X (Twitter) URL', 'amsteam-car-moto-stock' ); ?></label>
						<input type="url" id="amsteam-prof-twitter" name="twitter" class="amsteam-input" value="<?php echo esc_url( (string) $amsteam_profile['twitter'] ); ?>" />
					</div>

					<div class="amsteam-form-group">
						<label for="amsteam-prof-instagram" class="amsteam-field-label"><?php esc_html_e( 'Instagram URL', 'amsteam-car-moto-stock' ); ?></label>
						<input type="url" id="amsteam-prof-instagram" name="instagram" class="amsteam-input" value="<?php echo esc_url( (string) $amsteam_profile['instagram'] ); ?>" />
					</div>

					<div class="amsteam-form-group">
						<label for="amsteam-prof-linkedin" class="amsteam-field-label"><?php esc_html_e( 'LinkedIn URL', 'amsteam-car-moto-stock' ); ?></label>
						<input type="url" id="amsteam-prof-linkedin" name="linkedin" class="amsteam-input" value="<?php echo esc_url( (string) $amsteam_profile['linkedin'] ); ?>" />
					</div>

					<div class="amsteam-form-group">
						<label for="amsteam-prof-youtube" class="amsteam-field-label"><?php esc_html_e( 'YouTube URL', 'amsteam-car-moto-stock' ); ?></label>
						<input type="url" id="amsteam-prof-youtube" name="youtube" class="amsteam-input" value="<?php echo esc_url( (string) $amsteam_profile['youtube'] ); ?>" />
					</div>

					<div class="amsteam-form-group">
						<label for="amsteam-prof-tiktok" class="amsteam-field-label"><?php esc_html_e( 'TikTok URL', 'amsteam-car-moto-stock' ); ?></label>
						<input type="url" id="amsteam-prof-tiktok" name="tiktok" class="amsteam-input" value="<?php echo esc_url( (string) $amsteam_profile['tiktok'] ); ?>" />
					</div>
				</div>
			<?php endif; ?>

			<button type="submit" class="amsteam-btn amsteam-btn-primary">
				<?php esc_html_e( 'Save Profile Changes', 'amsteam-car-moto-stock' ); ?>
			</button>
			<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
		</form>

		<!-- Change Password Card -->
		<form id="amsteam-password-form" class="amsteam-account-card" method="post" action="" novalidate="novalidate">
			<h3><?php esc_html_e( 'Change Password', 'amsteam-car-moto-stock' ); ?></h3>
			<?php wp_nonce_field( 'amsteam_change_password', 'amsteam_password_nonce' ); ?>

			<div class="amsteam-profile-grid-2">
				<div class="amsteam-form-group">
					<label for="amsteam-pass-current" class="amsteam-field-label"><?php esc_html_e( 'Current Password *', 'amsteam-car-moto-stock' ); ?></label>
					<input type="password" id="amsteam-pass-current" name="current_password" class="amsteam-input" autocomplete="current-password" required="required" />
				</div>

				<div class="amsteam-form-group">
					<label for="amsteam-pass-new" class="amsteam-field-label"><?php esc_html_e( 'New Password *', 'amsteam-car-moto-stock' ); ?></label>
					<input type="password" id="amsteam-pass-new" name="new_password" class="amsteam-input" autocomplete="new-password" minlength="6" required="required" />
				</div>

				<div class="amsteam-form-group">
					<label for="amsteam-pass-confirm" class="amsteam-field-label"><?php esc_html_e( 'Confirm New Password *', 'amsteam-car-moto-stock' ); ?></label>
					<input type="password" id="amsteam-pass-confirm" name="confirm_password" class="amsteam-input" autocomplete="new-password" minlength="6" required="required" />
				</div>
			</div>

			<button type="submit" class="amsteam-btn amsteam-btn-primary">
				<?php esc_html_e( 'Update Password', 'amsteam-car-moto-stock' ); ?>
			</button>
			<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
		</form>
	</div>
</div>
