<?php
/**
 * Single vehicle file attachments (brochures, inspection reports).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/attachments.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id = get_the_ID();
$amsteam_raw    = (string) get_post_meta( $amsteam_car_id, AMSTEAM_METABOX_PREFIX . 'car_attachments', true );
$amsteam_ids    = array_filter( array_map( 'absint', explode( '|', $amsteam_raw ) ) );

if ( empty( $amsteam_ids ) ) {
	return;
}
?>
<section class="amsteam-single-section amsteam-single-attachments">
	<h2 class="amsteam-section-title"><?php esc_html_e( 'Documents & Attachments', 'amsteam-car-moto-stock' ); ?></h2>
	<ul class="amsteam-attachments-list">
		<?php foreach ( $amsteam_ids as $amsteam_att_id ) : ?>
			<?php $amsteam_url = wp_get_attachment_url( $amsteam_att_id ); ?>
			<?php if ( $amsteam_url ) : ?>
				<li>
					<a href="<?php echo esc_url( $amsteam_url ); ?>" target="_blank" rel="noopener noreferrer" download>
						<?php echo esc_html( get_the_title( $amsteam_att_id ) ? get_the_title( $amsteam_att_id ) : basename( $amsteam_url ) ); ?>
					</a>
				</li>
			<?php endif; ?>
		<?php endforeach; ?>
	</ul>
</section>
