<?php
/**
 * Single vehicle similar / related cars section.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/similar-cars.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 1 !== absint( amsteam_get_option( 'enable_similar_vehicles', 1 ) ) ) {
	return;
}

$amsteam_car_id = get_the_ID();
$amsteam_count  = absint( amsteam_get_option( 'similar_vehicles_count', 4 ) );
if ( $amsteam_count < 1 ) {
	$amsteam_count = 4;
}

$amsteam_match_by     = (string) amsteam_get_option( 'similar_vehicles_by', 'type_make' );
$amsteam_criteria_map = array(
	'type_make' => array( 'amsteam_car_type', 'amsteam_car_make' ),
	'make'      => array( 'amsteam_car_make' ),
	'type'      => array( 'amsteam_car_type' ),
	'body'      => array( 'amsteam_car_body' ),
);

$amsteam_taxonomies = isset( $amsteam_criteria_map[ $amsteam_match_by ] )
	? $amsteam_criteria_map[ $amsteam_match_by ]
	: array( 'amsteam_car_type', 'amsteam_car_make' );

$amsteam_related_ids = array();
foreach ( $amsteam_taxonomies as $amsteam_tax ) {
	$amsteam_term_ids = wp_get_object_terms( $amsteam_car_id, $amsteam_tax, array( 'fields' => 'ids' ) );
	if ( ! is_wp_error( $amsteam_term_ids ) && ! empty( $amsteam_term_ids ) ) {
		$amsteam_found_ids = get_objects_in_term( array_map( 'absint', $amsteam_term_ids ), $amsteam_tax );
		if ( ! is_wp_error( $amsteam_found_ids ) && ! empty( $amsteam_found_ids ) ) {
			$amsteam_related_ids = array_merge( $amsteam_related_ids, array_map( 'absint', $amsteam_found_ids ) );
		}
	}
}

$amsteam_related_ids = array_values( array_diff( array_unique( $amsteam_related_ids ), array( $amsteam_car_id ) ) );

if ( empty( $amsteam_related_ids ) ) {
	return;
}

$amsteam_similar_query = new WP_Query(
	array(
		'post_type'           => 'amsteam_car',
		'post_status'         => 'publish',
		'posts_per_page'      => $amsteam_count,
		'post__in'            => array_slice( $amsteam_related_ids, 0, $amsteam_count * 2 ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $amsteam_similar_query->have_posts() ) {
	return;
}
?>
<section class="amsteam-single-section amsteam-similar-cars">
	<h2 class="amsteam-section-title"><?php esc_html_e( 'Similar Vehicles', 'amsteam-car-moto-stock' ); ?></h2>
	<div class="amsteam-cars-loop amsteam-layout-grid amsteam-cols-4">
		<?php
		while ( $amsteam_similar_query->have_posts() ) :
			$amsteam_similar_query->the_post();
			amsteam_get_template( 'content-car.php' );
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
