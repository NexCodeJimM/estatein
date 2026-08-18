<?php
/**
 * Property card.
 *
 * One partial, two variants -- used on Home's Featured Properties (variant 'spec') and
 * the Properties archive grid (variant 'tag'). Both share the same image, title,
 * excerpt and price/button footer; only the row between the excerpt and the footer
 * changes, per the design.
 *
 * ACF's demo data for the "tag" pill above the title is per-property marketing copy
 * ("Coastal Escapes - Where Waves Beckon") that has no field to source from and would
 * be invented brand copy to reproduce. This renders the property's real
 * `property_type` taxonomy term there instead -- real, editable data rather than a
 * fabricated tagline.
 *
 * @package Estatein
 *
 * @param array $args {
 *     @type int    $post_id Post ID. Defaults to the current post in the loop.
 *     @type string $variant 'spec' (default) or 'tag'.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_post_id = ! empty( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$estatein_variant  = ( isset( $args['variant'] ) && 'tag' === $args['variant'] ) ? 'tag' : 'spec';

if ( ! $estatein_post_id ) {
	return;
}

$estatein_permalink = get_permalink( $estatein_post_id );
$estatein_type      = estatein_get_primary_term_name( $estatein_post_id, 'property_type' );

$estatein_price     = function_exists( 'get_field' ) ? get_field( 'price', $estatein_post_id ) : '';
$estatein_bedrooms   = function_exists( 'get_field' ) ? get_field( 'bedrooms', $estatein_post_id ) : '';
$estatein_bathrooms  = function_exists( 'get_field' ) ? get_field( 'bathrooms', $estatein_post_id ) : '';
?>
<article class="card property-card">
	<a class="property-card__media" href="<?php echo esc_url( $estatein_permalink ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail( $estatein_post_id ) ) : ?>
			<?php echo wp_get_attachment_image( get_post_thumbnail_id( $estatein_post_id ), 'estatein-card', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<?php else : ?>
			<span class="property-card__media-placeholder">
				<?php estatein_icon( 'building', array( 'size' => 32 ) ); ?>
			</span>
		<?php endif; ?>
	</a>

	<div class="property-card__body">
		<?php if ( 'tag' === $estatein_variant && $estatein_type ) : ?>
			<span class="pill property-card__tag"><?php echo esc_html( $estatein_type ); ?></span>
		<?php endif; ?>

		<h3 class="property-card__title">
			<a href="<?php echo esc_url( $estatein_permalink ); ?>"><?php echo esc_html( get_the_title( $estatein_post_id ) ); ?></a>
		</h3>

		<p class="property-card__excerpt">
			<?php echo esc_html( wp_trim_words( get_the_excerpt( $estatein_post_id ), 18, '…' ) ); ?>
			<a class="text-link" href="<?php echo esc_url( $estatein_permalink ); ?>"><?php esc_html_e( 'Read More', 'estatein' ); ?></a>
		</p>

		<?php if ( 'spec' === $estatein_variant ) : ?>
			<div class="property-card__specs">
				<?php if ( '' !== $estatein_bedrooms && null !== $estatein_bedrooms ) : ?>
					<span class="pill property-card__spec">
						<?php estatein_icon( 'bed', array( 'size' => 18 ) ); ?>
						<?php
						printf(
							/* translators: %s: number of bedrooms. */
							esc_html__( '%s-Bedroom', 'estatein' ),
							esc_html( $estatein_bedrooms )
						);
						?>
					</span>
				<?php endif; ?>

				<?php if ( '' !== $estatein_bathrooms && null !== $estatein_bathrooms ) : ?>
					<span class="pill property-card__spec">
						<?php estatein_icon( 'bath', array( 'size' => 18 ) ); ?>
						<?php
						printf(
							/* translators: %s: number of bathrooms. */
							esc_html__( '%s-Bathroom', 'estatein' ),
							esc_html( $estatein_bathrooms )
						);
						?>
					</span>
				<?php endif; ?>

				<?php if ( $estatein_type ) : ?>
					<span class="pill property-card__spec">
						<?php estatein_icon( 'building', array( 'size' => 18 ) ); ?>
						<?php echo esc_html( $estatein_type ); ?>
					</span>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="property-card__footer">
			<?php if ( '' !== $estatein_price && null !== $estatein_price ) : ?>
				<div class="property-card__price">
					<span class="property-card__price-label"><?php esc_html_e( 'Price', 'estatein' ); ?></span>
					<span class="property-card__price-value"><?php echo esc_html( estatein_format_price( $estatein_price ) ); ?></span>
				</div>
			<?php endif; ?>

			<?php
			estatein_button(
				array(
					'label'   => __( 'View Property Details', 'estatein' ),
					'url'     => $estatein_permalink,
					'variant' => 'primary',
					'class'   => 'property-card__cta',
				)
			);
			?>
		</div>
	</div>
</article>
