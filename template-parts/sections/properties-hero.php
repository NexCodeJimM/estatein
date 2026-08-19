<?php
/**
 * Properties archive — hero + search/filter bar.
 *
 * The search form is real and functional (submits ?s= plus filter query args to this
 * same archive URL, no JS required). Location and Property Type options are read from
 * the live taxonomies; Pricing Range and Property Size from fixed range tables that
 * filter on ACF's numeric meta (see estatein_property_archive_query). Build Year is
 * the one filter still without data behind it, so it stays disabled.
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
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET filter, nothing is written.
$estatein_price_value = isset( $_GET['price_range'] ) ? sanitize_key( wp_unslash( $_GET['price_range'] ) ) : '';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET filter, nothing is written.
$estatein_size_value = isset( $_GET['property_size'] ) ? sanitize_key( wp_unslash( $_GET['property_size'] ) ) : '';

/*
 * Range selects share the term selects' markup: each option is an object with ->slug
 * and ->name, which is all the loop below reads.
 */
$estatein_range_options = static function ( $which ) {
	$options = array();
	foreach ( estatein_get_filter_ranges( $which ) as $slug => $range ) {
		$options[] = (object) array( 'slug' => $slug, 'name' => $range[0] );
	}
	return $options;
};

$estatein_locations = get_terms( array( 'taxonomy' => 'property_location', 'hide_empty' => false ) );
$estatein_types      = get_terms( array( 'taxonomy' => 'property_type', 'hide_empty' => false ) );
$estatein_archive_url = get_post_type_archive_link( 'property' );
?>
<header class="page-hero page-hero--properties">
	<div class="container page-hero__inner">
		<h1 class="page-hero__heading"><?php esc_html_e( 'Find Your Dream Property', 'estatein' ); ?></h1>
		<p class="page-hero__lead">
			<?php esc_html_e( 'Welcome to Estatein, where your dream property awaits in every corner of our beautiful world. Explore our curated selection of properties, each offering a unique story and a chance to redefine your life. With categories to suit every dreamer, your journey', 'estatein' ); ?>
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
			/*
			 * The 390 comp collapses this to a 60x48 icon-only disc; the label is kept
			 * in the markup and hidden with CSS below that width so the button keeps its
			 * accessible name either way.
			 */
			?>
			<button type="submit" class="btn btn--primary property-search__submit">
				<?php estatein_icon( 'search', array( 'size' => 20 ) ); ?>
				<span class="property-search__submit-label"><?php esc_html_e( 'Find Property', 'estatein' ); ?></span>
			</button>
		</div>

		<?php
		/*
		 * Each filter is a real <select> with its own icon cell and chevron drawn around
		 * it; the native control is made transparent over the top so it stays keyboard-
		 * and screen-reader-native. The three filters with no data behind them yet
		 * (Pricing Range / Property Size / Build Year) are rendered disabled rather
		 * than omitted, so the row matches the comp and the gap is honest.
		 */
		$estatein_filters = array(
			array(
				'id'       => 'filter-location',
				'name'     => 'property_location',
				'label'    => __( 'Location', 'estatein' ),
				'icon'     => 'pin',
				'terms'    => $estatein_locations,
				'selected' => $estatein_location_value,
			),
			array(
				'id'       => 'filter-type',
				'name'     => 'property_type',
				'label'    => __( 'Property Type', 'estatein' ),
				'icon'     => 'building',
				'terms'    => $estatein_types,
				'selected' => $estatein_type_value,
			),
			array(
				'id'       => 'filter-price',
				'name'     => 'price_range',
				'label'    => __( 'Pricing Range', 'estatein' ),
				'icon'     => 'money',
				'terms'    => $estatein_range_options( 'price' ),
				'selected' => $estatein_price_value,
			),
			array(
				'id'       => 'filter-size',
				'name'     => 'property_size',
				'label'    => __( 'Property Size', 'estatein' ),
				'icon'     => 'cube',
				'terms'    => $estatein_range_options( 'size' ),
				'selected' => $estatein_size_value,
			),
			array(
				'id'    => 'filter-year',
				'name'  => 'build_year',
				'label' => __( 'Build Year', 'estatein' ),
				'icon'  => 'calendar',
			),
		);
		?>
		<div class="property-search__filters">
			<?php foreach ( $estatein_filters as $estatein_filter ) : ?>
				<?php $estatein_has_terms = ! empty( $estatein_filter['terms'] ) && ! is_wp_error( $estatein_filter['terms'] ); ?>
				<div class="property-search__field">
					<span class="property-search__field-icon" aria-hidden="true"><?php estatein_icon( $estatein_filter['icon'], array( 'size' => 16 ) ); ?></span>
					<label class="visually-hidden" for="<?php echo esc_attr( $estatein_filter['id'] ); ?>"><?php echo esc_html( $estatein_filter['label'] ); ?></label>
					<select
						id="<?php echo esc_attr( $estatein_filter['id'] ); ?>"
						name="<?php echo esc_attr( $estatein_filter['name'] ); ?>"
						class="property-search__select"
						<?php disabled( ! $estatein_has_terms ); ?>
					>
						<option value=""><?php echo esc_html( $estatein_filter['label'] ); ?></option>
						<?php if ( $estatein_has_terms ) : ?>
							<?php foreach ( $estatein_filter['terms'] as $estatein_term ) : ?>
								<option value="<?php echo esc_attr( $estatein_term->slug ); ?>" <?php selected( $estatein_filter['selected'], $estatein_term->slug ); ?>>
									<?php echo esc_html( $estatein_term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<span class="property-search__field-chevron" aria-hidden="true"><?php estatein_icon( 'chevron-down', array( 'size' => 16 ) ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</form>
</div>
