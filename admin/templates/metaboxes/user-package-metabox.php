<?php
/**
 * Metabox template for User Package post type.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/templates/metaboxes
 *
 * @var WP_Post $post Current user_package post object.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_prefix = AMSTEAM_METABOX_PREFIX;

$amsteam_user_id           = absint( get_post_meta( $post->ID, $amsteam_prefix . 'user_package_user_id', true ) );
$amsteam_package_id        = absint( get_post_meta( $post->ID, $amsteam_prefix . 'user_package_id', true ) );
$amsteam_num_listings      = (string) get_post_meta( $post->ID, $amsteam_prefix . 'user_package_number_listings', true );
$amsteam_unlimited_listing = (int) get_post_meta( $post->ID, $amsteam_prefix . 'user_package_unlimited_listing', true );
$amsteam_num_featured      = (string) get_post_meta( $post->ID, $amsteam_prefix . 'user_package_number_featured', true );
$amsteam_activate_date     = (string) get_post_meta( $post->ID, $amsteam_prefix . 'user_package_activate_date', true );
$amsteam_expire_date       = (string) get_post_meta( $post->ID, $amsteam_prefix . 'user_package_expire_date', true );
$amsteam_unlimited_time    = (int) get_post_meta( $post->ID, $amsteam_prefix . 'user_package_unlimited_time', true );
$amsteam_status            = (string) get_post_meta( $post->ID, $amsteam_prefix . 'user_package_status', true );

if ( '' === $amsteam_num_listings ) {
	$amsteam_num_listings = '10';
}
if ( '' === $amsteam_num_featured ) {
	$amsteam_num_featured = '0';
}
if ( '' === $amsteam_activate_date ) {
	$amsteam_activate_date = wp_date( 'Y-m-d' );
}
if ( '' === $amsteam_expire_date ) {
	$amsteam_expire_date = wp_date( 'Y-m-d', strtotime( '+30 days' ) );
}
if ( '' === $amsteam_status ) {
	$amsteam_status = 'active';
}

$amsteam_users_limit = absint( apply_filters( 'amsteam_metabox_users_limit', 200 ) );
$amsteam_users       = get_users(
	array(
		'orderby' => 'display_name',
		'order'   => 'ASC',
		'number'  => $amsteam_users_limit > 0 ? $amsteam_users_limit : 200,
		'fields'  => array( 'ID', 'display_name', 'user_email' ),
	)
);

if ( $amsteam_user_id > 0 ) {
	$amsteam_found_subscriber = false;
	foreach ( $amsteam_users as $amsteam_u ) {
		if ( (int) $amsteam_u->ID === $amsteam_user_id ) {
			$amsteam_found_subscriber = true;
			break;
		}
	}
	if ( ! $amsteam_found_subscriber ) {
		$amsteam_linked_subscriber = get_userdata( $amsteam_user_id );
		if ( $amsteam_linked_subscriber instanceof WP_User ) {
			array_unshift( $amsteam_users, $amsteam_linked_subscriber );
		}
	}
}

$amsteam_packages_limit = absint( apply_filters( 'amsteam_metabox_packages_limit', 100 ) );
$amsteam_packages       = get_posts(
	array(
		'post_type'              => 'amsteam_package',
		'post_status'            => 'publish',
		'posts_per_page'         => $amsteam_packages_limit > 0 ? $amsteam_packages_limit : 100,
		'orderby'                => 'menu_order title',
		'order'                  => 'ASC',
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	)
);

wp_nonce_field( 'amsteam_user_package_meta', 'amsteam_user_package_meta_nonce' );
?>
<div class="amsteam-user-package-metabox-wrap">
	<!-- Section 1: User & Package Assignment -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field amsteam-span-2">
			<label for="amsteam_user_package_user_id"><?php esc_html_e( 'Subscriber (WordPress User)', 'amsteam-car-moto-stock' ); ?></label>
			<select id="amsteam_user_package_user_id" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_user_id' ); ?>">
				<option value="0"><?php esc_html_e( '— Select User —', 'amsteam-car-moto-stock' ); ?></option>
				<?php foreach ( $amsteam_users as $amsteam_user ) : ?>
					<option value="<?php echo esc_attr( $amsteam_user->ID ); ?>" <?php selected( $amsteam_user_id, (int) $amsteam_user->ID ); ?>>
						<?php echo esc_html( sprintf( '%s (%s)', $amsteam_user->display_name, $amsteam_user->user_email ) ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="amsteam-field">
			<label for="amsteam_user_package_id"><?php esc_html_e( 'Membership Package', 'amsteam-car-moto-stock' ); ?></label>
			<select id="amsteam_user_package_id" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_id' ); ?>">
				<option value="0"><?php esc_html_e( '— Select Package —', 'amsteam-car-moto-stock' ); ?></option>
				<?php foreach ( $amsteam_packages as $amsteam_pkg ) : ?>
					<?php
					$amsteam_pkg_listings  = absint( get_post_meta( $amsteam_pkg->ID, $amsteam_prefix . 'package_number_listings', true ) );
					$amsteam_pkg_unlim_lst = (int) get_post_meta( $amsteam_pkg->ID, $amsteam_prefix . 'package_unlimited_listing', true );
					$amsteam_pkg_featured  = absint( get_post_meta( $amsteam_pkg->ID, $amsteam_prefix . 'package_number_featured', true ) );
					$amsteam_pkg_time_unit = absint( get_post_meta( $amsteam_pkg->ID, $amsteam_prefix . 'package_time_unit', true ) );
					$amsteam_pkg_period    = (string) get_post_meta( $amsteam_pkg->ID, $amsteam_prefix . 'package_period', true );
					$amsteam_pkg_unlim_tm  = (int) get_post_meta( $amsteam_pkg->ID, $amsteam_prefix . 'package_unlimited_time', true );
					?>
					<option value="<?php echo esc_attr( $amsteam_pkg->ID ); ?>"
						data-listings="<?php echo esc_attr( (string) $amsteam_pkg_listings ); ?>"
						data-unlimited-listing="<?php echo esc_attr( (string) $amsteam_pkg_unlim_lst ); ?>"
						data-featured="<?php echo esc_attr( (string) $amsteam_pkg_featured ); ?>"
						data-time-unit="<?php echo esc_attr( (string) ( $amsteam_pkg_time_unit > 0 ? $amsteam_pkg_time_unit : 30 ) ); ?>"
						data-period="<?php echo esc_attr( '' !== $amsteam_pkg_period ? $amsteam_pkg_period : 'Day' ); ?>"
						data-unlimited-time="<?php echo esc_attr( (string) $amsteam_pkg_unlim_tm ); ?>"
						<?php selected( $amsteam_package_id, (int) $amsteam_pkg->ID ); ?>>
						<?php echo esc_html( $amsteam_pkg->post_title ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>

	<hr class="amsteam-divider" />

	<!-- Section 2: Listing Quotas -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field amsteam-upkg-listings-target<?php echo 1 === $amsteam_unlimited_listing ? ' amsteam-price-fields-disabled' : ''; ?>">
			<label for="amsteam_user_package_number_listings"><?php esc_html_e( 'Remaining Listings', 'amsteam-car-moto-stock' ); ?></label>
			<input type="number" id="amsteam_user_package_number_listings" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_number_listings' ); ?>" value="<?php echo esc_attr( $amsteam_num_listings ); ?>" min="0" step="1" />
		</div>

		<div class="amsteam-field amsteam-field-checkbox-align">
			<label class="amsteam-checkbox-label">
				<input type="checkbox" id="amsteam_user_package_unlimited_listing" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_unlimited_listing' ); ?>" value="1" <?php checked( $amsteam_unlimited_listing, 1 ); ?> />
				<span><?php esc_html_e( 'Unlimited Listings', 'amsteam-car-moto-stock' ); ?></span>
			</label>
		</div>

		<div class="amsteam-field">
			<label for="amsteam_user_package_number_featured"><?php esc_html_e( 'Remaining Featured Listings', 'amsteam-car-moto-stock' ); ?></label>
			<input type="number" id="amsteam_user_package_number_featured" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_number_featured' ); ?>" value="<?php echo esc_attr( $amsteam_num_featured ); ?>" min="0" step="1" />
		</div>
	</div>

	<hr class="amsteam-divider" />

	<!-- Section 3: Validity Dates & Status -->
	<div class="amsteam-grid-3">
		<div class="amsteam-field">
			<label for="amsteam_user_package_activate_date"><?php esc_html_e( 'Activation Date', 'amsteam-car-moto-stock' ); ?></label>
			<input type="date" id="amsteam_user_package_activate_date" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_activate_date' ); ?>" value="<?php echo esc_attr( $amsteam_activate_date ); ?>" />
		</div>

		<div class="amsteam-field amsteam-upkg-time-target<?php echo 1 === $amsteam_unlimited_time ? ' amsteam-price-fields-disabled' : ''; ?>">
			<label for="amsteam_user_package_expire_date"><?php esc_html_e( 'Expiration Date', 'amsteam-car-moto-stock' ); ?></label>
			<input type="date" id="amsteam_user_package_expire_date" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_expire_date' ); ?>" value="<?php echo esc_attr( $amsteam_expire_date ); ?>" />
		</div>

		<div class="amsteam-field amsteam-field-checkbox-align">
			<label class="amsteam-checkbox-label">
				<input type="checkbox" id="amsteam_user_package_unlimited_time" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_unlimited_time' ); ?>" value="1" <?php checked( $amsteam_unlimited_time, 1 ); ?> />
				<span><?php esc_html_e( 'Unlimited Time', 'amsteam-car-moto-stock' ); ?></span>
			</label>
		</div>

		<div class="amsteam-field">
			<label for="amsteam_user_package_status"><?php esc_html_e( 'Subscription Status', 'amsteam-car-moto-stock' ); ?></label>
			<select id="amsteam_user_package_status" name="<?php echo esc_attr( $amsteam_prefix . 'user_package_status' ); ?>">
				<option value="active" <?php selected( $amsteam_status, 'active' ); ?>><?php esc_html_e( 'Active', 'amsteam-car-moto-stock' ); ?></option>
				<option value="suspended" <?php selected( $amsteam_status, 'suspended' ); ?>><?php esc_html_e( 'Suspended', 'amsteam-car-moto-stock' ); ?></option>
			</select>
		</div>
	</div>
</div>
