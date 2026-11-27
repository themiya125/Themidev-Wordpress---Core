<?php
/**
 * 404 page.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="error-404 section">
	<div class="container error-404__inner">
		<span class="error-404__code">404</span>
		<h1 class="error-404__title"><?php esc_html_e( 'Page not found', 'themidev' ); ?></h1>
		<p class="error-404__text"><?php esc_html_e( 'The page you are looking for has moved or no longer exists.', 'themidev' ); ?></p>
		<div class="error-404__search"><?php get_search_form(); ?></div>
		<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'themidev' ); ?></a>
	</div>
</section>
<?php
get_footer();
