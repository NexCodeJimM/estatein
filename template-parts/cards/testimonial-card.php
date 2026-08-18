<?php
/**
 * Testimonial card.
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

$estatein_rating   = function_exists( 'get_field' ) ? (int) get_field( 'rating', $estatein_post_id ) : 5;
$estatein_rating   = max( 0, min( 5, $estatein_rating ) );
$estatein_quote    = function_exists( 'get_field' ) ? get_field( 'quote', $estatein_post_id ) : '';
$estatein_name     = function_exists( 'get_field' ) ? get_field( 'client_name', $estatein_post_id ) : '';
$estatein_location = function_exists( 'get_field' ) ? get_field( 'client_location', $estatein_post_id ) : '';
?>
<article class="card testimonial-card">
	<div
		class="testimonial-card__stars"
		role="img"
		aria-label="<?php
			printf(
				/* translators: %d: star rating out of 5. */
				esc_attr__( 'Rated %d out of 5 stars', 'estatein' ),
				$estatein_rating
			);
		?>"
	>
		<?php for ( $estatein_i = 1; $estatein_i <= 5; $estatein_i++ ) : ?>
			<span class="testimonial-card__star <?php echo $estatein_i <= $estatein_rating ? 'is-filled' : ''; ?>" aria-hidden="true">
				<?php estatein_icon( 'star', array( 'size' => 18 ) ); ?>
			</span>
		<?php endfor; ?>
	</div>

	<h3 class="testimonial-card__title"><?php echo esc_html( get_the_title( $estatein_post_id ) ); ?></h3>

	<?php if ( $estatein_quote ) : ?>
		<p class="testimonial-card__quote"><?php echo esc_html( $estatein_quote ); ?></p>
	<?php endif; ?>

	<div class="testimonial-card__author">
		<?php if ( has_post_thumbnail( $estatein_post_id ) ) : ?>
			<?php echo wp_get_attachment_image( get_post_thumbnail_id( $estatein_post_id ), 'thumbnail', false, array( 'class' => 'testimonial-card__avatar', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<?php elseif ( $estatein_name ) : ?>
			<span class="testimonial-card__avatar testimonial-card__avatar-placeholder" aria-hidden="true">
				<?php echo esc_html( mb_substr( $estatein_name, 0, 1 ) ); ?>
			</span>
		<?php endif; ?>

		<div class="testimonial-card__author-info">
			<?php if ( $estatein_name ) : ?>
				<p class="testimonial-card__author-name"><?php echo esc_html( $estatein_name ); ?></p>
			<?php endif; ?>

			<?php if ( $estatein_location ) : ?>
				<p class="testimonial-card__author-location"><?php echo esc_html( $estatein_location ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</article>
