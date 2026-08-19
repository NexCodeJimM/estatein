/**
 * Estatein — front-end behaviour.
 *
 * One file, deferred, no dependencies. There is no build step in this project, so a
 * single well-sectioned file beats several small ones: same organisation, one request
 * instead of four. Each module is an isolated factory that no-ops when its markup is
 * absent, so nothing here can throw on a page that does not use it.
 *
 * Modules:
 *   1. Announcement bar  — dismissal, persisted per browser
 *   2. Mobile navigation — off-canvas panel, focus trap, scroll lock
 *   3. Sticky header     — condensed state via IntersectionObserver
 */
( function () {
	'use strict';

	/** Key under which the announcement dismissal is remembered. */
	var ANNOUNCEMENT_KEY = 'estatein:announcement-dismissed';

	/** Viewport at which the desktop navigation replaces the off-canvas panel. */
	var DESKTOP_QUERY = '(min-width: 64rem)';

	/**
	 * localStorage can throw — Safari private mode, disabled cookies, quota. Every
	 * access goes through these so a storage failure degrades to "not dismissed"
	 * rather than taking down the rest of the script.
	 */
	var storage = {
		get: function ( key ) {
			try {
				return window.localStorage.getItem( key );
			} catch ( error ) {
				return null;
			}
		},
		set: function ( key, value ) {
			try {
				window.localStorage.setItem( key, value );
			} catch ( error ) {
				/* Non-fatal: the bar simply reappears next visit. */
			}
		},
	};

	/** Elements that can hold focus, in document order. */
	var FOCUSABLE = [
		'a[href]',
		'button:not([disabled])',
		'input:not([disabled]):not([type="hidden"])',
		'select:not([disabled])',
		'textarea:not([disabled])',
		'[tabindex]:not([tabindex="-1"])',
	].join( ',' );

	/**
	 * Collect the focusable descendants that are actually reachable.
	 *
	 * offsetParent filters out anything display:none; the width/height check catches
	 * visibility:hidden and zero-size elements that offsetParent still reports.
	 *
	 * @param {Element} root Container to search.
	 * @return {Element[]} Reachable focusable elements.
	 */
	function getFocusable( root ) {
		return Array.prototype.filter.call(
			root.querySelectorAll( FOCUSABLE ),
			function ( el ) {
				return el.offsetParent !== null || el.getClientRects().length > 0;
			}
		);
	}

	/* =====================================================================
	 * 1. Announcement bar
	 * ===================================================================== */

	function initAnnouncement() {
		var bar = document.querySelector( '[data-announcement]' );

		if ( ! bar ) {
			return;
		}

		var dismiss = bar.querySelector( '[data-announcement-dismiss]' );

		if ( ! dismiss ) {
			return;
		}

		dismiss.addEventListener( 'click', function () {
			storage.set( ANNOUNCEMENT_KEY, '1' );

			/*
			 * Remove rather than hide. The bar is a landmark (<aside>); leaving a
			 * display:none landmark in the DOM is harmless but removing it keeps the
			 * accessibility tree honest, and the header's sticky offset recalculates.
			 */
			bar.parentNode.removeChild( bar );
			document.documentElement.classList.add( 'has-announcement-dismissed' );
		} );
	}

	/* =====================================================================
	 * 2. Mobile navigation
	 * ===================================================================== */

	function initMobileNav() {
		var toggle = document.querySelector( '[data-nav-toggle]' );
		var panel = document.querySelector( '[data-nav-panel]' );

		if ( ! toggle || ! panel ) {
			return;
		}

		var closeButton = panel.querySelector( '[data-nav-close]' );
		var desktop = window.matchMedia( DESKTOP_QUERY );
		var isOpen = false;

		/**
		 * Lock background scrolling without shifting the layout.
		 *
		 * Removing the scrollbar changes the viewport width, which visibly jumps the
		 * page. Compensating with padding on <body> keeps everything still. The value
		 * is measured before the lock is applied, while the scrollbar still exists.
		 *
		 * @param {boolean} locked Whether to lock.
		 */
		function setScrollLock( locked ) {
			if ( locked ) {
				var gap = window.innerWidth - document.documentElement.clientWidth;
				document.body.style.paddingRight = gap > 0 ? gap + 'px' : '';
				document.body.classList.add( 'has-nav-open' );
			} else {
				document.body.classList.remove( 'has-nav-open' );
				document.body.style.paddingRight = '';
			}
		}

		function open() {
			if ( isOpen ) {
				return;
			}

			isOpen = true;
			panel.hidden = false;
			panel.removeAttribute( 'inert' );
			toggle.setAttribute( 'aria-expanded', 'true' );
			setScrollLock( true );

			// Move focus into the panel so the next Tab stays inside it.
			var focusable = getFocusable( panel );
			( closeButton || focusable[ 0 ] || panel ).focus();
		}

		/**
		 * Close the panel.
		 *
		 * @param {boolean} returnFocus Whether to send focus back to the toggle. False
		 *                              when closing because the viewport grew, since the
		 *                              toggle is hidden at that point and focusing a
		 *                              hidden element would drop focus to <body>.
		 */
		function close( returnFocus ) {
			if ( ! isOpen ) {
				return;
			}

			isOpen = false;
			toggle.setAttribute( 'aria-expanded', 'false' );
			setScrollLock( false );

			/*
			 * Blur anything inside the panel before making it inert. Marking an element
			 * inert while it still contains focus leaves the document with no focused
			 * element in some browsers.
			 */
			if ( panel.contains( document.activeElement ) ) {
				document.activeElement.blur();
			}

			panel.setAttribute( 'inert', '' );
			panel.hidden = true;

			if ( returnFocus !== false ) {
				toggle.focus();
			}
		}

		toggle.addEventListener( 'click', function () {
			if ( isOpen ) {
				close();
			} else {
				open();
			}
		} );

		if ( closeButton ) {
			closeButton.addEventListener( 'click', function () {
				close();
			} );
		}

		// Clicking the scrim (the panel itself, outside its inner card) closes.
		panel.addEventListener( 'click', function ( event ) {
			if ( event.target === panel ) {
				close();
			}
		} );

		// Following a link inside the panel should close it behind you.
		panel.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a[href]' ) ) {
				close( false );
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( ! isOpen ) {
				return;
			}

			if ( event.key === 'Escape' ) {
				event.preventDefault();
				close();
				return;
			}

			if ( event.key !== 'Tab' ) {
				return;
			}

			// Focus trap: wrap at both ends of the panel's focusable range.
			var focusable = getFocusable( panel );

			if ( ! focusable.length ) {
				return;
			}

			var first = focusable[ 0 ];
			var last = focusable[ focusable.length - 1 ];

			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		} );

		/*
		 * Rotating to landscape or resizing past the desktop breakpoint hides the
		 * toggle. Close the panel so the page is not left scroll-locked behind an
		 * invisible overlay.
		 *
		 * Listens to window 'resize' rather than MediaQueryList's own 'change' event --
		 * the two are equivalent on a real resize or rotation, but 'resize' is the one
		 * guaranteed to fire under every viewport-change mechanism.
		 *
		 * Debounced with setTimeout, not requestAnimationFrame. rAF callbacks are
		 * throttled or fully suspended by the browser while a tab is backgrounded or
		 * not actively compositing, which would leave the panel open (and the page
		 * scroll-locked) indefinitely if a resize happened to land in that window.
		 * setTimeout keeps running -- clamped to roughly once a second in a background
		 * tab, but it still runs -- so the close is only ever delayed, never dropped.
		 */
		var resizeTimer = null;

		window.addEventListener( 'resize', function () {
			window.clearTimeout( resizeTimer );

			resizeTimer = window.setTimeout( function () {
				if ( desktop.matches ) {
					close( false );
				}
			}, 150 );
		} );
	}

	/* =====================================================================
	 * 3. Sticky header
	 * ===================================================================== */

	function initStickyHeader() {
		var header = document.querySelector( '[data-site-header]' );
		var sentinel = document.querySelector( '[data-header-sentinel]' );

		if ( ! header || ! sentinel || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}

		/*
		 * Observing a zero-height sentinel above the header costs one callback per
		 * crossing, versus a scroll handler firing on every frame.
		 */
		var observer = new IntersectionObserver(
			function ( entries ) {
				header.classList.toggle( 'is-scrolled', ! entries[ 0 ].isIntersecting );
			},
			{ threshold: 0 }
		);

		observer.observe( sentinel );
	}

	/* =====================================================================
	 * 4. Carousels (Featured Properties, Testimonials, FAQ, Valued Clients)
	 * ===================================================================== */

	/**
	 * Wire one carousel's prev/next buttons and keep its "N of N" counter in sync.
	 *
	 * The track itself needs no JS to be usable -- it is a native scroll container.
	 * This only adds the button convenience and the live counter on top.
	 *
	 * @param {Element} root A [data-carousel] element.
	 */
	function initCarousel( root ) {
		var track = root.querySelector( '[data-carousel-track]' );
		var prev = root.querySelector( '[data-carousel-prev]' );
		var next = root.querySelector( '[data-carousel-next]' );
		var currentEl = root.querySelector( '[data-carousel-current]' );
		var totalEl = root.querySelector( '[data-carousel-total]' );

		if ( ! track ) {
			return;
		}

		/**
		 * Width of one card plus the gap between cards.
		 *
		 * Read from the live DOM rather than assumed, because the number of visible
		 * cards changes at each breakpoint (1 mobile / 2 tablet / 3 desktop).
		 *
		 * @return {number} Step distance in pixels.
		 */
		function cardStep() {
			var first = track.children[ 0 ];

			if ( ! first ) {
				return track.clientWidth || 1;
			}

			var second = track.children[ 1 ];

			// Distance between two adjacent card starts already includes the gap.
			if ( second ) {
				var delta = second.getBoundingClientRect().left - first.getBoundingClientRect().left;
				if ( delta > 0 ) {
					return delta;
				}
			}

			return first.getBoundingClientRect().width || track.clientWidth || 1;
		}

		/**
		 * Scroll by exactly one card in the given direction.
		 *
		 * Clamped to the track's own range and dispatched as an absolute scrollTo
		 * rather than a relative scrollBy, so the destination is known up front --
		 * which lets the counter and the button states update from it immediately
		 * instead of waiting on the debounced scroll listener. Nothing else drove
		 * them before, so a smooth scroll that got interrupted (or a browser that
		 * coalesced the events) left "01 of 60" on screen next to a moved track.
		 *
		 * @param {number} direction -1 for previous, 1 for next.
		 */
		function scrollByCard( direction ) {
			var max = Math.max( 0, track.scrollWidth - track.clientWidth );
			var target = Math.min( max, Math.max( 0, track.scrollLeft + ( direction * cardStep() ) ) );

			track.scrollTo( { left: target, behavior: 'smooth' } );
			syncFromScroll( target );
		}

		if ( prev ) {
			prev.removeAttribute( 'disabled' );
			prev.addEventListener( 'click', function () {
				scrollByCard( -1 );
			} );
		}

		if ( next ) {
			next.addEventListener( 'click', function () {
				scrollByCard( 1 );
			} );
		}

		/**
		 * Sync the "N of M" counter and the prev/next disabled state to scroll position.
		 *
		 * Debounced with a timer rather than run on every scroll event, which can fire
		 * dozens of times per frame during a smooth-scroll animation.
		 */
		var scrollTimer = null;

		/**
		 * @param {number} [position] Scroll position to read state from. Defaults to
		 *                            the track's current one; scrollByCard passes the
		 *                            position it is animating towards.
		 */
		function syncFromScroll( position ) {
			var step = cardStep();
			var total = track.children.length;
			var left = 'number' === typeof position ? position : track.scrollLeft;

			var atStart = left <= 1;
			var atEnd = left >= track.scrollWidth - track.clientWidth - 1;

			// Index of the leading visible card, 1-based.
			var index = Math.min( total, Math.round( left / step ) + 1 );

			if ( atStart ) {
				index = 1;
			}

			if ( currentEl ) {
				currentEl.textContent = String( index ).padStart( 2, '0' );
			}

			if ( totalEl ) {
				totalEl.textContent = String( total ).padStart( 2, '0' );
			}

			if ( prev ) {
				prev.disabled = atStart;
			}

			if ( next ) {
				next.disabled = atEnd;
			}
		}

		// Still listen, so dragging/swiping the track by hand stays in sync too.
		track.addEventListener( 'scroll', function () {
			window.clearTimeout( scrollTimer );
			scrollTimer = window.setTimeout( function () {
				syncFromScroll();
			}, 100 );
		} );

		// Recompute on resize: the step size changes with the breakpoint.
		var resizeTimer = null;
		window.addEventListener( 'resize', function () {
			window.clearTimeout( resizeTimer );
			resizeTimer = window.setTimeout( function () {
				syncFromScroll();
			}, 150 );
		} );

		syncFromScroll();
	}

	function initCarousels() {
		var carousels = document.querySelectorAll( '[data-carousel]' );

		Array.prototype.forEach.call( carousels, initCarousel );
	}

	/* =====================================================================
	 * 5. Office location filter (Contact page)
	 * ===================================================================== */

	/**
	 * Filter the office cards by category.
	 *
	 * Safe no-JS fallback: every office card is server-rendered visible with no
	 * hidden attribute, so a JS-less visitor simply sees the unfiltered full list --
	 * never a filter UI they have no way to operate.
	 */
	function initOfficeFilter() {
		var root = document.querySelector( '[data-office-filter]' );

		if ( ! root ) {
			return;
		}

		var buttons = root.querySelectorAll( '[data-office-filter-btn]' );
		var cards = document.querySelectorAll( '[data-office-category]' );
		var empty = document.querySelector( '[data-office-empty]' );

		Array.prototype.forEach.call( buttons, function ( button ) {
			button.addEventListener( 'click', function () {
				var filter = button.getAttribute( 'data-filter' );
				var visibleCount = 0;

				Array.prototype.forEach.call( buttons, function ( b ) {
					b.classList.toggle( 'is-active', b === button );
					b.setAttribute( 'aria-pressed', b === button ? 'true' : 'false' );
				} );

				Array.prototype.forEach.call( cards, function ( card ) {
					var matches = 'all' === filter || card.getAttribute( 'data-office-category' ) === filter;
					card.hidden = ! matches;
					if ( matches ) {
						visibleCount++;
					}
				} );

				if ( empty ) {
					empty.hidden = visibleCount > 0;
				}
			} );
		} );
	}

	/* =====================================================================
	 * 6. Forms (enquiry + contact) -- progressive enhancement over admin-post.php
	 * ===================================================================== */

	/**
	 * Submit a [data-form] with fetch() instead of a full page load.
	 *
	 * The server is still the authority: it validates, saves, mails, and returns the
	 * same result object it would otherwise stash for the redirect, only as JSON (it
	 * switches on the X-Requested-With header). This function just paints that answer
	 * into the status region and the per-field error slots that the template already
	 * rendered -- so with JS off the form works identically, and with JS on nothing is
	 * duplicated client-side that the server already decides.
	 *
	 * @param {HTMLFormElement} form
	 */
	function initForm( form ) {
		var status = form.querySelector( '[data-form-status]' );
		var submit = form.querySelector( '[type="submit"]' );

		function clearErrors() {
			Array.prototype.forEach.call( form.querySelectorAll( '[data-form-error]' ), function ( slot ) {
				slot.textContent = '';
				slot.hidden = true;
			} );
			Array.prototype.forEach.call( form.querySelectorAll( '[aria-invalid="true"]' ), function ( field ) {
				field.removeAttribute( 'aria-invalid' );
			} );
		}

		function showStatus( message, ok ) {
			if ( ! status ) {
				return;
			}
			status.textContent = message;
			status.classList.toggle( 'form-status--success', ok );
			status.classList.toggle( 'form-status--error', ! ok );
			status.hidden = false;
		}

		function showErrors( errors ) {
			var first = null;

			Object.keys( errors ).forEach( function ( key ) {
				var slot = form.querySelector( '[data-form-error="' + key + '"]' );
				var field = form.elements[ key ];

				if ( slot ) {
					slot.textContent = errors[ key ];
					slot.hidden = false;
				}

				// RadioNodeList for grouped names; take the first real element.
				if ( field && ! field.tagName && field.length ) {
					field = field[ 0 ];
				}

				if ( field && field.setAttribute ) {
					field.setAttribute( 'aria-invalid', 'true' );
					if ( ! first ) {
						first = field;
					}
				}
			} );

			// Land focus on the first problem so keyboard and screen-reader users are taken to it.
			if ( first && first.focus ) {
				first.focus();
			}
		}

		form.addEventListener( 'submit', function ( event ) {
			// Let the browser do it the old way if fetch is missing (very old engines only).
			if ( ! window.fetch || ! window.FormData ) {
				return;
			}

			event.preventDefault();
			clearErrors();

			if ( submit ) {
				submit.disabled = true;
			}

			/*
			 * getAttribute, not form.action: the hidden <input name="action"> that
			 * admin-post.php requires shadows the form's own .action property with the
			 * input element, so form.action is an HTMLInputElement here, and fetch()
			 * stringifies it to "[object HTMLInputElement]" -- a 404. Bitten by it.
			 */
			fetch( form.getAttribute( 'action' ), {
				method: 'POST',
				body: new FormData( form ),
				credentials: 'same-origin',
				headers: { 'X-Requested-With': 'fetch' }
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( result ) {
					showStatus( result.message, !! result.ok );

					if ( result.ok ) {
						form.reset();
						// Move focus to the confirmation so it is read out and seen.
						if ( status ) {
							status.setAttribute( 'tabindex', '-1' );
							status.focus();
						}
					} else if ( result.errors ) {
						showErrors( result.errors );
					}
				} )
				.catch( function () {
					// Network or parse failure: fall back to a real submit so nothing is lost.
					form.submit();
				} )
				.then( function () {
					if ( submit ) {
						submit.disabled = false;
					}
				} );
		} );
	}

	function initForms() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-form]' ), initForm );
	}

	/* =====================================================================
	 * 7. Property gallery -- thumbnails drive the two large frames
	 * ===================================================================== */

	/**
	 * The markup is complete without this: thumbnails link to full-size files and the
	 * two frames show the first pair. This adds the comp's behaviour on top -- click a
	 * thumbnail (or the pager) and the frames swap to that pair -- by copying the
	 * thumbnail's full-size URL into the frame images, so there is no second list of
	 * sources to keep in sync with the PHP.
	 *
	 * @param {Element} root A [data-gallery] element.
	 */
	function initGallery( root ) {
		var thumbs = Array.prototype.slice.call( root.querySelectorAll( '[data-gallery-thumb]' ) );
		var frames = Array.prototype.slice.call( root.querySelectorAll( '[data-gallery-frame] img' ) );
		var pager = root.querySelector( '[data-gallery-pager]' );
		var dots = Array.prototype.slice.call( root.querySelectorAll( '[data-gallery-dot]' ) );
		var status = root.querySelector( '[data-gallery-status]' );
		var total = thumbs.length;
		var start = 0;

		if ( total < 2 || frames.length < 2 ) {
			return;
		}

		function srcOf( thumb ) {
			return thumb.getAttribute( 'href' );
		}

		function show( index ) {
			// Keep the pair in range: the last pair may be (n-2, n-1), never (n-1, n).
			start = Math.max( 0, Math.min( index, total - 2 ) );

			frames[ 0 ].src = srcOf( thumbs[ start ] );
			frames[ 0 ].removeAttribute( 'srcset' );
			frames[ 1 ].src = srcOf( thumbs[ start + 1 ] );
			frames[ 1 ].removeAttribute( 'srcset' );

			thumbs.forEach( function ( thumb, i ) {
				thumb.classList.toggle( 'is-current', i === start || i === start + 1 );
			} );

			// The final pair can start on an odd index (8 of 9 → photos 8+9); it still owns the last dot.
			var pair = start >= total - 2 ? dots.length - 1 : Math.floor( start / 2 );
			dots.forEach( function ( dot, i ) {
				dot.classList.toggle( 'is-active', i === pair );
			} );

			if ( status ) {
				status.textContent = 'Showing photos ' + ( start + 1 ) + ' and ' + ( start + 2 ) + ' of ' + total;
			}
		}

		thumbs.forEach( function ( thumb, i ) {
			thumb.addEventListener( 'click', function ( event ) {
				// A modified click (cmd/ctrl/middle) keeps the native "open full size" link.
				if ( event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0 ) {
					return;
				}
				event.preventDefault();
				show( i );
			} );
		} );

		if ( pager ) {
			pager.removeAttribute( 'hidden' );
			var prev = pager.querySelector( '[data-gallery-prev]' );
			var next = pager.querySelector( '[data-gallery-next]' );

			if ( prev ) {
				prev.addEventListener( 'click', function () {
					show( start - 2 );
				} );
			}
			if ( next ) {
				next.addEventListener( 'click', function () {
					show( start + 2 );
				} );
			}
		}
	}

	function initGalleries() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-gallery]' ), initGallery );
	}

	/* =====================================================================
	 * Boot
	 * ===================================================================== */

	function init() {
		initAnnouncement();
		initMobileNav();
		initStickyHeader();
		initCarousels();
		initOfficeFilter();
		initForms();
		initGalleries();
	}

	// The script is deferred, so the DOM is parsed; the guard covers a stray sync load.
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
