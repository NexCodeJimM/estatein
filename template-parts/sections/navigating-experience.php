<?php
/**
 * About page — Navigating the Estatein Experience (6 numbered steps).
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_steps = array(
	array(
		'title' => __( 'Discover a World of Possibilities', 'estatein' ),
		'text'  => __( 'Your journey begins with exploring our carefully curated property listings. Use our intuitive search tools to filter properties based on your preferences, including location, type, size, and budget.', 'estatein' ),
	),
	array(
		'title' => __( 'Narrowing Down Your Choices', 'estatein' ),
		'text'  => __( "Once you've found properties that catch your eye, save them to your account or make a shortlist. This allows you to compare and revisit your favorites as you make your decision.", 'estatein' ),
	),
	array(
		'title' => __( 'Personalized Guidance', 'estatein' ),
		'text'  => __( 'Have questions about a property or need more information? Our dedicated team of real estate experts is just a call or message away.', 'estatein' ),
	),
	array(
		'title' => __( 'See It for Yourself', 'estatein' ),
		'text'  => __( "Arrange viewings of the properties you're interested in. We'll coordinate with the property owners and accompany you to ensure you get a firsthand look at your potential new home.", 'estatein' ),
	),
	array(
		'title' => __( 'Making Informed Decisions', 'estatein' ),
		'text'  => __( 'Before making an offer, our team will assist you with due diligence, including property inspections, legal checks, and market analysis. We want you to be fully informed and confident in your choice.', 'estatein' ),
	),
	array(
		'title' => __( 'Getting the Best Deal', 'estatein' ),
		'text'  => __( "We'll help you negotiate the best terms and prepare your offer. Our goal is to secure the property at the right price and on favorable terms.", 'estatein' ),
	),
);
?>
<section class="section section--tight" aria-labelledby="navigating-experience-heading">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'navigating-experience-heading',
				'heading' => __( 'Navigating the Estatein Experience', 'estatein' ),
				'lead'    => __( "At Estatein, we've designed a straightforward process to help you find and purchase your dream property with ease. Here's a step-by-step guide to how it all works.", 'estatein' ),
			)
		);
		?>

		<div class="grid grid--3 step-grid">
			<?php foreach ( $estatein_steps as $estatein_index => $estatein_step ) : ?>
				<div class="step-card">
					<span class="step-card__label">
						<?php
						printf(
							/* translators: %s: zero-padded step number. */
							esc_html__( 'Step %s', 'estatein' ),
							esc_html( str_pad( (string) ( $estatein_index + 1 ), 2, '0', STR_PAD_LEFT ) )
						);
						?>
					</span>
					<div class="step-card__body">
						<h3 class="step-card__title"><?php echo esc_html( $estatein_step['title'] ); ?></h3>
						<p class="step-card__text"><?php echo esc_html( $estatein_step['text'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
