<?php
/**
 * Document head and the opening of the page.
 *
 * Phase 0 establishes the document scaffolding and landmarks only; the announcement bar
 * and navigation are added in Phase 1.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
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

	<header class="site-header">
		<?php // Phase 1: announcement bar, logo, primary navigation, mobile nav. ?>
	</header>

	<main id="main" class="site-main">
