<?php
/**
 * User Invoices Dashboard and Print Handler ([amsteam_my_invoices]).
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public/partials/invoice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Invoice' ) ) {

	/**
	 * Class Amsteam_Invoice.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Invoice {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Invoice|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Invoice
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register hooks for user invoices and print template.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
			add_filter( 'amsteam_shortcode_amsteam_my_invoices', array( $this, 'render_my_invoices_shortcode' ), 10, 2 );
			add_action( 'template_redirect', array( $this, 'maybe_render_print_invoice' ) );
		}

		/**
		 * Register query variables for invoice printing.
		 *
		 * @since  1.0.0
		 * @param  string[] $vars Registered public query variables.
		 * @return string[]
		 */
		public function register_query_vars( $vars ) {
			$vars[] = 'print_invoice';
			return $vars;
		}

		/**
		 * Render [amsteam_my_invoices] shortcode output.
		 *
		 * @since  1.0.0
		 * @param  string               $output Current output.
		 * @param  array<string, mixed> $atts   Shortcode attributes.
		 * @return string
		 */
		public function render_my_invoices_shortcode( $output, $atts = array() ) {
			if ( ! is_user_logged_in() ) {
				return Amsteam_Login_Register::get_instance()->render_login_shortcode( '', $atts );
			}

			Amsteam_Profile::enqueue_assets();

			$user_id        = get_current_user_id();
			$per_page       = 10;
			$paged          = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
			$enable_print   = 1 === absint( amsteam_get_option( 'enable_print_invoice', 1 ) );
			$invoices_query = new WP_Query(
				array(
					'post_type'           => 'amsteam_invoice',
					'author'              => $user_id,
					'post_status'         => 'publish',
					'posts_per_page'      => $per_page,
					'paged'               => $paged,
					'orderby'             => 'date',
					'order'               => 'DESC',
					'ignore_sticky_posts' => true,
				)
			);

			return amsteam_get_template_html(
				'account/my-invoices.php',
				array(
					'invoices_query'  => $invoices_query,
					'enable_print'    => $enable_print,
					'my_invoices_url' => amsteam_get_permalink( 'my_invoices' ),
				)
			);
		}

		/**
		 * Render standalone printable invoice template when ?print_invoice=ID is requested.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function maybe_render_print_invoice() {
			$invoice_id = absint( get_query_var( 'print_invoice', 0 ) );
			if ( 0 === $invoice_id ) {
				return;
			}

			if ( ! is_user_logged_in() || 1 !== absint( amsteam_get_option( 'enable_print_invoice', 1 ) ) ) {
				wp_die( esc_html__( 'Invoice printing is not available.', 'amsteam-car-moto-stock' ), '', array( 'response' => 403 ) );
			}

			$invoice = get_post( $invoice_id );
			if ( ! ( $invoice instanceof WP_Post ) || 'amsteam_invoice' !== $invoice->post_type ) {
				wp_die( esc_html__( 'Invoice not found.', 'amsteam-car-moto-stock' ), '', array( 'response' => 404 ) );
			}

			$owner_id        = (int) $invoice->post_author;
			$meta_user_id    = absint( get_post_meta( $invoice_id, 'amsteam_meta_invoice_user_id', true ) );
			$current_user_id = get_current_user_id();

			if ( ! current_user_can( 'manage_options' ) && $current_user_id !== $owner_id && $current_user_id !== $meta_user_id ) {
				wp_die( esc_html__( 'You do not have permission to view this invoice.', 'amsteam-car-moto-stock' ), '', array( 'response' => 403 ) );
			}

			$min_css = 1 === absint( amsteam_get_option( 'enable_min_css', 0 ) ) ? '.min' : '';
			$min_js  = 1 === absint( amsteam_get_option( 'enable_min_js', 0 ) ) ? '.min' : '';

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'print-invoice-css',
				AMSTEAM_PLUGIN_URL . 'public/assets/css/print-invoice' . $min_css . '.css',
				array(),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			wp_enqueue_script(
				AMSTEAM_PLUGIN_PREFIX . 'print-js',
				AMSTEAM_PLUGIN_URL . 'public/assets/js/amsteam-print' . $min_js . '.js',
				array(),
				AMSTEAM_PLUGIN_VER,
				true
			);

			amsteam_get_template(
				'account/print-invoice.php',
				array(
					'invoice' => $invoice,
				)
			);
			exit;
		}
	}
}
