<?php
/**
 * Shortcodes registry and renderers for AMSteam Car & Moto Stock.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Shortcodes' ) ) {

	/**
	 * Class Amsteam_Shortcodes.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Shortcodes {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Shortcodes|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Shortcodes
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register shortcodes if enabled in plugin options.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'query_vars', array( $this, 'register_query_vars' ) );

			if ( 1 !== absint( amsteam_get_option( 'enable_shortcodes', 1 ) ) ) {
				return;
			}

			$shortcodes = array(
				'amsteam_cars'              => 'render_cars',
				'amsteam_featured_cars'     => 'render_featured_cars',
				'amsteam_car_carousel'      => 'render_car_carousel',
				'amsteam_search'            => 'render_search',
				'amsteam_advanced_search'   => 'render_advanced_search',
				'amsteam_compare'           => 'render_compare',
				'amsteam_managers'          => 'render_managers',
				'amsteam_dealers'           => 'render_dealers',
				'amsteam_account'           => 'render_account',
				'amsteam_dashboard'         => 'render_account_placeholder',
				'amsteam_submit_car'        => 'render_account_placeholder',
				'amsteam_my_cars'           => 'render_account_placeholder',
				'amsteam_profile'           => 'render_account_placeholder',
				'amsteam_my_favorites'      => 'render_account_placeholder',
				'amsteam_my_save_search'    => 'render_account_placeholder',
				'amsteam_package'           => 'render_account_placeholder',
				'amsteam_payment'           => 'render_account_placeholder',
				'amsteam_payment_completed' => 'render_account_placeholder',
				'amsteam_my_invoices'       => 'render_account_placeholder',
				'amsteam_login'             => 'render_account_placeholder',
				'amsteam_register'          => 'render_account_placeholder',
			);

			foreach ( $shortcodes as $tag => $method ) {
				add_shortcode( $tag, array( $this, $method ) );
			}
		}

		/**
		 * Register custom query variables for unified account container.
		 *
		 * @since  1.0.0
		 * @param  array<int, string> $vars Registered query vars.
		 * @return array<int, string>
		 */
		public function register_query_vars( $vars ) {
			if ( ! in_array( 'amsteam_tab', $vars, true ) ) {
				$vars[] = 'amsteam_tab';
			}

			return $vars;
		}

		/**
		 * Render [amsteam_account] unified account container shortcode.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render_account( $atts ) {
			$atts = shortcode_atts(
				array(
					'tab' => 'dashboard',
				),
				is_array( $atts ) ? $atts : array(),
				'amsteam_account'
			);

			$tab_map = array(
				'dashboard'         => 'amsteam_dashboard',
				'submit_car'        => 'amsteam_submit_car',
				'my_cars'           => 'amsteam_my_cars',
				'my_profile'        => 'amsteam_profile',
				'my_favorites'      => 'amsteam_my_favorites',
				'my_save_search'    => 'amsteam_my_save_search',
				'packages'          => 'amsteam_package',
				'payment'           => 'amsteam_payment',
				'payment_completed' => 'amsteam_payment_completed',
				'my_invoices'       => 'amsteam_my_invoices',
			);

			$requested_tab = sanitize_key( (string) get_query_var( 'amsteam_tab', '' ) );
			if ( '' === $requested_tab ) {
				$requested_tab = sanitize_key( (string) $atts['tab'] );
			}

			$target_tag = isset( $tab_map[ $requested_tab ] ) ? $tab_map[ $requested_tab ] : 'amsteam_dashboard';

			return $this->render_account_placeholder( $atts, null, $target_tag );
		}

		/**
		 * Render account and billing shortcodes via extensible filters (Stage 10).
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts    Shortcode attributes.
		 * @param  string|null                 $content Shortcode content.
		 * @param  string                      $tag     Shortcode tag name.
		 * @return string
		 */
		public function render_account_placeholder( $atts, $content = null, $tag = '' ) {
			$atts = is_array( $atts ) ? $atts : array();

			/**
			 * Filter output for account, submission, and billing shortcodes.
			 *
			 * @since 1.0.0
			 * @param string               $output Rendered HTML.
			 * @param array<string, mixed> $atts   Shortcode attributes.
			 */
			$output = (string) apply_filters( 'amsteam_shortcode_' . sanitize_key( $tag ), '', $atts );

			if ( '' !== $output ) {
				return wp_kses( $output, amsteam_get_allowed_shortcode_html() );
			}

			return '<div class="amsteam-info-notice"><p>' . esc_html__( 'This section is being configured.', 'amsteam-car-moto-stock' ) . '</p></div>';
		}

		/**
		 * Render [amsteam_cars] vehicle catalog shortcode.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render_cars( $atts ) {
			$atts = shortcode_atts(
				array(
					'layout'     => (string) amsteam_get_option( 'default_archive_layout', 'grid' ),
					'columns'    => (string) amsteam_get_option( 'archive_grid_columns', 3 ),
					'per_page'   => (string) amsteam_get_option( 'vehicles_per_page', 12 ),
					'featured'   => '',
					'car_type'   => '',
					'car_make'   => '',
					'car_body'   => '',
					'car_status' => '',
					'car_label'  => '',
					'car_city'   => '',
					'manager_id' => '0',
					'dealer'     => '',
					'orderby'    => 'date',
					'order'      => 'DESC',
					'pagination' => '1',
				),
				is_array( $atts ) ? $atts : array(),
				'amsteam_cars'
			);

			$layout = in_array( $atts['layout'], array( 'grid', 'list' ), true ) ? $atts['layout'] : 'grid';
			$cols   = absint( $atts['columns'] );
			if ( ! in_array( $cols, array( 2, 3, 4 ), true ) ) {
				$cols = 3;
			}

			$per_page   = max( 1, absint( $atts['per_page'] ) );
			$show_pager = '1' === (string) $atts['pagination'];
			$paged      = $show_pager ? max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) ) : 1;

			$query_args = $this->build_cars_query_args( $atts, $per_page, $paged );
			$cars_query = new WP_Query( $query_args );

			ob_start();
			?>
			<div class="amsteam-shortcode-cars">
				<?php if ( $cars_query->have_posts() ) : ?>
					<div class="amsteam-cars-loop amsteam-layout-<?php echo esc_attr( $layout ); ?> amsteam-cols-<?php echo esc_attr( (string) $cols ); ?>">
						<?php
						while ( $cars_query->have_posts() ) :
							$cars_query->the_post();
							amsteam_get_template( 'content-car.php' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<?php
					if ( $show_pager ) {
						amsteam_get_template(
							'global/pagination.php',
							array( 'max_num_pages' => $cars_query->max_num_pages )
						);
					}
					?>
				<?php else : ?>
					<div class="amsteam-no-results">
						<p><?php esc_html_e( 'No vehicles found.', 'amsteam-car-moto-stock' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
			<?php
			return (string) ob_get_clean();
		}

		/**
		 * Render [amsteam_featured_cars] shortcode.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render_featured_cars( $atts ) {
			$atts               = is_array( $atts ) ? $atts : array();
			$atts['featured']   = '1';
			$atts['pagination'] = isset( $atts['pagination'] ) ? $atts['pagination'] : '0';

			return $this->render_cars( $atts );
		}

		/**
		 * Render [amsteam_car_carousel] Swiper slider shortcode.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render_car_carousel( $atts ) {
			$atts = shortcode_atts(
				array(
					'per_page'   => '9',
					'featured'   => '',
					'car_type'   => '',
					'car_make'   => '',
					'car_body'   => '',
					'car_status' => '',
					'car_label'  => '',
					'car_city'   => '',
					'manager_id' => '0',
					'dealer'     => '',
					'orderby'    => 'date',
					'order'      => 'DESC',
				),
				is_array( $atts ) ? $atts : array(),
				'amsteam_car_carousel'
			);

			wp_enqueue_style( 'swiper' );
			wp_enqueue_script( 'swiper' );

			$per_page   = max( 1, absint( $atts['per_page'] ) );
			$query_args = $this->build_cars_query_args( $atts, $per_page, 1 );
			$cars_query = new WP_Query( $query_args );

			if ( ! $cars_query->have_posts() ) {
				return '';
			}

			ob_start();
			?>
			<div class="swiper amsteam-cars-carousel">
				<div class="swiper-wrapper">
					<?php
					while ( $cars_query->have_posts() ) :
						$cars_query->the_post();
						?>
						<div class="swiper-slide">
							<?php amsteam_get_template( 'content-car.php' ); ?>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<div class="swiper-button-prev"></div>
				<div class="swiper-button-next"></div>
			</div>
			<?php
			return (string) ob_get_clean();
		}

		/**
		 * Render [amsteam_search] search form shortcode.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render_search( $atts ) {
			$atts = shortcode_atts(
				array(
					'style' => (string) amsteam_get_option( 'search_form_style', 'compact' ),
				),
				is_array( $atts ) ? $atts : array(),
				'amsteam_search'
			);

			$style = in_array( $atts['style'], array( 'compact', 'expanded' ), true ) ? $atts['style'] : 'compact';

			return amsteam_get_template_html(
				'search-form.php',
				array( 'style' => $style )
			);
		}

		/**
		 * Render [amsteam_advanced_search] full search & results page shortcode.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render_advanced_search( $atts ) {
			$atts = shortcode_atts(
				array(
					'layout'   => (string) amsteam_get_option( 'default_archive_layout', 'grid' ),
					'columns'  => (string) amsteam_get_option( 'archive_grid_columns', 3 ),
					'per_page' => (string) amsteam_get_option( 'vehicles_per_page', 12 ),
				),
				is_array( $atts ) ? $atts : array(),
				'amsteam_advanced_search'
			);

			$layout = in_array( $atts['layout'], array( 'grid', 'list' ), true ) ? $atts['layout'] : 'grid';
			$cols   = absint( $atts['columns'] );
			if ( ! in_array( $cols, array( 2, 3, 4 ), true ) ) {
				$cols = 3;
			}

			$per_page = max( 1, absint( $atts['per_page'] ) );
			$paged    = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
			$params   = Amsteam_Search::get_current_request_params();

			$hook_callback = static function ( $q ) use ( $params, &$hook_callback ) {
				if ( 'amsteam_car' === $q->get( 'post_type' ) ) {
					remove_action( 'pre_get_posts', $hook_callback, 20 );
					Amsteam_Search::apply_params_to_query( $q, $params );
				}
			};

			add_action( 'pre_get_posts', $hook_callback, 20 );
			$search_query = new WP_Query(
				array(
					'post_type'      => 'amsteam_car',
					'post_status'    => 'publish',
					'posts_per_page' => $per_page,
					'paged'          => $paged,
				)
			);
			remove_action( 'pre_get_posts', $hook_callback, 20 );

			$found       = absint( $search_query->found_posts );
			$active_args = class_exists( 'Amsteam_Save_Search' )
				? Amsteam_Save_Search::normalize_filter_params( $params )
				: $params;
			$has_filters = ! empty( $active_args );

			ob_start();
			?>
			<div class="amsteam-advanced-search-page">
				<?php amsteam_get_template( 'search-form.php', array( 'style' => 'compact' ) ); ?>

				<div class="amsteam-archive-toolbar">
					<div class="amsteam-archive-count">
						<?php
						if ( $has_filters ) {
							printf(
								/* translators: %s: number of vehicles found */
								esc_html( _n( '%s vehicle found', '%s vehicles found', $found, 'amsteam-car-moto-stock' ) ),
								'<strong>' . esc_html( number_format_i18n( $found ) ) . '</strong>'
							);
						} else {
							echo '<strong>' . esc_html__( 'All Vehicles', 'amsteam-car-moto-stock' ) . '</strong>';
						}
						?>
					</div>
				</div>

				<?php if ( $search_query->have_posts() ) : ?>
					<div class="amsteam-cars-loop amsteam-layout-<?php echo esc_attr( $layout ); ?> amsteam-cols-<?php echo esc_attr( (string) $cols ); ?>">
						<?php
						while ( $search_query->have_posts() ) :
							$search_query->the_post();
							amsteam_get_template( 'content-car.php' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<?php
					amsteam_get_template(
						'global/pagination.php',
						array( 'max_num_pages' => $search_query->max_num_pages )
					);
					?>
				<?php else : ?>
					<div class="amsteam-no-results">
						<p><?php esc_html_e( 'No vehicles found matching your criteria.', 'amsteam-car-moto-stock' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
			<?php
			return (string) ob_get_clean();
		}

		/**
		 * Render [amsteam_compare] comparison table shortcode.
		 *
		 * @since  1.0.0
		 * @return string
		 */
		public function render_compare() {
			return amsteam_get_template_html( 'compare-cars.php' );
		}

		/**
		 * Render [amsteam_managers] managers directory shortcode.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render_managers( $atts ) {
			$atts = shortcode_atts(
				array(
					'layout'   => (string) amsteam_get_option( 'managers_archive_layout', 'grid' ),
					'columns'  => '3',
					'per_page' => (string) amsteam_get_option( 'managers_per_page', 12 ),
					'dealer'   => '',
				),
				is_array( $atts ) ? $atts : array(),
				'amsteam_managers'
			);

			$layout = in_array( $atts['layout'], array( 'grid', 'list', 'carousel' ), true ) ? $atts['layout'] : 'grid';
			$cols   = absint( $atts['columns'] );
			if ( ! in_array( $cols, array( 2, 3, 4 ), true ) ) {
				$cols = 3;
			}

			if ( 'carousel' === $layout ) {
				wp_enqueue_style( 'swiper' );
				wp_enqueue_script( 'swiper' );
			}

			$per_page   = max( 1, absint( $atts['per_page'] ) );
			$paged      = 'carousel' === $layout ? 1 : max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
			$query_args = array(
				'post_type'           => 'amsteam_manager',
				'post_status'         => 'publish',
				'posts_per_page'      => $per_page,
				'paged'               => $paged,
				'orderby'             => 'title',
				'order'               => 'ASC',
				'ignore_sticky_posts' => true,
			);

			$dealer_slug = sanitize_title( (string) $atts['dealer'] );
			if ( '' !== $dealer_slug ) {
				$dealer_term = get_term_by( 'slug', $dealer_slug, 'amsteam_dealer' );
				if ( $dealer_term instanceof WP_Term ) {
					$obj_ids                = get_objects_in_term( (int) $dealer_term->term_id, 'amsteam_dealer' );
					$clean                  = ! is_wp_error( $obj_ids ) && is_array( $obj_ids ) ? array_filter( array_map( 'absint', $obj_ids ) ) : array();
					$query_args['post__in'] = ! empty( $clean ) ? $clean : array( 0 );
				} else {
					$query_args['post__in'] = array( 0 );
				}
			}

			$mgr_query = new WP_Query( $query_args );

			ob_start();
			?>
			<div class="amsteam-shortcode-managers">
				<?php if ( $mgr_query->have_posts() ) : ?>
					<?php if ( 'carousel' === $layout ) : ?>
						<div class="swiper amsteam-managers-carousel">
							<div class="swiper-wrapper">
								<?php
								while ( $mgr_query->have_posts() ) :
									$mgr_query->the_post();
									?>
									<div class="swiper-slide">
										<?php amsteam_get_template( 'content-manager.php' ); ?>
									</div>
									<?php
								endwhile;
								wp_reset_postdata();
								?>
							</div>
							<div class="swiper-button-prev"></div>
							<div class="swiper-button-next"></div>
						</div>
					<?php else : ?>
						<div class="amsteam-managers-loop amsteam-layout-<?php echo esc_attr( $layout ); ?> amsteam-cols-<?php echo esc_attr( (string) $cols ); ?>">
							<?php
							while ( $mgr_query->have_posts() ) :
								$mgr_query->the_post();
								amsteam_get_template( 'content-manager.php' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
						<?php
						amsteam_get_template(
							'global/pagination.php',
							array( 'max_num_pages' => $mgr_query->max_num_pages )
						);
						?>
					<?php endif; ?>
				<?php else : ?>
					<div class="amsteam-no-results">
						<p><?php esc_html_e( 'No managers found.', 'amsteam-car-moto-stock' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
			<?php
			return (string) ob_get_clean();
		}

		/**
		 * Render [amsteam_dealers] dealerships directory shortcode.
		 *
		 * @since  1.0.0
		 * @param  array<string, mixed>|string $atts Shortcode attributes.
		 * @return string
		 */
		public function render_dealers( $atts ) {
			$atts = shortcode_atts(
				array(
					'columns'    => '3',
					'number'     => (string) amsteam_get_option( 'dealers_per_page', 12 ),
					'hide_empty' => '0',
				),
				is_array( $atts ) ? $atts : array(),
				'amsteam_dealers'
			);

			$cols = absint( $atts['columns'] );
			if ( ! in_array( $cols, array( 2, 3, 4 ), true ) ) {
				$cols = 3;
			}

			$terms = get_terms(
				array(
					'taxonomy'   => 'amsteam_dealer',
					'hide_empty' => '1' === (string) $atts['hide_empty'],
					'number'     => max( 1, absint( $atts['number'] ) ),
					'orderby'    => 'name',
					'order'      => 'ASC',
				)
			);

			$dealers = array();
			if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
				foreach ( $terms as $term ) {
					$info = amsteam_get_dealer_info( (int) $term->term_id );
					if ( ! empty( $info ) ) {
						$dealers[] = $info;
					}
				}
			}

			return amsteam_get_template_html(
				'shortcodes/dealers.php',
				array(
					'dealers' => $dealers,
					'columns' => $cols,
				)
			);
		}

		/**
		 * Build WP_Query arguments for vehicle shortcodes without slow meta_query or tax_query.
		 *
		 * @since  1.0.0
		 * @param  array<string, string> $atts     Parsed shortcode attributes.
		 * @param  int                   $per_page Items per page.
		 * @param  int                   $paged    Current page number.
		 * @return array<string, mixed>
		 */
		private function build_cars_query_args( $atts, $per_page, $paged ) {
			$prefix    = AMSTEAM_METABOX_PREFIX;
			$order     = 'ASC' === strtoupper( (string) $atts['order'] ) ? 'ASC' : 'DESC';
			$orderby   = sanitize_key( (string) $atts['orderby'] );
			$featured  = '1' === (string) $atts['featured'];
			$mgr_id    = absint( $atts['manager_id'] );
			$dlr_slug  = sanitize_title( (string) $atts['dealer'] );
			$tax_list  = array( 'car_type', 'car_make', 'car_body', 'car_status', 'car_label', 'car_city' );
			$id_groups = array();

			foreach ( $tax_list as $tax ) {
				$slug = isset( $atts[ $tax ] ) ? sanitize_title( (string) $atts[ $tax ] ) : '';
				if ( '' === $slug ) {
					continue;
				}
				$tax_name = 'amsteam_' . $tax;
				$term     = get_term_by( 'slug', $slug, $tax_name );
				if ( ! ( $term instanceof WP_Term ) ) {
					$id_groups[] = array();
					break;
				}
				$term_ids = array( (int) $term->term_id );
				$children = get_term_children( (int) $term->term_id, $tax_name );
				if ( ! is_wp_error( $children ) && ! empty( $children ) ) {
					$term_ids = array_merge( $term_ids, array_map( 'absint', $children ) );
				}
				$objs        = get_objects_in_term( $term_ids, $tax_name );
				$id_groups[] = ! is_wp_error( $objs ) && is_array( $objs ) ? array_map( 'absint', $objs ) : array();
			}

			if ( $mgr_id > 0 ) {
				$id_groups[] = amsteam_get_manager_car_ids( $mgr_id );
			}

			$pool_limit = absint( apply_filters( 'amsteam_shortcode_pool_limit', 1000 ) );
			$pool_limit = $pool_limit > 0 ? $pool_limit : 1000;

			if ( '' !== $dlr_slug ) {
				$dlr_term = get_term_by( 'slug', $dlr_slug, 'amsteam_dealer' );
				if ( $dlr_term instanceof WP_Term ) {
					$dlr_args    = amsteam_get_dealer_cars_query_args( (int) $dlr_term->term_id, $pool_limit, 1 );
					$id_groups[] = isset( $dlr_args['post__in'] ) ? (array) $dlr_args['post__in'] : array();
				} else {
					$id_groups[] = array();
				}
			}

			$meta_sort_map = array(
				'price'   => 'car_price_calculated',
				'mileage' => 'car_mileage',
				'year'    => 'car_year',
			);
			$is_meta_sort  = isset( $meta_sort_map[ $orderby ] );

			if ( empty( $id_groups ) && ! $featured && ! $is_meta_sort ) {
				return array(
					'post_type'           => 'amsteam_car',
					'post_status'         => 'publish',
					'posts_per_page'      => $per_page,
					'paged'               => $paged,
					'orderby'             => 'rand' === $orderby ? 'rand' : 'date',
					'order'               => $order,
					'ignore_sticky_posts' => true,
				);
			}

			$pool = get_posts(
				array(
					'post_type'              => 'amsteam_car',
					'post_status'            => 'publish',
					'posts_per_page'         => $pool_limit,
					'fields'                 => 'ids',
					'orderby'                => 'date',
					'order'                  => $order,
					'no_found_rows'          => true,
					'update_post_meta_cache' => $featured || $is_meta_sort,
					'update_post_term_cache' => false,
				)
			);

			$pool = is_array( $pool ) ? array_map( 'absint', $pool ) : array();

			foreach ( $id_groups as $group ) {
				$pool = array_values( array_intersect( $pool, $group ) );
			}

			if ( $featured && ! empty( $pool ) ) {
				$pool = array_values(
					array_filter(
						$pool,
						static function ( $cid ) use ( $prefix ) {
							return 1 === (int) get_post_meta( $cid, $prefix . 'car_featured', true );
						}
					)
				);
			}

			if ( $is_meta_sort && ! empty( $pool ) ) {
				$meta_key = $prefix . $meta_sort_map[ $orderby ];
				usort(
					$pool,
					static function ( $a, $b ) use ( $meta_key, $order ) {
						$va = (float) get_post_meta( $a, $meta_key, true );
						$vb = (float) get_post_meta( $b, $meta_key, true );
						return 'ASC' === $order ? ( $va <=> $vb ) : ( $vb <=> $va );
					}
				);
			} elseif ( 'rand' === $orderby && ! empty( $pool ) ) {
				shuffle( $pool );
			}

			return array(
				'post_type'           => 'amsteam_car',
				'post_status'         => 'publish',
				'post__in'            => ! empty( $pool ) ? $pool : array( 0 ),
				'orderby'             => 'post__in',
				'posts_per_page'      => $per_page,
				'paged'               => $paged,
				'ignore_sticky_posts' => true,
			);
		}
	}
}


