<?php
/**
 * Autor fotografie: pole u každého obrázku v knihovně médií. Vypisuje se jako „Foto: …“
 * pod hlavním obrázkem článku.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'attachment_fields_to_edit', function ( $fields, $post ) {
	$fields['np_credit'] = array(
		'label' => __( 'Autor fotografie', 'nasepravda' ),
		'input' => 'text',
		'value' => get_post_meta( $post->ID, 'np_credit', true ),
		'helps' => __( 'Např. „Jan Novák“ nebo „ČTK“. Zobrazí se jako „Foto: …“.', 'nasepravda' ),
	);
	return $fields;
}, 10, 2 );

add_filter( 'attachment_fields_to_save', function ( $post, $attachment ) {
	if ( isset( $attachment['np_credit'] ) ) {
		$val = sanitize_text_field( $attachment['np_credit'] );
		$val ? update_post_meta( $post['ID'], 'np_credit', $val ) : delete_post_meta( $post['ID'], 'np_credit' );
	}
	return $post;
}, 10, 2 );

/**
 * Popisek hlavního obrázku: text popisku + „Foto: autor“.
 */
function np_figure_caption( $post = null ) {
	$id      = get_post_thumbnail_id( $post );
	$caption = $id ? wp_get_attachment_caption( $id ) : '';
	$credit  = $id ? get_post_meta( $id, 'np_credit', true ) : '';
	if ( ! $caption && ! $credit ) {
		return;
	}
	echo '<figcaption>';
	if ( $caption ) {
		echo '<span>' . esc_html( $caption ) . '</span>';
	}
	if ( $credit ) {
		/* translators: %s: photographer */
		echo ' <span class="credit">' . esc_html( sprintf( __( 'Foto: %s', 'nasepravda' ), $credit ) ) . '</span>';
	}
	echo '</figcaption>';
}
