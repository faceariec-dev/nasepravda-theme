<?php
/**
 * Základní nastavení šablony: podpora funkcí, menu, velikosti obrázků, styly a skripty.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'nasepravda', NP_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 520,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// Editor vypadá stejně jako článek na webu.
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus( array(
		'primary' => __( 'Hlavní menu (rubriky)', 'nasepravda' ),
		'top'     => __( 'Horní lišta', 'nasepravda' ),
		'footer'  => __( 'Patička – pro čtenáře', 'nasepravda' ),
	) );

	// Ořezy pro karty článků. Poměry odpovídají CSS, takže stránka při načítání neposkakuje.
	add_image_size( 'np-lead', 1280, 720, true );   // 16:9 titulní zpráva
	add_image_size( 'np-card', 640, 427, true );    // 3:2 karty
	add_image_size( 'np-thumb', 240, 240, true );   // 1:1 malé náhledy

	$GLOBALS['content_width'] = 720;
} );

add_filter( 'image_size_names_choose', function ( $sizes ) {
	return array_merge( $sizes, array(
		'np-lead' => __( 'Titulní (16:9)', 'nasepravda' ),
		'np-card' => __( 'Karta (3:2)', 'nasepravda' ),
	) );
} );

/**
 * Styly a skripty. Jeden CSS soubor, jeden malý skript s atributem defer, žádný jQuery.
 */
add_action( 'wp_enqueue_scripts', function () {
	$css = NP_DIR . '/assets/css/main.css';
	$js  = NP_DIR . '/assets/js/main.js';

	wp_enqueue_style( 'np-main', NP_URI . '/assets/css/main.css', array(), NP_VERSION . '.' . filemtime( $css ) );

	wp_enqueue_script( 'np-main', NP_URI . '/assets/js/main.js', array(), NP_VERSION . '.' . filemtime( $js ), array(
		'strategy'  => 'defer',
		'in_footer' => true,
	) );

	$data = array( 'rest' => esc_url_raw( rest_url( 'np/v1/view/' ) ) );
	if ( is_singular( 'post' ) ) {
		$data['post'] = get_queried_object_id();
	}
	wp_add_inline_script( 'np-main', 'window.NP=' . wp_json_encode( $data ) . ';', 'before' );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

/**
 * Přednačtení dvou nejdůležitějších písem (latinka), aby se titulky nevykreslovaly dvakrát.
 */
add_action( 'wp_head', function () {
	foreach ( array( 'archivo-latin', 'newsreader-latin' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( NP_URI . '/assets/fonts/' . $font . '.woff2' )
		);
	}
}, 2 );

/**
 * Barva prohlížeče na mobilu.
 */
add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#16181d">' . "\n";
}, 3 );

add_action( 'widgets_init', function () {
	register_sidebar( array(
		'name'          => __( 'Postranní panel článku', 'nasepravda' ),
		'id'            => 'article-sidebar',
		'description'   => __( 'Zobrazí se pod blokem Nejčtenější vedle článku.', 'nasepravda' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
} );

/**
 * Délka a konec výňatku.
 */
add_filter( 'excerpt_length', fn() => 32 );
add_filter( 'excerpt_more', fn() => '…' );

// Nadpis rubriky bez předpony „Rubrika:“.
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
