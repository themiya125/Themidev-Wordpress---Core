<?php
/**
 * Single blog post / tutorial.
 *
 * Ad slots: "Ad: After Post Title" (under the cover), "Ad: Inside Content (1/2)"
 * (inserted automatically between paragraphs), "Ad: After Post Content" and
 * "Ad: Sidebar (sticky)".
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$themidev_id         = get_the_ID();
	$themidev_author_id  = (int) get_the_author_meta( 'ID' );
	$themidev_author     = get_the_author();
	$themidev_cat        = themidev_blog_primary_cat();
	$themidev_hide_thumb = (bool) get_post_meta( $themidev_id, '_themidev_hide_featured', true );
	$themidev_level      = (string) get_post_meta( $themidev_id, '_themidev_level', true );
	$themidev_levels     = themidev_post_levels();
	$themidev_snippet_id = (int) get_post_meta( $themidev_id, '_themidev_snippet_id', true );
	$themidev_blog_url   = (int) get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
	$themidev_updated    = get_the_modified_date( 'U' ) > get_the_date( 'U' ) + DAY_IN_SECONDS;
	$themidev_has_cover  = has_post_thumbnail() && ! $themidev_hide_thumb;

	// Render content first so the table of contents can be built from its H2s.
	$themidev_content = apply_filters( 'the_content', get_the_content() );
	$themidev_content = str_replace( ']]>', ']]&gt;', $themidev_content );
	$themidev_toc     = themidev_snip_toc( $themidev_content );
	$themidev_has_cmt = comments_open() || get_comments_number();

	$themidev_url   = rawurlencode( get_permalink() );
	$themidev_title = rawurlencode( get_the_title() );
	$themidev_share = array(
		'x'        => array( "https://twitter.com/intent/tweet?url={$themidev_url}&text={$themidev_title}", 'X', __( 'Share on X', 'themidev' ) ),
		'linkedin' => array( "https://www.linkedin.com/sharing/share-offsite/?url={$themidev_url}", 'LinkedIn', __( 'Share on LinkedIn', 'themidev' ) ),
		'whatsapp' => array( "https://wa.me/?text={$themidev_title}%20{$themidev_url}", 'WhatsApp', __( 'Share on WhatsApp', 'themidev' ) ),
	);
	$themidev_share_icons = array(
		'x'        => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
		'linkedin' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>',
		'whatsapp' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>',
	);
	?>

	<div class="article-progress" aria-hidden="true"><span class="article-progress__bar"></span></div>

	<!-- ============================================
	     POST: HERO
	     ============================================ -->
	<section class="article-hero<?php echo $themidev_has_cover ? ' article-hero--cover' : ''; ?>" aria-labelledby="post-title">
		<div class="article-hero__bg" aria-hidden="true"></div>
		<div class="container">
			<div class="article-hero__inner">
				<?php themidev_breadcrumbs(); ?>

				<?php if ( $themidev_cat ) : ?>
					<a href="<?php echo esc_url( get_category_link( $themidev_cat ) ); ?>" class="article-hero__cat"><?php echo esc_html( $themidev_cat->name ); ?></a>
				<?php endif; ?>

				<h1 class="article-hero__title" id="post-title"><?php the_title(); ?></h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="article-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="article-hero__meta">
					<a class="article-hero__author" href="<?php echo esc_url( get_author_posts_url( $themidev_author_id ) ); ?>">
						<span class="article-hero__avatar" aria-hidden="true"><?php echo esc_html( themidev_initials( $themidev_author ) ); ?></span>
						<span class="article-hero__author-text">
							<strong><?php echo esc_html( $themidev_author ); ?></strong>
							<small><?php echo esc_html( themidev_author_role( $themidev_author_id ) ); ?></small>
						</span>
					</a>
					<ul class="article-hero__facts">
						<li class="article-hero__fact"><span><?php esc_html_e( 'Published', 'themidev' ); ?></span><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time></li>
						<?php if ( $themidev_updated ) : ?>
							<li class="article-hero__fact"><span><?php esc_html_e( 'Updated', 'themidev' ); ?></span><time datetime="<?php echo esc_attr( get_the_modified_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'M j, Y' ) ); ?></time></li>
						<?php endif; ?>
						<li class="article-hero__fact"><span><?php esc_html_e( 'Reading time', 'themidev' ); ?></span>
							<?php
							/* translators: %d: minutes */
							printf( esc_html__( '%d min', 'themidev' ), (int) themidev_reading_time() );
							?>
						</li>
						<?php if ( isset( $themidev_levels[ $themidev_level ] ) ) : ?>
							<li class="article-hero__fact"><span><?php esc_html_e( 'Level', 'themidev' ); ?></span><?php echo esc_html( $themidev_levels[ $themidev_level ] ); ?></li>
						<?php endif; ?>
					</ul>
				</div>
			</div>

			<?php if ( $themidev_has_cover ) : ?>
				<figure class="article-hero__cover">
					<?php the_post_thumbnail( 'full', array( 'class' => 'article-hero__img', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1300px) 100vw, 1270px' ) ); ?>
				</figure>
			<?php endif; ?>
		</div>
	</section>


	<!-- ============================================
	     POST: BODY
	     ============================================ -->
	<section class="article">
		<div class="container">
			<?php themidev_ad_slot( 'ad-after-title' ); ?>

			<div class="article__layout">

				<!-- Share rail (desktop) -->
				<div class="article__rail">
					<div class="article__rail-inner" role="group" aria-label="<?php esc_attr_e( 'Share this article', 'themidev' ); ?>">
						<span class="article__rail-label"><?php esc_html_e( 'Share', 'themidev' ); ?></span>
						<button type="button" class="article__rail-btn" data-copy-link="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Copy link', 'themidev' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg></button>
						<?php foreach ( $themidev_share as $themidev_net => $themidev_s ) : ?>
							<a href="<?php echo esc_url( $themidev_s[0] ); ?>" class="article__rail-btn" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $themidev_s[2] ); ?>"><?php echo $themidev_share_icons[ $themidev_net ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Article -->
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'article__main' ); ?>>

					<?php if ( count( $themidev_toc ) > 1 ) : ?>
						<details class="article__toc-mobile">
							<summary><?php esc_html_e( 'On this page', 'themidev' ); ?></summary>
							<ol class="article__toc-mobile-list">
								<?php foreach ( $themidev_toc as $themidev_item ) : ?>
									<li class="article__toc-mobile-item"><a href="#<?php echo esc_attr( $themidev_item[0] ); ?>"><?php echo esc_html( $themidev_item[1] ); ?></a></li>
								<?php endforeach; ?>
							</ol>
						</details>
					<?php endif; ?>

					<div class="article__content">
						<?php echo $themidev_content; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?>
						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="article__page-links">' . esc_html__( 'Pages:', 'themidev' ),
								'after'  => '</nav>',
							)
						);
						?>
					</div>

					<?php themidev_ad_slot( 'ad-after-content' ); ?>

					<!-- Tags + share -->
					<div class="article__foot">
						<?php $themidev_tags = get_the_tags(); ?>
						<?php if ( $themidev_tags ) : ?>
							<div class="article__tags">
								<span class="article__tags-label"><?php esc_html_e( 'Tags:', 'themidev' ); ?></span>
								<?php foreach ( $themidev_tags as $themidev_tag ) : ?>
									<a class="article__tag" href="<?php echo esc_url( get_tag_link( $themidev_tag ) ); ?>">#<?php echo esc_html( $themidev_tag->name ); ?></a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<div class="article__share">
							<span class="article__share-label"><?php esc_html_e( 'Share:', 'themidev' ); ?></span>
							<button type="button" class="article__share-btn" data-copy-link="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Copy link', 'themidev' ); ?></button>
							<?php foreach ( $themidev_share as $themidev_s ) : ?>
								<a href="<?php echo esc_url( $themidev_s[0] ); ?>" class="article__share-btn" target="_blank" rel="noopener"><?php echo esc_html( $themidev_s[1] ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- Author box -->
					<div class="article__author">
						<span class="article__author-avatar" aria-hidden="true"><?php echo esc_html( themidev_initials( $themidev_author ) ); ?></span>
						<div class="article__author-body">
							<p class="article__author-label"><?php esc_html_e( 'Written by', 'themidev' ); ?></p>
							<p class="article__author-name"><a href="<?php echo esc_url( get_author_posts_url( $themidev_author_id ) ); ?>"><?php echo esc_html( $themidev_author ); ?></a></p>
							<?php $themidev_bio = get_the_author_meta( 'description', $themidev_author_id ); ?>
							<?php if ( $themidev_bio ) : ?>
								<p class="article__author-bio"><?php echo esc_html( $themidev_bio ); ?></p>
							<?php endif; ?>
							<div class="article__author-links">
								<?php foreach ( themidev_article_author_links( $themidev_author_id ) as $themidev_l ) : ?>
									<a href="<?php echo esc_url( $themidev_l[0] ); ?>" class="<?php echo $themidev_l[2] ? 'article__author-hire' : 'article__author-link'; ?>" <?php echo $themidev_l[2] ? '' : 'target="_blank" rel="noopener"'; ?>><?php echo esc_html( $themidev_l[1] ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<!-- Previous / next -->
					<?php
					$themidev_prev = get_previous_post();
					$themidev_next = get_next_post();
					if ( $themidev_prev || $themidev_next ) :
						?>
						<nav class="article__pager" aria-label="<?php esc_attr_e( 'More tutorials', 'themidev' ); ?>">
							<?php if ( $themidev_prev ) : ?>
								<a href="<?php echo esc_url( get_permalink( $themidev_prev ) ); ?>" class="article__pager-link article__pager-link--prev">
									<span class="article__pager-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg></span>
									<span class="article__pager-text">
										<span class="article__pager-label"><?php esc_html_e( 'Previous tutorial', 'themidev' ); ?></span>
										<span class="article__pager-title"><?php echo esc_html( get_the_title( $themidev_prev ) ); ?></span>
									</span>
								</a>
							<?php endif; ?>
							<?php if ( $themidev_next ) : ?>
								<a href="<?php echo esc_url( get_permalink( $themidev_next ) ); ?>" class="article__pager-link article__pager-link--next">
									<span class="article__pager-text">
										<span class="article__pager-label"><?php esc_html_e( 'Next tutorial', 'themidev' ); ?></span>
										<span class="article__pager-title"><?php echo esc_html( get_the_title( $themidev_next ) ); ?></span>
									</span>
									<span class="article__pager-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>
								</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>

					<?php
					if ( $themidev_has_cmt ) {
						comments_template( '/comments-snippet.php' );
					}
					?>
				</article>

				<!-- Sidebar -->
				<aside class="article__sidebar" aria-label="<?php esc_attr_e( 'Article sidebar', 'themidev' ); ?>">
					<?php if ( $themidev_toc ) : ?>
						<nav class="article__toc" aria-label="<?php esc_attr_e( 'On this page', 'themidev' ); ?>">
							<p class="article__side-title"><?php esc_html_e( 'On this page', 'themidev' ); ?></p>
							<ul class="article__toc-list">
								<?php foreach ( $themidev_toc as $themidev_i => $themidev_item ) : ?>
									<li class="article__toc-item"><a href="#<?php echo esc_attr( $themidev_item[0] ); ?>" class="article__toc-link<?php echo 0 === $themidev_i ? ' is-active' : ''; ?>"><?php echo esc_html( $themidev_item[1] ); ?></a></li>
								<?php endforeach; ?>
								<?php if ( $themidev_has_cmt ) : ?>
									<li class="article__toc-item"><a href="#comments" class="article__toc-link"><?php esc_html_e( 'Comments', 'themidev' ); ?></a></li>
								<?php endif; ?>
							</ul>
							<div class="article__toc-progress" aria-hidden="true"><span class="article__toc-progress-bar"></span></div>
						</nav>
					<?php endif; ?>

					<?php
					$themidev_side_ad = themidev_get_ad_slot( 'ad-sidebar' );
					if ( $themidev_side_ad ) {
						echo '<div class="article__ad article__ad--box">' . $themidev_side_ad . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- widget output.
					} elseif ( themidev_ads_enabled() && current_user_can( 'edit_theme_options' ) ) {
						echo '<a class="article__ad article__ad--box article__ad--empty" href="' . esc_url( admin_url( 'widgets.php' ) ) . '"><span class="article__ad-label">' . esc_html__( 'Ad slot (visible to admins only) — add a Custom HTML widget to "Ad: Sidebar (sticky)"', 'themidev' ) . '</span><span class="article__ad-size">300 × 250</span></a>';
					}
					?>

					<?php
					$themidev_snippet = $themidev_snippet_id ? get_post( $themidev_snippet_id ) : null;
					if ( $themidev_snippet && 'publish' === $themidev_snippet->post_status ) :
						?>
						<a href="<?php echo esc_url( get_permalink( $themidev_snippet ) ); ?>" class="article__promo">
							<span class="article__promo-mono" aria-hidden="true">&lt;/&gt;</span>
							<span class="article__promo-title"><?php esc_html_e( 'Get the code', 'themidev' ); ?></span>
							<span class="article__promo-text">
								<?php
								/* translators: %s: snippet title */
								echo esc_html( sprintf( __( 'Copy “%s” from the code library.', 'themidev' ), get_the_title( $themidev_snippet ) ) );
								?>
							</span>
							<span class="article__promo-link"><?php esc_html_e( 'Open snippet', 'themidev' ); ?> &rarr;</span>
						</a>
					<?php elseif ( themidev_has_type( 'snippet' ) ) : ?>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'snippet' ) ); ?>" class="article__promo">
							<span class="article__promo-mono" aria-hidden="true">&lt;/&gt;</span>
							<span class="article__promo-title"><?php esc_html_e( 'Free code library', 'themidev' ); ?></span>
							<span class="article__promo-text"><?php esc_html_e( 'Copy-paste snippets from every tutorial.', 'themidev' ); ?></span>
							<span class="article__promo-link"><?php esc_html_e( 'Browse snippets', 'themidev' ); ?> &rarr;</span>
						</a>
					<?php endif; ?>
				</aside>

			</div>
		</div>
	</section>

	<?php
	// Related: same category, then newest.
	$themidev_related = array();
	$themidev_rounds  = array();
	$themidev_cat_ids = wp_get_post_categories( $themidev_id );
	if ( $themidev_cat_ids ) {
		$themidev_rounds[] = array( 'category__in' => $themidev_cat_ids );
	}
	$themidev_rounds[] = array();

	foreach ( $themidev_rounds as $themidev_extra ) {
		if ( count( $themidev_related ) >= 3 ) {
			break;
		}
		$themidev_related = array_merge(
			$themidev_related,
			get_posts(
				array_merge(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => 3 - count( $themidev_related ),
						'post__not_in'        => array_merge( array( $themidev_id ), $themidev_related ),
						'fields'              => 'ids',
						'no_found_rows'       => true,
						'ignore_sticky_posts' => true,
					),
					$themidev_extra
				)
			)
		);
	}

	if ( $themidev_related ) :
		$themidev_rq = new WP_Query(
			array(
				'post_type'      => 'post',
				'post__in'       => $themidev_related,
				'orderby'        => 'post__in',
				'posts_per_page' => 3,
				'no_found_rows'  => true,
			)
		);
		?>
		<!-- ============================================
		     POST: RELATED
		     ============================================ -->
		<section class="posts posts--related" aria-labelledby="related-posts-title">
			<div class="container">
				<div class="posts__related-head">
					<h2 class="posts__related-title" id="related-posts-title"><?php esc_html_e( 'Keep learning', 'themidev' ); ?></h2>
					<a href="<?php echo esc_url( $themidev_blog_url ); ?>" class="posts__related-all"><?php esc_html_e( 'All tutorials', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></a>
				</div>
				<div class="posts__grid">
					<?php
					while ( $themidev_rq->have_posts() ) :
						$themidev_rq->the_post();
						get_template_part( 'template-parts/cards/card', 'tutorial' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;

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

endwhile;

get_footer();
