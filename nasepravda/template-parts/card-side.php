<?php
/**
 * Textová karta bez obrázku (vedle titulní zprávy).
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$p = $args['post'];
?>
<article class="side-item">
	<?php np_kicker( $p ); ?>
	<h3 class="card-title"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
	<div class="meta"><?php np_byline( $p ); ?><span aria-hidden="true">·</span><?php np_date( $p, 'j. n.' ); ?></div>
</article>
