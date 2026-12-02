<?php
/**
 * Standardní karta: obrázek 3:2, rubrika, titulek, podpis a datum.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$p     = $args['post'];
$level = $args['level'] ?? 'h3';
$dek   = ! empty( $args['excerpt'] );
?>
<article class="card">
	<a class="card-media" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo np_image( $p, 'np-card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
	<?php np_kicker( $p ); ?>
	<<?php echo tag_escape( $level ); ?> class="card-title"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></<?php echo tag_escape( $level ); ?>>
	<?php if ( $dek ) : ?>
		<p class="dek"><?php echo esc_html( get_the_excerpt( $p ) ); ?></p>
	<?php endif; ?>
	<div class="meta"><?php np_byline( $p ); ?><span aria-hidden="true">·</span><?php np_date( $p ); ?></div>
</article>
