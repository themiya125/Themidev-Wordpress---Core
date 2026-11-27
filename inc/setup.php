<?php
/**
 * Theme setup: supports, menus, image sizes, widget areas.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function themidev_setup() {
	load_theme_textdomain( 'themidev', THEMIDEV_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'themidev' ),
			'footer'  => __( 'Footer Menu', 'themidev' ),
		)
	);

	add_image_size( 'themidev-card', 640, 400, true );
	add_image_size( 'themidev-hero', 1300, 650, true );
}
add_action( 'after_setup_theme', 'themidev_setup' );

/**
 * Content width for embeds.
 */
function themidev_content_width() {
	$GLOBALS['content_width'] = 780;
}
add_action( 'after_setup_theme', 'themidev_content_width', 0 );

/**
 * General widget areas (ad slots are registered in inc/ads.php).
 */
function themidev_widgets_init() {
	register_sidebar(
		array(
			'id'            => 'sidebar-blog',
			'name'          => __( 'Blog Sidebar', 'themidev' ),
			'description'   => __( 'Shown beside blog posts and the blog archive.', 'themidev' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget__title">',
			'after_title'   => '</h3>',
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number */
				'name'          => sprintf( __( 'Footer Column %d', 'themidev' ), $i ),
				'id'            => 'footer-' . $i,
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h4 class="widget__title">',
				'after_title'   => '</h4>',
			)
		);
	}
}
add_action( 'widgets_init', 'themidev_widgets_init' );

/**
 * Is the ThemiDev Core plugin providing a post type?
 *
 * @param string $type Post type slug.
 * @return bool
 */
function themidev_has_type( $type ) {
	return post_type_exists( $type );
}

/**
 * Shorter, cleaner excerpts.
 */
add_filter( 'excerpt_length', fn() => 22 );
add_filter( 'excerpt_more', fn() => '&hellip;' );

/**
 * Body classes for styling hooks.
 *
 * @param array $classes Classes.
 * @return array
 */
function themidev_body_classes( $classes ) {
	if ( is_singular( 'post' ) && is_active_sidebar( 'sidebar-blog' ) ) {
		$classes[] = 'has-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'themidev_body_classes' );

// Archive queries live with their features: inc/code-library.php (snippets),
// inc/portfolio.php (projects) and inc/blog.php (posts).
