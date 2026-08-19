<?php
/**
 * Frequently Asked Questions.
 *
 * Shared verbatim by Home and the single property page -- one section, one real FAQ
 * CPT, queried fresh wherever it's included rather than duplicated content.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_query = new WP_Query(
	array(
		'post_type'      => 'faq',
		'posts_per_page' => 12,
		'no_found_rows'  => false,
		// Order attribute first so the design's three lead; the rest by recency.
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);

if ( ! $estatein_query->have_posts() ) {
	return;
}

$estatein_archive_url = get_post_type_archive_link( 'faq' );
?>
<section class="section" aria-labelledby="faq-heading">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'        => 'faq-heading',
				'heading'   => __( 'Frequently Asked Questions', 'estatein' ),
				'lead'      => __( "Find answers to common questions about Estatein's services, property listings, and the real estate process. We're here to provide clarity and assist you every step of the way.", 'estatein' ),
				'cta_label' => __( "View All FAQ's", 'estatein' ),
				'cta_url'   => $estatein_archive_url,
			)
		);

		estatein_carousel_open( array( 'id' => 'faq-carousel-' . get_the_ID() ) );

		while ( $estatein_query->have_posts() ) :
			$estatein_query->the_post();
			get_template_part( 'template-parts/cards/faq-card' );
		endwhile;

		estatein_carousel_close( array( 'total' => $estatein_query->found_posts ) );

		wp_reset_postdata();
		?>
	</div>
</section>
