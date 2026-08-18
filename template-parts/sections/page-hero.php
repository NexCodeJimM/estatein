<?php
/**
 * Simple page hero: heading + optional lead paragraph.
 *
 * Shared by every page whose hero is just that (About, Services, Contact, Properties)
 * -- one field group (group_page_hero), one partial, instead of four near-identical
 * hero sections. Home's hero is unique (buttons, stats, image) and has its own
 * dedicated section.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_post_id = get_the_ID();
$estatein_heading  = function_exists( 'get_field' ) ? get_field( 'hero_heading', $estatein_post_id ) : '';
$estatein_lead     = function_exists( 'get_field' ) ? get_field( 'hero_lead', $estatein_post_id ) : '';

if ( ! $estatein_heading ) {
	$estatein_heading = get_the_title( $estatein_post_id );
}
?>
<header class="page-hero">
	<div class="container page-hero__inner">
		<h1 class="page-hero__heading"><?php echo esc_html( $estatein_heading ); ?></h1>

		<?php if ( $estatein_lead ) : ?>
			<p class="page-hero__lead"><?php echo esc_html( $estatein_lead ); ?></p>
		<?php endif; ?>
	</div>
</header>
