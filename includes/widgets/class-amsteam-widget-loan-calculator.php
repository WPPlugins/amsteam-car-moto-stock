<?php
/**
 * Widget: AMST Loan Calculator.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Widget_Loan_Calculator' ) ) {

	/**
	 * Class Amsteam_Widget_Loan_Calculator.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Widget_Loan_Calculator extends Amsteam_Widget_Base {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$default_rate = (string) amsteam_get_option( 'loan_default_interest', '7.5' );
			$default_term = absint( amsteam_get_option( 'loan_default_term_months', 36 ) );
			$default_down = absint( amsteam_get_option( 'loan_default_down_payment_percent', 20 ) );

			$this->settings = array(
				'title'         => array(
					'type'  => 'text',
					'std'   => esc_html__( 'Auto Loan Calculator', 'amsteam-car-moto-stock' ),
					'label' => esc_html__( 'Title', 'amsteam-car-moto-stock' ),
				),
				'default_price' => array(
					'type'  => 'number',
					'std'   => 25000,
					'min'   => 100,
					'max'   => 100000000,
					'step'  => 100,
					'label' => esc_html__( 'Fallback Vehicle Price (outside single car page)', 'amsteam-car-moto-stock' ),
				),
				'down_percent'  => array(
					'type'  => 'number',
					'std'   => $default_down,
					'min'   => 0,
					'max'   => 95,
					'label' => esc_html__( 'Default Down Payment (%)', 'amsteam-car-moto-stock' ),
				),
				'term_months'   => array(
					'type'  => 'number',
					'std'   => $default_term > 0 ? $default_term : 36,
					'min'   => 1,
					'max'   => 120,
					'label' => esc_html__( 'Default Loan Term (Months)', 'amsteam-car-moto-stock' ),
				),
				'interest_rate' => array(
					'type'  => 'text',
					'std'   => $default_rate,
					'label' => esc_html__( 'Default Interest Rate (%)', 'amsteam-car-moto-stock' ),
				),
			);

			parent::__construct(
				'amsteam_widget_loan_calculator',
				esc_html__( 'AMST Loan Calculator', 'amsteam-car-moto-stock' ),
				array(
					'classname'                   => 'amsteam-widget amsteam-widget-loan-calculator',
					'description'                 => esc_html__( 'Interactive auto loan monthly payment calculator.', 'amsteam-car-moto-stock' ),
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
			if ( 1 !== absint( amsteam_get_option( 'enable_loan_calculator', 1 ) ) ) {
				return;
			}

			if ( ! $this->is_visible( $instance ) ) {
				return;
			}

			$price = isset( $instance['default_price'] ) ? (float) absint( $instance['default_price'] ) : 25000.0;
			if ( is_singular( 'amsteam_car' ) ) {
				$car_id        = absint( get_queried_object_id() );
				$prefix        = AMSTEAM_METABOX_PREFIX;
				$price_on_call = (int) get_post_meta( $car_id, $prefix . 'car_price_on_call', true );
				$calc_price    = (float) get_post_meta( $car_id, $prefix . 'car_price_calculated', true );

				if ( 1 !== $price_on_call && $calc_price > 0 ) {
					$price = $calc_price;
				}
			}

			$down_percent = isset( $instance['down_percent'] ) ? (float) absint( $instance['down_percent'] ) : 20.0;
			$term_months  = isset( $instance['term_months'] ) ? max( 1, absint( $instance['term_months'] ) ) : 36;
			$raw_rate     = isset( $instance['interest_rate'] ) ? str_replace( ',', '.', (string) $instance['interest_rate'] ) : '7.5';
			$rate         = is_numeric( $raw_rate ) && (float) $raw_rate >= 0 ? (float) $raw_rate : 7.5;
			$down_amount  = round( $price * ( $down_percent / 100 ), 2 );

			$this->widget_start( $args, $instance );

			$this->render_template(
				'loan-calculator.php',
				array(
					'price'       => $price,
					'down_amount' => $down_amount,
					'rate'        => $rate,
					'term_months' => $term_months,
				)
			);

			$this->widget_end( $args );
		}
	}
}
