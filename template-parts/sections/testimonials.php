<?php
/**
 * Front page: Testimonials slider (dynamic).
 *
 * ---------------------------------------------------------------------------
 * Source 1 (recommended): a `testimonial` post type from the ThemiDev plugin.
 *   Title                      Client name (e.g. "Sarah Mitchell")
 *   Content                    The quote
 *   Featured image             Client photo (optional – initials are used otherwise)
 *   Meta _themidev_testimonial_role    "Founder, Lumière Skincare"
 *   Meta _themidev_testimonial_rating  1–5 (default 5)
 *   Meta _themidev_testimonial_tag     Small label, e.g. "E-commerce"
 *   Order: menu_order, then newest. Names can be changed with `themidev_testi_config`.
 *
 * Source 1b: portfolio projects. Any published project with the "Client testimonial"
 *   box filled in appears here. Name and role come from "Testimonial name" / "Testimonial role",
 *   the small label is the project type (or the project title). Field names are detected
 *   automatically; set project_quote_key etc. in `themidev_testi_config` to force exact keys.
 *
 * Source 2: a plain list with the `themidev_testimonials` filter:
 *
 *     add_filter( 'themidev_testimonials', function () {
 *         return array(
 *             array( 'name' => 'Sarah M.', 'role' => 'Founder, Lumière', 'quote' => 'Great work!', 'rating' => 5, 'tag' => 'E-commerce' ),
 *         );
 *     } );
 *
 * Design preview only: set 'use_samples' => true in `themidev_testi_config` to show the
 * built-in sample reviews. Please don't publish sample reviews on a live site.
 * ---------------------------------------------------------------------------
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'themidev_section_notice' ) ) {
	require_once get_theme_file_path( 'inc/front-helpers.php' );
}

/* ---------- Settings ---------- */

$themidev_cfg = apply_filters(
	'themidev_testi_config',
	array(
		'post_type'   => 'testimonial',
		'role_key'    => '_themidev_testimonial_role',
		'rating_key'  => '_themidev_testimonial_rating',
		'tag_key'     => '_themidev_testimonial_tag',
		'limit'       => 10,
		'use_samples' => false,

		// Testimonials saved on portfolio projects ("Client testimonial" box).
		'from_projects'      => true,
		'project_post_types' => array( 'project', 'portfolio', 'themidev_project', 'themidev_portfolio' ), // First one that exists is used.
		'project_tag_tax'    => array( 'project_type', 'portfolio_type', 'project_category', 'portfolio_category' ),
		// Exact meta keys, if you know them. Leave empty to detect them automatically
		// (any key containing "testimonial"; "name" = client name, "role" = role).
		'project_quote_key'  => '',
		'project_name_key'   => '',
		'project_role_key'   => '',
	)
);

$themidev_text = apply_filters(
	'themidev_testi_content',
	array(
		'eyebrow'    => __( 'Client love', 'themidev' ),
		/* translators: the part inside <span> is highlighted in orange. */
		'title'      => __( 'What clients say about <span>working with me</span>', 'themidev' ),
		'score_text' => '', // Empty = "from N client reviews" using the real number.
	)
);

/* ---------- Collect testimonials ---------- */

$themidev_items = array();

// Source 1: post type.
if ( post_type_exists( $themidev_cfg['post_type'] ) ) {
	$themidev_posts = get_posts(
		array(
			'post_type'        => $themidev_cfg['post_type'],
			'post_status'      => 'publish',
			'posts_per_page'   => max( 1, absint( $themidev_cfg['limit'] ) ),
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'    => true,
			'suppress_filters' => false,
		)
	);
	foreach ( $themidev_posts as $themidev_post ) {
		$themidev_items[] = array(
			'name'     => get_the_title( $themidev_post ),
			'quote'    => wp_strip_all_tags( $themidev_post->post_content ),
			'role'     => (string) get_post_meta( $themidev_post->ID, $themidev_cfg['role_key'], true ),
			'rating'   => get_post_meta( $themidev_post->ID, $themidev_cfg['rating_key'], true ),
			'tag'      => (string) get_post_meta( $themidev_post->ID, $themidev_cfg['tag_key'], true ),
			'photo_id' => get_post_thumbnail_id( $themidev_post ),
		);
	}
}

// Source 1b: testimonials saved on portfolio projects.
$themidev_project_type = '';
if ( ! empty( $themidev_cfg['from_projects'] ) ) {
	foreach ( (array) $themidev_cfg['project_post_types'] as $themidev_pt ) {
		if ( post_type_exists( $themidev_pt ) ) {
			$themidev_project_type = $themidev_pt;
			break;
		}
	}
}

if ( $themidev_project_type && count( $themidev_items ) < absint( $themidev_cfg['limit'] ) ) {
	$themidev_projects = get_posts(
		array(
			'post_type'        => $themidev_project_type,
			'post_status'      => 'publish',
			'posts_per_page'   => 50,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'    => true,
			'suppress_filters' => false,
		)
	);

	$themidev_tag_tax = '';
	foreach ( (array) $themidev_cfg['project_tag_tax'] as $themidev_tax ) {
		if ( taxonomy_exists( $themidev_tax ) ) {
			$themidev_tag_tax = $themidev_tax;
			break;
		}
	}

	foreach ( $themidev_projects as $themidev_project ) {
		$themidev_meta  = get_post_meta( $themidev_project->ID ); // All fields (already cached).
		$themidev_found = array(
			'quote' => '',
			'name'  => '',
			'role'  => '',
		);

		// Exact keys from the settings.
		foreach ( array( 'quote', 'name', 'role' ) as $themidev_part ) {
			$themidev_key = $themidev_cfg[ 'project_' . $themidev_part . '_key' ];
			if ( $themidev_key && isset( $themidev_meta[ $themidev_key ][0] ) ) {
				$themidev_found[ $themidev_part ] = trim( (string) $themidev_meta[ $themidev_key ][0] );
			}
		}

		// Automatic detection: keys like _themidev_testimonial, testimonial_name, testimonial_role.
		foreach ( $themidev_meta as $themidev_key => $themidev_values ) {
			if ( ! preg_match( '/testimonial|client_quote/i', $themidev_key ) || ! isset( $themidev_values[0] ) || is_serialized( $themidev_values[0] ) ) {
				continue;
			}
			$themidev_value = trim( (string) $themidev_values[0] );
			if ( preg_match( '/name|author/i', $themidev_key ) ) {
				$themidev_part = 'name';
			} elseif ( preg_match( '/role|position|company|job/i', $themidev_key ) ) {
				$themidev_part = 'role';
			} elseif ( preg_match( '/rating|stars|photo|image|avatar|link|url/i', $themidev_key ) ) {
				continue;
			} else {
				$themidev_part = 'quote';
			}
			if ( '' === $themidev_found[ $themidev_part ] ) {
				$themidev_found[ $themidev_part ] = $themidev_value;
			}
		}

		if ( '' === $themidev_found['quote'] ) {
			continue; // This project has no testimonial.
		}

		$themidev_tag = '';
		if ( $themidev_tag_tax ) {
			$themidev_terms = get_the_terms( $themidev_project, $themidev_tag_tax );
			if ( $themidev_terms && ! is_wp_error( $themidev_terms ) ) {
				$themidev_tag = $themidev_terms[0]->name;
			}
		}

		$themidev_items[] = array(
			'name'     => $themidev_found['name'] ? $themidev_found['name'] : __( 'Client', 'themidev' ),
			'quote'    => wp_strip_all_tags( $themidev_found['quote'] ),
			'role'     => $themidev_found['role'],
			'rating'   => 5,
			'tag'      => $themidev_tag ? $themidev_tag : get_the_title( $themidev_project ),
			'photo_id' => 0,
		);

		if ( count( $themidev_items ) >= absint( $themidev_cfg['limit'] ) ) {
			break;
		}
	}
}

// Source 2: filter list (used when the post type has no items).
if ( ! $themidev_items ) {
	$themidev_items = (array) apply_filters( 'themidev_testimonials', array() );
}

// Design preview samples (off by default).
if ( ! $themidev_items && ! empty( $themidev_cfg['use_samples'] ) ) {
	$themidev_items = array(
		array( 'name' => 'Sarah Mitchell', 'role' => 'Founder, Lumière Skincare', 'tag' => 'E-commerce', 'rating' => 5, 'quote' => 'ThemiDev rebuilt our WooCommerce store and sales went up within the first month. The site is fast, beautiful and so easy for my team to manage.' ),
		array( 'name' => 'David Chen', 'role' => 'Marketing Lead, Northpeak', 'tag' => 'WordPress', 'rating' => 5, 'quote' => 'Clear communication from day one. Every deadline was met, and the new website finally reflects who we are as a company.' ),
		array( 'name' => 'Amara Perera', 'role' => 'Owner, Brew & Bean Café', 'tag' => 'Custom website', 'rating' => 5, 'quote' => 'I\'m not technical at all, but the whole process was simple and stress-free. Our customers love the new online menu.' ),
		array( 'name' => 'James Walker', 'role' => 'CEO, FitFlow', 'tag' => 'Landing page', 'rating' => 5, 'quote' => 'Our launch page converted far better than we expected. Clean code, a great eye for design and a really quick turnaround.' ),
		array( 'name' => 'Lena Fischer', 'role' => 'Director, Urban Nest Realty', 'tag' => 'WordPress', 'rating' => 5, 'quote' => 'The property search works perfectly and our team can update listings in minutes. The ongoing support has been excellent too.' ),
	);
}

// Clean up: need a name and a quote; rating 1–5 (default 5).
$themidev_clean = array();
foreach ( $themidev_items as $themidev_item ) {
	$themidev_name  = isset( $themidev_item['name'] ) ? trim( (string) $themidev_item['name'] ) : '';
	$themidev_quote = isset( $themidev_item['quote'] ) ? trim( (string) $themidev_item['quote'] ) : '';
	if ( '' === $themidev_name || '' === $themidev_quote ) {
		continue;
	}
	$themidev_rating = isset( $themidev_item['rating'] ) && '' !== $themidev_item['rating'] ? absint( $themidev_item['rating'] ) : 5;

	$themidev_clean[] = array(
		'name'     => $themidev_name,
		'quote'    => $themidev_quote,
		'role'     => isset( $themidev_item['role'] ) ? trim( (string) $themidev_item['role'] ) : '',
		'tag'      => isset( $themidev_item['tag'] ) ? trim( (string) $themidev_item['tag'] ) : '',
		'rating'   => min( 5, max( 1, $themidev_rating ) ),
		'photo_id' => isset( $themidev_item['photo_id'] ) ? absint( $themidev_item['photo_id'] ) : 0,
	);
}
$themidev_items = $themidev_clean;

if ( ! $themidev_items ) {
	themidev_section_notice(
		__( 'Testimonials', 'themidev' ),
		$themidev_project_type
			? sprintf(
				/* translators: %s: post type name */
				__( 'No testimonials found. Fill in "Client testimonial" on a published %s post (or add "testimonial" posts). If you already did, set project_quote_key / project_name_key / project_role_key in themidev_testi_config to your exact field names.', 'themidev' ),
				$themidev_project_type
			)
			: __( 'No testimonials found. Add "testimonial" posts in your plugin, or a list with the themidev_testimonials filter. (For a design preview you can set use_samples to true in themidev_testi_config – don\'t publish sample reviews.)', 'themidev' )
	);
	return;
}

/* ---------- Score ---------- */

$themidev_count = count( $themidev_items );
$themidev_avg   = array_sum( wp_list_pluck( $themidev_items, 'rating' ) ) / $themidev_count;
$themidev_avg_r = (int) round( $themidev_avg );

$themidev_score_text = ! empty( $themidev_text['score_text'] )
	? $themidev_text['score_text']
	: sprintf(
		/* translators: %s: number of reviews */
		_n( 'from %s client review', 'from %s client reviews', $themidev_count, 'themidev' ),
		number_format_i18n( $themidev_count )
	);

/* ---------- Markup helpers ---------- */

$themidev_star = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';

// Filled stars, then faded "empty" stars up to 5.
$themidev_stars = function ( $rating ) use ( $themidev_star ) {
	$filled = str_repeat( $themidev_star, $rating );
	$empty  = str_repeat( str_replace( '<svg ', '<svg class="is-empty" ', $themidev_star ), 5 - $rating );
	return $filled . $empty;
};

$themidev_initials = function ( $name ) {
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$out   = '';
	foreach ( array_slice( $parts, 0, 2 ) as $part ) {
		$out .= function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $part, 0, 1 ) ) : strtoupper( substr( $part, 0, 1 ) );
	}
	return $out;
};

$themidev_rated = function ( $rating ) {
	/* translators: %s: rating number */
	return sprintf( __( 'Rated %s out of 5', 'themidev' ), $rating );
};

$themidev_inline_html = array(
	'span'   => array(),
	'strong' => array(),
	'em'     => array(),
);
?>

<section class="testi" id="testimonials" aria-labelledby="testi-title">
	<div class="container">

		<div class="testi__head">
			<div class="testi__head-main" data-reveal>
				<?php if ( ! empty( $themidev_text['eyebrow'] ) ) : ?>
					<span class="testi__eyebrow"><?php echo esc_html( $themidev_text['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2 class="testi__title" id="testi-title"><?php echo wp_kses( $themidev_text['title'], $themidev_inline_html ); ?></h2>
			</div>

			<div class="testi__head-side" data-reveal style="--delay: 0.1s">
				<div class="testi__score">
					<span class="testi__score-num"><?php echo esc_html( number_format_i18n( $themidev_avg, 1 ) ); ?></span>
					<span class="testi__score-info">
						<span class="testi__stars testi__stars--sm" role="img" aria-label="<?php echo esc_attr( $themidev_rated( number_format_i18n( $themidev_avg, 1 ) ) ); ?>"><?php echo $themidev_stars( $themidev_avg_r ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span class="testi__score-text"><?php echo esc_html( $themidev_score_text ); ?></span>
					</span>
				</div>
				<?php if ( $themidev_count > 1 ) : ?>
					<div class="testi__nav">
						<button type="button" class="testi__arrow testi__arrow--prev" aria-label="<?php esc_attr_e( 'Previous testimonial', 'themidev' ); ?>" aria-controls="testi-track"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg></button>
						<button type="button" class="testi__arrow testi__arrow--next" aria-label="<?php esc_attr_e( 'Next testimonial', 'themidev' ); ?>" aria-controls="testi-track"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></button>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<ul class="testi__track" id="testi-track" tabindex="0" aria-label="<?php esc_attr_e( 'Client testimonials, scroll for more', 'themidev' ); ?>" data-reveal>
			<?php foreach ( $themidev_items as $themidev_item ) : ?>
				<li class="testi__slide">
					<figure class="testi__card">
						<div class="testi__card-top">
							<span class="testi__quote-mark" aria-hidden="true">&ldquo;</span>
							<div class="testi__stars" role="img" aria-label="<?php echo esc_attr( $themidev_rated( $themidev_item['rating'] ) ); ?>"><?php echo $themidev_stars( $themidev_item['rating'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></div>
						</div>
						<blockquote class="testi__text">
							<p><?php echo esc_html( $themidev_item['quote'] ); ?></p>
						</blockquote>
						<figcaption class="testi__author">
							<span class="testi__avatar" aria-hidden="true"><?php
							if ( $themidev_item['photo_id'] ) {
								echo wp_get_attachment_image( $themidev_item['photo_id'], 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) );
							} else {
								echo esc_html( $themidev_initials( $themidev_item['name'] ) );
							}
							?></span>
							<span class="testi__person">
								<span class="testi__name"><?php echo esc_html( $themidev_item['name'] ); ?></span>
								<?php if ( $themidev_item['role'] ) : ?>
									<span class="testi__role"><?php echo esc_html( $themidev_item['role'] ); ?></span>
								<?php endif; ?>
							</span>
							<?php if ( $themidev_item['tag'] ) : ?>
								<span class="testi__tag"><?php echo esc_html( $themidev_item['tag'] ); ?></span>
							<?php endif; ?>
						</figcaption>
					</figure>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php if ( $themidev_count > 1 ) : ?>
			<div class="testi__progress" aria-hidden="true">
				<span class="testi__counter"><span class="testi__current">01</span> / <span class="testi__total"><?php echo esc_html( sprintf( '%02d', $themidev_count ) ); ?></span></span>
				<span class="testi__bar"><span class="testi__bar-fill"></span></span>
			</div>
		<?php endif; ?>

	</div>
</section>
