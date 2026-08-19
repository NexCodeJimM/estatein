<?php
/**
 * Contact Us page.
 *
 * The "a contact page template" the brief asks for. The form itself is markup-only in
 * this phase -- see template-parts/sections/contact-form.php for why -- Phase 4 wires
 * the shared submission pipeline.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/sections/page-hero' );
	get_template_part( 'template-parts/sections/contact-channels' );
	get_template_part( 'template-parts/sections/contact-form' );
	get_template_part( 'template-parts/sections/office-locations' );
	get_template_part( 'template-parts/sections/contact-gallery' );

endwhile;

get_footer();
