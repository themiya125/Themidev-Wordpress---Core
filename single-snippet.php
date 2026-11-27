<?php
/**
 * Single code snippet.
 *
 * Meta (ThemiDev Core): snippet_code, snippet_difficulty, snippet_source_url,
 * snippet_featured, snippet_filename, snippet_demo_html, snippet_preview, snippet_license.
 * Meta (theme counters): snippet_copies, snippet_votes_yes, snippet_votes_no.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$themidev_id       = get_the_ID();
	$themidev_code     = rtrim( (string) themidev_meta( 'snippet_code' ) );
	$themidev_level    = (string) themidev_meta( 'snippet_difficulty' );
	$themidev_source   = (string) themidev_meta( 'snippet_source_url' );
	$themidev_featured = (bool) themidev_meta( 'snippet_featured' );
	$themidev_demo     = rtrim( (string) themidev_meta( 'snippet_demo_html' ) );
	$themidev_license  = (string) themidev_meta( 'snippet_license' );
	$themidev_license  = '' !== $themidev_license ? $themidev_license : 'MIT';
	$themidev_copies   = (int) get_post_meta( $themidev_id, THEMIDEV_COPIES_KEY, true );
	$themidev_levels   = themidev_clib_levels();
	$themidev_archive  = get_post_type_archive_link( 'snippet' );

	$themidev_langs = get_the_terms( $themidev_id, 'snippet_language' );
	$themidev_langs = ( $themidev_langs && ! is_wp_error( $themidev_langs ) ) ? $themidev_langs : array();
	$themidev_lang  = $themidev_langs ? $themidev_langs[0] : null;
	$themidev_slug  = $themidev_lang ? $themidev_lang->slug : 'code';
	$themidev_cats  = get_the_terms( $themidev_id, 'snippet_category' );
	$themidev_cats  = ( $themidev_cats && ! is_wp_error( $themidev_cats ) ) ? $themidev_cats : array();

	$themidev_file    = (string) themidev_meta( 'snippet_filename' );
	$themidev_file    = '' !== $themidev_file ? $themidev_file : themidev_snip_default_filename( $themidev_slug );
	$themidev_preview = (bool) themidev_meta( 'snippet_preview' ) && themidev_snip_is_previewable( $themidev_slug ) && '' !== $themidev_code;
	$themidev_lines   = '' === $themidev_code ? 0 : substr_count( $themidev_code, "\n" ) + 1;
	$themidev_lang_lb = $themidev_lang ? $themidev_lang->name : __( 'code', 'themidev' );

	// Render content first so the TOC can be built from its H2 headings.
	$themidev_content = apply_filters( 'the_content', get_the_content() );
	$themidev_content = str_replace( ']]>', ']]&gt;', $themidev_content );
	$themidev_toc     = themidev_snip_toc( $themidev_content );
	$themidev_has_cmt = comments_open() || get_comments_number();

	// Code tabs: [ id, label, lang, code ].
	$themidev_tabs = array();
	if ( '' !== $themidev_demo && 'html' !== $themidev_slug ) {
		$themidev_tabs[] = array( 'html', 'index.html', 'html', $themidev_demo );
	}
	if ( '' !== $themidev_code ) {
		$themidev_tabs[] = array( 'main', $themidev_file, $themidev_slug, $themidev_code );
	}

	$themidev_active = $themidev_tabs ? ( '' !== $themidev_code ? 'main' : $themidev_tabs[0][0] ) : '';

	$themidev_share_url   = rawurlencode( get_permalink() );
	$themidev_share_title = rawurlencode( get_the_title() );

	$themidev_copy_icon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>';
	?>

	<div class="snip-progress" aria-hidden="true"><span class="snip-progress__bar"></span></div>

	<!-- ============================================
	     SNIPPET: HERO
	     ============================================ -->
	<section class="snip-hero" aria-labelledby="snip-title">
		<div class="snip-hero__bg" aria-hidden="true"></div>
		<div class="container">
			<?php themidev_breadcrumbs(); ?>

			<div class="snip-hero__inner">
				<div class="snip-hero__main">
					<div class="snip-hero__badges">
						<?php if ( $themidev_lang ) : ?>
							<a class="snip-hero__lang" href="<?php echo esc_url( get_term_link( $themidev_lang ) ); ?>" style="--lang: <?php echo esc_attr( themidev_clib_lang_color( $themidev_slug ) ); ?>"><?php echo esc_html( $themidev_lang->name ); ?></a>
						<?php endif; ?>
						<?php if ( isset( $themidev_levels[ $themidev_level ] ) ) : ?>
							<span class="snip-hero__level snip-hero__level--<?php echo esc_attr( $themidev_level ); ?>"><?php echo esc_html( $themidev_levels[ $themidev_level ] ); ?></span>
						<?php endif; ?>
						<?php foreach ( array_slice( $themidev_cats, 0, 2 ) as $themidev_cat ) : ?>
							<a href="<?php echo esc_url( get_term_link( $themidev_cat ) ); ?>" class="snip-hero__cat"><?php echo esc_html( $themidev_cat->name ); ?></a>
						<?php endforeach; ?>
						<?php if ( $themidev_featured ) : ?>
							<span class="snip-hero__featured"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><?php esc_html_e( 'Featured', 'themidev' ); ?></span>
						<?php endif; ?>
					</div>

					<h1 class="snip-hero__title" id="snip-title"><?php the_title(); ?></h1>

					<?php if ( has_excerpt() ) : ?>
						<p class="snip-hero__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>

					<div class="snip-hero__meta">
						<span class="snip-hero__author">
							<span class="snip-hero__avatar" aria-hidden="true"><?php echo esc_html( themidev_initials( get_the_author() ) ); ?></span>
							<span><?php esc_html_e( 'By', 'themidev' ); ?> <strong><?php the_author(); ?></strong></span>
						</span>
						<span class="snip-hero__meta-item">
							<?php esc_html_e( 'Updated', 'themidev' ); ?>&nbsp;<time datetime="<?php echo esc_attr( get_the_modified_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'M j, Y' ) ); ?></time>
						</span>
						<span class="snip-hero__meta-item">
							<?php
							/* translators: %d: minutes */
							printf( esc_html__( '%d min read', 'themidev' ), (int) themidev_reading_time() );
							?>
						</span>
						<span class="snip-hero__meta-item">
							<?php
							printf(
								/* translators: %s: copy count */
								esc_html( _n( '%s copy', '%s copies', $themidev_copies, 'themidev' ) ),
								'<strong class="snip-copies">' . esc_html( number_format_i18n( $themidev_copies ) ) . '</strong>'
							);
							?>
						</span>
						<?php if ( $themidev_has_cmt ) : ?>
							<a href="#comments" class="snip-hero__meta-item snip-hero__meta-link">
								<?php
								printf(
									/* translators: %s: comment count */
									esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'themidev' ) ),
									'<strong>' . esc_html( number_format_i18n( get_comments_number() ) ) . '</strong>'
								);
								?>
							</a>
						<?php endif; ?>
					</div>
				</div>

				<div class="snip-hero__actions">
					<?php if ( '' !== $themidev_code ) : ?>
						<button type="button" class="snip-hero__copy" data-copy-target="#code-main">
							<?php echo $themidev_copy_icon; // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<span class="snip-hero__copy-text">
								<?php
								/* translators: %s: language name */
								echo esc_html( sprintf( __( 'Copy %s', 'themidev' ), $themidev_lang ? $themidev_lang->name : __( 'code', 'themidev' ) ) );
								?>
							</span>
						</button>
					<?php endif; ?>
					<button type="button" class="snip-hero__share" data-share>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
						<span class="snip-hero__share-text"><?php esc_html_e( 'Share', 'themidev' ); ?></span>
					</button>
				</div>
			</div>
		</div>
	</section>


	<!-- ============================================
	     SNIPPET: BODY (content + sidebar)
	     ============================================ -->
	<section class="snip">
		<div class="container">
			<div class="snip__layout">

				<article id="post-<?php the_ID(); ?>" <?php post_class( 'snip__main' ); ?>>

					<?php if ( $themidev_tabs ) : ?>
						<!-- Code panel -->
						<div class="snip-code" id="code">
							<div class="snip-code__bar">
								<span class="snip-code__dots" aria-hidden="true"><i></i><i></i><i></i></span>
								<div class="snip-code__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Snippet files', 'themidev' ); ?>">
									<?php foreach ( $themidev_tabs as $themidev_tab ) : ?>
										<?php $themidev_on = $themidev_active === $themidev_tab[0]; ?>
										<button type="button" class="snip-code__tab<?php echo $themidev_on ? ' is-active' : ''; ?>" role="tab" id="tab-<?php echo esc_attr( $themidev_tab[0] ); ?>" aria-controls="panel-<?php echo esc_attr( $themidev_tab[0] ); ?>" aria-selected="<?php echo $themidev_on ? 'true' : 'false'; ?>" <?php echo $themidev_on ? '' : 'tabindex="-1"'; ?>><?php echo esc_html( $themidev_tab[1] ); ?></button>
									<?php endforeach; ?>
									<?php if ( $themidev_preview ) : ?>
										<button type="button" class="snip-code__tab snip-code__tab--result" role="tab" id="tab-result" aria-controls="panel-result" aria-selected="false" tabindex="-1"><?php esc_html_e( 'Result', 'themidev' ); ?></button>
									<?php endif; ?>
								</div>
								<div class="snip-code__tools">
									<button type="button" class="snip-code__tool snip-code__wrap" aria-pressed="false" title="<?php esc_attr_e( 'Toggle line wrap', 'themidev' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"></line><path d="M3 12h15a3 3 0 0 1 0 6h-4"></path><polyline points="16 16 14 18 16 20"></polyline><line x1="3" y1="18" x2="10" y2="18"></line></svg><span class="screen-reader-text"><?php esc_html_e( 'Toggle line wrap', 'themidev' ); ?></span></button>
									<button type="button" class="snip-code__tool snip-code__download" title="<?php esc_attr_e( 'Download file', 'themidev' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg><span class="screen-reader-text"><?php esc_html_e( 'Download file', 'themidev' ); ?></span></button>
									<button type="button" class="snip-code__copy"><?php echo $themidev_copy_icon; // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="snip-code__copy-text"><?php esc_html_e( 'Copy', 'themidev' ); ?></span></button>
								</div>
							</div>

							<?php foreach ( $themidev_tabs as $themidev_tab ) : ?>
								<div class="snip-code__panel" role="tabpanel" id="panel-<?php echo esc_attr( $themidev_tab[0] ); ?>" aria-labelledby="tab-<?php echo esc_attr( $themidev_tab[0] ); ?>" <?php echo $themidev_active === $themidev_tab[0] ? '' : 'hidden'; ?>>
									<pre class="snip-code__pre"><code class="snip-code__src" id="code-<?php echo esc_attr( $themidev_tab[0] ); ?>" data-lang="<?php echo esc_attr( $themidev_tab[2] ); ?>" data-file="<?php echo esc_attr( $themidev_tab[1] ); ?>"><?php echo esc_html( $themidev_tab[3] ); ?></code></pre>
								</div>
							<?php endforeach; ?>

							<?php if ( $themidev_preview ) : ?>
								<div class="snip-code__panel snip-code__panel--result" role="tabpanel" id="panel-result" aria-labelledby="tab-result" hidden>
									<div class="snip-code__preview-bar">
										<label class="snip-code__range-label" for="preview-width"><?php esc_html_e( 'Preview width', 'themidev' ); ?></label>
										<input type="range" id="preview-width" class="snip-code__range" min="320" max="1000" step="10" value="1000">
										<output class="snip-code__range-value" for="preview-width">100%</output>
									</div>
									<div class="snip-code__stage">
										<div class="snip-code__frame-wrap">
											<iframe class="snip-code__frame" title="<?php /* translators: %s: snippet title */ echo esc_attr( sprintf( __( 'Live preview: %s', 'themidev' ), get_the_title() ) ); ?>" loading="lazy" sandbox="allow-scripts" referrerpolicy="no-referrer" srcdoc="<?php echo esc_attr( themidev_snip_preview_doc( $themidev_code, $themidev_slug, $themidev_demo ) ); ?>"></iframe>
										</div>
									</div>
								</div>
							<?php endif; ?>

							<div class="snip-code__foot">
								<span class="snip-code__info">
									<?php if ( $themidev_preview ) : ?>
										<?php
										/* translators: %s: "Result" tab name */
										printf( esc_html__( 'Drag the slider in %s to see it adapt.', 'themidev' ), '<strong>' . esc_html__( 'Result', 'themidev' ) . '</strong>' );
										?>
									<?php else : ?>
										<?php
										/* translators: 1: line count, 2: language */
										echo esc_html( sprintf( _n( '%1$d line of %2$s', '%1$d lines of %2$s', $themidev_lines, 'themidev' ), $themidev_lines, $themidev_lang_lb ) );
										?>
									<?php endif; ?>
								</span>
								<span class="snip-code__license">
									<?php
									/* translators: %s: license name */
									echo esc_html( sprintf( __( '%s License · free to use', 'themidev' ), $themidev_license ) );
									?>
								</span>
							</div>
						</div>
					<?php endif; ?>

					<?php themidev_snip_ad( 'ad-snippet-code', 'wide', '728 × 90' ); ?>

					<?php if ( trim( wp_strip_all_tags( $themidev_content ) ) ) : ?>
						<div class="snip__content entry-content">
							<?php echo $themidev_content; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content. ?>
						</div>
					<?php endif; ?>

					<?php if ( $themidev_langs || $themidev_cats ) : ?>
						<div class="snip__tags">
							<span class="snip__tags-label"><?php esc_html_e( 'Tags:', 'themidev' ); ?></span>
							<?php foreach ( array_merge( $themidev_cats, $themidev_langs ) as $themidev_t ) : ?>
								<a class="snip__tag" href="<?php echo esc_url( get_term_link( $themidev_t ) ); ?>">#<?php echo esc_html( strtolower( $themidev_t->name ) ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<!-- Feedback + share -->
					<div class="snip__feedback">
						<div class="snip__vote">
							<p class="snip__vote-q"><?php esc_html_e( 'Was this snippet helpful?', 'themidev' ); ?></p>
							<div class="snip__vote-btns">
								<button type="button" class="snip__vote-btn" data-vote="yes"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path></svg><span><?php esc_html_e( 'Yes', 'themidev' ); ?></span></button>
								<button type="button" class="snip__vote-btn" data-vote="no"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"></path></svg><span><?php esc_html_e( 'No', 'themidev' ); ?></span></button>
							</div>
							<p class="snip__vote-thanks" aria-live="polite"></p>
						</div>
						<div class="snip__share">
							<p class="snip__share-label"><?php esc_html_e( 'Share this snippet', 'themidev' ); ?></p>
							<div class="snip__share-links">
								<button type="button" class="snip__share-btn" data-copy-link><?php esc_html_e( 'Copy link', 'themidev' ); ?></button>
								<a class="snip__share-btn" href="<?php echo esc_url( "https://twitter.com/intent/tweet?url={$themidev_share_url}&text={$themidev_share_title}" ); ?>" target="_blank" rel="noopener">X</a>
								<a class="snip__share-btn" href="<?php echo esc_url( "https://www.linkedin.com/sharing/share-offsite/?url={$themidev_share_url}" ); ?>" target="_blank" rel="noopener">LinkedIn</a>
								<a class="snip__share-btn" href="<?php echo esc_url( "https://wa.me/?text={$themidev_share_title}%20{$themidev_share_url}" ); ?>" target="_blank" rel="noopener">WhatsApp</a>
							</div>
						</div>
					</div>

					<?php
					$themidev_prev = get_previous_post();
					$themidev_next = get_next_post();
					if ( $themidev_prev || $themidev_next ) :
						?>
						<nav class="snip__pager" aria-label="<?php esc_attr_e( 'More snippets', 'themidev' ); ?>">
							<?php if ( $themidev_prev ) : ?>
								<a href="<?php echo esc_url( get_permalink( $themidev_prev ) ); ?>" class="snip__pager-link snip__pager-link--prev">
									<span class="snip__pager-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg></span>
									<span class="snip__pager-text">
										<span class="snip__pager-label"><?php esc_html_e( 'Previous snippet', 'themidev' ); ?></span>
										<span class="snip__pager-title"><?php echo esc_html( get_the_title( $themidev_prev ) ); ?></span>
									</span>
								</a>
							<?php endif; ?>
							<?php if ( $themidev_next ) : ?>
								<a href="<?php echo esc_url( get_permalink( $themidev_next ) ); ?>" class="snip__pager-link snip__pager-link--next">
									<span class="snip__pager-text">
										<span class="snip__pager-label"><?php esc_html_e( 'Next snippet', 'themidev' ); ?></span>
										<span class="snip__pager-title"><?php echo esc_html( get_the_title( $themidev_next ) ); ?></span>
									</span>
									<span class="snip__pager-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>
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
				<aside class="snip__sidebar" aria-label="<?php esc_attr_e( 'Snippet details', 'themidev' ); ?>">
					<nav class="snip__toc" aria-label="<?php esc_attr_e( 'On this page', 'themidev' ); ?>">
						<p class="snip__side-title"><?php esc_html_e( 'On this page', 'themidev' ); ?></p>
						<ul class="snip__toc-list">
							<?php if ( $themidev_tabs ) : ?>
								<li class="snip__toc-item"><a href="#code" class="snip__toc-link is-active"><?php echo $themidev_preview ? esc_html__( 'Code & preview', 'themidev' ) : esc_html__( 'Code', 'themidev' ); ?></a></li>
							<?php endif; ?>
							<?php foreach ( $themidev_toc as $themidev_item ) : ?>
								<li class="snip__toc-item"><a href="#<?php echo esc_attr( $themidev_item[0] ); ?>" class="snip__toc-link"><?php echo esc_html( $themidev_item[1] ); ?></a></li>
							<?php endforeach; ?>
							<?php if ( $themidev_has_cmt ) : ?>
								<li class="snip__toc-item"><a href="#comments" class="snip__toc-link"><?php esc_html_e( 'Comments', 'themidev' ); ?></a></li>
							<?php endif; ?>
						</ul>
					</nav>

					<div class="snip__info">
						<p class="snip__side-title"><?php esc_html_e( 'Snippet details', 'themidev' ); ?></p>
						<dl class="snip__info-list">
							<?php if ( $themidev_langs ) : ?>
								<div class="snip__info-row">
									<dt><?php echo esc_html( _n( 'Language', 'Languages', count( $themidev_langs ), 'themidev' ) ); ?></dt>
									<dd>
										<?php
										$themidev_lang_links = array();
										foreach ( $themidev_langs as $themidev_i => $themidev_l ) {
											$themidev_lang_links[] = '<a class="' . ( 0 === $themidev_i ? 'snip__info-lang' : '' ) . '" href="' . esc_url( get_term_link( $themidev_l ) ) . '">' . esc_html( $themidev_l->name ) . '</a>';
										}
										if ( '' !== $themidev_demo && 'html' !== $themidev_slug ) {
											$themidev_lang_links[] = 'HTML';
										}
										echo implode( ' + ', $themidev_lang_links ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
										?>
									</dd>
								</div>
							<?php endif; ?>
							<?php if ( $themidev_cats ) : ?>
								<div class="snip__info-row">
									<dt><?php esc_html_e( 'Category', 'themidev' ); ?></dt>
									<dd>
										<?php
										echo implode( // phpcs:ignore WordPress.Security.EscapeOutput
											', ',
											array_map(
												function ( $t ) {
													return '<a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
												},
												$themidev_cats
											)
										);
										?>
									</dd>
								</div>
							<?php endif; ?>
							<?php if ( isset( $themidev_levels[ $themidev_level ] ) ) : ?>
								<div class="snip__info-row">
									<dt><?php esc_html_e( 'Difficulty', 'themidev' ); ?></dt>
									<dd><span class="snip__info-level snip__info-level--<?php echo esc_attr( $themidev_level ); ?>"><?php echo esc_html( $themidev_levels[ $themidev_level ] ); ?></span></dd>
								</div>
							<?php endif; ?>
							<?php if ( $themidev_lines ) : ?>
								<div class="snip__info-row">
									<dt><?php esc_html_e( 'Lines', 'themidev' ); ?></dt>
									<dd><?php echo esc_html( number_format_i18n( $themidev_lines + ( $themidev_demo ? substr_count( $themidev_demo, "\n" ) + 1 : 0 ) ) ); ?></dd>
								</div>
							<?php endif; ?>
							<div class="snip__info-row">
								<dt><?php esc_html_e( 'Updated', 'themidev' ); ?></dt>
								<dd><?php echo esc_html( get_the_modified_date( 'M j, Y' ) ); ?></dd>
							</div>
							<div class="snip__info-row">
								<dt><?php esc_html_e( 'License', 'themidev' ); ?></dt>
								<dd><?php echo esc_html( $themidev_license ); ?></dd>
							</div>
							<?php if ( $themidev_source ) : ?>
								<div class="snip__info-row">
									<dt><?php esc_html_e( 'Source', 'themidev' ); ?></dt>
									<dd><a href="<?php echo esc_url( $themidev_source ); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html( wp_parse_url( $themidev_source, PHP_URL_HOST ) ); ?> &#8599;</a></dd>
								</div>
							<?php endif; ?>
						</dl>
					</div>

					<?php themidev_snip_ad( 'ad-snippet-sidebar', 'box', '300 × 250' ); ?>

					<?php
					$themidev_cta_url = themidev_mod( 'themidev_cta_btn_url' );
					$themidev_cta_url = $themidev_cta_url ? $themidev_cta_url : home_url( '/#contact' );
					?>
					<div class="snip__request">
						<p class="snip__request-title"><?php esc_html_e( 'Need a custom solution?', 'themidev' ); ?></p>
						<p class="snip__request-text"><?php esc_html_e( 'I can build this, or anything else, into your website.', 'themidev' ); ?></p>
						<a href="<?php echo esc_url( $themidev_cta_url ); ?>" class="snip__request-btn">
							<?php
							/* translators: %s: site name */
							echo esc_html( sprintf( __( 'Hire %s', 'themidev' ), get_bloginfo( 'name' ) ) );
							?>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</div>
				</aside>

			</div>
		</div>
	</section>

	<?php
	// Related: same language, then same category, then latest.
	$themidev_related_args = array(
		'post_type'           => 'snippet',
		'posts_per_page'      => 3,
		'post__not_in'        => array( $themidev_id ),
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	);
	$themidev_related_ids  = array();
	$themidev_try          = array();
	if ( $themidev_lang ) {
		$themidev_try[] = array( 'snippet_language', array( $themidev_lang->term_id ) );
	}
	if ( $themidev_cats ) {
		$themidev_try[] = array( 'snippet_category', wp_list_pluck( $themidev_cats, 'term_id' ) );
	}
	$themidev_try[] = null;

	foreach ( $themidev_try as $themidev_rule ) {
		if ( count( $themidev_related_ids ) >= 3 ) {
			break;
		}
		$themidev_q_args                   = $themidev_related_args;
		$themidev_q_args['fields']         = 'ids';
		$themidev_q_args['post__not_in']   = array_merge( array( $themidev_id ), $themidev_related_ids );
		$themidev_q_args['posts_per_page'] = 3 - count( $themidev_related_ids );
		if ( $themidev_rule ) {
			$themidev_q_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => $themidev_rule[0],
					'terms'    => $themidev_rule[1],
				),
			);
		}
		$themidev_related_ids = array_merge( $themidev_related_ids, get_posts( $themidev_q_args ) );
	}

	if ( $themidev_related_ids ) :
		$themidev_related = new WP_Query(
			array(
				'post_type'      => 'snippet',
				'post__in'       => $themidev_related_ids,
				'orderby'        => 'post__in',
				'posts_per_page' => 3,
				'no_found_rows'  => true,
			)
		);
		?>
		<!-- ============================================
		     SNIPPET: RELATED
		     ============================================ -->
		<section class="snip-related" aria-labelledby="related-title">
			<div class="container">
				<div class="snip-related__head">
					<h2 class="snip-related__heading" id="related-title"><?php esc_html_e( 'Related snippets', 'themidev' ); ?></h2>
					<a href="<?php echo esc_url( $themidev_archive ); ?>" class="snip-related__all"><?php esc_html_e( 'Browse the library', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></a>
				</div>
				<div class="snip-related__grid">
					<?php
					while ( $themidev_related->have_posts() ) :
						$themidev_related->the_post();
						$themidev_r_langs = get_the_terms( get_the_ID(), 'snippet_language' );
						$themidev_r_lang  = ( $themidev_r_langs && ! is_wp_error( $themidev_r_langs ) ) ? $themidev_r_langs[0] : null;
						$themidev_r_level = (string) get_post_meta( get_the_ID(), 'snippet_difficulty', true );
						?>
						<a href="<?php the_permalink(); ?>" class="snip-related__card" style="--lang: <?php echo esc_attr( themidev_clib_lang_color( $themidev_r_lang ? $themidev_r_lang->slug : '' ) ); ?>">
							<span class="snip-related__top">
								<?php if ( $themidev_r_lang ) : ?>
									<span class="snip-related__lang"><?php echo esc_html( $themidev_r_lang->name ); ?></span>
								<?php endif; ?>
								<?php if ( isset( $themidev_levels[ $themidev_r_level ] ) ) : ?>
									<span class="snip-related__level snip-related__level--<?php echo esc_attr( $themidev_r_level ); ?>"><?php echo esc_html( $themidev_levels[ $themidev_r_level ] ); ?></span>
								<?php endif; ?>
							</span>
							<span class="snip-related__title"><?php the_title(); ?></span>
							<span class="snip-related__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '…' ) ); ?></span>
							<span class="snip-related__more"><?php esc_html_e( 'View snippet', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></span>
						</a>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;

	get_template_part( 'template-parts/sections/clib-cta' );

endwhile;

get_footer();
