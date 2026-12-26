<?php
/**
 * The template for displaying single vehicle detail pages.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-amsteam-car.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id = get_the_ID();
$amsteam_prefix = AMSTEAM_METABOX_PREFIX;

// Check if print view mode is requested via rewrite endpoint.
$amsteam_is_print = false !== get_query_var( 'print', false );
if ( $amsteam_is_print && 1 === absint( amsteam_get_option( 'enable_print_vehicle', 1 ) ) ) {
	amsteam_get_template( 'single-car/print.php' );
	return;
}

// Increment views counter once per page load for non-admin visitors.
if ( ! is_admin() && ! current_user_can( 'edit_post', $amsteam_car_id ) ) {
	$amsteam_views = absint( get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_views', true ) );
	update_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_views', $amsteam_views + 1 );
}

$amsteam_layout = (string) amsteam_get_option( 'single_vehicle_layout', 'default' );
if ( ! in_array( $amsteam_layout, array( 'default', 'full_gallery', 'sticky_sidebar' ), true ) ) {
	$amsteam_layout = 'default';
}

amsteam_get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div id="car-<?php echo esc_attr( (string) $amsteam_car_id ); ?>" <?php post_class( array( 'amsteam-single-car-wrap', 'amsteam-single-layout-' . $amsteam_layout ) ); ?>>
		<?php if ( 'full_gallery' === $amsteam_layout ) : ?>
			<?php amsteam_get_template( 'single-car/gallery.php' ); ?>
		<?php endif; ?>

		<?php amsteam_get_template( 'global/wrapper-start.php' ); ?>

		<?php amsteam_get_template( 'single-car/header.php' ); ?>

		<?php if ( 'default' === $amsteam_layout ) : ?>
			<?php amsteam_get_template( 'single-car/gallery.php' ); ?>
		<?php endif; ?>

		<div class="amsteam-single-car-grid">
			<div class="amsteam-single-car-main">
				<?php if ( 'sticky_sidebar' === $amsteam_layout ) : ?>
					<?php amsteam_get_template( 'single-car/gallery.php' ); ?>
				<?php endif; ?>

				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<section class="amsteam-single-section amsteam-single-description">
						<h2 class="amsteam-section-title"><?php esc_html_e( 'Description', 'amsteam-car-moto-stock' ); ?></h2>
						<div class="amsteam-entry-content">
							<?php the_content(); ?>
						</div>
					</section>
				<?php endif; ?>

				<?php amsteam_get_template( 'single-car/specs.php' ); ?>
				<?php amsteam_get_template( 'single-car/features.php' ); ?>
				<?php amsteam_get_template( 'single-car/attachments.php' ); ?>
				<?php amsteam_get_template( 'single-car/location.php' ); ?>
				<?php amsteam_get_template( 'single-car/loan-calculator.php' ); ?>

				<?php if ( 1 === absint( amsteam_get_option( 'enable_vehicle_comments', 0 ) ) && ( comments_open() || get_comments_number() ) ) : ?>
					<section class="amsteam-single-section amsteam-single-comments">
						<?php comments_template(); ?>
					</section>
				<?php endif; ?>
			</div>

			<aside class="amsteam-single-car-sidebar">
				<div class="amsteam-sidebar-inner">
					<?php amsteam_get_template( 'single-car/seller-box.php' ); ?>
				</div>
			</aside>
		</div>

		<?php amsteam_get_template( 'single-car/similar-cars.php' ); ?>

		<?php amsteam_get_template( 'global/wrapper-end.php' ); ?>
	</div>
	<?php
endwhile;

amsteam_get_footer();
