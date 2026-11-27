<?php
/**
 * Tutorial card (blog listing).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_cat     = themidev_blog_primary_cat();
$themidev_minutes = themidev_reading_time();
$themidev_author  = get_the_author();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'posts__card' ); ?>>
	<a href="<?php the_permalink(); ?>" class="posts__card-media" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'themidev-card', array( 'class' => 'posts__card-img', 'loading' => 'lazy', 'alt' => '' ) ); ?>
		<?php else : ?>
			<span class="posts__card-placeholder"><span><?php echo esc_html( $themidev_cat ? mb_substr( $themidev_cat->name, 0, 1 ) : '#' ); ?></span></span>
		<?php endif; ?>
		<?php if ( $themidev_cat ) : ?>
			<span class="posts__card-cat"><?php echo esc_html( $themidev_cat->name ); ?></span>
		<?php endif; ?>
	</a>
	<div class="posts__card-body">
		<p class="posts__meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
			<i aria-hidden="true">&bull;</i>
			<?php
			/* translators: %d: minutes */
			printf( esc_html__( '%d min read', 'themidev' ), (int) $themidev_minutes );
			?>
		</p>
		<h3 class="posts__card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="posts__card-text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '…' ) ); ?></p>
		<div class="posts__card-foot">
			<span class="posts__author">
				<span class="posts__avatar" aria-hidden="true"><?php echo esc_html( themidev_initials( $themidev_author ) ); ?></span>
				<?php echo esc_html( $themidev_author ); ?>
			</span>
			<span class="posts__read"><?php esc_html_e( 'Read', 'themidev' ); ?> <span aria-hidden="true">&rarr;</span></span>
		</div>
	</div>
</article>
