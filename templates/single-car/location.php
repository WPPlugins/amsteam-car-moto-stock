<?php
/**
 * Single vehicle location map, taxonomy hierarchy, and directions.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/location.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 1 !== absint( amsteam_get_option( 'enable_vehicle_location', 1 ) ) ) {
	return;
}

$amsteam_car_id   = get_the_ID();
$amsteam_prefix   = AMSTEAM_METABOX_PREFIX;
$amsteam_address  = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_address', true );
$amsteam_zip      = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_zip', true );
$amsteam_location = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_map_location', true );

$amsteam_geo_taxes = array(
	'country'      => 'amsteam_car_country',
	'state'        => 'amsteam_car_state',
	'city'         => 'amsteam_car_city',
	'neighborhood' => 'amsteam_car_neighborhood',
);

$amsteam_geo_links = array();

foreach ( $amsteam_geo_taxes as $amsteam_field_key => $amsteam_tax_name ) {
	if ( amsteam_is_field_hidden( $amsteam_field_key ) ) {
		continue;
	}
	$amsteam_terms = get_the_terms( $amsteam_car_id, $amsteam_tax_name );
	if ( ! is_wp_error( $amsteam_terms ) && ! empty( $amsteam_terms ) ) {
		foreach ( $amsteam_terms as $amsteam_term ) {
			$amsteam_term_url = get_term_link( $amsteam_term );
			if ( ! is_wp_error( $amsteam_term_url ) ) {
				$amsteam_geo_links[] = sprintf(
					'<a href="%1$s">%2$s</a>',
					esc_url( $amsteam_term_url ),
					esc_html( $amsteam_term->name )
				);
			}
		}
	}
}

$amsteam_lat = '';
$amsteam_lng = '';
if ( '' !== $amsteam_location && false !== strpos( $amsteam_location, ',' ) ) {
	list( $amsteam_raw_lat, $amsteam_raw_lng ) = explode( ',', $amsteam_location, 2 );
	$amsteam_lat                               = trim( $amsteam_raw_lat );
	$amsteam_lng                               = trim( $amsteam_raw_lng );
}

$amsteam_map_enabled    = class_exists( 'Amsteam_Map' ) && Amsteam_Map::get_instance()->is_enabled();
$amsteam_has_coords     = $amsteam_map_enabled && is_numeric( $amsteam_lat ) && is_numeric( $amsteam_lng );
$amsteam_show_direction = 1 === absint( amsteam_get_option( 'enable_map_directions', 1 ) );

if ( '' === $amsteam_address && empty( $amsteam_geo_links ) && ! $amsteam_has_coords ) {
	return;
}
?>
<section class="amsteam-single-section amsteam-single-location">
	<h2 class="amsteam-section-title"><?php esc_html_e( 'Location', 'amsteam-car-moto-stock' ); ?></h2>

	<?php if ( ! empty( $amsteam_geo_links ) ) : ?>
		<p class="amsteam-location-taxonomy">
			<?php
			echo wp_kses(
				implode( ', ', $amsteam_geo_links ),
				array(
					'a' => array(
						'href' => true,
					),
				)
			);
			?>
		</p>
	<?php endif; ?>

	<?php if ( '' !== $amsteam_address || '' !== $amsteam_zip ) : ?>
		<p class="amsteam-location-address">
			<?php
			$amsteam_full_addr = trim( $amsteam_address . ( '' !== $amsteam_zip ? ', ' . $amsteam_zip : '' ), ', ' );
			echo esc_html( $amsteam_full_addr );
			?>
		</p>
	<?php endif; ?>

	<?php if ( $amsteam_has_coords ) : ?>
		<div class="amsteam-single-map-canvas"
			data-lat="<?php echo esc_attr( $amsteam_lat ); ?>"
			data-lng="<?php echo esc_attr( $amsteam_lng ); ?>"
			data-title="<?php the_title_attribute(); ?>">
		</div>

		<?php if ( $amsteam_show_direction ) : ?>
			<form class="amsteam-directions-form" data-dest-lat="<?php echo esc_attr( $amsteam_lat ); ?>" data-dest-lng="<?php echo esc_attr( $amsteam_lng ); ?>">
				<label for="amsteam-directions-origin" class="screen-reader-text"><?php esc_html_e( 'Your starting address', 'amsteam-car-moto-stock' ); ?></label>
				<input type="text" id="amsteam-directions-origin" class="amsteam-input amsteam-directions-input" placeholder="<?php esc_attr_e( 'Enter your address to get directions...', 'amsteam-car-moto-stock' ); ?>" />
				<button type="submit" class="amsteam-btn amsteam-btn-primary">
					<?php esc_html_e( 'Get Directions', 'amsteam-car-moto-stock' ); ?>
				</button>
			</form>
		<?php endif; ?>
	<?php endif; ?>
</section>
