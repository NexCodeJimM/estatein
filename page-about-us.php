<?php
/**
 * About Us page.
 *
 * Matched by WordPress's template hierarchy via the page-{slug}.php convention -- an
 * editor cannot accidentally select the wrong template from Page Attributes, because
 * there is nothing to select.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	/*
	 * No page-hero here: the comp opens straight into "Our Journey" from the header,
	 * unlike Services/Contact/Properties which each have a heading + lead block.
	 */
	get_template_part( 'template-parts/sections/our-journey' );
	get_template_part( 'template-parts/sections/our-values' );
	get_template_part( 'template-parts/sections/our-achievements' );
	get_template_part( 'template-parts/sections/navigating-experience' );
	get_template_part( 'template-parts/sections/meet-the-team' );
	get_template_part( 'template-parts/sections/valued-clients' );

endwhile;

get_footer();
