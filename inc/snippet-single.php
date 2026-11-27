<?php
/**
 * Single snippet engine (single-snippet.php):
 * - Default file names per language
 * - Live preview document builder (sandboxed iframe)
 * - Table of contents from H2 headings
 * - "Was this helpful?" votes (AJAX)
 * - Comment markup callback + initials avatars
 * - AdSense slot output with admin-only placeholders
 * - Editor "Tip" block style
 * - Page assets
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default file name for the main code tab.
 *
 * @param string $lang Language slug.
 * @return string
 */
function themidev_snip_default_filename( $lang ) {
	$map = apply_filters(
		'themidev_snip_filenames',
		array(
			'css'        => 'style.css',
			'scss'       => 'style.scss',
			'javascript' => 'script.js',
			'js'         => 'script.js',
			'typescript' => 'script.ts',
			'php'        => 'functions.php',
			'wordpress'  => 'functions.php',
			'html'       => 'index.html',
			'sql'        => 'query.sql',
			'json'       => 'data.json',
		)
	);
	return $map[ $lang ] ?? 'snippet.txt';
}

/**
 * Can this language be rendered in the live preview?
 *
 * @param string $lang Language slug.
 * @return bool
 */
function themidev_snip_is_previewable( $lang ) {
	return in_array( $lang, array( 'html', 'css', 'javascript', 'js' ), true );
}

/**
 * Build the HTML document for the live preview iframe.
 * The iframe is sandboxed (scripts allowed, no same-origin), so snippet code
 * cannot touch the parent page, cookies or the WordPress session.
 *
 * @param string $code      Main snippet code.
 * @param string $lang      Language slug.
 * @param string $demo_html Optional demo markup.
 * @return string
 */
function themidev_snip_preview_doc( $code, $lang, $demo_html = '' ) {
	$base = '*{box-sizing:border-box}body{margin:0;padding:20px;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:#1A1410;background:#fff;line-height:1.5}';

	$style  = '';
	$body   = $demo_html;
	$script = '';

	switch ( $lang ) {
		case 'css':
			$style = str_ireplace( '</style', '<\/style', $code );
			break;
		case 'javascript':
		case 'js':
			$script = '<script>' . str_ireplace( '</script', '<\/script', $code ) . '</script>';
			break;
		case 'html':
			$body = $code . "\n" . $demo_html;
			break;
	}

	$doc = '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
		. '<style>' . $base . '</style><style>' . $style . '</style></head><body>'
		. $body . $script . '</body></html>';

	return apply_filters( 'themidev_snip_preview_doc', $doc, $code, $lang, $demo_html );
}

/**
 * Add ids to H2 headings and return the TOC items.
 *
 * @param string $content Rendered content (modified by reference).
 * @return array List of [ id, label ].
 */
function themidev_snip_toc( &$content ) {
	$items = array();
	$used  = array( 'code' => true, 'comments' => true, 'respond' => true );

	$content = preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		function ( $m ) use ( &$items, &$used ) {
			$attrs = $m[1];
			$label = trim( wp_strip_all_tags( $m[2] ) );
			if ( '' === $label ) {
				return $m[0];
			}

			if ( preg_match( '/\sid=["\']([^"\']+)["\']/i', $attrs, $idm ) ) {
				$id = $idm[1];
			} else {
				$base = sanitize_title( $label );
				$base = $base ? $base : 'section';
				$id   = $base;
				$n    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n++;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}

			$used[ $id ] = true;
			$items[]     = array( $id, $label );

			return '<h2' . $attrs . '>' . $m[2] . '</h2>';
		},
		$content
	);

	return $items;
}

/**
 * Two-letter initials for avatars.
 *
 * @param string $name Name.
 * @return string
 */
function themidev_initials( $name ) {
	$name  = trim( wp_strip_all_tags( (string) $name ) );
	$parts = preg_split( '/\s+/u', $name );
	$first = $parts ? mb_substr( $parts[0], 0, 1 ) : '';
	$last  = count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : mb_substr( $name, 1, 1 );
	$out   = mb_strtoupper( $first . $last );
	return '' !== $out ? $out : '?';
}

/**
 * Output an ad slot in the snippet layout.
 * Admins see a dashed placeholder while the slot is empty (visitors see nothing).
 *
 * @param string $id       Widget area ID.
 * @param string $modifier wide|box.
 * @param string $size     Size hint shown in the placeholder.
 */
function themidev_snip_ad( $id, $modifier, $size ) {
	if ( ! themidev_ads_enabled() ) {
		return;
	}

	if ( is_active_sidebar( $id ) ) {
		echo '<aside class="snip-ad snip-ad--' . esc_attr( $modifier ) . ' is-filled" aria-label="' . esc_attr__( 'Advertisement', 'themidev' ) . '">';
		echo '<span class="snip-ad__label">' . esc_html__( 'Advertisement', 'themidev' ) . '</span>';
		dynamic_sidebar( $id );
		echo '</aside>';
		return;
	}

	if ( current_user_can( 'edit_theme_options' ) ) {
		printf(
			'<a class="snip-ad snip-ad--%1$s" href="%2$s"><span class="snip-ad__label">%3$s</span><span class="snip-ad__size">%4$s</span></a>',
			esc_attr( $modifier ),
			esc_url( admin_url( 'widgets.php' ) ),
			esc_html__( 'Ad slot (visible to admins only) — add a Custom HTML widget', 'themidev' ),
			esc_html( $size )
		);
	}
}

/**
 * AJAX: "Was this helpful?" vote (one per visitor per snippet per day).
 */
function themidev_snip_ajax_vote() {
	// phpcs:disable WordPress.Security.NonceVerification -- public counter, rate limited.
	$post_id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$vote    = isset( $_POST['vote'] ) ? sanitize_key( $_POST['vote'] ) : '';
	// phpcs:enable

	if ( ! $post_id || 'snippet' !== get_post_type( $post_id ) || ! in_array( $vote, array( 'yes', 'no' ), true ) ) {
		wp_send_json_error( null, 400 );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'tdv_' . md5( $ip . '|' . $post_id . '|' . wp_salt( 'nonce' ) );

	if ( ! get_transient( $key ) ) {
		set_transient( $key, 1, DAY_IN_SECONDS );
		$meta  = 'snippet_votes_' . $vote;
		$count = (int) get_post_meta( $post_id, $meta, true );
		update_post_meta( $post_id, $meta, $count + 1 );
	}

	$yes = (int) get_post_meta( $post_id, 'snippet_votes_yes', true );
	$no  = (int) get_post_meta( $post_id, 'snippet_votes_no', true );

	wp_send_json_success(
		array(
			'yes'     => $yes,
			'no'      => $no,
			'percent' => ( $yes + $no ) ? (int) round( $yes / ( $yes + $no ) * 100 ) : 0,
		)
	);
}
add_action( 'wp_ajax_themidev_snip_vote', 'themidev_snip_ajax_vote' );
add_action( 'wp_ajax_nopriv_themidev_snip_vote', 'themidev_snip_ajax_vote' );

/**
 * Comment markup (used by comments-snippet.php via wp_list_comments callback).
 *
 * @param WP_Comment $comment Comment.
 * @param array      $args    Args.
 * @param int        $depth   Depth.
 */
function themidev_snip_comment( $comment, $args, $depth ) {
	$post      = get_post( $comment->comment_post_ID );
	$is_author = $post && (int) $comment->user_id === (int) $post->post_author && (int) $comment->user_id > 0;
	$classes   = 'snip-comments__item' . ( $is_author ? ' snip-comments__item--author' : '' );
	$name      = get_comment_author( $comment );
	$palette   = array( '', ' snip-comments__avatar--alt', ' snip-comments__avatar--alt2' );
	$tone      = $is_author ? ' snip-comments__avatar--author' : $palette[ abs( crc32( $name ) ) % 3 ];
	?>
	<li id="comment-<?php comment_ID(); ?>" <?php comment_class( $classes, $comment ); ?>>
		<div class="snip-comments__body">
			<span class="snip-comments__avatar<?php echo esc_attr( $tone ); ?>" aria-hidden="true"><?php echo esc_html( themidev_initials( $name ) ); ?></span>
			<div class="snip-comments__content">
				<div class="snip-comments__head">
					<span class="snip-comments__name"><?php echo esc_html( $name ); ?></span>
					<?php if ( $is_author ) : ?>
						<span class="snip-comments__badge"><?php esc_html_e( 'Author', 'themidev' ); ?></span>
					<?php endif; ?>
					<a class="snip-comments__date" href="<?php echo esc_url( get_comment_link( $comment ) ); ?>">
						<time datetime="<?php echo esc_attr( get_comment_date( 'c', $comment ) ); ?>"><?php echo esc_html( get_comment_date( 'M j, Y', $comment ) ); ?></time>
					</a>
				</div>

				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p class="snip-comments__pending"><?php esc_html_e( 'Your comment is awaiting moderation.', 'themidev' ); ?></p>
				<?php endif; ?>

				<div class="snip-comments__text"><?php comment_text( $comment ); ?></div>

				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'depth'      => $depth,
							'max_depth'  => $args['max_depth'],
							'reply_text' => __( 'Reply', 'themidev' ),
							'before'     => '<div class="snip-comments__reply">',
							'after'      => '</div>',
						)
					),
					$comment
				);
				?>
			</div>
		</div>
	<?php
	// The closing </li> is added by WordPress (end-callback).
}

/**
 * "Tip" block style for Group and Quote blocks (adds .is-style-snip-tip).
 */
function themidev_snip_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}
	foreach ( array( 'core/group', 'core/quote' ) as $block ) {
		register_block_style(
			$block,
			array(
				'name'  => 'snip-tip',
				'label' => __( 'Tip', 'themidev' ),
			)
		);
	}
}
add_action( 'init', 'themidev_snip_block_styles' );

/**
 * Body classes (shares the Code Library design tokens).
 *
 * @param array $classes Classes.
 * @return array
 */
function themidev_snip_body_class( $classes ) {
	if ( is_singular( 'snippet' ) ) {
		$classes[] = 'page-code-library';
		$classes[] = 'page-snippet';
	}
	return $classes;
}
add_filter( 'body_class', 'themidev_snip_body_class' );

/**
 * Assets for the single snippet view.
 */
function themidev_snip_assets() {
	if ( ! is_singular( 'snippet' ) ) {
		return;
	}

	wp_enqueue_style( 'themidev-font-sora', 'https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&display=swap', array(), null );

	// Design tokens + shared CTA come from code-library.css.
	wp_enqueue_style( 'themidev-code-library', THEMIDEV_URI . '/assets/css/code-library.css', array( 'themidev-main' ), filemtime( THEMIDEV_DIR . '/assets/css/code-library.css' ) );
	wp_enqueue_style( 'themidev-comments', THEMIDEV_URI . '/assets/css/comments.css', array( 'themidev-code-library' ), filemtime( THEMIDEV_DIR . '/assets/css/comments.css' ) );
	wp_enqueue_style( 'themidev-snippet', THEMIDEV_URI . '/assets/css/snippet.css', array( 'themidev-comments' ), filemtime( THEMIDEV_DIR . '/assets/css/snippet.css' ) );

	themidev_register_highlighter();

	wp_enqueue_script(
		'themidev-snippet',
		THEMIDEV_URI . '/assets/js/snippet.js',
		array( 'themidev-highlight' ),
		filemtime( THEMIDEV_DIR . '/assets/js/snippet.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'themidev-snippet',
		'themidevSnip',
		array(
			'ajax'  => admin_url( 'admin-ajax.php' ),
			'id'    => get_queried_object_id(),
			'url'   => get_permalink( get_queried_object_id() ),
			'title' => get_the_title( get_queried_object_id() ),
			'i18n'  => array(
				'copy'       => __( 'Copy', 'themidev' ),
				'copied'     => __( 'Copied!', 'themidev' ),
				'copyFail'   => __( 'Copy failed', 'themidev' ),
				'linkCopied' => __( 'Link copied!', 'themidev' ),
				'thanksYes'  => __( 'Thanks for the feedback! 🎉', 'themidev' ),
				'thanksNo'   => __( 'Thanks! Tell me what was missing in the comments below.', 'themidev' ),
				/* translators: %d: percent */
				'percent'    => __( '%d% of developers found this helpful.', 'themidev' ),
				'shared'     => __( 'Shared!', 'themidev' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'themidev_snip_assets', 20 );
