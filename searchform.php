<?php
/**
 * Search form.
 *
 * Pass args['post_type'] to limit results (e.g. 'snippet').
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_form_id   = wp_unique_id( 'search-' );
$themidev_post_type = isset( $args['post_type'] ) ? sanitize_key( $args['post_type'] ) : '';
$themidev_holder    = isset( $args['placeholder'] ) ? $args['placeholder'] : __( 'Search tutorials, snippets…', 'themidev' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $themidev_form_id ); ?>"><?php esc_html_e( 'Search for:', 'themidev' ); ?></label>
	<span class="search-form__icon" aria-hidden="true"><?php echo themidev_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<input type="search" id="<?php echo esc_attr( $themidev_form_id ); ?>" class="search-form__input" placeholder="<?php echo esc_attr( $themidev_holder ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<?php if ( $themidev_post_type ) : ?>
		<input type="hidden" name="post_type" value="<?php echo esc_attr( $themidev_post_type ); ?>">
	<?php endif; ?>
	<button type="submit" class="search-form__btn"><?php esc_html_e( 'Search', 'themidev' ); ?></button>
</form>
