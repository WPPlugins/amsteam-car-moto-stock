<?php
/**
 * The template for displaying single manager profile pages.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/single-amsteam-manager.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

amsteam_get_header();

while ( have_posts() ) :
	the_post();

	$amsteam_manager_id = get_the_ID();
	$amsteam_manager    = amsteam_get_manager_info( $amsteam_manager_id );

	$amsteam_hide_contacts = 1 === absint( amsteam_get_option( 'hide_contact_from_guests', 0 ) ) && ! is_user_logged_in();
	$amsteam_login_url     = amsteam_get_permalink( 'login' );
	if ( '' === $amsteam_login_url ) {
		$amsteam_login_url = wp_login_url( $amsteam_manager['url'] );
	}

	$amsteam_show_vehicles = 1 === absint( amsteam_get_option( 'enable_manager_vehicles', 1 ) );
	$amsteam_show_form     = 1 === absint( amsteam_get_option( 'enable_manager_contact_form', 1 ) );
	$amsteam_show_others   = 1 === absint( amsteam_get_option( 'enable_other_managers', 1 ) );

	$amsteam_whatsapp_url = amsteam_get_whatsapp_url( $amsteam_manager['whatsapp'] );
	$amsteam_telegram_url = amsteam_get_telegram_url( $amsteam_manager['telegram'] );

	amsteam_get_template( 'global/wrapper-start.php' );
	?>

	<div id="manager-<?php echo esc_attr( (string) $amsteam_manager_id ); ?>" <?php post_class( array( 'amsteam-single-manager-wrap' ) ); ?>>
		<!-- Profile Header Card -->
		<header class="amsteam-profile-header">
			<div class="amsteam-profile-avatar">
				<img src="<?php echo esc_url( $amsteam_manager['avatar'] ); ?>" alt="<?php echo esc_attr( $amsteam_manager['name'] ); ?>" />
			</div>

			<div class="amsteam-profile-details">
				<h1 class="amsteam-profile-title"><?php echo esc_html( $amsteam_manager['name'] ); ?></h1>

				<?php if ( '' !== $amsteam_manager['position'] || '' !== $amsteam_manager['company'] ) : ?>
					<p class="amsteam-profile-subtitle">
						<?php
						$amsteam_role_parts = array_filter(
							array(
								$amsteam_manager['position'],
								$amsteam_manager['company'],
							)
						);
						echo esc_html( implode( ' • ', $amsteam_role_parts ) );
						?>
					</p>
				<?php endif; ?>

				<ul class="amsteam-profile-meta">
					<?php if ( '' !== $amsteam_manager['dealer_name'] && '' !== $amsteam_manager['dealer_url'] ) : ?>
						<li>
							<strong><?php esc_html_e( 'Dealership:', 'amsteam-car-moto-stock' ); ?></strong>
							<a href="<?php echo esc_url( $amsteam_manager['dealer_url'] ); ?>">
								<?php echo esc_html( $amsteam_manager['dealer_name'] ); ?>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( '' !== $amsteam_manager['licenses'] ) : ?>
						<li>
							<strong><?php esc_html_e( 'License / ID:', 'amsteam-car-moto-stock' ); ?></strong>
							<?php echo esc_html( $amsteam_manager['licenses'] ); ?>
						</li>
					<?php endif; ?>

					<?php if ( '' !== $amsteam_manager['office_address'] ) : ?>
						<li>
							<strong><?php esc_html_e( 'Address:', 'amsteam-car-moto-stock' ); ?></strong>
							<?php echo esc_html( $amsteam_manager['office_address'] ); ?>
						</li>
					<?php endif; ?>

					<?php if ( '' !== $amsteam_manager['website'] ) : ?>
						<li>
							<strong><?php esc_html_e( 'Website:', 'amsteam-car-moto-stock' ); ?></strong>
							<a href="<?php echo esc_url( $amsteam_manager['website'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $amsteam_manager['website'] ); ?>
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
						<?php if ( '' !== $amsteam_manager['mobile'] ) : ?>
							<?php $amsteam_mob_href = preg_replace( '/[^0-9+]/', '', $amsteam_manager['mobile'] ); ?>
							<a href="tel:<?php echo esc_attr( $amsteam_mob_href ); ?>" class="amsteam-btn amsteam-btn-primary">
								<?php echo esc_html( $amsteam_manager['mobile'] ); ?>
							</a>
						<?php endif; ?>

						<?php if ( '' !== $amsteam_manager['office_phone'] ) : ?>
							<?php $amsteam_off_href = preg_replace( '/[^0-9+]/', '', $amsteam_manager['office_phone'] ); ?>
							<a href="tel:<?php echo esc_attr( $amsteam_off_href ); ?>" class="amsteam-btn amsteam-btn-outline">
								<?php echo esc_html( $amsteam_manager['office_phone'] ); ?>
							</a>
						<?php endif; ?>

						<?php if ( '' !== $amsteam_manager['email'] ) : ?>
							<a href="mailto:<?php echo esc_attr( $amsteam_manager['email'] ); ?>" class="amsteam-btn amsteam-btn-outline">
								<?php echo esc_html( $amsteam_manager['email'] ); ?>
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

					<?php if ( ! empty( $amsteam_manager['socials'] ) ) : ?>
						<div class="amsteam-social-links">
							<?php foreach ( $amsteam_manager['socials'] as $amsteam_net => $amsteam_net_url ) : ?>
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
				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<section class="amsteam-single-section amsteam-manager-bio">
						<h2 class="amsteam-section-title"><?php esc_html_e( 'About Manager', 'amsteam-car-moto-stock' ); ?></h2>
						<div class="amsteam-entry-content">
							<?php the_content(); ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $amsteam_show_vehicles ) : ?>
					<?php
					$amsteam_paged     = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
					$amsteam_per_page  = absint( amsteam_get_option( 'vehicles_per_page', 12 ) );
					$amsteam_cars_args = amsteam_get_manager_cars_query_args( $amsteam_manager_id, $amsteam_per_page > 0 ? $amsteam_per_page : 12, $amsteam_paged );
					$amsteam_cars_q    = ! empty( $amsteam_cars_args ) ? new WP_Query( $amsteam_cars_args ) : null;
					?>
					<section class="amsteam-single-section amsteam-manager-vehicles">
						<h2 class="amsteam-section-title">
							<?php
							printf(
								/* translators: %s: manager name */
								esc_html__( 'Vehicles by %s', 'amsteam-car-moto-stock' ),
								esc_html( $amsteam_manager['name'] )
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
							<p class="amsteam-no-results"><?php esc_html_e( 'No active vehicles listed by this manager yet.', 'amsteam-car-moto-stock' ); ?></p>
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
									/* translators: %s: manager name */
									esc_html__( 'Contact %s', 'amsteam-car-moto-stock' ),
									esc_html( $amsteam_manager['name'] )
								);
								?>
							</h3>
							<input type="hidden" name="manager_id" value="<?php echo esc_attr( (string) $amsteam_manager_id ); ?>" />
							<?php wp_nonce_field( 'amsteam_contact_seller', 'amsteam_contact_nonce' ); ?>

							<div class="amsteam-form-group amsteam-hp-field" aria-hidden="true">
								<input type="text" name="amsteam_website_hp" value="" tabindex="-1" autocomplete="off" />
							</div>

							<div class="amsteam-form-group">
								<label for="amsteam-mgr-sender-name" class="screen-reader-text"><?php esc_html_e( 'Your Name', 'amsteam-car-moto-stock' ); ?></label>
								<input type="text" id="amsteam-mgr-sender-name" name="sender_name" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Name *', 'amsteam-car-moto-stock' ); ?>" required="required" />
							</div>

							<div class="amsteam-form-group">
								<label for="amsteam-mgr-sender-email" class="screen-reader-text"><?php esc_html_e( 'Your Email', 'amsteam-car-moto-stock' ); ?></label>
								<input type="email" id="amsteam-mgr-sender-email" name="sender_email" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Email *', 'amsteam-car-moto-stock' ); ?>" required="required" />
							</div>

							<div class="amsteam-form-group">
								<label for="amsteam-mgr-sender-phone" class="screen-reader-text"><?php esc_html_e( 'Your Phone', 'amsteam-car-moto-stock' ); ?></label>
								<input type="tel" id="amsteam-mgr-sender-phone" name="sender_phone" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Phone', 'amsteam-car-moto-stock' ); ?>" />
							</div>

							<div class="amsteam-form-group">
								<label for="amsteam-mgr-sender-message" class="screen-reader-text"><?php esc_html_e( 'Message', 'amsteam-car-moto-stock' ); ?></label>
								<textarea id="amsteam-mgr-sender-message" name="message" rows="4" class="amsteam-input" placeholder="<?php esc_attr_e( 'Your Message *', 'amsteam-car-moto-stock' ); ?>" required="required"></textarea>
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

		<?php if ( $amsteam_show_others ) : ?>
			<?php
			$amsteam_candidate_ids = array();
			$amsteam_dealer_terms  = get_the_terms( $amsteam_manager_id, 'amsteam_dealer' );

			// 1. Priority: colleagues from the same dealership (dealer taxonomy).
			if ( ! is_wp_error( $amsteam_dealer_terms ) && ! empty( $amsteam_dealer_terms ) ) {
				foreach ( $amsteam_dealer_terms as $amsteam_dealer_term ) {
					$amsteam_dealer_objects = get_objects_in_term( (int) $amsteam_dealer_term->term_id, 'amsteam_dealer' );
					if ( ! is_wp_error( $amsteam_dealer_objects ) && ! empty( $amsteam_dealer_objects ) ) {
						$amsteam_candidate_ids = array_merge(
							$amsteam_candidate_ids,
							array_map( 'absint', $amsteam_dealer_objects )
						);
					}
				}
				$amsteam_candidate_ids = array_values(
					array_diff( array_unique( $amsteam_candidate_ids ), array( $amsteam_manager_id ) )
				);
			}

			// 2. Fallback: general pool of recent published managers (cached query without post__not_in or rand).
			if ( empty( $amsteam_candidate_ids ) ) {
				$amsteam_pool_ids = get_posts(
					array(
						'post_type'              => 'amsteam_manager',
						'post_status'            => 'publish',
						'posts_per_page'         => 12,
						'orderby'                => 'date',
						'order'                  => 'DESC',
						'fields'                 => 'ids',
						'ignore_sticky_posts'    => true,
						'no_found_rows'          => true,
						'update_post_meta_cache' => false,
						'update_post_term_cache' => false,
					)
				);

				if ( is_array( $amsteam_pool_ids ) && ! empty( $amsteam_pool_ids ) ) {
					$amsteam_candidate_ids = array_values(
						array_diff( array_map( 'absint', $amsteam_pool_ids ), array( $amsteam_manager_id ) )
					);
				}
			}

			$amsteam_others_q = null;
			if ( ! empty( $amsteam_candidate_ids ) ) {
				shuffle( $amsteam_candidate_ids );
				$amsteam_selected_ids = array_slice( $amsteam_candidate_ids, 0, 4 );

				$amsteam_others_q = new WP_Query(
					array(
						'post_type'           => 'amsteam_manager',
						'post_status'         => 'publish',
						'post__in'            => $amsteam_selected_ids,
						'orderby'             => 'post__in',
						'posts_per_page'      => 4,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
			}
			?>
			<?php if ( $amsteam_others_q instanceof WP_Query && $amsteam_others_q->have_posts() ) : ?>
				<section class="amsteam-single-section amsteam-other-managers">
					<h2 class="amsteam-section-title"><?php esc_html_e( 'Other Managers', 'amsteam-car-moto-stock' ); ?></h2>
					<div class="amsteam-managers-loop amsteam-layout-grid amsteam-cols-4">
						<?php
						while ( $amsteam_others_q->have_posts() ) :
							$amsteam_others_q->the_post();
							amsteam_get_template( 'content-manager.php' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endif; ?>
		<?php endif; ?>
	</div>

	<?php
	amsteam_get_template( 'global/wrapper-end.php' );
endwhile;

amsteam_get_footer();
