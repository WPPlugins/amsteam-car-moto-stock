<?php
/**
 * Vehicle Submission Wizard Step: Contact Information & Private Note.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/section-contact.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_step_index = isset( $args['step_index'] ) ? absint( $args['step_index'] ) : 7;
$amsteam_step_key   = isset( $args['step_key'] ) ? sanitize_key( (string) $args['step_key'] ) : 'contact_info';
$amsteam_data       = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta       = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();
$amsteam_default_cm = (string) amsteam_get_option( 'default_contact_display_mode', 'author_info' );
$amsteam_mode       = sanitize_key( (string) ( $amsteam_meta['car_agent_display_option'] ?? $amsteam_default_cm ) );

if ( ! in_array( $amsteam_mode, array( 'author_info', 'other_info', 'no_info' ), true ) ) {
	$amsteam_mode = 'author_info';
}

$amsteam_user       = wp_get_current_user();
$amsteam_is_other   = ( 'other_info' === $amsteam_mode );
$amsteam_other_name = (string) ( $amsteam_meta['car_other_contact_name'] ?? $amsteam_user->display_name );
$amsteam_other_mail = (string) ( $amsteam_meta['car_other_contact_mail'] ?? $amsteam_user->user_email );
?>
<div class="amsteam-account-card amsteam-wizard-panel" data-step-index="<?php echo esc_attr( (string) $amsteam_step_index ); ?>" data-step-key="<?php echo esc_attr( $amsteam_step_key ); ?>">
	<h3><?php esc_html_e( 'Contact Information & Private Note', 'amsteam-car-moto-stock' ); ?></h3>

	<div class="amsteam-form-group">
		<span class="amsteam-field-label"><?php esc_html_e( 'Seller Contact Display Mode', 'amsteam-car-moto-stock' ); ?></span>
		<div class="amsteam-contact-mode-options">
			<label class="amsteam-checkbox-card">
				<input type="radio"
					name="car_agent_display_option"
					value="author_info"
					<?php checked( $amsteam_mode, 'author_info' ); ?> />
				<span><?php esc_html_e( 'Use My Profile / Manager Information', 'amsteam-car-moto-stock' ); ?></span>
			</label>

			<label class="amsteam-checkbox-card">
				<input type="radio"
					name="car_agent_display_option"
					value="other_info"
					<?php checked( $amsteam_mode, 'other_info' ); ?> />
				<span><?php esc_html_e( 'Enter Custom Contact Details for This Vehicle', 'amsteam-car-moto-stock' ); ?></span>
			</label>

			<label class="amsteam-checkbox-card">
				<input type="radio"
					name="car_agent_display_option"
					value="no_info"
					<?php checked( $amsteam_mode, 'no_info' ); ?> />
				<span><?php esc_html_e( 'Hide Contact Card (Use Inquiry Form Only)', 'amsteam-car-moto-stock' ); ?></span>
			</label>
		</div>
	</div>

	<div id="amsteam-custom-contact-fields" class="amsteam-form-grid amsteam-form-grid-3"<?php echo $amsteam_is_other ? '' : ' hidden="hidden"'; ?>>
		<div class="amsteam-form-group">
			<label for="amsteam-field-car_other_contact_name" class="amsteam-field-label">
				<?php esc_html_e( 'Contact Name', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="text"
				id="amsteam-field-car_other_contact_name"
				name="car_other_contact_name"
				class="amsteam-input"
				value="<?php echo esc_attr( $amsteam_other_name ); ?>" />
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_other_contact_phone" class="amsteam-field-label">
				<?php esc_html_e( 'Phone Number', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="text"
				id="amsteam-field-car_other_contact_phone"
				name="car_other_contact_phone"
				class="amsteam-input"
				value="<?php echo esc_attr( (string) ( $amsteam_meta['car_other_contact_phone'] ?? '' ) ); ?>"
				placeholder="+7 (999) 000-00-00" />
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_other_contact_mail" class="amsteam-field-label">
				<?php esc_html_e( 'Contact Email', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="email"
				id="amsteam-field-car_other_contact_mail"
				name="car_other_contact_mail"
				class="amsteam-input"
				value="<?php echo esc_attr( $amsteam_other_mail ); ?>" />
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_other_contact_whatsapp" class="amsteam-field-label">
				<?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="text"
				id="amsteam-field-car_other_contact_whatsapp"
				name="car_other_contact_whatsapp"
				class="amsteam-input"
				value="<?php echo esc_attr( (string) ( $amsteam_meta['car_other_contact_whatsapp'] ?? '' ) ); ?>"
				placeholder="+79990000000" />
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_other_contact_telegram" class="amsteam-field-label">
				<?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="text"
				id="amsteam-field-car_other_contact_telegram"
				name="car_other_contact_telegram"
				class="amsteam-input"
				value="<?php echo esc_attr( (string) ( $amsteam_meta['car_other_contact_telegram'] ?? '' ) ); ?>"
				placeholder="@username or phone" />
		</div>
	</div>

	<h4 class="amsteam-sub-heading"><?php esc_html_e( 'Private Note (Only visible to you & admins)', 'amsteam-car-moto-stock' ); ?></h4>
	<div class="amsteam-form-group">
		<label for="amsteam-field-car_private_note" class="amsteam-field-label">
			<?php esc_html_e( 'Internal Note', 'amsteam-car-moto-stock' ); ?>
		</label>
		<textarea id="amsteam-field-car_private_note"
			name="car_private_note"
			rows="3"
			class="amsteam-input"
			placeholder="<?php esc_attr_e( 'Personal notes, purchase price, or reminders (never shown publicly)...', 'amsteam-car-moto-stock' ); ?>"><?php echo esc_textarea( (string) ( $amsteam_meta['car_private_note'] ?? '' ) ); ?></textarea>
	</div>
</div>
