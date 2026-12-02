<?php
/**
 * Úpravy obsahu článku, které drží čtenáře na webu déle.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Za třetí odstavec delšího článku vloží odkaz „Čtěte také“ na jiný článek ze stejné rubriky.
 */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! np_mod( 'np_inline_related' ) ) {
		return $content;
	}

	$parts = explode( '</p>', $content );
	if ( count( $parts ) < 6 ) {
		return $content;
	}

	$cat = np_primary_cat();
	$rel = get_posts( array(
		'posts_per_page' => 1,
		'post__not_in'   => array( get_the_ID() ),
		'cat'            => $cat ? $cat->term_id : 0,
		'date_query'     => array( array( 'after' => '60 days ago' ) ),
		'orderby'        => 'rand',
		'no_found_rows'  => true,
	) );
	if ( ! $rel ) {
		return $content;
	}

	$box = sprintf(
		'<aside class="read-also"><span class="kicker">%s</span><a href="%s">%s</a></aside>',
		esc_html__( 'Čtěte také', 'nasepravda' ),
		esc_url( get_permalink( $rel[0] ) ),
		esc_html( get_the_title( $rel[0] ) )
	);

	// Prvních 3 odstavců, box, zbytek článku.
	return implode( '</p>', array_slice( $parts, 0, 3 ) ) . '</p>' . $box . implode( '</p>', array_slice( $parts, 3 ) );
}, 20 );

/**
 * Starší články mohou obsahovat zkratky WPBakery ([vc_row], [vc_column_text]…). Po vypnutí
 * WPBakery by se zobrazily jako text. Tento filtr zkratky odstraní a ponechá jejich obsah.
 */
function np_strip_wpbakery( $content ) {
	if ( defined( 'WPB_VC_VERSION' ) || false === strpos( (string) $content, '[vc_' ) ) {
		return $content;
	}
	return preg_replace( '/\[\/?vc_[^\]]*\]/', '', $content );
}
add_filter( 'the_content', 'np_strip_wpbakery', 5 );
add_filter( 'get_the_excerpt', 'np_strip_wpbakery', 5 );
