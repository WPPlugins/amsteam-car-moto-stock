<?php
/**
 * Render custom search fields and vehicle features checkboxes in search form.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/search/features-and-custom.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/search
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_custom_fields = isset( $args['custom_fields'] ) && is_array( $args['custom_fields'] ) ? $args['custom_fields'] : array();
$amsteam_has_features  = ! empty( $args['has_features'] );
$amsteam_params        = isset( $args['params'] ) && is_array( $args['params'] ) ? $args['params'] : array();
$amsteam_cf_values     = isset( $amsteam_params['custom_fields'] ) && is_array( $amsteam_params['custom_fields'] ) ? $amsteam_params['custom_fields'] : array();
$amsteam_selected_feat = isset( $amsteam_params['car_features'] ) && is_array( $amsteam_params['car_features'] ) ? array_map( 'absint', $amsteam_params['car_features'] ) : array();
?>

<?php if ( ! empty( $amsteam_custom_fields ) ) : ?>
	<div class="amsteam-search-grid amsteam-search-custom-grid">
		<?php foreach ( $amsteam_custom_fields as $amsteam_cf ) : ?>
			<?php
			$amsteam_cf_id    = sanitize_key( (string) $amsteam_cf['id'] );
			$amsteam_cf_label = (string) $amsteam_cf['label'];
			$amsteam_cf_type  = isset( $amsteam_cf['type'] ) ? (string) $amsteam_cf['type'] : 'text';
			$amsteam_input_nm = 'cf_' . $amsteam_cf_id;
			$amsteam_cur_val  = isset( $amsteam_cf_values[ $amsteam_cf_id ] ) ? $amsteam_cf_values[ $amsteam_cf_id ] : '';
			$amsteam_raw_opts = isset( $amsteam_cf['select_choices'] ) ? (string) $amsteam_cf['select_choices'] : '';
			$amsteam_choices  = array_filter( array_map( 'trim', preg_split( '/[\r\n,]+/', $amsteam_raw_opts ) ) );
			?>
			<div class="amsteam-search-field amsteam-search-cf-<?php echo esc_attr( $amsteam_cf_id ); ?>">
				<label for="amsteam-sf-<?php echo esc_attr( $amsteam_input_nm ); ?>" class="amsteam-search-label">
					<?php echo esc_html( $amsteam_cf_label ); ?>
				</label>

				<?php if ( in_array( $amsteam_cf_type, array( 'select', 'radio', 'checkbox_list' ), true ) && ! empty( $amsteam_choices ) ) : ?>
					<select id="amsteam-sf-<?php echo esc_attr( $amsteam_input_nm ); ?>" name="<?php echo esc_attr( $amsteam_input_nm ); ?>" class="amsteam-input">
						<option value=""><?php esc_html_e( 'Any', 'amsteam-car-moto-stock' ); ?></option>
						<?php foreach ( $amsteam_choices as $amsteam_choice ) : ?>
							<option value="<?php echo esc_attr( $amsteam_choice ); ?>" <?php selected( (string) $amsteam_cur_val, $amsteam_choice ); ?>>
								<?php echo esc_html( $amsteam_choice ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input type="<?php echo 'number' === $amsteam_cf_type ? 'number' : 'text'; ?>"
						id="amsteam-sf-<?php echo esc_attr( $amsteam_input_nm ); ?>"
						name="<?php echo esc_attr( $amsteam_input_nm ); ?>"
						class="amsteam-input"
						value="<?php echo esc_attr( is_scalar( $amsteam_cur_val ) ? (string) $amsteam_cur_val : '' ); ?>" />
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<?php
if ( $amsteam_has_features ) :
	$amsteam_all_features = get_terms(
		array(
			'taxonomy'   => 'amsteam_car_features',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	if ( ! is_wp_error( $amsteam_all_features ) && ! empty( $amsteam_all_features ) ) :
		$amsteam_groups = array();
		$amsteam_items  = array();

		foreach ( $amsteam_all_features as $amsteam_term ) {
			if ( 0 === (int) $amsteam_term->parent ) {
				$amsteam_groups[ (int) $amsteam_term->term_id ] = $amsteam_term;
			} else {
				$amsteam_items[ (int) $amsteam_term->parent ][] = $amsteam_term;
			}
		}

		if ( ! empty( $amsteam_items ) ) :
			?>
			<div class="amsteam-search-features-wrap">
				<span class="amsteam-search-label"><?php esc_html_e( 'Features & Equipment', 'amsteam-car-moto-stock' ); ?></span>
				<div class="amsteam-search-features-groups">
					<?php foreach ( $amsteam_groups as $amsteam_gid => $amsteam_group ) : ?>
						<?php if ( ! empty( $amsteam_items[ $amsteam_gid ] ) ) : ?>
							<div class="amsteam-search-feature-group">
								<strong class="amsteam-search-feature-group-title"><?php echo esc_html( $amsteam_group->name ); ?></strong>
								<div class="amsteam-search-feature-list">
									<?php foreach ( $amsteam_items[ $amsteam_gid ] as $amsteam_item ) : ?>
										<label class="amsteam-search-checkbox">
											<input type="checkbox"
												name="car_features[]"
												value="<?php echo esc_attr( (string) $amsteam_item->term_id ); ?>"
												<?php checked( in_array( (int) $amsteam_item->term_id, $amsteam_selected_feat, true ) ); ?> />
											<span><?php echo esc_html( $amsteam_item->name ); ?></span>
										</label>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		endif;
	endif;
endif;
