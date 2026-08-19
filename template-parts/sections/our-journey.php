<?php
/**
 * About page — Our Journey.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_hero_image = get_theme_mod( 'estatein_hero_image', '' );
$estatein_stats       = array(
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
			<?php if ( $estatein_hero_image ) : ?>
				<img class="split__image" src="<?php echo esc_url( $estatein_hero_image ); ?>" alt="" loading="lazy" decoding="async">
			<?php else : ?>
				<div class="split__image split__image--placeholder" aria-hidden="true">
					<?php estatein_icon( 'building', array( 'size' => 64 ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
