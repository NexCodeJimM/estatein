<?php
/**
 * Single property — photo gallery panel.
 *
 * Laid out as the comp draws it: a framed panel holding a thumbnail strip, two large
 * frames showing the current pair, and a prev/next pager with one dot per pair.
 *
 * Progressive: every thumbnail is a real link to its full-size file, so with no JS a
 * visitor can still open any photo; main.js turns the thumbnails into "show this pair"
 * buttons and wires the pager. The two large frames start on the first two images, so
 * the no-JS page shows exactly what the comp shows.
 *
 * Sourced from the featured image plus the up-to-eight gallery_image_N fields (ACF
 * free has no Gallery field type -- see group_property_details.json); a listing with no
 * gallery still gets its one large photo rather than an empty panel.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_post_id = get_the_ID();
$estatein_images  = array();

/*
 * The eight gallery slots in order, then the featured image: nine photos, the comp's
 * thumb count. Gallery slots lead because they are curated for this panel's large
 * frames (the comp opens on the exterior and the living room); the featured image is
 * sized for the listing card and closes the set. A slot that repeats it is skipped.
 */
if ( function_exists( 'get_field' ) ) {
	for ( $estatein_i = 1; $estatein_i <= 8; $estatein_i++ ) {
		$estatein_image = get_field( 'gallery_image_' . $estatein_i, $estatein_post_id );
		if ( ! empty( $estatein_image['ID'] ) && ! in_array( (int) $estatein_image['ID'], $estatein_images, true ) ) {
			$estatein_images[] = (int) $estatein_image['ID'];
		}
	}
}

if ( has_post_thumbnail( $estatein_post_id ) && ! in_array( (int) get_post_thumbnail_id( $estatein_post_id ), $estatein_images, true ) ) {
	$estatein_images[] = (int) get_post_thumbnail_id( $estatein_post_id );
}

if ( empty( $estatein_images ) ) {
	return;
}

$estatein_count = count( $estatein_images );
$estatein_pairs = (int) ceil( $estatein_count / 2 );
?>
<section class="section section--flush-top section--tight" aria-label="<?php esc_attr_e( 'Property photos', 'estatein' ); ?>">
	<div class="container">
		<div class="property-gallery" data-gallery data-gallery-count="<?php echo esc_attr( $estatein_count ); ?>">

			<ul class="property-gallery__thumbs" role="list">
				<?php foreach ( $estatein_images as $estatein_index => $estatein_id ) : ?>
					<li>
						<a
							class="property-gallery__thumb <?php echo $estatein_index < 2 ? 'is-current' : ''; ?>"
							href="<?php echo esc_url( wp_get_attachment_image_url( $estatein_id, 'full' ) ); ?>"
							target="_blank"
							rel="noopener"
							data-gallery-thumb="<?php echo esc_attr( $estatein_index ); ?>"
						>
							<?php
							echo wp_get_attachment_image(
								$estatein_id,
								'estatein-gallery-thumb',
								false,
								array( 'loading' => 'lazy', 'decoding' => 'async' )
							);
							?>
							<span class="visually-hidden">
								<?php
								printf(
									/* translators: %d: photo number. */
									esc_html__( 'Photo %d', 'estatein' ),
									$estatein_index + 1
								);
								?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>

			<div class="property-gallery__stage">
				<?php for ( $estatein_slot = 0; $estatein_slot < 2; $estatein_slot++ ) : ?>
					<?php if ( isset( $estatein_images[ $estatein_slot ] ) ) : ?>
						<figure class="property-gallery__frame" data-gallery-frame="<?php echo esc_attr( $estatein_slot ); ?>">
							<?php
							echo wp_get_attachment_image(
								$estatein_images[ $estatein_slot ],
								'estatein-gallery-large',
								false,
								array(
									'loading'  => 0 === $estatein_slot ? 'eager' : 'lazy',
									'decoding' => 'async',
								)
							);
							?>
						</figure>
					<?php endif; ?>
				<?php endfor; ?>
			</div>

			<?php if ( $estatein_count > 2 ) : ?>
				<?php
				/*
				 * Hidden until JS wires it: without JS the pager does nothing, and a control
				 * that does nothing is worse than none. main.js removes the attribute.
				 */
				?>
				<div class="property-gallery__pager" data-gallery-pager hidden>
					<?php
					estatein_button(
						array(
							'sr_label' => __( 'Previous photos', 'estatein' ),
							'variant'  => 'secondary',
							'icon'     => 'arrow-right',
							'class'    => 'property-gallery__prev',
							'attrs'    => array( 'data-gallery-prev' => 'true' ),
						)
					);
					?>
					<span class="property-gallery__dots" aria-hidden="true">
						<?php for ( $estatein_d = 0; $estatein_d < $estatein_pairs; $estatein_d++ ) : ?>
							<span class="property-gallery__dot <?php echo 0 === $estatein_d ? 'is-active' : ''; ?>" data-gallery-dot="<?php echo esc_attr( $estatein_d ); ?>"></span>
						<?php endfor; ?>
					</span>
					<?php
					estatein_button(
						array(
							'sr_label' => __( 'Next photos', 'estatein' ),
							'variant'  => 'secondary',
							'icon'     => 'arrow-right',
							'class'    => 'property-gallery__next',
							'attrs'    => array( 'data-gallery-next' => 'true' ),
						)
					);
					?>
					<span class="visually-hidden" aria-live="polite" data-gallery-status></span>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
