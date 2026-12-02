<?php
/**
 * Naše pravda – funkce šablony.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

define( 'NP_VERSION', '1.0.0' );
define( 'NP_DIR', get_template_directory() );
define( 'NP_URI', get_template_directory_uri() );

require NP_DIR . '/inc/setup.php';
require NP_DIR . '/inc/cleanup.php';
require NP_DIR . '/inc/customizer.php';
require NP_DIR . '/inc/template-tags.php';
require NP_DIR . '/inc/byline.php';
require NP_DIR . '/inc/popular.php';
require NP_DIR . '/inc/seo.php';
require NP_DIR . '/inc/content.php';
require NP_DIR . '/inc/issues.php';
require NP_DIR . '/inc/promo.php';
require NP_DIR . '/inc/video.php';
require NP_DIR . '/inc/media.php';
