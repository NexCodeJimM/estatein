<?php
/**
 * Theme options exposed through the Customizer.
 *
 * The announcement bar, call-to-action band, social links and colophon are site-wide
 * chrome, so they belong to the theme rather than to a page. They live in the
 * Customizer specifically so they keep working when ACF is deactivated -- the theme's
 * one plugin dependency must never be able to break the header or footer.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default value for every theme option.
 *
 * Single source of truth: the Customizer registration below and every template read
 * both go through this array, so a default can never drift between the two.
 *
 * @return array<string, string|bool>
 */
function estatein_option_defaults() {
	return array(
		// Announcement bar.
		'estatein_announcement_enabled'   => true,
		'estatein_announcement_text'      => __( 'Discover Your Dream Property with Estatein', 'estatein' ),
		'estatein_announcement_link_text' => __( 'Learn More', 'estatein' ),
		'estatein_announcement_link_url'  => '',

		// Header.
		'estatein_header_cta_label'       => __( 'Contact Us', 'estatein' ),
		'estatein_header_cta_url'         => '',

		// Call-to-action band above the footer.
		'estatein_cta_enabled'            => true,
		'estatein_cta_title'              => __( 'Start Your Real Estate Journey Today', 'estatein' ),
		'estatein_cta_text'               => __( 'Your dream property is just a click away. Whether you\'re looking for a new home, a strategic investment, or expert real estate advice, Estatein is here to assist you every step of the way.', 'estatein' ),
		'estatein_cta_button_label'       => __( 'Explore Properties', 'estatein' ),
		'estatein_cta_button_url'         => '',

		// Footer.
		'estatein_newsletter_enabled'     => true,
		'estatein_newsletter_heading'     => __( 'Subscribe to our newsletter', 'estatein' ),
		'estatein_footer_copyright'       => '',
		'estatein_footer_terms_label'     => __( 'Terms & Conditions', 'estatein' ),
		'estatein_footer_terms_url'       => '',

		// Social.
		'estatein_social_facebook'        => '',
		'estatein_social_linkedin'        => '',
		'estatein_social_twitter'         => '',
		'estatein_social_youtube'         => '',

		// Home hero image (the one genuinely photographic slot the theme exposes).
		'estatein_hero_image'             => '',
	);
}

/**
 * Read a theme option, falling back to its registered default.
 *
 * @param string $key Option key.
 * @return mixed
 */
function estatein_get_option( $key ) {
	$defaults = estatein_option_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return get_theme_mod( $key, $default );
}

/**
 * Sanitise a checkbox control.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function estatein_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Register the theme's Customizer panel, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function estatein_customize_register( $wp_customize ) {
	$defaults = estatein_option_defaults();

	/**
	 * Register one setting + control pair.
	 *
	 * Declared inline as a closure so the repetitive add_setting/add_control pairing is
	 * written once rather than twenty times.
	 *
	 * @param string $id      Setting id.
	 * @param string $section Section id.
	 * @param string $label   Control label.
	 * @param string $type    Control type.
	 * @param string $desc    Optional description.
	 */
	$add = static function ( $id, $section, $label, $type = 'text', $desc = '' ) use ( $wp_customize, $defaults ) {
		$sanitizers = array(
			'checkbox'  => 'estatein_sanitize_checkbox',
			'url'       => 'esc_url_raw',
			'textarea'  => 'sanitize_textarea_field',
		);

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : '',
				'sanitize_callback' => isset( $sanitizers[ $type ] ) ? $sanitizers[ $type ] : 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'       => $label,
				'section'     => $section,
				'type'        => $type,
				'description' => $desc,
			)
		);
	};

	$wp_customize->add_panel(
		'estatein_options',
		array(
			'title'    => esc_html__( 'Estatein Theme Options', 'estatein' ),
			'priority' => 30,
		)
	);

	/* --- Announcement bar ------------------------------------------------- */
	$wp_customize->add_section(
		'estatein_announcement',
		array(
			'title' => esc_html__( 'Announcement Bar', 'estatein' ),
			'panel' => 'estatein_options',
		)
	);

	$add( 'estatein_announcement_enabled', 'estatein_announcement', esc_html__( 'Show the announcement bar', 'estatein' ), 'checkbox', esc_html__( 'Visitors can dismiss the bar; the choice is remembered in their browser.', 'estatein' ) );
	$add( 'estatein_announcement_text', 'estatein_announcement', esc_html__( 'Message', 'estatein' ) );
	$add( 'estatein_announcement_link_text', 'estatein_announcement', esc_html__( 'Link text', 'estatein' ) );
	$add( 'estatein_announcement_link_url', 'estatein_announcement', esc_html__( 'Link URL', 'estatein' ), 'url' );

	/* --- Header ----------------------------------------------------------- */
	$wp_customize->add_section(
		'estatein_header',
		array(
			'title' => esc_html__( 'Header', 'estatein' ),
			'panel' => 'estatein_options',
		)
	);

	$add( 'estatein_header_cta_label', 'estatein_header', esc_html__( 'Header button label', 'estatein' ) );
	$add( 'estatein_header_cta_url', 'estatein_header', esc_html__( 'Header button URL', 'estatein' ), 'url', esc_html__( 'Leave blank to hide the button.', 'estatein' ) );

	/* --- Call to action --------------------------------------------------- */
	$wp_customize->add_section(
		'estatein_cta',
		array(
			'title'       => esc_html__( 'Call to Action Band', 'estatein' ),
			'panel'       => 'estatein_options',
			'description' => esc_html__( 'The band shown directly above the footer on every page.', 'estatein' ),
		)
	);

	$add( 'estatein_cta_enabled', 'estatein_cta', esc_html__( 'Show the call to action band', 'estatein' ), 'checkbox' );
	$add( 'estatein_cta_title', 'estatein_cta', esc_html__( 'Heading', 'estatein' ) );
	$add( 'estatein_cta_text', 'estatein_cta', esc_html__( 'Body text', 'estatein' ), 'textarea' );
	$add( 'estatein_cta_button_label', 'estatein_cta', esc_html__( 'Button label', 'estatein' ) );
	$add( 'estatein_cta_button_url', 'estatein_cta', esc_html__( 'Button URL', 'estatein' ), 'url' );

	/* --- Footer ----------------------------------------------------------- */
	$wp_customize->add_section(
		'estatein_footer',
		array(
			'title' => esc_html__( 'Footer', 'estatein' ),
			'panel' => 'estatein_options',
		)
	);

	$add( 'estatein_newsletter_enabled', 'estatein_footer', esc_html__( 'Show the newsletter sign-up', 'estatein' ), 'checkbox' );
	$add( 'estatein_newsletter_heading', 'estatein_footer', esc_html__( 'Newsletter label', 'estatein' ) );
	$add(
		'estatein_footer_copyright',
		'estatein_footer',
		esc_html__( 'Copyright line', 'estatein' ),
		'text',
		/* translators: %s: list of supported placeholder tokens. */
		sprintf( esc_html__( 'Leave blank for the default. Supports %s.', 'estatein' ), '{year}, {sitename}' )
	);
	$add( 'estatein_footer_terms_label', 'estatein_footer', esc_html__( 'Terms link label', 'estatein' ) );
	$add( 'estatein_footer_terms_url', 'estatein_footer', esc_html__( 'Terms link URL', 'estatein' ), 'url', esc_html__( 'Leave blank to hide.', 'estatein' ) );

	/* --- Social ----------------------------------------------------------- */
	$wp_customize->add_section(
		'estatein_social',
		array(
			'title'       => esc_html__( 'Social Links', 'estatein' ),
			'panel'       => 'estatein_options',
			'description' => esc_html__( 'Leave a field blank to hide that icon.', 'estatein' ),
		)
	);

	$add( 'estatein_social_facebook', 'estatein_social', esc_html__( 'Facebook URL', 'estatein' ), 'url' );
	$add( 'estatein_social_linkedin', 'estatein_social', esc_html__( 'LinkedIn URL', 'estatein' ), 'url' );
	$add( 'estatein_social_twitter', 'estatein_social', esc_html__( 'Twitter URL', 'estatein' ), 'url' );
	$add( 'estatein_social_youtube', 'estatein_social', esc_html__( 'YouTube URL', 'estatein' ), 'url' );

	/* --- Home hero image --------------------------------------------------- */
	$wp_customize->add_section(
		'estatein_hero',
		array(
			'title' => esc_html__( 'Home Hero Image', 'estatein' ),
			'panel' => 'estatein_options',
		)
	);

	$wp_customize->add_setting(
		'estatein_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'estatein_hero_image',
			array(
				'label'   => esc_html__( 'Hero Image', 'estatein' ),
				'section' => 'estatein_hero',
			)
		)
	);

	// Live-preview the site title inside the logo lockup instead of reloading the frame.
	$blogname = $wp_customize->get_setting( 'blogname' );
	if ( $blogname ) {
		$blogname->transport = 'postMessage';
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-logo__text',
				'render_callback' => static function () {
					return get_bloginfo( 'name', 'display' );
				},
			)
		);
	}
}
add_action( 'customize_register', 'estatein_customize_register' );

/**
 * Resolve the colophon line, expanding its placeholder tokens.
 *
 * @return string
 */
function estatein_get_copyright() {
	$custom = estatein_get_option( 'estatein_footer_copyright' );

	if ( ! $custom ) {
		return sprintf(
			/* translators: 1: current year, 2: site name. */
			esc_html__( '@%1$s %2$s. All Rights Reserved.', 'estatein' ),
			gmdate( 'Y' ),
			get_bloginfo( 'name', 'display' )
		);
	}

	return str_replace(
		array( '{year}', '{sitename}' ),
		array( gmdate( 'Y' ), get_bloginfo( 'name', 'display' ) ),
		$custom
	);
}
