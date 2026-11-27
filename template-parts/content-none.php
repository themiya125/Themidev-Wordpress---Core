<?php
/**
 * Empty state.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="empty-state">
	<span class="empty-state__icon" aria-hidden="true"><?php echo themidev_icon( 'search', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<h2 class="empty-state__title"><?php esc_html_e( 'Nothing found', 'themidev' ); ?></h2>
	<p class="empty-state__text">
		<?php
		if ( is_search() ) {
			esc_html_e( 'No results matched your search. Try different keywords.', 'themidev' );
		} else {
			esc_html_e( 'There is nothing here yet. Check back soon.', 'themidev' );
		}
		?>
	</p>
	<?php get_search_form(); ?>
</div>
