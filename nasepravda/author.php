<?php
/**
 * Profil autora: fotka, medailonek a seznam textů.
 * Fotku a medailonek autor vyplní v Uživatelé → Profil (pole „O mně“ a profilový obrázek).
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();
$np_author = get_queried_object();
?>
<div class="wrap">
	<header class="archive-head author-head">
		<?php echo get_avatar( $np_author->ID, 160, '', '', array( 'class' => 'author-photo', 'loading' => 'eager' ) ); ?>
		<div>
			<span class="kicker"><?php esc_html_e( 'Autor', 'nasepravda' ); ?></span>
			<h1><?php echo esc_html( $np_author->display_name ); ?></h1>
			<?php if ( $np_author->description ) : ?>
				<p class="archive-desc"><?php echo esc_html( $np_author->description ); ?></p>
			<?php endif; ?>
		</div>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="grid3">
			<?php
			while ( have_posts() ) :
				the_post();
				np_card( get_post(), 'card', array( 'level' => 'h2' ) );
			endwhile;
			?>
		</div>
		<?php
		the_posts_pagination( array(
			'prev_text' => __( '← Novější', 'nasepravda' ),
			'next_text' => __( 'Starší →', 'nasepravda' ),
		) );
		?>
	<?php endif; ?>
</div>
<?php
get_footer();
