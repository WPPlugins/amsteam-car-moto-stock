<?php
/**
 * Widget: AMST Taxonomy Browser.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Widget_Taxonomies' ) ) {

	/**
	 * Class Amsteam_Widget_Taxonomies.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Widget_Taxonomies extends Amsteam_Widget_Base {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->settings = array(
				'title'      => array(
					'type'  => 'text',
					'std'   => esc_html__( 'Browse by Make', 'amsteam-car-moto-stock' ),
					'label' => esc_html__( 'Title', 'amsteam-car-moto-stock' ),
				),
				'taxonomy'   => array(
					'type'    => 'select',
					'std'     => 'amsteam_car_make',
					'label'   => esc_html__( 'Taxonomy', 'amsteam-car-moto-stock' ),
					'options' => array(
						'amsteam_car_make'     => esc_html__( 'Makes', 'amsteam-car-moto-stock' ),
						'amsteam_car_type'     => esc_html__( 'Vehicle Types', 'amsteam-car-moto-stock' ),
						'amsteam_car_body'     => esc_html__( 'Body Styles', 'amsteam-car-moto-stock' ),
						'amsteam_car_features' => esc_html__( 'Features', 'amsteam-car-moto-stock' ),
						'amsteam_car_status'   => esc_html__( 'Statuses', 'amsteam-car-moto-stock' ),
						'amsteam_car_label'    => esc_html__( 'Labels', 'amsteam-car-moto-stock' ),
						'amsteam_car_country'  => esc_html__( 'Countries', 'amsteam-car-moto-stock' ),
						'amsteam_car_state'    => esc_html__( 'States / Regions', 'amsteam-car-moto-stock' ),
						'amsteam_car_city'     => esc_html__( 'Cities', 'amsteam-car-moto-stock' ),
						'amsteam_dealer'       => esc_html__( 'Dealerships', 'amsteam-car-moto-stock' ),
					),
				),
				'columns'    => array(
					'type'    => 'select',
					'std'     => '2',
					'label'   => esc_html__( 'Columns', 'amsteam-car-moto-stock' ),
					'options' => array(
						'1' => esc_html__( '1 Column', 'amsteam-car-moto-stock' ),
						'2' => esc_html__( '2 Columns', 'amsteam-car-moto-stock' ),
					),
				),
				'orderby'    => array(
					'type'    => 'select',
					'std'     => 'name',
					'label'   => esc_html__( 'Sort By', 'amsteam-car-moto-stock' ),
					'options' => array(
						'name'  => esc_html__( 'Name (A-Z)', 'amsteam-car-moto-stock' ),
						'count' => esc_html__( 'Listing Count', 'amsteam-car-moto-stock' ),
					),
				),
				'number'     => array(
					'type'  => 'number',
					'std'   => 12,
					'min'   => 0,
					'max'   => 60,
					'label' => esc_html__( 'Max terms to show (0 for all)', 'amsteam-car-moto-stock' ),
				),
				'hide_empty' => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Hide empty terms', 'amsteam-car-moto-stock' ),
				),
				'show_count' => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show vehicle count', 'amsteam-car-moto-stock' ),
				),
				'show_icon'  => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show term icon / logo if available', 'amsteam-car-moto-stock' ),
				),
			);

			parent::__construct(
				'amsteam_widget_taxonomies',
				esc_html__( 'AMST Taxonomy Browser', 'amsteam-car-moto-stock' ),
				array(
					'classname'                   => 'amsteam-widget amsteam-widget-taxonomies',
					'description'                 => esc_html__( 'Displays a list or grid of vehicle makes, types, body styles, or cities.', 'amsteam-car-moto-stock' ),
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

			$taxonomy   = isset( $instance['taxonomy'] ) ? sanitize_key( (string) $instance['taxonomy'] ) : 'amsteam_car_make';
			$columns    = isset( $instance['columns'] ) && '1' === (string) $instance['columns'] ? 1 : 2;
			$orderby    = isset( $instance['orderby'] ) && 'count' === (string) $instance['orderby'] ? 'count' : 'name';
			$number     = isset( $instance['number'] ) ? absint( $instance['number'] ) : 12;
			$hide_empty = isset( $instance['hide_empty'] ) ? 1 === absint( $instance['hide_empty'] ) : true;
			$show_count = isset( $instance['show_count'] ) ? 1 === absint( $instance['show_count'] ) : true;
			$show_icon  = isset( $instance['show_icon'] ) ? 1 === absint( $instance['show_icon'] ) : true;

			if ( ! taxonomy_exists( $taxonomy ) ) {
				return;
			}

			$items = $this->get_taxonomy_items( $taxonomy, $orderby, $number, $hide_empty );
			if ( empty( $items ) ) {
				return;
			}

			$this->widget_start( $args, $instance );

			$this->render_template(
				'taxonomies.php',
				array(
					'items'      => $items,
					'taxonomy'   => $taxonomy,
					'columns'    => $columns,
					'show_count' => $show_count,
					'show_icon'  => $show_icon,
				)
			);

			$this->widget_end( $args );
		}

		/**
		 * Retrieve cached taxonomy term items.
		 *
		 * @param string $taxonomy   Taxonomy slug.
		 * @param string $orderby    Sort column.
		 * @param int    $number     Max items.
		 * @param bool   $hide_empty Whether to hide empty terms.
		 * @return array<int, array<string, mixed>>
		 */
		protected function get_taxonomy_items( $taxonomy, $orderby, $number, $hide_empty ) {
			$ver       = Amsteam_Widget_Manager::get_cache_version();
			$cache_key = 'amsteam_w_tax_' . $ver . '_' . $taxonomy . '_' . $orderby . '_' . $number . '_' . ( $hide_empty ? '1' : '0' );
			$cached    = get_transient( $cache_key );

			if ( is_array( $cached ) ) {
				return $cached;
			}

			$query_args = array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => $hide_empty,
				'orderby'    => $orderby,
				'order'      => 'count' === $orderby ? 'DESC' : 'ASC',
				'parent'     => 0,
			);

			if ( $number > 0 ) {
				$query_args['number'] = $number;
			}

			$terms = get_terms( $query_args );
			if ( is_wp_error( $terms ) || empty( $terms ) ) {
				return array();
			}

			$items = array();
			foreach ( $terms as $term ) {
				$link = get_term_link( $term );
				if ( is_wp_error( $link ) ) {
					continue;
				}

				$icon_url = '';
				if ( 'amsteam_car_type' === $taxonomy ) {
					$icon_meta = get_term_meta( $term->term_id, 'amsteam_car_type_icon', true );
					$icon_url  = is_array( $icon_meta ) && ! empty( $icon_meta['url'] ) ? (string) $icon_meta['url'] : '';
				} elseif ( 'amsteam_dealer' === $taxonomy ) {
					$logo_meta = get_term_meta( $term->term_id, 'amsteam_dealer_logo', true );
					$icon_url  = is_array( $logo_meta ) && ! empty( $logo_meta['url'] ) ? (string) $logo_meta['url'] : '';
				}

				$items[] = array(
					'id'       => (int) $term->term_id,
					'name'     => (string) $term->name,
					'url'      => (string) $link,
					'count'    => absint( $term->count ),
					'icon_url' => $icon_url,
				);
			}

			set_transient( $cache_key, $items, 6 * HOUR_IN_SECONDS );

			return $items;
		}
	}
}
