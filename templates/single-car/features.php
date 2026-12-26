<?php
/**
 * Single vehicle features grouped by parent categories.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/features.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id = get_the_ID();
$amsteam_terms  = get_the_terms( $amsteam_car_id, 'amsteam_car_features' );

if ( is_wp_error( $amsteam_terms ) || empty( $amsteam_terms ) ) {
	return;
}

$amsteam_groups = array();
foreach ( $amsteam_terms as $amsteam_term ) {
	$amsteam_parent_id = (int) $amsteam_term->parent;
	if ( 0 === $amsteam_parent_id ) {
		continue;
	}
	if ( ! isset( $amsteam_groups[ $amsteam_parent_id ] ) ) {
		$amsteam_parent_term = get_term( $amsteam_parent_id, 'amsteam_car_features' );
		$amsteam_group_name  = ( $amsteam_parent_term && ! is_wp_error( $amsteam_parent_term ) )
			? $amsteam_parent_term->name
			: esc_html__( 'Features', 'amsteam-car-moto-stock' );

		$amsteam_groups[ $amsteam_parent_id ] = array(
			'name'  => $amsteam_group_name,
			'items' => array(),
		);
	}
	$amsteam_groups[ $amsteam_parent_id ]['items'][] = $amsteam_term->name;
}

if ( empty( $amsteam_groups ) ) {
	return;
}
?>
<section class="amsteam-single-section amsteam-single-features">
	<h2 class="amsteam-section-title"><?php esc_html_e( 'Features & Equipment', 'amsteam-car-moto-stock' ); ?></h2>
	<div class="amsteam-features-groups">
		<?php foreach ( $amsteam_groups as $amsteam_group ) : ?>
			<div class="amsteam-feature-group">
				<h3 class="amsteam-feature-group-title"><?php echo esc_html( $amsteam_group['name'] ); ?></h3>
				<ul class="amsteam-feature-list">
					<?php foreach ( $amsteam_group['items'] as $amsteam_feature_name ) : ?>
						<li>
							<span class="amsteam-check-icon" aria-hidden="true">&#10003;</span>
							<span><?php echo esc_html( $amsteam_feature_name ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
</section>
