<?php
/**
 * Print-ready vehicle specification sheet template.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/print.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id    = get_the_ID();
$amsteam_permalink = (string) get_permalink( $amsteam_car_id );
$amsteam_logo_id   = absint( amsteam_get_option( 'print_logo', 0 ) );
$amsteam_logo_url  = $amsteam_logo_id > 0 ? (string) wp_get_attachment_image_url( $amsteam_logo_id, 'medium' ) : '';
$amsteam_show_qr   = 1 === absint( amsteam_get_option( 'enable_qr_code', 1 ) );
$amsteam_qr_uri    = ( $amsteam_show_qr && class_exists( 'Amsteam_Qr' ) )
	? Amsteam_Qr::get_data_uri( $amsteam_permalink )
	: '';

$amsteam_gallery = amsteam_get_car_gallery_ids( $amsteam_car_id );
$amsteam_seller  = amsteam_get_car_seller_info( $amsteam_car_id );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo esc_html( get_the_title( $amsteam_car_id ) ); ?></title>
	<?php wp_head(); ?>
</head>
<body class="amsteam-print-body">
	<div class="amsteam-print-toolbar">
		<button type="button" class="amsteam-print-btn">
			<?php esc_html_e( 'Print This Page', 'amsteam-car-moto-stock' ); ?>
		</button>
	</div>

	<div class="amsteam-print-sheet">
		<header class="amsteam-print-header">
			<div class="amsteam-print-brand">
				<?php if ( '' !== $amsteam_logo_url ) : ?>
					<img src="<?php echo esc_url( $amsteam_logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="amsteam-print-logo" />
				<?php else : ?>
					<strong class="amsteam-print-site-name"><?php bloginfo( 'name' ); ?></strong>
				<?php endif; ?>
				<p class="amsteam-print-url"><?php echo esc_html( $amsteam_permalink ); ?></p>
			</div>

			<?php if ( '' !== $amsteam_qr_uri ) : ?>
				<div class="amsteam-print-qr">
					<img src="<?php echo esc_attr( $amsteam_qr_uri ); ?>" alt="<?php esc_attr_e( 'QR Code', 'amsteam-car-moto-stock' ); ?>" width="110" height="110" />
				</div>
			<?php endif; ?>
		</header>

		<div class="amsteam-print-title-row">
			<h1 class="amsteam-print-title"><?php echo esc_html( get_the_title( $amsteam_car_id ) ); ?></h1>
			<div class="amsteam-print-price">
				<?php echo wp_kses_post( amsteam_get_car_price_html( $amsteam_car_id ) ); ?>
			</div>
		</div>

		<?php if ( ! empty( $amsteam_gallery ) ) : ?>
			<div class="amsteam-print-photos">
				<?php foreach ( array_slice( $amsteam_gallery, 0, 3 ) as $amsteam_img_id ) : ?>
					<?php $amsteam_img_url = wp_get_attachment_image_url( $amsteam_img_id, 'medium_large' ); ?>
					<?php if ( $amsteam_img_url ) : ?>
						<img src="<?php echo esc_url( $amsteam_img_url ); ?>" alt="" />
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php amsteam_get_template( 'single-car/specs.php' ); ?>
		<?php amsteam_get_template( 'single-car/features.php' ); ?>

		<?php if ( ! empty( $amsteam_seller ) && ( ! isset( $amsteam_seller['mode'] ) || 'no_info' !== $amsteam_seller['mode'] ) ) : ?>
			<footer class="amsteam-print-footer">
				<?php if ( ! empty( $amsteam_seller['name'] ) ) : ?>
					<strong><?php echo esc_html( $amsteam_seller['name'] ); ?></strong>
				<?php endif; ?>
				<?php if ( ! empty( $amsteam_seller['phone'] ) ) : ?>
					<span> &bull; <?php echo esc_html( $amsteam_seller['phone'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $amsteam_seller['email'] ) ) : ?>
					<span> &bull; <?php echo esc_html( $amsteam_seller['email'] ); ?></span>
				<?php endif; ?>
			</footer>
		<?php endif; ?>
	</div>

	<?php wp_footer(); ?>
</body>
</html>
