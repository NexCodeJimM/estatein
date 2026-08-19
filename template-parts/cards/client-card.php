<?php
/**
 * Client case-study card (About page's "Our Valued Clients").
 *
 * Backed by the `client` CPT. This began as a plain data array for the design's two
 * named companies, with a note that a CPT was the right answer the moment a third was
 * added -- the section now carries ten, so that is where it went. Every field is ACF
 * and every ACF call is guarded, so the card degrades to just the company name if the
 * plugin is switched off.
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

$estatein_has_acf = function_exists( 'get_field' );

$estatein_name     = get_the_title( $estatein_post_id );
$estatein_since    = $estatein_has_acf ? get_field( 'since_year', $estatein_post_id ) : '';
$estatein_domain   = $estatein_has_acf ? get_field( 'domain', $estatein_post_id ) : '';
$estatein_category = $estatein_has_acf ? get_field( 'category', $estatein_post_id ) : '';
$estatein_quote    = $estatein_has_acf ? get_field( 'quote', $estatein_post_id ) : '';
$estatein_url      = $estatein_has_acf ? get_field( 'website', $estatein_post_id ) : '';

if ( ! $estatein_name ) {
	return;
}
?>
<article class="client-card">
	<div class="client-card__head">
		<div class="client-card__identity">
			<?php if ( $estatein_since ) : ?>
				<p class="client-card__since">
					<?php
					printf(
						/* translators: %s: year. */
						esc_html__( 'Since %s', 'estatein' ),
						esc_html( $estatein_since )
					);
					?>
				</p>
			<?php endif; ?>
			<h3 class="client-card__name"><?php echo esc_html( $estatein_name ); ?></h3>
		</div>

		<?php if ( $estatein_url ) : ?>
			<?php
			estatein_button(
				array(
					'label'   => __( 'Visit Website', 'estatein' ),
					'url'     => $estatein_url,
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
		<?php if ( $estatein_domain ) : ?>
			<div class="client-card__meta-item">
				<span class="client-card__meta-label">
					<?php estatein_icon( 'grid', array( 'size' => 16 ) ); ?>
					<?php esc_html_e( 'Domain', 'estatein' ); ?>
				</span>
				<span class="client-card__meta-value"><?php echo esc_html( $estatein_domain ); ?></span>
			</div>
		<?php endif; ?>

		<?php if ( $estatein_category ) : ?>
			<div class="client-card__meta-item">
				<span class="client-card__meta-label">
					<?php estatein_icon( 'bolt', array( 'size' => 16 ) ); ?>
					<?php esc_html_e( 'Category', 'estatein' ); ?>
				</span>
				<span class="client-card__meta-value"><?php echo esc_html( $estatein_category ); ?></span>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $estatein_quote ) : ?>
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
			<p class="client-card__quote"><?php echo esc_html( $estatein_quote ); ?></p>
		</div>
	<?php endif; ?>
</article>
