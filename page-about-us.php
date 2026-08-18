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

	get_template_part( 'template-parts/sections/page-hero' );
	get_template_part( 'template-parts/sections/our-journey' );
	get_template_part( 'template-parts/sections/our-values' );
	get_template_part( 'template-parts/sections/our-achievements' );
	get_template_part( 'template-parts/sections/navigating-experience' );
	get_template_part( 'template-parts/sections/meet-the-team' );
	get_template_part( 'template-parts/sections/valued-clients' );

endwhile;

get_footer();
