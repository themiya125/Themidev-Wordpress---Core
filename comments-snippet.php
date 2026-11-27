<?php
/**
 * Comments for single snippets and posts (loaded via comments_template( '/comments-snippet.php' )).
 * Uses native WordPress comments: threading, moderation, cookies consent, reply links.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$themidev_count   = (int) get_comments_number();
$themidev_is_snip = 'snippet' === get_post_type();
?>
<div class="snip-comments" id="comments">
	<h2 class="snip-comments__title">
		<?php
		printf(
			/* translators: %s: comment count */
			esc_html( _n( '%s Comment', '%s Comments', $themidev_count, 'themidev' ) ),
			'<span class="snip-comment-count">' . esc_html( number_format_i18n( $themidev_count ) ) . '</span>'
		);
		?>
	</h2>

	<?php if ( have_comments() ) : ?>
		<ol class="snip-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'callback'    => 'themidev_snip_comment',
					'short_ping'  => true,
					'avatar_size' => 0,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'class' => 'snip-comments__nav',
			)
		);
		?>
	<?php elseif ( comments_open() ) : ?>
		<p class="snip-comments__empty"><?php echo $themidev_is_snip ? esc_html__( 'No comments yet. Ask a question or share how you used this snippet!', 'themidev' ) : esc_html__( 'No comments yet. Be the first to ask a question or share a tip!', 'themidev' ); ?></p>
	<?php endif; ?>

	<?php if ( ! comments_open() && $themidev_count ) : ?>
		<p class="snip-comments__closed"><?php esc_html_e( 'Comments are closed.', 'themidev' ); ?></p>
	<?php endif; ?>

	<?php
	$themidev_commenter = wp_get_current_commenter();
	$themidev_req       = (bool) get_option( 'require_name_email' );
	$themidev_star      = $themidev_req ? ' <span aria-hidden="true">*</span>' : '';
	$themidev_req_attr  = $themidev_req ? ' required' : '';
	$themidev_consent   = empty( $themidev_commenter['comment_author_email'] ) ? '' : ' checked';

	comment_form(
		array(
			'class_container'      => 'snip-comments__respond',
			'class_form'           => 'snip-comments__form',
			'title_reply'          => __( 'Leave a comment', 'themidev' ),
			/* translators: %s: author name */
			'title_reply_to'       => __( 'Replying to %s', 'themidev' ),
			'title_reply_before'   => '<h3 id="reply-title" class="snip-comments__form-title">',
			'title_reply_after'    => '</h3>',
			'cancel_reply_before'  => ' <span class="snip-comments__cancel">',
			'cancel_reply_after'   => '</span>',
			'cancel_reply_link'    => __( 'Cancel reply', 'themidev' ),
			'comment_notes_before' => '<p class="snip-comments__note">' . esc_html__( 'Your email address will not be published.', 'themidev' ) . ( $themidev_req ? ' ' . esc_html__( 'Required fields are marked *', 'themidev' ) : '' ) . '</p>',
			'logged_in_as'         => '<p class="snip-comments__note">' . sprintf(
				/* translators: 1: user name, 2: logout URL */
				__( 'Logged in as <strong>%1$s</strong>. <a href="%2$s">Log out?</a>', 'themidev' ),
				esc_html( wp_get_current_user()->display_name ),
				esc_url( wp_logout_url( get_permalink() ) )
			) . '</p>',
			'comment_field'        => '<div class="snip-comments__field"><label class="snip-comments__label" for="comment">' . esc_html__( 'Comment', 'themidev' ) . ' <span aria-hidden="true">*</span></label><textarea class="snip-comments__input snip-comments__textarea" id="comment" name="comment" rows="5" maxlength="65525" placeholder="' . ( $themidev_is_snip ? esc_attr__( 'Share your thoughts, a question or an improvement...', 'themidev' ) : esc_attr__( 'Share your thoughts or ask a question about this tutorial...', 'themidev' ) ) . '" required></textarea></div>',
			'fields'               => array(
				'author'  => '<div class="snip-comments__row"><div class="snip-comments__field"><label class="snip-comments__label" for="author">' . esc_html__( 'Name', 'themidev' ) . $themidev_star . '</label><input class="snip-comments__input" type="text" id="author" name="author" autocomplete="name" maxlength="245" value="' . esc_attr( $themidev_commenter['comment_author'] ) . '"' . $themidev_req_attr . '></div>',
				'email'   => '<div class="snip-comments__field"><label class="snip-comments__label" for="email">' . esc_html__( 'Email', 'themidev' ) . $themidev_star . '</label><input class="snip-comments__input" type="email" id="email" name="email" autocomplete="email" maxlength="100" value="' . esc_attr( $themidev_commenter['comment_author_email'] ) . '"' . $themidev_req_attr . '></div></div>',
				'url'     => '',
				'cookies' => get_option( 'show_comments_cookies_opt_in' )
					? '<label class="snip-comments__check" for="wp-comment-cookies-consent"><input type="checkbox" id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" value="yes"' . $themidev_consent . '><span class="snip-comments__check-box"></span>' . esc_html__( 'Save my name and email in this browser for the next time I comment.', 'themidev' ) . '</label>'
					: '',
			),
			'submit_button'        => '<button type="submit" id="%2$s" class="%3$s">%4$s <span class="snip-comments__submit-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span></button>',
			'class_submit'         => 'snip-comments__submit',
			'label_submit'         => __( 'Post comment', 'themidev' ),
			'submit_field'         => '<div class="snip-comments__actions">%1$s %2$s</div>',
		)
	);
	?>
</div>
