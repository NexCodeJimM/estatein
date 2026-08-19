<?php
/**
 * What Our Clients Say.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_query = new WP_Query(
	array(
		'post_type'      => 'testimonial',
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

$estatein_archive_url = get_post_type_archive_link( 'testimonial' );
?>
<section class="section" aria-labelledby="testimonials-heading">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'        => 'testimonials-heading',
				'heading'   => __( 'What Our Clients Say', 'estatein' ),
				'lead'      => __( 'Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.', 'estatein' ),
				'cta_label' => __( 'View All Testimonials', 'estatein' ),
				'cta_url'   => $estatein_archive_url,
			)
		);

		estatein_carousel_open( array( 'id' => 'testimonials-carousel' ) );

		while ( $estatein_query->have_posts() ) :
			$estatein_query->the_post();
			get_template_part( 'template-parts/cards/testimonial-card' );
		endwhile;

		estatein_carousel_close( array( 'total' => $estatein_query->found_posts ) );

		wp_reset_postdata();
		?>
	</div>
</section>
