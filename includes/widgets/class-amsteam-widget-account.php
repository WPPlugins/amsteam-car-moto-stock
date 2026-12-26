<?php
/**
 * Widget: AMST Account & Quota.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Widget_Account' ) ) {

	/**
	 * Class Amsteam_Widget_Account.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Widget_Account extends Amsteam_Widget_Base {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->settings = array(
				'title'           => array(
					'type'  => 'text',
					'std'   => esc_html__( 'My Account', 'amsteam-car-moto-stock' ),
					'label' => esc_html__( 'Title', 'amsteam-car-moto-stock' ),
				),
				'show_submit_btn' => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show Submit Vehicle button', 'amsteam-car-moto-stock' ),
				),
				'show_package'    => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show membership package quota', 'amsteam-car-moto-stock' ),
				),
				'show_counts'     => array(
					'type'  => 'checkbox',
					'std'   => 1,
					'label' => esc_html__( 'Show listing & favorites counters', 'amsteam-car-moto-stock' ),
				),
			);

			parent::__construct(
				'amsteam_widget_account',
				esc_html__( 'AMST Account & Quota', 'amsteam-car-moto-stock' ),
				array(
					'classname'                   => 'amsteam-widget amsteam-widget-account',
					'description'                 => esc_html__( 'Displays user account navigation, login prompt, and package quota.', 'amsteam-car-moto-stock' ),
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

			$is_logged_in    = is_user_logged_in();
			$user            = $is_logged_in ? wp_get_current_user() : null;
			$stats           = array();
			$show_submit_btn = isset( $instance['show_submit_btn'] ) ? 1 === absint( $instance['show_submit_btn'] ) : true;
			$show_package    = isset( $instance['show_package'] ) ? 1 === absint( $instance['show_package'] ) : true;
			$show_counts     = isset( $instance['show_counts'] ) ? 1 === absint( $instance['show_counts'] ) : true;

			if ( $is_logged_in && $user instanceof WP_User && class_exists( 'Amsteam_Profile' ) ) {
				$stats = Amsteam_Profile::get_instance()->get_user_dashboard_stats( (int) $user->ID );
			}

			$this->widget_start( $args, $instance );

			$this->render_template(
				'account.php',
				array(
					'is_logged_in'    => $is_logged_in,
					'user'            => $user,
					'stats'           => $stats,
					'show_submit_btn' => $show_submit_btn,
					'show_package'    => $show_package,
					'show_counts'     => $show_counts,
				)
			);

			$this->widget_end( $args );
		}
	}
}
