<?php
/**
 * Titulní strana.
 *
 * Pořadí bloků: titulní zpráva s novým číslem, nejnovější, Aktuálně, banner daru, Komentáře,
 * Tištěné vydání, Rozhovory, Videa, e-shop, Kultura + nejčtenější, Na levou míru, předplatné,
 * Cestujete s námi. Žádný článek se na stránce neopakuje.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Titulní zpráva: poslední připnutý článek, jinak nejnovější.
$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
$lead_q = $sticky
	? np_query( array( 'post__in' => $sticky, 'posts_per_page' => 1, 'orderby' => 'date' ) )
	: np_query( array( 'posts_per_page' => 1 ) );
$lead   = $lead_q->posts[0] ?? null;
$side   = np_query( array( 'posts_per_page' => 2 ) )->posts;
// Pás „Nejnovější“ jsou jen titulky, proto jeho články zůstávají k dispozici i pro bloky rubrik.
$latest = np_query( array( 'posts_per_page' => 6 ), true, false )->posts;

/**
 * Články rubriky pro blok titulní strany.
 */
$np_section = function ( $key, $count ) {
	$cat = np_section_cat( $key );
	if ( ! $cat ) {
		return array( null, array() );
	}
	return array(
		get_category( $cat ),
		np_query( array(
			'cat'            => $cat,
			'posts_per_page' => $count,
		) )->posts,
	);
};
?>

<div class="wrap">
	<?php if ( $lead ) : ?>
		<div class="hero">
			<?php np_card( $lead, 'lead' ); ?>
			<aside class="side-stack" aria-label="<?php esc_attr_e( 'Nové číslo a další zprávy', 'nasepravda' ); ?>">
				<?php np_issue_card(); ?>
				<?php foreach ( $side as $p ) : ?>
					<?php np_card( $p, 'side' ); ?>
				<?php endforeach; ?>
			</aside>
		</div>
	<?php else : ?>
		<p class="empty"><?php esc_html_e( 'Zatím tu nejsou žádné články.', 'nasepravda' ); ?></p>
	<?php endif; ?>

	<?php if ( $latest ) : ?>
		<section class="latest" aria-labelledby="np-latest">
			<h2 id="np-latest" class="latest-title"><?php esc_html_e( 'Nejnovější', 'nasepravda' ); ?></h2>
			<ol>
				<?php foreach ( $latest as $p ) : ?>
					<li>
						<?php np_date( $p, 'j. n. G:i' ); ?>
						<a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>
</div>

<?php
list( $cat, $posts ) = $np_section( 'news', 4 );
if ( $posts ) :
	?>
	<section class="block" aria-label="<?php echo esc_attr( $cat->name ); ?>">
		<div class="wrap">
			<?php np_section_head( $cat->name, get_category_link( $cat ), __( 'Všechny zprávy', 'nasepravda' ) ); ?>
			<div class="grid4">
				<?php foreach ( $posts as $p ) : ?>
					<?php np_card( $p ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<div class="wrap"><?php np_donate_banner( 'home' ); ?></div>

<?php
list( $cat, $posts ) = $np_section( 'opinion', 3 );
if ( $posts ) :
	?>
	<section class="block" aria-label="<?php echo esc_attr( $cat->name ); ?>">
		<div class="wrap">
			<?php np_section_head( $cat->name, get_category_link( $cat ), __( 'Všechny komentáře', 'nasepravda' ) ); ?>
			<div class="opinions">
				<?php foreach ( $posts as $p ) : ?>
					<?php np_card( $p, 'opinion' ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/print-block' ); ?>

<?php
list( $cat, $posts ) = $np_section( 'interviews', 4 );
if ( $posts ) :
	$main = array_shift( $posts );
	?>
	<section class="block" aria-label="<?php echo esc_attr( $cat->name ); ?>">
		<div class="wrap">
			<?php np_section_head( $cat->name, get_category_link( $cat ), __( 'Všechny rozhovory', 'nasepravda' ) ); ?>
			<div class="interviews">
				<?php np_card( $main, 'interview' ); ?>
				<?php if ( $posts ) : ?>
					<div class="row-list">
						<?php foreach ( $posts as $p ) : ?>
							<?php np_card( $p, 'row' ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php np_video_block(); ?>

<?php np_eshop_promo(); ?>

<?php list( $cat, $posts ) = $np_section( 'culture', 6 ); ?>
<section class="block">
	<div class="wrap split">
		<div>
			<?php if ( $posts ) : ?>
				<?php np_section_head( $cat->name, get_category_link( $cat ) ); ?>
				<div class="grid3">
					<?php foreach ( $posts as $p ) : ?>
						<?php np_card( $p ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php np_popular_box( 5 ); ?>
	</div>
</section>

<?php
list( $cat, $posts ) = $np_section( 'left', 4 );
if ( $posts ) :
	?>
	<section class="block" aria-label="<?php echo esc_attr( $cat->name ); ?>">
		<div class="wrap">
			<?php np_section_head( $cat->name, get_category_link( $cat ) ); ?>
			<div class="grid4">
				<?php foreach ( $posts as $p ) : ?>
					<?php np_card( $p ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/subscribe-band' ); ?>

<?php
list( $cat, $posts ) = $np_section( 'travel', 3 );
if ( $posts ) :
	?>
	<section class="block" aria-label="<?php echo esc_attr( $cat->name ); ?>">
		<div class="wrap">
			<?php np_section_head( $cat->name, get_category_link( $cat ), __( 'Všechny zájezdy', 'nasepravda' ) ); ?>
			<div class="grid3">
				<?php foreach ( $posts as $p ) : ?>
					<?php np_card( $p, 'card', array( 'excerpt' => true ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
