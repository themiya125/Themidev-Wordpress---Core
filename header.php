<?php
/**
 * Site header.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

// Load the menu walker (safe even if functions.php already loads it).
if ( ! class_exists( 'ThemiDev_Header_Walker' ) ) {
	require_once get_template_directory() . '/inc/class-themidev-header-walker.php';
}
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main">Skip to content</a>

<!-- ============================================
     01. HEADER
     ============================================ -->
<header class="header" id="header">
	<div class="container">
		<div class="header__inner">

			<!-- Logo (text only) -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header__logo" aria-label="ThemiDev - Home">
				Themi<span>Dev</span>
			</a>

			<!-- Navigation (desktop pill / mobile dropdown card) -->
			<nav class="header__nav" id="header-nav" aria-label="Main navigation">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'header__menu',
						'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
						'depth'          => 1,
						'walker'         => new ThemiDev_Header_Walker(),
						'fallback_cb'    => false,
					)
				);
				?>

				<!-- Mobile-only extras -->
				<div class="header__nav-bottom">
					<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="header__nav-cta">Start a project</a>

					<div class="header__nav-meta">
						<a href="mailto:hello@themidev.com" class="header__email">hello@themidev.com</a>
						<ul class="header__socials">
							<li><a href="#" class="header__social">GitHub</a></li>
							<li><a href="#" class="header__social">LinkedIn</a></li>
							<li><a href="#" class="header__social">CodePen</a></li>
							<li><a href="#" class="header__social">YouTube</a></li>
						</ul>
					</div>
				</div>
			</nav>

			<!-- Actions -->
			<div class="header__actions">
				<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="header__cta">
					Let's talk
					<span class="header__cta-arrow" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
					</span>
				</a>

				<button class="header__toggle" type="button" aria-controls="header-nav" aria-expanded="false" aria-label="Open menu">
					<span></span>
					<span></span>
				</button>
			</div>

		</div>
	</div>

	<div class="header__overlay" aria-hidden="true"></div>
</header>

<main id="main" class="site-main">