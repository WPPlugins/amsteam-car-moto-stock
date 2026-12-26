<?php
/**
 * Vehicle Submission Wizard Step: Media (Gallery, Attachments, Video & 360°).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/section-media.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_step_index = isset( $args['step_index'] ) ? absint( $args['step_index'] ) : 6;
$amsteam_step_key   = isset( $args['step_key'] ) ? sanitize_key( (string) $args['step_key'] ) : 'media';
$amsteam_car_id     = isset( $args['car_id'] ) ? absint( $args['car_id'] ) : 0;
$amsteam_is_edit    = ! empty( $args['is_edit'] );
$amsteam_data       = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_sections   = amsteam_get_option( 'submission_form_sections', array() );

$amsteam_media_blocks = array(
	'gallery'     => 'submit-car/media-gallery.php',
	'attachments' => 'submit-car/media-attachments.php',
	'video_360'   => 'submit-car/media-video.php',
);
?>
<div class="amsteam-account-card amsteam-wizard-panel" data-step-index="<?php echo esc_attr( (string) $amsteam_step_index ); ?>" data-step-key="<?php echo esc_attr( $amsteam_step_key ); ?>">
	<h3><?php esc_html_e( 'Media: Photos, Documents & Video', 'amsteam-car-moto-stock' ); ?></h3>

	<?php foreach ( $amsteam_media_blocks as $amsteam_block_key => $amsteam_tpl ) : ?>
		<?php
		if ( is_array( $amsteam_sections ) && isset( $amsteam_sections[ $amsteam_block_key ] ) && '1' !== (string) $amsteam_sections[ $amsteam_block_key ] ) {
			continue;
		}
		amsteam_get_template(
			$amsteam_tpl,
			array(
				'car_id'  => $amsteam_car_id,
				'is_edit' => $amsteam_is_edit,
				'data'    => $amsteam_data,
			)
		);
		?>
	<?php endforeach; ?>
</div>
