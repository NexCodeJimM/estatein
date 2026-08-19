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
		/*
		 * The supplied logo.svg is a single lockup (mark + "Estatein" wordmark), so the
		 * wordmark is part of the artwork rather than live text. The site name is kept
		 * as visually-hidden text so the link still has an accessible name and the
		 * Customizer's live site-title preview still has something to target.
		 */
		$inner = estatein_get_icon( 'logo', array( 'class' => 'site-logo__lockup' ) )
			. '<span class="visually-hidden site-logo__text">' . esc_html( get_bloginfo( 'name', 'display' ) ) . '</span>';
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
			'class'   => '',
		)
	);

	$modifier = ( 2 === (int) $args['columns'] ) ? ' carousel__track--cols-2' : '';

	printf(
		'<div class="carousel%3$s" data-carousel id="%1$s"><div class="carousel__track%2$s" data-carousel-track>',
		esc_attr( $args['id'] ),
		esc_attr( $modifier ),
		$args['class'] ? ' ' . esc_attr( $args['class'] ) : ''
	);
}

/**
 * Close a carousel opened with estatein_carousel_open() and render its counter/controls.
 *
 * The counter reads "01 of 60" -- the index of the first visible card out of the total
 * number of cards, exactly as the comps show it. It is deliberately NOT a page count:
 * the design pairs "01 of 60" with a 60-item set, so the number tracks cards, and the
 * arrows step one card at a time to match.
 *
 * @param array $args {
 *     @type int $total    Total item count.
 *     @type int $per_page How many items are visible at once on desktop. Default 3.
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

	$total = max( 0, (int) $args['total'] );
	?>
		</div><!-- .carousel__track -->

		<?php
		/*
		 * Gate on "more than one card", not on per_page. per_page is the DESKTOP
		 * column count, but the track shows a single card at 390 -- gating on it hid
		 * the controls at every breakpoint whenever a carousel had exactly as many
		 * cards as desktop columns, which is why Our Valued Clients lost the arrows
		 * the About mobile comp shows. The buttons disable themselves from the real
		 * scroll position, so rendering them when they happen not to be needed at one
		 * breakpoint costs nothing.
		 */
		?>
		<?php if ( $total > 1 ) : ?>
			<div class="carousel__controls">
				<span class="carousel__counter">
					<?php
					printf(
						/* translators: 1: current item (zero-padded), 2: total items (zero-padded). */
						esc_html__( '%1$s of %2$s', 'estatein' ),
						'<span class="carousel__current" data-carousel-current>' . esc_html( str_pad( '1', 2, '0', STR_PAD_LEFT ) ) . '</span>',
						'<span data-carousel-total>' . esc_html( str_pad( (string) $total, 2, '0', STR_PAD_LEFT ) ) . '</span>'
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

/**
 * The three-sparkle section-divider mark used above nearly every section heading.
 *
 * Exact geometry from the client-supplied stars.svg (each sparkle is four overlapping
 * circles clipped to a square, not a five-pointed star -- an earlier pass used a star
 * glyph here by mistake). Built as its own function rather than through
 * estatein_get_icon() because it needs per-instance clip-path ids: the source SVG's
 * <clipPath> ids are fixed, and reusing them verbatim across the many section headers
 * on one page would mean multiple <clipPath id="..."> elements sharing one id --
 * invalid HTML, and fragile even where browsers happen to tolerate it.
 *
 * @return string Escaped-safe inline SVG markup (all dynamic parts are ids we generate).
 */
function estatein_get_section_spark() {
	$uid = wp_unique_id( 'spark-' );

	return '<svg class="section-spark" width="69" height="30" viewBox="0 0 69 30" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">'
		. '<g clip-path="url(#' . $uid . '-0)">'
		. '<path d="M15 30.0166C23.2843 30.0166 30 23.3009 30 15.0166C30 6.73233 23.2843 0.0166836 15 0.0166836C6.71573 0.0166836 0 6.73233 0 15.0166C0 23.3009 6.71573 30.0166 15 30.0166Z" fill="#666666"/>'
		. '<path d="M0 45C8.28427 45 15 38.2843 15 30C15 21.7157 8.28427 15 0 15C-8.28427 15 -15 21.7157 -15 30C-15 38.2843 -8.28427 45 0 45Z" fill="#141414"/>'
		. '<path d="M30 45C38.2843 45 45 38.2843 45 30C45 21.7157 38.2843 15 30 15C21.7157 15 15 21.7157 15 30C15 38.2843 21.7157 45 30 45Z" fill="#141414"/>'
		. '<path d="M0 15C8.28427 15 15 8.28427 15 0C15 -8.28427 8.28427 -15 0 -15C-8.28427 -15 -15 -8.28427 -15 0C-15 8.28427 -8.28427 15 0 15Z" fill="#141414"/>'
		. '<path d="M30 15C38.2843 15 45 8.28427 45 0C45 -8.28427 38.2843 -15 30 -15C21.7157 -15 15 -8.28427 15 0C15 8.28427 21.7157 15 30 15Z" fill="#141414"/>'
		. '</g>'
		. '<g clip-path="url(#' . $uid . '-1)">'
		. '<path d="M45 24.01C49.9706 24.01 54 19.9805 54 15.01C54 10.0394 49.9706 6.01001 45 6.01001C40.0294 6.01001 36 10.0394 36 15.01C36 19.9805 40.0294 24.01 45 24.01Z" fill="#333333"/>'
		. '<path d="M36 33C40.9706 33 45 28.9706 45 24C45 19.0294 40.9706 15 36 15C31.0294 15 27 19.0294 27 24C27 28.9706 31.0294 33 36 33Z" fill="#141414"/>'
		. '<path d="M54 33C58.9706 33 63 28.9706 63 24C63 19.0294 58.9706 15 54 15C49.0294 15 45 19.0294 45 24C45 28.9706 49.0294 33 54 33Z" fill="#141414"/>'
		. '<path d="M36 15C40.9706 15 45 10.9706 45 6C45 1.02944 40.9706 -3 36 -3C31.0294 -3 27 1.02944 27 6C27 10.9706 31.0294 15 36 15Z" fill="#141414"/>'
		. '<path d="M54 15C58.9706 15 63 10.9706 63 6C63 1.02944 58.9706 -3 54 -3C49.0294 -3 45 1.02944 45 6C45 10.9706 49.0294 15 54 15Z" fill="#141414"/>'
		. '</g>'
		. '<g clip-path="url(#' . $uid . '-2)">'
		. '<path d="M64.2 19.2046C66.5196 19.2046 68.4 17.3242 68.4 15.0046C68.4 12.6851 66.5196 10.8047 64.2 10.8047C61.8804 10.8047 60 12.6851 60 15.0046C60 17.3242 61.8804 19.2046 64.2 19.2046Z" fill="#333333"/>'
		. '<path d="M59.9998 23.4C62.3194 23.4 64.1998 21.5196 64.1998 19.2C64.1998 16.8804 62.3194 15 59.9998 15C57.6802 15 55.7998 16.8804 55.7998 19.2C55.7998 21.5196 57.6802 23.4 59.9998 23.4Z" fill="#141414"/>'
		. '<path d="M68.3997 23.4C70.7193 23.4 72.5997 21.5196 72.5997 19.2C72.5997 16.8804 70.7193 15 68.3997 15C66.0801 15 64.1997 16.8804 64.1997 19.2C64.1997 21.5196 66.0801 23.4 68.3997 23.4Z" fill="#141414"/>'
		. '<path d="M59.9998 15C62.3194 15 64.1998 13.1196 64.1998 10.8C64.1998 8.4804 62.3194 6.6 59.9998 6.6C57.6802 6.6 55.7998 8.4804 55.7998 10.8C55.7998 13.1196 57.6802 15 59.9998 15Z" fill="#141414"/>'
		. '<path d="M68.3997 15C70.7193 15 72.5997 13.1196 72.5997 10.8C72.5997 8.4804 70.7193 6.6 68.3997 6.6C66.0801 6.6 64.1997 8.4804 64.1997 10.8C64.1997 13.1196 66.0801 15 68.3997 15Z" fill="#141414"/>'
		. '</g>'
		. '<defs>'
		. '<clipPath id="' . $uid . '-0"><rect width="30" height="30" fill="white"/></clipPath>'
		. '<clipPath id="' . $uid . '-1"><rect width="18" height="18" fill="white" transform="translate(36 6)"/></clipPath>'
		. '<clipPath id="' . $uid . '-2"><rect width="8.4" height="8.4" fill="white" transform="translate(60 10.8)"/></clipPath>'
		. '</defs>'
		. '</svg>';
}

/**
 * Echo the section-divider sparkle mark.
 */
function estatein_section_spark() {
	echo estatein_get_section_spark(); // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Theme-authored SVG, no dynamic input except our own generated ids.
}
