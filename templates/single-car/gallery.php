<?php
/**
 * Single vehicle gallery, video, and 360 virtual tour.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/gallery.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id     = get_the_ID();
$amsteam_prefix     = AMSTEAM_METABOX_PREFIX;
$amsteam_image_ids  = amsteam_get_car_gallery_ids( $amsteam_car_id );
$amsteam_video_url  = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_video_url', true );
$amsteam_video_file = absint( get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_video_file', true ) );
$amsteam_mp4_url    = $amsteam_video_file > 0 ? (string) wp_get_attachment_url( $amsteam_video_file ) : '';
$amsteam_has_video  = '' !== $amsteam_video_url || '' !== $amsteam_mp4_url;

$amsteam_tour_type  = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_virtual_tour_type', true );
$amsteam_img_360_id = absint( get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_image_360', true ) );
$amsteam_img_360    = $amsteam_img_360_id > 0 ? (string) wp_get_attachment_image_url( $amsteam_img_360_id, 'full' ) : '';
$amsteam_tour_embed = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_virtual_tour', true );
$amsteam_has_360    = ( 'embed' === $amsteam_tour_type && '' !== $amsteam_tour_embed ) || '' !== $amsteam_img_360;

if ( ! empty( $amsteam_image_ids ) ) {
	wp_enqueue_style( 'swiper' );
	wp_enqueue_style( 'glightbox' );
	wp_enqueue_script( 'swiper' );
	wp_enqueue_script( 'glightbox' );
}
?>
<div class="amsteam-single-gallery-wrap">
	<?php if ( $amsteam_has_video || $amsteam_has_360 ) : ?>
		<div class="amsteam-media-tabs" role="tablist">
			<button type="button" class="amsteam-media-tab is-active" data-media-target="photos" role="tab" aria-selected="true">
				<?php esc_html_e( 'Photos', 'amsteam-car-moto-stock' ); ?>
			</button>
			<?php if ( $amsteam_has_video ) : ?>
				<button type="button" class="amsteam-media-tab" data-media-target="video" role="tab" aria-selected="false">
					<?php esc_html_e( 'Video', 'amsteam-car-moto-stock' ); ?>
				</button>
			<?php endif; ?>
			<?php if ( $amsteam_has_360 ) : ?>
				<button type="button" class="amsteam-media-tab" data-media-target="tour360" role="tab" aria-selected="false">
					<?php esc_html_e( '360° Tour', 'amsteam-car-moto-stock' ); ?>
				</button>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="amsteam-media-panel is-active" data-media-panel="photos">
		<?php if ( ! empty( $amsteam_image_ids ) ) : ?>
			<div class="swiper amsteam-car-gallery-main">
				<div class="swiper-wrapper">
					<?php foreach ( $amsteam_image_ids as $amsteam_img_id ) : ?>
						<?php
						$amsteam_large_url = wp_get_attachment_image_url( $amsteam_img_id, 'large' );
						$amsteam_full_url  = wp_get_attachment_image_url( $amsteam_img_id, 'full' );
						if ( ! $amsteam_large_url ) {
							continue;
						}
						?>
						<div class="swiper-slide">
							<a href="<?php echo esc_url( $amsteam_full_url ? $amsteam_full_url : $amsteam_large_url ); ?>" class="amsteam-lightbox-item" data-gallery="amsteam-car-<?php echo esc_attr( (string) $amsteam_car_id ); ?>">
								<img src="<?php echo esc_url( $amsteam_large_url ); ?>" alt="<?php the_title_attribute(); ?>" />
							</a>
						</div>
					<?php endforeach; ?>
				</div>
				<?php if ( count( $amsteam_image_ids ) > 1 ) : ?>
					<div class="swiper-button-prev"></div>
					<div class="swiper-button-next"></div>
				<?php endif; ?>
			</div>

			<?php if ( count( $amsteam_image_ids ) > 1 ) : ?>
				<div class="swiper amsteam-car-gallery-thumbs">
					<div class="swiper-wrapper">
						<?php foreach ( $amsteam_image_ids as $amsteam_img_id ) : ?>
							<?php $amsteam_thumb_url = wp_get_attachment_image_url( $amsteam_img_id, 'thumbnail' ); ?>
							<?php if ( $amsteam_thumb_url ) : ?>
								<div class="swiper-slide">
									<img src="<?php echo esc_url( $amsteam_thumb_url ); ?>" alt="" loading="lazy" />
								</div>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		<?php else : ?>
			<div class="amsteam-car-gallery-placeholder">
				<img src="<?php echo esc_url( amsteam_get_default_vehicle_image_url() ); ?>" alt="<?php the_title_attribute(); ?>" />
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $amsteam_has_video ) : ?>
		<div class="amsteam-media-panel" data-media-panel="video" hidden>
			<?php if ( '' !== $amsteam_mp4_url ) : ?>
				<video class="amsteam-car-video-player" controls preload="metadata">
					<source src="<?php echo esc_url( $amsteam_mp4_url ); ?>" type="video/mp4" />
				</video>
			<?php elseif ( '' !== $amsteam_video_url ) : ?>
				<div class="amsteam-responsive-embed">
					<?php
					$amsteam_oembed = wp_oembed_get( $amsteam_video_url );
					if ( $amsteam_oembed ) {
						echo wp_kses( $amsteam_oembed, amsteam_get_allowed_embed_html() );
					} else {
						printf(
							'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
							esc_url( $amsteam_video_url ),
							esc_html__( 'Watch Video', 'amsteam-car-moto-stock' )
						);
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $amsteam_has_360 ) : ?>
		<div class="amsteam-media-panel" data-media-panel="tour360" hidden>
			<?php if ( 'embed' === $amsteam_tour_type && '' !== $amsteam_tour_embed ) : ?>
				<div class="amsteam-responsive-embed">
					<?php
					if ( wp_http_validate_url( trim( $amsteam_tour_embed ) ) ) {
						printf(
							'<iframe src="%1$s" title="%2$s" loading="lazy" allowfullscreen></iframe>',
							esc_url( trim( $amsteam_tour_embed ) ),
							esc_attr__( '360° Virtual Tour', 'amsteam-car-moto-stock' )
						);
					} else {
						echo wp_kses( $amsteam_tour_embed, amsteam_get_allowed_embed_html() );
					}
					?>
				</div>
			<?php elseif ( '' !== $amsteam_img_360 ) : ?>
				<div class="amsteam-car-gallery-placeholder">
					<img src="<?php echo esc_url( $amsteam_img_360 ); ?>" alt="<?php esc_attr_e( '360° Panorama', 'amsteam-car-moto-stock' ); ?>" />
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
