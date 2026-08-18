<?php
/**
 * Properties archive — "Discover a World of Possibilities" category cards.
 *
 * Each card is a real property_location term: name, real term description (the
 * design's evocative subtitle, e.g. "Where Waves Beckon" -- genuine editable term
 * data, not invented per-card), and a link that filters the grid below.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_terms = get_terms( array( 'taxonomy' => 'property_location', 'hide_empty' => false ) );

if ( empty( $estatein_terms ) || is_wp_error( $estatein_terms ) ) {
	return;
}
?>
<section class="section section--tight" aria-labelledby="property-categories-heading">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'property-categories-heading',
				'heading' => __( 'Discover a World of Possibilities', 'estatein' ),
				'lead'    => __( 'Our portfolio of properties is as diverse as your dreams. Explore the following categories to find the perfect property that resonates with your vision of home.', 'estatein' ),
			)
		);
		?>

		<div class="grid grid--3">
			<?php foreach ( $estatein_terms as $estatein_term ) : ?>
				<a class="card category-card" href="<?php echo esc_url( get_term_link( $estatein_term ) ); ?>">
					<span class="category-card__media" aria-hidden="true">
						<?php estatein_icon( 'pin', array( 'size' => 32 ) ); ?>
					</span>
					<span class="category-card__body">
						<span class="category-card__title"><?php echo esc_html( $estatein_term->name ); ?></span>
						<?php if ( $estatein_term->description ) : ?>
							<span class="category-card__subtitle"><?php echo esc_html( $estatein_term->description ); ?></span>
						<?php endif; ?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
