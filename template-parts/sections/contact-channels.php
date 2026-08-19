<?php
/**
 * Contact page — 4-up contact channel cards.
 *
 * The same full-bleed framed strip as Home/Services (feature-strip.php) -- the comps
 * draw them identically -- with a value instead of a page link in each card and
 * real mailto:/tel:/external links as destinations. The icons here are glyphs from
 * the shared set inside a drawn ring, because no pre-ringed export exists for mail,
 * phone, pin or the logo mark the way it does for the four feature icons.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_email  = get_option( 'admin_email' );
$estatein_social = estatein_get_social_links();
?>
<section class="feature-strip contact-channels" aria-label="<?php esc_attr_e( 'Contact channels', 'estatein' ); ?>">
	<div class="feature-strip__panel">
		<div class="grid grid--4">
			<?php
			/*
			 * antispambot() already returns HTML-entity-encoded output meant to be
			 * echoed as-is -- that encoding IS its escaping. Passing it through
			 * esc_html()/esc_attr() on top double-escapes the entities (& becomes
			 * &amp;), so the browser prints the literal entity codes instead of
			 * decoding them back to the address. Confirmed by hitting it directly:
			 * the card showed "contact@j%69m%6d..." instead of a real address.
			 *
			 * Using the default hex_encoding=0: mode 1 mixes &#dec; HTML entities with
			 * raw %hex escapes, and %hex is meaningless in HTML text content, so mode 1
			 * rendered as literal "%6f"-style text.
			 */
			$estatein_obfuscated_mailto = 'mailto:' . antispambot( $estatein_email );
			$estatein_obfuscated_text   = antispambot( $estatein_email );
			?>
			<a class="feature-strip__card" href="<?php echo $estatein_obfuscated_mailto; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- antispambot() output is pre-escaped for direct echo; see comment above. ?>">
				<span class="feature-strip__icon ring-icon" aria-hidden="true"><?php estatein_icon( 'mail', array( 'size' => 20 ) ); ?></span>
				<span class="feature-strip__corner" aria-hidden="true"><?php estatein_icon( 'arrow-up-right', array( 'size' => 18 ) ); ?></span>
				<span class="feature-strip__title"><?php echo $estatein_obfuscated_text; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- antispambot() output is pre-escaped for direct echo; see comment above. ?></span>
			</a>

			<a class="feature-strip__card" href="tel:+11234567890">
				<span class="feature-strip__icon ring-icon" aria-hidden="true"><?php estatein_icon( 'phone', array( 'size' => 20 ) ); ?></span>
				<span class="feature-strip__corner" aria-hidden="true"><?php estatein_icon( 'arrow-up-right', array( 'size' => 18 ) ); ?></span>
				<span class="feature-strip__title">+1 (123) 456-7890</span>
			</a>

			<a class="feature-strip__card" href="#offices">
				<span class="feature-strip__icon ring-icon" aria-hidden="true"><?php estatein_icon( 'pin', array( 'size' => 20 ) ); ?></span>
				<span class="feature-strip__corner" aria-hidden="true"><?php estatein_icon( 'arrow-up-right', array( 'size' => 18 ) ); ?></span>
				<span class="feature-strip__title"><?php esc_html_e( 'Main Headquarters', 'estatein' ); ?></span>
			</a>

			<?php
			/*
			 * The fourth card is a row of links, so it is a div rather than an anchor:
			 * nested interactive elements are invalid and a keyboard trap.
			 */
			?>
			<div class="feature-strip__card feature-strip__card--social">
				<span class="feature-strip__icon ring-icon" aria-hidden="true"><?php estatein_icon( 'logo-mark', array( 'size' => 20 ) ); ?></span>
				<span class="feature-strip__corner" aria-hidden="true"><?php estatein_icon( 'arrow-up-right', array( 'size' => 18 ) ); ?></span>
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
