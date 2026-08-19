<?php
/**
 * Featured Properties.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The comps show "01 of 60" against the full catalogue, so the carousel carries every
 * published listing rather than a truncated slice. Capped at 60 to keep one page's
 * DOM bounded; images inside the cards are lazy-loaded, so off-screen cards cost
 * markup only, not bandwidth.
 */
$estatein_query = new WP_Query(
	array(
		'post_type'      => 'property',
		'posts_per_page' => 60,
		'no_found_rows'  => false,
		/*
		 * Order attribute first, newest after: the design leads with its three named
		 * listings (Seaside Serenity Villa, Metropolitan Haven, Rustic Retreat Cottage),
		 * and an editor should be able to pin whatever replaces them without having to
		 * re-date posts. Everything left at the default order falls back to recency.
		 */
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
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
