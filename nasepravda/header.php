<?php
/**
 * Hlavička webu.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$issue = np_issue_data()['number'];
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#obsah"><?php esc_html_e( 'Přeskočit na obsah', 'nasepravda' ); ?></a>

<div class="topbar">
	<div class="wrap">
		<div class="topbar-date">
			<?php echo esc_html( np_today() ); ?>
			<?php if ( $issue ) : ?>
				· <?php printf( /* translators: %s: issue number */ esc_html__( 'Číslo %s v prodeji', 'nasepravda' ), '<b>' . esc_html( $issue ) . '</b>' ); ?>
			<?php endif; ?>
		</div>
		<?php
		if ( has_nav_menu( 'top' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'top',
				'container'      => 'nav',
				'container_class' => 'topbar-nav',
				'container_aria_label' => __( 'Odkazy', 'nasepravda' ),
				'depth'          => 1,
			) );
		} else {
			$links = np_social_links();
			if ( get_post_type_archive_link( 'np_issue' ) && np_current_issue() ) {
				array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( get_post_type_archive_link( 'np_issue' ) ), esc_html__( 'Archiv čísel', 'nasepravda' ) ) );
			}
			if ( np_mod( 'np_donate_url' ) ) {
				array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( np_mod( 'np_donate_url' ) ), esc_html__( 'Podpořte nás', 'nasepravda' ) ) );
			}
			if ( $links ) {
				echo '<nav class="topbar-nav" aria-label="' . esc_attr__( 'Odkazy', 'nasepravda' ) . '">' . implode( '', $links ) . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
			}
		}
		?>
	</div>
</div>

<header class="masthead">
	<div class="wrap">
		<div class="mh-left"><?php bloginfo( 'description' ); ?></div>
		<?php np_logo( is_front_page() ? 'h1' : 'div' ); ?>
		<div class="mh-right">
			<details class="search-toggle">
				<summary class="icon-btn" aria-label="<?php esc_attr_e( 'Hledat', 'nasepravda' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
				</summary>
				<div class="search-pop"><?php get_search_form(); ?></div>
			</details>
			<?php if ( np_mod( 'np_eshop_url' ) ) : ?>
				<a class="btn ghost btn-eshop" href="<?php echo esc_url( np_mod( 'np_eshop_url' ) ); ?>"><?php esc_html_e( 'E-shop', 'nasepravda' ); ?></a>
			<?php endif; ?>
			<?php if ( np_mod( 'np_subscribe_url' ) ) : ?>
				<a class="btn" href="<?php echo esc_url( np_mod( 'np_subscribe_url' ) ); ?>"><?php esc_html_e( 'Předplatit', 'nasepravda' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>

<nav class="mainnav" aria-label="<?php esc_attr_e( 'Rubriky', 'nasepravda' ); ?>">
	<div class="wrap">
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'depth'          => 1,
			'fallback_cb'    => 'np_menu_fallback',
		) );
		?>
	</div>
</nav>

<main id="obsah">
