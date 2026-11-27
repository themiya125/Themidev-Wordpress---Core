<?php
/**
 * Front page: Services section.
 *
 * The heading texts and the service cards are plain data, so you can change them
 * from functions.php without editing this file:
 *
 *     // Change or add services
 *     add_filter( 'themidev_services', function ( $services ) {
 *         $services[] = array(
 *             'title' => 'Web Apps',
 *             'text'  => 'Dashboards and tools built with modern JavaScript.',
 *             'tags'  => array( 'JavaScript', 'APIs' ),
 *         );
 *         return $services;
 *     } );
 *
 *     // Change the heading texts / buttons
 *     add_filter( 'themidev_services_content', function ( $content ) {
 *         $content['intro'] = 'Your own intro text.';
 *         return $content;
 *     } );
 *
 * Card keys: title (required), text, tags (array), url (default #contact),
 * featured (bool, dark card), badge (text shown on the card, e.g. "Most popular").
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Content ---------- */

$themidev_sv = apply_filters(
	'themidev_services_content',
	array(
		'eyebrow'       => __( 'What I do', 'themidev' ),
		/* translators: the part inside <span> is highlighted in orange. */
		'title'         => __( 'Services that turn ideas into <span>fast, beautiful</span> websites', 'themidev' ),
		'intro'         => __( 'From a single landing page to a full online store, I handle design, development and launch so you can focus on running your business.', 'themidev' ),
		'head_btn_text' => __( 'Get a free quote', 'themidev' ),
		'head_btn_url'  => '#contact',
		'cta_text'      => __( '<strong>Need something custom?</strong> Tell me about your idea and I\'ll suggest the best way to build it.', 'themidev' ),
		'cta_btn_text'  => __( 'Let\'s discuss', 'themidev' ),
		'cta_btn_url'   => '#contact',
	)
);

$themidev_services = apply_filters(
	'themidev_services',
	array(
		array(
			'title' => __( 'Custom Website Development', 'themidev' ),
			'text'  => __( 'Hand-coded, pixel-perfect websites built from scratch with clean, semantic HTML, CSS and JavaScript.', 'themidev' ),
			'tags'  => array( __( 'HTML / CSS', 'themidev' ), __( 'JavaScript', 'themidev' ), __( 'Responsive', 'themidev' ) ),
		),
		array(
			'title'    => __( 'WordPress Development', 'themidev' ),
			'text'     => __( 'Custom themes, plugins and Gutenberg blocks that are fast, secure and easy for you to manage.', 'themidev' ),
			'tags'     => array( __( 'Custom themes', 'themidev' ), __( 'ACF', 'themidev' ), __( 'Gutenberg', 'themidev' ) ),
			'featured' => true,
			'badge'    => __( 'Most popular', 'themidev' ),
		),
		array(
			'title' => __( 'E-commerce Stores', 'themidev' ),
			'text'  => __( 'WooCommerce and Shopify stores designed to turn visitors into paying customers.', 'themidev' ),
			'tags'  => array( __( 'WooCommerce', 'themidev' ), __( 'Shopify', 'themidev' ), __( 'Payments', 'themidev' ) ),
		),
		array(
			'title' => __( 'Landing Pages', 'themidev' ),
			'text'  => __( 'High-converting landing pages for product launches, campaigns and lead generation.', 'themidev' ),
			'tags'  => array( __( 'Conversion', 'themidev' ), __( 'Lead forms', 'themidev' ), __( 'Fast', 'themidev' ) ),
		),
		array(
			'title' => __( 'Speed & SEO Optimization', 'themidev' ),
			'text'  => __( 'Core Web Vitals fixes, technical SEO and performance audits that help you rank higher.', 'themidev' ),
			'tags'  => array( __( 'Core Web Vitals', 'themidev' ), __( 'SEO', 'themidev' ), __( 'Audits', 'themidev' ) ),
		),
		array(
			'title' => __( 'Maintenance & Support', 'themidev' ),
			'text'  => __( 'Updates, backups, security checks and quick fixes so your site always runs smoothly.', 'themidev' ),
			'tags'  => array( __( 'Updates', 'themidev' ), __( 'Backups', 'themidev' ), __( 'Security', 'themidev' ) ),
		),
	)
);

// Drop cards without a title.
$themidev_services = array_values(
	array_filter(
		(array) $themidev_services,
		function ( $service ) {
			return ! empty( $service['title'] ) && '' !== trim( $service['title'] );
		}
	)
);

if ( ! $themidev_services ) {
	return;
}

// Only these tags are allowed in the heading / CTA text.
$themidev_inline_html = array(
	'span'   => array(),
	'strong' => array(),
	'em'     => array(),
	'br'     => array(),
);

$themidev_arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
?>

<section class="services" id="services" aria-labelledby="services-title">
	<div class="container">

		<div class="services__head">
			<div class="services__head-main" data-reveal>
				<?php if ( ! empty( $themidev_sv['eyebrow'] ) ) : ?>
					<span class="services__eyebrow"><?php echo esc_html( $themidev_sv['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2 class="services__title" id="services-title"><?php echo wp_kses( $themidev_sv['title'], $themidev_inline_html ); ?></h2>
			</div>
			<div class="services__head-side" data-reveal style="--delay: 0.1s">
				<?php if ( ! empty( $themidev_sv['intro'] ) ) : ?>
					<p class="services__intro"><?php echo esc_html( $themidev_sv['intro'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $themidev_sv['head_btn_text'] ) ) : ?>
					<a href="<?php echo esc_url( $themidev_sv['head_btn_url'] ); ?>" class="services__head-btn"><?php echo esc_html( $themidev_sv['head_btn_text'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="services__grid">
			<?php foreach ( $themidev_services as $themidev_i => $themidev_service ) : ?>
				<?php
				$themidev_title    = $themidev_service['title'];
				$themidev_url      = ! empty( $themidev_service['url'] ) ? $themidev_service['url'] : '#contact';
				$themidev_featured = ! empty( $themidev_service['featured'] );
				$themidev_badge    = ! empty( $themidev_service['badge'] ) ? $themidev_service['badge'] : '';
				$themidev_tags     = ! empty( $themidev_service['tags'] ) ? array_filter( (array) $themidev_service['tags'] ) : array();
				$themidev_classes  = 'services__card' . ( $themidev_featured ? ' services__card--featured' : '' );
				$themidev_delay    = number_format( $themidev_i * 0.08, 2, '.', '' );
				?>
				<div class="services__col">
					<article class="<?php echo esc_attr( $themidev_classes ); ?>" data-reveal style="--delay: <?php echo esc_attr( $themidev_delay ); ?>s">
						<div class="services__card-top">
							<span class="services__num"><?php echo esc_html( sprintf( '%02d', $themidev_i + 1 ) ); ?></span>
							<?php if ( $themidev_badge ) : ?>
								<span class="services__badge"><?php echo esc_html( $themidev_badge ); ?></span>
							<?php endif; ?>
						</div>
						<h3 class="services__card-title"><?php echo esc_html( $themidev_title ); ?></h3>
						<?php if ( ! empty( $themidev_service['text'] ) ) : ?>
							<p class="services__card-text"><?php echo esc_html( $themidev_service['text'] ); ?></p>
						<?php endif; ?>
						<?php if ( $themidev_tags ) : ?>
							<ul class="services__tags">
								<?php foreach ( $themidev_tags as $themidev_tag ) : ?>
									<li><?php echo esc_html( $themidev_tag ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<a href="<?php echo esc_url( $themidev_url ); ?>" class="services__link" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: service name */ __( 'Learn more about %s', 'themidev' ), $themidev_title ) ); ?>">
							<?php esc_html_e( 'Learn more', 'themidev' ); ?>
							<span class="services__link-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						</a>
					</article>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( ! empty( $themidev_sv['cta_text'] ) ) : ?>
			<div class="services__cta" data-reveal>
				<p class="services__cta-text"><?php echo wp_kses( $themidev_sv['cta_text'], $themidev_inline_html ); ?></p>
				<?php if ( ! empty( $themidev_sv['cta_btn_text'] ) ) : ?>
					<a href="<?php echo esc_url( $themidev_sv['cta_btn_url'] ); ?>" class="services__cta-btn">
						<?php echo esc_html( $themidev_sv['cta_btn_text'] ); ?>
						<span class="services__link-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
