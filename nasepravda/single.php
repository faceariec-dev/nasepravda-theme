<?php
/**
 * Článek.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$np_cat = np_primary_cat();
	$np_by  = np_get_byline();
	?>
	<div class="wrap">
		<article <?php post_class( 'article' ); ?>>
			<header class="article-head">
				<?php np_breadcrumbs(); ?>
				<?php echo np_type_badge() ? '<div class="kick-row">' . np_type_badge() . '</div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h1 class="article-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="article-dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<div class="article-meta">
					<div class="who">
						<div class="avatar" aria-hidden="true"><?php echo esc_html( np_initials( $np_by['name'] ) ); ?></div>
						<div>
							<?php np_byline(); ?>
							<?php if ( $np_by['role'] ) : ?><span class="role"><?php echo esc_html( $np_by['role'] ); ?></span><?php endif; ?>
							<div class="meta">
								<?php np_date( null, 'j. n. Y, G:i' ); ?>
								<?php if ( get_the_modified_time( 'U' ) - get_the_time( 'U' ) > HOUR_IN_SECONDS ) : ?>
									<span aria-hidden="true">·</span><span><?php esc_html_e( 'aktualizováno', 'nasepravda' ); ?> <time datetime="<?php echo esc_attr( get_the_modified_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_modified_date( 'j. n. G:i' ) ); ?></time></span>
								<?php endif; ?>
								<span aria-hidden="true">·</span><span><?php echo esc_html( np_minutes_label( np_reading_time() ) ); ?></span>
							</div>
						</div>
					</div>
					<?php np_share_buttons(); ?>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="article-figure">
					<?php the_post_thumbnail( 'np-lead', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1020px) 100vw, 820px' ) ); ?>
					<?php np_figure_caption(); ?>
				</figure>
			<?php endif; ?>

			<div class="article-layout">
				<div class="article-body">
					<div class="entry-content">
						<?php
						the_content();
						wp_link_pages( array(
							'before' => '<nav class="page-links">' . esc_html__( 'Strany:', 'nasepravda' ),
							'after'  => '</nav>',
						) );
						?>
					</div>

					<footer class="article-foot">
						<?php the_tags( '<div class="tags"><span class="share-label">' . esc_html__( 'Témata', 'nasepravda' ) . '</span>', '', '</div>' ); ?>
						<?php np_share_buttons(); ?>
					</footer>

					<?php np_donate_banner( 'article' ); ?>
					<?php get_template_part( 'template-parts/issue-card' ); ?>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>

				<aside class="article-side" aria-label="<?php esc_attr_e( 'Další čtení', 'nasepravda' ); ?>">
					<div class="sticky-side">
						<?php np_popular_box( 5 ); ?>
						<?php if ( is_active_sidebar( 'article-sidebar' ) ) : ?>
							<?php dynamic_sidebar( 'article-sidebar' ); ?>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</article>
	</div>

	<?php
	// Související články ze stejné rubriky.
	np_mark_shown( get_the_ID() );
	$np_rel = np_query( array(
		'posts_per_page' => 4,
		'cat'            => $np_cat ? $np_cat->term_id : 0,
	) )->posts;
	if ( $np_rel ) :
		?>
		<section class="block related" aria-labelledby="np-related">
			<div class="wrap">
				<div class="sec-head"><h2 id="np-related"><?php echo $np_cat ? esc_html( sprintf( /* translators: %s: category */ __( 'Další z rubriky %s', 'nasepravda' ), $np_cat->name ) ) : esc_html__( 'Další články', 'nasepravda' ); ?></h2></div>
				<div class="grid4">
					<?php foreach ( $np_rel as $p ) : ?>
						<?php np_card( $p ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/subscribe-band' ); ?>
	<?php
endwhile;

get_footer();
