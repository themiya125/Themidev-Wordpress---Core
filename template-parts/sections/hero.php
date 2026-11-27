<?php
/**
 * Front page: Hero section.
 *
 * Dynamic parts (no ACF, core WordPress only):
 * - "Code library" pill links to the `snippet` post type archive.
 * - Snippet count chip uses the number of published snippets.
 * - "Latest tutorial" card shows your newest blog post.
 * - Typing words can be changed with the `themidev_hero_words` filter.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Data ---------- */

// Code library URL: the snippet archive if the post type exists, otherwise /code-library/.
$themidev_library_url = post_type_exists( 'snippet' ) ? get_post_type_archive_link( 'snippet' ) : '';
if ( ! $themidev_library_url ) {
	$themidev_library_url = home_url( '/code-library/' );
}

// Number of published snippets (chip is hidden when there are none).
$themidev_snippet_count = 0;
if ( post_type_exists( 'snippet' ) ) {
	$themidev_counts        = wp_count_posts( 'snippet' );
	$themidev_snippet_count = isset( $themidev_counts->publish ) ? (int) $themidev_counts->publish : 0;
}

// Latest blog post for the floating "Latest tutorial" card.
$themidev_latest = get_posts(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 1,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
$themidev_latest = $themidev_latest ? $themidev_latest[0] : null;

$themidev_read_time = 0;
$themidev_latest_cat = '';
if ( $themidev_latest ) {
	$themidev_words     = str_word_count( wp_strip_all_tags( $themidev_latest->post_content ) );
	$themidev_read_time = max( 1, (int) ceil( $themidev_words / 200 ) );
	$themidev_cats      = get_the_category( $themidev_latest->ID );
	$themidev_latest_cat = $themidev_cats ? $themidev_cats[0]->name : '';
}

// Typing words.
$themidev_words_list = apply_filters(
	'themidev_hero_words',
	array(
		__( 'websites', 'themidev' ),
		__( 'web apps', 'themidev' ),
		__( 'online stores', 'themidev' ),
		__( 'landing pages', 'themidev' ),
		__( 'WordPress sites', 'themidev' ),
	)
);
$themidev_words_list = array_values( array_filter( array_map( 'wp_strip_all_tags', (array) $themidev_words_list ) ) );
$themidev_first_word = $themidev_words_list ? $themidev_words_list[0] : __( 'websites', 'themidev' );

$themidev_star = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
?>

<section class="hero" id="home">
	<div class="hero__bg" aria-hidden="true"></div>

	<div class="container">
		<div class="hero__inner">

			<!-- Content -->
			<div class="hero__content">
				<a href="<?php echo esc_url( $themidev_library_url ); ?>" class="hero__pill hero__anim" style="--d: 0.05s">
					<span class="hero__pill-tag"><?php esc_html_e( 'New', 'themidev' ); ?></span>
					<span class="hero__pill-text"><?php esc_html_e( 'Free code library is live', 'themidev' ); ?></span>
					<span class="hero__pill-arrow" aria-hidden="true">&rarr;</span>
				</a>

				<h1 class="hero__title hero__anim" style="--d: 0.15s">
					<span class="hero__title-line"><?php esc_html_e( 'I build modern', 'themidev' ); ?></span>
					<span class="hero__title-line hero__title-line--typed">
						<span class="sr-only"><?php echo esc_html( $themidev_first_word ); ?></span>
						<span class="hero__typed" aria-hidden="true" data-words="<?php echo esc_attr( wp_json_encode( $themidev_words_list ) ); ?>"><?php echo esc_html( $themidev_first_word ); ?></span><span class="hero__caret" aria-hidden="true"></span>
					</span>
					<span class="hero__title-line"><?php esc_html_e( 'that grow brands.', 'themidev' ); ?></span>
				</h1>

				<p class="hero__text hero__anim" style="--d: 0.25s">
					<?php esc_html_e( 'I help businesses and creators launch fast, responsive and SEO-friendly websites, and I share what I learn through practical tutorials and free code snippets.', 'themidev' ); ?>
				</p>

				<div class="hero__buttons hero__anim" style="--d: 0.35s">
					<a href="#contact" class="hero__btn hero__btn--primary">
						<?php esc_html_e( 'Start a project', 'themidev' ); ?>
						<span class="hero__btn-arrow" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
						</span>
					</a>
					<a href="#work" class="hero__btn hero__btn--secondary"><?php esc_html_e( 'View my work', 'themidev' ); ?></a>
				</div>

				<div class="hero__trust hero__anim" style="--d: 0.45s">
					<ul class="hero__avatars" aria-hidden="true">
						<li class="hero__avatar">AK</li>
						<li class="hero__avatar">SM</li>
						<li class="hero__avatar">JR</li>
						<li class="hero__avatar hero__avatar--more">50+</li>
					</ul>
					<div class="hero__rating">
						<div class="hero__stars" role="img" aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'themidev' ); ?>">
							<?php echo str_repeat( $themidev_star, 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>
						</div>
						<p class="hero__rating-text">
							<?php
							printf(
								/* translators: 1: rating, 2: number of clients */
								esc_html__( '%1$s from %2$s happy clients', 'themidev' ),
								'<strong>5.0</strong>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								'50+'
							);
							?>
						</p>
					</div>
				</div>
			</div>

			<!-- Visual (decorative) -->
			<div class="hero__visual hero__anim" style="--d: 0.3s" aria-hidden="true">

				<div class="hero__editor">
					<div class="hero__editor-bar">
						<span class="hero__editor-dots"><i></i><i></i><i></i></span>
						<span class="hero__editor-tab is-active">themidev.js</span>
						<span class="hero__editor-tab">style.css</span>
					</div>
<pre class="hero__code"><code><span class="hero__line"><span class="tk-kw">const</span> <span class="tk-var">themiDev</span> <span class="tk-op">=</span> <span class="tk-punc">{</span></span>
<span class="hero__line">  <span class="tk-key">role</span><span class="tk-punc">:</span> <span class="tk-str">'Web Developer'</span><span class="tk-punc">,</span></span>
<span class="hero__line">  <span class="tk-key">stack</span><span class="tk-punc">:</span> <span class="tk-punc">[</span><span class="tk-str">'HTML'</span><span class="tk-punc">,</span> <span class="tk-str">'CSS'</span><span class="tk-punc">,</span> <span class="tk-str">'JS'</span><span class="tk-punc">,</span> <span class="tk-str">'WP'</span><span class="tk-punc">],</span></span>
<span class="hero__line">  <span class="tk-key">cleanCode</span><span class="tk-punc">:</span> <span class="tk-bool">true</span><span class="tk-punc">,</span></span>
<span class="hero__line">  <span class="tk-key">mobileFirst</span><span class="tk-punc">:</span> <span class="tk-bool">true</span><span class="tk-punc">,</span></span>
<span class="hero__line"><span class="tk-punc">};</span></span>
<span class="hero__line"> </span>
<span class="hero__line"><span class="tk-var">themiDev</span><span class="tk-punc">.</span><span class="tk-fn">build</span><span class="tk-punc">(</span><span class="tk-str">'your-website'</span><span class="tk-punc">);</span></span>
<span class="hero__line"><span class="tk-com">// ✓ Deployed &amp; ready to grow</span><span class="hero__code-cursor"></span></span></code></pre>
				</div>

				<!-- Floating: performance score -->
				<div class="hero__float hero__score">
					<div class="hero__score-ring">
						<svg viewBox="0 0 60 60">
							<circle class="hero__score-track" cx="30" cy="30" r="26"></circle>
							<circle class="hero__score-bar" cx="30" cy="30" r="26"></circle>
						</svg>
						<span class="hero__score-num">98</span>
					</div>
					<div class="hero__score-info">
						<span class="hero__score-title"><?php esc_html_e( 'Performance', 'themidev' ); ?></span>
						<span class="hero__score-sub"><?php esc_html_e( 'PageSpeed score', 'themidev' ); ?></span>
					</div>
				</div>

				<?php if ( $themidev_snippet_count > 0 ) : ?>
					<!-- Floating: snippets chip -->
					<div class="hero__float hero__chip">
						<span class="hero__chip-mono">&lt;/&gt;</span>
						<?php
						printf(
							/* translators: %s: number of snippets */
							esc_html( _n( '%s free snippet', '%s free snippets', $themidev_snippet_count, 'themidev' ) ),
							esc_html( number_format_i18n( $themidev_snippet_count ) )
						);
						?>
					</div>
				<?php endif; ?>

				<?php if ( $themidev_latest ) : ?>
					<!-- Floating: latest tutorial -->
					<div class="hero__float hero__post">
						<span class="hero__post-label"><?php esc_html_e( 'Latest tutorial', 'themidev' ); ?></span>
						<span class="hero__post-title"><?php echo esc_html( get_the_title( $themidev_latest ) ); ?></span>
						<span class="hero__post-meta">
							<?php
							/* translators: %d: minutes */
							echo esc_html( sprintf( _n( '%d min read', '%d min read', $themidev_read_time, 'themidev' ), $themidev_read_time ) );
							if ( $themidev_latest_cat ) {
								echo ' &middot; ' . esc_html( $themidev_latest_cat );
							}
							?>
						</span>
					</div>
				<?php endif; ?>

			</div>

		</div>
	</div>
</section>
