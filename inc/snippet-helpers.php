<?php
/**
 * Snippet helpers: get a snippet's code and turn it into highlighted HTML.
 *
 * Loaded automatically by template parts that need it (require_once), so you
 * don't have to add anything to functions.php. You can also load it there.
 *
 * Where the code comes from (first match wins):
 *   1. Post meta `_themidev_snippet_code` (ThemiDev plugin) or `snippet_code`
 *      (existing setups / ACF-style field). Change the list with `themidev_snippet_code_meta_keys`.
 *   2. The first code block in the post content (core "Code" block or <pre><code>).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'themidev_get_first_meta' ) ) {
	/**
	 * First non-empty value from a list of meta keys.
	 * Lets the theme work with both the ThemiDev plugin keys and older field names.
	 *
	 * @param int          $post_id Post ID.
	 * @param string|array $keys    Meta key or list of keys, checked in order.
	 * @return string
	 */
	function themidev_get_first_meta( $post_id, $keys ) {
		foreach ( (array) $keys as $key ) {
			$value = get_post_meta( $post_id, $key, true );
			if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
				return (string) $value;
			}
		}
		return '';
	}
}

if ( ! function_exists( 'themidev_get_snippet_code' ) ) {
	/**
	 * Raw (unescaped) code for a snippet post.
	 *
	 * @param int $post_id Snippet post ID.
	 * @return string
	 */
	function themidev_get_snippet_code( $post_id ) {
		$keys = (array) apply_filters( 'themidev_snippet_code_meta_keys', array( '_themidev_snippet_code', 'snippet_code' ) );
		$code = themidev_get_first_meta( $post_id, $keys );

		if ( '' === trim( $code ) ) {
			$content = (string) get_post_field( 'post_content', $post_id );
			if ( preg_match( '#<pre[^>]*>\s*<code[^>]*>(.*?)</code>\s*</pre>#is', $content, $m ) ) {
				// Code blocks store escaped HTML; turn it back into plain code.
				$code = html_entity_decode( wp_strip_all_tags( $m[1] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			}
		}

		// Normalise line endings and trim blank lines at the start/end.
		$code = str_replace( array( "\r\n", "\r" ), "\n", $code );
		$code = preg_replace( '/^\s*\n|\n\s*$/', '', $code );

		return (string) apply_filters( 'themidev_snippet_code', $code, $post_id );
	}
}

if ( ! function_exists( 'themidev_snippet_lang_key' ) ) {
	/**
	 * Map a language term slug to a highlighter / badge key: css, js, php, html or plain.
	 *
	 * @param string $slug Term slug from the snippet_language taxonomy.
	 * @return string
	 */
	function themidev_snippet_lang_key( $slug ) {
		$map = apply_filters(
			'themidev_snippet_lang_map',
			array(
				'css'           => 'css',
				'scss'          => 'css',
				'sass'          => 'css',
				'js'            => 'js',
				'javascript'    => 'js',
				'jquery'        => 'js',
				'typescript'    => 'js',
				'php'           => 'php',
				'wordpress'     => 'php',
				'php-wordpress' => 'php',
				'html'          => 'html',
			)
		);
		$slug = sanitize_key( $slug );
		return isset( $map[ $slug ] ) ? $map[ $slug ] : 'plain';
	}
}

if ( ! function_exists( 'themidev_highlight_code' ) ) {
	/**
	 * Lightweight syntax highlighter. Returns safe HTML (every piece is escaped).
	 *
	 * Token classes (styled in style.css): tk-com, tk-str, tk-kw, tk-fn, tk-num,
	 * tk-op, tk-sel, tk-prop, tk-tag, tk-attr.
	 *
	 * @param string $code Raw code.
	 * @param string $lang css | js | php | html | plain.
	 * @return string
	 */
	function themidev_highlight_code( $code, $lang ) {
		$escape = function ( $text ) {
			return htmlspecialchars( $text, ENT_NOQUOTES, 'UTF-8' );
		};

		if ( 'html' === $lang ) {
			$patterns = array(
				'com'  => '<!--[\s\S]*?-->',
				'str'  => '"[^"]*"',
				'tag'  => '<\/?[a-zA-Z][\w-]*|\/?>',
				'attr' => '\b[a-z-]+(?==)|\b(?:required|readonly|disabled)\b',
			);
		} elseif ( in_array( $lang, array( 'css', 'js', 'php' ), true ) ) {
			$patterns = array(
				'com' => '\/\/[^\n]*|\/\*[\s\S]*?\*\/',
				'str' => '\'[^\'\n]*\'|"[^"\n]*"',
			);
			if ( 'css' === $lang ) {
				$patterns += array(
					'kw'   => '@[a-z-]+',
					'sel'  => '^[.#]?[a-zA-Z][\w-]*(?=\s*\{)',
					'prop' => '[a-z-]+(?=\s*:)',
					'num'  => '#[0-9A-Fa-f]{3,8}\b|\b\d+(?:\.\d+)?(?:px|deg|fr|%|rem|em|s|ms)?\b',
					'fn'   => '[a-z-]+(?=\()',
				);
			} else {
				$keywords = 'js' === $lang
					? '\b(?:async|await|function|return|try|catch|const|let|var|new|if|else|window|document)\b'
					: '\b(?:function|return|array|true|false|null|new|if|else)\b';
				$patterns += array(
					'kw'  => $keywords,
					'num' => '\b\d+(?:\.\d+)?\b',
					'fn'  => '[A-Za-z_]\w*(?=\()',
					'op'  => '=>|\.\.\.',
				);
			}
		} else {
			return $escape( $code ); // Unknown language: plain, escaped text.
		}

		$parts = array();
		foreach ( $patterns as $name => $pattern ) {
			$parts[] = '(?P<' . $name . '>' . $pattern . ')';
		}
		$regex = '/' . implode( '|', $parts ) . '/m';

		if ( ! preg_match_all( $regex, $code, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
			return $escape( $code );
		}

		$out = '';
		$pos = 0;
		foreach ( $matches as $match ) {
			$text   = $match[0][0];
			$offset = $match[0][1];

			// Which named group matched?
			$type = '';
			foreach ( array_keys( $patterns ) as $name ) {
				if ( isset( $match[ $name ] ) && -1 !== $match[ $name ][1] && '' !== $match[ $name ][0] ) {
					$type = $name;
					break;
				}
			}

			$out .= $escape( substr( $code, $pos, $offset - $pos ) );
			$out .= $type ? '<span class="tk-' . $type . '">' . $escape( $text ) . '</span>' : $escape( $text );
			$pos  = $offset + strlen( $text );
		}
		$out .= $escape( substr( $code, $pos ) );

		return $out;
	}
}
