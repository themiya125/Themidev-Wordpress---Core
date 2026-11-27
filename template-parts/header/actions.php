<?php
/**
 * Header: search + call buttons. Place inside <div class="header__actions">, before the "Let's talk" button.
 *
 *     <?php get_template_part( 'template-parts/header/actions' ); ?>
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_phone = themidev_phone();
?>
<button type="button" class="header__icon-btn header__search-btn" aria-label="<?php esc_attr_e( 'Search', 'themidev' ); ?>" aria-controls="header-search" aria-expanded="false" aria-haspopup="dialog">
	<?php echo themidev_header_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
</button>

<?php if ( $themidev_phone['tel'] ) : ?>
	<?php /* translators: %s: phone number */ ?>
	<a href="<?php echo esc_url( 'tel:' . $themidev_phone['tel'] ); ?>" class="header__icon-btn header__call" aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'themidev' ), $themidev_phone['display'] ) ); ?>" data-number="<?php echo esc_attr( $themidev_phone['display'] ); ?>">
		<?php echo themidev_header_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		<span class="header__call-text" aria-hidden="true">
			<span class="header__call-label"><?php esc_html_e( 'Call me', 'themidev' ); ?></span>
			<span class="header__call-num"><?php echo esc_html( $themidev_phone['display'] ); ?></span>
		</span>
	</a>
<?php endif; ?>
