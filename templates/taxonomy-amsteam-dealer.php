<?php
/**
 * The template for displaying single dealership (dealer taxonomy) archive pages.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/taxonomy-amsteam-dealer.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_term   = get_queried_object();
$amsteam_dealer = ( $amsteam_term instanceof WP_Term ) ? amsteam_get_dealer_info( $amsteam_term->term_id ) : array();

if ( empty( $amsteam_dealer ) ) {
	return;
}

$amsteam_hide_contacts = 1 === absint( amsteam_get_option( 'hide_contact_from_guests', 0 ) ) && ! is_user_logged_in();
$amsteam_login_url     = amsteam_get_permalink( 'login' );
if ( '' === $amsteam_login_url ) {
	$amsteam_login_url = wp_login_url( $amsteam_dealer['url'] );
}

$amsteam_show_map      = 1 === absint( amsteam_get_option( 'enable_dealer_map', 1 ) ) && class_exists( 'Amsteam_Map' ) && Amsteam_Map::get_instance()->is_enabled();
$amsteam_show_managers = 1 === absint( amsteam_get_option( 'enable_dealer_managers_list', 1 ) );
$amsteam_show_vehicles = 1 === absint( amsteam_get_option( 'enable_manager_vehicles', 1 ) );
$amsteam_show_form     = 1 === absint( amsteam_get_option( 'enable_manager_contact_form', 1 ) );
$amsteam_show_dir      = 1 === absint( amsteam_get_option( 'enable_map_directions', 1 ) );

$amsteam_whatsapp_url = amsteam_get_whatsapp_url( $amsteam_dealer['whatsapp'] );
$amsteam_telegram_url = amsteam_get_telegram_url( $amsteam_dealer['telegram'] );

$amsteam_lat = '';
$amsteam_lng = '';
if ( '' !== $amsteam_dealer['map_location'] && false !== strpos( $amsteam_dealer['map_location'], ',' ) ) {
	list( $amsteam_raw_lat, $amsteam_raw_lng ) = explode( ',', $amsteam_dealer['map_location'], 2 );
	$amsteam_lat                               = trim( $amsteam_raw_lat );
	$amsteam_lng                               = trim( $amsteam_raw_lng );
}
$amsteam_has_coords = is_numeric( $amsteam_lat ) && is_numeric( $amsteam_lng );

amsteam_get_header();

amsteam_get_template( 'global/wrapper-start.php' );
?>

<div id="dealer-<?php echo esc_attr( (string) $amsteam_dealer['id'] ); ?>" class="amsteam-single-dealer-wrap">
	<!-- Dealership Header Card -->
	<header class="amsteam-profile-header">
		<div class="amsteam-profile-avatar amsteam-dealer-logo">
			<img src="<?php echo esc_url( $amsteam_dealer['logo'] ); ?>" alt="<?php echo esc_attr( $amsteam_dealer['name'] ); ?>" />
		</div>

		<div class="amsteam-profile-details">
			<h1 class="amsteam-profile-title"><?php echo esc_html( $amsteam_dealer['name'] ); ?></h1>

			<ul class="amsteam-profile-meta">
				<?php if ( '' !== $amsteam_dealer['address'] ) : ?>
					<li>
						<strong><?php esc_html_e( 'Address:', 'amsteam-car-moto-stock' ); ?></strong>
						<?php echo esc_html( $amsteam_dealer['address'] ); ?>
					</li>
				<?php endif; ?>

				<?php if ( '' !== $amsteam_dealer['license'] ) : ?>
					<li>
						<strong><?php esc_html_e( 'License / Tax ID:', 'amsteam-car-moto-stock' ); ?></strong>
						<?php echo esc_html( $amsteam_dealer['license'] ); ?>
					</li>
				<?php endif; ?>

				<?php if ( '' !== $amsteam_dealer['website'] ) : ?>
					<li>
						<strong><?php esc_html_e( 'Website:', 'amsteam-car-moto-stock' ); ?></strong>
						<a href="<?php echo esc_url( $amsteam_dealer['website'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( $amsteam_dealer['website'] ); ?>
						</a>
					</li>
				<?php endif; ?>
			</ul>

			<?php if ( $amsteam_hide_contacts ) : ?>
				<div class="amsteam-profile-login-notice">
					<p><?php esc_html_e( 'Contact details are visible to registered users only.', 'amsteam-car-moto-stock' ); ?></p>
					<a href="<?php echo esc_url( $amsteam_login_url ); ?>" class="amsteam-btn amsteam-btn-outline">
						<?php esc_html_e( 'Sign In to View Contacts', 'amsteam-car-moto-stock' ); ?>
					</a>
				</div>
			<?php else : ?>
				<div class="amsteam-profile-contacts">
					<?php if ( '' !== $amsteam_dealer['phone'] ) : ?>
						<?php $amsteam_tel_href = preg_replace( '/[^0-9+]/', '', $amsteam_dealer['phone'] ); ?>
						<a href="tel:<?php echo esc_attr( $amsteam_tel_href ); ?>" class="amsteam-btn amsteam-btn-primary">
							<?php echo esc_html( $amsteam_dealer['phone'] ); ?>
						</a>
					<?php endif; ?>

					<?php if ( '' !== $amsteam_dealer['email'] ) : ?>
						<a href="mailto:<?php echo esc_attr( $amsteam_dealer['email'] ); ?>" class="amsteam-btn amsteam-btn-outline">
							<?php echo esc_html( $amsteam_dealer['email'] ); ?>
						</a>
					<?php endif; ?>

					<?php if ( '' !== $amsteam_whatsapp_url ) : ?>
						<a href="<?php echo esc_url( $amsteam_whatsapp_url ); ?>" class="amsteam-btn amsteam-btn-outline" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'WhatsApp', 'amsteam-car-moto-stock' ); ?>
						</a>
					<?php endif; ?>

					<?php if ( '' !== $amsteam_telegram_url ) : ?>
						<a href="<?php echo esc_url( $amsteam_telegram_url ); ?>" class="amsteam-btn amsteam-btn-outline" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Telegram', 'amsteam-car-moto-stock' ); ?>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $amsteam_dealer['socials'] ) ) : ?>
					<div class="amsteam-social-links">
						<?php foreach ( $amsteam_dealer['socials'] as $amsteam_net => $amsteam_net_url ) : ?>
							<a href="<?php echo esc_url( $amsteam_net_url ); ?>" class="amsteam-social-link amsteam-social-<?php echo esc_attr( $amsteam_net ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( ucfirst( $amsteam_net ) ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</header>

	<!-- Main Content + Optional Contact Sidebar -->
	<div class="amsteam-profile-grid<?php echo $amsteam_show_form ? ' has-sidebar' : ''; ?>">
		<div class="amsteam-profile-main">
			<?php if ( '' !== trim( $amsteam_dealer['description'] ) ) : ?>
				<section class="amsteam-single-section amsteam-dealer-bio">
					<h2 class="amsteam-section-title"><?php esc_html_e( 'About Dealership', 'amsteam-car-moto-stock' ); ?></h2>
					<div class="amsteam-entry-content">
						<?php echo wp_kses_post( wpautop( $amsteam_dealer['description'] ) ); ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( $amsteam_show_map && $amsteam_has_coords ) : ?>
				<section class="amsteam-single-section amsteam-dealer-location">
					<h2 class="amsteam-section-title"><?php esc_html_e( 'Location', 'amsteam-car-moto-stock' ); ?></h2>
					<?php if ( '' !== $amsteam_dealer['address'] ) : ?>
						<p class="amsteam-location-address"><?php echo esc_html( $amsteam_dealer['address'] ); ?></p>
					<?php endif; ?>

					<div class="amsteam-single-map-canvas"
						data-lat="<?php echo esc_attr( $amsteam_lat ); ?>"
						data-lng="<?php echo esc_attr( $amsteam_lng ); ?>"
						data-title="<?php echo esc_attr( $amsteam_dealer['name'] ); ?>">
					</div>

					<?php if ( $amsteam_show_dir ) : ?>
						<form class="amsteam-directions-form" data-dest-lat="<?php echo esc_attr( $amsteam_lat ); ?>" data-dest-lng="<?php echo esc_attr( $amsteam_lng ); ?>">
							<label for="amsteam-dealer-directions-origin" class="screen-reader-text"><?php esc_html_e( 'Your starting address', 'amsteam-car-moto-stock' ); ?></label>
							<input type="text" id="amsteam-dealer-directions-origin" class="amsteam-input amsteam-directions-input" placeholder="<?php esc_attr_e( 'Enter your address to get directions...', 'amsteam-car-moto-stock' ); ?>" />
							<button type="submit" class="amsteam-btn amsteam-btn-primary">
								<?php esc_html_e( 'Get Directions', 'amsteam-car-moto-stock' ); ?>
							</button>
						</form>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php if ( $amsteam_show_managers && ! empty( $amsteam_dealer['manager_ids'] ) ) : ?>
				<?php
				$amsteam_team_q = new WP_Query(
					array(
						'post_type'           => 'amsteam_manager',
						'post_status'         => 'publish',
						'post__in'            => $amsteam_dealer['manager_ids'],
						'posts_per_page'      => count( $amsteam_dealer['manager_ids'] ),
						'orderby'             => 'title',
						'order'               => 'ASC',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
				?>
				<?php if ( $amsteam_team_q->have_posts() ) : ?>
					<section class="amsteam-single-section amsteam-dealer-team">
						<h2 class="amsteam-section-title"><?php esc_html_e( 'Our Managers', 'amsteam-car-moto-stock' ); ?></h2>
						<div class="amsteam-managers-loop amsteam-layout-grid amsteam-cols-<?php echo $amsteam_show_form ? '2' : '3'; ?>">
							<?php
							while ( $amsteam_team_q->have_posts() ) :
								$amsteam_team_q->the_post();
								amsteam_get_template( 'content-manager.php' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</section>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( $amsteam_show_vehicles ) : ?>
				<?php
				$amsteam_paged     = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
				$amsteam_per_page  = absint( amsteam_get_option( 'vehicles_per_page', 12 ) );
				$amsteam_cars_args = amsteam_get_dealer_cars_query_args( $amsteam_dealer['id'], $amsteam_per_page > 0 ? $amsteam_per_page : 12, $amsteam_paged );
				$amsteam_cars_q    = ! empty( $amsteam_cars_args ) ? new WP_Query( $amsteam_cars_args ) : null;
				?>
				<section class="amsteam-single-section amsteam-dealer-vehicles">
					<h2 class="amsteam-section-title">
						<?php
						printf(
							/* translators: %s: dealership name */
							esc_html__( 'Vehicles at %s', 'amsteam-car-moto-stock' ),
							esc_html( $amsteam_dealer['name'] )
						);
						?>
					</h2>

					<?php if ( $amsteam_cars_q instanceof WP_Query && $amsteam_cars_q->have_posts() ) : ?>
						<div class="amsteam-cars-loop amsteam-layout-grid amsteam-cols-<?php echo $amsteam_show_form ? '2' : '3'; ?>">
							<?php
							while ( $amsteam_cars_q->have_posts() ) :
								$amsteam_cars_q->the_post();
								amsteam_get_template( 'content-car.php' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>

						<?php
						amsteam_get_template(
							'global/pagination.php',
							array( 'max_num_pages' => $amsteam_cars_q->max_num_pages )
						);
						?>
					<?php else : ?>
						<p class="amsteam-no-results"><?php esc_html_e( 'No active vehicles listed at this dealership yet.', 'amsteam-car-moto-stock' ); ?></p>
					<?php endif; ?>
				</section>
			<?php endif; ?>
		</div>

		<?php if ( $amsteam_show_form ) : ?>
			<aside class="amsteam-profile-sidebar">
				<div class="amsteam-seller-box">
					<form class="amsteam-contact-seller-form" method="post" action="">
						<h3 class="amsteam-seller-form-title amsteam-no-border">
							<?php
							printf(
								/* translators: %s: dealership name */
								esc_html__( 'Contact %s', 'amsteam-car-moto-stock' ),
								esc_html( $amsteam_dealer['name'] )
							);
							?>
						</h3>
						<input type="hidden" name="dealer_id" value="<?php echo esc_attr( (string) $amsteam_dealer['id'] ); ?>" />
						<?php wp_nonce_field( 'amsteam_contact_seller', 'amsteam_contact_nonce' ); ?>

						<div class="amsteam-form-group amsteam-hp-field" aria-hidden="true">
							<input type="text" name="amsteam_website_hp" value="" tabindex="-1" autocomplete="off" />
						</div>

						<div class="amsteam-form-group">
							<label for="amsteam-dlr-sender-name" class="screen-reader-text"><?php esc_html_e( 'Your Name', 'amsteam-car-moto-stock' ); ?></label>
							<input type="text" id="amsteam-dlr-sender-name" name="sender_name" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Name *', 'amsteam-car-moto-stock' ); ?>" required="required" />
						</div>

						<div class="amsteam-form-group">
							<label for="amsteam-dlr-sender-email" class="screen-reader-text"><?php esc_html_e( 'Your Email', 'amsteam-car-moto-stock' ); ?></label>
							<input type="email" id="amsteam-dlr-sender-email" name="sender_email" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Email *', 'amsteam-car-moto-stock' ); ?>" required="required" />
						</div>

						<div class="amsteam-form-group">
							<label for="amsteam-dlr-sender-phone" class="screen-reader-text"><?php esc_html_e( 'Your Phone', 'amsteam-car-moto-stock' ); ?></label>
							<input type="tel" id="amsteam-dlr-sender-phone" name="sender_phone" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Phone', 'amsteam-car-moto-stock' ); ?>" />
						</div>

						<div class="amsteam-form-group">
							<label for="amsteam-dlr-sender-message" class="screen-reader-text"><?php esc_html_e( 'Message', 'amsteam-car-moto-stock' ); ?></label>
							<textarea id="amsteam-dlr-sender-message" name="message" rows="4" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Message *', 'amsteam-car-moto-stock' ); ?>" required="required"></textarea>
						</div>

						<button type="submit" class="amsteam-btn amsteam-btn-primary amsteam-btn-block">
							<?php esc_html_e( 'Send Message', 'amsteam-car-moto-stock' ); ?>
						</button>
						<div class="amsteam-form-feedback" role="status" aria-live="polite"></div>
					</form>
				</div>
			</aside>
		<?php endif; ?>
	</div>
</div>

<?php
amsteam_get_template( 'global/wrapper-end.php' );

amsteam_get_footer();
