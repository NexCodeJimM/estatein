<?php
/**
 * Front-end assets: stylesheet, script, self-hosted fonts, and core cleanup.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a cache-busting version string for a theme-relative asset.
 *
 * filemtime() is the real cache-buster: the URL changes the moment the file changes, so a
 * deploy never serves a stale CSS file out of a visitor's cache or Hostinger's edge cache,
 * and we never have to remember to bump a version number by hand.
 *
 * Falls back to ESTATEIN_VERSION when the file is missing so a partial/failed deploy
 * produces a working page with a stale version string rather than a PHP warning.
 *
 * @param string $relative_path Path relative to the theme root, e.g. 'assets/css/main.css'.
 * @return string Version string suitable for wp_enqueue_* .
 */
function estatein_asset_version( $relative_path ) {
	$absolute = ESTATEIN_DIR . ltrim( $relative_path, '/' );

	if ( ! file_exists( $absolute ) ) {
		return ESTATEIN_VERSION;
	}

	return (string) filemtime( $absolute );
}

/**
 * Enqueue the front-end stylesheet and script.
 */
function estatein_enqueue_assets() {

	wp_enqueue_style(
		'estatein-main',
		ESTATEIN_URI . 'assets/css/main.css',
		array(),
		estatein_asset_version( 'assets/css/main.css' )
	);

	/*
	 * 'defer' rather than 'async': the theme's scripts depend on the DOM being parsed and
	 * on each other's execution order, which async does not guarantee. defer keeps the
	 * parser unblocked while preserving order.
	 */
	wp_enqueue_script(
		'estatein-main',
		ESTATEIN_URI . 'assets/js/main.js',
		array(),
		estatein_asset_version( 'assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Threaded comment replies -- only loaded on singular views that actually allow them.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'estatein_enqueue_assets' );

/**
 * Preload the self-hosted variable font.
 *
 * Urbanist ships from Google as a single variable woff2 covering the whole 100-900 axis,
 * so one preload covers every weight the design uses (400/500/600/700) -- there is no
 * second file to preload. crossorigin is required even for a same-origin font because
 * font requests are always made in CORS mode; without it the browser downloads the file
 * twice.
 *
 * Printed on wp_head at priority 1 so it lands before the stylesheet that references it.
 */
function estatein_preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( ESTATEIN_URI . 'assets/fonts/urbanist-variable-latin.woff2' )
	);
}
add_action( 'wp_head', 'estatein_preload_fonts', 1 );

/**
 * Pre-paint check for a dismissed announcement bar.
 *
 * This is the one place a blocking inline script earns its keep. The bar is server-
 * rendered visible, so a visitor who dismissed it previously would see it flash and the
 * page reflow once the deferred script removed it. Reading localStorage here -- before
 * the browser paints -- sets a class on <html> that CSS uses to hide the bar from the
 * very first frame. It is ~150 bytes and has no external dependency.
 *
 * Printed at priority 2, after the font preload and before the stylesheet.
 */
function estatein_announcement_state_script() {
	if ( ! estatein_get_option( 'estatein_announcement_enabled' ) ) {
		return;
	}

	$script = "try{if(localStorage.getItem('estatein:announcement-dismissed')){"
		. "document.documentElement.classList.add('has-announcement-dismissed')}}catch(e){}";

	printf( '<script>%s</script>' . "\n", $script ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Theme-authored literal, no dynamic input.
}
add_action( 'wp_head', 'estatein_announcement_state_script', 2 );

/**
 * Remove jQuery from the front end.
 *
 * The theme is vanilla ES6 and needs no jQuery. Scoped deliberately:
 *
 * - is_admin() is excluded because the admin genuinely depends on jQuery.
 * - is_customize_preview() is excluded because the Customizer's live-preview messaging
 *   runs on jQuery inside the preview iframe.
 * - is_user_logged_in() is excluded because the admin bar and any logged-in plugin UI can
 *   assume jQuery is present, and breaking the admin bar for a reviewer inspecting the
 *   site would be a self-inflicted wound.
 *
 * A plugin that declares jquery as a dependency will still pull it back in, which is the
 * correct behaviour -- we are removing an unused default, not forcing a global ban.
 */
function estatein_dequeue_jquery() {
	if ( is_admin() || is_customize_preview() || is_user_logged_in() ) {
		return;
	}

	wp_deregister_script( 'jquery' );
	wp_deregister_script( 'jquery-core' );
	wp_deregister_script( 'jquery-migrate' );
}
add_action( 'wp_enqueue_scripts', 'estatein_dequeue_jquery', 100 );

/**
 * Strip core's emoji polyfill.
 *
 * It costs a blocking inline script plus a ~12KB external file plus a DNS prefetch, to
 * replace emoji that every browser this theme targets renders natively.
 */
function estatein_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

	// Stop TinyMCE re-adding the emoji plugin in the classic editor.
	add_filter(
		'tiny_mce_plugins',
		function ( $plugins ) {
			return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
		}
	);
}
add_action( 'init', 'estatein_disable_emojis' );

/**
 * Drop the emoji CDN from core's resource hints.
 *
 * remove_action() above kills the script but core still emits a dns-prefetch for
 * s.w.org, which is a wasted connection.
 *
 * @param array  $urls          Hint URLs.
 * @param string $relation_type Hint relation (dns-prefetch, preconnect, ...).
 * @return array
 */
function estatein_remove_emoji_dns_prefetch( $urls, $relation_type ) {
	if ( 'dns-prefetch' !== $relation_type ) {
		return $urls;
	}

	$emoji_svg_url = apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/' );

	return array_filter(
		$urls,
		static function ( $url ) use ( $emoji_svg_url ) {
			$url = is_array( $url ) && isset( $url['href'] ) ? $url['href'] : $url;

			return ! is_string( $url ) || false === strpos( $url, $emoji_svg_url );
		}
	);
}
add_filter( 'wp_resource_hints', 'estatein_remove_emoji_dns_prefetch', 10, 2 );
