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

		/** Scroll one track-width in the given direction. */
		function scrollByPage( direction ) {
			track.scrollBy( { left: direction * track.clientWidth, behavior: 'smooth' } );
		}

		if ( prev ) {
			prev.removeAttribute( 'disabled' );
			prev.addEventListener( 'click', function () {
				scrollByPage( -1 );
			} );
		}

		if ( next ) {
			next.addEventListener( 'click', function () {
				scrollByPage( 1 );
			} );
		}

		/**
		 * Update the counter and the prev/next disabled state from scroll position.
		 * Debounced with a timer rather than run on every scroll event, which can fire
		 * dozens of times per frame during a smooth-scroll animation.
		 *
		 * Both the current page AND the total are recomputed from the track's actual
		 * width every time, not just read from the server-rendered value -- per-page
		 * changes at each breakpoint (1 mobile / 2 tablet / 3 desktop), so a fixed
		 * server-rendered total would drift out of sync with reality (e.g. showing
		 * "04 of 02" on mobile once a user paged past the desktop-assumed total).
		 */
		var scrollTimer = null;

		function syncFromScroll() {
			var pageWidth = track.clientWidth || 1;
			/*
			 * Math.ceil, not Math.round: a trailing partial page (e.g. 4 cards at 3 per
			 * page = 1 full page + 1 leftover card) is still a real page a user needs to
			 * reach. Rounding it down to the nearest whole page disables Next one page
			 * early and strands that last card behind a disabled button.
			 */
			var totalPages = Math.max( 1, Math.ceil( track.scrollWidth / pageWidth ) );

			var atStart = track.scrollLeft <= 1;
			var atEnd = track.scrollLeft >= track.scrollWidth - track.clientWidth - 1;

			/*
			 * A partial trailing page means the true max scrollLeft is less than a full
			 * pageWidth multiple, so naively dividing scrollLeft by pageWidth under-counts
			 * right at that boundary (e.g. sitting at the true scroll end could still
			 * divide out to page 1 of 2). Anchoring the start/end boundaries explicitly
			 * and only dividing for the pages in between avoids that.
			 */
			var page;
			if ( atEnd ) {
				page = totalPages;
			} else if ( atStart ) {
				page = 1;
			} else {
				page = Math.min( totalPages, Math.round( track.scrollLeft / pageWidth ) + 1 );
			}

			if ( currentEl ) {
				currentEl.textContent = String( page ).padStart( 2, '0' );
			}

			if ( totalEl ) {
				totalEl.textContent = String( totalPages ).padStart( 2, '0' );
			}

			if ( prev ) {
				prev.disabled = atStart;
			}

			if ( next ) {
				next.disabled = atEnd || totalPages <= 1;
			}
		}

		track.addEventListener( 'scroll', function () {
			window.clearTimeout( scrollTimer );
			scrollTimer = window.setTimeout( syncFromScroll, 100 );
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
	 * Boot
	 * ===================================================================== */

	function init() {
		initAnnouncement();
		initMobileNav();
		initStickyHeader();
		initCarousels();
		initOfficeFilter();
	}

	// The script is deferred, so the DOM is parsed; the guard covers a stray sync load.
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
