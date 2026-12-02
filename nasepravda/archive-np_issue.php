<?php
/**
 * Archiv tištěných čísel.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="wrap">
	<header class="archive-head">
		<span class="kicker"><?php esc_html_e( 'Tištěné vydání', 'nasepravda' ); ?></span>
		<h1><?php esc_html_e( 'Archiv čísel', 'nasepravda' ); ?></h1>
		<p class="archive-desc"><?php esc_html_e( 'Titulní strany a obsah všech čísel týdeníku Naše pravda.', 'nasepravda' ); ?></p>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="issues-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article class="issue-tile">
					<a href="<?php the_permalink(); ?>" class="issue-tile-cover"><?php echo np_cover( get_post_thumbnail_id(), get_the_excerpt(), 'medium_large', '(max-width: 520px) 50vw, 220px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					<span class="kicker"><?php echo esc_html( get_the_date( 'j. n. Y' ) ); ?></span>
					<h2 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php if ( has_excerpt() ) : ?><p class="dek"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
				</article>
			<?php endwhile; ?>
		</div>
		<?php
		the_posts_pagination( array(
			'prev_text' => __( '← Novější', 'nasepravda' ),
			'next_text' => __( 'Starší →', 'nasepravda' ),
		) );
		?>
	<?php else : ?>
		<p class="empty"><?php esc_html_e( 'Zatím tu nejsou žádná čísla.', 'nasepravda' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
