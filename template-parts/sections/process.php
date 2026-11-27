<?php
/**
 * Front page: Work process (timeline).
 *
 * Steps and texts are plain data you can change from functions.php:
 *
 *     add_filter( 'themidev_process_steps', function ( $steps ) {
 *         $steps[0]['time'] = 'Day 1';
 *         return $steps;
 *     } );
 *
 *     add_filter( 'themidev_process_content', function ( $content ) {
 *         $content['foot_text'] = 'Most websites go live in <strong>about 3 weeks</strong>.';
 *         return $content;
 *     } );
 *
 * Step keys: title (required), time, text.
 * The numbers (01, 02…), the "Step N:" screen-reader text and the animation
 * order (--i) are added automatically. The timeline line is drawn between the
 * first and last step by CSS, so 3–5 steps look best on desktop.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Content ---------- */

$themidev_pc = apply_filters(
	'themidev_process_content',
	array(
		'eyebrow'   => __( 'How I work', 'themidev' ),
		/* translators: the part inside <span> is highlighted in orange. */
		'title'     => __( 'A simple process from <span>idea</span> to launch', 'themidev' ),
		'intro'     => __( 'No confusion, no surprises. You always know what is happening, what comes next and when your website will be ready.', 'themidev' ),
		/* translators: the part inside <strong> is bold. */
		'foot_text' => __( 'Most websites go live in <strong>about 4 weeks</strong>.', 'themidev' ),
		'btn_text'  => __( 'Book a free 20-min call', 'themidev' ),
		'btn_url'   => '#contact',
	)
);

$themidev_steps = apply_filters(
	'themidev_process_steps',
	array(
		array(
			'time'  => __( 'Day 1 – 2', 'themidev' ),
			'title' => __( 'Discovery', 'themidev' ),
			'text'  => __( 'We talk about your goals, audience and must-have features. You get a clear proposal, price and timeline.', 'themidev' ),
		),
		array(
			'time'  => __( 'Week 1', 'themidev' ),
			'title' => __( 'Design', 'themidev' ),
			'text'  => __( 'I create a modern, user-friendly design you can review and refine before a single line of code is written.', 'themidev' ),
		),
		array(
			'time'  => __( 'Week 2 – 3', 'themidev' ),
			'title' => __( 'Development', 'themidev' ),
			'text'  => __( 'Your site is built with clean, responsive code. You get preview links to follow progress along the way.', 'themidev' ),
		),
		array(
			'time'  => __( 'Week 4', 'themidev' ),
			'title' => __( 'Launch & Support', 'themidev' ),
			'text'  => __( 'Testing, speed tuning and go-live. After launch I\'m still here for updates, fixes and advice.', 'themidev' ),
		),
	)
);

// Keep only steps with a title.
$themidev_steps = array_values(
	array_filter(
		(array) $themidev_steps,
		function ( $step ) {
			return ! empty( $step['title'] ) && '' !== trim( $step['title'] );
		}
	)
);

if ( ! $themidev_steps ) {
	return;
}

$themidev_inline_html = array(
	'span'   => array(),
	'strong' => array(),
	'em'     => array(),
	'br'     => array(),
);

$themidev_arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
?>

<section class="process" id="process" aria-labelledby="process-title">
	<div class="container">

		<div class="process__head" data-reveal>
			<?php if ( ! empty( $themidev_pc['eyebrow'] ) ) : ?>
				<span class="process__eyebrow"><?php echo esc_html( $themidev_pc['eyebrow'] ); ?></span>
			<?php endif; ?>
			<h2 class="process__title" id="process-title"><?php echo wp_kses( $themidev_pc['title'], $themidev_inline_html ); ?></h2>
			<?php if ( ! empty( $themidev_pc['intro'] ) ) : ?>
				<p class="process__intro"><?php echo esc_html( $themidev_pc['intro'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="process__timeline" data-reveal>
			<div class="process__line" aria-hidden="true"><span class="process__line-fill"></span></div>
			<ol class="process__steps">
				<?php foreach ( $themidev_steps as $themidev_i => $themidev_step ) : ?>
					<li class="process__step" style="--i: <?php echo esc_attr( $themidev_i ); ?>">
						<span class="process__node" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $themidev_i + 1 ) ); ?></span>
						<div class="process__card">
							<?php if ( ! empty( $themidev_step['time'] ) ) : ?>
								<span class="process__time"><?php echo esc_html( $themidev_step['time'] ); ?></span>
							<?php endif; ?>
							<h3 class="process__step-title"><span class="sr-only"><?php echo esc_html( sprintf( /* translators: %d: step number */ __( 'Step %d: ', 'themidev' ), $themidev_i + 1 ) ); ?></span><?php echo esc_html( $themidev_step['title'] ); ?></h3>
							<?php if ( ! empty( $themidev_step['text'] ) ) : ?>
								<p class="process__step-text"><?php echo esc_html( $themidev_step['text'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>

		<?php if ( ! empty( $themidev_pc['foot_text'] ) || ! empty( $themidev_pc['btn_text'] ) ) : ?>
			<div class="process__foot" data-reveal>
				<?php if ( ! empty( $themidev_pc['foot_text'] ) ) : ?>
					<p class="process__foot-text"><?php echo wp_kses( $themidev_pc['foot_text'], $themidev_inline_html ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $themidev_pc['btn_text'] ) ) : ?>
					<a href="<?php echo esc_url( ! empty( $themidev_pc['btn_url'] ) ? $themidev_pc['btn_url'] : '#contact' ); ?>" class="process__foot-link">
						<?php echo esc_html( $themidev_pc['btn_text'] ); ?>
						<span class="process__foot-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
