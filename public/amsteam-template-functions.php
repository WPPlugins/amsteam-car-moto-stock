<?php
/**
 * Template helper functions for AMSteam Car & Moto Stock front-end rendering.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/public
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amsteam_format_price' ) ) {
	/**
	 * Format a numeric amount according to Options currency settings.
	 *
	 * @since  1.0.0
	 * @param  float  $amount     Numeric price amount.
	 * @param  string $unit_label Optional. Short unit label (e.g. K, M, B).
	 * @return string
	 */
	function amsteam_format_price( $amount, $unit_label = '' ) {
		$sign         = (string) amsteam_get_option( 'currency_sign', '$' );
		$position     = (string) amsteam_get_option( 'currency_position', 'before' );
		$thousand_sep = (string) amsteam_get_option( 'thousand_separator', ',' );
		$decimal_sep  = (string) amsteam_get_option( 'decimal_separator', '.' );
		$decimals     = absint( amsteam_get_option( 'number_of_decimals', 0 ) );

		$formatted = number_format( (float) $amount, $decimals, $decimal_sep, $thousand_sep );
		if ( '' !== $unit_label ) {
			$formatted .= $unit_label;
		}

		switch ( $position ) {
			case 'after':
				$output = $formatted . ' ' . $sign;
				break;

			case 'before_space':
				$output = $sign . ' ' . $formatted;
				break;

			case 'after_nospace':
				$output = $formatted . $sign;
				break;

			default:
				$output = $sign . $formatted;
				break;
		}

		return (string) apply_filters( 'amsteam_format_price', $output, $amount, $unit_label );
	}
}

if ( ! function_exists( 'amsteam_get_car_price_html' ) ) {
	/**
	 * Build formatted HTML price output for a vehicle listing.
	 *
	 * @since  1.0.0
	 * @param  int $car_id Optional. Vehicle post ID. Defaults to current post.
	 * @return string
	 */
	function amsteam_get_car_price_html( $car_id = 0 ) {
		$car_id = $car_id ? absint( $car_id ) : get_the_ID();
		if ( ! $car_id ) {
			return '';
		}

		$prefix        = AMSTEAM_METABOX_PREFIX;
		$price_on_call = (int) get_post_meta( $car_id, $prefix . 'car_price_on_call', true );
		$raw_price     = (string) get_post_meta( $car_id, $prefix . 'car_price', true );
		$empty_text    = (string) amsteam_get_option( 'empty_price_text', esc_html__( 'Price on Call', 'amsteam-car-moto-stock' ) );

		if ( 1 === $price_on_call || '' === $raw_price || ! is_numeric( $raw_price ) ) {
			$html = '<span class="amsteam-price amsteam-price-on-call">' . esc_html( $empty_text ) . '</span>';
			return (string) apply_filters( 'amsteam_get_car_price_html', $html, $car_id );
		}

		$unit        = absint( get_post_meta( $car_id, $prefix . 'car_price_unit', true ) );
		$unit        = $unit > 0 ? $unit : 1;
		$short_units = 1 === absint( amsteam_get_option( 'enable_short_price_unit', 0 ) );
		$unit_label  = '';
		$display_val = (float) $raw_price * $unit;

		if ( $short_units && $unit > 1 ) {
			$display_val = (float) $raw_price;
			if ( 1000 === $unit ) {
				$unit_label = (string) amsteam_get_option( 'thousand_text', 'K' );
			} elseif ( 1000000 === $unit ) {
				$unit_label = (string) amsteam_get_option( 'million_text', 'M' );
			} elseif ( 1000000000 === $unit ) {
				$unit_label = (string) amsteam_get_option( 'billion_text', 'B' );
			}
		}

		$price_prefix  = trim( (string) get_post_meta( $car_id, $prefix . 'car_price_prefix', true ) );
		$price_postfix = trim( (string) get_post_meta( $car_id, $prefix . 'car_price_postfix', true ) );
		$formatted     = amsteam_format_price( $display_val, $unit_label );

		$html = '<span class="amsteam-price">';
		if ( '' !== $price_prefix ) {
			$html .= '<span class="amsteam-price-prefix">' . esc_html( $price_prefix ) . '</span> ';
		}
		$html .= '<span class="amsteam-price-amount">' . esc_html( $formatted ) . '</span>';
		if ( '' !== $price_postfix ) {
			$html .= ' <span class="amsteam-price-postfix">' . esc_html( $price_postfix ) . '</span>';
		}
		$html .= '</span>';

		return (string) apply_filters( 'amsteam_get_car_price_html', $html, $car_id );
	}
}

if ( ! function_exists( 'amsteam_get_car_mileage_html' ) ) {
	/**
	 * Get formatted mileage / operating hours string with configured unit.
	 *
	 * @since  1.0.0
	 * @param  int $car_id Optional. Vehicle post ID.
	 * @return string
	 */
	function amsteam_get_car_mileage_html( $car_id = 0 ) {
		$car_id = $car_id ? absint( $car_id ) : get_the_ID();
		if ( ! $car_id ) {
			return '';
		}

		$mileage = (string) get_post_meta( $car_id, AMSTEAM_METABOX_PREFIX . 'car_mileage', true );
		if ( '' === $mileage || ! is_numeric( $mileage ) ) {
			return '';
		}

		$thousand_sep = (string) amsteam_get_option( 'thousand_separator', ',' );
		$unit_key     = (string) amsteam_get_option( 'mileage_unit', 'km' );
		$unit_labels  = array(
			'km' => esc_html__( 'km', 'amsteam-car-moto-stock' ),
			'mi' => esc_html__( 'mi', 'amsteam-car-moto-stock' ),
			'h'  => esc_html__( 'h', 'amsteam-car-moto-stock' ),
		);
		$unit_text    = isset( $unit_labels[ $unit_key ] ) ? $unit_labels[ $unit_key ] : $unit_key;
		$formatted    = number_format( (float) $mileage, 0, '.', $thousand_sep ) . ' ' . $unit_text;

		return (string) apply_filters( 'amsteam_get_car_mileage_html', $formatted, $car_id );
	}
}

if ( ! function_exists( 'amsteam_get_default_vehicle_image_url' ) ) {
	/**
	 * Get placeholder vehicle image URL configured in Options.
	 *
	 * @since  1.0.0
	 * @return string
	 */
	function amsteam_get_default_vehicle_image_url() {
		$image_id = absint( amsteam_get_option( 'default_vehicle_image', 0 ) );
		if ( $image_id > 0 ) {
			$url = wp_get_attachment_image_url( $image_id, 'large' );
			if ( $url ) {
				return (string) apply_filters( 'amsteam_default_vehicle_image_url', $url );
			}
		}

		$fallback = AMSTEAM_PLUGIN_URL . 'public/assets/images/no-image.png';
		return (string) apply_filters( 'amsteam_default_vehicle_image_url', $fallback );
	}
}

if ( ! function_exists( 'amsteam_get_car_gallery_ids' ) ) {
	/**
	 * Get ordered attachment IDs for a vehicle gallery (including featured image).
	 *
	 * @since  1.0.0
	 * @param  int $car_id Optional. Vehicle post ID.
	 * @return int[]
	 */
	function amsteam_get_car_gallery_ids( $car_id = 0 ) {
		$car_id = $car_id ? absint( $car_id ) : get_the_ID();
		if ( ! $car_id ) {
			return array();
		}

		$ids      = array();
		$thumb_id = (int) get_post_thumbnail_id( $car_id );
		if ( $thumb_id > 0 ) {
			$ids[] = $thumb_id;
		}

		$raw_gallery = (string) get_post_meta( $car_id, AMSTEAM_METABOX_PREFIX . 'car_images', true );
		if ( '' !== $raw_gallery ) {
			$gallery_ids = array_filter( array_map( 'absint', explode( '|', $raw_gallery ) ) );
			foreach ( $gallery_ids as $img_id ) {
				if ( ! in_array( $img_id, $ids, true ) ) {
					$ids[] = $img_id;
				}
			}
		}

		return (array) apply_filters( 'amsteam_get_car_gallery_ids', $ids, $car_id );
	}
}

if ( ! function_exists( 'amsteam_is_field_hidden' ) ) {
	/**
	 * Check whether a vehicle specification field is hidden on the front-end via Options.
	 *
	 * @since  1.0.0
	 * @param  string $field_key Field slug (e.g. 'mileage', 'vin', 'country').
	 * @return bool
	 */
	function amsteam_is_field_hidden( $field_key ) {
		$key = sanitize_key( $field_key );
		return 1 === absint( amsteam_get_option( 'hide_field_' . $key, 0 ) );
	}
}

if ( ! function_exists( 'amsteam_get_car_custom_fields_data' ) ) {
	/**
	 * Get filled custom specification fields (configured in Options -> Custom Fields) for a vehicle.
	 *
	 * @since  1.0.0
	 * @param  int $car_id Optional. Vehicle post ID.
	 * @return array<int, array{id: string, label: string, value: string}>
	 */
	function amsteam_get_car_custom_fields_data( $car_id = 0 ) {
		$car_id = $car_id ? absint( $car_id ) : get_the_ID();
		if ( ! $car_id ) {
			return array();
		}

		$definitions = amsteam_get_option( 'additional_fields', array() );
		if ( ! is_array( $definitions ) || empty( $definitions ) ) {
			return array();
		}

		$prefix = AMSTEAM_METABOX_PREFIX;
		$items  = array();

		foreach ( $definitions as $field ) {
			if ( empty( $field['id'] ) || empty( $field['label'] ) ) {
				continue;
			}

			$field_id = sanitize_key( (string) $field['id'] );
			$raw_val  = get_post_meta( $car_id, $prefix . $field_id, true );

			if ( is_array( $raw_val ) ) {
				$clean_arr = array_filter( array_map( 'sanitize_text_field', $raw_val ) );
				$display   = implode( ', ', $clean_arr );
			} else {
				$display = trim( (string) $raw_val );
			}

			if ( '' !== $display ) {
				$items[] = array(
					'id'    => $field_id,
					'label' => (string) $field['label'],
					'value' => $display,
				);
			}
		}

		return (array) apply_filters( 'amsteam_get_car_custom_fields_data', $items, $car_id );
	}
}

if ( ! function_exists( 'amsteam_get_car_seller_info' ) ) {
	/**
	 * Resolve normalized seller/contact card data for a vehicle based on display mode.
	 *
	 * @since  1.0.0
	 * @param  int $car_id Optional. Vehicle post ID.
	 * @return array<string, mixed>
	 */
	function amsteam_get_car_seller_info( $car_id = 0 ) {
		$car_id = $car_id ? absint( $car_id ) : get_the_ID();
		if ( ! $car_id ) {
			return array();
		}

		$prefix = AMSTEAM_METABOX_PREFIX;
		$mode   = (string) get_post_meta( $car_id, $prefix . 'car_agent_display_option', true );
		if ( '' === $mode ) {
			$mode = (string) amsteam_get_option( 'default_contact_display_mode', 'manager_info' );
		}

		if ( 'no_info' === $mode ) {
			return array( 'mode' => 'no_info' );
		}

		$default_avatar_id = absint( amsteam_get_option( 'default_user_avatar', 0 ) );
		$default_avatar    = $default_avatar_id > 0
			? (string) wp_get_attachment_image_url( $default_avatar_id, 'thumbnail' )
			: AMSTEAM_PLUGIN_URL . 'public/assets/images/no-image.png';

		$info = array(
			'mode'        => $mode,
			'name'        => '',
			'position'    => '',
			'dealer_name' => '',
			'dealer_url'  => '',
			'avatar'      => $default_avatar,
			'url'         => '',
			'phone'       => '',
			'email'       => '',
			'whatsapp'    => '',
			'telegram'    => '',
		);

		if ( 'manager_info' === $mode ) {
			$manager_id = absint( get_post_meta( $car_id, $prefix . 'car_manager_id', true ) );
			if ( $manager_id > 0 && 'publish' === get_post_status( $manager_id ) ) {
				$info['name']     = get_the_title( $manager_id );
				$info['position'] = (string) get_post_meta( $manager_id, $prefix . 'manager_position', true );
				$info['url']      = (string) get_permalink( $manager_id );
				$dealers          = get_the_terms( $manager_id, 'amsteam_dealer' );
				if ( ! is_wp_error( $dealers ) && ! empty( $dealers ) ) {
					$dealer_term = reset( $dealers );
					$dealer_link = get_term_link( $dealer_term );
					if ( ! is_wp_error( $dealer_link ) ) {
						$info['dealer_name'] = $dealer_term->name;
						$info['dealer_url']  = (string) $dealer_link;
					}
				}
				$info['email']    = (string) get_post_meta( $manager_id, $prefix . 'manager_email', true );
				$info['whatsapp'] = (string) get_post_meta( $manager_id, $prefix . 'manager_whatsapp', true );
				$info['telegram'] = (string) get_post_meta( $manager_id, $prefix . 'manager_telegram', true );

				$mobile        = (string) get_post_meta( $manager_id, $prefix . 'manager_mobile_number', true );
				$office        = (string) get_post_meta( $manager_id, $prefix . 'manager_office_number', true );
				$info['phone'] = '' !== $mobile ? $mobile : $office;

				$thumb = get_the_post_thumbnail_url( $manager_id, 'thumbnail' );
				if ( $thumb ) {
					$info['avatar'] = $thumb;
				}
			}
		} elseif ( 'author_info' === $mode ) {
			$author_id = (int) get_post_field( 'post_author', $car_id );
			$user      = $author_id > 0 ? get_userdata( $author_id ) : false;
			if ( $user instanceof WP_User ) {
				$info['name']     = $user->display_name;
				$info['position'] = (string) get_user_meta( $author_id, $prefix . 'manager_position', true );
				$info['url']      = get_author_posts_url( $author_id );
				$info['email']    = $user->user_email;
				$info['whatsapp'] = (string) get_user_meta( $author_id, $prefix . 'manager_whatsapp', true );
				$info['telegram'] = (string) get_user_meta( $author_id, $prefix . 'manager_telegram', true );

				$mobile        = (string) get_user_meta( $author_id, $prefix . 'manager_mobile_number', true );
				$office        = (string) get_user_meta( $author_id, $prefix . 'manager_office_number', true );
				$info['phone'] = '' !== $mobile ? $mobile : $office;

				$custom_pic = (string) get_user_meta( $author_id, $prefix . 'author_custom_picture', true );
				if ( '' !== $custom_pic ) {
					$info['avatar'] = $custom_pic;
				}
			}
		} elseif ( 'other_info' === $mode ) {
			$info['name']     = (string) get_post_meta( $car_id, $prefix . 'car_other_contact_name', true );
			$info['phone']    = (string) get_post_meta( $car_id, $prefix . 'car_other_contact_phone', true );
			$info['email']    = (string) get_post_meta( $car_id, $prefix . 'car_other_contact_mail', true );
			$info['whatsapp'] = (string) get_post_meta( $car_id, $prefix . 'car_other_contact_whatsapp', true );
			$info['telegram'] = (string) get_post_meta( $car_id, $prefix . 'car_other_contact_telegram', true );
		}

		return (array) apply_filters( 'amsteam_get_car_seller_info', $info, $car_id );
	}
}

if ( ! function_exists( 'amsteam_get_manager_car_ids' ) ) {
	/**
	 * Get all published vehicle IDs assigned to a manager or submitted by their linked user.
	 *
	 * @since  1.0.0
	 * @param  int $manager_id Manager post ID.
	 * @return int[]
	 */
	function amsteam_get_manager_car_ids( $manager_id ) {
		$manager_id = absint( $manager_id );
		if ( ! $manager_id ) {
			return array();
		}

		$prefix         = AMSTEAM_METABOX_PREFIX;
		$linked_user_id = absint( get_post_meta( $manager_id, $prefix . 'manager_user_id', true ) );

		$query_limit = absint( apply_filters( 'amsteam_query_limit', 1000 ) );
		$all_car_ids = get_posts(
			array(
				'post_type'              => 'amsteam_car',
				'post_status'            => 'publish',
				'posts_per_page'         => $query_limit > 0 ? $query_limit : 1000,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => true,
				'update_post_term_cache' => false,
			)
		);

		$car_ids = array();
		if ( is_array( $all_car_ids ) ) {
			foreach ( $all_car_ids as $raw_car_id ) {
				$car_id          = absint( $raw_car_id );
				$assigned_mgr_id = absint( get_post_meta( $car_id, $prefix . 'car_manager_id', true ) );

				if ( $assigned_mgr_id === $manager_id ) {
					$car_ids[] = $car_id;
					continue;
				}

				if ( $linked_user_id > 0 && (int) get_post_field( 'post_author', $car_id ) === $linked_user_id ) {
					$display_mode = (string) get_post_meta( $car_id, $prefix . 'car_agent_display_option', true );
					if ( 'author_info' === $display_mode ) {
						$car_ids[] = $car_id;
					}
				}
			}
		}

		return (array) apply_filters( 'amsteam_get_manager_car_ids', $car_ids, $manager_id );
	}
}

if ( ! function_exists( 'amsteam_get_manager_cars_query_args' ) ) {
	/**
	 * Build WP_Query arguments for published vehicles belonging to a manager.
	 *
	 * @since  1.0.0
	 * @param  int $manager_id Manager post ID.
	 * @param  int $per_page   Number of posts per page (-1 for all).
	 * @param  int $paged      Current page number.
	 * @return array<string, mixed>
	 */
	function amsteam_get_manager_cars_query_args( $manager_id, $per_page = 12, $paged = 1 ) {
		$car_ids = amsteam_get_manager_car_ids( $manager_id );
		if ( empty( $car_ids ) ) {
			return array();
		}

		$args = array(
			'post_type'           => 'amsteam_car',
			'post_status'         => 'publish',
			'post__in'            => $car_ids,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'posts_per_page'      => (int) $per_page,
			'paged'               => max( 1, absint( $paged ) ),
			'ignore_sticky_posts' => true,
		);

		return (array) apply_filters( 'amsteam_get_manager_cars_query_args', $args, $manager_id, $per_page, $paged );
	}
}

if ( ! function_exists( 'amsteam_get_dealer_cars_query_args' ) ) {
	/**
	 * Build WP_Query arguments for published vehicles across all managers of a dealership.
	 *
	 * @since  1.0.0
	 * @param  int $term_id  Dealer taxonomy term ID.
	 * @param  int $per_page Number of posts per page (-1 for all).
	 * @param  int $paged    Current page number.
	 * @return array<string, mixed>
	 */
	function amsteam_get_dealer_cars_query_args( $term_id, $per_page = 12, $paged = 1 ) {
		$dealer = amsteam_get_dealer_info( $term_id );
		if ( empty( $dealer['manager_ids'] ) || ! is_array( $dealer['manager_ids'] ) ) {
			return array();
		}

		$all_car_ids = array();
		foreach ( $dealer['manager_ids'] as $manager_id ) {
			$all_car_ids = array_merge( $all_car_ids, amsteam_get_manager_car_ids( $manager_id ) );
		}

		$all_car_ids = array_values( array_unique( array_filter( array_map( 'absint', $all_car_ids ) ) ) );
		if ( empty( $all_car_ids ) ) {
			return array();
		}

		$args = array(
			'post_type'           => 'amsteam_car',
			'post_status'         => 'publish',
			'post__in'            => $all_car_ids,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'posts_per_page'      => (int) $per_page,
			'paged'               => max( 1, absint( $paged ) ),
			'ignore_sticky_posts' => true,
		);

		return (array) apply_filters( 'amsteam_get_dealer_cars_query_args', $args, $term_id, $per_page, $paged );
	}
}

if ( ! function_exists( 'amsteam_get_manager_info' ) ) {
	/**
	 * Retrieve normalized manager profile data respecting visibility options.
	 *
	 * @since  1.0.0
	 * @param  int $manager_id Optional. Manager post ID. Defaults to current post.
	 * @return array<string, mixed>
	 */
	function amsteam_get_manager_info( $manager_id = 0 ) {
		$manager_id = $manager_id ? absint( $manager_id ) : get_the_ID();
		if ( ! $manager_id || 'amsteam_manager' !== get_post_type( $manager_id ) ) {
			return array();
		}

		$prefix            = AMSTEAM_METABOX_PREFIX;
		$default_avatar_id = absint( amsteam_get_option( 'default_user_avatar', 0 ) );
		$avatar_url        = get_the_post_thumbnail_url( $manager_id, 'medium' );

		if ( ! $avatar_url ) {
			$avatar_url = $default_avatar_id > 0
				? (string) wp_get_attachment_image_url( $default_avatar_id, 'medium' )
				: AMSTEAM_PLUGIN_URL . 'public/assets/images/no-image.png';
		}

		$dealer_name = '';
		$dealer_url  = '';
		$dealers     = get_the_terms( $manager_id, 'amsteam_dealer' );
		if ( ! is_wp_error( $dealers ) && ! empty( $dealers ) ) {
			$dealer_term = reset( $dealers );
			$dealer_link = get_term_link( $dealer_term );
			if ( ! is_wp_error( $dealer_link ) ) {
				$dealer_name = $dealer_term->name;
				$dealer_url  = (string) $dealer_link;
			}
		}

		$socials    = array();
		$social_map = array(
			'facebook'  => 'manager_facebook_url',
			'twitter'   => 'manager_twitter_url',
			'instagram' => 'manager_instagram_url',
			'linkedin'  => 'manager_linkedin_url',
			'youtube'   => 'manager_youtube_url',
			'tiktok'    => 'manager_tiktok_url',
		);

		if ( ! amsteam_is_field_hidden( 'user_field_socials' ) ) {
			foreach ( $social_map as $net_key => $meta_suffix ) {
				$net_url = trim( (string) get_post_meta( $manager_id, $prefix . $meta_suffix, true ) );
				if ( '' !== $net_url ) {
					$socials[ $net_key ] = $net_url;
				}
			}
		}

		$car_ids = amsteam_get_manager_car_ids( $manager_id );

		$info = array(
			'id'             => $manager_id,
			'name'           => get_the_title( $manager_id ),
			'url'            => (string) get_permalink( $manager_id ),
			'avatar'         => $avatar_url,
			'position'       => amsteam_is_field_hidden( 'user_field_position' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_position', true ),
			'company'        => amsteam_is_field_hidden( 'user_field_company' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_company', true ),
			'licenses'       => amsteam_is_field_hidden( 'user_field_licenses' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_licenses', true ),
			'office_address' => amsteam_is_field_hidden( 'user_field_office_address' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_office_address', true ),
			'email'          => (string) get_post_meta( $manager_id, $prefix . 'manager_email', true ),
			'mobile'         => amsteam_is_field_hidden( 'user_field_mobile' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_mobile_number', true ),
			'office_phone'   => amsteam_is_field_hidden( 'user_field_office_phone' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_office_number', true ),
			'website'        => amsteam_is_field_hidden( 'user_field_website' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_website_url', true ),
			'whatsapp'       => amsteam_is_field_hidden( 'user_field_whatsapp' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_whatsapp', true ),
			'telegram'       => amsteam_is_field_hidden( 'user_field_telegram' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_telegram', true ),
			'skype'          => amsteam_is_field_hidden( 'user_field_skype' ) ? '' : (string) get_post_meta( $manager_id, $prefix . 'manager_skype', true ),
			'socials'        => $socials,
			'dealer_name'    => $dealer_name,
			'dealer_url'     => $dealer_url,
			'cars_count'     => count( $car_ids ),
		);

		return (array) apply_filters( 'amsteam_get_manager_info', $info, $manager_id );
	}
}

if ( ! function_exists( 'amsteam_get_dealer_info' ) ) {
	/**
	 * Retrieve normalized dealership (dealer taxonomy term) profile data.
	 *
	 * @since  1.0.0
	 * @param  int $term_id Dealer term ID.
	 * @return array<string, mixed>
	 */
	function amsteam_get_dealer_info( $term_id ) {
		$term_id = absint( $term_id );
		$term    = $term_id > 0 ? get_term( $term_id, 'amsteam_dealer' ) : null;

		if ( ! ( $term instanceof WP_Term ) ) {
			return array();
		}

		$logo_meta = get_term_meta( $term_id, 'amsteam_dealer_logo', true );
		$logo_url  = '';
		if ( is_array( $logo_meta ) && ! empty( $logo_meta['id'] ) ) {
			$logo_url = (string) wp_get_attachment_image_url( absint( $logo_meta['id'] ), 'medium' );
		}
		if ( '' === $logo_url && is_array( $logo_meta ) && ! empty( $logo_meta['url'] ) ) {
			$logo_url = (string) $logo_meta['url'];
		}
		if ( '' === $logo_url ) {
			$logo_url = AMSTEAM_PLUGIN_URL . 'public/assets/images/no-image.png';
		}

		$socials    = array();
		$social_map = array(
			'facebook'  => 'amsteam_dealer_facebook',
			'twitter'   => 'amsteam_dealer_twitter',
			'instagram' => 'amsteam_dealer_instagram',
			'youtube'   => 'amsteam_dealer_youtube',
			'tiktok'    => 'amsteam_dealer_tiktok',
		);
		foreach ( $social_map as $net_key => $meta_key ) {
			$net_url = trim( (string) get_term_meta( $term_id, $meta_key, true ) );
			if ( '' !== $net_url ) {
				$socials[ $net_key ] = $net_url;
			}
		}

		$manager_ids = get_objects_in_term( $term_id, 'amsteam_dealer' );
		$manager_ids = ! is_wp_error( $manager_ids ) && is_array( $manager_ids )
			? array_values( array_filter( array_map( 'absint', $manager_ids ) ) )
			: array();

		$published_manager_ids = array();
		if ( ! empty( $manager_ids ) ) {
			$published_manager_ids = get_posts(
				array(
					'post_type'      => 'amsteam_manager',
					'post_status'    => 'publish',
					'post__in'       => $manager_ids,
					'posts_per_page' => count( $manager_ids ),
					'fields'         => 'ids',
					'no_found_rows'  => true,
				)
			);
		}

		$term_link = get_term_link( $term );

		$info = array(
			'id'           => $term_id,
			'name'         => $term->name,
			'slug'         => $term->slug,
			'url'          => ! is_wp_error( $term_link ) ? (string) $term_link : '',
			'description'  => (string) get_term_meta( $term_id, 'amsteam_dealer_des', true ),
			'logo'         => $logo_url,
			'address'      => (string) get_term_meta( $term_id, 'amsteam_dealer_address', true ),
			'map_location' => (string) get_term_meta( $term_id, 'amsteam_dealer_map_location', true ),
			'phone'        => (string) get_term_meta( $term_id, 'amsteam_dealer_phone', true ),
			'email'        => (string) get_term_meta( $term_id, 'amsteam_dealer_email', true ),
			'website'      => (string) get_term_meta( $term_id, 'amsteam_dealer_website', true ),
			'license'      => (string) get_term_meta( $term_id, 'amsteam_dealer_license', true ),
			'whatsapp'     => (string) get_term_meta( $term_id, 'amsteam_dealer_whatsapp', true ),
			'telegram'     => (string) get_term_meta( $term_id, 'amsteam_dealer_telegram', true ),
			'socials'      => $socials,
			'manager_ids'  => array_map( 'absint', $published_manager_ids ),
		);

		return (array) apply_filters( 'amsteam_get_dealer_info', $info, $term_id );
	}
}

if ( ! function_exists( 'amsteam_get_telegram_url' ) ) {
	/**
	 * Build a clean Telegram profile URL from a @username, username, or full t.me link.
	 *
	 * @since  1.0.0
	 * @param  string $raw_value Raw Telegram handle or URL.
	 * @return string
	 */
	function amsteam_get_telegram_url( $raw_value ) {
		$clean = trim( (string) $raw_value );
		if ( '' === $clean ) {
			return '';
		}

		$clean = preg_replace( '#^https?://(www\.)?(t\.me|telegram\.me)/?#i', '', $clean );
		$clean = ltrim( (string) $clean, '@/ ' );
		$clean = trim( $clean, '/' );

		if ( '' === $clean ) {
			return '';
		}

		return 'https://telegram.me/' . rawurlencode( $clean );
	}
}

if ( ! function_exists( 'amsteam_get_whatsapp_url' ) ) {
	/**
	 * Build a clean WhatsApp wa.me URL from a phone number or link.
	 *
	 * @since  1.0.0
	 * @param  string $raw_value Raw phone number or wa.me URL.
	 * @return string
	 */
	function amsteam_get_whatsapp_url( $raw_value ) {
		$digits = preg_replace( '/[^0-9]/', '', (string) $raw_value );
		if ( '' === $digits ) {
			return '';
		}

		return 'https://wa.me' . $digits;
	}
}

if ( ! function_exists( 'amsteam_get_header' ) ) {
	/**
	 * Load theme header with Full Site Editing (block theme) compatibility.
	 *
	 * @since  1.0.0
	 * @param  string $name Optional. Name of the specific header file to use.
	 * @return void
	 */
	function amsteam_get_header( $name = '' ) {
		if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && function_exists( 'block_template_part' ) ) {
			if ( function_exists( 'do_blocks' ) ) {
				do_blocks( '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->' );
				do_blocks( '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' );
			}
			?>
			<!DOCTYPE html>
			<html <?php language_attributes(); ?>>
			<head>
				<meta charset="<?php bloginfo( 'charset' ); ?>">
				<meta name="viewport" content="width=device-width, initial-scale=1">
				<?php wp_head(); ?>
			</head>
			<body <?php body_class(); ?>>
			<?php wp_body_open(); ?>
			<div class="wp-site-blocks">
				<header class="wp-block-template-part">
					<?php block_template_part( 'header' ); ?>
				</header>
			<?php
			return;
		}

		get_header( $name );
	}
}

if ( ! function_exists( 'amsteam_get_footer' ) ) {
	/**
	 * Load theme footer with Full Site Editing (block theme) compatibility.
	 *
	 * @since  1.0.0
	 * @param  string $name Optional. Name of the specific footer file to use.
	 * @return void
	 */
	function amsteam_get_footer( $name = '' ) {
		if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && function_exists( 'block_template_part' ) ) {
			?>
				<footer class="wp-block-template-part">
					<?php block_template_part( 'footer' ); ?>
				</footer>
			</div>
			<?php wp_footer(); ?>
			</body>
			</html>
			<?php
			return;
		}

		get_footer( $name );
	}
}
