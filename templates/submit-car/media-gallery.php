<?php
/**
 * Vehicle Submission Media Sub-template: Photo Gallery & Cover Selection.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/media-gallery.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_data     = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta     = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();
$amsteam_thumb_id = isset( $amsteam_data['thumbnail_id'] ) ? absint( $amsteam_data['thumbnail_id'] ) : 0;

$amsteam_raw_gallery = $amsteam_data['gallery'] ?? ( $amsteam_meta['car_gallery_ids'] ?? array() );
if ( is_string( $amsteam_raw_gallery ) ) {
	$amsteam_raw_gallery = array_filter( array_map( 'absint', explode( ',', $amsteam_raw_gallery ) ) );
} elseif ( is_array( $amsteam_raw_gallery ) ) {
	$amsteam_raw_gallery = array_filter( array_map( 'absint', $amsteam_raw_gallery ) );
} else {
	$amsteam_raw_gallery = array();
}

if ( $amsteam_thumb_id > 0 && ! in_array( $amsteam_thumb_id, $amsteam_raw_gallery, true ) ) {
	array_unshift( $amsteam_raw_gallery, $amsteam_thumb_id );
}
if ( 0 === $amsteam_thumb_id && ! empty( $amsteam_raw_gallery ) ) {
	$amsteam_thumb_id = (int) reset( $amsteam_raw_gallery );
}

$amsteam_user_id    = get_current_user_id();
$amsteam_max_images = class_exists( 'Amsteam_Packages' )
	? absint( Amsteam_Packages::get_user_max_images( $amsteam_user_id ) )
	: absint( amsteam_get_option( 'max_gallery_images', 15 ) );
?>
<div class="amsteam-media-subblock" data-media-type="gallery">
	<div class="amsteam-section-head-row">
		<h4 class="amsteam-sub-heading"><?php esc_html_e( 'Photo Gallery*', 'amsteam-car-moto-stock' ); ?></h4>
		<span class="amsteam-muted-note" id="amsteam-gallery-counter" data-max="<?php echo esc_attr( (string) $amsteam_max_images ); ?>">
			<?php
			printf(
				/* translators: 1: uploaded photos count, 2: maximum allowed photos. */
				esc_html__( 'Photos: %1$d / %2$d', 'amsteam-car-moto-stock' ),
				count( $amsteam_raw_gallery ),
				(int) $amsteam_max_images
			);
			?>
		</span>
	</div>

	<div id="amsteam-gallery-dropzone" class="amsteam-upload-dropzone" role="button" tabindex="0">
		<input type="file"
			id="amsteam-gallery-input"
			class="amsteam-visually-hidden"
			accept="image/jpeg,image/png,image/webp"
			multiple="multiple" />
		<p class="amsteam-dropzone-title"><?php esc_html_e( 'Drag & drop vehicle photos here, or click to select files', 'amsteam-car-moto-stock' ); ?></p>
		<p class="amsteam-dropzone-hint"><?php esc_html_e( 'Supported formats: JPG, PNG, WebP. Click a photo star to set it as the main cover.', 'amsteam-car-moto-stock' ); ?></p>
	</div>

	<input type="hidden" id="amsteam-car-gallery-ids" name="car_gallery_ids" value="<?php echo esc_attr( implode( ',', $amsteam_raw_gallery ) ); ?>" />
	<input type="hidden" id="amsteam-car-thumbnail-id" name="car_thumbnail_id" value="<?php echo esc_attr( (string) $amsteam_thumb_id ); ?>" />

	<div id="amsteam-gallery-preview-grid" class="amsteam-gallery-preview-grid">
		<?php foreach ( $amsteam_raw_gallery as $amsteam_att_id ) : ?>
			<?php
			$amsteam_img_url = wp_get_attachment_image_url( $amsteam_att_id, 'medium' );
			if ( ! $amsteam_img_url ) {
				continue;
			}
			$amsteam_is_cover = ( $amsteam_att_id === $amsteam_thumb_id );
			?>
			<div class="amsteam-gallery-thumb-card<?php echo $amsteam_is_cover ? ' is-cover' : ''; ?>" data-attachment-id="<?php echo esc_attr( (string) $amsteam_att_id ); ?>">
				<img src="<?php echo esc_url( $amsteam_img_url ); ?>" alt="" loading="lazy" />
				<?php if ( $amsteam_is_cover ) : ?>
					<span class="amsteam-cover-badge"><?php esc_html_e( 'Cover', 'amsteam-car-moto-stock' ); ?></span>
				<?php endif; ?>
				<div class="amsteam-thumb-actions">
					<button type="button" class="amsteam-thumb-set-cover" title="<?php esc_attr_e( 'Set as Main Cover', 'amsteam-car-moto-stock' ); ?>">&#9733;</button>
					<button type="button" class="amsteam-thumb-remove" title="<?php esc_attr_e( 'Remove Photo', 'amsteam-car-moto-stock' ); ?>">&times;</button>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
