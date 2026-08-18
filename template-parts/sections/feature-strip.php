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

$estatein_features = array(
	array(
		'icon'  => 'pin',
		'title' => __( 'Find Your Dream Home', 'estatein' ),
		'url'   => $estatein_properties_url,
	),
	array(
		'icon'  => 'chart',
		'title' => __( 'Unlock Property Value', 'estatein' ),
		'url'   => $estatein_services_url,
	),
	array(
		'icon'  => 'building',
		'title' => __( 'Effortless Property Management', 'estatein' ),
		'url'   => $estatein_services_url,
	),
	array(
		'icon'  => 'bulb',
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
						<?php estatein_icon( $estatein_feature['icon'], array( 'size' => 24 ) ); ?>
					</span>
					<span class="feature-strip__corner" aria-hidden="true">
						<?php estatein_icon( 'arrow-up-right', array( 'size' => 16 ) ); ?>
					</span>
					<span class="feature-strip__title"><?php echo esc_html( $estatein_feature['title'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
