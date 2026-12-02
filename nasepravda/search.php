<?php
/**
 * Výsledky vyhledávání.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();
global $wp_query;
?>
<div class="wrap">
	<header class="archive-head">
		<span class="kicker"><?php esc_html_e( 'Hledání', 'nasepravda' ); ?></span>
		<h1><?php echo esc_html( sprintf( /* translators: %s: search query */ __( 'Výsledky pro „%s“', 'nasepravda' ), get_search_query( false ) ) ); ?></h1>
		<p class="archive-desc"><?php echo esc_html( sprintf( /* translators: %d: count */ _n( 'Nalezen %d článek', 'Nalezeno %d článků', (int) $wp_query->found_posts, 'nasepravda' ), (int) $wp_query->found_posts ) ); ?></p>
		<div class="search-big"><?php get_search_form(); ?></div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="search-list">
			<?php
			while ( have_posts() ) :
				the_post();
				np_card( get_post(), 'row' );
			endwhile;
			?>
		</div>
		<?php
		the_posts_pagination( array(
			'mid_size'  => 1,
			'prev_text' => __( '← Předchozí', 'nasepravda' ),
			'next_text' => __( 'Další →', 'nasepravda' ),
		) );
		?>
	<?php else : ?>
		<p class="empty"><?php esc_html_e( 'Nic jsme nenašli. Zkuste jiné slovo nebo kratší dotaz.', 'nasepravda' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
