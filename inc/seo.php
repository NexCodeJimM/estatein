<?php
/**
 * SEO and sharing metadata.
 *
 * Everything here is output from data the site already has -- titles, excerpts, ACF
 * fields, featured images, Customizer social links -- so nothing needs a plugin, and
 * all of it steps aside when one is active: if Yoast or Rank Math is loaded, their own
 * output would otherwise duplicate ours, so the whole module short-circuits.
 *
 * What it adds, in order of value:
 *
 *   1. <meta name="description"> per page, from the excerpt / ACF lead / tagline.
 *   2. Open Graph + Twitter Card tags, so shared links get a title, blurb and image.
 *   3. JSON-LD: Organization + WebSite on the front page, RealEstateListing with an
 *      Offer on a property, BreadcrumbList everywhere below the front page.
 *   4. A preload hint for the Home hero image -- the page's LCP element.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether an SEO plugin is handling this already.
 *
 * @return bool
 */
function estatein_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/**
 * Best available one-sentence description for the current request.
 *
 * Order: ACF hero_lead (pages), excerpt, trimmed content, site tagline. Flattened to
 * a single line and capped around 160 characters, which is what result snippets show.
 *
 * @return string
 */
function estatein_seo_description() {
	$text = '';

	if ( is_front_page() ) {
		// The Home hero's own lead (home-hero.php); the page has no excerpt of its own.
		$text = __( 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.', 'estatein' );
	} elseif ( is_singular() ) {
		$post_id = get_queried_object_id();

		if ( function_exists( 'get_field' ) ) {
			$lead = get_field( 'hero_lead', $post_id );
			if ( $lead ) {
				$text = $lead;
			}
		}

		if ( ! $text && has_excerpt( $post_id ) ) {
			$text = get_the_excerpt( $post_id );
		}

		if ( ! $text ) {
			$text = get_post_field( 'post_content', $post_id );
		}
	} elseif ( is_post_type_archive( 'property' ) ) {
		$text = __( 'Explore our curated selection of properties, each offering a unique story and a chance to redefine your life.', 'estatein' );
	}

	if ( ! $text ) {
		$text = get_bloginfo( 'description' );
	}

	$text = wp_strip_all_tags( strip_shortcodes( $text ) );
	$text = preg_replace( '/\s+/', ' ', trim( $text ) );

	return wp_html_excerpt( $text, 160, '…' );
}

/**
 * The image to share for the current request: the featured image, else the Home hero.
 *
 * @return array{url:string,width:int,height:int}|null
 */
function estatein_seo_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		if ( $src ) {
			return array( 'url' => $src[0], 'width' => (int) $src[1], 'height' => (int) $src[2] );
		}
	}

	return array(
		'url'    => ESTATEIN_URI . 'assets/images/hero-desktop.jpg',
		'width'  => 909,
		'height' => 813,
	);
}

/**
 * Print description, Open Graph and Twitter tags.
 */
function estatein_seo_meta_tags() {
	if ( estatein_seo_plugin_active() ) {
		return;
	}

	$description = estatein_seo_description();
	$title       = wp_get_document_title();
	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_singular() ) {
		$url = get_permalink();
	} else {
		$url = home_url( trailingslashit( $GLOBALS['wp']->request ) );
	}
	$image       = estatein_seo_image();
	$type        = is_singular( 'post' ) ? 'article' : 'website';

	echo "\n";
	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );

	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image['url'] ) );
		printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $image['width'] );
		printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $image['height'] );
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image['url'] ) );
	} else {
		echo '<meta name="twitter:card" content="summary">' . "\n";
	}

	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $description ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
	}
}
add_action( 'wp_head', 'estatein_seo_meta_tags', 5 );

/**
 * Structured data as JSON-LD.
 *
 * Built as PHP arrays and wp_json_encode()d, never hand-written JSON, so a quote in a
 * property title cannot break the document. One <script> holding a @graph.
 */
function estatein_seo_json_ld() {
	if ( estatein_seo_plugin_active() ) {
		return;
	}

	$graph  = array();
	$org_id = home_url( '/#organization' );

	$organization = array(
		'@type' => 'RealEstateAgent',
		'@id'   => $org_id,
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
		'logo'  => ESTATEIN_URI . 'assets/images/logo.svg',
	);

	$same_as = wp_list_pluck( estatein_get_social_links(), 'url' );
	if ( $same_as ) {
		$organization['sameAs'] = array_values( $same_as );
	}

	$graph[] = $organization;

	if ( is_front_page() ) {
		$graph[] = array(
			'@type'     => 'WebSite',
			'@id'       => home_url( '/#website' ),
			'url'       => home_url( '/' ),
			'name'      => get_bloginfo( 'name' ),
			'publisher' => array( '@id' => $org_id ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => add_query_arg( 's', '{search_term_string}', get_post_type_archive_link( 'property' ) ),
				),
				'query-input' => 'required name=search_term_string',
			),
		);
	}

	if ( is_singular( 'property' ) ) {
		$post_id = get_queried_object_id();
		$has_acf = function_exists( 'get_field' );
		$price   = $has_acf ? get_field( 'price', $post_id ) : '';
		$address = $has_acf ? get_field( 'address', $post_id ) : '';
		$beds    = $has_acf ? get_field( 'bedrooms', $post_id ) : '';
		$baths   = $has_acf ? get_field( 'bathrooms', $post_id ) : '';
		$area    = $has_acf ? get_field( 'floor_area_sqft', $post_id ) : '';

		$listing = array(
			'@type'       => 'RealEstateListing',
			'@id'         => get_permalink( $post_id ) . '#listing',
			'url'         => get_permalink( $post_id ),
			'name'        => get_the_title( $post_id ),
			'description' => estatein_seo_description(),
			'datePosted'  => get_the_date( 'c', $post_id ),
			'provider'    => array( '@id' => $org_id ),
		);

		if ( has_post_thumbnail( $post_id ) ) {
			$listing['image'] = wp_get_attachment_image_url( get_post_thumbnail_id( $post_id ), 'large' );
		}

		$residence = array(
			'@type' => 'Residence',
			'name'  => get_the_title( $post_id ),
		);
		if ( $address ) {
			$residence['address'] = $address;
		}
		if ( '' !== $beds && null !== $beds ) {
			$residence['numberOfBedrooms'] = (float) $beds;
		}
		if ( '' !== $baths && null !== $baths ) {
			$residence['numberOfBathroomsTotal'] = (float) $baths;
		}
		if ( $area ) {
			$residence['floorSize'] = array(
				'@type'    => 'QuantitativeValue',
				'value'    => (float) $area,
				'unitCode' => 'FTK',
			);
		}
		$listing['about'] = $residence;

		if ( '' !== $price && null !== $price ) {
			$listing['offers'] = array(
				'@type'         => 'Offer',
				'price'         => (float) $price,
				'priceCurrency' => 'USD',
				'availability'  => 'https://schema.org/InStock',
				'url'           => get_permalink( $post_id ),
			);
		}

		$graph[] = $listing;
	}

	if ( ! is_front_page() ) {
		$crumbs = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => __( 'Home', 'estatein' ),
				'item'     => home_url( '/' ),
			),
		);

		if ( is_singular( 'property' ) ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => __( 'Properties', 'estatein' ),
				'item'     => get_post_type_archive_link( 'property' ),
			);
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => get_the_title(),
				'item'     => get_permalink(),
			);
		} elseif ( is_singular() ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => get_the_title(),
				'item'     => get_permalink(),
			);
		} elseif ( is_post_type_archive( 'property' ) ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => __( 'Properties', 'estatein' ),
				'item'     => get_post_type_archive_link( 'property' ),
			);
		}

		if ( count( $crumbs ) > 1 ) {
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $crumbs,
			);
		}
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'estatein_seo_json_ld', 6 );

/**
 * Preload the Home hero image -- the largest contentful paint on the front page.
 *
 * Mirrors the <picture> in home-hero.php: the desktop crop from 1024 up, the supplied
 * frame below. Only printed when the theme's own default art is in use, because a
 * Customizer image has no desktop/mobile pair to hint.
 */
function estatein_preload_hero() {
	if ( ! is_front_page() ) {
		return;
	}

	$custom = get_theme_mod( 'estatein_hero_image', '' );
	if ( $custom && false === strpos( $custom, 'assets/images/hero-section.png' ) ) {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( $custom ) );
		return;
	}

	printf(
		'<link rel="preload" as="image" href="%1$s" media="(min-width: 64rem)" fetchpriority="high">' . "\n" .
		'<link rel="preload" as="image" href="%2$s" media="(max-width: 63.98rem)" fetchpriority="high">' . "\n",
		esc_url( ESTATEIN_URI . 'assets/images/hero-desktop.jpg' ),
		esc_url( ESTATEIN_URI . 'assets/images/hero-section.png' )
	);
}
add_action( 'wp_head', 'estatein_preload_hero', 2 );
