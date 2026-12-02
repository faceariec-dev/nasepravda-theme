<?php
/**
 * Titulní zpráva: velký obrázek 16:9, velký titulek a perex.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$p   = $args['post'];
?>
<article class="lead">
	<a class="card-media" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo np_image( $p, 'np-lead', array( 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
	<?php np_kicker( $p ); ?>
	<h2 class="lead-title"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h2>
	<p class="dek"><?php echo esc_html( get_the_excerpt( $p ) ); ?></p>
	<div class="meta"><?php np_byline( $p ); ?><span aria-hidden="true">·</span><?php np_date( $p ); ?><span aria-hidden="true">·</span><span><?php echo esc_html( np_minutes_label( np_reading_time( $p ) ) ); ?></span></div>
</article>
