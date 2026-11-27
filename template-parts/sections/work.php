<?php
/**
 * Front page: Selected work (dynamic, from the ThemiDev plugin's `project` post type).
 *
 * ---------------------------------------------------------------------------
 * What this template expects from the plugin (all names can be changed with
 * the `themidev_work_config` filter if your plugin uses different ones):
 *
 *   Post type   project             Title, featured image, excerpt, permalink.
 *   Taxonomy    project_type        Filter buttons + "E-commerce • 2026" label.
 *                                   e.g. WordPress, E-commerce, Custom, Landing pages.
 *   Taxonomy    project_tag         The small tags under each card (max 3 shown).
 *   Post meta   _themidev_project_year   Year shown on the card (falls back to the post year).
 *   Post meta   _themidev_project_tint   Card background colour, hex (falls back to #FFF6EF).
 *   Post meta   _themidev_project_featured  '1' = show on the homepage (optional, see below).
 *
 * Order: menu_order (drag & drop order in the admin), then newest first.
 * If any project is marked as featured, only featured projects are shown;
 * otherwise the latest projects are shown.
 * ---------------------------------------------------------------------------
 *
 * Example – show 4 projects instead of 6:
 *
 *     add_filter( 'themidev_work_config', function ( $config ) {
 *         $config['limit'] = 4;
 *         return $config;
 *     } );
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Settings ---------- */

$themidev_cfg = apply_filters(
	'themidev_work_config',
	array(
		'post_type'    => 'project',
		'type_tax'     => 'project_type',
		'tag_tax'      => 'project_tag',
		'year_key'     => '_themidev_project_year',
		'tint_key'     => '_themidev_project_tint',
		'featured_key' => '_themidev_project_featured',
		'limit'        => 6,
		'max_tags'     => 3,
		'image_size'   => 'large',
		'default_tint' => '#FFF6EF',
	)
);

$themidev_text = apply_filters(
	'themidev_work_content',
	array(
		'eyebrow'  => __( 'Selected work', 'themidev' ),
		/* translators: the part inside <span> is highlighted in orange. */
		'title'    => __( 'Recent projects I\'m <span>proud</span> of', 'themidev' ),
		'all_text' => __( 'View all projects', 'themidev' ),
	)
);

if ( ! post_type_exists( $themidev_cfg['post_type'] ) ) {
	return; // Plugin not active: skip the section instead of breaking the page.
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

// Featured projects first; fall back to the latest projects if none are featured.
$themidev_work = new WP_Query(
	array_merge(
		$themidev_base_args,
		array(
			'meta_key'   => $themidev_cfg['featured_key'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	)
);

if ( ! $themidev_work->have_posts() ) {
	$themidev_work = new WP_Query( $themidev_base_args );
}

if ( ! $themidev_work->have_posts() ) {
	return; // No projects yet.
}

/* ---------- Collect card data + the filter terms actually used ---------- */

$themidev_has_types = taxonomy_exists( $themidev_cfg['type_tax'] );
$themidev_has_tags  = taxonomy_exists( $themidev_cfg['tag_tax'] );
$themidev_cards     = array();
$themidev_filters   = array(); // slug => name
$themidev_counts    = array(); // slug => number of projects

while ( $themidev_work->have_posts() ) {
	$themidev_work->the_post();
	$themidev_id = get_the_ID();

	// Project types (filter + label).
	$themidev_types = $themidev_has_types ? get_the_terms( $themidev_id, $themidev_cfg['type_tax'] ) : array();
	$themidev_types = ( $themidev_types && ! is_wp_error( $themidev_types ) ) ? $themidev_types : array();
	$themidev_slugs = array();
	foreach ( $themidev_types as $themidev_term ) {
		$themidev_slugs[]                          = $themidev_term->slug;
		$themidev_filters[ $themidev_term->slug ] = $themidev_term->name;
		$themidev_counts[ $themidev_term->slug ]  = isset( $themidev_counts[ $themidev_term->slug ] ) ? $themidev_counts[ $themidev_term->slug ] + 1 : 1;
	}

	// Tags.
	$themidev_tags = $themidev_has_tags ? get_the_terms( $themidev_id, $themidev_cfg['tag_tax'] ) : array();
	$themidev_tags = ( $themidev_tags && ! is_wp_error( $themidev_tags ) ) ? wp_list_pluck( $themidev_tags, 'name' ) : array();
	$themidev_tags = array_slice( $themidev_tags, 0, max( 0, absint( $themidev_cfg['max_tags'] ) ) );

	// Year + tint.
	$themidev_year = absint( get_post_meta( $themidev_id, $themidev_cfg['year_key'], true ) );
	$themidev_year = $themidev_year ? $themidev_year : (int) get_the_date( 'Y' );
	$themidev_tint = sanitize_hex_color( get_post_meta( $themidev_id, $themidev_cfg['tint_key'], true ) );
	$themidev_tint = $themidev_tint ? $themidev_tint : $themidev_cfg['default_tint'];

	// Image alt: the image's own alt text, otherwise the excerpt, otherwise the title.
	$themidev_thumb_id = get_post_thumbnail_id( $themidev_id );
	$themidev_alt      = $themidev_thumb_id ? trim( (string) get_post_meta( $themidev_thumb_id, '_wp_attachment_image_alt', true ) ) : '';
	if ( '' === $themidev_alt ) {
		$themidev_alt = has_excerpt( $themidev_id ) ? wp_strip_all_tags( get_the_excerpt( $themidev_id ) ) : get_the_title( $themidev_id );
	}

	$themidev_cards[] = array(
		'title'    => get_the_title( $themidev_id ),
		'url'      => get_permalink( $themidev_id ),
		'thumb_id' => $themidev_thumb_id,
		'alt'      => $themidev_alt,
		'type'     => $themidev_types ? $themidev_types[0]->name : '',
		'slugs'    => $themidev_slugs,
		'year'     => $themidev_year,
		'tint'     => $themidev_tint,
		'tags'     => $themidev_tags,
	);
}
wp_reset_postdata();

// Most-used project types first, then A–Z. Reorder with the `themidev_work_filters` filter.
uksort(
	$themidev_filters,
	function ( $a, $b ) use ( $themidev_counts, $themidev_filters ) {
		if ( $themidev_counts[ $a ] !== $themidev_counts[ $b ] ) {
			return $themidev_counts[ $b ] - $themidev_counts[ $a ];
		}
		return strcasecmp( $themidev_filters[ $a ], $themidev_filters[ $b ] );
	}
);
$themidev_filters = (array) apply_filters( 'themidev_work_filters', $themidev_filters );

// Show filters only when they are useful: 2+ project types and 3+ projects.
$themidev_show_filters = count( $themidev_filters ) > 1 && count( $themidev_cards ) > 2;

$themidev_archive = get_post_type_archive_link( $themidev_cfg['post_type'] );

$themidev_inline_html = array(
	'span'   => array(),
	'strong' => array(),
	'em'     => array(),
);

$themidev_arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
?>

<section class="work" id="work" aria-labelledby="work-title">
	<div class="container">

		<div class="work__head">
			<div class="work__head-main" data-reveal>
				<?php if ( ! empty( $themidev_text['eyebrow'] ) ) : ?>
					<span class="work__eyebrow"><?php echo esc_html( $themidev_text['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2 class="work__title-main" id="work-title"><?php echo wp_kses( $themidev_text['title'], $themidev_inline_html ); ?></h2>
			</div>

			<?php if ( $themidev_show_filters ) : ?>
				<div class="work__filters" role="group" aria-label="<?php esc_attr_e( 'Filter projects', 'themidev' ); ?>" data-reveal style="--delay: 0.1s">
					<button type="button" class="work__filter is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'themidev' ); ?> <span class="work__count"></span></button>
					<?php foreach ( $themidev_filters as $themidev_slug => $themidev_name ) : ?>
						<button type="button" class="work__filter" data-filter="<?php echo esc_attr( $themidev_slug ); ?>" aria-pressed="false"><?php echo esc_html( $themidev_name ); ?> <span class="work__count"></span></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="work__grid" aria-live="polite">
			<?php foreach ( $themidev_cards as $themidev_i => $themidev_card ) : ?>
				<div class="work__col" data-category="<?php echo esc_attr( implode( ' ', $themidev_card['slugs'] ) ); ?>">
					<article class="work__item" data-reveal style="--delay: <?php echo esc_attr( ( $themidev_i % 2 ) ? '0.1' : '0.0' ); ?>s">
						<a href="<?php echo esc_url( $themidev_card['url'] ); ?>" class="work__link" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: project name */ __( 'View case study: %s', 'themidev' ), $themidev_card['title'] ) ); ?>">
							<div class="work__media" style="--tint: <?php echo esc_attr( $themidev_card['tint'] ); ?>">
								<?php
								if ( $themidev_card['thumb_id'] ) {
									echo wp_get_attachment_image(
										$themidev_card['thumb_id'],
										$themidev_cfg['image_size'],
										false,
										array(
											'alt'     => $themidev_card['alt'],
											'loading' => 'lazy',
										)
									);
								}
								?>
								<span class="work__view" aria-hidden="true"><?php esc_html_e( 'View case study', 'themidev' ); ?></span>
							</div>
							<div class="work__body">
								<div class="work__info">
									<span class="work__meta"><?php if ( $themidev_card['type'] ) : ?><?php echo esc_html( $themidev_card['type'] ); ?> <i aria-hidden="true">&bull;</i> <?php endif; ?><?php echo esc_html( $themidev_card['year'] ); ?></span>
									<h3 class="work__title"><?php echo esc_html( $themidev_card['title'] ); ?></h3>
								</div>
								<span class="work__arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							</div>
							<?php if ( $themidev_card['tags'] ) : ?>
								<ul class="work__tags">
									<?php foreach ( $themidev_card['tags'] as $themidev_tag ) : ?>
										<li><?php echo esc_html( $themidev_tag ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</a>
					</article>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( $themidev_archive && ! empty( $themidev_text['all_text'] ) ) : ?>
			<div class="work__foot" data-reveal>
				<a href="<?php echo esc_url( $themidev_archive ); ?>" class="work__all">
					<?php echo esc_html( $themidev_text['all_text'] ); ?>
					<span class="work__all-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
				</a>
			</div>
		<?php endif; ?>

	</div>
</section>
