<?php
/**
 * Blog / Tutorials listing engine (index.php design):
 * - Which views use the Tutorials layout
 * - ?q= search inside the blog / category / tag pages
 * - Featured "Editor's pick" (latest sticky post, else newest post)
 * - Post view counter + "Most popular" list
 * - Listing ad slots
 * - Page assets
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key for post views.
 */
const THEMIDEV_VIEWS_KEY = 'themidev_views';

/**
 * Is the current request a blog listing view?
 *
 * @param WP_Query|null $query Query (defaults to main query).
 * @return bool
 */
function themidev_is_blog_listing( $query = null ) {
	$query = $query ? $query : $GLOBALS['wp_query'];
	if ( ! $query instanceof WP_Query ) {
		return false;
	}
	if ( $query->is_home() && 'page' === get_option( 'show_on_front' ) ) {
		return true;
	}
	return $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_date();
}

/**
 * Is the Tutorials template (index/home/archive.php) rendering this request?
 * Catches any view that falls back to index.php so it is always styled.
 *
 * @return bool
 */
function themidev_uses_blog_template() {
	if ( themidev_is_blog_listing() ) {
		return true;
	}
	$template = isset( $GLOBALS['template'] ) ? basename( (string) $GLOBALS['template'] ) : '';
	return in_array( $template, array( 'index.php', 'home.php', 'archive.php' ), true );
}

/**
 * Sanitized ?q= search term.
 *
 * @return string
 */
function themidev_blog_search_term() {
	return isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Base URL of the current listing (blog page or term archive), without paging/search.
 *
 * @return string
 */
function themidev_blog_base_url() {
	if ( is_category() || is_tag() ) {
		return get_term_link( get_queried_object() );
	}
	if ( is_author() ) {
		return get_author_posts_url( get_queried_object_id() );
	}
	$blog = (int) get_option( 'page_for_posts' );
	return $blog ? get_permalink( $blog ) : home_url( '/' );
}

/**
 * The featured post ID for the blog index (cached per request).
 *
 * @return int
 */
function themidev_blog_featured_id() {
	static $id = null;
	if ( null !== $id ) {
		return $id;
	}

	$id     = 0;
	$sticky = array_filter( array_map( 'absint', (array) get_option( 'sticky_posts', array() ) ) );

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'fields'              => 'ids',
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);
	if ( $sticky ) {
		$args['post__in'] = $sticky;
	}

	$ids = get_posts( $args );
	if ( ! $ids && $sticky ) {
		unset( $args['post__in'] );
		$ids = get_posts( $args );
	}
	$id = $ids ? (int) $ids[0] : 0;

	return (int) apply_filters( 'themidev_blog_featured_id', $id );
}

/**
 * Should the featured block show on this request?
 *
 * @return bool
 */
function themidev_blog_show_featured() {
	return is_home() && ! is_paged() && '' === themidev_blog_search_term() && themidev_blog_featured_id();
}

/**
 * Adjust the main listing query: ?q= search, featured exclusion, no sticky reordering.
 *
 * @param WP_Query $query Query.
 */
function themidev_blog_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! themidev_is_blog_listing( $query ) ) {
		return;
	}

	$term = themidev_blog_search_term();
	if ( '' !== $term ) {
		$query->set( 's', $term );
	}

	if ( $query->is_home() ) {
		$query->set( 'ignore_sticky_posts', true );
		// The featured post is shown in its own block; keep it out of the grid on every page
		// (when not searching) so pagination stays consistent.
		if ( '' === $term ) {
			$featured = themidev_blog_featured_id();
			if ( $featured ) {
				$query->set( 'post__not_in', array( $featured ) );
			}
		}
	}
}
add_action( 'pre_get_posts', 'themidev_blog_pre_get_posts' );

/**
 * Count a view on single posts (one per visitor per post per 6 hours).
 */
function themidev_blog_ajax_view() {
	$post_id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification -- public counter, rate limited.
	if ( ! $post_id || 'post' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
		wp_send_json_error( null, 400 );
	}

	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( preg_match( '/bot|crawl|spider|slurp|preview|lighthouse/i', $ua ) ) {
		wp_send_json_success();
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'tdpv_' . md5( $ip . '|' . $post_id . '|' . wp_salt( 'nonce' ) );

	if ( ! get_transient( $key ) ) {
		set_transient( $key, 1, 6 * HOUR_IN_SECONDS );
		update_post_meta( $post_id, THEMIDEV_VIEWS_KEY, (int) get_post_meta( $post_id, THEMIDEV_VIEWS_KEY, true ) + 1 );
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_themidev_post_view', 'themidev_blog_ajax_view' );
add_action( 'wp_ajax_nopriv_themidev_post_view', 'themidev_blog_ajax_view' );

/**
 * Tiny view ping on single posts (works with full-page caching).
 */
function themidev_blog_view_ping() {
	if ( ! is_singular( 'post' ) || is_preview() || current_user_can( 'edit_posts' ) ) {
		return;
	}
	$data = wp_json_encode(
		array(
			'url' => admin_url( 'admin-ajax.php' ),
			'id'  => get_queried_object_id(),
		)
	);
	wp_add_inline_script(
		'themidev-main',
		'(function(d){try{var f=new FormData();f.append("action","themidev_post_view");f.append("id",d.id);setTimeout(function(){navigator.sendBeacon?navigator.sendBeacon(d.url,f):fetch(d.url,{method:"POST",body:f,credentials:"same-origin"});},2500);}catch(e){}})(' . $data . ');',
		'before' // Independent of main.js, so its defer loading is kept.
	);
}
add_action( 'wp_enqueue_scripts', 'themidev_blog_view_ping', 30 );

/**
 * Most popular posts: by views, topped up by comment count, then newest.
 *
 * @param int $count Number of posts.
 * @return int[] Post IDs.
 */
function themidev_blog_popular_ids( $count = 4 ) {
	$cache = get_transient( 'themidev_popular_posts' );
	if ( is_array( $cache ) ) {
		return array_slice( $cache, 0, $count );
	}

	$base = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'fields'              => 'ids',
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	);

	$ids = get_posts(
		array_merge(
			$base,
			array(
				'posts_per_page' => $count,
				'meta_key'       => THEMIDEV_VIEWS_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'        => 'meta_value_num',
				'order'          => 'DESC',
			)
		)
	);

	foreach ( array( array( 'comment_count' => 'DESC' ), array( 'date' => 'DESC' ) ) as $orderby ) {
		if ( count( $ids ) >= $count ) {
			break;
		}
		$ids = array_merge(
			$ids,
			get_posts(
				array_merge(
					$base,
					array(
						'posts_per_page' => $count - count( $ids ),
						'post__not_in'   => $ids,
						'orderby'        => $orderby,
					)
				)
			)
		);
	}

	set_transient( 'themidev_popular_posts', $ids, HOUR_IN_SECONDS );
	return $ids;
}

/**
 * Clear the popular cache when posts change.
 */
function themidev_blog_flush_popular() {
	delete_transient( 'themidev_popular_posts' );
}
add_action( 'save_post_post', 'themidev_blog_flush_popular' );
add_action( 'deleted_post', 'themidev_blog_flush_popular' );

/**
 * First category of a post.
 *
 * @param int|null $post_id Post ID.
 * @return WP_Term|null
 */
function themidev_blog_primary_cat( $post_id = null ) {
	$cats = get_the_category( $post_id );
	return $cats ? $cats[0] : null;
}

/**
 * Author role line under the author name (e.g. "Web developer").
 *
 * @param int $user_id User ID.
 * @return string
 */
function themidev_author_role( $user_id ) {
	return (string) apply_filters( 'themidev_author_role', __( 'Web developer', 'themidev' ), $user_id );
}

/**
 * Listing ad slot (admins see a placeholder while it is empty).
 *
 * @param string $id       Widget area ID.
 * @param string $modifier '' | 'box'.
 * @param string $size     Size hint.
 */
function themidev_blog_ad( $id, $modifier, $size ) {
	if ( ! themidev_ads_enabled() ) {
		return;
	}
	$class = 'posts__ad' . ( $modifier ? ' posts__ad--' . $modifier : '' );

	if ( is_active_sidebar( $id ) ) {
		echo '<aside class="' . esc_attr( $class ) . ' is-filled" aria-label="' . esc_attr__( 'Advertisement', 'themidev' ) . '">';
		echo '<span class="posts__ad-label">' . esc_html__( 'Advertisement', 'themidev' ) . '</span>';
		dynamic_sidebar( $id );
		echo '</aside>';
		return;
	}

	if ( current_user_can( 'edit_theme_options' ) ) {
		printf(
			'<a class="%1$s" href="%2$s"><span class="posts__ad-label">%3$s</span><span class="posts__ad-size">%4$s</span></a>',
			esc_attr( $class ),
			esc_url( admin_url( 'widgets.php' ) ),
			esc_html__( 'Ad slot (visible to admins only) — add a Custom HTML widget', 'themidev' ),
			esc_html( $size )
		);
	}
}

/**
 * Body classes (shares Code Library design tokens).
 *
 * @param array $classes Classes.
 * @return array
 */
function themidev_blog_body_class( $classes ) {
	if ( themidev_uses_blog_template() ) {
		$classes[] = 'page-code-library';
		$classes[] = 'page-blog';
	}
	return $classes;
}
add_filter( 'body_class', 'themidev_blog_body_class' );

/**
 * Assets for listing views.
 */
function themidev_blog_assets() {
	if ( ! themidev_uses_blog_template() ) {
		return;
	}

	wp_enqueue_style( 'themidev-font-sora', 'https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'themidev-code-library', THEMIDEV_URI . '/assets/css/code-library.css', array( 'themidev-main' ), filemtime( THEMIDEV_DIR . '/assets/css/code-library.css' ) );
	wp_enqueue_style( 'themidev-posts', THEMIDEV_URI . '/assets/css/posts.css', array( 'themidev-code-library' ), filemtime( THEMIDEV_DIR . '/assets/css/posts.css' ) );

	wp_enqueue_script(
		'themidev-posts',
		THEMIDEV_URI . '/assets/js/posts.js',
		array(),
		filemtime( THEMIDEV_DIR . '/assets/js/posts.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'themidev_blog_assets', 20 );
