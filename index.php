<?php
/**
 * Fallback template.
 *
 * WordPress requires this file for a theme to be valid, and falls back to it whenever a
 * more specific template is absent. Phase 3 adds the specific templates (front-page,
 * archive-property, single-property, search, 404 and so on); until then every route
 * resolves here.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="container section">
	<?php if ( have_posts() ) : ?>

		<?php
		/*
		 * The archive title is the page's only h1. On a singular view the loop below
		 * renders the post title as the h1 instead, so exactly one h1 exists either way.
		 */
		if ( ! is_singular() ) :
			?>
			<header class="page-header stack">
				<h1><?php echo esc_html( wp_get_document_title() ); ?></h1>
			</header>
		<?php endif; ?>

		<div class="stack" style="--stack-gap: var(--space-2xl);">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'stack' ); ?>>
					<?php if ( is_singular() ) : ?>
						<h1><?php the_title(); ?></h1>
					<?php else : ?>
						<h2>
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
					<?php endif; ?>

					<div class="entry-content">
						<?php
						if ( is_singular() ) {
							the_content();
						} else {
							the_excerpt();
						}
						?>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination(
			array(
				'mid_size'           => 1,
				'screen_reader_text' => esc_html__( 'Posts navigation', 'estatein' ),
			)
		);
		?>

	<?php else : ?>

		<h1><?php esc_html_e( 'Nothing found', 'estatein' ); ?></h1>
		<p><?php esc_html_e( 'No content matched your request.', 'estatein' ); ?></p>

	<?php endif; ?>
</div>

<?php
get_footer();
