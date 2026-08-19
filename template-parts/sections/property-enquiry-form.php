<?php
/**
 * Property enquiry form.
 *
 * Shared by the Properties archive ("Let's Make it Happen") and the single property
 * page ("Inquire About X") -- same fields, the only difference is a read-only
 * "Selected Property" field pre-filled on the single view. One partial either way.
 *
 * Submission is handled by inc/forms.php (see the file header there for the whole
 * pipeline). This template only lays the fields out, renders the status region and
 * any per-field errors from a no-JS round trip, and repopulates what the visitor had
 * typed so a validation failure never throws their input away.
 *
 * @package Estatein
 *
 * @param array $args {
 *     @type string $heading           Section heading.
 *     @type string $lead              Section lead paragraph.
 *     @type string $selected_property Property title to pre-fill, if any.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_heading  = ! empty( $args['heading'] ) ? $args['heading'] : __( "Let's Make it Happen", 'estatein' );
$estatein_lead      = ! empty( $args['lead'] ) ? $args['lead'] : __( "Ready to take the first step toward your dream property? Fill out the form below, and our real estate wizards will work their magic to find your perfect match. Don't wait; let's embark on this exciting journey together.", 'estatein' );
$estatein_selected  = ! empty( $args['selected_property'] ) ? $args['selected_property'] : '';
/*
 * 'split' puts the header in a left column beside the form card (the single-property
 * comp); the default stacks the header over a full-width card (the Properties comp).
 */
$estatein_layout    = ( isset( $args['layout'] ) && 'split' === $args['layout'] ) ? 'split' : 'stack';

$estatein_locations = get_terms( array( 'taxonomy' => 'property_location', 'hide_empty' => false ) );
$estatein_types      = get_terms( array( 'taxonomy' => 'property_type', 'hide_empty' => false ) );
$estatein_budgets    = estatein_get_budget_options();

$estatein_result = estatein_get_form_result();
$estatein_v      = static function ( $key ) use ( $estatein_result ) {
	return estatein_form_value( $key, $estatein_result );
};
$estatein_invalid = static function ( $key ) use ( $estatein_result ) {
	return ( $estatein_result && ! empty( $estatein_result['errors'][ $key ] ) ) ? ' aria-invalid="true"' : '';
};
$estatein_method  = $estatein_v( 'contact_method' ) ? $estatein_v( 'contact_method' ) : 'phone';
?>
<section class="section section--tight enquiry enquiry--<?php echo esc_attr( $estatein_layout ); ?>" aria-labelledby="enquiry-heading">
	<div class="container enquiry__inner">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'enquiry-heading',
				'heading' => $estatein_heading,
				'lead'    => $estatein_lead,
			)
		);
		?>

		<form class="enquiry__form" id="enquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-form>
			<?php
			estatein_form_hidden_fields( 'enquiry' );
			estatein_form_status( $estatein_result );
			?>

			<div class="form-grid <?php echo 'split' === $estatein_layout ? 'form-grid--2' : 'form-grid--4'; ?>">
				<div class="form-field">
					<label for="enquiry-first-name"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
					<input type="text" id="enquiry-first-name" name="first_name" autocomplete="given-name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'first_name' ) ); ?>" required aria-describedby="enquiry-first-name-error"<?php echo $estatein_invalid( 'first_name' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Static attribute string. ?>>
					<?php estatein_form_error( 'first_name', 'enquiry-first-name', $estatein_result ); ?>
				</div>

				<div class="form-field">
					<label for="enquiry-last-name"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
					<input type="text" id="enquiry-last-name" name="last_name" autocomplete="family-name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'last_name' ) ); ?>" required aria-describedby="enquiry-last-name-error"<?php echo $estatein_invalid( 'last_name' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped ?>>
					<?php estatein_form_error( 'last_name', 'enquiry-last-name', $estatein_result ); ?>
				</div>

				<div class="form-field">
					<label for="enquiry-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
					<input type="email" id="enquiry-email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'email' ) ); ?>" required aria-describedby="enquiry-email-error"<?php echo $estatein_invalid( 'email' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped ?>>
					<?php estatein_form_error( 'email', 'enquiry-email', $estatein_result ); ?>
				</div>

				<div class="form-field">
					<label for="enquiry-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
					<input type="tel" id="enquiry-phone" name="phone" autocomplete="tel" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'phone' ) ); ?>" aria-describedby="enquiry-phone-error">
					<?php estatein_form_error( 'phone', 'enquiry-phone', $estatein_result ); ?>
				</div>

				<?php
				/*
				 * The Properties-page version asks for search preferences; the single-
				 * property comp asks only name, email, phone and message -- the property is
				 * already chosen -- so the preference fields are skipped in the split layout.
				 */
				?>
				<?php if ( 'split' !== $estatein_layout ) : ?>
				<div class="form-field">
					<label for="enquiry-location"><?php esc_html_e( 'Preferred Location', 'estatein' ); ?></label>
					<span class="form-select">
						<select id="enquiry-location" name="preferred_location">
							<option value=""><?php esc_html_e( 'Select Location', 'estatein' ); ?></option>
							<?php foreach ( $estatein_locations as $estatein_term ) : ?>
								<option value="<?php echo esc_attr( $estatein_term->slug ); ?>" <?php selected( $estatein_v( 'preferred_location' ), $estatein_term->slug ); ?>><?php echo esc_html( $estatein_term->name ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down', array( 'size' => 16, 'class' => 'form-select__chevron' ) ); ?>
					</span>
				</div>

				<div class="form-field">
					<label for="enquiry-type"><?php esc_html_e( 'Property Type', 'estatein' ); ?></label>
					<span class="form-select">
						<select id="enquiry-type" name="preferred_type">
							<option value=""><?php esc_html_e( 'Select Property Type', 'estatein' ); ?></option>
							<?php foreach ( $estatein_types as $estatein_term ) : ?>
								<option value="<?php echo esc_attr( $estatein_term->slug ); ?>" <?php selected( $estatein_v( 'preferred_type' ), $estatein_term->slug ); ?>><?php echo esc_html( $estatein_term->name ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down', array( 'size' => 16, 'class' => 'form-select__chevron' ) ); ?>
					</span>
				</div>

				<div class="form-field">
					<label for="enquiry-bathrooms"><?php esc_html_e( 'No. of Bathrooms', 'estatein' ); ?></label>
					<span class="form-select">
						<select id="enquiry-bathrooms" name="bathrooms">
							<option value=""><?php esc_html_e( 'Select no. of Bathrooms', 'estatein' ); ?></option>
							<?php for ( $estatein_i = 1; $estatein_i <= 5; $estatein_i++ ) : ?>
								<option value="<?php echo esc_attr( $estatein_i ); ?>" <?php selected( $estatein_v( 'bathrooms' ), (string) $estatein_i ); ?>><?php echo esc_html( $estatein_i ); ?>+</option>
							<?php endfor; ?>
						</select>
						<?php estatein_icon( 'chevron-down', array( 'size' => 16, 'class' => 'form-select__chevron' ) ); ?>
					</span>
				</div>

				<div class="form-field">
					<label for="enquiry-bedrooms"><?php esc_html_e( 'No. of Bedrooms', 'estatein' ); ?></label>
					<span class="form-select">
						<select id="enquiry-bedrooms" name="bedrooms">
							<option value=""><?php esc_html_e( 'Select no. of Bedrooms', 'estatein' ); ?></option>
							<?php for ( $estatein_i = 1; $estatein_i <= 5; $estatein_i++ ) : ?>
								<option value="<?php echo esc_attr( $estatein_i ); ?>" <?php selected( $estatein_v( 'bedrooms' ), (string) $estatein_i ); ?>><?php echo esc_html( $estatein_i ); ?>+</option>
							<?php endfor; ?>
						</select>
						<?php estatein_icon( 'chevron-down', array( 'size' => 16, 'class' => 'form-select__chevron' ) ); ?>
					</span>
				</div>

				<div class="form-field form-field--half">
					<label for="enquiry-budget"><?php esc_html_e( 'Budget', 'estatein' ); ?></label>
					<span class="form-select">
						<select id="enquiry-budget" name="budget">
							<option value=""><?php esc_html_e( 'Select Budget', 'estatein' ); ?></option>
							<?php foreach ( $estatein_budgets as $estatein_value => $estatein_label ) : ?>
								<option value="<?php echo esc_attr( $estatein_value ); ?>" <?php selected( $estatein_v( 'budget' ), $estatein_value ); ?>><?php echo esc_html( $estatein_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down', array( 'size' => 16, 'class' => 'form-select__chevron' ) ); ?>
					</span>
				</div>

				<fieldset class="form-field form-field--half form-field--radio-group">
					<legend><?php esc_html_e( 'Preferred Contact Method', 'estatein' ); ?></legend>
					<div class="radio-pair">
						<label class="radio-pair__option">
							<input type="radio" name="contact_method" value="phone" <?php checked( $estatein_method, 'phone' ); ?>>
							<?php estatein_icon( 'phone', array( 'size' => 16 ) ); ?>
							<span class="visually-hidden"><?php esc_html_e( 'Phone', 'estatein' ); ?></span>
							<input type="tel" name="contact_method_phone" placeholder="<?php esc_attr_e( 'Enter Your Number', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'contact_method_phone' ) ); ?>" aria-label="<?php esc_attr_e( 'Phone number for contact', 'estatein' ); ?>">
						</label>
						<label class="radio-pair__option">
							<input type="radio" name="contact_method" value="email" <?php checked( $estatein_method, 'email' ); ?>>
							<?php estatein_icon( 'mail', array( 'size' => 16 ) ); ?>
							<span class="visually-hidden"><?php esc_html_e( 'Email', 'estatein' ); ?></span>
							<input type="email" name="contact_method_email" placeholder="<?php esc_attr_e( 'Enter Your Email', 'estatein' ); ?>" value="<?php echo esc_attr( $estatein_v( 'contact_method_email' ) ); ?>" aria-label="<?php esc_attr_e( 'Email address for contact', 'estatein' ); ?>">
						</label>
					</div>
				</fieldset>
				<?php endif; ?>

				<?php if ( $estatein_selected ) : ?>
					<div class="form-field form-field--full">
						<label for="enquiry-property"><?php esc_html_e( 'Selected Property', 'estatein' ); ?></label>
						<div class="form-static-value" id="enquiry-property">
							<span><?php echo esc_html( $estatein_selected ); ?></span>
							<?php estatein_icon( 'pin', array( 'size' => 20 ) ); ?>
						</div>
						<input type="hidden" name="selected_property" value="<?php echo esc_attr( $estatein_selected ); ?>">
					</div>
				<?php endif; ?>

				<div class="form-field form-field--full">
					<label for="enquiry-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
					<textarea id="enquiry-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>" aria-describedby="enquiry-message-error"><?php echo esc_textarea( $estatein_v( 'message' ) ); ?></textarea>
					<?php estatein_form_error( 'message', 'enquiry-message', $estatein_result ); ?>
				</div>
			</div>

			<div class="form-footer">
				<div class="form-consent-wrap">
					<label class="form-consent">
						<input type="checkbox" name="consent" value="1" <?php checked( $estatein_v( 'consent' ), '1' ); ?> required aria-describedby="enquiry-consent-error"<?php echo $estatein_invalid( 'consent' ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped ?>>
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
					<?php estatein_form_error( 'consent', 'enquiry-consent', $estatein_result ); ?>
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
