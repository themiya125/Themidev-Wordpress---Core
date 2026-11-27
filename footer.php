<?php
/**
 * Site footer.
 *
 * Menus:      Appearance → Menus (Footer: Services / Explore / Social / Legal)
 * Text/links: Appearance → Customize → Footer
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

// Load footer helpers (safe even if functions.php already loads them).
if ( ! function_exists( 'themidev_footer_mod' ) ) {
	require_once get_template_directory() . '/inc/footer.php';
}

$themidev_news_title  = themidev_footer_mod( 'news_title' );
$themidev_news_sub    = themidev_footer_mod( 'news_sub' );
$themidev_news_action = themidev_footer_mod( 'news_action' );
$themidev_about       = themidev_footer_mod( 'about' );
$themidev_email       = themidev_footer_mod( 'email' );
$themidev_location    = themidev_footer_mod( 'location' );
$themidev_status      = themidev_footer_mod( 'status' );
?>
</main>

<!-- ============================================
     FOOTER
     ============================================ -->
<footer class="footer" id="footer">
	<div class="container">

		<?php if ( $themidev_news_title ) : ?>
			<!-- Newsletter -->
			<div class="footer__news">
				<div class="footer__news-text">
					<h2 class="footer__news-title"><?php echo esc_html( $themidev_news_title ); ?></h2>
					<?php if ( $themidev_news_sub ) : ?>
						<p class="footer__news-sub"><?php echo esc_html( $themidev_news_sub ); ?></p>
					<?php endif; ?>
				</div>

				<form class="footer__news-form" action="<?php echo esc_url( $themidev_news_action ? $themidev_news_action : '#' ); ?>" method="post" novalidate<?php echo $themidev_news_action ? '' : ' data-demo="true"'; ?>>
					<label class="sr-only" for="nl-email"><?php esc_html_e( 'Email address', 'themidev' ); ?></label>
					<input class="footer__news-input" type="email" id="nl-email" name="<?php echo esc_attr( themidev_footer_mod( 'news_field' ) ); ?>" autocomplete="email" placeholder="<?php esc_attr_e( 'Enter your email', 'themidev' ); ?>" required>
					<button type="submit" class="footer__news-btn"><?php esc_html_e( 'Subscribe', 'themidev' ); ?></button>
					<p class="footer__news-msg" aria-live="polite"></p>
				</form>
			</div>
		<?php endif; ?>

		<!-- Columns -->
		<div class="footer__grid">

			<div class="footer__brand">
				<?php themidev_footer_logo(); ?>

				<?php if ( $themidev_about ) : ?>
					<p class="footer__about"><?php echo esc_html( $themidev_about ); ?></p>
				<?php endif; ?>

				<?php
				if ( has_nav_menu( 'footer-social' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer-social',
							'container'      => false,
							'menu_class'     => 'footer__socials',
							'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
							'depth'          => 1,
							'walker'         => new ThemiDev_Footer_Walker( 'footer__social' ),
							'fallback_cb'    => false,
						)
					);
				}
				?>
			</div>

			<?php themidev_footer_menu_column( 'footer-services' ); ?>
			<?php themidev_footer_menu_column( 'footer-explore' ); ?>

			<div class="footer__col">
				<h3 class="footer__heading"><?php echo esc_html( themidev_footer_mod( 'contact_heading' ) ); ?></h3>
				<ul class="footer__links footer__links--contact">
					<?php if ( $themidev_email && is_email( $themidev_email ) ) : ?>
						<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $themidev_email ) ); ?>"><?php echo esc_html( antispambot( $themidev_email ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( $themidev_location ) : ?>
						<li><span><?php echo esc_html( $themidev_location ); ?></span></li>
					<?php endif; ?>
					<?php if ( $themidev_status ) : ?>
						<li><span class="footer__status"><span class="footer__status-dot" aria-hidden="true"></span><?php echo esc_html( $themidev_status ); ?></span></li>
					<?php endif; ?>
				</ul>
			</div>

		</div>

		<!-- Bottom bar -->
		<div class="footer__bottom">
			<p class="footer__copy">
				&copy; <span class="footer__year"><?php echo esc_html( wp_date( 'Y' ) ); ?></span>
				<?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'themidev' ); ?>
			</p>

			<?php
			if ( has_nav_menu( 'footer-legal' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer-legal',
						'container'      => false,
						'menu_class'     => 'footer__legal',
						'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
						'depth'          => 1,
						'walker'         => new ThemiDev_Footer_Walker(),
						'fallback_cb'    => false,
					)
				);
			}
			?>

		</div>

	</div>

	<!-- Floating back to top -->
	<a href="#header" class="footer__top" aria-label="<?php esc_attr_e( 'Back to top', 'themidev' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline></svg>
	</a>

	<!-- Big wordmark -->
	<div class="footer__mark" aria-hidden="true"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></div>
</footer>

<?php wp_footer(); ?>
</body>
</html>