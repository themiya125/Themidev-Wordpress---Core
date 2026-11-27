/**
 * ThemiDev — single snippet page.
 * Highlighting + line numbers, file tabs, copy / download / wrap, live preview
 * width slider, share, helpful votes, TOC scroll-spy and reading progress.
 * No dependencies (uses window.themidevHighlight from highlight.js).
 */
( function () {
	'use strict';

	var cfg  = window.themidevSnip || {};
	var i18n = cfg.i18n || {};

	var page = document.querySelector( '.snip' );
	if ( ! page ) {
		return;
	}

	function fmt( n ) {
		try {
			return Number( n ).toLocaleString();
		} catch ( e ) {
			return String( n );
		}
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

	function flash( btn, labelEl, text, cls ) {
		var original = labelEl ? labelEl.textContent : '';
		btn.classList.add( cls || 'is-copied' );
		if ( labelEl ) {
			labelEl.textContent = text;
		}
		setTimeout( function () {
			btn.classList.remove( cls || 'is-copied' );
			if ( labelEl ) {
				labelEl.textContent = original;
			}
		}, 1800 );
	}

	function post( data ) {
		var body = new FormData();
		Object.keys( data ).forEach( function ( k ) { body.append( k, data[ k ] ); } );
		return fetch( cfg.ajax, { method: 'POST', body: body, credentials: 'same-origin' } ).then( function ( r ) { return r.json(); } );
	}

	var copyCounted = false;
	function countCopy() {
		if ( copyCounted || ! cfg.ajax || ! cfg.id ) {
			return;
		}
		copyCounted = true;
		post( { action: 'themidev_clib_copied', id: cfg.id } ).then( function ( res ) {
			if ( res && res.success ) {
				document.querySelectorAll( '.snip-copies' ).forEach( function ( el ) {
					el.textContent = fmt( res.data.copies );
				} );
			}
		} ).catch( function () {} );
	}

	/* ------------------------------------------------------------------
	 * Highlight + line numbers
	 * ------------------------------------------------------------------ */
	page.querySelectorAll( '.snip-code__src' ).forEach( function ( code ) {
		var raw = code.textContent;
		code.setAttribute( 'data-raw', raw );
		if ( window.themidevHighlight ) {
			code.innerHTML = window.themidevHighlight( raw, code.getAttribute( 'data-lang' ) );
		}
		var lines  = raw.split( '\n' ).length;
		var gutter = document.createElement( 'span' );
		gutter.className = 'snip-code__gutter';
		gutter.setAttribute( 'aria-hidden', 'true' );
		var nums = [];
		for ( var n = 1; n <= lines; n++ ) {
			nums.push( n );
		}
		gutter.textContent = nums.join( '\n' );
		code.parentNode.insertBefore( gutter, code );
	} );

	/* ------------------------------------------------------------------
	 * Code panel: tabs, copy, download, wrap
	 * ------------------------------------------------------------------ */
	var panel = page.querySelector( '.snip-code' );

	if ( panel ) {
		var tabs     = Array.prototype.slice.call( panel.querySelectorAll( '.snip-code__tab' ) );
		var copyBtn  = panel.querySelector( '.snip-code__copy' );
		var copyLbl  = panel.querySelector( '.snip-code__copy-text' );
		var dlBtn    = panel.querySelector( '.snip-code__download' );
		var wrapBtn  = panel.querySelector( '.snip-code__wrap' );

		var activeCode = function () {
			var visible = panel.querySelector( '.snip-code__panel:not([hidden]) .snip-code__src' );
			return visible || panel.querySelector( '#code-main' ) || panel.querySelector( '.snip-code__src' );
		};

		var selectTab = function ( tab, focus ) {
			tabs.forEach( function ( t ) {
				var on = t === tab;
				t.classList.toggle( 'is-active', on );
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				t.setAttribute( 'tabindex', on ? '0' : '-1' );
				var p = document.getElementById( t.getAttribute( 'aria-controls' ) );
				if ( p ) {
					p.hidden = ! on;
				}
			} );
			var isResult = 'tab-result' === tab.id;
			[ copyBtn, dlBtn, wrapBtn ].forEach( function ( b ) {
				if ( b ) {
					b.disabled = isResult;
				}
			} );
			if ( focus ) {
				tab.focus();
			}
		};

		tabs.forEach( function ( tab, index ) {
			tab.addEventListener( 'click', function () {
				selectTab( tab, false );
			} );
			tab.addEventListener( 'keydown', function ( e ) {
				var next = null;
				if ( 'ArrowRight' === e.key ) {
					next = tabs[ ( index + 1 ) % tabs.length ];
				} else if ( 'ArrowLeft' === e.key ) {
					next = tabs[ ( index - 1 + tabs.length ) % tabs.length ];
				} else if ( 'Home' === e.key ) {
					next = tabs[ 0 ];
				} else if ( 'End' === e.key ) {
					next = tabs[ tabs.length - 1 ];
				}
				if ( next ) {
					e.preventDefault();
					selectTab( next, true );
				}
			} );
		} );

		if ( copyBtn ) {
			copyBtn.addEventListener( 'click', function () {
				var code = activeCode();
				if ( ! code ) {
					return;
				}
				copyText( code.getAttribute( 'data-raw' ) ).then( function () {
					flash( copyBtn, copyLbl, i18n.copied || 'Copied!' );
					countCopy();
				} ).catch( function () {
					flash( copyBtn, copyLbl, i18n.copyFail || 'Copy failed', 'is-error' );
				} );
			} );
		}

		if ( dlBtn ) {
			dlBtn.addEventListener( 'click', function () {
				var code = activeCode();
				if ( ! code ) {
					return;
				}
				var blob = new Blob( [ code.getAttribute( 'data-raw' ) + '\n' ], { type: 'text/plain;charset=utf-8' } );
				var url  = URL.createObjectURL( blob );
				var a    = document.createElement( 'a' );
				a.href = url;
				a.download = code.getAttribute( 'data-file' ) || 'snippet.txt';
				document.body.appendChild( a );
				a.click();
				document.body.removeChild( a );
				setTimeout( function () { URL.revokeObjectURL( url ); }, 1000 );
				countCopy();
			} );
		}

		if ( wrapBtn ) {
			wrapBtn.addEventListener( 'click', function () {
				var on = panel.classList.toggle( 'is-wrapped' );
				wrapBtn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			} );
		}

		// Live preview width.
		var range = panel.querySelector( '.snip-code__range' );
		var wrap  = panel.querySelector( '.snip-code__frame-wrap' );
		var out   = panel.querySelector( '.snip-code__range-value' );
		if ( range && wrap ) {
			var applyWidth = function () {
				var v   = parseInt( range.value, 10 );
				var max = parseInt( range.max, 10 );
				wrap.style.width = v >= max ? '100%' : v + 'px';
				if ( out ) {
					out.textContent = v >= max ? '100%' : v + 'px';
				}
			};
			range.addEventListener( 'input', applyWidth );
			applyWidth();
		}
	}

	/* ------------------------------------------------------------------
	 * Hero copy button
	 * ------------------------------------------------------------------ */
	document.querySelectorAll( '[data-copy-target]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var target = document.querySelector( btn.getAttribute( 'data-copy-target' ) );
			if ( ! target ) {
				return;
			}
			var label = btn.querySelector( '.snip-hero__copy-text' );
			copyText( target.getAttribute( 'data-raw' ) || target.textContent ).then( function () {
				flash( btn, label, i18n.copied || 'Copied!' );
				countCopy();
			} );
		} );
	} );

	/* ------------------------------------------------------------------
	 * Share
	 * ------------------------------------------------------------------ */
	var shareUrl   = cfg.url || window.location.href;
	var shareTitle = cfg.title || document.title;

	document.querySelectorAll( '[data-share]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var label = btn.querySelector( '.snip-hero__share-text' );
			if ( navigator.share ) {
				navigator.share( { title: shareTitle, url: shareUrl } ).catch( function () {} );
				return;
			}
			copyText( shareUrl ).then( function () {
				flash( btn, label, i18n.linkCopied || 'Link copied!' );
			} );
		} );
	} );

	document.querySelectorAll( '[data-copy-link]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			copyText( shareUrl ).then( function () {
				flash( btn, btn, i18n.linkCopied || 'Link copied!' );
			} );
		} );
	} );

	/* ------------------------------------------------------------------
	 * Helpful votes (remembered per browser)
	 * ------------------------------------------------------------------ */
	var vote = page.querySelector( '.snip__vote' );
	if ( vote && cfg.id ) {
		var btns   = vote.querySelectorAll( '.snip__vote-btn' );
		var thanks = vote.querySelector( '.snip__vote-thanks' );
		var key    = 'themidevVote_' + cfg.id;

		var lock = function ( value, percent ) {
			btns.forEach( function ( b ) {
				b.disabled = true;
				b.classList.toggle( 'is-selected', b.getAttribute( 'data-vote' ) === value );
				b.setAttribute( 'aria-pressed', b.getAttribute( 'data-vote' ) === value ? 'true' : 'false' );
			} );
			var msg = 'yes' === value ? ( i18n.thanksYes || 'Thanks!' ) : ( i18n.thanksNo || 'Thanks!' );
			if ( 'number' === typeof percent && percent > 0 && i18n.percent ) {
				msg += ' ' + i18n.percent.replace( '%d', percent );
			}
			thanks.textContent = msg;
		};

		try {
			var saved = localStorage.getItem( key );
			if ( saved ) {
				lock( saved );
			}
		} catch ( e ) {}

		btns.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				var value = b.getAttribute( 'data-vote' );
				lock( value );
				try {
					localStorage.setItem( key, value );
				} catch ( e ) {}
				post( { action: 'themidev_snip_vote', id: cfg.id, vote: value } ).then( function ( res ) {
					if ( res && res.success ) {
						lock( value, res.data.percent );
					}
				} ).catch( function () {} );
			} );
		} );
	}

	/* ------------------------------------------------------------------
	 * TOC scroll-spy
	 * ------------------------------------------------------------------ */
	var tocLinks = Array.prototype.slice.call( document.querySelectorAll( '.snip__toc-link' ) );
	if ( tocLinks.length && 'IntersectionObserver' in window ) {
		var map = {};
		var targets = [];
		tocLinks.forEach( function ( link ) {
			var id = decodeURIComponent( ( link.getAttribute( 'href' ) || '' ).slice( 1 ) );
			var el = id && document.getElementById( id );
			if ( el ) {
				map[ id ] = link;
				targets.push( el );
			}
		} );

		var setActive = function ( id ) {
			tocLinks.forEach( function ( l ) {
				l.classList.toggle( 'is-active', l === map[ id ] );
			} );
		};

		var visible = {};
		var spy = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				visible[ entry.target.id ] = entry.isIntersecting;
			} );
			for ( var t = 0; t < targets.length; t++ ) {
				if ( visible[ targets[ t ].id ] ) {
					setActive( targets[ t ].id );
					break;
				}
			}
		}, { rootMargin: '-90px 0px -60% 0px', threshold: 0 } );

		targets.forEach( function ( el ) { spy.observe( el ); } );
	}

	/* ------------------------------------------------------------------
	 * Reading progress
	 * ------------------------------------------------------------------ */
	var bar  = document.querySelector( '.snip-progress__bar' );
	var main = page.querySelector( '.snip__main' );
	if ( bar && main ) {
		var ticking = false;
		var update = function () {
			var rect  = main.getBoundingClientRect();
			var total = rect.height - window.innerHeight * 0.5;
			var done  = Math.min( 1, Math.max( 0, ( -rect.top + window.innerHeight * 0.25 ) / ( total > 0 ? total : 1 ) ) );
			bar.style.transform = 'scaleX(' + done.toFixed( 4 ) + ')';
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
