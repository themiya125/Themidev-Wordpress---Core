<?php
/**
 * Mobile menu: call button. Place inside <div class="header__nav-bottom">, after the "Start a project" link.
 *
 *     <?php get_template_part( 'template-parts/header/nav-call' ); ?>
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_phone = themidev_phone();
if ( ! $themidev_phone['tel'] ) {
	return;
}
?>
<a href="<?php echo esc_url( 'tel:' . $themidev_phone['tel'] ); ?>" class="header__nav-call">
	<span class="header__nav-call-icon" aria-hidden="true"><?php echo themidev_header_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
	<?php
	/* translators: %s: phone number */
	echo esc_html( sprintf( __( 'Call %s', 'themidev' ), $themidev_phone['display'] ) );
	?>
</a>
