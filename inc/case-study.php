<?php
/**
 * Single project / case study (single-project.php):
 * - Numbered story sections + table of contents from H2 headings
 *   (an "Eyebrow" paragraph right above an H2 becomes its short label)
 * - Lead text highlight (*words* → orange)
 * - Project info lines, gallery items
 * - Next project + more projects of the same type
 * - Editor block styles: Eyebrow (Paragraph), Problems + Timeline (List),
 *   Feature cards (Columns)
 * - Page assets
 *
 * Shortcodes [td_palette], [td_fonts], [td_compare] come from ThemiDev Core 1.3+.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Number the H2 sections, add ids/eyebrows and build the TOC.
 *
 * @param string $content Rendered content (modified by reference).
 * @return array List of [ id, label ].
 */
function themidev_case_sections( &$content ) {
	$toc  = array();
	$used = array( 'gallery' => true, 'comments' => true );
	$n    = 0;

	$content = preg_replace_callback(
		'#(?:<p\b[^>]*\bis-style-td-eyebrow\b[^>]*>(.*?)</p>\s*)?<h2\b([^>]*)>(.*?)</h2>#is',
		function ( $m ) use ( &$toc, &$used, &$n ) {
			$kicker = trim( wp_strip_all_tags( $m[1] ) );
			$attrs  = $m[2];
			$title  = trim( wp_strip_all_tags( $m[3] ) );
			if ( '' === $title ) {
				return $m[0];
			}
			++$n;

			if ( preg_match( '/\sid=["\']([^"\']+)["\']/i', $attrs, $idm ) ) {
				$id = $idm[1];
			} else {
				$base = sanitize_title( $kicker ? $kicker : $title );
				$base = $base ? $base : 'section';
				$id   = $base;
				$i    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $i++;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}
			$used[ $id ] = true;

			if ( preg_match( '/\sclass=["\']([^"\']*)["\']/i', $attrs ) ) {
				$attrs = preg_replace( '/\sclass=(["\'])/i', ' class=$1case__title ', $attrs, 1 );
			} else {
				$attrs .= ' class="case__title"';
			}

			$label = $kicker ? $kicker : $title;
			$toc[] = array( $id, $label );

			$eyebrow = sprintf(
				'<span class="case__eyebrow" aria-hidden="true">%1$s%2$s</span>',
				esc_html( str_pad( (string) $n, 2, '0', STR_PAD_LEFT ) ),
				$kicker ? ' &middot; ' . esc_html( $kicker ) : ''
			);

			return $eyebrow . '<h2' . $attrs . '>' . $m[3] . '</h2>';
		},
		$content
	);

	return $toc;
}

/**
 * Lead text: escape, then *words* → <span>words</span> (orange highlight).
 *
 * @param string $text Text.
 * @return string Safe HTML.
 */
function themidev_case_lead( $text ) {
	return preg_replace( '/\*([^*]+)\*/', '<span>$1</span>', esc_html( $text ) );
}

/**
 * Project info "label | value" lines.
 * Accepts a text block (one line per item) or an array of lines.
 *
 * @param int $post_id Project ID.
 * @return array List of [ label, value ].
 */
function themidev_case_info( $post_id ) {
	$raw   = get_post_meta( $post_id, 'project_info', true );
	$lines = is_array( $raw ) ? $raw : preg_split( '/\r\n|\r|\n/', (string) $raw );
	$items = array();

	foreach ( $lines as $line ) {
		if ( is_array( $line ) ) {
			// Already split, e.g. array( 'label' => 'Client', 'value' => 'Mac Dental' ).
			$line = implode( '|', array_map( 'strval', array_values( $line ) ) );
		}
		$parts = array_map( 'trim', explode( '|', (string) $line, 2 ) );
		if ( '' !== $parts[0] && isset( $parts[1] ) && '' !== $parts[1] ) {
			$items[] = $parts;
		}
	}
	return $items;
}

/**
 * Gallery images.
 * Accepts "12,15,18", array( 12, 15, 18 ) or array( array( 'id' => 12 ), ... ).
 *
 * @param int $post_id Project ID.
 * @return array List of [ id, caption ].
 */
function themidev_case_gallery( $post_id ) {
	$raw = get_post_meta( $post_id, 'project_gallery', true );

	if ( is_string( $raw ) ) {
		$raw = explode( ',', $raw );
	}

	$ids = array();
	foreach ( (array) $raw as $value ) {
		if ( is_array( $value ) ) {
			$value = isset( $value['id'] ) ? $value['id'] : reset( $value );
		}
		$id = is_scalar( $value ) ? absint( $value ) : 0;
		if ( $id ) {
			$ids[ $id ] = $id; // Keyed to drop duplicates.
		}
	}

	$items = array();
	foreach ( $ids as $id ) {
		if ( ! wp_attachment_is_image( $id ) ) {
			continue;
		}
		$caption = trim( (string) wp_get_attachment_caption( $id ) );
		if ( '' === $caption ) {
			$caption = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		}
		$items[] = array( $id, $caption );
	}
	return $items;
}

/**
 * All published project IDs in portfolio order (menu order, then newest).
 *
 * @return int[]
 */
function themidev_case_order_ids() {
	static $ids = null;
	if ( null === $ids ) {
		$ids = array_map(
			'intval',
			get_posts(
				array(
					'post_type'      => 'project',
					'post_status'    => 'publish',
					'posts_per_page' => 200,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'orderby'        => array(
						'menu_order' => 'ASC',
						'date'       => 'DESC',
					),
				)
			)
		);
	}
	return $ids;
}

/**
 * Next project in portfolio order (wraps around).
 *
 * @param int $post_id Current project.
 * @return int 0 when there is no other project.
 */
function themidev_case_next_id( $post_id ) {
	$ids = themidev_case_order_ids();
	if ( count( $ids ) < 2 ) {
		return 0;
	}
	$i = array_search( (int) $post_id, $ids, true );
	return false === $i ? $ids[0] : $ids[ ( $i + 1 ) % count( $ids ) ];
}

/**
 * More projects: same primary type first, then others.
 *
 * @param int   $post_id Current project.
 * @param int[] $exclude IDs to skip.
 * @param int   $count   How many.
 * @return int[]
 */
function themidev_case_more_ids( $post_id, $exclude, $count = 2 ) {
	$exclude = array_merge( array( (int) $post_id ), array_map( 'intval', $exclude ) );
	$types   = themidev_pf_types( $post_id );
	$ids     = array();
	$rounds  = array();

	if ( $types ) {
		$rounds[] = array(
			'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => 'project_type',
					'terms'    => array( $types[0]->term_id ),
				),
			),
		);
	}
	$rounds[] = array();

	foreach ( $rounds as $extra ) {
		if ( count( $ids ) >= $count ) {
			break;
		}
		$ids = array_merge(
			$ids,
			get_posts(
				array_merge(
					array(
						'post_type'      => 'project',
						'post_status'    => 'publish',
						'posts_per_page' => $count - count( $ids ),
						'post__not_in'   => array_merge( $exclude, $ids ),
						'fields'         => 'ids',
						'no_found_rows'  => true,
						'orderby'        => array(
							'menu_order' => 'ASC',
							'date'       => 'DESC',
						),
					),
					$extra
				)
			)
		);
	}
	return array_map( 'intval', $ids );
}

/**
 * Editor block styles for case study content.
 */
function themidev_case_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}
	$styles = array(
		'core/paragraph' => array( 'td-eyebrow' => __( 'Eyebrow (section label)', 'themidev' ) ),
		'core/list'      => array(
			'td-problems' => __( 'Problems', 'themidev' ),
			'td-steps'    => __( 'Timeline steps', 'themidev' ),
		),
		'core/columns'   => array( 'td-features' => __( 'Feature cards', 'themidev' ) ),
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
add_action( 'init', 'themidev_case_block_styles' );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function themidev_case_body_class( $classes ) {
	if ( is_singular( 'project' ) ) {
		$classes[] = 'page-code-library';
		$classes[] = 'page-case';
	}
	return $classes;
}
add_filter( 'body_class', 'themidev_case_body_class' );

/**
 * Assets.
 */
function themidev_case_assets() {
	if ( ! is_singular( 'project' ) ) {
		return;
	}
	wp_enqueue_style( 'themidev-font-sora', 'https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'themidev-code-library', THEMIDEV_URI . '/assets/css/code-library.css', array( 'themidev-main' ), filemtime( THEMIDEV_DIR . '/assets/css/code-library.css' ) );
	wp_enqueue_style( 'themidev-portfolio', THEMIDEV_URI . '/assets/css/portfolio.css', array( 'themidev-code-library' ), filemtime( THEMIDEV_DIR . '/assets/css/portfolio.css' ) );
	wp_enqueue_style( 'themidev-case', THEMIDEV_URI . '/assets/css/case.css', array( 'themidev-portfolio' ), filemtime( THEMIDEV_DIR . '/assets/css/case.css' ) );
	wp_enqueue_script(
		'themidev-case',
		THEMIDEV_URI . '/assets/js/case.js',
		array(),
		filemtime( THEMIDEV_DIR . '/assets/js/case.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'themidev-case',
		'themidevCase',
		array(
			/* translators: 1: current image, 2: total images */
			'count' => __( '%1$s of %2$s', 'themidev' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'themidev_case_assets', 20 );