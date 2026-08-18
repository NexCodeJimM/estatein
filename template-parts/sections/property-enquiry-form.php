<?php
/**
 * Property enquiry form.
 *
 * Shared by the Properties archive ("Let's Make it Happen") and the single property
 * page ("Inquire About X") -- same fields, the only difference is a read-only
 * "Selected Property" field pre-filled on the single view. One partial either way.
 *
 * MARKUP ONLY in this phase: real semantic fields, labels and structure so the page
 * can be visually verified against the design now. Phase 4 adds the shared, secure
 * submission pipeline (nonce, honeypot, server-side validation with per-field errors,
 * saving to the private `enquiry` CPT, wp_mail, an aria-live status region, and the
 * fetch()-based progressive enhancement) -- built once and used by both this form and
 * the Contact page's form, rather than wiring this one in isolation now and redoing it.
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

$estatein_locations = get_terms( array( 'taxonomy' => 'property_location', 'hide_empty' => false ) );
$estatein_types      = get_terms( array( 'taxonomy' => 'property_type', 'hide_empty' => false ) );

$estatein_budgets = array(
	'under-300000'    => __( 'Under $300,000', 'estatein' ),
	'300000-600000'   => __( '$300,000 – $600,000', 'estatein' ),
	'600000-1000000'  => __( '$600,000 – $1,000,000', 'estatein' ),
	'over-1000000'    => __( 'Over $1,000,000', 'estatein' ),
);
?>
<section class="section section--tight enquiry" aria-labelledby="enquiry-heading">
	<div class="container">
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

		<form class="card enquiry__form" method="post" action="">
			<div class="form-grid">
				<div class="form-field">
					<label for="enquiry-first-name"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
					<input type="text" id="enquiry-first-name" name="first_name" autocomplete="given-name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" required>
				</div>

				<div class="form-field">
					<label for="enquiry-last-name"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
					<input type="text" id="enquiry-last-name" name="last_name" autocomplete="family-name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" required>
				</div>

				<div class="form-field">
					<label for="enquiry-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
					<input type="email" id="enquiry-email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" required>
				</div>

				<div class="form-field">
					<label for="enquiry-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
					<input type="tel" id="enquiry-phone" name="phone" autocomplete="tel" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>">
				</div>

				<div class="form-field">
					<label for="enquiry-location"><?php esc_html_e( 'Preferred Location', 'estatein' ); ?></label>
					<select id="enquiry-location" name="preferred_location">
						<option value=""><?php esc_html_e( 'Select Location', 'estatein' ); ?></option>
						<?php foreach ( $estatein_locations as $estatein_term ) : ?>
							<option value="<?php echo esc_attr( $estatein_term->slug ); ?>"><?php echo esc_html( $estatein_term->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="form-field">
					<label for="enquiry-type"><?php esc_html_e( 'Property Type', 'estatein' ); ?></label>
					<select id="enquiry-type" name="preferred_type">
						<option value=""><?php esc_html_e( 'Select Property Type', 'estatein' ); ?></option>
						<?php foreach ( $estatein_types as $estatein_term ) : ?>
							<option value="<?php echo esc_attr( $estatein_term->slug ); ?>"><?php echo esc_html( $estatein_term->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="form-field">
					<label for="enquiry-bathrooms"><?php esc_html_e( 'No. of Bathrooms', 'estatein' ); ?></label>
					<select id="enquiry-bathrooms" name="bathrooms">
						<option value=""><?php esc_html_e( 'Select no. of Bathrooms', 'estatein' ); ?></option>
						<?php for ( $estatein_i = 1; $estatein_i <= 5; $estatein_i++ ) : ?>
							<option value="<?php echo esc_attr( $estatein_i ); ?>"><?php echo esc_html( $estatein_i ); ?>+</option>
						<?php endfor; ?>
					</select>
				</div>

				<div class="form-field">
					<label for="enquiry-bedrooms"><?php esc_html_e( 'No. of Bedrooms', 'estatein' ); ?></label>
					<select id="enquiry-bedrooms" name="bedrooms">
						<option value=""><?php esc_html_e( 'Select no. of Bedrooms', 'estatein' ); ?></option>
						<?php for ( $estatein_i = 1; $estatein_i <= 5; $estatein_i++ ) : ?>
							<option value="<?php echo esc_attr( $estatein_i ); ?>"><?php echo esc_html( $estatein_i ); ?>+</option>
						<?php endfor; ?>
					</select>
				</div>

				<div class="form-field">
					<label for="enquiry-budget"><?php esc_html_e( 'Budget', 'estatein' ); ?></label>
					<select id="enquiry-budget" name="budget">
						<option value=""><?php esc_html_e( 'Select Budget', 'estatein' ); ?></option>
						<?php foreach ( $estatein_budgets as $estatein_value => $estatein_label ) : ?>
							<option value="<?php echo esc_attr( $estatein_value ); ?>"><?php echo esc_html( $estatein_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<fieldset class="form-field form-field--radio-group">
					<legend><?php esc_html_e( 'Preferred Contact Method', 'estatein' ); ?></legend>
					<div class="radio-pair">
						<label class="radio-pair__option">
							<input type="radio" name="contact_method" value="phone" checked>
							<?php estatein_icon( 'send', array( 'size' => 16 ) ); ?>
							<span class="visually-hidden"><?php esc_html_e( 'Phone', 'estatein' ); ?></span>
							<input type="tel" name="contact_method_phone" placeholder="<?php esc_attr_e( 'Enter Your Number', 'estatein' ); ?>" aria-label="<?php esc_attr_e( 'Phone number for contact', 'estatein' ); ?>">
						</label>
						<label class="radio-pair__option">
							<input type="radio" name="contact_method" value="email">
							<?php estatein_icon( 'mail', array( 'size' => 16 ) ); ?>
							<span class="visually-hidden"><?php esc_html_e( 'Email', 'estatein' ); ?></span>
							<input type="email" name="contact_method_email" placeholder="<?php esc_attr_e( 'Enter Your Email', 'estatein' ); ?>" aria-label="<?php esc_attr_e( 'Email address for contact', 'estatein' ); ?>">
						</label>
					</div>
				</fieldset>

				<?php if ( $estatein_selected ) : ?>
					<div class="form-field form-field--full">
						<label for="enquiry-property"><?php esc_html_e( 'Selected Property', 'estatein' ); ?></label>
						<div class="form-static-value" id="enquiry-property">
							<?php estatein_icon( 'pin', array( 'size' => 18 ) ); ?>
							<?php echo esc_html( $estatein_selected ); ?>
						</div>
						<input type="hidden" name="selected_property" value="<?php echo esc_attr( $estatein_selected ); ?>">
					</div>
				<?php endif; ?>

				<div class="form-field form-field--full">
					<label for="enquiry-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
					<textarea id="enquiry-message" name="message" rows="5" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>"></textarea>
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
