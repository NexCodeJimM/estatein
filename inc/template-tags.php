<?php
/**
 * Reusable presentation helpers.
 *
 * These are the theme's shared building blocks. Anything that appears in more than one
 * template lives here as a single function so there is exactly one definition of a
 * button, a logo or a menu tree in the codebase.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a button or button-styled link.
 *
 * The design uses one button shape in three treatments and both element types, so this
 * is deliberately the only place button markup is written. Passing `url` produces an
 * anchor; omitting it produces a <button>, which keeps semantics honest -- a control
 * that does not navigate must not be a link.
 *
 * @param array $args {
 *     @type string $label      Visible text. Required unless `sr_label` is given.
 *     @type string $sr_label   Screen-reader-only name, for icon-only controls.
 *     @type string $url        Destination. Omit for a <button>.
 *     @type string $variant    'primary' | 'secondary' | 'ghost'. Default 'primary'.
 *     @type string $size       'sm' | 'md'. Default 'md'.
 *     @type string $icon       Icon name appended after the label.
 *     @type string $icon_before Icon name prepended before the label.
 *     @type int    $icon_size  Icon pixel size. Default 20.
 *     @type string $class      Extra class names.
 *     @type string $type       Button type attribute when rendering a <button>.
 *     @type array  $attrs      Extra HTML attributes as name => value.
 * }
 * @return string Escaped markup.
 */
function estatein_get_button( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'label'       => '',
			'sr_label'    => '',
			'url'         => '',
			'variant'     => 'primary',
			'size'        => 'md',
			'icon'        => '',
			'icon_before' => '',
			'icon_size'   => 20,
			'class'       => '',
			'type'        => 'button',
			'attrs'       => array(),
		)
	);

	$allowed_variants = array( 'primary', 'secondary', 'ghost' );
	$variant          = in_array( $args['variant'], $allowed_variants, true ) ? $args['variant'] : 'primary';

	$classes = array( 'btn', 'btn--' . $variant );

	if ( 'md' !== $args['size'] ) {
		$classes[] = 'btn--' . $args['size'];
	}

	// An icon-only control needs a square footprint, not label padding.
	if ( '' === $args['label'] && ( $args['icon'] || $args['icon_before'] ) ) {
		$classes[] = 'btn--icon-only';
	}

	if ( $args['class'] ) {
		$classes[] = $args['class'];
	}

	$attributes = '';
	foreach ( $args['attrs'] as $name => $value ) {
		$attributes .= sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}

	/*
	 * An accessible name is mandatory. When there is no visible label the caller must
	 * supply sr_label; it is rendered as visually-hidden text rather than aria-label so
	 * that it is still translated by in-page translation tools and still selectable.
	 */
	$inner = '';

	if ( $args['icon_before'] ) {
		$inner .= estatein_get_icon( $args['icon_before'], array( 'size' => $args['icon_size'] ) );
	}

	if ( $args['label'] ) {
		$inner .= '<span class="btn__label">' . esc_html( $args['label'] ) . '</span>';
	} elseif ( $args['sr_label'] ) {
		$inner .= '<span class="visually-hidden">' . esc_html( $args['sr_label'] ) . '</span>';
	}

	if ( $args['icon'] ) {
		$inner .= estatein_get_icon( $args['icon'], array( 'size' => $args['icon_size'] ) );
	}

	if ( $args['url'] ) {
		return sprintf(
			'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
			esc_attr( implode( ' ', $classes ) ),
			esc_url( $args['url'] ),
			$attributes,
			$inner
		);
	}

	return sprintf(
		'<button class="%1$s" type="%2$s"%3$s>%4$s</button>',
		esc_attr( implode( ' ', $classes ) ),
		esc_attr( $args['type'] ),
		$attributes,
		$inner
	);
}

/**
 * Echo a button.
 *
 * @param array $args See estatein_get_button().
 */
function estatein_button( $args = array() ) {
	echo estatein_get_button( $args ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped in estatein_get_button().
}

/**
 * Build the site logo lockup.
 *
 * Prefers a real uploaded logo (Appearance > Customize > Site Identity) and falls back
 * to the inline mark plus the site name, so a fresh install still shows correct
 * branding instead of a broken image.
 *
 * On the front page the lockup is a <span> rather than a link -- linking a page to
 * itself is a known screen-reader annoyance and adds a redundant tab stop.
 *
 * @param array $args {
 *     @type string $class     Extra class names.
 *     @type bool   $force_link Always render a link, even on the front page.
 * }
 * @return string Escaped markup.
 */
function estatein_get_logo( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'      => '',
			'force_link' => false,
		)
	);

	$is_home = ( is_front_page() && ! is_paged() ) && ! $args['force_link'];
	$classes = trim( 'site-logo ' . $args['class'] );

	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$inner   = wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class' => 'site-logo__image',
				// The logo is above the fold on every page -- never lazy-load it.
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'alt'           => get_bloginfo( 'name', 'display' ),
			)
		);
	} else {
		$inner = estatein_get_icon( 'logo-mark', array( 'class' => 'site-logo__mark' ) )
			. '<span class="site-logo__text">' . esc_html( get_bloginfo( 'name', 'display' ) ) . '</span>';
	}

	if ( $is_home ) {
		return sprintf(
			'<span class="%1$s" aria-current="page">%2$s</span>',
			esc_attr( $classes ),
			$inner
		);
	}

	return sprintf(
		'<a class="%1$s" href="%2$s" rel="home">%3$s</a>',
		esc_attr( $classes ),
		esc_url( home_url( '/' ) ),
		$inner
	);
}

/**
 * Echo the site logo lockup.
 *
 * @param array $args See estatein_get_logo().
 */
function estatein_logo( $args = array() ) {
	echo estatein_get_logo( $args ); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Escaped in estatein_get_logo().
}

/**
 * Read a menu location into a two-level tree.
 *
 * The footer renders each top-level item as a column heading with its children beneath.
 * A Walker_Nav_Menu subclass can technically produce that shape, but only by tracking
 * depth across interleaved start_lvl/start_el calls, which is far harder to read (and
 * to defend) than simply grouping the items first. Depth is capped at two because that
 * is all the design has.
 *
 * @param string $location Registered nav menu location.
 * @return array<int, array{item: WP_Post, children: WP_Post[]}> Empty when unassigned.
 */
function estatein_get_menu_tree( $location ) {
	$locations = get_nav_menu_locations();

	if ( empty( $locations[ $location ] ) ) {
		return array();
	}

	$menu_items = wp_get_nav_menu_items( $locations[ $location ] );

	if ( empty( $menu_items ) ) {
		return array();
	}

	$tree = array();

	// First pass: top-level items, keyed by ID so the second pass is O(n) not O(n^2).
	foreach ( $menu_items as $menu_item ) {
		if ( empty( $menu_item->menu_item_parent ) ) {
			$tree[ $menu_item->ID ] = array(
				'item'     => $menu_item,
				'children' => array(),
			);
		}
	}

	// Second pass: attach children, ignoring anything deeper than two levels.
	foreach ( $menu_items as $menu_item ) {
		$parent = (int) $menu_item->menu_item_parent;

		if ( $parent && isset( $tree[ $parent ] ) ) {
			$tree[ $parent ]['children'][] = $menu_item;
		}
	}

	return array_values( $tree );
}

/**
 * Return the configured social links, skipping any left empty.
 *
 * @return array<int, array{network: string, label: string, url: string}>
 */
function estatein_get_social_links() {
	$networks = array(
		'facebook' => __( 'Facebook', 'estatein' ),
		'linkedin' => __( 'LinkedIn', 'estatein' ),
		'twitter'  => __( 'Twitter', 'estatein' ),
		'youtube'  => __( 'YouTube', 'estatein' ),
	);

	$links = array();

	foreach ( $networks as $network => $label ) {
		$url = get_theme_mod( 'estatein_social_' . $network, '' );

		if ( ! $url ) {
			continue;
		}

		$links[] = array(
			'network' => $network,
			'label'   => $label,
			'url'     => $url,
		);
	}

	return $links;
}

/**
 * Is the given URL the page currently being viewed?
 *
 * Used to give the header's call-to-action button its active treatment. Compares only
 * scheme-less host + path so that http/https, a trailing slash, or a query string do
 * not produce a false negative.
 *
 * @param string $url URL to test.
 * @return bool
 */
function estatein_is_current_url( $url ) {
	if ( ! $url ) {
		return false;
	}

	$normalise = static function ( $value ) {
		$parts = wp_parse_url( $value );
		$host  = isset( $parts['host'] ) ? $parts['host'] : '';
		$path  = isset( $parts['path'] ) ? $parts['path'] : '/';

		return strtolower( $host ) . '/' . trim( $path, '/' );
	};

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitised -- Read-only comparison, not stored or output.
	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$current = home_url( $request );

	return $normalise( $url ) === $normalise( $current );
}

/**
 * Format a number as a whole-dollar price string.
 *
 * Every price in the design is a bare whole-dollar figure ($550,000, no cents), so this
 * intentionally does not handle decimals or other currencies -- adding either would be
 * speculative for a site that has neither right now.
 *
 * @param int|float|string $amount Raw numeric value.
 * @return string e.g. "$550,000".
 */
function estatein_format_price( $amount ) {
	if ( '' === $amount || null === $amount ) {
		return '';
	}

	return '$' . number_format_i18n( (float) $amount, 0 );
}

/**
 * Get the first term name for a taxonomy on a post, or an empty string.
 *
 * Every card that shows a taxonomy pill (property type, location) only ever shows one,
 * even though the taxonomies allow multiple terms -- this reflects that display
 * decision rather than being a data-model limitation.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy slug.
 * @return string
 */
function estatein_get_primary_term_name( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return '';
	}

	return $terms[0]->name;
}

/**
 * Open a scroll-snap carousel: Featured Properties, Testimonials, FAQ, Valued Clients.
 *
 * The track is a native horizontally-scrollable element -- swipeable on touch,
 * shift-scrollable on a trackpad/wheel, and every card inside remains a normal
 * Tab-reachable link that scrolls into view on focus -- so the content is fully
 * reachable with JavaScript disabled. main.js progressively enhances the prev/next
 * buttons and keeps the "01 of N" counter in sync with scroll position; without JS the
 * buttons are simply inert and the counter stays at its server-rendered value.
 *
 * .carousel__track carries its own grid-auto-flow: column layout with responsive
 * grid-auto-columns sizing (1 card per page on mobile, 2 at tablet, 3 at desktop) --
 * it must NOT also carry the generic .grid / .grid--N utility classes. Those set
 * grid-template-columns, which creates explicit column tracks; with exactly as many
 * explicit columns as cards, grid-auto-columns (which only sizes *implicit* tracks)
 * never applies, and every card is silently squeezed into a 1fr share of the
 * container instead of a full carousel page -- which is exactly as broken as it
 * sounds. Confirmed by hitting it directly: cards were rendering ~114px wide with
 * their text wrapped almost one character per line.
 *
 * Always pair with estatein_carousel_close().
 *
 * @param array $args {
 *     @type string $id      Unique id for this carousel instance.
 *     @type int    $columns Desktop cards-per-page: 2 or 3 (default). Only ever
 *                           adjusts grid-auto-columns via a track modifier class --
 *                           never grid-template-columns, which is what broke this
 *                           before (see the note above).
 * }
 */
function estatein_carousel_open( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'id'      => 'carousel-' . wp_unique_id(),
			'columns' => 3,
		)
	);

	$modifier = ( 2 === (int) $args['columns'] ) ? ' carousel__track--cols-2' : '';

	printf(
		'<div class="carousel" data-carousel id="%1$s"><div class="carousel__track%2$s" data-carousel-track>',
		esc_attr( $args['id'] ),
		esc_attr( $modifier )
	);
}

/**
 * Close a carousel opened with estatein_carousel_open() and render its counter/controls.
 *
 * @param array $args {
 *     @type int $total    Total item count.
 *     @type int $per_page How many items form one "page" for the counter. Default 3.
 * }
 */
function estatein_carousel_close( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'total'    => 0,
			'per_page' => 3,
		)
	);

	$pages = max( 1, (int) ceil( $args['total'] / max( 1, $args['per_page'] ) ) );
	?>
		</div><!-- .carousel__track -->

		<?php if ( $args['total'] > $args['per_page'] ) : ?>
			<div class="carousel__controls">
				<span class="carousel__counter">
					<?php
					/*
					 * $pages assumes the desktop 3-per-page layout. It is only ever seen as-is
					 * without JavaScript; main.js immediately recalculates both numbers from
					 * the track's actual width on load, since per-page varies by breakpoint
					 * (1 mobile / 2 tablet / 3 desktop) and a stale total would otherwise let
					 * the current page count exceed it (e.g. "04 of 02") once a user pages
					 * forward on mobile.
					 */
					printf(
						/* translators: 1: current page (zero-padded), 2: total pages (zero-padded). */
						esc_html__( '%1$s of %2$s', 'estatein' ),
						'<span data-carousel-current>' . esc_html( str_pad( '1', 2, '0', STR_PAD_LEFT ) ) . '</span>',
						'<span data-carousel-total>' . esc_html( str_pad( (string) $pages, 2, '0', STR_PAD_LEFT ) ) . '</span>'
					);
					?>
				</span>

				<div class="carousel__buttons">
					<?php
					estatein_button(
						array(
							'sr_label' => __( 'Previous', 'estatein' ),
							'variant'  => 'secondary',
							'icon'     => 'arrow-right',
							'class'    => 'carousel__prev',
							'attrs'    => array(
								'data-carousel-prev' => 'true',
								'disabled'           => 'disabled',
							),
						)
					);
					estatein_button(
						array(
							'sr_label' => __( 'Next', 'estatein' ),
							'variant'  => 'secondary',
							'icon'     => 'arrow-right',
							'class'    => 'carousel__next',
							'attrs'    => array( 'data-carousel-next' => 'true' ),
						)
					);
					?>
				</div>
			</div>
		<?php endif; ?>
	</div><!-- .carousel -->
	<?php
}
