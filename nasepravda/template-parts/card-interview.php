<?php
/**
 * Hlavní rozhovor: velká fotka a titulek jako citace.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$p = $args['post'];
?>
<article class="iv-main">
	<a class="card-media" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo np_image( $p, 'np-lead' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
	<h3 class="quote"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
	<div class="meta"><?php np_byline( $p ); ?><span aria-hidden="true">·</span><?php np_date( $p ); ?></div>
</article>
