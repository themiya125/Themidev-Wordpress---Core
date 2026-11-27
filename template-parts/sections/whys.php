<?php
/**
 * Front page: "Why ThemiDev" section (points + stats + satisfaction meter).
 * The section id is "about" so the header "About" link scrolls here.
 *
 * Everything is plain data you can change from functions.php:
 *
 *     add_filter( 'themidev_why_content', fn( $c ) => array_merge( $c, array( 'intro' => 'New intro' ) ) );
 *     add_filter( 'themidev_why_points',  function ( $points ) { ... return $points; } );
 *     add_filter( 'themidev_why_stats',   function ( $stats )  { ... return $stats; } );
 *     add_filter( 'themidev_why_meter',   '__return_false' ); // hide the meter
 *
 * Stat keys: number (int), suffix, label, text, accent (bool),
 * auto ('snippets' = use the real number of published snippets when there are any).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Content ---------- */

$themidev_why = apply_filters(
	'themidev_why_content',
	array(
		'eyebrow' => __( 'Why ThemiDev', 'themidev' ),
		/* translators: the part inside <span> is highlighted in orange. */
		'title'   => __( 'A developer who cares about your <span>results</span>, not just the code', 'themidev' ),
		'intro'   => __( 'I combine solid engineering with a clear process, so you get a website that looks great, loads fast and is easy to grow.', 'themidev' ),
	)
);

$themidev_points = apply_filters(
	'themidev_why_points',
	array(
		array(
			'title' => __( 'Clean, scalable code', 'themidev' ),
			'text'  => __( 'Semantic, well-structured code that is easy to maintain, extend and hand over.', 'themidev' ),
		),
		array(
			'title' => __( 'Mobile-first & fast', 'themidev' ),
			'text'  => __( 'Every site is fully responsive and tuned for Core Web Vitals and SEO.', 'themidev' ),
		),
		array(
			'title' => __( 'Clear communication', 'themidev' ),
			'text'  => __( 'Regular updates, honest timelines and no confusing technical jargon.', 'themidev' ),
		),
		array(
			'title' => __( 'Support after launch', 'themidev' ),
			'text'  => __( 'I stay with you after go-live with fixes, updates and friendly advice.', 'themidev' ),
		),
	)
);

$themidev_stats = apply_filters(
	'themidev_why_stats',
	array(
		array(
			'number' => 120,
			'suffix' => '+',
			'label'  => __( 'Projects delivered', 'themidev' ),
			'text'   => __( 'Websites, stores and web apps launched for clients worldwide.', 'themidev' ),
		),
		array(
			'number' => 8,
			'suffix' => '+',
			'label'  => __( 'Years of experience', 'themidev' ),
			'text'   => __( 'Building for the web since the early WordPress theme days.', 'themidev' ),
			'accent' => true,
		),
		array(
			'number' => 50,
			'suffix' => '+',
			'label'  => __( 'Happy clients', 'themidev' ),
			'text'   => __( 'Businesses, startups and creators who trust ThemiDev.', 'themidev' ),
		),
		array(
			'number' => 300,
			'suffix' => '+',
			'label'  => __( 'Free code snippets', 'themidev' ),
			'text'   => __( 'Shared in the code library for developers to copy and learn.', 'themidev' ),
			'auto'   => 'snippets',
		),
	)
);

$themidev_meter = apply_filters(
	'themidev_why_meter',
	array(
		'label' => __( 'Client satisfaction', 'themidev' ),
		'value' => 98,
		'note'  => __( 'Based on feedback from completed projects', 'themidev' ),
	)
);

/* ---------- Prepare ---------- */

$themidev_points = array_values(
	array_filter(
		(array) $themidev_points,
		function ( $p ) {
			return ! empty( $p['title'] );
		}
	)
);

$themidev_stats = array_values(
	array_filter(
		(array) $themidev_stats,
		function ( $s ) {
			return isset( $s['number'] ) && ! empty( $s['label'] );
		}
	)
);

// Real snippet count for stats marked 'auto' => 'snippets' (only when there are published snippets).
$themidev_snippet_total = 0;
if ( post_type_exists( 'snippet' ) ) {
	$themidev_counts        = wp_count_posts( 'snippet' );
	$themidev_snippet_total = isset( $themidev_counts->publish ) ? (int) $themidev_counts->publish : 0;
}

$themidev_inline_html = array(
	'span'   => array(),
	'strong' => array(),
	'em'     => array(),
	'br'     => array(),
);

$themidev_check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
?>

<section class="why" id="about" aria-labelledby="why-title">
	<div class="why__bg" aria-hidden="true"></div>

	<div class="container">
		<div class="why__inner">

			<!-- Content -->
			<div class="why__content">
				<div data-reveal>
					<?php if ( ! empty( $themidev_why['eyebrow'] ) ) : ?>
						<span class="why__eyebrow"><?php echo esc_html( $themidev_why['eyebrow'] ); ?></span>
					<?php endif; ?>
					<h2 class="why__title" id="why-title"><?php echo wp_kses( $themidev_why['title'], $themidev_inline_html ); ?></h2>
					<?php if ( ! empty( $themidev_why['intro'] ) ) : ?>
						<p class="why__intro"><?php echo esc_html( $themidev_why['intro'] ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $themidev_points ) : ?>
					<ul class="why__points">
						<?php foreach ( $themidev_points as $themidev_i => $themidev_point ) : ?>
							<li class="why__point" data-reveal style="--delay: <?php echo esc_attr( number_format( 0.1 + $themidev_i * 0.08, 2, '.', '' ) ); ?>s">
								<span class="why__check" aria-hidden="true"><?php echo $themidev_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
								<div class="why__point-body">
									<h3 class="why__point-title"><?php echo esc_html( $themidev_point['title'] ); ?></h3>
									<?php if ( ! empty( $themidev_point['text'] ) ) : ?>
										<p class="why__point-text"><?php echo esc_html( $themidev_point['text'] ); ?></p>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<!-- Stats -->
			<div class="why__stats">
				<?php if ( $themidev_stats ) : ?>
					<div class="why__stats-grid">
						<?php foreach ( $themidev_stats as $themidev_i => $themidev_stat ) : ?>
							<?php
							$themidev_number = absint( $themidev_stat['number'] );
							if ( isset( $themidev_stat['auto'] ) && 'snippets' === $themidev_stat['auto'] && $themidev_snippet_total > 0 ) {
								$themidev_number = $themidev_snippet_total;
							}
							$themidev_suffix  = isset( $themidev_stat['suffix'] ) ? $themidev_stat['suffix'] : '';
							$themidev_classes = 'why__stat' . ( ! empty( $themidev_stat['accent'] ) ? ' why__stat--accent' : '' );
							?>
							<div class="why__stat-col">
								<div class="<?php echo esc_attr( $themidev_classes ); ?>" data-reveal style="--delay: <?php echo esc_attr( number_format( $themidev_i * 0.08, 2, '.', '' ) ); ?>s">
									<p class="why__stat-num"><span data-count="<?php echo esc_attr( $themidev_number ); ?>"><?php echo esc_html( number_format_i18n( $themidev_number ) ); ?></span><?php if ( '' !== $themidev_suffix ) : ?><span class="why__stat-suffix"><?php echo esc_html( $themidev_suffix ); ?></span><?php endif; ?></p>
									<h3 class="why__stat-label"><?php echo esc_html( $themidev_stat['label'] ); ?></h3>
									<?php if ( ! empty( $themidev_stat['text'] ) ) : ?>
										<p class="why__stat-text"><?php echo esc_html( $themidev_stat['text'] ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( is_array( $themidev_meter ) && isset( $themidev_meter['value'] ) ) : ?>
					<?php
					$themidev_value = min( 100, absint( $themidev_meter['value'] ) );
					$themidev_label = ! empty( $themidev_meter['label'] ) ? $themidev_meter['label'] : __( 'Client satisfaction', 'themidev' );
					?>
					<div class="why__meter" data-reveal style="--delay: 0.3s">
						<div class="why__meter-head">
							<span class="why__meter-label"><?php echo esc_html( $themidev_label ); ?></span>
							<span class="why__meter-value"><span data-count="<?php echo esc_attr( $themidev_value ); ?>"><?php echo esc_html( $themidev_value ); ?></span>%</span>
						</div>
						<div class="why__meter-track" role="progressbar" aria-valuenow="<?php echo esc_attr( $themidev_value ); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo esc_attr( $themidev_label ); ?>">
							<span class="why__meter-bar" style="--value: <?php echo esc_attr( $themidev_value ); ?>%"></span>
						</div>
						<?php if ( ! empty( $themidev_meter['note'] ) ) : ?>
							<p class="why__meter-note"><?php echo esc_html( $themidev_meter['note'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
