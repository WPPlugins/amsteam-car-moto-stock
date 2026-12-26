<?php
/**
 * Widget: AMST Top Managers.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Widget_Managers' ) ) {

	/**
	 * Class Amsteam_Widget_Managers.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Widget_Managers extends Amsteam_Widget_Base {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->settings = array(
				'title'         => array(
					'type'  => 'text',
					'std'   => esc_html__( 'Top Managers', 'amsteam-car-moto-stock' ),
					'label' => esc_html__( 'Title', 'amsteam-car-moto-stock' ),
				),
				'number'        => array(
					'type'  => 'number',
					'std'   => 4,
					'min'   => 1,
					'max'   => 10,
					'label' => esc_html__( 'Number of managers to show', 'amsteam-car-moto-stock' ),
				),
				'orderby'       => array(
					'type'    => 'select',
					'std'     => 'cars_count',
					'label'   => esc_html__( 'Sort By', 'amsteam-car-moto-stock' ),
					'options' => array(
						'cars_count' => esc_html__( 'Active Vehicles Count', 'amsteam-car-moto-stock' ),
						'date'       => esc_html__( 'Newest First', 'amsteam-car-moto-stock' ),
						'title'      => esc_html__( 'Name (A-Z)', 'amsteam-car-moto-stock' ),
						'rand'       => esc_html__( 'Random', 'amsteam-car-moto-stock' ),
					),
				),
				'show_count'    => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show active vehicles count', 'amsteam-car-moto-stock' ),
				),
				'show_phone'    => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show phone number', 'amsteam-car-moto-stock' ),
				),
				'show_all_link' => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show View All Managers link', 'amsteam-car-moto-stock' ),
				),
			);

			parent::__construct(
				'amsteam_widget_managers',
				esc_html__( 'AMST Top Managers', 'amsteam-car-moto-stock' ),
				array(
					'classname'                   => 'amsteam-widget amsteam-widget-managers',
					'description'                 => esc_html__( 'Displays top managers and sellers with active vehicle counts.', 'amsteam-car-moto-stock' ),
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

			$number        = isset( $instance['number'] ) ? max( 1, min( 10, absint( $instance['number'] ) ) ) : 4;
			$orderby       = isset( $instance['orderby'] ) ? sanitize_key( (string) $instance['orderby'] ) : 'cars_count';
			$show_count    = isset( $instance['show_count'] ) ? 1 === absint( $instance['show_count'] ) : true;
			$show_phone    = isset( $instance['show_phone'] ) ? 1 === absint( $instance['show_phone'] ) : true;
			$show_all_link = isset( $instance['show_all_link'] ) ? 1 === absint( $instance['show_all_link'] ) : true;

			$managers = $this->get_managers_list( $number, $orderby );
			if ( empty( $managers ) ) {
				return;
			}

			$all_url = '';
			if ( $show_all_link ) {
				$all_url = amsteam_get_permalink( 'managers' );
				if ( '' === $all_url ) {
					$archive_link = get_post_type_archive_link( 'amsteam_manager' );
					$all_url      = $archive_link ? (string) $archive_link : '';
				}
			}

			$this->widget_start( $args, $instance );

			$this->render_template(
				'managers.php',
				array(
					'managers'   => $managers,
					'show_count' => $show_count,
					'show_phone' => $show_phone,
					'all_url'    => $all_url,
				)
			);

			$this->widget_end( $args );
		}

		/**
		 * Retrieve cached list of normalized manager profiles.
		 *
		 * @param int    $number  Max managers to return.
		 * @param string $orderby Sort mode.
		 * @return array<int, array<string, mixed>>
		 */
		protected function get_managers_list( $number, $orderby ) {
			$ver       = Amsteam_Widget_Manager::get_cache_version();
			$cache_key = 'amsteam_w_mgrs_' . $ver;
			$cached    = get_transient( $cache_key );

			if ( is_array( $cached ) ) {
				$items = $cached;
			} else {
				$query_limit = absint( apply_filters( 'amsteam_query_limit', 1000 ) );
				$ids         = get_posts(
					array(
						'post_type'              => 'amsteam_manager',
						'post_status'            => 'publish',
						'posts_per_page'         => $query_limit > 0 ? $query_limit : 1000,
						'fields'                 => 'ids',
						'orderby'                => 'date',
						'order'                  => 'DESC',
						'no_found_rows'          => true,
						'update_post_meta_cache' => true,
						'update_post_term_cache' => true,
					)
				);

				$items = array();
				if ( is_array( $ids ) ) {
					foreach ( $ids as $raw_id ) {
						$info = amsteam_get_manager_info( absint( $raw_id ) );
						if ( ! empty( $info ) ) {
							$items[] = $info;
						}
					}
				}

				set_transient( $cache_key, $items, 6 * HOUR_IN_SECONDS );
			}

			if ( empty( $items ) ) {
				return array();
			}

			if ( 'cars_count' === $orderby ) {
				usort(
					$items,
					static function ( $a, $b ) {
						return absint( $b['cars_count'] ) <=> absint( $a['cars_count'] );
					}
				);
			} elseif ( 'title' === $orderby ) {
				usort(
					$items,
					static function ( $a, $b ) {
						return strcasecmp( (string) $a['name'], (string) $b['name'] );
					}
				);
			} elseif ( 'rand' === $orderby ) {
				shuffle( $items );
			}

			return array_slice( $items, 0, $number );
		}
	}
}
