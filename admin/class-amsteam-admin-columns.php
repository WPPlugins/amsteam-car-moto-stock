<?php
/**
 * Custom admin columns for post types and taxonomies.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Amsteam_Admin_Columns' ) ) {

	/**
	 * Class Amsteam_Admin_Columns.
	 */
	class Amsteam_Admin_Columns {

		/**
		 * Register taxonomy columns hooks.
		 *
		 * @since 1.0.0
		 */
		public function register_taxonomy_columns_hooks() {
			// Car State.
			add_filter( 'manage_edit-amsteam_car_state_columns', array( $this, 'add_columns_car_state' ) );
			add_filter( 'manage_amsteam_car_state_custom_column', array( $this, 'add_columns_car_state_content' ), 10, 3 );
			add_filter( 'manage_edit-amsteam_car_state_sortable_columns', array( $this, 'add_columns_car_state_sortable' ) );

			// Car City.
			add_filter( 'manage_edit-amsteam_car_city_columns', array( $this, 'add_columns_car_city' ) );
			add_filter( 'manage_amsteam_car_city_custom_column', array( $this, 'add_columns_car_city_content' ), 10, 3 );
			add_filter( 'manage_edit-amsteam_car_city_sortable_columns', array( $this, 'add_columns_car_city_sortable' ) );

			// Car Neighborhood.
			add_filter( 'manage_edit-amsteam_car_neighborhood_columns', array( $this, 'add_columns_car_neighborhood' ) );
			add_filter( 'manage_amsteam_car_neighborhood_custom_column', array( $this, 'add_columns_car_neighborhood_content' ), 10, 3 );
			add_filter( 'manage_edit-amsteam_car_neighborhood_sortable_columns', array( $this, 'add_columns_car_neighborhood_sortable' ) );

			// Car Status.
			add_filter( 'manage_edit-amsteam_car_status_columns', array( $this, 'add_columns_car_status' ) );
			add_filter( 'manage_amsteam_car_status_custom_column', array( $this, 'add_columns_car_status_content' ), 10, 3 );

			// Car Label.
			add_filter( 'manage_edit-amsteam_car_label_columns', array( $this, 'add_columns_car_label' ) );
			add_filter( 'manage_amsteam_car_label_custom_column', array( $this, 'add_columns_car_label_content' ), 10, 3 );

			// Car Type.
			add_filter( 'manage_edit-amsteam_car_type_columns', array( $this, 'add_columns_car_type' ) );
			add_filter( 'manage_amsteam_car_type_custom_column', array( $this, 'add_columns_car_type_content' ), 10, 3 );

			// Dealer.
			add_filter( 'manage_edit-amsteam_dealer_columns', array( $this, 'add_columns_dealer' ) );
			add_filter( 'manage_amsteam_dealer_custom_column', array( $this, 'add_columns_dealer_content' ), 10, 3 );
		}

		/**
		 * Helper to reorder taxonomy columns cleanly.
		 *
		 * @since 1.0.0
		 * @param array $columns      Original columns.
		 * @param array $custom_order Desired column keys order.
		 * @return array
		 */
		private function reorder_columns( $columns, $custom_order ) {
			$new_columns = array();
			foreach ( $custom_order as $colname ) {
				if ( isset( $columns[ $colname ] ) ) {
					$new_columns[ $colname ] = $columns[ $colname ];
				}
			}
			return $new_columns;
		}

		/**
		 * Add columns for amsteam_car_state taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_car_state( $columns ) {
			$columns['car_state_country'] = esc_html__( 'Country', 'amsteam-car-moto-stock' );
			return $this->reorder_columns( $columns, array( 'cb', 'name', 'description', 'slug', 'car_state_country', 'posts' ) );
		}

		/**
		 * Render custom column content for amsteam_car_state taxonomy.
		 *
		 * @since 1.0.0
		 * @param string $content     Column content.
		 * @param string $column_name Column slug.
		 * @param int    $term_id     Term ID.
		 * @return string
		 */
		public function add_columns_car_state_content( $content, $column_name, $term_id ) {
			if ( 'car_state_country' !== $column_name ) {
				return $content;
			}

			$country_code = get_term_meta( absint( $term_id ), 'amsteam_car_state_country', true );
			if ( ! empty( $country_code ) ) {
				$country_name = amsteam_get_country_by_code( $country_code );
				$content     .= esc_html( $country_name ? $country_name : $country_code );
			} else {
				$content .= '&ndash;';
			}

			return $content;
		}

		/**
		 * Register sortable columns for amsteam_car_state taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $sortable Sortable columns.
		 * @return array
		 */
		public function add_columns_car_state_sortable( $sortable ) {
			$sortable['car_state_country'] = 'car_state_country';
			return $sortable;
		}

		/**
		 * Add columns for amsteam_car_city taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_car_city( $columns ) {
			$columns['car_city_state'] = esc_html__( 'Province / State', 'amsteam-car-moto-stock' );
			return $this->reorder_columns( $columns, array( 'cb', 'name', 'description', 'slug', 'car_city_state', 'posts' ) );
		}

		/**
		 * Render custom column content for amsteam_car_city taxonomy (compact parent chain).
		 *
		 * @since 1.0.0
		 * @param string $content     Column content.
		 * @param string $column_name Column slug.
		 * @param int    $term_id     Term ID.
		 * @return string
		 */
		public function add_columns_car_city_content( $content, $column_name, $term_id ) {
			if ( 'car_city_state' !== $column_name ) {
				return $content;
			}

			$term_id      = absint( $term_id );
			$state_id     = get_term_meta( $term_id, 'amsteam_car_city_state', true );
			$country_code = get_term_meta( $term_id, 'amsteam_car_city_country', true );

			$state_name   = '';
			$country_name = '';

			if ( ! empty( $state_id ) ) {
				$state_term = get_term( absint( $state_id ), 'amsteam_car_state' );
				if ( $state_term && ! is_wp_error( $state_term ) ) {
					$state_name = $state_term->name;
					if ( empty( $country_code ) ) {
						$country_code = get_term_meta( $state_term->term_id, 'amsteam_car_state_country', true );
					}
				}
			}

			if ( ! empty( $country_code ) ) {
				$resolved_country = amsteam_get_country_by_code( $country_code );
				$country_name     = $resolved_country ? $resolved_country : $country_code;
			}

			if ( ! empty( $state_name ) && ! empty( $country_name ) ) {
				$content .= esc_html( sprintf( '%1$s (%2$s)', $state_name, $country_name ) );
			} elseif ( ! empty( $state_name ) ) {
				$content .= esc_html( $state_name );
			} elseif ( ! empty( $country_name ) ) {
				$content .= esc_html( $country_name );
			} else {
				$content .= '&ndash;';
			}

			return $content;
		}
		/**
		 * Register sortable columns for amsteam_car_city taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $sortable Sortable columns.
		 * @return array
		 */
		public function add_columns_car_city_sortable( $sortable ) {
			$sortable['car_city_state'] = 'car_city_state';
			return $sortable;
		}

		/**
		 * Add columns for amsteam_car_neighborhood taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_car_neighborhood( $columns ) {
			$columns['car_neighborhood_city'] = esc_html__( 'City', 'amsteam-car-moto-stock' );
			return $this->reorder_columns( $columns, array( 'cb', 'name', 'description', 'slug', 'car_neighborhood_city', 'posts' ) );
		}

		/**
		 * Render custom column content for amsteam_car_neighborhood taxonomy (compact parent chain).
		 *
		 * @since 1.0.0
		 * @param string $content     Column content.
		 * @param string $column_name Column slug.
		 * @param int    $term_id     Term ID.
		 * @return string
		 */
		public function add_columns_car_neighborhood_content( $content, $column_name, $term_id ) {
			if ( 'car_neighborhood_city' !== $column_name ) {
				return $content;
			}

			$term_id      = absint( $term_id );
			$city_id      = get_term_meta( $term_id, 'amsteam_car_neighborhood_city', true );
			$state_id     = get_term_meta( $term_id, 'amsteam_car_neighborhood_state', true );
			$country_code = get_term_meta( $term_id, 'amsteam_car_neighborhood_country', true );

			$city_name    = '';
			$state_name   = '';
			$country_name = '';

			if ( ! empty( $city_id ) ) {
				$city_term = get_term( absint( $city_id ), 'amsteam_car_city' );
				if ( $city_term && ! is_wp_error( $city_term ) ) {
					$city_name = $city_term->name;
					if ( empty( $state_id ) ) {
						$state_id = get_term_meta( $city_term->term_id, 'amsteam_car_city_state', true );
					}
					if ( empty( $country_code ) ) {
						$country_code = get_term_meta( $city_term->term_id, 'amsteam_car_city_country', true );
					}
				}
			}

			if ( ! empty( $state_id ) ) {
				$state_term = get_term( absint( $state_id ), 'amsteam_car_state' );
				if ( $state_term && ! is_wp_error( $state_term ) ) {
					$state_name = $state_term->name;
					if ( empty( $country_code ) ) {
						$country_code = get_term_meta( $state_term->term_id, 'amsteam_car_state_country', true );
					}
				}
			}

			if ( ! empty( $country_code ) ) {
				$resolved_country = amsteam_get_country_by_code( $country_code );
				$country_name     = $resolved_country ? $resolved_country : $country_code;
			}

			$parents = array_filter( array( $state_name, $country_name ) );

			if ( ! empty( $city_name ) && ! empty( $parents ) ) {
				$content .= esc_html( sprintf( '%1$s (%2$s)', $city_name, implode( ', ', $parents ) ) );
			} elseif ( ! empty( $city_name ) ) {
				$content .= esc_html( $city_name );
			} elseif ( ! empty( $parents ) ) {
				$content .= esc_html( implode( ', ', $parents ) );
			} else {
				$content .= '&ndash;';
			}

			return $content;
		}

		/**
		 * Register sortable columns for amsteam_car_neighborhood taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $sortable Sortable columns.
		 * @return array
		 */
		public function add_columns_car_neighborhood_sortable( $sortable ) {
			$sortable['car_neighborhood_city'] = 'car_neighborhood_city';
			return $sortable;
		}

		/**
		 * Add columns for amsteam_car_status taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_car_status( $columns ) {
			$columns['car_status_color']        = esc_html__( 'Color', 'amsteam-car-moto-stock' );
			$columns['car_status_order_number'] = esc_html__( 'Order', 'amsteam-car-moto-stock' );
			return $this->reorder_columns( $columns, array( 'cb', 'name', 'car_status_color', 'car_status_order_number', 'slug', 'posts' ) );
		}

		/**
		 * Render custom column content for amsteam_car_status taxonomy.
		 *
		 * @since 1.0.0
		 * @param string $content     Column content.
		 * @param string $column_name Column slug.
		 * @param int    $term_id     Term ID.
		 * @return string
		 */
		public function add_columns_car_status_content( $content, $column_name, $term_id ) {
			$term_id = absint( $term_id );

			if ( 'car_status_color' === $column_name ) {
				$color = sanitize_hex_color( (string) get_term_meta( $term_id, 'amsteam_car_status_color', true ) );
				if ( ! empty( $color ) ) {
					$content .= sprintf(
						'<span class="amsteam-color-badge" data-color="%1$s" title="%1$s"></span>',
						esc_attr( $color )
					);
				} else {
					$content .= '&ndash;';
				}
			} elseif ( 'car_status_order_number' === $column_name ) {
				$order    = get_term_meta( $term_id, 'amsteam_car_status_order_number', true );
				$content .= '' !== $order ? esc_html( $order ) : '&ndash;';
			}

			return $content;
		}

		/**
		 * Add columns for amsteam_car_label taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_car_label( $columns ) {
			$columns['car_label_color'] = esc_html__( 'Color', 'amsteam-car-moto-stock' );
			return $this->reorder_columns( $columns, array( 'cb', 'name', 'car_label_color', 'slug', 'posts' ) );
		}

		/**
		 * Render custom column content for amsteam_car_label taxonomy.
		 *
		 * @since 1.0.0
		 * @param string $content     Column content.
		 * @param string $column_name Column slug.
		 * @param int    $term_id     Term ID.
		 * @return string
		 */
		public function add_columns_car_label_content( $content, $column_name, $term_id ) {
			if ( 'car_label_color' !== $column_name ) {
				return $content;
			}

			$color = sanitize_hex_color( (string) get_term_meta( absint( $term_id ), 'amsteam_car_label_color', true ) );
			if ( ! empty( $color ) ) {
				$content .= sprintf(
					'<span class="amsteam-color-badge" data-color="%1$s" title="%1$s"></span>',
					esc_attr( $color )
				);
			} else {
				$content .= '&ndash;';
			}

			return $content;
		}

		/**
		 * Add columns for amsteam_car_type taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_car_type( $columns ) {
			$columns['car_type_icon'] = esc_html__( 'Icon', 'amsteam-car-moto-stock' );
			return $this->reorder_columns( $columns, array( 'cb', 'car_type_icon', 'name', 'description', 'slug', 'posts' ) );
		}

		/**
		 * Render custom column content for amsteam_car_type taxonomy.
		 *
		 * @since 1.0.0
		 * @param string $content     Column content.
		 * @param string $column_name Column slug.
		 * @param int    $term_id     Term ID.
		 * @return string
		 */
		public function add_columns_car_type_content( $content, $column_name, $term_id ) {
			if ( 'car_type_icon' !== $column_name ) {
				return $content;
			}

			$icon = get_term_meta( absint( $term_id ), 'amsteam_car_type_icon', true );
			if ( is_array( $icon ) && ! empty( $icon['url'] ) ) {
				$content .= sprintf(
					'<img src="%s" class="amsteam-term-icon-thumb" alt="" />',
					esc_url( $icon['url'] )
				);
			} else {
				$content .= '&ndash;';
			}

			return $content;
		}

		/**
		 * Add columns for amsteam_dealer taxonomy.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_dealer( $columns ) {
			$columns['dealer_logo']    = esc_html__( 'Logo', 'amsteam-car-moto-stock' );
			$columns['dealer_phone']   = esc_html__( 'Phone', 'amsteam-car-moto-stock' );
			$columns['dealer_address'] = esc_html__( 'Address', 'amsteam-car-moto-stock' );

			return $this->reorder_columns( $columns, array( 'cb', 'dealer_logo', 'name', 'dealer_phone', 'dealer_address', 'slug', 'posts' ) );
		}

		/**
		 * Render custom column content for amsteam_dealer taxonomy.
		 *
		 * @since 1.0.0
		 * @param string $content     Column content.
		 * @param string $column_name Column slug.
		 * @param int    $term_id     Term ID.
		 * @return string
		 */
		public function add_columns_dealer_content( $content, $column_name, $term_id ) {
			$term_id = absint( $term_id );

			if ( 'dealer_logo' === $column_name ) {
				$logo = get_term_meta( $term_id, 'amsteam_dealer_logo', true );
				if ( is_array( $logo ) && ! empty( $logo['url'] ) ) {
					$content .= sprintf(
						'<img src="%s" class="amsteam-term-icon-thumb" alt="" />',
						esc_url( $logo['url'] )
					);
				} else {
					$content .= '&ndash;';
				}
			} elseif ( 'dealer_phone' === $column_name ) {
				$phone    = get_term_meta( $term_id, 'amsteam_dealer_phone', true );
				$content .= ! empty( $phone ) ? esc_html( $phone ) : '&ndash;';
			} elseif ( 'dealer_address' === $column_name ) {
				$address  = get_term_meta( $term_id, 'amsteam_dealer_address', true );
				$content .= ! empty( $address ) ? esc_html( $address ) : '&ndash;';
			}

			return $content;
		}
		/**
		 * Register post type columns, filters, and quick actions hooks.
		 *
		 * @since 1.0.0
		 */
		public function register_post_columns_hooks() {
			// Car CPT quick approve action.
			add_filter( 'post_row_actions', array( $this, 'add_car_row_actions' ), 10, 2 );
			add_action( 'admin_init', array( $this, 'handle_approve_car' ) );

			// Manager CPT.
			add_filter( 'manage_edit-amsteam_manager_columns', array( $this, 'add_columns_manager' ) );
			add_action( 'manage_amsteam_manager_posts_custom_column', array( $this, 'add_columns_manager_content' ), 10, 2 );
			add_action( 'restrict_manage_posts', array( $this, 'filter_restrict_manage_manager' ) );
			add_filter( 'post_row_actions', array( $this, 'add_manager_row_actions' ), 10, 2 );
			add_action( 'admin_init', array( $this, 'handle_approve_manager' ) );

			// Package CPT.
			add_filter( 'manage_edit-amsteam_package_columns', array( $this, 'add_columns_package' ) );
			add_action( 'manage_amsteam_package_posts_custom_column', array( $this, 'add_columns_package_content' ), 10, 2 );

			// User Package CPT.
			add_filter( 'manage_edit-amsteam_user_pack_columns', array( $this, 'add_columns_user_package' ) );
			add_action( 'manage_amsteam_user_pack_posts_custom_column', array( $this, 'add_columns_user_package_content' ), 10, 2 );

			// Invoice CPT.
			add_filter( 'manage_edit-amsteam_invoice_columns', array( $this, 'add_columns_invoice' ) );
			add_action( 'manage_amsteam_invoice_posts_custom_column', array( $this, 'add_columns_invoice_content' ), 10, 2 );
			add_filter( 'post_row_actions', array( $this, 'add_invoice_row_actions' ), 10, 2 );
			add_action( 'admin_init', array( $this, 'handle_mark_invoice_paid' ) );

			// Transaction CPT.
			add_filter( 'manage_edit-amsteam_transaction_columns', array( $this, 'add_columns_trans_action' ) );
			add_action( 'manage_amsteam_transaction_posts_custom_column', array( $this, 'add_columns_trans_action_content' ), 10, 2 );
		}

		/**
		 * Add quick "Approve" row action for pending vehicle posts.
		 *
		 * @since 1.0.0
		 * @param array   $actions Row actions array.
		 * @param WP_Post $post    Current post object.
		 * @return array
		 */
		public function add_car_row_actions( $actions, $post ) {
			if ( ! ( $post instanceof WP_Post ) || 'amsteam_car' !== $post->post_type || 'pending' !== $post->post_status ) {
				return $actions;
			}

			$post_type_obj = get_post_type_object( 'amsteam_car' );
			if ( ( ! $post_type_obj || ! current_user_can( $post_type_obj->cap->publish_posts ) ) && ! current_user_can( 'manage_options' ) ) {
				return $actions;
			}

			$approve_url = wp_nonce_url(
				add_query_arg(
					array(
						'post_type'           => 'amsteam_car',
						'amsteam_approve_car' => $post->ID,
					),
					admin_url( 'edit.php' )
				),
				'amsteam_approve_car_' . $post->ID
			);

			$actions['amsteam_approve'] = sprintf(
				'<a href="%s">%s</a>',
				esc_url( $approve_url ),
				esc_html__( 'Approve', 'amsteam-car-moto-stock' )
			);

			return $actions;
		}

		/**
		 * Handle quick vehicle approval request.
		 *
		 * @since 1.0.0
		 */
		public function handle_approve_car() {
			if ( empty( $_GET['amsteam_approve_car'] ) || empty( $_GET['_wpnonce'] ) ) {
				return;
			}

			$post_id = absint( wp_unslash( $_GET['amsteam_approve_car'] ) );
			if ( ! $post_id ) {
				return;
			}

			if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'amsteam_approve_car_' . $post_id ) ) {
				return;
			}

			$post_type_obj = get_post_type_object( 'amsteam_car' );
			if ( ( ! $post_type_obj || ! current_user_can( $post_type_obj->cap->publish_posts ) ) && ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$post = get_post( $post_id );
			if ( ! ( $post instanceof WP_Post ) || 'amsteam_car' !== $post->post_type ) {
				return;
			}

			wp_update_post(
				array(
					'ID'          => $post_id,
					'post_status' => 'publish',
				)
			);

			wp_safe_redirect( admin_url( 'edit.php?post_type=amsteam_car' ) );
			exit;
		}

		/**
		 * Add columns for amsteam_manager post type.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_manager( $columns ) {
			$columns['manager_avatar'] = esc_html__( 'Avatar', 'amsteam-car-moto-stock' );
			$columns['manager_email']  = esc_html__( 'Email', 'amsteam-car-moto-stock' );
			$columns['manager_mobile'] = esc_html__( 'Mobile', 'amsteam-car-moto-stock' );
			$columns['manager_dealer'] = esc_html__( 'Dealer', 'amsteam-car-moto-stock' );

			return $this->reorder_columns( $columns, array( 'cb', 'manager_avatar', 'title', 'manager_email', 'manager_mobile', 'manager_dealer', 'date' ) );
		}

		/**
		 * Render custom column content for amsteam_manager post type.
		 *
		 * @since 1.0.0
		 * @param string $column_name Column slug.
		 * @param int    $post_id     Post ID.
		 */
		public function add_columns_manager_content( $column_name, $post_id ) {
			$prefix  = AMSTEAM_METABOX_PREFIX;
			$post_id = absint( $post_id );

			if ( 'manager_avatar' === $column_name ) {
				$thumb_url = get_the_post_thumbnail_url( $post_id, 'thumbnail' );
				if ( $thumb_url ) {
					printf(
						'<img src="%s" class="amsteam-term-icon-thumb" alt="" />',
						esc_url( $thumb_url )
					);
				} else {
					echo '&ndash;';
				}
			} elseif ( 'manager_email' === $column_name ) {
				$email = get_post_meta( $post_id, $prefix . 'manager_email', true );
				echo ! empty( $email ) ? esc_html( $email ) : '&ndash;';
			} elseif ( 'manager_mobile' === $column_name ) {
				$mobile = get_post_meta( $post_id, $prefix . 'manager_mobile_number', true );
				echo ! empty( $mobile ) ? esc_html( $mobile ) : '&ndash;';
			} elseif ( 'manager_dealer' === $column_name ) {
				$dealers = get_the_terms( $post_id, 'amsteam_dealer' );
				if ( ! is_wp_error( $dealers ) && ! empty( $dealers ) ) {
					$links = array();
					foreach ( $dealers as $dealer ) {
						$filter_url = add_query_arg(
							array(
								'post_type'      => 'amsteam_manager',
								'amsteam_dealer' => $dealer->slug,
							),
							admin_url( 'edit.php' )
						);
						$links[]    = sprintf(
							'<a href="%s">%s</a>',
							esc_url( $filter_url ),
							esc_html( $dealer->name )
						);
					}
					echo wp_kses(
						implode( ', ', $links ),
						array(
							'a' => array(
								'href' => true,
							),
						)
					);
				} else {
					echo '&ndash;';
				}
			}
		}

		/**
		 * Render Dealer dropdown filter above the manager list table.
		 *
		 * @since 1.0.0
		 * @param string $post_type Current post type slug.
		 */
		public function filter_restrict_manage_manager( $post_type ) {
			if ( 'amsteam_manager' !== $post_type ) {
				return;
			}

			$taxonomy = get_taxonomy( 'amsteam_dealer' );
			if ( ! $taxonomy ) {
				return;
			}

			$selected = '';
			$queried  = get_query_var( 'amsteam_dealer' );
			if ( is_string( $queried ) ) {
				$selected = sanitize_key( $queried );
			}

			wp_dropdown_categories(
				array(
					'show_option_all' => esc_html__( 'All Dealers', 'amsteam-car-moto-stock' ),
					'taxonomy'        => 'amsteam_dealer',
					'name'            => 'amsteam_dealer',
					'orderby'         => 'name',
					'selected'        => $selected,
					'hierarchical'    => true,
					'depth'           => 3,
					'show_count'      => true,
					'hide_empty'      => false,
					'value_field'     => 'slug',
				)
			);
		}

		/**
		 * Add quick "Approve" row action for pending manager posts.
		 *
		 * @since 1.0.0
		 * @param array   $actions Row actions array.
		 * @param WP_Post $post    Current post object.
		 * @return array
		 */
		public function add_manager_row_actions( $actions, $post ) {
			if ( ! ( $post instanceof WP_Post ) || 'amsteam_manager' !== $post->post_type || 'pending' !== $post->post_status ) {
				return $actions;
			}

			$post_type_obj = get_post_type_object( 'amsteam_manager' );
			if ( ( ! $post_type_obj || ! current_user_can( $post_type_obj->cap->publish_posts ) ) && ! current_user_can( 'manage_options' ) ) {
				return $actions;
			}

			$approve_url = wp_nonce_url(
				add_query_arg(
					array(
						'post_type'               => 'amsteam_manager',
						'amsteam_approve_manager' => $post->ID,
					),
					admin_url( 'edit.php' )
				),
				'amsteam_approve_manager_' . $post->ID
			);

			$actions['amsteam_approve'] = sprintf(
				'<a href="%s">%s</a>',
				esc_url( $approve_url ),
				esc_html__( 'Approve', 'amsteam-car-moto-stock' )
			);

			return $actions;
		}

		/**
		 * Handle quick manager approval request.
		 *
		 * @since 1.0.0
		 */
		public function handle_approve_manager() {
			if ( empty( $_GET['amsteam_approve_manager'] ) || empty( $_GET['_wpnonce'] ) ) {
				return;
			}

			$post_id = absint( wp_unslash( $_GET['amsteam_approve_manager'] ) );
			if ( ! $post_id ) {
				return;
			}

			if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'amsteam_approve_manager_' . $post_id ) ) {
				return;
			}

			$post_type_obj = get_post_type_object( 'amsteam_manager' );
			if ( ( ! $post_type_obj || ! current_user_can( $post_type_obj->cap->publish_posts ) ) && ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$post = get_post( $post_id );
			if ( ! ( $post instanceof WP_Post ) || 'amsteam_manager' !== $post->post_type ) {
				return;
			}

			wp_update_post(
				array(
					'ID'          => $post_id,
					'post_status' => 'publish',
				)
			);

			wp_safe_redirect( admin_url( 'edit.php?post_type=amsteam_manager' ) );
			exit;
		}
		/**
		 * Add columns for amsteam_package post type.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_package( $columns ) {
			$columns['package_price']    = esc_html__( 'Price', 'amsteam-car-moto-stock' );
			$columns['package_duration'] = esc_html__( 'Duration', 'amsteam-car-moto-stock' );
			$columns['package_listings'] = esc_html__( 'Listings', 'amsteam-car-moto-stock' );
			$columns['package_featured'] = esc_html__( 'Featured', 'amsteam-car-moto-stock' );
			$columns['package_order']    = esc_html__( 'Order', 'amsteam-car-moto-stock' );

			return $this->reorder_columns( $columns, array( 'cb', 'title', 'package_price', 'package_duration', 'package_listings', 'package_featured', 'package_order' ) );
		}

		/**
		 * Render custom column content for amsteam_package post type.
		 *
		 * @since 1.0.0
		 * @param string $column_name Column slug.
		 * @param int    $post_id     Post ID.
		 */
		public function add_columns_package_content( $column_name, $post_id ) {
			$prefix  = AMSTEAM_METABOX_PREFIX;
			$post_id = absint( $post_id );

			if ( 'package_price' === $column_name ) {
				$is_free = (int) get_post_meta( $post_id, $prefix . 'package_free', true );
				if ( 1 === $is_free ) {
					echo '<span class="amsteam-label-blue">' . esc_html__( 'Free', 'amsteam-car-moto-stock' ) . '</span>';
				} else {
					$price         = (float) get_post_meta( $post_id, $prefix . 'package_price', true );
					$currency_sign = (string) amsteam_get_option( 'currency_sign', '$' );
					$currency_pos  = (string) amsteam_get_option( 'currency_position', 'before' );
					$thousand_sep  = (string) amsteam_get_option( 'thousand_separator', ',' );
					$decimal_sep   = (string) amsteam_get_option( 'decimal_separator', '.' );
					$decimals      = absint( amsteam_get_option( 'number_of_decimals', 0 ) );

					$formatted = number_format( $price, $decimals, $decimal_sep, $thousand_sep );
					echo 'after' === $currency_pos
						? esc_html( $formatted . ' ' . $currency_sign )
						: esc_html( $currency_sign . $formatted );
				}
			} elseif ( 'package_duration' === $column_name ) {
				$unlimited_time = (int) get_post_meta( $post_id, $prefix . 'package_unlimited_time', true );
				if ( 1 === $unlimited_time ) {
					esc_html_e( 'Unlimited', 'amsteam-car-moto-stock' );
				} else {
					$time_unit = absint( get_post_meta( $post_id, $prefix . 'package_time_unit', true ) );
					$period    = (string) get_post_meta( $post_id, $prefix . 'package_period', true );
					$labels    = array(
						'Day'   => _n( 'Day', 'Days', $time_unit, 'amsteam-car-moto-stock' ),
						'Week'  => _n( 'Week', 'Weeks', $time_unit, 'amsteam-car-moto-stock' ),
						'Month' => _n( 'Month', 'Months', $time_unit, 'amsteam-car-moto-stock' ),
						'Year'  => _n( 'Year', 'Years', $time_unit, 'amsteam-car-moto-stock' ),
					);
					$unit_text = isset( $labels[ $period ] ) ? $labels[ $period ] : $period;
					echo esc_html( $time_unit . ' ' . $unit_text );
				}
			} elseif ( 'package_listings' === $column_name ) {
				$unlimited = (int) get_post_meta( $post_id, $prefix . 'package_unlimited_listing', true );
				if ( 1 === $unlimited ) {
					esc_html_e( 'Unlimited', 'amsteam-car-moto-stock' );
				} else {
					echo esc_html( (string) absint( get_post_meta( $post_id, $prefix . 'package_number_listings', true ) ) );
				}
			} elseif ( 'package_featured' === $column_name ) {
				echo esc_html( (string) absint( get_post_meta( $post_id, $prefix . 'package_number_featured', true ) ) );
			} elseif ( 'package_order' === $column_name ) {
				echo esc_html( (string) absint( get_post_meta( $post_id, $prefix . 'package_order', true ) ) );
			}
		}

		/**
		 * Add columns for amsteam_user_pack post type.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_user_package( $columns ) {
			$columns['upkg_user']     = esc_html__( 'User', 'amsteam-car-moto-stock' );
			$columns['upkg_package']  = esc_html__( 'Package', 'amsteam-car-moto-stock' );
			$columns['upkg_listings'] = esc_html__( 'Remaining Listings', 'amsteam-car-moto-stock' );
			$columns['upkg_featured'] = esc_html__( 'Remaining Featured', 'amsteam-car-moto-stock' );
			$columns['upkg_expire']   = esc_html__( 'Expire Date', 'amsteam-car-moto-stock' );
			$columns['upkg_status']   = esc_html__( 'Status', 'amsteam-car-moto-stock' );

			return $this->reorder_columns(
				$columns,
				array(
					'cb',
					'title',
					'upkg_user',
					'upkg_package',
					'upkg_listings',
					'upkg_featured',
					'upkg_expire',
					'upkg_status',
				)
			);
		}

		/**
		 * Render custom column content for amsteam_user_pack post type.
		 *
		 * @since 1.0.0
		 * @param string $column_name Column slug.
		 * @param int    $post_id     Post ID.
		 */
		public function add_columns_user_package_content( $column_name, $post_id ) {
			$prefix  = AMSTEAM_METABOX_PREFIX;
			$post_id = absint( $post_id );

			if ( 'upkg_user' === $column_name ) {
				$user_id = absint( get_post_meta( $post_id, $prefix . 'user_package_user_id', true ) );
				$user    = $user_id > 0 ? get_userdata( $user_id ) : false;
				if ( $user instanceof WP_User ) {
					$edit_link = get_edit_user_link( $user_id );
					if ( '' !== $edit_link ) {
						printf(
							'<a href="%1$s">%2$s</a>',
							esc_url( $edit_link ),
							esc_html( $user->display_name )
						);
					} else {
						echo esc_html( $user->display_name );
					}
				} else {
					echo '&ndash;';
				}
			} elseif ( 'upkg_package' === $column_name ) {
				$pkg_id = absint( get_post_meta( $post_id, $prefix . 'user_package_id', true ) );
				if ( $pkg_id > 0 && get_post( $pkg_id ) ) {
					$edit_pkg = get_edit_post_link( $pkg_id );
					if ( $edit_pkg ) {
						printf(
							'<a href="%1$s">%2$s</a>',
							esc_url( $edit_pkg ),
							esc_html( get_the_title( $pkg_id ) )
						);
					} else {
						echo esc_html( get_the_title( $pkg_id ) );
					}
				} else {
					echo '&ndash;';
				}
			} elseif ( 'upkg_listings' === $column_name ) {
				$unlimited = (int) get_post_meta( $post_id, $prefix . 'user_package_unlimited_listing', true );
				if ( 1 === $unlimited ) {
					esc_html_e( 'Unlimited', 'amsteam-car-moto-stock' );
				} else {
					echo esc_html( (string) absint( get_post_meta( $post_id, $prefix . 'user_package_number_listings', true ) ) );
				}
			} elseif ( 'upkg_featured' === $column_name ) {
				echo esc_html( (string) absint( get_post_meta( $post_id, $prefix . 'user_package_number_featured', true ) ) );
			} elseif ( 'upkg_expire' === $column_name ) {
				$unlimited_time = (int) get_post_meta( $post_id, $prefix . 'user_package_unlimited_time', true );
				if ( 1 === $unlimited_time ) {
					esc_html_e( 'Unlimited', 'amsteam-car-moto-stock' );
				} else {
					$expire_date = (string) get_post_meta( $post_id, $prefix . 'user_package_expire_date', true );
					echo '' !== $expire_date ? esc_html( $expire_date ) : '&ndash;';
				}
			} elseif ( 'upkg_status' === $column_name ) {
				$status         = (string) get_post_meta( $post_id, $prefix . 'user_package_status', true );
				$unlimited_time = (int) get_post_meta( $post_id, $prefix . 'user_package_unlimited_time', true );
				$expire_date    = (string) get_post_meta( $post_id, $prefix . 'user_package_expire_date', true );

				if ( 'suspended' === $status ) {
					printf(
						'<span class="dashicons dashicons-dismiss amsteam-status-icon is-red" title="%1$s" aria-label="%1$s"></span>',
						esc_attr__( 'Suspended', 'amsteam-car-moto-stock' )
					);
				} elseif ( 0 === $unlimited_time && '' !== $expire_date && strtotime( $expire_date . ' 23:59:59' ) < time() ) {
					printf(
						'<span class="dashicons dashicons-dismiss amsteam-status-icon is-red" title="%1$s" aria-label="%1$s"></span>',
						esc_attr__( 'Expired', 'amsteam-car-moto-stock' )
					);
				} else {
					printf(
						'<span class="dashicons dashicons-yes-alt amsteam-status-icon is-green" title="%1$s" aria-label="%1$s"></span>',
						esc_attr__( 'Active', 'amsteam-car-moto-stock' )
					);
				}
			}
		}
		/**
		 * Add columns for amsteam_invoice post type.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_invoice( $columns ) {
			$columns['title']          = esc_html__( 'Invoice', 'amsteam-car-moto-stock' );
			$columns['invoice_buyer']  = esc_html__( 'Buyer', 'amsteam-car-moto-stock' );
			$columns['invoice_type']   = esc_html__( 'Type', 'amsteam-car-moto-stock' );
			$columns['invoice_price']  = esc_html__( 'Price', 'amsteam-car-moto-stock' );
			$columns['invoice_method'] = esc_html__( 'Method', 'amsteam-car-moto-stock' );
			$columns['invoice_status'] = esc_html__( 'Status', 'amsteam-car-moto-stock' );

			return $this->reorder_columns(
				$columns,
				array(
					'cb',
					'title',
					'invoice_buyer',
					'invoice_type',
					'invoice_price',
					'invoice_method',
					'invoice_status',
					'date',
				)
			);
		}

		/**
		 * Render custom column content for amsteam_invoice post type.
		 *
		 * @since 1.0.0
		 * @param string $column_name Column slug.
		 * @param int    $post_id     Post ID.
		 */
		public function add_columns_invoice_content( $column_name, $post_id ) {
			$prefix  = AMSTEAM_METABOX_PREFIX;
			$post_id = absint( $post_id );

			if ( 'invoice_buyer' === $column_name ) {
				$user_id = absint( get_post_meta( $post_id, $prefix . 'invoice_user_id', true ) );
				$user    = $user_id > 0 ? get_userdata( $user_id ) : false;
				if ( $user instanceof WP_User ) {
					$edit_link = get_edit_user_link( $user_id );
					if ( '' !== $edit_link ) {
						printf(
							'<a href="%1$s">%2$s</a>',
							esc_url( $edit_link ),
							esc_html( $user->display_name )
						);
					} else {
						echo esc_html( $user->display_name );
					}
				} else {
					echo '&ndash;';
				}
			} elseif ( 'invoice_type' === $column_name ) {
				$type   = (string) get_post_meta( $post_id, $prefix . 'invoice_payment_type', true );
				$labels = array(
					'package'          => esc_html__( 'Package', 'amsteam-car-moto-stock' ),
					'listing'          => esc_html__( 'Listing', 'amsteam-car-moto-stock' ),
					'upgrade_featured' => esc_html__( 'Featured', 'amsteam-car-moto-stock' ),
				);
				echo isset( $labels[ $type ] ) ? esc_html( $labels[ $type ] ) : ( '' !== $type ? esc_html( $type ) : '&ndash;' );
			} elseif ( 'invoice_price' === $column_name ) {
				$price         = (float) get_post_meta( $post_id, $prefix . 'invoice_price', true );
				$currency_sign = (string) amsteam_get_option( 'currency_sign', '$' );
				$currency_pos  = (string) amsteam_get_option( 'currency_position', 'before' );
				$thousand_sep  = (string) amsteam_get_option( 'thousand_separator', ',' );
				$decimal_sep   = (string) amsteam_get_option( 'decimal_separator', '.' );
				$decimals      = absint( amsteam_get_option( 'number_of_decimals', 0 ) );

				$formatted = number_format( $price, $decimals, $decimal_sep, $thousand_sep );
				echo 'after' === $currency_pos
					? esc_html( $formatted . ' ' . $currency_sign )
					: esc_html( $currency_sign . $formatted );
			} elseif ( 'invoice_method' === $column_name ) {
				$method = (string) get_post_meta( $post_id, $prefix . 'invoice_payment_method', true );
				$labels = array(
					'paypal'        => esc_html__( 'PayPal', 'amsteam-car-moto-stock' ),
					'stripe'        => esc_html__( 'Stripe', 'amsteam-car-moto-stock' ),
					'wire_transfer' => esc_html__( 'Bank', 'amsteam-car-moto-stock' ),
					'woocommerce'   => esc_html__( 'WooCommerce', 'amsteam-car-moto-stock' ),
					'free'          => esc_html__( 'Free', 'amsteam-car-moto-stock' ),
				);
				echo isset( $labels[ $method ] ) ? esc_html( $labels[ $method ] ) : ( '' !== $method ? esc_html( $method ) : '&ndash;' );
			} elseif ( 'invoice_status' === $column_name ) {
				$status = (int) get_post_meta( $post_id, $prefix . 'invoice_payment_status', true );
				if ( 1 === $status ) {
					printf(
						'<span class="dashicons dashicons-yes-alt amsteam-status-icon is-green" title="%1$s" aria-label="%1$s"></span>',
						esc_attr__( 'Paid', 'amsteam-car-moto-stock' )
					);
				} else {
					printf(
						'<span class="dashicons dashicons-dismiss amsteam-status-icon is-red" title="%1$s" aria-label="%1$s"></span>',
						esc_attr__( 'Not Paid', 'amsteam-car-moto-stock' )
					);
				}
			}
		}

		/**
		 * Add quick "Mark as Paid" row action for unpaid invoices.
		 *
		 * @since 1.0.0
		 * @param array   $actions Row actions array.
		 * @param WP_Post $post    Current post object.
		 * @return array
		 */
		public function add_invoice_row_actions( $actions, $post ) {
			if ( ! ( $post instanceof WP_Post ) || 'amsteam_invoice' !== $post->post_type ) {
				return $actions;
			}

			$prefix = AMSTEAM_METABOX_PREFIX;
			$status = (int) get_post_meta( $post->ID, $prefix . 'invoice_payment_status', true );
			if ( 1 === $status ) {
				return $actions;
			}

			$post_type_obj = get_post_type_object( 'amsteam_invoice' );
			if ( ( ! $post_type_obj || ! current_user_can( $post_type_obj->cap->edit_post, $post->ID ) ) && ! current_user_can( 'manage_options' ) ) {
				return $actions;
			}

			$paid_url = wp_nonce_url(
				add_query_arg(
					array(
						'post_type'         => 'amsteam_invoice',
						'amsteam_mark_paid' => $post->ID,
					),
					admin_url( 'edit.php' )
				),
				'amsteam_mark_paid_' . $post->ID
			);

			$actions['amsteam_mark_paid'] = sprintf(
				'<a href="%s">%s</a>',
				esc_url( $paid_url ),
				esc_html__( 'Mark as Paid', 'amsteam-car-moto-stock' )
			);

			return $actions;
		}

		/**
		 * Handle quick "Mark as Paid" action for invoices.
		 *
		 * @since 1.0.0
		 */
		public function handle_mark_invoice_paid() {
			if ( empty( $_GET['amsteam_mark_paid'] ) || empty( $_GET['_wpnonce'] ) ) {
				return;
			}

			$post_id = absint( wp_unslash( $_GET['amsteam_mark_paid'] ) );
			if ( ! $post_id ) {
				return;
			}

			if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'amsteam_mark_paid_' . $post_id ) ) {
				return;
			}

			$post_type_obj = get_post_type_object( 'amsteam_invoice' );
			if ( ( ! $post_type_obj || ! current_user_can( $post_type_obj->cap->edit_post, $post_id ) ) && ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$post = get_post( $post_id );
			if ( ! ( $post instanceof WP_Post ) || 'amsteam_invoice' !== $post->post_type ) {
				return;
			}

			if ( class_exists( 'Amsteam_Admin_Metaboxes' ) ) {
				Amsteam_Admin_Metaboxes::fulfill_paid_invoice( $post_id );
			}

			wp_safe_redirect( admin_url( 'edit.php?post_type=amsteam_invoice' ) );
			exit;
		}

		/**
		 * Add columns for amsteam_transaction post type.
		 *
		 * @since 1.0.0
		 * @param array $columns Columns array.
		 * @return array
		 */
		public function add_columns_trans_action( $columns ) {
			$columns['title']        = esc_html__( 'Transaction', 'amsteam-car-moto-stock' );
			$columns['trans_user']   = esc_html__( 'User', 'amsteam-car-moto-stock' );
			$columns['trans_type']   = esc_html__( 'Type', 'amsteam-car-moto-stock' );
			$columns['trans_price']  = esc_html__( 'Price', 'amsteam-car-moto-stock' );
			$columns['trans_method'] = esc_html__( 'Method', 'amsteam-car-moto-stock' );
			$columns['trans_status'] = esc_html__( 'Status', 'amsteam-car-moto-stock' );

			return $this->reorder_columns(
				$columns,
				array(
					'cb',
					'title',
					'trans_user',
					'trans_type',
					'trans_price',
					'trans_method',
					'trans_status',
					'date',
				)
			);
		}

		/**
		 * Render custom column content for amsteam_transaction post type.
		 *
		 * @since 1.0.0
		 * @param string $column_name Column slug.
		 * @param int    $post_id     Post ID.
		 */
		public function add_columns_trans_action_content( $column_name, $post_id ) {
			$prefix  = AMSTEAM_METABOX_PREFIX;
			$post_id = absint( $post_id );

			if ( 'trans_user' === $column_name ) {
				$user_id = absint( get_post_meta( $post_id, $prefix . 'trans_action_user_id', true ) );
				$user    = $user_id > 0 ? get_userdata( $user_id ) : false;
				if ( $user instanceof WP_User ) {
					$edit_link = get_edit_user_link( $user_id );
					if ( '' !== $edit_link ) {
						printf(
							'<a href="%1$s">%2$s</a>',
							esc_url( $edit_link ),
							esc_html( $user->display_name )
						);
					} else {
						echo esc_html( $user->display_name );
					}
				} else {
					echo '&ndash;';
				}
			} elseif ( 'trans_type' === $column_name ) {
				$type   = (string) get_post_meta( $post_id, $prefix . 'trans_action_payment_type', true );
				$labels = array(
					'package'          => esc_html__( 'Package', 'amsteam-car-moto-stock' ),
					'listing'          => esc_html__( 'Listing', 'amsteam-car-moto-stock' ),
					'upgrade_featured' => esc_html__( 'Featured', 'amsteam-car-moto-stock' ),
				);
				echo isset( $labels[ $type ] ) ? esc_html( $labels[ $type ] ) : ( '' !== $type ? esc_html( $type ) : '&ndash;' );
			} elseif ( 'trans_price' === $column_name ) {
				$price         = (float) get_post_meta( $post_id, $prefix . 'trans_action_price', true );
				$currency_sign = (string) amsteam_get_option( 'currency_sign', '$' );
				$currency_pos  = (string) amsteam_get_option( 'currency_position', 'before' );
				$thousand_sep  = (string) amsteam_get_option( 'thousand_separator', ',' );
				$decimal_sep   = (string) amsteam_get_option( 'decimal_separator', '.' );
				$decimals      = absint( amsteam_get_option( 'number_of_decimals', 0 ) );

				$formatted = number_format( $price, $decimals, $decimal_sep, $thousand_sep );
				echo 'after' === $currency_pos
					? esc_html( $formatted . ' ' . $currency_sign )
					: esc_html( $currency_sign . $formatted );
			} elseif ( 'trans_method' === $column_name ) {
				$method = (string) get_post_meta( $post_id, $prefix . 'trans_action_payment_method', true );
				$labels = array(
					'paypal'        => esc_html__( 'PayPal', 'amsteam-car-moto-stock' ),
					'stripe'        => esc_html__( 'Stripe', 'amsteam-car-moto-stock' ),
					'wire_transfer' => esc_html__( 'Bank', 'amsteam-car-moto-stock' ),
					'woocommerce'   => esc_html__( 'WooCommerce', 'amsteam-car-moto-stock' ),
					'manual_admin'  => esc_html__( 'Admin', 'amsteam-car-moto-stock' ),
					'free'          => esc_html__( 'Free', 'amsteam-car-moto-stock' ),
				);
				echo isset( $labels[ $method ] ) ? esc_html( $labels[ $method ] ) : ( '' !== $method ? esc_html( $method ) : '&ndash;' );
			} elseif ( 'trans_status' === $column_name ) {
				$status = (string) get_post_meta( $post_id, $prefix . 'trans_action_status', true );
				if ( 'completed' === $status ) {
					printf(
						'<span class="dashicons dashicons-yes-alt amsteam-status-icon is-green" title="%1$s" aria-label="%1$s"></span>',
						esc_attr__( 'Completed', 'amsteam-car-moto-stock' )
					);
				} elseif ( 'pending' === $status ) {
					printf(
						'<span class="dashicons dashicons-clock amsteam-status-icon is-amber" title="%1$s" aria-label="%1$s"></span>',
						esc_attr__( 'Pending', 'amsteam-car-moto-stock' )
					);
				} else {
					printf(
						'<span class="dashicons dashicons-dismiss amsteam-status-icon is-red" title="%1$s" aria-label="%1$s"></span>',
						esc_attr__( 'Failed', 'amsteam-car-moto-stock' )
					);
				}
			}
		}
	}
}
