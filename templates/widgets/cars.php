<?php
/**
 * Widget template: Vehicles List.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/widgets/cars.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_ids    = isset( $args['car_ids'] ) && is_array( $args['car_ids'] ) ? array_map( 'absint', $args['car_ids'] ) : array();
$amsteam_show_price = ! empty( $args['show_price'] );
$amsteam_show_meta  = ! empty( $args['show_meta'] );

if ( empty( $amsteam_car_ids ) ) {
	return;
}

$amsteam_prefix      = AMSTEAM_METABOX_PREFIX;
$amsteam_default_img = amsteam_get_default_vehicle_image_url();
?>
<ul class="amsteam-widget-cars-list">
	<?php foreach ( $amsteam_car_ids as $amsteam_car_id ) : ?>
		<?php
		if ( 'publish' !== get_post_status( $amsteam_car_id ) ) {
			continue;
		}
		$amsteam_thumb_url   = get_the_post_thumbnail_url( $amsteam_car_id, 'thumbnail' );
		$amsteam_img_url     = $amsteam_thumb_url ? $amsteam_thumb_url : $amsteam_default_img;
		$amsteam_is_featured = 1 === (int) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_featured', true );
		$amsteam_year        = trim( (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_year', true ) );
		$amsteam_mileage     = amsteam_is_field_hidden( 'mileage' ) ? '' : amsteam_get_car_mileage_html( $amsteam_car_id );
		?>
		<li class="amsteam-widget-car-item">
			<a href="<?php echo esc_url( (string) get_permalink( $amsteam_car_id ) ); ?>" class="amsteam-widget-car-thumb">
				<img src="<?php echo esc_url( $amsteam_img_url ); ?>" alt="<?php echo esc_attr( get_the_title( $amsteam_car_id ) ); ?>" loading="lazy" />
				<?php if ( $amsteam_is_featured ) : ?>
					<span class="amsteam-widget-car-badge"><?php esc_html_e( 'Featured', 'amsteam-car-moto-stock' ); ?></span>
				<?php endif; ?>
			</a>

			<div class="amsteam-widget-car-body">
				<h4 class="amsteam-widget-car-title">
					<a href="<?php echo esc_url( (string) get_permalink( $amsteam_car_id ) ); ?>">
						<?php echo esc_html( get_the_title( $amsteam_car_id ) ); ?>
					</a>
				</h4>

				<?php if ( $amsteam_show_meta && ( '' !== $amsteam_year || '' !== $amsteam_mileage ) ) : ?>
					<div class="amsteam-widget-car-meta">
						<?php if ( '' !== $amsteam_year ) : ?>
							<span><?php echo esc_html( $amsteam_year ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $amsteam_mileage ) : ?>
							<span><?php echo esc_html( $amsteam_mileage ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $amsteam_show_price ) : ?>
					<div class="amsteam-widget-car-price">
						<?php echo wp_kses_post( amsteam_get_car_price_html( $amsteam_car_id ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</li>
	<?php endforeach; ?>
</ul>
