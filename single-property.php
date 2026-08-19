<?php
/**
 * Single property.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/sections/property-header' );
	get_template_part( 'template-parts/sections/property-gallery' );
	get_template_part( 'template-parts/sections/property-details' );

	$estatein_address        = function_exists( 'get_field' ) ? get_field( 'address' ) : '';
	$estatein_selected_label = get_the_title() . ( $estatein_address ? ', ' . $estatein_address : '' );

	get_template_part(
		'template-parts/sections/property-enquiry-form',
		null,
		array(
			/* translators: %s: property title. */
			'heading'           => sprintf( __( 'Inquire About %s', 'estatein' ), get_the_title() ),
			'lead'              => __( 'Interested in this property? Fill out the form below, and our real estate experts will get back to you with more details, including scheduling a viewing and answering any questions you may have.', 'estatein' ),
			'selected_property' => $estatein_selected_label,
			'layout'            => 'split',
		)
	);

	get_template_part( 'template-parts/sections/property-pricing' );
	get_template_part( 'template-parts/sections/faq' );

endwhile;

get_footer();
