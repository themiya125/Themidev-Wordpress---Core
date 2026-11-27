<?php
/**
 * Portfolio archive (CPT `project`) — also used for project_type term archives.
 *
 * Without JavaScript the type tabs are normal links to the project type pages.
 * With JavaScript (assets/js/portfolio.js) they filter instantly when every
 * project is already on the page.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;

$themidev_term     = is_tax( 'project_type' ) ? get_queried_object() : null;
$themidev_archive  = get_post_type_archive_link( 'project' );
$themidev_cta_url  = themidev_mod( 'themidev_cta_btn_url' );
$themidev_cta_url  = $themidev_cta_url ? $themidev_cta_url : home_url( '/#contact' );
$themidev_featured = themidev_pf_show_featured() ? get_post( themidev_pf_featured_id() ) : null;
$themidev_instant  = ! $themidev_term && (int) $wp_query->max_num_pages <= 1;

$themidev_types = taxonomy_exists( 'project_type' ) ? get_terms(
	array(
		'taxonomy'   => 'project_type',
		'hide_empty' => true,
	)
) : array();
$themidev_types = is_wp_error( $themidev_types ) ? array() : $themidev_types;

// Tab counts: from the projects on this page when they are all here, otherwise term totals.
$themidev_counts = array();
$themidev_all    = (int) $wp_query->found_posts;
if ( $themidev_instant ) {
	foreach ( $wp_query->posts as $themidev_p ) {
		foreach ( themidev_pf_types( $themidev_p->ID ) as $themidev_t ) {
			$themidev_counts[ $themidev_t->slug ] = ( $themidev_counts[ $themidev_t->slug ] ?? 0 ) + 1;
		}
	}
} else {
	foreach ( $themidev_types as $themidev_t ) {
		$themidev_counts[ $themidev_t->slug ] = (int) $themidev_t->count;
	}
	$themidev_all = (int) wp_count_posts( 'project' )->publish;
}

if ( $themidev_term ) {
	$themidev_hero_title = esc_html( $themidev_term->name ) . ' <span>' . esc_html__( 'projects', 'themidev' ) . '</span>';
	$themidev_hero_text  = $themidev_term->description ? wp_strip_all_tags( $themidev_term->description ) : themidev_mod( 'themidev_pf_text' );
} else {
	$themidev_hero_title = esc_html( themidev_mod( 'themidev_pf_title' ) ) . ' <span>' . esc_html( themidev_mod( 'themidev_pf_highlight' ) ) . '</span>';
	$themidev_hero_text  = themidev_mod( 'themidev_pf_text' );
}

$themidev_arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
?>

<!-- ============================================
     PORTFOLIO: HERO
     ============================================ -->
<section class="pf-hero" aria-labelledby="pf-hero-title">
	<div class="pf-hero__bg" aria-hidden="true"></div>
	<div class="container">
		<div class="pf-hero__inner">

			<div class="pf-hero__content">
				<?php themidev_breadcrumbs(); ?>
				<h1 class="pf-hero__title" id="pf-hero-title"><?php echo wp_kses( $themidev_hero_title, array( 'span' => array() ) ); ?></h1>
				<p class="pf-hero__text"><?php echo esc_html( $themidev_hero_text ); ?></p>
				<div class="pf-hero__actions">
					<a href="<?php echo esc_url( $themidev_cta_url ); ?>" class="pf-hero__btn">
						<?php esc_html_e( 'Start your project', 'themidev' ); ?>
						<span class="pf-hero__btn-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span>
					</a>
					<a href="#projects" class="pf-hero__link"><?php esc_html_e( 'Browse projects', 'themidev' ); ?> <span aria-hidden="true">&darr;</span></a>
				</div>
			</div>

			<ul class="pf-hero__stats">
				<?php for ( $themidev_i = 1; $themidev_i <= 4; $themidev_i++ ) : ?>
					<?php
					$themidev_val = themidev_mod( "themidev_pf_stat{$themidev_i}_number" );
					if ( '' === trim( (string) $themidev_val ) ) {
						continue;
					}
					list( $themidev_num, $themidev_pre, $themidev_suf ) = themidev_pf_split_stat( $themidev_val );
					?>
					<li class="pf-hero__stat<?php echo 2 === $themidev_i ? ' pf-hero__stat--accent' : ''; ?>">
						<strong class="pf-hero__stat-value"><?php echo esc_html( $themidev_pre ); ?><?php if ( '' !== $themidev_num ) : ?><span data-count="<?php echo esc_attr( str_replace( ',', '', $themidev_num ) ); ?>"><?php echo esc_html( $themidev_num ); ?></span><?php endif; ?><?php echo esc_html( $themidev_suf ); ?></strong>
						<span class="pf-hero__stat-label"><?php echo esc_html( themidev_mod( "themidev_pf_stat{$themidev_i}_label" ) ); ?></span>
					</li>
				<?php endfor; ?>
			</ul>

		</div>
	</div>
</section>


<?php
if ( $themidev_featured ) :
	$GLOBALS['post'] = $themidev_featured; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	setup_postdata( $themidev_featured );
	$themidev_f_id      = $themidev_featured->ID;
	$themidev_f_types   = themidev_pf_types( $themidev_f_id );
	$themidev_f_year    = (string) get_post_meta( $themidev_f_id, 'project_year', true );
	$themidev_f_results = themidev_pf_results( $themidev_f_id, 3 );
	$themidev_f_meta    = array();
	if ( $themidev_f_types ) {
		$themidev_f_meta[] = $themidev_f_types[0]->name;
	}
	if ( $themidev_f_year ) {
		$themidev_f_meta[] = $themidev_f_year;
	}
	$themidev_f_facts = array_filter(
		array(
			__( 'Client', 'themidev' )   => (string) get_post_meta( $themidev_f_id, 'project_client', true ),
			__( 'Services', 'themidev' ) => (string) get_post_meta( $themidev_f_id, 'project_services', true ),
			__( 'Timeline', 'themidev' ) => (string) get_post_meta( $themidev_f_id, 'project_timeline', true ),
		)
	);
	?>
	<!-- ============================================
	     PORTFOLIO: FEATURED CASE STUDY
	     ============================================ -->
	<section class="pf-featured" aria-labelledby="pf-featured-title">
		<div class="container">
			<article class="pf-featured__card">
				<a href="<?php the_permalink(); ?>" class="pf-featured__media" tabindex="-1" aria-hidden="true" style="--tint: <?php echo esc_attr( themidev_pf_tint( $themidev_f_id ) ); ?>">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large', array( 'class' => 'pf-featured__img', 'alt' => '', 'fetchpriority' => 'high' ) ); ?>
					<?php else : ?>
						<span class="work__placeholder" aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span>
					<?php endif; ?>
					<span class="pf-featured__badge"><?php esc_html_e( 'Featured case study', 'themidev' ); ?></span>
				</a>

				<div class="pf-featured__body">
					<?php if ( $themidev_f_meta ) : ?>
						<span class="pf-featured__meta"><?php echo implode( ' <i aria-hidden="true">&bull;</i> ', array_map( 'esc_html', $themidev_f_meta ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped parts. ?></span>
					<?php endif; ?>
					<h2 class="pf-featured__title" id="pf-featured-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="pf-featured__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 40, '…' ) ); ?></p>

					<?php if ( $themidev_f_results ) : ?>
						<ul class="pf-featured__results">
							<?php foreach ( $themidev_f_results as $themidev_r ) : ?>
								<li class="pf-featured__result"><strong><?php echo esc_html( $themidev_r[0] ); ?></strong><span><?php echo esc_html( $themidev_r[1] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $themidev_f_facts ) : ?>
						<dl class="pf-featured__facts">
							<?php foreach ( $themidev_f_facts as $themidev_label => $themidev_value ) : ?>
								<div class="pf-featured__fact"><dt><?php echo esc_html( $themidev_label ); ?></dt><dd><?php echo esc_html( $themidev_value ); ?></dd></div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>

					<a href="<?php the_permalink(); ?>" class="pf-featured__btn">
						<?php esc_html_e( 'Read case study', 'themidev' ); ?>
						<span class="pf-featured__btn-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span>
					</a>
				</div>
			</article>
		</div>
	</section>
	<?php
	wp_reset_postdata();
endif;
?>


<!-- ============================================
     PORTFOLIO: ALL PROJECTS
     ============================================ -->
<section class="work work--archive" id="projects" aria-labelledby="projects-title">
	<div class="container">

		<div class="work__head">
			<div class="work__head-main">
				<span class="work__eyebrow"><?php echo $themidev_term ? esc_html( $themidev_term->name ) : esc_html__( 'All projects', 'themidev' ); ?></span>
				<h2 class="work__title-main" id="projects-title"><?php esc_html_e( 'Browse by', 'themidev' ); ?> <span><?php esc_html_e( 'project type', 'themidev' ); ?></span></h2>
			</div>
			<?php if ( $themidev_types ) : ?>
				<nav class="work__filters" aria-label="<?php esc_attr_e( 'Filter projects', 'themidev' ); ?>">
					<a href="<?php echo esc_url( $themidev_archive ); ?>" class="work__filter<?php echo $themidev_term ? '' : ' is-active'; ?>" data-filter="all" <?php echo $themidev_term ? '' : 'aria-current="page"'; ?>>
						<?php esc_html_e( 'All', 'themidev' ); ?> <span class="work__count"><?php echo esc_html( number_format_i18n( $themidev_all ) ); ?></span>
					</a>
					<?php foreach ( $themidev_types as $themidev_t ) : ?>
						<?php
						$themidev_c = $themidev_counts[ $themidev_t->slug ] ?? 0;
						if ( $themidev_instant && ! $themidev_c ) {
							continue; // Only the featured project has this type.
						}
						$themidev_on = $themidev_term && $themidev_term->term_id === $themidev_t->term_id;
						?>
						<a href="<?php echo esc_url( get_term_link( $themidev_t ) ); ?>" class="work__filter<?php echo $themidev_on ? ' is-active' : ''; ?>" data-filter="<?php echo esc_attr( $themidev_t->slug ); ?>" <?php echo $themidev_on ? 'aria-current="page"' : ''; ?>>
							<?php echo esc_html( $themidev_t->name ); ?> <span class="work__count"><?php echo esc_html( number_format_i18n( $themidev_c ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="work__grid" aria-live="polite" <?php echo $themidev_instant ? 'data-instant' : ''; ?>>
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/cards/card', 'work' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'class'     => 'work__pagination',
					'prev_text' => '&larr; <span class="screen-reader-text">' . __( 'Previous', 'themidev' ) . '</span>',
					'next_text' => '<span class="screen-reader-text">' . __( 'Next', 'themidev' ) . '</span> &rarr;',
				)
			);
			?>
		<?php elseif ( ! $themidev_featured ) : ?>
			<div class="work__empty">
				<p class="work__empty-title"><?php esc_html_e( 'No projects here yet', 'themidev' ); ?></p>
				<p class="work__empty-text"><?php esc_html_e( 'New case studies are on the way. In the meantime, get in touch to see examples in your industry.', 'themidev' ); ?></p>
				<a class="work__empty-btn" href="<?php echo esc_url( $themidev_archive ); ?>"><?php esc_html_e( 'View all projects', 'themidev' ); ?></a>
			</div>
		<?php endif; ?>

		<?php $themidev_note = themidev_mod( 'themidev_pf_note' ); ?>
		<?php if ( $themidev_note ) : ?>
			<p class="work__note"><?php echo esc_html( $themidev_note ); ?> <a href="<?php echo esc_url( $themidev_cta_url ); ?>"><?php esc_html_e( 'Ask me', 'themidev' ); ?></a> <?php esc_html_e( 'for more examples in your industry.', 'themidev' ); ?></p>
		<?php endif; ?>

	</div>
</section>


<?php $themidev_quote = themidev_pf_testimonial(); ?>
<?php if ( $themidev_quote ) : ?>
	<!-- ============================================
	     PORTFOLIO: CLIENT QUOTE
	     ============================================ -->
	<section class="pf-quote" aria-label="<?php esc_attr_e( 'Client testimonial', 'themidev' ); ?>">
		<div class="container">
			<figure class="pf-quote__card">
				<span class="pf-quote__mark" aria-hidden="true">&ldquo;</span>
				<blockquote class="pf-quote__text">
					<p><?php echo esc_html( $themidev_quote[0] ); ?></p>
				</blockquote>
				<?php if ( $themidev_quote[1] ) : ?>
					<figcaption class="pf-quote__author">
						<span class="pf-quote__avatar" aria-hidden="true"><?php echo esc_html( themidev_initials( $themidev_quote[1] ) ); ?></span>
						<span class="pf-quote__who">
							<strong><?php echo esc_html( $themidev_quote[1] ); ?></strong>
							<?php if ( $themidev_quote[2] ) : ?>
								<small><?php echo esc_html( $themidev_quote[2] ); ?></small>
							<?php endif; ?>
						</span>
					</figcaption>
				<?php endif; ?>
				<?php $themidev_reviews = themidev_mod( 'themidev_pf_reviews_url' ); ?>
				<?php if ( $themidev_reviews ) : ?>
					<a href="<?php echo esc_url( $themidev_reviews ); ?>" class="pf-quote__more"><?php esc_html_e( 'Read more reviews', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></a>
				<?php else : ?>
					<a href="<?php echo esc_url( get_permalink( $themidev_quote[3] ) ); ?>" class="pf-quote__more"><?php esc_html_e( 'See the project', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></a>
				<?php endif; ?>
			</figure>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/sections/clib-cta',
	null,
	array(
		'eyebrow'    => __( 'your project next?', 'themidev' ),
		'title'      => __( 'Let\'s build something', 'themidev' ),
		'highlight'  => __( 'you\'re proud of', 'themidev' ),
		'suffix'     => '',
		'text'       => __( 'Tell me about your idea and get a clear plan, timeline and price within 24 hours.', 'themidev' ),
		'link_url'   => home_url( '/#services' ),
		'link_label' => __( 'See my services', 'themidev' ),
	)
);

get_footer();
