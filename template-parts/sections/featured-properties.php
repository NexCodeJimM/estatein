<?php
/**
 * Featured Properties.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_query = new WP_Query(
	array(
		'post_type'      => 'property',
		'posts_per_page' => 12,
		'no_found_rows'  => false,
	)
);

if ( ! $estatein_query->have_posts() ) {
	return;
}

$estatein_properties_url = get_post_type_archive_link( 'property' );
?>
<section class="section" aria-labelledby="featured-properties-heading">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'        => 'featured-properties-heading',
				'heading'   => __( 'Featured Properties', 'estatein' ),
				'lead'      => __( 'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein.', 'estatein' ),
				'cta_label' => __( 'View All Properties', 'estatein' ),
				'cta_url'   => $estatein_properties_url,
			)
		);

		estatein_carousel_open( array( 'id' => 'featured-properties-carousel' ) );

		while ( $estatein_query->have_posts() ) :
			$estatein_query->the_post();
			get_template_part( 'template-parts/cards/property-card', null, array( 'variant' => 'spec' ) );
		endwhile;

		estatein_carousel_close( array( 'total' => $estatein_query->found_posts ) );

		wp_reset_postdata();
		?>
	</div>
</section>
