<?php
/**
 * Statická stránka (Kontakt, Předplatné…).
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="wrap">
		<article <?php post_class( 'article page-article' ); ?>>
			<header class="article-head">
				<h1 class="article-title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="article-figure"><?php the_post_thumbnail( 'np-lead', array( 'loading' => 'eager' ) ); ?></figure>
			<?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
		</article>
	</div>
	<?php
endwhile;

get_footer();
