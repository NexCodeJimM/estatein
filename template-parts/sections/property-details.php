<?php
/**
 * Single property — Description (with meta) and Key Features, side by side.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_post_id = get_the_ID();
$estatein_bedrooms  = function_exists( 'get_field' ) ? get_field( 'bedrooms', $estatein_post_id ) : '';
$estatein_bathrooms = function_exists( 'get_field' ) ? get_field( 'bathrooms', $estatein_post_id ) : '';
$estatein_area       = function_exists( 'get_field' ) ? get_field( 'floor_area_sqft', $estatein_post_id ) : '';

$estatein_features = array();
if ( function_exists( 'get_field' ) ) {
	for ( $estatein_i = 1; $estatein_i <= 6; $estatein_i++ ) {
		$estatein_feature = get_field( 'feature_' . $estatein_i, $estatein_post_id );
		if ( $estatein_feature ) {
			$estatein_features[] = $estatein_feature;
		}
	}
}
?>
<section class="section section--tight" aria-label="<?php esc_attr_e( 'Property description and features', 'estatein' ); ?>">
	<div class="container split split--top">
		<div class="card property-description">
			<h2 class="property-description__heading"><?php esc_html_e( 'Description', 'estatein' ); ?></h2>

			<div class="property-description__content">
				<?php the_content(); ?>
			</div>

			<?php if ( $estatein_bedrooms || $estatein_bathrooms || $estatein_area ) : ?>
				<div class="property-description__meta">
					<?php if ( '' !== $estatein_bedrooms && null !== $estatein_bedrooms ) : ?>
						<div class="property-description__meta-item">
							<span class="property-description__meta-label">
								<?php estatein_icon( 'bed', array( 'size' => 16 ) ); ?>
								<?php esc_html_e( 'Bedrooms', 'estatein' ); ?>
							</span>
							<span class="property-description__meta-value"><?php echo esc_html( str_pad( (string) $estatein_bedrooms, 2, '0', STR_PAD_LEFT ) ); ?></span>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $estatein_bathrooms && null !== $estatein_bathrooms ) : ?>
						<div class="property-description__meta-item">
							<span class="property-description__meta-label">
								<?php estatein_icon( 'bath', array( 'size' => 16 ) ); ?>
								<?php esc_html_e( 'Bathrooms', 'estatein' ); ?>
							</span>
							<span class="property-description__meta-value"><?php echo esc_html( str_pad( (string) $estatein_bathrooms, 2, '0', STR_PAD_LEFT ) ); ?></span>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $estatein_area && null !== $estatein_area ) : ?>
						<div class="property-description__meta-item">
							<span class="property-description__meta-label">
								<?php estatein_icon( 'area', array( 'size' => 16 ) ); ?>
								<?php esc_html_e( 'Area', 'estatein' ); ?>
							</span>
							<span class="property-description__meta-value">
								<?php
								printf(
									/* translators: %s: square footage. */
									esc_html__( '%s Square Feet', 'estatein' ),
									esc_html( number_format_i18n( (float) $estatein_area ) )
								);
								?>
							</span>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $estatein_features ) : ?>
			<div class="card property-features">
				<h2 class="property-features__heading"><?php esc_html_e( 'Key Features and Amenities', 'estatein' ); ?></h2>

				<ul class="property-features__list" role="list">
					<?php foreach ( $estatein_features as $estatein_feature ) : ?>
						<li class="property-features__item">
							<?php estatein_icon( 'star', array( 'size' => 16 ) ); ?>
							<?php echo esc_html( $estatein_feature ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
