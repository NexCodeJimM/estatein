<?php
/**
 * Estatein theme bootstrap.
 *
 * Deliberately thin: this file defines the theme's constants and then loads everything
 * else from /inc/. No feature logic lives here, so there is exactly one obvious place to
 * look for any given concern and no temptation to let functions.php become a dumping
 * ground.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fallback asset version.
 *
 * Real cache-busting uses filemtime() (see inc/enqueue.php); this constant is only the
 * fallback for when a file is missing, and the version reported in the theme header.
 */
define( 'ESTATEIN_VERSION', '1.0.0' );

/** Absolute path to the theme directory, with a trailing slash. */
define( 'ESTATEIN_DIR', trailingslashit( get_template_directory() ) );

/** URL to the theme directory, with a trailing slash. */
define( 'ESTATEIN_URI', trailingslashit( get_template_directory_uri() ) );

/**
 * Load the theme's modules.
 *
 * require_once (not require) so that a double-load during a plugin conflict degrades to a
 * no-op rather than a fatal redeclaration error.
 */
$estatein_modules = array(
	'setup',         // Theme supports, menus, image sizes.
	'enqueue',       // Styles, scripts, fonts.
	'icons',         // Inline SVG icon registry.
	'template-tags', // Shared presentation helpers (buttons, logo, menu trees).
	'customizer',    // Site-wide chrome options.
	'post-types',    // Property/agent/testimonial CPTs and property taxonomies.
	'forms',         // Enquiry/contact form pipeline and the private enquiry CPT.
	'seo',           // Meta description, Open Graph/Twitter, JSON-LD, LCP preload.
	'acf',           // Local-JSON field group wiring.
);

foreach ( $estatein_modules as $estatein_module ) {
	require_once ESTATEIN_DIR . 'inc/' . $estatein_module . '.php';
}

unset( $estatein_modules, $estatein_module );
