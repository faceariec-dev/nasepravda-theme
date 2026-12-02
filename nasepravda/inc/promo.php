<?php
/**
 * Upoutávka na e-shop a banner s výzvou k daru.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Upoutávka na e-shop (titulní strana). Zobrazí se, když je vyplněná adresa e-shopu
 * a obrázek nebo nadpis upoutávky.
 */
function np_eshop_promo() {
	$url   = np_mod( 'np_eshop_promo_url' ) ?: np_mod( 'np_eshop_url' );
	$image = (int) np_mod( 'np_eshop_image' );
	$title = np_mod( 'np_eshop_title' );
	if ( ! $url || ( ! $image && ! $title ) ) {
		return;
	}
	?>
	<section class="block">
		<div class="wrap">
			<a class="eshop-promo<?php echo $image ? '' : ' no-img'; ?>" href="<?php echo esc_url( $url ); ?>">
				<?php if ( $image ) : ?>
					<div class="eshop-img"><?php echo wp_get_attachment_image( $image, 'np-card', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 780px) 100vw, 600px', 'alt' => '' ) ); ?></div>
				<?php endif; ?>
				<div class="eshop-txt">
					<span class="kicker"><?php esc_html_e( 'E-shop Futura', 'nasepravda' ); ?></span>
					<h2><?php echo esc_html( $title ); ?></h2>
					<?php if ( np_mod( 'np_eshop_text' ) ) : ?>
						<p><?php echo esc_html( np_mod( 'np_eshop_text' ) ); ?></p>
					<?php endif; ?>
					<span class="btn"><?php echo esc_html( np_mod( 'np_eshop_button' ) ); ?> →</span>
				</div>
			</a>
		</div>
	</section>
	<?php
}

/**
 * Banner s výzvou k daru. Obrázek z Přizpůsobit (zvlášť pro počítač a mobil), jinak textový banner.
 *
 * @param string $context home|article – jen pro třídu CSS.
 */
function np_donate_banner( $context = 'home' ) {
	$url = np_mod( 'np_donate_url' );
	if ( ! $url ) {
		return;
	}
	$img   = (int) np_mod( 'np_donate_image' );
	$img_m = (int) np_mod( 'np_donate_image_m' );
	$title = np_mod( 'np_donate_title' );

	echo '<div class="donate donate-' . esc_attr( $context ) . '">';
	if ( $img ) {
		$src  = wp_get_attachment_image_src( $img, 'full' );
		$alt  = get_post_meta( $img, '_wp_attachment_image_alt', true ) ?: $title;
		echo '<a class="donate-img" href="' . esc_url( $url ) . '"><picture>';
		if ( $img_m ) {
			$m = wp_get_attachment_image_src( $img_m, 'full' );
			if ( $m ) {
				printf( '<source media="(max-width: 600px)" srcset="%s" width="%d" height="%d">', esc_url( $m[0] ), (int) $m[1], (int) $m[2] );
			}
		}
		if ( $src ) {
			printf( '<img src="%s" width="%d" height="%d" alt="%s" loading="lazy" decoding="async">', esc_url( $src[0] ), (int) $src[1], (int) $src[2], esc_attr( $alt ) );
		}
		echo '</picture></a>';
	} else {
		?>
		<a class="donate-text" href="<?php echo esc_url( $url ); ?>">
			<div>
				<strong><?php echo esc_html( $title ); ?></strong>
				<span><?php echo esc_html( np_mod( 'np_donate_text' ) ); ?></span>
			</div>
			<span class="btn btn-light"><?php esc_html_e( 'Přispět', 'nasepravda' ); ?></span>
		</a>
		<?php
	}
	echo '</div>';
}
