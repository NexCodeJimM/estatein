<?php
/**
 * Properties archive — hero + search/filter bar.
 *
 * The search form is real and functional (submits ?s= plus taxonomy query args to this
 * same archive URL, no JS required). Pricing Range / Property Size / Build Year are
 * shown per the design but not yet wired to the query -- flagged as a Phase 6 "working
 * filters" candidate rather than half-built here. Location and Property Type select
 * options are read from the live taxonomies rather than hardcoded, since they must
 * always match whatever terms actually exist.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET filter, nothing is written.
$estatein_search_value = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET filter, nothing is written.
$estatein_location_value = isset( $_GET['property_location'] ) ? sanitize_title( wp_unslash( $_GET['property_location'] ) ) : '';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET filter, nothing is written.
$estatein_type_value = isset( $_GET['property_type'] ) ? sanitize_title( wp_unslash( $_GET['property_type'] ) ) : '';

$estatein_locations = get_terms( array( 'taxonomy' => 'property_location', 'hide_empty' => false ) );
$estatein_types      = get_terms( array( 'taxonomy' => 'property_type', 'hide_empty' => false ) );
$estatein_archive_url = get_post_type_archive_link( 'property' );
?>
<header class="page-hero">
	<div class="container page-hero__inner">
		<h1 class="page-hero__heading"><?php esc_html_e( 'Find Your Dream Property', 'estatein' ); ?></h1>
		<p class="page-hero__lead">
			<?php esc_html_e( 'Welcome to Estatein, where your dream property awaits in every corner of our beautiful world. Explore our curated selection of properties, each offering a unique story and a chance to redefine your life.', 'estatein' ); ?>
		</p>
	</div>
</header>

<div class="container">
	<form class="property-search" method="get" action="<?php echo esc_url( $estatein_archive_url ); ?>" role="search">
		<div class="property-search__bar">
			<label class="visually-hidden" for="property-search-input"><?php esc_html_e( 'Search for a property', 'estatein' ); ?></label>
			<input
				type="search"
				id="property-search-input"
				name="s"
				class="property-search__input"
				placeholder="<?php esc_attr_e( 'Search For A Property', 'estatein' ); ?>"
				value="<?php echo esc_attr( $estatein_search_value ); ?>"
			>
			<?php
			estatein_button(
				array(
					'label'      => __( 'Find Property', 'estatein' ),
					'variant'    => 'primary',
					'icon_before' => 'pin',
					'type'       => 'submit',
					'class'      => 'property-search__submit',
				)
			);
			?>
		</div>

		<div class="property-search__filters">
			<div class="property-search__field">
				<label class="visually-hidden" for="filter-location"><?php esc_html_e( 'Location', 'estatein' ); ?></label>
				<select id="filter-location" name="property_location" class="property-search__select">
					<option value=""><?php esc_html_e( 'Location', 'estatein' ); ?></option>
					<?php foreach ( $estatein_locations as $estatein_term ) : ?>
						<option value="<?php echo esc_attr( $estatein_term->slug ); ?>" <?php selected( $estatein_location_value, $estatein_term->slug ); ?>>
							<?php echo esc_html( $estatein_term->name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="property-search__field">
				<label class="visually-hidden" for="filter-type"><?php esc_html_e( 'Property Type', 'estatein' ); ?></label>
				<select id="filter-type" name="property_type" class="property-search__select">
					<option value=""><?php esc_html_e( 'Property Type', 'estatein' ); ?></option>
					<?php foreach ( $estatein_types as $estatein_term ) : ?>
						<option value="<?php echo esc_attr( $estatein_term->slug ); ?>" <?php selected( $estatein_type_value, $estatein_term->slug ); ?>>
							<?php echo esc_html( $estatein_term->name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="property-search__field">
				<label class="visually-hidden" for="filter-price"><?php esc_html_e( 'Pricing Range', 'estatein' ); ?></label>
				<select id="filter-price" name="price_range" class="property-search__select" disabled>
					<option value=""><?php esc_html_e( 'Pricing Range', 'estatein' ); ?></option>
				</select>
			</div>

			<div class="property-search__field">
				<label class="visually-hidden" for="filter-size"><?php esc_html_e( 'Property Size', 'estatein' ); ?></label>
				<select id="filter-size" name="property_size" class="property-search__select" disabled>
					<option value=""><?php esc_html_e( 'Property Size', 'estatein' ); ?></option>
				</select>
			</div>

			<div class="property-search__field">
				<label class="visually-hidden" for="filter-year"><?php esc_html_e( 'Build Year', 'estatein' ); ?></label>
				<select id="filter-year" name="build_year" class="property-search__select" disabled>
					<option value=""><?php esc_html_e( 'Build Year', 'estatein' ); ?></option>
				</select>
			</div>
		</div>
	</form>
</div>
