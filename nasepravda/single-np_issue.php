<?php
/**
 * Detail tištěného čísla: titulní strana, obsah, nákup.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$np_buy = get_post_meta( get_the_ID(), 'np_buy_url', true );
	?>
	<div class="wrap">
		<article class="issue-single">
			<a class="print-cover" href="<?php echo esc_url( (string) wp_get_attachment_image_url( get_post_thumbnail_id(), 'full' ) ); ?>">
				<?php echo np_cover( get_post_thumbnail_id(), get_the_excerpt(), 'large', '(max-width: 780px) 90vw, 460px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
			<div class="print-body">
				<nav class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Titulní strana', 'nasepravda' ); ?></a> <span aria-hidden="true">›</span> <a href="<?php echo esc_url( get_post_type_archive_link( 'np_issue' ) ); ?>"><?php esc_html_e( 'Archiv čísel', 'nasepravda' ); ?></a></nav>
				<h1 class="article-title"><?php echo esc_html( sprintf( /* translators: %s: issue number */ __( 'Číslo %s', 'nasepravda' ), get_the_title() ) ); ?></h1>
				<div class="meta"><?php echo esc_html( sprintf( /* translators: %s: date */ __( 'Vyšlo %s', 'nasepravda' ), get_the_date( 'j. n. Y' ) ) ); ?></div>
				<?php if ( has_excerpt() ) : ?><p class="article-dek"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
				<div class="print-toc entry-content"><?php the_content(); ?></div>
				<div class="btn-row">
					<?php if ( np_mod( 'np_subscribe_url' ) ) : ?>
						<a class="btn" href="<?php echo esc_url( np_mod( 'np_subscribe_url' ) ); ?>"><?php esc_html_e( 'Předplatit tištěnou verzi', 'nasepravda' ); ?></a>
					<?php endif; ?>
					<?php if ( $np_buy ) : ?>
						<a class="btn ghost" href="<?php echo esc_url( $np_buy ); ?>"><?php esc_html_e( 'Koupit toto číslo', 'nasepravda' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</article>
	</div>
	<?php
endwhile;

get_footer();
