<?php
/**
 * Core helper functions for AMSteam Car & Moto Stock.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amsteam' ) ) {
	/**
	 * Main instance of AMSteamCarMotoStock.
	 *
	 * @since  1.0.0
	 * @return AMSteamCarMotoStock
	 */
	function amsteam() {
		return AMSteamCarMotoStock::get_instance();
	}
}

if ( ! function_exists( 'amsteam_get_option' ) ) {
	/**
	 * Get plugin option value safely with fallback.
	 *
	 * @since  1.0.0
	 *
	 * @param string $key           Option key.
	 * @param mixed  $default_value Default value if option is not set.
	 * @return mixed
	 */
	function amsteam_get_option( $key, $default_value = '' ) {
		$options = get_option( AMSTEAM_OPTIONS_NAME, array() );

		if ( is_array( $options ) && array_key_exists( $key, $options ) ) {
			return $options[ $key ];
		}

		return $default_value;
	}
}

if ( ! function_exists( 'amsteam_locate_template' ) ) {
	/**
	 * Locate a template and return the path for inclusion.
	 *
	 * Search order:
	 * 1. yourtheme/amsteam-car-moto-stock/$template_name
	 * 2. yourtheme/$template_name
	 * 3. $default_path/$template_name (defaults to plugin templates/ directory)
	 *
	 * @since  1.0.0
	 *
	 * @param string $template_name Template file name relative to templates directory.
	 * @param string $template_path Optional. Template path in theme.
	 * @param string $default_path  Optional. Default path in plugin.
	 * @return string
	 */
	function amsteam_locate_template( $template_name, $template_path = '', $default_path = '' ) {
		if ( ! $template_path ) {
			$template_path = amsteam()->template_path();
		}

		if ( ! $default_path ) {
			$default_path = AMSTEAM_PLUGIN_DIR . 'templates/';
		}

		// Look within passed path within the theme - this is priority.
		$template = locate_template(
			array(
				trailingslashit( $template_path ) . $template_name,
				$template_name,
			)
		);

		// Get default template from plugin if not overridden in theme.
		if ( ! $template ) {
			$template = trailingslashit( $default_path ) . $template_name;
		}

		/**
		 * Filter located template file path.
		 *
		 * @since 1.0.0
		 *
		 * @param string $template      Located template path.
		 * @param string $template_name Template file name.
		 * @param string $template_path Template path in theme.
		 */
		return apply_filters( 'amsteam_locate_template', $template, $template_name, $template_path );
	}
}

if ( ! function_exists( 'amsteam_get_template' ) ) {
	/**
	 * Get other templates passing attributes and including the file.
	 *
	 * @since  1.0.0
	 *
	 * @param string $template_name Template file name relative to templates directory.
	 * @param array  $args          Optional. Arguments passed to template via $args variable.
	 * @param string $template_path Optional. Template path in theme.
	 * @param string $default_path  Optional. Default path in plugin.
	 * @return void
	 */
	function amsteam_get_template( $template_name, $args = array(), $template_path = '', $default_path = '' ) {
		$located = amsteam_locate_template( $template_name, $template_path, $default_path );

		if ( ! file_exists( $located ) ) {
			return;
		}

		/**
		 * Filter template arguments before inclusion.
		 *
		 * @since 1.0.0
		 *
		 * @param array  $args          Template arguments.
		 * @param string $template_name Template file name.
		 * @param string $located       Located template path.
		 */
		$args = apply_filters( 'amsteam_get_template_args', $args, $template_name, $located );

		do_action( 'amsteam_before_template_part', $template_name, $template_path, $located, $args );

		include $located;

		do_action( 'amsteam_after_template_part', $template_name, $template_path, $located, $args );
	}
}

if ( ! function_exists( 'amsteam_get_template_html' ) ) {
	/**
	 * Like amsteam_get_template, but returns the HTML instead of outputting.
	 *
	 * @since  1.0.0
	 *
	 * @param string $template_name Template file name relative to templates directory.
	 * @param array  $args          Optional. Arguments passed to template via $args variable.
	 * @param string $template_path Optional. Template path in theme.
	 * @param string $default_path  Optional. Default path in plugin.
	 * @return string
	 */
	function amsteam_get_template_html( $template_name, $args = array(), $template_path = '', $default_path = '' ) {
		ob_start();
		amsteam_get_template( $template_name, $args, $template_path, $default_path );
		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'amsteam_get_page_id' ) ) {
	/**
	 * Retrieve page ID configured in plugin settings with WPML support.
	 *
	 * @since  1.0.0
	 *
	 * @param string $page Page setting slug (e.g., 'my_cars', 'submit_car', 'dashboard').
	 * @return int Page ID or -1 if not set.
	 */
	function amsteam_get_page_id( $page ) {
		$page_id = absint( amsteam_get_option( 'amsteam_' . $page . '_page_id', 0 ) );

		/**
		 * Filter retrieved page ID (used by WPML integration to translate page ID).
		 *
		 * @since 1.0.0
		 *
		 * @param int    $page_id Original page ID.
		 * @param string $page    Page setting slug.
		 */
		$page_id = absint( apply_filters( 'amsteam_get_page_id', $page_id, $page ) );

		return $page_id > 0 ? $page_id : -1;
	}
}

if ( ! function_exists( 'amsteam_get_permalink' ) ) {
	/**
	 * Retrieve permalink for a configured plugin page.
	 *
	 * @since  1.0.0
	 *
	 * @param string $page Page setting slug.
	 * @return string
	 */
	function amsteam_get_permalink( $page ) {
		$page      = sanitize_key( (string) $page );
		$page_id   = amsteam_get_page_id( $page );
		$permalink = $page_id > 0 ? (string) get_permalink( $page_id ) : '';

		if ( '' === $permalink && 'dashboard' !== $page ) {
			$account_tabs = array(
				'submit_car',
				'my_cars',
				'my_profile',
				'my_favorites',
				'my_save_search',
				'packages',
				'payment',
				'payment_completed',
				'my_invoices',
			);

			if ( in_array( $page, $account_tabs, true ) ) {
				$dashboard_id = amsteam_get_page_id( 'dashboard' );
				if ( $dashboard_id > 0 ) {
					$dashboard_url = (string) get_permalink( $dashboard_id );
					if ( '' !== $dashboard_url ) {
						$permalink = add_query_arg( 'amsteam_tab', $page, $dashboard_url );
					}
				}
			}
		}

		/**
		 * Filter retrieved plugin page permalink.
		 *
		 * @since 1.0.0
		 *
		 * @param string $permalink Page URL.
		 * @param string $page      Page setting slug.
		 */
		return (string) apply_filters( 'amsteam_get_permalink', $permalink, $page );
	}
}

if ( ! function_exists( 'amsteam_get_page_title' ) ) {
	/**
	 * Retrieve title for a configured plugin page.
	 *
	 * @since  1.0.0
	 *
	 * @param string $page Page setting slug.
	 * @return string
	 */
	function amsteam_get_page_title( $page ) {
		$page_id = amsteam_get_page_id( $page );
		$title   = $page_id > 0 ? get_the_title( $page_id ) : '';

		/**
		 * Filter retrieved plugin page title.
		 *
		 * @since 1.0.0
		 *
		 * @param string $title Page title.
		 * @param string $page  Page setting slug.
		 */
		return (string) apply_filters( 'amsteam_get_page_title', $title, $page );
	}
}

if ( ! function_exists( 'amsteam_send_email' ) ) {
	/**
	 * Send formatted notification email.
	 *
	 * @since  1.0.0
	 *
	 * @param string       $email         Recipient email address.
	 * @param string       $email_type    Email template/option key (e.g., 'mail_expired_listing').
	 * @param array        $args          Optional. Placeholder key-value pairs for replacement.
	 * @param array|string $extra_headers Optional. Additional email headers (e.g., Reply-To, Bcc).
	 * @return bool
	 */
	function amsteam_send_email( $email, $email_type, $args = array(), $extra_headers = array() ) {
		$recipient = sanitize_email( $email );

		if ( ! is_email( $recipient ) ) {
			return false;
		}

		$is_enabled = amsteam_get_option( 'enable_' . $email_type, '1' );
		if ( '0' === (string) $is_enabled || 0 === $is_enabled ) {
			return false;
		}

		$subject = (string) amsteam_get_option( $email_type . '_subject', '' );
		$message = (string) amsteam_get_option( $email_type, '' );

		if ( '' === $subject && '' === $message ) {
			return false;
		}

		$site_name = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );

		$defaults = array(
			'website_url'  => home_url( '/' ),
			'website_name' => $site_name,
			'user_email'   => $recipient,
		);

		$args = wp_parse_args( $args, $defaults );

		foreach ( $args as $key => $val ) {
			if ( is_scalar( $val ) ) {
				$subject = str_replace( array( '{' . $key . '}', '%' . $key ), (string) $val, $subject );
				$message = str_replace( array( '{' . $key . '}', '%' . $key ), (string) $val, $message );
			}
		}

		$subject = (string) apply_filters( 'amsteam_email_subject', $subject, $email_type, $args );
		$message = (string) apply_filters( 'amsteam_email_message', wpautop( $message ), $email_type, $args );

		$headers = array(
			'Content-Type: text/html; charset=UTF-8',
		);

		$from_name  = trim( (string) amsteam_get_option( 'email_from_name', '' ) );
		$from_email = sanitize_email( (string) amsteam_get_option( 'email_from_address', '' ) );

		if ( '' === $from_name ) {
			$from_name = $site_name;
		}

		if ( ! is_email( $from_email ) ) {
			$from_email = sanitize_email( (string) get_option( 'admin_email' ) );
		}

		if ( is_email( $from_email ) ) {
			$headers[] = sprintf( 'From: %s <%s>', $from_name, $from_email );
		}

		if ( ! empty( $extra_headers ) ) {
			if ( is_array( $extra_headers ) ) {
				$headers = array_merge( $headers, $extra_headers );
			} elseif ( is_string( $extra_headers ) ) {
				$headers[] = $extra_headers;
			}
		}

		$headers = apply_filters( 'amsteam_email_headers', $headers, $email_type, $args );

		return wp_mail( $recipient, $subject, $message, $headers );
	}
}

if ( ! function_exists( 'amsteam_get_currencies' ) ) {
	/**
	 * Get built-in currencies list (ISO 4217).
	 *
	 * @since  1.0.0
	 * @return array
	 */
	function amsteam_get_currencies() {
		static $currencies = null;

		if ( null === $currencies ) {
			$file = AMSTEAM_PLUGIN_DIR . 'includes/data/currencies.php';

			if ( file_exists( $file ) ) {
				$currencies = include $file;
			}

			if ( ! is_array( $currencies ) ) {
				$currencies = array();
			}
		}

		return (array) apply_filters( 'amsteam_currencies', $currencies );
	}
}

if ( ! function_exists( 'amsteam_get_currency_symbol' ) ) {
	/**
	 * Get currency symbol by ISO 4217 code.
	 *
	 * @since  1.0.0
	 * @param  string $currency_code Optional. Currency code. Defaults to saved option.
	 * @return string
	 */
	function amsteam_get_currency_symbol( $currency_code = '' ) {
		if ( '' === $currency_code ) {
			$currency_code = (string) amsteam_get_option( 'currency_code', 'USD' );
		}

		$code       = strtoupper( trim( $currency_code ) );
		$currencies = amsteam_get_currencies();
		$symbol     = isset( $currencies[ $code ]['symbol'] ) ? $currencies[ $code ]['symbol'] : '$';

		return (string) apply_filters( 'amsteam_currency_symbol', $symbol, $code );
	}
}

if ( ! function_exists( 'amsteam_get_allowed_embed_html' ) ) {
	/**
	 * Get allowed HTML tags and attributes for vehicle video/360 embeds.
	 *
	 * @since  1.0.0
	 * @return array
	 */
	function amsteam_get_allowed_embed_html() {
		$allowed_html           = wp_kses_allowed_html( 'post' );
		$allowed_html['iframe'] = array(
			'src'             => true,
			'width'           => true,
			'height'          => true,
			'frameborder'     => true,
			'allow'           => true,
			'allowfullscreen' => true,
			'loading'         => true,
			'title'           => true,
			'class'           => true,
			'style'           => true,
			'referrerpolicy'  => true,
		);

		/**
		 * Filter allowed HTML tags and attributes for vehicle video/360 embeds.
		 *
		 * @since 1.0.0
		 * @param array $allowed_html Allowed HTML tags configuration.
		 */
		return (array) apply_filters( 'amsteam_allowed_embed_html', $allowed_html );
	}
}

if ( ! function_exists( 'amsteam_kses_embed' ) ) {
	/**
	 * Sanitize embed HTML allowing safe iframe attributes alongside post tags.
	 *
	 * @since  1.0.0
	 * @param  string $content Raw HTML or embed code.
	 * @return string
	 */
	function amsteam_kses_embed( $content ) {
		return wp_kses( (string) $content, amsteam_get_allowed_embed_html() );
	}
}

if ( ! function_exists( 'amsteam_get_allowed_shortcode_html' ) ) {
	/**
	 * Get allowed HTML tags and attributes for interactive shortcode and block templates.
	 *
	 * @since  1.0.0
	 * @return array<string, array<string, bool>>
	 */
	function amsteam_get_allowed_shortcode_html() {
		$allowed_html = wp_kses_allowed_html( 'post' );

		$global_attrs = array(
			'class'    => true,
			'id'       => true,
			'title'    => true,
			'role'     => true,
			'tabindex' => true,
			'hidden'   => true,
			'lang'     => true,
			'dir'      => true,
			'data-*'   => true,
			'aria-*'   => true,
		);

		$form_tags = array(
			'form'     => array(
				'action'         => true,
				'method'         => true,
				'enctype'        => true,
				'target'         => true,
				'name'           => true,
				'novalidate'     => true,
				'autocomplete'   => true,
				'accept-charset' => true,
			),
			'input'    => array(
				'type'         => true,
				'name'         => true,
				'value'        => true,
				'placeholder'  => true,
				'checked'      => true,
				'disabled'     => true,
				'readonly'     => true,
				'required'     => true,
				'multiple'     => true,
				'min'          => true,
				'max'          => true,
				'step'         => true,
				'pattern'      => true,
				'maxlength'    => true,
				'minlength'    => true,
				'size'         => true,
				'accept'       => true,
				'capture'      => true,
				'autocomplete' => true,
				'autofocus'    => true,
				'list'         => true,
				'form'         => true,
				'alt'          => true,
				'src'          => true,
				'width'        => true,
				'height'       => true,
			),
			'select'   => array(
				'name'         => true,
				'disabled'     => true,
				'required'     => true,
				'multiple'     => true,
				'size'         => true,
				'autocomplete' => true,
				'autofocus'    => true,
				'form'         => true,
			),
			'option'   => array(
				'value'    => true,
				'selected' => true,
				'disabled' => true,
				'label'    => true,
			),
			'optgroup' => array(
				'label'    => true,
				'disabled' => true,
			),
			'textarea' => array(
				'name'         => true,
				'rows'         => true,
				'cols'         => true,
				'placeholder'  => true,
				'disabled'     => true,
				'readonly'     => true,
				'required'     => true,
				'maxlength'    => true,
				'minlength'    => true,
				'wrap'         => true,
				'autocomplete' => true,
				'autofocus'    => true,
				'form'         => true,
			),
			'button'   => array(
				'type'           => true,
				'name'           => true,
				'value'          => true,
				'disabled'       => true,
				'autofocus'      => true,
				'form'           => true,
				'formaction'     => true,
				'formmethod'     => true,
				'formenctype'    => true,
				'formnovalidate' => true,
				'formtarget'     => true,
			),
			'label'    => array(
				'for'  => true,
				'form' => true,
			),
			'fieldset' => array(
				'disabled' => true,
				'form'     => true,
				'name'     => true,
			),
			'legend'   => array(),
			'datalist' => array(),
			'output'   => array(
				'for'  => true,
				'form' => true,
				'name' => true,
			),
			'progress' => array(
				'value' => true,
				'max'   => true,
			),
			'meter'    => array(
				'value'   => true,
				'min'     => true,
				'max'     => true,
				'low'     => true,
				'high'    => true,
				'optimum' => true,
			),
			'svg'      => array(
				'xmlns'               => true,
				'viewbox'             => true,
				'width'               => true,
				'height'              => true,
				'fill'                => true,
				'stroke'              => true,
				'stroke-width'        => true,
				'stroke-linecap'      => true,
				'stroke-linejoin'     => true,
				'preserveaspectratio' => true,
				'focusable'           => true,
			),
			'path'     => array(
				'd'               => true,
				'fill'            => true,
				'fill-rule'       => true,
				'clip-rule'       => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'opacity'         => true,
			),
			'circle'   => array(
				'cx'           => true,
				'cy'           => true,
				'r'            => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'ellipse'  => array(
				'cx'           => true,
				'cy'           => true,
				'rx'           => true,
				'ry'           => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'rect'     => array(
				'x'            => true,
				'y'            => true,
				'width'        => true,
				'height'       => true,
				'rx'           => true,
				'ry'           => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'line'     => array(
				'x1'           => true,
				'y1'           => true,
				'x2'           => true,
				'y2'           => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'polyline' => array(
				'points'       => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'polygon'  => array(
				'points'       => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'g'        => array(
				'fill'      => true,
				'stroke'    => true,
				'transform' => true,
				'opacity'   => true,
			),
			'use'      => array(
				'href'       => true,
				'xlink:href' => true,
				'x'          => true,
				'y'          => true,
				'width'      => true,
				'height'     => true,
			),
			'defs'     => array(),
			'clippath' => array(),
			'symbol'   => array(
				'viewbox' => true,
			),
		);

		foreach ( $form_tags as $tag => $attrs ) {
			$existing             = isset( $allowed_html[ $tag ] ) && is_array( $allowed_html[ $tag ] ) ? $allowed_html[ $tag ] : array();
			$allowed_html[ $tag ] = array_merge( $existing, $global_attrs, $attrs );
		}

		foreach ( $allowed_html as $tag => $attrs ) {
			if ( is_array( $attrs ) ) {
				$allowed_html[ $tag ]['data-*'] = true;
				$allowed_html[ $tag ]['aria-*'] = true;
			}
		}

		/**
		 * Filter allowed HTML tags and attributes for interactive shortcode and block output.
		 *
		 * @since 1.0.0
		 * @param array<string, array<string, bool>> $allowed_html Allowed HTML tags configuration.
		 */
		return (array) apply_filters( 'amsteam_allowed_shortcode_html', $allowed_html );
	}
}

if ( ! function_exists( 'amsteam_kses_shortcode' ) ) {
	/**
	 * Escape shortcode or block HTML output allowing safe form, SVG, and post tags.
	 *
	 * @since  1.0.0
	 * @param  string $content Raw HTML output.
	 * @return string
	 */
	function amsteam_kses_shortcode( $content ) {
		return wp_kses( (string) $content, amsteam_get_allowed_shortcode_html() );
	}
}

if ( ! function_exists( 'amsteam_user_can_attach_media' ) ) {

	/**
	 * Check whether a user is allowed to attach an existing media item to a listing or profile.
	 *
	 * @since  1.0.0
	 * @param  int $attachment_id Attachment post ID.
	 * @param  int $user_id       Optional. User ID to check. Defaults to current user.
	 * @return bool
	 */
	function amsteam_user_can_attach_media( $attachment_id, $user_id = 0 ) {
		$attachment_id = absint( $attachment_id );
		if ( 0 === $attachment_id ) {
			return false;
		}

		$user_id = $user_id > 0 ? absint( $user_id ) : get_current_user_id();
		if ( 0 === $user_id ) {
			return false;
		}

		$attachment = get_post( $attachment_id );
		if ( ! ( $attachment instanceof WP_Post ) || 'attachment' !== $attachment->post_type ) {
			return false;
		}

		return (int) $attachment->post_author === $user_id || user_can( $user_id, 'edit_post', $attachment_id );
	}
}
