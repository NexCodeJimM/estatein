<?php
/**
 * Contact page — "Explore Estatein's World" gallery panel.
 *
 * A framed panel on the surface colour with the wavy line-art showing through, six
 * photographs in a two-column mosaic, and the section copy tucked into the bottom of
 * the left column -- laid out exactly as the Contact comp draws it.
 *
 * The photographs are the design's own: no files were supplied for them, so they are
 * lifted from the 1920 export at the size it renders them and shipped as theme
 * assets (they are decorative dressing for this one panel, not editorial content, so
 * the media library gains nothing). Swap the six files to swap the gallery.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Order matters for the mosaic: the first two fill the left column, the next three the
 * right (wide, two halves, wide). Alt text is left empty on purpose -- the panel's
 * heading and lead carry its meaning, and six "team photo" announcements add nothing.
 */
$estatein_photos = array(
	'workspace'     => array( 709, 256 ),
	'meeting-table' => array( 709, 236 ),
	'team-wide'     => array( 709, 256 ),
	'team-a'        => array( 345, 236 ),
	'team-b'        => array( 345, 236 ),
	'handshake'     => array( 709, 280 ),
);

$estatein_img = static function ( $name ) use ( $estatein_photos ) {
	printf(
		'<img class="contact-gallery__img contact-gallery__img--%1$s" src="%2$s" width="%3$d" height="%4$d" alt="" loading="lazy" decoding="async">',
		esc_attr( $name ),
		esc_url( ESTATEIN_URI . 'assets/images/gallery/' . $name . '.jpg' ),
		(int) $estatein_photos[ $name ][0],
		(int) $estatein_photos[ $name ][1]
	);
};
?>
<section class="section section--tight" aria-labelledby="contact-gallery-heading">
	<div class="container">
		<div class="contact-gallery">
			<div class="contact-gallery__col contact-gallery__col--left">
				<?php $estatein_img( 'workspace' ); ?>
				<?php $estatein_img( 'meeting-table' ); ?>

				<div class="contact-gallery__copy">
					<span class="eyebrow" aria-hidden="true"><?php estatein_section_spark(); ?></span>
					<h2 class="contact-gallery__heading" id="contact-gallery-heading"><?php esc_html_e( "Explore Estatein's World", 'estatein' ); ?></h2>
					<p class="contact-gallery__lead"><?php esc_html_e( 'Step inside the world of Estatein, where professionalism meets warmth, and expertise meets passion. Our gallery offers a glimpse into our team and workspaces, inviting you to get to know us better.', 'estatein' ); ?></p>
				</div>
			</div>

			<div class="contact-gallery__col contact-gallery__col--right">
				<?php $estatein_img( 'team-wide' ); ?>
				<div class="contact-gallery__pair">
					<?php $estatein_img( 'team-a' ); ?>
					<?php $estatein_img( 'team-b' ); ?>
				</div>
				<?php $estatein_img( 'handshake' ); ?>
			</div>
		</div>
	</div>
</section>
