<?php
/**
 * Front page: FAQ accordion.
 *
 * ---------------------------------------------------------------------------
 * Where the questions come from (first match wins):
 *
 * 1. A `faq` post type (optional, e.g. from the ThemiDev plugin).
 *      Title    = question
 *      Content  = answer (links, bold and italic are kept)
 *      Order    = menu_order, then oldest first
 *
 * 2. The `themidev_faq_items` filter (the default list below):
 *
 *     add_filter( 'themidev_faq_items', function ( $items ) {
 *         $items[] = array( 'q' => 'Do you offer refunds?', 'a' => 'Yes, within 14 days.' );
 *         return $items;
 *     } );
 *
 * Other filters:
 *   themidev_faq_content   Eyebrow, title, intro, help box text, button link, email.
 *   themidev_faq_config    post_type, limit, open (which item starts open: 1 = first, 0 = none), schema.
 *
 * FAQ structured data (JSON-LD) is added for Google. Turn it off with 'schema' => false,
 * for example if an SEO plugin already outputs FAQ schema for this page.
 * ---------------------------------------------------------------------------
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Settings ---------- */

$themidev_cfg = apply_filters(
	'themidev_faq_config',
	array(
		'post_type' => 'faq',
		'limit'     => 12,
		'open'      => 1,
		'schema'    => true,
	)
);

$themidev_text = apply_filters(
	'themidev_faq_content',
	array(
		'eyebrow'    => __( 'FAQ', 'themidev' ),
		/* translators: the part inside <span> is highlighted in orange. */
		'title'      => __( 'Questions clients <span>often ask</span>', 'themidev' ),
		'intro'      => __( 'Everything you need to know before we start working together. Can\'t find your answer? Just ask.', 'themidev' ),
		'help_title' => __( 'Still have questions?', 'themidev' ),
		'help_text'  => __( 'Send me a message and I\'ll get back to you within 24 hours.', 'themidev' ),
		'help_label' => __( 'Ask a question', 'themidev' ),
		'help_url'   => '#contact',
		'email'      => 'hello@themidev.com', // Empty = hide the email link.
	)
);

/* ---------- Collect questions ---------- */

$themidev_items = array();

// Source 1: post type.
if ( $themidev_cfg['post_type'] && post_type_exists( $themidev_cfg['post_type'] ) ) {
	$themidev_posts = get_posts(
		array(
			'post_type'        => $themidev_cfg['post_type'],
			'post_status'      => 'publish',
			'posts_per_page'   => max( 1, absint( $themidev_cfg['limit'] ) ),
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'no_found_rows'    => true,
			'suppress_filters' => false,
		)
	);
	foreach ( $themidev_posts as $themidev_post ) {
		$themidev_items[] = array(
			'q' => get_the_title( $themidev_post ),
			'a' => $themidev_post->post_content,
		);
	}
}

// Source 2: filter list (default questions).
if ( ! $themidev_items ) {
	$themidev_items = (array) apply_filters(
		'themidev_faq_items',
		array(
			array(
				'q' => __( 'How much does a website cost?', 'themidev' ),
				'a' => __( 'Every project is different, but most small business websites are priced as a fixed package based on the number of pages and features. After a short call I send a clear quote with no hidden costs.', 'themidev' ),
			),
			array(
				'q' => __( 'How long does it take to build a website?', 'themidev' ),
				'a' => __( 'Most websites go live in about 4 weeks. Larger online stores or custom web apps usually take 6 to 8 weeks. You get a clear timeline before we start.', 'themidev' ),
			),
			array(
				'q' => __( 'Will my website work on mobile phones?', 'themidev' ),
				'a' => __( 'Yes. Every site is built mobile-first and tested on phones, tablets and desktops in all modern browsers, so it looks and works great everywhere.', 'themidev' ),
			),
			array(
				'q' => __( 'Can I update the website myself?', 'themidev' ),
				'a' => __( 'Absolutely. With WordPress you can edit text, images, blog posts and products from a simple dashboard. I also give you a short video guide for your site.', 'themidev' ),
			),
			array(
				'q' => __( 'Do you help with hosting and domains?', 'themidev' ),
				'a' => __( 'Yes. I recommend reliable hosting, set up your domain, SSL certificate and business email, and take care of the full launch for you.', 'themidev' ),
			),
			array(
				'q' => __( 'How many design revisions do I get?', 'themidev' ),
				'a' => __( 'The design stage includes two rounds of revisions, so we can refine everything together before development starts.', 'themidev' ),
			),
			array(
				'q' => __( 'What happens after my website is launched?', 'themidev' ),
				'a' => __( 'You get 30 days of free support after launch. After that you can choose a monthly care plan for updates, backups, security checks and small changes.', 'themidev' ),
			),
		)
	);
}

// Answers may contain links and simple formatting only.
$themidev_answer_html = array(
	'a'      => array(
		'href'   => true,
		'target' => true,
		'rel'    => true,
	),
	'strong' => array(),
	'b'      => array(),
	'em'     => array(),
	'i'      => array(),
	'code'   => array(),
	'br'     => array(),
);

// Clean up: need a question and an answer. Block-editor paragraphs become separate <p> tags.
$themidev_clean = array();
foreach ( $themidev_items as $themidev_item ) {
	$themidev_q = isset( $themidev_item['q'] ) ? trim( wp_strip_all_tags( (string) $themidev_item['q'] ) ) : '';
	$themidev_a = isset( $themidev_item['a'] ) ? (string) $themidev_item['a'] : '';

	$themidev_a     = preg_replace( '/<!--.*?-->/s', '', $themidev_a );
	$themidev_paras = preg_split( '#</p>|<br\s*/?>\s*<br\s*/?>|\n\s*\n#i', $themidev_a );
	$themidev_paras = array_filter(
		array_map(
			function ( $p ) use ( $themidev_answer_html ) {
				return trim( wp_kses( $p, $themidev_answer_html ) );
			},
			$themidev_paras
		),
		'strlen'
	);

	if ( '' === $themidev_q || ! $themidev_paras ) {
		continue;
	}
	$themidev_clean[] = array(
		'q'     => $themidev_q,
		'paras' => array_values( $themidev_paras ),
	);
}
$themidev_items = $themidev_clean;

if ( ! $themidev_items ) {
	if ( function_exists( 'themidev_section_notice' ) ) {
		themidev_section_notice( __( 'FAQ', 'themidev' ), __( 'No questions found. Add "faq" posts, or a list with the themidev_faq_items filter.', 'themidev' ) );
	}
	return;
}

$themidev_open = absint( $themidev_cfg['open'] );

$themidev_inline_html = array(
	'span'   => array(),
	'strong' => array(),
	'em'     => array(),
	'br'     => array(),
);
?>

<section class="faq" id="faq" aria-labelledby="faq-title">
	<div class="container">
		<div class="faq__inner">

			<!-- Side -->
			<div class="faq__side">
				<div data-reveal>
					<?php if ( ! empty( $themidev_text['eyebrow'] ) ) : ?>
						<span class="faq__eyebrow"><?php echo esc_html( $themidev_text['eyebrow'] ); ?></span>
					<?php endif; ?>
					<h2 class="faq__title" id="faq-title"><?php echo wp_kses( $themidev_text['title'], $themidev_inline_html ); ?></h2>
					<?php if ( ! empty( $themidev_text['intro'] ) ) : ?>
						<p class="faq__intro"><?php echo esc_html( $themidev_text['intro'] ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $themidev_text['help_title'] ) || ! empty( $themidev_text['help_url'] ) || ! empty( $themidev_text['email'] ) ) : ?>
					<div class="faq__help" data-reveal style="--delay: 0.1s">
						<?php if ( ! empty( $themidev_text['help_title'] ) ) : ?>
							<p class="faq__help-title"><?php echo esc_html( $themidev_text['help_title'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $themidev_text['help_text'] ) ) : ?>
							<p class="faq__help-text"><?php echo esc_html( $themidev_text['help_text'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $themidev_text['help_url'] ) && ! empty( $themidev_text['help_label'] ) ) : ?>
							<a href="<?php echo esc_url( $themidev_text['help_url'] ); ?>" class="faq__help-btn">
								<?php echo esc_html( $themidev_text['help_label'] ); ?>
								<span class="faq__help-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span>
							</a>
						<?php endif; ?>
						<?php
						$themidev_email = ! empty( $themidev_text['email'] ) ? sanitize_email( $themidev_text['email'] ) : '';
						if ( $themidev_email ) :
							?>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $themidev_email ) ); ?>" class="faq__help-mail"><?php echo esc_html( antispambot( $themidev_email ) ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<!-- Accordion -->
			<div class="faq__list" data-reveal>
				<?php
				foreach ( $themidev_items as $themidev_i => $themidev_item ) :
					$themidev_n       = $themidev_i + 1;
					$themidev_is_open = ( $themidev_n === $themidev_open );
					?>
					<div class="faq__item<?php echo $themidev_is_open ? ' is-open' : ''; ?>">
						<h3 class="faq__q">
							<button type="button" class="faq__btn" id="faq-btn-<?php echo esc_attr( $themidev_n ); ?>" aria-expanded="<?php echo $themidev_is_open ? 'true' : 'false'; ?>" aria-controls="faq-panel-<?php echo esc_attr( $themidev_n ); ?>">
								<span class="faq__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $themidev_n ) ); ?></span>
								<span class="faq__q-text"><?php echo esc_html( $themidev_item['q'] ); ?></span>
								<span class="faq__icon" aria-hidden="true"></span>
							</button>
						</h3>
						<div class="faq__panel" id="faq-panel-<?php echo esc_attr( $themidev_n ); ?>" role="region" aria-labelledby="faq-btn-<?php echo esc_attr( $themidev_n ); ?>">
							<div class="faq__panel-inner">
								<?php foreach ( $themidev_item['paras'] as $themidev_para ) : ?>
									<p class="faq__a"><?php echo $themidev_para; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- cleaned with wp_kses above. ?></p>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
	</div>

	<?php
	if ( ! empty( $themidev_cfg['schema'] ) ) :
		$themidev_schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array(),
		);
		foreach ( $themidev_items as $themidev_item ) {
			$themidev_schema['mainEntity'][] = array(
				'@type'          => 'Question',
				'name'           => $themidev_item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => implode( ' ', array_map( 'wp_strip_all_tags', $themidev_item['paras'] ) ),
				),
			);
		}
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $themidev_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?></script>
	<?php endif; ?>
</section>
