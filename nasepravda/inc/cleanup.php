<?php
/**
 * Odstranění zbytečností, které WordPress standardně vkládá do každé stránky.
 * Každý vynechaný soubor znamená rychlejší načtení, hlavně na mobilu.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	// Emoji skript a styly (prohlížeče emoji zvládají samy).
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );

	// Nepotřebné odkazy v hlavičce.
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
} );

add_filter( 'the_generator', '__return_empty_string' );

/**
 * Styly bloků Gutenbergu potřebuje jen článek a stránka. Titulní strana a výpisy je nenačítají.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'wp-embed' );
	wp_deregister_script( 'wp-embed' );

	if ( ! is_singular() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
	}
}, 100 );

// Na výpisech nenačítat CSS jednotlivých bloků.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

/**
 * Výpis autorů (/author/admin/) prozrazuje přihlašovací jméno. Přesměrujeme ho na titulní stranu,
 * pokud autor nemá vyplněné veřejné jméno odlišné od loginu.
 */
add_action( 'template_redirect', function () {
	if ( is_author() ) {
		$author = get_queried_object();
		if ( $author instanceof WP_User && $author->display_name === $author->user_login ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
} );

// Výčet uživatelů přes REST API není pro web potřeba.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );
