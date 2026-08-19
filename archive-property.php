<?php
/**
 * Properties archive.
 *
 * This IS the design's "Properties" page -- hero, search, listings carousel and
 * enquiry form all live here rather than on a separate static page, so there is one
 * canonical URL for "browse properties" instead of two competing for the same slug
 * (see inc/post-types.php for why the CPT archive owns /properties/).
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/sections/properties-hero' );
?>

<section class="section section--tight" aria-labelledby="property-grid-heading">
	<div class="container">
		<?php
		/*
		 * "Discover a World of Possibilities" heads the listings themselves on the comp
		 * -- there is no separate row of category cards -- so the section header sits
		 * directly over the carousel, and the category copy ("Coastal Escapes - Where
		 * Waves Beckon") is each card's tag instead.
		 */
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'property-grid-heading',
				'heading' => __( 'Discover a World of Possibilities', 'estatein' ),
				'lead'    => __( 'Our portfolio of properties is as diverse as your dreams. Explore the following categories to find the perfect property that resonates with your vision of home', 'estatein' ),
			)
		);
		?>

		<?php if ( have_posts() ) : ?>

			<?php
			estatein_carousel_open( array( 'id' => 'property-archive-carousel' ) );

			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/cards/property-card', null, array( 'variant' => 'tag' ) );
			endwhile;

			estatein_carousel_close(
				array(
					'total'    => (int) $wp_query->post_count,
					'per_page' => 3,
				)
			);
			?>

		<?php else : ?>

			<p class="empty-state"><?php esc_html_e( 'No properties matched your search. Try adjusting your filters.', 'estatein' ); ?></p>

		<?php endif; ?>
	</div>
</section>

<?php
get_template_part(
	'template-parts/sections/property-enquiry-form',
	null,
	array(
		'heading' => __( "Let's Make it Happen", 'estatein' ),
		'lead'    => __( "Ready to take the first step toward your dream property? Fill out the form below, and our real estate wizards will work their magic to find your perfect match. Don't wait; let's embark on this exciting journey together.", 'estatein' ),
	)
);

get_footer();
