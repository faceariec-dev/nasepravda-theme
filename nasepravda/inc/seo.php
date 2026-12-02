<?php
/**
 * Základní SEO bez pluginu: popis stránky, Open Graph pro Facebook a další sítě, Twitter karty
 * a strukturovaná data pro Google (NewsArticle, WebSite, Organization).
 *
 * Pokud je aktivní Yoast SEO, Rank Math nebo SEOPress, šablona své značky nevypisuje,
 * aby se nic neopakovalo.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

function np_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'All_in_One_SEO_Pack' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Popis aktuální stránky (max. ~160 znaků).
 */
function np_meta_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	} elseif ( is_category() || is_tag() ) {
		$text = term_description();
		if ( ! $text ) {
			/* translators: %s: category name */
			$text = sprintf( __( 'Články z rubriky %s – Naše pravda, levicový týdeník.', 'nasepravda' ), single_term_title( '', false ) );
		}
	} else {
		$text = get_bloginfo( 'description' );
	}
	$text = trim( preg_replace( "/\s+/u", " ", wp_strip_all_tags( strip_shortcodes( np_strip_wpbakery( (string) $text ) ) ) ) );
	return mb_strlen( $text ) > 160 ? rtrim( mb_substr( $text, 0, 157 ) ) . '…' : $text;
}

/**
 * Obrázek pro sdílení: náhled článku, jinak obálka aktuálního čísla, jinak logo.
 */
function np_share_image() {
	$id = 0;
	if ( is_singular() && has_post_thumbnail() ) {
		$id = get_post_thumbnail_id();
	} elseif ( np_mod( 'np_issue_image' ) ) {
		$id = (int) np_mod( 'np_issue_image' );
	} elseif ( has_custom_logo() ) {
		$id = (int) get_theme_mod( 'custom_logo' );
	}
	if ( ! $id ) {
		return null;
	}
	// Rozměry z metadat souboru (wp_get_attachment_image_src je zmenšuje podle šířky obsahu).
	$meta = wp_get_attachment_metadata( $id );
	$url  = wp_get_attachment_url( $id );
	if ( ! $meta || ! $url ) {
		return null;
	}
	$w = (int) ( $meta['width'] ?? 0 );
	$h = (int) ( $meta['height'] ?? 0 );
	if ( ! empty( $meta['sizes']['np-lead'] ) ) {
		$url = path_join( dirname( $url ), $meta['sizes']['np-lead']['file'] );
		$w   = (int) $meta['sizes']['np-lead']['width'];
		$h   = (int) $meta['sizes']['np-lead']['height'];
	}
	return array(
		'url'    => $url,
		'width'  => $w,
		'height' => $h,
		'alt'    => get_post_meta( $id, '_wp_attachment_image_alt', true ),
	);
}

function np_current_url() {
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? home_url( '/' ) : $link;
	}
	return home_url( '/' );
}

add_action( 'wp_head', function () {
	if ( np_seo_plugin_active() ) {
		return;
	}

	$tags = array();
	$desc = np_meta_description();
	if ( $desc ) {
		$tags[] = array( 'name', 'description', $desc );
	}

	// Stránkování a vyhledávání neindexovat, aby Google nesbíral duplicity.
	if ( is_search() || is_404() || ( is_paged() && ! is_singular() ) ) {
		$tags[] = array( 'name', 'robots', 'noindex, follow' );
	}

	$title = is_singular() ? get_the_title() : wp_get_document_title();
	$tags[] = array( 'property', 'og:locale', 'cs_CZ' );
	$tags[] = array( 'property', 'og:site_name', get_bloginfo( 'name' ) );
	$tags[] = array( 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' );
	$tags[] = array( 'property', 'og:title', wp_strip_all_tags( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) ) );
	$tags[] = array( 'property', 'og:url', np_current_url() );
	if ( $desc ) {
		$tags[] = array( 'property', 'og:description', $desc );
	}

	$img = np_share_image();
	if ( $img ) {
		$tags[] = array( 'property', 'og:image', $img['url'] );
		$tags[] = array( 'property', 'og:image:width', $img['width'] );
		$tags[] = array( 'property', 'og:image:height', $img['height'] );
		if ( $img['alt'] ) {
			$tags[] = array( 'property', 'og:image:alt', $img['alt'] );
		}
	}
	$tags[] = array( 'name', 'twitter:card', $img ? 'summary_large_image' : 'summary' );

	if ( is_singular( 'post' ) ) {
		$tags[] = array( 'property', 'article:published_time', get_the_date( DATE_W3C ) );
		$tags[] = array( 'property', 'article:modified_time', get_the_modified_date( DATE_W3C ) );
		$cat    = np_primary_cat();
		if ( $cat ) {
			$tags[] = array( 'property', 'article:section', $cat->name );
		}
		foreach ( (array) get_the_tags() as $tag ) {
			if ( $tag ) {
				$tags[] = array( 'property', 'article:tag', $tag->name );
			}
		}
	}

	foreach ( $tags as $t ) {
		printf( '<meta %s="%s" content="%s">' . "\n", $t[0], esc_attr( $t[1] ), esc_attr( $t[2] ) );
	}

	// Kanonická adresa pro titulní stranu a rubriky (u článků ji vypisuje WordPress sám).
	if ( ! is_singular() && ! is_search() && ! is_404() ) {
		$canonical = is_paged() ? get_pagenum_link( get_query_var( 'paged' ) ) : np_current_url();
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	}

	np_print_schema();
}, 5 );

/**
 * Strukturovaná data JSON-LD.
 */
function np_print_schema() {
	$org = array(
		'@type' => 'NewsMediaOrganization',
		'@id'   => home_url( '/#organization' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
	if ( has_custom_logo() ) {
		$logo = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
		if ( $logo ) {
			$org['logo'] = array(
				'@type'  => 'ImageObject',
				'url'    => $logo[0],
				'width'  => $logo[1],
				'height' => $logo[2],
			);
		}
	}
	$same = array_filter( array( np_mod( 'np_facebook' ), np_mod( 'np_youtube' ) ) );
	if ( $same ) {
		$org['sameAs'] = array_values( $same );
	}

	$graph = array( $org );

	if ( is_front_page() ) {
		$graph[] = array(
			'@type'           => 'WebSite',
			'@id'             => home_url( '/#website' ),
			'url'             => home_url( '/' ),
			'name'            => get_bloginfo( 'name' ),
			'inLanguage'      => 'cs-CZ',
			'publisher'       => array( '@id' => home_url( '/#organization' ) ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
	}

	if ( is_singular( 'post' ) ) {
		$post   = get_queried_object();
		$byline = np_get_byline( $post );
		$img    = has_post_thumbnail( $post ) ? wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'full' ) : null;
		$cat    = np_primary_cat( $post );

		$article = array(
			'@type'            => 'NewsArticle',
			'mainEntityOfPage' => get_permalink( $post ),
			'headline'         => mb_substr( wp_strip_all_tags( get_the_title( $post ) ), 0, 110 ),
			'description'      => np_meta_description(),
			'datePublished'    => get_the_date( DATE_W3C, $post ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
			'inLanguage'       => 'cs-CZ',
			'author'           => array(
				'@type' => __( 'Redakce NP', 'nasepravda' ) === $byline['name'] ? 'Organization' : 'Person',
				'name'  => $byline['name'],
			),
			'publisher'        => array( '@id' => home_url( '/#organization' ) ),
		);
		if ( $byline['url'] ) {
			$article['author']['url'] = $byline['url'];
		}
		if ( $img ) {
			$article['image'] = array( $img[0] );
		}
		if ( $cat ) {
			$article['articleSection'] = $cat->name;
		}
		$graph[] = $article;

		// Drobečková navigace pro výsledky vyhledávání.
		$items = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => __( 'Titulní strana', 'nasepravda' ),
				'item'     => home_url( '/' ),
			),
		);
		if ( $cat ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => $cat->name,
				'item'     => get_category_link( $cat ),
			);
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		);
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}

/**
 * Titulek v prohlížeči: „Název článku | Naše pravda“.
 */
add_filter( 'document_title_separator', fn() => '|' );
