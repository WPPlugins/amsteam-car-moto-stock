<?php
/**
 * The template for displaying vehicle archives and taxonomy catalogs.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/archive-amsteam-car.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

amsteam_get_header();

$amsteam_layout  = (string) amsteam_get_option( 'default_archive_layout', 'grid' );
$amsteam_columns = absint( amsteam_get_option( 'archive_grid_columns', 3 ) );
if ( ! in_array( $amsteam_columns, array( 2, 3, 4 ), true ) ) {
	$amsteam_columns = 3;
}

$amsteam_default_sort   = (string) amsteam_get_option( 'default_archive_sort', 'date_desc' );
$amsteam_request_params = class_exists( 'Amsteam_Search' ) ? Amsteam_Search::get_current_request_params() : array();
$amsteam_current_sort   = isset( $amsteam_request_params['sortby'] ) && '' !== $amsteam_request_params['sortby']
	? sanitize_key( (string) $amsteam_request_params['sortby'] )
	: $amsteam_default_sort;

$amsteam_sort_options = array(
	'date_desc'   => esc_html__( 'Newest First', 'amsteam-car-moto-stock' ),
	'date_asc'    => esc_html__( 'Oldest First', 'amsteam-car-moto-stock' ),
	'price_asc'   => esc_html__( 'Price: Low to High', 'amsteam-car-moto-stock' ),
	'price_desc'  => esc_html__( 'Price: High to Low', 'amsteam-car-moto-stock' ),
	'mileage_asc' => esc_html__( 'Mileage: Low to High', 'amsteam-car-moto-stock' ),
	'year_desc'   => esc_html__( 'Year: Newest to Oldest', 'amsteam-car-moto-stock' ),
);

global $wp_query;
$amsteam_found = absint( $wp_query->found_posts );

amsteam_get_template( 'global/wrapper-start.php' );
?>

<header class="amsteam-archive-header">
	<h1 class="amsteam-archive-title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="amsteam-archive-description">', '</div>' ); ?>
</header>

<?php if ( 1 === absint( amsteam_get_option( 'enable_archive_search_form', 1 ) ) ) : ?>
	<?php amsteam_get_template( 'search-form.php' ); ?>
<?php endif; ?>

<div class="amsteam-archive-toolbar">
	<div class="amsteam-archive-count">
		<?php
		printf(
			/* translators: %s: number of vehicles found */
			esc_html( _n( '%s vehicle found', '%s vehicles found', $amsteam_found, 'amsteam-car-moto-stock' ) ),
			'<strong>' . esc_html( number_format_i18n( $amsteam_found ) ) . '</strong>'
		);
		?>
	</div>

	<form method="get" class="amsteam-archive-sort-form">
		<label for="amsteam-archive-sortby" class="screen-reader-text"><?php esc_html_e( 'Sort vehicles by', 'amsteam-car-moto-stock' ); ?></label>
		<select id="amsteam-archive-sortby" name="sortby" class="amsteam-sort-select">
			<?php foreach ( $amsteam_sort_options as $amsteam_key => $amsteam_label ) : ?>
				<option value="<?php echo esc_attr( $amsteam_key ); ?>" <?php selected( $amsteam_current_sort, $amsteam_key ); ?>>
					<?php echo esc_html( $amsteam_label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</form>
</div>

<?php if ( have_posts() ) : ?>
	<div class="amsteam-cars-loop amsteam-layout-<?php echo esc_attr( $amsteam_layout ); ?> amsteam-cols-<?php echo esc_attr( (string) $amsteam_columns ); ?>">
		<?php
		while ( have_posts() ) :
			the_post();
			amsteam_get_template( 'content-car.php' );
		endwhile;
		?>
	</div>

	<?php amsteam_get_template( 'global/pagination.php' ); ?>
<?php else : ?>
	<div class="amsteam-no-results">
		<p><?php esc_html_e( 'No vehicles found matching your criteria.', 'amsteam-car-moto-stock' ); ?></p>
	</div>
<?php endif; ?>

<?php
amsteam_get_template( 'global/wrapper-end.php' );

amsteam_get_footer();
