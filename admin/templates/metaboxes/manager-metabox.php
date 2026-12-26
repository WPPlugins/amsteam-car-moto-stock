<?php
/**
 * Metabox template for Manager post type.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin/templates/metaboxes
 *
 * @var WP_Post $post Current manager post object.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_prefix = AMSTEAM_METABOX_PREFIX;

// General fields.
$amsteam_user_id        = absint( get_post_meta( $post->ID, $amsteam_prefix . 'manager_user_id', true ) );
$amsteam_position       = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_position', true );
$amsteam_company        = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_company', true );
$amsteam_licenses       = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_licenses', true );
$amsteam_office_address = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_office_address', true );

// Contact fields.
$amsteam_email         = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_email', true );
$amsteam_mobile_number = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_mobile_number', true );
$amsteam_office_number = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_office_number', true );
$amsteam_website_url   = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_website_url', true );

// Social & Messenger fields.
$amsteam_whatsapp  = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_whatsapp', true );
$amsteam_telegram  = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_telegram', true );
$amsteam_skype     = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_skype', true );
$amsteam_facebook  = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_facebook_url', true );
$amsteam_twitter   = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_twitter_url', true );
$amsteam_instagram = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_instagram_url', true );
$amsteam_linkedin  = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_linkedin_url', true );
$amsteam_youtube   = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_youtube_url', true );
$amsteam_tiktok    = (string) get_post_meta( $post->ID, $amsteam_prefix . 'manager_tiktok_url', true );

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
	$amsteam_found_linked = false;
	foreach ( $amsteam_users as $amsteam_u ) {
		if ( (int) $amsteam_u->ID === $amsteam_user_id ) {
			$amsteam_found_linked = true;
			break;
		}
	}
	if ( ! $amsteam_found_linked ) {
		$amsteam_linked_user = get_userdata( $amsteam_user_id );
		if ( $amsteam_linked_user instanceof WP_User ) {
			array_unshift( $amsteam_users, $amsteam_linked_user );
		}
	}
}

wp_nonce_field( 'amsteam_manager_meta', 'amsteam_manager_meta_nonce' );
?>
<div class="amsteam-metabox-tabs-wrap">
	<ul class="amsteam-metabox-nav">
		<li class="is-active" data-tab="manager-general">
			<span class="dashicons dashicons-admin-users"></span>
			<?php esc_html_e( 'General', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="manager-contacts">
			<span class="dashicons dashicons-phone"></span>
			<?php esc_html_e( 'Contacts', 'amsteam-car-moto-stock' ); ?>
		</li>
		<li data-tab="manager-social">
			<span class="dashicons dashicons-share"></span>
			<?php esc_html_e( 'Social & Messengers', 'amsteam-car-moto-stock' ); ?>
		</li>
	</ul>

	<div class="amsteam-metabox-content">
		<!-- Tab 1: General -->
		<div id="amsteam-tab-manager-general" class="amsteam-metabox-panel is-active">
			<table class="form-table amsteam-metabox-table">
				<tr>
					<th scope="row">
						<label for="amsteam_manager_user_id"><?php esc_html_e( 'Linked WordPress User', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<select id="amsteam_manager_user_id" name="<?php echo esc_attr( $amsteam_prefix . 'manager_user_id' ); ?>" class="regular-text">
							<option value="0"><?php esc_html_e( '— Not linked —', 'amsteam-car-moto-stock' ); ?></option>
							<?php foreach ( $amsteam_users as $amsteam_user ) : ?>
								<option value="<?php echo esc_attr( $amsteam_user->ID ); ?>" <?php selected( $amsteam_user_id, (int) $amsteam_user->ID ); ?>>
									<?php echo esc_html( sprintf( '%s (%s)', $amsteam_user->display_name, $amsteam_user->user_email ) ); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<p class="description"><?php esc_html_e( 'Link this manager profile to a registered WordPress user account for front-end synchronization.', 'amsteam-car-moto-stock' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_position"><?php esc_html_e( 'Position / Job Title', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_position" name="<?php echo esc_attr( $amsteam_prefix . 'manager_position' ); ?>" value="<?php echo esc_attr( $amsteam_position ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g., Senior Sales Manager', 'amsteam-car-moto-stock' ); ?>" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_company"><?php esc_html_e( 'Company / Department', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_company" name="<?php echo esc_attr( $amsteam_prefix . 'manager_company' ); ?>" value="<?php echo esc_attr( $amsteam_company ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_licenses"><?php esc_html_e( 'License / ID Number', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_licenses" name="<?php echo esc_attr( $amsteam_prefix . 'manager_licenses' ); ?>" value="<?php echo esc_attr( $amsteam_licenses ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_office_address"><?php esc_html_e( 'Office Address', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_office_address" name="<?php echo esc_attr( $amsteam_prefix . 'manager_office_address' ); ?>" value="<?php echo esc_attr( $amsteam_office_address ); ?>" class="large-text" />
					</td>
				</tr>
			</table>
		</div>

		<!-- Tab 2: Contacts -->
		<div id="amsteam-tab-manager-contacts" class="amsteam-metabox-panel">
			<table class="form-table amsteam-metabox-table">
				<tr>
					<th scope="row">
						<label for="amsteam_manager_email"><?php esc_html_e( 'Email', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="email" id="amsteam_manager_email" name="<?php echo esc_attr( $amsteam_prefix . 'manager_email' ); ?>" value="<?php echo esc_attr( $amsteam_email ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_mobile_number"><?php esc_html_e( 'Mobile Phone', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_mobile_number" name="<?php echo esc_attr( $amsteam_prefix . 'manager_mobile_number' ); ?>" value="<?php echo esc_attr( $amsteam_mobile_number ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_office_number"><?php esc_html_e( 'Office Phone', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_office_number" name="<?php echo esc_attr( $amsteam_prefix . 'manager_office_number' ); ?>" value="<?php echo esc_attr( $amsteam_office_number ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_website_url"><?php esc_html_e( 'Website URL', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="url" id="amsteam_manager_website_url" name="<?php echo esc_attr( $amsteam_prefix . 'manager_website_url' ); ?>" value="<?php echo esc_url( $amsteam_website_url ); ?>" class="regular-text" />
					</td>
				</tr>
			</table>
		</div>

		<!-- Tab 3: Social & Messengers -->
		<div id="amsteam-tab-manager-social" class="amsteam-metabox-panel">
			<table class="form-table amsteam-metabox-table">
				<tr>
					<th scope="row">
						<label for="amsteam_manager_whatsapp"><?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_whatsapp" name="<?php echo esc_attr( $amsteam_prefix . 'manager_whatsapp' ); ?>" value="<?php echo esc_attr( $amsteam_whatsapp ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_telegram"><?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_telegram" name="<?php echo esc_attr( $amsteam_prefix . 'manager_telegram' ); ?>" value="<?php echo esc_attr( $amsteam_telegram ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_skype"><?php esc_html_e( 'Skype', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="text" id="amsteam_manager_skype" name="<?php echo esc_attr( $amsteam_prefix . 'manager_skype' ); ?>" value="<?php echo esc_attr( $amsteam_skype ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_facebook_url"><?php esc_html_e( 'Facebook URL', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="url" id="amsteam_manager_facebook_url" name="<?php echo esc_attr( $amsteam_prefix . 'manager_facebook_url' ); ?>" value="<?php echo esc_url( $amsteam_facebook ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_twitter_url"><?php esc_html_e( 'Twitter / X URL', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="url" id="amsteam_manager_twitter_url" name="<?php echo esc_attr( $amsteam_prefix . 'manager_twitter_url' ); ?>" value="<?php echo esc_url( $amsteam_twitter ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_instagram_url"><?php esc_html_e( 'Instagram URL', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="url" id="amsteam_manager_instagram_url" name="<?php echo esc_attr( $amsteam_prefix . 'manager_instagram_url' ); ?>" value="<?php echo esc_url( $amsteam_instagram ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_linkedin_url"><?php esc_html_e( 'LinkedIn URL', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="url" id="amsteam_manager_linkedin_url" name="<?php echo esc_attr( $amsteam_prefix . 'manager_linkedin_url' ); ?>" value="<?php echo esc_url( $amsteam_linkedin ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_youtube_url"><?php esc_html_e( 'YouTube URL', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="url" id="amsteam_manager_youtube_url" name="<?php echo esc_attr( $amsteam_prefix . 'manager_youtube_url' ); ?>" value="<?php echo esc_url( $amsteam_youtube ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="amsteam_manager_tiktok_url"><?php esc_html_e( 'TikTok URL', 'amsteam-car-moto-stock' ); ?></label>
					</th>
					<td>
						<input type="url" id="amsteam_manager_tiktok_url" name="<?php echo esc_attr( $amsteam_prefix . 'manager_tiktok_url' ); ?>" value="<?php echo esc_url( $amsteam_tiktok ); ?>" class="regular-text" />
					</td>
				</tr>
			</table>
		</div>
	</div>
</div>
