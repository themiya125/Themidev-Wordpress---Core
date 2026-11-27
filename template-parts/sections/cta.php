<?php
/**
 * Call-to-action band (homepage, single project).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_cta_url = themidev_mod( 'themidev_cta_btn_url' );
?>
<section class="cta" id="contact">
	<div class="container">
		<div class="cta__box">
			<div class="cta__text">
				<h2 class="cta__title"><?php echo esc_html( themidev_mod( 'themidev_cta_title' ) ); ?></h2>
				<p class="cta__desc"><?php echo esc_html( themidev_mod( 'themidev_cta_text' ) ); ?></p>
			</div>
			<?php if ( $themidev_cta_url ) : ?>
				<a class="btn btn--light" href="<?php echo esc_url( $themidev_cta_url ); ?>"><?php echo esc_html( themidev_mod( 'themidev_cta_btn_label' ) ); ?> <?php echo themidev_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
