<?php
/**
 * Code Library (snippet archive) engine:
 * - Reads filter params from the URL (works without JavaScript)
 * - Applies them to the main archive query
 * - AJAX endpoint for live search / filter / sort / load more
 * - Copy counter (powers the "Most copied" sort)
 * - Page-specific assets
 *
 * URL params: q (search), language (slug), scat[] (category slugs),
 *             level[] (beginner|intermediate|advanced), sort (newest|popular|az)
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key storing how many times a snippet was copied.
 */
const THEMIDEV_COPIES_KEY = 'snippet_copies';

/**
 * Is the current request a Code Library view?
 *
 * @return bool
 */
function themidev_is_code_library() {
	return is_post_type_archive( 'snippet' ) || is_tax( array( 'snippet_language', 'snippet_category' ) );
}

/**
 * Difficulty levels.
 *
 * @return array
 */
function themidev_clib_levels() {
	return array(
		'beginner'     => __( 'Beginner', 'themidev' ),
		'intermediate' => __( 'Intermediate', 'themidev' ),
		'advanced'     => __( 'Advanced', 'themidev' ),
	);
}

/**
 * Sort options.
 *
 * @return array
 */
function themidev_clib_sorts() {
	return array(
		'newest'  => __( 'Newest first', 'themidev' ),
		'popular' => __( 'Most copied', 'themidev' ),
		'az'      => __( 'A – Z', 'themidev' ),
	);
}

/**
 * Brand colour per language slug (used for dots and badges).
 *
 * @param string $slug Language slug.
 * @return string
 */
function themidev_clib_lang_color( $slug ) {
	$colors = apply_filters(
		'themidev_clib_lang_colors',
		array(
			'html'       => '#E34F26',
			'css'        => '#2965F1',
			'scss'       => '#CD6799',
			'javascript' => '#E8C400',
			'js'         => '#E8C400',
			'typescript' => '#3178C6',
			'php'        => '#777BB4',
			'wordpress'  => '#21759B',
			'sql'        => '#F29111',
		)
	);
	return $colors[ $slug ] ?? '#FF6A1A';
}

/**
 * Read and sanitize filter params.
 *
 * @param array|null $source       Source array (defaults to $_GET).
 * @param bool       $with_context Pre-select the current term on term archives.
 * @return array
 */
function themidev_clib_params( $source = null, $with_context = false ) {
	// phpcs:disable WordPress.Security.NonceVerification -- read-only public filters.
	$source = null === $source ? $_GET : $source;

	$to_slugs = function ( $value ) {
		$value = is_array( $value ) ? $value : ( '' === (string) $value ? array() : explode( ',', (string) $value ) );
		return array_values( array_filter( array_map( 'sanitize_title', array_map( 'wp_unslash', $value ) ) ) );
	};

	$params = array(
		'q'        => isset( $source['q'] ) ? sanitize_text_field( wp_unslash( $source['q'] ) ) : '',
		'language' => isset( $source['language'] ) ? sanitize_title( wp_unslash( $source['language'] ) ) : '',
		'scat'     => isset( $source['scat'] ) ? $to_slugs( $source['scat'] ) : array(),
		'level'    => isset( $source['level'] ) ? array_values( array_intersect( $to_slugs( $source['level'] ), array_keys( themidev_clib_levels() ) ) ) : array(),
		'sort'     => isset( $source['sort'] ) && array_key_exists( sanitize_key( $source['sort'] ), themidev_clib_sorts() ) ? sanitize_key( $source['sort'] ) : 'newest',
	);
	// phpcs:enable

	if ( 'all' === $params['language'] ) {
		$params['language'] = '';
	}

	// On a term archive, pre-select that term unless the URL says otherwise.
	if ( $with_context ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			if ( 'snippet_language' === $term->taxonomy && ! isset( $source['language'] ) ) {
				$params['language'] = $term->slug;
			}
			if ( 'snippet_category' === $term->taxonomy && ! isset( $source['scat'] ) ) {
				$params['scat'] = array( $term->slug );
			}
		}
	}

	return $params;
}

/**
 * Translate params into WP_Query args.
 *
 * @param array $params Params from themidev_clib_params().
 * @return array
 */
function themidev_clib_query_args( $params ) {
	$args = array(
		'post_type'      => 'snippet',
		'post_status'    => 'publish',
		'posts_per_page' => (int) apply_filters( 'themidev_clib_per_page', 12 ),
	);

	if ( '' !== $params['q'] ) {
		$args['s'] = $params['q'];
	}

	$tax_query = array();
	if ( $params['language'] ) {
		$tax_query[] = array(
			'taxonomy' => 'snippet_language',
			'field'    => 'slug',
			'terms'    => array( $params['language'] ),
		);
	}
	if ( $params['scat'] ) {
		$tax_query[] = array(
			'taxonomy' => 'snippet_category',
			'field'    => 'slug',
			'terms'    => $params['scat'],
			'operator' => 'IN',
		);
	}
	if ( $tax_query ) {
		$args['tax_query'] = array_merge( array( 'relation' => 'AND' ), $tax_query ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	$meta_query = array();
	if ( $params['level'] ) {
		$meta_query['level'] = array(
			'key'     => 'snippet_difficulty',
			'value'   => $params['level'],
			'compare' => 'IN',
		);
	}

	switch ( $params['sort'] ) {
		case 'az':
			$args['orderby'] = array( 'title' => 'ASC' );
			break;

		case 'popular':
			// Include snippets that were never copied (no meta row yet).
			$meta_query['copies'] = array(
				'relation'     => 'OR',
				'copies_has'   => array(
					'key'     => THEMIDEV_COPIES_KEY,
					'type'    => 'NUMERIC',
					'compare' => 'EXISTS',
				),
				'copies_empty' => array(
					'key'     => THEMIDEV_COPIES_KEY,
					'compare' => 'NOT EXISTS',
				),
			);
			$args['orderby'] = array(
				'copies_has' => 'DESC',
				'date'       => 'DESC',
			);
			break;

		default:
			$args['orderby'] = array( 'date' => 'DESC' );
	}

	if ( $meta_query ) {
		$args['meta_query'] = array_merge( array( 'relation' => 'AND' ), $meta_query ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	return apply_filters( 'themidev_clib_query_args', $args, $params );
}

/**
 * Apply URL params to the main archive query (no-JS + first page load).
 *
 * @param WP_Query $query Query.
 */
function themidev_clib_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! $query->is_post_type_archive( 'snippet' ) && ! $query->is_tax( array( 'snippet_language', 'snippet_category' ) ) ) {
		return;
	}

	// The term of a term archive is already part of the main query.
	$params = themidev_clib_params( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification
	$args   = themidev_clib_query_args( $params );

	foreach ( array( 's', 'tax_query', 'meta_query', 'orderby', 'posts_per_page' ) as $key ) {
		if ( isset( $args[ $key ] ) ) {
			$query->set( $key, $args[ $key ] );
		}
	}
}
add_action( 'pre_get_posts', 'themidev_clib_pre_get_posts', 20 );

/**
 * AJAX: filtered results as rendered card HTML.
 */
function themidev_clib_ajax_query() {
	$params = themidev_clib_params( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification
	$page   = isset( $_GET['page'] ) ? max( 1, absint( $_GET['page'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification

	$args          = themidev_clib_query_args( $params );
	$args['paged'] = $page;
	$query         = new WP_Query( $args );

	ob_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'template-parts/cards/card', 'snippet-library' );
	}
	wp_reset_postdata();

	$per_page = (int) $args['posts_per_page'];

	wp_send_json_success(
		array(
			'html'  => ob_get_clean(),
			'found' => (int) $query->found_posts,
			'shown' => min( (int) $query->found_posts, $page * $per_page ),
			'page'  => $page,
			'max'   => (int) $query->max_num_pages,
		)
	);
}
add_action( 'wp_ajax_themidev_clib_query', 'themidev_clib_ajax_query' );
add_action( 'wp_ajax_nopriv_themidev_clib_query', 'themidev_clib_ajax_query' );

/**
 * AJAX: count a copy (one per visitor per snippet per 12 hours).
 */
function themidev_clib_ajax_copied() {
	$post_id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification -- public counter, rate limited.

	if ( ! $post_id || 'snippet' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
		wp_send_json_error( null, 400 );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'tdc_' . md5( $ip . '|' . $post_id . '|' . wp_salt( 'nonce' ) );

	$copies = (int) get_post_meta( $post_id, THEMIDEV_COPIES_KEY, true );

	if ( ! get_transient( $key ) ) {
		set_transient( $key, 1, 12 * HOUR_IN_SECONDS );
		++$copies;
		update_post_meta( $post_id, THEMIDEV_COPIES_KEY, $copies );
	}

	wp_send_json_success( array( 'copies' => $copies ) );
}
add_action( 'wp_ajax_themidev_clib_copied', 'themidev_clib_ajax_copied' );
add_action( 'wp_ajax_nopriv_themidev_clib_copied', 'themidev_clib_ajax_copied' );

/**
 * Page assets.
 */
function themidev_clib_assets() {
	if ( ! themidev_is_code_library() ) {
		return;
	}

	wp_enqueue_style(
		'themidev-font-sora',
		'https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'themidev-code-library',
		THEMIDEV_URI . '/assets/css/code-library.css',
		array( 'themidev-main' ),
		filemtime( THEMIDEV_DIR . '/assets/css/code-library.css' )
	);

	themidev_register_highlighter();

	wp_enqueue_script(
		'themidev-code-library',
		THEMIDEV_URI . '/assets/js/code-library.js',
		array( 'themidev-highlight' ),
		filemtime( THEMIDEV_DIR . '/assets/js/code-library.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'themidev-code-library',
		'themidevClib',
		array(
			'ajax'    => admin_url( 'admin-ajax.php' ),
			'archive' => get_post_type_archive_link( 'snippet' ),
			'i18n'    => array(
				'copy'      => __( 'Copy', 'themidev' ),
				'copied'    => __( 'Copied!', 'themidev' ),
				'copyFail'  => __( 'Copy failed', 'themidev' ),
				'copiedSr'  => __( 'Code copied to clipboard', 'themidev' ),
				'showFull'  => __( 'Show full code', 'themidev' ),
				'showLess'  => __( 'Show less', 'themidev' ),
				'remove'    => __( 'Remove filter', 'themidev' ),
				'search'    => __( 'Search', 'themidev' ),
				'error'     => __( 'Something went wrong. Please try again.', 'themidev' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'themidev_clib_assets', 20 );

/**
 * Register the shared syntax highlighter script.
 */
function themidev_register_highlighter() {
	if ( wp_script_is( 'themidev-highlight', 'registered' ) ) {
		return;
	}
	wp_register_script(
		'themidev-highlight',
		THEMIDEV_URI . '/assets/js/highlight.js',
		array(),
		filemtime( THEMIDEV_DIR . '/assets/js/highlight.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

/**
 * Body class for page-scoped styling.
 *
 * @param array $classes Classes.
 * @return array
 */
function themidev_clib_body_class( $classes ) {
	if ( themidev_is_code_library() ) {
		$classes[] = 'page-code-library';
	}
	return $classes;
}
add_filter( 'body_class', 'themidev_clib_body_class' );

/**
 * Popular search terms shown under the search box.
 *
 * @return array
 */
function themidev_clib_popular_terms() {
	return apply_filters( 'themidev_clib_popular_terms', array( 'grid', 'clipboard', 'custom post type', 'animation', 'forms' ) );
}

/**
 * Format the copy count.
 *
 * @param int $count Count.
 * @return string
 */
function themidev_clib_format_count( $count ) {
	return number_format_i18n( (int) $count );
}
