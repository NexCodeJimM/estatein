<?php
/**
 * Contact page — Office Locations.
 *
 * No CPT: exactly two real, one-off offices with no need for their own URL or archive
 * (same reasoning as our-values.php and client-card.php). The All/Regional/
 * International filter is real radio-button state (see main.js initOfficeFilter) with
 * a safe no-JS fallback -- every office simply stays visible without JavaScript,
 * rather than hidden behind a filter a JS-less visitor could never operate.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Email, phone and city per office are the design's own demo strings, the same ones on
 * the README's replace-before-launch list. The map link is a plain search URL for the
 * address, which needs no API key and works on every device's default maps app.
 */
$estatein_offices = array(
	array(
		'category' => 'regional',
		'label'    => __( 'Main Headquarters', 'estatein' ),
		'address'  => __( '123 Estatein Plaza, City Center, Metropolis', 'estatein' ),
		'text'     => __( 'Our main headquarters serve as the heart of Estatein. Located in the bustling city center, this is where our core team of experts operates, driving the excellence and innovation that define us.', 'estatein' ),
		'email'    => 'info@estatein.com',
		'phone'    => '+1 (123) 456-7890',
		'city'     => __( 'Metropolis', 'estatein' ),
	),
	array(
		'category' => 'regional',
		'label'    => __( 'Regional Offices', 'estatein' ),
		'address'  => __( '456 Urban Avenue, Downtown District, Metropolis', 'estatein' ),
		'text'     => __( "Estatein's presence extends to multiple regions, each with its own dynamic real estate landscape. Discover our regional offices, staffed by local experts who understand the nuances of their respective markets.", 'estatein' ),
		'email'    => 'info@restatein.com',
		'phone'    => '+1 (123) 628-7890',
		'city'     => __( 'Metropolis', 'estatein' ),
	),
);

$estatein_filters = array(
	'all'      => __( 'All', 'estatein' ),
	'regional' => __( 'Regional', 'estatein' ),
	'international' => __( 'International', 'estatein' ),
);
?>
<section class="section section--tight" aria-labelledby="office-locations-heading" id="offices">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/global/section-header',
			null,
			array(
				'id'      => 'office-locations-heading',
				'heading' => __( 'Discover Our Office Locations', 'estatein' ),
				'lead'    => __( 'Estatein is here to serve you across multiple locations. Whether you\'re looking to meet our team, discuss real estate opportunities, or simply drop by for a chat, we have offices conveniently located to serve your needs.', 'estatein' ),
			)
		);
		?>

		<div class="office-filter" role="group" aria-label="<?php esc_attr_e( 'Filter offices', 'estatein' ); ?>" data-office-filter>
			<?php foreach ( $estatein_filters as $estatein_value => $estatein_label ) : ?>
				<button
					type="button"
					class="office-filter__btn <?php echo 'all' === $estatein_value ? 'is-active' : ''; ?>"
					data-office-filter-btn
					data-filter="<?php echo esc_attr( $estatein_value ); ?>"
				>
					<?php echo esc_html( $estatein_label ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="grid grid--2 office-grid">
			<?php foreach ( $estatein_offices as $estatein_office ) : ?>
				<div class="office-card" data-office-category="<?php echo esc_attr( $estatein_office['category'] ); ?>">
					<p class="office-card__label"><?php echo esc_html( $estatein_office['label'] ); ?></p>
					<h3 class="office-card__address"><?php echo esc_html( $estatein_office['address'] ); ?></h3>
					<p class="office-card__text"><?php echo esc_html( $estatein_office['text'] ); ?></p>

					<ul class="office-card__meta">
						<li class="pill office-card__pill"><?php estatein_icon( 'mail', array( 'size' => 16 ) ); ?><?php echo esc_html( $estatein_office['email'] ); ?></li>
						<li class="pill office-card__pill"><?php estatein_icon( 'phone', array( 'size' => 16 ) ); ?><?php echo esc_html( $estatein_office['phone'] ); ?></li>
						<li class="pill office-card__pill"><?php estatein_icon( 'pin', array( 'size' => 16 ) ); ?><?php echo esc_html( $estatein_office['city'] ); ?></li>
					</ul>

					<?php
					estatein_button(
						array(
							'label'   => __( 'Get Direction', 'estatein' ),
							'url'     => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $estatein_office['address'] ),
							'variant' => 'primary',
							'class'   => 'office-card__cta',
							'attrs'   => array(
								'rel'    => 'noopener noreferrer',
								'target' => '_blank',
							),
						)
					);
					?>
				</div>
			<?php endforeach; ?>
		</div>

		<p class="office-empty" data-office-empty hidden><?php esc_html_e( 'No offices in this category yet.', 'estatein' ); ?></p>
	</div>
</section>
