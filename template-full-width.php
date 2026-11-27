<?php
/**
 * Template Name: Full Width (no header banner)
 * Template Post Type: page
 *
 * For landing pages built with blocks.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="entry-content entry-content--full">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
