<?php
/**
 * Červený pás s předplatným tištěné verze.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$sub  = np_mod( 'np_subscribe_url' );
$half = np_mod( 'np_price_half' );
$year = np_mod( 'np_price_year' );
if ( ! $sub ) {
	return;
}
?>
<section class="subscribe" aria-labelledby="np-sub-title">
	<div class="wrap">
		<div>
			<span class="kicker"><?php esc_html_e( 'Předplatné tištěné verze', 'nasepravda' ); ?></span>
			<h2 id="np-sub-title"><?php esc_html_e( 'Naše pravda každý čtvrtek ve vaší schránce', 'nasepravda' ); ?></h2>
			<p><?php esc_html_e( 'Předplatné je nejlepší způsob, jak týdeník podpořit. Každé číslo dostanete dřív, než dorazí do trafik.', 'nasepravda' ); ?></p>
		</div>
		<div class="plans">
			<?php if ( $half ) : ?>
				<div class="plan"><b><?php esc_html_e( 'Půlroční', 'nasepravda' ); ?></b><span class="price"><?php echo esc_html( $half ); ?> Kč</span><span><?php esc_html_e( '26 čísel', 'nasepravda' ); ?></span></div>
			<?php endif; ?>
			<?php if ( $year ) : ?>
				<div class="plan"><b><?php esc_html_e( 'Roční', 'nasepravda' ); ?></b><span class="price"><?php echo esc_html( $year ); ?> Kč</span><span><?php esc_html_e( '52 čísel', 'nasepravda' ); ?></span></div>
			<?php endif; ?>
			<?php if ( $sub ) : ?>
				<a class="btn btn-light" href="<?php echo esc_url( $sub ); ?>"><?php esc_html_e( 'Objednat předplatné', 'nasepravda' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
