<?php
/**
 * Code Library card: info + live code preview with copy button.
 * Used by archive-snippet.php and the Code Library AJAX endpoint.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_id       = get_the_ID();
$themidev_code     = (string) get_post_meta( $themidev_id, 'snippet_code', true );
$themidev_level    = (string) get_post_meta( $themidev_id, 'snippet_difficulty', true );
$themidev_featured = (bool) get_post_meta( $themidev_id, 'snippet_featured', true );
$themidev_copies   = (int) get_post_meta( $themidev_id, THEMIDEV_COPIES_KEY, true );
$themidev_levels   = themidev_clib_levels();

$themidev_langs = get_the_terms( $themidev_id, 'snippet_language' );
$themidev_lang  = ( $themidev_langs && ! is_wp_error( $themidev_langs ) ) ? $themidev_langs[0] : null;
$themidev_cats  = get_the_terms( $themidev_id, 'snippet_category' );
$themidev_cats  = ( $themidev_cats && ! is_wp_error( $themidev_cats ) ) ? $themidev_cats : array();

$themidev_lines     = '' === trim( $themidev_code ) ? 0 : substr_count( rtrim( $themidev_code ), "\n" ) + 1;
$themidev_lang_slug = $themidev_lang ? $themidev_lang->slug : 'code';
$themidev_title     = get_the_title();

$themidev_classes = 'clib__card' . ( $themidev_featured ? ' clib__card--featured' : '' );
?>
<article id="snippet-<?php echo esc_attr( $themidev_id ); ?>" class="<?php echo esc_attr( $themidev_classes ); ?>" data-id="<?php echo esc_attr( $themidev_id ); ?>" style="--lang: <?php echo esc_attr( themidev_clib_lang_color( $themidev_lang_slug ) ); ?>">
	<div class="clib__card-info">
		<div class="clib__card-top">
			<?php if ( $themidev_lang ) : ?>
				<a class="clib__lang" href="<?php echo esc_url( get_term_link( $themidev_lang ) ); ?>"><?php echo esc_html( $themidev_lang->name ); ?></a>
			<?php endif; ?>
			<?php if ( $themidev_level && isset( $themidev_levels[ $themidev_level ] ) ) : ?>
				<span class="clib__level clib__level--<?php echo esc_attr( $themidev_level ); ?>"><?php echo esc_html( $themidev_levels[ $themidev_level ] ); ?></span>
			<?php endif; ?>
			<?php if ( $themidev_featured ) : ?>
				<span class="clib__featured"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg><?php esc_html_e( 'Featured', 'themidev' ); ?></span>
			<?php endif; ?>
		</div>

		<h3 class="clib__card-title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( $themidev_title ); ?></a></h3>

		<?php if ( has_excerpt() || get_the_content() ) : ?>
			<p class="clib__card-text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
		<?php endif; ?>

		<?php if ( $themidev_cats ) : ?>
			<ul class="clib__tags">
				<?php foreach ( array_slice( $themidev_cats, 0, 3 ) as $themidev_cat ) : ?>
					<li class="clib__tags-item"><a href="<?php echo esc_url( get_term_link( $themidev_cat ) ); ?>"><?php echo esc_html( $themidev_cat->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<div class="clib__code-wrap">
		<?php if ( $themidev_lines ) : ?>
			<div class="clib__code">
				<div class="clib__code-bar">
					<span class="clib__code-dots" aria-hidden="true"><i></i><i></i><i></i></span>
					<span class="clib__code-lang">
						<?php
						echo esc_html( strtolower( $themidev_lang ? $themidev_lang->name : __( 'code', 'themidev' ) ) );
						echo ' &middot; ';
						/* translators: %d: number of lines */
						echo esc_html( sprintf( _n( '%d line', '%d lines', $themidev_lines, 'themidev' ), $themidev_lines ) );
						?>
					</span>
					<button type="button" class="clib__copy" aria-label="<?php /* translators: %s: snippet title */ echo esc_attr( sprintf( __( 'Copy code: %s', 'themidev' ), $themidev_title ) ); ?>">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
						<span class="clib__copy-text"><?php esc_html_e( 'Copy', 'themidev' ); ?></span>
					</button>
				</div>
				<pre class="clib__pre"><code class="clib__src" data-lang="<?php echo esc_attr( $themidev_lang_slug ); ?>"><?php echo esc_html( rtrim( $themidev_code ) ); ?></code></pre>
				<button type="button" class="clib__expand" hidden aria-expanded="false"><?php esc_html_e( 'Show full code', 'themidev' ); ?></button>
			</div>
		<?php else : ?>
			<a class="clib__code clib__code--empty" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View snippet', 'themidev' ); ?> &rarr;</a>
		<?php endif; ?>

		<div class="clib__card-foot">
			<span class="clib__meta"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time></span>
			<span class="clib__meta clib__meta--copies">
				<?php
				printf(
					/* translators: %s: copy count */
					esc_html( _n( '%s copy', '%s copies', $themidev_copies, 'themidev' ) ),
					'<span class="clib__copies">' . esc_html( themidev_clib_format_count( $themidev_copies ) ) . '</span>'
				);
				?>
			</span>
		</div>
	</div>
</article>
