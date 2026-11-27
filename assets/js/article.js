/**
 * ThemiDev — single post / tutorial.
 * - Code blocks: language badge, file name, copy button, syntax highlighting
 * - Table of contents scroll-spy + progress, mobile TOC auto-close
 * - Reading progress bar
 * Copy-link buttons ([data-copy-link]) are handled by the theme's main.js.
 * No dependencies (uses window.themidevHighlight from highlight.js).
 *
 * Code block language / file name (Code block → Advanced → Additional CSS class):
 *   language-css file-style.css     (also accepts lang-css)
 * Without a class the language is guessed from the code.
 */
( function () {
	'use strict';

	var cfg  = window.themidevArticle || {};
	var i18n = cfg.i18n || {};

	var article = document.querySelector( '.article .article__content' );
	if ( ! article ) {
		return;
	}

	var LABELS = {
		html: 'HTML',
		css: 'CSS',
		scss: 'SCSS',
		js: 'JavaScript',
		javascript: 'JavaScript',
		ts: 'TypeScript',
		typescript: 'TypeScript',
		php: 'PHP',
		sql: 'SQL',
		json: 'JSON',
		bash: 'Bash',
		shell: 'Shell',
		sh: 'Shell',
		xml: 'XML',
		svg: 'SVG'
	};

	var COPY_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>';

	function classMatch( el, re ) {
		var list = ( ( el && el.className ) || '' ).toString().split( /\s+/ );
		for ( var i = 0; i < list.length; i++ ) {
			var m = list[ i ].match( re );
			if ( m ) {
				return m[ 1 ];
			}
		}
		return '';
	}

	function guessLang( src ) {
		var s = src.trim();
		if ( /^<\?php|\$[a-z_]\w*\s*=|->|add_action\s*\(|add_filter\s*\(/i.test( s ) ) {
			return 'php';
		}
		if ( /^</.test( s ) ) {
			return 'html';
		}
		if ( /^(select|insert|update|delete|create)\s/i.test( s ) ) {
			return 'sql';
		}
		if ( /^[$#]\s|^(npm|npx|git|cd|wp|composer|yarn|pnpm)\s/m.test( s ) ) {
			return 'bash';
		}
		if ( /^(?:@[\w-]+[^{;]*|[.#:a-z*\[][^{;()]*)\{[\s\S]*?[a-z-]+\s*:\s*[^;]+;/im.test( s ) && ! /\b(const|let|var|function)\b|=>/.test( s ) ) {
			return 'css';
		}
		return 'js';
	}

	function copyText( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text );
		}
		return new Promise( function ( resolve, reject ) {
			var ta = document.createElement( 'textarea' );
			ta.value = text;
			ta.setAttribute( 'readonly', '' );
			ta.style.position = 'fixed';
			ta.style.opacity = '0';
			document.body.appendChild( ta );
			ta.select();
			try {
				document.execCommand( 'copy' ) ? resolve() : reject();
			} catch ( err ) {
				reject( err );
			}
			document.body.removeChild( ta );
		} );
	}

	/* ------------------------------------------------------------------
	 * Code blocks
	 * ------------------------------------------------------------------ */
	article.querySelectorAll( 'pre' ).forEach( function ( pre ) {
		if ( pre.closest( '.article__code' ) ) {
			return;
		}
		var code = pre.querySelector( 'code' ) || pre;
		var raw  = code.textContent.replace( /\n$/, '' );

		var lang = ( classMatch( pre, /^(?:language|lang)-([\w-]+)$/ ) || classMatch( code, /^(?:language|lang)-([\w-]+)$/ ) || guessLang( raw ) ).toLowerCase();
		var file = pre.getAttribute( 'data-file' ) || classMatch( pre, /^file-([\w.-]+)$/ ) || classMatch( code, /^file-([\w.-]+)$/ );

		var wrap = document.createElement( 'div' );
		wrap.className = 'article__code';

		var bar = document.createElement( 'div' );
		bar.className = 'article__code-bar';

		var badge = document.createElement( 'span' );
		badge.className = 'article__code-lang article__code-lang--' + lang.replace( /[^a-z0-9-]/g, '' );
		badge.textContent = LABELS[ lang ] || lang.toUpperCase();
		bar.appendChild( badge );

		if ( file ) {
			var fileEl = document.createElement( 'span' );
			fileEl.className = 'article__code-file';
			fileEl.textContent = file;
			bar.appendChild( fileEl );
		}

		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'article__copy';
		btn.innerHTML = COPY_ICON + '<span class="article__copy-text"></span>';
		var label = btn.querySelector( '.article__copy-text' );
		label.textContent = i18n.copy || 'Copy';
		btn.setAttribute( 'aria-label', ( i18n.copy || 'Copy' ) + ' ' + ( LABELS[ lang ] || lang ) );
		bar.appendChild( btn );

		pre.parentNode.insertBefore( wrap, pre );
		wrap.appendChild( bar );
		wrap.appendChild( pre );

		if ( window.themidevHighlight && ! code.querySelector( 'span' ) ) {
			code.innerHTML = window.themidevHighlight( raw, lang );
		}

		btn.addEventListener( 'click', function () {
			copyText( raw ).then( function () {
				btn.classList.add( 'is-copied' );
				label.textContent = i18n.copied || 'Copied!';
				setTimeout( function () {
					btn.classList.remove( 'is-copied' );
					label.textContent = i18n.copy || 'Copy';
				}, 1800 );
			} ).catch( function () {
				label.textContent = i18n.copyFail || 'Copy failed';
			} );
		} );
	} );

	/* ------------------------------------------------------------------
	 * Mobile TOC: close after choosing a section
	 * ------------------------------------------------------------------ */
	var mobileToc = document.querySelector( '.article__toc-mobile' );
	if ( mobileToc ) {
		mobileToc.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				mobileToc.open = false;
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * TOC scroll-spy (runs in the same rAF as the progress bars)
	 * ------------------------------------------------------------------ */
	var tocLinks = Array.prototype.slice.call( document.querySelectorAll( '.article__toc-link' ) );
	var spyMap   = {};
	var targets  = [];
	var current  = null;

	tocLinks.forEach( function ( link ) {
		var id = decodeURIComponent( ( link.getAttribute( 'href' ) || '' ).slice( 1 ) );
		var el = id && document.getElementById( id );
		if ( el ) {
			spyMap[ id ] = link;
			targets.push( el );
		}
	} );

	function spy() {
		if ( ! targets.length ) {
			return;
		}
		// Active = last heading that has scrolled past 30% of the viewport.
		var active = targets[ 0 ];
		var line   = window.innerHeight * 0.3;
		for ( var i = 0; i < targets.length; i++ ) {
			if ( targets[ i ].getBoundingClientRect().top <= line ) {
				active = targets[ i ];
			} else {
				break;
			}
		}
		if ( active !== current ) {
			current = active;
			tocLinks.forEach( function ( l ) {
				l.classList.toggle( 'is-active', l === spyMap[ active.id ] );
			} );
		}
	}

	/* ------------------------------------------------------------------
	 * Reading progress (top bar + TOC bar)
	 * ------------------------------------------------------------------ */
	var bars = document.querySelectorAll( '.article-progress__bar, .article__toc-progress-bar' );
	var main = document.querySelector( '.article .article__main' );
	if ( bars.length && main ) {
		var ticking = false;
		var update = function () {
			var rect  = main.getBoundingClientRect();
			var total = rect.height - window.innerHeight * 0.5;
			var done  = Math.min( 1, Math.max( 0, ( -rect.top + window.innerHeight * 0.25 ) / ( total > 0 ? total : 1 ) ) );
			var value = 'scaleX(' + done.toFixed( 4 ) + ')';
			bars.forEach( function ( b ) { b.style.transform = value; } );
			spy();
			ticking = false;
		};
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				window.requestAnimationFrame( update );
				ticking = true;
			}
		}, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	}
}() );
