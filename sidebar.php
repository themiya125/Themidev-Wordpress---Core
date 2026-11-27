<?php
/**
 * Blog sidebar (ad slot + widgets).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_sidebar_ad = themidev_get_ad_slot( 'ad-sidebar' );

if ( ! is_active_sidebar( 'sidebar-blog' ) && '' === $themidev_sidebar_ad ) {
	return;
}
?>
<aside class="blog-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'themidev' ); ?>">
	<?php dynamic_sidebar( 'sidebar-blog' ); ?>
	<?php echo $themidev_sidebar_ad; // phpcs:ignore WordPress.Security.EscapeOutput ?>
</aside>
