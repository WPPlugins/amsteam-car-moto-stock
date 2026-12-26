<?php
/**
 * Save Search & New Arrivals Subscription modal template.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/global/save-search-modal.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/global
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_user_email = isset( $args['user_email'] ) ? (string) $args['user_email'] : '';
?>
<div id="amsteam-save-search-modal" class="amsteam-modal" role="dialog" aria-modal="true" aria-labelledby="amsteam-save-search-modal-title" hidden>
	<div class="amsteam-modal-backdrop" data-amsteam-modal-close></div>

	<div class="amsteam-modal-dialog">
		<div class="amsteam-modal-header">
			<h3 id="amsteam-save-search-modal-title" class="amsteam-modal-title">
				<?php esc_html_e( 'Save Search & Email Alerts', 'amsteam-car-moto-stock' ); ?>
			</h3>
			<button type="button" class="amsteam-modal-close" data-amsteam-modal-close aria-label="<?php esc_attr_e( 'Close', 'amsteam-car-moto-stock' ); ?>">
				&times;
			</button>
		</div>

		<form id="amsteam-save-search-form" class="amsteam-modal-body" method="post" action="" novalidate="novalidate">
			<?php wp_nonce_field( 'amsteam_save_search', 'amsteam_save_search_nonce' ); ?>

			<div class="amsteam-form-group amsteam-hp-field" aria-hidden="true">
				<input type="text" name="amsteam_website_hp" value="" tabindex="-1" autocomplete="off" />
			</div>

			<p class="amsteam-modal-desc">
				<?php esc_html_e( 'Receive daily email notifications when newly listed vehicles match your search criteria.', 'amsteam-car-moto-stock' ); ?>
			</p>

			<div class="amsteam-form-group">
				<label for="amsteam-ss-title" class="amsteam-search-label">
					<?php esc_html_e( 'Search Name', 'amsteam-car-moto-stock' ); ?>
				</label>
				<input type="text"
					id="amsteam-ss-title"
					name="title"
					class="amsteam-input"
					maxlength="250"
					placeholder="<?php esc_attr_e( 'e.g., SUV 2020–2024', 'amsteam-car-moto-stock' ); ?>"
					required="required" />
			</div>

			<div class="amsteam-form-group">
				<label for="amsteam-ss-email" class="amsteam-search-label">
					<?php esc_html_e( 'Email Address *', 'amsteam-car-moto-stock' ); ?>
				</label>
				<input type="email"
					id="amsteam-ss-email"
					name="email"
					class="amsteam-input"
					value="<?php echo esc_attr( $amsteam_user_email ); ?>"
					placeholder="<?php esc_attr_e( 'you@example.com', 'amsteam-car-moto-stock' ); ?>"
					required="required" />
			</div>

			<div class="amsteam-form-group amsteam-ss-all-wrap">
				<label class="amsteam-search-checkbox">
					<input type="checkbox" id="amsteam-ss-subscribe-all" name="subscribe_all" value="1" />
					<span><?php esc_html_e( 'Subscribe to all new vehicle arrivals (ignore search filters)', 'amsteam-car-moto-stock' ); ?></span>
				</label>
			</div>

			<div class="amsteam-modal-footer">
				<button type="button" class="amsteam-btn amsteam-btn-outline" data-amsteam-modal-close>
					<?php esc_html_e( 'Cancel', 'amsteam-car-moto-stock' ); ?>
				</button>
				<button type="submit" class="amsteam-btn amsteam-btn-primary">
					<?php esc_html_e( 'Save & Subscribe', 'amsteam-car-moto-stock' ); ?>
				</button>
			</div>

			<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
		</form>
	</div>
</div>
