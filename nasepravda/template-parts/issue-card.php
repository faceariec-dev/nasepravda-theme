<?php
/**
 * Karta s aktuálním číslem týdeníku a jeho titulní stranou.
 * Údaje bere z nejnovějšího čísla v menu „Tištěná čísla“, jinak z Přizpůsobit.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$d   = np_issue_data();
$sub = np_mod( 'np_subscribe_url' );

if ( ! $d['title'] && ! $d['image'] ) {
	return;
}
?>
<div class="issue-card">
	<?php if ( $d['url'] ) : ?>
		<a class="cover" href="<?php echo esc_url( $d['url'] ); ?>"><?php echo np_cover( $d['image'], $d['title'], 'medium', '130px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
	<?php else : ?>
		<div class="cover"><?php echo np_cover( $d['image'], $d['title'], 'medium', '130px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<?php endif; ?>
	<div class="issue-body">
		<span class="kicker"><?php echo $d['number'] ? esc_html( sprintf( /* translators: %s: issue number */ __( 'Nové číslo %s', 'nasepravda' ), $d['number'] ) ) : esc_html__( 'Nové číslo', 'nasepravda' ); ?></span>
		<?php if ( $d['title'] ) : ?>
			<h2 class="issue-title"><?php echo esc_html( $d['title'] ); ?></h2>
		<?php endif; ?>
		<p><?php echo esc_html( $d['text'] ); ?></p>
		<div class="btn-row">
			<?php if ( $sub ) : ?>
				<a class="btn" href="<?php echo esc_url( $sub ); ?>"><?php esc_html_e( 'Předplatit', 'nasepravda' ); ?></a>
			<?php endif; ?>
			<?php if ( $d['url'] ) : ?>
				<a class="btn ghost" href="<?php echo esc_url( $d['url'] ); ?>"><?php esc_html_e( 'Co v čísle najdete', 'nasepravda' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>
