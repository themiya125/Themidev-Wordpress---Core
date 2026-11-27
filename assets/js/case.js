/**
 * ThemiDev — case study page.
 * - Results count up when visible
 * - Before/after bars ([td_compare]) grow when visible
 * - "On this page" scroll-spy
 * - Gallery lightbox (keyboard, swipe, focus return)
 * No dependencies.
 */
( function () {
	'use strict';

	var cfg    = window.themidevCase || {};
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var hasIO  = 'IntersectionObserver' in window;

	function onVisible( els, cb, threshold ) {
		if ( ! els.length ) {
			return;
		}
		if ( ! hasIO ) {
			els.forEach( cb );
			return;
		}
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					cb( entry.target );
					io.unobserve( entry.target );
				}
			} );
		}, { threshold: threshold || 0.4 } );
		els.forEach( function ( el ) { io.observe( el ); } );
	}

	/* ------------------------------------------------------------------
	 * Count-up results
	 * ------------------------------------------------------------------ */
	if ( ! reduce ) {
		onVisible( Array.prototype.slice.call( document.querySelectorAll( '.case-results [data-count]' ) ), function ( el ) {
			var original = el.textContent;
			var target   = parseFloat( el.getAttribute( 'data-count' ) );
			var decimals = ( el.getAttribute( 'data-count' ).split( '.' )[1] || '' ).length;
			if ( isNaN( target ) ) {
				return;
			}
			var start = null;
			var step  = function ( ts ) {
				if ( null === start ) {
					start = ts;
				}
				var p = Math.min( 1, ( ts - start ) / 1400 );
				el.textContent = ( target * ( 1 - Math.pow( 1 - p, 3 ) ) ).toFixed( decimals );
				if ( p < 1 ) {
					window.requestAnimationFrame( step );
				} else {
					el.textContent = original;
				}
			};
			window.requestAnimationFrame( step );
		}, 0.6 );
	}

	/* ------------------------------------------------------------------
	 * Comparison bars
	 * ------------------------------------------------------------------ */
	var compares = Array.prototype.slice.call( document.querySelectorAll( '.case__compare' ) );
	if ( ! reduce && hasIO ) {
		compares.forEach( function ( c ) { c.classList.add( 'is-pending' ); } );
		onVisible( compares, function ( c ) {
			window.requestAnimationFrame( function () { c.classList.remove( 'is-pending' ); } );
		}, 0.35 );
	}

	/* ------------------------------------------------------------------
	 * TOC scroll-spy
	 * ------------------------------------------------------------------ */
	var links   = Array.prototype.slice.call( document.querySelectorAll( '.case__toc-link' ) );
	var targets = [];
	var map     = {};
	links.forEach( function ( link ) {
		var id = decodeURIComponent( ( link.getAttribute( 'href' ) || '' ).slice( 1 ) );
		var el = id && document.getElementById( id );
		if ( el ) {
			map[ id ] = link;
			targets.push( el );
		}
	} );

	if ( targets.length ) {
		var current = null;
		var ticking = false;
		var spy = function () {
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
				links.forEach( function ( l ) { l.classList.toggle( 'is-active', l === map[ active.id ] ); } );
			}
			ticking = false;
		};
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				window.requestAnimationFrame( spy );
				ticking = true;
			}
		}, { passive: true } );
		spy();
	}

	/* ------------------------------------------------------------------
	 * Gallery lightbox
	 * ------------------------------------------------------------------ */
	var box = document.querySelector( '.case-lightbox' );
	var openers = Array.prototype.slice.call( document.querySelectorAll( '.case-gallery__open' ) );
	if ( ! box || ! openers.length ) {
		return;
	}

	var img     = box.querySelector( '.case-lightbox__img' );
	var caption = box.querySelector( '.case-lightbox__caption' );
	var count   = box.querySelector( '.case-lightbox__count' );
	var prev    = box.querySelector( '.case-lightbox__nav--prev' );
	var next    = box.querySelector( '.case-lightbox__nav--next' );
	var close   = box.querySelector( '.case-lightbox__close' );
	var index   = 0;
	var lastFocus = null;

	var items = openers.map( function ( btn ) {
		var thumb = btn.querySelector( 'img' );
		return {
			src: btn.getAttribute( 'data-full' ) || ( thumb ? thumb.currentSrc || thumb.src : '' ),
			alt: thumb ? thumb.alt : '',
			caption: btn.getAttribute( 'data-caption' ) || ''
		};
	} );

	function show( i ) {
		index = ( i + items.length ) % items.length;
		var item = items[ index ];
		img.style.animation = 'none';
		void img.offsetWidth; // Restart the zoom animation.
		img.style.animation = '';
		img.src = item.src;
		img.alt = item.alt;
		caption.textContent = item.caption;
		caption.hidden = ! item.caption;
		count.textContent = ( cfg.count || '%1$s of %2$s' ).replace( '%1$s', index + 1 ).replace( '%2$s', items.length );
		prev.hidden = next.hidden = items.length < 2;
		// Preload neighbours.
		[ index - 1, index + 1 ].forEach( function ( n ) {
			var it = items[ ( n + items.length ) % items.length ];
			if ( it ) {
				( new Image() ).src = it.src;
			}
		} );
	}

	function open( i ) {
		lastFocus = document.activeElement;
		box.hidden = false;
		document.body.style.overflow = 'hidden';
		show( i );
		close.focus();
	}

	function shut() {
		box.hidden = true;
		document.body.style.overflow = '';
		if ( lastFocus ) {
			lastFocus.focus();
		}
	}

	openers.forEach( function ( btn, i ) {
		btn.addEventListener( 'click', function () { open( i ); } );
	} );
	close.addEventListener( 'click', shut );
	box.querySelector( '.case-lightbox__backdrop' ).addEventListener( 'click', shut );
	prev.addEventListener( 'click', function () { show( index - 1 ); } );
	next.addEventListener( 'click', function () { show( index + 1 ); } );

	document.addEventListener( 'keydown', function ( e ) {
		if ( box.hidden ) {
			return;
		}
		if ( 'Escape' === e.key ) {
			shut();
		} else if ( 'ArrowLeft' === e.key ) {
			show( index - 1 );
		} else if ( 'ArrowRight' === e.key ) {
			show( index + 1 );
		} else if ( 'Tab' === e.key ) {
			// Keep focus inside the dialog.
			var focusable = Array.prototype.filter.call( box.querySelectorAll( 'button' ), function ( b ) { return ! b.hidden; } );
			var first = focusable[ 0 ];
			var last  = focusable[ focusable.length - 1 ];
			if ( e.shiftKey && document.activeElement === first ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && document.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		}
	} );

	// Swipe on touch screens.
	var startX = null;
	box.addEventListener( 'touchstart', function ( e ) { startX = e.touches[0].clientX; }, { passive: true } );
	box.addEventListener( 'touchend', function ( e ) {
		if ( null === startX ) {
			return;
		}
		var dx = e.changedTouches[0].clientX - startX;
		if ( Math.abs( dx ) > 50 ) {
			show( index + ( dx < 0 ? 1 : -1 ) );
		}
		startX = null;
	}, { passive: true } );
}() );
