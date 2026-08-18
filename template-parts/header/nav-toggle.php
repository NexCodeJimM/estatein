<?php
/**
 * Mobile navigation toggle.
 *
 * aria-expanded and aria-controls are set here in PHP so the button is correct before
 * any JavaScript runs; the script only ever flips the value. aria-controls points at the
 * panel in nav-mobile.php.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! has_nav_menu( 'primary' ) ) {
	return;
}
?>
<button
	class="nav-toggle"
	type="button"
	data-nav-toggle
	aria-expanded="false"
	aria-controls="mobile-nav"
>
	<span class="nav-toggle__icon" aria-hidden="true">
		<?php estatein_icon( 'menu', array( 'size' => 24 ) ); ?>
	</span>
	<span class="visually-hidden"><?php esc_html_e( 'Menu', 'estatein' ); ?></span>
</button>
