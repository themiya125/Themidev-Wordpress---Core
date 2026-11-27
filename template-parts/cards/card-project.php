<?php
/**
 * Portfolio project card.
 *
 * Expected meta from ThemiDev Core: project_client, project_url, project_tech (comma list), project_year.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_tech = array_filter( array_map( 'trim', explode( ',', (string) themidev_meta( 'project_tech' ) ) ) );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card card--project' ); ?>>
	<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'themidev-card', array( 'class' => 'card__img', 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="card__placeholder"><?php echo themidev_icon( 'layers', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		<?php endif; ?>
		<span class="card__overlay"><?php esc_html_e( 'View case study', 'themidev' ); ?> <?php echo themidev_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	</a>
	<div class="card__body">
		<div class="card__badges"><?php themidev_term_badges( 'project_type', 'type', 2 ); ?></div>
		<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php if ( $themidev_tech ) : ?>
			<ul class="card__tech">
				<?php foreach ( array_slice( $themidev_tech, 0, 4 ) as $themidev_t ) : ?>
					<li class="card__tech-item"><?php echo esc_html( $themidev_t ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</article>
