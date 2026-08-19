<?php
/**
 * About page — Our Valued Clients.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_query = new WP_Query(
	array(
		'post_type'      => 'client',
		'posts_per_page' => 12,
		// Editorial order, same as the team grid -- see estatein_register_client_cpt().
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	)
);

if ( ! $estatein_query->have_posts() ) {
	return;
}

?>
<section class="section section--tight" aria-labelledby="valued-clients-heading" id="our-clients">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'valued-clients-heading',
				'heading' => __( 'Our Valued Clients', 'estatein' ),
				'lead'    => __( "At Estatein, we have had the privilege of working with a diverse range of clients across various industries. Here are some of the clients we've had the pleasure of serving.", 'estatein' ),
			)
		);

		estatein_carousel_open(
			array(
				'id'      => 'valued-clients-carousel',
				'columns' => 2,
				'class'   => 'carousel--gap-40',
			)
		);

		while ( $estatein_query->have_posts() ) :
			$estatein_query->the_post();
			get_template_part( 'template-parts/cards/client-card' );
		endwhile;

		estatein_carousel_close(
			array(
				'total'    => $estatein_query->post_count,
				'per_page' => 2,
			)
		);

		wp_reset_postdata();
		?>
	</div>
</section>
