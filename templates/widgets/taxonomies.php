<?php
/**
 * Widget template: Taxonomy Browser.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/widgets/taxonomies.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_items      = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();
$amsteam_columns    = isset( $args['columns'] ) && 1 === (int) $args['columns'] ? 1 : 2;
$amsteam_show_count = ! empty( $args['show_count'] );
$amsteam_show_icon  = ! empty( $args['show_icon'] );

if ( empty( $amsteam_items ) ) {
	return;
}
?>
<ul class="amsteam-widget-tax-list amsteam-cols-<?php echo esc_attr( (string) $amsteam_columns ); ?>">
	<?php foreach ( $amsteam_items as $amsteam_item ) : ?>
		<li class="amsteam-widget-tax-item">
			<a href="<?php echo esc_url( (string) $amsteam_item['url'] ); ?>">
				<?php if ( $amsteam_show_icon && ! empty( $amsteam_item['icon_url'] ) ) : ?>
					<img src="<?php echo esc_url( (string) $amsteam_item['icon_url'] ); ?>" alt="" class="amsteam-widget-tax-icon" loading="lazy" />
				<?php endif; ?>
				<span class="amsteam-widget-tax-name"><?php echo esc_html( (string) $amsteam_item['name'] ); ?></span>
				<?php if ( $amsteam_show_count ) : ?>
					<span class="amsteam-widget-tax-count"><?php echo esc_html( number_format_i18n( absint( $amsteam_item['count'] ) ) ); ?></span>
				<?php endif; ?>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
