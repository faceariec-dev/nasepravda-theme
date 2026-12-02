<?php
/**
 * Podpis autora textu. Redakce často publikuje pod jedním účtem, ale autorem textu je někdo jiný
 * (komentátor, host, překlad). Pole „Autor textu“ v editoru článku řeší podpis bez zakládání účtů.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	foreach ( array( 'np_byline', 'np_byline_role', 'np_type' ) as $key ) {
		register_post_meta( 'post', $key, array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => fn() => current_user_can( 'edit_posts' ),
		) );
	}
} );

add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'np_byline', __( 'Autor textu', 'nasepravda' ), 'np_byline_box', 'post', 'side', 'high' );
} );

function np_byline_box( $post ) {
	wp_nonce_field( 'np_byline', 'np_byline_nonce' );
	?>
	<p>
		<label for="np_byline"><strong><?php esc_html_e( 'Jméno v podpisu', 'nasepravda' ); ?></strong></label><br>
		<input type="text" id="np_byline" name="np_byline" class="widefat" value="<?php echo esc_attr( get_post_meta( $post->ID, 'np_byline', true ) ); ?>" placeholder="<?php esc_attr_e( 'např. Caitlin Johnstoneová', 'nasepravda' ); ?>">
	</p>
	<p>
		<label for="np_byline_role"><?php esc_html_e( 'Kdo to je (nepovinné)', 'nasepravda' ); ?></label><br>
		<input type="text" id="np_byline_role" name="np_byline_role" class="widefat" value="<?php echo esc_attr( get_post_meta( $post->ID, 'np_byline_role', true ) ); ?>" placeholder="<?php esc_attr_e( 'např. australská publicistka', 'nasepravda' ); ?>">
	</p>
	<p class="description"><?php esc_html_e( 'Když necháte prázdné, podepíše se jméno uživatele. U účtu bez jména se zobrazí „Redakce NP“.', 'nasepravda' ); ?></p>
	<p>
		<label for="np_type"><strong><?php esc_html_e( 'Typ textu', 'nasepravda' ); ?></strong></label><br>
		<select id="np_type" name="np_type" class="widefat">
			<option value=""><?php esc_html_e( '— bez štítku —', 'nasepravda' ); ?></option>
			<?php foreach ( np_types() as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( get_post_meta( $post->ID, 'np_type', true ), $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p class="description"><?php esc_html_e( 'Štítek nad titulkem pomáhá čtenáři odlišit zprávu od názoru. Převzaté texty strany označte „Stanovisko strany“.', 'nasepravda' ); ?></p>
	<?php
}

add_action( 'save_post_post', function ( $post_id ) {
	if ( ! isset( $_POST['np_byline_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['np_byline_nonce'] ), 'np_byline' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'np_byline', 'np_byline_role', 'np_type' ) as $key ) {
		$val = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		if ( 'np_type' === $key && ! isset( np_types()[ $val ] ) ) {
			$val = '';
		}
		if ( '' === $val ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $val );
		}
	}
} );

/**
 * Vrátí podpis článku: name, role, url (url jen u skutečných autorů s vlastním jménem).
 */
function np_get_byline( $post = null ) {
	$post = get_post( $post );
	$name = trim( (string) get_post_meta( $post->ID, 'np_byline', true ) );
	$role = trim( (string) get_post_meta( $post->ID, 'np_byline_role', true ) );
	$url  = '';

	if ( '' === $name ) {
		$user = get_userdata( (int) $post->post_author );
		if ( $user && $user->display_name !== $user->user_login && ! in_array( strtolower( $user->display_name ), array( 'admin', 'redakce', 'od redakce' ), true ) ) {
			$name = $user->display_name;
			$url  = get_author_posts_url( $user->ID );
		}
	}
	if ( '' === $name ) {
		$name = __( 'Redakce NP', 'nasepravda' );
	}
	return array(
		'name' => $name,
		'role' => $role,
		'url'  => $url,
	);
}

function np_byline( $post = null ) {
	$b = np_get_byline( $post );
	if ( $b['url'] ) {
		printf( '<a class="byline" href="%s" rel="author">%s</a>', esc_url( $b['url'] ), esc_html( $b['name'] ) );
	} else {
		printf( '<span class="byline">%s</span>', esc_html( $b['name'] ) );
	}
}

/**
 * Iniciály pro kulatý avatar komentátora.
 */
function np_initials( $name ) {
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$first = mb_substr( $parts[0] ?? '', 0, 1 );
	$last  = count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}

/**
 * Typy textů pro štítek nad titulkem.
 */
function np_types() {
	return array(
		'zprava'     => __( 'Zpráva', 'nasepravda' ),
		'komentar'   => __( 'Komentář', 'nasepravda' ),
		'rozhovor'   => __( 'Rozhovor', 'nasepravda' ),
		'reportaz'   => __( 'Reportáž', 'nasepravda' ),
		'analyza'    => __( 'Analýza', 'nasepravda' ),
		'stanovisko' => __( 'Stanovisko strany', 'nasepravda' ),
	);
}

/**
 * Štítek typu textu (prázdný řetězec, když článek typ nemá).
 */
function np_type_badge( $post = null ) {
	$post  = get_post( $post );
	$type  = $post ? (string) get_post_meta( $post->ID, 'np_type', true ) : '';
	$types = np_types();
	if ( ! isset( $types[ $type ] ) ) {
		return '';
	}
	return sprintf( '<span class="type type-%s">%s</span>', esc_attr( $type ), esc_html( $types[ $type ] ) );
}
