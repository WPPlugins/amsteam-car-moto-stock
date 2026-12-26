<?php
/**
 * My Vehicles dashboard template ([amsteam_my_cars]).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/my-cars.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_cars_query       = isset( $args['cars_query'] ) && $args['cars_query'] instanceof WP_Query ? $args['cars_query'] : null;
$amsteam_active_status    = isset( $args['active_status'] ) ? sanitize_key( (string) $args['active_status'] ) : 'all';
$amsteam_search_keyword   = isset( $args['search_keyword'] ) ? (string) $args['search_keyword'] : '';
$amsteam_status_counts    = isset( $args['status_counts'] ) && is_array( $args['status_counts'] ) ? $args['status_counts'] : array();
$amsteam_submit_url       = isset( $args['submit_url'] ) ? (string) $args['submit_url'] : '';
$amsteam_base_url         = isset( $args['my_cars_url'] ) && '' !== (string) $args['my_cars_url'] ? (string) $args['my_cars_url'] : get_permalink();
$amsteam_payment_url      = isset( $args['payment_url'] ) ? (string) $args['payment_url'] : '';
$amsteam_paid_mode        = isset( $args['paid_mode'] ) ? (string) $args['paid_mode'] : 'no';
$amsteam_can_set_featured = ! empty( $args['can_set_featured'] );
$amsteam_meta_prefix      = AMSTEAM_METABOX_PREFIX;

$amsteam_tabs = array(
	'all'             => __( 'All', 'amsteam-car-moto-stock' ),
	'publish'         => __( 'Published', 'amsteam-car-moto-stock' ),
	'pending'         => __( 'Pending', 'amsteam-car-moto-stock' ),
	'amsteam_hidden'  => __( 'Hidden', 'amsteam-car-moto-stock' ),
	'amsteam_expired' => __( 'Expired', 'amsteam-car-moto-stock' ),
);
?>
<div class="amsteam-account-wrap">
	<?php amsteam_get_template( 'account/navigation.php', array( 'active' => 'my_cars' ) ); ?>

	<div class="amsteam-account-content">
		<div class="amsteam-account-header-bar">
			<div>
				<h2 class="amsteam-account-page-title"><?php esc_html_e( 'My Vehicles', 'amsteam-car-moto-stock' ); ?></h2>
				<p class="amsteam-account-page-subtitle"><?php esc_html_e( 'Manage your active, pending, hidden and expired listings.', 'amsteam-car-moto-stock' ); ?></p>
			</div>
		</div>

		<div class="amsteam-my-cars-toolbar">
			<div class="amsteam-status-tabs">
				<?php
				foreach ( $amsteam_tabs as $amsteam_tab_key => $amsteam_tab_label ) :
					$amsteam_tab_count = isset( $amsteam_status_counts[ $amsteam_tab_key ] ) ? absint( $amsteam_status_counts[ $amsteam_tab_key ] ) : 0;
					$amsteam_tab_url   = 'all' === $amsteam_tab_key
						? remove_query_arg( array( 'car_status', 'paged' ), $amsteam_base_url )
						: add_query_arg( 'car_status', $amsteam_tab_key, remove_query_arg( 'paged', $amsteam_base_url ) );
					$amsteam_is_active = $amsteam_active_status === $amsteam_tab_key;
					?>
					<a href="<?php echo esc_url( $amsteam_tab_url ); ?>" class="amsteam-status-tab<?php echo $amsteam_is_active ? ' is-active' : ''; ?>">
						<?php echo esc_html( $amsteam_tab_label ); ?>
						<span class="amsteam-status-tab-count"><?php echo esc_html( number_format_i18n( $amsteam_tab_count ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>

			<?php
			$amsteam_current_tab = sanitize_key( (string) get_query_var( 'amsteam_tab', '' ) );
			?>
			<form method="get" action="<?php echo esc_url( $amsteam_base_url ); ?>" class="amsteam-my-cars-search">
				<?php if ( '' !== $amsteam_current_tab ) : ?>
					<input type="hidden" name="amsteam_tab" value="<?php echo esc_attr( $amsteam_current_tab ); ?>" />
				<?php endif; ?>
				<?php if ( 'all' !== $amsteam_active_status ) : ?>
					<input type="hidden" name="car_status" value="<?php echo esc_attr( $amsteam_active_status ); ?>" />
				<?php endif; ?>
				<input type="search" name="car_search" value="<?php echo esc_attr( $amsteam_search_keyword ); ?>" placeholder="<?php esc_attr_e( 'Search my vehicles...', 'amsteam-car-moto-stock' ); ?>" class="amsteam-form-control" />
				<button type="submit" class="amsteam-btn amsteam-btn-outline amsteam-btn-sm"><?php esc_html_e( 'Search', 'amsteam-car-moto-stock' ); ?></button>
			</form>
		</div>

		<div class="amsteam-form-feedback" aria-live="polite"></div>

		<?php if ( $amsteam_cars_query instanceof WP_Query && $amsteam_cars_query->have_posts() ) : ?>
			<div class="amsteam-account-card amsteam-table-card">
				<input type="hidden" id="amsteam-my-car-action-nonce" value="<?php echo esc_attr( wp_create_nonce( 'amsteam_my_car_action' ) ); ?>" />

				<div class="amsteam-table-responsive">
					<table class="amsteam-account-table amsteam-my-cars-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Vehicle', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Price', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Status', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Date', 'amsteam-car-moto-stock' ); ?></th>
								<th class="amsteam-text-right"><?php esc_html_e( 'Actions', 'amsteam-car-moto-stock' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							while ( $amsteam_cars_query->have_posts() ) :
								$amsteam_cars_query->the_post();
								$amsteam_car_id         = get_the_ID();
								$amsteam_car_status     = get_post_status( $amsteam_car_id );
								$amsteam_edit_url       = '' !== $amsteam_submit_url ? add_query_arg( 'car_id', $amsteam_car_id, $amsteam_submit_url ) : '';
								$amsteam_is_featured    = 1 === (int) get_post_meta( $amsteam_car_id, $amsteam_meta_prefix . 'car_featured', true );
								$amsteam_payment_status = get_post_meta( $amsteam_car_id, $amsteam_meta_prefix . 'payment_status', true );
								$amsteam_is_paid        = in_array( $amsteam_payment_status, array( 'paid', 1, '1' ), true );
								?>
								<tr data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>">
									<td>
										<div class="amsteam-my-car-cell">
											<a href="<?php the_permalink(); ?>" class="amsteam-my-car-thumb">
												<?php if ( has_post_thumbnail() ) : ?>
													<?php the_post_thumbnail( 'thumbnail' ); ?>
												<?php else : ?>
													<span class="amsteam-my-car-no-img">&#128663;</span>
												<?php endif; ?>
											</a>
											<div class="amsteam-my-car-info">
												<a href="<?php the_permalink(); ?>" class="amsteam-my-car-title"><?php the_title(); ?></a>
												<span class="amsteam-my-car-id">
													#<?php echo esc_html( (string) $amsteam_car_id ); ?>
													<?php if ( $amsteam_is_featured ) : ?>
														&middot; <strong><?php esc_html_e( 'Featured', 'amsteam-car-moto-stock' ); ?></strong>
													<?php endif; ?>
												</span>
											</div>
										</div>
									</td>
									<td><?php echo wp_kses_post( amsteam_get_car_price_html( $amsteam_car_id ) ); ?></td>
									<td>
										<span class="amsteam-status-badge is-<?php echo esc_attr( (string) $amsteam_car_status ); ?>">
											<?php echo esc_html( isset( $amsteam_tabs[ $amsteam_car_status ] ) ? $amsteam_tabs[ $amsteam_car_status ] : ucfirst( (string) $amsteam_car_status ) ); ?>
										</span>
									</td>
									<td><?php echo esc_html( get_the_date() ); ?></td>
									<td class="amsteam-text-right amsteam-table-actions">
										<?php if ( 'per_listing' === $amsteam_paid_mode && '' !== $amsteam_payment_url ) : ?>
											<?php if ( 'pending' === $amsteam_car_status && ! $amsteam_is_paid ) : ?>
												<a href="<?php echo esc_url( add_query_arg( array( 'car_id' => $amsteam_car_id ), $amsteam_payment_url ) ); ?>" class="amsteam-btn amsteam-btn-sm amsteam-btn-primary"><?php esc_html_e( 'Pay Now', 'amsteam-car-moto-stock' ); ?></a>
											<?php elseif ( 'publish' === $amsteam_car_status && ! $amsteam_is_featured ) : ?>
												<a href="
												<?php
												echo esc_url(
													add_query_arg(
														array(
															'car_id'  => $amsteam_car_id,
															'upgrade' => 1,
														),
														$amsteam_payment_url
													)
												);
												?>
															" class="amsteam-btn amsteam-btn-sm amsteam-btn-primary"><?php esc_html_e( 'Upgrade to Featured', 'amsteam-car-moto-stock' ); ?></a>
											<?php endif; ?>
										<?php elseif ( 'per_package' === $amsteam_paid_mode && 'publish' === $amsteam_car_status && ! $amsteam_is_featured && $amsteam_can_set_featured ) : ?>
											<button type="button" class="amsteam-btn amsteam-btn-sm amsteam-btn-primary amsteam-my-car-action" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" data-car-action="set_featured"><?php esc_html_e( 'Set Featured', 'amsteam-car-moto-stock' ); ?></button>
										<?php endif; ?>
										<?php if ( '' !== $amsteam_edit_url ) : ?>
											<a href="<?php echo esc_url( $amsteam_edit_url ); ?>" class="amsteam-btn amsteam-btn-sm amsteam-btn-outline"><?php esc_html_e( 'Edit', 'amsteam-car-moto-stock' ); ?></a>
										<?php endif; ?>
										<?php if ( 'publish' === $amsteam_car_status ) : ?>
											<button type="button" class="amsteam-btn amsteam-btn-sm amsteam-btn-outline amsteam-my-car-action" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" data-car-action="hide"><?php esc_html_e( 'Hide', 'amsteam-car-moto-stock' ); ?></button>
										<?php elseif ( 'amsteam_hidden' === $amsteam_car_status ) : ?>
											<button type="button" class="amsteam-btn amsteam-btn-sm amsteam-btn-outline amsteam-my-car-action" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" data-car-action="show"><?php esc_html_e( 'Show', 'amsteam-car-moto-stock' ); ?></button>
										<?php elseif ( 'amsteam_expired' === $amsteam_car_status ) : ?>
											<button type="button" class="amsteam-btn amsteam-btn-sm amsteam-btn-primary amsteam-my-car-action" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" data-car-action="relist"><?php esc_html_e( 'Relist', 'amsteam-car-moto-stock' ); ?></button>
										<?php endif; ?>
										<button type="button" class="amsteam-btn amsteam-btn-sm amsteam-btn-danger amsteam-my-car-action" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" data-car-action="delete"><?php esc_html_e( 'Delete', 'amsteam-car-moto-stock' ); ?></button>
									</td>
								</tr>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						</tbody>
					</table>
				</div>
			</div>

			<?php
			amsteam_get_template(
				'global/pagination.php',
				array( 'max_num_pages' => $amsteam_cars_query->max_num_pages )
			);
			?>
		<?php else : ?>
			<div class="amsteam-account-card amsteam-empty-state">
				<p><?php esc_html_e( 'No vehicles found matching your criteria.', 'amsteam-car-moto-stock' ); ?></p>
				<?php if ( '' !== $amsteam_submit_url ) : ?>
					<p>
						<a href="<?php echo esc_url( $amsteam_submit_url ); ?>" class="amsteam-btn amsteam-btn-primary"><?php esc_html_e( 'Submit Vehicle', 'amsteam-car-moto-stock' ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
