<?php
/**
 * Stránka nenalezena.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="wrap">
	<header class="archive-head">
		<span class="kicker">404</span>
		<h1><?php esc_html_e( 'Tahle stránka neexistuje', 'nasepravda' ); ?></h1>
		<p class="archive-desc"><?php esc_html_e( 'Článek mohl být přesunut, nebo je v odkazu překlep. Zkuste vyhledávání, nebo si přečtěte nejnovější zprávy.', 'nasepravda' ); ?></p>
		<div class="search-big"><?php get_search_form(); ?></div>
	</header>
	<div class="grid4">
		<?php foreach ( np_query( array( 'posts_per_page' => 4 ) )->posts as $p ) : ?>
			<?php np_card( $p ); ?>
		<?php endforeach; ?>
	</div>
</div>
<?php
get_footer();
