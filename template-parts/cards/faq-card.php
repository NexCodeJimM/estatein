<?php
/**
 * FAQ card.
 *
 * Question, answer and a "Read More" button -- all visible at once, exactly as the
 * comps show. An earlier pass built this as a <details>/<summary> disclosure with the
 * answer collapsed behind a rotating chevron, which is not what the design does.
 *
 * "Read More" points at the FAQ archive rather than a single-FAQ page: no single-FAQ
 * view exists in the design, and the `faq` post type carries only a title and this one
 * answer field, so a dedicated single view would have nothing further to show.
 *
 * @package Estatein
 *
 * @param array $args {
 *     @type int $post_id Post ID. Defaults to the current post in the loop.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estatein_post_id = ! empty( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();

if ( ! $estatein_post_id ) {
	return;
}

$estatein_answer      = function_exists( 'get_field' ) ? get_field( 'answer', $estatein_post_id ) : '';
$estatein_archive_url = get_post_type_archive_link( 'faq' );
?>
<article class="card faq-card">
	<h3 class="faq-card__question"><?php echo esc_html( get_the_title( $estatein_post_id ) ); ?></h3>

	<?php if ( $estatein_answer ) : ?>
		<p class="faq-card__answer"><?php echo esc_html( $estatein_answer ); ?></p>
	<?php endif; ?>

	<?php if ( $estatein_archive_url ) : ?>
		<div class="faq-card__action">
			<?php
			estatein_button(
				array(
					'label'   => __( 'Read More', 'estatein' ),
					'url'     => $estatein_archive_url,
					'variant' => 'secondary',
				)
			);
			?>
		</div>
	<?php endif; ?>
</article>
