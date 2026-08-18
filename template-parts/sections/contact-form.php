<?php
/**
 * Contact page — "Let's Connect" form.
 *
 * MARKUP ONLY, same as property-enquiry-form.php: Phase 4 builds the one shared,
 * secure submission pipeline (nonce, honeypot, validation, `enquiry` CPT, wp_mail,
 * aria-live status, fetch() progressive enhancement) both forms plug into, rather than
 * wiring this in isolation now.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_inquiry_types = array(
	'buying'    => __( 'Buying a Property', 'estatein' ),
	'selling'   => __( 'Selling a Property', 'estatein' ),
	'renting'   => __( 'Renting a Property', 'estatein' ),
	'management' => __( 'Property Management', 'estatein' ),
	'other'     => __( 'Something Else', 'estatein' ),
);

$estatein_referral_sources = array(
	'search'   => __( 'Search Engine', 'estatein' ),
	'social'   => __( 'Social Media', 'estatein' ),
	'referral' => __( 'Friend or Family Referral', 'estatein' ),
	'ad'       => __( 'Advertisement', 'estatein' ),
	'other'    => __( 'Other', 'estatein' ),
);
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

		<form class="card enquiry__form" method="post" action="">
			<div class="form-grid">
				<div class="form-field">
					<label for="contact-first-name"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
					<input type="text" id="contact-first-name" name="first_name" autocomplete="given-name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" required>
				</div>

				<div class="form-field">
					<label for="contact-last-name"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
					<input type="text" id="contact-last-name" name="last_name" autocomplete="family-name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" required>
				</div>

				<div class="form-field">
					<label for="contact-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
					<input type="email" id="contact-email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" required>
				</div>

				<div class="form-field">
					<label for="contact-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
					<input type="tel" id="contact-phone" name="phone" autocomplete="tel" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>">
				</div>

				<div class="form-field">
					<label for="contact-inquiry-type"><?php esc_html_e( 'Inquiry Type', 'estatein' ); ?></label>
					<select id="contact-inquiry-type" name="inquiry_type">
						<option value=""><?php esc_html_e( 'Select Inquiry Type', 'estatein' ); ?></option>
						<?php foreach ( $estatein_inquiry_types as $estatein_value => $estatein_label ) : ?>
							<option value="<?php echo esc_attr( $estatein_value ); ?>"><?php echo esc_html( $estatein_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="form-field">
					<label for="contact-referral"><?php esc_html_e( 'How Did You Hear About Us?', 'estatein' ); ?></label>
					<select id="contact-referral" name="referral_source">
						<option value=""><?php esc_html_e( 'Select', 'estatein' ); ?></option>
						<?php foreach ( $estatein_referral_sources as $estatein_value => $estatein_label ) : ?>
							<option value="<?php echo esc_attr( $estatein_value ); ?>"><?php echo esc_html( $estatein_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="form-field form-field--full">
					<label for="contact-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
					<textarea id="contact-message" name="message" rows="5" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>"></textarea>
				</div>
			</div>

			<div class="form-footer">
				<label class="form-consent">
					<input type="checkbox" name="consent" required>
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

				<?php
				estatein_button(
					array(
						'label'   => __( 'Send Your Message', 'estatein' ),
						'variant' => 'primary',
						'type'    => 'submit',
					)
				);
				?>
			</div>
		</form>
	</div>
</section>
