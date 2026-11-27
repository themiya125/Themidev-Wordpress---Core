<?php
/**
 * Front page helpers.
 *
 * themidev_section_notice() explains why a dynamic homepage section is hidden.
 * Only logged-in users who can edit posts see it; visitors see nothing.
 * Turn the notices off with: add_filter( 'themidev_show_section_notices', '__return_false' );
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'themidev_section_notice' ) ) {
	/**
	 * Print an admin-only notice in place of a hidden section.
	 *
	 * @param string $section Section name, e.g. "Code library".
	 * @param string $message Why it is hidden and how to fix it (plain text).
	 */
	function themidev_section_notice( $section, $message ) {
		if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		if ( ! apply_filters( 'themidev_show_section_notices', true ) ) {
			return;
		}
		printf(
			'<div class="container" style="margin:24px auto"><div role="note" style="padding:16px 20px;border:2px dashed #FF6A1A;border-radius:14px;background:#FFF1E8;color:#14110F;font:15px/1.6 system-ui,sans-serif">'
			. '<strong>%1$s</strong> %2$s<br><small style="color:#8A817B">%3$s</small></div></div>',
			esc_html(
				sprintf(
					/* translators: %s: section name */
					__( '"%s" section is hidden:', 'themidev' ),
					$section
				)
			),
			esc_html( $message ),
			esc_html__( 'Only logged-in editors see this message. Visitors see nothing.', 'themidev' )
		);
	}
}

if ( ! function_exists( 'themidev_reading_time' ) ) {
	/**
	 * Estimated reading time in minutes (minimum 1).
	 * Change the speed with the `themidev_words_per_minute` filter (default 200).
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function themidev_reading_time( $post_id ) {
		$content = (string) get_post_field( 'post_content', $post_id );
		$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
		$wpm     = max( 50, absint( apply_filters( 'themidev_words_per_minute', 200 ) ) );
		return max( 1, (int) ceil( $words / $wpm ) );
	}
}

if ( ! function_exists( 'themidev_primary_category' ) ) {
	/**
	 * First category of a post, skipping the default "Uncategorized" when possible.
	 *
	 * @param int $post_id Post ID.
	 * @return WP_Term|null
	 */
	function themidev_primary_category( $post_id ) {
		$cats = get_the_category( $post_id );
		if ( ! $cats ) {
			return null;
		}
		$default = (int) get_option( 'default_category' );
		foreach ( $cats as $cat ) {
			if ( (int) $cat->term_id !== $default ) {
				return $cat;
			}
		}
		return $cats[0];
	}
}

if ( ! function_exists( 'themidev_blog_url' ) ) {
	/**
	 * URL of the blog listing (Settings → Reading → Posts page), with sensible fallbacks.
	 *
	 * @return string
	 */
	function themidev_blog_url() {
		$page_id = (int) get_option( 'page_for_posts' );
		if ( $page_id ) {
			return get_permalink( $page_id );
		}
		if ( 'posts' === get_option( 'show_on_front' ) ) {
			return home_url( '/' );
		}
		return home_url( '/blog/' );
	}
}
