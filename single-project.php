<?php
/**
 * Single portfolio project / case study.
 *
 * Meta (ThemiDev Core 1.3+): project_client, project_url, project_tech, project_year,
 * project_industry, project_services, project_timeline, project_launched,
 * project_results, project_info, project_gallery, project_tint,
 * project_quote, project_quote_author, project_quote_role.
 *
 * Story content: write sections with H2 headings. Put a paragraph with the
 * "Eyebrow" style right above an H2 to give it a short label (e.g. "Overview").
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$themidev_id      = get_the_ID();
	$themidev_types   = themidev_pf_types( $themidev_id );
	$themidev_year    = (string) get_post_meta( $themidev_id, 'project_year', true );
	$themidev_url     = (string) get_post_meta( $themidev_id, 'project_url', true );
	$themidev_tech    = themidev_pf_list( get_post_meta( $themidev_id, 'project_tech', true ) );
	$themidev_results = themidev_pf_results( $themidev_id, 4 );
	$themidev_info    = themidev_case_info( $themidev_id );
	$themidev_gallery = themidev_case_gallery( $themidev_id );
	$themidev_tint    = themidev_pf_tint( $themidev_id );
	$themidev_archive = get_post_type_archive_link( 'project' );
	$themidev_cta_url = themidev_mod( 'themidev_cta_btn_url' );
	$themidev_cta_url = $themidev_cta_url ? $themidev_cta_url : home_url( '/#contact' );

	$themidev_facts = array_filter(
		array(
			__( 'Client', 'themidev' )   => (string) get_post_meta( $themidev_id, 'project_client', true ),
			__( 'Industry', 'themidev' ) => (string) get_post_meta( $themidev_id, 'project_industry', true ),
			__( 'Services', 'themidev' ) => (string) get_post_meta( $themidev_id, 'project_services', true ),
			__( 'Timeline', 'themidev' ) => (string) get_post_meta( $themidev_id, 'project_timeline', true ),
			__( 'Launched', 'themidev' ) => (string) get_post_meta( $themidev_id, 'project_launched', true ),
		)
	);

	// Story first, so the TOC can be built from its sections.
	$themidev_content = apply_filters( 'the_content', get_the_content() );
	$themidev_content = str_replace( ']]>', ']]&gt;', $themidev_content );
	$themidev_toc     = themidev_case_sections( $themidev_content );

	$themidev_ext_icon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>';
	$themidev_arrow    = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
	?>

	<!-- ============================================
	     CASE STUDY: HERO
	     ============================================ -->
	<section class="case-hero" aria-labelledby="case-title">
		<div class="case-hero__bg" aria-hidden="true"></div>
		<div class="container">
			<?php themidev_breadcrumbs(); ?>

			<div class="case-hero__inner">
				<div class="case-hero__main">
					<div class="case-hero__badges">
						<?php foreach ( $themidev_types as $themidev_i => $themidev_t ) : ?>
							<a href="<?php echo esc_url( get_term_link( $themidev_t ) ); ?>" class="case-hero__badge<?php echo 0 === $themidev_i ? ' case-hero__badge--accent' : ''; ?>"><?php echo esc_html( $themidev_t->name ); ?></a>
						<?php endforeach; ?>
						<?php if ( $themidev_tech ) : ?>
							<span class="case-hero__badge"><?php echo esc_html( $themidev_tech[0] ); ?></span>
						<?php endif; ?>
						<?php if ( $themidev_year ) : ?>
							<span class="case-hero__badge"><?php echo esc_html( $themidev_year ); ?></span>
						<?php endif; ?>
					</div>
					<h1 class="case-hero__title" id="case-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="case-hero__lead"><?php echo themidev_case_lead( get_the_excerpt() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?></p>
					<?php endif; ?>
				</div>

				<div class="case-hero__actions">
					<?php if ( $themidev_url ) : ?>
						<a href="<?php echo esc_url( $themidev_url ); ?>" class="case-hero__btn" target="_blank" rel="noopener"><?php esc_html_e( 'Visit live site', 'themidev' ); ?> <?php echo $themidev_ext_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
					<?php endif; ?>
					<a href="<?php echo esc_url( $themidev_cta_url ); ?>" class="case-hero__link"><?php esc_html_e( 'Start a similar project', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></a>
				</div>
			</div>

			<?php if ( $themidev_facts ) : ?>
				<dl class="case-hero__facts">
					<?php foreach ( $themidev_facts as $themidev_label => $themidev_value ) : ?>
						<div class="case-hero__fact"><dt><?php echo esc_html( $themidev_label ); ?></dt><dd><?php echo esc_html( $themidev_value ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="case-hero__cover" style="--tint: <?php echo esc_attr( $themidev_tint ); ?>">
					<?php the_post_thumbnail( 'full', array( 'class' => 'case-hero__img', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1300px) 100vw, 1270px' ) ); ?>
				</figure>
			<?php endif; ?>
		</div>
	</section>


	<?php if ( $themidev_results ) : ?>
		<!-- ============================================
		     CASE STUDY: RESULTS BAND
		     ============================================ -->
		<section class="case-results" aria-label="<?php esc_attr_e( 'Key results', 'themidev' ); ?>">
			<div class="container">
				<ul class="case-results__list">
					<?php foreach ( $themidev_results as $themidev_r ) : ?>
						<?php list( $themidev_num, $themidev_pre, $themidev_suf ) = themidev_pf_split_stat( $themidev_r[0] ); ?>
						<li class="case-results__item">
							<strong class="case-results__value"><?php echo esc_html( $themidev_pre ); ?><?php if ( '' !== $themidev_num ) : ?><span data-count="<?php echo esc_attr( str_replace( ',', '', $themidev_num ) ); ?>"><?php echo esc_html( $themidev_num ); ?></span><?php endif; ?><?php echo esc_html( $themidev_suf ); ?></strong>
							<span class="case-results__label"><?php echo esc_html( $themidev_r[1] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>


	<!-- ============================================
	     CASE STUDY: STORY (sidebar + content)
	     ============================================ -->
	<section class="case" aria-label="<?php esc_attr_e( 'Case study', 'themidev' ); ?>">
		<div class="container">
			<div class="case__layout">

				<aside class="case__sidebar" aria-label="<?php esc_attr_e( 'Project details', 'themidev' ); ?>">
					<?php if ( $themidev_info || $themidev_tech || $themidev_url ) : ?>
						<div class="case__info">
							<?php if ( $themidev_info ) : ?>
								<p class="case__side-title"><?php esc_html_e( 'Project info', 'themidev' ); ?></p>
								<dl class="case__info-list">
									<?php foreach ( $themidev_info as $themidev_row ) : ?>
										<div class="case__info-row"><dt><?php echo esc_html( $themidev_row[0] ); ?></dt><dd><?php echo esc_html( $themidev_row[1] ); ?></dd></div>
									<?php endforeach; ?>
								</dl>
							<?php endif; ?>

							<?php if ( $themidev_tech ) : ?>
								<p class="case__side-title<?php echo $themidev_info ? ' case__side-title--sub' : ''; ?>"><?php esc_html_e( 'Tech stack', 'themidev' ); ?></p>
								<ul class="case__stack">
									<?php foreach ( $themidev_tech as $themidev_t ) : ?>
										<li class="case__stack-item"><?php echo esc_html( $themidev_t ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<?php if ( $themidev_url ) : ?>
								<a href="<?php echo esc_url( $themidev_url ); ?>" class="case__live" target="_blank" rel="noopener"><?php esc_html_e( 'Visit live site', 'themidev' ); ?> <?php echo $themidev_ext_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( count( $themidev_toc ) > 1 ) : ?>
						<nav class="case__toc" aria-label="<?php esc_attr_e( 'On this page', 'themidev' ); ?>">
							<p class="case__side-title"><?php esc_html_e( 'On this page', 'themidev' ); ?></p>
							<ul class="case__toc-list">
								<?php foreach ( $themidev_toc as $themidev_i => $themidev_item ) : ?>
									<li class="case__toc-item"><a href="#<?php echo esc_attr( $themidev_item[0] ); ?>" class="case__toc-link<?php echo 0 === $themidev_i ? ' is-active' : ''; ?>"><?php echo esc_html( $themidev_item[1] ); ?></a></li>
								<?php endforeach; ?>
								<?php if ( $themidev_gallery ) : ?>
									<li class="case__toc-item"><a href="#gallery" class="case__toc-link"><?php esc_html_e( 'Gallery', 'themidev' ); ?></a></li>
								<?php endif; ?>
							</ul>
						</nav>
					<?php endif; ?>
				</aside>

				<article id="post-<?php the_ID(); ?>" <?php post_class( 'case__content' ); ?>>
					<?php echo $themidev_content; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?>
				</article>

			</div>
		</div>
	</section>


	<?php if ( $themidev_gallery ) : ?>
		<!-- ============================================
		     CASE STUDY: GALLERY + LIGHTBOX
		     ============================================ -->
		<section class="case-gallery" id="gallery" aria-labelledby="gallery-title">
			<div class="container">
				<div class="case-gallery__head">
					<h2 class="case-gallery__title" id="gallery-title"><?php esc_html_e( 'Project gallery', 'themidev' ); ?></h2>
					<p class="case-gallery__hint"><?php esc_html_e( 'Click any image to view it larger', 'themidev' ); ?></p>
				</div>
				<div class="case-gallery__grid">
					<?php foreach ( $themidev_gallery as $themidev_i => $themidev_img ) : ?>
						<?php
						list( $themidev_img_id, $themidev_caption ) = $themidev_img;
						$themidev_full = wp_get_attachment_image_src( $themidev_img_id, 'full' );
						$themidev_wide = 0 === $themidev_i % 3; // 1st, 4th, 7th… span the full row.
						$themidev_alt  = (string) get_post_meta( $themidev_img_id, '_wp_attachment_image_alt', true );
						?>
						<figure class="case-gallery__item<?php echo $themidev_wide ? ' case-gallery__item--wide' : ''; ?>">
							<button type="button" class="case-gallery__open" data-index="<?php echo esc_attr( $themidev_i ); ?>" data-full="<?php echo esc_url( $themidev_full ? $themidev_full[0] : '' ); ?>" data-caption="<?php echo esc_attr( $themidev_caption ); ?>" aria-label="<?php /* translators: %s: caption */ echo esc_attr( sprintf( __( 'View larger: %s', 'themidev' ), $themidev_caption ? $themidev_caption : get_the_title() ) ); ?>">
								<?php
								echo wp_get_attachment_image(
									$themidev_img_id,
									'large',
									false,
									array(
										'class'   => 'case-gallery__img',
										'loading' => 'lazy',
										'alt'     => $themidev_alt ? $themidev_alt : $themidev_caption,
										'sizes'   => $themidev_wide ? '(max-width: 1300px) 100vw, 1270px' : '(max-width: 720px) 100vw, 620px',
									)
								);
								?>
								<span class="case-gallery__zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg></span>
							</button>
							<?php if ( $themidev_caption ) : ?>
								<figcaption class="case-gallery__caption"><?php echo esc_html( $themidev_caption ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="case-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image viewer', 'themidev' ); ?>" hidden>
				<div class="case-lightbox__backdrop"></div>
				<div class="case-lightbox__inner">
					<button type="button" class="case-lightbox__close" aria-label="<?php esc_attr_e( 'Close', 'themidev' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
					<button type="button" class="case-lightbox__nav case-lightbox__nav--prev" aria-label="<?php esc_attr_e( 'Previous image', 'themidev' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
					<figure class="case-lightbox__figure">
						<img class="case-lightbox__img" src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="">
						<figcaption class="case-lightbox__caption"></figcaption>
					</figure>
					<button type="button" class="case-lightbox__nav case-lightbox__nav--next" aria-label="<?php esc_attr_e( 'Next image', 'themidev' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
					<span class="case-lightbox__count" aria-live="polite"></span>
				</div>
			</div>
		</section>
	<?php endif; ?>


	<?php
	$themidev_quote = trim( (string) get_post_meta( $themidev_id, 'project_quote', true ) );
	if ( '' !== $themidev_quote ) :
		$themidev_q_author = (string) get_post_meta( $themidev_id, 'project_quote_author', true );
		$themidev_q_role   = (string) get_post_meta( $themidev_id, 'project_quote_role', true );
		$themidev_reviews  = themidev_mod( 'themidev_pf_reviews_url' );
		?>
		<!-- ============================================
		     CASE STUDY: CLIENT QUOTE
		     ============================================ -->
		<section class="pf-quote pf-quote--case" aria-label="<?php esc_attr_e( 'Client testimonial', 'themidev' ); ?>">
			<div class="container">
				<figure class="pf-quote__card">
					<span class="pf-quote__mark" aria-hidden="true">&ldquo;</span>
					<blockquote class="pf-quote__text"><p><?php echo esc_html( $themidev_quote ); ?></p></blockquote>
					<?php if ( $themidev_q_author ) : ?>
						<figcaption class="pf-quote__author">
							<span class="pf-quote__avatar" aria-hidden="true"><?php echo esc_html( themidev_initials( $themidev_q_author ) ); ?></span>
							<span class="pf-quote__who">
								<strong><?php echo esc_html( $themidev_q_author ); ?></strong>
								<?php if ( $themidev_q_role ) : ?>
									<small><?php echo esc_html( $themidev_q_role ); ?></small>
								<?php endif; ?>
							</span>
						</figcaption>
					<?php endif; ?>
					<?php if ( $themidev_reviews ) : ?>
						<a href="<?php echo esc_url( $themidev_reviews ); ?>" class="pf-quote__more"><?php esc_html_e( 'Read more reviews', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></a>
					<?php endif; ?>
				</figure>
			</div>
		</section>
	<?php endif; ?>


	<?php
	$themidev_next_id = themidev_case_next_id( $themidev_id );
	if ( $themidev_next_id ) :
		$themidev_n_types  = themidev_pf_types( $themidev_next_id );
		$themidev_n_result = (string) get_post_meta( $themidev_next_id, 'project_result', true );
		$themidev_n_meta   = array_filter( array( $themidev_n_types ? $themidev_n_types[0]->name : '', $themidev_n_result ) );
		?>
		<!-- ============================================
		     CASE STUDY: NEXT PROJECT
		     ============================================ -->
		<section class="case-next" aria-label="<?php esc_attr_e( 'Next project', 'themidev' ); ?>">
			<div class="container">
				<a href="<?php echo esc_url( get_permalink( $themidev_next_id ) ); ?>" class="case-next__card">
					<span class="case-next__text">
						<span class="case-next__label"><?php esc_html_e( 'Next project', 'themidev' ); ?></span>
						<span class="case-next__title"><?php echo esc_html( get_the_title( $themidev_next_id ) ); ?></span>
						<?php if ( $themidev_n_meta ) : ?>
							<span class="case-next__meta"><?php echo esc_html( implode( ' · ', $themidev_n_meta ) ); ?></span>
						<?php endif; ?>
					</span>
					<span class="case-next__media" style="--tint: <?php echo esc_attr( themidev_pf_tint( $themidev_next_id ) ); ?>">
						<?php if ( has_post_thumbnail( $themidev_next_id ) ) : ?>
							<?php echo get_the_post_thumbnail( $themidev_next_id, 'large', array( 'class' => 'case-next__img', 'loading' => 'lazy', 'alt' => '' ) ); ?>
						<?php endif; ?>
					</span>
					<span class="case-next__arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span>
				</a>
			</div>
		</section>
	<?php endif; ?>


	<?php
	$themidev_more = themidev_case_more_ids( $themidev_id, array( $themidev_next_id ), 2 );
	if ( $themidev_more ) :
		$themidev_more_q = new WP_Query(
			array(
				'post_type'      => 'project',
				'post__in'       => $themidev_more,
				'orderby'        => 'post__in',
				'posts_per_page' => 2,
				'no_found_rows'  => true,
			)
		);
		$themidev_type_name = $themidev_types ? $themidev_types[0]->name : '';
		?>
		<!-- ============================================
		     CASE STUDY: MORE PROJECTS
		     ============================================ -->
		<section class="work work--archive work--more" aria-labelledby="more-title">
			<div class="container">
				<div class="work__head">
					<div class="work__head-main">
						<span class="work__eyebrow"><?php esc_html_e( 'More work', 'themidev' ); ?></span>
						<h2 class="work__title-main" id="more-title">
							<?php if ( $themidev_type_name ) : ?>
								<?php esc_html_e( 'More', 'themidev' ); ?> <span><?php echo esc_html( strtolower( $themidev_type_name ) ); ?></span> <?php esc_html_e( 'projects', 'themidev' ); ?>
							<?php else : ?>
								<?php esc_html_e( 'More', 'themidev' ); ?> <span><?php esc_html_e( 'projects', 'themidev' ); ?></span>
							<?php endif; ?>
						</h2>
					</div>
					<a href="<?php echo esc_url( $themidev_archive ); ?>" class="work__all">
						<?php esc_html_e( 'All projects', 'themidev' ); ?>
						<span class="work__all-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span>
					</a>
				</div>
				<div class="work__grid">
					<?php
					while ( $themidev_more_q->have_posts() ) :
						$themidev_more_q->the_post();
						get_template_part( 'template-parts/cards/card', 'work' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$themidev_is_shop = false;
	foreach ( $themidev_types as $themidev_t ) {
		if ( false !== strpos( $themidev_t->slug, 'commerce' ) || false !== strpos( $themidev_t->slug, 'shop' ) || false !== strpos( $themidev_t->slug, 'store' ) ) {
			$themidev_is_shop = true;
		}
	}
	get_template_part(
		'template-parts/sections/clib-cta',
		null,
		array(
			'eyebrow'    => __( 'want results like these?', 'themidev' ),
			'title'      => __( 'Let\'s grow', 'themidev' ),
			'highlight'  => $themidev_is_shop ? __( 'your online store', 'themidev' ) : __( 'your business', 'themidev' ),
			'suffix'     => ' ' . __( 'next', 'themidev' ),
			'text'       => __( 'Tell me about your idea and get a clear plan, timeline and price within 24 hours.', 'themidev' ),
			'link_url'   => home_url( '/#services' ),
			'link_label' => __( 'See my services', 'themidev' ),
		)
	);

endwhile;

get_footer();
