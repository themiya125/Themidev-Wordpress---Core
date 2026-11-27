<?php
/**
 * Header assets: Sora font, header CSS and header JS.
 * Files live in: assets/css/header.css and assets/js/header.js
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

function themidev_header_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	// Sora (logo, badge, CTA). Inter + JetBrains Mono already come from inc/enqueue.php.
	wp_enqueue_style(
		'themidev-header-font',
		'https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&display=swap',
		array(),
		null
	);

	$css = '/assets/css/header.css';
	if ( file_exists( $dir . $css ) ) {
		wp_enqueue_style(
			'themidev-header',
			$uri . $css,
			array( 'themidev-main', 'themidev-header-font' ), // loads after main.css so it wins.
			filemtime( $dir . $css )
		);
	}

	$js = '/assets/js/header.js';
	if ( file_exists( $dir . $js ) ) {
		wp_enqueue_script(
			'themidev-header',
			$uri . $js,
			array(),
			filemtime( $dir . $js ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'themidev_header_assets', 20 );
