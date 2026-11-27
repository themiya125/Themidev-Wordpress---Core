<?php
/**
 * Single blog post / tutorial (single.php):
 * - Page assets and body classes
 * - Editor block styles: Tip (from snippet-single.php), Watch out, Summary box,
 *   Checklist, Lead paragraph
 * - Author social links helper
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Extra block styles for tutorial content.
 */
function themidev_article_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	$styles = array(
		'core/group'     => array(
			'td-warning' => __( 'Watch out', 'themidev' ),
			'td-summary' => __( 'Summary box', 'themidev' ),
		),
		'core/list'      => array(
			'td-checklist' => __( 'Checklist', 'themidev' ),
		),
		'core/paragraph' => array(
			'td-lead' => __( 'Lead (intro)', 'themidev' ),
		),
	);

	foreach ( $styles as $block => $list ) {
		foreach ( $list as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'themidev_article_block_styles' );

/**
 * Body classes (shares the Code Library design tokens).
 *
 * @param array $classes Classes.
 * @return array
 */
function themidev_article_body_class( $classes ) {
	if ( is_singular( 'post' ) ) {
		$classes[] = 'page-code-library';
		$classes[] = 'page-article';
	}
	return $classes;
}
add_filter( 'body_class', 'themidev_article_body_class' );

/**
 * Author links for the author box: website + Customizer socials + hire link.
 *
 * @param int $user_id Author ID.
 * @return array List of [ url, label, is_cta ].
 */
function themidev_article_author_links( $user_id ) {
	$links = array();

	$site = get_the_author_meta( 'user_url', $user_id );
	if ( $site ) {
		$links[] = array( $site, __( 'Website', 'themidev' ), false );
	}

	foreach ( array(
		'github'   => 'GitHub',
		'linkedin' => 'LinkedIn',
		'x'        => 'X',
	) as $key => $label ) {
		$url = get_theme_mod( 'themidev_social_' . $key, '' );
		if ( $url ) {
			$links[] = array( $url, $label, false );
		}
	}

	$hire = themidev_mod( 'themidev_cta_btn_url' );
	$links[] = array( $hire ? $hire : home_url( '/#contact' ), __( 'Hire me →', 'themidev' ), true );

	return apply_filters( 'themidev_article_author_links', $links, $user_id );
}

/**
 * Assets for single posts.
 */
function themidev_article_assets() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	wp_enqueue_style( 'themidev-font-sora', 'https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'themidev-code-library', THEMIDEV_URI . '/assets/css/code-library.css', array( 'themidev-main' ), filemtime( THEMIDEV_DIR . '/assets/css/code-library.css' ) );
	wp_enqueue_style( 'themidev-posts', THEMIDEV_URI . '/assets/css/posts.css', array( 'themidev-code-library' ), filemtime( THEMIDEV_DIR . '/assets/css/posts.css' ) );
	wp_enqueue_style( 'themidev-comments', THEMIDEV_URI . '/assets/css/comments.css', array( 'themidev-code-library' ), filemtime( THEMIDEV_DIR . '/assets/css/comments.css' ) );
	wp_enqueue_style( 'themidev-article', THEMIDEV_URI . '/assets/css/article.css', array( 'themidev-posts', 'themidev-comments' ), filemtime( THEMIDEV_DIR . '/assets/css/article.css' ) );

	themidev_register_highlighter();

	wp_enqueue_script(
		'themidev-article',
		THEMIDEV_URI . '/assets/js/article.js',
		array( 'themidev-highlight' ),
		filemtime( THEMIDEV_DIR . '/assets/js/article.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'themidev-article',
		'themidevArticle',
		array(
			'i18n' => array(
				'copy'     => __( 'Copy', 'themidev' ),
				'copied'   => __( 'Copied!', 'themidev' ),
				'copyFail' => __( 'Copy failed', 'themidev' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'themidev_article_assets', 20 );
