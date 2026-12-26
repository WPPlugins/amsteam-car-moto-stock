<?php
/**
 * Pagination template for archive loops.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/global/pagination.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/global
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$amsteam_max_pages = isset( $args['max_num_pages'] ) ? absint( $args['max_num_pages'] ) : absint( $wp_query->max_num_pages );
if ( $amsteam_max_pages <= 1 ) {
	return;
}

$amsteam_current = max( 1, get_query_var( 'paged' ) );
?>
<nav class="amsteam-pagination" aria-label="<?php esc_attr_e( 'Vehicles pagination', 'amsteam-car-moto-stock' ); ?>">
	<?php
	echo wp_kses_post(
		paginate_links(
			apply_filters(
				'amsteam_pagination_args',
				array(
					'base'      => esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) ),
					'format'    => '',
					'add_args'  => false,
					'current'   => $amsteam_current,
					'total'     => $amsteam_max_pages,
					'prev_text' => '&larr;',
					'next_text' => '&rarr;',
					'type'      => 'list',
					'end_size'  => 2,
					'mid_size'  => 2,
				)
			)
		)
	);
	?>
</nav>
