<?php
/**
 * Homepage: latest portfolio projects.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( ! themidev_has_type( 'project' ) ) {
	return;
}

$themidev_projects = new WP_Query(
	array(
		'post_type'           => 'project',
		'posts_per_page'      => 3,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	)
);

if ( ! $themidev_projects->have_posts() ) {
	return;
}
?>
<section class="projects section section--alt" id="portfolio">
	<div class="container">
		<?php themidev_section_head( __( 'Portfolio', 'themidev' ), __( 'Recent projects', 'themidev' ), __( 'A selection of websites and tools I have built for clients.', 'themidev' ), get_post_type_archive_link( 'project' ), __( 'All projects', 'themidev' ) ); ?>
		<div class="grid grid--3">
			<?php
			while ( $themidev_projects->have_posts() ) :
				$themidev_projects->the_post();
				echo '<div class="grid__col">';
				get_template_part( 'template-parts/cards/card', 'project' );
				echo '</div>';
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
