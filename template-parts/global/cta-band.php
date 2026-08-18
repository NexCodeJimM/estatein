<?php
/**
 * Call-to-action band shown directly above the footer on every page.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! estatein_get_option( 'estatein_cta_enabled' ) ) {
	return;
}

$estatein_title        = estatein_get_option( 'estatein_cta_title' );
$estatein_text         = estatein_get_option( 'estatein_cta_text' );
$estatein_button_label = estatein_get_option( 'estatein_cta_button_label' );
$estatein_button_url   = estatein_get_option( 'estatein_cta_button_url' );

if ( ! $estatein_title && ! $estatein_text ) {
	return;
}
?>
<section class="cta-band" aria-labelledby="cta-band-title">
	<div class="container cta-band__inner">
		<div class="cta-band__content">
			<?php if ( $estatein_title ) : ?>
				<h2 class="cta-band__title" id="cta-band-title"><?php echo esc_html( $estatein_title ); ?></h2>
			<?php endif; ?>

			<?php if ( $estatein_text ) : ?>
				<p class="cta-band__text"><?php echo esc_html( $estatein_text ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $estatein_button_label && $estatein_button_url ) : ?>
			<div class="cta-band__action">
				<?php
				estatein_button(
					array(
						'label'   => $estatein_button_label,
						'url'     => $estatein_button_url,
						'variant' => 'primary',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
