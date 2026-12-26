<?php
/**
 * Front-end Vehicle Submission & Editing multi-step wizard template ([amsteam_submit_car]).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/form.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id  = isset( $args['car_id'] ) ? absint( $args['car_id'] ) : 0;
$amsteam_is_edit = ! empty( $args['is_edit'] );
$amsteam_data    = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();

$amsteam_default_sections = array(
	'basic_info'   => '1',
	'tech_data'    => '1',
	'features'     => '1',
	'price'        => '1',
	'location'     => '1',
	'gallery'      => '1',
	'attachments'  => '1',
	'video_360'    => '1',
	'contact_info' => '1',
);

$amsteam_sections = amsteam_get_option( 'submission_form_sections', $amsteam_default_sections );
if ( ! is_array( $amsteam_sections ) || empty( $amsteam_sections ) ) {
	$amsteam_sections = $amsteam_default_sections;
}

$amsteam_section_registry = array(
	'basic_info'   => array(
		'label'    => __( 'Basic Info', 'amsteam-car-moto-stock' ),
		'template' => 'submit-car/section-basic.php',
	),
	'tech_data'    => array(
		'label'    => __( 'Technical Data', 'amsteam-car-moto-stock' ),
		'template' => 'submit-car/section-tech.php',
	),
	'features'     => array(
		'label'    => __( 'Features', 'amsteam-car-moto-stock' ),
		'template' => 'submit-car/section-features.php',
	),
	'price'        => array(
		'label'    => __( 'Price', 'amsteam-car-moto-stock' ),
		'template' => 'submit-car/section-price.php',
	),
	'location'     => array(
		'label'    => __( 'Location', 'amsteam-car-moto-stock' ),
		'template' => 'submit-car/section-location.php',
	),
	'media'        => array(
		'label'    => __( 'Media', 'amsteam-car-moto-stock' ),
		'template' => 'submit-car/section-media.php',
	),
	'contact_info' => array(
		'label'    => __( 'Contact Info', 'amsteam-car-moto-stock' ),
		'template' => 'submit-car/section-contact.php',
	),
);

$amsteam_active_steps = array(
	'title_description' => array(
		'label'    => __( 'Title & Description', 'amsteam-car-moto-stock' ),
		'template' => '',
	),
);

$amsteam_media_keys  = array( 'gallery', 'attachments', 'video_360' );
$amsteam_media_added = false;

foreach ( $amsteam_sections as $amsteam_sec_key => $amsteam_sec_enabled ) {
	$amsteam_clean_key = sanitize_key( (string) $amsteam_sec_key );
	if ( '1' !== (string) $amsteam_sec_enabled ) {
		continue;
	}
	if ( in_array( $amsteam_clean_key, $amsteam_media_keys, true ) ) {
		if ( ! $amsteam_media_added ) {
			$amsteam_active_steps['media'] = $amsteam_section_registry['media'];
			$amsteam_media_added           = true;
		}
		continue;
	}
	if ( isset( $amsteam_section_registry[ $amsteam_clean_key ] ) ) {
		$amsteam_active_steps[ $amsteam_clean_key ] = $amsteam_section_registry[ $amsteam_clean_key ];
	}
}
?>
<div class="amsteam-submit-car-wrap">
	<div class="amsteam-account-header-bar">
		<div>
			<h2 class="amsteam-account-page-title">
				<?php $amsteam_is_edit ? esc_html_e( 'Edit Vehicle', 'amsteam-car-moto-stock' ) : esc_html_e( 'Submit New Vehicle', 'amsteam-car-moto-stock' ); ?>
			</h2>
			<p class="amsteam-account-page-subtitle">
				<?php esc_html_e( 'Complete the steps below to publish your vehicle listing.', 'amsteam-car-moto-stock' ); ?>
			</p>
		</div>
	</div>

		<!-- Chevron Stepper Navigation -->
		<ol class="amsteam-wizard-steps" role="tablist">
			<?php $amsteam_step_index = 0; ?>
			<?php foreach ( $amsteam_active_steps as $amsteam_step_key => $amsteam_step_meta ) : ?>
				<?php $amsteam_is_first = ( 0 === $amsteam_step_index ); ?>
				<li class="amsteam-wizard-step<?php echo $amsteam_is_first ? ' is-active is-completed' : ''; ?>"
					data-step-index="<?php echo esc_attr( (string) $amsteam_step_index ); ?>"
					data-step-key="<?php echo esc_attr( $amsteam_step_key ); ?>">
					<button type="button"
						class="amsteam-wizard-step-btn"
						<?php echo $amsteam_is_first ? '' : 'disabled="disabled"'; ?>>
						<span><?php echo esc_html( $amsteam_step_meta['label'] ); ?></span>
					</button>
				</li>
				<?php ++$amsteam_step_index; ?>
			<?php endforeach; ?>
		</ol>

		<form id="amsteam-submit-car-form" class="amsteam-submit-car-form" method="post" action="" novalidate="novalidate">
			<?php wp_nonce_field( 'amsteam_submit_car_action', 'amsteam_submit_car_nonce' ); ?>
			<input type="hidden" name="car_id" value="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" />

			<div class="amsteam-form-group amsteam-hp-field" aria-hidden="true">
				<input type="text" name="amsteam_website_hp" value="" tabindex="-1" autocomplete="off" />
			</div>

			<!-- Step 0: Title & Description -->
			<div class="amsteam-account-card amsteam-wizard-panel is-active" data-step-index="0" data-step-key="title_description">
				<h3><?php esc_html_e( 'Title & Description', 'amsteam-car-moto-stock' ); ?></h3>

				<div class="amsteam-form-group">
					<label for="amsteam-car-title" class="amsteam-field-label">
						<?php esc_html_e( 'Vehicle Title *', 'amsteam-car-moto-stock' ); ?>
					</label>
					<input type="text"
						id="amsteam-car-title"
						name="car_title"
						class="amsteam-input"
						value="<?php echo esc_attr( (string) ( $amsteam_data['title'] ?? '' ) ); ?>"
						placeholder="<?php esc_attr_e( 'e.g., 2022 BMW X5 xDrive40i M Sport', 'amsteam-car-moto-stock' ); ?>"
						required="required" />
				</div>

				<div class="amsteam-form-group">
					<label for="amsteam-car-description" class="amsteam-field-label">
						<?php esc_html_e( 'Description', 'amsteam-car-moto-stock' ); ?>
					</label>
					<?php
					wp_editor(
						(string) ( $amsteam_data['description'] ?? '' ),
						'amsteam-car-description',
						array(
							'textarea_name' => 'car_description',
							'textarea_rows' => 7,
							'media_buttons' => false,
							'quicktags'     => false,
							'teeny'         => true,
							'tinymce'       => array(
								'toolbar1' => 'bold,italic,underline,bullist,numlist,undo,redo',
								'toolbar2' => '',
							),
						)
					);
					?>
				</div>
			</div>

			<!-- Dynamic Wizard Panels -->
			<?php $amsteam_panel_index = 1; ?>
			<?php foreach ( $amsteam_active_steps as $amsteam_step_key => $amsteam_step_meta ) : ?>
				<?php
				if ( 'title_description' === $amsteam_step_key || '' === $amsteam_step_meta['template'] ) {
					continue;
				}
				amsteam_get_template(
					$amsteam_step_meta['template'],
					array(
						'step_index' => $amsteam_panel_index,
						'step_key'   => $amsteam_step_key,
						'car_id'     => $amsteam_car_id,
						'is_edit'    => $amsteam_is_edit,
						'data'       => $amsteam_data,
					)
				);
				++$amsteam_panel_index;
				?>
			<?php endforeach; ?>

			<!-- Wizard Navigation Buttons -->
			<div class="amsteam-wizard-footer">
				<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-wizard-prev">
					&larr; <?php esc_html_e( 'Previous', 'amsteam-car-moto-stock' ); ?>
				</button>
				<button type="button" class="amsteam-btn amsteam-btn-primary amsteam-wizard-next">
					<?php esc_html_e( 'Next', 'amsteam-car-moto-stock' ); ?> &rarr;
				</button>
				<button type="submit" class="amsteam-btn amsteam-btn-primary amsteam-submit-car-btn">
					<?php $amsteam_is_edit ? esc_html_e( 'Save Changes', 'amsteam-car-moto-stock' ) : esc_html_e( 'Submit Vehicle', 'amsteam-car-moto-stock' ); ?>
				</button>
			</div>

					<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
	</form>
</div>

