<?php
/**
 * About page — Meet the Estatein Team.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_query = new WP_Query(
	array(
		'post_type'      => 'agent',
		'posts_per_page' => 12,
		/*
		 * Order is editorial (founder first), so it comes from the post's Order
		 * attribute rather than publish date -- otherwise re-saving a profile could
		 * shuffle the team.
		 */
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
<section class="section section--tight" aria-labelledby="meet-the-team-heading" id="our-team">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'meet-the-team-heading',
				'heading' => __( 'Meet the Estatein Team', 'estatein' ),
				'lead'    => __( 'At Estatein, our success is driven by the dedication and expertise of our team. Get to know the people behind our mission to make your real estate dreams a reality.', 'estatein' ),
			)
		);
		?>

		<div class="grid grid--4 team-grid">
			<?php
			while ( $estatein_query->have_posts() ) :
				$estatein_query->the_post();
				get_template_part( 'template-parts/cards/agent-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
