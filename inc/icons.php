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
		'logo-mark' => array(
			'viewbox' => '0 0 35 34',
			'path'    => '<path fill="currentColor" d="M17.3333 34C7.94555 34 0.333328 26.3878 0.333328 17H17.3333V34Z"/><path fill="currentColor" d="M0.333328 0C9.72111 0 17.3333 7.61222 17.3333 17H0.333328V0Z"/><path fill="currentColor" d="M17.3333 34C26.7211 34 34.3333 26.3878 34.3333 17H17.3333V34Z"/><path fill="currentColor" d="M34.3333 17C34.3333 7.61222 26.7211 0 17.3333 0V17H34.3333Z"/>',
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

		'send' => array(
			'path' => '<path fill="currentColor" d="M21.4 11.1 4.6 3.2a1 1 0 0 0-1.4 1.2L5.5 11H12a1 1 0 0 1 0 2H5.5l-2.3 6.6a1 1 0 0 0 1.4 1.2l16.8-7.9a1 1 0 0 0 0-1.8Z"/>',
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
		)
	);

	$icon    = $icons[ $name ];
	$viewbox = isset( $icon['viewbox'] ) ? $icon['viewbox'] : '0 0 24 24';
	$classes = trim( 'icon icon--' . $name . ' ' . $args['class'] );

	/*
	 * The path markup is theme-authored, not user input, so it is concatenated rather
	 * than escaped -- wp_kses would strip legitimate SVG attributes. Every dynamic
	 * value around it is escaped.
	 */
	return sprintf(
		'<svg class="%1$s" width="%2$s" height="%2$s" viewBox="%3$s" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $classes ),
		esc_attr( $args['size'] ),
		esc_attr( $viewbox ),
		$icon['path']
	);
}

/**
 * Echo an inline SVG icon.
 *
 * @param string $name Icon name.
 * @param array  $args See estatein_get_icon().
 */
function estatein_icon( $name, $args = array() ) {
	echo estatein_get_icon( $name, $args ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped inside estatein_get_icon().
}
