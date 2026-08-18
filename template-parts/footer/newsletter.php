<?php
/**
 * Footer newsletter sign-up.
 *
 * NOT WIRED UP YET -- this is presentation only until Phase 4, which adds the shared
 * form pipeline (nonce, honeypot, server-side validation, enquiry CPT, wp_mail). Until
 * then the form has no action and is marked inert so it cannot silently swallow a
 * submission and pretend to have worked.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! estatein_get_option( 'estatein_newsletter_enabled' ) ) {
	return;
}

$estatein_heading = estatein_get_option( 'estatein_newsletter_heading' );
?>
<form class="newsletter" method="post" data-newsletter>
	<label class="visually-hidden" for="newsletter-email">
		<?php echo esc_html( $estatein_heading ); ?>
	</label>

	<div class="newsletter__field">
		<span class="newsletter__icon" aria-hidden="true">
			<?php estatein_icon( 'mail', array( 'size' => 20 ) ); ?>
		</span>

		<input
			class="newsletter__input"
			id="newsletter-email"
			type="email"
			name="estatein_newsletter_email"
			placeholder="<?php esc_attr_e( 'Enter Your Email', 'estatein' ); ?>"
			autocomplete="email"
			required
		>

		<?php
		estatein_button(
			array(
				'sr_label'  => __( 'Subscribe', 'estatein' ),
				'variant'   => 'ghost',
				'icon'      => 'send',
				'icon_size' => 20,
				'class'     => 'newsletter__submit',
				'type'      => 'submit',
			)
		);
		?>
	</div>
</form>
