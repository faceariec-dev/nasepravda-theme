<?php
/**
 * Karta komentáře: iniciály autora, jméno, titulek kurzívou.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$p = $args['post'];
$b = np_get_byline( $p );
?>
<article class="op">
	<div class="who">
		<div class="avatar" aria-hidden="true"><?php echo esc_html( np_initials( $b['name'] ) ); ?></div>
		<div><b><?php echo esc_html( $b['name'] ); ?></b><?php if ( $b['role'] ) : ?><span><?php echo esc_html( $b['role'] ); ?></span><?php endif; ?></div>
	</div>
	<h3 class="op-title"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
	<div class="meta"><?php np_date( $p ); ?><span aria-hidden="true">·</span><span><?php echo esc_html( np_minutes_label( np_reading_time( $p ) ) ); ?></span></div>
</article>
