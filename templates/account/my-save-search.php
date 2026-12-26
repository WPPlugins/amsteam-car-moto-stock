<?php
/**
 * My Saved Searches page template ([amsteam_my_save_search]).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/my-save-search.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_items         = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();
$amsteam_total_items   = isset( $args['total_items'] ) ? absint( $args['total_items'] ) : count( $amsteam_items );
$amsteam_max_num_pages = isset( $args['max_num_pages'] ) ? absint( $args['max_num_pages'] ) : 1;
$amsteam_search_url    = amsteam_get_permalink( 'advanced_search' );

if ( '' === $amsteam_search_url ) {
	$amsteam_archive    = get_post_type_archive_link( 'amsteam_car' );
	$amsteam_search_url = $amsteam_archive ? (string) $amsteam_archive : home_url( '/' );
}
?>
<div class="amsteam-account-wrap">
	<?php amsteam_get_template( 'account/navigation.php', array( 'active' => 'my_save_search' ) ); ?>

	<div class="amsteam-account-content">
		<div class="amsteam-account-header-bar">
			<div>
				<h2 class="amsteam-account-page-title">
					<?php esc_html_e( 'My Saved Searches', 'amsteam-car-moto-stock' ); ?>
					(<span class="amsteam-saved-searches-count"><?php echo esc_html( number_format_i18n( $amsteam_total_items ) ); ?></span>)
				</h2>
				<p class="amsteam-account-page-subtitle">
					<?php esc_html_e( 'Manage your email alerts and saved search filters.', 'amsteam-car-moto-stock' ); ?>
				</p>
			</div>

			<a href="<?php echo esc_url( $amsteam_search_url ); ?>" class="amsteam-btn amsteam-btn-outline">
				<?php esc_html_e( 'New Search', 'amsteam-car-moto-stock' ); ?>
			</a>
		</div>

		<div class="amsteam-form-feedback" aria-live="polite"></div>

		<?php if ( ! empty( $amsteam_items ) ) : ?>
			<div class="amsteam-account-card amsteam-table-card">
				<input type="hidden" id="amsteam-delete-saved-search-nonce" value="<?php echo esc_attr( wp_create_nonce( 'amsteam_delete_saved_search' ) ); ?>" />

				<div class="amsteam-table-responsive">
					<table class="amsteam-account-table amsteam-saved-search-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Search Title', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Alert Email', 'amsteam-car-moto-stock' ); ?></th>
								<th><?php esc_html_e( 'Created', 'amsteam-car-moto-stock' ); ?></th>
								<th class="amsteam-text-right"><?php esc_html_e( 'Actions', 'amsteam-car-moto-stock' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ( $amsteam_items as $amsteam_item ) :
								$amsteam_is_all   = '{}' === trim( (string) $amsteam_item->query );
								$amsteam_date_raw = strtotime( (string) $amsteam_item->time );
								$amsteam_date_str = $amsteam_date_raw ? wp_date( get_option( 'date_format' ), $amsteam_date_raw ) : '';
								?>
								<tr data-search-id="<?php echo esc_attr( (string) absint( $amsteam_item->id ) ); ?>">
									<td>
										<strong><?php echo esc_html( (string) $amsteam_item->title ); ?></strong>
										<?php if ( $amsteam_is_all ) : ?>
											<span class="amsteam-status-badge is-info"><?php esc_html_e( 'All New Arrivals', 'amsteam-car-moto-stock' ); ?></span>
										<?php endif; ?>
									</td>
									<td><?php echo esc_html( (string) $amsteam_item->email ); ?></td>
									<td><?php echo esc_html( (string) $amsteam_date_str ); ?></td>
									<td class="amsteam-text-right amsteam-table-actions">
										<?php if ( ! empty( $amsteam_item->url ) ) : ?>
											<a href="<?php echo esc_url( (string) $amsteam_item->url ); ?>" class="amsteam-btn amsteam-btn-sm amsteam-btn-outline">
												<?php esc_html_e( 'View Results', 'amsteam-car-moto-stock' ); ?>
											</a>
										<?php endif; ?>
										<button
											type="button"
											class="amsteam-btn amsteam-btn-sm amsteam-btn-danger amsteam-delete-saved-search"
											data-search-id="<?php echo esc_attr( (string) absint( $amsteam_item->id ) ); ?>"
										>
											<?php esc_html_e( 'Delete', 'amsteam-car-moto-stock' ); ?>
										</button>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>

			<?php
			amsteam_get_template(
				'global/pagination.php',
				array( 'max_num_pages' => $amsteam_max_num_pages )
			);
			?>
		<?php else : ?>
			<div class="amsteam-account-card amsteam-empty-state">
				<p><?php esc_html_e( 'You do not have any saved searches yet.', 'amsteam-car-moto-stock' ); ?></p>
				<p>
					<a href="<?php echo esc_url( $amsteam_search_url ); ?>" class="amsteam-btn amsteam-btn-primary">
						<?php esc_html_e( 'Start Searching', 'amsteam-car-moto-stock' ); ?>
					</a>
				</p>
			</div>
		<?php endif; ?>
	</div>
</div>
