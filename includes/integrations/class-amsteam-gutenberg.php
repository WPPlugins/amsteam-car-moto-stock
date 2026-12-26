<?php
/**
 * Native Gutenberg blocks integration for AMSteam Car & Moto Stock.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes/integrations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Gutenberg' ) ) {

	/**
	 * Class Amsteam_Gutenberg.
	 *
	 * @since 1.0.0
	 */
	class Amsteam_Gutenberg {

		/**
		 * Singleton instance.
		 *
		 * @var Amsteam_Gutenberg|null
		 */
		private static $instance = null;

		/**
		 * Get singleton instance.
		 *
		 * @since  1.0.0
		 * @return Amsteam_Gutenberg
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Initialize Gutenberg hooks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function init() {
			if ( ! function_exists( 'register_block_type' ) ) {
				return;
			}

			if ( 1 !== absint( amsteam_get_option( 'enable_shortcodes', 1 ) ) ) {
				return;
			}

			add_filter( 'block_categories_all', array( $this, 'register_block_category' ), 10, 1 );
			add_action( 'init', array( $this, 'register_blocks' ), 20 );
			add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_editor_assets' ) );
		}

		/**
		 * Register custom "AMSteam Car & Moto Stock" block category.
		 *
		 * @since  1.0.0
		 * @param  array<int, array<string, mixed>> $categories Existing block categories.
		 * @return array<int, array<string, mixed>>
		 */
		public function register_block_category( $categories ) {
			return array_merge(
				array(
					array(
						'slug'  => 'amsteam-car-moto-stock',
						'title' => esc_html__( 'AMSteam Car & Moto Stock', 'amsteam-car-moto-stock' ),
						'icon'  => 'car',
					),
				),
				$categories
			);
		}

		/**
		 * Get taxonomy choices formatted for Gutenberg SelectControl.
		 *
		 * @since  1.0.0
		 * @param  string $taxonomy  Taxonomy slug.
		 * @param  string $all_label Label for empty option.
		 * @return array<int, array{label: string, value: string}>
		 */
		private function get_term_choices( $taxonomy, $all_label ) {
			$choices = array(
				array(
					'label' => $all_label,
					'value' => '',
				),
			);

			if ( ! taxonomy_exists( $taxonomy ) ) {
				return $choices;
			}

			$terms = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => false,
					'orderby'    => 'name',
					'order'      => 'ASC',
				)
			);

			if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
				foreach ( $terms as $term ) {
					$choices[] = array(
						'label' => $term->name,
						'value' => $term->slug,
					);
				}
			}

			return $choices;
		}

		/**
		 * Enqueue Gutenberg block editor scripts, styles, and localized taxonomy data.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function enqueue_editor_assets() {
			$min_js  = 1 === absint( amsteam_get_option( 'enable_min_js', 0 ) ) ? '.min' : '';
			$min_css = 1 === absint( amsteam_get_option( 'enable_min_css', 0 ) ) ? '.min' : '';

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'public-css',
				AMSTEAM_PLUGIN_URL . 'public/assets/css/public' . $min_css . '.css',
				array(),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'search-form-css',
				AMSTEAM_PLUGIN_URL . 'public/assets/css/search-form' . $min_css . '.css',
				array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			wp_enqueue_style(
				AMSTEAM_PLUGIN_PREFIX . 'manager-dealer-css',
				AMSTEAM_PLUGIN_URL . 'public/assets/css/manager-dealer' . $min_css . '.css',
				array( AMSTEAM_PLUGIN_PREFIX . 'public-css' ),
				AMSTEAM_PLUGIN_VER,
				'all'
			);

			wp_enqueue_script(
				AMSTEAM_PLUGIN_PREFIX . 'blocks-js',
				AMSTEAM_PLUGIN_URL . 'admin/assets/js/amsteam-blocks' . $min_js . '.js',
				array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ),
				AMSTEAM_PLUGIN_VER,
				true
			);

			wp_localize_script(
				AMSTEAM_PLUGIN_PREFIX . 'blocks-js',
				'amsteam_blocks_vars',
				array(
					'car_types'    => $this->get_term_choices( 'amsteam_car_type', esc_html__( 'All Types', 'amsteam-car-moto-stock' ) ),
					'car_makes'    => $this->get_term_choices( 'amsteam_car_make', esc_html__( 'All Makes', 'amsteam-car-moto-stock' ) ),
					'car_statuses' => $this->get_term_choices( 'amsteam_car_status', esc_html__( 'All Statuses', 'amsteam-car-moto-stock' ) ),
					'dealers'      => $this->get_term_choices( 'amsteam_dealer', esc_html__( 'All Dealerships', 'amsteam-car-moto-stock' ) ),
					'labels'       => array(
						'settings'           => esc_html__( 'Block Settings', 'amsteam-car-moto-stock' ),
						'style'              => esc_html__( 'Search Form Style', 'amsteam-car-moto-stock' ),
						'compact'            => esc_html__( 'Compact', 'amsteam-car-moto-stock' ),
						'expanded'           => esc_html__( 'Expanded', 'amsteam-car-moto-stock' ),
						'layout'             => esc_html__( 'Layout', 'amsteam-car-moto-stock' ),
						'grid'               => esc_html__( 'Grid View', 'amsteam-car-moto-stock' ),
						'list'               => esc_html__( 'List View', 'amsteam-car-moto-stock' ),
						'carousel'           => esc_html__( 'Carousel Slider', 'amsteam-car-moto-stock' ),
						'columns'            => esc_html__( 'Columns', 'amsteam-car-moto-stock' ),
						'per_page'           => esc_html__( 'Items Per Page / Limit', 'amsteam-car-moto-stock' ),
						'number'             => esc_html__( 'Number of Dealerships', 'amsteam-car-moto-stock' ),
						'car_type'           => esc_html__( 'Vehicle Type', 'amsteam-car-moto-stock' ),
						'car_make'           => esc_html__( 'Make / Brand', 'amsteam-car-moto-stock' ),
						'car_status'         => esc_html__( 'Vehicle Status', 'amsteam-car-moto-stock' ),
						'dealer'             => esc_html__( 'Dealership', 'amsteam-car-moto-stock' ),
						'orderby'            => esc_html__( 'Order By', 'amsteam-car-moto-stock' ),
						'order'              => esc_html__( 'Sort Direction', 'amsteam-car-moto-stock' ),
						'pagination'         => esc_html__( 'Show Pagination', 'amsteam-car-moto-stock' ),
						'hide_empty'         => esc_html__( 'Hide Empty Dealerships', 'amsteam-car-moto-stock' ),
						'date'               => esc_html__( 'Date', 'amsteam-car-moto-stock' ),
						'price'              => esc_html__( 'Price', 'amsteam-car-moto-stock' ),
						'year'               => esc_html__( 'Year', 'amsteam-car-moto-stock' ),
						'mileage'            => esc_html__( 'Mileage', 'amsteam-car-moto-stock' ),
						'rand'               => esc_html__( 'Random', 'amsteam-car-moto-stock' ),
						'desc'               => esc_html__( 'Descending (DESC)', 'amsteam-car-moto-stock' ),
						'asc'                => esc_html__( 'Ascending (ASC)', 'amsteam-car-moto-stock' ),
						'default_tab'        => esc_html__( 'Default Tab', 'amsteam-car-moto-stock' ),
						'tab_dashboard'      => esc_html__( 'Dashboard', 'amsteam-car-moto-stock' ),
						'tab_submit_car'     => esc_html__( 'Submit Vehicle', 'amsteam-car-moto-stock' ),
						'tab_my_cars'        => esc_html__( 'My Vehicles', 'amsteam-car-moto-stock' ),
						'tab_my_profile'     => esc_html__( 'My Profile', 'amsteam-car-moto-stock' ),
						'tab_my_favorites'   => esc_html__( 'My Favorites', 'amsteam-car-moto-stock' ),
						'tab_my_save_search' => esc_html__( 'Saved Searches', 'amsteam-car-moto-stock' ),
						'tab_packages'       => esc_html__( 'Membership Packages', 'amsteam-car-moto-stock' ),
						'tab_my_invoices'    => esc_html__( 'My Invoices', 'amsteam-car-moto-stock' ),
					),
				)
			);
		}

		/**
		 * Register server-rendered Gutenberg blocks.
		 *
		 * @since  1.0.0
		 * @return void
		 */
		public function register_blocks() {
			$car_filter_attrs = array(
				'car_type'   => array(
					'type'    => 'string',
					'default' => '',
				),
				'car_make'   => array(
					'type'    => 'string',
					'default' => '',
				),
				'car_status' => array(
					'type'    => 'string',
					'default' => '',
				),
				'dealer'     => array(
					'type'    => 'string',
					'default' => '',
				),
				'orderby'    => array(
					'type'    => 'string',
					'default' => 'date',
				),
				'order'      => array(
					'type'    => 'string',
					'default' => 'DESC',
				),
			);

			$blocks = array(
				'cars'            => array_merge(
					array(
						'layout'     => array(
							'type'    => 'string',
							'default' => 'grid',
						),
						'columns'    => array(
							'type'    => 'number',
							'default' => 3,
						),
						'per_page'   => array(
							'type'    => 'number',
							'default' => 12,
						),
						'pagination' => array(
							'type'    => 'boolean',
							'default' => true,
						),
					),
					$car_filter_attrs
				),
				'featured-cars'   => array_merge(
					array(
						'layout'     => array(
							'type'    => 'string',
							'default' => 'grid',
						),
						'columns'    => array(
							'type'    => 'number',
							'default' => 3,
						),
						'per_page'   => array(
							'type'    => 'number',
							'default' => 6,
						),
						'pagination' => array(
							'type'    => 'boolean',
							'default' => false,
						),
					),
					$car_filter_attrs
				),
				'car-carousel'    => array_merge(
					array(
						'per_page' => array(
							'type'    => 'number',
							'default' => 9,
						),
					),
					$car_filter_attrs
				),
				'search'          => array(
					'style' => array(
						'type'    => 'string',
						'default' => 'compact',
					),
				),
				'advanced-search' => array(
					'layout'   => array(
						'type'    => 'string',
						'default' => 'grid',
					),
					'columns'  => array(
						'type'    => 'number',
						'default' => 3,
					),
					'per_page' => array(
						'type'    => 'number',
						'default' => 12,
					),
				),
				'compare'         => array(),
				'managers'        => array(
					'layout'   => array(
						'type'    => 'string',
						'default' => 'grid',
					),
					'columns'  => array(
						'type'    => 'number',
						'default' => 3,
					),
					'per_page' => array(
						'type'    => 'number',
						'default' => 12,
					),
					'dealer'   => array(
						'type'    => 'string',
						'default' => '',
					),
				),
				'dealers'         => array(
					'columns'    => array(
						'type'    => 'number',
						'default' => 3,
					),
					'number'     => array(
						'type'    => 'number',
						'default' => 12,
					),
					'hide_empty' => array(
						'type'    => 'boolean',
						'default' => false,
					),
				),
				'account'         => array(
					'tab' => array(
						'type'    => 'string',
						'default' => 'dashboard',
					),
				),
			);

			foreach ( $blocks as $slug => $attributes ) {
				register_block_type(
					'amsteam-car-moto-stock/' . $slug,
					array(
						'api_version'     => 2,
						'attributes'      => $attributes,
						'render_callback' => function ( $atts ) use ( $slug ) {
							return $this->render_block( $slug, $atts );
						},
					)
				);
			}
		}

		/**
		 * Render dynamic Gutenberg block via Amsteam_Shortcodes.
		 *
		 * @since  1.0.0
		 * @param  string               $slug Block slug without namespace.
		 * @param  array<string, mixed> $atts Block attributes.
		 * @return string
		 */
		public function render_block( $slug, $atts ) {
			if ( ! class_exists( 'Amsteam_Shortcodes' ) ) {
				return '';
			}

			$sc_atts = array();
			if ( is_array( $atts ) ) {
				foreach ( $atts as $key => $val ) {
					if ( is_bool( $val ) ) {
						$sc_atts[ $key ] = $val ? '1' : '0';
					} elseif ( is_scalar( $val ) ) {
						$sc_atts[ $key ] = (string) $val;
					}
				}
			}

			$shortcodes = Amsteam_Shortcodes::get_instance();
			$method_map = array(
				'cars'            => 'render_cars',
				'featured-cars'   => 'render_featured_cars',
				'car-carousel'    => 'render_car_carousel',
				'search'          => 'render_search',
				'advanced-search' => 'render_advanced_search',
				'compare'         => 'render_compare',
				'managers'        => 'render_managers',
				'dealers'         => 'render_dealers',
				'account'         => 'render_account',
			);

			if ( isset( $method_map[ $slug ] ) ) {
				$method = $method_map[ $slug ];
				return wp_kses( (string) $shortcodes->$method( $sc_atts ), amsteam_get_allowed_shortcode_html() );
			}
			return '';
		}
	}
}
