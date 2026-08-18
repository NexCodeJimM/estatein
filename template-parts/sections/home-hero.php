<?php
/**
 * Home hero.
 *
 * Unique to this one section (H1 + lead + two buttons + stat row + a decorative
 * rotating badge + hero image), unlike the simple heading+lead hero every other page
 * shares -- so unlike page-hero.php this content is not ACF-editable. Building a
 * bespoke field group for a section that appears exactly once was judged not worth the
 * time against everything else this phase covers; the copy below is the real design
 * text, not placeholder.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_badge_path_id = 'hero-badge-path-' . wp_unique_id();
$estatein_hero_image    = get_theme_mod( 'estatein_hero_image', '' );

$estatein_stats = array(
	array( 'number' => '200+', 'label' => __( 'Happy Customers', 'estatein' ) ),
	array( 'number' => '10k+', 'label' => __( 'Properties For Clients', 'estatein' ) ),
	array( 'number' => '16+', 'label' => __( 'Years of Experience', 'estatein' ) ),
);
?>
<section class="hero">
	<div class="container hero__inner">
		<div class="hero__content">
			<h1 class="hero__heading"><?php esc_html_e( 'Discover Your Dream Property with Estatein', 'estatein' ); ?></h1>

			<p class="hero__lead">
				<?php esc_html_e( 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.', 'estatein' ); ?>
			</p>

			<div class="hero__actions">
				<?php
				estatein_button(
					array(
						'label'   => __( 'Learn More', 'estatein' ),
						'url'     => '#hero-details',
						'variant' => 'secondary',
					)
				);

				$estatein_properties_url = get_post_type_archive_link( 'property' );
				if ( $estatein_properties_url ) {
					estatein_button(
						array(
							'label'   => __( 'Browse Properties', 'estatein' ),
							'url'     => $estatein_properties_url,
							'variant' => 'primary',
						)
					);
				}
				?>
			</div>

			<div class="hero__stats">
				<?php foreach ( $estatein_stats as $estatein_stat ) : ?>
					<div class="hero__stat">
						<span class="hero__stat-number"><?php echo esc_html( $estatein_stat['number'] ); ?></span>
						<span class="hero__stat-label"><?php echo esc_html( $estatein_stat['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="hero__badge" aria-hidden="true">
				<?php
				/*
				 * Static, not spinning. The comps show a fixed badge; an earlier pass added a
				 * rotation that was never in the design.
				 *
				 * Geometry and colours measured off the 1920 comp: outer ring r=86 stroked
				 * #262626, text on a r=62 path, inner disc r=37.5 filled #1A1A1A, and the
				 * trailing sparkle rendered in the design's gold rather than inheriting white.
				 */
				?>
				<svg class="hero__badge-ring" viewBox="0 0 174 174" xmlns="http://www.w3.org/2000/svg">
					<defs>
						<path id="<?php echo esc_attr( $estatein_badge_path_id ); ?>" d="M87,87 m-62,0 a62,62 0 1,1 124,0 a62,62 0 1,1 -124,0" />
					</defs>

					<circle class="hero__badge-outline" cx="87" cy="87" r="86" />
					<circle class="hero__badge-disc" cx="87" cy="87" r="37.5" />

					<text class="hero__badge-text">
						<textPath href="#<?php echo esc_attr( $estatein_badge_path_id ); ?>" startOffset="8%">
							<?php esc_html_e( 'Discover Your Dream Property', 'estatein' ); ?>
							<tspan class="hero__badge-sparkle">&#10022;</tspan>
						</textPath>
					</text>
				</svg>

				<span class="hero__badge-icon">
					<?php estatein_icon( 'arrow-up-right', array( 'size' => 22 ) ); ?>
				</span>
			</div>
		</div>

		<div class="hero__media">
			<?php if ( $estatein_hero_image ) : ?>
				<img class="hero__image" src="<?php echo esc_url( $estatein_hero_image ); ?>" alt="" loading="eager" fetchpriority="high">
			<?php else : ?>
				<div class="hero__image hero__image--placeholder" aria-hidden="true">
					<?php estatein_icon( 'building', array( 'size' => 64 ) ); ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
