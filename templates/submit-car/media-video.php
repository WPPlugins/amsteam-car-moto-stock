<?php
/**
 * Vehicle Submission Media Sub-template: Video & 360° Virtual Tour.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/media-video.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_data    = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta    = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();
$amsteam_img_360 = absint( $amsteam_meta['car_image_360'] ?? 0 );
$amsteam_360_src = $amsteam_img_360 > 0 ? wp_get_attachment_image_url( $amsteam_img_360, 'medium' ) : '';
?>
<div class="amsteam-media-subblock" data-media-type="video_360">
	<h4 class="amsteam-sub-heading"><?php esc_html_e( 'Video & 360° Virtual Tour (Optional)', 'amsteam-car-moto-stock' ); ?></h4>

	<div class="amsteam-form-grid amsteam-form-grid-2">
		<div class="amsteam-form-group">
			<label for="amsteam-field-car_video_url" class="amsteam-field-label">
				<?php esc_html_e( 'Video URL (YouTube or Vimeo)', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="url"
				id="amsteam-field-car_video_url"
				name="car_video_url"
				class="amsteam-input"
				value="<?php echo esc_url( (string) ( $amsteam_meta['car_video_url'] ?? '' ) ); ?>"
				placeholder="https://youtube.com..." />
		</div>

		<div class="amsteam-form-group">
			<label for="amsteam-field-car_virtual_tour" class="amsteam-field-label">
				<?php esc_html_e( '360° Virtual Tour Embed URL', 'amsteam-car-moto-stock' ); ?>
			</label>
			<input type="url"
				id="amsteam-field-car_virtual_tour"
				name="car_virtual_tour"
				class="amsteam-input"
				value="<?php echo esc_url( (string) ( $amsteam_meta['car_virtual_tour'] ?? '' ) ); ?>"
				placeholder="https://kuula.co..." />
		</div>
	</div>

	<div class="amsteam-form-group">
		<span class="amsteam-field-label"><?php esc_html_e( 'Or Upload 360° Panoramic Photo', 'amsteam-car-moto-stock' ); ?></span>

		<div id="amsteam-360-dropzone" class="amsteam-upload-dropzone amsteam-dropzone-compact" role="button" tabindex="0">
			<input type="file"
				id="amsteam-360-input"
				class="amsteam-visually-hidden"
				accept="image/jpeg,image/png,image/webp" />
			<p class="amsteam-dropzone-title"><?php esc_html_e( 'Drag & drop 360° panorama image here, or click to select', 'amsteam-car-moto-stock' ); ?></p>
			<p class="amsteam-dropzone-hint"><?php esc_html_e( 'Equirectangular JPG, PNG or WebP image.', 'amsteam-car-moto-stock' ); ?></p>
		</div>

		<input type="hidden" id="amsteam-car-360-image-id" name="car_image_360" value="<?php echo esc_attr( (string) $amsteam_img_360 ); ?>" />

		<div id="amsteam-360-preview-wrap" class="amsteam-360-preview-wrap"<?php echo '' === $amsteam_360_src ? ' hidden="hidden"' : ''; ?>>
			<?php if ( '' !== $amsteam_360_src ) : ?>
				<div class="amsteam-gallery-thumb-card" data-attachment-id="<?php echo esc_attr( (string) $amsteam_img_360 ); ?>">
					<img src="<?php echo esc_url( $amsteam_360_src ); ?>" alt="" />
					<div class="amsteam-thumb-actions">
						<button type="button" class="amsteam-360-remove" title="<?php esc_attr_e( 'Remove 360° Photo', 'amsteam-car-moto-stock' ); ?>">&times;</button>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
