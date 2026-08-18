<?php
/**
 * Properties archive.
 *
 * This IS the design's "Properties" page -- hero, search, category cards, grid and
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
get_template_part( 'template-parts/sections/property-categories' );
?>

<section class="section section--tight" aria-labelledby="property-grid-heading">
	<div class="container">
		<h2 class="visually-hidden" id="property-grid-heading"><?php esc_html_e( 'Property Listings', 'estatein' ); ?></h2>

		<?php if ( have_posts() ) : ?>

			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/cards/property-card', null, array( 'variant' => 'tag' ) );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'           => 1,
					'prev_text'          => estatein_get_icon( 'arrow-right', array( 'size' => 18, 'class' => 'pagination__prev-icon' ) ),
					'next_text'          => estatein_get_icon( 'arrow-right', array( 'size' => 18 ) ),
					'screen_reader_text' => esc_html__( 'Properties navigation', 'estatein' ),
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
