<?php
/**
 * Contact page — 4-up contact channel cards.
 *
 * Reuses the feature-strip visual language (same card shell, icon and corner arrow)
 * since the design treats them identically -- just with a value instead of a page
 * link as the destination, and email/phone/social channels are real functional
 * mailto:/tel:/external links rather than placeholders.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_email = get_option( 'admin_email' );
$estatein_social = estatein_get_social_links();
?>
<section class="section section--tight contact-channels" aria-label="<?php esc_attr_e( 'Contact channels', 'estatein' ); ?>">
	<div class="container">
		<div class="grid grid--4">
			<?php
			/*
			 * antispambot() already returns HTML-entity-encoded output meant to be
			 * echoed as-is -- that encoding IS its escaping. Passing it through
			 * esc_html()/esc_attr() on top double-escapes the entities (& becomes
			 * &amp;), so the browser prints the literal entity codes instead of
			 * decoding them back to the address. Confirmed by hitting it directly:
			 * the card showed "contact@j%69m%6d..." instead of a real address.
			 */
			/*
			 * Using the default hex_encoding=0 for both, not 1: antispambot()'s mode 1
			 * mixes &#dec; HTML entities with raw %hex escapes, and %hex is meaningless
			 * in HTML text content -- browsers only decode percent-escapes in URLs, so
			 * mode 1 rendered as literal "%6f"-style text. Verified by calling
			 * antispambot() directly in both modes and comparing the output.
			 */
			$estatein_obfuscated_mailto = 'mailto:' . antispambot( $estatein_email );
			$estatein_obfuscated_text   = antispambot( $estatein_email );
			?>
			<a class="feature-strip__card" href="<?php echo $estatein_obfuscated_mailto; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- antispambot() output is pre-escaped for direct echo; see comment above. ?>">
				<span class="feature-strip__icon"><?php estatein_icon( 'mail', array( 'size' => 24 ) ); ?></span>
				<span class="feature-strip__corner" aria-hidden="true"><?php estatein_icon( 'arrow-up-right', array( 'size' => 16 ) ); ?></span>
				<span class="feature-strip__title"><?php echo $estatein_obfuscated_text; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- antispambot() output is pre-escaped for direct echo; see comment above. ?></span>
			</a>

			<a class="feature-strip__card" href="tel:+11234567890">
				<span class="feature-strip__icon"><?php estatein_icon( 'send', array( 'size' => 24 ) ); ?></span>
				<span class="feature-strip__corner" aria-hidden="true"><?php estatein_icon( 'arrow-up-right', array( 'size' => 16 ) ); ?></span>
				<span class="feature-strip__title">+1 (123) 456-7890</span>
			</a>

			<a class="feature-strip__card" href="#offices">
				<span class="feature-strip__icon"><?php estatein_icon( 'pin', array( 'size' => 24 ) ); ?></span>
				<span class="feature-strip__corner" aria-hidden="true"><?php estatein_icon( 'arrow-up-right', array( 'size' => 16 ) ); ?></span>
				<span class="feature-strip__title"><?php esc_html_e( 'Main Headquarters', 'estatein' ); ?></span>
			</a>

			<div class="feature-strip__card feature-strip__card--social">
				<span class="feature-strip__icon"><?php estatein_icon( 'logo-mark', array( 'size' => 24 ) ); ?></span>
				<span class="feature-strip__corner" aria-hidden="true"><?php estatein_icon( 'arrow-up-right', array( 'size' => 16 ) ); ?></span>
				<span class="feature-strip__title feature-strip__social-links">
					<?php if ( $estatein_social ) : ?>
						<?php foreach ( $estatein_social as $estatein_link ) : ?>
							<a href="<?php echo esc_url( $estatein_link['url'] ); ?>" rel="noopener noreferrer" target="_blank"><?php echo esc_html( $estatein_link['label'] ); ?></a>
						<?php endforeach; ?>
					<?php else : ?>
						<?php esc_html_e( 'Follow Us', 'estatein' ); ?>
					<?php endif; ?>
				</span>
			</div>
		</div>
	</div>
</section>
