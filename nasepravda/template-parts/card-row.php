<?php
/**
 * Řádková karta: čtvercový náhled vlevo, text vpravo.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$p = $args['post'];
?>
<article class="row-item">
	<a class="card-media" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo np_image( $p, 'np-thumb' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
	<div>
		<?php np_kicker( $p ); ?>
		<h3 class="card-title"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
		<div class="meta"><?php np_date( $p ); ?></div>
	</div>
</article>
