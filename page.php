<?php
/**
 * Default page.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, array( 'title' => get_the_title() ) );
	?>
	<section class="section page-content">
		<div class="container page-content__inner">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="page-content__thumb"><?php the_post_thumbnail( 'themidev-hero' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
