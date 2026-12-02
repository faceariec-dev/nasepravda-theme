<?php
/**
 * Patička webu.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="f-top">
			<div>
				<div class="f-logo">Naše <span>pravda</span></div>
				<p>
					<?php echo esc_html( rtrim( get_bloginfo( 'description' ), '.' ) ); ?>.
					<?php if ( np_mod( 'np_publisher' ) ) : ?>
						<?php /* translators: %s: publisher */ printf( esc_html__( 'Vydává %s', 'nasepravda' ), esc_html( np_mod( 'np_publisher' ) ) ); ?>
					<?php endif; ?>
				</p>
			</div>
			<div>
				<h2 class="f-title"><?php esc_html_e( 'Rubriky', 'nasepravda' ); ?></h2>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'np_menu_fallback',
				) );
				?>
			</div>
			<div>
				<h2 class="f-title"><?php esc_html_e( 'Čtenářům', 'nasepravda' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
					) );
				} else {
					echo '<ul>';
					if ( np_mod( 'np_subscribe_url' ) ) {
						printf( '<li><a href="%s">%s</a></li>', esc_url( np_mod( 'np_subscribe_url' ) ), esc_html__( 'Předplatné', 'nasepravda' ) );
					}
					if ( np_mod( 'np_eshop_url' ) ) {
						printf( '<li><a href="%s">%s</a></li>', esc_url( np_mod( 'np_eshop_url' ) ), esc_html__( 'E-shop', 'nasepravda' ) );
					}
					if ( np_mod( 'np_donate_url' ) ) {
						printf( '<li><a href="%s">%s</a></li>', esc_url( np_mod( 'np_donate_url' ) ), esc_html__( 'Podpořte nás', 'nasepravda' ) );
					}
					if ( np_current_issue() ) {
						printf( '<li><a href="%s">%s</a></li>', esc_url( get_post_type_archive_link( 'np_issue' ) ), esc_html__( 'Archiv tištěných čísel', 'nasepravda' ) );
					}
					printf( '<li><a href="%s">%s</a></li>', esc_url( get_bloginfo( 'rss2_url' ) ), esc_html__( 'RSS', 'nasepravda' ) );
					echo '</ul>';
				}
				?>
			</div>
			<div>
				<h2 class="f-title"><?php esc_html_e( 'Redakce', 'nasepravda' ); ?></h2>
				<ul>
					<?php if ( np_mod( 'np_email' ) ) : ?>
						<li><a href="mailto:<?php echo esc_attr( antispambot( np_mod( 'np_email' ) ) ); ?>"><?php echo esc_html( antispambot( np_mod( 'np_email' ) ) ); ?></a></li>
					<?php endif; ?>
					<?php foreach ( np_social_links() as $link ) : ?>
						<li><?php echo $link; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in np_social_links(). ?></li>
					<?php endforeach; ?>
					<?php $np_about = get_page_by_path( 'o-nas' ); ?>
					<?php if ( $np_about ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $np_about ) ); ?>"><?php esc_html_e( 'O nás', 'nasepravda' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
		<div class="f-bottom">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?><?php echo np_mod( 'np_publisher' ) ? ' · ' . esc_html__( 'Vydavatel', 'nasepravda' ) . ' ' . esc_html( np_mod( 'np_publisher' ) ) : ''; ?></span>
			<span class="f-legal">
				<?php if ( np_mod( 'np_ico' ) ) : ?>
					<span><?php echo esc_html( sprintf( /* translators: %s: company ID */ __( 'IČO %s', 'nasepravda' ), np_mod( 'np_ico' ) ) ); ?></span>
				<?php endif; ?>
				<?php if ( get_privacy_policy_url() ) : ?>
					<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Ochrana osobních údajů', 'nasepravda' ); ?></a>
				<?php endif; ?>
				<span><?php esc_html_e( 'Všechna práva vyhrazena', 'nasepravda' ); ?></span>
			</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
