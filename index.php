<?php
/**
 * Fallback template.
 *
 * WordPress requires this file for a theme to be valid, and falls back to it whenever a
 * more specific template is absent. Phase 3 adds the specific templates (front-page,
 * archive-property, single-property, search, 404 and so on) with their own hero/filter
 * markup; until then this still renders real content correctly for every route it
 * currently serves -- including the property and testimonial archives, through the same
 * card partials Phase 3 will reuse -- rather than a placeholder.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

/**
 * Which card partial (if any) renders this archive's posts, and which variant.
 *
 * @return array{0: string, 1: array}|null
 */
function estatein_index_card_for_context() {
	if ( is_post_type_archive( 'property' ) ) {
		return array( 'template-parts/cards/property-card', array( 'variant' => 'tag' ) );
	}

	if ( is_post_type_archive( 'testimonial' ) ) {
		return array( 'template-parts/cards/testimonial-card', array() );
	}

	if ( is_home() || is_archive() || is_search() ) {
		return array( 'template-parts/cards/post-card', array() );
	}

	return null;
}

$estatein_card = estatein_index_card_for_context();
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
				<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
			</header>
		<?php endif; ?>

		<?php if ( ! is_singular() && $estatein_card ) : ?>

			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( $estatein_card[0], null, $estatein_card[1] );
				endwhile;
				?>
			</div>

		<?php else : ?>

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

		<?php endif; ?>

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
