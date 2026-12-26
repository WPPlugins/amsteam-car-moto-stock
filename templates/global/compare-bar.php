<?php
/**
 * Floating bottom comparison bar template.
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/global/compare-bar.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/global
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_items       = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();
$amsteam_max_items   = isset( $args['max_items'] ) ? absint( $args['max_items'] ) : 4;
$amsteam_compare_url = isset( $args['compare_url'] ) ? (string) $args['compare_url'] : '';
$amsteam_count       = count( $amsteam_items );
$amsteam_is_empty    = 0 === $amsteam_count;
?>
<div id="amsteam-compare-bar"
	class="amsteam-compare-bar<?php echo $amsteam_is_empty ? ' is-empty' : ''; ?>"
	data-max-items="<?php echo esc_attr( (string) $amsteam_max_items ); ?>"
	aria-hidden="<?php echo $amsteam_is_empty ? 'true' : 'false'; ?>">
	<div class="amsteam-compare-bar-inner">
		<div class="amsteam-compare-bar-items">
			<?php foreach ( $amsteam_items as $amsteam_item ) : ?>
				<div class="amsteam-compare-bar-item" data-car-id="<?php echo esc_attr( (string) $amsteam_item['id'] ); ?>">
					<a href="<?php echo esc_url( $amsteam_item['url'] ); ?>" class="amsteam-compare-bar-thumb">
						<img src="<?php echo esc_url( $amsteam_item['thumb'] ); ?>" alt="<?php echo esc_attr( $amsteam_item['title'] ); ?>" />
					</a>
					<div class="amsteam-compare-bar-meta">
						<a href="<?php echo esc_url( $amsteam_item['url'] ); ?>" class="amsteam-compare-bar-title">
							<?php echo esc_html( $amsteam_item['title'] ); ?>
						</a>
						<?php if ( ! empty( $amsteam_item['price'] ) ) : ?>
							<span class="amsteam-compare-bar-price"><?php echo esc_html( $amsteam_item['price'] ); ?></span>
						<?php endif; ?>
					</div>
					<button type="button"
						class="amsteam-compare-bar-remove"
						data-car-id="<?php echo esc_attr( (string) $amsteam_item['id'] ); ?>"
						aria-label="<?php esc_attr_e( 'Remove from comparison', 'amsteam-car-moto-stock' ); ?>">
						&times;
					</button>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="amsteam-compare-bar-actions">
			<span class="amsteam-compare-bar-counter">
				<strong class="amsteam-compare-current-count"><?php echo esc_html( (string) $amsteam_count ); ?></strong>
				<span>/</span>
				<span><?php echo esc_html( (string) $amsteam_max_items ); ?></span>
			</span>

			<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-compare-clear-btn">
				<?php esc_html_e( 'Clear All', 'amsteam-car-moto-stock' ); ?>
			</button>

			<?php if ( '' !== $amsteam_compare_url ) : ?>
				<a href="<?php echo esc_url( $amsteam_compare_url ); ?>" class="amsteam-btn amsteam-btn-primary amsteam-compare-go-btn">
					<?php esc_html_e( 'Compare Vehicles', 'amsteam-car-moto-stock' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>

<div id="amsteam-compare-toast" class="amsteam-compare-toast" role="status" aria-live="polite" hidden></div>
