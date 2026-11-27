<?php
/**
 * CTA band (Code Library archive, single snippet, blog listing).
 *
 * Optional $args: eyebrow, title, highlight, text, link_url, link_label.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_cta_url = themidev_mod( 'themidev_cta_btn_url' );
$themidev_cta_url = $themidev_cta_url ? $themidev_cta_url : home_url( '/#contact' );
$themidev_blog    = (int) get_option( 'page_for_posts' );

$themidev_cta = wp_parse_args(
	$args ?? array(),
	array(
		'eyebrow'    => __( 'new every week', 'themidev' ),
		'title'      => __( 'Want snippets like these built into', 'themidev' ),
		'highlight'  => __( 'your website', 'themidev' ),
		'suffix'     => '?',
		'text'       => __( 'I build fast, clean websites using the same code you see here. Let\'s talk about your project.', 'themidev' ),
		'link_url'   => $themidev_blog ? get_permalink( $themidev_blog ) : '',
		'link_label' => __( 'Read the tutorials', 'themidev' ),
	)
);
?>
<!-- ============================================
     CTA
     ============================================ -->
<section class="clib-cta" aria-labelledby="clib-cta-title">
	<div class="container">
		<div class="clib-cta__panel">
			<div class="clib-cta__content">
				<span class="clib-cta__eyebrow">// <?php echo esc_html( $themidev_cta['eyebrow'] ); ?></span>
				<h2 class="clib-cta__title" id="clib-cta-title"><?php echo esc_html( $themidev_cta['title'] ); ?> <span><?php echo esc_html( $themidev_cta['highlight'] ); ?></span><?php echo esc_html( $themidev_cta['suffix'] ); ?></h2>
				<p class="clib-cta__text"><?php echo esc_html( $themidev_cta['text'] ); ?></p>
			</div>
			<div class="clib-cta__actions">
				<a href="<?php echo esc_url( $themidev_cta_url ); ?>" class="clib-cta__btn">
					<?php esc_html_e( 'Start a project', 'themidev' ); ?>
					<span class="clib-cta__btn-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span>
				</a>
				<?php if ( $themidev_cta['link_url'] ) : ?>
					<a href="<?php echo esc_url( $themidev_cta['link_url'] ); ?>" class="clib-cta__link"><?php echo esc_html( $themidev_cta['link_label'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
