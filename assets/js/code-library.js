/**
 * ThemiDev — Code Library
 * Live search / filters / sort / load more (AJAX), syntax highlighting (highlight.js),
 * copy-to-clipboard with copy counter, grid/list view, mobile filter drawer.
 * No dependencies. Degrades to a normal GET form without JavaScript.
 */
( function () {
	'use strict';

	var cfg  = window.themidevClib || {};
	var i18n = cfg.i18n || {};

	var root = document.querySelector( '.clib' );
	if ( ! root ) {
		return;
	}

	var form       = document.getElementById( 'clib-form' );
	var grid       = root.querySelector( '.clib__grid' );
	var empty      = root.querySelector( '.clib__empty' );
	var more       = root.querySelector( '.clib__more' );
	var moreBtn    = root.querySelector( '.clib__more-btn' );
	var shownEl    = root.querySelector( '.clib__shown' );
	var totalEl    = root.querySelector( '.clib__total' );
	var applyCount = root.querySelector( '.clib__apply-count' );
	var activeList = root.querySelector( '.clib__active' );
	var badge      = root.querySelector( '.clib__filter-badge' );
	var sidebar    = root.querySelector( '.clib__sidebar' );
	var overlay    = root.querySelector( '.clib__overlay' );
	var filterBtn  = root.querySelector( '.clib__filter-btn' );
	var srStatus   = root.querySelector( '[data-copy-status]' );
	var search     = document.getElementById( 'clib-search' );
	var clearBtn   = document.querySelector( '.clib-hero__clear' );
	var sortSel    = document.getElementById( 'clib-sort' );

	var state = {
		page: moreBtn ? parseInt( moreBtn.getAttribute( 'data-page' ), 10 ) || 1 : 1,
		max: moreBtn ? parseInt( moreBtn.getAttribute( 'data-max' ), 10 ) || 1 : 1,
		controller: null
	};

	/* ------------------------------------------------------------------
	 * Helpers
	 * ------------------------------------------------------------------ */
	function esc( s ) {
		return s.replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
	}

	function debounce( fn, wait ) {
		var t;
		return function () {
			var args = arguments;
			clearTimeout( t );
			t = setTimeout( function () { fn.apply( null, args ); }, wait );
		};
	}

	function fmt( n ) {
		try {
			return Number( n ).toLocaleString();
		} catch ( e ) {
			return String( n );
		}
	}

	/* ------------------------------------------------------------------
	 * Card enhancement: highlight + clip/expand
	 * ------------------------------------------------------------------ */
	function enhance( scope ) {
		scope.querySelectorAll( '.clib__src:not([data-ready])' ).forEach( function ( code ) {
			code.setAttribute( 'data-ready', '1' );
			code.setAttribute( 'data-raw', code.textContent );
			if ( window.themidevHighlight ) {
				code.innerHTML = window.themidevHighlight( code.textContent, code.getAttribute( 'data-lang' ) );
			}

			var box = code.closest( '.clib__code' );
			var pre = code.parentNode;
			var btn = box && box.querySelector( '.clib__expand' );
			if ( box && btn && pre.scrollHeight > pre.clientHeight + 4 ) {
				box.classList.add( 'is-clipped' );
				btn.hidden = false;
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * Params / URL
	 * ------------------------------------------------------------------ */
	function readParams() {
		var p = new URLSearchParams();
		var q = search ? search.value.trim() : '';
		if ( q ) {
			p.set( 'q', q );
		}
		var lang = form.querySelector( 'input[name="language"]:checked' );
		if ( lang && 'all' !== lang.value ) {
			p.set( 'language', lang.value );
		}
		var cats = Array.prototype.map.call( form.querySelectorAll( 'input[name="scat[]"]:checked' ), function ( el ) { return el.value; } );
		if ( cats.length ) {
			p.set( 'scat', cats.join( ',' ) );
		}
		var levels = Array.prototype.map.call( form.querySelectorAll( 'input[name="level[]"]:checked' ), function ( el ) { return el.value; } );
		if ( levels.length ) {
			p.set( 'level', levels.join( ',' ) );
		}
		if ( sortSel && 'newest' !== sortSel.value ) {
			p.set( 'sort', sortSel.value );
		}
		return p;
	}

	function syncUrl( params ) {
		if ( ! window.history || ! cfg.archive ) {
			return;
		}
		var qs = params.toString();
		window.history.replaceState( null, '', cfg.archive + ( qs ? ( cfg.archive.indexOf( '?' ) > -1 ? '&' : '?' ) + qs : '' ) );
	}

	/* ------------------------------------------------------------------
	 * Active filter pills + badge
	 * ------------------------------------------------------------------ */
	var X_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

	function renderActive() {
		var items = [];
		var lang = form.querySelector( 'input[name="language"]:checked' );
		if ( lang && 'all' !== lang.value ) {
			items.push( lang );
		}
		form.querySelectorAll( 'input[name="scat[]"]:checked, input[name="level[]"]:checked' ).forEach( function ( el ) {
			items.push( el );
		} );

		if ( badge ) {
			badge.textContent = items.length;
			badge.hidden = ! items.length;
		}

		activeList.innerHTML = '';
		var q = search ? search.value.trim() : '';

		if ( q ) {
			activeList.appendChild( pill( '“' + q + '”', function () {
				search.value = '';
				toggleClear();
				refresh();
			} ) );
		}
		items.forEach( function ( el ) {
			activeList.appendChild( pill( el.getAttribute( 'data-label' ) || el.value, function () {
				if ( 'radio' === el.type ) {
					var all = form.querySelector( 'input[name="language"][value="all"]' );
					if ( all ) {
						all.checked = true;
					}
				} else {
					el.checked = false;
				}
				refresh();
			} ) );
		} );

		if ( items.length + ( q ? 1 : 0 ) > 1 ) {
			var li = document.createElement( 'li' );
			li.className = 'clib__active-item';
			var clear = document.createElement( 'button' );
			clear.type = 'button';
			clear.className = 'clib__pill clib__pill--clear';
			clear.textContent = root.querySelector( '.clib__reset' ).textContent;
			clear.addEventListener( 'click', resetAll );
			li.appendChild( clear );
			activeList.appendChild( li );
		}

		activeList.hidden = ! activeList.children.length;
	}

	function pill( label, onRemove ) {
		var li = document.createElement( 'li' );
		li.className = 'clib__active-item';
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'clib__pill';
		b.setAttribute( 'aria-label', ( i18n.remove || 'Remove filter' ) + ': ' + label );
		b.innerHTML = esc( label ) + X_ICON;
		b.addEventListener( 'click', onRemove );
		li.appendChild( b );
		return li;
	}

	/* ------------------------------------------------------------------
	 * Fetch results
	 * ------------------------------------------------------------------ */
	function fetchResults( page, append ) {
		var params = readParams();
		var url = new URL( cfg.ajax, window.location.href );
		params.forEach( function ( v, k ) { url.searchParams.set( k, v ); } );
		url.searchParams.set( 'action', 'themidev_clib_query' );
		url.searchParams.set( 'page', page );

		if ( state.controller ) {
			state.controller.abort();
		}
		state.controller = 'AbortController' in window ? new AbortController() : null;

		if ( ! append ) {
			grid.setAttribute( 'aria-busy', 'true' );
		} else if ( moreBtn ) {
			moreBtn.classList.add( 'is-loading' );
		}

		return fetch( url.toString(), {
			credentials: 'same-origin',
			signal: state.controller ? state.controller.signal : undefined
		} )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) {
				if ( ! res || ! res.success ) {
					throw new Error( 'bad response' );
				}
				var d = res.data;

				if ( append ) {
					var tmp = document.createElement( 'div' );
					tmp.innerHTML = d.html;
					var first = tmp.firstElementChild;
					while ( tmp.firstChild ) {
						grid.appendChild( tmp.firstChild );
					}
					if ( first ) {
						var link = first.querySelector( '.clib__card-title a' );
						if ( link ) {
							link.focus( { preventScroll: true } );
						}
					}
				} else {
					grid.innerHTML = d.html;
				}
				enhance( grid );

				state.page = d.page;
				state.max = d.max;

				if ( shownEl ) {
					shownEl.textContent = fmt( d.shown );
				}
				if ( totalEl ) {
					totalEl.textContent = fmt( d.found );
				}
				if ( applyCount ) {
					applyCount.textContent = fmt( d.found );
				}
				empty.hidden = d.found > 0;
				updateMore( d.found - d.shown );

				if ( ! append ) {
					syncUrl( params );
				}
			} )
			.catch( function ( err ) {
				if ( err && 'AbortError' === err.name ) {
					return;
				}
				if ( srStatus ) {
					srStatus.textContent = i18n.error || 'Error';
				}
			} )
			.finally( function () {
				grid.setAttribute( 'aria-busy', 'false' );
				if ( moreBtn ) {
					moreBtn.classList.remove( 'is-loading' );
				}
			} );
	}

	function updateMore( remaining ) {
		if ( ! more ) {
			return;
		}
		more.hidden = state.page >= state.max;
		var count = more.querySelector( '.clib__more-count' );
		if ( count ) {
			count.textContent = remaining > 0 ? '(' + fmt( remaining ) + ')' : '';
		}
	}

	function refresh() {
		renderActive();
		syncPopular();
		fetchResults( 1, false );
	}

	var refreshDebounced = debounce( refresh, 320 );

	function resetAll( e ) {
		if ( e ) {
			e.preventDefault();
		}
		form.reset();
		form.querySelectorAll( 'input[type="checkbox"]' ).forEach( function ( el ) { el.checked = false; } );
		var all = form.querySelector( 'input[name="language"][value="all"]' );
		if ( all ) {
			all.checked = true;
		}
		if ( search ) {
			search.value = '';
		}
		if ( sortSel ) {
			sortSel.value = 'newest';
		}
		toggleClear();
		refresh();
	}

	/* ------------------------------------------------------------------
	 * Search box
	 * ------------------------------------------------------------------ */
	function toggleClear() {
		if ( clearBtn && search ) {
			clearBtn.hidden = ! search.value;
		}
	}

	function syncPopular() {
		var q = search ? search.value.trim().toLowerCase() : '';
		document.querySelectorAll( '.clib-hero__tag' ).forEach( function ( tag ) {
			tag.classList.toggle( 'is-active', q === ( tag.getAttribute( 'data-search' ) || '' ).toLowerCase() );
		} );
	}

	if ( search ) {
		search.addEventListener( 'input', function () {
			toggleClear();
			refreshDebounced();
		} );
	}

	if ( clearBtn ) {
		clearBtn.addEventListener( 'click', function () {
			search.value = '';
			toggleClear();
			search.focus();
			refresh();
		} );
	}

	document.querySelectorAll( '.clib-hero__tag' ).forEach( function ( tag ) {
		tag.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			search.value = tag.getAttribute( 'data-search' );
			toggleClear();
			refresh();
			root.scrollIntoView( { behavior: 'smooth', block: 'start' } );
		} );
	} );

	// "/" focuses the search box.
	document.addEventListener( 'keydown', function ( e ) {
		var tag = ( e.target.tagName || '' ).toLowerCase();
		if ( '/' === e.key && 'input' !== tag && 'textarea' !== tag && 'select' !== tag && ! e.target.isContentEditable ) {
			e.preventDefault();
			search.focus();
			search.select();
		}
	} );

	/* ------------------------------------------------------------------
	 * Filters & sort
	 * ------------------------------------------------------------------ */
	form.addEventListener( 'change', function ( e ) {
		if ( e.target.matches( 'input' ) ) {
			refresh();
		}
	} );

	if ( sortSel ) {
		sortSel.addEventListener( 'change', refresh );
	}

	form.addEventListener( 'submit', function ( e ) {
		e.preventDefault();
		refresh();
		closeDrawer();
	} );

	root.querySelectorAll( '.clib__reset, .clib__empty-reset' ).forEach( function ( el ) {
		el.addEventListener( 'click', resetAll );
	} );

	/* ------------------------------------------------------------------
	 * Load more
	 * ------------------------------------------------------------------ */
	if ( moreBtn ) {
		moreBtn.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			if ( state.page < state.max ) {
				fetchResults( state.page + 1, true );
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * Copy + expand (event delegation, works for AJAX cards)
	 * ------------------------------------------------------------------ */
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

	function countCopy( card ) {
		var id = card && card.getAttribute( 'data-id' );
		if ( ! id || ! cfg.ajax ) {
			return;
		}
		var body = new FormData();
		body.append( 'action', 'themidev_clib_copied' );
		body.append( 'id', id );
		fetch( cfg.ajax, { method: 'POST', body: body, credentials: 'same-origin' } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) {
				var el = card.querySelector( '.clib__copies' );
				if ( res && res.success && el ) {
					el.textContent = fmt( res.data.copies );
				}
			} )
			.catch( function () {} );
	}

	grid.addEventListener( 'click', function ( e ) {
		var copyBtn = e.target.closest( '.clib__copy' );
		if ( copyBtn ) {
			var card = copyBtn.closest( '.clib__card' );
			var code = card.querySelector( '.clib__src' );
			var text = code.getAttribute( 'data-raw' ) || code.textContent;
			var label = copyBtn.querySelector( '.clib__copy-text' );

			copyText( text ).then( function () {
				copyBtn.classList.add( 'is-copied' );
				label.textContent = i18n.copied || 'Copied!';
				if ( srStatus ) {
					srStatus.textContent = i18n.copiedSr || 'Copied';
				}
				countCopy( card );
				setTimeout( function () {
					copyBtn.classList.remove( 'is-copied' );
					label.textContent = i18n.copy || 'Copy';
				}, 1800 );
			} ).catch( function () {
				label.textContent = i18n.copyFail || 'Copy failed';
			} );
			return;
		}

		var expand = e.target.closest( '.clib__expand' );
		if ( expand ) {
			var box = expand.closest( '.clib__code' );
			var open = box.classList.toggle( 'is-expanded' );
			expand.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			expand.textContent = open ? ( i18n.showLess || 'Show less' ) : ( i18n.showFull || 'Show full code' );
		}
	} );

	/* ------------------------------------------------------------------
	 * Grid / list view (remembered per browser)
	 * ------------------------------------------------------------------ */
	var viewBtns = root.querySelectorAll( '.clib__view-btn' );

	function setView( view ) {
		grid.setAttribute( 'data-view', view );
		viewBtns.forEach( function ( b ) {
			var on = b.getAttribute( 'data-view' ) === view;
			b.classList.toggle( 'is-active', on );
			b.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
		} );
		try {
			localStorage.setItem( 'themidevClibView', view );
		} catch ( e ) {}
	}

	viewBtns.forEach( function ( b ) {
		b.addEventListener( 'click', function () {
			setView( b.getAttribute( 'data-view' ) );
		} );
	} );

	try {
		var saved = localStorage.getItem( 'themidevClibView' );
		if ( 'list' === saved || 'grid' === saved ) {
			setView( saved );
		}
	} catch ( e ) {}

	/* ------------------------------------------------------------------
	 * Mobile filter drawer
	 * ------------------------------------------------------------------ */
	function openDrawer() {
		sidebar.classList.add( 'is-open' );
		overlay.classList.add( 'is-open' );
		filterBtn.setAttribute( 'aria-expanded', 'true' );
		document.body.style.overflow = 'hidden';
		var close = sidebar.querySelector( '.clib__sidebar-close' );
		if ( close ) {
			close.focus();
		}
	}

	function closeDrawer() {
		if ( ! sidebar.classList.contains( 'is-open' ) ) {
			return;
		}
		sidebar.classList.remove( 'is-open' );
		overlay.classList.remove( 'is-open' );
		filterBtn.setAttribute( 'aria-expanded', 'false' );
		document.body.style.overflow = '';
		filterBtn.focus();
	}

	if ( filterBtn ) {
		filterBtn.addEventListener( 'click', openDrawer );
	}
	if ( overlay ) {
		overlay.addEventListener( 'click', closeDrawer );
	}
	var closeBtn = sidebar.querySelector( '.clib__sidebar-close' );
	if ( closeBtn ) {
		closeBtn.addEventListener( 'click', closeDrawer );
	}
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key ) {
			closeDrawer();
		}
	} );
	window.addEventListener( 'resize', debounce( function () {
		if ( window.innerWidth > 991 ) {
			closeDrawer();
		}
	}, 150 ) );

	/* ------------------------------------------------------------------
	 * Init
	 * ------------------------------------------------------------------ */
	enhance( grid );
	renderActive();
	syncPopular();
	updateMore( 0 );
}() );
