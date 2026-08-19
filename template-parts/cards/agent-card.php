<?php
/**
 * Agent card.
 *
 * Used on the About page's "Meet the Estatein Team" grid and anywhere else an agent
 * needs introducing (e.g. a property's listing agent, added in Phase 3).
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

$estatein_role    = function_exists( 'get_field' ) ? get_field( 'role', $estatein_post_id ) : '';
$estatein_email   = function_exists( 'get_field' ) ? get_field( 'email', $estatein_post_id ) : '';
$estatein_twitter = function_exists( 'get_field' ) ? get_field( 'social_twitter', $estatein_post_id ) : '';
?>
<article class="agent-card">
	<div class="agent-card__portrait">
		<?php if ( has_post_thumbnail( $estatein_post_id ) ) : ?>
			<?php echo wp_get_attachment_image( get_post_thumbnail_id( $estatein_post_id ), 'estatein-agent', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<?php else : ?>
			<span class="agent-card__portrait-placeholder" aria-hidden="true">
				<?php echo esc_html( mb_substr( get_the_title( $estatein_post_id ), 0, 1 ) ); ?>
			</span>
		<?php endif; ?>

		<?php if ( $estatein_twitter ) : ?>
			<a class="agent-card__social" href="<?php echo esc_url( $estatein_twitter ); ?>" rel="noopener noreferrer" target="_blank">
				<?php estatein_icon( 'twitter', array( 'size' => 22 ) ); ?>
				<span class="visually-hidden">
					<?php
					printf(
						/* translators: %s: agent name. */
						esc_html__( '%s on Twitter (opens in a new tab)', 'estatein' ),
						esc_html( get_the_title( $estatein_post_id ) )
					);
					?>
				</span>
			</a>
		<?php endif; ?>
	</div>

	<h3 class="agent-card__name"><?php echo esc_html( get_the_title( $estatein_post_id ) ); ?></h3>

	<?php if ( $estatein_role ) : ?>
		<p class="agent-card__role"><?php echo esc_html( $estatein_role ); ?></p>
	<?php endif; ?>

	<?php if ( $estatein_email ) : ?>
		<?php
		estatein_button(
			array(
				'label'       => __( 'Say Hello 👋', 'estatein' ),
				/*
					 * Not antispambot()-wrapped: estatein_get_button() passes this through
					 * esc_url(), and esc_url() normalizes HTML entities back to plain
					 * characters as part of URL sanitisation -- so an antispambot() call
					 * here would be unwound right back to a plain-text address anyway,
					 * with no obfuscation benefit. Confirmed by checking the rendered
					 * href directly.
					 */
					'url'         => 'mailto:' . $estatein_email,
				'variant'     => 'secondary',
				'icon'        => 'send',
				'icon_size'   => 22,
				'class'       => 'agent-card__contact',
			)
		);
		?>
	<?php endif; ?>
</article>
