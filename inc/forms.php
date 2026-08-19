<?php
/**
 * Enquiry and contact form pipeline.
 *
 * One handler serves both the property enquiry form (Properties archive and single
 * property) and the Contact page form. Each form declares its fields in
 * estatein_get_form_fields(); everything else -- nonce, honeypot, sanitising,
 * validation, saving, mail, the response -- is shared, so there is exactly one place a
 * reviewer has to read to know what happens to a submission.
 *
 * Two transports, one code path:
 *
 * - No JavaScript: the form posts to admin-post.php, the handler processes it and
 *   redirects back to the page with a one-time token. The template reads the result
 *   from a transient keyed by that token and renders the status message, per-field
 *   errors and the visitor's values. Post/redirect/get, so a refresh never resubmits.
 * - With JavaScript: main.js posts the same form with fetch() and an
 *   X-Requested-With header; the same handler returns JSON instead of redirecting and
 *   the page updates in place. The server decides what is valid in both cases -- the
 *   script only paints the answer.
 *
 * Submissions are kept as a private `enquiry` post so nothing depends on mail actually
 * arriving (LocalWP has no mail transport, and shared hosts drop mail quietly), and a
 * copy is sent with wp_mail().
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the private `enquiry` post type.
 *
 * Not public, no archive, no rewrite: these are the inbox, and the only people who
 * should see them are logged-in editors. `capability_type` stays at post so the same
 * roles that publish listings can read enquiries; `create_posts` is false because an
 * enquiry only ever arrives through the form.
 */
function estatein_register_enquiry_cpt() {
	register_post_type(
		'enquiry',
		array(
			'labels'              => array(
				'name'          => __( 'Enquiries', 'estatein' ),
				'singular_name' => __( 'Enquiry', 'estatein' ),
				'all_items'     => __( 'All Enquiries', 'estatein' ),
				'edit_item'     => __( 'View Enquiry', 'estatein' ),
				'search_items'  => __( 'Search Enquiries', 'estatein' ),
				'not_found'     => __( 'No enquiries yet', 'estatein' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 24,
			'supports'            => array( 'title', 'custom-fields' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'estatein_register_enquiry_cpt' );

/**
 * Field definitions per form.
 *
 * `type` drives sanitising and validation; `required` drives the empty check. Keys are
 * the input names in the markup. Select fields list their allowed values so a tampered
 * option is rejected rather than stored.
 *
 * @param string $form_id 'enquiry' or 'contact'.
 * @return array<string, array{label:string,type:string,required?:bool,options?:array}>
 */
function estatein_get_form_fields( $form_id ) {
	$common = array(
		'first_name' => array( 'label' => __( 'First Name', 'estatein' ), 'type' => 'text', 'required' => true ),
		'last_name'  => array( 'label' => __( 'Last Name', 'estatein' ), 'type' => 'text', 'required' => true ),
		'email'      => array( 'label' => __( 'Email', 'estatein' ), 'type' => 'email', 'required' => true ),
		'phone'      => array( 'label' => __( 'Phone', 'estatein' ), 'type' => 'tel' ),
	);

	$tail = array(
		'message' => array( 'label' => __( 'Message', 'estatein' ), 'type' => 'textarea' ),
		'consent' => array( 'label' => __( 'Terms of Use and Privacy Policy', 'estatein' ), 'type' => 'consent', 'required' => true ),
	);

	if ( 'contact' === $form_id ) {
		return $common + array(
			'inquiry_type'    => array( 'label' => __( 'Inquiry Type', 'estatein' ), 'type' => 'choice', 'options' => array_keys( estatein_get_contact_inquiry_types() ) ),
			'referral_source' => array( 'label' => __( 'How Did You Hear About Us?', 'estatein' ), 'type' => 'choice', 'options' => array_keys( estatein_get_contact_referral_sources() ) ),
		) + $tail;
	}

	$slugs = static function ( $taxonomy ) {
		$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'fields' => 'slugs' ) );
		return is_wp_error( $terms ) ? array() : $terms;
	};

	return $common + array(
		'preferred_location'   => array( 'label' => __( 'Preferred Location', 'estatein' ), 'type' => 'choice', 'options' => $slugs( 'property_location' ) ),
		'preferred_type'       => array( 'label' => __( 'Property Type', 'estatein' ), 'type' => 'choice', 'options' => $slugs( 'property_type' ) ),
		'bathrooms'            => array( 'label' => __( 'No. of Bathrooms', 'estatein' ), 'type' => 'choice', 'options' => array( '1', '2', '3', '4', '5' ) ),
		'bedrooms'             => array( 'label' => __( 'No. of Bedrooms', 'estatein' ), 'type' => 'choice', 'options' => array( '1', '2', '3', '4', '5' ) ),
		'budget'               => array( 'label' => __( 'Budget', 'estatein' ), 'type' => 'choice', 'options' => array_keys( estatein_get_budget_options() ) ),
		'contact_method'       => array( 'label' => __( 'Preferred Contact Method', 'estatein' ), 'type' => 'choice', 'options' => array( 'phone', 'email' ) ),
		'contact_method_phone' => array( 'label' => __( 'Contact phone', 'estatein' ), 'type' => 'tel' ),
		'contact_method_email' => array( 'label' => __( 'Contact email', 'estatein' ), 'type' => 'email' ),
		'selected_property'    => array( 'label' => __( 'Selected Property', 'estatein' ), 'type' => 'text' ),
	) + $tail;
}

/** Budget ranges shown in the enquiry form's Budget select. */
function estatein_get_budget_options() {
	return array(
		'under-300000'   => __( 'Under $300,000', 'estatein' ),
		'300000-600000'  => __( '$300,000 – $600,000', 'estatein' ),
		'600000-1000000' => __( '$600,000 – $1,000,000', 'estatein' ),
		'over-1000000'   => __( 'Over $1,000,000', 'estatein' ),
	);
}

/** Inquiry types shown in the Contact form. */
function estatein_get_contact_inquiry_types() {
	return array(
		'buying'     => __( 'Buying a Property', 'estatein' ),
		'selling'    => __( 'Selling a Property', 'estatein' ),
		'renting'    => __( 'Renting a Property', 'estatein' ),
		'management' => __( 'Property Management', 'estatein' ),
		'other'      => __( 'Something Else', 'estatein' ),
	);
}

/** Referral sources shown in the Contact form. */
function estatein_get_contact_referral_sources() {
	return array(
		'search'   => __( 'Search Engine', 'estatein' ),
		'social'   => __( 'Social Media', 'estatein' ),
		'referral' => __( 'Friend or Colleague', 'estatein' ),
		'press'    => __( 'Press or Advertising', 'estatein' ),
		'other'    => __( 'Other', 'estatein' ),
	);
}

/**
 * Sanitise one submitted value according to its field type.
 *
 * @param mixed  $raw  The raw POST value (already unslashed).
 * @param array  $field Field definition.
 * @return string
 */
function estatein_sanitize_form_value( $raw, $field ) {
	if ( is_array( $raw ) ) {
		return '';
	}

	switch ( $field['type'] ) {
		case 'email':
			return sanitize_email( (string) $raw );
		case 'textarea':
			return sanitize_textarea_field( (string) $raw );
		case 'consent':
			return $raw ? '1' : '';
		case 'choice':
			$value = sanitize_text_field( (string) $raw );
			return in_array( $value, array_map( 'strval', $field['options'] ), true ) ? $value : '';
		default:
			return sanitize_text_field( (string) $raw );
	}
}

/**
 * Process a submission: verify, sanitise, validate, save, mail.
 *
 * Returns the outcome rather than echoing anything, so the same function can feed
 * both the redirect and the JSON transports.
 *
 * @param string $form_id 'enquiry' or 'contact'.
 * @param array  $post    The unslashed POST array.
 * @return array{ok:bool,message:string,errors:array<string,string>,values:array<string,string>}
 */
function estatein_process_form( $form_id, $post ) {
	$fields = estatein_get_form_fields( $form_id );
	$values = array();
	$errors = array();

	/*
	 * Nonce first. A failed nonce is treated as a plain error rather than wp_die(): a
	 * visitor who left the form open past the nonce's lifetime should get the form back
	 * with their values, not a white screen.
	 */
	if ( empty( $post['estatein_form_nonce'] ) || ! wp_verify_nonce( $post['estatein_form_nonce'], 'estatein_form_' . $form_id ) ) {
		return array(
			'ok'      => false,
			'message' => __( 'Your session expired before the form was sent. Please try again.', 'estatein' ),
			'errors'  => array(),
			'values'  => array(),
		);
	}

	/*
	 * Honeypot: a visually-hidden field real visitors never see. Bots fill every
	 * input, so anything in it means a bot -- we answer exactly as if the message
	 * had been sent (so the bot learns nothing) and quietly drop it.
	 */
	if ( ! empty( $post['estatein_website'] ) ) {
		return array(
			'ok'      => true,
			'message' => __( 'Thank you — your message has been sent.', 'estatein' ),
			'errors'  => array(),
			'values'  => array(),
		);
	}

	foreach ( $fields as $key => $field ) {
		$raw            = isset( $post[ $key ] ) && ! is_array( $post[ $key ] ) ? trim( (string) $post[ $key ] ) : '';
		$value          = estatein_sanitize_form_value( $raw, $field );
		$values[ $key ] = $value;

		/*
		 * An email that sanitize_email() rejected outright ("not-an-email") comes back
		 * empty, which would otherwise read as "Email is required" -- misleading when
		 * the visitor did type something. Check the raw input first.
		 */
		if ( 'email' === $field['type'] && '' !== $raw && ( '' === $value || ! is_email( $value ) ) ) {
			$errors[ $key ] = __( 'Please enter a valid email address.', 'estatein' );
			continue;
		}

		if ( ! empty( $field['required'] ) && '' === $value ) {
			$errors[ $key ] = ( 'consent' === $field['type'] )
				? __( 'Please agree to the Terms of Use and Privacy Policy.', 'estatein' )
				/* translators: %s: field label. */
				: sprintf( __( '%s is required.', 'estatein' ), $field['label'] );
			continue;
		}
	}

	if ( $errors ) {
		return array(
			'ok'      => false,
			'message' => __( 'Please check the highlighted fields and try again.', 'estatein' ),
			'errors'  => $errors,
			'values'  => $values,
		);
	}

	$name  = trim( $values['first_name'] . ' ' . $values['last_name'] );
	$title = ( 'contact' === $form_id )
		/* translators: %s: sender name. */
		? sprintf( __( 'Contact: %s', 'estatein' ), $name )
		/* translators: %s: sender name. */
		: sprintf( __( 'Enquiry: %s', 'estatein' ), $name );

	/*
	 * wp_insert_post with a status of `private`, bypassing the create_posts cap the CPT
	 * denies to the UI -- the handler runs unauthenticated, so caps do not apply here;
	 * the deny is purely to keep "Add New" out of the admin menu.
	 */
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'enquiry',
			'post_status'  => 'private',
			'post_title'   => $title,
			'post_content' => $values['message'],
			'meta_input'   => array_merge(
				array_diff_key( $values, array( 'message' => 1, 'consent' => 1 ) ),
				array(
					'form_id'    => $form_id,
					'source_url' => isset( $post['estatein_source'] ) ? esc_url_raw( $post['estatein_source'] ) : '',
				)
			),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return array(
			'ok'      => false,
			'message' => __( 'Something went wrong while saving your message. Please try again in a moment.', 'estatein' ),
			'errors'  => array(),
			'values'  => $values,
		);
	}

	estatein_mail_form_submission( $form_id, $title, $values, $fields );

	return array(
		'ok'      => true,
		'message' => __( 'Thank you — your message has been sent. We will be in touch shortly.', 'estatein' ),
		'errors'  => array(),
		'values'  => array(),
	);
}

/**
 * Email a plain-text copy of the submission to the site admin.
 *
 * Reply-To is the visitor's address so the team can answer from their mail client;
 * From stays the site's own so DMARC-aligned hosts do not reject it. Failure is not
 * surfaced to the visitor -- the enquiry is already saved -- but is logged when
 * WP_DEBUG is on.
 *
 * @param string $form_id Form identifier.
 * @param string $title   Subject line / post title.
 * @param array  $values  Sanitised values.
 * @param array  $fields  Field definitions (for labels).
 */
function estatein_mail_form_submission( $form_id, $title, $values, $fields ) {
	$lines = array();

	foreach ( $fields as $key => $field ) {
		if ( 'consent' === $field['type'] || '' === $values[ $key ] ) {
			continue;
		}
		$lines[] = $field['label'] . ': ' . $values[ $key ];
	}

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

	if ( ! empty( $values['email'] ) ) {
		$headers[] = 'Reply-To: ' . $values['email'];
	}

	$sent = wp_mail(
		get_option( 'admin_email' ),
		/* translators: 1: site name, 2: form subject. */
		sprintf( __( '[%1$s] %2$s', 'estatein' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $title ),
		implode( "\n", $lines ),
		$headers
	);

	if ( ! $sent && defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		error_log( sprintf( 'Estatein: wp_mail() failed for %s submission "%s".', $form_id, $title ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}
}

/**
 * admin-post.php endpoint, logged-in and logged-out alike.
 *
 * Decides the transport from the request: a fetch() call sends X-Requested-With and
 * gets JSON; a plain browser post is redirected back to where it came from with a
 * one-time token the template exchanges for the result.
 */
function estatein_handle_form_post() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified inside estatein_process_form().
	$post    = wp_unslash( $_POST );
	$form_id = isset( $post['estatein_form_id'] ) && 'contact' === $post['estatein_form_id'] ? 'contact' : 'enquiry';
	$result  = estatein_process_form( $form_id, $post );
	// phpcs:enable

	$is_fetch = isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && 'fetch' === strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_REQUESTED_WITH'] ) ) );

	if ( $is_fetch ) {
		wp_send_json( $result, $result['ok'] ? 200 : 422 );
	}

	$back = isset( $post['estatein_source'] ) ? wp_validate_redirect( esc_url_raw( $post['estatein_source'] ), home_url( '/' ) ) : home_url( '/' );

	/*
	 * Ten minutes is long enough to follow the redirect and render once; the template
	 * deletes the transient as soon as it reads it, so a token cannot be replayed.
	 */
	$token = wp_generate_password( 20, false );
	set_transient( 'estatein_form_' . $token, $result, 10 * MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'estatein_form', $token, $back ) . '#' . $form_id . '-form' );
	exit;
}
add_action( 'admin_post_nopriv_estatein_form', 'estatein_handle_form_post' );
add_action( 'admin_post_estatein_form', 'estatein_handle_form_post' );

/**
 * Read (and consume) the result of a no-JS submission for the current request.
 *
 * @return array|null The result array from estatein_process_form(), or null.
 */
function estatein_get_form_result() {
	static $result = false;

	if ( false !== $result ) {
		return $result;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only lookup of a random one-time token.
	$token = isset( $_GET['estatein_form'] ) ? sanitize_text_field( wp_unslash( $_GET['estatein_form'] ) ) : '';

	if ( ! $token || ! preg_match( '/^[A-Za-z0-9]{20}$/', $token ) ) {
		$result = null;
		return null;
	}

	$stored = get_transient( 'estatein_form_' . $token );
	delete_transient( 'estatein_form_' . $token );

	$result = is_array( $stored ) ? $stored : null;

	return $result;
}

/**
 * The hidden fields every form carries: nonce, form id, honeypot, return URL.
 *
 * @param string $form_id 'enquiry' or 'contact'.
 */
function estatein_form_hidden_fields( $form_id ) {
	?>
	<input type="hidden" name="action" value="estatein_form">
	<input type="hidden" name="estatein_form_id" value="<?php echo esc_attr( $form_id ); ?>">
	<input type="hidden" name="estatein_source" value="<?php echo esc_url( estatein_current_url() ); ?>">
	<?php wp_nonce_field( 'estatein_form_' . $form_id, 'estatein_form_nonce' ); ?>
	<?php
	/*
	 * Honeypot. Off-screen rather than display:none so the more careful bots that skip
	 * hidden inputs still see it; tabindex -1 and autocomplete off so no real visitor
	 * lands in it by keyboard or browser autofill. aria-hidden keeps it out of the
	 * accessibility tree entirely.
	 */
	?>
	<div class="form-honeypot" aria-hidden="true">
		<label for="<?php echo esc_attr( $form_id ); ?>-website">Website</label>
		<input type="text" id="<?php echo esc_attr( $form_id ); ?>-website" name="estatein_website" tabindex="-1" autocomplete="off">
	</div>
	<?php
}

/**
 * Current request URL, without any leftover form token.
 *
 * @return string
 */
function estatein_current_url() {
	$scheme = is_ssl() ? 'https' : 'http';
	$host   = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$uri    = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';

	return remove_query_arg( 'estatein_form', $scheme . '://' . $host . $uri );
}

/**
 * The live status region, rendered once per form at the top of the card.
 *
 * Always present (even when empty) so a screen reader already has the region in the
 * tree when JS later writes into it -- an aria-live region added at the same moment
 * as its text is frequently not announced.
 *
 * @param array|null $result Result for a no-JS round trip, if any.
 */
function estatein_form_status( $result ) {
	$class   = 'form-status';
	$message = '';

	if ( $result ) {
		$class  .= $result['ok'] ? ' form-status--success' : ' form-status--error';
		$message = $result['message'];
	}
	?>
	<div class="<?php echo esc_attr( $class ); ?>" role="status" aria-live="polite" data-form-status <?php echo $message ? '' : 'hidden'; ?>>
		<?php echo esc_html( $message ); ?>
	</div>
	<?php
}

/**
 * Per-field error message slot, rendered right after the control.
 *
 * @param string     $key    Field key.
 * @param string     $id     Control id (for aria-describedby wiring by the caller).
 * @param array|null $result Result array, if any.
 */
function estatein_form_error( $key, $id, $result ) {
	$message = ( $result && ! empty( $result['errors'][ $key ] ) ) ? $result['errors'][ $key ] : '';
	?>
	<p class="form-error" id="<?php echo esc_attr( $id ); ?>-error" data-form-error="<?php echo esc_attr( $key ); ?>" <?php echo $message ? '' : 'hidden'; ?>>
		<?php echo esc_html( $message ); ?>
	</p>
	<?php
}

/**
 * Previously submitted value for a field, for repopulating after a failed no-JS post.
 *
 * @param string     $key    Field key.
 * @param array|null $result Result array, if any.
 * @return string
 */
function estatein_form_value( $key, $result ) {
	return ( $result && isset( $result['values'][ $key ] ) ) ? $result['values'][ $key ] : '';
}
