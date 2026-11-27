<?php
/**
 * Code snippet card.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_level    = themidev_meta( 'snippet_difficulty' );
$themidev_featured = (bool) themidev_meta( 'snippet_featured' );
$themidev_langs    = taxonomy_exists( 'snippet_language' ) ? get_the_terms( get_the_ID(), 'snippet_language' ) : false;
$themidev_lang     = ( $themidev_langs && ! is_wp_error( $themidev_langs ) ) ? $themidev_langs[0] : null;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card card--snippet' . ( $themidev_featured ? ' is-featured' : '' ) ); ?>>
	<div class="card__body">
		<div class="card__top">
			<span class="card__icon card__icon--<?php echo esc_attr( $themidev_lang ? $themidev_lang->slug : 'code' ); ?>" aria-hidden="true">
				<?php echo themidev_icon( 'code', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</span>
			<?php if ( $themidev_featured ) : ?>
				<span class="badge badge--featured"><?php echo themidev_icon( 'star', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Featured', 'themidev' ); ?></span>
			<?php endif; ?>
		</div>
		<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<div class="card__footer">
			<div class="card__badges">
				<?php themidev_term_badges( 'snippet_language', 'lang', 2 ); ?>
			</div>
			<?php if ( $themidev_level ) : ?>
				<span class="level level--<?php echo esc_attr( sanitize_html_class( $themidev_level ) ); ?>"><?php echo esc_html( ucfirst( $themidev_level ) ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</article>
