<?php
/**
 * Vehicle Submission Wizard Step: Features & Equipment.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/section-features.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_step_index      = isset( $args['step_index'] ) ? absint( $args['step_index'] ) : 3;
$amsteam_step_key        = isset( $args['step_key'] ) ? sanitize_key( (string) $args['step_key'] ) : 'features';
$amsteam_data            = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta            = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();
$amsteam_terms           = isset( $amsteam_data['terms'] ) && is_array( $amsteam_data['terms'] ) ? $amsteam_data['terms'] : array();
$amsteam_selected        = isset( $amsteam_terms['car_features'] ) && is_array( $amsteam_terms['car_features'] )
	? array_map( 'absint', $amsteam_terms['car_features'] )
	: array();
$amsteam_custom_features = isset( $amsteam_meta['car_custom_features'] ) && is_array( $amsteam_meta['car_custom_features'] )
	? implode( ', ', $amsteam_meta['car_custom_features'] )
	: (string) ( $amsteam_meta['car_custom_features'] ?? '' );

$amsteam_all_features = taxonomy_exists( 'amsteam_car_features' )
	? get_terms(
		array(
			'taxonomy'   => 'amsteam_car_features',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	)
	: array();

$amsteam_parents  = array();
$amsteam_children = array();

if ( is_array( $amsteam_all_features ) && ! is_wp_error( $amsteam_all_features ) ) {
	foreach ( $amsteam_all_features as $amsteam_term ) {
		if ( 0 === (int) $amsteam_term->parent ) {
			$amsteam_parents[ $amsteam_term->term_id ] = $amsteam_term;
		} else {
			$amsteam_children[ $amsteam_term->parent ][] = $amsteam_term;
		}
	}
}
?>
<div class="amsteam-account-card amsteam-wizard-panel" data-step-index="<?php echo esc_attr( (string) $amsteam_step_index ); ?>" data-step-key="<?php echo esc_attr( $amsteam_step_key ); ?>">
	<div class="amsteam-section-head-row">
		<h3><?php esc_html_e( 'Features & Equipment', 'amsteam-car-moto-stock' ); ?></h3>
		<?php if ( ! empty( $amsteam_parents ) ) : ?>
			<input type="search"
				id="amsteam-features-filter"
				class="amsteam-input amsteam-input-sm"
				placeholder="<?php esc_attr_e( 'Filter features...', 'amsteam-car-moto-stock' ); ?>" />
		<?php endif; ?>
	</div>

	<?php if ( empty( $amsteam_parents ) ) : ?>
		<p class="amsteam-muted-note"><?php esc_html_e( 'No predefined features available. You can list custom features below.', 'amsteam-car-moto-stock' ); ?></p>
	<?php elseif ( ! empty( $amsteam_children ) ) : ?>
		<?php foreach ( $amsteam_parents as $amsteam_parent_id => $amsteam_parent ) : ?>
			<?php
			$amsteam_group_items = isset( $amsteam_children[ $amsteam_parent_id ] )
				? $amsteam_children[ $amsteam_parent_id ]
				: array( $amsteam_parent );
			?>
			<div class="amsteam-feature-group">
				<h4 class="amsteam-sub-heading"><?php echo esc_html( $amsteam_parent->name ); ?></h4>
				<div class="amsteam-form-grid amsteam-form-grid-3 amsteam-features-grid">
					<?php foreach ( $amsteam_group_items as $amsteam_item ) : ?>
						<label class="amsteam-checkbox-card" data-feature-name="<?php echo esc_attr( mb_strtolower( $amsteam_item->name ) ); ?>">
							<input type="checkbox"
								name="car_features[]"
								value="<?php echo esc_attr( (string) $amsteam_item->term_id ); ?>"
								<?php checked( in_array( (int) $amsteam_item->term_id, $amsteam_selected, true ) ); ?> />
							<span><?php echo esc_html( $amsteam_item->name ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else : ?>
		<div class="amsteam-form-grid amsteam-form-grid-3 amsteam-features-grid">
			<?php foreach ( $amsteam_parents as $amsteam_item ) : ?>
				<label class="amsteam-checkbox-card" data-feature-name="<?php echo esc_attr( mb_strtolower( $amsteam_item->name ) ); ?>">
					<input type="checkbox"
						name="car_features[]"
						value="<?php echo esc_attr( (string) $amsteam_item->term_id ); ?>"
						<?php checked( in_array( (int) $amsteam_item->term_id, $amsteam_selected, true ) ); ?> />
					<span><?php echo esc_html( $amsteam_item->name ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="amsteam-form-group amsteam-custom-features-box">
		<label for="amsteam-car-custom-features" class="amsteam-field-label">
			<?php esc_html_e( 'Additional Custom Features (comma-separated)', 'amsteam-car-moto-stock' ); ?>
		</label>
		<input type="text"
			id="amsteam-car-custom-features"
			name="car_custom_features"
			class="amsteam-input"
			value="<?php echo esc_attr( $amsteam_custom_features ); ?>"
			placeholder="<?php esc_attr_e( 'e.g., Soft-Close Doors, Night Vision, Head-Up Display', 'amsteam-car-moto-stock' ); ?>" />
	</div>
</div>
