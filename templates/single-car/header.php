<?php
/**
 * Single vehicle header (title, badges, meta, price, action buttons).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-car/header.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/single-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id     = get_the_ID();
$amsteam_prefix     = AMSTEAM_METABOX_PREFIX;
$amsteam_featured   = 1 === (int) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_featured', true );
$amsteam_identity   = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_identity', true );
$amsteam_address    = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_address', true );
$amsteam_views      = absint( get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_views', true ) );
$amsteam_statuses   = get_the_terms( $amsteam_car_id, 'amsteam_car_status' );
$amsteam_labels     = get_the_terms( $amsteam_car_id, 'amsteam_car_label' );
$amsteam_show_date  = 1 === absint( amsteam_get_option( 'enable_vehicle_date', 1 ) );
$amsteam_show_views = 1 === absint( amsteam_get_option( 'enable_vehicle_views', 1 ) );
$amsteam_show_fav   = 1 === absint( amsteam_get_option( 'enable_favorites', 1 ) );
$amsteam_show_comp  = 1 === absint( amsteam_get_option( 'enable_compare', 1 ) );
$amsteam_is_comp    = $amsteam_show_comp && class_exists( 'Amsteam_Compare' ) && Amsteam_Compare::get_instance()->is_in_compare( $amsteam_car_id );
$amsteam_show_share = 1 === absint( amsteam_get_option( 'enable_social_sharing', 1 ) );
$amsteam_show_print = 1 === absint( amsteam_get_option( 'enable_print_vehicle', 1 ) );

$amsteam_permalink = (string) get_permalink( $amsteam_car_id );
$amsteam_print_url = '' !== (string) get_option( 'permalink_structure' )
	? user_trailingslashit( trailingslashit( $amsteam_permalink ) . 'print' )
	: add_query_arg( 'print', '1', $amsteam_permalink );
?>
<header class="amsteam-single-header">
	<div class="amsteam-single-header-top">
		<div class="amsteam-single-header-info">
			<div class="amsteam-single-badges">
				<?php if ( $amsteam_featured ) : ?>
					<span class="amsteam-badge amsteam-badge-featured"><?php esc_html_e( 'Featured', 'amsteam-car-moto-stock' ); ?></span>
				<?php endif; ?>

				<?php if ( ! is_wp_error( $amsteam_statuses ) && ! empty( $amsteam_statuses ) ) : ?>
					<?php foreach ( $amsteam_statuses as $amsteam_status ) : ?>
						<?php $amsteam_st_color = sanitize_hex_color( (string) get_term_meta( $amsteam_status->term_id, 'amsteam_car_status_color', true ) ); ?>
						<span class="amsteam-badge amsteam-badge-status"<?php echo ! empty( $amsteam_st_color ) ? ' style="background-color:' . esc_attr( $amsteam_st_color ) . ';"' : ''; ?>>
							<?php echo esc_html( $amsteam_status->name ); ?>
						</span>
					<?php endforeach; ?>
				<?php endif; ?>

				<?php if ( ! is_wp_error( $amsteam_labels ) && ! empty( $amsteam_labels ) ) : ?>
					<?php foreach ( $amsteam_labels as $amsteam_label ) : ?>
						<?php $amsteam_lb_color = sanitize_hex_color( (string) get_term_meta( $amsteam_label->term_id, 'amsteam_car_label_color', true ) ); ?>
						<span class="amsteam-badge amsteam-badge-label"<?php echo ! empty( $amsteam_lb_color ) ? ' style="background-color:' . esc_attr( $amsteam_lb_color ) . ';"' : ''; ?>>
							<?php echo esc_html( $amsteam_label->name ); ?>
						</span>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<h1 class="amsteam-single-title"><?php the_title(); ?></h1>

			<ul class="amsteam-single-meta">
				<?php if ( '' !== $amsteam_address && 1 === absint( amsteam_get_option( 'enable_vehicle_location', 1 ) ) ) : ?>
					<li><?php echo esc_html( $amsteam_address ); ?></li>
				<?php endif; ?>

				<?php if ( '' !== $amsteam_identity ) : ?>
					<li>
						<?php
						printf(
							/* translators: %s: vehicle stock ID */
							esc_html__( 'ID: %s', 'amsteam-car-moto-stock' ),
							esc_html( $amsteam_identity )
						);
						?>
					</li>
				<?php endif; ?>

				<?php if ( $amsteam_show_date ) : ?>
					<li><?php echo esc_html( get_the_date() ); ?></li>
				<?php endif; ?>

				<?php if ( $amsteam_show_views ) : ?>
					<li>
						<?php
						printf(
							/* translators: %s: views count */
							esc_html( _n( '%s view', '%s views', $amsteam_views, 'amsteam-car-moto-stock' ) ),
							esc_html( number_format_i18n( $amsteam_views ) )
						);
						?>
					</li>
				<?php endif; ?>
			</ul>
		</div>

		<div class="amsteam-single-header-price">
			<?php echo wp_kses_post( amsteam_get_car_price_html( $amsteam_car_id ) ); ?>
		</div>
	</div>

	<div class="amsteam-single-actions-bar">
		<?php if ( $amsteam_show_fav ) : ?>
			<?php
			$amsteam_fav_ids = Amsteam_Favorites::get_favorite_ids();
			$amsteam_is_fav  = in_array( $amsteam_car_id, $amsteam_fav_ids, true );
			?>
			<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-toggle-favorite<?php echo $amsteam_is_fav ? ' is-active' : ''; ?>" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" aria-pressed="<?php echo $amsteam_is_fav ? 'true' : 'false'; ?>">
				<span aria-hidden="true"><?php echo $amsteam_is_fav ? '&#9829;' : '&#9825;'; ?></span>
				<span><?php esc_html_e( 'Favorite', 'amsteam-car-moto-stock' ); ?></span>
			</button>
		<?php endif; ?>

		<?php if ( $amsteam_show_comp ) : ?>
			<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-toggle-compare<?php echo $amsteam_is_comp ? ' is-active' : ''; ?>" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" aria-pressed="<?php echo $amsteam_is_comp ? 'true' : 'false'; ?>">
				<span aria-hidden="true">&#8644;</span>
				<span><?php esc_html_e( 'Compare', 'amsteam-car-moto-stock' ); ?></span>
			</button>
		<?php endif; ?>

		<?php if ( $amsteam_show_share ) : ?>
			<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-copy-link-btn" data-share-url="<?php echo esc_url( $amsteam_permalink ); ?>">
				<span><?php esc_html_e( 'Share Link', 'amsteam-car-moto-stock' ); ?></span>
			</button>
		<?php endif; ?>

		<?php if ( $amsteam_show_print ) : ?>
			<a href="<?php echo esc_url( $amsteam_print_url ); ?>" class="amsteam-btn amsteam-btn-outline" target="_blank" rel="noopener noreferrer">
				<span><?php esc_html_e( 'Print', 'amsteam-car-moto-stock' ); ?></span>
			</a>
		<?php endif; ?>
	</div>
</header>
