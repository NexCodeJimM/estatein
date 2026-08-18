<?php
/**
 * About page — Our Values.
 *
 * A fixed, one-off set of four value statements. No CPT for this: unlike
 * property/agent/testimonial/faq, these never appear in more than one place and have
 * no need for individual URLs, so a CPT would be pure overhead for four static blocks.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_values = array(
	array(
		'icon'  => 'star',
		'title' => __( 'Trust', 'estatein' ),
		'text'  => __( 'Trust is the cornerstone of every successful real estate transaction.', 'estatein' ),
	),
	array(
		'icon'  => 'building',
		'title' => __( 'Excellence', 'estatein' ),
		'text'  => __( 'We set the bar high for ourselves. From the properties we list to the services we provide.', 'estatein' ),
	),
	array(
		'icon'  => 'bulb',
		'title' => __( 'Client-Centric', 'estatein' ),
		'text'  => __( 'Your dreams and needs are at the center of our universe. We listen, understand.', 'estatein' ),
	),
	array(
		'icon'  => 'star',
		'title' => __( 'Our Commitment', 'estatein' ),
		'text'  => __( 'We are dedicated to providing you with the highest level of service, professionalism, and support.', 'estatein' ),
	),
);
?>
<section class="section section--tight" aria-labelledby="our-values-heading">
	<div class="container split split--reverse">
		<div class="split__content">
			<span class="eyebrow" aria-hidden="true">
				<?php estatein_icon( 'star', array( 'size' => 14 ) ); ?>
			</span>
			<h2 id="our-values-heading"><?php esc_html_e( 'Our Values', 'estatein' ); ?></h2>
			<p class="split__lead">
				<?php esc_html_e( 'Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.', 'estatein' ); ?>
			</p>
		</div>

		<div class="value-grid">
			<?php foreach ( $estatein_values as $estatein_value ) : ?>
				<div class="value-grid__item">
					<span class="value-grid__icon">
						<?php estatein_icon( $estatein_value['icon'], array( 'size' => 20 ) ); ?>
					</span>
					<div>
						<h3 class="value-grid__title"><?php echo esc_html( $estatein_value['title'] ); ?></h3>
						<p class="value-grid__text"><?php echo esc_html( $estatein_value['text'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
