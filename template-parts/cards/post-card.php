<?php
/**
 * Blog post card.
 *
 * No page in design-refs/ shows the blog -- there is no comp for this card. Built to
 * the same card shell (radius, border, image treatment) as property-card.php and
 * agent-card.php so it reads as part of the same system rather than inventing a
 * different visual language for the one component with nothing to match against.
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

$estatein_permalink = get_permalink( $estatein_post_id );
?>
<article class="card post-card">
	<a class="post-card__media" href="<?php echo esc_url( $estatein_permalink ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail( $estatein_post_id ) ) : ?>
			<?php echo wp_get_attachment_image( get_post_thumbnail_id( $estatein_post_id ), 'estatein-card', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<?php else : ?>
			<span class="post-card__media-placeholder" aria-hidden="true"></span>
		<?php endif; ?>
	</a>

	<div class="post-card__body">
		<p class="post-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c', $estatein_post_id ) ); ?>">
				<?php echo esc_html( get_the_date( '', $estatein_post_id ) ); ?>
			</time>
		</p>

		<h3 class="post-card__title">
			<a href="<?php echo esc_url( $estatein_permalink ); ?>"><?php echo esc_html( get_the_title( $estatein_post_id ) ); ?></a>
		</h3>

		<p class="post-card__excerpt">
			<?php echo esc_html( wp_trim_words( get_the_excerpt( $estatein_post_id ), 18, '…' ) ); ?>
			<a class="text-link" href="<?php echo esc_url( $estatein_permalink ); ?>"><?php esc_html_e( 'Read More', 'estatein' ); ?></a>
		</p>
	</div>
</article>
