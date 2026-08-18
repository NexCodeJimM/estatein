<?php
/**
 * Document head, site header and the opening of <main>.
 *
 * Reads as a list of get_template_part() calls -- every piece of chrome is its own
 * partial so this file stays a table of contents rather than a wall of markup.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_cta_label = estatein_get_option( 'estatein_header_cta_label' );
$estatein_cta_url   = estatein_get_option( 'estatein_header_cta_url' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'estatein' ); ?></a>

	<?php
	/*
	 * The sentinel sits above the header and is watched by an IntersectionObserver. When
	 * it scrolls out of view the header gets its condensed state. This is cheaper and
	 * smoother than a scroll listener, which would run on every frame of every scroll.
	 */
	?>
	<div class="header-sentinel" data-header-sentinel aria-hidden="true"></div>

	<header class="site-header" data-site-header>
		<?php get_template_part( 'template-parts/header/announcement' ); ?>

		<div class="site-header__bar">
			<div class="container site-header__inner">
				<?php estatein_logo(); ?>

				<?php get_template_part( 'template-parts/header/navigation', null, array( 'context' => 'desktop' ) ); ?>

				<div class="site-header__actions">
					<?php
					if ( $estatein_cta_label && $estatein_cta_url ) {
						estatein_button(
							array(
								'label'   => $estatein_cta_label,
								'url'     => $estatein_cta_url,
								// Solid on the page it links to, outlined everywhere else --
								// matching the design's treatment of the Contact page.
								'variant' => estatein_is_current_url( $estatein_cta_url ) ? 'primary' : 'secondary',
								'class'   => 'site-header__cta',
							)
						);
					}

					get_template_part( 'template-parts/header/nav-toggle' );
					?>
				</div>
			</div>
		</div>
	</header>

	<?php get_template_part( 'template-parts/header/nav-mobile' ); ?>

	<main id="main" class="site-main">
