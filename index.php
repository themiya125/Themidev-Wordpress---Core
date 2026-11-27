<?php
/**
 * Blog / Tutorials listing.
 *
 * Used for the Posts page (home.php loads this file), category, tag, author
 * and date archives (archive.php loads this file), and as the theme fallback.
 *
 * Works without JavaScript (real links, ?q= search form, numbered pages).
 * With JavaScript, tabs, search and pagination swap content in place
 * (assets/js/posts.js) using the same server-rendered markup.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;

$themidev_q        = themidev_blog_search_term();
$themidev_base     = themidev_blog_base_url();
$themidev_blog_url = (int) get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
$themidev_current  = is_category() ? get_queried_object() : null;
$themidev_featured = themidev_blog_show_featured() ? get_post( themidev_blog_featured_id() ) : null;
$themidev_total    = (int) wp_count_posts( 'post' )->publish;
$themidev_found    = (int) $wp_query->found_posts + ( $themidev_featured ? 1 : 0 );

$themidev_cats = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);
$themidev_tabs = array_slice( $themidev_cats, 0, 7 );
if ( $themidev_current && ! in_array( $themidev_current->term_id, wp_list_pluck( $themidev_tabs, 'term_id' ), true ) ) {
	$themidev_tabs[] = $themidev_current;
}

// Hero copy per context.
$themidev_hero_text = __( 'Step-by-step guides on HTML, CSS, JavaScript, WordPress and performance, written from real client projects.', 'themidev' );
if ( is_category() || is_tag() ) {
	$themidev_term       = get_queried_object();
	$themidev_hero_title = esc_html( $themidev_term->name ) . ' <span>' . esc_html__( 'tutorials', 'themidev' ) . '</span>';
	$themidev_hero_text  = $themidev_term->description ? wp_strip_all_tags( $themidev_term->description ) : $themidev_hero_text;
} elseif ( is_author() ) {
	$themidev_hero_title = esc_html__( 'Tutorials by', 'themidev' ) . ' <span>' . esc_html( get_the_author_meta( 'display_name', get_queried_object_id() ) ) . '</span>';
	$themidev_bio        = get_the_author_meta( 'description', get_queried_object_id() );
	$themidev_hero_text  = $themidev_bio ? $themidev_bio : $themidev_hero_text;
} elseif ( is_date() ) {
	$themidev_hero_title = esc_html__( 'Tutorials from', 'themidev' ) . ' <span>' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
} else {
	$themidev_hero_title = esc_html__( 'Tutorials & articles for', 'themidev' ) . ' <span>' . esc_html__( 'web developers', 'themidev' ) . '</span>';
}

$themidev_x_icon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
?>

<!-- ============================================
     BLOG: HERO
     ============================================ -->
<section class="posts-hero" aria-labelledby="posts-hero-title">
	<div class="posts-hero__bg" aria-hidden="true"></div>
	<div class="container">
		<div class="posts-hero__inner">

			<div class="posts-hero__content" data-swap="hero">
				<?php themidev_breadcrumbs(); ?>
				<h1 class="posts-hero__title" id="posts-hero-title"><?php echo wp_kses( $themidev_hero_title, array( 'span' => array() ) ); ?></h1>
				<p class="posts-hero__text"><?php echo esc_html( $themidev_hero_text ); ?></p>
				<ul class="posts-hero__stats">
					<li class="posts-hero__stat"><strong><?php echo esc_html( number_format_i18n( $themidev_total ) ); ?></strong> <?php echo esc_html( _n( 'Tutorial', 'Tutorials', $themidev_total, 'themidev' ) ); ?></li>
					<li class="posts-hero__stat"><strong><?php echo esc_html( number_format_i18n( count( $themidev_cats ) ) ); ?></strong> <?php echo esc_html( _n( 'Topic', 'Topics', count( $themidev_cats ), 'themidev' ) ); ?></li>
					<li class="posts-hero__stat"><strong><?php esc_html_e( 'Weekly', 'themidev' ); ?></strong> <?php esc_html_e( 'New posts', 'themidev' ); ?></li>
				</ul>
			</div>

			<div class="posts-hero__search-card">
				<form class="posts-hero__search" role="search" method="get" action="<?php echo esc_url( $themidev_base ); ?>" data-swap-attr="action">
					<label class="posts-hero__search-label" for="posts-search"><?php esc_html_e( 'Search tutorials', 'themidev' ); ?></label>
					<div class="posts-hero__field">
						<span class="posts-hero__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></span>
						<input type="search" id="posts-search" name="q" class="posts-hero__input" value="<?php echo esc_attr( $themidev_q ); ?>" placeholder="<?php esc_attr_e( 'e.g. grid, gutenberg, speed...', 'themidev' ); ?>" autocomplete="off">
						<button type="button" class="posts-hero__clear" aria-label="<?php esc_attr_e( 'Clear search', 'themidev' ); ?>" <?php echo '' === $themidev_q ? 'hidden' : ''; ?>><?php echo $themidev_x_icon; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
						<button type="submit" class="posts-hero__submit screen-reader-text"><?php esc_html_e( 'Search', 'themidev' ); ?></button>
					</div>
				</form>
				<?php if ( $themidev_cats ) : ?>
					<div class="posts-hero__topics">
						<span class="posts-hero__topics-label"><?php esc_html_e( 'Popular topics', 'themidev' ); ?></span>
						<div class="posts-hero__topics-list">
							<?php foreach ( array_slice( $themidev_cats, 0, 4 ) as $themidev_cat ) : ?>
								<a class="posts-hero__topic" href="<?php echo esc_url( get_category_link( $themidev_cat ) ); ?>" data-nav><?php echo esc_html( $themidev_cat->name ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>


<!-- ============================================
     BLOG: FEATURED + LIST
     ============================================ -->
<section class="posts" id="posts" aria-label="<?php esc_attr_e( 'All tutorials', 'themidev' ); ?>">
	<div class="container">

		<div class="posts__featured-slot" data-swap="featured">
			<?php
			if ( $themidev_featured ) :
				$GLOBALS['post'] = $themidev_featured; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				setup_postdata( $themidev_featured );
				$themidev_f_cat = themidev_blog_primary_cat();
				?>
				<article class="posts__featured">
					<a href="<?php the_permalink(); ?>" class="posts__featured-media" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'class' => 'posts__featured-img', 'alt' => '', 'fetchpriority' => 'high' ) ); ?>
						<?php else : ?>
							<span class="posts__card-placeholder posts__card-placeholder--lg"><span>&lt;/&gt;</span></span>
						<?php endif; ?>
						<span class="posts__featured-badge"><?php echo is_sticky() ? esc_html__( 'Editor\'s pick', 'themidev' ) : esc_html__( 'Latest', 'themidev' ); ?></span>
					</a>
					<div class="posts__featured-body">
						<div class="posts__featured-top">
							<?php if ( $themidev_f_cat ) : ?>
								<a class="posts__featured-cat" href="<?php echo esc_url( get_category_link( $themidev_f_cat ) ); ?>" data-nav><?php echo esc_html( $themidev_f_cat->name ); ?></a>
							<?php endif; ?>
							<p class="posts__meta">
								<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
								<i aria-hidden="true">&bull;</i>
								<?php
								/* translators: %d: minutes */
								printf( esc_html__( '%d min read', 'themidev' ), (int) themidev_reading_time() );
								?>
							</p>
						</div>
						<h2 class="posts__featured-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="posts__featured-text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32, '…' ) ); ?></p>
						<div class="posts__featured-foot">
							<span class="posts__author">
								<span class="posts__avatar" aria-hidden="true"><?php echo esc_html( themidev_initials( get_the_author() ) ); ?></span>
								<span class="posts__author-text"><strong><?php the_author(); ?></strong><small><?php echo esc_html( themidev_author_role( (int) get_the_author_meta( 'ID' ) ) ); ?></small></span>
							</span>
							<a href="<?php the_permalink(); ?>" class="posts__featured-btn">
								<?php esc_html_e( 'Read tutorial', 'themidev' ); ?>
								<span class="posts__featured-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span>
							</a>
						</div>
					</div>
				</article>
				<?php
				wp_reset_postdata();
			endif;
			?>
		</div>

		<!-- Category tabs -->
		<div class="posts__bar" data-swap="bar">
			<?php if ( $themidev_tabs ) : ?>
				<nav class="posts__tabs" aria-label="<?php esc_attr_e( 'Filter by topic', 'themidev' ); ?>">
					<a href="<?php echo esc_url( $themidev_blog_url ); ?>" class="posts__tab<?php echo is_home() ? ' is-active' : ''; ?>" <?php echo is_home() ? 'aria-current="page"' : ''; ?> data-nav>
						<?php esc_html_e( 'All', 'themidev' ); ?> <span class="posts__tab-count"><?php echo esc_html( number_format_i18n( $themidev_total ) ); ?></span>
					</a>
					<?php foreach ( $themidev_tabs as $themidev_tab ) : ?>
						<?php $themidev_on = $themidev_current && $themidev_current->term_id === $themidev_tab->term_id; ?>
						<a href="<?php echo esc_url( get_category_link( $themidev_tab ) ); ?>" class="posts__tab<?php echo $themidev_on ? ' is-active' : ''; ?>" <?php echo $themidev_on ? 'aria-current="page"' : ''; ?> data-nav>
							<?php echo esc_html( $themidev_tab->name ); ?> <span class="posts__tab-count"><?php echo esc_html( number_format_i18n( $themidev_tab->count ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
			<p class="posts__results" aria-live="polite">
				<strong class="posts__count"><?php echo esc_html( number_format_i18n( $themidev_found ) ); ?></strong>
				<span class="posts__count-label">
					<?php
					if ( '' !== $themidev_q ) {
						/* translators: %s: search term */
						echo esc_html( sprintf( _n( 'result for “%s”', 'results for “%s”', $themidev_found, 'themidev' ), $themidev_q ) );
					} else {
						echo esc_html( _n( 'article', 'articles', $themidev_found, 'themidev' ) );
					}
					?>
				</span>
			</p>
		</div>

		<div class="posts__layout">

			<!-- Post grid -->
			<div class="posts__main">
				<div class="posts__results-region" data-swap="grid">
					<?php if ( have_posts() ) : ?>
						<div class="posts__grid">
							<?php
							while ( have_posts() ) :
								the_post();
								get_template_part( 'template-parts/cards/card', 'tutorial' );
							endwhile;
							?>
						</div>
					<?php elseif ( ! $themidev_featured ) : ?>
						<div class="posts__empty">
							<p class="posts__empty-title"><?php esc_html_e( 'No tutorials found', 'themidev' ); ?></p>
							<p class="posts__empty-text"><?php esc_html_e( 'Try another keyword or topic. New tutorials are added every week.', 'themidev' ); ?></p>
							<a class="posts__empty-reset" href="<?php echo esc_url( $themidev_blog_url ); ?>" data-nav><?php esc_html_e( 'Show all tutorials', 'themidev' ); ?></a>
						</div>
					<?php endif; ?>
				</div>

				<?php themidev_blog_ad( 'ad-blog-feed', '', '728 × 90' ); ?>

				<div class="posts__pagination-region" data-swap="pagination">
					<?php
					$themidev_links = paginate_links(
						array(
							'type'      => 'array',
							'mid_size'  => 1,
							'end_size'  => 1,
							'prev_text' => '&larr; <span>' . esc_html__( 'Prev', 'themidev' ) . '</span>',
							'next_text' => '<span>' . esc_html__( 'Next', 'themidev' ) . '</span> &rarr;',
						)
					);
					if ( $themidev_links ) :
						?>
						<nav class="posts__pagination" aria-label="<?php esc_attr_e( 'Tutorials pages', 'themidev' ); ?>">
							<?php
							foreach ( $themidev_links as $themidev_link ) {
								// Add our classes + data-nav to the core markup.
								$themidev_link = str_replace( 'class="prev page-numbers', 'data-nav class="posts__page posts__page--prev prev page-numbers', $themidev_link );
								$themidev_link = str_replace( 'class="next page-numbers', 'data-nav class="posts__page posts__page--next next page-numbers', $themidev_link );
								$themidev_link = preg_replace( '/class="page-numbers/', 'data-nav class="posts__page posts__page--num page-numbers', $themidev_link, 1 );
								echo $themidev_link; // phpcs:ignore WordPress.Security.EscapeOutput -- core paginate_links() markup.
							}
							?>
						</nav>
					<?php endif; ?>
				</div>
			</div>

			<!-- Sidebar -->
			<aside class="posts__sidebar" aria-label="<?php esc_attr_e( 'Blog sidebar', 'themidev' ); ?>">

				<?php $themidev_popular = themidev_blog_popular_ids( 4 ); ?>
				<?php if ( $themidev_popular ) : ?>
					<div class="posts__widget">
						<h2 class="posts__widget-title"><?php esc_html_e( 'Most popular', 'themidev' ); ?></h2>
						<ol class="posts__pop-list">
							<?php foreach ( $themidev_popular as $themidev_i => $themidev_pid ) : ?>
								<?php $themidev_p_cat = themidev_blog_primary_cat( $themidev_pid ); ?>
								<li class="posts__pop-item">
									<a href="<?php echo esc_url( get_permalink( $themidev_pid ) ); ?>" class="posts__pop">
										<span class="posts__pop-num"><?php echo esc_html( str_pad( (string) ( $themidev_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
										<span class="posts__pop-body">
											<span class="posts__pop-title"><?php echo esc_html( get_the_title( $themidev_pid ) ); ?></span>
											<span class="posts__pop-meta">
												<?php
												$themidev_bits = array();
												if ( $themidev_p_cat ) {
													$themidev_bits[] = $themidev_p_cat->name;
												}
												/* translators: %d: minutes */
												$themidev_bits[] = sprintf( __( '%d min read', 'themidev' ), themidev_reading_time( $themidev_pid ) );
												echo esc_html( implode( ' · ', $themidev_bits ) );
												?>
											</span>
										</span>
									</a>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endif; ?>

				<?php if ( $themidev_cats ) : ?>
					<div class="posts__widget">
						<h2 class="posts__widget-title"><?php esc_html_e( 'Topics', 'themidev' ); ?></h2>
						<ul class="posts__side-cats">
							<?php foreach ( $themidev_cats as $themidev_cat ) : ?>
								<li class="posts__side-item">
									<a class="posts__side-cat" href="<?php echo esc_url( get_category_link( $themidev_cat ) ); ?>" data-nav>
										<span class="posts__side-name"><?php echo esc_html( $themidev_cat->name ); ?></span>
										<span class="posts__side-count"><?php echo esc_html( number_format_i18n( $themidev_cat->count ) ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php $themidev_news = themidev_mod( 'themidev_news_action' ); ?>
				<?php if ( $themidev_news ) : ?>
					<div class="posts__news">
						<p class="posts__news-title"><?php echo esc_html( themidev_mod( 'themidev_news_title' ) ); ?></p>
						<p class="posts__news-text"><?php echo esc_html( themidev_mod( 'themidev_news_text' ) ); ?></p>
						<form class="posts__news-form" action="<?php echo esc_url( $themidev_news ); ?>" method="post" target="_blank">
							<label class="screen-reader-text" for="side-news-email"><?php esc_html_e( 'Email address', 'themidev' ); ?></label>
							<input type="email" id="side-news-email" name="<?php echo esc_attr( themidev_mod( 'themidev_news_field' ) ); ?>" class="posts__news-input" placeholder="<?php esc_attr_e( 'Your email', 'themidev' ); ?>" autocomplete="email" required>
							<button type="submit" class="posts__news-btn"><?php esc_html_e( 'Subscribe', 'themidev' ); ?></button>
						</form>
					</div>
				<?php endif; ?>

				<?php themidev_blog_ad( 'ad-blog-sidebar', 'box', '300 × 250' ); ?>

				<?php
				$themidev_tags = get_tags(
					array(
						'orderby' => 'count',
						'order'   => 'DESC',
						'number'  => 12,
					)
				);
				?>
				<?php if ( $themidev_tags && ! is_wp_error( $themidev_tags ) ) : ?>
					<div class="posts__widget">
						<h2 class="posts__widget-title"><?php esc_html_e( 'Tags', 'themidev' ); ?></h2>
						<div class="posts__tags">
							<?php foreach ( $themidev_tags as $themidev_tag ) : ?>
								<a class="posts__tag" href="<?php echo esc_url( get_tag_link( $themidev_tag ) ); ?>" data-nav>#<?php echo esc_html( $themidev_tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( themidev_has_type( 'snippet' ) ) : ?>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'snippet' ) ); ?>" class="posts__promo">
						<span class="posts__promo-mono" aria-hidden="true">&lt;/&gt;</span>
						<span class="posts__promo-title"><?php esc_html_e( 'Free code library', 'themidev' ); ?></span>
						<span class="posts__promo-text"><?php esc_html_e( 'Copy-paste snippets from every tutorial.', 'themidev' ); ?></span>
						<span class="posts__promo-link"><?php esc_html_e( 'Browse snippets', 'themidev' ); ?> &rarr;</span>
					</a>
				<?php endif; ?>
			</aside>

		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/sections/clib-cta',
	null,
	array(
		'eyebrow'    => __( 'need a hand?', 'themidev' ),
		'title'      => __( 'Rather have it', 'themidev' ),
		'highlight'  => __( 'built for you', 'themidev' ),
		'suffix'     => '?',
		'text'       => __( 'Skip the tutorials and get a fast, modern website built by the person who wrote them.', 'themidev' ),
		'link_url'   => themidev_has_type( 'snippet' ) ? get_post_type_archive_link( 'snippet' ) : '',
		'link_label' => __( 'Browse the code library', 'themidev' ),
	)
);

get_footer();
