<?php
/**
 * About page — Our Achievements.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_achievements = array(
	array(
		'title' => __( '3+ Years of Excellence', 'estatein' ),
		'text'  => __( "With over 3 years in the industry, we've amassed a wealth of knowledge and experience, becoming a go-to resource for all things real estate.", 'estatein' ),
	),
	array(
		'title' => __( 'Happy Clients', 'estatein' ),
		'text'  => __( 'Our greatest achievement is the satisfaction of our clients. Their success stories fuel our passion for what we do.', 'estatein' ),
	),
	array(
		'title' => __( 'Industry Recognition', 'estatein' ),
		'text'  => __( "We've earned the respect of our peers and industry leaders, with accolades and awards that reflect our commitment to excellence.", 'estatein' ),
	),
);
?>
<section class="section section--tight" aria-labelledby="our-achievements-heading">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'our-achievements-heading',
				'heading' => __( 'Our Achievements', 'estatein' ),
				'lead'    => __( "Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.", 'estatein' ),
			)
		);
		?>

		<div class="grid grid--3">
			<?php foreach ( $estatein_achievements as $estatein_item ) : ?>
				<div class="card plain-card">
					<h3 class="plain-card__title"><?php echo esc_html( $estatein_item['title'] ); ?></h3>
					<p class="plain-card__text"><?php echo esc_html( $estatein_item['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
