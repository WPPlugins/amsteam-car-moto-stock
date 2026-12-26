<?php
/**
 * Vehicle Submission Media Sub-template: Documents & Attachments (Drag & Drop).
 *
 * This template can be overridden by copying it to yourtheme/amsteam-car-moto-stock/submit-car/media-attachments.php.
 *
 * @since      1.0.0
 * @package    AMSteam_Car_Moto_Stock
 * @subpackage AMSteam_Car_Moto_Stock/templates/submit-car
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amsteam_data = isset( $args['data'] ) && is_array( $args['data'] ) ? $args['data'] : array();
$amsteam_meta = isset( $amsteam_data['meta'] ) && is_array( $amsteam_data['meta'] ) ? $amsteam_data['meta'] : array();

$amsteam_raw_docs = $amsteam_data['attachments'] ?? ( $amsteam_meta['car_attachment_ids'] ?? array() );
if ( is_string( $amsteam_raw_docs ) ) {
	$amsteam_raw_docs = array_filter( array_map( 'absint', explode( ',', $amsteam_raw_docs ) ) );
} elseif ( is_array( $amsteam_raw_docs ) ) {
	$amsteam_raw_docs = array_filter( array_map( 'absint', $amsteam_raw_docs ) );
} else {
	$amsteam_raw_docs = array();
}
?>
<div class="amsteam-media-subblock" data-media-type="attachments">
	<h4 class="amsteam-sub-heading"><?php esc_html_e( 'Documents & Attachments (Optional)', 'amsteam-car-moto-stock' ); ?></h4>

	<div id="amsteam-attachments-dropzone" class="amsteam-upload-dropzone amsteam-dropzone-compact" role="button" tabindex="0">
		<input type="file"
			id="amsteam-attachments-input"
			class="amsteam-visually-hidden"
			accept=".pdf,.doc,.docx,.xls,.xlsx,.txt"
			multiple="multiple" />
		<p class="amsteam-dropzone-title"><?php esc_html_e( 'Drag & drop documents here, or click to browse', 'amsteam-car-moto-stock' ); ?></p>
		<p class="amsteam-dropzone-hint"><?php esc_html_e( 'Service book, inspection report, auction sheet (PDF, DOC, XLS).', 'amsteam-car-moto-stock' ); ?></p>
	</div>

	<input type="hidden" id="amsteam-car-attachment-ids" name="car_attachment_ids" value="<?php echo esc_attr( implode( ',', $amsteam_raw_docs ) ); ?>" />

	<ul id="amsteam-attachments-list" class="amsteam-attachments-list">
		<?php foreach ( $amsteam_raw_docs as $amsteam_doc_id ) : ?>
			<?php
			$amsteam_doc_url = wp_get_attachment_url( $amsteam_doc_id );
			if ( ! $amsteam_doc_url ) {
				continue;
			}
			$amsteam_doc_title = get_the_title( $amsteam_doc_id );
			$amsteam_file_path = get_attached_file( $amsteam_doc_id );
			$amsteam_ext       = $amsteam_file_path ? strtoupper( pathinfo( $amsteam_file_path, PATHINFO_EXTENSION ) ) : 'DOC';
			?>
			<li class="amsteam-attachment-item" data-attachment-id="<?php echo esc_attr( (string) $amsteam_doc_id ); ?>">
				<span class="amsteam-doc-badge"><?php echo esc_html( $amsteam_ext ); ?></span>
				<a href="<?php echo esc_url( $amsteam_doc_url ); ?>" target="_blank" rel="noopener noreferrer" class="amsteam-doc-name">
					<?php echo esc_html( '' !== $amsteam_doc_title ? $amsteam_doc_title : basename( $amsteam_doc_url ) ); ?>
				</a>
				<button type="button" class="amsteam-btn amsteam-btn-outline amsteam-btn-sm amsteam-doc-remove" aria-label="<?php esc_attr_e( 'Remove document', 'amsteam-car-moto-stock' ); ?>">&times;</button>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
