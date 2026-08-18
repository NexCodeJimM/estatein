<?php
/**
 * Primary navigation.
 *
 * ONE partial serves both the desktop bar and the mobile off-canvas panel. They are the
 * same menu with the same semantics, so duplicating the markup would guarantee the two
 * drift apart. The caller passes a context and this file varies only the wrapper
 * classes and the element ids that must stay unique within the document.
 *
 * Core's Walker_Nav_Menu already emits aria-current="page" on the current item, so no
 * custom walker is needed -- the active pill is pure CSS on .current-menu-item.
 *
 * @package Estatein
 *
 * @param array $args {
 *     @type string $context 'desktop' or 'mobile'.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_context = isset( $args['context'] ) && 'mobile' === $args['context'] ? 'mobile' : 'desktop';

if ( ! has_nav_menu( 'primary' ) ) {
	// Only nudge someone who can actually fix it; visitors see nothing.
	if ( current_user_can( 'edit_theme_options' ) ) {
		printf(
			'<p class="nav-setup-notice"><a href="%1$s">%2$s</a></p>',
			esc_url( admin_url( 'nav-menus.php' ) ),
			esc_html__( 'Assign a menu to the Primary Navigation location', 'estatein' )
		);
	}

	return;
}

wp_nav_menu(
	array(
		'theme_location' => 'primary',
		'container'      => 'nav',
		'container_class' => 'primary-nav primary-nav--' . $estatein_context,
		'container_aria_label' => 'desktop' === $estatein_context
			? __( 'Primary', 'estatein' )
			: __( 'Primary mobile', 'estatein' ),
		'menu_class'     => 'primary-nav__list',
		'menu_id'        => 'primary-menu-' . $estatein_context,
		'depth'          => 1,
		'fallback_cb'    => false,
	)
);
