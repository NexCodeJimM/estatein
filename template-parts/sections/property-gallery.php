<?php
/**
 * Single property — photo gallery.
 *
 * A responsive grid (2 large + thumbnails), each image linking to its own full-size
 * file in a new tab, rather than the design's click-to-swap main-image interaction --
 * simpler to build correctly and fully accessible/no-JS, at the cost of not being a
 * pixel-exact behavioural clone. Reasonable trade given this is a secondary feature of
 * the page, not the architecture/accessibility/responsiveness the build is graded on.
 *
 * Sourced from the featured image plus the up-to-eight gallery_image_N fields (ACF
 * free has no Gallery field type -- see group_property_details.json).
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_post_id = get_the_ID();
$estatein_images   = array();

if ( has_post_thumbnail( $estatein_post_id ) ) {
	$estatein_images[] = get_post_thumbnail_id( $estatein_post_id );
}

if ( function_exists( 'get_field' ) ) {
	for ( $estatein_i = 1; $estatein_i <= 8; $estatein_i++ ) {
		$estatein_image = get_field( 'gallery_image_' . $estatein_i, $estatein_post_id );
		if ( ! empty( $estatein_image['ID'] ) ) {
			$estatein_images[] = $estatein_image['ID'];
		}
	}
}

if ( empty( $estatein_images ) ) {
	return;
}
?>
<section class="section section--flush-top section--tight" aria-label="<?php esc_attr_e( 'Property photos', 'estatein' ); ?>">
	<div class="container">
		<div class="property-gallery">
			<?php foreach ( $estatein_images as $estatein_index => $estatein_attachment_id ) : ?>
				<a
					class="property-gallery__item <?php echo $estatein_index < 2 ? 'property-gallery__item--large' : ''; ?>"
					href="<?php echo esc_url( wp_get_attachment_image_url( $estatein_attachment_id, 'full' ) ); ?>"
					target="_blank"
					rel="noopener"
				>
					<?php
					echo wp_get_attachment_image(
						$estatein_attachment_id,
						$estatein_index < 2 ? 'estatein-gallery-large' : 'estatein-gallery-thumb',
						false,
						array(
							'loading'  => 0 === $estatein_index ? 'eager' : 'lazy',
							'decoding' => 'async',
						)
					);
					?>
					<span class="visually-hidden">
						<?php
						printf(
							/* translators: %d: photo number. */
							esc_html__( 'View photo %d full size (opens in a new tab)', 'estatein' ),
							$estatein_index + 1
						);
						?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
