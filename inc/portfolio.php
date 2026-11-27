<?php
/**
 * Portfolio archive (archive-project.php):
 * - Featured case study (newest project marked "Featured case study")
 * - Main query: all projects in menu order, featured kept out of the grid
 * - Key results parser ("value | label" per line)
 * - Client testimonial picker
 * - Customizer: Portfolio page hero, stats and note
 * - Page assets
 *
 * Project meta (ThemiDev Core 1.2+): project_client, project_year, project_url,
 * project_tech, project_featured, project_result, project_results,
 * project_services, project_timeline, project_tint, project_quote,
 * project_quote_author, project_quote_role.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is this a portfolio listing view?
 *
 * @param WP_Query|null $query Query.
 * @return bool
 */
function themidev_is_portfolio( $query = null ) {
	$query = $query ? $query : $GLOBALS['wp_query'];
	return $query instanceof WP_Query && ( $query->is_post_type_archive( 'project' ) || $query->is_tax( 'project_type' ) );
}

/**
 * Featured case study ID (newest featured project; cached per request).
 *
 * @return int
 */
function themidev_pf_featured_id() {
	static $id = null;
	if ( null !== $id ) {
		return $id;
	}
	if ( ! post_type_exists( 'project' ) ) {
		$id = 0;
		return $id;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'project',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => 'project_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	$id  = (int) apply_filters( 'themidev_pf_featured_id', $ids ? (int) $ids[0] : 0 );
	return $id;
}

/**
 * Show the featured block? Main archive, first page only.
 *
 * @return bool
 */
function themidev_pf_show_featured() {
	return is_post_type_archive( 'project' ) && ! is_paged() && themidev_pf_featured_id();
}

/**
 * Main query: menu order (drag order / "Order" field), then newest;
 * featured project excluded from the main archive grid.
 *
 * @param WP_Query $query Query.
 */
function themidev_pf_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! themidev_is_portfolio( $query ) ) {
		return;
	}

	$query->set( 'posts_per_page', (int) apply_filters( 'themidev_pf_per_page', 24 ) );
	$query->set(
		'orderby',
		array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		)
	);

	if ( $query->is_post_type_archive( 'project' ) ) {
		$featured = themidev_pf_featured_id();
		if ( $featured ) {
			$query->set( 'post__not_in', array( $featured ) );
		}
	}
}
add_action( 'pre_get_posts', 'themidev_pf_pre_get_posts', 20 );

/**
 * Parse "value | label" lines into results.
 *
 * @param int $post_id Project ID.
 * @param int $limit   Max items.
 * @return array List of [ value, label ].
 */
function themidev_pf_results( $post_id, $limit = 3 ) {
	$raw   = (string) get_post_meta( $post_id, 'project_results', true );
	$items = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts   = array_map( 'trim', explode( '|', $line, 2 ) );
		$items[] = array( $parts[0], $parts[1] ?? '' );
		if ( count( $items ) >= $limit ) {
			break;
		}
	}
	return $items;
}

/**
 * Project type names for a project (for the meta line).
 *
 * @param int $post_id Project ID.
 * @return WP_Term[]
 */
function themidev_pf_types( $post_id ) {
	if ( ! taxonomy_exists( 'project_type' ) ) {
		return array();
	}
	$terms = get_the_terms( $post_id, 'project_type' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
}

/**
 * Comma list → trimmed array.
 *
 * @param string $value Value.
 * @return string[]
 */
function themidev_pf_list( $value ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) $value ) ) ) );
}

/**
 * Card tint colour (falls back to the theme cream).
 *
 * @param int $post_id Project ID.
 * @return string
 */
function themidev_pf_tint( $post_id ) {
	$tint = sanitize_hex_color( (string) get_post_meta( $post_id, 'project_tint', true ) );
	return $tint ? $tint : '#FFF4EC';
}

/**
 * Testimonial: from the featured project, otherwise the newest project with a quote.
 *
 * @return array|null [ text, author, role, project_id ]
 */
function themidev_pf_testimonial() {
	$ids = array();
	if ( themidev_pf_featured_id() ) {
		$ids[] = themidev_pf_featured_id();
	}
	$ids = array_merge(
		$ids,
		get_posts(
			array(
				'post_type'      => 'project',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => 'project_quote',
						'value'   => '',
						'compare' => '!=',
					),
				),
			)
		)
	);

	foreach ( $ids as $id ) {
		$text = trim( (string) get_post_meta( $id, 'project_quote', true ) );
		if ( '' !== $text ) {
			return array(
				$text,
				(string) get_post_meta( $id, 'project_quote_author', true ),
				(string) get_post_meta( $id, 'project_quote_role', true ),
				(int) $id,
			);
		}
	}
	return null;
}

/**
 * Customizer defaults for the Portfolio page.
 *
 * @param array $defaults Defaults.
 * @return array
 */
function themidev_pf_defaults( $defaults ) {
	return array_merge(
		$defaults,
		array(
			'themidev_pf_title'        => __( 'Websites that look great and', 'themidev' ),
			'themidev_pf_highlight'    => __( 'get results', 'themidev' ),
			'themidev_pf_text'         => __( 'A selection of WordPress sites, online stores, landing pages and web apps I\'ve designed and built for businesses around the world.', 'themidev' ),
			'themidev_pf_stat1_number' => '120+',
			'themidev_pf_stat1_label'  => __( 'Projects delivered', 'themidev' ),
			'themidev_pf_stat2_number' => '96',
			'themidev_pf_stat2_label'  => __( 'Average PageSpeed score', 'themidev' ),
			'themidev_pf_stat3_number' => '50+',
			'themidev_pf_stat3_label'  => __( 'Happy clients', 'themidev' ),
			'themidev_pf_stat4_number' => '14',
			'themidev_pf_stat4_label'  => __( 'Countries served', 'themidev' ),
			'themidev_pf_note'         => __( 'Some client projects are under NDA and not shown here.', 'themidev' ),
			'themidev_pf_reviews_url'  => '',
		)
	);
}
add_filter( 'themidev_defaults', 'themidev_pf_defaults' );

/**
 * Customizer section: ThemiDev Options → Portfolio page.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function themidev_pf_customize( $wp_customize ) {
	$defaults = themidev_defaults();

	$wp_customize->add_section(
		'themidev_portfolio',
		array(
			'title' => __( 'Portfolio page', 'themidev' ),
			'panel' => 'themidev_panel',
		)
	);

	$fields = array(
		'themidev_pf_title'       => array( __( 'Heading', 'themidev' ), 'text', 'sanitize_text_field' ),
		'themidev_pf_highlight'   => array( __( 'Heading highlight (orange part)', 'themidev' ), 'text', 'sanitize_text_field' ),
		'themidev_pf_text'        => array( __( 'Intro text', 'themidev' ), 'textarea', 'sanitize_textarea_field' ),
		'themidev_pf_note'        => array( __( 'Note under the projects (NDA text)', 'themidev' ), 'textarea', 'sanitize_textarea_field' ),
		'themidev_pf_reviews_url' => array( __( '"Read more reviews" link (empty = hidden)', 'themidev' ), 'url', 'esc_url_raw' ),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: stat number */
		$fields[ "themidev_pf_stat{$i}_number" ] = array( sprintf( __( 'Stat %d value (e.g. 120+)', 'themidev' ), $i ), 'text', 'sanitize_text_field' );
		/* translators: %d: stat number */
		$fields[ "themidev_pf_stat{$i}_label" ] = array( sprintf( __( 'Stat %d label', 'themidev' ), $i ), 'text', 'sanitize_text_field' );
	}

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defaults[ $id ] ?? '',
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'themidev_portfolio',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'themidev_pf_customize', 20 );

/**
 * Split "120+" into [ number, prefix, suffix ] for the count-up animation.
 *
 * @param string $value Stat value.
 * @return array
 */
function themidev_pf_split_stat( $value ) {
	if ( preg_match( '/^(\D*)(\d+(?:[.,]\d+)?)(.*)$/u', trim( (string) $value ), $m ) ) {
		return array( $m[2], $m[1], $m[3] );
	}
	return array( '', '', (string) $value );
}

/**
 * Body classes (shares Code Library design tokens).
 *
 * @param array $classes Classes.
 * @return array
 */
function themidev_pf_body_class( $classes ) {
	if ( themidev_is_portfolio() ) {
		$classes[] = 'page-code-library';
		$classes[] = 'page-portfolio';
	}
	return $classes;
}
add_filter( 'body_class', 'themidev_pf_body_class' );

/**
 * Assets.
 */
function themidev_pf_assets() {
	if ( ! themidev_is_portfolio() ) {
		return;
	}
	wp_enqueue_style( 'themidev-font-sora', 'https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'themidev-code-library', THEMIDEV_URI . '/assets/css/code-library.css', array( 'themidev-main' ), filemtime( THEMIDEV_DIR . '/assets/css/code-library.css' ) );
	wp_enqueue_style( 'themidev-portfolio', THEMIDEV_URI . '/assets/css/portfolio.css', array( 'themidev-code-library' ), filemtime( THEMIDEV_DIR . '/assets/css/portfolio.css' ) );
	wp_enqueue_script(
		'themidev-portfolio',
		THEMIDEV_URI . '/assets/js/portfolio.js',
		array(),
		filemtime( THEMIDEV_DIR . '/assets/js/portfolio.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'themidev_pf_assets', 20 );
