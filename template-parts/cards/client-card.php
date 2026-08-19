<?php
/**
 * Client case-study card (About page's "Our Valued Clients").
 *
 * Unlike the other cards, this one has no CPT behind it -- ABC Corporation and
 * GreenTech Enterprises appear nowhere else on the site and have no need for their own
 * URL, so this takes a plain data array instead of a post_id. If a third client is
 * ever added and this needs its own admin-editable list, that is the point to
 * reconsider a CPT -- not before, per the same reasoning as our-values.php.
 *
 * @package Estatein
 *
 * @param array $args {
 *     @type string $name    Client name.
 *     @type string $since   Year the relationship began.
 *     @type string $domain  Domain label.
 *     @type string $category Category label.
 *     @type string $quote   What they said.
 *     @type string $url     Website URL.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $args['name'] ) ) {
	return;
}
?>
<article class="client-card">
	<div class="client-card__head">
		<div class="client-card__identity">
			<?php if ( ! empty( $args['since'] ) ) : ?>
				<p class="client-card__since">
					<?php
					printf(
						/* translators: %s: year. */
						esc_html__( 'Since %s', 'estatein' ),
						esc_html( $args['since'] )
					);
					?>
				</p>
			<?php endif; ?>
			<h3 class="client-card__name"><?php echo esc_html( $args['name'] ); ?></h3>
		</div>

		<?php if ( ! empty( $args['url'] ) ) : ?>
			<?php
			estatein_button(
				array(
					'label'   => __( 'Visit Website', 'estatein' ),
					'url'     => $args['url'],
					'variant' => 'secondary',
					'attrs'   => array(
						'rel'    => 'noopener noreferrer',
						'target' => '_blank',
					),
				)
			);
			?>
		<?php endif; ?>
	</div>

	<div class="client-card__meta">
		<?php if ( ! empty( $args['domain'] ) ) : ?>
			<div class="client-card__meta-item">
				<span class="client-card__meta-label">
					<?php estatein_icon( 'grid', array( 'size' => 16 ) ); ?>
					<?php esc_html_e( 'Domain', 'estatein' ); ?>
				</span>
				<span class="client-card__meta-value"><?php echo esc_html( $args['domain'] ); ?></span>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $args['category'] ) ) : ?>
			<div class="client-card__meta-item">
				<span class="client-card__meta-label">
					<?php estatein_icon( 'bolt', array( 'size' => 16 ) ); ?>
					<?php esc_html_e( 'Category', 'estatein' ); ?>
				</span>
				<span class="client-card__meta-value"><?php echo esc_html( $args['category'] ); ?></span>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $args['quote'] ) ) : ?>
		<div class="client-card__quote-box">
			<?php
			/*
			 * The emoji is part of the design's label, not decoration bolted on, so it
			 * stays inside the translated string the way "Say Hello 👋" does on the
			 * team card. It is wrapped for screen readers because "hugging face" read
			 * aloud after the label is noise, not information.
			 */
			?>
			<p class="client-card__quote-label">
				<?php esc_html_e( 'What They Said', 'estatein' ); ?>
				<span aria-hidden="true">&#x1F917;</span>
			</p>
			<p class="client-card__quote"><?php echo esc_html( $args['quote'] ); ?></p>
		</div>
	<?php endif; ?>
</article>
