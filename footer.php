<?php
/**
 * Closing of <main>, the site footer, and the document.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</main><!-- #main -->

	<?php get_template_part( 'template-parts/global/cta-band' ); ?>

	<footer class="site-footer">
		<div class="container site-footer__inner">
			<div class="site-footer__brand">
				<?php estatein_logo( array( 'force_link' => true ) ); ?>
				<?php get_template_part( 'template-parts/footer/newsletter' ); ?>
			</div>

			<?php get_template_part( 'template-parts/footer/navigation' ); ?>
		</div>

		<div class="site-footer__colophon">
			<div class="container site-footer__colophon-inner">
				<div class="site-footer__legal">
					<p class="site-footer__copyright"><?php echo esc_html( estatein_get_copyright() ); ?></p>

					<?php
					$estatein_terms_url   = estatein_get_option( 'estatein_footer_terms_url' );
					$estatein_terms_label = estatein_get_option( 'estatein_footer_terms_label' );

					if ( $estatein_terms_url && $estatein_terms_label ) :
						?>
						<a class="site-footer__terms" href="<?php echo esc_url( $estatein_terms_url ); ?>">
							<?php echo esc_html( $estatein_terms_label ); ?>
						</a>
					<?php endif; ?>
				</div>

				<?php get_template_part( 'template-parts/footer/social' ); ?>
			</div>
		</div>
	</footer>

<?php wp_footer(); ?>
</body>
</html>
