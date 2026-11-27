<?php
/**
 * Blog post card.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card card--post' ); ?>>
	<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'themidev-card', array( 'class' => 'card__img', 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="card__placeholder"><?php echo themidev_icon( 'code', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		<?php endif; ?>
	</a>
	<div class="card__body">
		<div class="card__badges"><?php themidev_category_badge(); ?></div>
		<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<div class="card__footer">
			<time class="card__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<span class="card__read">
				<?php
				/* translators: %d: minutes */
				printf( esc_html__( '%d min read', 'themidev' ), (int) themidev_reading_time() );
				?>
			</span>
		</div>
	</div>
</article>
