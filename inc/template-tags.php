<?php
/**
 * Template helper functions.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icons (stroke icons, 24x24).
 *
 * @param string $name Icon name.
 * @param int    $size Size in px.
 * @return string
 */
function themidev_icon( $name, $size = 20 ) {
	$paths = array(
		'code'     => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
		'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
		'clock'    => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'user'     => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'copy'     => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
		'arrow'    => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
		'search'   => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
		'menu'     => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
		'close'    => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'star'     => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
		'layers'   => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
		'folder'   => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
		'github'   => '<path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/>',
		'linkedin' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
		'x'        => '<path d="M4 4l16 16M20 4L4 20"/>',
		'mail'     => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="icon icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		absint( $size ),
		$paths[ $name ] // Static, trusted markup.
	);
}

/**
 * Estimated reading time in minutes.
 *
 * @param int|null $post_id Post ID.
 * @return int
 */
function themidev_reading_time( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * Post meta line: date, reading time, author.
 */
function themidev_post_meta() {
	?>
	<ul class="post-meta">
		<li class="post-meta__item">
			<?php echo themidev_icon( 'calendar', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</li>
		<li class="post-meta__item">
			<?php echo themidev_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php
			/* translators: %d: minutes */
			printf( esc_html( _n( '%d min read', '%d min read', themidev_reading_time(), 'themidev' ) ), (int) themidev_reading_time() );
			?>
		</li>
		<li class="post-meta__item">
			<?php echo themidev_icon( 'user', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a>
		</li>
	</ul>
	<?php
}

/**
 * First category as a badge.
 */
function themidev_category_badge() {
	$cats = get_the_category();
	if ( empty( $cats ) ) {
		return;
	}
	printf(
		'<a class="badge badge--category" href="%s">%s</a>',
		esc_url( get_category_link( $cats[0]->term_id ) ),
		esc_html( $cats[0]->name )
	);
}

/**
 * Term badges for any taxonomy.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $modifier BEM modifier for the badge.
 * @param int    $limit    Max terms.
 */
function themidev_term_badges( $taxonomy, $modifier = 'tag', $limit = 3 ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return;
	}
	$terms = get_the_terms( get_the_ID(), $taxonomy );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return;
	}
	foreach ( array_slice( $terms, 0, $limit ) as $term ) {
		printf(
			'<a class="badge badge--%1$s badge--%2$s" href="%3$s">%4$s</a>',
			esc_attr( $modifier ),
			esc_attr( $term->slug ),
			esc_url( get_term_link( $term ) ),
			esc_html( $term->name )
		);
	}
}

/**
 * Simple breadcrumbs.
 */
function themidev_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$items   = array();
	$items[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'themidev' ) . '</a>';

	$blog_page = (int) get_option( 'page_for_posts' );

	if ( is_singular( 'post' ) || is_category() || is_tag() ) {
		if ( $blog_page ) {
			$items[] = '<a href="' . esc_url( get_permalink( $blog_page ) ) . '">' . esc_html( get_the_title( $blog_page ) ) . '</a>';
		}
	}

	if ( is_singular() && ! is_singular( array( 'post', 'page' ) ) ) {
		$type = get_post_type_object( get_post_type() );
		if ( $type && $type->has_archive ) {
			$items[] = '<a href="' . esc_url( get_post_type_archive_link( $type->name ) ) . '">' . esc_html( $type->labels->name ) . '</a>';
		}
	}

	if ( is_tax( array( 'snippet_language', 'snippet_category' ) ) && themidev_has_type( 'snippet' ) ) {
		$items[] = '<a href="' . esc_url( get_post_type_archive_link( 'snippet' ) ) . '">' . esc_html__( 'Code Library', 'themidev' ) . '</a>';
	}

	if ( is_singular() ) {
		$items[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_home() && $blog_page ) {
		$items[] = '<span aria-current="page">' . esc_html( get_the_title( $blog_page ) ) . '</span>';
	} elseif ( is_archive() ) {
		$items[] = '<span aria-current="page">' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
	} elseif ( is_search() ) {
		$items[] = '<span aria-current="page">' . esc_html__( 'Search', 'themidev' ) . '</span>';
	} elseif ( is_404() ) {
		$items[] = '<span aria-current="page">' . esc_html__( 'Not found', 'themidev' ) . '</span>';
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'themidev' ) . '"><ol class="breadcrumbs__list">';
	foreach ( $items as $item ) {
		echo '<li class="breadcrumbs__item">' . $item . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	}
	echo '</ol></nav>';
}

/**
 * Remove the "Category:" / "Archives:" prefix from archive titles.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Pagination wrapper.
 */
function themidev_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => '&larr; <span class="screen-reader-text">' . __( 'Previous', 'themidev' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . __( 'Next', 'themidev' ) . '</span> &rarr;',
		)
	);
}

/**
 * Safe post meta getter (works with plugin meta or legacy ACF values).
 *
 * @param string   $key     Meta key.
 * @param int|null $post_id Post ID.
 * @return mixed
 */
function themidev_meta( $key, $post_id = null ) {
	return get_post_meta( $post_id ? $post_id : get_the_ID(), $key, true );
}

/**
 * Render a code block with a copy button.
 *
 * @param string $code     Raw code.
 * @param string $language Language label/slug.
 */
function themidev_code_block( $code, $language = '' ) {
	if ( '' === trim( (string) $code ) ) {
		return;
	}
	$lang_slug = sanitize_html_class( strtolower( $language ) );
	?>
	<div class="code-block">
		<div class="code-block__bar">
			<span class="code-block__dots" aria-hidden="true"><i></i><i></i><i></i></span>
			<?php if ( $language ) : ?>
				<span class="code-block__lang"><?php echo esc_html( $language ); ?></span>
			<?php endif; ?>
			<button type="button" class="code-block__copy" data-copy>
				<?php echo themidev_icon( 'copy', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="code-block__copy-label"><?php esc_html_e( 'Copy', 'themidev' ); ?></span>
			</button>
		</div>
		<pre class="code-block__pre"><code class="code-block__code language-<?php echo esc_attr( $lang_slug ); ?>"><?php echo esc_html( $code ); ?></code></pre>
	</div>
	<?php
}

/**
 * Social links from the Customizer.
 *
 * @param string $context CSS context class.
 */
function themidev_social_links( $context = 'footer' ) {
	$networks = array(
		'github'   => __( 'GitHub', 'themidev' ),
		'linkedin' => __( 'LinkedIn', 'themidev' ),
		'x'        => __( 'X', 'themidev' ),
		'mail'     => __( 'Email', 'themidev' ),
	);
	$output   = '';
	foreach ( $networks as $key => $label ) {
		$url = get_theme_mod( 'themidev_social_' . $key, '' );
		if ( ! $url ) {
			continue;
		}
		$href    = ( 'mail' === $key && is_email( $url ) ) ? 'mailto:' . antispambot( $url ) : esc_url( $url );
		$output .= sprintf(
			'<li class="social__item"><a class="social__link" href="%1$s" aria-label="%2$s"%3$s>%4$s</a></li>',
			$href,
			esc_attr( $label ),
			'mail' === $key ? '' : ' target="_blank" rel="noopener"',
			themidev_icon( $key, 18 )
		);
	}
	if ( $output ) {
		echo '<ul class="social social--' . esc_attr( $context ) . '">' . $output . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/**
 * Section heading markup.
 *
 * @param string $eyebrow Small label.
 * @param string $title   Heading.
 * @param string $text    Intro text.
 * @param string $link    Optional "view all" URL.
 * @param string $label   Link label.
 */
function themidev_section_head( $eyebrow, $title, $text = '', $link = '', $label = '' ) {
	?>
	<div class="section-head">
		<div class="section-head__text">
			<?php if ( $eyebrow ) : ?>
				<span class="section-head__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<h2 class="section-head__title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( $text ) : ?>
				<p class="section-head__intro"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $link ) : ?>
			<a class="section-head__link" href="<?php echo esc_url( $link ); ?>">
				<?php echo esc_html( $label ? $label : __( 'View all', 'themidev' ) ); ?>
				<?php echo themidev_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Fallback menu when no menu is assigned.
 */
function themidev_menu_fallback() {
	echo '<ul class="menu menu--primary">';
	echo '<li class="menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'themidev' ) . '</a></li>';
	if ( themidev_has_type( 'project' ) ) {
		echo '<li class="menu-item"><a href="' . esc_url( get_post_type_archive_link( 'project' ) ) . '">' . esc_html__( 'Portfolio', 'themidev' ) . '</a></li>';
	}
	if ( themidev_has_type( 'snippet' ) ) {
		echo '<li class="menu-item"><a href="' . esc_url( get_post_type_archive_link( 'snippet' ) ) . '">' . esc_html__( 'Code Library', 'themidev' ) . '</a></li>';
	}
	$blog = (int) get_option( 'page_for_posts' );
	if ( $blog ) {
		echo '<li class="menu-item"><a href="' . esc_url( get_permalink( $blog ) ) . '">' . esc_html__( 'Blog', 'themidev' ) . '</a></li>';
	}
	echo '</ul>';
}
