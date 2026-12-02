<?php
/**
 * Vyhledávací formulář.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;
$np_sid = wp_unique_id( 'np-s-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $np_sid ); ?>"><?php esc_html_e( 'Hledat v článcích', 'nasepravda' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $np_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Hledat v článcích…', 'nasepravda' ); ?>">
	<button type="submit" class="btn"><?php esc_html_e( 'Hledat', 'nasepravda' ); ?></button>
</form>
