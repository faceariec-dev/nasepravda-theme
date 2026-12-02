<?php
/**
 * Blok „Tištěné vydání“ na titulní straně: velká titulní strana aktuálního čísla, jeho obsah,
 * nákup a předplatné, pod tím obálky předchozích čísel.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$d = np_issue_data();
if ( ! $d['image'] && ! $d['title'] ) {
	return;
}
$issue    = $d['post'];
$previous = $issue ? get_posts( array(
	'post_type'      => 'np_issue',
	'posts_per_page' => 5,
	'post__not_in'   => array( $issue->ID ),
	'no_found_rows'  => true,
) ) : array();
$archive  = $issue ? get_post_type_archive_link( 'np_issue' ) : '';
?>
<section class="block print" aria-labelledby="np-print">
	<div class="wrap">
		<div class="sec-head">
			<h2 id="np-print"><?php esc_html_e( 'Tištěné vydání', 'nasepravda' ); ?></h2>
			<?php if ( $archive ) : ?><a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'Archiv čísel', 'nasepravda' ); ?>&nbsp;→</a><?php endif; ?>
		</div>
		<div class="print-grid">
			<a class="print-cover" href="<?php echo esc_url( $d['url'] ?: '#' ); ?>">
				<?php echo np_cover( $d['image'], $d['title'], 'large', '(max-width: 780px) 70vw, 380px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
			<div class="print-body">
				<span class="kicker">
					<?php echo esc_html( $d['number'] ? sprintf( /* translators: %s: issue number */ __( 'Číslo %s', 'nasepravda' ), $d['number'] ) : __( 'Nové číslo', 'nasepravda' ) ); ?>
					<?php if ( $d['date'] ) : ?> · <?php echo esc_html( sprintf( /* translators: %s: date */ __( 'vyšlo %s', 'nasepravda' ), $d['date'] ) ); ?><?php endif; ?>
				</span>
				<?php if ( $d['title'] ) : ?>
					<h3 class="print-title"><?php echo esc_html( $d['title'] ); ?></h3>
				<?php endif; ?>
				<?php if ( $issue && trim( $issue->post_content ) ) : ?>
					<div class="print-toc">
						<h4><?php esc_html_e( 'V tomto čísle', 'nasepravda' ); ?></h4>
						<?php echo wp_kses_post( apply_filters( 'the_content', $issue->post_content ) ); ?>
					</div>
				<?php else : ?>
					<p class="dek"><?php echo esc_html( $d['text'] ); ?></p>
				<?php endif; ?>
				<div class="btn-row">
					<?php if ( np_mod( 'np_subscribe_url' ) ) : ?>
						<a class="btn" href="<?php echo esc_url( np_mod( 'np_subscribe_url' ) ); ?>"><?php esc_html_e( 'Předplatit tištěnou verzi', 'nasepravda' ); ?></a>
					<?php endif; ?>
					<?php if ( $d['buy'] ) : ?>
						<a class="btn ghost" href="<?php echo esc_url( $d['buy'] ); ?>"><?php esc_html_e( 'Koupit toto číslo', 'nasepravda' ); ?></a>
					<?php endif; ?>
				</div>
				<?php if ( $previous ) : ?>
					<div class="print-prev">
						<h4><?php esc_html_e( 'Předchozí čísla', 'nasepravda' ); ?></h4>
						<ul>
							<?php foreach ( $previous as $p ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo np_cover( get_post_thumbnail_id( $p ), $p->post_excerpt, 'medium', '90px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( get_the_title( $p ) ); ?></span></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
