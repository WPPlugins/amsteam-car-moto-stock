<?php
/**
 * My Favorites page template ([amsteam_my_favorites]).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/account/my-favorites.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/account
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_cars_query   = isset( $args['cars_query'] ) && $args['cars_query'] instanceof WP_Query ? $args['cars_query'] : null;
$amsteam_is_logged_in = ! empty( $args['is_logged_in'] );
$amsteam_login_url    = isset( $args['login_url'] ) ? (string) $args['login_url'] : '';
$amsteam_register_url = isset( $args['register_url'] ) ? (string) $args['register_url'] : '';
$amsteam_total_count  = $amsteam_cars_query instanceof WP_Query ? absint( $amsteam_cars_query->found_posts ) : 0;
$amsteam_catalog_url  = get_post_type_archive_link( 'amsteam_car' );
?>
<?php if ( $amsteam_is_logged_in ) : ?>
<div class="amsteam-account-wrap">
	<?php amsteam_get_template( 'account/navigation.php', array( 'active' => 'my_favorites' ) ); ?>
	<div class="amsteam-account-content">
<?php else : ?>
<div class="amsteam-favorites-guest-wrap">
<?php endif; ?>

		<div class="amsteam-account-header-bar">
			<div>
				<h2 class="amsteam-account-page-title">
					<?php esc_html_e( 'My Favorites', 'amsteam-car-moto-stock' ); ?>
					(<span class="amsteam-favorites-count"><?php echo esc_html( number_format_i18n( $amsteam_total_count ) ); ?></span>)
				</h2>
				<p class="amsteam-account-page-subtitle">
					<?php esc_html_e( 'Vehicles you have saved to your wishlist.', 'amsteam-car-moto-stock' ); ?>
				</p>
			</div>

			<?php if ( $amsteam_catalog_url ) : ?>
				<a href="<?php echo esc_url( $amsteam_catalog_url ); ?>" class="amsteam-btn amsteam-btn-outline">
					<?php esc_html_e( 'Browse Catalog', 'amsteam-car-moto-stock' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( ! $amsteam_is_logged_in && ( '' !== $amsteam_login_url || '' !== $amsteam_register_url ) ) : ?>
			<div class="amsteam-account-notice amsteam-favorites-guest-notice">
				<p>
					<?php esc_html_e( 'You are viewing favorites saved in this browser.', 'amsteam-car-moto-stock' ); ?>
					<?php if ( '' !== $amsteam_login_url ) : ?>
						<a href="<?php echo esc_url( $amsteam_login_url ); ?>"><?php esc_html_e( 'Sign in', 'amsteam-car-moto-stock' ); ?></a>
					<?php endif; ?>
					<?php if ( '' !== $amsteam_register_url ) : ?>
						<?php esc_html_e( 'or', 'amsteam-car-moto-stock' ); ?>
						<a href="<?php echo esc_url( $amsteam_register_url ); ?>"><?php esc_html_e( 'create an account', 'amsteam-car-moto-stock' ); ?></a>
					<?php endif; ?>
					<?php esc_html_e( 'to save them permanently across devices.', 'amsteam-car-moto-stock' ); ?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( $amsteam_cars_query instanceof WP_Query && $amsteam_cars_query->have_posts() ) : ?>
			<div class="amsteam-cars-loop amsteam-layout-grid amsteam-cols-3 amsteam-favorites-loop">
				<?php
				while ( $amsteam_cars_query->have_posts() ) :
					$amsteam_cars_query->the_post();
					amsteam_get_template( 'content-car.php' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>

			<?php
			amsteam_get_template(
				'global/pagination.php',
				array( 'max_num_pages' => $amsteam_cars_query->max_num_pages )
			);
			?>
		<?php else : ?>
			<div class="amsteam-account-card amsteam-empty-state">
				<p><?php esc_html_e( 'You have not added any vehicles to your favorites yet.', 'amsteam-car-moto-stock' ); ?></p>
				<?php if ( $amsteam_catalog_url ) : ?>
					<p>
						<a href="<?php echo esc_url( $amsteam_catalog_url ); ?>" class="amsteam-btn amsteam-btn-primary">
							<?php esc_html_e( 'Explore Vehicles', 'amsteam-car-moto-stock' ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

<?php if ( $amsteam_is_logged_in ) : ?>
	</div>
</div>
<?php else : ?>
</div>
<?php endif; ?>
