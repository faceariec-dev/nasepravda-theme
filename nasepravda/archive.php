<?php
/**
 * Výpis rubriky, štítku, autora nebo data.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="wrap">
	<header class="archive-head">
		<?php if ( is_category() && get_queried_object()->parent ) : ?>
			<?php $np_parent = get_category( get_queried_object()->parent ); ?>
			<a class="kicker" href="<?php echo esc_url( get_category_link( $np_parent ) ); ?>"><?php echo esc_html( $np_parent->name ); ?></a>
		<?php endif; ?>
		<h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php the_archive_description( '<div class="archive-desc">', '</div>' ); ?>
		<?php
		if ( is_category() ) {
			$np_children = get_categories( array( 'parent' => get_queried_object_id() ) );
			if ( $np_children ) {
				echo '<nav class="subcats" aria-label="' . esc_attr__( 'Podrubriky', 'nasepravda' ) . '">';
				foreach ( $np_children as $c ) {
					printf( '<a href="%s">%s</a>', esc_url( get_category_link( $c ) ), esc_html( $c->name ) );
				}
				echo '</nav>';
			}
		}
		?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="archive-layout">
			<div>
				<?php
				$np_i = 0;
				while ( have_posts() ) :
					the_post();
					if ( 0 === $np_i && ! is_paged() ) {
						echo '<div class="archive-lead">';
						np_card( get_post(), 'lead' );
						echo '</div><div class="grid3">';
					} elseif ( 0 === $np_i ) {
						echo '<div class="grid3">';
						np_card( get_post(), 'card', array( 'level' => 'h2' ) );
					} else {
						np_card( get_post(), 'card', array( 'level' => 'h2' ) );
					}
					++$np_i;
				endwhile;
				echo '</div>';

				the_posts_pagination( array(
					'mid_size'  => 1,
					'prev_text' => __( '← Novější', 'nasepravda' ),
					'next_text' => __( 'Starší →', 'nasepravda' ),
				) );
				?>
			</div>
			<?php np_popular_box( 5 ); ?>
		</div>
	<?php else : ?>
		<p class="empty"><?php esc_html_e( 'V této rubrice zatím nejsou žádné články.', 'nasepravda' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
