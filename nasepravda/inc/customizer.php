<?php
/**
 * Nastavení v Vzhled → Přizpůsobit. Redakce tu mění nové číslo, odkazy a rubriky na titulní straně
 * bez zásahu do kódu.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rubriky na titulní straně: klíč => [popisek, výchozí slug rubriky].
 */
function np_home_sections() {
	return array(
		'news'       => array( __( 'Aktuálně', 'nasepravda' ), 'aktualne' ),
		'opinion'    => array( __( 'Komentáře', 'nasepravda' ), 'komentare' ),
		'interviews' => array( __( 'Rozhovory', 'nasepravda' ), 'rozhovory' ),
		'culture'    => array( __( 'Kultura a historie', 'nasepravda' ), 'kultura-a-historie' ),
		'left'       => array( __( 'Na levou míru', 'nasepravda' ), 'na-levou-miru' ),
		'travel'     => array( __( 'Cestujete s námi', 'nasepravda' ), 'cestujete-s-nami' ),
		'video'      => array( __( 'Videa (když není nastaven YouTube kanál)', 'nasepravda' ), 'videa' ),
	);
}

/**
 * Vrátí ID rubriky pro sekci titulní strany. 0 = rubrika neexistuje, sekce se nevypíše.
 */
function np_section_cat( $key ) {
	$sections = np_home_sections();
	$id       = (int) get_theme_mod( 'np_cat_' . $key, 0 );
	if ( $id > 0 && term_exists( $id, 'category' ) ) {
		return $id;
	}
	if ( isset( $sections[ $key ] ) ) {
		$term = get_category_by_slug( $sections[ $key ][1] );
		if ( $term ) {
			return (int) $term->term_id;
		}
	}
	return 0;
}

/**
 * Výchozí hodnoty nastavení.
 */
function np_mod( $name ) {
	$defaults = array(
		// Předplatné a nové číslo (záložní údaje, když v Archivu čísel není žádné číslo).
		'np_issue_number'    => '',
		'np_issue_title'     => '',
		'np_issue_text'      => __( 'Nové číslo v trafikách od čtvrtka, nebo pohodlně domů ve schránce.', 'nasepravda' ),
		'np_issue_image'     => 0,
		'np_issue_url'       => '',
		'np_subscribe_url'   => 'https://www.nasepravda.cz/predplatne/',
		'np_price_half'      => '',
		'np_price_year'      => '',
		// E-shop.
		'np_eshop_url'       => '',
		'np_eshop_image'     => 0,
		'np_eshop_title'     => __( 'Knihy, kalendáře a trička v e-shopu Futura', 'nasepravda' ),
		'np_eshop_text'      => '',
		'np_eshop_button'    => __( 'Do e-shopu', 'nasepravda' ),
		'np_eshop_promo_url' => '',
		// Dary.
		'np_donate_url'      => '',
		'np_donate_image'    => 0,
		'np_donate_image_m'  => 0,
		'np_donate_title'    => __( 'Podpořte Naši pravdu', 'nasepravda' ),
		'np_donate_text'     => __( 'Píšeme o tom, o čem jiní mlčí. Každý dar pomáhá udržet týdeník v trafikách i na webu.', 'nasepravda' ),
		// Videa.
		'np_yt_channel'      => '',
		// Odkazy a vydavatel.
		'np_facebook'        => '',
		'np_youtube'         => '',
		'np_email'           => 'redakce@nasepravda.cz',
		'np_publisher'       => 'Futura, a.s.',
		'np_ico'             => '',
		'np_inline_related'  => true,
	);
	return get_theme_mod( $name, $defaults[ $name ] ?? '' );
}

/**
 * Přidá do Přizpůsobit sadu polí. $fields: id => [popisek, typ, popis].
 * Typy: text, textarea, url, email, image.
 */
function np_customizer_fields( WP_Customize_Manager $wp, $section, array $fields ) {
	$sanitize = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'image'    => 'absint',
	);
	foreach ( $fields as $id => $f ) {
		$wp->add_setting( $id, array(
			'default'           => np_mod( $id ),
			'sanitize_callback' => $sanitize[ $f[1] ],
		) );
		if ( 'image' === $f[1] ) {
			$wp->add_control( new WP_Customize_Media_Control( $wp, $id, array(
				'label'       => $f[0],
				'description' => $f[2] ?? '',
				'section'     => $section,
				'mime_type'   => 'image',
			) ) );
		} else {
			$wp->add_control( $id, array(
				'label'       => $f[0],
				'description' => $f[2] ?? '',
				'section'     => $section,
				'type'        => $f[1],
			) );
		}
	}
}

add_action( 'customize_register', function ( WP_Customize_Manager $wp ) {

	$wp->add_panel( 'np_panel', array(
		'title'    => __( 'Naše pravda', 'nasepravda' ),
		'priority' => 30,
	) );

	/* --- Předplatné a nové číslo --- */
	$wp->add_section( 'np_issue', array(
		'title'       => __( 'Předplatné a nové číslo', 'nasepravda' ),
		'panel'       => 'np_panel',
		'description' => __( 'Nová čísla přidávejte v menu Tištěná čísla. Pole o čísle níže se použijí jen tehdy, když tam žádné číslo není.', 'nasepravda' ),
	) );
	np_customizer_fields( $wp, 'np_issue', array(
		'np_subscribe_url' => array( __( 'Odkaz na objednávku předplatného', 'nasepravda' ), 'url' ),
		'np_price_half'    => array( __( 'Cena půlročního předplatného (Kč)', 'nasepravda' ), 'text' ),
		'np_price_year'    => array( __( 'Cena ročního předplatného (Kč)', 'nasepravda' ), 'text' ),
		'np_issue_number'  => array( __( 'Číslo vydání (např. 45/2026)', 'nasepravda' ), 'text' ),
		'np_issue_title'   => array( __( 'Hlavní téma čísla', 'nasepravda' ), 'text' ),
		'np_issue_text'    => array( __( 'Krátký popis', 'nasepravda' ), 'textarea' ),
		'np_issue_url'     => array( __( 'Odkaz „Co v čísle najdete“', 'nasepravda' ), 'url' ),
		'np_issue_image'   => array( __( 'Obálka čísla', 'nasepravda' ), 'image' ),
	) );

	/* --- E-shop --- */
	$wp->add_section( 'np_eshop', array(
		'title'       => __( 'E-shop', 'nasepravda' ),
		'panel'       => 'np_panel',
		'description' => __( 'Odkaz na e-shop je v hlavičce. Upoutávka se zobrazí na titulní straně, když vyplníte obrázek nebo nadpis.', 'nasepravda' ),
	) );
	np_customizer_fields( $wp, 'np_eshop', array(
		'np_eshop_url'       => array( __( 'Adresa e-shopu', 'nasepravda' ), 'url' ),
		'np_eshop_image'     => array( __( 'Obrázek upoutávky', 'nasepravda' ), 'image', __( 'Ideálně na šířku, aspoň 1200 × 800 px.', 'nasepravda' ) ),
		'np_eshop_title'     => array( __( 'Nadpis upoutávky', 'nasepravda' ), 'text' ),
		'np_eshop_text'      => array( __( 'Text upoutávky', 'nasepravda' ), 'textarea' ),
		'np_eshop_button'    => array( __( 'Text tlačítka', 'nasepravda' ), 'text' ),
		'np_eshop_promo_url' => array( __( 'Kam upoutávka vede', 'nasepravda' ), 'url', __( 'Např. konkrétní produkt. Prázdné = adresa e-shopu.', 'nasepravda' ) ),
	) );

	/* --- Dary --- */
	$wp->add_section( 'np_donate', array(
		'title'       => __( 'Dary', 'nasepravda' ),
		'panel'       => 'np_panel',
		'description' => __( 'Banner se zobrazí na titulní straně a pod každým článkem. Bez obrázku se zobrazí textový banner.', 'nasepravda' ),
	) );
	np_customizer_fields( $wp, 'np_donate', array(
		'np_donate_url'     => array( __( 'Odkaz na stránku s darem', 'nasepravda' ), 'url' ),
		'np_donate_image'   => array( __( 'Banner pro počítač', 'nasepravda' ), 'image', __( 'Doporučeno 1240 × 240 px.', 'nasepravda' ) ),
		'np_donate_image_m' => array( __( 'Banner pro mobil (nepovinné)', 'nasepravda' ), 'image', __( 'Doporučeno 800 × 500 px.', 'nasepravda' ) ),
		'np_donate_title'   => array( __( 'Nadpis textového banneru', 'nasepravda' ), 'text' ),
		'np_donate_text'    => array( __( 'Text textového banneru', 'nasepravda' ), 'textarea' ),
	) );

	/* --- Videa --- */
	$wp->add_section( 'np_video', array(
		'title'       => __( 'Videa', 'nasepravda' ),
		'panel'       => 'np_panel',
		'description' => __( 'Videa se načítají automaticky z YouTube kanálu. Přehrávač YouTube se stáhne až po kliknutí, takže web nezpomalí.', 'nasepravda' ),
	) );
	np_customizer_fields( $wp, 'np_video', array(
		'np_yt_channel' => array( __( 'ID YouTube kanálu', 'nasepravda' ), 'text', __( 'Začíná „UC“. Najdete ho na YouTube v sekci Informace o kanálu → Sdílet kanál → Kopírovat ID kanálu.', 'nasepravda' ) ),
	) );

	/* --- Odkazy --- */
	$wp->add_section( 'np_links', array(
		'title' => __( 'Kontakty a vydavatel', 'nasepravda' ),
		'panel' => 'np_panel',
	) );
	np_customizer_fields( $wp, 'np_links', array(
		'np_facebook'  => array( __( 'Facebook', 'nasepravda' ), 'url' ),
		'np_youtube'   => array( __( 'YouTube', 'nasepravda' ), 'url' ),
		'np_email'     => array( __( 'E-mail redakce', 'nasepravda' ), 'email' ),
		'np_publisher' => array( __( 'Vydavatel', 'nasepravda' ), 'text' ),
		'np_ico'       => array( __( 'IČO vydavatele', 'nasepravda' ), 'text' ),
	) );

	/* --- Rubriky na titulní straně --- */
	$wp->add_section( 'np_home', array(
		'title'       => __( 'Titulní strana', 'nasepravda' ),
		'panel'       => 'np_panel',
		'description' => __( 'Která rubrika se vypíše v jednotlivých blocích titulní strany. Titulní zpráva je poslední „připnutý“ článek, jinak nejnovější článek.', 'nasepravda' ),
	) );

	$choices = array( 0 => __( '— automaticky podle názvu —', 'nasepravda' ) );
	foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) {
		$choices[ $cat->term_id ] = $cat->name;
	}
	foreach ( np_home_sections() as $key => $section ) {
		$wp->add_setting( 'np_cat_' . $key, array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		) );
		$wp->add_control( 'np_cat_' . $key, array(
			/* translators: %s: section name */
			'label'   => sprintf( __( 'Blok „%s“', 'nasepravda' ), $section[0] ),
			'section' => 'np_home',
			'type'    => 'select',
			'choices' => $choices,
		) );
	}

	$wp->add_setting( 'np_inline_related', array(
		'default'           => true,
		'sanitize_callback' => 'rest_sanitize_boolean',
	) );
	$wp->add_control( 'np_inline_related', array(
		'label'   => __( 'Vkládat odkaz „Čtěte také“ doprostřed článku', 'nasepravda' ),
		'section' => 'np_home',
		'type'    => 'checkbox',
	) );
} );
