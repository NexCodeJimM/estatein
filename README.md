# Estatein — custom WordPress theme

A real-estate theme built from scratch for a Senior WordPress Developer assessment,
reproducing the six-page Produce UI "Estatein" design at 1440 / 768 / 390.

- **No page builder, no framework, no jQuery.** Vanilla PHP 8, vanilla CSS (custom
  properties, grid/flex, `clamp()`), vanilla ES6 in one IIFE. No build step.
- **One plugin dependency: Advanced Custom Fields (free).** Every ACF call is guarded
  with `function_exists( 'get_field' )`; deactivate ACF and the site still renders,
  just without the field-driven details.
- **No ACF Pro field types.** Repeating content is either a custom post type or
  discrete numbered fields (`gallery_image_1…8`, `feature_1…6`).
- Escaped on output, sanitised on input, nonced forms, `ABSPATH` guard in every file,
  every string translatable under the `estatein` text domain.

## Requirements

| | |
|---|---|
| WordPress | 6.5+ (built and tested on 7.0) |
| PHP | 8.0+ (tested on 8.2) |
| Plugin | Advanced Custom Fields **free** 6.x |

## Install

1. Copy `estatein/` to `wp-content/themes/` and activate it.
2. Install and activate **Advanced Custom Fields**. Field groups load automatically
   from `acf-json/` (Local JSON) — nothing to import; they also appear in the ACF UI
   and re-save back to the same files.
3. Create pages `Home`, `About Us`, `Services`, `Contact Us` (the last three pick up
   `page-{slug}.php` templates by slug) and set Home as the static front page.
   `/properties/` is the `property` archive — do **not** create a page with that slug.
4. Assign the `primary` and `footer` menus under Appearance → Menus.
5. Optional: Appearance → Customize → *Estatein* for the announcement bar, header
   button, CTA band, newsletter, footer, social links and hero image.

## Architecture

```
functions.php            bootstrap: constants + require_once of inc/ modules
inc/
  setup.php              theme supports, menus, image sizes
  enqueue.php            CSS/JS with filemtime versions, font preload, jQuery off
  icons.php              inline SVG registry + optional <use> sprite
  template-tags.php      button, logo, menu tree, carousel open/close helpers
  customizer.php         site-chrome options (announcement, CTA, social, hero image)
  post-types.php         CPTs + taxonomies in PHP; archive query + filter wiring
  forms.php              enquiry/contact pipeline + private `enquiry` CPT
  seo.php                meta description, OG/Twitter, JSON-LD, LCP preload
  acf.php                Local JSON paths
acf-json/                field groups (property, agent, testimonial, faq, client, page hero)
template-parts/
  global/                section header, CTA band
  header/ footer/        announcement, nav, newsletter, footer nav
  cards/                 property, agent, testimonial, faq, client, post — one partial each
  sections/              one file per page section
assets/css/main.css      numbered sections 1–30, tokens on :root
assets/js/main.js        announcement, mobile nav, sticky header, carousels,
                         office filter, forms (fetch), property gallery
```

### Content model

| Type | Kind | Notes |
|---|---|---|
| `property` | public CPT, archive at `/properties/` | taxonomies `property_type`, `property_location`, `property_status`; 37 ACF fields |
| `agent` | public CPT | portrait, role, email, Twitter; ordered by menu_order |
| `testimonial` | public CPT | name, location, rating, quote |
| `faq` | public CPT | answer |
| `client` | admin-only CPT | About page "Our Valued Clients" |
| `enquiry` | admin-only CPT | the form inbox; cannot be created by hand |

### Forms

One pipeline (`inc/forms.php`) serves the Properties enquiry form, the single-property
"Inquire" form and the Contact form. Each form declares its fields; the handler does
nonce → honeypot → per-type sanitising (`sanitize_text_field` / `sanitize_email` /
`sanitize_textarea_field`, select values checked against the allowed list) →
validation with per-field errors → save to `enquiry` → `wp_mail()` with Reply-To.

- **Without JavaScript**: POST to `admin-post.php`, post/redirect/get with a one-time
  token; status, errors and the visitor's values survive the round trip.
- **With JavaScript**: the same form is sent with `fetch()`; the same handler returns
  JSON; the page updates in place. `aria-live` status, `aria-invalid`, focus moved to
  the first error / to the confirmation.

### Carousels

Native `scroll-snap` tracks. Swipeable, wheel-scrollable and keyboard-reachable with
JS off; JS adds the prev/next buttons and the "01 of N" counter.

## Design fidelity

`design-refs/` holds the comps (6 pages × 1920/1440/390). **The 1440 export is the
reference breakpoint** — its container is exactly the 1280px `--container-max`. The 1920
export is treated as a fluid variant and not chased.

**The PNG exports are authoritative for colour.** `design-refs/tokens.md` is a stale
approximation whose palette (gold `#C9A227` on `#0B0B0F`) matches none of the comps;
every colour in `:root` was pixel-sampled from the exports instead (`#141414` page,
`#1A1A1A` surface, `#262626` border, `#999999` muted, `#703BF7` accent). `tokens.md`
remains the source for the type scale and section rhythm.

Geometry was measured, not eyeballed: card boxes, paddings, gaps, type sizes and wrap
points come from pixel scans of the exports, and the CSS comments record the numbers.
Where the browser's Urbanist rendering runs ~1% tighter than Figma's, caps were tuned so
line breaks land where the comp's do.

### Deliberate departures from the comps

- **Placeholder text** is `#8A8A8A`, not the comp's `#666666` — 5.0:1 against the
  input fill instead of 3.0:1, to meet WCAG AA. The only palette departure.
- **Listings carousels** (Home, Properties) draw every listing; spec pills on cards
  with long type names ("Apartment", "Townhouse") wrap to a second row, which the comp
  avoids only by using "Villa" on all three of its cards.
- **Step 1** of "Navigating the Estatein Experience" is five lines, not four: the
  comp's own copy is cut mid-sentence at the frame edge.

## Accessibility

- Skip link, landmarks (`header`/`nav`/`main`/`footer`), one `h1` per page, no
  heading-level skips, every image with `alt` (decorative ones empty), every form
  control labelled, `:focus-visible` rings that contrast with the dark ground.
- Mobile nav: focus trapped while open, `Escape` closes, focus returns to the toggle,
  body scroll locked with scrollbar compensation.
- `prefers-reduced-motion` disables every transition and animation.
- **Contrast audit** (WCAG AA, computed): body 18.4:1; muted `#999999` 6.5 / 6.1 /
  5.3:1 on page / surface / raised; white on accent 5.7:1; accent tint 6.5:1; stars
  13.6:1; error text 7.8:1; focus ring 6.5:1. Non-text pairs below 3:1 and left as
  drawn because they are decorative: card borders (1.2:1), accent rings (3.2:1),
  placeholder glyphs (2.2:1).

## Performance

- Self-hosted variable Urbanist (one woff2), preloaded; no Google Fonts request.
- `srcset`/`sizes` on every content image via `wp_get_attachment_image()`; everything
  lazy except the hero (LCP), which is preloaded per breakpoint.
- jQuery and emoji scripts removed on the front end; `main.js` deferred.
- The three card icons repeated on sixty property cards are referenced from a symbol
  sprite (`estatein_icon( …, array( 'use' => true ) )`) rather than inlined sixty times.

## Phase 6 enhancements

1. **Working Pricing Range and Property Size filters** on the Properties page — range
   tables in `inc/post-types.php` turned into `NUMERIC` meta queries on ACF's `price`
   and `floor_area_sqft`. (Build Year stays disabled: no field records it.) Fixing this
   also surfaced that any search-bar submit was landing on `search.php` instead of the
   archive; `estatein_property_search_template` routes it back.
2. **SVG symbol sprite** for repeated icons (above).

## Replace before launch

Content that came from the design or was written to fill it:

- All 60 property listings (3 are the design's; 57 generated) and their photos — the
  3 card photos are the design's, reused across listings by location, and every
  listing's nine-photo gallery is the Seaside Serenity Villa set from the design, so
  the gallery preview works on each one until real photos are added.
- Agents (4), testimonials (10: 3 from the design, 7 written), FAQs (7 written),
  clients (10: 2 from the design, 8 written) — every `Visit Website` is `example.com`.
- Office emails/phones (`info@estatein.com`, `+1 (123) 456-7890`, …), the contact
  channels phone number, and the header/footer social URLs (Customizer).
- Gallery, CTA-band and Our Journey artwork in `assets/images/` are lifted from the
  design exports at the size they render; replace with source files if available.
- `wp-config.php` on the build machine has `WP_DEBUG`, `WP_DEBUG_LOG`, `SCRIPT_DEBUG`
  **on** and `WP_DEBUG_DISPLAY` off. Revert all four before deploying (a pre-edit copy
  is at `wp-config.php.bak-preestatein`).
- `design-refs/` (~19 MB) is committed for the review; drop it from a production
  deploy.

## Verification checklist (run per phase)

- `php -l` on every PHP file; `node --check assets/js/main.js`
- every route 200 with `WP_DEBUG` on and an empty `debug.log`
- no console errors; no horizontal overflow at 390
- full keyboard pass: skip link → nav → toggle → trapped panel → Escape → focus returns
- visual diff against `design-refs/` at 1440 / 768 / 390
