<?php
/**
 * Front page: Latest tutorials (dynamic, from normal WordPress posts).
 *
 * - Big card:   your newest sticky post ("Featured"), otherwise your latest post ("Latest").
 * - Side list:  the next 3 posts.
 * - Category, date, reading time, excerpt and featured image come from each post.
 * - "View all tutorials" goes to Settings → Reading → Posts page.
 *
 * Change things from functions.php:
 *
 *     add_filter( 'themidev_blog_config', function ( $config ) {
 *         $config['list_count'] = 2;            // side list items
 *         $config['category']   = 'tutorials';  // only one category (slug)
 *         return $config;
 *     } );
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'themidev_section_notice' ) ) {
	require_once get_theme_file_path( 'inc/front-helpers.php' );
}

/* ---------- Settings ---------- */

$themidev_cfg = apply_filters(
	'themidev_blog_config',
	array(
		'list_count'    => 3,
		'category'      => '',         // Category slug to limit posts, empty = all.
		'excerpt_words' => 26,
		'date_format'   => 'M j, Y',   // Nov 20, 2026
		'featured_size' => 'large',
		'thumb_size'    => 'medium_large',
	)
);

$themidev_text = apply_filters(
	'themidev_blog_content',
	array(
		'eyebrow'   => __( 'Tutorials', 'themidev' ),
		/* translators: the part inside <span> is highlighted in orange. */
		'title'     => __( 'Learn web development, <span>step by step</span>', 'themidev' ),
		'all_text'  => __( 'View all tutorials', 'themidev' ),
		'read_text' => __( 'Read tutorial', 'themidev' ),
	)
);

/* ---------- Query: featured (sticky or latest) + list ---------- */

$themidev_common = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
if ( ! empty( $themidev_cfg['category'] ) ) {
	$themidev_common['category_name'] = sanitize_title( $themidev_cfg['category'] );
}

$themidev_featured = null;
$themidev_is_sticky = false;

$themidev_sticky_ids = array_filter( array_map( 'absint', (array) get_option( 'sticky_posts', array() ) ) );
if ( $themidev_sticky_ids ) {
	$themidev_sticky = get_posts(
		array_merge(
			$themidev_common,
			array(
				'post__in'       => $themidev_sticky_ids,
				'posts_per_page' => 1,
			)
		)
	);
	if ( $themidev_sticky ) {
		$themidev_featured  = $themidev_sticky[0];
		$themidev_is_sticky = true;
	}
}

$themidev_list_count = max( 0, absint( $themidev_cfg['list_count'] ) );
$themidev_posts      = get_posts(
	array_merge(
		$themidev_common,
		array(
			'posts_per_page' => $themidev_list_count + ( $themidev_featured ? 0 : 1 ),
			'post__not_in'   => $themidev_featured ? array( $themidev_featured->ID ) : array(), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in
		)
	)
);

if ( ! $themidev_featured && $themidev_posts ) {
	$themidev_featured = array_shift( $themidev_posts );
}

if ( ! $themidev_featured ) {
	themidev_section_notice( __( 'Tutorials', 'themidev' ), __( 'There are no published posts yet. Publish a blog post, then reload.', 'themidev' ) );
	return;
}

/* ---------- Helpers for the markup ---------- */

$themidev_card = function ( $post ) use ( $themidev_cfg ) {
	$cat = themidev_primary_category( $post->ID );
	return array(
		'url'      => get_permalink( $post ),
		'title'    => get_the_title( $post ),
		'cat'      => $cat ? $cat->name : '',
		'iso'      => get_the_date( 'Y-m-d', $post ),
		'date'     => get_the_date( $themidev_cfg['date_format'], $post ),
		'minutes'  => themidev_reading_time( $post->ID ),
		'thumb_id' => get_post_thumbnail_id( $post ),
		'excerpt'  => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post ) ), absint( $themidev_cfg['excerpt_words'] ), '…' ),
	);
};

$themidev_meta_line = function ( $card ) {
	return sprintf(
		'<time datetime="%1$s">%2$s</time> <i aria-hidden="true">&bull;</i> %3$s',
		esc_attr( $card['iso'] ),
		esc_html( $card['date'] ),
		esc_html(
			sprintf(
				/* translators: %d: minutes */
				_n( '%d min read', '%d min read', $card['minutes'], 'themidev' ),
				$card['minutes']
			)
		)
	);
};

$themidev_feat = $themidev_card( $themidev_featured );

$themidev_inline_html = array(
	'span'   => array(),
	'strong' => array(),
	'em'     => array(),
);

$themidev_arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
?>

<section class="blog" id="blog" aria-labelledby="blog-title">
	<div class="container">

		<div class="blog__head">
			<div class="blog__head-main" data-reveal>
				<?php if ( ! empty( $themidev_text['eyebrow'] ) ) : ?>
					<span class="blog__eyebrow"><?php echo esc_html( $themidev_text['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2 class="blog__title" id="blog-title"><?php echo wp_kses( $themidev_text['title'], $themidev_inline_html ); ?></h2>
			</div>
			<a href="<?php echo esc_url( themidev_blog_url() ); ?>" class="blog__head-btn" data-reveal style="--delay: 0.1s">
				<?php echo esc_html( $themidev_text['all_text'] ); ?>
				<span class="blog__head-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
			</a>
		</div>

		<div class="blog__layout<?php echo $themidev_posts ? '' : ' blog__layout--single'; ?>">

			<!-- Featured post -->
			<article class="blog__featured" data-reveal>
				<a href="<?php echo esc_url( $themidev_feat['url'] ); ?>" class="blog__featured-link">
					<div class="blog__featured-media">
						<?php
						if ( $themidev_feat['thumb_id'] ) {
							echo wp_get_attachment_image(
								$themidev_feat['thumb_id'],
								$themidev_cfg['featured_size'],
								false,
								array(
									'alt'     => '', // Decorative: the title is right below.
									'loading' => 'lazy',
								)
							);
						}
						?>
						<span class="blog__badge"><?php echo $themidev_is_sticky ? esc_html__( 'Featured', 'themidev' ) : esc_html__( 'Latest', 'themidev' ); ?></span>
					</div>
					<div class="blog__featured-body">
						<div class="blog__featured-top">
							<?php if ( $themidev_feat['cat'] ) : ?>
								<span class="blog__cat"><?php echo esc_html( $themidev_feat['cat'] ); ?></span>
							<?php endif; ?>
							<p class="blog__meta"><?php echo $themidev_meta_line( $themidev_feat ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></p>
						</div>
						<h3 class="blog__featured-title"><?php echo esc_html( $themidev_feat['title'] ); ?></h3>
						<?php if ( $themidev_feat['excerpt'] ) : ?>
							<p class="blog__featured-text"><?php echo esc_html( $themidev_feat['excerpt'] ); ?></p>
						<?php endif; ?>
						<span class="blog__read">
							<?php echo esc_html( $themidev_text['read_text'] ); ?>
							<span class="blog__read-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						</span>
					</div>
				</a>
			</article>

			<?php if ( $themidev_posts ) : ?>
				<!-- Recent posts -->
				<ul class="blog__list">
					<?php foreach ( $themidev_posts as $themidev_i => $themidev_post ) : ?>
						<?php $themidev_item = $themidev_card( $themidev_post ); ?>
						<li class="blog__item" data-reveal style="--delay: <?php echo esc_attr( number_format( 0.1 + $themidev_i * 0.08, 2, '.', '' ) ); ?>s">
							<a href="<?php echo esc_url( $themidev_item['url'] ); ?>" class="blog__item-link">
								<div class="blog__item-thumb">
									<?php
									if ( $themidev_item['thumb_id'] ) {
										echo wp_get_attachment_image(
											$themidev_item['thumb_id'],
											$themidev_cfg['thumb_size'],
											false,
											array(
												'alt'     => '',
												'loading' => 'lazy',
											)
										);
									}
									?>
								</div>
								<div class="blog__item-body">
									<?php if ( $themidev_item['cat'] ) : ?>
										<span class="blog__cat"><?php echo esc_html( $themidev_item['cat'] ); ?></span>
									<?php endif; ?>
									<h3 class="blog__item-title"><?php echo esc_html( $themidev_item['title'] ); ?></h3>
									<p class="blog__meta"><?php echo $themidev_meta_line( $themidev_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></p>
								</div>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

		</div>

	</div>
</section>
