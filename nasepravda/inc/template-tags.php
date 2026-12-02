<?php
/**
 * Pomocné funkce pro šablony.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Články už vypsané na stránce. Titulní strana tak neukáže stejný článek dvakrát.
 */
$GLOBALS['np_shown'] = array();

function np_mark_shown( $ids ) {
	$GLOBALS['np_shown'] = array_unique( array_merge( $GLOBALS['np_shown'], array_map( 'intval', (array) $ids ) ) );
}

/**
 * Rychlý dotaz na články: bez počítání stránek a bez opakování již vypsaných článků.
 */
function np_query( array $args = array(), $exclude_shown = true, $mark = true ) {
	$args = wp_parse_args( $args, array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	// Rubrika Videa má vlastní blok, do zpravodajských výpisů nepatří.
	if ( empty( $args['cat'] ) && empty( $args['post__in'] ) && np_section_cat( 'video' ) ) {
		$args['category__not_in'] = array( np_section_cat( 'video' ) );
	}
	if ( $exclude_shown && ! empty( $GLOBALS['np_shown'] ) ) {
		$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $GLOBALS['np_shown'] );
	}
	$q = new WP_Query( $args );
	if ( $mark ) {
		np_mark_shown( wp_list_pluck( $q->posts, 'ID' ) );
	}
	return $q;
}

/**
 * Hlavní rubrika článku. Přednost má podrubrika (např. „Z domova“ před „Aktuálně“).
 */
function np_primary_cat( $post = null ) {
	$cats = get_the_category( $post ? get_post( $post )->ID : 0 );
	if ( ! $cats ) {
		return null;
	}
	usort( $cats, fn( $a, $b ) => ( $b->parent <=> $a->parent ) );
	foreach ( $cats as $cat ) {
		if ( 'uncategorized' !== $cat->slug && 'nezarazene' !== $cat->slug ) {
			return $cat;
		}
	}
	return null;
}

/**
 * Červený nadtitulek s odkazem na rubriku.
 */
function np_kicker( $post = null, $link = true ) {
	$cat   = np_primary_cat( $post );
	$badge = np_type_badge( $post );
	if ( ! $cat && ! $badge ) {
		return;
	}
	echo '<div class="kick-row">' . $badge; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in np_type_badge().
	if ( $cat && $link ) {
		printf( '<a class="kicker" href="%s">%s</a>', esc_url( get_category_link( $cat ) ), esc_html( $cat->name ) );
	} elseif ( $cat ) {
		printf( '<span class="kicker">%s</span>', esc_html( $cat->name ) );
	}
	echo '</div>';
}

/**
 * Datum ve tvaru 4. 11. 2026, strojově čitelné v atributu datetime.
 */
function np_date( $post = null, $format = 'j. n. Y' ) {
	$post = get_post( $post );
	printf(
		'<time datetime="%s">%s</time>',
		esc_attr( get_the_date( DATE_W3C, $post ) ),
		esc_html( get_the_date( $format, $post ) )
	);
}

/**
 * Dnešní datum česky („Středa 4. listopadu 2026“) nezávisle na jazykovém balíčku WordPressu.
 */
function np_today() {
	$days   = array( 'Neděle', 'Pondělí', 'Úterý', 'Středa', 'Čtvrtek', 'Pátek', 'Sobota' );
	$months = array( 1 => 'ledna', 'února', 'března', 'dubna', 'května', 'června', 'července', 'srpna', 'září', 'října', 'listopadu', 'prosince' );
	$now    = current_datetime();
	return sprintf( '%s %d. %s %d', $days[ (int) $now->format( 'w' ) ], (int) $now->format( 'j' ), $months[ (int) $now->format( 'n' ) ], (int) $now->format( 'Y' ) );
}

/**
 * Odhad doby čtení v minutách (200 slov za minutu).
 */
function np_reading_time( $post = null ) {
	$post  = get_post( $post );
	$words = str_word_count( wp_strip_all_tags( $post->post_content ), 0, 'ÁČĎÉĚÍŇÓŘŠŤÚŮÝŽáčďéěíňóřšťúůýž' );
	return max( 1, (int) round( $words / 200 ) );
}

/**
 * Obrázek článku v daném ořezu. Bez náhledového obrázku vrátí šedou plochu se stejným poměrem stran,
 * aby se mřížka nerozpadla.
 */
function np_image( $post = null, $size = 'np-card', $attr = array() ) {
	$post  = get_post( $post );
	$ratio = array(
		'np-lead'  => 'wide',
		'np-card'  => '',
		'np-thumb' => 'square',
	);
	$class = trim( 'ph ' . ( $ratio[ $size ] ?? '' ) );

	if ( has_post_thumbnail( $post ) ) {
		$attr = wp_parse_args( $attr, array(
			'loading' => 'lazy',
			'sizes'   => 'np-lead' === $size ? '(max-width: 780px) 100vw, 800px' : '(max-width: 520px) 100vw, (max-width: 1020px) 50vw, 300px',
			'alt'     => '',
		) );
		if ( 'eager' === $attr['loading'] ) {
			$attr['fetchpriority'] = 'high';
		}
		return '<div class="' . esc_attr( $class ) . '">' . get_the_post_thumbnail( $post, $size, $attr ) . '</div>';
	}
	return '<div class="' . esc_attr( $class . ' ph-empty' ) . '" aria-hidden="true"></div>';
}

/**
 * Vykreslí kartu článku. Varianty: card, side, row, lead.
 */
function np_card( $post = null, $variant = 'card', $args = array() ) {
	get_template_part( 'template-parts/card', $variant, array_merge( array( 'post' => get_post( $post ) ), $args ) );
}

/**
 * Hlavička bloku na titulní straně.
 */
function np_section_head( $title, $url = '', $more = '' ) {
	echo '<div class="sec-head"><h2>' . esc_html( $title ) . '</h2>';
	if ( $url ) {
		printf( '<a href="%s">%s&nbsp;→</a>', esc_url( $url ), esc_html( $more ?: __( 'Více', 'nasepravda' ) ) );
	}
	echo '</div>';
}

/**
 * Logo: obrázek z Přizpůsobit, jinak textové logo.
 */
function np_logo( $tag = 'div' ) {
	if ( has_custom_logo() ) {
		echo '<' . tag_escape( $tag ) . ' class="logo logo-img">' . get_custom_logo() . '</' . tag_escape( $tag ) . '>';
		return;
	}
	printf(
		'<%1$s class="logo"><a href="%2$s" rel="home">Naše <span>pravda</span></a></%1$s>',
		tag_escape( $tag ),
		esc_url( home_url( '/' ) )
	);
}

/**
 * Odkazy na sociální sítě z Přizpůsobit.
 */
function np_social_links() {
	$out = array();
	if ( np_mod( 'np_facebook' ) ) {
		$out[] = sprintf( '<a href="%s" rel="noopener" target="_blank">Facebook</a>', esc_url( np_mod( 'np_facebook' ) ) );
	}
	if ( np_mod( 'np_youtube' ) ) {
		$out[] = sprintf( '<a href="%s" rel="noopener" target="_blank">YouTube</a>', esc_url( np_mod( 'np_youtube' ) ) );
	}
	return $out;
}

/**
 * Tlačítka pro sdílení. Obyčejné odkazy, žádné skripty sociálních sítí, žádné sledování.
 */
function np_share_buttons( $post = null ) {
	$post  = get_post( $post );
	$url   = rawurlencode( get_permalink( $post ) );
	$title = rawurlencode( html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) );
	$links = array(
		'facebook' => array( 'Facebook', "https://www.facebook.com/sharer/sharer.php?u={$url}" ),
		'x'        => array( 'X', "https://x.com/intent/post?url={$url}&text={$title}" ),
		'whatsapp' => array( 'WhatsApp', "https://wa.me/?text={$title}%20{$url}" ),
		'telegram' => array( 'Telegram', "https://t.me/share/url?url={$url}&text={$title}" ),
		'email'    => array( 'E-mail', "mailto:?subject={$title}&body={$url}" ),
	);
	echo '<div class="share" aria-label="' . esc_attr__( 'Sdílet článek', 'nasepravda' ) . '">';
	echo '<span class="share-label">' . esc_html__( 'Sdílet', 'nasepravda' ) . '</span>';
	foreach ( $links as $key => $l ) {
		printf(
			'<a class="share-btn share-%1$s" href="%2$s" rel="noopener nofollow" target="_blank">%3$s</a>',
			esc_attr( $key ),
			esc_url( $l[1] ),
			esc_html( $l[0] )
		);
	}
	printf(
		'<button type="button" class="share-btn share-copy" data-url="%s">%s</button>',
		esc_url( get_permalink( $post ) ),
		esc_html__( 'Kopírovat odkaz', 'nasepravda' )
	);
	echo '</div>';
}

/**
 * Karta s novým číslem týdeníku (titulní strana a postranní panel).
 */
function np_issue_card() {
	get_template_part( 'template-parts/issue-card' );
}

/**
 * Drobečková navigace: Titulní strana › Rubrika.
 */
function np_breadcrumbs() {
	$cat = np_primary_cat();
	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Drobečková navigace', 'nasepravda' ) . '">';
	printf( '<a href="%s">%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Titulní strana', 'nasepravda' ) );
	if ( $cat ) {
		if ( $cat->parent ) {
			$parent = get_category( $cat->parent );
			printf( ' <span aria-hidden="true">›</span> <a href="%s">%s</a>', esc_url( get_category_link( $parent ) ), esc_html( $parent->name ) );
		}
		printf( ' <span aria-hidden="true">›</span> <a href="%s">%s</a>', esc_url( get_category_link( $cat ) ), esc_html( $cat->name ) );
	}
	echo '</nav>';
}

/**
 * Záložní hlavní menu, dokud redakce nevytvoří vlastní: rubriky nejvyšší úrovně.
 */
function np_menu_fallback() {
	echo '<ul>';
	printf( '<li><a href="%s"%s>%s</a></li>', esc_url( home_url( '/' ) ), is_front_page() ? ' aria-current="page"' : '', esc_html__( 'Titulní strana', 'nasepravda' ) );
	wp_list_categories( array(
		'depth'    => 1,
		'title_li' => '',
		'orderby'  => 'term_order',
		'exclude'  => get_option( 'default_category' ),
	) );
	echo '</ul>';
}

/**
 * Česky skloňované „minut čtení“.
 */
function np_minutes_label( $n ) {
	/* translators: %d: minutes */
	return sprintf( _n( '%d min čtení', '%d min čtení', $n, 'nasepravda' ), $n );
}
