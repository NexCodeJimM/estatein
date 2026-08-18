<?php
/**
 * Blog archive (also serves category/tag/date/author archives, and any CPT archive
 * without its own archive-{type}.php -- testimonial and faq land here too).
 *
 * No design reference covers the blog; built from the same section-header + card-grid
 * + pagination system as every other archive rather than inventing a new layout.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$estatein_card = 'template-parts/cards/post-card';
if ( is_post_type_archive( 'testimonial' ) ) {
	$estatein_card = 'template-parts/cards/testimonial-card';
} elseif ( is_post_type_archive( 'faq' ) ) {
	$estatein_card = 'template-parts/cards/faq-card';
}
?>

<header class="page-hero">
	<div class="container page-hero__inner">
		<h1 class="page-hero__heading"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
		<?php if ( is_category() || is_tag() || is_tax() ) : ?>
			<div class="page-hero__lead"><?php echo wp_kses_post( term_description() ); ?></div>
		<?php endif; ?>
	</div>
</header>

<section class="section section--tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>

			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( $estatein_card );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'           => 1,
					'prev_text'          => estatein_get_icon( 'arrow-right', array( 'size' => 18, 'class' => 'pagination__prev-icon' ) ),
					'next_text'          => estatein_get_icon( 'arrow-right', array( 'size' => 18 ) ),
					'screen_reader_text' => esc_html__( 'Posts navigation', 'estatein' ),
				)
			);
			?>

		<?php else : ?>

			<p class="empty-state"><?php esc_html_e( 'Nothing found here yet.', 'estatein' ); ?></p>

		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
