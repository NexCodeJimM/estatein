<?php
/**
 * Search results.
 *
 * Results can span multiple post types (WordPress's default search covers posts and
 * pages; properties/agents/testimonials/faqs are excluded from core search since they
 * are browsed through their own archives and filters, not general full-text search).
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<header class="page-hero">
	<div class="container page-hero__inner">
		<h1 class="page-hero__heading">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Search Results for "%s"', 'estatein' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
	</div>
</header>

<section class="section section--tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>

			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/cards/post-card' );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'           => 1,
					'screen_reader_text' => esc_html__( 'Search results navigation', 'estatein' ),
				)
			);
			?>

		<?php else : ?>

			<p class="empty-state"><?php esc_html_e( 'No results found. Try a different search term.', 'estatein' ); ?></p>

			<form class="property-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search" style="margin-block-start: 0;">
				<div class="property-search__bar">
					<label class="visually-hidden" for="search-retry"><?php esc_html_e( 'Search again', 'estatein' ); ?></label>
					<input type="search" id="search-retry" name="s" class="property-search__input" placeholder="<?php esc_attr_e( 'Search…', 'estatein' ); ?>">
					<?php estatein_button( array( 'label' => __( 'Search', 'estatein' ), 'variant' => 'primary', 'type' => 'submit' ) ); ?>
				</div>
			</form>

		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
