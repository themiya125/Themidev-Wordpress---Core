<?php
/**
 * Portfolio project card (Portfolio archive; reusable on the homepage).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_id     = get_the_ID();
$themidev_types  = themidev_pf_types( $themidev_id );
$themidev_year   = (string) get_post_meta( $themidev_id, 'project_year', true );
$themidev_result = (string) get_post_meta( $themidev_id, 'project_result', true );
$themidev_tech   = array_slice( themidev_pf_list( get_post_meta( $themidev_id, 'project_tech', true ) ), 0, 3 );
$themidev_title  = get_the_title();

$themidev_meta = array();
if ( $themidev_types ) {
	$themidev_meta[] = $themidev_types[0]->name;
}
if ( $themidev_year ) {
	$themidev_meta[] = $themidev_year;
}
?>
<div class="work__col" data-category="<?php echo esc_attr( implode( ' ', wp_list_pluck( $themidev_types, 'slug' ) ) ); ?>">
	<article id="project-<?php echo esc_attr( $themidev_id ); ?>" <?php post_class( 'work__item' ); ?>>
		<a href="<?php the_permalink(); ?>" class="work__link" aria-label="<?php /* translators: %s: project title */ echo esc_attr( sprintf( __( 'View case study: %s', 'themidev' ), $themidev_title ) ); ?>">
			<div class="work__media" style="--tint: <?php echo esc_attr( themidev_pf_tint( $themidev_id ) ); ?>">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'class' => 'work__img', 'loading' => 'lazy', 'sizes' => '(max-width: 720px) 100vw, 620px' ) ); ?>
				<?php else : ?>
					<span class="work__placeholder" aria-hidden="true"><?php echo esc_html( mb_substr( $themidev_title, 0, 1 ) ); ?></span>
				<?php endif; ?>
				<span class="work__view" aria-hidden="true"><?php esc_html_e( 'View case study', 'themidev' ); ?></span>
			</div>
			<div class="work__body">
				<div class="work__info">
					<?php if ( $themidev_meta ) : ?>
						<span class="work__meta"><?php echo implode( ' <i aria-hidden="true">&bull;</i> ', array_map( 'esc_html', $themidev_meta ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped parts. ?></span>
					<?php endif; ?>
					<h3 class="work__title"><?php echo esc_html( $themidev_title ); ?></h3>
				</div>
				<span class="work__arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span>
			</div>
			<?php if ( $themidev_result ) : ?>
				<p class="work__result"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg><span><?php echo esc_html( $themidev_result ); ?></span></p>
			<?php endif; ?>
			<?php if ( $themidev_tech ) : ?>
				<ul class="work__tags">
					<?php foreach ( $themidev_tech as $themidev_t ) : ?>
						<li class="work__tag"><?php echo esc_html( $themidev_t ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</a>
	</article>
</div>
