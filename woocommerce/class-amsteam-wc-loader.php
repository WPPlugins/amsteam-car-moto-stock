<?php
/**
 * WooCommerce integration loader for AMSteam Car & Moto Stock.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_WC_Loader' ) ) {

	/**
	 * Class Amsteam_WC_Loader.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_WC_Loader {

		/**
		 * Initialize WooCommerce integration if active and enabled in settings.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public static function init() {
			if ( ! class_exists( 'WooCommerce' ) ) {
				return;
			}

			if ( 'woocommerce' !== (string) amsteam_get_option( 'payment_provider', 'builtin' ) ) {
				return;
			}

			require_once AMSTEAM_PLUGIN_DIR . 'woocommerce/class-amsteam-wc-payment.php';

			$payment = Amsteam_WC_Payment::get_instance();
			$payment->init();

			add_filter( 'amsteam_payment_gateways', array( __CLASS__, 'filter_payment_gateways' ), 20 );
			add_filter( 'amsteam_process_custom_gateway', array( $payment, 'process_gateway' ), 10, 4 );
		}

		/**
		 * Replace built-in gateways with WooCommerce Checkout option.
		 *
		 * @since  1.0.0
		 * @param  array<string, array<string, string>> $gateways Enabled gateways.
		 * @return array<string, array<string, string>>
		 */
		public static function filter_payment_gateways( $gateways ) {
			unset( $gateways );

			return array(
				'woocommerce' => array(
					'label'       => esc_html__( 'WooCommerce Checkout', 'amsteam-car-moto-stock' ),
					'description' => esc_html__( 'Proceed to WooCommerce checkout to complete your payment using any enabled store payment method.', 'amsteam-car-moto-stock' ),
				),
			);
		}
	}
}
