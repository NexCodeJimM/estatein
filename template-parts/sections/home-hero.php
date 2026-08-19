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

// The supplied artwork is the default; the Customizer can replace it.
$estatein_hero_image = get_theme_mod( 'estatein_hero_image', '' );
if ( ! $estatein_hero_image ) {
	$estatein_hero_image = ESTATEIN_URI . 'assets/images/hero-section.png';
}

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

		</div>

		<div class="hero__media">
			<?php
			/*
			 * The "Discover Your Dream Property" seam ornament is the client-supplied
			 * artwork, not a hand-built SVG -- an earlier pass recreated it in code
			 * (and animated it, which the design never did).
			 *
			 * AVIF with a PNG fallback: the source asset is AVIF, which Safari only
			 * supports from 16.4, so <picture> keeps older browsers from showing a
			 * broken image. Purely decorative, hence empty alt and aria-hidden. It lives
			 * inside the media block so one rule set anchors it to the image's bottom-left
			 * corner at 390 and to the text/image seam (this block's left edge) at 1024.
			 */
			?>
			<picture class="hero__badge" aria-hidden="true">
				<source srcset="<?php echo esc_url( ESTATEIN_URI . 'assets/images/discover-circle.avif' ); ?>" type="image/avif">
				<img
					src="<?php echo esc_url( ESTATEIN_URI . 'assets/images/discover-circle.png' ); ?>"
					width="175" height="175" alt="" loading="eager" decoding="async"
				>
			</picture>
			<?php
			/*
			 * Two sources, because the client supplied one file and it is the 390 frame:
			 * a 358x302 crop with the mobile comp's rounded corners baked into its alpha.
			 * Stretched across the 1024+ hero it upscaled badly AND showed those corners,
			 * which the desktop comp does not have. So from 1024 the <picture> swaps to a
			 * 909x813 crop of the same building lifted from the 1920 export (square, with
			 * the ornament painted out of its left edge), and the supplied file serves the
			 * stacked layout it was drawn for. A Customizer image, when set, replaces both.
			 */
			?>
			<?php if ( $estatein_hero_image ) : ?>
				<picture>
					<?php if ( false !== strpos( $estatein_hero_image, 'assets/images/hero-section.png' ) ) : ?>
						<source srcset="<?php echo esc_url( ESTATEIN_URI . 'assets/images/hero-desktop.jpg' ); ?>" media="(min-width: 64rem)">
					<?php endif; ?>
					<img class="hero__image" src="<?php echo esc_url( $estatein_hero_image ); ?>" width="358" height="302" alt="" loading="eager" fetchpriority="high">
				</picture>
			<?php else : ?>
				<div class="hero__image hero__image--placeholder" aria-hidden="true">
					<?php estatein_icon( 'building', array( 'size' => 64 ) ); ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
