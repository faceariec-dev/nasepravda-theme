<?php
/**
 * Tištěná čísla: archiv s obálkou a obsahem každého čísla.
 *
 * Nové číslo přidá redakce v menu „Tištěná čísla“: název = číslo vydání (45/2026), náhledový obrázek
 * = obálka, výňatek = hlavní téma, obsah = co v čísle najdete. Nejnovější číslo se samo ukáže
 * na titulní straně a v horní liště.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'np_issue', array(
		'labels'        => array(
			'name'          => __( 'Tištěná čísla', 'nasepravda' ),
			'singular_name' => __( 'Číslo', 'nasepravda' ),
			'add_new'       => __( 'Přidat číslo', 'nasepravda' ),
			'add_new_item'  => __( 'Přidat nové číslo', 'nasepravda' ),
			'edit_item'     => __( 'Upravit číslo', 'nasepravda' ),
			'all_items'     => __( 'Všechna čísla', 'nasepravda' ),
			'featured_image'        => __( 'Obálka', 'nasepravda' ),
			'set_featured_image'    => __( 'Nahrát obálku', 'nasepravda' ),
			'remove_featured_image' => __( 'Odebrat obálku', 'nasepravda' ),
		),
		'public'        => true,
		'has_archive'   => 'cisla',
		'rewrite'       => array( 'slug' => 'cislo', 'with_front' => false ),
		'menu_icon'     => 'dashicons-media-document',
		'menu_position' => 6,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest'  => true,
	) );

	register_post_meta( 'np_issue', 'np_buy_url', array(
		'type'              => 'string',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'esc_url_raw',
		'auth_callback'     => fn() => current_user_can( 'edit_posts' ),
	) );
} );

// Po aktivaci šablony obnovit adresy, aby fungovalo /cisla/ a /cislo/….
add_action( 'after_switch_theme', 'flush_rewrite_rules' );

add_action( 'add_meta_boxes_np_issue', function () {
	add_meta_box( 'np_issue_buy', __( 'Koupit toto číslo', 'nasepravda' ), function ( $post ) {
		wp_nonce_field( 'np_issue', 'np_issue_nonce' );
		printf(
			'<p><label for="np_buy_url">%s</label><input type="url" id="np_buy_url" name="np_buy_url" class="widefat" value="%s" placeholder="https://"></p><p class="description">%s</p>',
			esc_html__( 'Odkaz do e-shopu nebo na PDF', 'nasepravda' ),
			esc_attr( get_post_meta( $post->ID, 'np_buy_url', true ) ),
			esc_html__( 'Název čísla pište jako „45/2026“, do výňatku hlavní téma a do textu obsah čísla (seznam článků).', 'nasepravda' )
		);
	}, 'np_issue', 'side' );
} );

add_action( 'save_post_np_issue', function ( $post_id ) {
	if ( ! isset( $_POST['np_issue_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['np_issue_nonce'] ), 'np_issue' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$url = isset( $_POST['np_buy_url'] ) ? esc_url_raw( wp_unslash( $_POST['np_buy_url'] ) ) : '';
	$url ? update_post_meta( $post_id, 'np_buy_url', $url ) : delete_post_meta( $post_id, 'np_buy_url' );
} );

/**
 * Nejnovější vydané číslo.
 */
function np_current_issue() {
	static $issue = null;
	if ( null === $issue ) {
		$found = get_posts( array(
			'post_type'      => 'np_issue',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		) );
		$issue = $found ? $found[0] : false;
	}
	return $issue ?: null;
}

/**
 * Údaje o aktuálním čísle: z archivu čísel, jinak z Přizpůsobit.
 *
 * @return array{number:string,title:string,text:string,image:int,url:string,buy:string,date:string,post:?WP_Post}
 */
function np_issue_data() {
	$issue = np_current_issue();
	if ( $issue ) {
		return array(
			'number' => get_the_title( $issue ),
			'title'  => $issue->post_excerpt,
			'text'   => np_mod( 'np_issue_text' ),
			'image'  => (int) get_post_thumbnail_id( $issue ),
			'url'    => get_permalink( $issue ),
			'buy'    => (string) get_post_meta( $issue->ID, 'np_buy_url', true ),
			'date'   => get_the_date( 'j. n. Y', $issue ),
			'post'   => $issue,
		);
	}
	return array(
		'number' => (string) np_mod( 'np_issue_number' ),
		'title'  => (string) np_mod( 'np_issue_title' ),
		'text'   => (string) np_mod( 'np_issue_text' ),
		'image'  => (int) np_mod( 'np_issue_image' ),
		'url'    => (string) np_mod( 'np_issue_url' ),
		'buy'    => '',
		'date'   => '',
		'post'   => null,
	);
}

/**
 * Obálka čísla, nebo kreslená náhradní obálka.
 */
function np_cover( $image_id, $title = '', $size = 'medium_large', $sizes = '200px' ) {
	if ( $image_id ) {
		return wp_get_attachment_image( $image_id, $size, false, array(
			'loading' => 'lazy',
			'sizes'   => $sizes,
			/* translators: %s: issue title */
			'alt'     => $title ? sprintf( __( 'Titulní strana čísla: %s', 'nasepravda' ), $title ) : __( 'Titulní strana čísla', 'nasepravda' ),
		) );
	}
	return '<div class="cover-fake" aria-hidden="true"><span>Naše pravda</span><i></i><b>' . esc_html( $title ) . '</b></div>';
}
