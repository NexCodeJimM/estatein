<?php
/**
 * Contact page — "Let's Connect" form.
 *
 * Same pipeline as the property enquiry form (inc/forms.php), different field set.
 * Option lists live beside the field definitions in inc/forms.php so the values the
 * template offers and the values the handler accepts can never drift apart.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_inquiry_types    = estatein_get_contact_inquiry_types();
$estatein_referral_sources = estatein_get_contact_referral_sources();

$estatein_result = estatein_get_form_result();
$estatein_v      = static function ( $key ) use ( $estatein_result ) {
	return estatein_form_value( $key, $estatein_result );
};
$estatein_invalid = static function ( $key ) use ( $estatein_result ) {
	return ( $estatein_result && ! empty( $estatein_result['errors'][ $key ] ) ) ? ' aria-invalid="true"' : '';
};
?>
<section class="section section--tight" aria-labelledby="contact-form-heading" id="contact-form">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'contact-form-heading',
				'heading' => __( "Let's Connect", 'estatein' ),
				'lead'    => __( "We're excited to connect with you and learn more about your real estate goals. Use the form below to get in touch with Estatein. Whether you're a prospective client, partner, or simply curious about our services, we're here to answer your questions and provide the assistance you need.", 'estatein' ),
			)
		);
		?>

		<form class="enquiry__form" id="contact-form-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-form>
			<?php
			estatein_form_hidden_fields( 'contact' );
			estatein_form_status( $estatein_result );
			?>

			<div class="form-grid form-grid--3">
				<div class="form-field">
					<label for="contact-first-name"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
					<input type="text" id="contact-first-name" name="first_name" autocomplete="given-name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'first_name' ) ); ?>" required aria-describedby="contact-first-name-error"<?php echo $estatein_invalid( 'first_name' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Static attribute string. ?>>
					<?php estatein_form_error( 'first_name', 'contact-first-name', $estatein_result ); ?>
				</div>

				<div class="form-field">
					<label for="contact-last-name"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
					<input type="text" id="contact-last-name" name="last_name" autocomplete="family-name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'last_name' ) ); ?>" required aria-describedby="contact-last-name-error"<?php echo $estatein_invalid( 'last_name' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Static attribute string. ?>>
					<?php estatein_form_error( 'last_name', 'contact-last-name', $estatein_result ); ?>
				</div>

				<div class="form-field">
					<label for="contact-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
					<input type="email" id="contact-email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'email' ) ); ?>" required aria-describedby="contact-email-error"<?php echo $estatein_invalid( 'email' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Static attribute string. ?>>
					<?php estatein_form_error( 'email', 'contact-email', $estatein_result ); ?>
				</div>

				<div class="form-field">
					<label for="contact-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
					<input type="tel" id="contact-phone" name="phone" autocomplete="tel" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'phone' ) ); ?>" aria-describedby="contact-phone-error">
					<?php estatein_form_error( 'phone', 'contact-phone', $estatein_result ); ?>
				</div>

				<div class="form-field">
					<label for="contact-inquiry-type"><?php esc_html_e( 'Inquiry Type', 'estatein' ); ?></label>
					<span class="form-select">
						<select id="contact-inquiry-type" name="inquiry_type">
							<option value=""><?php esc_html_e( 'Select Inquiry Type', 'estatein' ); ?></option>
							<?php foreach ( $estatein_inquiry_types as $estatein_value => $estatein_label ) : ?>
								<option value="<?php echo esc_attr( $estatein_value ); ?>" <?php selected( $estatein_v( 'inquiry_type' ), $estatein_value ); ?>><?php echo esc_html( $estatein_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down', array( 'size' => 16, 'class' => 'form-select__chevron' ) ); ?>
					</span>
				</div>

				<div class="form-field">
					<label for="contact-referral"><?php esc_html_e( 'How Did You Hear About Us?', 'estatein' ); ?></label>
					<span class="form-select">
						<select id="contact-referral" name="referral_source">
							<option value=""><?php esc_html_e( 'Select', 'estatein' ); ?></option>
							<?php foreach ( $estatein_referral_sources as $estatein_value => $estatein_label ) : ?>
								<option value="<?php echo esc_attr( $estatein_value ); ?>" <?php selected( $estatein_v( 'referral_source' ), $estatein_value ); ?>><?php echo esc_html( $estatein_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down', array( 'size' => 16, 'class' => 'form-select__chevron' ) ); ?>
					</span>
				</div>

				<div class="form-field form-field--full">
					<label for="contact-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
					<textarea id="contact-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>" aria-describedby="contact-message-error"><?php echo esc_textarea( $estatein_v( 'message' ) ); ?></textarea>
					<?php estatein_form_error( 'message', 'contact-message', $estatein_result ); ?>
				</div>
			</div>

			<div class="form-footer">
				<div class="form-consent-wrap">
				<label class="form-consent">
					<input type="checkbox" name="consent" value="1" <?php checked( $estatein_v( 'consent' ), '1' ); ?> required aria-describedby="contact-consent-error"<?php echo $estatein_invalid( 'consent' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped ?>>
					<span>
						<?php
						printf(
							/* translators: 1: Terms of Use link, 2: Privacy Policy link. */
							esc_html__( 'I agree with %1$s and %2$s', 'estatein' ),
							'<a href="' . esc_url( home_url( '/terms-conditions/' ) ) . '">' . esc_html__( 'Terms of Use', 'estatein' ) . '</a>',
							'<a href="' . esc_url( home_url( '/terms-conditions/' ) ) . '">' . esc_html__( 'Privacy Policy', 'estatein' ) . '</a>'
						);
						?>
					</span>
				</label>
				<?php estatein_form_error( 'consent', 'contact-consent', $estatein_result ); ?>
				</div>

				<?php
				estatein_button(
					array(
						'label'   => __( 'Send Your Message', 'estatein' ),
						'variant' => 'primary',
						'type'    => 'submit',
						'class'   => 'form-submit',
					)
				);
				?>
			</div>
		</form>
	</div>
</section>
