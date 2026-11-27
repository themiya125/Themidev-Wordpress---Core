<?php
/**
 * Homepage stats strip.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="stats">
	<div class="container stats__inner">
		<ul class="stats__list">
			<?php for ( $themidev_i = 1; $themidev_i <= 4; $themidev_i++ ) : ?>
				<?php
				$themidev_num = themidev_mod( "themidev_stat{$themidev_i}_number" );
				if ( ! $themidev_num ) {
					continue;
				}
				?>
				<li class="stats__item">
					<span class="stats__number"><?php echo esc_html( $themidev_num ); ?></span>
					<span class="stats__label"><?php echo esc_html( themidev_mod( "themidev_stat{$themidev_i}_label" ) ); ?></span>
				</li>
			<?php endfor; ?>
		</ul>
	</div>
</section>
