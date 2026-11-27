<?php
/**
 * Scripts and styles.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end assets.
 */
function themidev_enqueue_assets() {
	wp_enqueue_style(
		'themidev-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'themidev-main',
		THEMIDEV_URI . '/assets/css/main.css',
		array(),
		filemtime( THEMIDEV_DIR . '/assets/css/main.css' )
	);

	wp_enqueue_script(
		'themidev-main',
		THEMIDEV_URI . '/assets/js/main.js',
		array(),
		filemtime( THEMIDEV_DIR . '/assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'themidev-main',
		'themidevData',
		array(
			'copied' => __( 'Copied!', 'themidev' ),
			'copy'   => __( 'Copy', 'themidev' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'themidev_enqueue_assets' );

/**
 * Preconnect for Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function themidev_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'themidev_resource_hints', 10, 2 );
