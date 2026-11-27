<?php
/**
 * Search results (posts, snippets, projects).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

global $wp_query;

get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow' => __( 'Search', 'themidev' ),
		/* translators: %s: search query */
		'title'   => sprintf( __( 'Results for “%s”', 'themidev' ), get_search_query() ),
		/* translators: %d: number of results */
		'text'    => sprintf( _n( '%d result found', '%d results found', (int) $wp_query->found_posts, 'themidev' ), (int) $wp_query->found_posts ),
	)
);
?>
<section class="section search-results">
	<div class="container">
		<div class="search-results__form"><?php get_search_form(); ?></div>
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					$themidev_type = in_array( get_post_type(), array( 'snippet', 'project' ), true ) ? get_post_type() : 'post';
					echo '<div class="grid__col">';
					get_template_part( 'template-parts/cards/card', $themidev_type );
					echo '</div>';
				endwhile;
				?>
			</div>
			<?php themidev_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
