<?php
/**
 * Widget: AMST Cars List.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Widget_Cars' ) ) {

	/**
	 * Class Amsteam_Widget_Cars.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Widget_Cars extends Amsteam_Widget_Base {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->settings = array(
				'title'      => array(
					'type'  => 'text',
					'std'   => esc_html__( 'Featured Vehicles', 'amsteam-car-moto-stock' ),
					'label' => esc_html__( 'Title', 'amsteam-car-moto-stock' ),
				),
				'mode'       => array(
					'type'    => 'select',
					'std'     => 'featured',
					'label'   => esc_html__( 'Display Mode', 'amsteam-car-moto-stock' ),
					'options' => array(
						'latest'      => esc_html__( 'Latest Vehicles', 'amsteam-car-moto-stock' ),
						'featured'    => esc_html__( 'Featured Vehicles', 'amsteam-car-moto-stock' ),
						'popular'     => esc_html__( 'Most Viewed', 'amsteam-car-moto-stock' ),
						'related'     => esc_html__( 'Related Vehicles (on Single Car)', 'amsteam-car-moto-stock' ),
						'author_cars' => esc_html__( 'Current Manager / Author Vehicles', 'amsteam-car-moto-stock' ),
					),
				),
				'number'     => array(
					'type'  => 'number',
					'std'   => 4,
					'min'   => 1,
					'max'   => 12,
					'label' => esc_html__( 'Number of vehicles to show', 'amsteam-car-moto-stock' ),
				),
				'show_price' => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show price', 'amsteam-car-moto-stock' ),
				),
				'show_meta'  => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show year and mileage', 'amsteam-car-moto-stock' ),
				),
			);

			parent::__construct(
				'amsteam_widget_cars',
				esc_html__( 'AMST Cars List', 'amsteam-car-moto-stock' ),
				array(
					'classname'                   => 'amsteam-widget amsteam-widget-cars',
					'description'                 => esc_html__( 'Displays latest, featured, popular, or related vehicles.', 'amsteam-car-moto-stock' ),
					'customize_selective_refresh' => true,
				)
			);
		}

		/**
		 * Output widget content.
		 *
		 * @param array $args     Display arguments.
		 * @param array $instance Saved widget settings.
		 * @return void
		 */
		public function widget( $args, $instance ) {
			if ( ! $this->is_visible( $instance ) ) {
				return;
			}

			$mode       = isset( $instance['mode'] ) ? sanitize_key( (string) $instance['mode'] ) : 'featured';
			$number     = isset( $instance['number'] ) ? max( 1, min( 12, absint( $instance['number'] ) ) ) : 4;
			$show_price = isset( $instance['show_price'] ) ? 1 === absint( $instance['show_price'] ) : true;
			$show_meta  = isset( $instance['show_meta'] ) ? 1 === absint( $instance['show_meta'] ) : true;
			$car_ids    = $this->get_car_ids( $mode, $number );

			if ( empty( $car_ids ) ) {
				return;
			}

			$this->widget_start( $args, $instance );

			$this->render_template(
				'cars.php',
				array(
					'car_ids'    => $car_ids,
					'show_price' => $show_price,
					'show_meta'  => $show_meta,
				)
			);

			$this->widget_end( $args );
		}

		/**
		 * Resolve ordered vehicle IDs for requested mode using cached pools.
		 *
		 * @param string $mode   Selection mode.
		 * @param int    $number Number of items.
		 * @return int[]
		 */
		protected function get_car_ids( $mode, $number ) {
			$context_id = 0;
			if ( 'related' === $mode && is_singular( 'amsteam_car' ) ) {
				$context_id = absint( get_queried_object_id() );
			} elseif ( 'author_cars' === $mode ) {
				if ( is_singular( 'amsteam_manager' ) ) {
					$context_id = absint( get_queried_object_id() );
				} elseif ( is_author() ) {
					$context_id = absint( get_queried_object_id() );
				}
			}

			$ver       = Amsteam_Widget_Manager::get_cache_version();
			$cache_key = 'amsteam_w_cars_' . $ver . '_' . $mode . '_' . $number . '_' . $context_id;
			$cached    = get_transient( $cache_key );

			if ( is_array( $cached ) ) {
				return array_map( 'absint', $cached );
			}

			$prefix     = AMSTEAM_METABOX_PREFIX;
			$query_args = array(
				'post_type'              => 'amsteam_car',
				'post_status'            => 'publish',
				'posts_per_page'         => $number,
				'fields'                 => 'ids',
				'orderby'                => 'date',
				'order'                  => 'DESC',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			);

			if ( 'featured' === $mode || 'popular' === $mode ) {
				$query_args['posts_per_page']         = 100;
				$query_args['update_post_meta_cache'] = true;
			} elseif ( 'related' === $mode ) {
				$query_args['posts_per_page'] = $number + 1;
				if ( $context_id > 0 ) {
					$make_ids = wp_get_post_terms( $context_id, 'amsteam_car_make', array( 'fields' => 'ids' ) );
					if ( ! is_wp_error( $make_ids ) && ! empty( $make_ids ) ) {
						$same_make = get_objects_in_term( array_map( 'absint', $make_ids ), 'amsteam_car_make' );
						if ( ! is_wp_error( $same_make ) && is_array( $same_make ) ) {
							$candidate_ids = array_values( array_diff( array_map( 'absint', $same_make ), array( $context_id ) ) );
							if ( ! empty( $candidate_ids ) ) {
								$query_args['post__in'] = array_slice( $candidate_ids, 0, 200 );
							}
						}
					}
				}
			} elseif ( 'author_cars' === $mode ) {
				if ( is_singular( 'amsteam_manager' ) && $context_id > 0 && function_exists( 'amsteam_get_manager_car_ids' ) ) {
					$mgr_cars = amsteam_get_manager_car_ids( $context_id );
					if ( empty( $mgr_cars ) ) {
						set_transient( $cache_key, array(), 6 * HOUR_IN_SECONDS );
						return array();
					}
					$query_args['post__in'] = array_slice( array_map( 'absint', $mgr_cars ), 0, 200 );
				} elseif ( is_author() && $context_id > 0 ) {
					$query_args['author'] = $context_id;
				} else {
					set_transient( $cache_key, array(), 6 * HOUR_IN_SECONDS );
					return array();
				}
			}

			$ids = get_posts( $query_args );
			$ids = is_array( $ids ) ? array_map( 'absint', $ids ) : array();

			if ( 'featured' === $mode ) {
				$ids = array_values(
					array_filter(
						$ids,
						static function ( $car_id ) use ( $prefix ) {
							return 1 === (int) get_post_meta( $car_id, $prefix . 'car_featured', true );
						}
					)
				);
			} elseif ( 'popular' === $mode ) {
				usort(
					$ids,
					static function ( $a, $b ) use ( $prefix ) {
						$views_a = absint( get_post_meta( $a, $prefix . 'car_views', true ) );
						$views_b = absint( get_post_meta( $b, $prefix . 'car_views', true ) );
						return $views_b <=> $views_a;
					}
				);
			} elseif ( 'related' === $mode && $context_id > 0 ) {
				$ids = array_values( array_diff( $ids, array( $context_id ) ) );
			}

			$result = array_slice( $ids, 0, $number );
			set_transient( $cache_key, $result, 6 * HOUR_IN_SECONDS );

			return $result;
		}
	}
}
