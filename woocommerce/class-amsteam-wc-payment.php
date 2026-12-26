<?php
/**
 * WooCommerce Checkout and Order synchronization for AMSteam Car & Moto Stock.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_WC_Payment' ) ) {

	/**
	 * Class Amsteam_WC_Payment.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_WC_Payment {

		/**
		 * Option key storing the hidden system WooCommerce product ID.
		 *
		 * @var string
		 */
		const PRODUCT_OPTION_KEY = 'amsteam_wc_system_product_id';

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_WC_Payment|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_WC_Payment
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Register WooCommerce cart, checkout, and order status hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			add_action( 'woocommerce_before_calculate_totals', array( $this, 'apply_dynamic_cart_price' ), 20 );
			add_filter( 'woocommerce_cart_item_name', array( $this, 'filter_cart_item_name' ), 20, 2 );
			add_action( 'woocommerce_checkout_create_order_line_item', array( $this, 'attach_invoice_to_order_item' ), 10, 4 );
			add_action( 'woocommerce_order_status_changed', array( $this, 'handle_order_status_changed' ), 10, 4 );
			add_filter( 'woocommerce_get_return_url', array( $this, 'filter_order_return_url' ), 10, 2 );
		}

		/**
		 * Add virtual package/listing item to WooCommerce cart and return checkout URL.
		 *
		 * @since  1.0.0
		 * @param  mixed                $result     Previous filter result.
		 * @param  int                  $invoice_id Invoice post ID.
		 * @param  array<string, mixed> $item       Resolved checkout item.
		 * @param  string               $method     Selected gateway slug.
		 * @return array<string, string>|WP_Error|mixed
		 */
		public function process_gateway( $result, $invoice_id, $item, $method ) {
			if ( 'woocommerce' !== $method ) {
				return $result;
			}

			if ( ! function_exists( 'WC' ) || null === WC()->cart ) {
				if ( function_exists( 'wc_load_cart' ) ) {
					wc_load_cart();
				}
			}

			if ( ! function_exists( 'WC' ) || null === WC()->cart ) {
				return new WP_Error(
					'amsteam_wc_cart_unavailable',
					esc_html__( 'WooCommerce cart is not available. Please try again.', 'amsteam-car-moto-stock' )
				);
			}

			$product_id = $this->get_or_create_system_product();
			if ( $product_id <= 0 ) {
				return new WP_Error(
					'amsteam_wc_product_failed',
					esc_html__( 'Unable to initialize WooCommerce payment item.', 'amsteam-car-moto-stock' )
				);
			}

			$skip_cart = 1 === absint( amsteam_get_option( 'wc_redirect_checkout', 1 ) );
			if ( $skip_cart ) {
				WC()->cart->empty_cart();
			}

			$cart_item_data = array(
				'amsteam_invoice_id' => absint( $invoice_id ),
				'amsteam_item_title' => sprintf( '%1$s: %2$s', (string) $item['type_label'], (string) $item['title'] ),
				'amsteam_item_price' => (float) $item['price'],
				'amsteam_unique_key' => md5( $invoice_id . '_' . microtime() ),
			);

			$added = WC()->cart->add_to_cart( $product_id, 1, 0, array(), $cart_item_data );
			if ( ! $added ) {
				return new WP_Error(
					'amsteam_wc_add_failed',
					esc_html__( 'Could not add listing package to WooCommerce cart.', 'amsteam-car-moto-stock' )
				);
			}

			$target_url = $skip_cart ? wc_get_checkout_url() : wc_get_cart_url();

			return array(
				'redirect_url' => esc_url_raw( $target_url ),
			);
		}

		/**
		 * Override system product price in cart/checkout with package or listing price.
		 *
		 * @since  1.0.0
		 * @param  WC_Cart $cart WooCommerce cart object.
		 * @return void
		 */
		public function apply_dynamic_cart_price( $cart ) {
			if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
				return;
			}

			if ( ! ( $cart instanceof WC_Cart ) ) {
				return;
			}

			foreach ( $cart->get_cart() as $cart_item ) {
				if ( isset( $cart_item['amsteam_invoice_id'], $cart_item['amsteam_item_price'], $cart_item['data'] ) && is_object( $cart_item['data'] ) ) {
					$cart_item['data']->set_price( (float) $cart_item['amsteam_item_price'] );
				}
			}
		}

		/**
		 * Display the purchased package or vehicle listing title in cart and checkout.
		 *
		 * @since  1.0.0
		 * @param  string               $name      Default product title.
		 * @param  array<string, mixed> $cart_item Cart item array.
		 * @return string
		 */
		public function filter_cart_item_name( $name, $cart_item ) {
			if ( ! empty( $cart_item['amsteam_item_title'] ) ) {
				return esc_html( (string) $cart_item['amsteam_item_title'] );
			}

			return $name;
		}

		/**
		 * Store invoice ID and title on the WooCommerce order line item (supports Classic & Block Checkout).
		 *
		 * @since  1.0.0
		 * @param  WC_Order_Item_Product $item          Order line item object.
		 * @param  string                $cart_item_key Cart item hash key.
		 * @param  array<string, mixed>  $values        Cart item data array.
		 * @param  WC_Order              $order         WooCommerce order object.
		 * @return void
		 */
		public function attach_invoice_to_order_item( $item, $cart_item_key, $values, $order ) {
			unset( $cart_item_key );

			if ( ! empty( $values['amsteam_invoice_id'] ) ) {
				$invoice_id = absint( $values['amsteam_invoice_id'] );
				$item->add_meta_data( '_amsteam_invoice_id', $invoice_id, true );

				if ( $order instanceof WC_Order ) {
					$order->update_meta_data( '_amsteam_invoice_id', $invoice_id );
				}
			}

			if ( ! empty( $values['amsteam_item_title'] ) ) {
				$item->set_name( sanitize_text_field( (string) $values['amsteam_item_title'] ) );
			}
		}

		/**
		 * Extract linked invoice ID from WooCommerce order or its line items.
		 *
		 * @since  1.0.0
		 * @param  WC_Order $order WooCommerce order object.
		 * @return int
		 */
		private function extract_invoice_id_from_order( $order ) {
			if ( ! ( $order instanceof WC_Order ) ) {
				return 0;
			}

			$invoice_id = absint( $order->get_meta( '_amsteam_invoice_id', true ) );
			if ( $invoice_id > 0 ) {
				return $invoice_id;
			}

			foreach ( $order->get_items() as $line_item ) {
				$item_invoice_id = absint( $line_item->get_meta( '_amsteam_invoice_id', true ) );
				if ( $item_invoice_id > 0 ) {
					return $item_invoice_id;
				}
			}

			return 0;
		}

		/**
		 * Fulfill invoice when WooCommerce order becomes processing or completed.
		 *
		 * @since  1.0.0
		 * @param  int      $order_id   WooCommerce order ID.
		 * @param  string   $old_status Previous status slug.
		 * @param  string   $new_status New status slug.
		 * @param  WC_Order $order      Order object.
		 * @return void
		 */
		public function handle_order_status_changed( $order_id, $old_status, $new_status, $order ) {
			unset( $old_status );

			if ( ! in_array( $new_status, array( 'processing', 'completed' ), true ) ) {
				return;
			}

			if ( ! ( $order instanceof WC_Order ) ) {
				$order = wc_get_order( $order_id );
			}

			$invoice_id = $this->extract_invoice_id_from_order( $order );
			if ( $invoice_id <= 0 ) {
				return;
			}

			if ( 'processing' === $new_status && 1 === absint( amsteam_get_option( 'wc_auto_complete_order', 1 ) ) ) {
				$order->update_status(
					'completed',
					esc_html__( 'Auto-completed by AMSteam Car & Moto Stock upon payment.', 'amsteam-car-moto-stock' )
				);
				return;
			}

			update_post_meta(
				$invoice_id,
				AMSTEAM_METABOX_PREFIX . 'invoice_trans_id',
				'wc_order_' . absint( $order_id )
			);

			Amsteam_Admin_Metaboxes::fulfill_paid_invoice( $invoice_id );
			Amsteam_Payment_Gateways::send_payment_emails( $invoice_id, true );
		}

		/**
		 * Redirect buyer to Payment Completed page after WooCommerce checkout.
		 *
		 * @since  1.0.0
		 * @param  string        $return_url Default WooCommerce order received URL.
		 * @param  WC_Order|null $order      WooCommerce order object.
		 * @return string
		 */
		public function filter_order_return_url( $return_url, $order ) {
			$invoice_id = $this->extract_invoice_id_from_order( $order );
			if ( $invoice_id <= 0 ) {
				return $return_url;
			}

			$completed_url = amsteam_get_permalink( 'payment_completed' );
			if ( '' === $completed_url ) {
				return $return_url;
			}

			$status = in_array( $order->get_status(), array( 'processing', 'completed' ), true ) ? 'completed' : 'pending';

			return add_query_arg(
				array(
					'invoice_id'     => $invoice_id,
					'payment_status' => $status,
				),
				$completed_url
			);
		}

		/**
		 * Retrieve or create hidden virtual WooCommerce product used for payments.
		 *
		 * @since  1.0.0
		 * @return int Product post ID or 0 on failure.
		 */
		private function get_or_create_system_product() {
			$product_id = absint( get_option( self::PRODUCT_OPTION_KEY, 0 ) );
			if ( $product_id > 0 && 'product' === get_post_type( $product_id ) && 'trash' !== get_post_status( $product_id ) ) {
				return $product_id;
			}

			if ( ! class_exists( 'WC_Product_Simple' ) ) {
				return 0;
			}

			$product = new WC_Product_Simple();
			$product->set_name( esc_html__( 'AMSteam Car & Moto Stock Listing / Package Payment', 'amsteam-car-moto-stock' ) );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'hidden' );
			$product->set_price( 0 );
			$product->set_regular_price( 0 );
			$product->set_virtual( true );
			$product->set_sold_individually( true );
			$product->set_manage_stock( false );
			$new_id = $product->save();

			if ( $new_id > 0 ) {
				update_option( self::PRODUCT_OPTION_KEY, $new_id, false );
			}

			return absint( $new_id );
		}
	}
}
