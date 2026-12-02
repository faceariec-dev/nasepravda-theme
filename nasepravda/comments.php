<?php
/**
 * Diskuse pod článkem.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title"><?php echo esc_html( sprintf( /* translators: %d: count */ _n( '%d komentář', '%d komentářů', get_comments_number(), 'nasepravda' ), get_comments_number() ) ); ?></h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form( array( 'title_reply' => __( 'Přidat komentář', 'nasepravda' ) ) ); ?>
</section>
