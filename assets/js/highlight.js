/**
 * ThemiDev — tiny dependency-free syntax highlighter.
 * Usage: window.themidevHighlight( sourceText, 'css' ) → HTML string with .tk-* spans.
 * Shared by the Code Library archive and single snippet pages.
 */
( function () {
	'use strict';

	function esc( s ) {
		return s.replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
	}

	var STR  = [ /"(?:\\.|[^"\\\n])*"|'(?:\\.|[^'\\\n])*'|`(?:\\.|[^`\\])*`/y, 'str' ];
	var NUM  = [ /-?\d+(?:\.\d+)?(?:px|rem|em|vh|vw|ms|s|deg|fr|%)?(?![\w])/y, 'num' ];
	// Plain identifiers are consumed whole so digits inside names (h1, md5) aren't coloured.
	var WORD = [ /[A-Za-z_$][\w$]*/y, null ];
	var CSSWORD = [ /[A-Za-z_-][\w-]*/y, null ];
	var BCOM = [ /\/\*[\s\S]*?\*\//y, 'com' ];
	var LCOM = [ /\/\/[^\n]*/y, 'com' ];

	var JS_KW = /\b(?:const|let|var|function|return|if|else|for|while|do|switch|case|break|continue|new|class|extends|super|this|import|export|from|default|async|await|try|catch|finally|throw|typeof|instanceof|in|of|null|undefined|true|false|window|document|void|yield|static|get|set)\b/y;
	var PHP_KW = /\b(?:function|return|if|else|elseif|foreach|for|while|as|new|class|public|private|protected|static|array|echo|null|true|false|use|namespace|fn|match|isset|empty|unset|require|require_once|include|global|const|try|catch|throw|instanceof|abstract|final|interface|extends|implements)\b/y;

	var RULES = {
		js: [
			BCOM, LCOM, STR,
			[ JS_KW, 'kw' ],
			NUM,
			[ /[A-Za-z_$][\w$]*(?=\s*\()/y, 'fn' ],
			WORD,
			[ /=>|\.\.\.|===|!==|&&|\|\|/y, 'op' ]
		],
		php: [
			BCOM, LCOM, [ /#[^\n]*/y, 'com' ], STR,
			[ /<\?php|\?>/y, 'kw' ],
			[ /\$[A-Za-z_]\w*/y, 'var' ],
			[ PHP_KW, 'kw' ],
			NUM,
			[ /[A-Za-z_]\w*(?=\s*\()/y, 'fn' ],
			WORD,
			[ /=>|->|::|===|!==|&&|\|\|/y, 'op' ]
		],
		css: [
			BCOM, STR,
			[ /@[\w-]+/y, 'kw' ],
			[ /#[0-9a-fA-F]{3,8}\b/y, 'num' ],
			[ /(?:--)?[a-zA-Z][\w-]*(?=\s*:(?!:)(?:[^;{}\n]*[;}]|[^;{}\n]*[^,;{}\s]\s*\n))/y, 'prop' ],
			[ /[.#][A-Za-z_][\w-]*/y, 'sel' ],
			[ /[a-zA-Z-]+(?=\()/y, 'fn' ],
			CSSWORD,
			NUM,
			[ /!important/y, 'kw' ]
		],
		html: [
			[ /<!--[\s\S]*?-->/y, 'com' ],
			[ /<\/?[a-zA-Z][\w-]*|\/?>/y, 'tag' ],
			[ /\s[a-zA-Z_:][\w:.-]*(?==)/y, 'attr' ],
			[ /"[^"]*"|'[^']*'/y, 'str' ]
		],
		sql: [
			[ /--[^\n]*/y, 'com' ], BCOM, STR,
			[ /\b(?:SELECT|FROM|WHERE|AND|OR|INSERT|INTO|VALUES|UPDATE|SET|DELETE|JOIN|LEFT|RIGHT|INNER|ON|GROUP|BY|ORDER|LIMIT|AS|CREATE|TABLE|INDEX|NOT|NULL|IN|IS|LIKE|DISTINCT|COUNT|HAVING|ASC|DESC)\b/iy, 'kw' ],
			NUM,
			WORD
		]
	};
	RULES.javascript = RULES.typescript = RULES.ts = RULES.json = RULES.js;
	RULES.wordpress = RULES.php;
	RULES.scss = RULES.sass = RULES.css;
	RULES.xml = RULES.svg = RULES.html;

	function highlight( src, lang ) {
		var rules = RULES[ lang ];
		if ( ! rules ) {
			return esc( src );
		}
		var out = '';
		var plain = '';
		var i = 0;
		var len = src.length;

		outer: while ( i < len ) {
			for ( var r = 0; r < rules.length; r++ ) {
				var re = rules[ r ][ 0 ];
				re.lastIndex = i;
				var m = re.exec( src );
				if ( m && m[ 0 ].length ) {
					if ( ! rules[ r ][ 1 ] ) {
						plain += m[ 0 ]; // Plain token (identifier).
						i += m[ 0 ].length;
						continue outer;
					}
					if ( plain ) {
						out += esc( plain );
						plain = '';
					}
					out += '<span class="tk-' + rules[ r ][ 1 ] + '">' + esc( m[ 0 ] ) + '</span>';
					i += m[ 0 ].length;
					continue outer;
				}
			}
			plain += src[ i++ ];
		}
		return out + esc( plain );
	}

	window.themidevHighlight = function ( src, lang ) {
		try {
			return highlight( String( src ), String( lang || '' ).toLowerCase() );
		} catch ( e ) {
			return esc( String( src ) );
		}
	};
}() );
