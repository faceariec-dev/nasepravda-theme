<?php
/**
 * Počítadlo zobrazení pro blok „Nejčtenější“ bez pluginu.
 *
 * Zobrazení se zapisuje malým požadavkem z prohlížeče až po načtení článku. Funguje proto i s cache
 * celé stránky (WP Super Cache, cache na serveru, Cloudflare) a roboti, kteří nespouštějí JavaScript,
 * se nepočítají.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

add_action( 'rest_api_init', function () {
	register_rest_route( 'np/v1', '/view/(?P<id>\d+)', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'args'                => array(
			'id' => array(
				'validate_callback' => fn( $v ) => is_numeric( $v ) && $v > 0,
			),
		),
		'callback'            => 'np_count_view',
	) );
} );

function np_count_view( WP_REST_Request $req ) {
	$id = (int) $req['id'];
	$ua = (string) $req->get_header( 'user_agent' );

	if ( preg_match( '/bot|crawl|spider|slurp|preview|lighthouse|headless/i', $ua ) ) {
		return new WP_REST_Response( null, 204 );
	}
	if ( 'post' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
		return new WP_REST_Response( null, 204 );
	}

	global $wpdb;
	// Atomické navýšení přímo v databázi, aby se souběžná zobrazení nepřepisovala.
	$updated = $wpdb->query( $wpdb->prepare(
		"UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = 'np_views'",
		$id
	) );
	if ( ! $updated ) {
		add_post_meta( $id, 'np_views', 1, true );
	}
	wp_cache_delete( $id, 'post_meta' );

	return new WP_REST_Response( null, 204 );
}

/**
 * Nejčtenější články za posledních 30 dní. Výsledek se drží 10 minut v cache.
 *
 * @return WP_Post[]
 */
function np_popular_posts( $count = 5 ) {
	$key = 'np_popular_' . $count;
	$ids = get_transient( $key );

	if ( false === $ids ) {
		$q   = new WP_Query( array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'meta_key'            => 'np_views',
			'orderby'             => 'meta_value_num',
			'order'               => 'DESC',
			'date_query'          => array( array( 'after' => '30 days ago' ) ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
		) );
		$ids = $q->posts;

		// Dokud nejsou data o čtenosti, doplníme nejnovější články.
		if ( count( $ids ) < $count ) {
			$fill = get_posts( array(
				'posts_per_page' => $count - count( $ids ),
				'post__not_in'   => $ids ?: array( 0 ),
				'fields'         => 'ids',
			) );
			$ids  = array_merge( $ids, $fill );
		}
		set_transient( $key, $ids, 10 * MINUTE_IN_SECONDS );
	}

	return $ids ? get_posts( array(
		'post__in'       => $ids,
		'orderby'        => 'post__in',
		'posts_per_page' => $count,
	) ) : array();
}

/**
 * Seznam nejčtenějších článků.
 */
function np_popular_box( $count = 5 ) {
	$posts = np_popular_posts( $count );
	if ( ! $posts ) {
		return;
	}
	echo '<aside class="popular" aria-labelledby="np-popular-title">';
	echo '<h2 id="np-popular-title">' . esc_html__( 'Nejčtenější', 'nasepravda' ) . '</h2><ol>';
	foreach ( $posts as $p ) {
		printf( '<li><a href="%s"><h3>%s</h3></a></li>', esc_url( get_permalink( $p ) ), esc_html( get_the_title( $p ) ) );
	}
	echo '</ol></aside>';
}
