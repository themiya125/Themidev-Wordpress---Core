<?php
/**
 * Homepage. Used when Settings → Reading is set to a static front page
 * (and also for "latest posts" front pages).
 *
 * Each section lives in: template-parts/sections/{section}.php
 * Sections can be reordered or removed with the `themidev_front_sections` filter:
 *
 *     add_filter( 'themidev_front_sections', function ( $sections ) {
 *         return array_diff( $sections, array( 'faq' ) ); // remove the FAQ
 *     } );
 *
 * Note: <main id="main"> is opened in header.php and closed in footer.php.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

$themidev_sections = apply_filters(
	'themidev_front_sections',
	array(
		'hero',
		'stack',
		'services',
		'whys',
		'process',
		'work',
		'code-library',
		'blog',
		'testimonials',
		'faq',
	
	)
);

foreach ( (array) $themidev_sections as $themidev_section ) {
	$themidev_section = sanitize_key( $themidev_section );

	if ( ! $themidev_section ) {
		continue;
	}

	if ( locate_template( "template-parts/sections/{$themidev_section}.php" ) ) {
		get_template_part( 'template-parts/sections/' . $themidev_section );
	} elseif ( current_user_can( 'edit_theme_options' ) && defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		printf( '<!-- ThemiDev: missing section template-parts/sections/%s.php -->', esc_html( $themidev_section ) );
	}
}

get_footer();