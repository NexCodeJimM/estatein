<?php
/**
 * Inline SVG icon registry.
 *
 * One source of truth for every icon in the theme. Icons are inlined rather than loaded
 * from a sprite sheet or an icon font because:
 *
 * - they inherit currentColor, so a single definition works on every background;
 * - there is no extra HTTP request and no flash of unstyled icon;
 * - an icon font would announce junk characters to screen readers.
 *
 * Every icon is rendered aria-hidden with focusable="false" (the latter for IE/Edge
 * legacy, which otherwise puts SVGs in the tab order). Icons are decorative by
 * definition here -- any meaning must be carried by adjacent text or an explicit label
 * on the parent control.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The icon registry.
 *
 * Each entry is the inner markup of a 24x24 icon, except where a custom viewBox is
 * needed (declared via the 'viewbox' key).
 *
 * @return array<string, array{viewbox?: string, path: string}>
 */
function estatein_icon_registry() {
	static $icons = null;

	if ( null !== $icons ) {
		return $icons;
	}

	$icons = array(

		/*
		 * The Estatein mark: exact vector paths from the client-supplied logo.svg (four
		 * quarter-circle petals meeting at a shared centre point), not a hand traced
		 * approximation -- replaced after the client provided the real asset.
		 * This is also the fallback if an editor never uploads a real logo under
		 * Appearance > Customize > Site Identity (see estatein_get_logo()).
		 */
		/*
		 * Full Estatein lockup -- mark plus wordmark -- taken verbatim from the
		 * client-supplied logo.svg. The mark keeps the brand purple via the accent
		 * token; the wordmark inherits currentColor so it works on any background.
		 */
		'logo' => array(
			'viewbox' => '0 0 114 34',
			'path'    => '<path d="M17.3333 34C7.94555 34 0.333328 26.3878 0.333328 17H17.3333V34Z" fill="var(--color-accent)"/><path d="M0.333328 0C9.72111 0 17.3333 7.61222 17.3333 17H0.333328V0Z" fill="var(--color-accent)"/><path d="M17.3333 34C26.7211 34 34.3333 26.3878 34.3333 17H17.3333V34Z" fill="var(--color-accent)"/><path d="M34.3333 17C34.3333 7.61222 26.7211 0 17.3333 0V17H34.3333Z" fill="var(--color-accent)"/><path d="M111.414 24.6927V19.0212C111.414 18.3661 111.203 17.8269 110.78 17.4037C110.37 16.9806 109.838 16.769 109.183 16.769C108.746 16.769 108.357 16.8646 108.016 17.0557C107.674 17.2468 107.408 17.5129 107.217 17.8542C107.026 18.1954 106.93 18.5844 106.93 19.0212L106.05 18.5298C106.05 17.7791 106.214 17.1171 106.541 16.5438C106.869 15.9569 107.32 15.4996 107.893 15.172C108.48 14.8308 109.135 14.6602 109.858 14.6602C110.595 14.6602 111.251 14.8513 111.824 15.2334C112.397 15.602 112.848 16.0865 113.175 16.6871C113.503 17.2741 113.667 17.8883 113.667 18.5298V24.6927H111.414ZM104.678 24.6927V14.8649H106.93V24.6927H104.678Z" fill="currentColor"/><path d="M99.9002 24.6927V14.8649H102.152V24.6927H99.9002ZM101.026 13.0632C100.644 13.0632 100.323 12.9335 100.064 12.6742C99.8183 12.4148 99.6954 12.094 99.6954 11.7119C99.6954 11.3297 99.8183 11.0089 100.064 10.7496C100.323 10.4902 100.644 10.3605 101.026 10.3605C101.422 10.3605 101.743 10.4902 101.989 10.7496C102.234 11.0089 102.357 11.3297 102.357 11.7119C102.357 12.094 102.234 12.4148 101.989 12.6742C101.743 12.9335 101.422 13.0632 101.026 13.0632Z" fill="currentColor"/><path d="M93.5083 24.8974C92.5255 24.8974 91.6383 24.679 90.8466 24.2422C90.0686 23.7918 89.4475 23.1776 88.9834 22.3995C88.533 21.6215 88.3078 20.7479 88.3078 19.7788C88.3078 18.8097 88.533 17.9429 88.9834 17.1785C89.4339 16.4005 90.0413 15.7863 90.8057 15.3358C91.5837 14.8854 92.4436 14.6602 93.3855 14.6602C94.3 14.6602 95.1053 14.8717 95.8015 15.2949C96.5112 15.718 97.0641 16.2981 97.4599 17.0352C97.8694 17.7723 98.0741 18.6117 98.0741 19.5536C98.0741 19.7174 98.0605 19.888 98.0332 20.0654C98.0195 20.2292 97.9922 20.4135 97.9513 20.6183H89.8843V18.7755H96.7842L95.9448 19.5126C95.9175 18.912 95.8015 18.407 95.5967 17.9975C95.392 17.588 95.0985 17.2741 94.7163 17.0557C94.3478 16.8373 93.8905 16.7281 93.3445 16.7281C92.7712 16.7281 92.273 16.8509 91.8499 17.0966C91.4267 17.3423 91.0991 17.6904 90.8671 18.1408C90.6351 18.5776 90.519 19.1031 90.519 19.7174C90.519 20.3316 90.6419 20.8708 90.8876 21.3349C91.1333 21.7989 91.4813 22.1607 91.9318 22.42C92.3822 22.6657 92.9009 22.7886 93.4878 22.7886C93.9929 22.7886 94.457 22.6998 94.8801 22.5224C95.3169 22.3449 95.6854 22.0856 95.9857 21.7443L97.419 23.198C96.9412 23.7577 96.3611 24.1808 95.6786 24.4675C94.9961 24.7541 94.2727 24.8974 93.5083 24.8974Z" fill="currentColor"/><path d="M82.9793 24.6927V10.77H85.2315V24.6927H82.9793ZM80.6247 16.9124V14.8649H87.5861V16.9124H80.6247Z" fill="currentColor"/><path d="M73.7232 24.8974C72.836 24.8974 72.0306 24.6722 71.3072 24.2218C70.5974 23.7713 70.031 23.1639 69.6078 22.3995C69.1983 21.6215 68.9936 20.7547 68.9936 19.7993C68.9936 18.8301 69.1983 17.9634 69.6078 17.199C70.031 16.421 70.5974 15.8067 71.3072 15.3563C72.0306 14.8922 72.836 14.6602 73.7232 14.6602C74.4739 14.6602 75.136 14.824 75.7092 15.1515C76.2962 15.4655 76.7603 15.9023 77.1015 16.4619C77.4428 17.0216 77.6134 17.6563 77.6134 18.366V21.1915C77.6134 21.9013 77.4428 22.536 77.1015 23.0957C76.7739 23.6553 76.3167 24.0989 75.7297 24.4265C75.1428 24.7405 74.4739 24.8974 73.7232 24.8974ZM74.0918 22.7681C74.9244 22.7681 75.5932 22.4883 76.0983 21.9286C76.6169 21.369 76.8763 20.6524 76.8763 19.7788C76.8763 19.1919 76.7603 18.6732 76.5282 18.2227C76.2962 17.7723 75.9686 17.4242 75.5454 17.1785C75.136 16.9192 74.6514 16.7895 74.0918 16.7895C73.5458 16.7895 73.0612 16.9192 72.6381 17.1785C72.2286 17.4242 71.901 17.7723 71.6553 18.2227C71.4232 18.6732 71.3072 19.1919 71.3072 19.7788C71.3072 20.3657 71.4232 20.8844 71.6553 21.3349C71.901 21.7853 72.2286 22.1402 72.6381 22.3995C73.0612 22.6452 73.5458 22.7681 74.0918 22.7681ZM76.733 24.6927V22.0515L77.122 19.6559L76.733 17.2809V14.8649H78.9852V24.6927H76.733Z" fill="currentColor"/><path d="M63.644 24.6927V10.77H65.8962V24.6927H63.644ZM61.2894 16.9124V14.8649H68.2508V16.9124H61.2894Z" fill="currentColor"/><path d="M56.5664 24.8974C56.0204 24.8974 55.4949 24.8292 54.9899 24.6927C54.4848 24.5425 54.0207 24.3378 53.5976 24.0785C53.1745 23.8055 52.8059 23.4779 52.492 23.0957L53.9252 21.6625C54.2664 22.0583 54.6555 22.3586 55.0922 22.5633C55.5427 22.7544 56.0477 22.85 56.6074 22.85C57.1124 22.85 57.4946 22.7749 57.7539 22.6248C58.0133 22.4746 58.143 22.2562 58.143 21.9696C58.143 21.6693 58.0201 21.4372 57.7744 21.2734C57.5287 21.1096 57.208 20.9731 56.8121 20.8639C56.4299 20.7411 56.0204 20.6182 55.5836 20.4954C55.1605 20.3726 54.751 20.2088 54.3552 20.004C53.973 19.7856 53.659 19.4921 53.4133 19.1236C53.1676 18.7551 53.0448 18.2773 53.0448 17.6904C53.0448 17.0625 53.1881 16.5233 53.4748 16.0729C53.7751 15.6225 54.1914 15.2744 54.7237 15.0287C55.2697 14.783 55.9181 14.6602 56.6688 14.6602C57.4605 14.6602 58.1566 14.8035 58.7572 15.0901C59.3714 15.3631 59.8833 15.7794 60.2928 16.3391L58.8596 17.7723C58.5729 17.4174 58.2453 17.1512 57.8768 16.9738C57.5082 16.7963 57.0851 16.7076 56.6074 16.7076C56.1569 16.7076 55.8089 16.7759 55.5632 16.9124C55.3175 17.0489 55.1946 17.2468 55.1946 17.5061C55.1946 17.7791 55.3175 17.9907 55.5632 18.1408C55.8089 18.291 56.1228 18.4206 56.505 18.5298C56.9008 18.639 57.3103 18.7619 57.7335 18.8984C58.1703 19.0212 58.5797 19.1987 58.9619 19.4307C59.3578 19.6491 59.6786 19.9494 59.9242 20.3316C60.1699 20.7001 60.2928 21.1847 60.2928 21.7853C60.2928 22.7408 59.9584 23.4983 59.2895 24.058C58.6207 24.6176 57.713 24.8974 56.5664 24.8974Z" fill="currentColor"/><path d="M41.5823 24.6927V10.3605H43.9369V24.6927H41.5823ZM43.1998 24.6927V22.5429H51.2258V24.6927H43.1998ZM43.1998 18.407V16.3391H50.5297V18.407H43.1998ZM43.1998 12.5104V10.3605H51.1235V12.5104H43.1998Z" fill="currentColor"/>',
		),

		/* The mark alone, at the lockup's own coordinates -- used inside rings (contact
		   channels' social card) where the wordmark would not fit. currentColor so it
		   takes the ring's accent tint like the other glyphs. */
		'logo-mark' => array(
			'viewbox' => '0 0 34.3333 34',
			'path'    => '<path d="M17.3333 34C7.94555 34 0.333328 26.3878 0.333328 17H17.3333V34Z" fill="currentColor"/><path d="M0.333328 0C9.72111 0 17.3333 7.61222 17.3333 17H0.333328V0Z" fill="currentColor"/><path d="M17.3333 34C26.7211 34 34.3333 26.3878 34.3333 17H17.3333V34Z" fill="currentColor"/><path d="M34.3333 17C34.3333 7.61222 26.7211 0 17.3333 0V17H34.3333Z" fill="currentColor"/>',
		),

		'menu' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M3 6h18M3 12h18M3 18h18"/>',
		),

		'close' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>',
		),

		'arrow-right' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 12h16m-6-6 6 6-6 6"/>',
		),

		'arrow-up-right' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/>',
		),

		/*
		 * Paper plane pointing up-right with a diagonal fold slot and three motion
		 * dashes trailing off its tail -- traced from the "Say Hello" button on the
		 * About comp, where an earlier horizontal-slot plane read as the wrong glyph.
		 */
		'send' => array(
			'path' => '<path fill="currentColor" d="M20.6 3.4 3.6 10.2l6.9 2.9Z"/><path fill="currentColor" d="M20.6 3.4 11.9 14.3l1.6 6.3Z"/><path fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" d="m5 16.6 1.8-1.4M8.6 18l1.6-1.4M9.2 21.4l1.4-1.6"/>',
		),

		'mail' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m3.5 7.5 8.5 6 8.5-6"/>',
		),

		'facebook' => array(
			'path' => '<path fill="currentColor" d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5H16.7V3.6A21 21 0 0 0 14.3 3.5c-2.4 0-4 1.45-4 4.12V9.9H7.6V13h2.7v8Z"/>',
		),

		'linkedin' => array(
			'path' => '<path fill="currentColor" d="M6.94 8.4H4.1V21h2.84ZM5.52 3.5a1.65 1.65 0 1 0 0 3.3 1.65 1.65 0 0 0 0-3.3ZM20 13.6c0-3.06-1.63-4.48-3.8-4.48a3.28 3.28 0 0 0-2.98 1.64V8.4H9.4V21h2.83v-6.6c0-1.74.33-3.42 2.48-3.42 2.12 0 2.15 1.98 2.15 3.53V21H20Z"/>',
		),

		'twitter' => array(
			'path' => '<path fill="currentColor" d="M21 5.9a7 7 0 0 1-2 .56 3.5 3.5 0 0 0 1.53-1.93 7 7 0 0 1-2.22.85 3.49 3.49 0 0 0-5.95 3.18A9.9 9.9 0 0 1 5.2 4.92a3.49 3.49 0 0 0 1.08 4.66 3.5 3.5 0 0 1-1.58-.44v.05a3.49 3.49 0 0 0 2.8 3.42 3.5 3.5 0 0 1-1.58.06 3.49 3.49 0 0 0 3.26 2.42A7 7 0 0 1 3 16.53a9.87 9.87 0 0 0 5.35 1.57c6.42 0 9.93-5.32 9.93-9.93v-.45A7.1 7.1 0 0 0 21 5.9Z"/>',
		),

		/*
		 * The client card's two meta icons, traced off the About comp: a 2x2 grid of
		 * rounded squares for Domain, and an outlined lightning bolt for Category.
		 * (An earlier pass reused 'building' and 'chart', which are different glyphs.)
		 */
		'grid' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" d="M4 5.2A1.2 1.2 0 0 1 5.2 4h3.6A1.2 1.2 0 0 1 10 5.2v3.6A1.2 1.2 0 0 1 8.8 10H5.2A1.2 1.2 0 0 1 4 8.8ZM14 5.2A1.2 1.2 0 0 1 15.2 4h3.6A1.2 1.2 0 0 1 20 5.2v3.6A1.2 1.2 0 0 1 18.8 10h-3.6A1.2 1.2 0 0 1 14 8.8ZM4 15.2A1.2 1.2 0 0 1 5.2 14h3.6A1.2 1.2 0 0 1 10 15.2v3.6A1.2 1.2 0 0 1 8.8 20H5.2A1.2 1.2 0 0 1 4 18.8ZM14 15.2A1.2 1.2 0 0 1 15.2 14h3.6a1.2 1.2 0 0 1 1.2 1.2v3.6a1.2 1.2 0 0 1-1.2 1.2h-3.6a1.2 1.2 0 0 1-1.2-1.2Z"/>',
		),

		'bolt' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" d="M14.6 3 4.8 13.4h6.1L9.4 21l9.8-10.4h-6.1Z"/>',
		),

		/* Properties search bar: magnifier on the Find Property button, chevron on the
		   filter selects, and the three filter glyphs the shared set did not already
		   have (Pricing Range / Property Size / Build Year). */
		'search' => array(
			'path' => '<circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="m16 16 4.5 4.5"/>',
		),

		'chevron-down' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>',
		),

		'money' => array(
			'path' => '<rect x="2.5" y="6" width="19" height="12" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="2.75" fill="none" stroke="currentColor" stroke-width="1.7"/><path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" d="M6 12h.01M18 12h.01"/>',
		),

		'cube' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" d="M12 2.8 20 7v10l-8 4.2L4 17V7Z"/><path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" d="m4 7 8 4.2L20 7M12 11.2v10"/>',
		),

		'calendar' => array(
			'path' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" d="M3.5 9.5h17M8 3v3.5M16 3v3.5"/>',
		),

		/* Handset, for the enquiry form's "Preferred Contact Method" phone option. */
		'phone' => array(
			'path' => '<path fill="currentColor" d="M6.6 3.2c.5-.2 1 0 1.3.4l1.9 2.9c.3.5.2 1.1-.2 1.5L8.3 9.3a12 12 0 0 0 6.4 6.4l1.3-1.3c.4-.4 1-.5 1.5-.2l2.9 1.9c.4.3.6.8.4 1.3l-.9 2.4c-.2.5-.7.9-1.2.9A17 17 0 0 1 3.3 5.3c0-.5.4-1 .9-1.2Z"/>',
		),

		/* Services page card glyphs, drawn to the comp's pictograms: pie chart, coin
		   stack, megaphone, wrench, sparkles, flame and sun. Filled, since the comp's
		   are solid #A685FA shapes rather than strokes. */
		'pie' => array(
			'path' => '<path fill="currentColor" d="M11 3.05A9 9 0 1 0 20.95 13H11Z"/><path fill="currentColor" d="M13 2.05V11h8.95A9 9 0 0 0 13 2.05Z"/>',
		),

		'coins' => array(
			'path' => '<ellipse cx="12" cy="6" rx="7" ry="3" fill="currentColor"/><path fill="currentColor" d="M5 8.5c0 1.66 3.13 3 7 3s7-1.34 7-3v2c0 1.66-3.13 3-7 3s-7-1.34-7-3Zm0 4.5c0 1.66 3.13 3 7 3s7-1.34 7-3v2c0 1.66-3.13 3-7 3s-7-1.34-7-3Zm0 4.5c0 1.66 3.13 3 7 3s7-1.34 7-3v1.5c0 1.66-3.13 3-7 3s-7-1.34-7-3Z"/>',
		),

		'megaphone' => array(
			'path' => '<path fill="currentColor" d="M19.5 3.5a1 1 0 0 1 1.5.86v15.28a1 1 0 0 1-1.5.86L11 16H7a4 4 0 0 1 0-8h4Zm-12 6a2 2 0 0 0 0 4h1v-4Zm2.5 8v2.5a1 1 0 0 0 1 1h1.5a1 1 0 0 0 1-1V18Z"/>',
		),

		'wrench' => array(
			'path' => '<path fill="currentColor" d="M21.7 6.3a1 1 0 0 0-1.6-.3l-2.6 2.6-2.1-2.1 2.6-2.6a1 1 0 0 0-.3-1.6A6 6 0 0 0 9.6 9.9L3 16.5A2.1 2.1 0 0 0 6 19.5l6.6-6.6a6 6 0 0 0 7.6-7.1 1 1 0 0 0 1.5.5Z"/>',
		),

		'sparkles' => array(
			'path' => '<path fill="currentColor" d="M10 3l1.8 5.2L17 10l-5.2 1.8L10 17l-1.8-5.2L3 10l5.2-1.8ZM18 14l.9 2.6 2.6.9-2.6.9L18 21l-.9-2.6-2.6-.9 2.6-.9ZM18 2l.6 1.9 1.9.6-1.9.6L18 7l-.6-1.9-1.9-.6 1.9-.6Z"/>',
		),

		'flame' => array(
			'path' => '<path fill="currentColor" d="M12.5 2.5c.4 3.2 2.6 4.6 4 6.4A7.5 7.5 0 1 1 5 13c0-1.8.7-3.3 1.6-4.5.3 1 .9 1.8 1.8 2.2C8.6 7 10.3 4.2 12.5 2.5ZM12 11.5a3.3 3.3 0 0 0-1.7 2.7c-.5-.3-.8-.7-.9-1.2A3.5 3.5 0 0 0 8.5 16 3.5 3.5 0 0 0 12 19.5 3.5 3.5 0 0 0 15.5 16c0-2-1.7-3-3.5-4.5Z"/>',
		),

		'sun' => array(
			'path' => '<circle cx="12" cy="12" r="3.5" fill="currentColor"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 2.5v2.5M12 19v2.5M2.5 12H5M19 12h2.5M5.3 5.3l1.8 1.8M16.9 16.9l1.8 1.8M5.3 18.7l1.8-1.8M16.9 7.1l1.8-1.8"/>',
		),

		'star' => array(
			'path' => '<path fill="currentColor" d="m12 2 2.9 6.6 7.1.7-5.4 4.8 1.6 7-6.2-3.7-6.2 3.7 1.6-7-5.4-4.8 7.1-.7Z"/>',
		),

		/*
		 * Property spec pictograms (bed / bath / area / type / pin). Generic UI
		 * symbols, not brand elements, so hand-drawn to a consistent stroke style
		 * rather than traced from the design like the logo mark.
		 */
		'bed' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 18v-3.5A1.5 1.5 0 0 1 4.5 13H7a2 2 0 0 1 2 2v1M21 18v-3a2 2 0 0 0-2-2h-8M3 15h18M3 18v2M21 18v2"/>',
		),

		'bath' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 12V8a2 2 0 0 1 4 0M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-3ZM4 19v1M20 19v1"/>',
		),

		'building' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M6 21V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v17M9 7h.01M12 7h.01M9 11h.01M12 11h.01M9 15h.01M12 15h.01M14 21v-5h5v5M6 21h13"/>',
		),

		'area' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 9V5a1 1 0 0 1 1-1h4M20 9V5a1 1 0 0 0-1-1h-4M4 15v4a1 1 0 0 0 1 1h4M20 15v4a1 1 0 0 1-1 1h-4"/>',
		),

		'pin' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-7.58 7-12A7 7 0 0 0 5 9c0 4.42 7 12 7 12Z"/><circle cx="12" cy="9" r="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		),

		'chart' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 20V10M10 20V4M16 20v-7M21 20H3"/>',
		),

		'bulb' => array(
			'path' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 18h6M10 21h4M8 14a5 5 0 1 1 8 0c-.7.8-1.5 1.6-1.7 2.6a1 1 0 0 1-1 .8h-2.6a1 1 0 0 1-1-.8c-.2-1-1-1.8-1.7-2.6Z"/>',
		),

		'youtube' => array(
			'path' => '<path fill="currentColor" d="M21.55 7.9a2.5 2.5 0 0 0-1.76-1.77C18.23 5.7 12 5.7 12 5.7s-6.23 0-7.79.43A2.5 2.5 0 0 0 2.45 7.9 26.2 26.2 0 0 0 2 12a26.2 26.2 0 0 0 .45 4.1 2.5 2.5 0 0 0 1.76 1.77c1.56.43 7.79.43 7.79.43s6.23 0 7.79-.43a2.5 2.5 0 0 0 1.76-1.76A26.2 26.2 0 0 0 22 12a26.2 26.2 0 0 0-.45-4.1ZM10 15V9l5.2 3Z"/>',
		),
	);

	/**
	 * Filters the icon registry so a child theme can add or replace icons.
	 *
	 * @param array $icons Icon name => definition.
	 */
	return apply_filters( 'estatein_icon_registry', $icons );
}

/**
 * Build an inline SVG icon.
 *
 * @param string $name Icon name from the registry.
 * @param array  $args {
 *     Optional. Rendering options.
 *
 *     @type int|string $size  Square pixel size. Default 24.
 *     @type string     $class Extra class names appended to `.icon`.
 * }
 * @return string Escaped SVG markup, or an empty string when the icon is unknown.
 */
function estatein_get_icon( $name, $args = array() ) {
	$icons = estatein_icon_registry();

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$args = wp_parse_args(
		$args,
		array(
			'size'  => 24,
			'class' => '',
			'use'   => false,
		)
	);

	/*
	 * `use` => true emits a <use> reference instead of the paths and queues the symbol
	 * for the sprite printed in the footer (estatein_print_icon_sprite). For an icon
	 * that appears once it is pointless; for the bed/bath/type glyphs repeated on all
	 * sixty property cards it takes ~30KB of duplicated path data out of the HTML.
	 * Symbols use currentColor, so they colour exactly as the inline version does.
	 */
	if ( $args['use'] ) {
		estatein_queue_sprite_icon( $name );
	}

	$icon    = $icons[ $name ];
	$viewbox = isset( $icon['viewbox'] ) ? $icon['viewbox'] : '0 0 24 24';
	$classes = trim( 'icon icon--' . $name . ' ' . $args['class'] );

	/*
	 * `size` is the icon's HEIGHT; the width is derived from the viewBox so that
	 * non-square artwork keeps its proportions. Emitting a square width/height for a
	 * 114x34 viewBox (the logo lockup) gave the element a 1:1 intrinsic ratio, so a
	 * CSS `block-size: auto` resolved to the full width and inflated the header from
	 * 78px to 115px -- caught by measuring the rendered header against the comp.
	 * Square icons are unaffected: 24x24 in, 24x24 out.
	 */
	$height = (float) $args['size'];
	$width  = $height;
	$parts  = preg_split( '/[\s,]+/', trim( $viewbox ) );

	if ( 4 === count( $parts ) && (float) $parts[3] > 0 ) {
		$width = round( $height * ( (float) $parts[2] / (float) $parts[3] ), 2 );
	}

	/*
	 * The path markup is theme-authored, not user input, so it is concatenated rather
	 * than escaped -- wp_kses would strip legitimate SVG attributes. Every dynamic
	 * value around it is escaped.
	 */
	$body = $args['use']
		? '<use href="#estatein-icon-' . esc_attr( $name ) . '"/>'
		: $icon['path'];

	return sprintf(
		'<svg class="%1$s" width="%2$s" height="%3$s" viewBox="%4$s" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">%5$s</svg>',
		esc_attr( $classes ),
		esc_attr( $width ),
		esc_attr( $height ),
		esc_attr( $viewbox ),
		$body
	);
}

/**
 * Remember that an icon was referenced via <use>, so the sprite includes its symbol.
 *
 * @param string|null $name Icon name to queue; null just returns the queue.
 * @return string[]
 */
function estatein_queue_sprite_icon( $name = null ) {
	static $queue = array();

	if ( null !== $name && ! in_array( $name, $queue, true ) ) {
		$queue[] = $name;
	}

	return $queue;
}

/**
 * Print the hidden symbol sprite for every icon referenced with `use` => true.
 *
 * Runs late in wp_footer so every template part has already registered what it needs;
 * prints nothing on pages that referenced nothing. `display:none` rather than
 * `hidden` because some engines skip <use> targets inside a hidden attribute ancestor.
 */
function estatein_print_icon_sprite() {
	$names = estatein_queue_sprite_icon();

	if ( ! $names ) {
		return;
	}

	$icons = estatein_icon_registry();

	echo '<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true" focusable="false">';
	foreach ( $names as $name ) {
		if ( ! isset( $icons[ $name ] ) ) {
			continue;
		}
		$viewbox = isset( $icons[ $name ]['viewbox'] ) ? $icons[ $name ]['viewbox'] : '0 0 24 24';
		printf( '<symbol id="estatein-icon-%1$s" viewBox="%2$s">%3$s</symbol>', esc_attr( $name ), esc_attr( $viewbox ), $icons[ $name ]['path'] ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Theme-authored path markup; see estatein_get_icon().
	}
	echo '</svg>' . "\n";
}
add_action( 'wp_footer', 'estatein_print_icon_sprite', 100 );

/**
 * Echo an inline SVG icon.
 *
 * @param string $name Icon name.
 * @param array  $args See estatein_get_icon().
 */
function estatein_icon( $name, $args = array() ) {
	echo estatein_get_icon( $name, $args ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped inside estatein_get_icon().
}
