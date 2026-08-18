<?php
/**
 * FAQ card.
 *
 * "Read More" expands the answer in place via native <details>/<summary> rather than
 * linking to a single-faq page -- no design reference shows one, this needs zero JS,
 * and it is fully keyboard- and screen-reader-operable for free.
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

$estatein_answer = function_exists( 'get_field' ) ? get_field( 'answer', $estatein_post_id ) : '';
?>
<article class="card faq-card">
	<details class="faq-card__details">
		<summary class="faq-card__question">
			<?php echo esc_html( get_the_title( $estatein_post_id ) ); ?>
			<span class="faq-card__toggle" aria-hidden="true">
				<?php estatein_icon( 'arrow-right', array( 'size' => 16 ) ); ?>
			</span>
		</summary>

		<?php if ( $estatein_answer ) : ?>
			<p class="faq-card__answer"><?php echo esc_html( $estatein_answer ); ?></p>
		<?php endif; ?>
	</details>
</article>
