<?php
/**
 * Comments.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments__title">
			<?php
			$themidev_count = get_comments_number();
			/* translators: %s: comment count */
			printf( esc_html( _n( '%s comment', '%s comments', $themidev_count, 'themidev' ) ), esc_html( number_format_i18n( $themidev_count ) ) );
			?>
		</h2>
		<ol class="comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
		<?php if ( ! comments_open() ) : ?>
			<p class="comments__closed"><?php esc_html_e( 'Comments are closed.', 'themidev' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'         => 'comments__form',
			'title_reply'        => __( 'Leave a comment', 'themidev' ),
			'title_reply_before' => '<h3 id="reply-title" class="comments__reply-title">',
			'title_reply_after'  => '</h3>',
			'class_submit'       => 'btn btn--primary',
		)
	);
	?>
</section>
