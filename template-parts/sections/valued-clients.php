<?php
/**
 * About page — Our Valued Clients.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_clients = array(
	array(
		'name'     => 'ABC Corporation',
		'since'    => '2019',
		'domain'   => __( 'Commercial Real Estate', 'estatein' ),
		'category' => __( 'Luxury Home Development', 'estatein' ),
		'quote'    => "Estatein's expertise in finding the perfect office space for our expanding operations was invaluable. They truly understand our business needs.",
		'url'      => '',
	),
	array(
		'name'     => 'GreenTech Enterprises',
		'since'    => '2018',
		'domain'   => __( 'Commercial Real Estate', 'estatein' ),
		'category' => __( 'Retail Space', 'estatein' ),
		'quote'    => "Estatein's ability to identify prime retail locations helped us expand our brand presence. They are a trusted partner in our growth.",
		'url'      => '',
	),
);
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

		estatein_carousel_open( array( 'id' => 'valued-clients-carousel', 'columns' => 2 ) );

		foreach ( $estatein_clients as $estatein_client ) {
			get_template_part( 'template-parts/cards/client-card', null, $estatein_client );
		}

		estatein_carousel_close(
			array(
				'total'    => count( $estatein_clients ),
				'per_page' => 2,
			)
		);
		?>
	</div>
</section>
