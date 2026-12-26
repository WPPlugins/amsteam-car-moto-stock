<?php
/**
 * Widget: AMST Search Sidebar.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Widget_Search' ) ) {

	/**
	 * Class Amsteam_Widget_Search.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Widget_Search extends Amsteam_Widget_Base {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->settings = array(
				'title'            => array(
					'type'  => 'text',
					'std'   => esc_html__( 'Search Vehicles', 'amsteam-car-moto-stock' ),
					'label' => esc_html__( 'Title', 'amsteam-car-moto-stock' ),
				),
				'fields'           => array(
					'type'    => 'multicheck',
					'std'     => array( 'keyword', 'car_type', 'car_make', 'price', 'year', 'mileage' ),
					'label'   => esc_html__( 'Visible Filter Fields', 'amsteam-car-moto-stock' ),
					'options' => array(
						'keyword'          => esc_html__( 'Keyword', 'amsteam-car-moto-stock' ),
						'car_type'         => esc_html__( 'Vehicle Type', 'amsteam-car-moto-stock' ),
						'car_make'         => esc_html__( 'Make & Model', 'amsteam-car-moto-stock' ),
						'car_body'         => esc_html__( 'Body Style', 'amsteam-car-moto-stock' ),
						'car_fuel'         => esc_html__( 'Fuel Type', 'amsteam-car-moto-stock' ),
						'car_transmission' => esc_html__( 'Transmission', 'amsteam-car-moto-stock' ),
						'car_drive'        => esc_html__( 'Drive Type', 'amsteam-car-moto-stock' ),
						'car_condition'    => esc_html__( 'Condition', 'amsteam-car-moto-stock' ),
						'location'         => esc_html__( 'Location', 'amsteam-car-moto-stock' ),
						'price'            => esc_html__( 'Price Range', 'amsteam-car-moto-stock' ),
						'year'             => esc_html__( 'Year Range', 'amsteam-car-moto-stock' ),
						'mileage'          => esc_html__( 'Mileage Range', 'amsteam-car-moto-stock' ),
					),
				),
				'show_save_search' => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show Save Search button', 'amsteam-car-moto-stock' ),
				),
			);

			parent::__construct(
				'amsteam_widget_search',
				esc_html__( 'AMST Search Sidebar', 'amsteam-car-moto-stock' ),
				array(
					'classname'                   => 'amsteam-widget amsteam-widget-search',
					'description'                 => esc_html__( 'Vertical vehicle search filter for sidebars.', 'amsteam-car-moto-stock' ),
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

			$default_fields = array( 'keyword', 'car_type', 'car_make', 'price', 'year', 'mileage' );
			$fields         = isset( $instance['fields'] ) && is_array( $instance['fields'] )
				? array_map( 'sanitize_key', $instance['fields'] )
				: $default_fields;

			$show_save_search = isset( $instance['show_save_search'] ) ? 1 === absint( $instance['show_save_search'] ) : true;

			$this->widget_start( $args, $instance );

			amsteam_get_template(
				'search-form.php',
				array(
					'style'            => 'sidebar',
					'fields'           => $fields,
					'show_save_search' => $show_save_search,
				)
			);

			$this->widget_end( $args );
		}
	}
}
