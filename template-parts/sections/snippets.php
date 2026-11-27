<?php
/**
 * Homepage: code library highlights (featured first) + language chips.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( ! themidev_has_type( 'snippet' ) ) {
	return;
}

$themidev_snippets = new WP_Query(
	array(
		'post_type'      => 'snippet',
		'posts_per_page' => 6,
		'no_found_rows'  => true,
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			'relation'      => 'OR',
			'featured_flag' => array(
				'key'     => 'snippet_featured',
				'compare' => 'EXISTS',
			),
			'no_flag'       => array(
				'key'     => 'snippet_featured',
				'compare' => 'NOT EXISTS',
			),
		),
		'orderby'        => array(
			'featured_flag' => 'DESC',
			'date'          => 'DESC',
		),
	)
);

if ( ! $themidev_snippets->have_posts() ) {
	return;
}

$themidev_languages = taxonomy_exists( 'snippet_language' )
	? get_terms(
		array(
			'taxonomy'   => 'snippet_language',
			'hide_empty' => true,
			'number'     => 10,
			'orderby'    => 'count',
			'order'      => 'DESC',
		)
	)
	: array();
?>
<section class="snippets section" id="code-library">
	<div class="container">
		<?php themidev_section_head( __( 'Code Library', 'themidev' ), __( 'Copy-ready code snippets', 'themidev' ), __( 'Tested snippets for WordPress, PHP, JavaScript and CSS — free to use in your projects.', 'themidev' ), get_post_type_archive_link( 'snippet' ), __( 'Browse library', 'themidev' ) ); ?>

		<?php if ( ! empty( $themidev_languages ) && ! is_wp_error( $themidev_languages ) ) : ?>
			<ul class="snippets__langs">
				<?php foreach ( $themidev_languages as $themidev_lang ) : ?>
					<li class="snippets__lang">
						<a class="chip" href="<?php echo esc_url( get_term_link( $themidev_lang ) ); ?>">
							<?php echo esc_html( $themidev_lang->name ); ?>
							<span class="chip__count"><?php echo esc_html( number_format_i18n( $themidev_lang->count ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="grid grid--3">
			<?php
			while ( $themidev_snippets->have_posts() ) :
				$themidev_snippets->the_post();
				echo '<div class="grid__col">';
				get_template_part( 'template-parts/cards/card', 'snippet' );
				echo '</div>';
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
