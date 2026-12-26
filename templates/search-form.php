<?php
/**
 * Vehicle search form template (Compact & Expanded modes).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/search-form.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

wp_enqueue_style( AMSTEAM_PLUGIN_PREFIX . 'search-form-css' );
wp_enqueue_script( AMSTEAM_PLUGIN_PREFIX . 'search-js' );
if ( 1 === absint( amsteam_get_option( 'enable_filter_location', 1 ) ) ) {
	wp_enqueue_style( 'select2' );
	wp_enqueue_script( 'select2' );
}

if ( 1 === absint( amsteam_get_option( 'enable_saved_search', 1 ) ) ) {
	wp_enqueue_style( AMSTEAM_PLUGIN_PREFIX . 'save-search-css' );
	wp_enqueue_script( AMSTEAM_PLUGIN_PREFIX . 'save-search-js' );
	if ( class_exists( 'Amsteam_Captcha' ) && Amsteam_Captcha::is_enabled_for( 'save_search' ) ) {
		Amsteam_Captcha::enqueue_script();
	}
	if ( class_exists( 'Amsteam_Save_Search' ) ) {
		Amsteam_Save_Search::get_instance()->mark_form_rendered();
	}
}

$amsteam_current_params = Amsteam_Search::get_current_request_params();

$amsteam_default_style = (string) amsteam_get_option( 'search_form_style', 'compact' );
$amsteam_form_style    = isset( $args['style'] ) && in_array( $args['style'], array( 'compact', 'expanded', 'sidebar' ), true )
	? (string) $args['style']
	: $amsteam_default_style;
$amsteam_is_sidebar    = 'sidebar' === $amsteam_form_style;

$amsteam_show_tabs = 1 === absint( amsteam_get_option( 'enable_search_status_tabs', 1 ) );
$amsteam_save_srch = 1 === absint( amsteam_get_option( 'enable_saved_search', 1 ) );
if ( isset( $args['show_save_search'] ) && ! $args['show_save_search'] ) {
	$amsteam_save_srch = false;
}
$amsteam_ajax_mode  = 1 === absint( amsteam_get_option( 'enable_ajax_search', 1 ) );
$amsteam_is_archive = is_post_type_archive( 'amsteam_car' ) || is_tax();

// Determine clean form action and reset URL without active filter query args.
$amsteam_adv_page_id = amsteam_get_page_id( 'advanced_search' );
if ( $amsteam_adv_page_id > 0 && is_page( $amsteam_adv_page_id ) ) {
	$amsteam_action_url = (string) get_permalink( $amsteam_adv_page_id );
} elseif ( is_tax() ) {
	$amsteam_queried_term = get_queried_object();
	$amsteam_term_link    = ( $amsteam_queried_term instanceof WP_Term ) ? get_term_link( $amsteam_queried_term ) : '';
	$amsteam_action_url   = ( is_string( $amsteam_term_link ) && '' !== $amsteam_term_link )
		? $amsteam_term_link
		: (string) get_post_type_archive_link( 'amsteam_car' );
} elseif ( is_post_type_archive( 'amsteam_car' ) ) {
	$amsteam_action_url = (string) get_post_type_archive_link( 'amsteam_car' );
} elseif ( $amsteam_adv_page_id > 0 ) {
	$amsteam_action_url = (string) get_permalink( $amsteam_adv_page_id );
} else {
	$amsteam_action_url = (string) get_post_type_archive_link( 'amsteam_car' );
}

// Collect active fields in configured order.
$amsteam_active_fields = array();
$amsteam_has_features  = false;

if ( isset( $args['fields'] ) && is_array( $args['fields'] ) ) {
	foreach ( $args['fields'] as $amsteam_f_key ) {
		$amsteam_clean_key = sanitize_key( (string) $amsteam_f_key );
		if ( '' !== $amsteam_clean_key ) {
			$amsteam_active_fields[] = $amsteam_clean_key;
		}
	}
} else {
	$amsteam_fields_opt = amsteam_get_option( 'search_form_fields', array() );
	if ( ! is_array( $amsteam_fields_opt ) || empty( $amsteam_fields_opt ) ) {
		$amsteam_fields_opt = array(
			'keyword'  => '1',
			'car_type' => '1',
			'car_make' => '1',
			'price'    => '1',
			'year'     => '1',
			'mileage'  => '1',
		);
	}

	foreach ( $amsteam_fields_opt as $amsteam_f_key => $amsteam_f_on ) {
		if ( '1' !== (string) $amsteam_f_on ) {
			continue;
		}
		if ( 'features' === $amsteam_f_key ) {
			$amsteam_has_features = true;
			continue;
		}
		$amsteam_active_fields[] = sanitize_key( (string) $amsteam_f_key );
	}
}

$amsteam_primary_fields  = $amsteam_is_sidebar ? $amsteam_active_fields : array_slice( $amsteam_active_fields, 0, 4 );
$amsteam_advanced_fields = $amsteam_is_sidebar ? array() : array_slice( $amsteam_active_fields, 4 );

$amsteam_custom_defs   = amsteam_get_option( 'additional_fields', array() );
$amsteam_search_custom = array();
if ( ! $amsteam_is_sidebar && is_array( $amsteam_custom_defs ) ) {
	foreach ( $amsteam_custom_defs as $amsteam_cf ) {
		if ( ! empty( $amsteam_cf['id'] ) && ! empty( $amsteam_cf['is_search'] ) && '1' === (string) $amsteam_cf['is_search'] ) {
			$amsteam_search_custom[] = $amsteam_cf;
		}
	}
}

$amsteam_has_advanced = ! $amsteam_is_sidebar && ( ! empty( $amsteam_advanced_fields ) || ! empty( $amsteam_search_custom ) || $amsteam_has_features );
$amsteam_is_expanded  = 'expanded' === $amsteam_form_style;

$amsteam_statuses      = $amsteam_show_tabs
	? get_terms(
		array(
			'taxonomy'   => 'amsteam_car_status',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	)
	: array();
$amsteam_active_status = isset( $amsteam_current_params['car_status'] ) ? (string) $amsteam_current_params['car_status'] : '';
?>
<div class="amsteam-search-wrap amsteam-search-style-<?php echo esc_attr( $amsteam_form_style ); ?>" data-ajax-search="<?php echo $amsteam_ajax_mode && $amsteam_is_archive ? '1' : '0'; ?>">
	<?php if ( $amsteam_show_tabs && ! is_wp_error( $amsteam_statuses ) && ! empty( $amsteam_statuses ) ) : ?>
		<div class="amsteam-search-status-tabs" role="tablist">
			<button type="button" class="amsteam-status-tab<?php echo '' === $amsteam_active_status ? ' is-active' : ''; ?>" data-status="">
				<?php esc_html_e( 'All', 'amsteam-car-moto-stock' ); ?>
			</button>
			<?php foreach ( $amsteam_statuses as $amsteam_st ) : ?>
				<button type="button" class="amsteam-status-tab<?php echo $amsteam_active_status === $amsteam_st->slug ? ' is-active' : ''; ?>" data-status="<?php echo esc_attr( $amsteam_st->slug ); ?>">
					<?php echo esc_html( $amsteam_st->name ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php
	$amsteam_action_query_args = array();
	$amsteam_action_query_str  = (string) wp_parse_url( $amsteam_action_url, PHP_URL_QUERY );
	if ( '' !== $amsteam_action_query_str ) {
		wp_parse_str( $amsteam_action_query_str, $amsteam_action_query_args );
	}
	?>
	<form method="get" action="<?php echo esc_url( $amsteam_action_url ); ?>" class="amsteam-search-form">
		<?php foreach ( $amsteam_action_query_args as $amsteam_q_key => $amsteam_q_val ) : ?>
			<?php if ( is_scalar( $amsteam_q_val ) ) : ?>
				<input type="hidden" name="<?php echo esc_attr( (string) $amsteam_q_key ); ?>" value="<?php echo esc_attr( (string) $amsteam_q_val ); ?>" />
			<?php endif; ?>
		<?php endforeach; ?>
		<?php if ( $amsteam_show_tabs ) : ?>
			<input type="hidden" name="car_status" class="amsteam-search-status-input" value="<?php echo esc_attr( $amsteam_active_status ); ?>" />
		<?php endif; ?>

		<div class="amsteam-search-primary-row">
			<div class="amsteam-search-grid amsteam-search-primary-grid">
				<?php
				foreach ( $amsteam_primary_fields as $amsteam_field_key ) {
					amsteam_get_template(
						'search/field-item.php',
						array(
							'field_key' => $amsteam_field_key,
							'params'    => $amsteam_current_params,
						)
					);
				}
				?>
			</div>
		</div>

		<?php if ( $amsteam_has_advanced ) : ?>
			<div class="amsteam-search-advanced-panel<?php echo $amsteam_is_expanded ? ' is-open' : ''; ?>"<?php echo $amsteam_is_expanded ? '' : ' hidden'; ?>>
				<?php if ( ! empty( $amsteam_advanced_fields ) ) : ?>
					<div class="amsteam-search-grid amsteam-search-advanced-grid">
						<?php
						foreach ( $amsteam_advanced_fields as $amsteam_field_key ) {
							amsteam_get_template(
								'search/field-item.php',
								array(
									'field_key' => $amsteam_field_key,
									'params'    => $amsteam_current_params,
								)
							);
						}
						?>
					</div>
				<?php endif; ?>

				<?php
				amsteam_get_template(
					'search/features-and-custom.php',
					array(
						'custom_fields' => $amsteam_search_custom,
						'has_features'  => $amsteam_has_features,
						'params'        => $amsteam_current_params,
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="amsteam-search-footer-actions">
			<div class="amsteam-search-footer-left">
				<button type="submit" class="amsteam-btn amsteam-btn-primary amsteam-search-submit-btn">
					<?php esc_html_e( 'Search', 'amsteam-car-moto-stock' ); ?>
				</button>

				<?php if ( $amsteam_has_advanced ) : ?>
					<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-search-toggle-advanced" aria-expanded="<?php echo $amsteam_is_expanded ? 'true' : 'false'; ?>">
						<span><?php esc_html_e( 'Advanced Search', 'amsteam-car-moto-stock' ); ?></span>
					</button>
				<?php endif; ?>
			</div>

			<div class="amsteam-search-footer-right">
				<a href="<?php echo esc_url( $amsteam_action_url ); ?>" class="amsteam-btn amsteam-btn-outline amsteam-search-reset-btn">
					<?php esc_html_e( 'Reset Filters', 'amsteam-car-moto-stock' ); ?>
				</a>

				<?php if ( $amsteam_save_srch ) : ?>
					<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-open-save-search-btn">
						<?php esc_html_e( 'Save Search', 'amsteam-car-moto-stock' ); ?>
					</button>
				<?php endif; ?>
			</div>
		</div>
	</form>
</div>

