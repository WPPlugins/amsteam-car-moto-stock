<?php
/**
 * The template for displaying vehicle content within loops (Grid / List).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/content-car.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_car_id    = get_the_ID();
$amsteam_prefix    = AMSTEAM_METABOX_PREFIX;
$amsteam_featured  = 1 === (int) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_featured', true );
$amsteam_year      = (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_year', true );
$amsteam_mileage   = amsteam_is_field_hidden( 'mileage' ) ? '' : amsteam_get_car_mileage_html( $amsteam_car_id );
$amsteam_trans     = amsteam_is_field_hidden( 'transmission' ) ? '' : (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_transmission', true );
$amsteam_fuel      = amsteam_is_field_hidden( 'fuel' ) ? '' : (string) get_post_meta( $amsteam_car_id, $amsteam_prefix . 'car_fuel', true );
$amsteam_statuses  = get_the_terms( $amsteam_car_id, 'amsteam_car_status' );
$amsteam_labels    = get_the_terms( $amsteam_car_id, 'amsteam_car_label' );
$amsteam_show_fav  = 1 === absint( amsteam_get_option( 'enable_favorites', 1 ) );
$amsteam_show_comp = 1 === absint( amsteam_get_option( 'enable_compare', 1 ) );
$amsteam_is_comp   = $amsteam_show_comp && class_exists( 'Amsteam_Compare' ) && Amsteam_Compare::get_instance()->is_in_compare( $amsteam_car_id );
$amsteam_show_date = 1 === absint( amsteam_get_option( 'enable_vehicle_date', 1 ) );
$amsteam_thumb_url = get_the_post_thumbnail_url( $amsteam_car_id, 'medium_large' );
if ( ! $amsteam_thumb_url ) {
	$amsteam_thumb_url = amsteam_get_default_vehicle_image_url();
}

$amsteam_card_classes = array( 'amsteam-car-card' );
if ( $amsteam_featured ) {
	$amsteam_card_classes[] = 'is-featured';
}
?>
<article id="car-<?php echo esc_attr( (string) $amsteam_car_id ); ?>" <?php post_class( $amsteam_card_classes ); ?>>
	<div class="amsteam-car-card-media">
		<a href="<?php the_permalink(); ?>" class="amsteam-car-card-thumb" aria-label="<?php the_title_attribute(); ?>">
			<img src="<?php echo esc_url( $amsteam_thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
		</a>

		<div class="amsteam-car-badges">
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

		<?php if ( $amsteam_show_fav || $amsteam_show_comp ) : ?>
			<?php
			$amsteam_fav_ids = $amsteam_show_fav ? Amsteam_Favorites::get_favorite_ids() : array();
			$amsteam_is_fav  = in_array( $amsteam_car_id, $amsteam_fav_ids, true );
			?>
			<div class="amsteam-car-card-actions">
				<?php if ( $amsteam_show_fav ) : ?>
					<button type="button" class="amsteam-action-btn amsteam-toggle-favorite<?php echo $amsteam_is_fav ? ' is-active' : ''; ?>" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" aria-pressed="<?php echo $amsteam_is_fav ? 'true' : 'false'; ?>" title="<?php esc_attr_e( 'Add to Favorites', 'amsteam-car-moto-stock' ); ?>" aria-label="<?php esc_attr_e( 'Add to Favorites', 'amsteam-car-moto-stock' ); ?>">
						<span class="amsteam-icon-heart" aria-hidden="true"><?php echo $amsteam_is_fav ? '&#9829;' : '&#9825;'; ?></span>
					</button>
				<?php endif; ?>
				
				<?php if ( $amsteam_show_comp ) : ?>
					<button type="button" class="amsteam-action-btn amsteam-toggle-compare<?php echo $amsteam_is_comp ? ' is-active' : ''; ?>" data-car-id="<?php echo esc_attr( (string) $amsteam_car_id ); ?>" aria-pressed="<?php echo $amsteam_is_comp ? 'true' : 'false'; ?>" title="<?php esc_attr_e( 'Add to Compare', 'amsteam-car-moto-stock' ); ?>" aria-label="<?php esc_attr_e( 'Add to Compare', 'amsteam-car-moto-stock' ); ?>">
						<span class="amsteam-icon-compare" aria-hidden="true">&#8644;</span>
					</button>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="amsteam-car-card-body">
		<h3 class="amsteam-car-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<ul class="amsteam-car-card-specs">
			<?php if ( '' !== $amsteam_year ) : ?>
				<li><?php echo esc_html( $amsteam_year ); ?></li>
			<?php endif; ?>
			<?php if ( '' !== $amsteam_mileage ) : ?>
				<li><?php echo esc_html( $amsteam_mileage ); ?></li>
			<?php endif; ?>
			<?php if ( '' !== $amsteam_trans ) : ?>
				<li><?php echo esc_html( ucfirst( $amsteam_trans ) ); ?></li>
			<?php endif; ?>
			<?php if ( '' !== $amsteam_fuel ) : ?>
				<li><?php echo esc_html( ucfirst( $amsteam_fuel ) ); ?></li>
			<?php endif; ?>
		</ul>

		<div class="amsteam-car-card-footer">
			<div class="amsteam-car-card-price">
				<?php echo wp_kses_post( amsteam_get_car_price_html( $amsteam_car_id ) ); ?>
			</div>
			<?php if ( $amsteam_show_date ) : ?>
				<span class="amsteam-car-card-date"><?php echo esc_html( get_the_date() ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</article>
