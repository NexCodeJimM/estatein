<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and navigation menus.
 *
 * Hooked to after_setup_theme, which is the earliest point at which add_theme_support()
 * is guaranteed to be read by core.
 */
function estatein_setup() {

	// Let WordPress own the <title> tag rather than hard-coding one in header.php.
	add_theme_support( 'title-tag' );

	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'automatic-feed-links' );

	/*
	 * Semantic HTML5 markup from core-generated forms and lists. Without this, core still
	 * emits XHTML-era markup for the search form and comment list, which would fight the
	 * accessibility work in later phases.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	/*
	 * The design's logo is a fixed-height lockup (mark + wordmark), so height is the
	 * meaningful dimension and width is allowed to flex. flex-width/flex-height let an
	 * editor upload a differently proportioned logo without it being hard-cropped.
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'               => 42,
			'width'                => 160,
			'flex-width'           => true,
			'flex-height'          => true,
			'header-text'          => array( 'site-title', 'site-description' ),
			'unlink-homepage-logo' => false,
		)
	);

	// The block editor should render posts on the dark palette, not on white.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );

	/*
	 * Only two menu locations exist by design. The header's "Contact Us" button is a
	 * deliberate exception -- it is a separate element rather than a menu item so it can
	 * carry its own active state without an editor accidentally reordering it into the
	 * middle of the nav.
	 */
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 'estatein' ),
			'footer'  => esc_html__( 'Footer Navigation', 'estatein' ),
		)
	);

	/*
	 * Image sizes measured from design-refs/ at the 1920 breakpoint, then doubled so a 2x
	 * display gets a sharp source. Kept to four sizes on purpose: every registered size is
	 * another file written on upload, and this deploys to Hostinger shared hosting.
	 *
	 * Slot sizes in the comps: property card 430x320, agent portrait 316x254,
	 * gallery thumbnail 143x98, gallery main 731x576.
	 */
	add_image_size( 'estatein-card', 860, 640, true );            // Property / post card.
	add_image_size( 'estatein-agent', 640, 520, true );           // Team member portrait.
	add_image_size( 'estatein-gallery-thumb', 300, 200, true );   // Gallery filmstrip.
	add_image_size( 'estatein-gallery-large', 1470, 1160, true ); // Gallery main image.
}
add_action( 'after_setup_theme', 'estatein_setup' );

/**
 * Expose the custom image sizes to the media library's size dropdown.
 *
 * Without this filter an editor can select them programmatically but never see them when
 * inserting an image by hand.
 *
 * @param array $sizes Size name => translated label.
 * @return array
 */
function estatein_custom_image_size_names( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'estatein-card'          => esc_html__( 'Estatein Card', 'estatein' ),
			'estatein-agent'         => esc_html__( 'Estatein Agent Portrait', 'estatein' ),
			'estatein-gallery-thumb' => esc_html__( 'Estatein Gallery Thumbnail', 'estatein' ),
			'estatein-gallery-large' => esc_html__( 'Estatein Gallery Large', 'estatein' ),
		)
	);
}
add_filter( 'image_size_names_choose', 'estatein_custom_image_size_names' );

/**
 * Set $content_width to the design's container width.
 *
 * Core uses this as the upper bound for oEmbed and unsized media, so it must match the
 * real container (1280px) or embeds overflow the grid.
 */
function estatein_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'estatein_content_width', 1280 );
}
add_action( 'after_setup_theme', 'estatein_content_width', 0 );
