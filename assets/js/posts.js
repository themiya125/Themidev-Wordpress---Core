/**
 * ThemiDev — Blog / Tutorials listing.
 * Progressive enhancement: topic tabs, pagination, sidebar topic/tag links and
 * the live search load the next server-rendered page in the background and
 * swap only the [data-swap] regions, so there is no full page reload.
 * Without JavaScript everything still works as normal links and a GET form.
 * No dependencies.
 */
( function () {
	'use strict';

	var section = document.getElementById( 'posts' );
	if ( ! section || ! window.fetch || ! window.DOMParser || ! window.history || ! window.history.pushState ) {
		return;
	}

	var form    = document.querySelector( '.posts-hero__search' );
	var input   = document.getElementById( 'posts-search' );
	var clear   = document.querySelector( '.posts-hero__clear' );
	var parser  = new DOMParser();
	var pending = null;
	var counter = 0;

	/* ------------------------------------------------------------------
	 * Core: load a URL and swap regions
	 * ------------------------------------------------------------------ */
	function navigate( url, mode, opts ) {
		opts = opts || {};
		var id = ++counter;

		if ( pending && pending.abort ) {
			pending.abort();
		}
		pending = 'AbortController' in window ? new AbortController() : null;

		section.classList.add( 'is-loading' );

		return fetch( url, {
			credentials: 'same-origin',
			headers: { 'X-Requested-With': 'fetch' },
			signal: pending ? pending.signal : undefined
		} )
			.then( function ( r ) {
				if ( ! r.ok && 404 !== r.status ) {
					throw new Error( 'HTTP ' + r.status );
				}
				return r.text();
			} )
			.then( function ( html ) {
				if ( id !== counter ) {
					return; // A newer request won.
				}
				var doc = parser.parseFromString( html, 'text/html' );

				if ( ! doc.getElementById( 'posts' ) ) {
					window.location.href = url; // Not a listing page: full load.
					return;
				}

				document.querySelectorAll( '[data-swap]' ).forEach( function ( el ) {
					var next = doc.querySelector( '[data-swap="' + el.getAttribute( 'data-swap' ) + '"]' );
					el.innerHTML = next ? next.innerHTML : '';
				} );

				document.querySelectorAll( '[data-swap-attr]' ).forEach( function ( el ) {
					var attr = el.getAttribute( 'data-swap-attr' );
					var next = doc.querySelector( '.' + el.className.split( ' ' )[0] + '[data-swap-attr]' );
					if ( next && next.hasAttribute( attr ) ) {
						el.setAttribute( attr, next.getAttribute( attr ) );
					}
				} );

				if ( input && ! opts.keepInput ) {
					var nextInput = doc.getElementById( 'posts-search' );
					input.value = nextInput ? nextInput.value : '';
					toggleClear();
				}

				if ( doc.title ) {
					document.title = doc.title;
				}

				if ( 'push' === mode ) {
					window.history.pushState( { themidevPosts: true }, '', url );
				} else if ( 'replace' === mode ) {
					window.history.replaceState( { themidevPosts: true }, '', url );
				}

				if ( opts.scroll ) {
					var top = section.getBoundingClientRect().top + window.pageYOffset - 90;
					if ( window.pageYOffset > top ) {
						window.scrollTo( { top: top, behavior: 'smooth' } );
					}
				}

				if ( opts.focus ) {
					var results = section.querySelector( '.posts__results' );
					if ( results ) {
						results.setAttribute( 'tabindex', '-1' );
						results.focus( { preventScroll: true } );
					}
				}
			} )
			.catch( function ( err ) {
				if ( err && 'AbortError' === err.name ) {
					return;
				}
				window.location.href = url; // Fallback to a normal page load.
			} )
			.finally( function () {
				if ( id === counter ) {
					section.classList.remove( 'is-loading' );
				}
			} );
	}

	/* ------------------------------------------------------------------
	 * Links (tabs, pagination, topics, tags, featured category)
	 * ------------------------------------------------------------------ */
	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest( 'a[data-nav]' );
		if ( ! link || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
			return;
		}
		if ( link.origin !== window.location.origin || link.target ) {
			return;
		}
		e.preventDefault();
		navigate( link.href, 'push', { scroll: true, focus: true } );
	} );

	window.addEventListener( 'popstate', function () {
		navigate( window.location.href, null, { scroll: false } );
	} );

	// Mark the initial entry so "back" after a swap restores correctly.
	window.history.replaceState( { themidevPosts: true }, '', window.location.href );

	/* ------------------------------------------------------------------
	 * Live search
	 * ------------------------------------------------------------------ */
	function toggleClear() {
		if ( clear && input ) {
			clear.hidden = ! input.value;
		}
	}

	function searchUrl() {
		var u = new URL( form.getAttribute( 'action' ), window.location.href );
		var q = input.value.trim();
		u.searchParams.delete( 'paged' );
		if ( q ) {
			u.searchParams.set( 'q', q );
		} else {
			u.searchParams.delete( 'q' );
		}
		return u.toString();
	}

	var timer;
	if ( form && input ) {
		input.addEventListener( 'input', function () {
			toggleClear();
			clearTimeout( timer );
			timer = setTimeout( function () {
				navigate( searchUrl(), 'replace', { keepInput: true } );
			}, 450 );
		} );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			clearTimeout( timer );
			navigate( searchUrl(), 'push', { keepInput: true, scroll: true, focus: true } );
		} );
	}

	if ( clear && input ) {
		clear.addEventListener( 'click', function () {
			input.value = '';
			toggleClear();
			input.focus();
			navigate( searchUrl(), 'replace', { keepInput: true } );
		} );
	}

	// "/" focuses the search box.
	document.addEventListener( 'keydown', function ( e ) {
		var tag = ( e.target.tagName || '' ).toLowerCase();
		if ( input && '/' === e.key && 'input' !== tag && 'textarea' !== tag && 'select' !== tag && ! e.target.isContentEditable ) {
			e.preventDefault();
			input.focus();
			input.select();
		}
	} );
}() );
