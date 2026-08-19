<?php
/**
 * About page — Our Journey.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_stats = array(
	array( 'number' => '200+', 'label' => __( 'Happy Customers', 'estatein' ) ),
	array( 'number' => '10k+', 'label' => __( 'Properties For Clients', 'estatein' ) ),
	array( 'number' => '16+', 'label' => __( 'Years of Experience', 'estatein' ) ),
);
?>
<section class="section" aria-labelledby="our-journey-heading" id="our-story">
	<div class="container split">
		<div class="split__content">
			<span class="eyebrow" aria-hidden="true"><?php estatein_section_spark(); ?></span>
			<?php
			/*
			 * h1, not h2: the About comp has no separate page-hero heading, so "Our
			 * Journey" is the page's first and only top-level heading. Rendering it as
			 * an h2 left the page with no h1 at all -- caught by counting h1s per page
			 * rather than assuming the hero removal was self-contained.
			 */
			?>
			<h1 id="our-journey-heading" class="section-header__heading"><?php esc_html_e( 'Our Journey', 'estatein' ); ?></h1>
			<p class="split__lead">
				<?php esc_html_e( "Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary. Over the years, we've expanded our reach, forged valuable partnerships, and gained the trust of countless clients.", 'estatein' ); ?>
			</p>

			<div class="hero__stats split__stats">
				<?php foreach ( $estatein_stats as $estatein_stat ) : ?>
					<div class="hero__stat">
						<span class="hero__stat-number"><?php echo esc_html( $estatein_stat['number'] ); ?></span>
						<span class="hero__stat-label"><?php echo esc_html( $estatein_stat['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="split__media">
			<?php
			/*
			 * The client's own artwork, and its own asset rather than the Home hero's:
			 * this section previously reused the estatein_hero_image Customizer setting,
			 * which put the Home building shot on both pages.
			 *
			 * The rounded corners and the fade to the page colour are baked into the
			 * file's alpha channel, so it is placed at its natural size with no CSS
			 * radius and no cover-crop -- either would cut the corners the artwork
			 * already draws. AVIF with a PNG fallback for Safari below 16.4.
			 */
			?>
			<picture class="split__media-picture">
				<source srcset="<?php echo esc_url( ESTATEIN_URI . 'assets/images/our-journey.avif' ); ?>" type="image/avif">
				<img
					class="split__image"
					src="<?php echo esc_url( ESTATEIN_URI . 'assets/images/our-journey.png' ); ?>"
					width="755" height="546"
					alt="<?php esc_attr_e( 'A scale model of a modern house held in an open hand', 'estatein' ); ?>"
					loading="eager" fetchpriority="high" decoding="async"
				>
			</picture>
		</div>
	</div>
</section>
