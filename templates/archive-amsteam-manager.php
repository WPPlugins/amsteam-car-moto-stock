<?php
/**
 * The template for displaying the managers directory archive.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/archive-amsteam-manager.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

amsteam_get_header();

$amsteam_layout = (string) amsteam_get_option( 'managers_archive_layout', 'grid' );
if ( ! in_array( $amsteam_layout, array( 'grid', 'list', 'carousel' ), true ) ) {
	$amsteam_layout = 'grid';
}

if ( 'carousel' === $amsteam_layout ) {
	wp_enqueue_style( 'swiper' );
	wp_enqueue_script( 'swiper' );
}

global $wp_query;
$amsteam_found = absint( $wp_query->found_posts );

amsteam_get_template( 'global/wrapper-start.php' );
?>

<header class="amsteam-archive-header">
	<h1 class="amsteam-archive-title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="amsteam-archive-description">', '</div>' ); ?>
</header>

<div class="amsteam-archive-toolbar">
	<div class="amsteam-archive-count">
		<?php
		printf(
			/* translators: %s: number of managers found */
			esc_html( _n( '%s manager found', '%s managers found', $amsteam_found, 'amsteam-car-moto-stock' ) ),
			'<strong>' . esc_html( number_format_i18n( $amsteam_found ) ) . '</strong>'
		);
		?>
	</div>
</div>

<?php if ( have_posts() ) : ?>
	<?php if ( 'carousel' === $amsteam_layout ) : ?>
		<div class="swiper amsteam-managers-carousel">
			<div class="swiper-wrapper">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="swiper-slide">
						<?php amsteam_get_template( 'content-manager.php' ); ?>
					</div>
					<?php
				endwhile;
				?>
			</div>
			<div class="swiper-button-prev"></div>
			<div class="swiper-button-next"></div>
		</div>
	<?php else : ?>
		<div class="amsteam-managers-loop amsteam-layout-<?php echo esc_attr( $amsteam_layout ); ?>">
			<?php
			while ( have_posts() ) :
				the_post();
				amsteam_get_template( 'content-manager.php' );
			endwhile;
			?>
		</div>

		<?php amsteam_get_template( 'global/pagination.php' ); ?>
	<?php endif; ?>
<?php else : ?>
	<div class="amsteam-no-results">
		<p><?php esc_html_e( 'No managers found.', 'amsteam-car-moto-stock' ); ?></p>
	</div>
<?php endif; ?>

<?php
amsteam_get_template( 'global/wrapper-end.php' );

amsteam_get_footer();
