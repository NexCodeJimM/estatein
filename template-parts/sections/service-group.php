<?php
/**
 * Services page — one service group (icon-card grid + a wide promo card).
 *
 * Reused three times with different content, per the design's three groups tied to
 * the feature strip's four promises. Icons are drawn from the existing shared set
 * rather than one-off pictograms per service, since they are decorative labels, not
 * content the design's meaning hinges on.
 *
 * @package Estatein
 *
 * @param array $args {
 *     @type string $id       Section id / heading anchor.
 *     @type string $heading  Group heading.
 *     @type string $lead     Group lead paragraph.
 *     @type array  $items    List of ['icon','title','text'].
 *     @type array  $promo    ['title','text','cta_label','cta_url'].
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $args['heading'] ) || empty( $args['items'] ) ) {
	return;
}
?>
<section class="section section--tight" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-heading" id="<?php echo esc_attr( $args['id'] ); ?>">
	<div class="container">
		<span class="eyebrow" aria-hidden="true">
			<?php estatein_icon( 'star', array( 'size' => 14 ) ); ?>
		</span>
		<h2 id="<?php echo esc_attr( $args['id'] ); ?>-heading"><?php echo esc_html( $args['heading'] ); ?></h2>
		<?php if ( ! empty( $args['lead'] ) ) : ?>
			<p class="section-header__lead" style="max-inline-size: 70ch;"><?php echo esc_html( $args['lead'] ); ?></p>
		<?php endif; ?>

		<div class="grid grid--3 service-group__grid">
			<?php foreach ( $args['items'] as $estatein_item ) : ?>
				<div class="card service-card">
					<span class="feature-strip__icon">
						<?php estatein_icon( $estatein_item['icon'], array( 'size' => 24 ) ); ?>
					</span>
					<h3 class="service-card__title"><?php echo esc_html( $estatein_item['title'] ); ?></h3>
					<p class="service-card__text"><?php echo esc_html( $estatein_item['text'] ); ?></p>
				</div>
			<?php endforeach; ?>

			<?php if ( ! empty( $args['promo'] ) ) : ?>
				<div class="card service-promo">
					<div>
						<h3 class="service-promo__title"><?php echo esc_html( $args['promo']['title'] ); ?></h3>
						<p class="service-promo__text"><?php echo esc_html( $args['promo']['text'] ); ?></p>
					</div>

					<?php if ( ! empty( $args['promo']['cta_label'] ) && ! empty( $args['promo']['cta_url'] ) ) : ?>
						<?php
						estatein_button(
							array(
								'label'   => $args['promo']['cta_label'],
								'url'     => $args['promo']['cta_url'],
								'variant' => 'secondary',
							)
						);
						?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
