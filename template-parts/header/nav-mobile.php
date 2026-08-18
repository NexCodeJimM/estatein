<?php
/**
 * Off-canvas mobile navigation panel.
 *
 * Rendered with the `hidden` attribute so it is out of the accessibility tree and out of
 * the tab order before JavaScript initialises. The script manages `hidden` and `inert`
 * from there; `inert` is what actually keeps focus out of the closed panel in browsers
 * that support it, and `hidden` covers the rest.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! has_nav_menu( 'primary' ) ) {
	return;
}

$estatein_cta_label = estatein_get_option( 'estatein_header_cta_label' );
$estatein_cta_url   = estatein_get_option( 'estatein_header_cta_url' );
?>
<div class="mobile-nav" id="mobile-nav" data-nav-panel hidden inert>
	<div class="mobile-nav__panel">
		<div class="mobile-nav__head">
			<?php estatein_logo( array( 'class' => 'site-logo--sm', 'force_link' => true ) ); ?>

			<?php
			estatein_button(
				array(
					'sr_label'  => __( 'Close menu', 'estatein' ),
					'variant'   => 'ghost',
					'icon'      => 'close',
					'class'     => 'mobile-nav__close',
					'attrs'     => array( 'data-nav-close' => 'true' ),
				)
			);
			?>
		</div>

		<?php get_template_part( 'template-parts/header/navigation', null, array( 'context' => 'mobile' ) ); ?>

		<?php if ( $estatein_cta_label && $estatein_cta_url ) : ?>
			<div class="mobile-nav__actions">
				<?php
				estatein_button(
					array(
						'label' => $estatein_cta_label,
						'url'   => $estatein_cta_url,
						'variant' => 'primary',
						'class' => 'btn--block',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</div>
