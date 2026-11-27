<?php
/**
 * Front page: Code library highlight (dynamic, from the ThemiDev plugin's `snippet` post type).
 *
 * ---------------------------------------------------------------------------
 * What this template expects (names can be changed with `themidev_lib_config`):
 *
 *   Post type   snippet              Title, excerpt (card text), permalink.
 *   Taxonomy    snippet_language     Badge + filter buttons (CSS, JavaScript, PHP / WordPress…).
 *   Taxonomy    snippet_category     Small label in the card footer (Layout, Utilities…).
 *   Post meta   _themidev_snippet_code      or snippet_code        Raw code. If empty, the first Code block in the content is used.
 *   Post meta   _themidev_snippet_level     or snippet_difficulty  beginner | intermediate | advanced.
 *   Post meta   _themidev_snippet_featured  or snippet_featured    '1' = show on the homepage.
 *   (Each setting accepts a list of keys; the first one with a value is used.)
 *
 * Shows featured snippets if any are marked, otherwise the latest ones.
 * Code is highlighted on the server (inc/snippet-helpers.php), so no JS library is needed.
 * The Copy buttons work with the existing initCopyButtons() in main.js.
 * ---------------------------------------------------------------------------
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'themidev_highlight_code' ) ) {
	require_once get_theme_file_path( 'inc/snippet-helpers.php' );
}
if ( ! function_exists( 'themidev_section_notice' ) ) {
	require_once get_theme_file_path( 'inc/front-helpers.php' );
}

/* ---------- Settings ---------- */

$themidev_cfg = apply_filters(
	'themidev_lib_config',
	array(
		'post_type'    => 'snippet',
		'lang_tax'     => 'snippet_language',
		'cat_tax'      => 'snippet_category',
		'level_key'    => array( '_themidev_snippet_level', 'snippet_difficulty' ),
		'featured_key' => array( '_themidev_snippet_featured', 'snippet_featured' ),
		'limit'        => 6,
	)
);

$themidev_text = apply_filters(
	'themidev_lib_content',
	array(
		'eyebrow'     => __( 'Code library', 'themidev' ),
		/* translators: the part inside <span> is highlighted in orange. */
		'title'       => __( 'Copy-paste <span>snippets</span> that save you hours', 'themidev' ),
		'intro'       => __( 'Tested, ready-to-use code for CSS, JavaScript and WordPress. Free for everyone, no sign-up needed.', 'themidev' ),
		'browse_text' => __( 'Browse all snippets', 'themidev' ),
		'all_text'    => __( 'Explore the code library', 'themidev' ),
	)
);

if ( ! post_type_exists( $themidev_cfg['post_type'] ) ) {
	themidev_section_notice(
		__( 'Code library', 'themidev' ),
		/* translators: %s: post type name */
		sprintf( __( 'The "%s" post type is not registered. Activate the ThemiDev plugin (or register the post type), then reload.', 'themidev' ), $themidev_cfg['post_type'] )
	);
	return;
}

/* ---------- Query ---------- */

$themidev_base_args = array(
	'post_type'           => $themidev_cfg['post_type'],
	'post_status'         => 'publish',
	'posts_per_page'      => max( 1, absint( $themidev_cfg['limit'] ) ),
	'orderby'             => array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

// Featured snippets (any of the featured keys = '1').
$themidev_featured_query = array( 'relation' => 'OR' );
foreach ( (array) $themidev_cfg['featured_key'] as $themidev_fkey ) {
	$themidev_featured_query[] = array(
		'key'   => $themidev_fkey,
		'value' => '1',
	);
}

$themidev_lib = new WP_Query(
	array_merge(
		$themidev_base_args,
		array( 'meta_query' => $themidev_featured_query ) // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	)
);
if ( ! $themidev_lib->have_posts() ) {
	$themidev_lib = new WP_Query( $themidev_base_args );
}
if ( ! $themidev_lib->have_posts() ) {
	themidev_section_notice( __( 'Code library', 'themidev' ), __( 'There are no published snippets yet. Add and publish a snippet, then reload.', 'themidev' ) );
	return;
}

/* ---------- Build cards ---------- */

$themidev_levels = array(
	'beginner'     => __( 'Beginner', 'themidev' ),
	'intermediate' => __( 'Intermediate', 'themidev' ),
	'advanced'     => __( 'Advanced', 'themidev' ),
);

$themidev_has_langs = taxonomy_exists( $themidev_cfg['lang_tax'] );
$themidev_has_cats  = taxonomy_exists( $themidev_cfg['cat_tax'] );
$themidev_cards     = array();
$themidev_filters   = array(); // slug => name
$themidev_counts    = array(); // slug => count

while ( $themidev_lib->have_posts() ) {
	$themidev_lib->the_post();
	$themidev_id   = get_the_ID();
	$themidev_code = themidev_get_snippet_code( $themidev_id );

	if ( '' === $themidev_code ) {
		continue; // A snippet card without code isn't useful here.
	}

	$themidev_lang = $themidev_has_langs ? get_the_terms( $themidev_id, $themidev_cfg['lang_tax'] ) : array();
	$themidev_lang = ( $themidev_lang && ! is_wp_error( $themidev_lang ) ) ? $themidev_lang[0] : null;
	$themidev_key  = $themidev_lang ? themidev_snippet_lang_key( $themidev_lang->slug ) : 'plain';

	if ( $themidev_lang ) {
		$themidev_filters[ $themidev_lang->slug ] = $themidev_lang->name;
		$themidev_counts[ $themidev_lang->slug ]  = isset( $themidev_counts[ $themidev_lang->slug ] ) ? $themidev_counts[ $themidev_lang->slug ] + 1 : 1;
	}

	$themidev_cat = $themidev_has_cats ? get_the_terms( $themidev_id, $themidev_cfg['cat_tax'] ) : array();
	$themidev_cat = ( $themidev_cat && ! is_wp_error( $themidev_cat ) ) ? $themidev_cat[0]->name : '';

	$themidev_level = sanitize_key( themidev_get_first_meta( $themidev_id, $themidev_cfg['level_key'] ) );

	$themidev_cards[] = array(
		'title'     => get_the_title( $themidev_id ),
		'url'       => get_permalink( $themidev_id ),
		'text'      => has_excerpt( $themidev_id ) ? wp_strip_all_tags( get_the_excerpt( $themidev_id ) ) : '',
		'lang_slug' => $themidev_lang ? $themidev_lang->slug : '',
		'lang_name' => $themidev_lang ? $themidev_lang->name : '',
		'lang_key'  => $themidev_key,
		'level'     => isset( $themidev_levels[ $themidev_level ] ) ? $themidev_levels[ $themidev_level ] : '',
		'cat'       => $themidev_cat,
		'lines'     => substr_count( $themidev_code, "\n" ) + 1,
		'html'      => themidev_highlight_code( $themidev_code, $themidev_key ),
	);
}
wp_reset_postdata();

if ( ! $themidev_cards ) {
	themidev_section_notice(
		__( 'Code library', 'themidev' ),
		__( 'Snippets were found, but no code was found for them. The theme looks for the meta keys _themidev_snippet_code / snippet_code, or a Code block in the content. If your plugin uses another field name, add it with the themidev_snippet_code_meta_keys filter.', 'themidev' )
	);
	return;
}

// Most-used languages first, then A–Z.
uksort(
	$themidev_filters,
	function ( $a, $b ) use ( $themidev_counts, $themidev_filters ) {
		if ( $themidev_counts[ $a ] !== $themidev_counts[ $b ] ) {
			return $themidev_counts[ $b ] - $themidev_counts[ $a ];
		}
		return strcasecmp( $themidev_filters[ $a ], $themidev_filters[ $b ] );
	}
);
$themidev_filters      = (array) apply_filters( 'themidev_lib_filters', $themidev_filters );
$themidev_show_filters = count( $themidev_filters ) > 1 && count( $themidev_cards ) > 2;

/* ---------- Stats ---------- */

$themidev_total = wp_count_posts( $themidev_cfg['post_type'] );
$themidev_total = isset( $themidev_total->publish ) ? (int) $themidev_total->publish : count( $themidev_cards );

$themidev_lang_total = 0;
if ( $themidev_has_langs ) {
	$themidev_lang_total = (int) wp_count_terms(
		array(
			'taxonomy'   => $themidev_cfg['lang_tax'],
			'hide_empty' => true,
		)
	);
}

$themidev_archive = get_post_type_archive_link( $themidev_cfg['post_type'] );

$themidev_inline_html = array(
	'span'   => array(),
	'strong' => array(),
	'em'     => array(),
);

$themidev_arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
$themidev_copy  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>';
?>

<section class="lib" id="code-library" aria-labelledby="lib-title">
	<div class="lib__bg" aria-hidden="true"></div>

	<div class="container">

		<div class="lib__head">
			<div class="lib__head-main" data-reveal>
				<?php if ( ! empty( $themidev_text['eyebrow'] ) ) : ?>
					<span class="lib__eyebrow"><?php echo esc_html( $themidev_text['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2 class="lib__title" id="lib-title"><?php echo wp_kses( $themidev_text['title'], $themidev_inline_html ); ?></h2>
				<?php if ( ! empty( $themidev_text['intro'] ) ) : ?>
					<p class="lib__intro"><?php echo esc_html( $themidev_text['intro'] ); ?></p>
				<?php endif; ?>
			</div>

			<ul class="lib__stats" data-reveal style="--delay: 0.1s">
				<li class="lib__stat"><strong><span data-count="<?php echo esc_attr( $themidev_total ); ?>"><?php echo esc_html( number_format_i18n( $themidev_total ) ); ?></span></strong> <?php echo esc_html( _n( 'Snippet', 'Snippets', $themidev_total, 'themidev' ) ); ?></li>
				<?php if ( $themidev_lang_total > 0 ) : ?>
					<li class="lib__stat"><strong><span data-count="<?php echo esc_attr( $themidev_lang_total ); ?>"><?php echo esc_html( number_format_i18n( $themidev_lang_total ) ); ?></span></strong> <?php echo esc_html( _n( 'Language', 'Languages', $themidev_lang_total, 'themidev' ) ); ?></li>
				<?php endif; ?>
				<li class="lib__stat"><strong>100%</strong> <?php esc_html_e( 'Free', 'themidev' ); ?></li>
			</ul>
		</div>

		<div class="lib__toolbar" data-reveal>
			<?php if ( $themidev_show_filters ) : ?>
				<div class="lib__filters" role="group" aria-label="<?php esc_attr_e( 'Filter snippets by language', 'themidev' ); ?>">
					<button type="button" class="lib__filter is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'themidev' ); ?> <span class="lib__count"></span></button>
					<?php foreach ( $themidev_filters as $themidev_slug => $themidev_name ) : ?>
						<button type="button" class="lib__filter" data-filter="<?php echo esc_attr( $themidev_slug ); ?>" aria-pressed="false"><?php echo esc_html( $themidev_name ); ?> <span class="lib__count"></span></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( $themidev_archive ) : ?>
				<a href="<?php echo esc_url( $themidev_archive ); ?>" class="lib__browse-link"><?php echo esc_html( $themidev_text['browse_text'] ); ?> <span aria-hidden="true">&rarr;</span></a>
			<?php endif; ?>
		</div>

		<div class="lib__grid">
			<?php foreach ( $themidev_cards as $themidev_i => $themidev_card ) : ?>
				<div class="lib__col" data-category="<?php echo esc_attr( $themidev_card['lang_slug'] ); ?>">
					<article class="lib__card" data-reveal style="--delay: <?php echo esc_attr( number_format( ( $themidev_i % 3 ) * 0.08, 2, '.', '' ) ); ?>s">
						<div class="lib__card-top">
							<?php if ( $themidev_card['lang_name'] ) : ?>
								<span class="lib__lang lib__lang--<?php echo esc_attr( $themidev_card['lang_key'] ); ?>"><?php echo esc_html( $themidev_card['lang_name'] ); ?></span>
							<?php endif; ?>
							<?php if ( $themidev_card['level'] ) : ?>
								<span class="lib__level"><?php echo esc_html( $themidev_card['level'] ); ?></span>
							<?php endif; ?>
						</div>
						<h3 class="lib__card-title"><a href="<?php echo esc_url( $themidev_card['url'] ); ?>"><?php echo esc_html( $themidev_card['title'] ); ?></a></h3>
						<?php if ( $themidev_card['text'] ) : ?>
							<p class="lib__card-text"><?php echo esc_html( $themidev_card['text'] ); ?></p>
						<?php endif; ?>
						<div class="lib__code">
<pre><code><?php echo $themidev_card['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every token is escaped in themidev_highlight_code(). ?></code></pre>
						</div>
						<div class="lib__card-foot">
							<span class="lib__meta"><?php if ( $themidev_card['cat'] ) : ?><?php echo esc_html( $themidev_card['cat'] ); ?> <i aria-hidden="true">&bull;</i> <?php endif; ?><?php echo esc_html( sprintf( /* translators: %d: number of lines */ _n( '%d line', '%d lines', $themidev_card['lines'], 'themidev' ), $themidev_card['lines'] ) ); ?></span>
							<button type="button" class="lib__copy" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: snippet title */ __( 'Copy code: %s', 'themidev' ), $themidev_card['title'] ) ); ?>">
								<?php echo $themidev_copy; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
								<span class="lib__copy-text"><?php esc_html_e( 'Copy', 'themidev' ); ?></span>
							</button>
						</div>
					</article>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( $themidev_archive && ! empty( $themidev_text['all_text'] ) ) : ?>
			<div class="lib__foot" data-reveal>
				<a href="<?php echo esc_url( $themidev_archive ); ?>" class="lib__all">
					<?php echo esc_html( $themidev_text['all_text'] ); ?>
					<span class="lib__all-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
				</a>
			</div>
		<?php endif; ?>

		<p class="sr-only" aria-live="polite" id="lib-status"></p>

	</div>
</section>
