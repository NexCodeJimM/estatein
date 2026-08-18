<?php
/**
 * Home page.
 *
 * Reads as a list of get_template_part() calls -- every section is its own file under
 * template-parts/sections/, so this stays a table of contents rather than a wall of
 * markup.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/sections/home-hero' );
get_template_part( 'template-parts/sections/feature-strip' );
get_template_part( 'template-parts/sections/featured-properties' );
get_template_part( 'template-parts/sections/testimonials' );
get_template_part( 'template-parts/sections/faq' );

get_footer();
