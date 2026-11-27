<?php
/**
 * ThemiDev theme bootstrap.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

define( 'THEMIDEV_VERSION', '1.0.0' );
define( 'THEMIDEV_DIR', get_template_directory() );
define( 'THEMIDEV_URI', get_template_directory_uri() );

$themidev_includes = array(
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/header-assets.php',
	'inc/class-themidev-header-walker.php',
	'inc/template-tags.php',
	'inc/customizer.php',
	'inc/ads.php',
	'inc/post-options.php',
	'inc/code-library.php',
	'inc/snippet-single.php',
	'inc/blog.php',
	'inc/article.php',
	'inc/portfolio.php',
	'inc/case-study.php',
	'inc/footer.php',
);

foreach ( $themidev_includes as $themidev_file ) {
	require_once THEMIDEV_DIR . '/' . $themidev_file;
}
unset( $themidev_file, $themidev_includes );
