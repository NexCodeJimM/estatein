<?php
/**
 * 4-up feature strip: icon + label + corner arrow.
 *
 * Appears identically on both Home (directly under the hero) and Services (as its
 * hero's supporting strip) -- one shared section, not two copies of the same four
 * cards. Destinations are real pages rather than "#": each card links to wherever that
 * promise is actually fulfilled on the site.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_properties_url = get_post_type_archive_link( 'property' );
$estatein_services_url   = get_permalink( get_page_by_path( 'services' ) );
$estatein_about_url      = get_permalink( get_page_by_path( 'about-us' ) );

/*
 * Icon files are the client-supplied PNG exports (store/money/building/sun-icon.png),
 * not the shared SVG icon set -- these four came with their own baked-in ring
 * ornament matching the design exactly, so they're used as-is rather than redrawn.
 */
$estatein_features = array(
	array(
		'icon'  => 'store-icon.png',
		'title' => __( 'Find Your Dream Home', 'estatein' ),
		'url'   => $estatein_properties_url,
	),
	array(
		'icon'  => 'money-icon.png',
		'title' => __( 'Unlock Property Value', 'estatein' ),
		'url'   => $estatein_services_url,
	),
	array(
		'icon'  => 'building-icon.png',
		'title' => __( 'Effortless Property Management', 'estatein' ),
		'url'   => $estatein_services_url,
	),
	array(
		'icon'  => 'sun-icon.png',
		'title' => __( 'Smart Investments, Informed Decisions', 'estatein' ),
		'url'   => $estatein_about_url,
	),
);
?>
<section class="section section--tight feature-strip">
	<div class="container">
		<div class="grid grid--4">
			<?php foreach ( $estatein_features as $estatein_feature ) : ?>
				<a class="feature-strip__card" href="<?php echo esc_url( $estatein_feature['url'] ? $estatein_feature['url'] : '#' ); ?>">
					<span class="feature-strip__icon">
						<img
							src="<?php echo esc_url( ESTATEIN_URI . 'assets/images/icons/' . $estatein_feature['icon'] ); ?>"
							width="83" height="82" alt="" loading="lazy"
						>
					</span>
					<span class="feature-strip__corner" aria-hidden="true">
						<?php estatein_icon( 'arrow-up-right', array( 'size' => 22 ) ); ?>
					</span>
					<span class="feature-strip__title"><?php echo esc_html( $estatein_feature['title'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
