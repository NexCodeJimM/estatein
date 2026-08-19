<?php
/**
 * Custom post types and taxonomies.
 *
 * Registered in PHP rather than through the ACF UI, per project convention: content
 * architecture belongs to the theme and travels with it, whereas ACF's field groups
 * describe how that content is edited (see inc/acf.php).
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the `property` post type.
 *
 * Both the archive and single posts share the 'properties' URL segment
 * (/properties/ and /properties/seaside-serenity-villa/) -- the design's Properties
 * page IS the archive (search bar, filters and grid all live in one template), so there
 * is deliberately no separate static "Properties" page competing for that slug.
 */
function estatein_register_property_cpt() {
	register_post_type(
		'property',
		array(
			'labels'       => array(
				'name'                  => __( 'Properties', 'estatein' ),
				'singular_name'         => __( 'Property', 'estatein' ),
				'add_new_item'          => __( 'Add New Property', 'estatein' ),
				'edit_item'             => __( 'Edit Property', 'estatein' ),
				'new_item'              => __( 'New Property', 'estatein' ),
				'view_item'             => __( 'View Property', 'estatein' ),
				'view_items'            => __( 'View Properties', 'estatein' ),
				'search_items'          => __( 'Search Properties', 'estatein' ),
				'not_found'             => __( 'No properties found', 'estatein' ),
				'not_found_in_trash'    => __( 'No properties found in Trash', 'estatein' ),
				'all_items'             => __( 'All Properties', 'estatein' ),
				'archives'              => __( 'Property Archives', 'estatein' ),
				'featured_image'        => __( 'Primary Photo', 'estatein' ),
				'set_featured_image'    => __( 'Set primary photo', 'estatein' ),
				'remove_featured_image' => __( 'Remove primary photo', 'estatein' ),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-admin-home',
			'menu_position' => 20,
			// page-attributes exposes the Order box, which both property carousels sort on.
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes' ),
			'has_archive'  => 'properties',
			'rewrite'      => array(
				'slug'       => 'properties',
				'with_front' => false,
			),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'estatein_register_property_cpt' );

/**
 * Register the `agent` post type.
 *
 * No archive: the design never lists agents on their own page, only embedded via
 * agent-card.php on the About page and (optionally) a property's listing agent. Still
 * public with its own single URL so a direct link works if one is ever needed.
 */
function estatein_register_agent_cpt() {
	register_post_type(
		'agent',
		array(
			'labels'       => array(
				'name'               => __( 'Agents', 'estatein' ),
				'singular_name'      => __( 'Agent', 'estatein' ),
				'add_new_item'       => __( 'Add New Agent', 'estatein' ),
				'edit_item'          => __( 'Edit Agent', 'estatein' ),
				'new_item'           => __( 'New Agent', 'estatein' ),
				'search_items'       => __( 'Search Agents', 'estatein' ),
				'not_found'          => __( 'No agents found', 'estatein' ),
				'not_found_in_trash' => __( 'No agents found in Trash', 'estatein' ),
				'all_items'          => __( 'All Agents', 'estatein' ),
				'featured_image'     => __( 'Portrait', 'estatein' ),
				'set_featured_image' => __( 'Set portrait', 'estatein' ),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-businessperson',
			'menu_position' => 21,
			// page-attributes exposes the Order box; the team grid sorts on it.
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'agents',
				'with_front' => false,
			),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'estatein_register_agent_cpt' );

/**
 * Register the `testimonial` post type.
 *
 * The title field holds the review's short headline ("Exceptional Service!"); the
 * reviewer's name, location and quote are ACF fields (see inc/acf.php) so the title
 * stays free for the headline the design actually shows above the stars.
 */
function estatein_register_testimonial_cpt() {
	register_post_type(
		'testimonial',
		array(
			'labels'       => array(
				'name'               => __( 'Testimonials', 'estatein' ),
				'singular_name'      => __( 'Testimonial', 'estatein' ),
				'add_new_item'       => __( 'Add New Testimonial', 'estatein' ),
				'edit_item'          => __( 'Edit Testimonial', 'estatein' ),
				'new_item'           => __( 'New Testimonial', 'estatein' ),
				'search_items'       => __( 'Search Testimonials', 'estatein' ),
				'not_found'          => __( 'No testimonials found', 'estatein' ),
				'not_found_in_trash' => __( 'No testimonials found in Trash', 'estatein' ),
				'all_items'          => __( 'All Testimonials', 'estatein' ),
				'featured_image'     => __( 'Client Photo', 'estatein' ),
				'set_featured_image' => __( 'Set client photo', 'estatein' ),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-format-quote',
			'menu_position' => 22,
			'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
			'has_archive'  => 'testimonials',
			'rewrite'      => array(
				'slug'       => 'testimonials',
				'with_front' => false,
			),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'estatein_register_testimonial_cpt' );

/**
 * Register the `client` post type.
 *
 * The title holds the company name; since-year, domain, category, quote and website
 * are ACF fields (see acf-json/group_client_details.json).
 *
 * Not public, unlike agents: there is no design for a single-client page, so giving
 * these their own URLs would only expose an unstyled template to visitors and to
 * search. They exist purely to fill the About page's carousel, so they get an admin
 * UI and nothing else. `page-attributes` exposes the Order box, which is what the
 * carousel sorts on -- the sequence is editorial, not chronological.
 */
function estatein_register_client_cpt() {
	register_post_type(
		'client',
		array(
			'labels'             => array(
				'name'               => __( 'Clients', 'estatein' ),
				'singular_name'      => __( 'Client', 'estatein' ),
				'add_new_item'       => __( 'Add New Client', 'estatein' ),
				'edit_item'          => __( 'Edit Client', 'estatein' ),
				'new_item'           => __( 'New Client', 'estatein' ),
				'search_items'       => __( 'Search Clients', 'estatein' ),
				'not_found'          => __( 'No clients found', 'estatein' ),
				'not_found_in_trash' => __( 'No clients found in Trash', 'estatein' ),
				'all_items'          => __( 'All Clients', 'estatein' ),
			),
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'publicly_queryable' => false,
			'exclude_from_search' => true,
			'menu_icon'          => 'dashicons-groups',
			'menu_position'      => 23,
			'supports'           => array( 'title', 'page-attributes' ),
			'has_archive'        => false,
			'rewrite'            => false,
			'show_in_rest'       => true,
		)
	);
}
add_action( 'init', 'estatein_register_client_cpt' );

/**
 * Register the property taxonomies.
 *
 * All three are hierarchical. None of them actually needs parent/child nesting today,
 * but 'hierarchical' is also what gives editors the checkbox-list meta box instead of
 * the free-type tag entry field -- the right UI for picking from a fixed vocabulary
 * (Villa/Apartment/..., For Sale/For Rent/Sold) rather than inventing new terms on a
 * property-by-property basis.
 */
function estatein_register_property_taxonomies() {
	register_taxonomy(
		'property_type',
		'property',
		array(
			'labels'            => array(
				'name'          => __( 'Property Types', 'estatein' ),
				'singular_name' => __( 'Property Type', 'estatein' ),
				'search_items'  => __( 'Search Property Types', 'estatein' ),
				'all_items'     => __( 'All Property Types', 'estatein' ),
				'edit_item'     => __( 'Edit Property Type', 'estatein' ),
				'update_item'   => __( 'Update Property Type', 'estatein' ),
				'add_new_item'  => __( 'Add New Property Type', 'estatein' ),
				'new_item_name' => __( 'New Property Type Name', 'estatein' ),
				'menu_name'     => __( 'Property Types', 'estatein' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'property-type' ),
		)
	);

	register_taxonomy(
		'property_location',
		'property',
		array(
			'labels'            => array(
				'name'          => __( 'Locations', 'estatein' ),
				'singular_name' => __( 'Location', 'estatein' ),
				'search_items'  => __( 'Search Locations', 'estatein' ),
				'all_items'     => __( 'All Locations', 'estatein' ),
				'edit_item'     => __( 'Edit Location', 'estatein' ),
				'update_item'   => __( 'Update Location', 'estatein' ),
				'add_new_item'  => __( 'Add New Location', 'estatein' ),
				'new_item_name' => __( 'New Location Name', 'estatein' ),
				'menu_name'     => __( 'Locations', 'estatein' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'property-location' ),
		)
	);

	register_taxonomy(
		'property_status',
		'property',
		array(
			'labels'            => array(
				'name'          => __( 'Statuses', 'estatein' ),
				'singular_name' => __( 'Status', 'estatein' ),
				'search_items'  => __( 'Search Statuses', 'estatein' ),
				'all_items'     => __( 'All Statuses', 'estatein' ),
				'edit_item'     => __( 'Edit Status', 'estatein' ),
				'update_item'   => __( 'Update Status', 'estatein' ),
				'add_new_item'  => __( 'Add New Status', 'estatein' ),
				'new_item_name' => __( 'New Status Name', 'estatein' ),
				'menu_name'     => __( 'Statuses', 'estatein' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'property-status' ),
		)
	);
}
add_action( 'init', 'estatein_register_property_taxonomies' );

/**
 * Register the `faq` post type.
 *
 * The design shows the same three questions verbatim on both Home and the single
 * property page, and offers a "View All FAQ's" button -- real repeated content with an
 * implied archive, not a per-page one-off. Modelled as its own lightweight CPT (title =
 * question, an `answer` ACF field) rather than duplicating the copy in two templates,
 * the same reasoning already applied to `testimonial`.
 */
function estatein_register_faq_cpt() {
	register_post_type(
		'faq',
		array(
			'labels'       => array(
				'name'               => __( 'FAQs', 'estatein' ),
				'singular_name'      => __( 'FAQ', 'estatein' ),
				'add_new_item'       => __( 'Add New FAQ', 'estatein' ),
				'edit_item'          => __( 'Edit FAQ', 'estatein' ),
				'new_item'           => __( 'New FAQ', 'estatein' ),
				'search_items'       => __( 'Search FAQs', 'estatein' ),
				'not_found'          => __( 'No FAQs found', 'estatein' ),
				'not_found_in_trash' => __( 'No FAQs found in Trash', 'estatein' ),
				'all_items'          => __( 'All FAQs', 'estatein' ),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-editor-help',
			'menu_position' => 23,
			'supports'     => array( 'title', 'page-attributes' ),
			'has_archive'  => 'faqs',
			'rewrite'      => array(
				'slug'       => 'faqs',
				'with_front' => false,
			),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'estatein_register_faq_cpt' );

/**
 * The Pricing Range and Property Size filter options: slug => [label, min, max].
 *
 * Ranges rather than free numbers so the URL stays readable (?price_range=600k-1m)
 * and so a tampered value simply matches nothing. Min/max are inclusive; null is
 * open-ended. Build Year stays a label-only select because no field records it yet.
 *
 * @param string $which 'price' or 'size'.
 * @return array<string, array{0:string,1:int|null,2:int|null}>
 */
function estatein_get_filter_ranges( $which ) {
	if ( 'size' === $which ) {
		return array(
			'under-1500' => array( __( 'Under 1,500 sq ft', 'estatein' ), null, 1499 ),
			'1500-2500'  => array( __( '1,500 – 2,500 sq ft', 'estatein' ), 1500, 2500 ),
			'2500-4000'  => array( __( '2,500 – 4,000 sq ft', 'estatein' ), 2501, 4000 ),
			'over-4000'  => array( __( 'Over 4,000 sq ft', 'estatein' ), 4001, null ),
		);
	}

	return array(
		'under-300k' => array( __( 'Under $300,000', 'estatein' ), null, 299999 ),
		'300k-600k'  => array( __( '$300,000 – $600,000', 'estatein' ), 300000, 600000 ),
		'600k-1m'    => array( __( '$600,000 – $1,000,000', 'estatein' ), 600001, 1000000 ),
		'over-1m'    => array( __( 'Over $1,000,000', 'estatein' ), 1000001, null ),
	);
}

/**
 * Turn a chosen range into a meta_query clause, or nothing if the slug is unknown.
 *
 * @param string $which 'price' or 'size'.
 * @param string $slug  Submitted range slug.
 * @return array|null
 */
function estatein_filter_range_clause( $which, $slug ) {
	$ranges = estatein_get_filter_ranges( $which );
	if ( ! isset( $ranges[ $slug ] ) ) {
		return null;
	}

	list( , $min, $max ) = $ranges[ $slug ];
	$key = 'price' === $which ? 'price' : 'floor_area_sqft';

	if ( null !== $min && null !== $max ) {
		return array( 'key' => $key, 'value' => array( $min, $max ), 'type' => 'NUMERIC', 'compare' => 'BETWEEN' );
	}
	if ( null !== $min ) {
		return array( 'key' => $key, 'value' => $min, 'type' => 'NUMERIC', 'compare' => '>=' );
	}
	return array( 'key' => $key, 'value' => $max, 'type' => 'NUMERIC', 'compare' => '<=' );
}

/**
 * Query tweaks for the property archive.
 *
 * The archive is a carousel, not a paginated grid: the Properties comp shows the
 * listings as a 3-up track with an "01 of N" counter and arrows, exactly like Home's
 * Featured Properties, and no pagination anywhere. So the main query returns every
 * listing in one page -- the same count Home already renders -- ordered by the Order
 * attribute then recency (see featured-properties.php for why). It also applies the
 * taxonomy/search filters from properties-hero.php's GET form, which WordPress does
 * not wire up on its own.
 *
 * @param WP_Query $query The query being modified.
 */
function estatein_property_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! $query->is_post_type_archive( 'property' ) && ! $query->is_tax( array( 'property_type', 'property_location', 'property_status' ) ) ) {
		return;
	}

	$query->set( 'posts_per_page', -1 );
	$query->set(
		'orderby',
		array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		)
	);

	$tax_query = array();

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET filter, nothing is written.
	if ( ! empty( $_GET['property_location'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'property_location',
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Sanitized below.
			'field'    => 'slug',
			'terms'    => sanitize_title( wp_unslash( $_GET['property_location'] ) ),
		);
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET filter, nothing is written.
	if ( ! empty( $_GET['property_type'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'property_type',
			'field'    => 'slug',
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Sanitized below.
			'terms'    => sanitize_title( wp_unslash( $_GET['property_type'] ) ),
		);
	}

	if ( $tax_query ) {
		$query->set( 'tax_query', $tax_query );
	}

	/*
	 * Pricing Range / Property Size: ACF stores both as plain post meta, so a NUMERIC
	 * meta_query on the field key is all that is needed -- no ACF dependency here.
	 */
	$meta_query = array();
	foreach ( array( 'price_range' => 'price', 'property_size' => 'size' ) as $param => $which ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET filter, nothing is written.
		if ( empty( $_GET[ $param ] ) ) {
			continue;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Sanitized here.
		$clause = estatein_filter_range_clause( $which, sanitize_key( wp_unslash( $_GET[ $param ] ) ) );
		if ( $clause ) {
			$meta_query[] = $clause;
		}
	}

	if ( $meta_query ) {
		$meta_query['relation'] = 'AND';
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'pre_get_posts', 'estatein_property_archive_query' );

/**
 * Keep a searched/filtered property archive on the archive template.
 *
 * The search bar always posts `s`, and any `s` in the URL flips is_search() on, which
 * makes the template hierarchy reach for search.php -- the blog's results page -- for
 * what is still the property archive with a filter applied. So the listings, the
 * carousel and the enquiry form all vanished the moment anyone used the search bar.
 * Route those requests back to archive-property.php.
 *
 * @param string $template Template the hierarchy chose.
 * @return string
 */
function estatein_property_search_template( $template ) {
	if ( is_search() && is_post_type_archive( 'property' ) ) {
		$archive = locate_template( 'archive-property.php' );
		if ( $archive ) {
			return $archive;
		}
	}
	return $template;
}
add_filter( 'template_include', 'estatein_property_search_template' );

/**
 * Keep the document title correct when the property search bar is submitted with
 * every field left blank except a taxonomy filter.
 *
 * The search form (properties-hero.php) always posts a `s` field so free-text search
 * works, but an empty `s=` in the URL is still enough for WordPress to flip
 * is_search() to true -- confirmed directly against this install, not assumed -- which
 * overwrites the title with "Search Results for " even though we are still squarely on
 * the property archive with only a taxonomy filter applied. This corrects the title in
 * that specific case; a real, non-empty search still gets the normal search title.
 *
 * @param array $title Document title parts.
 * @return array
 */
function estatein_fix_property_filter_title( $title ) {
	if ( is_search() && '' === get_search_query() && is_post_type_archive( 'property' ) ) {
		$title['title'] = post_type_archive_title( '', false );
	}

	return $title;
}
add_filter( 'document_title_parts', 'estatein_fix_property_filter_title' );

/**
 * Strip the generic "Archives: " prefix from post type archive titles.
 *
 * Confirmed directly against this WordPress version: get_the_archive_title() prefixes
 * post type archives with "Archives: " (e.g. "Archives: FAQs"), not just taxonomy/
 * category/tag archives as documented -- the design's archive headings are plain
 * ("FAQs", "Testimonials"), so this strips it back to the bare label. Category/tag/
 * author archive titles are untouched.
 *
 * @param string $title Archive title.
 * @return string
 */
function estatein_clean_post_type_archive_title( $title ) {
	if ( is_post_type_archive() ) {
		// $display=false: without it, post_type_archive_title() ECHOES the title
		// directly (its own default behaviour) and returns null -- which silently
		// duplicated the heading on the page and fed null into wp_kses_post()
		// downstream, surfacing as a PHP deprecation notice. Caught by sweeping every
		// route with WP_DEBUG on, not assumed.
		$title = post_type_archive_title( '', false );
	}

	return $title;
}
add_filter( 'get_the_archive_title', 'estatein_clean_post_type_archive_title' );
