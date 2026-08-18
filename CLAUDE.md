# Estatein — theme conventions

Custom WordPress theme, built from scratch for a Senior WordPress Developer assessment.
These rules are non-negotiable; they are what the build is graded on.

## Hard constraints

- **No page builders, no frameworks.** No Elementor/WPBakery/Bootstrap/Tailwind/jQuery.
- Vanilla PHP, vanilla CSS (custom properties + grid/flex), vanilla ES6. No build step.
- **Only plugin dependency: ACF free.** The theme must not fatal or render broken with ACF
  deactivated — guard *every* ACF call with `function_exists( 'get_field' )`.
- **No ACF Pro field types**: no Repeater, no Flexible Content, no Options Page. Repeating
  content is modelled as CPT entries or as discrete numbered fields.
- CPTs and taxonomies are registered **in PHP**, never through the ACF UI.
  Field groups are registered with `acf_add_local_field_group()` and saved to `acf-json/`
  so they are version controlled and travel with the theme.

## Every PHP file

1. Opens with the ABSPATH guard:
   ```php
   if ( ! defined( 'ABSPATH' ) ) {
       exit;
   }
   ```
2. Escapes **all** output at the point of output: `esc_html()`, `esc_attr()`, `esc_url()`,
   `wp_kses_post()` for rich text. Never trust a value because it came from the database.
3. Sanitises **all** input: `sanitize_text_field()`, `sanitize_email()`,
   `sanitize_textarea_field()`, `absint()`. Nonces on every form.
4. Wraps every user-facing string in `__()` / `esc_html__()` / `esc_attr__()` with the
   text domain **`estatein`** — one text domain, no exceptions.

## Naming

- Functions and hooks prefixed `estatein_`. Constants prefixed `ESTATEIN_`.
- CSS uses BEM-ish blocks: `.property-card`, `.property-card__title`,
  `.property-card--featured`. Design tokens are CSS custom properties on `:root`.
- One partial per component. If a card appears on two pages it is **one** file used twice,
  differentiated by `get_template_part( ..., array( 'variant' => 'tag' ) )`.

## CSS

- **Mobile-first.** Base styles are the 390px case; `min-width` media queries scale up.
- Breakpoints: **480 / 768 / 1024 / 1280**.
- Fluid type via `clamp()`. Respect `prefers-reduced-motion` on every transition.
- Focus styles use `:focus-visible` and must actually contrast against the dark background.

## Design source of truth

`design-refs/` holds 6 pages × 3 breakpoints plus a Template Guide.
**The PNG exports are authoritative for colour** — `design-refs/tokens.md` is a stale
approximation whose palette (gold `#C9A227` on `#0B0B0F`) matches none of the comps.
Measured, approved values live in `assets/css/main.css` under `:root`.
`tokens.md` remains authoritative for type scale and section rhythm.

## Comments

Comment the **why**, not the what. A comment belongs wherever a decision was made that
isn't obvious from reading the code. No comment on every line.

## Workflow

- Phases 0–6, in order. Nothing starts before the previous phase is approved.
- Every phase ends with: visual diff against `design-refs/` at 1440/768/375, zero PHP
  notices with `WP_DEBUG` on, zero console errors, a full keyboard-only pass, then a commit.

## Local environment

- LocalWP, `https://growmodo-trial.local`. PHP 8.2, WordPress 7.0.
- PHP CLI (for `php -l`):
  `~/Library/Application Support/Local/lightning-services/php-8.2.29+0/bin/darwin-arm64/bin/php`
- `wp-config.php` has `WP_DEBUG`/`WP_DEBUG_LOG`/`SCRIPT_DEBUG` on and `WP_DEBUG_DISPLAY`
  off for this build. **All four must be reverted before deploying to Hostinger.**
  A pre-edit copy is at `wp-config.php.bak-preestatein`.
