<?php
/**
 * Metabox template for Package post type.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/templates/metaboxes
 *
 * @var WP_Post $post Current package post object.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_prefix = AMSTEAM_METABOX_PREFIX;

$amsteam_price             = (string) get_post_meta( $post->ID, $amsteam_prefix . 'package_price', true );
$amsteam_free              = (int) get_post_meta( $post->ID, $amsteam_prefix . 'package_free', true );
$amsteam_time_unit         = (string) get_post_meta( $post->ID, $amsteam_prefix . 'package_time_unit', true );
$amsteam_period            = (string) get_post_meta( $post->ID, $amsteam_prefix . 'package_period', true );
$amsteam_unlimited_time    = (int) get_post_meta( $post->ID, $amsteam_prefix . 'package_unlimited_time', true );
$amsteam_num_listings      = (string) get_post_meta( $post->ID, $amsteam_prefix . 'package_number_listings', true );
$amsteam_unlimited_listing = (int) get_post_meta( $post->ID, $amsteam_prefix . 'package_unlimited_listing', true );
$amsteam_num_featured      = (string) get_post_meta( $post->ID, $amsteam_prefix . 'package_number_featured', true );
$amsteam_order             = (string) get_post_meta( $post->ID, $amsteam_prefix . 'package_order', true );
$amsteam_featured          = (int) get_post_meta( $post->ID, $amsteam_prefix . 'package_featured', true );
$amsteam_hidden            = (int) get_post_meta( $post->ID, $amsteam_prefix . 'package_visible', true );

if ( '' === $amsteam_time_unit ) {
	$amsteam_time_unit = '30';
}
if ( '' === $amsteam_period ) {
	$amsteam_period = 'Day';
}
if ( '' === $amsteam_num_listings ) {
	$amsteam_num_listings = '10';
}
if ( '' === $amsteam_num_featured ) {
	$amsteam_num_featured = '0';
}
if ( '' === $amsteam_order ) {
	$amsteam_order = '1';
}

$amsteam_periods = array(
	'Day'   => esc_html__( 'Days', 'amsteam-car-moto-stock' ),
	'Week'  => esc_html__( 'Weeks', 'amsteam-car-moto-stock' ),
	'Month' => esc_html__( 'Months', 'amsteam-car-moto-stock' ),
	'Year'  => esc_html__( 'Years', 'amsteam-car-moto-stock' ),
);

$amsteam_currency_sign = (string) amsteam_get_option( 'currency_sign', '$' );

wp_nonce_field( 'amsteam_package_meta', 'amsteam_package_meta_nonce' );
?>
<div class="amsteam-package-metabox-wrap">
	<div class="amsteam-grid-3">
		<!-- Row 1: Price & Free Package -->
		<div class="amsteam-field amsteam-span-2 amsteam-pkg-price-target<?php echo 1 === $amsteam_free ? ' amsteam-price-fields-disabled' : ''; ?>">
			<label for="amsteam_package_price">
				<?php
				printf(
					/* translators: %s: currency symbol */
					esc_html__( 'Package Price (%s)', 'amsteam-car-moto-stock' ),
					esc_html( $amsteam_currency_sign )
				);
				?>
			</label>
			<input type="text" inputmode="decimal" id="amsteam_package_price" name="<?php echo esc_attr( $amsteam_prefix . 'package_price' ); ?>" value="<?php echo esc_attr( $amsteam_price ); ?>" placeholder="29.00" />
		</div>
		<div class="amsteam-field amsteam-field-checkbox-align">
			<label class="amsteam-checkbox-label">
				<input type="checkbox" id="amsteam_package_free" name="<?php echo esc_attr( $amsteam_prefix . 'package_free' ); ?>" value="1" <?php checked( $amsteam_free, 1 ); ?> />
				<span><?php esc_html_e( 'Free Package', 'amsteam-car-moto-stock' ); ?></span>
			</label>
		</div>

		<!-- Row 2: Duration & Unlimited Time -->
		<div class="amsteam-field amsteam-pkg-time-target<?php echo 1 === $amsteam_unlimited_time ? ' amsteam-price-fields-disabled' : ''; ?>">
			<label for="amsteam_package_time_unit"><?php esc_html_e( 'Package Duration', 'amsteam-car-moto-stock' ); ?></label>
			<input type="number" id="amsteam_package_time_unit" name="<?php echo esc_attr( $amsteam_prefix . 'package_time_unit' ); ?>" value="<?php echo esc_attr( $amsteam_time_unit ); ?>" min="1" step="1" />
		</div>
		<div class="amsteam-field amsteam-pkg-time-target<?php echo 1 === $amsteam_unlimited_time ? ' amsteam-price-fields-disabled' : ''; ?>">
			<label for="amsteam_package_period"><?php esc_html_e( 'Duration Unit', 'amsteam-car-moto-stock' ); ?></label>
			<select id="amsteam_package_period" name="<?php echo esc_attr( $amsteam_prefix . 'package_period' ); ?>">
				<?php foreach ( $amsteam_periods as $amsteam_val => $amsteam_label ) : ?>
					<option value="<?php echo esc_attr( $amsteam_val ); ?>" <?php selected( $amsteam_period, $amsteam_val ); ?>><?php echo esc_html( $amsteam_label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="amsteam-field amsteam-field-checkbox-align">
			<label class="amsteam-checkbox-label">
				<input type="checkbox" id="amsteam_package_unlimited_time" name="<?php echo esc_attr( $amsteam_prefix . 'package_unlimited_time' ); ?>" value="1" <?php checked( $amsteam_unlimited_time, 1 ); ?> />
				<span><?php esc_html_e( 'Unlimited Time', 'amsteam-car-moto-stock' ); ?></span>
			</label>
		</div>

		<!-- Row 3: Number of Listings & Unlimited Listings -->
		<div class="amsteam-field amsteam-span-2 amsteam-pkg-listings-target<?php echo 1 === $amsteam_unlimited_listing ? ' amsteam-price-fields-disabled' : ''; ?>">
			<label for="amsteam_package_number_listings"><?php esc_html_e( 'Number of Listings', 'amsteam-car-moto-stock' ); ?></label>
			<input type="number" id="amsteam_package_number_listings" name="<?php echo esc_attr( $amsteam_prefix . 'package_number_listings' ); ?>" value="<?php echo esc_attr( $amsteam_num_listings ); ?>" min="0" step="1" />
		</div>
		<div class="amsteam-field amsteam-field-checkbox-align">
			<label class="amsteam-checkbox-label">
				<input type="checkbox" id="amsteam_package_unlimited_listing" name="<?php echo esc_attr( $amsteam_prefix . 'package_unlimited_listing' ); ?>" value="1" <?php checked( $amsteam_unlimited_listing, 1 ); ?> />
				<span><?php esc_html_e( 'Unlimited Listings', 'amsteam-car-moto-stock' ); ?></span>
			</label>
		</div>

				<!-- Row 4: Featured Listings & Display Order -->
		<div class="amsteam-field">
			<label for="amsteam_package_number_featured"><?php esc_html_e( 'Number of Featured Listings', 'amsteam-car-moto-stock' ); ?></label>
			<input type="number" id="amsteam_package_number_featured" name="<?php echo esc_attr( $amsteam_prefix . 'package_number_featured' ); ?>" value="<?php echo esc_attr( $amsteam_num_featured ); ?>" min="0" step="1" />
		</div>
		<div class="amsteam-field">
			<label for="amsteam_package_order"><?php esc_html_e( 'Display Order', 'amsteam-car-moto-stock' ); ?></label>
			<input type="number" id="amsteam_package_order" name="<?php echo esc_attr( $amsteam_prefix . 'package_order' ); ?>" value="<?php echo esc_attr( $amsteam_order ); ?>" min="0" step="1" />
		</div>
	</div>

	<hr class="amsteam-divider" />

	<div class="amsteam-grid-3">
		<div class="amsteam-field">
			<label><?php esc_html_e( 'Popular / Recommended', 'amsteam-car-moto-stock' ); ?></label>
			<div class="amsteam-button-set">
				<label>
					<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'package_featured' ); ?>" value="1" <?php checked( $amsteam_featured, 1 ); ?> />
					<span><?php esc_html_e( 'Yes', 'amsteam-car-moto-stock' ); ?></span>
				</label>
				<label>
					<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'package_featured' ); ?>" value="0" <?php checked( $amsteam_featured, 0 ); ?> />
					<span><?php esc_html_e( 'No', 'amsteam-car-moto-stock' ); ?></span>
				</label>
			</div>
		</div>

		<div class="amsteam-field">
			<label><?php esc_html_e( 'Hide from Pricing Page', 'amsteam-car-moto-stock' ); ?></label>
			<div class="amsteam-button-set">
				<label>
					<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'package_visible' ); ?>" value="1" <?php checked( $amsteam_hidden, 1 ); ?> />
					<span><?php esc_html_e( 'Yes', 'amsteam-car-moto-stock' ); ?></span>
				</label>
				<label>
					<input type="radio" name="<?php echo esc_attr( $amsteam_prefix . 'package_visible' ); ?>" value="0" <?php checked( $amsteam_hidden, 0 ); ?> />
					<span><?php esc_html_e( 'No', 'amsteam-car-moto-stock' ); ?></span>
				</label>
			</div>
		</div>
	</div>
</div>
