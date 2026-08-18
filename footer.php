<?php
/**
 * Closing of the page and the document.
 *
 * Phase 0 establishes the landmark only; the CTA band, footer navigation and newsletter
 * are added in Phase 1.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main><!-- #main -->

	<footer class="site-footer">
		<?php // Phase 1: CTA band, logo, newsletter, link columns, social, colophon. ?>
	</footer>

<?php wp_footer(); ?>
</body>
</html>
