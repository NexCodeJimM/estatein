<?php
/**
 * 404 — Not Found.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$estatein_properties_url = get_post_type_archive_link( 'property' );
$estatein_contact_url    = get_permalink( get_page_by_path( 'contact-us' ) );
?>

<section class="section not-found">
	<div class="container not-found__inner">
		<span class="not-found__code" aria-hidden="true">404</span>

		<h1 class="not-found__heading"><?php esc_html_e( "This Page Doesn't Exist", 'estatein' ); ?></h1>
		<p class="not-found__lead">
			<?php esc_html_e( "The page you're looking for may have been moved, renamed, or is simply taking a break. Let's get you back on track.", 'estatein' ); ?>
		</p>

		<form class="property-search not-found__search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
			<div class="property-search__bar">
				<label class="visually-hidden" for="not-found-search"><?php esc_html_e( 'Search the site', 'estatein' ); ?></label>
				<input type="search" id="not-found-search" name="s" class="property-search__input" placeholder="<?php esc_attr_e( 'Search For A Property', 'estatein' ); ?>">
				<?php estatein_button( array( 'label' => __( 'Search', 'estatein' ), 'variant' => 'primary', 'type' => 'submit' ) ); ?>
			</div>
		</form>

		<div class="not-found__actions">
			<?php
			estatein_button(
				array(
					'label'   => __( 'Back to Home', 'estatein' ),
					'url'     => home_url( '/' ),
					'variant' => 'primary',
				)
			);

			if ( $estatein_properties_url ) {
				estatein_button(
					array(
						'label'   => __( 'Browse Properties', 'estatein' ),
						'url'     => $estatein_properties_url,
						'variant' => 'secondary',
					)
				);
			}

			if ( $estatein_contact_url ) {
				estatein_button(
					array(
						'label'   => __( 'Contact Us', 'estatein' ),
						'url'     => $estatein_contact_url,
						'variant' => 'secondary',
					)
				);
			}
			?>
		</div>
	</div>
</section>

<?php
get_footer();
