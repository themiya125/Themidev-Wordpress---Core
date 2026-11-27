<?php
/**
 * Code Library archive (CPT `snippet`) — also used for the
 * snippet_language and snippet_category term archives.
 *
 * Works without JavaScript (filters submit as a GET form and use normal
 * pagination); with JavaScript, search/filter/sort/load-more update live
 * over AJAX (see inc/code-library.php and assets/js/code-library.js).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;

$themidev_params  = themidev_clib_params( null, true );
$themidev_archive = get_post_type_archive_link( 'snippet' );
$themidev_term    = is_tax() ? get_queried_object() : null;
$themidev_levels  = themidev_clib_levels();
$themidev_sorts   = themidev_clib_sorts();

$themidev_languages = get_terms(
	array(
		'taxonomy'   => 'snippet_language',
		'hide_empty' => true,
	)
);
$themidev_languages = is_wp_error( $themidev_languages ) ? array() : $themidev_languages;

$themidev_categories = get_terms(
	array(
		'taxonomy'   => 'snippet_category',
		'hide_empty' => true,
	)
);
$themidev_categories = is_wp_error( $themidev_categories ) ? array() : $themidev_categories;

$themidev_total = (int) wp_count_posts( 'snippet' )->publish;
$themidev_found = (int) $wp_query->found_posts;
$themidev_shown = (int) $wp_query->post_count;
$themidev_paged = max( 1, (int) get_query_var( 'paged' ) );
$themidev_max   = (int) $wp_query->max_num_pages;

$themidev_cta_url = themidev_mod( 'themidev_cta_btn_url' );
$themidev_cta_url = $themidev_cta_url ? $themidev_cta_url : home_url( '/#contact' );

// Hero copy (term archives get their own heading).
if ( $themidev_term ) {
	$themidev_hero_title = sprintf(
		/* translators: %s: term name */
		esc_html__( '%s snippets', 'themidev' ),
		'<span>' . esc_html( $themidev_term->name ) . '</span>'
	);
	$themidev_hero_text = $themidev_term->description
		? $themidev_term->description
		/* translators: %s: term name */
		: sprintf( __( 'Tested, copy-paste ready %s snippets. Search, filter and copy in one click.', 'themidev' ), $themidev_term->name );
} else {
	$themidev_hero_title = esc_html__( 'Free code snippets for', 'themidev' ) . ' <span>' . esc_html__( 'modern web developers', 'themidev' ) . '</span>';
	$themidev_hero_text  = __( 'Tested, copy-paste ready HTML, CSS, JavaScript and WordPress snippets. Search, filter and copy in one click. No sign-up needed.', 'themidev' );
}

$themidev_icon_x = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
?>

<!-- ============================================
     CODE LIBRARY: HERO + SEARCH
     ============================================ -->
<section class="clib-hero" aria-labelledby="clib-hero-title">
	<div class="clib-hero__bg" aria-hidden="true"></div>

	<span class="clib-hero__token clib-hero__token--1" aria-hidden="true">&lt;/&gt;</span>
	<span class="clib-hero__token clib-hero__token--2" aria-hidden="true">{ }</span>
	<span class="clib-hero__token clib-hero__token--3" aria-hidden="true">( ) =&gt;</span>
	<span class="clib-hero__token clib-hero__token--4" aria-hidden="true">$</span>

	<div class="container">
		<div class="clib-hero__inner">
			<?php themidev_breadcrumbs(); ?>

			<h1 class="clib-hero__title" id="clib-hero-title"><?php echo wp_kses( $themidev_hero_title, array( 'span' => array() ) ); ?></h1>
			<p class="clib-hero__text"><?php echo esc_html( $themidev_hero_text ); ?></p>

			<div class="clib-hero__search" role="search">
				<label class="screen-reader-text" for="clib-search"><?php esc_html_e( 'Search snippets', 'themidev' ); ?></label>
				<span class="clib-hero__search-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></span>
				<input type="search" id="clib-search" name="q" form="clib-form" class="clib-hero__search-input" value="<?php echo esc_attr( $themidev_params['q'] ); ?>" placeholder="<?php esc_attr_e( 'Search snippets, e.g. grid, clipboard, custom post type...', 'themidev' ); ?>" autocomplete="off" spellcheck="false">
				<kbd class="clib-hero__kbd" aria-hidden="true">/</kbd>
				<button type="button" class="clib-hero__clear" aria-label="<?php esc_attr_e( 'Clear search', 'themidev' ); ?>" <?php echo '' === $themidev_params['q'] ? 'hidden' : ''; ?>><?php echo $themidev_icon_x; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				<button type="submit" form="clib-form" class="clib-hero__submit"><?php esc_html_e( 'Search', 'themidev' ); ?></button>
			</div>

			<?php $themidev_popular = themidev_clib_popular_terms(); ?>
			<?php if ( $themidev_popular ) : ?>
				<div class="clib-hero__popular">
					<span class="clib-hero__popular-label"><?php esc_html_e( 'Popular:', 'themidev' ); ?></span>
					<?php foreach ( $themidev_popular as $themidev_pop ) : ?>
						<a class="clib-hero__tag" href="<?php echo esc_url( add_query_arg( 'q', rawurlencode( $themidev_pop ), $themidev_archive ) ); ?>" data-search="<?php echo esc_attr( $themidev_pop ); ?>"><?php echo esc_html( $themidev_pop ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<ul class="clib-hero__stats">
				<li class="clib-hero__stat"><strong><?php echo esc_html( number_format_i18n( $themidev_total ) ); ?></strong> <?php echo esc_html( _n( 'Snippet', 'Snippets', $themidev_total, 'themidev' ) ); ?></li>
				<li class="clib-hero__stat"><strong><?php echo esc_html( number_format_i18n( count( $themidev_languages ) ) ); ?></strong> <?php echo esc_html( _n( 'Language', 'Languages', count( $themidev_languages ), 'themidev' ) ); ?></li>
				<li class="clib-hero__stat"><strong><?php echo esc_html( number_format_i18n( count( $themidev_categories ) ) ); ?></strong> <?php echo esc_html( _n( 'Category', 'Categories', count( $themidev_categories ), 'themidev' ) ); ?></li>
				<li class="clib-hero__stat"><strong>100%</strong> <?php esc_html_e( 'Free', 'themidev' ); ?></li>
			</ul>
		</div>
	</div>
</section>


<!-- ============================================
     CODE LIBRARY: BROWSER (sidebar + results)
     ============================================ -->
<section class="clib" id="snippets" aria-label="<?php esc_attr_e( 'Snippet library', 'themidev' ); ?>">
	<div class="container">
		<div class="clib__layout">

			<!-- Sidebar filters (drawer on tablets & phones) -->
			<aside class="clib__sidebar" id="clib-filters" aria-label="<?php esc_attr_e( 'Filter snippets', 'themidev' ); ?>">
				<form id="clib-form" class="clib__form" method="get" action="<?php echo esc_url( $themidev_archive ); ?>">
					<div class="clib__sidebar-head">
						<h2 class="clib__sidebar-title"><?php esc_html_e( 'Filters', 'themidev' ); ?></h2>
						<button type="button" class="clib__sidebar-close" aria-label="<?php esc_attr_e( 'Close filters', 'themidev' ); ?>"><?php echo $themidev_icon_x; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
					</div>

					<div class="clib__sidebar-body">
						<?php if ( $themidev_languages ) : ?>
							<fieldset class="clib__group">
								<legend class="clib__group-title"><?php esc_html_e( 'Language', 'themidev' ); ?></legend>
								<ul class="clib__opts">
									<li class="clib__opts-item">
										<label class="clib__opt">
											<input type="radio" name="language" value="all" <?php checked( '', $themidev_params['language'] ); ?>>
											<span class="clib__opt-box clib__opt-box--radio"></span>
											<span class="clib__opt-label"><?php esc_html_e( 'All languages', 'themidev' ); ?></span>
											<span class="clib__opt-count"><?php echo esc_html( number_format_i18n( $themidev_total ) ); ?></span>
										</label>
									</li>
									<?php foreach ( $themidev_languages as $themidev_lang ) : ?>
										<li class="clib__opts-item">
											<label class="clib__opt">
												<input type="radio" name="language" value="<?php echo esc_attr( $themidev_lang->slug ); ?>" data-label="<?php echo esc_attr( $themidev_lang->name ); ?>" <?php checked( $themidev_lang->slug, $themidev_params['language'] ); ?>>
												<span class="clib__opt-box clib__opt-box--radio"></span>
												<span class="clib__opt-dot" style="--c: <?php echo esc_attr( themidev_clib_lang_color( $themidev_lang->slug ) ); ?>"></span>
												<span class="clib__opt-label"><?php echo esc_html( $themidev_lang->name ); ?></span>
												<span class="clib__opt-count"><?php echo esc_html( number_format_i18n( $themidev_lang->count ) ); ?></span>
											</label>
										</li>
									<?php endforeach; ?>
								</ul>
							</fieldset>
						<?php endif; ?>

						<?php if ( $themidev_categories ) : ?>
							<fieldset class="clib__group">
								<legend class="clib__group-title"><?php esc_html_e( 'Category', 'themidev' ); ?></legend>
								<ul class="clib__opts">
									<?php foreach ( $themidev_categories as $themidev_cat ) : ?>
										<li class="clib__opts-item">
											<label class="clib__opt">
												<input type="checkbox" name="scat[]" value="<?php echo esc_attr( $themidev_cat->slug ); ?>" data-label="<?php echo esc_attr( $themidev_cat->name ); ?>" <?php checked( in_array( $themidev_cat->slug, $themidev_params['scat'], true ) ); ?>>
												<span class="clib__opt-box"></span>
												<span class="clib__opt-label"><?php echo esc_html( $themidev_cat->name ); ?></span>
												<span class="clib__opt-count"><?php echo esc_html( number_format_i18n( $themidev_cat->count ) ); ?></span>
											</label>
										</li>
									<?php endforeach; ?>
								</ul>
							</fieldset>
						<?php endif; ?>

						<fieldset class="clib__group">
							<legend class="clib__group-title"><?php esc_html_e( 'Difficulty', 'themidev' ); ?></legend>
							<div class="clib__chips">
								<?php foreach ( $themidev_levels as $themidev_level => $themidev_level_label ) : ?>
									<label class="clib__chip clib__chip--<?php echo esc_attr( $themidev_level ); ?>">
										<input type="checkbox" name="level[]" value="<?php echo esc_attr( $themidev_level ); ?>" data-label="<?php echo esc_attr( $themidev_level_label ); ?>" <?php checked( in_array( $themidev_level, $themidev_params['level'], true ) ); ?>>
										<span class="clib__chip-text"><?php echo esc_html( $themidev_level_label ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						</fieldset>

						<a class="clib__reset" href="<?php echo esc_url( $themidev_archive ); ?>"><?php esc_html_e( 'Reset all filters', 'themidev' ); ?></a>

						<div class="clib__request">
							<p class="clib__request-title"><?php esc_html_e( 'Can\'t find a snippet?', 'themidev' ); ?></p>
							<p class="clib__request-text"><?php esc_html_e( 'Tell me what you need and I may write it up as the next tutorial.', 'themidev' ); ?></p>
							<a href="<?php echo esc_url( $themidev_cta_url ); ?>" class="clib__request-btn"><?php esc_html_e( 'Request a snippet', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></a>
						</div>
					</div>

					<div class="clib__sidebar-foot">
						<button type="submit" class="clib__apply">
							<?php
							printf(
								/* translators: %s: number of snippets */
								esc_html__( 'Show %s snippets', 'themidev' ),
								'<span class="clib__apply-count">' . esc_html( number_format_i18n( $themidev_found ) ) . '</span>'
							);
							?>
						</button>
					</div>
				</form>
			</aside>
			<div class="clib__overlay" aria-hidden="true"></div>

			<!-- Results -->
			<div class="clib__main">
				<div class="clib__toolbar">
					<div class="clib__toolbar-left">
						<button type="button" class="clib__filter-btn" aria-controls="clib-filters" aria-expanded="false">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="6" x2="20" y2="6"></line><line x1="7" y1="12" x2="17" y2="12"></line><line x1="10" y1="18" x2="14" y2="18"></line></svg>
							<?php esc_html_e( 'Filters', 'themidev' ); ?>
							<span class="clib__filter-badge" hidden>0</span>
						</button>
						<p class="clib__results" aria-live="polite">
							<?php
							printf(
								/* translators: 1: shown count, 2: total count */
								esc_html__( 'Showing %1$s of %2$s snippets', 'themidev' ),
								'<strong class="clib__shown">' . esc_html( number_format_i18n( min( $themidev_found, ( $themidev_paged - 1 ) * (int) get_query_var( 'posts_per_page' ) + $themidev_shown ) ) ) . '</strong>',
								'<strong class="clib__total">' . esc_html( number_format_i18n( $themidev_found ) ) . '</strong>'
							);
							?>
						</p>
					</div>

					<div class="clib__toolbar-right">
						<label class="screen-reader-text" for="clib-sort"><?php esc_html_e( 'Sort snippets', 'themidev' ); ?></label>
						<div class="clib__sort">
							<select id="clib-sort" name="sort" form="clib-form" class="clib__sort-select">
								<?php foreach ( $themidev_sorts as $themidev_sort => $themidev_sort_label ) : ?>
									<option value="<?php echo esc_attr( $themidev_sort ); ?>" <?php selected( $themidev_params['sort'], $themidev_sort ); ?>><?php echo esc_html( $themidev_sort_label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="clib__view" role="group" aria-label="<?php esc_attr_e( 'Layout', 'themidev' ); ?>">
							<button type="button" class="clib__view-btn is-active" data-view="grid" aria-pressed="true" aria-label="<?php esc_attr_e( 'Grid view', 'themidev' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect></svg></button>
							<button type="button" class="clib__view-btn" data-view="list" aria-pressed="false" aria-label="<?php esc_attr_e( 'List view', 'themidev' ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="6" rx="1.5"></rect><rect x="3" y="14" width="18" height="6" rx="1.5"></rect></svg></button>
						</div>
					</div>
				</div>

				<ul class="clib__active" aria-label="<?php esc_attr_e( 'Active filters', 'themidev' ); ?>" hidden></ul>

				<div class="clib__grid" data-view="grid" aria-busy="false">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/cards/card', 'snippet-library' );
					endwhile;
					?>
				</div>

				<!-- Empty state -->
				<div class="clib__empty" <?php echo have_posts() ? 'hidden' : ''; ?>>
					<svg class="clib__empty-art" viewBox="0 0 200 140" aria-hidden="true">
						<rect x="20" y="18" width="160" height="104" rx="14" fill="#fff" stroke="#EFE7E1" stroke-width="2"/>
						<rect x="20" y="18" width="160" height="24" rx="14" fill="#FFF1E8"/>
						<rect x="20" y="30" width="160" height="12" fill="#FFF1E8"/>
						<circle cx="36" cy="30" r="4" fill="#FF5F57"/><circle cx="50" cy="30" r="4" fill="#FEBC2E"/><circle cx="64" cy="30" r="4" fill="#28C840"/>
						<rect x="38" y="58" width="70" height="8" rx="4" fill="#EFE7E1"/>
						<rect x="50" y="74" width="54" height="8" rx="4" fill="#EFE7E1"/>
						<rect x="38" y="90" width="40" height="8" rx="4" fill="#EFE7E1"/>
						<circle cx="140" cy="84" r="22" fill="none" stroke="#FF6A1A" stroke-width="6"/>
						<line x1="156" y1="100" x2="172" y2="116" stroke="#FF6A1A" stroke-width="7" stroke-linecap="round"/>
					</svg>
					<h3 class="clib__empty-title"><?php esc_html_e( 'No snippets found', 'themidev' ); ?></h3>
					<p class="clib__empty-text"><?php esc_html_e( 'Try a different keyword or remove some filters.', 'themidev' ); ?></p>
					<a class="clib__empty-reset" href="<?php echo esc_url( $themidev_archive ); ?>"><?php esc_html_e( 'Clear search & filters', 'themidev' ); ?></a>
				</div>

				<div class="clib__more" <?php echo $themidev_paged < $themidev_max ? '' : 'hidden'; ?>>
					<a class="clib__more-btn" href="<?php echo esc_url( $themidev_paged < $themidev_max ? get_pagenum_link( $themidev_paged + 1 ) : '#' ); ?>" data-page="<?php echo esc_attr( $themidev_paged ); ?>" data-max="<?php echo esc_attr( $themidev_max ); ?>">
						<?php esc_html_e( 'Load more snippets', 'themidev' ); ?>
						<span class="clib__more-count"></span>
					</a>
				</div>

				<p class="screen-reader-text" aria-live="polite" data-copy-status></p>
			</div>

		</div>
	</div>
</section>


<?php get_template_part( 'template-parts/sections/clib-cta' ); ?>

<?php
get_footer();
